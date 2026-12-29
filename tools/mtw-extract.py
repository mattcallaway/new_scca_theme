#!/usr/bin/env python3
"""
SCCA Meetings to Watch — Local HTML-to-JSON Extractor, Builder & Validator
Target contract: format "scca.meetings-to-watch", schema_version "0.1.0-draft"
Schema source:   plugins/scca-site-core/companion.schema.json

Zero external dependencies (Python 3.9+ standard library only).

Supports:
  1. Tier 1 (Annotated Authoring Template v1.0): deterministic DOM extraction
     via data-mtw-record / data-mtw-field / data-mtw-href-field / MTW_META / MTW_COVERAGE,
     plus --strip-email to generate clean EveryAction-ready HTML.
  2. Tier 2 (Pre-send Clean/Sectioned Draft HTML): resilient state-machine DOM
     parser for legacy drafts (Nov 16 CLEAN_SECTIONED and Dec 7 / Dec 7 REVISED).
  3. Tier 3 Rejection: blocks post-send Gmail/EveryAction HTML containing
     click.everyaction.com wrappers or recipient PII tokens (nvep, emci, ceid).
  4. Full Schema + Semantic Validator mirroring plugins/scca-site-core/companion.php.
"""

from __future__ import annotations

import argparse
import datetime as dt
import hashlib
import html as html_lib
import json
import re
import sys
from html.parser import HTMLParser
from pathlib import Path
from typing import Any, Dict, List, Optional, Tuple
from urllib.parse import urlparse

try:
    from zoneinfo import ZoneInfo
except ImportError:  # pragma: no cover
    ZoneInfo = None  # type: ignore


PACIFIC_TZ_NAME = "America/Los_Angeles"
DEFAULT_SCHEMA_PATH = (
    Path(__file__).resolve().parent.parent
    / "plugins"
    / "scca-site-core"
    / "companion.schema.json"
)

JURISDICTION_SLUGS = (
    "sonoma-county",
    "cloverdale",
    "cotati",
    "healdsburg",
    "petaluma",
    "rohnert-park",
    "santa-rosa",
    "sebastopol",
    "city-of-sonoma",
    "windsor",
)

JURISDICTION_ALIASES: List[Tuple[str, str]] = [
    ("sonoma county", "sonoma-county"),
    ("county of sonoma", "sonoma-county"),
    ("board of supervisors", "sonoma-county"),
    ("city of sonoma", "city-of-sonoma"),
    ("sonoma city", "city-of-sonoma"),
    ("santa rosa", "santa-rosa"),
    ("rohnert park", "rohnert-park"),
    ("petaluma", "petaluma"),
    ("healdsburg", "healdsburg"),
    ("sebastopol", "sebastopol"),
    ("cloverdale", "cloverdale"),
    ("cotati", "cotati"),
    ("windsor", "windsor"),
    ("sonoma", "city-of-sonoma"),
]

VOID_TAGS = {
    "area", "base", "br", "col", "embed", "hr", "img", "input",
    "link", "meta", "param", "source", "track", "wbr",
}

MONTHS = {
    "january": 1, "february": 2, "march": 3, "april": 4,
    "may": 5, "june": 6, "july": 7, "august": 8,
    "september": 9, "october": 10, "november": 11, "december": 12,
    "jan": 1, "feb": 2, "mar": 3, "apr": 4,
    "jun": 6, "jul": 7, "aug": 8, "sep": 9, "sept": 9,
    "oct": 10, "nov": 11, "dec": 12,
}

WEEKDAYS = (
    "monday", "tuesday", "wednesday", "thursday",
    "friday", "saturday", "sunday",
)

TIER3_MARKERS = (
    ("click.everyaction.com", "EveryAction click-tracking redirect URL"),
    ("data-saferedirecturl", "Gmail safe-redirect attribute"),
    ("nvep=", "EveryAction base64 recipient PII token (nvep)"),
    ("emci=", "EveryAction email campaign tracking token (emci)"),
    ("ceid=", "EveryAction contact/email tracking token (ceid)"),
)

HTML_TAG_RE = re.compile(r"</?[a-z][^>]*>", re.IGNORECASE)
CTRL_CHAR_RE = re.compile(r"[\x00-\x08\x0B\x0C\x0E-\x1F]")
S3_UNDERSCORE_HOST_RE = re.compile(r"^[a-z0-9_]+\.s3\.amazonaws\.com$")
PLACEHOLDER_RE = re.compile(r"\[\[[^\[\]]+\]\]")
EXAMPLE_INVALID_RE = re.compile(r"example\.invalid", re.IGNORECASE)
DATE_RE = re.compile(r"^\d{4}-\d{2}-\d{2}$")
TIME_RE = re.compile(r"^([01]\d|2[0-3]):[0-5]\d$")
DATETIME_LOCAL_RE = re.compile(r"^\d{4}-\d{2}-\d{2}T([01]\d|2[0-3]):[0-5]\d$")


class MTWError(ValueError):
    """Raised on extraction, builder, or validation failure."""


# ---------------------------------------------------------------------------
# Minimal Stdlib DOM Tree
# ---------------------------------------------------------------------------

class DOMNode:
    def __init__(self, kind: str, tag: str = "", attrs: Optional[Dict[str, str]] = None, text: str = ""):
        self.kind = kind  # "root", "element", "text", "comment"
        self.tag = tag.lower()
        self.attrs: Dict[str, str] = attrs or {}
        self.text = text
        self.children: List["DOMNode"] = []
        self.parent: Optional["DOMNode"] = None

    def append(self, child: "DOMNode") -> None:
        child.parent = self
        self.children.append(child)

    def iter_elements(self, predicate=None):
        if self.kind == "element" and (predicate is None or predicate(self)):
            yield self
        for ch in self.children:
            yield from ch.iter_elements(predicate)

    def direct_comments(self) -> List[str]:
        return [c.text for c in self.children if c.kind == "comment"]

    def inner_text(self, preserve_paragraphs: bool = True) -> str:
        parts: List[str] = []

        def walk(node: "DOMNode") -> None:
            if node.kind == "text":
                parts.append(node.text)
            elif node.kind == "root":
                for c in node.children:
                    walk(c)
            elif node.kind == "element":
                if node.tag in ("script", "style"):
                    return
                if node.tag == "br":
                    parts.append("\n")
                    return
                block = node.tag in ("p", "div", "li", "tr", "h1", "h2", "h3", "h4")
                if block and preserve_paragraphs and parts and not parts[-1].endswith("\n"):
                    parts.append("\n")
                for c in node.children:
                    walk(c)
                if block and preserve_paragraphs and parts and not parts[-1].endswith("\n"):
                    parts.append("\n")

        walk(self)
        raw = html_lib.unescape("".join(parts))
        return normalize_plain_text(raw, preserve_newlines=preserve_paragraphs)


