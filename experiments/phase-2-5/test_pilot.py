"""The RSS syntax uses locally made examples matching manually observed patterns."""
from copy import deepcopy
from pathlib import Path
import json
import unittest
from xml.sax.saxutils import escape

from legistar_rss import parse_calendar_rss, compare_calendar
from review_workbench import build_workbench, review_receipt, render

BASE = Path(__file__).resolve().parent
CITY = "santa-rosa"
COUNTY = "sonoma-county"
GUID = "A648BAD9-C873-4E7D-BD4C-E782F44261C2"


def rss(tenant=COUNTY, mode="Next Month", rows=None):
    if rows is None:
        rows = [item(tenant)]
    url = escape(f"https://{tenant}.legistar.com/Gateway.aspx?M=C&From=RSS&Mode={mode.replace(' ','+')}")
    return f'<rss version="2.0"><channel><link>{url}</link>{"".join(rows)}</channel></rss>'.encode()


def item(tenant=COUNTY, native="1465858", title="Board of Supervisors - 1/5/2027 - 8:30 AM",
         category="Board of Supervisors", revision="2026-12-22-17-56-47", guid=GUID):
    url = escape(f"https://{tenant}.legistar.com/Gateway.aspx?M=MD&From=RSS&ID={native}&GUID={guid}")
    return f'<item><title>{title}</title><link>{url}</link><guid>{guid}-{revision}</guid><category>{category}</category><pubDate>Tue, 22 Dec 2026 17:56:47 GMT</pubDate></item>'


def read(raw, tenant=COUNTY, mode="Next Month"):
    return parse_calendar_rss(raw, tenant, mode, "2027-01-01", "2027-01-31")


class RssTests(unittest.TestCase):
    def test_meeting_date_not_publication_date(self):
        rec = read(rss())["rows"][0]
        self.assertEqual((rec["date"], rec["start_time"]), ("2027-01-05", "08:30"))
        self.assertTrue(rec["feed_pubdate"].startswith("2026-12-22"))
        self.assertIsNone(rec["agenda_url"])

    def test_revision_guid_changes_not_identity(self):
        one = read(rss())["rows"][0]
        two = read(rss(rows=[item(revision="2026-12-23-19-09-11")]))["rows"][0]
        self.assertEqual(one["native_id"], two["native_id"])
        self.assertNotEqual(one["feed_revision"], two["feed_revision"])

    def test_cancelled_and_unknown_time(self):
        cancelled = read(rss(rows=[item(title="Board of Supervisors - 1/5/2027 (CANCELED)")]))["rows"][0]
        unknown = read(rss(rows=[item(title="Board of Supervisors - 1/5/2027")]))["rows"][0]
        self.assertEqual(cancelled["status"], "cancelled")
        self.assertIsNone(cancelled["start_time"])
        self.assertIsNone(unknown["start_time"])

    def test_other_bodies_excluded(self):
        data = read(rss(rows=[item(), item(category="Planning Commission")]))
        self.assertEqual((len(data["rows"]), data["skipped_other_bodies"]), (1, 1))

    def test_wrong_tenant_or_scope_rejected(self):
        with self.assertRaises(ValueError):
            read(rss(tenant=CITY))
        with self.assertRaises(ValueError):
            read(rss(mode="This Month"))

    def test_unsafe_link_held(self):
        raw=rss().replace(b"https://sonoma-county.legistar.com/Gateway.aspx?M=MD",b"https://other.invalid/Gateway.aspx?M=MD")
        result=read(raw)
        self.assertEqual(len(result["rows"]),0)
        self.assertEqual(len(result["issues"]),1)

    def test_out_of_window_holds(self):
        data=read(rss(rows=[item(title="Board of Supervisors - 12/15/2026 - 9:00 AM")]))
        self.assertEqual(len(data["rows"]),0)
        self.assertEqual(len(data["issues"]),1)

    def test_invalid_xml_dtd_rejected(self):
        with self.assertRaises(ValueError):
            read(b'<!DOCTYPE rss [<!ENTITY fake "x">]>'+rss())
        with self.assertRaises(ValueError):
            read(('<!DOCTYPE rss [<!ENTITY fake "x">]>'+rss().decode()).encode("utf-16"))

    def test_duplicates_and_window_mismatch(self):
        data=read(rss(rows=[item(),item(revision="2026-12-25-18-00-00")]))
        key=data["rows"][0]["native_id"]
        result=compare_calendar(data,[key,"other"],source=COUNTY,start="2027-01-01",end="2027-01-31")
        self.assertEqual(result["duplicates"],[key])
        self.assertEqual(result["calendar_only"],["other"])
        with self.assertRaises(ValueError):
            compare_calendar(data,[key],source=COUNTY,start="2026-12-01",end="2026-12-31")

    def test_city_source(self):
        data=read(rss(tenant=CITY,rows=[item(tenant=CITY,title="City Council - 1/12/2027 - 4:00 PM",category="City Council")]),tenant=CITY)
        self.assertEqual(data["rows"][0]["start_time"],"16:00")
        self.assertEqual(data["rows"][0]["source"],CITY)


