# 47 | Phase 2.5 handoff and mandatory stabilization benchmarks

**STOP · Original Phase 2.5 feature work is blocked.** Resolve the audit first. Start with a recoverable baseline, then isolate staging writes and test public exposure. No new civic directory, contact projection, decision feed, minutes importer, task queue, rating field or writer version until G0–G6 all pass on one candidate. These gates override earlier “start here” instructions.

Read [the full 28-finding handoff](../HANDOFF.md#full-audit-record-for-the-next-maintainer), [technical map](11-technical-map.md), [system map](42-codebase-map.md), [function index](43-function-index.md), [vocabulary](44-vocabulary.md), [wire dictionary](45-weekly-fields.md), [evidence](46-audit-findings.md) and [integration contracts](48-integration-contracts.md). Reuse established terms. Document every new term, alias, flag and reader in the same change. Carry this requirement, the gate status and all open IDs into **every subsequent handoff**.

Baseline [f86c301](https://github.com/mattcallaway/new_scca_theme/commit/f86c301dd3b53b183aa88dd78f8e02d0b0940d38) · 0.4.0-alpha.1 pair · 0.1.0-draft input · December 28, 2026. This is a remediation plan. The thresholds below are proposed engineering acceptance criteria adopted for this handoff. They are not measured performance claims.

[Independent assessment for joint review](49-independent-assessment.md) · Read before G0. Resolve the staging fixture policy before mutation rehearsals. The assessment changes no acceptance thresholds or sign-offs.

## Work order and scorecard

| Gate | Accountable role | Required evidence | Current status |
| --- | --- | --- | --- |
| G0 · Freeze and restore | Release maintainer | Baseline, offline checks, verified restore, installed inventory | NOT TESTED on restored host |
| G1 · Contain publication | Core and release maintainers | A01, A24, A25 and exposure matrix | NEEDS FIX · candidate installed; remaining runtime evidence in [51](51-g1-publication-containment.md) |
| G2 · Preserve records | Import and desk maintainers | A02–A04, A17–A20, A28 and fault rehearsals | NEEDS FIX |
| G3 · Reconcile meanings | Editor and Core maintainer | A06–A10, A21–A23, A26 and eligibility matrix | NEEDS FIX |
| G4 · Remove ambiguity | Theme and Core maintainers | A11–A16, A27 and compatibility decisions | NEEDS FIX |
| G5 · Bound growth | Performance reviewer | A05 and reproducible measurements | NOT TESTED |
| G6 · Independent acceptance | Engineering and editorial reviewers | All 28 dispositions, earlier release checks, rollback proof and approvals | NOT TESTED |

**Pass rule.** Use PASS, NEEDS FIX or NOT TESTED. Missing proof blocks advancement. Fix confirmed defects and rerun the affected gates. For a suspected orphan or intentional difference, close only with an explicit retain, retire or consolidate decision, source and runtime evidence, owner and regression coverage. Deferral alone cannot close a finding. A changed candidate invalidates affected passes. Rerun the complete release suite on the final pair. Track proposed features separately so passing these gates does not require implementing the features they precede.

## QA log · December 28, 2026

| Check on f86c301 | Result | Scope |
| --- | --- | --- |
| GitHub compare from 22bb729 | PASS | One merge commit, zero file differences |
| Source reference review | PASS | 129 named PHP declarations, 68 hook and registration sites and 105 schema paths with required flags matched. Four helpers have no other reviewed code references and one has three test lines only. |
| `python3 tests/check-recovery.py` | PASS | Snapshot inventory, URL preview and template checks |
| `python3 tests/check-release.py dist` | PASS | Current clean plugin and theme ZIP parity |
| `python3 tests/check-staging.py` | PASS | Offline packaging and host checks. Runtime preview policy still requires G1. |
| `node --check` on menu.js, activity.js, desk.js and import.js | PASS | Syntax only |
| PHP lint, WordPress, browser, restored-host and load tests | NOT TESTED | No PHP CLI or disposable WordPress installation here. No claim about active site behavior. |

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

## Future work after sign-off

Return to [39](39-phase-2-5-organizing-and-civic-participation.md) for the original limited city and county pilot. Revalidate the baseline, then use [40](40-phase-2-5-agenda-minutes-notes-and-decisions.md) for identity and evidence before public decisions, and [41](41-phase-2-5-priority-deadlines-and-discovery.md) for the separately versioned triage proposal. Retain their original acceptance matrices. No production deployment or Phase 3 decision follows automatically.


## G1 checkpoint · 9aa3667

The user-approved gomadr.com fixture visibility policy and two-state staging matrix are in [51](51-g1-publication-containment.md). Final staging posture: marked theme, clean Core, Homepage preview on, 10 active synthetic meetings/60 items, three ordinary homepage selections. Keep the seven-gate hold; no production deployment or newer feature work. Remaining G1 proof includes hosted role cases, legacy/starter provenance and an upstream cache HIT/invalidation test with the operator; record exact scope and results before closing.


## G1 closeout and Phase 2.5 preparatory track · December 28

See [51 residual case matrix](51-g1-publication-containment.md#outstanding-g1-evidence-in-execution-order). All eight source/test changes were already pushed and the four package hashes verified. Latest user direction authorizes beginning Phase 2.5. Proceed with a separate draft branch for planning, synthetic editorial rehearsal and offline-only checks; **no new runtime readers, persisted state, writers, schema or live collection/deployment** while activation hold remains. No gate score, release pair or wire version changes. Continue G0–G6 in the stated order. The gomadr.com public fixture policy stands; do not treat visible, labeled demos as failures. G1 residual evidence remains required.


## Phase 2.5 preparatory kickoff · December 28, 2026

See [52 · source-to-editor rehearsal](52-phase-2-5-kickoff.md). User directed beginning Phase 2.5 alongside open stabilization work. Separate draft branch, no runtime activation. Offline fictional observation comparison is tested (10 cases); manual source and editorial rehearsal, gate review and all original runtime acceptance cases remain NOT TESTED. Current source revision deployed 9aa3667, release pair 0.4.0-alpha.1, Weekly JSON 0.1.0-draft, 0/7 sign-offs.

## December 28, 2026 · Phase 2.5 pilot checkpoint

[53](53-phase-2-5-live-source-review.md) records next pilot checkpoint (27 unit tests, no browser pass, all four source windows unverified). Current installed 9aa3667 remains unchanged, G1 NEEDS FIX, 0/7 gates signed off, no runtime activation or closure.