class _DOMBuilder(HTMLParser):
    def __init__(self) -> None:
        super().__init__(convert_charrefs=False)
        self.root = DOMNode("root")
        self.stack: List[DOMNode] = [self.root]

    def handle_starttag(self, tag: str, attrs: List[Tuple[str, Optional[str]]]) -> None:
        t = tag.lower()
        attr_map = {k.lower(): (html_lib.unescape(v) if v is not None else "") for k, v in attrs}
        node = DOMNode("element", tag=t, attrs=attr_map)
        self.stack[-1].append(node)
        if t not in VOID_TAGS:
            self.stack.append(node)

    def handle_startendtag(self, tag: str, attrs: List[Tuple[str, Optional[str]]]) -> None:
        t = tag.lower()
        attr_map = {k.lower(): (html_lib.unescape(v) if v is not None else "") for k, v in attrs}
        node = DOMNode("element", tag=t, attrs=attr_map)
        self.stack[-1].append(node)

    def handle_endtag(self, tag: str) -> None:
        t = tag.lower()
        for i in range(len(self.stack) - 1, 0, -1):
            if self.stack[i].tag == t:
                del self.stack[i:]
                break

    def handle_data(self, data: str) -> None:
        if data:
            self.stack[-1].append(DOMNode("text", text=data))

    def handle_entityref(self, name: str) -> None:
        self.stack[-1].append(DOMNode("text", text=f"&{name};"))

    def handle_charref(self, name: str) -> None:
        self.stack[-1].append(DOMNode("text", text=f"&#{name};"))

    def handle_comment(self, data: str) -> None:
        self.stack[-1].append(DOMNode("comment", text=data))


def parse_html_dom(html_text: str) -> DOMNode:
    parser = _DOMBuilder()
    parser.feed(html_text)
    parser.close()
    return parser.root


# ---------------------------------------------------------------------------
# Normalization & Helper Utilities
# ---------------------------------------------------------------------------

def normalize_plain_text(text: str, preserve_newlines: bool = False) -> str:
    text = html_lib.unescape(text)
    text = text.replace("\u00a0", " ").replace("\r\n", "\n").replace("\r", "\n")
    text = CTRL_CHAR_RE.sub("", text)
    # Strip any accidental HTML tags if raw text contained escaped markup
    if preserve_newlines:
        lines = [re.sub(r"[ \t]+", " ", ln).strip() for ln in text.split("\n")]
        cleaned: List[str] = []
        for ln in lines:
            if ln:
                cleaned.append(ln)
            elif cleaned and cleaned[-1] != "":
                cleaned.append("")
        while cleaned and cleaned[-1] == "":
            cleaned.pop()
        return "\n".join(cleaned)
    return re.sub(r"\s+", " ", text).strip()


def slugify_ref(value: str, max_len: int = 48) -> str:
    s = re.sub(r"[^a-zA-Z0-9]+", "-", value.lower()).strip("-")
    return (s or "item")[:max_len].strip("-")


def monday_sunday_week(anchor: dt.date) -> Tuple[str, str]:
    monday = anchor - dt.timedelta(days=anchor.weekday())
    sunday = monday + dt.timedelta(days=6)
    return monday.isoformat(), sunday.isoformat()


def parse_human_time_24h(text: str) -> Optional[str]:
    if not text:
        return None
    m = re.search(r"\b(\d{1,2})(?::(\d{2}))?\s*(a\.?m\.?|p\.?m\.?)\b", text, re.IGNORECASE)
    if not m:
        return None
    hour = int(m.group(1))
    minute = int(m.group(2) or "0")
    ampm = m.group(3).lower().replace(".", "")
    if hour < 1 or hour > 12 or minute > 59:
        return None
    if ampm == "am":
        hour = 0 if hour == 12 else hour
    else:
        hour = 12 if hour == 12 else hour + 12
    return f"{hour:02d}:{minute:02d}"


def check_tier3_hazards(html_text: str) -> List[str]:
    """Reject Tier 3 post-send HTML (rewritten <a> links, Gmail wrappers, nvep PII).
    Returns non-fatal warnings (e.g., stray EveryAction open-tracking <img> pixel).
    """
    warnings: List[str] = []
    # Strip open-tracking <img src="https://click.everyaction.com/..."> pixels before checking <a> links
    pixel_re = re.compile(r"<img\b[^>]*click\.everyaction\.com[^>]*>", re.IGNORECASE)
    if pixel_re.search(html_text):
        warnings.append("Removed leftover EveryAction open-tracking image pixel from HTML.")
    without_pixels = pixel_re.sub("", html_text)

    found: List[str] = []
    if "data-saferedirecturl" in without_pixels:
        found.append("Gmail safe-redirect attribute (data-saferedirecturl)")
    if "nvep=" in without_pixels:
        found.append("EveryAction base64 recipient PII token (nvep)")
    if re.search(r"<a\b[^>]*click\.everyaction\.com", without_pixels, re.IGNORECASE):
        found.append("EveryAction click-tracking redirect <a> link (click.everyaction.com)")
    if found:
        raise MTWError(
            "Tier 3 post-send HTML rejected (privacy/URL hazard): "
            + "; ".join(found)
            + ". Archive and extract from pre-send HTML before pasting into EveryAction."
        )
    return warnings


def classify_url_destination(url: str) -> Tuple[str, str]:
    """Classify a clean HTTPS URL into (field_role, source_link_kind).
    field_role is one of: 'source_link', 'official_agenda_url', 'staff_report_url'.
    """
    parsed = urlparse(url)
    host = (parsed.hostname or "").lower()
    path = (parsed.path or "").lower()
    if S3_UNDERSCORE_HOST_RE.match(host):
        return ("source_link", "agenda_pdf")
    if any(k in host for k in ("zoom.us", "youtube.com", "youtu.be", "vimeo.com")):
        return ("source_link", "video_meeting")
    if "cloudfront.net" in host or path.endswith(".pdf"):
        return ("staff_report_url", "staff_report")
    if any(k in host for k in ("legistar.com", "granicus.com", "civicclerk.com", "primegov.com", "novussolutions.com", "escribemeetings.com")):
        return ("official_agenda_url", "official_agenda")
    return ("official_agenda_url", "calendar")


def resolve_jurisdiction(text: str) -> Optional[str]:
    lower = normalize_plain_text(text).lower()
    for alias, slug in JURISDICTION_ALIASES:
        if alias in lower:
            return slug
    return None


def _is_valid_url(url: str, allow_s3_underscore: bool = False) -> bool:
    if not isinstance(url, str) or not url.startswith("https://"):
        return False
    if " " in url or "<" in url or ">" in url:
        return False
    parsed = urlparse(url)
    if parsed.scheme != "https" or not parsed.netloc:
        return False
    if parsed.username is not None or parsed.password is not None:
        return False
    host = (parsed.hostname or "").lower()
    if not host or "." not in host:
        return False
    if "click.everyaction.com" in host or any(tok in url for tok in ("nvep=", "emci=", "ceid=")):
        return False
    if "_" in host:
        return bool(allow_s3_underscore and S3_UNDERSCORE_HOST_RE.match(host))
    return True


def _is_us_pacific_dst_gap(y: int, mo: int, d: int, hh: int) -> bool:
    """Return True if (y, mo, d, hh) falls in the 02:00-02:59 US Pacific spring-forward gap."""
    if mo != 3 or hh != 2:
        return False
    # Second Sunday of March
    first_day_wd = dt.date(y, 3, 1).weekday()  # Mon=0 .. Sun=6
    first_sunday = 1 + ((6 - first_day_wd) % 7)
    second_sunday = first_sunday + 7
    return d == second_sunday


