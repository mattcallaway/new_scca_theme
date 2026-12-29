# 00 | Canonical Project Baseline (Single Source of Truth)

**Effective:** December 29, 2026 (Owner-approved reconciliation of `docs/01`–`docs/49` + merged stabilization & hubs on `main`)  
**Supersedes:** Conflicting product framing, layout, staging-policy, architecture, and Phase 2.5 instructions in `docs/01`–`docs/41` and earlier handoff sections.  
**Current `main` state:** `feature/dynamic-campaigns` (including `reconcile/canonical-baseline`) merged into `main` · **Release pair:** `0.4.0-alpha.1` · **Weekly JSON:** `0.1.0-draft`  
**Stabilization status:** **28/28 findings dispositioned** (`20` code fixes + `8` owner-approved policy/boundary dispositions) · **G1–G5 verified `PASS` locally (`9/9` PHP test suites + G5 `100`/`1k`/`10k` benchmark on WP `7.2` / PHP `8.3.38` SQLite) & G0 DB restore + live smoke `PASS` on `gomadr.com`** · **G6 final production cutover sign-off pending** (see [46-audit-findings.md](46-audit-findings.md) and [47-phase-2-5-handoff.md](47-phase-2-5-handoff.md)).

> **Rule for every contributor and agent:** Start here. When any older document (`docs/01`–`docs/41`) or legacy section contradicts this file, **this file wins**. Do not prepend conflicting status banners to older documents; update this baseline and the active technical references ([11](11-technical-map.md), [42](42-codebase-map.md)–[49](49-independent-assessment.md)) instead.

---

## 1. Locked Owner Decisions

