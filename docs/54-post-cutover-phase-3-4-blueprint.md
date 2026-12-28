# 54 | Post-Cutover Blueprint — Anti-Rot Phase 3A, 3B & 4 Plan

**Status:** **POST-CUTOVER DRAFT (Owner-Requested Planning Blueprint)**  
**Canonical baseline:** [00-canonical-baseline.md](00-canonical-baseline.md)  
**Gate boundary:** **Do NOT write runtime code, cron jobs, or schema changes for this document until G0–G6 sign-off, P0 recovery, and production cutover are complete** and the weekly `0.4.0-alpha.1` loop has run reliably in production for at least 4 weeks.

> **Core Anti-Rot Principle:** Never store civic information in WordPress unless it is **(a) evergreen/institutional enough to stay true across election cycles** OR **(b) automatically verifiable/refreshable by a scheduled cron job with visible health reporting**. Never manually maintain individual councilmember emails, committee rosters, or hand-drawn special-district borders in WordPress.

---

## Architecture Overview: How Phase 3 & 4 Fit Site Core

Everything below builds incrementally on the **existing Site Core CPTs and Command Center** — zero page builders, zero duplicate content stores, and zero breaking changes to the `0.4.0-alpha.1` homepage or `Weekly JSON 0.1.0-draft` fallback:

| Existing Site Core Owner | Role in Launch (`0.4.0`) | Role in Phase 3A / 3B / 4 |
|---|---|---|
| `scca_body` (internal CPT) | Linked parent body for meetings | **Phase 3A:** Evergreen Governing Body profiles (`Who Decides?`, official comment URLs, Board Watcher status). **Phase 3B:** Weekly link-health + Legistar/feed watcher metadata. |
| `scca_outcome` (internal CPT) | Stored outcome record | **Phase 3A:** Inline outcome logger in `Command Center → Meetings` → powers homepage **"What Happened"** strip, `single-scca_issue.php` **Timeline & recent results**, and weekly email recap. |
| `scca_action` (public CPT) | Action alerts & EveryAction links | **Phase 3A:** Adds `_scca_effort` (`2 min`, `10 min`, `30 min`, `One evening`, `Ongoing`) filter. |
| `scca_issue` (public CPT) | Dynamic Campaigns Hub & customizable single pages | **Phase 3A:** Links to `scca_body` records to auto-render **"Who Decides & How to Comment"** module on `single-scca_issue.php`. |
| `scca_partner` (public CPT) | Consented coalition links | **Phase 3B:** Action-oriented Coalition Directory + moderated partner update intake form. |
| `scca_meeting` / `scca_item` | Weekly JSON imports & `Meetings to Watch` | **Phase 3B:** Cron auto-discovers newly posted Minutes PDFs & draft agenda suggestions (never auto-published; manual Weekly JSON always remains fallback). |

---

## Phase 3A — Zero-Cron Editorial Leverage (First Post-Cutover Release)

*Goal: Deliver maximum resident value immediately after launch with **zero external scrapers or cron dependencies** and under **15 minutes/week** of additional staff effort.*

### 3A.1 · Governing Bodies Directory (`scca_body`) & "Who Decides?" Campaign Module
- **What it does:** Turns the existing internal `scca_body` CPT into an evergreen institutional registry (~12–15 core Sonoma County bodies: Board of Supervisors, 9 City Councils, key Planning Commissions, Regional Water Board) managed in a **`Governing Bodies`** sub-view in Command Center. On any Campaign (`scca_issue`), staff check 2–4 governing bodies, and `single-scca_issue.php` automatically renders a **"Who Decides & How to Comment"** module.
- **Data model (strictly anti-rot fields on `scca_body`):**
  - `_scca_org_areas` (existing `scca_location` slugs)
  - `_scca_body_role` (1–2 evergreen sentences: *what this body decides*, e.g., *"Municipal land-use policy, zoning ordinances, and city budgets"*)
  - `_scca_org_participation` (existing — official public-comment instructions HTTPS URL, explicitly distinguishing formal hearing record vs. emailing an elected official)
  - `_scca_org_source` (existing — official agenda/calendar portal HTTPS URL)
  - `_scca_body_clerk_email` (optional institutional clerk/record email like `cityclerk@srcity.org` — **never** individual councilmember emails)
  - `_scca_body_watcher` (`covered` | `welcome` | `needed` — public Board Watcher coverage status; zero volunteer PII)
  - On `scca_issue`: `_scca_org_bodies` (array of `scca_body` IDs) + new optional `'bodies'` module key in `scca_campaign_sections()`.
