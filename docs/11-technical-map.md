# 11 | Technical map for the SCCA organizing hub

**Canonical baseline:** [00-canonical-baseline.md](00-canonical-baseline.md) · **Phase 2.5 feature work is deferred until after production cutover.** [Stabilization handoff and seven required gates](47-phase-2-5-handoff.md) · [Complete 28-finding record](../HANDOFF.md#full-audit-record-for-the-next-maintainer) · [Integration contracts](48-integration-contracts.md) · [Independent assessment](49-independent-assessment.md).

| Workstream | Current implementation (merged `main`) | Stabilization & verification status | Future owner after cutover |
| --- | --- | --- | --- |
| Release and environment | Production ZIPs exclude `import.php`/`import.js`/`starter.json`. `publication.php` contains `_scca_sample`/`scca-demo:*` fixtures and closed CPTs. `sca_preview_content()` enforces opt-in Lorem ipsum + matching host + production-domain block. | G0 DB restore + G1 (`check-g1-publication` & `check-g1-visibility` 59/59 PASS + live `gomadr.com` two-state matrix PASS) | Release maintainer verifies production PHP 8.x upgrade and cutover independently |
| Import and identity | Weekly draft keys, UTF-8 BOM stripping, canonical-sorted digests (`scca_mtw_canonical`), exact-key-first matching, 300s stale-lock recovery, omission logging (`$log['skipped']`), `_scca_requires_meeting` undo check, and local HTML-to-JSON extractor ([tools/mtw-extract.py](../tools/mtw-extract.py)) | G2 (`check-companion` 32/32 + `check-desk` 15/15 + `check-g2-rehearsal` 23/23 PASS including 30m/80i max-scale & Dec 7 → Dec 7 REVISED) | Core owns permanent IDs, minutes, evidence and reviewed corrections |
| Administrative state | Optimistic version checks across all metaboxes & campaign/coalition editors, parent snapshot check in `scca_desk_apply`, unified midnight handling (`A06`), consistent topic labels (`A07`), and `A21`–`A23` owner-approved policies | G3–G4 (`check-organizing` 25/25 + `check-activity` 20/20 + `check-connected` 90 intersections + `check-home` PASS) | Desk adds follow-up only after production cutover |
| Public discovery | Shared selection (`scca_scope`) with first-hit partner preservation (`A09`), reciprocal plural related-work queries, multi-day event eligibility (`A26`), non-empty body-area inheritance (`A10`), disk-checked thumbnails (`sca_has_photo`), Dynamic Campaigns Hub (`/campaigns/` + `single-scca_issue.php`), and Coalitions Hub (`/resources/coalitions/`) | G3–G4 + live `gomadr.com` smoke checks PASS | Core supplies approved decisions, contacts and deadlines post-launch |
| Growth | Host-isolated version-busted transient cache (`scca_activity_bust()` + `scca_act_*`, `A05`) + meeting-meta memoization | G5 (`check-g5-benchmark.php` 100/1k/10k: 10k warm p95 `81.4 ms` / `2` SQL queries; 30m/80i apply `6.12s` / undo `14.02s`) | Consider a rebuildable index only if post-launch scale exceeds 10k active records |

The [merged source](https://github.com/mattcallaway/new_scca_theme/tree/f86c301dd3b53b183aa88dd78f8e02d0b0940d38) preserves the inventoried runtime below. The following older implementation and planning notes retain their original dates.

## Implementation inventory · December 28, 2026

[Code paths](42-codebase-map.md) · [Function owners](43-function-index.md) · [Terms and flags](44-vocabulary.md) · [Wire fields](45-weekly-fields.md) · [Risk register](46-audit-findings.md)

Baseline **8989369 · Site Core and SCCA Action 0.4.0-alpha.1**. Current means present in the reviewed source. Internal means stored or used by staff without a corresponding public feature. Future means proposed. Installation, production configuration and vendor accounts need independent verification.

| Status | Owner | Verified scope and dependencies |
| --- | --- | --- |
| Current | WordPress | Post and page storage, metadata, taxonomy assignments, media, publishing, roles, editor, options and templates. Core adds application-specific checks. |
| Current | Site Core | Five public types, five internal organizing types, private batch journal, issue tags and location directory. Owns relationships, date rules and eligibility. |
| Current | Site Core weekly importer | Staff-uploaded 0.1.0-draft, preview and matching, selected drafts, optional tag assignment, batch log and guarded undo. No scheduled meeting collection. |
| Current | Site Core Command Center | 6-tab desk (`Meetings`, `Public preview`, `Homepage`, `Campaigns`, `Coalitions`, `Add & edit content`, plus staging-only `Staging setup`), Show in Hubs, campaign ordering & per-campaign modular layout, single-screen coalition partner management, and `Weekly JSON`. Older Activity hubs review still exists. |
| Current | Site Core discovery & Dynamic Campaigns | Place and issue filters, public item criteria, alert/upcoming/recent results, grouped meetings, consented partner work, Dynamic Campaigns Hub (`/campaigns/` + `single-scca_issue.php`), and automatic `Related campaign` sections (`scca_related_campaigns()`). |
| Current | SCCA Action PHP theme | Responsive navigation, connected homepage, full hub, archives, details and fallback pages. Uses theme.json. Site Core supplies durable data. |
| Current | Staff and external destinations | Staff supply official links, action URLs and donation or membership destinations. The theme can link out. Submission, payment and receipt handling belong to the destination. |
| Internal | Site Core | Weekly editions, proposed placements and outcome records. Storage does not imply automated scheduling or a public decision feed. |
| Staging only | Release tooling and setup | Domain-bound preview theme, diagnostics and restoration checks. Starter writer (`import.php`/`import.js`/`starter.json`) is excluded from clean production ZIPs (`--staging-plugin-only` only) and server-side gated by `scca_desk_demo_allowed()`. |

### Future work and dependencies

| Proposal | Owner and first gate |
| --- | --- |
| [39 · Civic participation](39-phase-2-5-organizing-and-civic-participation.md) | Extend Core and the existing desk with reviewed contacts, action routes and partner discovery. Verify source, consent, freshness and jurisdiction before theme exposure. Exact address matching needs provider, coverage and privacy review. |
| [40 · What decision was made](40-phase-2-5-agenda-minutes-notes-and-decisions.md) | Resolve appearances and matters, preserve aliases and evidence, review minutes and notes separately, then expose approved results and corrections. |
| [41 · Priority and follow-up](41-phase-2-5-priority-deadlines-and-discovery.md) | Version the writer and reader together. Pilot staff queues, deadlines and overrides. Pass only verified public data to the theme. |
| Automated feeds and EveryAction integrations | Validate each agency source, retry and duplicate rules before scheduling. Test provider embed, consent, accessibility, failure and fallback before enabling forms. |
| Off-the-shelf services | Inventory hosting, caching, SEO, redirects, mail, security, backups and forms on the actual installation before selecting or replacing plugins. Earlier recommendations are conditional. |
| Spanish-language delivery, Phase 3A/3B/4 and production readiness | Preserve translatable labels and stable keys. Post-cutover anti-rot Phase 3A / 3B / 4 roadmap is documented in [54-post-cutover-phase-3-4-blueprint.md](54-post-cutover-phase-3-4-blueprint.md) (deferred until after G0–G6 and production cutover). |

The detailed Phase 2.5 tables below describe proposed additions. Everything from **Original recommended stack** onward is a historical planning baseline. Resolve discrepancies using the implementation inventory, source and audit findings above.

**December 28, 2026 · [Phase 2.5 priority and timing plan](41-phase-2-5-priority-deadlines-and-discovery.md).** The proposed versioned weekly reader belongs in Site Core alongside separate imported suggestions, staff overrides, task history, evidence and method-specific cutoff checks. The desk owns private queues and sorting. The PHP theme receives a narrow, already eligible public result. Never calculate public urgency from an internal due date. Benchmark batched queries before introducing a secondary lookup index. No additional service or scheduler required.

## Current implementation and Phase 2.5 · December 28, 2026

[Alpha release evidence](37-connected-public-experience.md) · [Phase 2.5 plan and examples](39-phase-2-5-organizing-and-civic-participation.md) · [Earlier discussion](38-organizing-and-elections-ideas.md)

**Installed architecture to verify against staging.** The paired 0.4.0-alpha.1 source uses a PHP-template theme with theme.json and a portable Site Core plugin. The original block-theme direction below is historical. Preserve this actual boundary during the pilot. The active workflow uses staff-reviewed Weekly JSON. Automated collection and new provider integrations remain proposals.

| Capability | SCCA Action theme | Site Core additions proposed | Existing WordPress or external service |
| --- | --- | --- | --- |
| Authority and contacts | One meeting link, detail instructions, copyable links | Reviewed projection of internal body, purpose-specific overrides, expiry and verification | Public agency sources and official comment channels |
| Outcomes | Two compact results below meetings, old anchor and scoped hub status | Existing internal outcome plus decision date, motion, review, supersession, recap and closure | Editorial verification of minutes, recording or official action summary |
| Staff follow-up | No admin ownership | Extend desk.php and selection.php with inline tasks, same-scope preview and safe review handlers | Existing roles, edit screens and nonces |
| Partner discovery | Accessible results, filters, opportunities and scoped returns | Approved service area, project attribution and eligible action or event relationships | Original profiles and reviewed external signups |
| Representation and elections | Manual directory and dated guide links | Future seat, term and cycle relationships after pilot | Official lookups first. GIS, geocoding and address processing deferred |
| Delivery and assurance | Guard new render calls and preserve links without scripts | Additive opt-in metadata, request-level batching and separate feature switches | Existing caches, test harness and staging rollback |

**Dependency order.** Snapshot the paired build, test review rules and one complete decision, then extend the current public and staff surfaces. Add coalition discovery and official lookups once that journey is reliable. No new required plugin, account system, address database, supporter synchronization or cron dependency. Validate existing runtime and provider gates in [the release log](37-connected-public-experience.md#remaining-plan-and-release-gates).

December 27, 2026. Planning recommendation for review. No purchases, plugin changes or implementation are implied. This map refines [architecture](04-technical-architecture.md) using [migration findings](08-backup-audit-and-meeting-renewal.md), the [Command Center](09-wordpress-command-center.md) and [mobile requirements](10-mobile-first.md).

## Original recommended stack · December 27 planning baseline

Build a custom WordPress block theme and a single portable plugin called **SCCA Site Core**. Give the plugin separate modules with independent tests and an import pause switch. Keep one staff workspace. Use WordPress for ordinary publishing and EveryAction for supporter transactions. Start with no required new paid plugin. Existing subscriptions, development, hosting and support still carry costs.

The deciding question is what must keep working when the theme changes. A replacement theme can change typography and layout. Staff must still be able to find records, review corrections and close an action. If an importer stops, staff must still be able to publish a manual meeting and its agenda.

## Feature ownership

| Task | Theme alone can supply | WordPress or existing service | Custom SCCA Site Core responsibility |
|---|---|---|---|
| Brand and navigation | Logo treatment, typography, spacing, responsive header, footer, visible Donate and Join/Renew links | Core navigation, media and ordinary pages | Only needed when a destination is managed as a shared action |
| Education, updates and history | Reading templates, image captions, print styles, archive layout, reusable page patterns | Core posts, pages, block editor, revisions and media | Related issues, decisions, actions and verified outcomes |
| Homepage | Arrangement of sections, visual priority, mobile order and empty-state styling | Core blocks and basic latest-post queries | Pick eligible records, schedule placements, resolve conflicts, expire actions, preview future state and avoid duplicates |
| Issues and campaigns | Issue and campaign layouts, timeline appearance | Core editing and taxonomies | Register records, status, reviewed dates, evidence, relationships, next decision and live action selection |
| Coalition work | Partner index and profile design, attributed spotlight | Core media and pages | Public partner records, relationship role and scope, partner-led actions and cross-links |
| SCCA and partner events | Event details, upcoming list layout and past-event design | Existing approved RSVP service, optional calendar product if justified | Start/end, host, jurisdiction, cancellation, registration cutoff and homepage eligibility |
| Government calendar | Responsive list and month styling, filter controls, accessible links | Official sources, WordPress feed and HTTP utilities, reusable calendar display library if validated | Source mapping, dates, identity, correction history, filtering, freshness and calendar data |
| Meetings to Watch | Weekly edition layout, clear item headings, anchors and print view | Staff editorial approval and existing email platform | Selected items, order, stable links, issue and action associations, approved public summaries and dated archives |
| Email advocacy, membership, giving and signup | CTA appearance, context, direct link, accessible space for a form | EveryAction or verified existing provider owns form, consent, submission and confirmation | Approved destination registry, owner and purpose, expiry, fallback, reuse and pause controls |
| Elections | Responsive slate and archive templates | Core pages and files for initial guides | Cycle, jurisdiction, dated recommendations, source, outcome and removal of old live prompts |
| Search and browsing | Search page, results styling and no-results guidance | Start with native search and archives | Include public records, topic/body/date filters, current status and exclusion of internal material |
| Staff workspace | Public preview uses theme templates | WordPress admin, users, capabilities, editing and revisions | Command Center, review queue, scoped edits, schedules, note privacy, conflict resolution, history and mobile admin styles |
| Operations | Lightweight assets and responsive images | Host and existing backup, SEO, email, caching and monitoring tools after verification | Targeted cache refresh, feed health and migration checks |

A plain donation link or ordinary page needs no dedicated plugin code. Reusing an action across five locations with one deadline and a pause button does. Theme styling cannot control fields inside a cross-origin provider frame. Verify actual phone usability through the external confirmation step.

## Off-the-shelf decisions

These are options and selection criteria. Confirm installed capabilities, maintenance, licensing and staging compatibility privately before adding dependencies.

| Product or service | Recommendation | Limit or decision test |
|---|---|---|
| WordPress core | Use for block editing, navigation, media, users, revisions, taxonomies, standard queries and basic scheduled publication | Test revision coverage for metadata and related records. Coordinate multi-record homepage changes separately |
| EveryAction Online Actions | Reuse approved hosted forms first. Offer a supported embed with a visible direct link when accessible | Verify SCCA entitlements, recipient, form purpose and confirmation. No CRM replication or automatic mail sending in the first release |
| Existing contact form and mail tools | Trace existing contact destinations and retain a working route | Do not add a third form builder. Consolidate only after comparing delivery, consent, historical dependencies and accessibility |
| Advanced Custom Fields (ACF) | Optional field editor for relationship pickers and standard metadata | Compare one real issue and partner record against native controls on a phone. Adopt only if it reduces maintenance. Keep field definitions versioned and domain rules in Site Core. No Pro dependency assumed |
| The Events Calendar | Conditional option for independently managed SCCA and partner events if staff need richer calendar views | Test event entry, RSVP handoff, mobile list, past events and URLs. If selected, use its event IDs and an adapter. Avoid a second copy of each event. Keep government agenda review separate |
| Action Scheduler | Consider for background import batches, retries and job visibility when needed | Verify a reliable runner. A job queue alone cannot guarantee exact timing. Check current runner and library ownership before adding another copy |
| Redirection | Optional migration tool when the host or current tools cannot manage the redirect map | Use one redirect owner. Preserve existing URLs wherever possible. Limit log collection and retention |
| Existing host, backup, cache, SEO and analytics services | Retain by function after verification. Rehearse restore and review sitemap, canonical URLs, privacy and cache invalidation | Avoid overlapping products. Test time-sensitive public views against actual caches |
| Legacy page builder | Temporary bridge during migration | Compare rendered content and underlying layouts. Retire only after affected routes, media and forms pass parity checks |

Defer paid search, faceted filtering, additional calendars and dashboard suites until a documented task fails with the baseline. A purchase decision should record the failed task, alternatives, annual renewal, staff owner, data export path and removal test.

## Custom build specification

One plugin with six modules is the proposed starting point. Give each module a clear interface. Keep feed processing out of ordinary page rendering. If import maintenance or release timing diverges, the import module can later ship separately without moving public records.

### 1. Public content and relationships

Start with issues, actions, partners and events. A campaign can be a section of an issue until it spans several issues or needs its own lifecycle. Preserve ordinary articles as posts. Use controlled topic, jurisdiction and body terms. Keep dates, source references, roles and status explicit. Store meaningful links by stable ID. A partner role belongs to a specific initiative. An approved organizational position requires its own attribution.

Use WordPress records and registered fields for editorial material first. Evaluate existing meeting storage for reuse behind a narrow data interface. Choose a separate indexed table only where import identity, source history or query volume warrants one. Decide after testing representative data. Keep internal notes and raw snapshots in restricted storage with explicit permissions and no public export.

### 2. Homepage placements and dynamic blocks

Provide server-rendered blocks for priority, weekly items, open actions, issue list, events and coalition work. The theme arranges and styles them. One shared selection function takes a slot and time and returns eligible public records in order. It checks publication, cancellation, review, action window, placement window and fallback. Use it for previews and live views. Let staff change local summaries without changing shared facts.

Store placement sets with revisions and activate a reviewed set together. Recheck eligibility on render, refresh caches when records change and bound page cache lifetime by the next transition. A missed scheduled job must never reopen an expired action. Keep destination checks on the action page as well.

### 3. Command Center

Build one responsive WordPress admin screen using familiar controls. Include live homepage order, Add existing, Create new, placement windows, review queue, weekly selection, imports and history. Reuse the normal editor for long content. Show affected locations before a shared edit. Support keyboard and touch reordering, scoped saves, undo, draft recovery and concurrent edit warnings. Preview now or at a chosen Pacific time.

Map separate capabilities for drafting, publishing, resolving source conflicts and changing integration settings. Validate permissions on every write. Staff can manage content without managing the theme or installing plugins. See [staff acceptance cases](09-wordpress-command-center.md).

### 4. Meeting imports and reconciliation

Adapt the existing import work after staging tests. Keep the current public display available during transition. Implement one input adapter per source format and use the same validation for manual entries. Save source identity, body, timezone, time precision, official URL and retrieval status. Distinguish unknown time from confirmed midnight. Separate city and county records. Reconcile reschedules and cancellations without breaking shared links.

Maintain previous and incoming source values, per-field corrections and separate public annotations. Repeated imports must be safe. Flag a conflict only where a changed source affects a correction or material public detail. Pause affected instructions pending review. Preserve unrelated changes and staff notes. Show stale feeds, failures and unmatched records. Support manual entry during outages and a dry run that reports changes before writing.

### 5. Weekly editions and agenda items

Give each meeting multiple independently linkable agenda items. Save item number, official title, source, summary, why it matters, participation instructions and linked issues or actions. An edition stores its date range and ordered references. Render the same item from a weekly email link, issue page and homepage. Keep historical context and show corrections. A missed edition has an explicit fallback to the full calendar.

Provide copyable public links and approved text for staff initially. Keep email personalization and sending in the email service. Future draft automation depends on the working editorial process and account access.

### 6. Action and form connections

Let staff select a verified destination by meaningful name, owner and purpose. Support hosted links first, then approved embed patterns. A binding holds no submissions. Keep action availability independent of the broader issue. Validate destination, deadline and recipient, provide a pause control, and close stale calls to action wherever they appear. Distinguish SCCA attendance pledges from official public comment and registration.

## Earlier proposed automation workflow across the stack

A council agenda arrives. A scheduled worker fetches it and Site Core matches the meeting. An organizer uses WordPress admin on a phone to correct a time, select an agenda item and attach an approved action. Site Core keeps the correction and publishes linked references after review. The block theme displays the item near the top of the homepage. EveryAction handles the advocacy form. When the deadline passes, Site Core removes the action while the issue and meeting remain available.

## Build order and release evidence

| Phase | Work | Evidence required before advancing |
|---|---|---|
| Planning now | Inventory actual routes, form purposes, hosting scheduler, cache ownership, import sources and staff permissions. Compare plugin candidates against the same tasks | Data owners and unknowns recorded. No production changes |
| First authorized staging exercise | Preserve legacy rendering. Model one issue, one meeting with two agenda items, one partner and one action. Build a narrow Command Center flow and mobile theme view | A staff member can feature the second item and correct a time from a phone. The email link, issue and homepage agree after reimport |
| Import hardening | Reconcile legacy meetings, test duplicate runs, stale sources, unknown dates, cancellations, conflicts and rollback | No lost corrections, no exposed notes, no misleading time or expired action across cached views |
| Expand templates and editing | Add events, election cycles, partner pages, search, homepage scheduling and support routes. Complete provider and legacy layout comparisons | [Mobile and desktop tasks](10-mobile-first.md) pass with long content, keyboard input, blocked forms and slow connections |
| Migration rehearsal | Compare old and new URLs, redirects, metadata, media, contact delivery and approved test forms. Rehearse restore and theme switch | One active importer per source, stable public links, records survive theme switch and rollback is demonstrated before a separate launch decision |

Highest uncertainty lies in official feed coverage, reconciliation and the builder migration. Test them early. A fixed cost or schedule needs those findings and the level of staff editing required. No custom payment flow, CRM, email sender, general page builder or separate mobile app is proposed.

## Product documentation

- WordPress [global styles and settings](https://developer.wordpress.org/themes/core-concepts/global-settings-and-styles/), [portable content types](https://developer.wordpress.org/plugins/post-types/registering-custom-post-types/) and [WP-Cron behavior](https://developer.wordpress.org/plugins/cron/)
- Bonterra [Online Actions form types](https://community.bonterratech.com/online-actions-20/how-do-i-create-an-online-actions-form-274?fid=20&tid=274) and [form sharing](https://community.bonterratech.com/online-actions-20/how-do-i-use-the-online-action-forms-dashboard-827)
- [ACF relationship field](https://www.advancedcustomfields.com/resources/relationship/), [The Events Calendar](https://wordpress.org/plugins/the-events-calendar/), [Action Scheduler](https://actionscheduler.org/) and [Redirection](https://wordpress.org/plugins/redirection/)