| # | Area | Authoritative Decision | Explicitly Retired / Superseded |
|---|---|---|---|
| **1** | **Product & homepage identity** | **Preserve `main` / `0.4.0-alpha.1`'s live front-page layout** (`theme/scca-action/public.php` + `public.css`): reporting-first 3-column desktop opening band (Feature copy \| Photo \| `#local-finder` community picker), followed by the full-width `Meetings to Watch` band and editorial sections (`Take action`, `Issues and campaigns`, `Upcoming events`, `Working together`, `From the archives`, `News & analysis`, `Organize with SCCA`). | Do **NOT** revert `0.4.0-alpha.1`'s layout (the old docs mislabeled it "two-area Composition A", causing confusion). Retires the unresolved tension between D01/D02 and D29. |
| **2a** | **Homepage meetings display** | Keep the **4-meeting chronological cap** on the homepage (first four marked dates from today onward) + clear link to the full calendar/activity hub. | Removing the 4-meeting cap or driving the homepage column directly from raw uncurated feeds. |
| **2b** | **Weekly ingestion workflow** | Start with **LLM companion JSON upload** (`0.1.0-draft`, paired with the existing weekly email workflow from [30-edition-import.md](30-edition-import.md)). Add automated source monitoring/collection (Legistar/Granicus) + WordPress review **after** production launch. | WordPress-first EveryAction HTML exporter ([28-weekly-edition.md](28-weekly-edition.md)) and automated scrapers before launch ([26-meeting-sources.md](26-meeting-sources.md)). |
| **3** | **Staging (`gomadr.com`) demo, sample & Lorem ipsum policy** | Clearly labeled synthetic/demo records and Lorem ipsum are **allowed on approved staging (`gomadr.com`) and local dev** for testing and review, under strict guardrails: **opt-in only (off by default)**, **excluded from production ZIPs**, and **real outbound forms/emails suppressed**. | Blanket prohibition in earlier `AGENTS.md` (*"Never save sample records to WordPress"*) that deadlocked G1/G2 mutation testing, and `0.2.1`'s default-on Lorem ipsum behavior. |
| **4a** | **Theme architecture** | **Hybrid PHP theme** (`theme/scca-action`) is the **permanent canonical architecture**. | D05's native block-theme / Full Site Editing target ([04](04-technical-architecture.md), [05](05-roadmap-and-decisions.md)). |
| **4b** | **Typography** | **Georgia** (serif headlines) + **system sans-serif** (navigation, UI, metadata, body) for launch — matching the live `gomadr.com` `public.css` rendering with zero webfont overhead. **Source Serif 4** + **Source Sans 3** remain an optional self-hosted post-launch upgrade. | [12-brand-and-language-plan.md](12-brand-and-language-plan.md)'s inverted sans-headline / serif-body proposal. |
| **4c** | **Imagery, illustrations & overlays** | **Strict ban on AI-generated imagery everywhere** (including drafts, icons, textures, SVGs, placeholders) **AND no illustrations at all** — **genuine SCCA/local photography only**. **Remove `AccessiYes Accessibility Widget`** before production cutover (rely on native semantic HTML/WCAG compliance, not third-party accessibility overlays). | `river.svg`, any allowance for original illustrations in [DESIGN.md](../DESIGN.md), and third-party accessibility overlay widgets. |
| **5a** | **Command Center shape** | Keep the current **6-tab Command Center** (`Meetings`, `Public preview`, `Homepage`, `Campaigns`, `Coalitions`, `Add & edit content`, plus conditional `Staging setup` on staging builds only) + `Weekly JSON` uploader and evolve incrementally in place. | [27-command-center-week.md](27-command-center-week.md)'s 5-view editorial workflow (`Today`/`Coverage`/`Edition`/`Homepage`/`Follow-up`). |
| **5b** | **Public filtering, Activity Hubs & Dynamic Campaigns** | Keep [33-activity-hubs.md](33-activity-hubs.md)'s **Municipality + Issue** pickers and Activity Hubs, plus the **Dynamic Campaigns Hub** (`/campaigns/`, `page-campaigns.php` + `campaigns.php`), populated from Command Center with ordered `scca_issue` records, text blocks, curated HTTPS external links, and live open action alerts, upcoming agenda items/meetings, events, and verified outcomes. | Static 2018-only `/campaigns/` page and [29-local-action.md](29-local-action.md)'s Body dropdown / issue pinning as pre-launch requirements. |
| **6** | **Phase 2.5 scope** | **Defer ALL of Phase 2.5** ([docs/38](38-organizing-and-elections-ideas.md)–[41](41-phase-2-5-priority-deadlines-and-discovery.md) and branch docs `52`–`53`) until **after** the core 3-column hybrid + restored site is live in production. | Starting civic profiles, representative lookup, multi-file minutes/opaque-ID contracts (`40`), or `0.2.0-draft` 1–3 priority/deadline triage (`41`) before production cutover. |
| **7a** | **Execution sequence** | **Strict path to production:** (1) Finish G0–G6 stabilization (preserving `main`'s approved front-page layout) → (2) close open P0 recovery items (Canvass Hub, heading hierarchy, EveryAction forms, legacy calendar, 404 thumbnails) → (3) production cutover → (4) only then revisit Phase 2.5. | Parallel Phase 2.5 feature development on the production track or altering the approved homepage layout without owner sign-off. |
| **7b** | **Remote branch disposition** | The 12 clean G1 containment files from `codex/g1-contain-publication` are ported onto **`reconcile/canonical-baseline`** along with High/Medium audit fixes. Review and merge **`reconcile/canonical-baseline`** and G0 evidence (`codex/g0-restore-evidence` / `docs/50`) into `main` once verified. **Pause/park `codex/phase-2-5-pilot`** (`docs/52`–`53`, `experiments/phase-2-5/`) as an unmerged future experiment. | Treating `codex/phase-2-5-pilot` as an active pre-launch deliverable. |

---

## 2. Canonical Terminology (Disambiguated)

To prevent the terminology collisions documented in [44-vocabulary.md](44-vocabulary.md) and [46-audit-findings.md](46-audit-findings.md) (`A07`, `A08`), use these exact terms in all docs, UI labels, and handoffs:

| Canonical Term | Meaning | Do NOT Call It | Existing Code / Storage Owner |
|---|---|---|---|
| **Homepage Lead** | The single staff-selected featured story/item in Column 1 of the 3-column hybrid homepage. | "Priority" | `scca_config.lead` |
| **Review Flag** | Boolean/marker set during Weekly JSON import indicating an agenda item needs staff attention. Never creates a public placement or numeric rating. | "Priority" | `_scca_mtw_priority` (`'review'` string) |
| **Publish** | Change a WordPress post/meeting/item status from `draft` to `publish`. | "Approve" | WordPress `post_status` |
| **Show in Hubs** | Opt an already-published agenda item into public Activity Hub listings. | "Approve" | `_scca_public_item` |
| **Create Tag** | Explicitly authorize creation of a new issue/jurisdiction taxonomy term during Weekly JSON import. | "Approve" | Weekly JSON import tag confirmation |
| **Working Edition** | Internal non-public staff working list grouping meetings/items for a week (`scca_edition` CPT). It is **not** a frozen public email snapshot. | "Published Edition" / "Frozen Email Snapshot" | `scca_edition` CPT |
| **Command Center** | The 6-tab WordPress admin desk (`Meetings`, `Public preview`, `Homepage`, `Campaigns`, `Coalitions`, `Add & edit content`, plus conditional `Staging setup` on staging builds only) plus the `Weekly JSON` menu. | 5-view desk / Triage queue | `plugins/scca-site-core/desk.php`, `admin.php`, `campaigns.php`, `coalitions.php` |

*(Code identifiers such as `_scca_mtw_priority` remain as-is until a gated refactor updates [44-vocabulary.md](44-vocabulary.md) and [45-weekly-fields.md](45-weekly-fields.md) in the same change.)*

---

## 3. Document Map: Active vs. Historical

Existing files in `docs/01`–`docs/49` remain in place so historical links stay intact, but only the **Active** tier governs current work:

### Active Governing Documents
1. **[00-canonical-baseline.md](00-canonical-baseline.md)** *(this file)* — Sole authoritative product, policy, sequence, and terminology baseline.
2. **[AGENTS.md](../AGENTS.md)**, **[README.md](../README.md)**, **[HANDOFF.md](../HANDOFF.md)** — Agent rules, project status, and engineering handoff (subordinate to `00` if any legacy lower section conflicts).
3. **[DESIGN.md](../DESIGN.md)** — Color tokens, editorial principles, and anti-generic standards (subject to Section 1 rules: live `0.4.0-alpha.1` layout in `public.php`/`public.css`, Georgia + system sans for launch, genuine photography only, no illustrations).
4. **Code, Weekly JSON & Stabilization References:** [11-technical-map.md](11-technical-map.md), [30-edition-import.md](30-edition-import.md) *(Weekly JSON creation, HTML-to-JSON translation & import playbook)*, [42-codebase-map.md](42-codebase-map.md), [43-function-index.md](43-function-index.md), [44-vocabulary.md](44-vocabulary.md), [45-weekly-fields.md](45-weekly-fields.md), [46-audit-findings.md](46-audit-findings.md), [47-phase-2-5-handoff.md](47-phase-2-5-handoff.md), [48-integration-contracts.md](48-integration-contracts.md), and [49-independent-assessment.md](49-independent-assessment.md).
5. **Cutover Reference:** [24-cutover.md](24-cutover.md).

### Historical / Superseded / Deferred Documents (Do Not Treat as Active Scope)
- **Early planning, decision log & design studies (`docs/01`–`17`, `design/review/`, `design/hybrid/`):** Historical context for SCCA's audit, IA, decision register (`docs/05`), `0.1.x`–`0.2.x` mockups/builds, `0.2.1` restore snapshot (`docs/16`), and `0.3.0` recovery queue (`docs/17`). Superseded wherever they conflict with Section 1 (block theme, publication vs. organizing framing, `0.2.x` mockup layout, `river.svg`, default-on Lorem ipsum, Doc 12 typography).
- **Recovery logs & workflow pivots (`docs/18`–`34`):** Historical build logs. Doc 26 (scraper-first), Doc 27 (5-view editorial workflow), Doc 28 (WP-first email exporter), and Doc 29 (Body picker / issue pinning) are **retired**; Doc 30 (LLM JSON upload), Doc 33 (Municipality + Issue hubs), and Doc 34 (Command Center baseline, now extended with the `Campaigns` tab) describe the retained baseline features.
- **Phase 1 / Phase 2 redesign (`docs/35`–`37`):** Historical build record of `0.4.0-alpha.1`. Its live front-page layout (`public.php` + `public.css`) is **approved and retained**; its unverified QA gaps remain tracked under G0–G6.
- **Phase 2.5 & Future Ideas (`docs/38`–`41`, plus `codex/phase-2-5-pilot` docs `52`–`53`):** **Deferred until after production cutover.** Do not implement or add schemas (`0.2.0-draft`, `scca.meeting-index`, etc.) before launch.

---

## 4. Anti-Drift Check Valves (Mandatory for All LLMs & Contributors)

These 7 check valves exist specifically to prevent intention drift, speculative scope creep, and handoff misunderstandings:

1. **Single-Source-of-Truth Valve (No Prepend-Stacking):** Never prepend status banners onto older docs (`docs/01`–`49`) while leaving contradictory body text below. Update only `docs/00-canonical-baseline.md` (for decisions/scope) and `HANDOFF.md` (for live state).
2. **Decision-Lock Valve (No Silent Pivots):** Before changing product framing, homepage layout, theme architecture, staging policy, or schema version, check Section 1 above. If a change conflicts with a locked decision, **STOP and ask the owner**. Never silently upgrade a brainstorm into an implementation spec.
3. **Gate-Before-Next-Phase Valve:** Never start a new phase, schema version (`0.2.0-draft`), or speculative planning doc (`docs/55+`) while the active track has open P0s or unsigned exit gates. One active track at a time. (`docs/54` is the sole owner-approved post-cutover blueprint.)
4. **Verify-Reality-First Valve:** Never copy deployment claims, PHP/WP versions, or test results from an earlier doc without re-checking. Tag every state claim as `VERIFIED LIVE`, `VERIFIED LOCAL`, or `UNVERIFIED`, with commit hash and installed versions.
5. **Vocabulary Valve:** Use only the disambiguated terms in Section 2 (`Homepage Lead`, `Review Flag`, `Publish` / `Show in Hubs` / `Create Tag`, `Working Edition`, `Command Center`). Never assign a second meaning to an existing term.
6. **Branch-Hygiene Valve:** Keep one branch per active gate/task branched from `main`. Do not stack speculative future-phase branches on top of unmerged stabilization branches, and never mark a gate closed until its code and evidence are merged into `main`.
7. **5-Line Handoff Valve:** Every session handoff must explicitly answer:
   - *Goal:* Which Section 1 / active-gate item did this serve?
   - *Decisions:* Did any locked decision change? *(Must be `NO` unless owner-approved.)*
   - *Verified vs. Unverified:* What ran on a real runtime vs. remains unverified?
   - *Live State:* Exact commit hash + installed `gomadr.com` theme/plugin versions.
   - *Single Next Step:* One concrete next action.

---

## 5. Post-Cutover Draft Trajectory (Deferred — Phase 3A / 3B / 4)

*Draft roadmap only — **all items below remain deferred until after G0–G6 sign-off, P0 recovery, and production cutover** (per §1 #6 and #7a). Full anti-rot technical blueprint, workflows, pitfalls, reporting, and benchmarks live in **[54-post-cutover-phase-3-4-blueprint.md](54-post-cutover-phase-3-4-blueprint.md)**.*

> **Anti-Rot Design Rule:** Only store civic information in WordPress that is **(a) evergreen/institutional enough to stay accurate across election cycles** OR **(b) automatically verifiable/refreshable via scheduled cron with Command Center health reporting**. Never manually maintain individual official emails, committee rosters, or hand-drawn special-district borders in WordPress.

| Wave | Scope | Maintenance & Gate Principle |
|---|---|---|
| **Launch (Active Track)** | G0–G6 stabilization + P0 recovery + Dynamic Campaigns Hub (`feature/dynamic-campaigns`) + production cutover on `0.4.0-alpha.1`. Prove the weekly LLM JSON → Command Center → Homepage/Campaigns/Hubs loop live for 4+ weeks. | Active now. Preserve the approved `0.4.0-alpha.1` homepage layout. Upgrade PHP off EOL `7.4.33`. |
| **Phase 3A (Zero cron, immediate payoff)** | (1) **`Governing Bodies`** (`scca_body`) evergreen profiles in Command Center + auto-populated **"Who Decides & How to Comment"** module on Campaign pages; (2) **"What Happened?"** inline outcomes logger (`scca_outcome`) feeding homepage, Campaign timelines, and weekly email recap; (3) **Time-based action filter** (`2 min` → `Ongoing`); (4) **"Who Represents Me?"** official lookup hub (zero GIS). | ≤ 15 min/week staff effort; zero scrapers; reuses existing CPTs (`scca_body`, `scca_outcome`, `scca_action`, `scca_issue`). |
| **Phase 3B (Lightweight cron & health reporting)** | (5) **Weekly link-health monitor cron** flagging broken agency/campaign URLs in Command Center; (6) **Legistar minutes & agenda watcher cron** (1 city + 1 county pilot — auto-links Minutes PDFs & surfaces draft suggestions only, never auto-publishes; Weekly JSON stays fallback); (7) **Action-oriented Coalition Directory** + moderated partner update intake; (8) **Board Watcher coverage table** (gated on named coordinator). | Requires PHP 8.1+ and real host cron; ≤ 20 min/week combined staff effort across 2 pilot cycles. |
| **Phase 4 (Dedicated capacity — separate decision)** | (9) Anonymous live **ArcGIS REST** boundary lookup (County Supervisor + City limits first; zero stored addresses, zero local shapefiles); (10) Year-round **Elections & Accountability Center** anchored to documented `scca_outcome` records + board-approved endorsements; (11) Filtered RSS/ICS + optional EveryAction subscriptions, self-hosted `Source Serif 4` + `Source Sans 3`, and Spanish delivery. | Separate owner decision after Phase 3 evidence and staffing review. |

---

## 6. Current Baseline & Immediate Next Step

- **Repository baseline:** `feature/dynamic-campaigns` (descending from `reconcile/canonical-baseline`) is merged into **`main`**, carrying the 12 clean G1 containment files, `20` code fixes (`A01`–`A03`, `A05`–`A07`, `A09`–`A14`, `A17`–`A20`, `A24`–`A26`, `A28`) + `8` owner-approved policy dispositions (`A04`, `A08`, `A15`–`A16`, `A21`–`A23`, `A27`), G0/G1 evidence logs (`docs/50`–`51`), the **6-tab Command Center** (`Meetings`, `Public preview`, `Homepage`, `Campaigns`, `Coalitions`, `Add & edit content`, plus staging-only `Staging setup`), Dynamic Campaigns Hub (`/campaigns/` + `single-scca_issue.php` + `Related campaign` callouts), Coalitions Hub (`/resources/coalitions/`), local Weekly JSON extractor (`tools/mtw-extract.py` + `docs/30`), and deferred post-cutover blueprint (`docs/54`). Release pair remains `0.4.0-alpha.1`, Weekly JSON `0.1.0-draft`.
- **Verified locally (`VERIFIED LOCAL`, Dec 29, 2026 on WordPress `7.2` + PHP `8.3.38` SQLite):** All **9/9 PHP test suites** (`check-home`, `check-g1-publication`, `check-g1-visibility`, `check-organizing`, `check-activity`, `check-desk`, `check-connected`, `check-companion`, `check-g2-rehearsal`), **G5 `100`/`1k`/`10k` benchmark** (`check-g5-benchmark.php`: `10k` warm p95 `81.4 ms` / `2` SQL queries; `30m`/`80i` apply `6.12s` / undo `14.02s`), `php -l` (`40/40`), `tools/package.py` + `check-release.py`, `check-staging.py`, `check-recovery.py`, `check-mtw-extract.py`, and `node --check` (`4/4`) all **PASS**.
- **Verified live staging (`gomadr.com`, `VERIFIED LIVE` Dec 28, 2026):** Running `0.4.0-alpha.1` on WordPress `7.2`, PHP `7.4.33` (LiteSpeed, EOL), MariaDB `10.11.20`, `WP_ENVIRONMENT_TYPE=production`. **Note on staging media:** the Updraft media archive was intentionally NOT uploaded to `gomadr.com` to save disk space, so broken older upload URLs on subpages are expected on staging and not production data loss. **All live smoke & staging hygiene checks passed:** homepage returns `0` console errors and `0` failed requests (73/73 `200`/`304`), `AccessiYes` deactivated, footer & top bar `Contact Us` both point to `/contact-us/`, `/?scca_place=santa-rosa` surfaces all 3 Santa Rosa 2027 meetings (`4977`–`4979`), `/city-county-board-calendar/` has `0` ORB errors and `0` `12:00am` timestamps (Snippet ID `6` fixed), Snippet ID `5` guarded with `mid_revision_table_v1`, `/scca-board-staff/` (`4059`) and `/campaigns/` (`1006`) each verified with **1 `<h1>`** (`0` JS errors), `390px`/`1440px` responsive + mobile menu passed, closed-record double-escaping fixed, and signed-out Visitor Preview passed.
- **Remaining pre-cutover items (G6 sign-off — editorial / host):**
  1. Upload final merged `main` ZIPs (`builds/campaigns/`) to `gomadr.com` for one final smoke check.
  2. Add approved `Donate` and `Join or renew` URLs in Command Center → Homepage, and decide disposition of historical `/canvass-hub/` (`4663`).
  3. Upgrade production/staging PHP off EOL `7.4.33` (PHP 8.2/8.3 recommended) and verify Gravity Forms reCAPTCHA v2 on the production domain before production cutover.

**Handoff requirement:** Every successor handoff must link this file (`docs/00-canonical-baseline.md`) plus [11](11-technical-map.md) and [42](42-codebase-map.md)–[49](49-independent-assessment.md), and include the 5-Line Handoff Valve above.
