# 42 | How SCCA works

**Canonical baseline:** [00-canonical-baseline.md](00-canonical-baseline.md) · **Phase 2.5 feature work is deferred until after production cutover.** [Stabilization handoff and seven required gates](47-phase-2-5-handoff.md) · [Complete 28-finding record](../HANDOFF.md#full-audit-record-for-the-next-maintainer) · [Integration contracts](48-integration-contracts.md) · [Independent assessment](49-independent-assessment.md).

**Verification status (Dec 29, 2026 on merged `main`):** All **9/9 PHP test suites** (`check-home`, `check-g1-publication`, `check-g1-visibility`, `check-organizing`, `check-activity`, `check-desk`, `check-connected`, `check-companion`, `check-g2-rehearsal`), the **G5 100/1k/10k benchmark** (`check-g5-benchmark.php`), `php -l` (`40/40`), `tools/package.py` + `check-release.py`, `check-staging.py`, `check-recovery.py`, `check-mtw-extract.py`, and `node --check` (`4/4`) all **PASS** on disposable WordPress `7.2` + PHP `8.3.38` SQLite, plus live staging smoke verification on `gomadr.com`. See [47-phase-2-5-handoff.md](47-phase-2-5-handoff.md) for the complete scorecard.

**Read first for changes to the site.** December 29, 2026 · merged `main` (`0.4.0-alpha.1` pair · Weekly JSON `0.1.0-draft`). Confirm installed versions and content separately on `gomadr.com` and production.

| Question | Authority |
| --- | --- |
| Where does a feature belong and what is future work? | [11 · Technical map](11-technical-map.md) |
| Which definition, hook, tool or test should I inspect? | [43 · Function index](43-function-index.md) |
| What does a tag, field, status, word or request parameter mean? | [44 · Vocabulary](44-vocabulary.md) |
| What can the weekly writer send and what survives import? | [45 · Field dictionary](45-weekly-fields.md) |
| What might be redundant, misleading, unsafe or orphaned? | [46 · Findings and verification](46-audit-findings.md) |

The initial audit traced first-party PHP, JavaScript, styles, settings, schema, fixtures, packaging and repository checks at `f86c301` (`17` theme and `20` plugin members); `reconcile/canonical-baseline` and `feature/dynamic-campaigns` subsequently added `publication.php`, `campaigns.php`, `page-campaigns.php`, and `single-scca_issue.php` and stripped `import.php`/`import.js`/`starter.json` from clean production plugin ZIPs. Static references cannot establish actual traffic, database integrity, active snippets or runtime compatibility; see [47-phase-2-5-handoff.md](47-phase-2-5-handoff.md) for `VERIFIED LIVE` `gomadr.com` smoke checks.

## Trace one item

Suppose a council agenda includes item 7B about water. A staff member wants it to appear when someone selects Water in that city. Follow the record through each gate in order.

1. **Prepare.** The writer supplies the jurisdiction, body, meeting, item number as text, local references, summary, consequence and suggested issue tags. Preserve official identifiers when available. The word “water” in a title is insufficient.
2. **Preview.** [companion.php](../plugins/scca-site-core/companion.php) validates the document and constructs candidate rows. [companion-store.php](../plugins/scca-site-core/companion-store.php) compares keys, prior values and fallback matches. Resolve conflicts before saving. Reusing an existing row does not repair its publication settings.
3. **Save.** [Weekly JSON](../plugins/scca-site-core/companion-admin.php) collects selections and edits. The store resolves parent IDs before writing child links, journals new drafts and preserves source evidence. A Working Edition (`scca_edition`) can point to the item. Edition membership has no public display effect by itself.
4. **Activate.** In [Meetings](../plugins/scca-site-core/desk.php) inspect the meeting date, schedule, pause and body. [Desk actions](../plugins/scca-site-core/desk-actions.php) plan changes, verify the reviewed selection and apply operations. Activate the eligible meeting, review and assign Water (`Create Tag`), then publish and enable `Show in Hubs` for the child. Mark the meeting separately for homepage consideration.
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
| Additional review | [activity-admin.php](../plugins/scca-site-core/activity-admin.php), [selection.php](../plugins/scca-site-core/selection.php) | Older Show-in-Hubs toggle surface and public credit controls (with `scca_credit_version` check). Compare desk actions before extending either surface. |
| Public containment | [publication.php](../plugins/scca-site-core/publication.php) | Excludes `_scca_sample` / `scca-demo:*` fixtures across `WP_Query`, permalinks, REST, and oEmbed on non-demo hosts; strips shortcodes/links from closed CPTs. |
| Dynamic Campaigns | [campaigns.php](../plugins/scca-site-core/campaigns.php), [page-campaigns.php](../theme/scca-action/page-campaigns.php), [single-scca_issue.php](../theme/scca-action/single-scca_issue.php) | Command Center `Campaigns` tab (`scca_campaigns` option with per-campaign external link assignment), per-campaign modular customizer (`_scca_campaign_layout`, `_scca_campaign_timeline`, `_scca_issue_links`), dynamic `/campaigns/` hub, and customizable `scca_issue` single pages pulling live actions, agenda items, events, articles, outcomes, and consented partners via `scca_scope()`. |
| Coalitions Hub | [coalitions.php](../plugins/scca-site-core/coalitions.php), [page-coalitions.php](../theme/scca-action/page-coalitions.php) | Command Center `Coalitions` tab (single-screen partner add/edit/order/pause backed by `scca_partner` + `scca_coalitions` option) and dynamic `/resources/coalitions/` directory template. |
| Starter setup | [import.php](../plugins/scca-site-core/import.php), [import.js](../plugins/scca-site-core/import.js) | Separate AJAX path excluded from clean production ZIPs and gated by `scca_desk_demo_allowed()`. Weekly undo cannot reverse it. |
| Homepage | [front-page.php](../theme/scca-action/front-page.php), [public.php](../theme/scca-action/public.php) | Resolves lead and fallbacks, routes full hub requests and renders connected sections. Without slot support falls back to index. Test partial version combinations separately. |
| Discovery | [theme activity.php](../theme/scca-action/activity.php), [activity.js](../theme/scca-action/activity.js) | Filter forms, links, result previews, paging and full results. Preserve shareable GET URLs and keyboard access with scripts disabled. |
| Other pages | [index.php](../theme/scca-action/index.php), [display.php](../plugins/scca-site-core/display.php) | Loop, single views, archive navigation and related content. Test direct permalinks separately from homepage suppression. |
| Shared presentation | [functions.php](../theme/scca-action/functions.php), [header](../theme/scca-action/header.php), [menu](../theme/scca-action/menu.js), [footer](../theme/scca-action/footer.php), [footer content](../theme/scca-action/footer-content.php), [404](../theme/scca-action/404.php) | Assets, labels, navigation, fallback links and error recovery. Check `theme.json`, `style.css`, `hybrid.css`, `activity.css` and `public.css` together. Desk styles and interaction ([desk.css](../plugins/scca-site-core/desk.css), [desk.js](../plugins/scca-site-core/desk.js)) and schema ([companion.schema.json](../plugins/scca-site-core/companion.schema.json)) belong to Core. |
| Weekly JSON extractor | [mtw-extract.py](../tools/mtw-extract.py) | Zero-dependency Python 3 local HTML-to-JSON extractor, `MTWBuilder`, EveryAction pre-send stripper (`--strip-email`), and 1:1 `companion.schema.json` + `companion.php` validator. |

## Verification routes

Use a disposable WordPress installation for mutation checks. Read setup requirements in each test before running it. Keep private content and credentials outside Git.

| Change | Evidence to collect |
| --- | --- |
| Content model or import | [Organizing](../tests/check-organizing.php), [companion](../tests/check-companion.php), [G2 rehearsal](../tests/check-g2-rehearsal.php), [extractor](../tests/check-mtw-extract.py). Repeat the same upload, edit a draft, retry undo, verify IDs and the batch log. |
| G1 publication & visibility | [G1 publication](../tests/check-g1-publication.php), [G1 visibility](../tests/check-g1-visibility.php). Verify clean starter exclusion, host-mismatch denial, REST/oEmbed/sitemap containment, and closed-CPT text projection. |
| Desk or eligibility | [Desk](../tests/check-desk.php), [home](../tests/check-home.php), [activity](../tests/check-activity.php). Check restricted roles, stale confirmation, withdrawal and expired records. |
| Performance & scale | [G5 benchmark](../tests/check-g5-benchmark.php). Seed `100` / `1,000` / `10,000` agenda items and measure cold/warm p95, SQL query count, memory, and desk render time. |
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

> Read [00-canonical-baseline.md](00-canonical-baseline.md), [11-technical-map.md](11-technical-map.md), and documents 42–49 before planning or changing code. Follow the 7 Anti-Drift Check Valves in [AGENTS.md](../AGENTS.md) and [00-canonical-baseline.md](00-canonical-baseline.md). Use the established vocabulary, document new terms and meanings in the same change, distinguish current behavior from future work, and include the 5-Line Handoff Check in every successor handoff.
