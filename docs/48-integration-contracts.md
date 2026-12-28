# 48 | Integration contracts on merged main

Snapshot f86c301 · [functions and hooks](43-function-index.md) · [data and flags](44-vocabulary.md) · [input fields](45-weekly-fields.md) · [remediation](47-phase-2-5-handoff.md). These describe the current code. Future proposals remain in 39–41. This companion records where similarly named values have different effects.

## Load and dispatch

[Site Core](../plugins/scca-site-core/scca-site-core.php#L148) loads organizing definitions, their editor, admin settings, display, hybrid controls, companion, activity, desk operations, desk UI and finally selection. Hybrid includes the starter importer. Companion includes its store and UI. Activity includes the older review UI. Inclusion registers callbacks. Actual use depends on the WordPress request and hook priority.

- During init, public types register at default priority, internal organizing types and issue tags at 11 and location and extra tag associations at 12. The private batch is registered separately. Rewrites flush on activation and deactivation. An editor visit seeds locations.
- [Theme functions](../theme/scca-action/functions.php#L151) load activity and public presentation. The visitor preview helper is conditional. [Front page](../theme/scca-action/front-page.php) dispatches into the full hub, connected home, reduced compatibility render or index. The legacy panel can exit earlier at template redirect.
- [Display](../plugins/scca-site-core/display.php#L29) filters singular content on the main loop. Meeting detail delegates to selection. Other types have their own closure and related-work path. Date archives modify the main query. [Index](../theme/scca-action/index.php) handles title, empty state and row output. Test WordPress delivery routes outside these templates independently.
- Shared presentation loads `scca-action`, `scca-hybrid` and `scca-public`. The finder adds `scca-local` and navigation uses `scca-toggle`. The admin desk uses `scca-desk` for JS and CSS. `scca-import` receives `sccaImport` job state and nonce. Shared style and script names are separate WordPress registries.

## Who writes what

| Boundary | Accepted controls and checks | Durable effects and exclusions |
| --- | --- | --- |
| [Settings](../plugins/scca-site-core/admin.php#L23) | `scca_settings`, editor plus publish capability, nonce, settings version for save and undo. Form fields `lead`, `from`, `until`, `intro`, `order`, `slots`, `labels`, `lorem`, `donate`, `join`. | Previous and current option. Only administrators change support destinations. Undo preserves those fields for other editors. Separate remove operation checks admin and sample ownership. |
| [Ordinary details](../plugins/scca-site-core/scca-site-core.php#L122) and [page links](../plugins/scca-site-core/hybrid.php#L54) | Per-record nonce, editing rights and autosave guard. Field families `scca_values` and `hybrid_links`. | Scalar post metadata. Missing controls can clear prior values. Test complete forms, quick edits and concurrent saves separately. |
| [Structured save](../plugins/scca-site-core/organizing-admin.php#L74) | `scca_org`, nonce, complete marker, version of prior structured data and access checks. | Validated typed set, deletes omitted prior fields. A stale submission raises a temporary notice. This version covers only that set. |
| [Weekly JSON](../plugins/scca-site-core/companion-admin.php#L20) | `scca_weekly`, operation and token-bound nonce, editor capability. Upload file `companion`. Apply `pick`, `edit`, `reviewed`, `complete` and stored plan version. Undo `confirm` and batch ID. | Upload saves a temporary preview. Apply writes drafts, term assignments if authorized and private journal. Undo uses snapshots, ownership, delete rights, enabled Trash and dependency checks. |
| [Desk](../plugins/scca-site-core/desk-actions.php#L119) | `scca_desk`, nonce, `ids`, `op`, `reviewed`, `signature`. Recomputes eligible rows server-side, checks per-row capabilities and snapshots. | Operations in 44. Child operations enumerate eligible children of the selected meetings. Demo operations enumerate identified demo records. Neither is a single-item editor. No weekly undo for desk changes. |
| [Older Activity hubs](../plugins/scca-site-core/activity-admin.php#L8) | `scca_review_hubs`, `records[]`, `decision`. Include checks existing publication and parent eligibility. Other decisions clear approval. | Toggles item visibility only. Separate `scca_credit_nonce` and `scca_public_credit` control item partner credit through post save. |
| [Starter](../plugins/scca-site-core/import.php#L98) | Authenticated AJAX `scca_import`, `nonce`, `mode`, `run` and `cursor`. The staging plugin must contain the writer and both WordPress hosts must pass the existing demo allowlist before any write. | Tracks job, starter IDs and media, may write public content and settings. Pause stops the browser loop after current work. The clean plugin omits the starter handler, script and data. See [G1 verification](51-g1-publication-containment.md). |

**Permission boundary.** [Internal organizing types](../plugins/scca-site-core/organizing.php#L68) map many capabilities to `edit_others_posts`. Check effective capabilities for custom roles. Role names alone do not establish access. [Reference validation](../plugins/scca-site-core/organizing.php#L110) permits editable draft, private, pending, future and published references. Public eligibility must be checked again at read time. The title or ID of an internal record is never permission to expose it.

## Read model and order

| Collection or surface | Membership and sort | Critical difference |
| --- | --- | --- |
| [Activity data](../plugins/scca-site-core/activity.php#L77) | Request-local cache with `today`, `meetings`, `children` grouped by parent, `rows` by post ID, `topics` and `covered` marking represented parents. | Children attach before rows lacking both dimensions are dropped. A post must have a relevant taxonomy assignment to enter the query. A cache within one request can become stale after a write. Verify in a fresh request. |
| [Selection](../plugins/scca-site-core/activity.php#L138) | Intersect supplied filters. Matching children suppress redundant parent rows. Alerts favor the configured action, then earlier end and descending activity ties. Upcoming sorts ascending by date, time and ID. Recent reverses the tuple. | A meeting tag does not tag its children. Invalid filters return no ranked rows. Unknown meeting times sort as `99`, so descending history reverses that position. |
| [Scope](../plugins/scca-site-core/selection.php#L22) | Rebuild upcoming groups and watched IDs. Group order uses date, normalized time and ID. Child order is natural number then ID. Partner collection requires approved links. | The unfiltered group set can be larger than the selectable activity rows. Filtered groups retain matching children or the matching meeting. `partner_work` assigns one representative row per partner as traversal proceeds. |
| [Connected home](../theme/scca-action/public.php#L74) | Filtered feature favors an alert, then upcoming, then recent. Regional lead uses configured window and fallbacks. Four watched groups. Lower bands follow settings with up to three eligible unique entries each. | A featured item can keep a meeting row while repeated explanatory copy is suppressed. A changed or cancelled regional lead can produce a notice. |
| [Legacy panel](../theme/scca-action/activity.php#L104) | Shows the first alert separately. Prefers a recent post or agenda item for summary, then other recent or upcoming content. Can add a separate next entry. | Direct legacy URLs still reach this path. The live picker uses normal navigation. |
| [Full hub](../theme/scca-action/activity.php#L145) | Concatenates alerts, upcoming and recent. Ten entries per page. `scca_slice` clamps to 1–10,000. | The meeting count represents groups. Update count represents ranked rows. Empty and out-of-range pages have different recovery links. |
| [Item action](../plugins/scca-site-core/selection.php#L78) | First unused alert explicitly linked in item actions, with intersecting place and issue keys. A bound action must match this parent. | [General destination](../plugins/scca-site-core/display.php#L12) can instead use a direct URL or scalar action. Topic-filtered meetings suppress generic meeting calls to action. |
| [Detail](../plugins/scca-site-core/selection.php#L91) | Approved children at `#agenda-ID` on the parent. Optional source and eligible ask. Without a topic, a meeting can use an older one-line fallback. | A public agenda anchor uses the local item ID. It cannot substitute for a future cross-system appearance identifier. |

## Extension rule

The [theme preview gate](../theme/scca-action/functions.php#L62) requires the Homepage placeholder switch and matching home and WordPress hosts. A marked staging package also requires its marker to match those hosts. The project's approved staging host can use its marked theme when WordPress reports a production environment. The production domain cannot enable visual placeholders.

Before adding a reader, write down the source collection, ID type, eligibility rule, scope, ties, empty state, expiration, privacy and invalidation strategy. Before adding a writer, identify the authority, input validation, concurrent edit policy, partial failure report and recovery. Put terminology in [44](44-vocabulary.md), definitions and hooks in [43](43-function-index.md) and weekly input changes in [45](45-weekly-fields.md). Keep the risk register and every successor handoff aligned.


## G1 public query and closure contract (PR #8)

The public fixture predicate uses the existing matched-host allowlist. Core publication.php excludes explicitly marked fixture IDs from public WP_Query paths (including explicit includes and numeric lookups), rejects restricted direct REST reads, guards the direct singular and oEmbed projections, and invalidates its request-local marker inventory on provenance metadata changes. Staff admin and authorized REST edit contexts retain record access. This is a public read policy, not a data deletion or inference about reused starter records. The desk authorizes host and role before the shared lock and blocks ordinary activation paths for restricted fixtures. Closed organizing post content and excerpts are rendered as text with no actionable embedded participation links or shortcodes. Public REST/feed reads must honor closure even outside theme templates. See [51](51-g1-publication-containment.md) for the staging policy and regression evidence.


## Phase 2.5 preparatory boundary (no runtime integration)

[52](52-phase-2-5-kickoff.md) offline experiment compares already-collected fictional observations; deterministic suggestions only, no WP readers/writers, files, network, cron or provider. Provider-scoped observation key differs from existing row keys and future approved permanent meeting/appearance ID. Failed or missing observation never implies cancellation; an explicit observed status change still needs staff review. Replay comparison is not durable task deduplication. New source collection, identity, writer/schema, approved public projection and activation remain subject to G0–G6 and the extension rule.

## December 28, 2026 · Phase 2.5 pilot checkpoint

[53](53-phase-2-5-live-source-review.md) is a standalone source evidence prototype. Future integration must use existing Command Center authorization, revision/signature and lock boundaries; review receipt does not authorize publishing, no new durable reader/writer added; no contract change.