- **Staff workflow:** One-time 30-minute setup for the 12–15 core bodies; afterwards, editing a body's comment instructions URL updates every linked campaign page automatically.
- **Tech needs:** Standard WordPress metabox/Command Center table with optimistic version check (`scca_body_version`), HTTPS validation via `scca_link()`, and PHP 7.4+/8.x compatibility. No external APIs.
- **Pitfalls & mitigations:**
  - *Pitfall:* Staff paste individual councilmember emails or temporary Zoom links that expire. *Mitigation:* Field helper text explicitly enforces *"Institutional portal or clerk email only — no personal official emails or single-meeting Zoom links."*
  - *Pitfall:* Confusing "email an official" with "submit formal public comment for the record." *Mitigation:* Display a fixed 1-line distinction note whenever a clerk/comment route is rendered.
- **Reporting:** Command Center `Governing Bodies` list shows each body's last-reviewed date, number of linked campaigns, and missing-URL warnings.
- **Benchmarks & exit criteria:**
  - Setup time for all 12–15 core bodies ≤ 45 minutes.
  - Zero individual official names/emails stored in `scca_body`.
  - Mobile (`390px`) and desktop (`1440px`) render `"Who Decides & How to Comment"` with `0` horizontal overflow and full keyboard access.
  - Editing one `scca_body` comment URL propagates to all linked `scca_issue` pages on the next uncached request (verified with cache purge).

### 3A.2 · "What Happened?" Inline Outcomes Logger (`scca_outcome`)
- **What it does:** Closes the loop on *Meetings to Watch*. After a watched meeting date passes, `Command Center → Meetings` surfaces a compact **`Needs outcome`** sub-view (past 14 days, watched meetings only — typically 3–4 items/week). Staff log a verified outcome in 60 seconds, which automatically populates:
  1. A compact **"What Happened"** strip on the homepage (latest 3–4 verified outcomes),
  2. The existing **`Timeline & recent results`** section on `single-scca_issue.php`,
  3. The past meeting detail page (`/organize/meeting/...`), and
  4. A copy-paste **"What Happened Last Week"** plain-text/HTML snippet for the weekly EveryAction email.
- **Data model (reusing existing `scca_outcome` CPT):**
  - `_scca_org_item` (existing — linked `scca_item` ID; also allow optional `_scca_org_meeting` for meeting-level outcomes)
  - `_scca_outcome_status` (`approved` | `amended` | `continued` | `rejected` | `withdrawn` | `awaiting` — strict enum; *time passing never auto-sets an outcome*)
  - `_scca_org_result` (existing — 1–2 sentence factual summary of the decision)
  - `_scca_org_source` (existing — HTTPS link to official minutes, video timestamp, or city recap)
  - `_scca_org_next` (existing — optional link to next meeting/item or active action if `continued`)
- **Staff workflow:** Monday/Tuesday while prepping the weekly email, editor opens `Command Center → Meetings → Needs outcome`, records 3–4 outcomes (~5–10 minutes total), and clicks **"Copy weekly recap"** to paste into EveryAction.
- **Tech needs:** Inline form inside `desk.php` using `admin_post_scca_outcome_save` with nonce, `edit_others_posts`, and optimistic snapshot check. Query bounded to watched meetings in the last 14 days (fast, no full-table scans).
- **Pitfalls & mitigations:**
  - *Pitfall:* Backlogs grow if every un-watched county meeting prompts for an outcome. *Mitigation:* Only prompt for meetings marked `_scca_watch = '1'` (or explicitly flagged by staff).
  - *Pitfall:* Passing off SCCA commentary as the official vote. *Mitigation:* Keep factual `_scca_org_result` separate from any editorial link, and require either an official source URL or an explicit *"Staff observation (awaiting official minutes)"* label.
