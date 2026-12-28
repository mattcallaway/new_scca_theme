"""Offline source-review workbench: generates a standalone HTML document.

Input is the dated, manually transcribed public evidence ledger; it is NOT
weekly JSON, WordPress metadata, an importer or proof of final agenda/outcomes.
No network access, WordPress, persistent queue, or publishing authority.
"""
import hashlib
import json
from datetime import date
from pathlib import Path
from urllib.parse import urlsplit

ROOT = Path(__file__).resolve().parent


def fingerprint(value):
    return hashlib.sha256(json.dumps(value, sort_keys=True, separators=(",", ":"),
                                     ensure_ascii=True).encode()).hexdigest()


def build_workbench(data):
    observed = date.fromisoformat(data["observed_on"])
    sources, meetings, windows = data["sources"], data["meetings"], data["windows"]
    if data["timezone"] != "America/Los_Angeles":
        raise ValueError("pilot uses Pacific calendar dates")
    tasks, coverage, keys = [], [], set()

    def task(row, kind, reason, instruction, evidence, urgent=False):
        key = [row["source"], row.get("native_id", row.get("start")), kind, reason]
        tasks.append({"id": fingerprint(key)[:20], "revision": fingerprint([key, row, sources[row["source"]], observed.isoformat(), evidence]),
                      "source": row["source"], "date": row.get("date", row.get("start")),
                      "time": row.get("start_time"), "session": row.get("session", "Source check"),
                      "task": kind, "reason": reason, "instruction": instruction,
                      "evidence": evidence, "urgent": urgent})

    def links(row):
        return [{"label": label, "url": row[field]} for field, label in [
            ("detail_url", "Meeting details"), ("agenda_url", "Listed agenda"),
            ("preliminary_url", "Preliminary agenda"), ("addendum_url", "Listed addendum"),
            ("minutes_url", "Listed minutes"), ("ical_url", "iCalendar export")
        ] if row.get(field)]

    for row in meetings:
        k = (row["source"], row["native_id"])
        if k in keys or row["source"] not in sources:
            raise ValueError("duplicate or unregistered observation")
        keys.add(k)
        day = date.fromisoformat(row["date"])
        evidence = links(row) + [{"label": "Official calendar", "url": sources[row["source"]]["calendar"]}]
        if day >= observed:
            if not row["agenda_url"]:
                task(row, "verify_source", "Agenda pending",
                     "Check the official final agenda and any special-session notice. Do not infer public comment availability.",
                     evidence, (day-observed).days <= 14)
            else:
                task(row,"verify_source","Final agenda requires review",
                     "Open the listed agenda; confirm its revision, authority, time and separate participation methods.",evidence)
        else:
            if row["minutes_url"]:
                task(row, "verify_outcome", "Minutes linked, not reviewed",
                     "Read the official minutes against original item locators. Record only verified outcomes, not an assumed vote.",
                     evidence)
            else:
                task(row, "check_minutes", "Minutes not listed",
                     "Check official minutes/action summary or set a next review date. Absence is not an outcome.",
                     evidence)
        if row["preliminary_url"] or row["addendum_url"]:
            task(row, "correct_record", "Compare separate document versions",
                 "Compare the final agenda with preliminary/addendum evidence; record affected items and preserve staff corrections.",
                 evidence, True)

    seen_windows = set()
    for row in windows:
        k = (row["source"], row["start"], row["end"])
        if k in seen_windows or row["source"] not in sources or date.fromisoformat(row["start"]) > date.fromisoformat(row["end"]):
            raise ValueError("duplicate or invalid coverage window")
        seen_windows.add(k)
        members = {m["native_id"] for m in meetings if m["source"]==row["source"] and row["start"]<=m["date"]<=row["end"]}
        cal = set(row["calendar_ids"])
        if cal != members or len(cal) != len(row["calendar_ids"]):
            raise ValueError("worksheet/calendar mismatch")
        rss = None if row["rss_ids"] is None else set(row["rss_ids"])
        match = None if rss is None else len(cal & rss)
        discrep = [] if rss is None else sorted(cal ^ rss)
        status = "Not compared" if rss is None else ("Discrepancy" if discrep or len(rss)!=len(row["rss_ids"]) else "Matched sampled IDs")
        # Agreement between two channels operated by the same vendor is not independent coverage.
        coverage.append({**row, "calendar_count": len(cal), "rss_count": None if rss is None else len(rss),
                         "match_count": match, "comparison": status, "discrepancies": discrep,
                         "coverage": "Partial / unverified"})
        task(row, "verify_source", "Independent coverage check",
             "Compare the same date window and named body against official independent notices; check every special, revision, and source gap.",
             [{"label":"Official calendar","url":sources[row["source"]]["calendar"]},
              {"label":"Agency landing page","url":sources[row["source"]]["fallback"]}], True)
    for t in tasks:
        for link in t["evidence"]:
            p = urlsplit(link["url"])
            if p.scheme != "https" or p.netloc not in {"santa-rosa.legistar.com","sonoma-county.legistar.com","www.srcity.org","sonomacounty.ca.gov"}:
                raise ValueError("unreviewed evidence host")
    tasks.sort(key=lambda t: (not t["urgent"], t["date"], t["source"], t["id"]))
    return {"observed_on": observed.isoformat(), "timezone": data["timezone"], "method": data["method"],
            "sources": sources, "coverage": coverage, "tasks": tasks, "meetings": meetings,
            "snapshot_revision": fingerprint(data)}


def review_receipt(task, revision, disposition, reason, due="", *, observed_on):
    """Receipt semantics for a future server handler; no authorization or writes.

    'evidence reviewed' is not approval of any meeting/item/ask. Deferral remains
    unresolved. A receipt from an old revision is rejected.
    """
    if revision != task["revision"]:
        raise ValueError("source changed; reopen review")
    if disposition not in {"evidence reviewed", "defer"} or not isinstance(reason, str) or not 1<=len(reason.strip())<=500:
        raise ValueError("choose a disposition and evidence note")
    if disposition=="defer" and (not due or date.fromisoformat(due)<date.fromisoformat(observed_on)):
        raise ValueError("deferred task needs a next review date")
    return {"task_id": task["id"], "revision": revision, "disposition": disposition,
            "note":reason.strip(), "next_review":due if disposition=="defer" else None,
            "publication_authorized":False}


def render(data):
    payload = json.dumps(build_workbench(data), ensure_ascii=True, separators=(",", ":")).replace("<","\\u003c")
    return (ROOT/"review-template.html").read_text().replace("__PILOT_PAYLOAD__", payload)


if __name__ == "__main__":
    print(render(json.loads((ROOT/"pilot-observations.json").read_text())))