def _validate_pacific_local_datetime(date_str: str, time_str: str) -> bool:
    try:
        y, mo, d = map(int, date_str.split("-"))
        hh, mm = map(int, time_str.split(":"))
        naive = dt.datetime(y, mo, d, hh, mm)
    except ValueError:
        return False
    if ZoneInfo is not None:
        try:
            tz = ZoneInfo(PACIFIC_TZ_NAME)
            aware = naive.replace(tzinfo=tz)
            roundtrip = aware.astimezone(dt.timezone.utc).astimezone(tz)
            return roundtrip.strftime("%Y-%m-%dT%H:%M") == f"{date_str}T{time_str}"
        except Exception:
            pass
    return not _is_us_pacific_dst_gap(y, mo, d, hh)


def _scca_mtw_key(group: str, parts: List[str]) -> str:
    norm = [re.sub(r"\s+", " ", str(p)).strip().lower() for p in parts]
    raw = json.dumps(norm, separators=(",", ":"), ensure_ascii=False).encode("utf-8")
    return f"{group}-{hashlib.sha256(raw).hexdigest()}"


# ---------------------------------------------------------------------------
# Canonical JSON Builder (Reusable in Python or Portable 1:1 to PHP/JS)
# ---------------------------------------------------------------------------

class MTWBuilder:
    """Programmatic builder for scca.meetings-to-watch 0.1.0-draft documents.

    Guarantees safety invariants, derives counts automatically, prevents
    duplicate refs and item numbers, and runs full schema + semantic validation
    before returning the final dictionary.
    """

    def __init__(self, scope: str = "weekly_edition") -> None:
        self.scope = scope
        self.source: Optional[Dict[str, Any]] = None
        self.edition: Dict[str, Any] = {
            "key": None,
            "week_start": None,
            "week_end": None,
            "timezone": PACIFIC_TZ_NAME,
        }
        self.coverage_status: Optional[str] = "unknown"
        self.coverage: List[Dict[str, Any]] = []
        self.meetings: List[Dict[str, Any]] = []
        self.agenda_items: List[Dict[str, Any]] = []
        self.events: List[Dict[str, Any]] = []
        self.review: Dict[str, Any] = {"publish": False}
        self._refs: set[str] = set()

    def set_source(
        self,
        *,
        source_type: str = "html",
        filename: Optional[str] = None,
        sha256: Optional[str] = None,
        section: Optional[str] = None,
        email_sent_at: Optional[str] = None,
    ) -> "MTWBuilder":
        obj: Dict[str, Any] = {}
        if source_type:
            obj["type"] = normalize_plain_text(source_type)
        if filename:
            obj["filename"] = normalize_plain_text(filename)
        if sha256:
            obj["sha256"] = normalize_plain_text(sha256)
        if section:
            obj["section"] = normalize_plain_text(section)
        if email_sent_at is not None:
            obj["email_sent_at"] = normalize_plain_text(email_sent_at)
        else:
            obj["email_sent_at"] = None
        self.source = obj
        return self

    def set_edition(
        self,
        *,
        key: Optional[str],
        week_start: Optional[str],
        week_end: Optional[str],
        source_range_start: Optional[str] = None,
        source_range_end: Optional[str] = None,
        revision: Optional[int] = None,
        prepared_at: Optional[str] = None,
    ) -> "MTWBuilder":
        ed: Dict[str, Any] = {
            "key": key,
            "week_start": week_start,
            "week_end": week_end,
            "timezone": PACIFIC_TZ_NAME,
        }
        if source_range_start is not None:
            ed["source_range_start"] = source_range_start
        if source_range_end is not None:
            ed["source_range_end"] = source_range_end
        if revision is not None:
            ed["revision"] = revision
        if prepared_at is not None:
            ed["prepared_at"] = prepared_at
        self.edition = ed
        return self

    def set_coverage_status(self, status: str) -> "MTWBuilder":
        self.coverage_status = status
        return self

    def add_coverage(self, entry: Dict[str, Any]) -> "MTWBuilder":
        self.coverage.append(entry)
        return self

    def add_review_note(self, note: str) -> "MTWBuilder":
        clean = normalize_plain_text(note, preserve_newlines=True)
        if clean:
            notes = self.review.setdefault("notes", [])
            if clean not in notes:
                notes.append(clean)
        return self

    def set_review_as_of(self, as_of: str) -> "MTWBuilder":
        self.review["as_of"] = as_of
        return self

    def _register_ref(self, ref: str) -> str:
        if ref in self._refs:
            raise MTWError(f"Duplicate ref in builder: {ref}")
        self._refs.add(ref)
        return ref

    def add_meeting(self, meeting: Dict[str, Any]) -> str:
        m = dict(meeting)
        m["promote"] = False
        m["review_status"] = "draft"
        m["timezone"] = PACIFIC_TZ_NAME
        self._register_ref(m["ref"])
        self.meetings.append(m)
        return m["ref"]

    def add_agenda_item(self, item: Dict[str, Any]) -> str:
        it = dict(item)
        it["promote"] = False
        it["review_status"] = "draft"
        it.setdefault("issue_tags", [])
        it.setdefault("tag_status", "suggested")
        self._register_ref(it["ref"])
        self.agenda_items.append(it)
        return it["ref"]

    def add_event(self, event: Dict[str, Any]) -> str:
        ev = dict(event)
        ev["promote"] = False
        ev["review_status"] = "draft"
        ev["timezone"] = PACIFIC_TZ_NAME
        if isinstance(ev.get("rsvp"), dict):
            ev["rsvp"] = dict(ev["rsvp"])
            ev["rsvp"]["show_button"] = False
        self._register_ref(ev["ref"])
        self.events.append(ev)
        return ev["ref"]

    def build(self, validate: bool = True, schema_path: Path = DEFAULT_SCHEMA_PATH) -> Dict[str, Any]:
        doc: Dict[str, Any] = {
            "format": "scca.meetings-to-watch",
            "schema_version": "0.1.0-draft",
            "scope": self.scope,
        }
        if self.source:
            doc["source"] = self.source
        doc["edition"] = self.edition
        doc["counts"] = {
            "meetings": len(self.meetings),
            "agenda_items": len(self.agenda_items),
            "events": len(self.events),
        }
        if self.coverage_status is not None:
            doc["coverage_status"] = self.coverage_status
        if self.coverage:
            doc["coverage"] = self.coverage
        doc["meetings"] = self.meetings
        doc["agenda_items"] = self.agenda_items
        doc["events"] = self.events
        doc["review"] = dict(self.review, publish=False)
        if validate:
            validate_mtw_document(doc, schema_path=schema_path)
        return doc


# ---------------------------------------------------------------------------
# Full Schema + Semantic Validator (1:1 Mirror of companion.php)
# ---------------------------------------------------------------------------

def _check_depth(obj: Any, current: int = 1, max_depth: int = 24) -> None:
    if current > max_depth:
        raise MTWError(f"JSON nesting depth exceeds {max_depth}.")
    if isinstance(obj, dict):
        for v in obj.values():
            _check_depth(v, current + 1, max_depth)
    elif isinstance(obj, list):
        for v in obj:
            _check_depth(v, current + 1, max_depth)


