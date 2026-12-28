# Sonoma County Conservation Action | WordPress redevelopment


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

**December 28, 2026 · [Phase 2.5 priority and timing plan](docs/41-phase-2-5-priority-deadlines-and-discovery.md).** The proposed weekly writer and importer contract gives every agenda item a suggested 1–3 priority, staff task and review time. Public cutoffs require separate evidence. See the [writer instructions](docs/30-edition-import.md#what-to-ask-the-weekly-writer-for) and [minutes workflow](docs/40-phase-2-5-agenda-minutes-notes-and-decisions.md). Continue using 0.1.0-draft with the current uploader. No release change.

## Future pilot after G6 · Phase 2.5 · December 28, 2026

[Organizing and civic participation plan](docs/39-phase-2-5-organizing-and-civic-participation.md) · [Technical map](docs/11-technical-map.md) · [Engineering handoff](HANDOFF.md) · [Original discussion](docs/38-organizing-and-elections-ideas.md)

The proposed pilot connects Meetings to Watch to official participation routes, verified outcomes, coalition opportunities and representative lookup. It keeps the current homepage and adds a small follow-up queue to the existing Command Center. Start with one city, one county body and two weekly cycles. Phase 3 is undecided.

**Planning only.** The current installable pair is still 0.4.0-alpha.1. Use [the staging guide](docs/37-connected-public-experience.md) for downloads, open issues and rollback. No new ZIP or live change accompanies this plan.

**December 27, 2026 · Staging theme and Site Core 0.4.0-alpha.1 · Production unchanged**

## Connected public experience · 0.4.0-alpha.1 · December 27, 2026

[Install, test results, open issues and remaining plan](docs/37-connected-public-experience.md) · [Site Core ZIP](dist/scca-site-core-0.4.0-alpha.1.zip) · [gomadr.com theme ZIP](dist/scca-action-gomadr-0.4.0-alpha.1.zip)

Install Site Core first, then the paired staging theme. This supersedes the earlier separate upgrade instructions below. No records need reimporting. Production remains unchanged.

The [Phase 1 selection rules](docs/35-phase-1-connect-what-we-built.md) and [Phase 2 composition A](docs/36-phase-2-redesign-the-public-experience.md) guide this alpha. Keep the shared GET filters, four marked meetings, individual agenda links, visible membership paths and Command Center public preview together. Confirm legacy destinations, calendar coverage, cache behavior, accessibility and editorial approval before release.

## Earlier build · Command Center · Site Core 0.3.0-alpha.4 · December 27, 2026

[Staff walkthrough and verification](docs/34-command-center.md) · [Plugin ZIP](dist/scca-site-core-0.3.0-alpha.4.zip)

Meeting controls now open first. Review publication, homepage placement, agenda approvals and issue tags separately. On gomadr.com use Activate demo for the existing fictional import and Return to drafts after testing. Keep the alpha.1.13 theme. Local testing only.

[Staging site](https://gomadr.com/) · [Production reference](https://scconservationaction.org/) · [Merged PR 1](https://github.com/mattcallaway/new_scca_theme/pull/1) · [Engineering handoff](HANDOFF.md) · [Selected hybrid](design/hybrid/README.md)

The recovery branch was merged into `main` in PR #1. The two 0.2.1 ZIPs in `dist/` are historical 0.2.1 packages. Do not use the old theme ZIP to reproduce the current site. There is no approved 0.3.0 production release.

## Earlier development candidate · December 27, 2026

[Activity hubs and editor walkthrough](docs/33-activity-hubs.md) · [Site Core alpha.3](dist/scca-site-core-0.3.0-alpha.3.zip) · [gomadr-only theme alpha.1.13](dist/scca-action-gomadr-0.3.0-alpha.1.13.zip)

Install the plugin first. Use SCCA → Activity hubs to approve published agenda summaries. On posts choose SCCA locations and Issue tags. Locally tested, no remote deployment.

### Earlier uploader milestone

[Weekly uploader guide and QA](docs/32-weekly-uploader.md) · [Site Core 0.3.0-alpha.2 ZIP](dist/scca-site-core-0.3.0-alpha.2.zip) · [Companion schema](plugins/scca-site-core/companion.schema.json)

Open SCCA → Weekly JSON to review and import draft records. The current-week rehearsal preserves historical dates. The uploader milestone made no public homepage or server changes. See the [Stage 1 foundation](docs/31-organizing-foundation.md) for record ownership.

## What a resident can do today

| Task | Current behavior | Remaining work |
|---|---|---|
| Understand a local development | The hybrid shows an August 2026 SMART article with the original train image and dated context. News remains distinct from the lead. | Staff choose a current story and a review window before launch. Verify its image and source. |
| Participate | Separate city comment and volunteer links appear before the calendar on mobile. The header offers search, nested navigation and Donate. | Confirm current action, volunteer intake, membership and renewal destinations with their owners. |
| Track decisions | Up to four selected Site Core meetings can be displayed. The staging example shows three marked placeholders, an expandable weekly list and a public calendar exit. | Populate verified selections. Resolve unknown times and cancellations before relying on automated imports. |
| Explore SCCA | Utility and footer links expose Board & Staff, History, Land Acknowledgment and Contact. The main menu preserves 25 links. | Review legacy headings and expired material. Approve historic placements individually. |
| Give or contact staff | Donate renders the provider form without duplicate initialization in sampled sessions. Contact, Volunteer and Join Our Team rendered forms. | Verify delivery and follow-up only during an approved transaction test. No submissions were made. |

The SMART feature, council instructions and portraits are staging examples from the approved design. The city is not presented as deciding the rail project. Production needs reviewed editorial assignments. No new live records, endorsements or deadlines were created.

## What changed and why

| Stage | Outcome and evidence |
|---|---|
| Initial restore | [The audit](docs/16-restored-site-audit.md) matched 120 published pages and 143 posts by ID and slug. Nine text differences needed review. Sixty-three empty REST bodies did not establish loss. The [inventory](docs/audit-2026-12-27/public-record-checks.csv) is a dated baseline. |
| Recovery work | [Candidate](docs/18-recovery-candidate.md), [diagnostic procedure](docs/19-alpha-trace.md) and [layout diagnosis](docs/20-layout-diagnosis.md) separated missing placements from missing records. An expired ordinary post no longer becomes the lead by recency. Empty results and missing pages have navigation and search. |
| Alpha.1 through .4 | [Navigation](docs/21-alpha-navigation.md) evolved from one menu level to a disclosure tree. Suppressing the old weekly widget too early lost useful information. It was restored with a full calendar path. A footer fallback handles builder templates. |
| Alpha.1.5–.6 | [Published layout](docs/22-alpha-layout.md) switched Nimble to theme-owned header and footer while keeping interior modules. WPCode cleanup removed a broken scroll block and scoped a duplicate provider loader. Registering a missing Customizr location recovered historical Canvass Hub content for administrator review. |
| Alpha.1.7–.10 | [Hybrid field log](docs/23-alpha-hybrid.md) records study assets, automatic fallback behavior, broken media handling, mobile shortcuts, legacy placeholder suppression and the approved direct logo link. |
| Alpha.1.11–.12 | [Visitor checks](docs/25-visitors.md) disproved a stale search snapshot, found a 587 px initial menu and verified a 94 px desktop header before and after initialization. All five signed-out frame sizes fit horizontally. |

## How the pieces fit

WordPress owns the records, media, permissions and Main menu. SCCA Site Core owns organizing data, dates, active status, staff choices and links. SCCA Action renders those choices using the hybrid hierarchy. Nimble supplies restored interior sections. Legacy calendar snippets still own imported events. EveryAction owns submission behavior. Staging settings live in WordPress separately from Git. A theme installation alone cannot reproduce those settings.

The [handoff](HANDOFF.md) contains file ownership, build commands, test paths, failure modes and rollback. Start there before modifying the installation. The [cutover procedure](docs/24-cutover.md) defers database reconciliation, media regeneration, redirects, cache changes and migration to a fresh clone of final data. Do not rerun the starter importer against restored content.

## Existing verification tasks under G0–G6

1. Finish accessibility and compatibility checks on real devices, including the legacy board, campaign and form headings. Retain the review gate on Canvass Hub.
2. Prove staff-selected content overrides the study on a restricted clone. Exercise expiration, cancellation, empty weeks, image loss and provider failure.
3. Reconcile the new meeting workflow with existing imports without overwriting staff work. Compare a fresh inventory before authorizing any conversion.
4. Require tested rollback, complete release QA, current editorial approvals and explicit production authorization. The [issue register](docs/17-recovery-plan.md) is the original plan. Use the current handoff for progress.

## North star

Make SCCA's website the easiest place for Sonoma County residents to understand local environmental issues, see what decisions are coming, discover SCCA's documented positions and find a meaningful way to participate.

Build a living, member-supported organizing hub for action, coalition building and public education, with a recognizable SCCA identity. Information leads, followed closely by action and organizing. Current priorities, this week’s selected agenda items, active campaigns, events, coalition work and support routes are visible and connected. Modular promotion lets staff move approved records into prominence without recreating them. Membership and donation remain easy to find, and people can participate without giving. See [07 Organizing hub](docs/07-organizing-hub-and-action-modules.md) for the user-directed requirements and proposed workflow.

## Design principles

- Information first; photography in support of the content rather than competing with it.
- Distinct original SCCA civic-editorial identity is a required design gate. Read [DESIGN.md](DESIGN.md) before visual work; reject generic AI-default layouts, redundant UI copy and decorative filler.
- Clear purpose, flexible current priorities, next decisions, evidence and concrete action; weekly meeting items link to relevant issues and approved actions.
- Give each issue, event, and endorsement a canonical home; relate news and updates to it instead of duplicating content.
- Clearly distinguish active, historical, closed, and unknown states. Never treat old advocacy as a current position without review.
- Mobile-first across public pages, forms, third-party handoffs and WordPress admin. Preserve keyboard and desktop access, speed and resilience.
- Sustainable editing for a small organizing team. Avoid one-off homepage HTML and page-builder dependence.
- Protect existing permalinks, archives, and established donation/RSVP workflows. Reuse approved EveryAction form links and supported embeds; make coalition partners and initiatives discoverable.
- No sensitive data in this public repository. Store backend inventory, private member records, credentials, unpublished materials and internal organizational decisions in appropriately restricted locations.

## Planning documents

### December 27, 2026 · Proposed weekly organizing workflow

Start with [a staff walkthrough](docs/27-command-center-week.md) to see how one revised agenda affects the homepage, two decisions and an email already sent. [Meeting sources](docs/26-meeting-sources.md) covers feed checks, year filters, missing meetings and a private comparison trial. [Weekly edition](docs/28-weekly-edition.md) connects the ten calendar leads, issue histories, EveryAction sections, corrections and Board Watcher follow-up.

**Updated pilot proposal.** [Local action](docs/29-local-action.md) connects the jurisdiction picker, agenda items and staff-pinned issues to talking points and approved campaigns. [Weekly companion import](docs/30-edition-import.md) starts from the existing LLM-assisted email workflow. Rehearse a paired email and JSON upload with two items at one meeting and a standing issue before automating collection. These are planning notes only.

| Document | Purpose |
|---|---|
| [01 Current-site audit](docs/01-current-site-audit.md) | Public evidence, route inventory, strengths, issues, and review boundaries |
| [02 Information architecture and content model](docs/02-information-architecture.md) | Audience journeys, navigation, homepage, content types, relationship schema, lifecycle |
| [03 Experience and design system](docs/03-experience-design.md) | Layout, visual direction, components, responsive UX, accessibility |
| [04 Technical architecture and migration](docs/04-technical-architecture.md) | Theme/plugin boundary, editorial workflow, integrations, staged migration and QA |
| [05 Roadmap and decisions](docs/05-roadmap-and-decisions.md) | Planning sequence, prioritized backlog, decisions, acceptance criteria |
| [06 Design research and review](docs/06-design-research-and-review.md) | User-supplied design references, original design exploration, quality gates |
| [07 Organizing hub and action modules](docs/07-organizing-hub-and-action-modules.md) | Primary product direction, modular promotion, weekly meetings, EveryAction, coalitions, membership, acceptance tests |
| [08 Backup audit and weekly meetings plan](docs/08-backup-audit-and-meeting-renewal.md) | Verified snapshot findings, builder migration, meeting data quality, weekly workflow and test scenarios |
| [09 WordPress Command Center](docs/09-wordpress-command-center.md) | Homepage editing, weekly curation, import corrections, annotations and recovery |
| [10 Mobile-first design](docs/10-mobile-first.md) | Public and staff phone workflows, provider handoffs and device tests |
| [11 Technical map](docs/11-technical-map.md) | Theme, core, service and plugin responsibilities, custom modules, build order and buying decisions |
| [12 Brand and language plan](docs/12-brand-and-language-plan.md) | Contemporary environmental advocacy, supplied visual references and future Spanish readiness |
| [DESIGN.md](DESIGN.md) | Project visual contract, candidate token values, editorial composition, anti-generic standards |
| [AGENTS.md](AGENTS.md) | Standing project-specific instructions for future agents and reviews |

## Implementation and evidence

- [13 · Historical staging](docs/13-staging-0.1.0.md)
- [14 · Hybrid implementation](docs/14-hybrid-0.2.0.md)
- [15 · Import recovery](docs/15-hybrid-0.2.1.md)
- [16 · Restore audit and visual evidence](docs/16-restored-site-audit.md)
- [17 · Recovery register and acceptance tests](docs/17-recovery-plan.md)

## Evidence and collaboration

Label claims OBSERVED (directly visible), INFERRED (supported interpretation), UNKNOWN (not tested), or PROPOSED (a design decision to review). Reference the exact public page and date observed. Add new findings without silently replacing earlier evidence. Preserve existing URLs unless a separately approved redirect plan requires a change.

These documents are proposals, not adopted SCCA policy or final design requirements. Review editorial authority, content and integration ownership, active priorities, public language, and migration safety before implementation. In future, use small planning pull requests and maintain a dated decision log. Avoid adding credentials, production exports, actual subscriber information, or private internal records even temporarily.

The design documents describe the intended product. The release guides describe local testing. The restored-site audit records public behavior.