- **Reporting:** Command Center shows weekly count of *"Watched meetings awaiting outcome"* and *"Outcomes recorded this month"*.
- **Benchmarks & exit criteria:**
  - Staff can log one outcome and verify it appears on homepage + campaign timeline + email recap in **≤ 90 seconds**.
  - Zero unverified past meetings automatically labeled "Approved" or "Held" without staff input.
  - Copying the EveryAction recap produces clean semantic HTML with `0` inline style bloat and valid HTTPS links.

### 3A.3 · Time-Based Participation Filter ("How Much Time Do You Have?")
- **What it does:** Adds a lightweight time-commitment field (`2 min`, `10 min`, `30 min`, `One evening`, `Ongoing`) to `scca_action` and volunteer/event opportunities, with a simple GET filter (`?scca_effort=10-min`) on `/campaigns/` and `/get-involved/`.
- **Data model:** Single postmeta key `_scca_effort` (enum `2-min` | `10-min` | `30-min` | `evening` | `ongoing`, optional).
- **Staff workflow:** One dropdown inside the existing `SCCA · Organizing details` metabox (takes 2 seconds when creating an action).
- **Tech needs:** Pure PHP/GET filter (works with JavaScript disabled); zero new tables or CPTs.
- **Pitfalls & mitigations:**
  - *Pitfall:* Filtering hides actions that weren't tagged yet. *Mitigation:* Default view is `All time commitments`; selecting a duration only filters when explicitly clicked, and empty results gracefully fall back to showing all open actions.
- **Reporting:** None needed beyond existing active-action counts.
- **Benchmarks & exit criteria:**
  - Works with JS off, keyboard-only navigation, and `320px`–`1440px` viewports.
  - Zero extra SQL queries on unfiltered page loads.

### 3A.4 · "Who Represents Me?" Official Lookup Hub (Zero-GIS Baseline)
- **What it does:** A clean, permanent page (`/representatives/`) organized by level of government (**City Council**, **County Board of Supervisors**, **California Legislature**, **U.S. Congress**, **Regional & Special Districts**) with 1-sentence plain-language explanations and direct links to the **official government lookup tools** (Santa Rosa Council District Finder, Sonoma County Supervisorial Lookup, CA `findyourrep.legislature.ca.gov`, U.S. House `ziplook.house.gov`, plus county registrar/district index).
- **Why this beats custom GIS in Phase 3A:** 100% accurate through resignations, redistricting, and special elections with **zero** shapefile maintenance and **zero** address privacy risk.
- **Tech needs:** Single WordPress page or lightweight template + weekly link-health monitoring in Phase 3B.
- **Benchmarks & exit criteria:**
  - Unincorporated Sonoma County resident AND city resident can both identify their official lookup route on a phone in **≤ 30 seconds**.
  - Zero street addresses or user inputs collected or logged.

---

## Phase 3B — Lightweight Cron Automation, Health Monitoring & Coalition Intake

*Goal: Introduce **read-only, fault-tolerant scheduled jobs** that save staff time and prevent silent link/feed rot — while keeping manual Weekly JSON upload as a permanent fallback.*