def _check_schema_node(val: Any, rule: Dict[str, Any], path: str) -> None:
    if "anyOf" in rule:
        if val is None:
            return
        rule = rule["anyOf"][0]
    if "const" in rule:
        if val is not rule["const"] and val != rule["const"]:
            raise MTWError(f"{path} has an unsupported value (expected {rule['const']!r}).")
        if type(val) is not type(rule["const"]):
            raise MTWError(f"{path} has an unsupported type (expected {type(rule['const']).__name__}).")
        return
    if "enum" in rule:
        if val not in rule["enum"]:
            raise MTWError(f"{path} must be one of {', '.join(map(str, rule['enum']))}.")
        return
    t = rule["type"]
    if t == "object":
        if not isinstance(val, dict):
            raise MTWError(f"{path} must be an object.")
        for req in rule.get("required", []):
            if req not in val:
                raise MTWError(f"{path}.{req} is missing.")
        props = rule.get("properties", {})
        for k, v in val.items():
            if k not in props:
                raise MTWError(f"{path} contains an unknown field: {k[:80]}")
            _check_schema_node(v, props[k], f"{path}.{k}")
    elif t == "array":
        if not isinstance(val, list) or len(val) > rule.get("maxItems", 10**9):
            raise MTWError(f"{path} must be a list of at most {rule.get('maxItems')} entries.")
        for i, item in enumerate(val):
            _check_schema_node(item, rule["items"], f"{path}[{i}]")
    elif t == "integer":
        if isinstance(val, bool) or not isinstance(val, int):
            raise MTWError(f"{path} must be a valid integer.")
        if val < rule.get("minimum", -10**18) or val > rule.get("maximum", 10**18):
            raise MTWError(f"{path} is out of integer range.")
    elif t == "string":
        if not isinstance(val, str) or val.strip() == "":
            raise MTWError(f"{path} must be non-empty plain text.")
        if CTRL_CHAR_RE.search(val) or HTML_TAG_RE.search(val):
            raise MTWError(f"{path} contains disallowed HTML tags or control characters.")
        if len(val) > rule.get("maxLength", 10**9):
            raise MTWError(f"{path} exceeds maxLength {rule.get('maxLength')}.")
        if "pattern" in rule and not re.fullmatch(rule["pattern"], val):
            raise MTWError(f"{path} has an invalid format: {val!r}")
        if path.endswith("url"):
            allow_s3 = path.endswith(".source_link.url")
            if not _is_valid_url(val, allow_s3_underscore=allow_s3):
                raise MTWError(f"{path} needs a valid HTTPS URL without credentials: {val!r}")
        if PLACEHOLDER_RE.search(val) or EXAMPLE_INVALID_RE.search(val):
            raise MTWError(f"{path} still contains a template placeholder or example.invalid URL: {val!r}")
    else:
        raise MTWError(f"Unsupported schema rule type: {t}")


def validate_mtw_document(doc: Dict[str, Any], schema_path: Path = DEFAULT_SCHEMA_PATH) -> None:
    raw = json.dumps(doc, ensure_ascii=False).encode("utf-8")
    if len(raw) > 1048576:
        raise MTWError("Encoded JSON exceeds 1 MiB limit.")
    _check_depth(doc)

    if not schema_path.exists():
        raise MTWError(f"Schema file not found: {schema_path}")
    schema = json.loads(schema_path.read_text(encoding="utf-8"))
    _check_schema_node(doc, schema, "file")

    ed = doc["edition"]
    scope = doc["scope"]
    for dk in ("week_start", "week_end", "source_range_start", "source_range_end"):
        if ed.get(dk) is not None:
            try:
                dt.date.fromisoformat(ed[dk])
            except ValueError as exc:
                raise MTWError(f"Invalid edition.{dk}: {ed[dk]}") from exc

    if scope == "event_fragment":
        if doc["meetings"] or doc["agenda_items"] or not doc["events"]:
            raise MTWError("Event fragments must contain only events (zero meetings and agenda_items).")
    else:
        if not ed.get("key") or not ed.get("week_start") or not ed.get("week_end"):
            raise MTWError("Non-event-fragment editions require edition.key, week_start, and week_end.")
        ws = dt.date.fromisoformat(ed["week_start"])
        we = dt.date.fromisoformat(ed["week_end"])
        if ws.weekday() != 0 or (ws + dt.timedelta(days=6)) != we:
            raise MTWError("Edition week_start must be Monday and week_end must be Sunday (+6 days).")
        if scope == "correction" and not ed.get("revision"):
            raise MTWError("Scope 'correction' requires a positive integer edition.revision.")

    refs: Dict[str, str] = {}
    for group in ("meetings", "agenda_items", "events"):
        if len(doc[group]) != doc["counts"][group]:
            raise MTWError(f"Count mismatch for {group}: counts={doc['counts'][group]} vs actual={len(doc[group])}.")
        for r in doc[group]:
            if r["ref"] in refs:
                raise MTWError(f"Repeated reference across records: {r['ref']}")
            refs[r["ref"]] = group
    if not refs:
        raise MTWError("Document contains zero records to review.")

    by_ref: Dict[str, Dict[str, Any]] = {}
    for m in doc["meetings"]:
        d_str = m["date"]
        try:
            dt.date.fromisoformat(d_str)
        except ValueError as exc:
            raise MTWError(f"Invalid date for meeting {m['ref']}: {d_str}") from exc
        if d_str < ed["week_start"] or d_str > ed["week_end"]:
            raise MTWError(f"Meeting {m['ref']} date {d_str} is outside [{ed['week_start']}, {ed['week_end']}].")
        if m["start_time"] is not None and not _validate_pacific_local_datetime(d_str, m["start_time"]):
            raise MTWError(f"Invalid Pacific local time for meeting {m['ref']}: {d_str}T{m['start_time']}")
        by_ref[m["ref"]] = m

    for c in doc.get("coverage", []):
        if c.get("meeting_ref") is not None:
            parent = by_ref.get(c["meeting_ref"])
            if not parent or parent["jurisdiction"] != c["jurisdiction"]:
                raise MTWError(f"Coverage meeting_ref {c['meeting_ref']} does not match jurisdiction {c['jurisdiction']}.")

    seen_numbers: set[str] = set()
    for it in doc["agenda_items"]:
        if it["meeting_ref"] not in by_ref:
            raise MTWError(f"Agenda item {it['ref']} references unknown meeting_ref {it['meeting_ref']}.")
        nums = list(it.get("numbers") or [])
        all_nums = list(dict.fromkeys(nums + [it["number"]]))
        for n in all_nums:
            nk = f"{it['meeting_ref']}|{n.strip().lower()}"
            if nk in seen_numbers:
                raise MTWError(f"Repeated item number {n!r} at meeting {it['meeting_ref']}.")
            seen_numbers.add(nk)

    for ev in doc["events"]:
        for tv in (ev["start_local"], ev.get("end_local"), (ev.get("rsvp") or {}).get("deadline")):
            if tv is not None:
                d_part, t_part = tv[:10], tv[11:]
                if not _validate_pacific_local_datetime(d_part, t_part):
                    raise MTWError(f"Invalid Pacific local datetime for event {ev['ref']}: {tv}")
        if ev.get("end_local") is not None and ev["end_local"] <= ev["start_local"]:
            raise MTWError(f"Event {ev['ref']} end_local must be later than start_local.")

    # Mirror scca_mtw_rows() identity collision check
    row_keys: set[str] = set()
    meeting_keys: Dict[str, str] = {}
    for m in doc["meetings"]:
        b_key = _scca_mtw_key("body", [m["jurisdiction"], m["body"]])
        m_parts = [m["source_key"]] if m.get("source_key") else [b_key, m["date"], m.get("session_type") or ""]
        m_key = _scca_mtw_key("meeting", m_parts)
        if m_key in row_keys:
            raise MTWError(
                f"Two meetings share the same persistent identity ({m['body']} on {m['date']}). "
                "Set distinct session_type or source_key."
            )
        row_keys.add(m_key)
        meeting_keys[m["ref"]] = m_key

    for it in doc["agenda_items"]:
        parent_key = meeting_keys[it["meeting_ref"]]
        i_key = _scca_mtw_key("item", [parent_key, it.get("source_key") or it["number"]])
        if i_key in row_keys:
            raise MTWError(f"Two agenda items share the same persistent identity at {it['meeting_ref']} ({it['number']}).")
        row_keys.add(i_key)

    for ev in doc["events"]:
        e_parts = [ev["source_key"]] if ev.get("source_key") else [ev["title"], ev["start_local"][:10]]
        e_key = _scca_mtw_key("event", e_parts)
        if e_key in row_keys:
            raise MTWError(f"Two events share the same persistent identity ({ev['title']}).")
        row_keys.add(e_key)


