# 05 | Planning roadmap, decision register and acceptance gates

## December 28, 2026 · Independent review pending

[Assessment of d5d6a14](49-independent-assessment.md) qualifies A20 and clarifies the structured reference dictionary. Decisions pending include isolation of synthetic writes, production packaging of the starter publisher, effective selection reporting and partner emphasis. No change to gate status or feature scope.

## December 28, 2026 · Merged baseline and prerequisites

**Phase 2.5 feature work is on hold.** [Stabilization handoff and seven required gates](47-phase-2-5-handoff.md) · [Complete 28-finding record](../HANDOFF.md#full-audit-record-for-the-next-maintainer) · [Integration contracts](48-integration-contracts.md). Resolve the audit before starting the original pilot. All new capabilities in 39–41 remain future work.

PR #1 merged at f86c301 with no file differences from its reviewed tip. The new order is baseline and restore, publication isolation, record integrity, editorial meaning, compatibility, scale and sign-off. Earlier phase sequences resume only after G6. The merge itself supplies no deployment or acceptance evidence.

## December 28, 2026 · Code ownership and language

Adopt the [maintenance contract](42-codebase-map.md) and [canonical vocabulary](44-vocabulary.md) for each change and every downstream handoff. Check [A01–A16](46-audit-findings.md) before expanding the relevant workflows. Resolve starter publication risk before production. Preserve weekly import keys and distinguish import review from proposed numeric triage. These are documentation decisions. No runtime change or release.

**December 28, 2026 · [Phase 2.5 priority and timing plan](41-phase-2-5-priority-deadlines-and-discovery.md).** Proposed decision for rehearsal — 1 is highest. Separate issue strategy from individual appearance priority. Use two desk views for imminent work and important unresolved matters. Keep the first four marked meetings chronological. Validate 4/24/72-hour staff review defaults over two weekly cycles. No release or scope change to Phase 3.

## December 28, 2026 · Phase 2.5 planning decisions

[Detailed pilot, sequence and acceptance matrix](39-phase-2-5-organizing-and-civic-participation.md) · [Technical map](11-technical-map.md)

| Decision | Status | Evidence to revisit |
| --- | --- | --- |
| Civic participation before Phase 3 | Plan requested. Phase 3 uncommitted. | Two weekly cycles and explicit scope review |
| Preserve homepage and Command Center | Design constraint. Retain PHP templates, existing tabs and four marked meetings. | Compare inline follow-up and compact homepage placements with actual staff and residents |
| Public accountability | Proposed opt-in projection from existing internal outcomes, bodies and approved items | Source review, old-anchor tests and immediate withdrawal checks |
| Coalition discovery | Proposed separate directory, project credit and opportunity eligibility rules | Partner consent and expired-role rehearsal |
| Representation | Official handoffs first. No street address collection in pilot. | Coverage, privacy, named owner and boundary tests before any GIS decision |
| Release | No code or package change. Existing 0.4 alpha and gates #2–#6 remain. | New acceptance results, restored-host regression evidence and rollback rehearsal |

## Connected public experience · 0.4.0-alpha.1 · December 27, 2026

[Install, test results, open issues and remaining plan](37-connected-public-experience.md) · [Site Core ZIP](../dist/scca-site-core-0.4.0-alpha.1.zip) · [gomadr.com theme ZIP](../dist/scca-action-gomadr-0.4.0-alpha.1.zip)

Install Site Core first, then the paired staging theme. This supersedes the earlier separate upgrade instructions below. No records need reimporting. Production remains unchanged.

The [Phase 1 selection rules](35-phase-1-connect-what-we-built.md) and [Phase 2 composition A](36-phase-2-redesign-the-public-experience.md) guide this alpha. Keep the shared GET filters, four marked meetings, individual agenda links, visible membership paths and Command Center public preview together. Confirm legacy destinations, calendar coverage, cache behavior, accessibility and editorial approval before release.

## Earlier build · Command Center · Site Core 0.3.0-alpha.4 · December 27, 2026

[Staff walkthrough and verification](34-command-center.md) · [Plugin ZIP](../dist/scca-site-core-0.3.0-alpha.4.zip)

Meeting controls now open first. Review publication, homepage placement, agenda approvals and issue tags separately. On gomadr.com use Activate demo for the existing fictional import and Return to drafts after testing. Keep the alpha.1.13 theme. Local testing only.

**Mobile-first requirement.** Design every public page, external form journey and WordPress staff workflow for phones first. Preserve full functionality on larger screens. See [mobile acceptance tests](10-mobile-first.md).

**December 27 snapshot update.** See [backup audit and weekly meetings plan](08-backup-audit-and-meeting-renewal.md) for observed builder dependencies, calendar coverage, date handling and migration checks. This offline review advances P1. Live source health, actual form behavior and media parity still need verification.

**Planning baseline:** December 27, 2026. All stages after planning are contingent on explicit approval. No live deployment timeline is promised.

**Development update.** The user authorized development on December 27. See [0.1.0 staging guide](13-staging-0.1.0.md). Earlier planning gates remain historical context. The first build uses the hybrid theme option.\n\n## 1. Project sequence

| Stage | Deliverable | Exit gate |
|---|---|---|
| P0 Public discovery (initial pass complete) | Current-site audit and representative URL matrix; limitations documented | Findings separated from hypotheses; no production changes |
| P1 Read-only private technical and content inventory | Theme/builder, integrations, WP content/taxonomy, menus/templates, custom code, media and hosting compatibility; route manifest; sanitized public decision summaries | Authorized access, no secret in Git, all important dependencies identified with owner, purpose and verification |
| P2 Audience tasks and editorial model | Staff task inventory, visitor task test, approved content types, vocabulary, freshness rules, public/private boundaries | Agree what current/archived means; model five to six representative records without duplicate content |
| P3 Information architecture and low-fidelity wireframes | Navigation options, home variants, issue/meeting/article/event/election/support layouts, mobile flows, search/filter patterns, SCCA asset/reference board and DESIGN.md review | Validate tasks, preserve key access, approve hierarchy and distinct visual language |
| P4 Technical design and migration specification | Selected theme approach, record/plugin design, sample migration mapping, integration preservation, staging and QA plan | Technical review and editorial approval, reversible mapping, backup/restore plan validated privately |
| P5 Planning signoff | Versioned MVP scope, prioritized backlog, requirements, acceptance criteria, documented deferred items | Explicit go/no-go for building local prototype. No production changes by signoff alone |
| B1 Future prototype | Local or access-controlled staging with fixture data and selected representative layouts | Test tasks, accessible structure, performance, source/expiry and editorial workflows |
| B2 Future staging migration | Rehearsal on protected, scrubbed or authorized clone, redirect reconciliation, integration tests | No unexplained content loss, valid routes, no stale actions, reliable integrations |
| B3 Future production rollout | Approved deploy/rollback under separate authorization, smoke tests and monitoring | Verified release, documented content and technical ownership |

Work in reviewable increments. No need to solve every future feature to get the architecture right.

## 2. Decision register

### December 27, 2026 · Post-restore addendum

These later entries supersede conflicting planning assumptions below. Earlier entries retain their historical context.

| ID | Decision | Current recommendation | Status |
|---|---|---|---|
| D29 | Hybrid layout | Information first, action and organizing close behind. Responsive editorial lead, participation and government decisions. [Visual reference](../design/hybrid/README.md) | USER-DIRECTED, implemented in staging code |
| D30 | Imagery | No generated imagery at any stage. Remove legacy generated assets from promotion. Verify rights and provenance | USER-DIRECTED, ongoing review |
| D31 | Staging setup | Staff-managed slots and placeholders, resumable import and visible errors. Keep empty-state filler out of production | Implemented 0.2.0–0.2.1 |
| D32 | Restore | Use restored IDs and routes as baseline. Starter import is separate from migration. [Observed results](16-restored-site-audit.md) | OBSERVED restoration, PROPOSED reconciliation |
| D33 | Nimble compatibility | Recover missing placements before retiring modules. Test native shell on protected clone with 4059 and 4663 as controls | PROPOSED |
| D34 | URL and form repair | Review per-field changes with rollback. Protect provider destinations. Prevent duplicate loaders. No global domain rewrite | PROPOSED |
| D35 | Calendar | Verify legacy source data, keep full calendar access, curate decisions in Site Core and remove duplicate display only after replacement | PROPOSED |
| D36 | Release gate | Validate target runtime, provider safety, stored placeholder cleanup and rollback before cutover | OPEN |

### Earlier planning decisions

Use IDs in PRs and later decisions. Status PROPOSED/OPEN/APPROVED/REJECTED/DEFERRED; USER-DIRECTED identifies explicit product requirements, not approval of implementation details. Preserve prior rationale rather than silently changing it.

| ID | Decision | Current recommendation | Status / open question |
|---|---|---|---|
| D01 | What kind of site is this? | Information- and action-first organizing hub for coalition building and public education, with easily found member support; not a newspaper | USER-DIRECTED, details PROPOSED |
| D02 | Homepage | Modular featured priorities + prominent current weekly meeting items + active actions, issues, events, coalition work and support; updates subordinate | USER-DIRECTED, layout PROPOSED |
| D03 | Navigation | Issues; Take Action; Meetings; Events; Coalitions; Elections/About; Donate + search; Updates as secondary candidate | PROPOSED, test exact header and membership access |
| D04 | Brand | Retain logo and Sonoma County identity, simplify typography/layout; local imagery where meaningful | PROPOSED, actual asset/tone review needed |
| D05 | Theme | Native block theme direction, hybrid fallback if legacy dependencies justify | OPEN until backend/staging compatibility |
| D06 | Data portability | Core WP content and small separately versioned site functionality plugin for persistent record schema if needed | PROPOSED; reuse installed capabilities first |
| D07 | Issue model | Durable canonical issue with linked updates, decisions, actions and outcomes | PROPOSED, pilot against real public records |
| D08 | Calendar | Existing full meeting calendar distinct from editor-reviewed Meetings to Watch | PROPOSED, verify existing feed and adapter needs |
| D09 | Election cycle | Date-bound current guidance, stable archive and independent outcome evidence | PROPOSED, approval and source model review |
| D10 | Events | Date-aware upcoming/past/canceled states, expired registration CTA hidden | PROPOSED, verify integration |
| D11 | Search | Accessible server-rendered search/filters and public archive; native baseline before custom search | PROPOSED |
| D12 | Legacy URLs | Preserve by default; one-to-one redirects only if intentionally changed with mapping | PROPOSED |
| D13 | Forms/CRM | Keep trusted external flows, do not build donor/subscriber DB into theme | PROPOSED; exact custody/ownership and test mode pending |
| D14 | Editorial approval | Distinguish editorial publishing, authoritative evidence, approved organization position, stage and last review | OPEN, approve role matrix and publicly usable fields |
| D15 | Language | Plan for Spanish from the start. Keep version 0.1 English-only. Defer Spanish implementation until separately authorized | USER-DIRECTED |
| D16 | Analytics | Privacy-conscious aggregate task metrics only; use existing approved analytics if available | OPEN, verify analytics/consent |
| D17 | Repository visibility | Public repo holds only safe project planning and non-sensitive code/fixtures | OBSERVED public at discovery; proposed data-handling boundary |
| D18 | Launch | No live changes until staged validation and explicit go/no-go | REQUIRED project constraint |
| D19 | Distinct visual identity and anti-generic quality gate | Own SCCA civic-editorial contract, use real assets, sketch before code, review all templates and mobile; avoid default-card visual monoculture | REQUIRED user constraint; exact tokens/direction PROPOSED pending approval |
| D20 | Modular promotion | Canonical records; editable slots, ordering, review, schedule and expiry; no autoplay | USER-DIRECTED, detailed rules PROPOSED |
| D21 | Meetings to Watch | Prominent weekly edition, direct selected item links to issues, agendas and participation; distinct full calendar | USER-DIRECTED, workflow PROPOSED |
| D22 | EveryAction | Reusable verified form bindings for advocacy, RSVP and support; hosted fallback and tested supported embeds | USER-DIRECTED, account capability UNKNOWN |
| D23 | Coalitions | Discoverable partner directory, roles and reviewed initiatives/feature placement | USER-DIRECTED, permission/governance OPEN |
| D24 | Member support | Persistent Donate, clear Join/Renew; no donation gate | USER-DIRECTED, program routes OPEN |
| D25 | WordPress Command Center | [Staff workspace](09-wordpress-command-center.md) for homepage content, placements and corrections or annotations on imports | USER-DIRECTED, screens and permissions PROPOSED |
| D26 | Mobile-first throughout | [Phone-first design and task tests](10-mobile-first.md) across public and admin workflows and external handoffs | USER-DIRECTED, test matrix PROPOSED |
| D27 | Build or reuse | [Technical map](11-technical-map.md) recommends one theme, one modular site plugin and existing provider workflows | PROPOSED pending staging tests and dependency review |
| D28 | Visual direction | [Contemporary environmental advocacy](12-brand-and-language-plan.md) using SCCA identity and print references | USER-DIRECTED, visual treatments PROPOSED |

See [07 Organizing hub](07-organizing-hub-and-action-modules.md) for priority, acceptance scenarios and proposed detailed requirements.

## 3. Next phase: read-only discovery checklist

Private inventory should happen with user-authorized access. Capture only necessary details and do not disclose sensitive information publicly. No editing, saving, disabling plugins, changing settings, creating credentials, restoring backups, updating systems, or publishing tests in discovery.

### WordPress admin (read-only)
- Dashboard/site health summary where authorized, actual runtime compatibility and staging options privately.
- Appearance: active theme, parent or child theme relationship, customizer vs Site Editor, current menus, widget zones, template parts, existing CSS and header/footer ownership.
- Plugins: function, necessity, active/inactive state, dependency on theme/builder; identify form/donation/CRM, event/calendar, SEO, media, caches, backups, security and accessibility roles. Store detailed private inventory in restricted location.
- Pages: count by status, hierarchy, slug, template, builder/shortcode dependency, homepage mapping, key landing pages, archive pages.
- Posts: categories/tags, author/attribution model, duplicate or long titles, dates, featured image, excerpts, shortcodes, expired action/RSVP conditions.
- Other record types and custom fields including imported calendars, events and custom integrations; count public vs nonpublic without exposing private entries.
- Permalinks, redirect configuration and sitemaps; canonical origin (www/non-www, https) and observed link paths.
- Custom snippets and theme/plugin code ownership; external services, non-sensitive data flows, source update cadence and error handling. Do not inspect or copy secrets just to list responsibilities.
- Existing forms: owning service, destination purpose, required/optional fields, consent language and test method. No customer/donor/form submissions or real payment actions.
- Media asset rights, sizes, alt text and usage. Do not export private media.
- Backend editor workflow walkthrough (using read-only inspection; draft experiment only on authorized staging later).

### Content inventory manifest

Proposed columns:
```text
source_url, canonical_url, content_id_private, public_title, route_kind,
publication_state, publication_date, last_modified_date, reviewed_date,
primary_topic, jurisdiction, real_world_status, deadline_or_event_date,
related_issue, current_action_url, source_urls, observed_issue,
accessibility_notes, proposed_disposition, target_url, disposition_reason,
review_owner_role, review_state
```

Separate private manifest containing IDs/paths/details from sanitized public planning summary. Use stable IDs and meaningful disposition states: retain, update, consolidate into, archive, redirect, retire after approval, unknown. Every entry gets a decision or open question. No bulk deleting old categories or media because they appear unused in a single sample.

### Public UX and evidence baseline

- Desktop and mobile homepage, issue/article page, news archive, event, election recommendation, calendar/meeting, donation and contact.
- Test header/menu/search with keyboard, screen reader and zoom; heading landmarks, contrast and form feedback.
- Record page-load measures with settings and date; check real-user performance only if approved aggregate analytics available.
- Inspect public sitemap, links and redirects via permitted crawl in controlled batches; note crawler challenge separately.
- Review mobile CTA visibility and meaningful task path. Check archive and search for a familiar old issue.
- Verify single event and one issue record from source to display; confirm timezone, date-only handling, expiration and old content labeling.
- Baseline URLs linked in past emails or shared publicly when available; do not expose email recipient details.

### Editorial/task research

- Ask staff what changes weekly, monthly and seasonally; how long a post/alert/issue takes to publish; biggest pain points; which public sources anchor content; who reviews each type; who administers integration.
- Conduct task-based usability sessions with a small voluntary set of residents and editors. Avoid collection of political profile or sensitive personal information. Aggregate observations.
- Five core tasks: understand current issue; find next meeting and agenda/comment link; find dated SCCA election recommendation; locate past/coming event correctly; choose a way to participate (including without donation).
- Include a returning user and a first-time visitor; test mobile and desktop.
- Ask participants what they think is current vs historical, and whether they can distinguish a factual source from SCCA's documented position.

## 4. Prioritized backlog (planning, not implementation)

| ID | Priority | Work | Acceptance criteria |
|---|---|---|---|
| PA01 | P0 | Audit time-sensitive content state | Representative expired event, old alert, historical electoral slate and agenda item identified; disposition and verification owner role proposed |
| PA02 | P0 | Inventory calendar and verify time handling | Map original time, missing time, local timezone, start/end, canceled/postponed and sync freshness. Never display unknown as midnight |
| PA03 | P0 | Link integrity and CRM/form dependency map | High-priority links and external mismatched CTA assessed; intended destination signed off; integration ownership recorded privately |
| PA04 | P0 | Content inventory + permalink protection | Every sampled legacy route has proposed mapping; full inventory/crawl plan, redirect and rollback strategy |
| PA05 | P1 | Homepage and nav alternatives | Two wireframes and mobile order, assess five tasks, avoid duplicate modules, include current/archival behavior |
| PA06 | P1 | Issue record pilot | One public issue with linked update, verified source, decision and action lifecycle represented without copying article body |
| PA07 | P1 | Event and election pilot | One past event and election cycle, one prospective fixture; visible phase/date, no stale CTAs or unsupported results |
| PA08 | P1 | Editor workflow | Draft field/relationship definitions, predictable publish and review steps, role/authority questions, stale content handling |
| PA09 | P1 | Technical choice | Block vs hybrid tested against real backend constraints; theme vs plugin and integration boundaries documented |
| PA10 | P1 | Accessibility/performance goals and measurements | Baseline representative routes, establish acceptance tests for keyboard, reflow, headings and performance goals; no misleading scores |
| PA11 | P1 | Search and browsing | Define intended filters, result ordering by content type, status and archive treatment; verify native search capability |
| PA12 | P1 | Deliberate brand/visual system and craft review | Approved SCCA assets, reference board, color/type roles and token review, two distinct wireframes, actual mobile/edge state checks; reject generic composition |
| PA13 | P2 | Impact and resource curation | Verify public historic achievements, partner credit and source links; proposed resource directory and review cadence |
| PA14 | P2 | Future draft assistance | Explore import/generation of drafts from authorized input beyond MVP manually curated public edition; no auto-publishing private draft or unreviewed feed |
| PA15 | P2 | Analytics and feedback | Choose aggregate metrics, safe data boundaries and feedback mechanism |
| PA16 | P1 | Modular priorities and current actions | Preview scheduled placements; feature an event then initiative; expired action removed everywhere without duplication |
| PA17 | P1 | Weekly agenda items and approved email/web workflow | Current and archived editions, exact linked items, sources, issues/actions; no old edition misrepresented or private email republished |
| PA18 | P1 | Coalition and member support | Verified relationship roles, discoverable directory, partner-led feature, direct mobile Donate and Join/Renew path |
| PA19 | P0 | Verify EveryAction integration | Inventory approved destinations and supported methods privately; confirm ownership and safe test plan; no live submission |
| PA20 | P1 | Staff command center | Rehearse scoped homepage edits, weekly curation, import conflicts, note privacy, scheduling and undo with staff |
| PA21 | P1 | Mobile task coverage | Test weekly deep links, all form handoffs, donation, full staff editing and review on narrow screens and wider layouts |

P0 = avoid accuracy/service disruption or blocking foundational decision. P1 = central to the information-first redesign. P2 = refinement or later capability. Reprioritize based on audited dependencies.

## 5. Proposed MVP vs later

### MVP (subject to planning approval)
- WordPress Command Center with homepage editing and review of imported content, including durable corrections and separate public and internal notes.
- Unified accessible navigation and search.
- Modular information/action-first homepage with reviewed, schedulable lead and secondary priorities; prominent current weekly edition and exact agenda item links.
- Campaign/action pages and reusable approved EveryAction bindings, link baseline and tested supported embeds.
- Coalition directory, attributed initiatives and partner/issue/event relations; persistent donate and clear join/renew routes.
- Canonical issue page format plus related article linkages.
- Reliable news/archive/issue browse pages.
- Upcoming and past event distinction; active action expiry.
- Clearly dated election archive and current-cycle view.
- Preserve donations/renewals, signup, volunteer, contact and calendar flows.
- Legacy content compatibility and tested migration/rollback.
- Consistent responsive design system and simple editor patterns.

### Phase 2 (only if proven valuable)
- Rich decision timeline, outcome records and region/jurisdiction hub pages.
- Deeper Board Watcher educational toolkit and optional weekly briefing draft assistance; the dated public weekly archive is part of MVP.
- Improved search indexing/synonyms, future Spanish rollout if separately approved, richer resource directory.
- Safe publication integration from separately maintained public data sources with editorial review.
- Public-facing verified aggregate outcomes and report-card interface, only if approved methodology/evidence available.

### Out of scope (planning phase)
- Deploy, activate or modify production themes or plugins.
- Move hosting, replace CRM, create member database or ingest private voter data.
- Build an internal political research platform in the WordPress theme.
- Auto-publish meeting summaries, policy positions or endorsements.
- Rebuild all historic articles into custom post types without need.
- Redesign only the logo/header while ignoring records and information architecture.

## 6. Success measures (proposed, measure baseline before targets)

| Measure | Baseline / success approach |
|---|---|
| Current-information accuracy | Sample live cards have verified meaningful dates/status; no known expired active CTA in test suite |
| Task completion | Visitors complete the five core tasks without assistance; compare baseline/prototype completion, clicks and time rather than arbitrary conversion promises |
| Editor burden | Staff creates one canonical update and sees it in correct views without duplicating layout work; compare time and manual steps |
| Search | Representative local issue, historic story, election cycle, event and meeting can be found without guessing category; test query and filters |
| Content preservation | All migration records mapped; no unexpected broken internal legacy URL, lost published records or missing essential media/embeds |
| Accessible tasks | No critical keyboard/focus/label/reflow failures in representative paths; manual and automated evidence |
| Page performance | Establish lab/field baseline; agreed budgets based on core web vitals and integration overhead |
| Form reliability | Approved staging/test mode verifies destination and confirmation for donation, member/volunteer, RSVP and contact; no real payments during tests |
| Trust and participation | Residents can state what is happening, what is SCCA's documented position, what can be done and whether date is current; no deceptive labels |

## 7. Review questions for SCCA

- Which action, issue, meeting, event or coalition records should be eligible for featured placement and who reviews them? Which organizing task usually brings people back? News supports, rather than defines, this hub.
- Is “Meetings & Decisions” clear, or should “Meetings to Watch” be the prominent public label? Does Elections need a permanent main-nav place?
- How much public historical research and source documentation belongs on the website? Which records should remain internal?
- What is the minimum editorial data staff can realistically maintain each week?
- Which mission language, organization descriptions, public position approval process and donation wording are current and authorized?
- What current membership/CRM, forms, calendar, analytics and hosting constraints must be retained?
- Are Spanish-language or other translated public paths part of MVP or later, and who can maintain them?
- Who owns content freshness when an issue no longer has an upcoming public decision?
- Should the public repository stay public for code/docs, with a separate private inventory location? Do not commit restricted information while unanswered.
- What is the acceptable scope of staging and when will the organization consider a prototype, not a production replacement?

## 8. Current next task

Follow the [recovery work queue](17-recovery-plan.md) from the [updated handoff](../HANDOFF.md). The theme is built and staging has been restored. Begin with a reversible compatibility experiment. Production remains separate.

### Superseded pre-build recommendation

Continue P1 from the backup audit. Verify official source coverage, resolve county and city labels, and privately compare builder layouts and support destinations with rendered pages. Then model real approved public issues, a weekly edition, selected agenda items, actions and a coalition initiative. Design two low-fidelity desktop/mobile organizing-home variants and one issue/meeting/action flow; verify current form workflows privately. Do not build the theme yet. This keeps planning grounded in both the public experience and the actual existing WordPress workflow.

## Unreleased local recovery candidate · December 27, 2026

See docs/18-recovery-candidate.md. Ordinary posts require editorial selection to lead. No deployment or release.

## December 27, 2026 · Signed-out navigation
Adopt a compact menu below 1280 px so the approved logo, Donate, search and nested navigation can coexist without wrapping. Keep a separate utility row on wider screens. The earlier 1050 px breakpoint wrapped, and the uninitialized expanded tree displaced the lead by 493 px on desktop. Use a scoped visitor preview for repeatable checks and keep it out of public packages. See [observations](25-visitors.md). This is a staging implementation decision, not a new production content assignment.

## December 27, 2026 · Stage 1 data architecture

Use [Site Core internal records](31-organizing-foundation.md) and revisioned protected metadata alongside existing public posts. Keep jurisdictions as stable directory keys and issue tags as a shared taxonomy. Preserve the manual meeting workflow and separate new internal records from the public theme until editorial review and import reconciliation exist. Stage 1 is locally tested only.

## December 27, 2026 · Stage 2 weekly companions

[Stage 2](32-weekly-uploader.md) imports drafts only. Simulate dates in the private preview, preserve historical evidence, route conflicting updates to staff and guard rollback against edited or reused drafts. Public placements remain separate.

## December 27, 2026 · Place and issue hubs

Use the existing issue vocabulary and ten jurisdiction keys. Give ordinary posts dedicated location terms. Show unexpired alerts separately from dated activity. Require explicit editorial approval before sharing an internal agenda summary. [Implementation and QA](33-activity-hubs.md).