### 3B.1 · Weekly Link-Health Monitor Cron (`scca_link_health_cron`)
- **What it does:** Runs once per week (via real server/host cron triggering WP-Cron, or an external GitHub Action calling a read-only check) to send throttled `HEAD` (fallback `GET`) requests to every URL stored on `scca_body` (comment URLs, agenda portals), `/representatives/` official finders, and active `scca_issue` (`_scca_issue_links` + `scca_campaigns` option) external links.
- **Data model:** Stored in a single non-autoloaded option `scca_link_health` (`url_hash => [status_code, checked_gmt, consecutive_fails, last_error]`).
- **Command Center reporting:** Displays a concise **"Link Health"** badge in `Command Center → Governing Bodies` and `Campaigns`:
  - `OK` (`200`–`399`)
  - `Warning` (1 timeout / `429` / `5xx` — retry next run)
  - `Broken` (`404` / `410` / DNS failure or `3+` consecutive failures — highlighted for staff review)
- **Tech needs:** `wp_remote_head()` with `timeout => 8`, `redirection => 3`, `User-Agent` identifying SCCA, rate-limited to max 20 URLs per batch (avoiding PHP timeout on shared hosting). **Requires PHP 8.1+ recommended** (upgrade off EOL PHP 7.4.33 first!).
- **Pitfalls & mitigations:**
  - *Pitfall:* Government WAFs (Cloudflare/Akamai) block `HEAD` requests or default WordPress User-Agent (`403`). *Mitigation:* Fallback to `GET` with `limit_response_size => 8192` and distinguish `403/WAF` ("Manual verify") from true `404/DNS` ("Broken").
  - *Pitfall:* Cron stalls on shared hosting if traffic is low. *Mitigation:* Use a real host cron job (`crontab` / DirectAdmin cron hitting `wp-cron.php` every 30 min with `DISABLE_WP_CRON = true`).
- **Benchmarks & exit criteria:**
  - Full check of 50 URLs completes in **< 10 seconds** wall-clock per batch with peak memory < 25% of PHP limit.
  - Deliberately broken test URL flags `Broken` in Command Center within 1 cycle; restoring it clears the flag on the next cycle.

### 3B.2 · Legistar Minutes & Agenda Watcher Cron (1 City + 1 County Pilot First)
- **What it does:** Polls structured **Legistar Web API / RSS** endpoints for **Santa Rosa City Council** (`santa-rosa.legistar.com`) and **Sonoma County Board of Supervisors** (`sonoma-county.legistar.com`) twice weekly:
  1. **Minutes auto-discovery:** Matches past watched meetings by `source_key` (or `body + date`) and attaches newly published **Minutes PDF URLs** directly onto the `Needs outcome` row in `Command Center → Meetings` so staff can verify outcomes with 1 click!
  2. **Agenda change & new-meeting drafts:** Surfaces newly posted upcoming meetings or changed agenda PDFs in a **read-only "Source Watch" review queue** in Command Center. Staff can promote a row to a draft meeting or ignore it.
- **Hard safety boundaries:**
  - **Never auto-publishes** anything to the public site.
  - **Never overwrites** any staff-edited title, summary, date, or time.
  - **Never hardcodes a year** (e.g., no `Mode=2025` trap — always rolling `today - 14d` to `today + 45d`).
  - **Never treats a missing feed row as a cancellation** (flags *"Missing from feed — verify manually"* instead).
- **Tech needs:** Conditional HTTP (`ETag` / `If-Modified-Since`), SHA-256 response digest comparison, exponential backoff on failure, per-source health log (`last_ok_gmt`, `rows_seen`, `error_count`), and a kill-switch constant `SCCA_DISABLE_SOURCE_POLL`.
- **Pitfalls & mitigations:**
  - *Pitfall:* Legistar changes HTML/API format or rate-limits shared host IPs. *Mitigation:* Feed health pill turns amber/red after 2 failed polls; staff continue using the existing **Weekly LLM JSON** uploader with zero interruption.
  - *Pitfall:* Duplicate meetings when a regular and special session occur on the same day. *Mitigation:* Reuse our `A02` fix (exact `source_key` match first, block ambiguous same-day collisions for manual review).