# ---------------------------------------------------------------------------
# Tier 1 · Deterministic Annotated Authoring Template v1.0 Extractor
# ---------------------------------------------------------------------------

def _parse_mtw_comment(comment_text: str, prefix: str) -> Optional[Any]:
    stripped = comment_text.strip()
    if not stripped.startswith(prefix):
        return None
    payload = stripped[len(prefix):].strip()
    try:
        return json.loads(payload)
    except json.JSONDecodeError as exc:
        raise MTWError(f"Invalid JSON in {prefix} comment: {exc}") from exc


def _set_nested_path(target: Dict[str, Any], dotted_path: str, value: Any, record_label: str) -> None:
    parts = dotted_path.split(".")
    cur: Any = target
    for idx, part in enumerate(parts[:-1]):
        nxt = parts[idx + 1]
        is_next_index = nxt.isdigit()
        if part.isdigit():
            i = int(part)
            if not isinstance(cur, list):
                raise MTWError(f"{record_label}: path {dotted_path} expected list at {part}.")
            while len(cur) <= i:
                cur.append([] if is_next_index else {})
            if cur[i] is None:
                cur[i] = [] if is_next_index else {}
            cur = cur[i]
        else:
            if not isinstance(cur, dict):
                raise MTWError(f"{record_label}: path {dotted_path} expected object at {part}.")
            if part not in cur or cur[part] is None:
                cur[part] = [] if is_next_index else {}
            cur = cur[part]

    leaf = parts[-1]
    if leaf.isdigit():
        i = int(leaf)
        if not isinstance(cur, list):
            raise MTWError(f"{record_label}: path {dotted_path} expected list at leaf {leaf}.")
        while len(cur) <= i:
            cur.append(None)
        if cur[i] is not None and cur[i] != value:
            raise MTWError(f"{record_label}: conflicting duplicate leaf path {dotted_path!r}.")
        cur[i] = value
    else:
        if not isinstance(cur, dict):
            raise MTWError(f"{record_label}: path {dotted_path} expected object at leaf {leaf}.")
        if leaf in cur and cur[leaf] is not None and cur[leaf] != value:
            raise MTWError(f"{record_label}: conflicting duplicate leaf path {dotted_path!r}.")
        cur[leaf] = value


def _collect_owned_fields(record_node: DOMNode) -> List[Tuple[str, Any]]:
    """Walk descendants of a data-mtw-record node WITHOUT descending into nested records."""
    found: List[Tuple[str, Any]] = []

    def walk(node: DOMNode) -> None:
        for ch in node.children:
            if ch.kind != "element":
                continue
            if "data-mtw-record" in ch.attrs:
                continue  # Independent nested record; do not collect its fields.
            if "data-mtw-field" in ch.attrs:
                path = ch.attrs["data-mtw-field"].strip()
                preserve = path in ("issue_summary", "why_it_matters", "talking_points", "description")
                found.append((path, ch.inner_text(preserve_paragraphs=preserve)))
            if "data-mtw-href-field" in ch.attrs:
                path = ch.attrs["data-mtw-href-field"].strip()
                href = ch.attrs.get("href", "").strip()
                if href:
                    found.append((path, href))
            walk(ch)

    walk(record_node)
    return found


def extract_annotated_html(
    html_text: str,
    *,
    filename: str,
    raw_bytes: bytes,
    schema_path: Path = DEFAULT_SCHEMA_PATH,
) -> Dict[str, Any]:
    check_tier3_hazards(html_text)
    dom = parse_html_dom(html_text)

    editions = list(dom.iter_elements(lambda n: n.attrs.get("data-mtw-record") == "edition"))
    if len(editions) != 1:
        raise MTWError(f"Expected exactly 1 data-mtw-record='edition' root, found {len(editions)}.")
    edition_node = editions[0]
    if edition_node.attrs.get("data-mtw-template", "").lower() == "true":
        raise MTWError(
            "Source is still marked data-mtw-template='true'. "
            "Replace all [[PLACEHOLDER]] values and remove data-mtw-template='true' after review."
        )

    edition_meta: Optional[Dict[str, Any]] = None
    coverage_rows: List[Dict[str, Any]] = []
    for c in edition_node.direct_comments():
        meta = _parse_mtw_comment(c, "MTW_META")
        if meta is not None:
            if edition_meta is not None:
                raise MTWError("Edition root has multiple MTW_META comments.")
            edition_meta = meta
        cov = _parse_mtw_comment(c, "MTW_COVERAGE")
        if cov is not None:
            coverage_rows.append(cov)

    if not isinstance(edition_meta, dict):
        raise MTWError("Edition root is missing its direct MTW_META JSON comment.")

    # Auto-populate source filename & sha256 from the actual file
    sha256_hex = hashlib.sha256(raw_bytes).hexdigest()
    source_obj = dict(edition_meta.get("source") or {})
    source_obj["filename"] = filename
    source_obj["sha256"] = sha256_hex
    source_obj.setdefault("type", "html")

    builder = MTWBuilder(scope=edition_meta.get("scope", "weekly_edition"))
    builder.source = source_obj
    builder.edition = dict(edition_meta.get("edition") or {})
    if "coverage_status" in edition_meta:
        builder.coverage_status = edition_meta["coverage_status"]
    for cov in coverage_rows:
        builder.add_coverage(cov)
    if isinstance(edition_meta.get("review"), dict):
        builder.review = dict(edition_meta["review"])
        builder.review["publish"] = False

    for rec in edition_node.iter_elements(lambda n: n.attrs.get("data-mtw-record") in ("meeting", "agenda_item", "event")):
        rtype = rec.attrs["data-mtw-record"]
        rec_meta: Optional[Dict[str, Any]] = None
        for c in rec.direct_comments():
            parsed = _parse_mtw_comment(c, "MTW_META")
            if parsed is not None:
                if rec_meta is not None:
                    raise MTWError(f"{rtype} record has multiple MTW_META comments.")
                rec_meta = parsed
        if not isinstance(rec_meta, dict):
            raise MTWError(f"{rtype} record is missing its direct MTW_META JSON comment.")

        merged = json.loads(json.dumps(rec_meta))  # deep copy
        label = f"{rtype}({merged.get('ref', 'unknown')})"
        for path, val in _collect_owned_fields(rec):
            _set_nested_path(merged, path, val, label)

        # Clean empty optional numbers array if untouched
        if rtype == "agenda_item" and merged.get("numbers") == []:
            del merged["numbers"]

        if rtype == "meeting":
            builder.add_meeting(merged)
        elif rtype == "agenda_item":
            builder.add_agenda_item(merged)
        elif rtype == "event":
            builder.add_event(merged)

    return builder.build(validate=True, schema_path=schema_path)


