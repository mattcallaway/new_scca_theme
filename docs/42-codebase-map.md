# 42 | How SCCA works

**Phase 2.5 feature work is on hold.** [Stabilization handoff and seven required gates](47-phase-2-5-handoff.md) · [Complete 28-finding record](../HANDOFF.md#full-audit-record-for-the-next-maintainer) · [Integration contracts](48-integration-contracts.md). Resolve the audit before starting the original pilot. All new capabilities in 39–41 remain future work.

**Second-pass checks.** Recovery inventory and URL checks, current clean ZIP parity, staging packaging and all four JavaScript syntax checks passed. PHP CLI, a disposable WordPress runtime and browser fixtures were unavailable for this review. No restored database, deployed cache or external snippet inventory was tested. Record the next run in 47.

**Read first for changes to the site.** December 28, 2026 · [source snapshot 8989369](https://github.com/mattcallaway/new_scca_theme/tree/8989369ecdc565b110968f7f93d089870b5a1ea3) · paired 0.4.0-alpha.1 · Weekly JSON 0.1.0-draft. The reviewed source is now on main at f86c301. Confirm installed versions and content separately.

| Question | Authority |
| --- | --- |
| Where does a feature belong and what is future work? | [11 · Technical map](11-technical-map.md) |
| Which definition, hook, tool or test should I inspect? | [43 · Function index](43-function-index.md) |
| What does a tag, field, status, word or request parameter mean? | [44 · Vocabulary](44-vocabulary.md) |
| What can the weekly writer send and what survives import? | [45 · Field dictionary](45-weekly-fields.md) |
| What might be redundant, misleading, unsafe or orphaned? | [46 · Findings and verification](46-audit-findings.md) |

The audit traced first-party PHP, JavaScript, styles, settings, schema, fixtures, packaging and repository checks. The clean theme and plugin passed [the package check](../tests/check-release.py) with the distribution directory supplied explicitly. All 17 theme and 20 plugin members matched source. The staging variant has six extra members including a host marker, preview helper and four images. Static references include hooks and test mentions. They cannot establish actual traffic, database integrity, active snippets or runtime compatibility. No WordPress or browser suite was run for this audit.

## Trace one item

Suppose a council agenda includes item 7B about water. A staff member wants it to appear when someone selects Water in that city. Follow the record through each gate in order.

1. **Prepare.** The writer supplies the jurisdiction, body, meeting, item number as text, local references, summary, consequence and suggested issue tags. Preserve official identifiers when available. The word “water” in a title is insufficient.
2. **Preview.** [companion.php](../plugins/scca-site-core/companion.php) validates the document and constructs candidate rows. [companion-store.php](../plugins/scca-site-core/companion-store.php) compares keys, prior values and fallback matches. Resolve conflicts before saving. Reusing an existing row does not repair its publication settings.
3. **Save.** [Weekly JSON](../plugins/scca-site-core/companion-admin.php) collects selections and edits. The store resolves parent IDs before writing child links, journals new drafts and preserves source evidence. A weekly edition can point to the item. Edition membership has no public display effect by itself.
4. **Activate.** In [Meetings](../plugins/scca-site-core/desk.php) inspect the meeting date, schedule, pause and body. [Desk actions](../plugins/scca-site-core/desk-actions.php) plan changes, verify the reviewed selection and apply operations. Activate the eligible meeting, review and assign Water, then publish and approve the child. Mark the meeting separately for homepage consideration.
5. **Check discovery.** [Activity](../plugins/scca-site-core/activity.php) derives place from the parent, tests item readiness and reads assigned terms. Use [visitor preview](../plugins/scca-site-core/selection.php) for city only, Water only and both together. A matching meeting does not establish that every child matches. Check an unrelated city as a negative control.
6. **Check the public route.** Open the filtered homepage and full results signed out, then the meeting and the relevant agenda anchor. Check that the official source is available and any linked action is still eligible. Clear filters and verify the first four marked meetings independently.
7. **After the sitting.** Verify the past view and expiration of dependent asks. An internal outcome can reference the original item. A public decision timeline, minutes reconciliation and review reminders require the future contracts in [40](40-phase-2-5-agenda-minutes-notes-and-decisions.md) and [41](41-phase-2-5-priority-deadlines-and-discovery.md).

## Read and write boundaries

```mermaid
flowchart TD
  A[Weekly JSON] --> B[Validate and preview]
  B --> C{Resolve records}
  C -->|Conflict| D[Staff review]
  C -->|New| E[Draft and batch log]
  C -->|Existing| F[Reuse ID]
  E --> G[Desk and editor]
  F --> G
  G --> H[Posts, terms and links]
  H --> I[Activity eligibility]
  I --> J[Place and issue selection]
  J --> K[Scope]
  K --> L[Visitor preview]
  K --> M[Connected homepage]
  K --> N[Full hub]
  H --> O[Single and archive rules]
```

| Entry point | Where to look | Responsibility and limit |
| --- | --- | --- |
| Plugin load | [scca-site-core.php](../plugins/scca-site-core/scca-site-core.php) | Public types, field access, Pacific clock, eligibility, dependencies, registrations and module loading. Keep durable business rules here or in its modules. |
| Post editor | [organizing.php](../plugins/scca-site-core/organizing.php), [organizing-admin.php](../plugins/scca-site-core/organizing-admin.php) | Internal types, structured fields, typed relationship validation and editor saves. Check both structured and older scalar fields on restored data. |
| Homepage editor | [admin.php](../plugins/scca-site-core/admin.php), [hybrid.php](../plugins/scca-site-core/hybrid.php) | Settings, slots, labels, selected IDs and manual links. A valid setting may later point to ineligible content. |
| Additional review | [activity-admin.php](../plugins/scca-site-core/activity-admin.php), [selection.php](../plugins/scca-site-core/selection.php) | Older activity approval and public credit controls. Compare desk actions before extending either surface. |
| Starter setup | [import.php](../plugins/scca-site-core/import.php), [import.js](../plugins/scca-site-core/import.js) | Separate AJAX path with direct publication and media writes. Keep away from production. Weekly undo cannot reverse it. |
| Homepage | [front-page.php](../theme/scca-action/front-page.php), [public.php](../theme/scca-action/public.php) | Resolves lead and fallbacks, routes full hub requests and renders connected sections. Without slot support falls back to index. Test partial version combinations separately. |
| Discovery | [theme activity.php](../theme/scca-action/activity.php), [activity.js](../theme/scca-action/activity.js) | Filter forms, links, result previews, paging and full results. Preserve shareable GET URLs and keyboard access with scripts disabled. |
| Other pages | [index.php](../theme/scca-action/index.php), [display.php](../plugins/scca-site-core/display.php) | Loop, single views, archive navigation and related content. Test direct permalinks separately from homepage suppression. |
| Shared presentation | [functions.php](../theme/scca-action/functions.php), [header](../theme/scca-action/header.php), [menu](../theme/scca-action/menu.js), [footer](../theme/scca-action/footer.php), [footer content](../theme/scca-action/footer-content.php), [404](../theme/scca-action/404.php) | Assets, labels, navigation, fallback links and error recovery. Check theme.json, style.css, hybrid.css, activity.css and public.css together. Desk styles and interaction belong to Core. |

## Verification routes

Use a disposable WordPress installation for mutation checks. Read setup requirements in each test before running it. Keep private content and credentials outside Git.

| Change | Evidence to collect |
| --- | --- |
| Content model or import | [Organizing](../tests/check-organizing.php), [companion](../tests/check-companion.php). Repeat the same upload, edit a draft, retry undo, verify IDs and the batch log. |
| Desk or eligibility | [Desk](../tests/check-desk.php), [home](../tests/check-home.php), [activity](../tests/check-activity.php). Check restricted roles, stale confirmation, withdrawal and expired records. |
| Connected experience | [Connected PHP](../tests/check-connected.php), [browser](../tests/check-connected-browser.py). Compare preview and signed-out mobile results at a fixed Pacific time. Check links, focus, history, empty filters and cache isolation. |
| Restored content | [Reconciliation](../tools/reconcile.py), [recovery checks](../tests/check-recovery.py). Historical snapshot counts are fixture expectations. Review builder output and links manually. |
| Packaging | [Builder](../tools/package.py), [release check](../tests/check-release.py). Supply the current output directory. No argument checks the historical release. Confirm both headers and clean ZIP contents. |
| Staging only | [Staging builder](../tools/staging-theme.py), [staging checks](../tests/check-staging.py), [preview](../tools/visitor-preview.php), [trace](../tools/scca-staging-trace/scca-staging-trace.php). Exclude diagnostics and preview assets from clean packages. |

## Maintenance contract

1. Before naming anything, search the preferred term, aliases and actual keys in 43–45, the schema, PHP, JS, fixtures, plans and tests. Reuse the existing concept and owner. If behavior differs, document the distinction first.
2. For a new concept record its preferred term, aliases to avoid, literal spelling, type, allowed values, absent/empty behavior, owner, writers, readers, visibility, lifecycle, example and test. Classify it as **current**, **internal**, **legacy**, **future** or **candidate for removal**. A plan alone cannot promote a term to current.
3. In the same change update 11 and 42 for ownership or flows, 43 for functions, references and hooks, 44 for terms and controls, 45 for wire changes, 46 for findings and closure evidence, 47 for gate status and 48 for writer and reader contracts. Update the writer guide, schema version, migration, compatibility tests and roadmap when affected. Preserve prior spellings in an alias history with retirement criteria.
4. Recount named declarations by file, trace callbacks and string uses separately from tests, walk every schema property including array members and compare required flags and enums. Recheck links and line anchors after source edits. Record the exact review baseline, tests run and gaps. Keep old snapshots reproducible.
5. Carry the following instruction into **every** subsequent handoff, replacement README and agent brief. Repair links relative to the new file. A handoff missing this instruction is incomplete.

> Read the technical map and documents 42–48 before planning or changing code. Use the established vocabulary. Document new terms and meanings in the same change, distinguish current behavior from future work, and repeat this instruction in every successor handoff. Record source revision, release pair, wire version, unresolved finding IDs, checks run or skipped, and the next verification step.


## G1 follow-up boundary

[publication.php](../plugins/scca-site-core/publication.php) is loaded by Core before selection.php. Its public fixture inventory and early closed-body filters cover WordPress query, direct REST, embed and feed paths not owned by the theme. The existing desk allowlist requires matching hosts; approved staging fixtures remain visible intentionally. The [G1 verification](51-g1-publication-containment.md) and [WordPress runtime test](../tests/check-g1-visibility.php) supplement the earlier code map. Do not publish an unapproved fixture or infer provenance from a reused starter ID.


## Phase 2.5 preparatory kickoff · December 28, 2026

See [52 · source-to-editor rehearsal](52-phase-2-5-kickoff.md). User directed beginning Phase 2.5 alongside open stabilization work. Separate draft branch, no runtime activation. Offline fictional observation comparison is tested (10 cases); manual source and editorial rehearsal, gate review and all original runtime acceptance cases remain NOT TESTED. Current source revision deployed 9aa3667, release pair 0.4.0-alpha.1, Weekly JSON 0.1.0-draft, 0/7 sign-offs.

## December 28, 2026 · Phase 2.5 pilot checkpoint

Three pilot modules/assets: `legistar_rss.py` (offline bounded RSS parser/comparator), `pilot-observations.json` (dated ledger), `review_workbench.py` and `review-template.html` (offline HTML and transient receipts). `test_pilot.py` and `check_review_browser.py` are unit and optional browser tests. See [53](53-phase-2-5-live-source-review.md) for invocation, evidence and known launch failure. Ownership remains existing WP Command Center, with no installed code change.