- **Reporting:** Source Health table inside `Command Center → Governing Bodies` showing `Last poll`, `Meetings seen`, `Minutes discovered`, and `Discrepancies`.
- **Benchmarks & exit criteria:**
  - Pilot runs **2 consecutive weekly cycles** on Santa Rosa + Sonoma County with:
    - `0` duplicate meetings created,
    - `0` staff edits overwritten,
    - `≥ 90%` of posted Minutes PDFs automatically linked to watched meetings within 48 hours of publication,
    - Simulated HTTP `500` / timeout / empty-feed / malformed-JSON fault drills all degrade gracefully to amber/red health status with zero PHP fatals.

### 3B.3 · Action-Oriented Coalition Directory & Moderated Partner Intake
- **What it does:** Upgrades `/resources/coalitions/` (or `/organize/partner/`) into a filterable directory powered by `scca_partner` + existing `scca_location` + `scca_issue_tag` + `_scca_effort`, showing what each partner works on, active joint campaigns (honoring `_scca_public_partners` consent!), and concrete volunteer next steps. Adds a lightweight **Partner Update Request** form (Gravity Forms or nonce-protected submission) that lands as a private review note for staff — never auto-published.
- **Data model:** Reuses `scca_partner` + `_scca_partner_volunteer_url`, `_scca_partner_review_date` (flags listings older than 12 months in Command Center so stale partner info gets refreshed!).
- **Pitfalls & mitigations:**
  - *Pitfall:* Coalition listing implies political endorsement. *Mitigation:* Fixed plain-language disclaimer separating issue collaboration from electoral endorsement, and requiring explicit `_scca_public_partners` opt-in per campaign.
  - *Pitfall:* Spam through partner intake form. *Mitigation:* Protect with Gravity Forms anti-spam/honeypot (already installed) and require staff review before any edit.
- **Benchmarks & exit criteria:**
  - Filterable by Issue + Jurisdiction + Time Commitment with JavaScript disabled.
  - Zero unreviewed partner submissions ever written to published `scca_partner` records.

### 3B.4 · Board Watcher Coverage Table & Observation Intake
- **What it does:** Renders a live table of Sonoma County bodies needing volunteer watchers (powered directly by `scca_body._scca_body_watcher` from 3A.1!), paired with a simple **"Volunteer as a Board Watcher"** signup link and a private **"Submit Meeting Observation"** form (Gravity Forms) that routes notes to staff alongside the `Needs outcome` queue.
- **Pitfalls & mitigations:**
  - *Pitfall:* Volunteers sign up and nobody responds (worst possible organizing failure). *Mitigation:* **Hard launch gate:** Do NOT enable the public Board Watcher table until SCCA designates a named staff/volunteer coordinator who owns follow-up!
- **Benchmarks & exit criteria:**
  - Named SCCA coordinator assigned and response SLA agreed (e.g., ≤ 5 business days).
  - Zero volunteer PII stored in public `scca_body` metadata or Git.

---

## Phase 4 — Optional High-Effort Civic & Electoral Platform (Separate Owner Decision)

*Only start Phase 4 after Phase 3A/3B have run sustainably for at least one quarter and SCCA confirms dedicated data/research capacity.*

### 4.1 · Anonymous Address-to-District Representative Finder (Live ArcGIS REST, Zero Stored Addresses)
- **How to avoid the border/turnover trap:**
  - **Do NOT maintain local shapefiles or official rosters in WordPress.**
  - Geocode the resident's address client-side or via a stateless proxy using **Census Geocoder / Sonoma County GIS ArcGIS REST** (`gis-sonomacounty.hub.arcgis.com` FeatureServer layers for **Supervisorial Districts** and **Incorporated City Boundaries**), returning only the district number/city name — **never storing the street address in WordPress, URLs, analytics, CRM, or server logs**.
  - Map the returned district to official government profile links (County Supervisor district page, City Council district page, CA Legislature, U.S. Congress).
  - For **school, water, fire, and other special districts**, link directly to the Sonoma County Registrar of Voters / official district lookup rather than attempting to maintain 40+ volatile special-district layers.