class WorkbenchTests(unittest.TestCase):
    def setUp(self):
        self.ledger=json.loads((BASE/"pilot-observations.json").read_text())
        self.data=build_workbench(self.ledger)

    def test_dated_observations_not_approved(self):
        self.assertEqual(len(self.data["meetings"]),10)
        self.assertEqual(len(self.data["coverage"]),4)
        self.assertEqual(len(self.data["tasks"]),16)
        self.assertTrue(all(w["coverage"]=="Partial / unverified" for w in self.data["coverage"]))
        self.assertEqual(sum(w["match_count"] or 0 for w in self.data["coverage"]),7)

    def test_tasks_separate_pending_minutes_and_revisions(self):
        kinds=[t["task"] for t in self.data["tasks"]]
        self.assertEqual(kinds.count("verify_source"),9)
        self.assertEqual(kinds.count("verify_outcome"),2)
        self.assertEqual(kinds.count("check_minutes"),3)
        self.assertEqual(kinds.count("correct_record"),2)
        self.assertTrue(any("closed" in t["session"] for t in self.data["tasks"]))

    def test_replay_revision_and_change(self):
        first=self.data["tasks"][0]
        self.assertEqual(self.data,build_workbench(deepcopy(self.ledger)))
        updated=deepcopy(self.ledger)
        updated["sources"][first["source"]]["owner"]="different role"
        latest=next(t for t in build_workbench(updated)["tasks"] if t["id"]==first["id"])
        self.assertNotEqual(first["revision"],latest["revision"])
        with self.assertRaises(ValueError):
            review_receipt(latest,first["revision"],"evidence reviewed","checked",observed_on=self.data["observed_on"])

    def test_deferral_requires_due_and_note(self):
        t=self.data["tasks"][0]
        for note,due in [("","2027-01-05"),("needs check",""),("needs check","2026-12-01")]:
            with self.assertRaises(ValueError):
                review_receipt(t,t["revision"],"defer",note,due,observed_on=self.data["observed_on"])
        receipt=review_receipt(t,t["revision"],"defer","needs check","2027-01-05",observed_on=self.data["observed_on"])
        self.assertFalse(receipt["publication_authorized"])
        self.assertEqual(receipt["next_review"],"2027-01-05")

    def test_review_receipt_never_authorizes_publication(self):
        t=self.data["tasks"][0]
        self.assertFalse(review_receipt(t,t["revision"],"evidence reviewed","checked",observed_on=self.data["observed_on"])["publication_authorized"])
        with self.assertRaises(ValueError):
            review_receipt(t,t["revision"],"publish","checked",observed_on=self.data["observed_on"])

    def test_duplicate_worksheet_rejected(self):
        rows=deepcopy(self.ledger)
        rows["meetings"].append(rows["meetings"][0])
        with self.assertRaises(ValueError):
            build_workbench(rows)

    def test_render_escapes_script_end(self):
        data=deepcopy(self.ledger)
        data["method"]="</script><script>test</script>"
        self.assertNotIn("</script><script>test",render(data))


if __name__=="__main__":
    unittest.main()
