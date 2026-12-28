# Sonoma County Conservation Action | Engineering handoff


### December 28, 2026 · Live source pilot and Command Center review checkpoint

[PR #9](https://github.com/mattcallaway/new_scca_theme/pull/9) · [Pilot evidence and restart instructions](docs/53-phase-2-5-live-source-review.md). Manually observed 10 official calendar records across Dec 2026/Jan 2027; sampled seven matching RSS IDs across three windows (County December RSS and independent complete coverage still unchecked). Dated worksheet, offline RSS reader and interactive standalone review workbench generate 16 staff review tasks; 27 unit tests and JavaScript syntax check pass; browser interaction/mobile/desktop/accessibility testing blocked by missing Chromium executable. No new WordPress integration, scheduler, deployment, public data write, mail or gate sign-off. Current gomadr.com revision 9aa3667, release pair 0.4.0-alpha.1, Weekly JSON 0.1.0-draft, G1 NEEDS FIX, 0/7 gates signed off and 28 audit dispositions unchanged. Next: finish County RSS and independent coverage, confirm reviewer/source owner, read documents and reconcile revisions, repeat in second cycle; get gate review before runtime activation. Paused at user's request to conserve credits.

## First task · Stabilize merged main before Phase 2.5

**HOLD · 0 of 7 gates signed off.** Start with a verified private restore, then prevent unintended writes and public exposure. Follow the [Phase 2.5 handoff and benchmarks](docs/47-phase-2-5-handoff.md) and [integration contracts](docs/48-integration-contracts.md). The [full audit record](HANDOFF.md#full-audit-record-for-the-next-maintainer) covers A01–A28. Original Phase 2.5 goals in documents 39–41 are **future work**. This order supersedes earlier instructions below.

[PR #1](https://github.com/mattcallaway/new_scca_theme/pull/1) merged into main at [f86c301](https://github.com/mattcallaway/new_scca_theme/commit/f86c301dd3b53b183aa88dd78f8e02d0b0940d38). The release pair remains 0.4.0-alpha.1 with Weekly JSON 0.1.0-draft. Merge and documentation updates do not deploy WordPress.

**For joint review** · [Independent assessment of the merged source](docs/49-independent-assessment.md) covers the A20 clarification, unresolved staging policy, partner selection and recommended G0–G6 sequence. All findings remain open.

### December 28, 2026 · G1 continuation on gomadr.com

[PR #8](https://github.com/mattcallaway/new_scca_theme/pull/8) now includes the G1 containment candidate at [9aa3667](https://github.com/mattcallaway/new_scca_theme/commit/9aa3667706ef38f85f95e638de814ac4ce88e06a), installed as the clean Core and matching gomadr-marked theme. Both WordPress hosts are verified as https://gomadr.com. The user clarified that visible fictional fixtures and labeled visual placeholders are appropriate on the approved test server. The 10 demo meetings and 60 agenda items were withdrawn, verified absent on signed-out public surfaces, and reactivated. The 10 auto-added demo homepage flags were then cleared to preserve the original three source-backed meeting picks. The Homepage placeholder switch is re-enabled. Public queries and direct REST deny explicitly tagged fixtures on unapproved/mixed hosts; closed content is rendered without stored participation links or forms. Clean/staging packages and real WordPress local runtime checks pass, including roles and mixed hosts. The same staging routes reflected the withdrawal and restoration. No upstream cache HIT was demonstrated, and actual per-role staging login, full legacy/starter provenance inventory and protected/provider closure matrix remain unverified. **G1 remains open; Phase 2.5 remains HOLD, no gate signed off.** See [G1 evidence](docs/51-g1-publication-containment.md). The release pair remains 0.4.0-alpha.1 and the Weekly JSON contract remains 0.1.0-draft.


### December 28, 2026 · G1 closeout record and Phase 2.5 kickoff direction

The user asked to fully document G1, commit/push all local work and begin Phase 2.5. [G1 closeout ledger](docs/51-g1-publication-containment.md#continuation-closeout-ledger--december-28-2026--g1-work-recorded-not-signed-off) records the exact eight-file byte-for-byte reconciliation at 9aa3667, four artifact hashes, completed tests, all residual hosted-role/host/preview/provenance/closure/cache cases, their owners and pass thresholds. No application source change or deployment in this continuation. G1 is **NEEDS FIX**, 0/7 signed off; no audit case is falsely closed. PR #8 stays open. Start a distinct Phase 2.5 review-only branch based on this record: planning, synthetic rehearsal and offline tests without enabling new public readers, writes, live fetches, schema, provider transactions or deployment. Continue G0–G6 independently and review activation at G6. On gomadr.com visible labeled fixtures are explicitly approved; no need to close the test site or suppress them. All existing release and weekly input versions remain unchanged.


### Phase 2.5 kickoff · separate draft branch · December 28, 2026

[Phase 2.5 source-to-editor rehearsal](docs/52-phase-2-5-kickoff.md) begins the requested work, with a nonintegrated executable experiment under `experiments/phase-2-5/` (10 unit checks PASS; no WordPress state, schema, scheduler, live source or provider writes). The first slice models provider-scoped identity, packet revisions, reschedules, missing/cancelled observations, conflicting IDs, replay and failed sources as private suggestions, never public facts. The document carries the proposed two-body/two-cycle workflow, source discovery candidates, weekly email handoff, outcomes/priority plan, dependencies, limitations and next step. Current gomadr application 9aa3667 and release/JSON versions unchanged. No G1 or other gate is closed; G1 residual proof remains tracked in [51](docs/51-g1-publication-containment.md). Keep implementation/activation hold on installed runtime pending review; this branch is not production or deployed staging code.

## Required reading for every change and handoff

Read the [technical map](docs/11-technical-map.md), [codebase map and maintenance contract](docs/42-codebase-map.md), [function index](docs/43-function-index.md), [vocabulary and flags](docs/44-vocabulary.md), [weekly field dictionary](docs/45-weekly-fields.md), [audit findings](docs/46-audit-findings.md), [gate record](docs/47-phase-2-5-handoff.md) and [reader and writer contracts](docs/48-integration-contracts.md) before planning, coding or handing off work.

Use the established terms and keys. Search for an existing owner before adding a helper, flag or synonym. Document new terms, aliases, functions, tests and behavior in the affected references in the same change. Mark proposals as future work until verified. **Repeat this requirement and the links in every successor handoff**, including replacements and summaries. Carry forward the revision, release pair, schema version, all finding dispositions, gate statuses, verification gaps and next check.

### Audit evidence and limits

December 28, 2026. Compared the merge with the pull request tip 22bb729 and found zero changed files. Reviewed first-party theme, Core, admin flows, schema, tests, packaging and staging tools. Rechecked 129 named PHP declarations, 68 registration and hook sites, the five helpers without other application references and 105 weekly field paths. Clean release packages, staging packaging, recovery inventory and all four JS syntax checks passed. These checks establish source and package consistency only.

PHP CLI was unavailable. WordPress, browser, cache, role, performance, assistive technology and database checks remain outstanding. No production or staging site was changed. Issues [#2](https://github.com/mattcallaway/new_scca_theme/issues/2), [#3](https://github.com/mattcallaway/new_scca_theme/issues/3), [#4](https://github.com/mattcallaway/new_scca_theme/issues/4), [#5](https://github.com/mattcallaway/new_scca_theme/issues/5) and [#6](https://github.com/mattcallaway/new_scca_theme/issues/6) were open at audit time. Preserve the baseline and repeat failed or unrun checks with evidence.

## Full audit record for the next maintainer

**All 28 findings are open.** A01–A16 were rechecked against the merge. A17–A28 extend the review. “Observed” describes source behavior. “Investigate” is a hypothesis or a policy decision that requires evidence. No incident or live orphan count is inferred. Gate numbers set the order of work. Read the linked evidence and test procedures before making changes.

| ID | Gate | Observed in the merged tree | Investigate, resolve and demonstrate |
| --- | --- | --- | --- |
| A01 | G1 | The clean plugin includes a starter writer that can publish, create media and change settings. The weekly demo host guard is separate. | Remove the writer from production or block it server-side. Verify zero writes and trace existing samples across all delivery channels. |
| A02 | G2 | Meeting matching supplements source keys with same-body and date candidates. Multiple candidates block. | Exercise joint, regular and special sessions, corrections, repeated titles and renumbering. Preserve distinct IDs and require staff resolution of ambiguity. |
| A03 | G2 | Weekly apply, rollback and desk apply share a lock with cleanup on normal exit. A terminated worker may strand it. | Establish ownership, age, recovery and exclusion. Rehearse interruption and concurrent edits without clearing a live lock. |
| A04 | G2 | Undo checks snapshots and some links, then trashes sequentially. Settings, ordinary content and external links escape this scan. | Inventory dependencies, log residual IDs and prove safe resume after interruption. See A17 for a specific omitted field. |
| A05 | G5 | Activity, desk and matching read large collections before paging. | Measure query count, latency, memory, parity and write cost at three scales. Profile the hottest reads before proposing an index. |
| A06 | G3 | Desk list formats and sorts raw midnight. Public views treat unverified midnight as unknown. Sidebar already shares public IDs. | Unify time interpretation. Recheck real midnight, blank, invalid, tied and daylight-saving times. |
| A07 | G3 | “Approve” can assign tags, publish a child, or toggle its visibility. Writers use different label rules. | Make verbs explicit, consolidate assignment semantics and test each role and entry point without changing unrelated permissions. |
| A08 | G3 | The import review string, featured lead, local slot, duplicate-suppression ID and proposed rating represent different meanings of priority. | Keep current review behavior isolated. Confirm no existing field is silently treated as numeric priority or public urgency. |
| A09 | G3 | Scalar and plural relationships reach different surfaces. Partner credit applies to a whole record. | Trace each direction. Require renewed permission if a credited set changes. Verify a second partner cannot inherit unintended credit. |
| A10 | G3 | An empty body area can replace fallback areas. A stored list of seeded slugs cannot verify term existence. | Reconcile restored terms, explicit locations and body coverage. Resolve missing keys without guessing from venue text. |
| A11 | G4 | Four lower sections are ordered, then filtered, deduplicated and capped. Setup still displays 0.2.1. | Distinguish order from visibility. Trace all slots and labels, remove stale version claims and verify starter action eligibility. |
| A12 | G4 | `scca_week` has no other reviewed mention and ends Sunday. Public selection can cross weeks. | Check integrations, document the four-meeting rule and prove Sunday to Monday behavior before retirement. |
| A13 | G4 | `sca_cta`, `sca_copy` and `sca_week_context` lack other reviewed mentions. `scca_agenda_items` has only test references. | Check snippets, child themes and API commitments. Retain with owner and coverage or deprecate with migration proof. |
| A14 | G4 | A probe for `sca_hub_home` gates logic that calls another renderer. Old panel markup and unused calendar locals remain. | Check old panel links, missing Core and mixed versions. Remove dead reads only after fallback tests. |
| A15 | G4 | Older labels, attribution fields, sample removal and CSS have incomplete or shared usage. | Trace settings through HTML, templates, mobile styles and restored records. Preserve required compatibility and document each disposition. |
| A16 | G4 | Editions, outcomes and placements have staff-side uses without equivalent public automation. | Retain the models. Test that no internal result, evidence or draft promotion appears publicly by accident. |
| A17 | G2 | Undo omits `_scca_requires_meeting` from the scalar dependency list. A restored or programmatically linked action could reference the batch. | Determine reachability through each writer. Block removal of a referenced draft and report the dependent ID even for legacy links. |
| A18 | G2 | Bulk desk writes are sequential. Parent state is captured at review, but individual rows are rechecked against their own snapshots as the loop advances. | Rehearse a parent change after confirmation and failure on the second child. Recheck dependencies and reconcile every completed, skipped or failed ID. |
| A19 | G2 | Structured edits check their own version. Scalar details, page links and partner credit save separately. One group can save even if another is stale. | Reproduce two-editor changes. Preserve the newer data, report partial saves and prevent a stale relationship from granting credit. |
| A20 | G2 | The preview warns that omitting a new meeting skips its children. A checked child can still be excluded from the final work list. New items for existing editions require manual inclusion. | Preview effective selections and omissions. Reconcile created, reused and excluded item IDs with edition membership before reporting success. |
| A21 | G3 | Discovery can accept past pending meetings. Desk child approval uses that same history rule. | Decide how unconfirmed history is labeled. Prove rollover alone cannot imply a meeting occurred or a vote passed. |
| A22 | G3 | The unfiltered group list can include a meeting or child with no tags or place. Discovery rows require at least one dimension. | Explain a marked meeting missing from the full hub. Define unclassified content handling and test zero, one and two dimensions. |
| A23 | G3 | A linked item action needs an explicit relationship plus overlapping tags and places. Only the separate meeting dependency binds the action lifecycle globally. | Test independent and bound campaigns after cancellation, correction and expiry. Reject unrelated asks and give staff an exclusion reason. |
| A24 | G1 | The staging marker branch checks only the home host and bypasses the normal environment and placeholder toggle. Desk demo approval checks both hosts. | Align preview policy, test mismatched hosts and verify that turning off previews actually removes test presentation. |
| A25 | G1 | Archive queries split by date. The theme can still display inactive titles and links. Public types also register REST support. | Define permitted historical visibility and test each route signed out. Separate harmless history from prohibited sample, private and actionable content. |
| A26 | G3 | Multi-day events store the last day but current eligibility rejects any earlier start day. Hub classification also uses the start. | Decide whether ongoing events remain actionable. Verify first, middle, last and following days across cards, registration and archives. |
| A27 | G4 | The connected homepage, legacy summary and full hub use different ranking and paging rules. | Preserve intentional differences, test conflicting dates and pins and explain the winner on each surface. Eliminate contradictory or stale calls to action. |
| A28 | G2 | The import change digest depends on serialized input order. Local references are removed but alternate key ordering can still change the digest. | Replay equivalent reordered JSON and distinguish it from a substantive correction. Preserve old keys and snapshots. Never create a duplicate or silently replace staff edits. |

**Unresolved beyond source review.** Verify installed plugin and theme versions, real PHP and WordPress targets, active custom snippets, calendar owner, role changes, cache behavior, legacy links, actual database orphans and restored content. Keep private evidence out of Git. The next owner must record observed outcomes and unresolved exceptions individually. No issue is closed by this handoff.

### December 28, 2026 · G1 candidate installed on gomadr.com

[PR #8](https://github.com/mattcallaway/new_scca_theme/pull/8) records the installed clean Site Core and gomadr-marked theme candidate at `f4ac46c`, after the recovery rehearsal in [PR #7](https://github.com/mattcallaway/new_scca_theme/pull/7). The starter was absent, sampled requests made no tracked writes, and the three homepage selections and two completed batches matched. Signed-out demo visibility, remaining host and role cases, and preview-off and cache transitions are recorded in [the G1 checkpoint and handoff](docs/51-g1-publication-containment.md). The release headers remain 0.4.0-alpha.1 and Weekly JSON remains 0.1.0-draft. G1 and A25 remain open.

## Earlier checkpoints and future proposals

The following material records project history and feature intent. Use the gate order above for the next session.

**December 28, 2026 · [Phase 2.5 priority and timing plan](docs/41-phase-2-5-priority-deadlines-and-discovery.md).** Read document 41 before changing the weekly writer, parser, staff queue or public ranking. First rehearse a priority 3 due today and a priority 1 due next week. Preserve legacy imports and existing identity keys. Keep staff overrides separate from original values and require independent verification for public cutoffs. The new triage object is a proposal. Do not send it to the current ZIPs. Run the 21 additional cases before enabling the new producer.

## Planning context · December 28, 2026 · Phase 2.5 planning

Read [the Phase 2.5 implementation plan](docs/39-phase-2-5-organizing-and-civic-participation.md), [technical map](docs/11-technical-map.md) and [decision register](docs/05-roadmap-and-decisions.md). [The organizing ideas](docs/38-organizing-and-elections-ideas.md) explain the longer-term direction. Phase 3 is undecided. The new examples, fields and checks are proposals. No schema change, deployment, paid service or automatic contact is authorized by these documents.

**Baseline.** Use current `main` and review the diff from f86c301 before editing. Commit [c320228](https://github.com/mattcallaway/new_scca_theme/commit/c32022892ae806dc0ec14bfdc974db1d99bad540) contains the paired 0.4.0-alpha.1 build and [422ebcc](https://github.com/mattcallaway/new_scca_theme/commit/422ebcce93dcbeb0a6d1edcb9309a3bd041d6be5) adds the discussion. Confirm installed versions separately. Ignore older independent upgrade advice below for this pair.

1. When development is authorized, reproduce [the alpha baseline](docs/37-connected-public-experience.md) on a disposable restore. Preserve the original ZIPs, old email links, selected IDs and staff settings. Keep issues #2 through #6 open pending real evidence.
2. Choose one city and one county body with differing contact rules. Trace one approved agenda item through a formal submission route, verified disposition and follow-up. Build private previews first. No public projection from raw internal posts or partial saves into the structured relationship form.
3. Extend Meetings, Public preview, Homepage and Add & edit content in place. Check the old workflow and role boundaries before activating any public addition. Keep the existing theme composition and unchanged demo isolation.
4. Follow the sequence and acceptance matrix in sections 7–9 of the plan. New checks begin NOT TESTED. Log device, evidence and owner. Review two weekly cycles before proposing expansion or a Phase 3 scope.

**Known traps.** Upcoming groups drop history. Use the approved historical item selection for outcomes. An agency inbox may not accept formal comments. Check every purpose separately. A published partner cannot establish project consent. Validate actual production PHP before launch and keep addresses out of the pilot.

**December 27, 2026 · Former branch `codex/restored-site-recovery` · [Merged PR 1](https://github.com/mattcallaway/new_scca_theme/pull/1)**

## Connected public experience · 0.4.0-alpha.1 · December 27, 2026

[Install, test results, open issues and remaining plan](docs/37-connected-public-experience.md) · [Site Core ZIP](dist/scca-site-core-0.4.0-alpha.1.zip) · [gomadr.com theme ZIP](dist/scca-action-gomadr-0.4.0-alpha.1.zip)

Install Site Core first, then the paired staging theme. This supersedes the earlier separate upgrade instructions below. No records need reimporting. Production remains unchanged.

The [Phase 1 selection rules](docs/35-phase-1-connect-what-we-built.md) and [Phase 2 composition A](docs/36-phase-2-redesign-the-public-experience.md) guide this alpha. Keep the shared GET filters, four marked meetings, individual agenda links, visible membership paths and Command Center public preview together. Confirm legacy destinations, calendar coverage, cache behavior, accessibility and editorial approval before release.

## Earlier build · Command Center · Site Core 0.3.0-alpha.4 · December 27, 2026

[Staff walkthrough and verification](docs/34-command-center.md) · [Plugin ZIP](dist/scca-site-core-0.3.0-alpha.4.zip)

Meeting controls now open first. Review publication, homepage placement, agenda approvals and issue tags separately. On gomadr.com use Activate demo for the existing fictional import and Return to drafts after testing. Keep the alpha.1.13 theme. Local testing only.

## Presentation checkpoint · December 27, 2026

[Activity hubs and editor walkthrough](docs/33-activity-hubs.md) · [Site Core alpha.3](dist/scca-site-core-0.3.0-alpha.3.zip) · [gomadr-only theme alpha.1.13](dist/scca-action-gomadr-0.3.0-alpha.1.13.zip)

Built against 9d2bc32. Current Git packages are ahead of the previously observed staging versions. Review eligibility in SCCA → Activity hubs before diagnosing an empty selection. Keep imported dates intact. No server changes.

## Stage 2 development checkpoint · December 27, 2026

[Weekly uploader guide and QA](docs/32-weekly-uploader.md) · [Site Core 0.3.0-alpha.2 ZIP](dist/scca-site-core-0.3.0-alpha.2.zip) · [Companion schema](plugins/scca-site-core/companion.schema.json)

Built from 2b8eb95. Locally tested only. The Weekly JSON menu handles the original two companions. Existing records require manual reconciliation. Keep the separate historical starter importer away from restored data. Verify the draft workflow on the test server before connecting public placement and participation controls.

## Stage 1 development checkpoint · December 27, 2026

[Stage 1 organizing foundation](docs/31-organizing-foundation.md) · [Site Core 0.3.0-alpha.1 plugin ZIP](dist/scca-site-core-0.3.0-alpha.1.zip)

Built from 7c55e0e. The plugin candidate is newer than the last observed staging install. See the linked QA log and upgrade notes before testing. Existing public meeting fields remain in use. The new internal records are independent of the older starter importer. Next define the companion JSON contract.

## 1. Resume here

The goal is a dependable organizing site where residents can understand a local issue, act, and find the next public decision. [README](README.md) tracks outcomes and history. This file describes how to reproduce and extend the implementation. The work is still in alpha.

| Surface | Current state |
|---|---|
| [Staging](https://gomadr.com/) | SCCA Action 0.3.0-alpha.1.12, Site Core 0.2.1. Public visitor views confirmed. Treat all staging output as public. WordPress 7.2 and PHP 7.4.33 were reported by staging Site Health during this work. Recheck before compatibility decisions. |
| [Production](https://scconservationaction.org/) | Reference only. Runtime, backups and delivery remain unverified. No cutover. |
| Git | Compare the merged baseline, current main and local changes before edits. [e7cd3e1](https://github.com/mattcallaway/new_scca_theme/commit/e7cd3e128b0689f370b5262263010b1788da2953) introduced the hybrid study build, [2a2d644](https://github.com/mattcallaway/new_scca_theme/commit/2a2d6446cef5c34b4fba524ad91b434423aac7c2) the visitor preview and [fbbda78](https://github.com/mattcallaway/new_scca_theme/commit/fbbda786bf29aceb1b0936e4fca4a156b6a5f309) the current header. |
| Settings outside Git | Nimble site-wide header/footer uses the active theme. Main is assigned to Primary. WPCode global header scroll script was removed. Conditional snippet 4024 skips Donate, leaving gala/event handling intact. Autoptimize and legacy calendar snippets remain active. Verify before changing anything. |

### Recovery status against the original P0 register

| ID | Result | Next proof needed |
|---|---|---|
| 01 Shell | Published theme header and footer once. Fallback fires at wp_footer only if needed. [Anonymous navigation](docs/25-visitors.md) has 25 menu links, five submenu controls and dedicated Donate. | Physical phones, zoom, long labels, focus order, disabled JS and assistive technology. |
| 02 Builder | Board 4059 retained biographies. Canvass Hub 4663 recovered a 408-character module and one link for administrator review only. | Review original dates, audience and destination. Map five missing home 3988 locations individually. Avoid restoring stale promotions. |
| 03 Scripts | Dollar-alias error removed. Donate rendered 27 inputs and two frames in signed-out tests. Closed December event returned the provider’s closed notice. | Broader provider coverage, slow or blocked scripts and approved delivery tests. |
| 04 Lead | No automatic ordinary-post lead. Expiration rules remain on structured records. Study feature on unassigned staging only. | Execute PHP fixture and staff workflow test with dates and password-protected content. |
| 05 Calendar | Real weekly disclosure preserved. Desktop anonymous calendar rendered eight event elements. Empty structured meeting archive links to it. | Confirm unknown times, cancellations, source completeness, calendar refresh owner and manual edits. |
| 06 Recovery | Intentional missing route displayed search, Home and News. Empty meetings archive also offered a calendar exit. | Verify actual HTTP status and canonical redirects. The legacy Spanish route showed a thin historic page during retest. |

### What to preserve

The global switch fixed shell ownership. Do not globally disable Nimble. Calling the missing location alone did nothing. Theme functions register it on wp before Nimble schedules callbacks at template_redirect. The index template invokes it only under the staging, capability, page and password guards. Keep the admin preview out of public caches. Do not publish unreconciled historical material. Never run starter setup on the restored site.

Read [AGENTS](AGENTS.md), [design contract](DESIGN.md), [decision register](docs/05-roadmap-and-decisions.md) and [cutover procedure](docs/24-cutover.md). The owner has authorized staging development. Production writes, destructive database work and real transactions need separate approval.

## 2. Product direction and fixed constraints

Residents should quickly learn what changed in Sonoma County, who decides, why it matters, what SCCA's documented position is and how to participate. Information leads. Action and organizing follow closely. Give readers useful reporting even in a quiet week.

- Use the [newsroom, organizing and civic studies](design/review/README.md) as historical comparisons. The [hybrid](design/hybrid/README.md) is the selected direction. Desktop pairs editorial reporting, action and volunteer opportunities and government decisions. Mobile presents the lead and both participation links before the calendar. Preserve the position of the primary action even when photography is missing.
- Use the original SCCA identity, restrained typography, rules and actual people and places. No AI-generated imagery anywhere, including drafts, samples, illustrations, textures, icons and backgrounds. See the [SCCA source list](design/review/sources.json). Verify provenance and permissions independently. The old generated river fallback and its packaging requirement were removed in 0.2.0. A restored source thumbnail still references a ChatGPT-named file. Exclude it from future reuse.
- Use Lorem ipsum only as unmistakable staging filler. Never invent SCCA positions, votes, deadlines, endorsements, contacts, support links or public meeting details. The hostname marker controls generated filler on the staging build. Hardcoded legacy text must be handled separately.
- English first. Keep Spanish readiness in the architecture. Review existing Spanish destinations before redirecting. No new translation system or placeholder translation is authorized.
- Design both public and staff tasks for phones, keyboards and wider displays. Preserve routes, accessible alternatives and membership paths. Do not collect payment credentials or recreate the CRM in WordPress.
- Keep database dumps, ZIP backups, private URL mappings, user information, internal notes, CRM records, API keys, raw HTML captures and server logs outside Git. Only public summaries and vetted evidence belong here. This review does not authorize production changes, real submissions, outreach or irreversible migration.

## 3. How we got here

| Checkpoint | Evidence and operational consequence |
|---|---|
| 0.1.1 | [Original staging baseline](docs/13-staging-0.1.0.md) provided structured content, manual weekly curation and basic publishing controls. The large slogan and scene occupied the screen while the main action could lead to an empty section |
| [Design comparison](https://github.com/mattcallaway/new_scca_theme/commit/4e818d11d184d287f0cd2f114161862d3f7e347b) | Three responsive studies with authentic content, board and staff, history, land acknowledgment and 107 linked News entries. Static studies do not update themselves |
| [Hybrid](https://github.com/mattcallaway/new_scca_theme/commit/c986fbb7e1d7e04e0d27b81b39921e0248aee59b) | Combined the editorial lead, action and volunteer routes, civic schedule and archive. The historic SMART lead and Santa Rosa dates were independent examples |
| [0.2.0](https://github.com/mattcallaway/new_scca_theme/commit/b3483812df9928ed66873bfebed3c56944dfed6a) | [Hybrid implementation](docs/14-hybrid-0.2.0.md). Earlier local seed succeeded. Public staging showed only sample content before restore. Media-first processing could abort before pages were created. Exact host failure unknown |
| [0.2.1](docs/15-hybrid-0.2.1.md) | One authenticated request per item, saved progress, pause, resume, per-item failures, JPEG uploads, domain diagnostics, quiet-week fallback and footer improvements. Clean local behavior does not establish plugin compatibility on the restored site |
| After Updraft | The original site's public records returned. Nimble global markup and older widgets now interact with the hybrid. The current problem is integration and editorial assignment. The 107-story starter index is a category snapshot within the larger historical corpus. Do not add it to 143 or create duplicate posts |

## 4. Historical restore findings before alpha.1

**Observed.** The [inventory](docs/audit-2026-12-27/public-record-checks.csv) compares public REST records. Of 263, 254 had equal extracted text and nine differ. We checked 90 rendered records, including all 63 whose API text was empty. Twenty-seven of the 90 exposed Nimble body locations. Thirty-six had EveryAction markers. These measures overlap. The [earlier backup study](docs/08-backup-audit-and-meeting-renewal.md) counted database bodies using a different method.

**Observed.** Six routes at two sizes had a Nimble header and a zero-height Nimble footer. ID 4059 still renders its board biographies. ID 4663 lost its Customizr-specific placement. ID 3988 retains a legacy weekly widget while the new decisions list is empty. A past event became the automatic lead. Multiple headings, incomplete archives, duplicated form scripts, legacy dollar-sign errors, three workstation links and a Spanish 404 are documented in the [route-level audit](docs/16-restored-site-audit.md).

**Inferred.** Layout ownership and missing theme locations explain part of the discrepancy. Confirm actual builder configuration and storage on a protected clone before writing a compatibility layer. A missing body, empty slot or 404 thumbnail alone does not establish deletion. Public media totals matched at 568 each. Files and derived sizes remain unverified.

**Unknown.** Current signed-in staff experience, precise hosting runtime, real form completion, cancellation handling, provider delivery, role assignments, cron ownership, backup restoration and full private metadata coverage. No public review establishes any of these.

## 5. Code map and ownership

| Entry point | Responsibility and traps |
|---|---|
| [front-page.php](theme/scca-action/front-page.php) | Selected lead and date window, fallback issue or history assignment, central slots, up to four marked meetings, three news rows, history and lower sections. Static page content and loop hooks may introduce old widgets. Inspect emitted markup before removing anything |
| [header.php](theme/scca-action/header.php), [footer.php](theme/scca-action/footer.php), [menu.js](theme/scca-action/menu.js) | Intended site shell, support links, primary menu, mobile toggle, keyboard handling and starter archive filter. These files alone cannot fix global template interception |
| [functions.php](theme/scca-action/functions.php), [index.php](theme/scca-action/index.php) | Directory links, public summaries, placeholders, support URLs, generic records, archive and search behavior. Review filters before adding dedicated page templates |
| [style.css](theme/scca-action/style.css), [hybrid.css](theme/scca-action/hybrid.css), [theme.json](theme/scca-action/theme.json) | Base CSS, responsive hybrid rules and editor settings. Inspect conflicts with Nimble, old CSS, optimization and plugin output at each breakpoint |
| [scca-site-core.php](plugins/scca-site-core/scca-site-core.php) | Registers issues, actions, meetings, events and partners with organize routes. Owns time, eligibility, links, dates and protected metadata. Preserve publication, password, pause and expiration rules |
| [admin.php](plugins/scca-site-core/admin.php), [hybrid.php](plugins/scca-site-core/hybrid.php) | Command Center, stale-save detection, settings restore, homepage slots, labels, excerpts and editorial destinations. Current support links require administrators |
| [display.php](plugins/scca-site-core/display.php) | Public meeting details, agenda source, related work, action links and archive filtering. Never expose the private note as public copy |
| [import.php](plugins/scca-site-core/import.php), [import.js](plugins/scca-site-core/import.js), [starter.json](plugins/scca-site-core/starter.json) | Bundled starter fixture only. AJAX permission and nonce checks, cursor, lock, dependency handling and error report. This is not an Updraft reader, production converter, URL repair engine or meeting harvester |
| [package.py](tools/package.py), [check-release.py](tests/check-release.py) | Build, PHP lint and archive integrity checks. Keep versions in sync across headers, asset versions, build and release tests |

### Runtime order and design constraints

1. Site Core reads staff selections from scca_config. A published eligible priority in its Pacific window wins. An active issue or assigned history can fill a gap. Ordinary posts stay in dated news. On the test build only, the named SMART post supplies a historical example if no lead is assigned. The live article title and text remain untouched.
2. Action and organizing slots resolve independently. Unassigned staging slots can use the approved comment and volunteer examples. CSS places the lead, opportunities and meeting column side by side on wide screens. Phone shortcuts appear before the calendar. The archive train and three portraits are packaged only for the study.
3. The theme uses configured utility destinations when available, then locally published, unprotected pages for unassigned directory slots and Donate. Check that the fallback slugs still match the site after migration. An assigned support URL takes precedence. The explicit production JPEG is intentional. Missing decorative news thumbnails are hidden without modifying media records.
4. Marked meetings are distinct from the legacy weekly shortcode and calendar. Without picks the template can render the real weekly widget inside a disclosure plus staging sample rows. The label uses recognizable numeric dates and Pacific today. Never treat the legacy date label as a verified agenda or a time guarantee.
5. The stylesheet keeps pre-script navigation compact. Mobile uses a fragment fallback until JavaScript enables the menu button. Desktop uses hover or focus before disclosure buttons initialize. Autoptimize can alter timing. Recheck both states after changes.

## 6. Staff workflow on the restored installation

1. Review SCCA → Command Center in a protected environment. Confirm public site, WordPress and media hosts, published counts and active theme. After a database restore confirm settings rather than assuming the previous staging configuration survived. Save pending edits first.
2. Use published real content. Set a current lead, optional Pacific placement dates and summary. Remove any stale introduction override. Check its title, excerpt, featured image and destination. A generic WordPress post has no inherent event expiry. An old post may be eligible when no staff lead is set.
3. Assign a verified active action and an organizing destination such as Get Involved. Separately assign board, history, acknowledgment, contact and news. Confirm the chosen News route. A category archive and the WordPress posts page are not interchangeable with a selectable page. Verify ordinary page content survives any starter archive filter.
4. Mark selected meetings in Organizing details. Verify date, body, official agenda, item number, public rationale, related issue and action. Review the first four chronologically. No verified date means no invented record. Keep official calendar alternatives visible. Check expired, paused, protected and untimed cases.
5. Review navigation and support links while signed out. Approved HTTPS destinations only. Check the primary menu, mobile path, secondary pages, join, renew, donation and footer. A URL passing syntax checks does not establish ownership. Preserve authorized providers and hosted fallbacks.
6. Use a clean release package without the preview marker and turn off generated Lorem ipsum before public launch. Search stored legacy layouts separately. Check for stale content behind caches. The settings restore control reverses the prior layout/settings only. It cannot undo changes to posts, media or users.

### Starter recovery, only if there is a deliberate need

Use [the recovery guide](docs/15-hybrid-0.2.1.md) on a clean test copy. Setup can publish seven pages, three posts, one action, three dated meetings and 16 images. Keep the tab open. Resume after a pause or reload. Inspect errors even at 30/30. Retry after fixing the dependency. The importer reuses recorded IDs and checks slugs and some titles. Review nested pages, renamed items, private matches and stale IDs manually. It does not rewrite existing bodies or recreate staff assignments on every recheck.

State includes `scca_config`, `scca_previous`, `scca_job`, `scca_import_lock`, `scca_starter_ids` and `scca_starter_media`. An abandoned lock expires after three minutes. Preserve these values. Never clear them to force an import. The legacy sample removal control concerns older demo records only.

## 7. Migration and meeting integrity

- Keep existing permalinks, post dates, author attribution, links, attachments and source IDs. Inventory WordPress bodies, shortcodes, Nimble placements, reusable sections and form dependencies separately. Resolve collisions before conversion. Preserve the original disclosure or historical status of dated political content.
- Check exact destinations rather than blind replacement. Many internal anchors already point to staging. Classify site navigation, email, citations, anchor-only destinations, campaign forms and media separately. Preview field-level changes, preserve serialized values through supported tools, skip conflicting edits and retain private before-images for rollback.
- The old calendar's feed, weekly widget and Site Core selections have different responsibilities. In the historical backup 349 of 480 rows stored midnight and 75 Sonoma labels pointed to a county source. These are warnings about old data, not a current feed count. Verify Santa Rosa and the county first, then the remaining cities. Preserve raw source, stable source key, Pacific date, verified time or explicit unknown, jurisdiction, cancellation and reschedule evidence. Missing feed entries need review. A scheduled meeting is not a confirmed vote.
- Plan for manual entry, field-level staff corrections, conflict review, visible failures, reliable refresh and dated approval. Keep public summaries and internal notes separate. Do not automatically turn a scraped item into an SCCA endorsement or call to action.
- Media reconciliation follows content recovery. Check upload originals and file paths before regenerating sizes. The clickable lead and important actions must remain usable when imagery fails.

## 8. Build, verify and roll back

Use a clean checkout based on current `main`. Check for subsequent commits and installed version drift first. Keep the plugin at its verified version unless deliberately testing a plugin change. Use a fresh temporary output path.

```sh
git status --short --branch
git log -5 --oneline
python3 tests/check-recovery.py
python3 tests/check-staging.py
python3 tests/check-release.py dist
node --check plugins/scca-site-core/desk.js
node --check plugins/scca-site-core/import.js
node --check theme/scca-action/activity.js
node --check theme/scca-action/menu.js
php tests/check-home.php
out=$(mktemp -d)
python3 tools/staging-theme.py gomadr.com "$out/scca-action.zip"
python3 -m zipfile -t "$out/scca-action.zip"
```

The staging builder embeds the four study images from design/hybrid/SCCA-Hybrid.html and writes a hostname marker plus the visitor preview tool. No remote media download is required. Inspect WordPress's installed/uploaded comparison before replacing the SCCA Action theme on staging. Never use this ZIP for production. The staging builder does not lint PHP.

For a separate release candidate in an environment with PHP CLI, use the following. A candidate is not a deployment approval.

```sh
candidate=$(mktemp -d)
python3 tools/package.py "$candidate"
python3 tests/check-release.py "$candidate"
sha256sum "$candidate"/*.zip
```

With no directory argument check-release.py checks the historical 0.2.1 files only. With a directory it reads current component versions, verifies source bytes and rejects preview helpers and study images. The release builder refuses existing outputs. PHP CLI was unavailable here. Python staging, offline inventory, historical archive and JS syntax checks passed. The version-aware checker also passed against temporary source ZIP fixtures. The PHP fixture and release packaging with lint remain unrun.

### Reproduce the signed-out review

1. With the test build active, open Tools → SCCA visitor preview as an administrator. The inner homepage is loaded with the credentialless attribute. Use supporting Chromium and verify no logged-in body class, toolbar or setup notice. If these appear, discard the run and use a separate clean browser session.
2. Exercise 320, 390, 880, 1050 and 1440. Check desktop navigation before and after #primary.ready, open all disclosures, test Enter, Escape, focus return, search and the linked logo. Ensure Donate and the mobile action shortcuts fit. [Visitor evidence](docs/25-visitors.md) distinguishes actual body widths from frame sizes.
3. Follow Donate without submitting, Board & Staff and All meetings. Check the full calendar after it loads. Preserve titles and biographies when resolving duplicate headings. Repeat on independent phones and with assistive technology before release.
4. Compare quick results with [published layout checks](docs/22-alpha-layout.md) and [hybrid field log](docs/23-alpha-hybrid.md). Stale search retrieval or an empty first paint is insufficient evidence of failure. Never use an admin preview alone to certify the public site.

### Rollback boundaries

Keep a verified restorable copy before consequential changes. Rebuild an earlier staging theme from its commit in a separate checkout with the same staging hostname and reinstall that archive. To reverse only the latest layout, use 2a2d644 and retest. That version has the first-paint shift. WordPress settings and restored modules are separate rollback layers. See [staging changes](docs/22-alpha-layout.md) before touching them. Never overwrite recent submissions by restoring a stale database. Cutover and private recovery records belong outside this public repo.

## 9. Earlier follow-up items to incorporate into G0–G6

- Start with the anonymous keyboard and zoom retest. Resolve section heading ownership at the template boundary. Board currently has two builder H1s around the WordPress title. Never broadly rewrite provider form HTML. Preserve heading relationships and counts of bios, links and forms.
- Recheck all placements on 3988, 4059 and 4663 with a restricted copy. Record keep, move, archive or omit decisions for each. Review before exposure. Repeat the [baseline](docs/16-restored-site-audit.md) when final data is available. Do not clean temporary data twice.
- Exercise Command Center selections with a second editor and controlled time boundaries. Test stale saves, staff overrides, expiration, cancellation, missing dates and settings restore without mailing or importing. Prioritize real public participation over the study.
- Build read-only inventory comparisons before conversion batches. Use [cutover gates](docs/24-cutover.md) for final media, URL, cache, form, analytics and scheduler work. No automatic database repair.
- Update this handoff, the README, decision register, changelog and QA log with each checkpoint. Record what failed and what superseded it, exact routes, installed versions, evidence and rollback. Never commit secrets or private traces.