- **Tech needs:** Stateless AJAX/REST proxy with strict no-logging guarantee, fallback to manual county/city browsing if external GIS endpoint is down, and quarterly automated boundary-endpoint health test.
- **Pitfalls & mitigations:**
  - *Pitfall:* Unincorporated addresses (e.g., Santa Rosa postal address outside city limits!) get wrongly assigned to Santa Rosa City Council. *Mitigation:* Always test against the actual **Incorporated City polygon** (never ZIP code or postal city string!), and explicitly display *"Unincorporated Sonoma County — represented by Sonoma County Board of Supervisors District X"* when outside city limits.
- **Benchmarks & exit criteria:**
  - **100% accuracy** on a 20-address test suite covering both sides of district borders, unincorporated Santa Rosa/Petaluma postal addresses, ZIPs spanning multiple districts, and invalid/declined addresses.
  - **Zero** street addresses present in WordPress DB, PHP logs, access-log query strings (use `POST`, never `GET`), or analytics payloads.
  - End-to-end lookup p95 latency ≤ 2.5 s; graceful fallback to manual browsing if ArcGIS times out (> 5 s).

### 4.2 · Year-Round Elections & Accountability Center
- **How to avoid the scorecard/maintenance trap:**
  - Anchor accountability strictly to **SCCA-followed Meetings to Watch outcomes** (`scca_outcome` with official minutes links) and **board-approved SCCA endorsement history** (tagged by election cycle, never auto-carried forward).
  - Defer numerical "environmental scorecards" until SCCA has at least 2 full years of documented `scca_outcome` coverage and a board-approved scoring rubric.
- **Tech needs:** Cycle-tagged `scca_issue` / permanent office pages (or a proposed Phase 4 `scca_endorsement` CPT if warranted by volume), explicit board-approval date metadata, and clear visual separation between *Official election resource*, *SCCA endorsement*, and *Historic result*.
- **Benchmarks & exit criteria:**
  - Zero past endorsements automatically displayed as current without an explicit cycle match and board-approval date.
  - Every cited vote or decision links directly to an official government record.

### 4.3 · Personalized Subscriptions, Self-Hosted Fonts & Spanish Readiness
- **Subscriptions:** Offer zero-maintenance **filtered RSS feeds** (already supported by WordPress taxonomy/query feeds!) and **ICS calendar links** first; integrate EveryAction interest-tag subscriptions only after verifying EveryAction API/embed consent and staff email capacity.
- **Typography polish:** Optional self-hosted `Source Serif 4` + `Source Sans 3` (WOFF2 subset, `< 60 KB` total, `font-display: swap`, verified zero CLS regression against launch `Georgia` + system sans).
- **Spanish-language delivery:** Preserve clean i18n strings (`__('...', 'scca-site-core')`) throughout Phase 3; implement full bilingual editorial workflow only when SCCA has dedicated Spanish editorial review capacity (never auto-translate political positions or public comment deadlines).

---

## Cross-Phase Technical Prerequisites & Global Benchmarks

Before starting **Phase 3A**:
1. **Production cutover complete** (`G0`–`G6` signed off, `reconcile/canonical-baseline` + `feature/dynamic-campaigns` merged to `main`).
2. **PHP upgraded off EOL `7.4.33`** to **PHP 8.1+ / 8.2 / 8.3** (required for modern WordPress/plugin security updates and reliable cron HTTP clients).
3. **Real host cron enabled** (`DISABLE_WP_CRON = true` + server crontab every 30 min) before Phase 3B.
4. **Performance ceiling (G5 carried forward):** Every new public view must stay **≤ 1.0 s warm / ≤ 2.0 s cold p95**, add **0 unbounded `posts_per_page => -1` scans per card**, and pass `320px`, `390px`, `880px`, `1440px` mobile/desktop + keyboard + JS-off checks.
5. **Weekly staff time budget:** Total ongoing staff time added by all of Phase 3A + 3B must stay **≤ 20 minutes/week** (measured across 2 consecutive weekly cycles before expanding).
