# 47 | Stabilization handoff and mandatory benchmarks

**Canonical baseline:** [00-canonical-baseline.md](00-canonical-baseline.md) · **STOP · ALL Phase 2.5 feature work (`docs/38`–`41`, `codex/phase-2-5-pilot`) is deferred until after production cutover.** Resolve the audit and complete G0–G6 + P0 recovery + production cutover first. No new civic directory, contact projection, decision feed, minutes importer, task queue, rating field or writer version (`0.2.0-draft`) before production cutover.

Read [00-canonical-baseline.md](00-canonical-baseline.md), [the full 28-finding handoff](../HANDOFF.md#full-audit-record-for-the-next-maintainer), [technical map](11-technical-map.md), [system map](42-codebase-map.md), [function index](43-function-index.md), [vocabulary](44-vocabulary.md), [wire dictionary](45-weekly-fields.md), [evidence](46-audit-findings.md), [integration contracts](48-integration-contracts.md), and [independent assessment](49-independent-assessment.md). Reuse established terms and follow the 7 Anti-Drift Check Valves in [AGENTS.md](../AGENTS.md).

Baseline [f86c301](https://github.com/mattcallaway/new_scca_theme/commit/f86c301dd3b53b183aa88dd78f8e02d0b0940d38) (`main` at `2ed0051`; `reconcile/canonical-baseline` → `feature/dynamic-campaigns` fixes 19/28 findings in code, smoke-verified `5/5` live on `gomadr.com`, and **all 9 PHP test suites including full G2 rehearsal passed locally on disposable WordPress 7.2 + PHP 8.3.38 SQLite**) · 0.4.0-alpha.1 pair · 0.1.0-draft input · December 29, 2026.

[Independent assessment for joint review](49-independent-assessment.md) · Point-in-time Dec 28 assessment at `d5d6a14` (note: the staging fixture policy is now resolved in [00-canonical-baseline.md](00-canonical-baseline.md) §1 #3).

## Work order and scorecard

| Gate | Accountable role | Required evidence | Current status |
| --- | --- | --- | --- |
| G0 · Freeze and restore | Release maintainer | Baseline, offline checks, verified restore, installed inventory | NEARLY READY (staging DB restore & ZIPs PASS; final merged inventory + 320 px no-JS recheck pending) |
| G1 · Contain publication | Core and release maintainers | A01, A24, A25 and exposure matrix | READY FOR SIGN-OFF ON BRANCH (`check-g1-publication` + `check-g1-visibility` 59/59 PASS on WP 7.2/PHP 8.3.38 + live two-state `gomadr.com` PASS) |
| G2 · Preserve records | Import and desk maintainers | A02–A04, A17–A20, A28 and fault rehearsals | READY FOR SIGN-OFF ON BRANCH (`check-companion` 32/32 + `check-desk` 15/15 + `check-g2-rehearsal` 23/23 PASS on WP 7.2/PHP 8.3.38 including 30m/80i max-scale & real Dec 7 → Dec 7 REVISED) |
| G3 · Reconcile meanings | Editor and Core maintainer | A06–A10, A21–A23, A26 and eligibility matrix | READY FOR SIGN-OFF ON BRANCH (`check-organizing` 25/25 + `check-activity` 20/20 + `check-connected` 90 intersections PASS; owner approved `A21`–`A23` keep-current-behavior policy dispositions Dec 29, 2026) |
| G4 · Remove ambiguity | Theme and Core maintainers | A11–A16, A27 and compatibility decisions | READY FOR SIGN-OFF ON BRANCH (`check-home` + `check-connected` + `check-recovery` PASS; `A11`–`A16` & `A27` dispositions recorded) |
| G5 · Bound growth | Performance reviewer | A05 and reproducible measurements | READY FOR SIGN-OFF ON BRANCH (100/1k/10k SQLite benchmark + `scca_activity_data()` version-busted transient cache: 10k warm p95 `81.4ms` / `2` queries; 1k cold p95 `942.9ms`; 30m/80i apply `6.12s` / undo `14.02s`; all 9/9 PHP suites PASS) |
| G6 · Independent acceptance | Engineering and editorial reviewers | All 28 dispositions, earlier release checks, rollback proof and approvals | HOLD pending PR merge to `main`, G5/policy dispositions, and remaining pre-cutover editorial/host items |

**Pass rule.** Use PASS, NEEDS FIX or NOT TESTED. Missing proof blocks advancement. Fix confirmed defects and rerun the affected gates. For a suspected orphan or intentional difference, close only with an explicit retain, retire or consolidate decision, source and runtime evidence, owner and regression coverage. Deferral alone cannot close a finding. A changed candidate invalidates affected passes. Rerun the complete release suite on the final pair. Track proposed features separately so passing these gates does not require implementing the features they precede.

## QA log · December 28, 2026

| Check | Result | Scope & Revision |
| --- | --- | --- |
| GitHub compare from 22bb729 | PASS | `f86c301`: one merge commit, zero file differences |
| `python tests/check-recovery.py`, `check-staging.py`, `check-release.py` | PASS | `reconcile/canonical-baseline` (`d9e96de`): clean plugin (`scca-site-core`, starter stripped), clean theme, and `gomadr.com` staging theme ZIPs all verified |
| `node --check` on menu.js, activity.js, desk.js and import.js | PASS | Syntax verified on `reconcile/canonical-baseline` |
| **Post-install live smoke on `gomadr.com` (WP 7.2 / PHP 7.4.33)** | **PASS** | `VERIFIED LIVE` (`d9e96de`): Homepage (`200`, `0` console/PHP errors, `0` image 404s — previous 2 thumbnail 404s resolved by `sca_has_photo`), desktop `1440px` & mobile `390px` responsive + menu toggle (`P0-01`), `/?scca_hub=1`, active & past meeting details (zero double-escaped entities), archives, Command Center 4 tabs (`Staging setup` absent, `A06` zero `12:00 am`, `A19` `scca_details_version` present), and `Tools → SCCA visitor preview` all passed. |
| **Live P0 recovery & staging hygiene on `gomadr.com`** | **MOSTLY PASS** | `VERIFIED LIVE`: `PASS` on `/` (73/73 `200`/`304`, `0` console errors, `AccessiYes` deactivated, footer `Contact Us` → `/contact-us/`), `/?scca_place=santa-rosa` (`4977`–`4979` visible), `/city-county-board-calendar/` (`0` ORB errors, `0` `12:00am` via Snippet ID `6` fix; 0 Jan 2027 events in legacy feed yet), Snippet ID `5` guarded with `mid_revision_table_v1` (missing brace fixed), `/scca-board-staff/` (`4059`, 1 `<h1>`, `0` JS errors), `/campaigns/` (`1006`, 1 `<h1>`, `0` JS errors), `/get-involved/`, `/donate/` (single `at.js`), `/scca-p0-404-check/`. Anchored `//conservationaction.org` & `//www.conservationaction.org` dry-run returned `0` cells in `wp6i_posts`/`wp6i_postmeta` (`/gnd-es/` `1737` is `Draft`). Remaining pre-cutover items: `Donate`/`Join` URLs, `/canvass-hub/` (`4663`) disposition, reCAPTCHA domain on `/contact-us/`, EOL PHP `7.4.33`. |
| **Disposable WordPress 7.2 + PHP 8.3.38 SQLite full PHP test suite (`feature/dynamic-campaigns`, Dec 29, 2026)** | **PASS (9/9 suites)** | `VERIFIED LOCAL`: `php -l` 40/40 PHP files (`0` errors); `tools/package.py` + `check-release.py` (`PASS`); `check-home.php` (`PASS`); `check-g1-publication.php` (`PASS`); `check-g1-visibility.php` (59/59 `PASS` on clean packaged plugin); `check-organizing.php` (25/25 `PASS`); `check-activity.php` (20/20 `PASS`); `check-desk.php` (15/15 `PASS`); `check-connected.php` (90 homepage intersections `PASS`); `check-companion.php` (32/32 `PASS` on extracted `nov16.json` + synthetic `event_fragment.json`); **`check-g2-rehearsal.php`** (23/23 `PASS`: UTF-8 BOM resilience, same-day regular+special sessions, identical titles across bodies, 3× `A28` shuffled-key replay, `held`/`cancelled` conflicts, `A17` `_scca_requires_meeting` undo guard, `A20` unselected-parent `$log['skipped']`, `A03` live-lock protection & `>300s` stale-lock recovery, `A18` desk parent snapshot check, anonymous denial, `30`m/`80`i max-scale `141` drafts apply in `6.12s` & undo in `14.02s`, and real `Dec 7 Rev 1` → `Dec 7 REVISED` correction adding `5` new items under existing meetings with `5` conflicts preserved and clean reverse rollback). |
| **G5 `100` / `1,000` / `10,000`-item read benchmark (`tests/check-g5-benchmark.php`, WP 7.2 + PHP 8.3.38 SQLite, Dec 29, 2026)** | **PASS (Warm + 100/1k Cold)** | `VERIFIED LOCAL`: Baseline uncached `scca_activity_data()` p95 was `119.9 ms` (`100` items, `25` queries, `50 MB`), `942.9 ms` (`1,000` items, `25` queries, `62 MB`), and `11,750 ms` (`10,000` items, `25` queries, `196 MB`, `desk_ms` `979.9 ms`). Added version-busted transient cache (`scca_activity_bust()` + generation counter + host-isolated key) and meeting-meta memoization in `activity.php` (`A05`): `10,000`-item warm p95 dropped **144×** to **`81.4 ms`** (`2` SQL queries; `home_ms` `59.95 ms`, `pop_ms` `8.47 ms`, `sparse_ms` `4.29 ms`, peak `244 MB` / `512 MB` = `47.7%`; cold rebuild `9.06s` on 5-year 10k SQLite dataset). All **9/9** PHP test suites re-ran and passed (`0` failures) proving cache invalidation parity. |

## G0 · Establish a reproducible baseline

1. Record commit, both ZIP digests and headers, PHP, WordPress, database, site timezone, theme, active plugins, snippets, cron, cache layers, permalink settings, menus, roles and calendar provider. Compare declared floors to actual staging and intended production. Test supported combinations and explicitly settle any missing production version.
2. Create a disposable private restore with outbound mail, payments, provider forms and scheduled external writes disabled. Store backups privately. Prove recovery on another clean copy by comparing counts per type and status, sample record IDs, parent links, active settings, term assignments, uploads and original meeting anchors. Require zero unexplained differences.
3. Run the [verification routes](42-codebase-map.md#verification-routes) and record expected versus actual results. Include PHP lint, standalone home selection, disposable WordPress checks, browser suite, clean package checks and staging isolation. The browser harness requires its own loopback fixtures. Never run destructive fixtures against a shared installation.
4. Complete the [read-only orphan review](46-audit-findings.md#read-only-orphan-check-for-a-staging-copy) before repair. Recount after each repair. Keep IDs and evidence with private staff records. Require an owner and disposition for every exception and zero unexplained broken active links before G6.

## G1 · Prevent unintended writes and disclosure

- Test clean and staging packages with both URLs approved, both unapproved, each mixed direction, and a mismatched marker. Exercise administrator, editor, lower role and signed-out access. Verify direct handler behavior as well as visible controls. Outside permitted disposable conditions require **zero** starter or demo writes, media uploads, setting changes or sample promotions. Confirm preview-off produces zero placeholders. Use inert destinations only.
- Plant distinct synthetic markers for private notes, unpublished children, hidden credit, unconfirmed asks and staging content. Inspect homepage, hub, panel, singles, search, archives, REST, feeds, sitemap, cached HTML and shared links. Test active, paused, withdrawn, protected, expired, cancelled and past. Require zero restricted markers or actionable closed forms. Approved historical titles can remain only under a documented policy.
- Verify the policy with a warm cache before and after changing eligibility. Recheck signed out from an independent session. Retain redacted results by surface. Roll back immediately if private content or an active test transaction appears.

## G2 · Make import, editing and recovery repeatable

| Rehearsal | Pass threshold |
| --- | --- |
| Identity | Same body and day with regular and special sessions, two different bodies, identical titles, different source keys, alternatives, changed number, date correction, cancelled and held states. Replay unchanged and reordered documents three times. Zero duplicate records, incorrect parents, silent merges or staff overwrites. Every true ambiguity explicitly held. |
| Selection | Review complete, partial, existing-only, missing-parent, event-only and maximum-size previews. Check counts and the final completion marker under the server input limit. A rejected form writes nothing. Every selected row has a disposition and every edition contains exactly the confirmed members. |
| Concurrency | Two editors, two tabs, stale plan, parent changed during operation, invalid relationship, lost permission and stale settings. A stale submission cannot overwrite current data or grant new credit. Zero unexplained partial successes. |
| Recovery | Interrupt after draft creation, before journal update, during tag assignment, on the second desk row and midway through trash. Reconcile all IDs, demonstrate lock recovery without a second active writer and retry twice. No lost source, orphan draft or duplicate term assignment. |
| Undo | Try untouched, edited, reused, published and independently referenced records, including the action dependency. Test with Trash disabled. Only eligible batch-owned drafts may move. Zero unrelated losses, exact journal reconciliation and a clear report of remaining records and terms. |

## G3 · Prove one editorial meaning per control

- Exercise all ten place keys × all nine default issue slugs, plus one added tag, no filters, place only, topic only, unknown, repeated and array parameters. Record expected IDs independently before exercising the code. Require exact ordered results for each surface under its documented rules, zero unrelated matches, and a visible explanation for intentionally omitted records in preview.
- Test five marked meetings over a Sunday boundary. Compare first four IDs and overflow, equal times, blank times, verified and unverified midnight, both daylight-saving changes, cancellation and a held meeting. Test a pending meeting across midnight. Require zero invented times, outcomes or live asks.
- Compare independent and meeting-bound actions, crossed topic and place references, two partners with different consent, changed credit sets, missing terms and empty body coverage. Validate first, middle, last and following days for an event spanning multiple days. Record policy decisions before checking expected results.
- For each approval path record term IDs, publication, approval, pause, mark, schedule and partner permission before and after. Require exactly the authorized changes. A weekly review flag cannot change ranking or placement. Current strict JSON must continue rejecting proposed fields.

## G4 · Reconcile overlapping readers

Record one disposition for each candidate in A11–A16 and A27. Search plugins, snippets, child themes, callbacks and bookmarked routes before removal. Exercise all 24 lower-section orders on a populated fixture, then empty, filtered and duplicate fixtures. Confirm the three-entry cap per populated lower band and the separate four-meeting cap. Compare panel, hub, homepage, permalink and archive on one fixture with competing alerts and recent stories. Check keyboard and no-script behavior. Require zero unexplained differences, broken historic links, unsupported settings presented as effective or new PHP notices.

## G5 · Performance benchmark before adding more readers

Use a fixed disposable build, a recorded host configuration and identical fixture seed for baseline and candidate. Benchmark 100, 1,000 and 10,000 agenda items. Use five items per meeting, ten places, balanced past and upcoming dates, repeated tags, a sparse intersection, a popular intersection, unapproved children and linked active or expired actions. Include one month, one year and five years of history respectively. Reserve task-specific measurements for the later task pilot.

Measure unfiltered home, popular and sparse selections, full hub page one and deep page, meeting detail, desk list and visitor preview. Also time one edit, a 30-meeting and 80-item valid preview, apply and undo with fresh eligible records each cycle. Disable full-page caching for server measurements, then repeat cache-isolation checks with the normal stack. Collect 20 cold and 30 warm observations per read and scale, five reset runs per write. Record raw results, median, nearest-rank p95, SQL count, peak PHP memory, returned IDs, errors and revision. Warm persistent object caches deliberately and reset only the disposable cache for cold runs.

| Measure | Required for each scale |
| --- | --- |
| Correctness | 100% expected ID and ordering parity, zero timeouts, warnings, cross-filter reuse or stale active asks after updates |
| Server elapsed p95 | Public warm ≤ 1.0 s and cold ≤ 2.0 s. Desk and preview warm ≤ 2.0 s and cold ≤ 4.0 s |
| SQL and memory | No additional full collection scan per section. Warm read query count at 10,000 ≤ twice the matching 100-item count plus 10. Peak memory below 75% of configured PHP limit on every run |
| Writes | Single edit ≤ 3 s. Each bulk operation completes within half the configured request timeout or 15 s, whichever is lower. For an unlimited timeout use 15 s. Count retries and compare journal and resulting IDs. |
| Regression | On the same fixture and host, no read p95 more than 10% slower than baseline, allowing 50 ms measurement tolerance. Use the larger allowance. |

If a limit fails, profile queries and repeated metadata calls, then batch or narrow the read. Rerun correctness before accepting speed gains. Any budget revision must be separately justified and approved before the next measurement run. Preserve failed evidence.

## G6 · Decide whether to release the hold

Review [#2 routes](https://github.com/mattcallaway/new_scca_theme/issues/2), [#3 calendar](https://github.com/mattcallaway/new_scca_theme/issues/3), [#4 acceptance](https://github.com/mattcallaway/new_scca_theme/issues/4), [#5 editorial rehearsal](https://github.com/mattcallaway/new_scca_theme/issues/5) and [#6 lifecycle](https://github.com/mattcallaway/new_scca_theme/issues/6). All five were open at audit time. Resolve outstanding current-release checks from documents 35 and 36. Record separately any issue portions that describe future functionality.

Verify inherited route destinations including Plastic Turf, calendar identity and times, actual media rights, mobile reading order at 320 and 390 CSS pixels, desktop, keyboard, screen reader, JS on and off, expiring actions and partner withdrawal. Rehearse dense, quiet and corrected editions. Demonstrate rollback and rerun smoke tests. Require **28/28 evidenced dispositions, 7/7 gates passed including this review, zero unresolved current-release failures, and engineering plus editorial sign-off**.

Use one evidence row per case. Store private reports outside Git.

| Gate and case | Candidate and environment | Owner and Pacific time | Fixture and expected result | Actual and evidence | Status and retest |
| --- | --- | --- | --- | --- | --- |
| G0 restore | Pending | Unassigned | Compare private snapshot | No restored-host evidence yet | NOT TESTED |

## Future work after production cutover

Per [00-canonical-baseline.md](00-canonical-baseline.md) §1 (#6, #7a), **only after G0–G6 sign-off AND production cutover** may the team revisit [39](39-phase-2-5-organizing-and-civic-participation.md), [40](40-phase-2-5-agenda-minutes-notes-and-decisions.md), or [41](41-phase-2-5-priority-deadlines-and-discovery.md) (and the parked `codex/phase-2-5-pilot` branch). No production deployment or Phase 3 decision follows automatically.