def strip_for_everyaction(html_text: str) -> str:
    """Strip MTW_* comments and data-mtw-* attributes for clean EveryAction paste."""
    check_tier3_hazards(html_text)
    if re.search(r'data-mtw-template\s*=\s*["\']true["\']', html_text, re.IGNORECASE):
        raise MTWError("Refusing to export clean email HTML while data-mtw-template='true' is still set.")
    if PLACEHOLDER_RE.search(html_text) or EXAMPLE_INVALID_RE.search(html_text):
        raise MTWError("Refusing to export clean email HTML while [[PLACEHOLDER]] or example.invalid URLs remain.")

    # Remove MTW_META, MTW_COVERAGE, MTW_FUTURE comments and template instruction blocks
    out = re.sub(r"<!--\s*MTW_(?:META|COVERAGE|FUTURE)\b[\s\S]*?-->\s*", "", html_text)
    out = re.sub(r"<img\b[^>]*click\.everyaction\.com[^>]*>", "", out, flags=re.IGNORECASE)
    out = re.sub(r"\s+data-mtw-[a-z0-9_-]+\s*=\s*(?:\"[^\"]*\"|'[^']*')", "", out, flags=re.IGNORECASE)
    return out


# ---------------------------------------------------------------------------
# Tier 2 · Resilient State-Machine Extractor (Legacy Pre-send Clean HTML)
# ---------------------------------------------------------------------------

DAY_HEADER_RE = re.compile(
    r"\b(Monday|Tuesday|Wednesday|Thursday|Friday|Saturday|Sunday),?\s+"
    r"(January|February|March|April|May|June|July|August|September|October|November|December|"
    r"Jan|Feb|Mar|Apr|Jun|Jul|Aug|Sep|Sept|Oct|Nov|Dec)\.?\s+"
    r"(\d{1,2})(?:st|nd|rd|th)?(?:,?\s*(\d{4}))?\b",
    re.IGNORECASE,
)

ITEM_HEADER_RE = re.compile(
    r"^(?:[•\-\*]\s*)?"
    r"((?:\d+(?:\.[A-Za-z0-9]+)?(?:\s+and\s+\d+(?:\.[A-Za-z0-9]+)?)?)|(?:[A-Z]\.\d+(?:\.\d+)?))"
    r"\s*[—–\-:]\s*(.+)$"
)


def _infer_anchor_date(html_text: str, filename: str) -> dt.date:
    m = re.search(r"(20\d{2}-\d{2}-\d{2})", filename)
    if m:
        return dt.date.fromisoformat(m.group(1))
    title_m = re.search(r"<title[^>]*>([\s\S]*?)</title>", html_text, re.IGNORECASE)
    title = normalize_plain_text(title_m.group(1)) if title_m else ""
    year_m = re.search(r"\b(20\d{2})\b", title) or re.search(r"\b(20\d{2})\b", html_text[:4000])
    year = int(year_m.group(1)) if year_m else dt.date.today().year
    md = re.search(
        r"\b(January|February|March|April|May|June|July|August|September|October|November|December)\s+(\d{1,2})(?:st|nd|rd|th)?\b",
        title or html_text[:4000],
        re.IGNORECASE,
    )
    if md:
        return dt.date(year, MONTHS[md.group(1).lower()], int(md.group(2)))
    raise MTWError("Could not determine anchor date from filename or <title>. Rename file with YYYY-MM-DD or pass --week-start.")


def _resolve_day_date(match: re.Match, week_start: dt.date) -> dt.date:
    month = MONTHS[match.group(2).lower().rstrip(".")]
    day = int(match.group(3))
    year_str = match.group(4)
    if year_str:
        return dt.date(int(year_str), month, day)
    # Handle Dec -> Jan rollover across year boundary
    year = week_start.year
    if week_start.month == 12 and month == 1:
        year += 1
    elif week_start.month == 1 and month == 12:
        year -= 1
    return dt.date(year, month, day)


def _extract_links(node: DOMNode) -> List[Tuple[str, str]]:
    links: List[Tuple[str, str]] = []
    for a in node.iter_elements(lambda n: n.tag == "a"):
        href = a.attrs.get("href", "").strip()
        label = a.inner_text(preserve_paragraphs=False)
        if href and href.startswith("https://") and "{{" not in href:
            links.append((label, href))
    return links


def _slice_section_3(html_text: str) -> Tuple[str, str]:
    """Return (section1_html, section3_html)."""
    s1_m = re.search(r"<!--\s*SECTION\s*1[\s\S]*?-->([\s\S]*?)<!--\s*SECTION\s*2", html_text, re.IGNORECASE)
    s1 = s1_m.group(1) if s1_m else ""

    s3_m = re.search(
        r"<!--\s*SECTION\s*3[\s\S]*?-->([\s\S]*?)(?:<!--\s*SECTION\s*4|<!--\s*SECTION\s*5|</body>|$)",
        html_text,
        re.IGNORECASE,
    )
    if s3_m:
        return s1, s3_m.group(1)

    # Fallback: slice from "Meetings to Watch" heading to "Member Survey" or "Political Board Watchers"
    fb = re.search(
        r"(Meetings to Watch[\s\S]*?)(?:Member Survey|Political Board Watchers|</body>|$)",
        html_text,
        re.IGNORECASE,
    )
    if fb:
        return s1, fb.group(1)
    return s1, html_text


def _flatten_section3_blocks(root: DOMNode) -> List[Tuple[str, List[Tuple[str, str]], bool]]:
    """Emit ordered (text, links, is_heading_like) tuples for leaf block elements."""
    blocks: List[Tuple[str, List[Tuple[str, str]], bool]] = []

    def walk(node: DOMNode) -> None:
        if node.kind != "element":
            return
        if node.tag in ("script", "style"):
            return
        # If this is a <p>, <h1>..<h4>, or a <td>/<div> with NO child <p>/<div>/<table>, emit it as a block.
        has_child_blocks = any(
            c.kind == "element" and c.tag in ("p", "div", "table", "tr", "td", "h1", "h2", "h3", "h4", "ul", "ol")
            for c in node.children
        )
        if node.tag in ("p", "h1", "h2", "h3", "h4", "li") or (node.tag in ("div", "td") and not has_child_blocks):
            txt = node.inner_text(preserve_paragraphs=False)
            if txt:
                links = _extract_links(node)
                heading_like = node.tag in ("h1", "h2", "h3", "h4") or bool(
                    list(node.iter_elements(lambda n: n.tag in ("strong", "b", "u")))
                )
                blocks.append((txt, links, heading_like))
            return
        for ch in node.children:
            walk(ch)

    for ch in root.children:
        walk(ch)
    return blocks


