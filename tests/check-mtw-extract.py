#!/usr/bin/env python3
"""Automated unit & contract tests for tools/mtw-extract.py (synthetic fixtures only)."""

from __future__ import annotations

import importlib.util
import sys
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent
SPEC = importlib.util.spec_from_file_location("mtw_extract", ROOT / "tools" / "mtw-extract.py")
assert SPEC and SPEC.loader
mtw = importlib.util.module_from_spec(SPEC)
SPEC.loader.exec_module(mtw)


def expect_error(fn, substr: str, label: str) -> None:
    try:
        fn()
    except mtw.MTWError as exc:
        if substr.lower() not in str(exc).lower():
            raise AssertionError(f"[{label}] Expected error containing {substr!r}, got: {exc}") from exc
        return
    raise AssertionError(f"[{label}] Expected MTWError containing {substr!r}, but succeeded.")


SAMPLE_ANNOTATED_HTML = """<!doctype html>
<html lang="en"><head><meta charset="utf-8"><title>Meetings to Watch</title></head><body>
<table data-mtw-record="edition">
  <!-- MTW_META {"format":"scca.meetings-to-watch","schema_version":"0.1.0-draft","scope":"weekly_edition","source":{"type":"html","section":"weekly_edition","email_sent_at":null},"edition":{"key":"mtw:2026-12-07","week_start":"2026-12-07","week_end":"2026-12-13","timezone":"America/Los_Angeles","revision":1},"coverage_status":"partial","review":{"publish":false,"as_of":"2026-12-07","notes":["Synthetic test note."]}} -->
  <!-- MTW_COVERAGE {"jurisdiction":"petaluma","meeting_ref":"mtg-pet-1","body":"Petaluma City Council","status":"reviewed","independent_check_at":"2026-12-07T08:00:00-08:00","url":"https://cityofpetaluma.org/meetings/"} -->
  <tr><td>
    <p>{{FirstName or 'Friends'}},</p>
    <table data-mtw-record="meeting">
      <!-- MTW_META {"ref":"mtg-pet-1","source_key":"legistar:petaluma:101","promote":false,"review_status":"draft","jurisdiction":"petaluma","date":"2026-12-07","start_time":"18:30","timezone":"America/Los_Angeles","session_type":"regular","source_link":{"kind":"official_agenda"},"meeting_status":"scheduled"} -->
      <tr><td>
        <p><a href="https://petaluma.granicus.com/ViewAgenda.php?id=101" data-mtw-field="body" data-mtw-href-field="source_link.url">Petaluma City Council</a></p>
        <p><span data-mtw-field="location">City Hall Council Chambers</span></p>
        <p><a href="https://petaluma.granicus.com/ViewAgenda.php?id=101" data-mtw-href-field="official_agenda_url">Agenda</a></p>
        <div data-mtw-record="agenda_item">
          <!-- MTW_META {"ref":"item-pet-1-6a","source_key":null,"promote":false,"review_status":"draft","meeting_ref":"mtg-pet-1","numbers":[],"title_source":"official","item_time":null,"decision_stage":"public_hearing","issue_tags":["water","open-space"],"tag_status":"suggested","talking_points":null,"locator":"Item 6.A"} -->
          <p><span data-mtw-field="number">6.A</span> - <span data-mtw-field="title">Creek Setback Ordinance</span></p>
          <p><span data-mtw-field="issue_summary">Council will consider updating creek setback buffers.</span></p>
          <p><span data-mtw-field="why_it_matters">Protects local riparian habitat and watershed health.</span></p>
          <!-- MTW_FUTURE {"triage":{"priority":1}} -->
        </div>
      </td></tr>
    </table>
    <table data-mtw-record="event">
      <!-- MTW_META {"ref":"evt-1","source_key":null,"promote":false,"review_status":"draft","start_local":"2026-12-10T17:30","end_local":"2026-12-10T19:30","timezone":"America/Los_Angeles","rsvp":{"deadline":"2026-12-09T17:00","show_button":false},"issue_tags":[],"suggested_issue_tags":["climate"],"display_status":"upcoming"} -->
      <tr><td>
        <h2 data-mtw-field="title">Community Watershed Forum</h2>
        <p data-mtw-field="description">Join local residents for a watershed workshop.</p>
        <p><span data-mtw-field="location.venue">Community Center</span>, <span data-mtw-field="location.city">Santa Rosa</span></p>
        <p><span data-mtw-field="organizers.0">SCCA</span></p>
        <p><span data-mtw-field="speakers.0.name">Jane Doe</span>, <span data-mtw-field="speakers.0.role">Hydrologist</span></p>
        <p><a href="https://conservationaction.org/events/forum" data-mtw-field="rsvp.label" data-mtw-href-field="rsvp.url">RSVP Now</a></p>
      </td></tr>
    </table>
  </td></tr>
</table>
</body></html>
"""

