# 30 | Weekly JSON Playbook: Creation, HTML Handling, Import & Processing

**Canonical baseline:** [00-canonical-baseline.md](00-canonical-baseline.md) · **Field dictionary:** [45-weekly-fields.md](45-weekly-fields.md) · **Vocabulary:** [44-vocabulary.md](44-vocabulary.md) · **Schema:** [companion.schema.json](../plugins/scca-site-core/companion.schema.json) · **Code:** [companion.php](../plugins/scca-site-core/companion.php), [companion-store.php](../plugins/scca-site-core/companion-store.php), [companion-admin.php](../plugins/scca-site-core/companion-admin.php)

**Active contract:** `format: "scca.meetings-to-watch"` · `schema_version: "0.1.0-draft"` · **Release pair:** `0.4.0-alpha.1`  
*(Per [00-canonical-baseline.md](00-canonical-baseline.md) §1 #6, any future `0.2.0-draft` triage/deadline schema and automated scrapers are deferred until after production cutover; see [54-post-cutover-phase-3-4-blueprint.md](54-post-cutover-phase-3-4-blueprint.md).)*

---

## Executive Summary

SCCA already prepares the weekly *Meetings to Watch* email with an LLM and sends it through EveryAction. Rather than asking WordPress to scrape brittle post-send email HTML — or asking staff to retype every agenda item twice — the launch workflow pairs the weekly email with a strict, plain-text **Weekly JSON** file (`0.1.0-draft`) imported privately into **Command Center → Weekly JSON**.

Across real SCCA email artifacts reviewed in December 2026 (Annotated Authoring Template v1.0, Nov 16 `CLEAN_SECTIONED.html`, Dec 7 initial + `REVISED.html`, and Oct 19–21 Gmail/EveryAction sent HTML), three architectural lessons stand out:

1. **Generate structured data *before* EveryAction, never *after*.** Post-send Gmail/EveryAction HTML destroys official government URLs behind `click.everyaction.com` redirect wrappers and embeds recipient PII (`nvep`, `ceid`, `emci`, `emdi`). It must **never** be used as an import source.
2. **Keep HTML parsing *outside* WordPress.** WordPress (`companion.php`) should only ever accept strict, schema-validated, plain-text JSON. Any HTML-to-JSON extraction belongs in the authoring workflow (dual-output LLM or a local deterministic CLI translator for the Annotated Template v1.0), keeping the WordPress plugin small, auditable, and immune to email-HTML edge cases.
3. **Design for revisions from day one.** Real weeks produce revised editions (e.g., Dec 7 → Dec 7 Revised added 5 new agenda items and expanded prose on 4 existing ones). The importer's exact-key-first matching, canonical digesting, and non-destructive `conflict` handling are built specifically to absorb revisions without ever overwriting staff edits.

---

## Part 1 · Best Practices for Weekly JSON Creation (`0.1.0-draft`)

### 1.1 Two Recommended Authoring Workflows

| Approach | How It Works | Best For |
|---|---|---|
| **Option A · Dual-Output LLM (Immediate)** | During the weekly drafting session, give the LLM one verified set of agenda notes and ask for **two outputs from the same source**: (1) the 5-section EveryAction HTML email and (2) the companion `0.1.0-draft` JSON file. Reconcile counts, dates, item numbers, and links across both before approval. | Fastest zero-tooling start right now. |
| **Option B · Template-First (Gold Standard)** | Author into the **Annotated Authoring Template v1.0** (`data-mtw-*` attributes + `<!-- MTW_META -->` / `<!-- MTW_COVERAGE -->` comments). Run a deterministic local translator to emit both (1) validated `0.1.0-draft` JSON and (2) stripped clean HTML for EveryAction. | Eliminates drift between email and website completely; guarantees 100% parity between what subscribers read and what WordPress imports. |

> **Rule:** Never ask a second LLM to "read the finished email and guess the JSON" as a routine workflow. Assemble the facts once and emit both artifacts from that single source.

### 1.2 Hard Rules Enforced by `companion.php` (Avoid the Top 10 Rejection Errors)

The WordPress parser (`scca_mtw_parse()` in [companion.php](../plugins/scca-site-core/companion.php)) validates both `companion.schema.json` and additional semantic rules. Every creator/translator must guarantee:

1. **Strict envelope & zero unknown keys:**
   - File size `<= 1 MiB`, JSON depth `<= 24`, `additionalProperties: false` everywhere (any stray key — including future `0.2.0-draft` `triage` objects — fails the entire upload).
   - Exact constants: `format: "scca.meetings-to-watch"`, `schema_version: "0.1.0-draft"`, `edition.timezone: "America/Los_Angeles"`, `review.publish: false`.
   - Array caps: `meetings <= 30`, `agenda_items <= 80`, `events <= 15`, `coverage <= 100`, `review.notes <= 30`.
   - `counts.{meetings, agenda_items, events}` must **exactly equal** the array lengths, and at least one record must exist across the three arrays.
2. **Plain text only — zero HTML tags:**
   - Every string must be non-empty when trimmed, have no control characters (`\x00-\x08`, `\x0B`, `\x0C`, `\x0E-\x1F`), and contain **no HTML tags** (`/<\/?[a-z][^>]*>/i` is rejected!).
   - Decode all HTML entities (`&amp;` → `&`, `&rsquo;` → `'`, `&mdash;` → `—`, `&nbsp;` → space) and strip `<strong>`, `<em>`, `<u>`, `<a>`, `<br>` before writing JSON.
   - Use plain newlines (`\n`) only where multi-paragraph text is needed (`issue_summary`, `why_it_matters`, `talking_points`, `description`).
3. **Monday–Sunday Pacific week & real calendar dates:**
   - For `weekly_edition`, `section_3`, and `correction`: `edition.key` is required (`^[a-zA-Z0-9][a-zA-Z0-9_.:-]*$`, e.g., `"2026-12-07"`), `edition.week_start` **must be a Monday**, and `edition.week_end` **must be the following Sunday** (`+6 days`).
   - Preserve narrower email heading ranges (e.g., Monday–Friday `2026-11-16` to `2026-11-20`) in `source_range_start` / `source_range_end`, **not** by shortening `week_end`.
   - Every `meetings[].date` must be a valid date inside `[week_start, week_end]`.
   - Every `start_time`, `item_time`, and `events[].start_local`/`end_local` must round-trip cleanly in `America/Los_Angeles` (catching DST spring-forward invalid local times).
   - **Unknown time = `null`, never `"00:00"`.** Putting `"00:00"` displays midnight on public pages and calendars.
4. **Unique file-local `ref`s and valid parent pointers:**
   - Every `ref` across `meetings`, `agenda_items`, and `events` must be globally unique within the file (`^[a-zA-Z0-9][a-zA-Z0-9_.:-]*$`, e.g., `mtg-petaluma-cc-2026-12-07`, `item-petaluma-cc-2026-12-07-6k`).
   - Every `agenda_items[].meeting_ref` must match a `meetings[].ref` in the same file.
   - Every `coverage[].meeting_ref` (when non-null) must resolve to a meeting with the **same** `jurisdiction`.
5. **Exact jurisdiction slugs & clean body names:**
   - `jurisdiction` must be one of the 10 locked enum values: `sonoma-county`, `cloverdale`, `cotati`, `healdsburg`, `petaluma`, `rohnert-park`, `santa-rosa`, `sebastopol`, `city-of-sonoma`, `windsor`.
   - Keep `body` names consistent across weeks (e.g., `"Santa Rosa City Council"`, `"Sonoma County Board of Supervisors"`, `"Petaluma Planning Commission"`), because `[jurisdiction, body]` is the persistent identity key for `scca_body`.
6. **Stable `source_key` and `session_type` discipline:**
   - File-local `ref`s and `start_time` are deliberately **excluded** from WordPress persistent keys so time changes do not create duplicate meetings.
   - If a body holds **two sessions on the same day** (e.g., a 3:00 PM Study Session and a 6:00 PM Regular Meeting), you **must** differentiate them with `session_type` (e.g., `"study-session"` vs. `"regular"`) or distinct `source_key`s — otherwise `scca_mtw_rows()` rejects the file as duplicate meeting identity.
   - Whenever an official portal ID exists (Legistar Event ID, Granicus clip/agenda ID), place a namespaced string in `source_key` (e.g., `"legistar:santa-rosa:4821"`). That survives date/time rescheduling and item renumbering.
7. **Agenda item numbers (single & combined):**
   - Always store `number` as a string to preserve letters, decimals, and leading zeros (`"6.k"`, `"7.G"`, `"14.3"`, `"04"`).
   - For combined write-ups (such as Nov 16's `"18 and 19"`), store the display label in `number` (e.g., `"18 and 19"`) and the individual numbers in `numbers: ["18", "19"]`.
   - All values across `number` and `numbers[]` must be **case-insensitively unique per `meeting_ref`**.
8. **URL hygiene & the narrow S3 underscore exception:**
   - Every URL field must be `https://` with no spaces, no angle brackets, and no embedded credentials (`user:pass@`).
   - **Important nuance:** Some Granicus attachments live on underscore S3 buckets (e.g., `https://granicus_production_attachments.s3.amazonaws.com/...`). PHP's `FILTER_VALIDATE_URL` rejects underscores in hostnames, so `companion.php` grants a **narrow exception ONLY on `meetings[].source_link.url`** matching `^[a-z0-9_]+\.s3\.amazonaws\.com$`.
   - Therefore, put underscore S3 links in `meetings[].source_link` (`{"kind": "agenda_pdf", "url": "https://granicus_production_attachments.s3.amazonaws.com/..."}`) and leave `official_agenda_url: null`. Do **not** put underscore S3 URLs in `official_agenda_url`, `staff_report_url`, or `official_item_url` — they will fail validation.
   - Classify URLs by actual destination, not anchor text: a Zoom link belongs in `source_link` (`kind: "video_meeting"`) or `participation_url`, not `official_agenda_url`; a CloudFront staff report PDF belongs in `agenda_items[].staff_report_url`.
9. **Honest coverage vs. missing agendas:**
   - Never invent a meeting or placeholder agenda item to explain an outage.
   - When an agency portal is down (as in Dec 7's *"County and Santa Rosa calendar websites were down"*), record a `coverage[]` entry with `status: "portal_unavailable"`, set `coverage_status: "partial"`, and add a plain-text explanation to `review.notes[]`.
   - When a body's meeting is known to be on the calendar but no agenda is posted yet (as in Oct 20's Board of Supervisors note), either log it in `coverage[]` (`status: "agenda_not_published"`) or include the meeting with `meeting_status: "unconfirmed"` and zero `agenda_items` (only if the date is verified).
10. **Issue tags & safety constants:**
    - `issue_tags` must be lowercase hyphenated slugs (`^[a-z0-9]+(-[a-z0-9]+)*$`, ≤ 64 chars, ≤ 25 items), e.g., `["water", "open-space"]`, `["smart", "transportation"]`.
    - Always emit `tag_status: "suggested"` from LLM or HTML extraction; use `[]` when no tag fits and note it in `review.notes[]`.
    - Never set `review.publish`, `promote`, or `rsvp.show_button` to `true` — the schema locks them to `false` (`review_status: "draft"`).

### 1.3 Scope Selection Guide

| `scope` | When to Use | `edition` Rules | Allowed Arrays |
|---|---|---|---|
| `weekly_edition` | Full weekly *Meetings to Watch* package | Required `key`, Monday–Sunday `week_start`/`week_end`; optional `revision: 1` | `meetings`, `agenda_items`, `events`, `coverage` |
| `section_3` | Backfill or extract of Section 3 (Meetings to Watch) only | Required `key`, Monday–Sunday `week_start`/`week_end`; set `coverage_status: "partial"` | `meetings`, `agenda_items`, `coverage` (`events: []`) |
| `correction` | Revised edition for an already-imported week (e.g., Dec 7 Revised) | Required `key`, same Monday–Sunday week, **required integer `revision >= 1`** (e.g., `2`) | Any updated/added `meetings`, `agenda_items`, `events`, `coverage` |
| `event_fragment` | Standalone community event insert (e.g., *Blue Green Eggs & Ham*) | `key: null`, `week_start: null`, `week_end: null`, `revision: null`; `coverage_status: "unknown"` | **Only `events` non-empty** (`meetings: []`, `agenda_items: []`) |

### 1.4 Copy-Pasteable LLM Writer Instruction Block (`0.1.0-draft`)

Append this to the weekly email drafting prompt when using **Option A (Dual-Output LLM)**:

> Alongside the weekly EveryAction HTML email, emit one companion JSON file conforming strictly to `scca.meetings-to-watch` `0.1.0-draft` (`companion.schema.json`).
>
> 1. **Single source of truth:** Derive both the email and JSON from the same verified agenda notes. Reconcile `counts.meetings`, `counts.agenda_items`, `counts.events`, dates, item numbers, and URLs so both outputs match 100%.
> 2. **Strict schema:** Include no unknown properties (`additionalProperties: false`). Plain text only in every string — strip all HTML tags and decode HTML entities. Set `edition.timezone` and every meeting/event `timezone` to `"America/Los_Angeles"`. Set `review.publish` to `false`, every `promote` to `false`, every `review_status` to `"draft"`, and any `rsvp.show_button` to `false`.
> 3. **Dates & times:** `edition.week_start` must be Monday and `edition.week_end` must be Sunday (`+6 days`). Preserve shorter email ranges in `source_range_start`/`source_range_end`. Use 24-hour `HH:MM` for known `start_time` and `item_time`; use `null` (never `"00:00"`) when a time is unknown or unconfirmed.
> 4. **Identity:** Use unique file-local `ref`s across all arrays. Include official `source_key` when known; differentiate same-day sessions with `session_type`. Preserve exact item numbers as text (`"6.k"`, `"7.G"`, `"14.3"`). For combined items, set `number` to the display string (e.g., `"18 and 19"`) and `numbers` to `["18", "19"]`.
> 5. **URLs:** Use clean direct `https://` official URLs only — never EveryAction click-tracking links, Gmail redirect URLs, or recipient tokens. Place underscore S3 bucket URLs (`granicus_production_attachments.s3.amazonaws.com`) in `meetings[].source_link` with `official_agenda_url: null`. Place item-specific PDFs in `agenda_items[].staff_report_url`.
> 6. **Coverage & tags:** Record outages or unpublished agendas in `coverage[]` and `review.notes[]`; never fabricate meetings, times, deadlines, or SCCA positions. Populate `issue_tags` with lowercase hyphenated slugs from the SCCA topic list and set `tag_status: "suggested"` (or `[]` when unsure).
> 7. **Revisions:** When revising an already-drafted week, keep the same `edition.key` and `week_start`/`week_end`, set `scope: "correction"`, and increment integer `edition.revision` (e.g., `2`).

---

## Part 2 · Handling the Real HTML Formats (3-Tier Analysis & Translator Techniques)

A review of five real SCCA email files shows **three distinct HTML tiers**. Importer/translator design must treat them differently.

### 2.1 Comparison of Real SCCA HTML Variants

| Feature | Tier 1 · Annotated Authoring Template v1.0 | Tier 2A · Nov 16 `CLEAN_SECTIONED.html` | Tier 2B · Dec 7 & Dec 7 `REVISED.html` | Tier 3 · Oct 19–21 Gmail / EveryAction Sent HTML |
|---|---|---|---|---|
| **Source stage** | Pre-send authoring master | Pre-send clean EveryAction draft | Pre-send clean EveryAction draft (2 revisions) | Post-send email copied from Gmail / `.eml` |
| **Machine metadata** | `<!-- MTW_META -->`, `<!-- MTW_COVERAGE -->`, `data-mtw-record`, `data-mtw-field`, `data-mtw-href-field` | Section comments only (`<!-- SECTION 3 — MEETINGS TO WATCH -->`) | Section comments only (`<!-- SECTION 3 — MEETINGS TO WATCH -->`) | None; heavy Gmail + EveryAction DOM noise |
| **Day headers** | Explicit `data-mtw-field="date"` (`YYYY-MM-DD`) | Inline on meeting line: `<u>Monday, November 16</u> — ...` | Separate table: `<u><strong>Monday, December 7th</strong></u>` (**ordinal `7th`, no year!**) | Mixed inline headings; no year |
| **Meeting headers** | `data-mtw-record="meeting"` with explicit `jurisdiction`, `body`, `start_time` | `<u>Date</u> — <strong><a href>Body</a></strong> <strong>6:00 PM</strong>` | `City - Time - <a href>Body</a>` inside a `<td>` | Unstructured `<p>`/`<div>` paragraphs |
| **Agenda item containers** | `data-mtw-record="agenda_item"` | Each item wrapped in `<div style="margin:16px 0 22px 16px;">` | **Flat `<p>` siblings** inside one `<td>` (no wrapper `<div>`!), bullet `• <strong>Num — Title</strong>` | Flat `<p>`/`<div>` blocks |
| **Summary / Why labels** | `data-mtw-field="issue_summary"` & `"why_it_matters"` | `Issue Summary:` / `Why it matters:` | `<u>Issue Summary:</u>` / `<u><strong><em>Why it matters:</em></strong></u>` | Inconsistent bold/underline styling |
| **Links & URLs** | Clean direct official HTTPS URLs | Clean direct HTTPS (includes underscore S3 Granicus + CloudFront PDF + Zoom) | Clean direct HTTPS (Section 1 had leftover `{{{EngagementData}}}` merge tags & empty `<a></a>`) | **Destroyed:** wrapped in `click.everyaction.com/k/...` + Gmail `data-saferedirecturl` |
| **Privacy / PII risk** | Zero (pre-send) | Zero (pre-send) | Zero (pre-send) | **HIGH:** Base64 `nvep` recipient PII, `ceid`, `emci`, `emdi` tracking IDs |
| **Recommended parser** | **Deterministic DOM parser (Tier 1)** | **Heuristic State-Machine DOM parser (Tier 2)** | **Heuristic State-Machine DOM parser (Tier 2)** | **REJECT / QUARANTINE** (never import directly) |

### 2.2 Technique A · Deterministic Tier 1 Translator (Annotated Authoring Template v1.0)

This is the **recommended long-term path** for zero-drift production. Because every record and field is explicitly tagged in HTML, extraction uses a standard HTML DOM parser (Python `BeautifulSoup`/`lxml` or Node `cheerio`) with **zero layout regexes**:

1. **Template & placeholder guard (fail-closed):**
   - Remove/ignore any subtree with `data-mtw-template="true"`.
   - Scan all remaining text nodes and `href` attributes for `[[`…`]]` or `example.invalid`. If any remain, **abort with a clear error** so unfinished template placeholders never reach WordPress.
2. **Metadata comments:**
   - Parse `<!-- MTW_META {...} -->` into top-level `format`, `schema_version`, `scope`, `edition`, `coverage_status`, `review`.
   - Parse `<!-- MTW_COVERAGE [...] -->` into `coverage[]`.
   - Ignore `<!-- MTW_FUTURE {...} -->` completely (reserved for post-cutover `0.2.0-draft` experiments; must never leak into `0.1.0-draft` output because `additionalProperties: false` will reject it).
3. **Record extraction:**
   - Ignore display-only sections (`SECTION 1`, `SECTION 2`, `SECTION 5`) unless they contain an explicit `[data-mtw-record="event"]`.
   - For every `[data-mtw-record="meeting"]`, `[data-mtw-record="agenda_item"]`, and `[data-mtw-record="event"]`:
     - Read `[data-mtw-field="<name>"]` → decode entities, collapse internal whitespace, strip tags, trim.
     - Read `[data-mtw-href-field="<name>"]` → extract clean `href` attribute, classify S3 underscore URLs into `source_link` automatically.
     - Convert human times (`6:00 PM` → `"18:00"`) if not already in ISO `HH:MM`; treat `"TBD"` / blank as `null`.
4. **Auto-reconcile & validate:**
   - Compute `counts.{meetings, agenda_items, events}` directly from the extracted arrays.
   - Validate the output against `companion.schema.json` + all semantic rules from `companion.php` (Monday–Sunday check, unique `ref`s, unique item numbers per meeting, valid HTTPS URLs).
5. **Pre-Send EveryAction Stripper (the second output):**
   - From the exact same Annotated HTML master, write a second file (`*_EVERYACTION_READY.html`) with:
     - All `data-mtw-template="true"` nodes deleted,
     - All `<!-- MTW_* -->` HTML comments stripped,
     - All `data-mtw-*` attributes stripped,
     - Visual email tables, inline CSS, and content 100% untouched.
   - Staff paste `*_EVERYACTION_READY.html` into EveryAction and upload `*.json` to WordPress. Both channels are guaranteed identical.

### 2.3 Technique B · Resilient Tier 2 Heuristic Parser (Backfilling Pre-send Draft HTML)

If you want to backfill existing clean pre-send drafts (like Nov 16 and Dec 7 / Dec 7 Revised) — or provide a fallback when someone forgets the Tier 1 template — **do not write a giant regex over raw HTML**. As Nov 16 vs. Dec 7 proved, container tags (`<div>` vs. flat `<p>`) and inline formatting (`<u><strong><em>`) change from week to week.

Instead, use a **5-stage State-Machine DOM Walker**:

1. **Stage 1 — Pre-flight Hygiene & Privacy Gate:**
   - Fail hard if the HTML contains `click.everyaction.com`, `nvep=`, `emci=`, `ceid=`, or `data-saferedirecturl` (this is Tier 3 post-send HTML).
   - Strip empty `<a></a>` tags and broken comma-only links; warn (do not crash) if unresolved EveryAction merge tags (`{{{...}}}`) appear in Section 1.
2. **Stage 2 — Section Scoping & Context Extraction:**
   - Extract `<title>` and filename date (`YYYY-MM-DD`) to establish the **anchor year** and `edition.week_start` (compute the Monday of that week in `America/Los_Angeles`).
   - Slice the DOM to **Section 3** (`<!-- SECTION 3` … `<!-- SECTION 4`, or fallback heading match `Meetings to Watch`).
   - Scan **Section 1** separately for outage/gap phrases (`website.*down`, `no agenda`, `unavailable`) and emit draft `review.notes[]` entries so staff don't lose coverage caveats like Dec 7's County/Santa Rosa outage notice.
3. **Stage 3 — Normalize into a Flat Block Stream:**
   - Walk the Section 3 DOM and emit a flat list of normalized text+link blocks (`{text, links[], bold_prefix}`), collapsing `<div style="margin:...">` (Nov 16) and sibling `<p>` tags (Dec 7) into the exact same stream format.
   - Strip formatting tags (`<u>`, `<strong>`, `<em>`, `<span>`) *after* capturing `links[]` (`{text, href}`).
4. **Stage 4 — State-Machine Classification:**
   - Maintain state: `(current_date, current_meeting, current_item, current_field)`.
   - **Day Header rule:** Matches `(Monday|Tuesday|Wednesday|Thursday|Friday|Saturday|Sunday),\s+(January|...|December)\s+(\d{1,2})(?:st|nd|rd|th)?(?:,\s*(\d{4}))?` — strips ordinal suffixes (`7th` → `7`), resolves missing year from the anchor week (with Dec→Jan rollover handling when `week_start` is in December and month is January).
   - **Meeting Header rule:** Matches either:
     - *Nov 16 pattern:* `[Optional Day] — <Body Link> <Time>`
     - *Dec 7 pattern:* `<City/County> - <Time> - <Body Link>`
     - Maps jurisdiction via an explicit dictionary (`Sonoma County` → `sonoma-county`, `City of Sonoma` → `city-of-sonoma`, `Santa Rosa` → `santa-rosa`, etc.); rejects ambiguous guesses into `review.notes[]`.
     - Classifies the meeting link by URL host/path: `granicus_production_attachments.s3.amazonaws.com` → `source_link` (`kind: "agenda_pdf"`), `zoom.us` / `youtube.com` → `source_link` (`kind: "video_meeting"`), municipal Legistar/CivicClerk/Granicus agenda page → `official_agenda_url`.
   - **Item Header rule:** Matches optional bullet `^[•\-\*]\s*` + item number token (`(?:\d+(?:\.\d+|\.[A-Za-z]+)?(?:\s+and\s+\d+(?:\.\d+|\.[A-Za-z]+)?)?|[A-Z]\.\d+)`) + separator (`\s*[—–\-:]\s*`) + `title`.
     - If the number contains `and` (e.g., `"18 and 19"`), sets `number: "18 and 19"` and `numbers: ["18", "19"]`.
   - **Field Transition rules:**
     - Prefix `Issue Summary:` → switches `current_field = "issue_summary"`.
     - Prefix `Why it matters:` → switches `current_field = "why_it_matters"`.
     - Continuation paragraphs append with `\n` to `current_field`.
   - **Edge-Case Extractors:**
     - *Inline item links:* If a link inside an item's summary/why block points to `.pdf`, `cloudfront.net`, or a Legistar attachment, populate `staff_report_url` (removing raw URL text only if redundant, preserving readable prose).
     - *Time-certain items:* If the item title or first sentence states a specific time (e.g., `"1:30 PM"`, `"2:00 p.m."`), populate `item_time` (`"13:30"`, `"14:00"`) while keeping `meetings[].start_time` at the meeting's overall start (e.g., `"09:00"`).
     - *0-item narrative notes:* If a meeting header is followed by `"no agenda published"` / `"cancelled"` and no item headers, set `meeting_status: "unconfirmed"` (or `"cancelled"`) and add a `review.notes[]` entry.
5. **Stage 5 — Mandatory Schema & Semantic Verification:**
   - Auto-generate deterministic `ref`s (`mtg-<jurisdiction>-<slug>-<date>`, `item-<meeting_ref>-<clean_num>`).
   - Set `tag_status: "suggested"` and `issue_tags: []` (or keyword-matched suggestions explicitly flagged for staff review).
   - Validate against `companion.schema.json` + all `companion.php` rules before saving.

### 2.4 Why Tier 3 (Post-Send Gmail / EveryAction HTML) Is Prohibited

Real-world inspection of the Oct 19–21 Gmail-copied HTML exposed four disqualifying hazards:

1. **Recipient PII leakage:** EveryAction click links embed `nvep=<base64>` (which decodes to the subscriber's email/contact record), `ceid`, `emci`, and `emdi`. Uploading or committing that HTML risks exposing member PII.
2. **Destroyed official URLs:** Every government link is rewritten to `https://click.everyaction.com/k/...`. Importing those URLs into WordPress breaks official source attribution, fails when EveryAction expires redirects, and routes public site visitors through an email tracking endpoint tied to one staff member's inbox.
3. **Gmail DOM mutation:** Gmail injects `data-saferedirecturl`, attachment download overlays, and wrapper `<div>`s that corrupt text extraction.
4. **Unreliable recovery:** If a historical week exists *only* as a sent `.eml`, recover it **offline** in a private local script (never inside WordPress): follow HTTP `HEAD`/redirect headers to recover the final official `https://` URLs, strip all `utm_*` / `nvep` / `emci` / `ceid` query params, verify the destination host is a real agency domain, discard the `.eml`, and import only the clean `0.1.0-draft` JSON.

---

## Part 3 · Importation, Revisions & Processing Architecture

Once a valid `0.1.0-draft` JSON file is uploaded at **Command Center → Weekly JSON**, WordPress processes it through a strict, non-destructive 4-stage pipeline:

```mermaid
flowchart TD
    A["1. Upload & Validate (companion.php)"] --> B["2. Plan & Match (scca_mtw_plan)"]
    B --> C["3. Staff Preview & Inline Edits (companion-admin.php)"]
    C --> D["4. Locked Apply & Journal (scca_mtw_apply)"]
    D --> E["5. Command Center -> Meetings Review (desk.php)"]
    D -. "Optional safe rollback" .-> F["Guarded Undo (scca_mtw_undo)"]
```

### 3.1 Stage 1 — Validation (`scca_mtw_parse` & `scca_mtw_rows`)

- Enforces every schema + semantic rule in Part 1.2 before touching the database.
- Builds flat operational rows (`scca_mtw_rows()`) in dependency order: **`body` → `meeting` → `item` → `event` → `edition`**.
- Computes each row's persistent match key (`scca_mtw_key($type, $parts)`): SHA-256 of normalized lowercase, whitespace-collapsed parts:
  - `body`: `[jurisdiction, body]` (identical bodies within one file deduplicate cleanly).
  - `meeting`: `[source_key]` if present; otherwise `[body_key, date, session_type || ""]` (deliberately excludes `start_time` and `ref`).
  - `item`: `[meeting_key, source_key || number]`.
  - `event`: `[source_key]` if present; otherwise `[title, start_date]`.
  - `edition`: `[week_start]` (created only when `meetings` is non-empty).

### 3.2 Stage 2 — Exact-Key-First Matching & Canonical Digest (`scca_mtw_plan`)

For every row, `scca_mtw_plan()` scans existing WordPress records (`draft`, `publish`, `future`, `pending`, `private`) and classifies each incoming row into one of **four states**:

| State | Meaning | What Happens on Apply |
|---|---|---|
| **`new`** | No matching record exists in WordPress. | Selectable via checkbox. Creates a **private `draft`** record (`paused = 1` on meetings/events). |
| **`existing`** | Exact match found AND canonical digest matches (and parent/date/time/status match). | **No duplicate created.** Reused automatically as the parent ID for any new child items! |
| **`conflict`** | Matching record found, but content digest or key meeting facts (`date`, `start_time`, `body`, or status `changed`/`cancelled`/`held`) differ. | **Never overwritten.** Preserves existing WordPress record and staff edits; blocks dependent children until resolved manually. |
| **`blocked`** | Ambiguous (`> 1` matches), invalid reference, or parent row is `conflict`/`blocked`. | Cannot be applied until ambiguity or parent conflict is resolved. |

**Key implementation safeguards (verified in [companion-store.php](../plugins/scca-site-core/companion-store.php)):**
- **Exact-key-first (`A02`):** Exact `_scca_mtw_key` matches are checked *before* fallback matching (`event` by title+date, `meeting` by body/title/`#body_id`+date, `correction` scope by body within the edition week, `item` by meeting+title or meeting+`number`/`numbers[]`).
- **Canonical digest (`A28`):** `scca_mtw_digest()` strips `ref` and `meeting_ref`, recursively sorts associative keys via `scca_mtw_canonical()`, and SHA-256 hashes `[title, canonical_data]`. Reordering JSON keys or regenerating `ref`s will **never** trigger false conflicts.

### 3.3 Real-World Revision Walkthrough: `2026-12-07.html` → `2026-12-07_REVISED.html`

This real pair from December 2026 illustrates exactly how the importer handles mid-week revisions safely:

1. **Monday morning — Revision 1 (`scope: "weekly_edition"`, `edition.key: "2026-12-07"`, `revision: 1`):**
   - Staff upload the initial JSON. All meetings and items show as **`new`**.
   - Staff select them, optionally edit summaries/tags inline, and click **Create drafts**.
   - Staff refine a few summaries in WordPress and publish the Petaluma and Healdsburg meetings.
2. **Monday afternoon — Revision 2 (`scope: "correction"`, `edition.key: "2026-12-07"`, `revision: 2`):**
   - The revised edition adds **5 brand-new items** (Petaluma `7` and `10`; Healdsburg `6.f`; Rohnert Park `7.G` and `7.M`) and expands prose on **4 existing items** (`6.k`, `8.b`, `5.A`, `7.B`).
   - When Revision 2 is uploaded to **Weekly JSON**:
     - Unchanged meetings (Petaluma, Healdsburg, Rohnert Park) match as **`existing`** — their existing WordPress post IDs are reused automatically!
     - The **5 newly added items** show as **`new`** linked to those existing meetings — staff check them and create drafts in one click with zero duplication.
     - The **4 expanded items** (`6.k`, `8.b`, `5.A`, `7.B`) show as **`conflict`** — WordPress **refuses to overwrite** staff's published/edited copy. Staff see them flagged, inspect the updated text, and copy over only what they want.
     - If an item from Revision 1 is absent in Revision 2, WordPress **never deletes it** — missing rows never instruct deletion.

### 3.4 Stage 3 & 4 — Preview Edits, Locking, Batch Journal & Guarded Undo

- **Inline preview controls (`companion-admin.php`):** Before creating drafts, staff can edit `title`, `summary`, `why`, `points`, `description`, suggested `tags` (up to 25 lowercase slugs), link existing `scca_issue` / `scca_action` IDs, check **Create Tag** (explicitly authorizing term creation/assignment), and check **Review Flag** (`_scca_mtw_priority = 'review'`).
- **Concurrency lock (`scca_mtw_lock`):** Acquires `scca_mtw_busy` option before writing, with automatic **`300s` stale-lock recovery** (`A03`) if a PHP worker died mid-batch.
- **Drift guard:** `scca_mtw_apply()` recomputes `scca_mtw_plan($j)` inside the lock and verifies `hash_equals($expected, wp_hash(serialize($rows)))`. If another editor modified a record while the preview was open, apply stops cleanly and asks for a fresh preview.
- **Unselected-parent safety (`A20`):** If a staff member selects a new child item without selecting its new parent meeting, the child is skipped safely and recorded in `$log['skipped']` rather than creating an orphan.
- **Private batch journal (`scca_mtw_batch` CPT):** Every apply creates a private journal recording `state` (`working` → `complete` or `incomplete`), `created` (`post_id => scca_mtw_snapshot($id)`), `skipped`, `counts`, `revision`, `notes`, and `matches`.
- **Guarded Undo (`scca_mtw_undo`):** Can roll back a batch to WordPress Trash **only if**:
  1. `EMPTY_TRASH_DAYS` is enabled,
  2. Every created record is still a `draft` whose current `scca_mtw_snapshot($id)` matches the post-import snapshot (zero post-import edits), AND
  3. No other record in WordPress references any created ID (including structured refs and `_scca_issue`, `_scca_action`, `_scca_partner`, and `_scca_requires_meeting`, `A17`).

### 3.5 Stage 5 — Post-Import Handoff in Command Center

Importing JSON **never publishes anything publicly** and **never sends an email**. After drafts are created:

1. Open **Command Center → Meetings** (the `Working Edition` desk).
2. Verify each meeting's official agenda link, date, Pacific time, and location, then **Publish** (`draft` → `publish`) and unpause when ready.
3. For each agenda item, review the `Issue Summary`, `Why it matters`, and suggested tags (`Create Tag` if needed), **Publish** the item, and toggle **Show in Hubs** (`_scca_public_item`) when it is ready to appear on Municipality and Issue Activity Hubs.
4. Optionally promote one verified story/item to **Homepage Lead** under **Command Center → Homepage** (separate from `Review Flag`).

---

## Part 4 · Local Extractor CLI & JSON Builder Integration Guide (`tools/mtw-extract.py`)

A zero-dependency Python 3 implementation lives at **[tools/mtw-extract.py](../tools/mtw-extract.py)** with automated synthetic-fixture tests at **[tests/check-mtw-extract.py](../tests/check-mtw-extract.py)**. It is structured as both a **local CLI tool** and an **importable builder library** designed to be ported 1:1 into PHP, Python, or Node if SCCA later chooses to integrate JSON building directly into application code rather than relying on an LLM.

### 4.1 Quick-Start CLI Commands

```powershell
# 1. Tier 1 (Annotated Authoring Template v1.0): extract JSON + emit clean EveryAction HTML
python tools/mtw-extract.py weekly_master_2026-12-07.html -o weekly_2026-12-07.json --strip-email weekly_2026-12-07_EVERYACTION.html

# 2. Tier 2 (Legacy pre-send draft HTML): backfill initial edition or revised correction
python tools/mtw-extract.py Meetings_to_Watch_2026-11-16_CLEAN_SECTIONED.html -o nov16.json
python tools/mtw-extract.py Meetings_to_Watch_2026-12-07.html --scope weekly_edition --revision 1 -o dec07_r1.json
python tools/mtw-extract.py Meetings_to_Watch_2026-12-07_REVISED.html --scope correction --revision 2 -o dec07_r2.json

# 3. Validate any hand-authored or LLM-generated JSON file against companion.schema.json + companion.php rules
python tools/mtw-extract.py --validate-only weekly_2026-12-07.json

# 4. Run the automated contract test suite
python tests/check-mtw-extract.py
```

### 4.2 Programmatic JSON Builder Architecture (`MTWBuilder`)

If you want to generate `0.1.0-draft` JSON directly from code (e.g., from a future scraper, a WordPress form, a Google Sheet/CSV importer, or a custom authoring UI), use the **4-layer pipeline** implemented in `tools/mtw-extract.py`:

```mermaid
flowchart LR
    A["1. Input Source (Annotated HTML / Legacy HTML / Structured DB)"] --> B["2. Hygiene & Normalization Layer"]
    B --> C["3. MTWBuilder (State + Invariants)"]
    C --> D["4. validate_mtw_document (Schema + companion.php Parity)"]
    D --> E["Verified 0.1.0-draft JSON"]
```

#### Layer 1 — Input Adapters (Keep Separate from the Builder)
- **Tier 1 Adapter (`extract_annotated_html`):** Parses HTML into a DOM tree, locates the single `data-mtw-record="edition"` root, rejects `data-mtw-template="true"`, parses direct `<!-- MTW_META -->` and `<!-- MTW_COVERAGE -->` JSON comments, walks `meeting` / `agenda_item` / `event` nodes without descending into nested records, and merges `[data-mtw-field]` / `[data-mtw-href-field]` dotted/indexed paths (`source_link.url`, `location.venue`, `organizers.0`, `speakers.0.name`) while failing closed on duplicate conflicting leaf paths.
- **Tier 2 Adapter (`extract_legacy_html`):** Slices Section 3, flattens `<div>` and `<p>` blocks into a uniform text+link stream, and runs the 6-rule state machine (day headers with ordinal stripping + Dec→Jan year rollover, both meeting header syntaxes, `Issue Summary:` / `Why it matters:` transitions, combined item numbers like `18 and 19`, inline CloudFront/PDF staff reports, and 0-item narrative notes).
- **Direct Programmatic Adapter:** Any future script or backend service bypasses HTML completely and calls `MTWBuilder` methods directly.

#### Layer 2 — Hygiene & Normalization Functions
Every input adapter must pass raw values through these deterministic helpers before calling `MTWBuilder`:

| Function | Responsibility |
|---|---|
| `check_tier3_hazards(html)` | **Hard-rejects** `data-saferedirecturl`, `nvep=`, and any `<a href="...click.everyaction.com...">`. **Strips & logs** leftover EveryAction open-tracking `<img>` pixels at the bottom of pre-send HTML so they never trigger false positives or leak into JSON. |
| `normalize_plain_text(text, preserve_newlines)` | Unescapes HTML entities, replaces `\u00a0` with ASCII spaces, strips control characters, collapses horizontal whitespace, and preserves paragraph breaks only for multi-line fields (`issue_summary`, `why_it_matters`, `talking_points`, `description`). |
| `parse_human_time_24h(text)` | Converts `6:00 PM` / `1:30 p.m.` → `"18:00"` / `"13:30"`; returns `None` (`null`) when unknown (never `"00:00"`). |
| `monday_sunday_week(anchor_date)` | Computes the exact Pacific Monday (`weekday() == 0`) through Sunday (`+6 days`) window for any anchor date. |
| `classify_url_destination(url)` | Routes `^[a-z0-9_]+\.s3\.amazonaws\.com$` → `source_link` (`kind: "agenda_pdf"`), `zoom.us`/`youtube.com` → `source_link` (`kind: "video_meeting"`), `cloudfront.net`/`.pdf` → `staff_report_url`, and Legistar/Granicus/CivicClerk/PrimeGov/city portals → `official_agenda_url`. |
| `resolve_jurisdiction(text)` | Maps display names (`Sonoma County`, `City of Sonoma`, `Santa Rosa`, etc.) to the 10 locked enum slugs. |

#### Layer 3 — `MTWBuilder` Class Contract
`MTWBuilder` enforces every structural invariant automatically so callers cannot accidentally emit an unsafe or mismatched payload:

```python
b = MTWBuilder(scope="weekly_edition")
b.set_source(source_type="html", filename="weekly_2026-12-07.html", sha256="<hex>", section="weekly_edition")
b.set_edition(key="mtw:2026-12-07", week_start="2026-12-07", week_end="2026-12-13", revision=1)
b.set_coverage_status("partial")
b.add_coverage({"jurisdiction": "petaluma", "meeting_ref": "mtg-pet-1", "status": "reviewed", "url": "https://cityofpetaluma.org/meetings/"})
b.add_meeting({
    "ref": "mtg-pet-1",
    "source_key": "legistar:petaluma:101",
    "jurisdiction": "petaluma",
    "body": "Petaluma City Council",
    "date": "2026-12-07",
    "start_time": "18:30",
    "session_type": "regular",
    "official_agenda_url": "https://petaluma.granicus.com/ViewAgenda.php?id=101",
    "meeting_status": "scheduled",
})
b.add_agenda_item({
    "ref": "item-pet-1-6a",
    "meeting_ref": "mtg-pet-1",
    "number": "6.A",
    "title": "Creek Setback Ordinance",
    "issue_summary": "...",
    "why_it_matters": "...",
    "issue_tags": ["water", "open-space"],
})
doc = b.build(validate=True)  # auto-computes counts, locks safety constants, runs full validation
```

**Invariants locked inside `MTWBuilder`:**
- Always forces `format = "scca.meetings-to-watch"`, `schema_version = "0.1.0-draft"`, `review.publish = False`.
- Always forces `promote = False`, `review_status = "draft"`, `timezone = "America/Los_Angeles"` on meetings/events, and `rsvp.show_button = False`.
- Registers every `ref` in a single set across `meetings`, `agenda_items`, and `events` so collisions fail immediately at add-time.
- Derives `counts.{meetings, agenda_items, events}` directly from array lengths at `build()` time (never hand-entered).

#### Layer 4 — 1:1 Validator Parity (`validate_mtw_document`)
Loads `plugins/scca-site-core/companion.schema.json` directly and mirrors every check in `scca_mtw_parse()` and `scca_mtw_rows()`:
- Byte size `<= 1 MiB`, nesting depth `<= 24`, strict `additionalProperties: false`, exact `const`/`enum`/`type`/`maxLength`/`pattern`.
- Plain-text check rejecting control chars and HTML tags (`/<\/?[a-z][^>]*>/i`).
- URL check enforcing `https://`, zero credentials, zero tracking tokens (`click.everyaction.com`, `nvep=`, `emci=`, `ceid=`), and allowing underscore S3 buckets **only** on `*.source_link.url`.
- Template safety check rejecting any residual `[[...]]` tokens or `example.invalid` URLs.
- Pacific calendar checks: Monday–Sunday week, meeting dates in range, US Pacific DST spring-forward gap rejection (2nd Sunday of March `02:00`–`02:59`, works even on Windows without `tzdata`), `end_local > start_local`, and `correction` requiring `revision >= 1`.
- Persistent identity collision check mirroring `scca_mtw_rows()` (catches two same-day meetings for the same body missing distinct `session_type` or `source_key`).

### 4.3 Integrating the Builder Directly Into Code Later

| Integration Path | Effort | Tradeoffs & Recommendation |
|---|---|---|
| **A. Local CLI / GitHub Action (Recommended Now)** | Done (`tools/mtw-extract.py`) | Zero changes to WordPress PHP; staff run one command locally (or a private desktop shortcut) to turn Annotated HTML into both `*.json` and `*_EVERYACTION.html`. |
| **B. Python Service / Post-Cutover Cron (Phase 3B)** | Low | Import `MTWBuilder` and `validate_mtw_document` directly from `tools/mtw-extract.py` inside a Legistar/Granicus collector script so automated drafts feed the exact same WordPress `0.1.0-draft` uploader. |
| **C. Direct WordPress PHP Integration (Optional Future)** | Medium | If staff ever want to upload **Tier 1 Annotated HTML** directly inside `wp-admin` (without running Python locally), port **only** `extract_annotated_html()` using PHP's built-in `DOMDocument` + `DOMXPath` (`LIBXML_NONET | LIBXML_NOERROR`), construct the exact same array shape as `MTWBuilder`, and pass the resulting JSON string directly into the existing `scca_mtw_parse()` → `scca_mtw_plan()` pipeline. **Never** put Tier 2 heuristic parsing or Tier 3 redirect chasing inside WordPress PHP. |

### 4.4 Operational Guardrails

1. **Adopt Annotated Authoring Template v1.0 as the weekly master** and always run `--strip-email` before pasting into EveryAction.
2. **Archive pre-send files privately; keep PII out of Git.** Retain pre-send HTML and imported JSON under SCCA's private editorial retention folder (outside this public repository). Never commit `.eml` files, sent Gmail exports, or EveryAction tracking URLs containing `nvep`, `ceid`, `emci`, or `emdi`.
3. **Stay on `0.1.0-draft` through production cutover.** Do not add new JSON fields or `0.2.0-draft` triage blocks until G0–G6 are signed off, P0 recovery is closed, and the live site has run 4+ clean weekly cycles on `0.1.0-draft`.