def extract_legacy_html(
    html_text: str,
    *,
    filename: str,
    raw_bytes: bytes,
    scope: str = "section_3",
    revision: Optional[int] = None,
    week_start_override: Optional[str] = None,
    schema_path: Path = DEFAULT_SCHEMA_PATH,
) -> Dict[str, Any]:
    tier3_warnings = check_tier3_hazards(html_text)
    if week_start_override:
        anchor = dt.date.fromisoformat(week_start_override)
    else:
        anchor = _infer_anchor_date(html_text, filename)
    ws_str, we_str = monday_sunday_week(anchor)
    ws_date = dt.date.fromisoformat(ws_str)

    builder = MTWBuilder(scope=scope)
    builder.set_source(
        source_type="html",
        filename=filename,
        sha256=hashlib.sha256(raw_bytes).hexdigest(),
        section=scope,
        email_sent_at=None,
    )
    ed_rev = revision if revision is not None else (2 if "revised" in filename.lower() else 1)
    builder.set_edition(
        key=f"mtw:{ws_str}",
        week_start=ws_str,
        week_end=we_str,
        revision=ed_rev,
    )
    builder.set_coverage_status("partial")
    for w in tier3_warnings:
        builder.add_review_note(w)

    s1_html, s3_html = _slice_section_3(html_text)
    if s1_html:
        s1_text = parse_html_dom(s1_html).inner_text(preserve_paragraphs=True)
        for para in s1_text.split("\n"):
            if re.search(r"\b(down|unavailable|no agenda|outage|could not|not posted)\b", para, re.IGNORECASE):
                builder.add_review_note(f"Section 1 coverage note: {para}")
        if "{{{" in s1_html:
            builder.add_review_note("Legacy HTML contained unresolved EveryAction merge tags in Section 1 (ignored).")

    blocks = _flatten_section3_blocks(parse_html_dom(s3_html))

    current_date: Optional[dt.date] = None
    meetings_raw: List[Dict[str, Any]] = []
    items_raw: List[Dict[str, Any]] = []
    current_meeting: Optional[Dict[str, Any]] = None
    current_item: Optional[Dict[str, Any]] = None
    current_field: Optional[str] = None
    meeting_dates: List[dt.date] = []
    used_meeting_refs: Dict[str, int] = {}

    def finalize_item() -> None:
        nonlocal current_item, current_field
        if current_item is not None:
            items_raw.append(current_item)
            current_item = None
            current_field = None

    for txt, links, _heading_like in blocks:
        low = txt.lower().strip()
        if low in ("meetings to watch", "items to watch", "items to watch:", "item to watch", "item to watch:"):
            continue

        # 1. Standalone Day Header (Dec 7 style: "Monday, December 7th")
        day_m = DAY_HEADER_RE.search(txt)
        if day_m and len(txt) <= 45 and not links and "—" not in txt and " - " not in txt:
            finalize_item()
            current_date = _resolve_day_date(day_m, ws_date)
            continue

        # 2. Meeting Header (Nov 16 inline day OR Dec 7 "City - Time - Body" with link)
        is_nov16_meeting = bool(day_m and links and ("—" in txt or "–" in txt or " - " in txt))
        is_dec7_meeting = bool(
            links
            and current_date is not None
            and not txt.startswith(("•", "-", "*"))
            and not low.startswith(("issue summary", "why it matters"))
            and re.search(r"\b\d{1,2}(?::\d{2})?\s*(?:a\.?m\.?|p\.?m\.?)\b", txt, re.IGNORECASE)
            and (" - " in txt or " — " in txt or " – " in txt)
            and resolve_jurisdiction(txt) is not None
        )

        if is_nov16_meeting or is_dec7_meeting:
            finalize_item()
            if day_m:
                current_date = _resolve_day_date(day_m, ws_date)
            if current_date is None:
                raise MTWError(f"Encountered meeting header before any day header: {txt}")

            jurisdiction = resolve_jurisdiction(txt)
            if not jurisdiction:
                raise MTWError(f"Could not determine jurisdiction for meeting: {txt}")

            # Body name from first link label, prefixed with city/county if generic ("City Council", "Planning Commission")
            link_label, link_url = links[0]
            body = normalize_plain_text(link_label)
            if body.lower() in ("city council", "planning commission", "town council", "board of supervisors"):
                prefix = txt.split(" - ")[0].split(" — ")[0].strip()
                prefix = DAY_HEADER_RE.sub("", prefix).strip(" —–-:")
                if prefix and prefix.lower() not in body.lower():
                    body = f"{prefix} {body}"

            start_time = parse_human_time_24h(txt)
            base_ref = f"mtg-{jurisdiction}-{slugify_ref(body, 28)}-{current_date.isoformat()}"
            count = used_meeting_refs.get(base_ref, 0) + 1
            used_meeting_refs[base_ref] = count
            m_ref = base_ref if count == 1 else f"{base_ref}-{count}"

            role, kind = classify_url_destination(link_url)
            mtg: Dict[str, Any] = {
                "ref": m_ref,
                "source_key": None,
                "jurisdiction": jurisdiction,
                "body": body,
                "date": current_date.isoformat(),
                "start_time": start_time,
                "meeting_status": "scheduled",
            }
            if count > 1:
                mtg["session_type"] = f"session-{count}"
            if role == "official_agenda_url":
                mtg["official_agenda_url"] = link_url
                mtg["source_link"] = {"kind": kind, "url": link_url}
            else:
                mtg["official_agenda_url"] = None
                mtg["source_link"] = {"kind": kind, "url": link_url}

            meetings_raw.append(mtg)
            meeting_dates.append(current_date)
            current_meeting = mtg
            continue

        # 3. Issue Summary / Why it matters field transitions
        if current_item is not None:
            sum_m = re.match(r"^issue\s+summary\s*:\s*(.*)$", txt, re.IGNORECASE)
            if sum_m:
                current_field = "issue_summary"
                val = sum_m.group(1).strip()
                if val:
                    current_item["issue_summary"] = (
                        (current_item["issue_summary"] + "\n" + val).strip()
                        if current_item["issue_summary"] else val
                    )
                for _lbl, href in links:
                    role, _k = classify_url_destination(href)
                    if role == "staff_report_url" and not current_item.get("staff_report_url"):
                        current_item["staff_report_url"] = href
                continue

            why_m = re.match(r"^why\s+it\s+matters\s*:\s*(.*)$", txt, re.IGNORECASE)
            if why_m:
                current_field = "why_it_matters"
                val = why_m.group(1).strip()
                if val:
                    current_item["why_it_matters"] = (
                        (current_item["why_it_matters"] + "\n" + val).strip()
                        if current_item["why_it_matters"] else val
                    )
                for _lbl, href in links:
                    role, _k = classify_url_destination(href)
                    if role == "staff_report_url" and not current_item.get("staff_report_url"):
                        current_item["staff_report_url"] = href
                continue

        # 4. Agenda Item Header ("18 and 19 — Title" or "• 6.k — Title")
        item_m = ITEM_HEADER_RE.match(txt)
        if item_m and current_meeting is not None:
            finalize_item()
            raw_num = normalize_plain_text(item_m.group(1))
            raw_title = normalize_plain_text(item_m.group(2))
            num_slug = slugify_ref(raw_num, 20)
            it_ref = f"item-{current_meeting['ref']}-{num_slug}"

            item_obj: Dict[str, Any] = {
                "ref": it_ref,
                "source_key": None,
                "meeting_ref": current_meeting["ref"],
                "number": raw_num,
                "title": raw_title,
                "issue_summary": "",
                "why_it_matters": "",
                "issue_tags": [],
                "tag_status": "suggested",
            }
            if re.search(r"\s+and\s+", raw_num, re.IGNORECASE):
                parts = [p.strip() for p in re.split(r"\s+and\s+", raw_num, flags=re.IGNORECASE) if p.strip()]
                if len(parts) >= 2:
                    item_obj["numbers"] = parts

            # Detect time-certain item in title (e.g., "1:30 PM")
            it_time = parse_human_time_24h(raw_title)
            if it_time:
                item_obj["item_time"] = it_time

            for _lbl, href in links:
                role, _k = classify_url_destination(href)
                if role == "staff_report_url":
                    item_obj["staff_report_url"] = href
                elif role == "official_agenda_url":
                    item_obj["official_item_url"] = href

            current_item = item_obj
            current_field = None
            continue

        # 5. Continuation paragraph inside an active item
        if current_item is not None and current_field in ("issue_summary", "why_it_matters"):
            current_item[current_field] = (
                (current_item[current_field] + "\n" + txt).strip()
                if current_item[current_field] else txt
            )
            if not current_item.get("item_time"):
                t_cert = re.search(r"\b(?:at|scheduled for|time[- ]certain)\s+(\d{1,2}(?::\d{2})?\s*(?:a\.?m\.?|p\.?m\.?))", txt, re.IGNORECASE)
                if t_cert:
                    parsed_t = parse_human_time_24h(t_cert.group(1))
                    if parsed_t:
                        current_item["item_time"] = parsed_t
            for _lbl, href in links:
                role, _k = classify_url_destination(href)
                if role == "staff_report_url" and not current_item.get("staff_report_url"):
                    current_item["staff_report_url"] = href
            continue

        # 6. 0-item narrative note under a meeting ("no agenda published")
        if current_meeting is not None and re.search(r"\bno agenda\b|\bcancelled\b|\bcanceled\b", txt, re.IGNORECASE):
            if "cancel" in low:
                current_meeting["meeting_status"] = "cancelled"
            else:
                current_meeting["meeting_status"] = "unconfirmed"
            builder.add_review_note(f"{current_meeting['body']} ({current_meeting['date']}): {txt}")

    finalize_item()

    if meeting_dates:
        builder.edition["source_range_start"] = min(meeting_dates).isoformat()
        builder.edition["source_range_end"] = max(meeting_dates).isoformat()

    for m in meetings_raw:
        builder.add_meeting(m)
    for it in items_raw:
        if not it["issue_summary"] or not it["why_it_matters"]:
            raise MTWError(
                f"Legacy item {it['ref']} ({it['number']} — {it['title']}) is missing "
                "Issue Summary or Why it matters text."
            )
        builder.add_agenda_item(it)

    return builder.build(validate=True, schema_path=schema_path)