SAMPLE_LEGACY_HTML = """<!doctype html>
<html><head><title>Meetings to Watch - December 7, 2026</title></head><body>
<!-- SECTION 1 — INTRO -->
<p>Note: County website was down Monday morning.</p>
<!-- SECTION 2 — APPEAL -->
<p>Donate</p>
<!-- SECTION 3 — MEETINGS TO WATCH -->
<table><tr><td><u><strong>Monday, December 7th</strong></u></td></tr></table>
<table><tr><td>
  <p><strong>Windsor - 6:00 PM - <a href="https://granicus_production_attachments.s3.amazonaws.com/windsor/agenda.pdf">Town Council</a></strong></p>
  <p>&bull; <strong>18 and 19 &mdash; Watershed Protection Plan</strong></p>
  <p><u>Issue Summary:</u> Council reviews the plan (<a href="https://d123.cloudfront.net/report.pdf">Staff Report</a>).</p>
  <p><u><strong><em>Why it matters:</em></strong></u> Safeguards creek corridors.</p>
</td></tr></table>
<!-- SECTION 4 — SURVEY -->
<img src="https://click.everyaction.com/o/123?emci=abc&ceid=def" width="1" height="1" />
</body></html>
"""


def run_tests() -> None:
    # 1. Tier 1 Annotated HTML extraction
    raw = SAMPLE_ANNOTATED_HTML.encode("utf-8")
    doc = mtw.extract_annotated_html(SAMPLE_ANNOTATED_HTML, filename="test_2026-12-07.html", raw_bytes=raw)
    assert doc["counts"] == {"meetings": 1, "agenda_items": 1, "events": 1}
    assert doc["meetings"][0]["body"] == "Petaluma City Council"
    assert doc["meetings"][0]["source_link"] == {
        "kind": "official_agenda",
        "url": "https://petaluma.granicus.com/ViewAgenda.php?id=101",
    }
    assert doc["agenda_items"][0]["number"] == "6.A"
    assert "triage" not in doc["agenda_items"][0]
    assert doc["events"][0]["location"] == {"venue": "Community Center", "city": "Santa Rosa"}
    assert doc["events"][0]["organizers"] == ["SCCA"]
    assert doc["events"][0]["speakers"] == [{"name": "Jane Doe", "role": "Hydrologist"}]
    assert doc["events"][0]["rsvp"]["label"] == "RSVP Now"
    assert doc["events"][0]["rsvp"]["show_button"] is False

    # 2. Pre-send EveryAction stripper
    stripped = mtw.strip_for_everyaction(SAMPLE_ANNOTATED_HTML)
    assert "MTW_META" not in stripped
    assert "MTW_COVERAGE" not in stripped
    assert "MTW_FUTURE" not in stripped
    assert "data-mtw-" not in stripped
    assert "{{FirstName or 'Friends'}}" in stripped
    assert "Creek Setback Ordinance" in stripped

    # 3. Fail-closed guards
    expect_error(
        lambda: mtw.extract_annotated_html(
            SAMPLE_ANNOTATED_HTML.replace('data-mtw-record="edition"', 'data-mtw-record="edition" data-mtw-template="true"'),
            filename="tpl.html",
            raw_bytes=b"x",
        ),
        "data-mtw-template",
        "reject template=true",
    )
    expect_error(
        lambda: mtw.extract_annotated_html(
            SAMPLE_ANNOTATED_HTML.replace("Creek Setback Ordinance", "[[AGENDA_ITEM_TITLE]]"),
            filename="ph.html",
            raw_bytes=b"x",
        ),
        "placeholder",
        "reject [[PLACEHOLDER]]",
    )
    expect_error(
        lambda: mtw.extract_annotated_html(
            SAMPLE_ANNOTATED_HTML.replace("https://petaluma.granicus.com/ViewAgenda.php?id=101", "https://example.invalid/a"),
            filename="inv.html",
            raw_bytes=b"x",
        ),
        "example.invalid",
        "reject example.invalid",
    )
    expect_error(
        lambda: mtw.extract_annotated_html(
            SAMPLE_ANNOTATED_HTML.replace(
                "https://petaluma.granicus.com/ViewAgenda.php?id=101",
                "https://click.everyaction.com/k/abc?nvep=secret",
            ),
            filename="t3.html",
            raw_bytes=b"x",
        ),
        "Tier 3",
        "reject Tier 3 click.everyaction.com <a>",
    )

    # 4. Tier 2 Legacy extraction (ordinal date, S3 underscore URL, combined 18 and 19, CloudFront PDF, pixel strip)
    leg_doc = mtw.extract_legacy_html(
        SAMPLE_LEGACY_HTML,
        filename="Meetings_to_Watch_2026-12-07.html",
        raw_bytes=SAMPLE_LEGACY_HTML.encode("utf-8"),
        scope="weekly_edition",
        revision=1,
    )
    assert leg_doc["counts"] == {"meetings": 1, "agenda_items": 1, "events": 0}
    assert leg_doc["meetings"][0]["jurisdiction"] == "windsor"
    assert leg_doc["meetings"][0]["official_agenda_url"] is None
    assert leg_doc["meetings"][0]["source_link"]["kind"] == "agenda_pdf"
    assert leg_doc["agenda_items"][0]["number"] == "18 and 19"
    assert leg_doc["agenda_items"][0]["numbers"] == ["18", "19"]
    assert leg_doc["agenda_items"][0]["staff_report_url"] == "https://d123.cloudfront.net/report.pdf"
    assert any("County website was down" in n for n in leg_doc["review"]["notes"])

    # 5. Programmatic MTWBuilder & validator edge cases
    b = mtw.MTWBuilder(scope="correction")
    b.set_edition(key="mtw:2026-12-07", week_start="2026-12-07", week_end="2026-12-13", revision=2)
    b.add_meeting({
        "ref": "m1",
        "jurisdiction": "santa-rosa",
        "body": "Santa Rosa City Council",
        "date": "2026-12-08",
        "start_time": None,
        "session_type": "study-session",
    })
    b.add_meeting({
        "ref": "m2",
        "jurisdiction": "santa-rosa",
        "body": "Santa Rosa City Council",
        "date": "2026-12-08",
        "start_time": "16:00",
        "session_type": "regular",
    })
    built = b.build()
    assert built["counts"]["meetings"] == 2

    # Same-day duplicate without session_type must fail
    bad_dup = mtw.MTWBuilder(scope="weekly_edition")
    bad_dup.set_edition(key="mtw:2026-12-07", week_start="2026-12-07", week_end="2026-12-13")
    bad_dup.add_meeting({"ref": "m1", "jurisdiction": "santa-rosa", "body": "Santa Rosa City Council", "date": "2026-12-08", "start_time": "14:00"})
    bad_dup.add_meeting({"ref": "m2", "jurisdiction": "santa-rosa", "body": "Santa Rosa City Council", "date": "2026-12-08", "start_time": "16:00"})
    expect_error(lambda: bad_dup.build(), "same persistent identity", "reject same-day duplicate without session_type")

    # Pacific spring-forward DST gap (2026-03-08 02:30 does not exist in America/Los_Angeles)
    bad_dst = mtw.MTWBuilder(scope="weekly_edition")
    bad_dst.set_edition(key="mtw:2026-03-02", week_start="2026-03-02", week_end="2026-03-08")
    bad_dst.add_meeting({"ref": "m1", "jurisdiction": "cotati", "body": "Cotati City Council", "date": "2026-03-08", "start_time": "02:30"})
    expect_error(lambda: bad_dst.build(), "Invalid Pacific local time", "reject DST spring-forward gap")

    # HTML tag inside plain text must fail
    bad_html = mtw.MTWBuilder(scope="weekly_edition")
    bad_html.set_edition(key="mtw:2026-12-07", week_start="2026-12-07", week_end="2026-12-13")
    bad_html.add_meeting({"ref": "m1", "jurisdiction": "cotati", "body": "<b>Cotati</b>", "date": "2026-12-08", "start_time": "18:00"})
    expect_error(lambda: bad_html.build(), "disallowed HTML tags", "reject HTML tags in plain text")

    print("PASS: all mtw-extract.py builder, Tier 1, Tier 2, Tier 3, and schema validation checks passed.")


if __name__ == "__main__":
    run_tests()
