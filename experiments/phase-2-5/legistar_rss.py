"""Offline reader for a bounded, previously downloaded Legistar calendar RSS.

No network or WordPress access. A feed is a set of observations, not authority
to publish, cancel, merge or infer meeting coverage. Keep the calendar and
meeting/agenda pages as separate evidence channels.
"""
from datetime import date, datetime
from email.utils import parsedate_to_datetime
import re
from urllib.parse import parse_qs, urlsplit
from uuid import UUID
from xml.etree import ElementTree as ET

SOURCES = {
    "santa-rosa": ("santa-rosa.legistar.com", "City Council"),
    "sonoma-county": ("sonoma-county.legistar.com", "Board of Supervisors"),
}
MAX_BYTES = 1_000_000
MAX_ITEMS = 500


def identity(url, tenant):
    parts = urlsplit(url)
    host, _ = SOURCES[tenant]
    if (parts.scheme, parts.netloc, parts.path.lower()) != ("https", host, "/gateway.aspx"):
        raise ValueError("unexpected meeting link")
    query = {}
    for name, values in parse_qs(parts.query).items():
        if name.lower() in query:
            raise ValueError("ambiguous query parameter")
        query[name.lower()] = values
    if query.get("m") != ["MD"] or len(query.get("id", [])) != 1 or len(query.get("guid", [])) != 1:
        raise ValueError("missing meeting ID or GUID")
    native = query["id"][0]
    if not re.fullmatch(r"[0-9]{1,12}", native):
        raise ValueError("invalid meeting ID")
    return native + ":" + str(UUID(query["guid"][0])).upper()


def parse_calendar_rss(raw, tenant, mode, start, end):
    """Return rows and issues for exactly the explicitly supplied window/body.

    An issue is cause to hold coverage, not a missing meeting; out-of-scope
    bodies are counted separately. A pubDate or timestamped RSS guid is not a
    meeting date or the stable event ID. No guessing unknown times.
    """
    if tenant not in SOURCES or mode not in {"This Month", "Next Month", "This Week", "Next Week"}:
        raise ValueError("unregistered tenant or unsupported rolling scope")
    first, last = date.fromisoformat(start), date.fromisoformat(end)
    if first > last or (last-first).days > 31:
        raise ValueError("invalid bounded window")
    if not isinstance(raw, bytes) or len(raw) > MAX_BYTES:
        raise ValueError("oversized or unsupported XML")
    content = raw.decode("utf-8-sig")
    if "\x00" in content or re.search(r"<!\s*(DOCTYPE|ENTITY)", content, re.I):
        raise ValueError("unsupported XML")
    root = ET.fromstring(content)
    channel = root.find("channel")
    if root.tag != "rss" or channel is None:
        raise ValueError("not an RSS calendar")
    channel_url = urlsplit(channel.findtext("link", ""))
    host, body = SOURCES[tenant]
    q = parse_qs(channel_url.query)
    if (channel_url.scheme, channel_url.netloc, channel_url.path.lower()) != ("https", host, "/gateway.aspx") or q.get("M") != ["C"] or q.get("Mode") != [mode]:
        raise ValueError("RSS channel does not match reviewed tenant/scope")
    entries = channel.findall("item")
    if len(entries) > MAX_ITEMS:
        raise ValueError("item limit exceeded")
    rows, issues, skipped = [], [], 0
    for i, item in enumerate(entries):
        observed_body = item.findtext("category", "").strip()
        if not observed_body:
            issues.append(f"row {i+1}: missing category")
            continue
        if observed_body != body:
            skipped += 1
            continue
        try:
            title = item.findtext("title", "").strip()
            match = re.fullmatch(re.escape(body)+r" - (\d{1,2}/\d{1,2}/\d{4})(?: - (\d{1,2}:\d{2} [AP]M)| \(CANCEL(?:L)?ED\))?", title, re.I)
            if not match:
                raise ValueError("unrecognized meeting title")
            day = datetime.strptime(match[1], "%m/%d/%Y").date()
            if not first <= day <= last:
                raise ValueError("meeting date outside reviewed window")
            time = datetime.strptime(match[2].upper(), "%I:%M %p").strftime("%H:%M") if match[2] else None
            url = item.findtext("link", "")
            key = identity(url, tenant)
            revision = item.findtext("guid", "")
            event_guid = key.split(":", 1)[1]
            if not re.fullmatch(re.escape(event_guid)+r"-\d{4}-\d{2}-\d{2}-\d{2}-\d{2}-\d{2}", revision, re.I):
                raise ValueError("revision GUID does not match event")
            posted = parsedate_to_datetime(item.findtext("pubDate", ""))
            if posted.tzinfo is None:
                raise ValueError("missing publication timezone")
            rows.append({
                "source": tenant, "native_id": key, "body": body,
                "date": day.isoformat(), "start_time": time,
                "title": title, "status": "cancelled" if re.search(r"\(CANCEL(?:L)?ED\)$", title, re.I) else "scheduled",
                "source_url": url, "feed_revision": revision, "feed_pubdate": posted.isoformat(),
                "agenda_url": None, "agenda_sha256": None,
            })
        except (ValueError, TypeError, OverflowError) as exc:
            issues.append(f"row {i+1}: {exc}")
    return {"source": tenant, "mode": mode, "start": start, "end": end,
            "rows": rows, "issues": issues, "skipped_other_bodies": skipped,
            "total_items": len(entries)}


def compare_calendar(feed, calendar_ids, *, source, start, end):
    """Compare one manually enumerated body/date window; never claim complete coverage."""
    if (feed["source"], feed["start"], feed["end"]) != (source, start, end):
        raise ValueError("cannot compare different source or calendar windows")
    listed = set(calendar_ids)
    seen = [row["native_id"] for row in feed["rows"]]
    actual = set(seen)
    return {"calendar_only": sorted(listed-actual), "feed_only": sorted(actual-listed),
            "duplicates": sorted({key for key in seen if seen.count(key)>1}),
            "issues": feed["issues"][:], "matching": sorted(listed & actual)}