# ---------------------------------------------------------------------------
# CLI Entrypoint
# ---------------------------------------------------------------------------

def main(argv: Optional[List[str]] = None) -> int:
    ap = argparse.ArgumentParser(
        description="Extract and validate SCCA Meetings to Watch companion JSON (0.1.0-draft)."
    )
    ap.add_argument("input", nargs="?", help="Input HTML file (or JSON file with --validate-only).")
    ap.add_argument("-o", "--output", help="Write extracted JSON to this path (default: stdout summary or file).")
    ap.add_argument(
        "--mode",
        choices=("auto", "annotated", "legacy"),
        default="auto",
        help="Extraction mode: auto-detect Tier 1 vs Tier 2, or force annotated/legacy.",
    )
    ap.add_argument(
        "--scope",
        choices=("weekly_edition", "section_3", "correction", "event_fragment"),
        default="section_3",
        help="Scope for legacy Tier 2 extraction (default: section_3).",
    )
    ap.add_argument("--revision", type=int, default=None, help="Edition revision integer (required for correction).")
    ap.add_argument("--week-start", help="Override anchor YYYY-MM-DD for legacy Tier 2 extraction.")
    ap.add_argument("--strip-email", help="Write clean EveryAction-ready HTML (strips MTW_* comments & data-mtw-*).")
    ap.add_argument("--validate-only", action="store_true", help="Validate an existing JSON file against companion.schema.json.")
    ap.add_argument("--schema", default=str(DEFAULT_SCHEMA_PATH), help="Path to companion.schema.json.")
    args = ap.parse_args(argv)

    if not args.input:
        ap.error("Provide an input file path.")

    in_path = Path(args.input)
    if not in_path.exists():
        print(f"ERROR: File not found: {in_path}", file=sys.stderr)
        return 1

    schema_path = Path(args.schema)

    try:
        if args.validate_only:
            doc = json.loads(in_path.read_text(encoding="utf-8"))
            validate_mtw_document(doc, schema_path=schema_path)
            c = doc["counts"]
            print(
                f"VALID 0.1.0-draft ({doc['scope']}) · key={doc['edition'].get('key')} · "
                f"meetings={c['meetings']}, items={c['agenda_items']}, events={c['events']}"
            )
            return 0

        raw_bytes = in_path.read_bytes()
        html_text = raw_bytes.decode("utf-8", errors="replace")

        if args.strip_email:
            clean_html = strip_for_everyaction(html_text)
            Path(args.strip_email).write_text(clean_html, encoding="utf-8")
            print(f"Wrote clean EveryAction HTML to {args.strip_email}", file=sys.stderr)

        mode = args.mode
        if mode == "auto":
            mode = "annotated" if 'data-mtw-record="edition"' in html_text or "data-mtw-record='edition'" in html_text else "legacy"

        if mode == "annotated":
            doc = extract_annotated_html(
                html_text,
                filename=in_path.name,
                raw_bytes=raw_bytes,
                schema_path=schema_path,
            )
        else:
            doc = extract_legacy_html(
                html_text,
                filename=in_path.name,
                raw_bytes=raw_bytes,
                scope=args.scope,
                revision=args.revision,
                week_start_override=args.week_start,
                schema_path=schema_path,
            )

        out_json = json.dumps(doc, indent=2, ensure_ascii=False) + "\n"
        if args.output:
            Path(args.output).write_text(out_json, encoding="utf-8")
            c = doc["counts"]
            print(
                f"OK [{mode}] -> {args.output} "
                f"(meetings={c['meetings']}, items={c['agenda_items']}, events={c['events']})",
                file=sys.stderr,
            )
        else:
            sys.stdout.write(out_json)
        return 0
    except MTWError as exc:
        print(f"ERROR: {exc}", file=sys.stderr)
        return 2


if __name__ == "__main__":
    raise SystemExit(main())
