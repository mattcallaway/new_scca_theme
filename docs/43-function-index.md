# 43 | Function and integration index

[Audit home](42-codebase-map.md) · [Fields and flags](44-vocabulary.md) · [Findings](46-audit-findings.md)

Rechecked on merged `main` (December 29, 2026). The index covers all **150** named PHP functions across `plugins/scca-site-core/` and `theme/scca-action/` (including `publication.php`, `campaigns.php`, `coalitions.php`, and `scca_activity_bust()`), plus hook/registration sites and test suites. See [integration contracts](48-integration-contracts.md) for control flow and [46-audit-findings.md](46-audit-findings.md) for all 28 dispositions. Core means `plugins/scca-site-core` and Theme means `theme/scca-action`. Links point to definitions.

## plugins/scca-site-core/activity-admin.php

| Definition | Responsibility | Other mentions by file | T |
| --- | --- | --- | ---: |
| [L28](../plugins/scca-site-core/activity-admin.php#L28) `function scca_hub_admin()` | Render legacy Activity hubs review screen | [Core/activity-admin.php L5](../plugins/scca-site-core/activity-admin.php#L5) | 0 |

## plugins/scca-site-core/activity.php

| Definition | Responsibility | Other mentions by file | T |
| --- | --- | --- | ---: |
| [L27](../plugins/scca-site-core/activity.php#L27) `function scca_activity_terms($id,$tax)` | Map assigned taxonomy terms by slug | [Core/activity-admin.php L57](../plugins/scca-site-core/activity-admin.php#L57) · [Core/activity.php L55](../plugins/scca-site-core/activity.php#L55) · [Core/desk-actions.php L103](../plugins/scca-site-core/desk-actions.php#L103) · [Core/desk.php L33](../plugins/scca-site-core/desk.php#L33) · [Core/selection.php L188](../plugins/scca-site-core/selection.php#L188) · [Theme/activity.php L192](../theme/scca-action/activity.php#L192) | 1 |
| [L33](../plugins/scca-site-core/activity.php#L33) `function scca_activity_gate($post)` | Require public post, no password, sample or pause | [Core/activity-admin.php L19](../plugins/scca-site-core/activity-admin.php#L19) · [Core/activity.php L39](../plugins/scca-site-core/activity.php#L39) | 0 |
| [L38](../plugins/scca-site-core/activity.php#L38) `function scca_activity_meeting($m,$today)` | Evaluate current and historical parent eligibility | [Core/activity-admin.php L19](../plugins/scca-site-core/activity-admin.php#L19) · [Core/activity.php L60](../plugins/scca-site-core/activity.php#L60) · [Core/desk-actions.php L62](../plugins/scca-site-core/desk-actions.php#L62) | 0 |
| [L46](../plugins/scca-site-core/activity.php#L46) `function scca_activity_places($p)` | Resolve explicit location terms, body or saved jurisdictions | [Core/activity-admin.php L58](../plugins/scca-site-core/activity-admin.php#L58) · [Core/activity.php L100](../plugins/scca-site-core/activity.php#L100) · [Core/desk.php L33](../plugins/scca-site-core/desk.php#L33) · [Core/selection.php L192](../plugins/scca-site-core/selection.php#L192) · [Theme/activity.php L188](../theme/scca-action/activity.php#L188) | 0 |
| [L59](../plugins/scca-site-core/activity.php#L59) `function scca_activity_item_ready($p,$m,$today)` | Check matching parent and affirmative public approval | [Core/activity.php L106](../plugins/scca-site-core/activity.php#L106) · [Core/desk.php L33](../plugins/scca-site-core/desk.php#L33) | 1 |
| [L65](../plugins/scca-site-core/activity.php#L65) `function scca_sort_time($id)` | Sort unknown and unverified midnight times last | [Core/activity.php L114](../plugins/scca-site-core/activity.php#L114) · [Core/scca-site-core.php L71](../plugins/scca-site-core/scca-site-core.php#L71) · [Core/selection.php L60](../plugins/scca-site-core/selection.php#L60) | 0 |
| [L71](../plugins/scca-site-core/activity.php#L71) `function scca_activity_topics()` | Seed the public topic vocabulary | [Core/activity.php L81](../plugins/scca-site-core/activity.php#L81) · [Core/desk-actions.php L128](../plugins/scca-site-core/desk-actions.php#L128) | 1 |
| [L77](../plugins/scca-site-core/activity.php#L77) `function scca_activity_bust()` | Bump `scca_activity_ver` option and in-process generation counter on post/meta/term/config writes to invalidate `scca_act_*` transients | [Core/activity.php L84](../plugins/scca-site-core/activity.php#L84) | 2 |
| [L88](../plugins/scca-site-core/activity.php#L88) `function scca_activity_data()` | Build (or load from host-isolated version-busted transient) eligible rows, parents, meetings and children | [Core/selection.php L23](../plugins/scca-site-core/selection.php#L23) · [Theme/activity.php L13](../theme/scca-action/activity.php#L13) | 3 |
| [L139](../plugins/scca-site-core/activity.php#L139) `function scca_activity_selection($input,$data)` | Validate and intersect place and topic, rank three result lanes | [Core/selection.php L24](../plugins/scca-site-core/selection.php#L24) · [Theme/activity.php L8](../theme/scca-action/activity.php#L8) · [Theme/front-page.php L3](../theme/scca-action/front-page.php#L3) · [Theme/functions.php L157](../theme/scca-action/functions.php#L157) | 1 |
| [L174](../plugins/scca-site-core/activity.php#L174) `function scca_activity_url($place='',$topic='',$page=1)` | Construct hub URL and optional slice | [Core/activity-admin.php L33](../plugins/scca-site-core/activity-admin.php#L33) · [Core/display.php L35](../plugins/scca-site-core/display.php#L35) · [Core/selection.php L101](../plugins/scca-site-core/selection.php#L101) · [Theme/activity.php L30](../theme/scca-action/activity.php#L30) · [Theme/public.php L39](../theme/scca-action/public.php#L39) | 0 |

## plugins/scca-site-core/admin.php

| Definition | Responsibility | Other mentions by file | T |
| --- | --- | --- | ---: |
| [L7](../plugins/scca-site-core/admin.php#L7) `function scca_defaults()` | Base lead, feature dates, support links and lower order | [Core/admin.php L11](../plugins/scca-site-core/admin.php#L11) | 1 |
| [L10](../plugins/scca-site-core/admin.php#L10) `function scca_config()` | Merge saved homepage option with defaults | [Core/activity.php L161](../plugins/scca-site-core/activity.php#L161) · [Core/admin.php L11](../plugins/scca-site-core/admin.php#L11) · [Core/desk.php L216](../plugins/scca-site-core/desk.php#L216) · [Core/hybrid.php L16](../plugins/scca-site-core/hybrid.php#L16) · [Core/import.php L56](../plugins/scca-site-core/import.php#L56) · [Theme/front-page.php L14](../theme/scca-action/front-page.php#L14) · [Theme/functions.php L22](../theme/scca-action/functions.php#L22) · [Theme/public.php L44](../theme/scca-action/public.php#L44) | 2 |
| [L13](../plugins/scca-site-core/admin.php#L13) `function scca_demo($remove)` | Trash legacy samples with admin permission | [Core/admin.php L27](../plugins/scca-site-core/admin.php#L27) | 0 |
| [L56](../plugins/scca-site-core/admin.php#L56) `function scca_home_settings()` | Render settings and previous-layout controls | [Core/desk.php L108](../plugins/scca-site-core/desk.php#L108) | 0 |

## plugins/scca-site-core/coalitions.php

| Definition | Responsibility | Other mentions by file | T |
| --- | --- | --- | ---: |
| [L5](../plugins/scca-site-core/coalitions.php#L5) `function scca_coalitions_config()` | Read normalized `scca_coalitions` option (`intro`, `show_archive`) | [Core/coalitions.php L56](../plugins/scca-site-core/coalitions.php#L56) · [Theme/page-coalitions.php L10](../theme/scca-action/page-coalitions.php#L10) | 0 |
| [L14](../plugins/scca-site-core/coalitions.php#L14) `function scca_coalitions_list($include_paused=false)` | Query ordered `scca_partner` directory entries (with links, volunteer URL, locations, tags, and pause state) | [Core/coalitions.php L57](../plugins/scca-site-core/coalitions.php#L57) · [Theme/page-coalitions.php L11](../theme/scca-action/page-coalitions.php#L11) | 0 |
| [L42](../plugins/scca-site-core/coalitions.php#L42) `function scca_coalition_snapshot($id)` | Hash partner title, excerpt, order, meta, and terms for optimistic concurrency check on save | [Core/coalitions.php L69](../plugins/scca-site-core/coalitions.php#L69) · [Core/coalitions.php L184](../plugins/scca-site-core/coalitions.php#L184) | 0 |
| [L55](../plugins/scca-site-core/coalitions.php#L55) `function scca_coalitions_settings()` | Render Command Center `Coalitions` tab (add/edit partner form, partner list table, and `/resources/coalitions/` page settings) | [Core/desk.php L110](../plugins/scca-site-core/desk.php#L110) | 0 |

## plugins/scca-site-core/companion-admin.php

| Definition | Responsibility | Other mentions by file | T |
| --- | --- | --- | ---: |
| [L7](../plugins/scca-site-core/companion-admin.php#L7) `function scca_mtw_url($args=[])` | Build Weekly JSON admin URL | [Core/companion-admin.php L54](../plugins/scca-site-core/companion-admin.php#L54) | 0 |
| [L10](../plugins/scca-site-core/companion-admin.php#L10) `function scca_mtw_session($token)` | Validate preview token and scope transient key to user | [Core/companion-admin.php L35](../plugins/scca-site-core/companion-admin.php#L35) | 0 |
| [L14](../plugins/scca-site-core/companion-admin.php#L14) `function scca_mtw_form($op,$token='')` | Open nonce-protected weekly operation form | [Core/companion-admin.php L151](../plugins/scca-site-core/companion-admin.php#L151) | 0 |
| [L58](../plugins/scca-site-core/companion-admin.php#L58) `function scca_mtw_input($key,$field,$label,$value,$long=false)` | Render one editable import field | [Core/companion-admin.php L89](../plugins/scca-site-core/companion-admin.php#L89) | 0 |
| [L66](../plugins/scca-site-core/companion-admin.php#L66) `function scca_mtw_details($key,$row,$options)` | Render proposed row, sources and local edits | [Core/companion-admin.php L159](../plugins/scca-site-core/companion-admin.php#L159) | 0 |
| [L118](../plugins/scca-site-core/companion-admin.php#L118) `function scca_mtw_preview($token,$cache)` | Render grouped import choices | [Core/companion-admin.php L220](../plugins/scca-site-core/companion-admin.php#L220) | 0 |
| [L176](../plugins/scca-site-core/companion-admin.php#L176) `function scca_mtw_history()` | Show private batch history and rollback controls | [Core/companion-admin.php L228](../plugins/scca-site-core/companion-admin.php#L228) | 0 |
| [L207](../plugins/scca-site-core/companion-admin.php#L207) `function scca_mtw_screen()` | Dispatch upload, preview and history display | [Core/companion-admin.php L4](../plugins/scca-site-core/companion-admin.php#L4) | 0 |

## plugins/scca-site-core/campaigns.php

| Definition | Responsibility | Other mentions by file | T |
| --- | --- | --- | ---: |
| [L5](../plugins/scca-site-core/campaigns.php#L5) `function scca_campaign_sections()` | Return the 7 customizable single-campaign module keys and labels | [Core/campaigns.php L53](../plugins/scca-site-core/campaigns.php#L53) · [Core/campaigns.php L308](../plugins/scca-site-core/campaigns.php#L308) | 0 |
| [L17](../plugins/scca-site-core/campaigns.php#L17) `function scca_campaigns_clean_links($raw,$max=12,$allow_assign=false)` | Sanitize HTTPS external link rows (`label`, `url`, `note`, optional `campaign`) | [Core/campaigns.php L43](../plugins/scca-site-core/campaigns.php#L43) · [Core/campaigns.php L49](../plugins/scca-site-core/campaigns.php#L49) | 0 |
| [L37](../plugins/scca-site-core/campaigns.php#L37) `function scca_campaigns_config()` | Read normalized `scca_campaigns` option (intro, ordered issue IDs, assignable external links, archive toggle) | [Core/campaigns.php L227](../plugins/scca-site-core/campaigns.php#L227) · [Core/campaigns.php L395](../plugins/scca-site-core/campaigns.php#L395) · [Theme/public.php L172](../theme/scca-action/public.php#L172) | 0 |
| [L48](../plugins/scca-site-core/campaigns.php#L48) `function scca_issue_links($id)` | Read sanitized `_scca_issue_links` external links for one `scca_issue` | [Core/campaigns.php L92](../plugins/scca-site-core/campaigns.php#L92) · [Core/campaigns.php L192](../plugins/scca-site-core/campaigns.php#L192) | 0 |
| [L52](../plugins/scca-site-core/campaigns.php#L52) `function scca_campaign_layout($id)` | Read per-campaign ordered module list, `1`–`10`/`All` limits, and optional callout (`_scca_campaign_layout`) | [Core/campaigns.php L202](../plugins/scca-site-core/campaigns.php#L202) · [Core/campaigns.php L305](../plugins/scca-site-core/campaigns.php#L305) | 0 |
| [L69](../plugins/scca-site-core/campaigns.php#L69) `function scca_campaign_timeline($id)` | Read sanitized milestone rows (`_scca_campaign_timeline`) | [Core/campaigns.php L203](../plugins/scca-site-core/campaigns.php#L203) · [Core/campaigns.php L306](../plugins/scca-site-core/campaigns.php#L306) | 0 |
| [L119](../plugins/scca-site-core/campaigns.php#L119) `function scca_campaign_build($issue,$scope,$outcomes_by_item,$assigned_links)` | Assemble one campaign's live streams, merged external links, layout, and timeline | [Core/campaigns.php L247](../plugins/scca-site-core/campaigns.php#L247) · [Core/campaigns.php L293](../plugins/scca-site-core/campaigns.php#L293) | 0 |
| [L212](../plugins/scca-site-core/campaigns.php#L212) `function scca_campaigns_outcomes_index()` | Index published `scca_outcome` records by linked agenda item ID once per request | [Core/campaigns.php L244](../plugins/scca-site-core/campaigns.php#L244) · [Core/campaigns.php L293](../plugins/scca-site-core/campaigns.php#L293) | 0 |
| [L226](../plugins/scca-site-core/campaigns.php#L226) `function scca_campaigns_data()` | Assemble ordered active `scca_issue` modules plus general unassigned external links for `/campaigns/` | [Core/campaigns.php L398](../plugins/scca-site-core/campaigns.php#L398) · [Theme/page-campaigns.php L6](../theme/scca-action/page-campaigns.php#L6) | 0 |
| [L255](../plugins/scca-site-core/campaigns.php#L255) `function scca_related_campaigns($post_id=0,$topic='')` | Find active `scca_issue` campaigns linking back to a post ID or topic slug | [Theme/activity.php L140](../theme/scca-action/activity.php#L140) · [Theme/index.php L32](../theme/scca-action/index.php#L32) · [Theme/single-scca_issue.php L183](../theme/scca-action/single-scca_issue.php#L183) | 0 |
| [L285](../plugins/scca-site-core/campaigns.php#L285) `function scca_campaign_module($id)` | Assemble one campaign module and scope for `single-scca_issue.php` | [Core/campaigns.php L312](../plugins/scca-site-core/campaigns.php#L312) · [Theme/single-scca_issue.php L10](../theme/scca-action/single-scca_issue.php#L10) | 0 |
| [L297](../plugins/scca-site-core/campaigns.php#L297) `function scca_campaign_customize($id)` | Render per-campaign modular layout, item limits, timeline, and external link editor in Command Center | [Core/campaigns.php L392](../plugins/scca-site-core/campaigns.php#L392) | 0 |
| [L390](../plugins/scca-site-core/campaigns.php#L390) `function scca_campaigns_settings()` | Render Command Center `Campaigns` tab overview and campaign-assignable external links | [Core/desk.php L109](../plugins/scca-site-core/desk.php#L109) | 0 |

## plugins/scca-site-core/companion-store.php

| Definition | Responsibility | Other mentions by file | T |
| --- | --- | --- | ---: |
| [L10](../plugins/scca-site-core/companion-store.php#L10) `function scca_mtw_records()` | Load existing candidates for matching or rollback | [Core/companion-admin.php L126](../plugins/scca-site-core/companion-admin.php#L126) · [Core/companion-store.php L26](../plugins/scca-site-core/companion-store.php#L26) | 0 |
| [L16](../plugins/scca-site-core/companion-store.php#L16) `function scca_mtw_canonical($v)` | Recursively sort associative array keys for order-independent hashing | [Core/companion-store.php L26](../plugins/scca-site-core/companion-store.php#L26) | 0 |
| [L23](../plugins/scca-site-core/companion-store.php#L23) `function scca_mtw_digest($row)` | Compute canonical row change signature without local file references | [Core/companion-store.php L92](../plugins/scca-site-core/companion-store.php#L92) | 0 |
| [L29](../plugins/scca-site-core/companion-store.php#L29) `function scca_mtw_plan($j)` | Index existing records, classify candidates and detect conflicts | [Core/companion-admin.php L32](../plugins/scca-site-core/companion-admin.php#L32) · [Core/companion-store.php L189](../plugins/scca-site-core/companion-store.php#L189) | 6 |
| [L101](../plugins/scca-site-core/companion-store.php#L101) `function scca_mtw_snapshot($id)` | Fingerprint saved record state and assigned term IDs | [Core/companion-store.php L83](../plugins/scca-site-core/companion-store.php#L83) · [Core/desk-actions.php L111](../plugins/scca-site-core/desk-actions.php#L111) | 1 |
| [L114](../plugins/scca-site-core/companion-store.php#L114) `function scca_mtw_values($row,$parent,$items,$edit,$j)` | Build sanitized draft and metadata from source and edits | [Core/companion-store.php L218](../plugins/scca-site-core/companion-store.php#L218) | 0 |
| [L162](../plugins/scca-site-core/companion-store.php#L162) `function scca_mtw_lock($fn)` | Serialize companion work using an option lock | [Core/companion-store.php L174](../plugins/scca-site-core/companion-store.php#L174) · [Core/desk-actions.php L120](../plugins/scca-site-core/desk-actions.php#L120) | 0 |
| [L168](../plugins/scca-site-core/companion-store.php#L168) `function scca_mtw_save_batch($batch,$log)` | Write and verify import journal | [Core/companion-store.php L208](../plugins/scca-site-core/companion-store.php#L208) | 0 |
| [L173](../plugins/scca-site-core/companion-store.php#L173) `function scca_mtw_apply($j,$selected,$changes,$expected)` | Verify preview and create selected dependent drafts | [Core/companion-admin.php L46](../plugins/scca-site-core/companion-admin.php#L46) | 3 |
| [L262](../plugins/scca-site-core/companion-store.php#L262) `function scca_mtw_undo($batch)` | Check dependencies and safely trash untouched batch drafts | [Core/companion-admin.php L39](../plugins/scca-site-core/companion-admin.php#L39) | 5 |

## plugins/scca-site-core/companion.php

| Definition | Responsibility | Other mentions by file | T |
| --- | --- | --- | ---: |
| [L5](../plugins/scca-site-core/companion.php#L5) `function scca_mtw_require($ok,$message)` | Throw an import error for a failed condition | [Core/companion-admin.php L11](../plugins/scca-site-core/companion-admin.php#L11) · [Core/companion-store.php L149](../plugins/scca-site-core/companion-store.php#L149) · [Core/companion.php L16](../plugins/scca-site-core/companion.php#L16) · [Core/desk-actions.php L73](../plugins/scca-site-core/desk-actions.php#L73) | 0 |
| [L10](../plugins/scca-site-core/companion.php#L10) `function scca_mtw_check($v,$rule,$path)` | Validate supported companion schema subset recursively | [Core/companion.php L29](../plugins/scca-site-core/companion.php#L29) | 0 |
| [L54](../plugins/scca-site-core/companion.php#L54) `function scca_mtw_parse($raw)` | Decode and check file size, structure, dates and references | [Core/companion-admin.php L31](../plugins/scca-site-core/companion-admin.php#L31) | 8 |
| [L118](../plugins/scca-site-core/companion.php#L118) `function scca_mtw_key($type,$parts)` | Derive normalized group identity | [Core/companion-store.php L34](../plugins/scca-site-core/companion-store.php#L34) · [Core/companion.php L128](../plugins/scca-site-core/companion.php#L128) | 0 |
| [L124](../plugins/scca-site-core/companion.php#L124) `function scca_mtw_rows($j)` | Build keyed import candidates and parent edges | [Core/companion-store.php L23](../plugins/scca-site-core/companion-store.php#L23) | 0 |

## plugins/scca-site-core/desk-actions.php

| Definition | Responsibility | Other mentions by file | T |
| --- | --- | --- | ---: |
| [L4](../plugins/scca-site-core/desk-actions.php#L4) `function scca_desk_actions()` | Map batch operation keys to staff labels | [Core/desk-actions.php L73](../plugins/scca-site-core/desk-actions.php#L73) · [Core/desk.php L38](../plugins/scca-site-core/desk.php#L38) | 0 |
| [L13](../plugins/scca-site-core/desk-actions.php#L13) `function scca_desk_demo_allowed()` | Restrict demo operations by both site hosts and local environment | [Core/desk-actions.php L73](../plugins/scca-site-core/desk-actions.php#L73) · [Core/desk.php L155](../plugins/scca-site-core/desk.php#L155) · [Core/selection.php L7](../plugins/scca-site-core/selection.php#L7) | 1 |
| [L22](../plugins/scca-site-core/desk-actions.php#L22) `function scca_desk_demo($p)` | Check synthetic provenance and parentage | [Core/desk-actions.php L33](../plugins/scca-site-core/desk-actions.php#L33) · [Core/desk.php L140](../plugins/scca-site-core/desk.php#L140) | 1 |
| [L38](../plugins/scca-site-core/desk-actions.php#L38) `function scca_desk_records()` | Read meetings and group their children | [Core/desk-actions.php L74](../plugins/scca-site-core/desk-actions.php#L74) · [Core/desk.php L124](../plugins/scca-site-core/desk.php#L124) · [Core/selection.php L178](../plugins/scca-site-core/selection.php#L178) | 0 |
| [L49](../plugins/scca-site-core/desk-actions.php#L49) `function scca_desk_suggestions($id)` | Validate stored proposed topic slugs | [Core/desk-actions.php L103](../plugins/scca-site-core/desk-actions.php#L103) · [Core/selection.php L197](../plugins/scca-site-core/selection.php#L197) | 0 |
| [L56](../plugins/scca-site-core/desk-actions.php#L56) `function scca_desk_block($m,$op,$today)` | Explain parent ineligibility for one operation | [Core/desk-actions.php L80](../plugins/scca-site-core/desk-actions.php#L80) · [Core/desk.php L185](../plugins/scca-site-core/desk.php#L185) | 0 |
| [L69](../plugins/scca-site-core/desk-actions.php#L69) `function scca_desk_require_access($op)` | Enforce editor capability and demo host allowlist for desk actions | [Core/desk-actions.php L76](../plugins/scca-site-core/desk-actions.php#L76) · [Core/desk-actions.php L127](../plugins/scca-site-core/desk-actions.php#L127) | 0 |
| [L75](../plugins/scca-site-core/desk-actions.php#L75) `function scca_desk_plan($ids,$op)` | Rebuild authorized row mutations, parent snapshots, and skipped reasons | [Core/desk-actions.php L129](../plugins/scca-site-core/desk-actions.php#L129) · [Core/desk.php L52](../plugins/scca-site-core/desk.php#L52) | 7 |
| [L126](../plugins/scca-site-core/desk-actions.php#L126) `function scca_desk_apply($ids,$op,$signature)` | Revalidate signed plan, row and parent snapshots, and apply selected changes | [Core/desk-actions.php L158](../plugins/scca-site-core/desk-actions.php#L158) | 2 |

## plugins/scca-site-core/desk.php

| Definition | Responsibility | Other mentions by file | T |
| --- | --- | --- | ---: |
| [L4](../plugins/scca-site-core/desk.php#L4) `function scca_desk_url($args=[])` | Build Command Center URL | [Core/desk-actions.php L153](../plugins/scca-site-core/desk-actions.php#L153) · [Core/desk.php L51](../plugins/scca-site-core/desk.php#L51) | 0 |
| [L7](../plugins/scca-site-core/desk.php#L7) `function scca_desk_link($label,$url,$class='')` | Render escaped admin action link | [Core/desk.php L51](../plugins/scca-site-core/desk.php#L51) · [Core/selection.php L163](../plugins/scca-site-core/selection.php#L163) | 0 |
| [L10](../plugins/scca-site-core/desk.php#L10) `function scca_desk_date($id)` | Format staff schedule text | [Core/desk.php L61](../plugins/scca-site-core/desk.php#L61) | 0 |
| [L16](../plugins/scca-site-core/desk.php#L16) `function scca_desk_state($m)` | Describe flags for one meeting | [Core/desk.php L67](../plugins/scca-site-core/desk.php#L67) · [Core/selection.php L181](../plugins/scca-site-core/selection.php#L181) | 0 |
| [L31](../plugins/scca-site-core/desk.php#L31) `function scca_desk_counts($m,$items)` | Count eligible approved children | [Core/desk.php L191](../plugins/scca-site-core/desk.php#L191) | 0 |
| [L37](../plugins/scca-site-core/desk.php#L37) `function scca_desk_review($op,$ids)` | Render proposed desk changes and confirmation | [Core/desk.php L118](../plugins/scca-site-core/desk.php#L118) | 0 |
| [L90](../plugins/scca-site-core/desk.php#L90) `function scca_center()` | Dispatch tabs and desk review | [Core/admin.php L4](../plugins/scca-site-core/admin.php#L4) | 0 |
| [L123](../plugins/scca-site-core/desk.php#L123) `function scca_desk_list()` | Filter, count, sort and paginate meetings | [Core/desk.php L119](../plugins/scca-site-core/desk.php#L119) | 0 |
| [L264](../plugins/scca-site-core/desk.php#L264) `function scca_dashboard_widget()` | Render read-only SCCA Command Center summary widget on the main WordPress Dashboard | [Core/desk.php L316](../plugins/scca-site-core/desk.php#L316) | 0 |

## plugins/scca-site-core/display.php

| Definition | Responsibility | Other mentions by file | T |
| --- | --- | --- | ---: |
| [L3](../plugins/scca-site-core/display.php#L3) `function scca_when($id)` | Format Pacific date and verified time or time fallback | [Core/display.php L39](../plugins/scca-site-core/display.php#L39) · [Core/selection.php L108](../plugins/scca-site-core/selection.php#L108) · [Theme/functions.php L36](../theme/scca-action/functions.php#L36) · [Theme/index.php L34](../theme/scca-action/index.php#L34) · [Theme/public.php L121](../theme/scca-action/public.php#L121) | 1 |
| [L12](../plugins/scca-site-core/display.php#L12) `function scca_destination($id,$scope=null)` | Resolve direct or linked eligible CTA for a scope | [Core/display.php L45](../plugins/scca-site-core/display.php#L45) · [Core/selection.php L146](../plugins/scca-site-core/selection.php#L146) · [Theme/activity.php L88](../theme/scca-action/activity.php#L88) · [Theme/functions.php L45](../theme/scca-action/functions.php#L45) · [Theme/public.php L125](../theme/scca-action/public.php#L125) | 1 |

## plugins/scca-site-core/hybrid.php

| Definition | Responsibility | Other mentions by file | T |
| --- | --- | --- | ---: |
| [L4](../plugins/scca-site-core/hybrid.php#L4) `function scca_slots()` | Define hybrid homepage picker keys | [Core/hybrid.php L21](../plugins/scca-site-core/hybrid.php#L21) · [Theme/footer-content.php L2](../theme/scca-action/footer-content.php#L2) · [Theme/front-page.php L2](../theme/scca-action/front-page.php#L2) · [Theme/functions.php L97](../theme/scca-action/functions.php#L97) | 1 |
| [L7](../plugins/scca-site-core/hybrid.php#L7) `function scca_labels()` | Define configurable label defaults | [Core/hybrid.php L29](../plugins/scca-site-core/hybrid.php#L29) · [Theme/functions.php L50](../theme/scca-action/functions.php#L50) | 0 |
| [L10](../plugins/scca-site-core/hybrid.php#L10) `function scca_eligible($id)` | Accept published unprotected posts and pages or apply public type gate | [Core/admin.php L63](../plugins/scca-site-core/admin.php#L63) · [Core/display.php L18](../plugins/scca-site-core/display.php#L18) · [Theme/front-page.php L16](../theme/scca-action/front-page.php#L16) · [Theme/functions.php L57](../theme/scca-action/functions.php#L57) · [Theme/public.php L15](../theme/scca-action/public.php#L15) | 1 |
| [L15](../plugins/scca-site-core/hybrid.php#L15) `function scca_placeholder()` | Read saved placeholder switch | [Theme/functions.php L70](../theme/scca-action/functions.php#L70) | 0 |
| [L18](../plugins/scca-site-core/hybrid.php#L18) `function scca_hybrid_controls($c)` | Render slots and text controls | [Core/admin.php L74](../plugins/scca-site-core/admin.php#L74) | 0 |
| [L32](../plugins/scca-site-core/hybrid.php#L32) `function scca_save_hybrid($new,$data)` | Normalize submitted slots, labels and placeholder switch | [Core/admin.php L49](../plugins/scca-site-core/admin.php#L49) | 0 |
| [L42](../plugins/scca-site-core/hybrid.php#L42) `function scca_link_fields()` | Describe ordinary post and page link fields | [Core/hybrid.php L49](../plugins/scca-site-core/hybrid.php#L49) | 0 |

## plugins/scca-site-core/import.php

| Definition | Responsibility | Other mentions by file | T |
| --- | --- | --- | ---: |
| [L4](../plugins/scca-site-core/import.php#L4) `function scca_import_panel()` | Render staging job and progress controls | [Core/desk.php L109](../plugins/scca-site-core/desk.php#L109) | 0 |
| [L35](../plugins/scca-site-core/import.php#L35) `function scca_import_image($key,$data)` | Restore or reuse a bundled media attachment | [Core/import.php L112](../plugins/scca-site-core/import.php#L112) | 0 |
| [L52](../plugins/scca-site-core/import.php#L52) `function scca_import_entry($key,$entry)` | Reuse an existing match or publish a starter record and seed slots | [Core/import.php L112](../plugins/scca-site-core/import.php#L112) | 0 |
| [L98](../plugins/scca-site-core/import.php#L98) `function scca_import_step($mode,$run,$cursor)` | Validate run and cursor, process one job step and save state | [Core/import.php L140](../plugins/scca-site-core/import.php#L140) | 0 |

## plugins/scca-site-core/organizing-admin.php

| Definition | Responsibility | Other mentions by file | T |
| --- | --- | --- | ---: |
| [L11](../plugins/scca-site-core/organizing-admin.php#L11) `function scca_structure_box($post)` | Render structured relationship controls and version | [Core/organizing-admin.php L7](../plugins/scca-site-core/organizing-admin.php#L7) | 1 |
| [L74](../plugins/scca-site-core/organizing-admin.php#L74) `function scca_structure_save($id,$post)` | Validate complete edit and guard stale writes | [Core/organizing-admin.php L93](../plugins/scca-site-core/organizing-admin.php#L93) | 3 |

## plugins/scca-site-core/organizing.php

| Definition | Responsibility | Other mentions by file | T |
| --- | --- | --- | ---: |
| [L5](../plugins/scca-site-core/organizing.php#L5) `function scca_jurisdictions()` | Return filtered directory of jurisdiction slugs | [Core/activity.php L18](../plugins/scca-site-core/activity.php#L18) · [Core/companion-admin.php L86](../plugins/scca-site-core/companion-admin.php#L86) · [Core/organizing.php L6](../plugins/scca-site-core/organizing.php#L6) · [Core/selection.php L28](../plugins/scca-site-core/selection.php#L28) · [Theme/activity.php L16](../theme/scca-action/activity.php#L16) | 2 |
| [L14](../plugins/scca-site-core/organizing.php#L14) `function scca_internal_types()` | Define private editorial types | [Core/companion-store.php L11](../plugins/scca-site-core/companion-store.php#L11) · [Core/organizing.php L69](../plugins/scca-site-core/organizing.php#L69) | 1 |
| [L26](../plugins/scca-site-core/organizing.php#L26) `function scca_structure()` | Define structured field kinds and target types | [Core/companion-store.php L277](../plugins/scca-site-core/companion-store.php#L277) · [Core/organizing-admin.php L5](../plugins/scca-site-core/organizing-admin.php#L5) · [Core/organizing.php L87](../plugins/scca-site-core/organizing.php#L87) | 1 |
| [L68](../plugins/scca-site-core/organizing.php#L68) `function scca_register_structure()` | Register internal types, taxonomy and structured post meta | [Core/organizing.php L98](../plugins/scca-site-core/organizing.php#L98) | 0 |
| [L100](../plugins/scca-site-core/organizing.php#L100) `function scca_structure_read($id)` | Read structured record with typed defaults | [Core/activity-admin.php L50](../plugins/scca-site-core/activity-admin.php#L50) · [Core/activity.php L107](../plugins/scca-site-core/activity.php#L107) · [Core/companion-admin.php L82](../plugins/scca-site-core/companion-admin.php#L82) · [Core/companion-store.php L31](../plugins/scca-site-core/companion-store.php#L31) · [Core/organizing-admin.php L13](../plugins/scca-site-core/organizing-admin.php#L13) | 11 |
| [L110](../plugins/scca-site-core/organizing.php#L110) `function scca_reference_ok($id,$types)` | Validate reference type, status and access | [Core/companion-store.php L78](../plugins/scca-site-core/companion-store.php#L78) · [Core/organizing.php L135](../plugins/scca-site-core/organizing.php#L135) | 0 |
| [L118](../plugins/scca-site-core/organizing.php#L118) `function scca_structure_validate($type,$input)` | Sanitize and check relationships, periods and dependencies | [Core/companion-store.php L150](../plugins/scca-site-core/companion-store.php#L150) · [Core/organizing-admin.php L80](../plugins/scca-site-core/organizing-admin.php#L80) | 5 |
| [L194](../plugins/scca-site-core/organizing.php#L194) `function scca_agenda_items($meeting,$tag='')` | Look up editable children, optionally by issue slug | No other mention | 3 |

## plugins/scca-site-core/scca-site-core.php

| Definition | Responsibility | Other mentions by file | T |
| --- | --- | --- | ---: |
| [L12](../plugins/scca-site-core/scca-site-core.php#L12) `function scca_types()` | Map public post types to labels | [Core/admin.php L57](../plugins/scca-site-core/admin.php#L57) · [Core/companion-store.php L11](../plugins/scca-site-core/companion-store.php#L11) · [Core/desk.php L112](../plugins/scca-site-core/desk.php#L112) · [Core/display.php L30](../plugins/scca-site-core/display.php#L30) · [Core/hybrid.php L24](../plugins/scca-site-core/hybrid.php#L24) · [Core/scca-site-core.php L22](../plugins/scca-site-core/scca-site-core.php#L22) · [Core/selection.php L210](../plugins/scca-site-core/selection.php#L210) · [Theme/footer-content.php L3](../theme/scca-action/footer-content.php#L3) · [Theme/functions.php L15](../theme/scca-action/functions.php#L15) · [Theme/index.php L31](../theme/scca-action/index.php#L31) · [Theme/public.php L197](../theme/scca-action/public.php#L197) | 1 |
| [L21](../plugins/scca-site-core/scca-site-core.php#L21) `function scca_register()` | Register public organizing types and archives | [Core/scca-site-core.php L30](../plugins/scca-site-core/scca-site-core.php#L30) | 0 |
| [L37](../plugins/scca-site-core/scca-site-core.php#L37) `function scca_info($id,$key)` | Read one string metadata suffix under _scca_ | [Core/activity-admin.php L78](../plugins/scca-site-core/activity-admin.php#L78) · [Core/activity.php L35](../plugins/scca-site-core/activity.php#L35) · [Core/companion-admin.php L83](../plugins/scca-site-core/companion-admin.php#L83) · [Core/companion-store.php L36](../plugins/scca-site-core/companion-store.php#L36) · [Core/desk-actions.php L24](../plugins/scca-site-core/desk-actions.php#L24) · [Core/desk.php L11](../plugins/scca-site-core/desk.php#L11) · [Core/display.php L4](../plugins/scca-site-core/display.php#L4) · [Core/hybrid.php L50](../plugins/scca-site-core/hybrid.php#L50) · [Core/organizing-admin.php L43](../plugins/scca-site-core/organizing-admin.php#L43) · [Core/organizing.php L165](../plugins/scca-site-core/organizing.php#L165) · [Core/scca-site-core.php L49](../plugins/scca-site-core/scca-site-core.php#L49) · [Core/selection.php L6](../plugins/scca-site-core/selection.php#L6) · [Theme/activity.php L57](../theme/scca-action/activity.php#L57) · [Theme/functions.php L37](../theme/scca-action/functions.php#L37) · [Theme/index.php L33](../theme/scca-action/index.php#L33) · [Theme/public.php L104](../theme/scca-action/public.php#L104) | 7 |
| [L40](../plugins/scca-site-core/scca-site-core.php#L40) `function scca_clock()` | Read Pacific-local WordPress time | [Core/activity-admin.php L14](../plugins/scca-site-core/activity-admin.php#L14) · [Core/activity.php L80](../plugins/scca-site-core/activity.php#L80) · [Core/admin.php L63](../plugins/scca-site-core/admin.php#L63) · [Core/companion-admin.php L122](../plugins/scca-site-core/companion-admin.php#L122) · [Core/desk-actions.php L75](../plugins/scca-site-core/desk-actions.php#L75) · [Core/desk.php L27](../plugins/scca-site-core/desk.php#L27) · [Core/display.php L82](../plugins/scca-site-core/display.php#L82) · [Core/scca-site-core.php L52](../plugins/scca-site-core/scca-site-core.php#L52) · [Theme/activity.php L59](../theme/scca-action/activity.php#L59) · [Theme/front-page.php L15](../theme/scca-action/front-page.php#L15) · [Theme/public.php L105](../theme/scca-action/public.php#L105) | 8 |
| [L43](../plugins/scca-site-core/scca-site-core.php#L43) `function scca_valid_date($str)` | Check exact calendar date round trip | [Core/activity.php L41](../plugins/scca-site-core/activity.php#L41) · [Core/admin.php L39](../plugins/scca-site-core/admin.php#L39) · [Core/companion.php L65](../plugins/scca-site-core/companion.php#L65) · [Core/desk-actions.php L66](../plugins/scca-site-core/desk-actions.php#L66) · [Core/desk.php L12](../plugins/scca-site-core/desk.php#L12) · [Core/display.php L5](../plugins/scca-site-core/display.php#L5) · [Core/organizing.php L149](../plugins/scca-site-core/organizing.php#L149) · [Core/scca-site-core.php L54](../plugins/scca-site-core/scca-site-core.php#L54) · [Core/selection.php L95](../plugins/scca-site-core/selection.php#L95) | 0 |
| [L47](../plugins/scca-site-core/scca-site-core.php#L47) `function scca_open($id)` | Decide public type eligibility including dates and action dependency | [Core/activity.php L41](../plugins/scca-site-core/activity.php#L41) · [Core/desk-actions.php L63](../plugins/scca-site-core/desk-actions.php#L63) · [Core/desk.php L28](../plugins/scca-site-core/desk.php#L28) · [Core/display.php L19](../plugins/scca-site-core/display.php#L19) · [Core/hybrid.php L12](../plugins/scca-site-core/hybrid.php#L12) · [Core/scca-site-core.php L59](../plugins/scca-site-core/scca-site-core.php#L59) · [Core/selection.php L41](../plugins/scca-site-core/selection.php#L41) · [Theme/functions.php L43](../theme/scca-action/functions.php#L43) · [Theme/index.php L32](../theme/scca-action/index.php#L32) | 8 |
| [L68](../plugins/scca-site-core/scca-site-core.php#L68) `function scca_records($type,$limit=0)` | Fetch and order eligible records of one public type | [Core/selection.php L166](../plugins/scca-site-core/selection.php#L166) · [Theme/front-page.php L18](../theme/scca-action/front-page.php#L18) · [Theme/functions.php L78](../theme/scca-action/functions.php#L78) · [Theme/public.php L87](../theme/scca-action/public.php#L87) | 2 |
| *(removed)* `scca_week()` | Retired dead helper (`A12`); replaced by `scca_scope()['watched']` | Removed on `reconcile/canonical-baseline` | 0 |
| [L81](../plugins/scca-site-core/scca-site-core.php#L81) `function scca_fields($type)` | Describe type-specific organizing edit fields | [Core/scca-site-core.php L116](../plugins/scca-site-core/scca-site-core.php#L116) | 0 |
| [L101](../plugins/scca-site-core/scca-site-core.php#L101) `function scca_link($v)` | Validate and sanitize HTTPS destination syntax | [Core/admin.php L43](../plugins/scca-site-core/admin.php#L43) · [Core/companion.php L47](../plugins/scca-site-core/companion.php#L47) · [Core/display.php L18](../plugins/scca-site-core/display.php#L18) · [Core/hybrid.php L60](../plugins/scca-site-core/hybrid.php#L60) · [Core/organizing.php L152](../plugins/scca-site-core/organizing.php#L152) · [Core/scca-site-core.php L57](../plugins/scca-site-core/scca-site-core.php#L57) · [Core/selection.php L110](../plugins/scca-site-core/selection.php#L110) · [Theme/activity.php L85](../theme/scca-action/activity.php#L85) · [Theme/public.php L247](../theme/scca-action/public.php#L247) | 0 |
| [L104](../plugins/scca-site-core/scca-site-core.php#L104) `function scca_picker($name,$value,$types)` | Print published relationship choices | [Core/admin.php L69](../plugins/scca-site-core/admin.php#L69) · [Core/hybrid.php L24](../plugins/scca-site-core/hybrid.php#L24) · [Core/scca-site-core.php L120](../plugins/scca-site-core/scca-site-core.php#L120) | 0 |

## plugins/scca-site-core/publication.php

| Definition | Responsibility | Other mentions by file | T |
| --- | --- | --- | ---: |
| [L10](../plugins/scca-site-core/publication.php#L10) `function scca_fixture_ids($reset=false)` | Cache post IDs carrying `_scca_sample` or `scca-demo:*` provenance | [Core/publication.php L25](../plugins/scca-site-core/publication.php#L25) · [Core/publication.php L40](../plugins/scca-site-core/publication.php#L40) · [Core/selection.php L6](../plugins/scca-site-core/selection.php#L6) | 2 |
| [L31](../plugins/scca-site-core/publication.php#L31) `function scca_fixture_editor_query()` | Exempt privileged admin/REST-edit queries from fixture suppression | [Core/publication.php L39](../plugins/scca-site-core/publication.php#L39) | 0 |
| [L82](../plugins/scca-site-core/publication.php#L82) `function scca_closed_projection($post)` | Identify closed or synthetic organizing CPTs for plain-text projection | [Core/display.php L64](../plugins/scca-site-core/display.php#L64) · [Core/publication.php L92](../plugins/scca-site-core/publication.php#L92) · [Core/selection.php L145](../plugins/scca-site-core/selection.php#L145) | 1 |
| [L87](../plugins/scca-site-core/publication.php#L87) `function scca_closed_text($body)` | Strip HTML/shortcodes and replace URLs with `[closed link]` | [Core/publication.php L93](../plugins/scca-site-core/publication.php#L93) · [Core/publication.php L97](../plugins/scca-site-core/publication.php#L97) | 1 |

## plugins/scca-site-core/selection.php

| Definition | Responsibility | Other mentions by file | T |
| --- | --- | --- | ---: |
| [L5](../plugins/scca-site-core/selection.php#L5) `function scca_test_only($id)` | Identify sample or demo records outside accepted hosts | [Core/activity.php L35](../plugins/scca-site-core/activity.php#L35) · [Core/scca-site-core.php L50](../plugins/scca-site-core/scca-site-core.php#L50) · [Theme/index.php L25](../theme/scca-action/index.php#L25) · [Theme/public.php L104](../theme/scca-action/public.php#L104) | 0 |
| [L10](../plugins/scca-site-core/selection.php#L10) `function scca_selection_input()` | Detect malformed or repeated scope parameters | [Core/display.php L13](../plugins/scca-site-core/display.php#L13) · [Core/selection.php L93](../plugins/scca-site-core/selection.php#L93) · [Theme/activity.php L13](../theme/scca-action/activity.php#L13) | 1 |
| [L22](../plugins/scca-site-core/selection.php#L22) `function scca_scope($input)` | Extend activity selection with groups, marked order and partners | [Core/desk.php L151](../plugins/scca-site-core/desk.php#L151) · [Core/display.php L13](../plugins/scca-site-core/display.php#L13) · [Core/selection.php L93](../plugins/scca-site-core/selection.php#L93) · [Theme/activity.php L13](../theme/scca-action/activity.php#L13) · [Theme/front-page.php L36](../theme/scca-action/front-page.php#L36) · [Theme/functions.php L13](../theme/scca-action/functions.php#L13) · [Theme/header.php L5](../theme/scca-action/header.php#L5) | 6 |
| [L68](../plugins/scca-site-core/selection.php#L68) `function scca_return_args($s)` | Keep nonempty place and topic | [Core/selection.php L73](../plugins/scca-site-core/selection.php#L73) · [Theme/activity.php L143](../theme/scca-action/activity.php#L143) | 0 |
| [L72](../plugins/scca-site-core/selection.php#L72) `function scca_public_link($id,$s,$item=0)` | Add selection and optional agenda anchor to parent URL | [Core/display.php L23](../plugins/scca-site-core/display.php#L23) · [Core/selection.php L133](../plugins/scca-site-core/selection.php#L133) · [Theme/activity.php L65](../theme/scca-action/activity.php#L65) · [Theme/public.php L94](../theme/scca-action/public.php#L94) | 0 |
| [L78](../plugins/scca-site-core/selection.php#L78) `function scca_item_alert($row,$s,$used=[])` | Choose an explicitly linked, matching open alert | [Core/selection.php L131](../plugins/scca-site-core/selection.php#L131) · [Theme/activity.php L82](../theme/scca-action/activity.php#L82) · [Theme/public.php L249](../theme/scca-action/public.php#L249) | 0 |
| [L91](../plugins/scca-site-core/selection.php#L91) `function scca_meeting_page($id,$body)` | Render meeting status, approved children, source and next step | [Core/display.php L33](../plugins/scca-site-core/display.php#L33) | 1 |
| [L151](../plugins/scca-site-core/selection.php#L151) `function scca_preview_scope()` | Render editor diagnostics and visitor links | [Core/desk.php L107](../plugins/scca-site-core/desk.php#L107) | 0 |

## theme/scca-action/activity.php

| Definition | Responsibility | Other mentions by file | T |
| --- | --- | --- | ---: |
| [L4](../theme/scca-action/activity.php#L4) `function sca_topic_label($slug,$label)` | Correct display capitalization of selected topic slugs | [Theme/activity.php L15](../theme/scca-action/activity.php#L15) | 0 |
| [L7](../theme/scca-action/activity.php#L7) `function sca_hub_request()` | Detect front-page hub route | [Theme/activity.php L21](../theme/scca-action/activity.php#L21) · [Theme/front-page.php L4](../theme/scca-action/front-page.php#L4) | 0 |
| [L10](../theme/scca-action/activity.php#L10) `function sca_hub_selection()` | Cache selection and apply theme labels | [Theme/activity.php L22](../theme/scca-action/activity.php#L22) · [Theme/front-page.php L37](../theme/scca-action/front-page.php#L37) | 0 |
| [L33](../theme/scca-action/activity.php#L33) `function sca_hub_page()` | Bound requested activity slice | [Theme/activity.php L30](../theme/scca-action/activity.php#L30) | 0 |
| [L36](../theme/scca-action/activity.php#L36) `function sca_hub_picker($s,$full=false)` | Render GET controls and reset | [Theme/activity.php L135](../theme/scca-action/activity.php#L135) · [Theme/public.php L140](../theme/scca-action/public.php#L140) | 0 |
| [L51](../theme/scca-action/activity.php#L51) `function sca_hub_badge($r)` | Format result kind, number and date | [Theme/activity.php L69](../theme/scca-action/activity.php#L69) · [Theme/public.php L116](../theme/scca-action/public.php#L116) | 0 |
| [L62](../theme/scca-action/activity.php#L62) `function sca_hub_row($r,$brief=false)` | Print an activity row or compact excerpt | [Theme/activity.php L124](../theme/scca-action/activity.php#L124) | 1 |
| [L97](../theme/scca-action/activity.php#L97) `function sca_hub_empty($s)` | Render scoped recovery and wider links | [Theme/activity.php L125](../theme/scca-action/activity.php#L125) · [Theme/public.php L133](../theme/scca-action/public.php#L133) | 0 |
| [L105](../theme/scca-action/activity.php#L105) `function sca_hub_result($s)` | Render compact panel response | [Theme/activity.php L136](../theme/scca-action/activity.php#L136) | 2 |
| *(removed)* `sca_hub_home()` | Retired dead legacy wrapper (`A14`); `front-page.php` probes `sca_hub_request` | Removed on `reconcile/canonical-baseline` | 0 |
| [L139](../theme/scca-action/activity.php#L139) `function sca_hub_full()` | Print full scoped hub, paging and exploration links | [Theme/front-page.php L6](../theme/scca-action/front-page.php#L6) | 0 |

## theme/scca-action/functions.php

| Definition | Responsibility | Other mentions by file | T |
| --- | --- | --- | ---: |
| [L12](../theme/scca-action/functions.php#L12) `function sca_nav()` | Choose task navigation or fallback | [Theme/header.php L8](../theme/scca-action/header.php#L8) | 0 |
| [L21](../theme/scca-action/functions.php#L21) `function sca_support($name)` | Show donate or renewal links | [Theme/footer-content.php L11](../theme/scca-action/footer-content.php#L11) · [Theme/header.php L10](../theme/scca-action/header.php#L10) · [Theme/public.php L29](../theme/scca-action/public.php#L29) | 0 |
| [L26](../theme/scca-action/functions.php#L26) `function sca_summary($r)` | Produce plain excerpt from post | [Theme/functions.php L40](../theme/scca-action/functions.php#L40) · [Theme/public.php L122](../theme/scca-action/public.php#L122) | 0 |
| [L29](../theme/scca-action/functions.php#L29) `function sca_title($r)` | Escape title and remove demo prefix for rows | [Theme/functions.php L38](../theme/scca-action/functions.php#L38) | 0 |
| [L33](../theme/scca-action/functions.php#L33) `function sca_row($r)` | Render archive or fallback entry | [Theme/front-page.php L40](../theme/scca-action/front-page.php#L40) · [Theme/index.php L35](../theme/scca-action/index.php#L35) | 0 |
| [L49](../theme/scca-action/functions.php#L49) `function sca_label($key)` | Get configured text or default | [Theme/footer-content.php L2](../theme/scca-action/footer-content.php#L2) · [Theme/functions.php L83](../theme/scca-action/functions.php#L83) · [Theme/public.php L179](../theme/scca-action/public.php#L179) | 0 |
| [L53](../theme/scca-action/functions.php#L53) `function sca_directory()` | Render selected footer links with local fallbacks | [Theme/footer-content.php L2](../theme/scca-action/footer-content.php#L2) | 0 |
| [L62](../theme/scca-action/functions.php#L62) `function sca_preview_content()` | Determine host or environment preview mode | [Theme/front-page.php L28](../theme/scca-action/front-page.php#L28) · [Theme/functions.php L73](../theme/scca-action/functions.php#L73) · [Theme/index.php L3](../theme/scca-action/index.php#L3) · [Theme/public.php L80](../theme/scca-action/public.php#L80) | 1 |
| [L72](../theme/scca-action/functions.php#L72) `function sca_lorem()` | Print labeled placeholder in preview | [Theme/functions.php L86](../theme/scca-action/functions.php#L86) · [Theme/public.php L134](../theme/scca-action/public.php#L134) | 0 |
| [L75](../theme/scca-action/functions.php#L75) `function sca_slot($key,$fallback='')` | Resolve eligible configured content or optional fallback | [Theme/front-page.php L24](../theme/scca-action/front-page.php#L24) · [Theme/functions.php L109](../theme/scca-action/functions.php#L109) | 1 |
| *(removed)* `sca_cta()` / `sca_copy()` | Retired dead helpers (`A13`) | Removed on `reconcile/canonical-baseline` | 0 |
| [L108](../theme/scca-action/functions.php#L108) `function sca_recovery_links()` | Offer home and news recovery | [Theme/404.php L10](../theme/scca-action/404.php#L10) · [Theme/index.php L21](../theme/scca-action/index.php#L21) | 0 |
| [L119](../theme/scca-action/functions.php#L119) `function sca_render_footer_once()` | Avoid duplicate builder footer output | [Theme/footer.php L1](../theme/scca-action/footer.php#L1) · [Theme/functions.php L125](../theme/scca-action/functions.php#L125) | 0 |
| [L138](../theme/scca-action/functions.php#L138) `function sca_local_page_url($path)` | Resolve published unprotected non-fixture page by path | [Theme/activity.php L103](../theme/scca-action/activity.php#L103) · [Theme/footer-content.php L7](../theme/scca-action/footer-content.php#L7) · [Theme/functions.php L23](../theme/scca-action/functions.php#L23) · [Theme/index.php L20](../theme/scca-action/index.php#L20) · [Theme/public.php L24](../theme/scca-action/public.php#L24) | 0 |
| [L143](../theme/scca-action/functions.php#L143) `function sca_has_photo($id)` | Verify featured image attachment exists on disk before emitting `<img>` | [Theme/index.php L29](../theme/scca-action/index.php#L29) · [Theme/public.php L95](../theme/scca-action/public.php#L95) · [Theme/public.php L210](../theme/scca-action/public.php#L210) | 0 |
| *(removed)* `sca_week_context()` | Retired dead helper (`A13`) | Removed on `reconcile/canonical-baseline` | 0 |

## theme/scca-action/public.php

| Definition | Responsibility | Other mentions by file | T |
| --- | --- | --- | ---: |
| [L4](../theme/scca-action/public.php#L4) `function sca_link_to($url,$label,$class='')` | Print safe link when destination exists | [Theme/footer-content.php L4](../theme/scca-action/footer-content.php#L4) · [Theme/public.php L28](../theme/scca-action/public.php#L28) | 0 |
| [L9](../theme/scca-action/public.php#L9) `function sca_routes()` | Read assigned menu into request-local route map | [Theme/public.php L23](../theme/scca-action/public.php#L23) | 0 |
| [L22](../theme/scca-action/public.php#L22) `function sca_route($label,$slug='')` | Resolve exact label then local slug | [Theme/footer-content.php L4](../theme/scca-action/footer-content.php#L4) · [Theme/public.php L28](../theme/scca-action/public.php#L28) | 0 |
| [L26](../theme/scca-action/public.php#L26) `function sca_utilities()` | Print utility links and renewal | [Theme/header.php L5](../theme/scca-action/header.php#L5) | 0 |
| [L31](../theme/scca-action/public.php#L31) `function sca_task_nav()` | Group task navigation and additional menu links | [Theme/functions.php L13](../theme/scca-action/functions.php#L13) | 0 |
| [L74](../theme/scca-action/public.php#L74) `function sca_public_home($s,$lead,$news,$action,$org,$history,$archive)` | Compose scoped or regional landing page and lower sections | [Theme/front-page.php L37](../theme/scca-action/front-page.php#L37) | 2 |
| [L219](../theme/scca-action/public.php#L219) `function sca_decision_list($s,$preview,$priority)` | Render four marked sittings and broader schedule links | [Theme/public.php L161](../theme/scca-action/public.php#L161) | 0 |

## Hooks and event boundaries

Literal registrations in application and staging tools. Conditional and nested registrations may run only on one screen. Follow the source links for guards, priorities and callback parameters.

| Registration site | Mechanism | Hook or entry |
| --- | --- | --- |
| [Core/activity-admin.php L4](../plugins/scca-site-core/activity-admin.php#L4) | add_action | `admin_menu` |
| [Core/activity-admin.php L5](../plugins/scca-site-core/activity-admin.php#L5) | add_submenu_page | Admin menu registration |
| [Core/activity-admin.php L9](../plugins/scca-site-core/activity-admin.php#L9) | add_action | `admin_post_scca_review_hubs` |
| [Core/activity-admin.php L74](../plugins/scca-site-core/activity-admin.php#L74) | add_action | `add_meta_boxes_scca_item` |
| [Core/activity-admin.php L76](../plugins/scca-site-core/activity-admin.php#L76) | add_meta_box | `scca-credit` |
| [Core/activity-admin.php L81](../plugins/scca-site-core/activity-admin.php#L81) | add_action | `save_post_scca_item` |
| [Core/activity.php L5](../plugins/scca-site-core/activity.php#L5) | add_action | `init` |
| [Core/activity.php L16](../plugins/scca-site-core/activity.php#L16) | add_action | `admin_init` |
| [Core/activity.php L185](../plugins/scca-site-core/activity.php#L185) | add_filter | `rest_pre_dispatch` |
| [Core/admin.php L3](../plugins/scca-site-core/admin.php#L3) | add_action | `admin_menu` |
| [Core/admin.php L4](../plugins/scca-site-core/admin.php#L4) | add_menu_page | Admin menu registration |
| [Core/admin.php L5](../plugins/scca-site-core/admin.php#L5) | add_submenu_page | Admin menu registration |
| [Core/admin.php L23](../plugins/scca-site-core/admin.php#L23) | add_action | `admin_post_scca_settings` |
| [Core/companion-admin.php L3](../plugins/scca-site-core/companion-admin.php#L3) | add_action | `admin_menu` |
| [Core/companion-admin.php L4](../plugins/scca-site-core/companion-admin.php#L4) | add_submenu_page | Admin menu registration |
| [Core/companion-admin.php L20](../plugins/scca-site-core/companion-admin.php#L20) | add_action | `admin_post_scca_weekly` |
| [Core/companion-admin.php L234](../plugins/scca-site-core/companion-admin.php#L234) | add_action | `add_meta_boxes` |
| [Core/companion-admin.php L237](../plugins/scca-site-core/companion-admin.php#L237) | add_meta_box | `scca-weekly-source` |
| [Core/companion-store.php L4](../plugins/scca-site-core/companion-store.php#L4) | add_action | `init` |
| [Core/desk-actions.php L145](../plugins/scca-site-core/desk-actions.php#L145) | add_action | `admin_post_scca_desk` |
| [Core/desk.php L226](../plugins/scca-site-core/desk.php#L226) | add_action | `admin_enqueue_scripts` |
| [Core/desk.php L232](../plugins/scca-site-core/desk.php#L232) | add_action | `manage_posts_extra_tablenav` |
| [Core/desk.php L236](../plugins/scca-site-core/desk.php#L236) | add_filter | `manage_scca_meeting_posts_columns` |
| [Core/desk.php L240](../plugins/scca-site-core/desk.php#L240) | add_action | `manage_scca_meeting_posts_custom_column` |
| [Core/desk.php L253](../plugins/scca-site-core/desk.php#L253) | add_filter | `bulk_actions-edit-scca_meeting` |
| [Core/desk.php L257](../plugins/scca-site-core/desk.php#L257) | add_filter | `handle_bulk_actions-edit-scca_meeting` |
| [Core/display.php L26](../plugins/scca-site-core/display.php#L26) | add_filter | `the_title` |
| [Core/display.php L29](../plugins/scca-site-core/display.php#L29) | add_filter | `the_content` |
| [Core/display.php L78](../plugins/scca-site-core/display.php#L78) | add_action | `pre_get_posts` |
| [Core/hybrid.php L38](../plugins/scca-site-core/hybrid.php#L38) | add_action | `init` |
| [Core/hybrid.php L45](../plugins/scca-site-core/hybrid.php#L45) | add_action | `add_meta_boxes` |
| [Core/hybrid.php L47](../plugins/scca-site-core/hybrid.php#L47) | add_meta_box | `scca-links` |
| [Core/hybrid.php L54](../plugins/scca-site-core/hybrid.php#L54) | add_action | `save_post` |
| [Core/import.php L132](../plugins/scca-site-core/import.php#L132) | add_action | `wp_ajax_scca_import` |
| [Core/organizing-admin.php L4](../plugins/scca-site-core/organizing-admin.php#L4) | add_action | `add_meta_boxes` |
| [Core/organizing-admin.php L6](../plugins/scca-site-core/organizing-admin.php#L6) | add_meta_box | `scca_structure` |
| [Core/organizing-admin.php L93](../plugins/scca-site-core/organizing-admin.php#L93) | add_action | `save_post` |
| [Core/organizing-admin.php L94](../plugins/scca-site-core/organizing-admin.php#L94) | add_action | `admin_notices` |
| [Core/organizing.php L6](../plugins/scca-site-core/organizing.php#L6) | apply_filters | `scca_jurisdictions` |
| [Core/organizing.php L98](../plugins/scca-site-core/organizing.php#L98) | add_action | `init` |
| [Core/scca-site-core.php L30](../plugins/scca-site-core/scca-site-core.php#L30) | add_action | `init` |
| [Core/scca-site-core.php L31](../plugins/scca-site-core/scca-site-core.php#L31) | register_activation_hook | `__FILE__` |
| [Core/scca-site-core.php L32](../plugins/scca-site-core/scca-site-core.php#L32) | register_deactivation_hook | `__FILE__` |
| [Core/scca-site-core.php L112](../plugins/scca-site-core/scca-site-core.php#L112) | add_action | `add_meta_boxes` |
| [Core/scca-site-core.php L114](../plugins/scca-site-core/scca-site-core.php#L114) | add_meta_box | `scca-details` |
| [Core/scca-site-core.php L127](../plugins/scca-site-core/scca-site-core.php#L127) | add_action | `save_post` |
| [Core/selection.php L209](../plugins/scca-site-core/selection.php#L209) | add_action | `template_redirect` |
| [Theme/activity.php L20](../theme/scca-action/activity.php#L20) | add_filter | `pre_get_document_title` |
| [Theme/activity.php L25](../theme/scca-action/activity.php#L25) | add_action | `wp` |
| [Theme/activity.php L28](../theme/scca-action/activity.php#L28) | add_action | `wp_head` |
| [Theme/activity.php L179](../theme/scca-action/activity.php#L179) | add_action | `template_redirect` |
| [Theme/activity.php L187](../theme/scca-action/activity.php#L187) | add_filter | `the_content` |
| [Theme/functions.php L3](../theme/scca-action/functions.php#L3) | add_action | `after_setup_theme` |
| [Theme/functions.php L7](../theme/scca-action/functions.php#L7) | add_action | `wp_enqueue_scripts` |
| [Theme/functions.php L89](../theme/scca-action/functions.php#L89) | add_filter | `the_content` |
| [Theme/functions.php L96](../theme/scca-action/functions.php#L96) | add_filter | `the_content` |
| [Theme/functions.php L125](../theme/scca-action/functions.php#L125) | add_action | `wp_footer` |
| [Theme/functions.php L128](../theme/scca-action/functions.php#L128) | add_action | `wp` |
| [Theme/functions.php L156](../theme/scca-action/functions.php#L156) | add_action | `wp_enqueue_scripts` |
| [Theme/functions.php L163](../theme/scca-action/functions.php#L163) | add_action | `wp_enqueue_scripts` |
| [Theme/index.php L6](../theme/scca-action/index.php#L6) | do_action | `__before_main_wrapper` |
| [Theme/public.php L261](../theme/scca-action/public.php#L261) | add_filter | `pre_do_shortcode_tag` |
| [tools/scca-staging-trace/scca-staging-trace.php L10](../tools/scca-staging-trace/scca-staging-trace.php#L10) | add_action | `admin_bar_menu` |
| [tools/scca-staging-trace/scca-staging-trace.php L19](../tools/scca-staging-trace/scca-staging-trace.php#L19) | add_action | `template_redirect` |
| [tools/scca-staging-trace/scca-staging-trace.php L34](../tools/scca-staging-trace/scca-staging-trace.php#L34) | add_filter | `template_include` |
| [tools/scca-staging-trace/scca-staging-trace.php L38](../tools/scca-staging-trace/scca-staging-trace.php#L38) | add_action | `wp_footer` |
| [tools/visitor-preview.php L4](../tools/visitor-preview.php#L4) | add_action | `admin_menu` |
| [tools/visitor-preview.php L5](../tools/visitor-preview.php#L5) | add_management_page | `SCCA` |

## JavaScript and Python

| Entry | Named routines and event behavior |
| --- | --- |
| [Core/desk.js](../plugins/scca-site-core/desk.js) | `sync` updates selected count and button state on bulk changes. Window load groups matching notices. |
| [Core/import.js](../plugins/scca-site-core/import.js) | `el` resolves controls, `show` renders job state, async `work` loops authenticated steps. Start, resume, pause after current item, abort on request timeout. |
| [Theme/menu.js](../theme/scca-action/menu.js) | `close`, `collapse`, `outside` control disclosures, focus and Escape. Click, focus, resize and search toggle handlers coordinate panels. Input filters loaded news. `unavailable` handles broken images and logo fallback. |
| [Theme/activity.js](../theme/scca-action/activity.js) | The pageshow callback resets controls to server-rendered values after history navigation. |
| [Recovery](../tools/reconcile.py) | `preview` suggests origin-to-destination URL. `inventory` checks recovery rows and duplicate IDs. CLI outputs a report only. |
| [Clean builder](../tools/package.py) | Top-level package builder. Checks PHP syntax and rejects preview files and existing destinations. |
| [Staging builder](../tools/staging-theme.py) | Adds host marker, four study images and visitor preview. Never use for production. |

## Tests and helpers

Names in check-home intentionally shadow runtime functions. Do not load this standalone harness as a WordPress extension.

| Test | Named helpers or top-level test |
| --- | --- |
| [tests/check-activity.php](../tests/check-activity.php) | `hub_assert`, `hub_fixture`, `hub_selection` |
| [tests/check-companion.php](../tests/check-companion.php) | `mtw_test`, `mtw_reject`, `mtw_import_test` |
| [tests/check-connected-browser.py](../tests/check-connected-browser.py) | Top-level assertions |
| [tests/check-connected.php](../tests/check-connected.php) | `scope_check`, `scope_post`, `scope_tags` |
| [tests/check-desk.php](../tests/check-desk.php) | `desk_expect`, `desk_save` |
| [tests/check-home.php](../tests/check-home.php) | `wp_list_pluck`, `scca_slots`, `get_header`, `get_page_by_path`, `scca_config`, `scca_clock`, `scca_eligible`, `get_post`, `scca_records`, `get_option`, `get_posts`, `sca_slot`, `sca_preview_content`, `current_user_can` |
| [tests/check-organizing.php](../tests/check-organizing.php) | `verify_structure`, `fixture_record`, `fixture_form`, `fixture_write` |
| [tests/check-recovery.py](../tests/check-recovery.py) | Top-level assertions |
| [tests/check-release.py](../tests/check-release.py) | Top-level assertions |
| [tests/check-staging.py](../tests/check-staging.py) | Top-level assertions |

## Anonymous and local routines

Source locations for unnamed PHP functions, assigned closures and JS function or arrow expressions. One line can contain multiple expressions.

| File | Callback or expression lines |
| --- | --- |
| [Core/activity-admin.php](../plugins/scca-site-core/activity-admin.php) | [L4](../plugins/scca-site-core/activity-admin.php#L4), [L9](../plugins/scca-site-core/activity-admin.php#L9), [L74](../plugins/scca-site-core/activity-admin.php#L74), [L76](../plugins/scca-site-core/activity-admin.php#L76), [L81](../plugins/scca-site-core/activity-admin.php#L81) |
| [Core/activity.php](../plugins/scca-site-core/activity.php) | [L5](../plugins/scca-site-core/activity.php#L5), [L16](../plugins/scca-site-core/activity.php#L16), [L160](../plugins/scca-site-core/activity.php#L160), [L162](../plugins/scca-site-core/activity.php#L162), [L168](../plugins/scca-site-core/activity.php#L168), [L185](../plugins/scca-site-core/activity.php#L185) |
| [Core/admin.php](../plugins/scca-site-core/admin.php) | [L3](../plugins/scca-site-core/admin.php#L3), [L23](../plugins/scca-site-core/admin.php#L23) |
| [Core/companion-admin.php](../plugins/scca-site-core/companion-admin.php) | [L3](../plugins/scca-site-core/companion-admin.php#L3), [L20](../plugins/scca-site-core/companion-admin.php#L20), [L234](../plugins/scca-site-core/companion-admin.php#L234), [L237](../plugins/scca-site-core/companion-admin.php#L237) |
| [Core/companion-store.php](../plugins/scca-site-core/companion-store.php) | [L4](../plugins/scca-site-core/companion-store.php#L4), [L174](../plugins/scca-site-core/companion-store.php#L174), [L263](../plugins/scca-site-core/companion-store.php#L263) |
| [Core/companion.php](../plugins/scca-site-core/companion.php) | [L119](../plugins/scca-site-core/companion.php#L119), [L127](../plugins/scca-site-core/companion.php#L127) |
| [Core/desk-actions.php](../plugins/scca-site-core/desk-actions.php) | [L51](../plugins/scca-site-core/desk-actions.php#L51), [L120](../plugins/scca-site-core/desk-actions.php#L120), [L145](../plugins/scca-site-core/desk-actions.php#L145) |
| [Core/desk.js](../plugins/scca-site-core/desk.js) | [L1](../plugins/scca-site-core/desk.js#L1), [L7](../plugins/scca-site-core/desk.js#L7), [L8](../plugins/scca-site-core/desk.js#L8), [L14](../plugins/scca-site-core/desk.js#L14), [L15](../plugins/scca-site-core/desk.js#L15), [L20](../plugins/scca-site-core/desk.js#L20), [L21](../plugins/scca-site-core/desk.js#L21), [L31](../plugins/scca-site-core/desk.js#L31) |
| [Core/desk.php](../plugins/scca-site-core/desk.php) | [L146](../plugins/scca-site-core/desk.php#L146), [L156](../plugins/scca-site-core/desk.php#L156), [L226](../plugins/scca-site-core/desk.php#L226), [L232](../plugins/scca-site-core/desk.php#L232), [L236](../plugins/scca-site-core/desk.php#L236), [L240](../plugins/scca-site-core/desk.php#L240), [L253](../plugins/scca-site-core/desk.php#L253), [L257](../plugins/scca-site-core/desk.php#L257) |
| [Core/display.php](../plugins/scca-site-core/display.php) | [L26](../plugins/scca-site-core/display.php#L26), [L29](../plugins/scca-site-core/display.php#L29), [L78](../plugins/scca-site-core/display.php#L78) |
| [Core/hybrid.php](../plugins/scca-site-core/hybrid.php) | [L38](../plugins/scca-site-core/hybrid.php#L38), [L45](../plugins/scca-site-core/hybrid.php#L45), [L47](../plugins/scca-site-core/hybrid.php#L47), [L54](../plugins/scca-site-core/hybrid.php#L54) |
| [Core/import.js](../plugins/scca-site-core/import.js) | [L1](../plugins/scca-site-core/import.js#L1), [L2](../plugins/scca-site-core/import.js#L2), [L4](../plugins/scca-site-core/import.js#L4), [L7](../plugins/scca-site-core/import.js#L7), [L21](../plugins/scca-site-core/import.js#L21), [L31](../plugins/scca-site-core/import.js#L31), [L34](../plugins/scca-site-core/import.js#L34), [L49](../plugins/scca-site-core/import.js#L49), [L50](../plugins/scca-site-core/import.js#L50), [L51](../plugins/scca-site-core/import.js#L51) |
| [Core/import.php](../plugins/scca-site-core/import.php) | [L7](../plugins/scca-site-core/import.php#L7), [L132](../plugins/scca-site-core/import.php#L132) |
| [Core/organizing-admin.php](../plugins/scca-site-core/organizing-admin.php) | [L4](../plugins/scca-site-core/organizing-admin.php#L4), [L94](../plugins/scca-site-core/organizing-admin.php#L94) |
| [Core/organizing.php](../plugins/scca-site-core/organizing.php) | [L93](../plugins/scca-site-core/organizing.php#L93), [L202](../plugins/scca-site-core/organizing.php#L202) |
| [Core/scca-site-core.php](../plugins/scca-site-core/scca-site-core.php) | [L31](../plugins/scca-site-core/scca-site-core.php#L31), [L32](../plugins/scca-site-core/scca-site-core.php#L32), [L69](../plugins/scca-site-core/scca-site-core.php#L69), [L70](../plugins/scca-site-core/scca-site-core.php#L70), [L79](../plugins/scca-site-core/scca-site-core.php#L79), [L112](../plugins/scca-site-core/scca-site-core.php#L112), [L114](../plugins/scca-site-core/scca-site-core.php#L114), [L127](../plugins/scca-site-core/scca-site-core.php#L127) |
| [Core/selection.php](../plugins/scca-site-core/selection.php) | [L57](../plugins/scca-site-core/selection.php#L57), [L62](../plugins/scca-site-core/selection.php#L62), [L117](../plugins/scca-site-core/selection.php#L117), [L209](../plugins/scca-site-core/selection.php#L209) |
| [Theme/activity.js](../theme/scca-action/activity.js) | [L2](../theme/scca-action/activity.js#L2) |
| [Theme/activity.php](../theme/scca-action/activity.php) | [L20](../theme/scca-action/activity.php#L20), [L25](../theme/scca-action/activity.php#L25), [L28](../theme/scca-action/activity.php#L28), [L179](../theme/scca-action/activity.php#L179), [L187](../theme/scca-action/activity.php#L187) |
| [Theme/front-page.php](../theme/scca-action/front-page.php) | [L20](../theme/scca-action/front-page.php#L20) |
| [Theme/functions.php](../theme/scca-action/functions.php) | [L3](../theme/scca-action/functions.php#L3), [L7](../theme/scca-action/functions.php#L7), [L89](../theme/scca-action/functions.php#L89), [L96](../theme/scca-action/functions.php#L96), [L128](../theme/scca-action/functions.php#L128), [L156](../theme/scca-action/functions.php#L156), [L163](../theme/scca-action/functions.php#L163) |
| [Theme/menu.js](../theme/scca-action/menu.js) | [L1](../theme/scca-action/menu.js#L1), [L7](../theme/scca-action/menu.js#L7), [L13](../theme/scca-action/menu.js#L13), [L14](../theme/scca-action/menu.js#L14), [L19](../theme/scca-action/menu.js#L19), [L33](../theme/scca-action/menu.js#L33), [L35](../theme/scca-action/menu.js#L35), [L47](../theme/scca-action/menu.js#L47), [L55](../theme/scca-action/menu.js#L55), [L58](../theme/scca-action/menu.js#L58), [L63](../theme/scca-action/menu.js#L63), [L71](../theme/scca-action/menu.js#L71), [L81](../theme/scca-action/menu.js#L81), [L84](../theme/scca-action/menu.js#L84), [L85](../theme/scca-action/menu.js#L85), [L91](../theme/scca-action/menu.js#L91), [L93](../theme/scca-action/menu.js#L93) |
| [Theme/public.php](../theme/scca-action/public.php) | [L204](../theme/scca-action/public.php#L204), [L261](../theme/scca-action/public.php#L261) |
| [tools/scca-staging-trace/scca-staging-trace.php](../tools/scca-staging-trace/scca-staging-trace.php) | [L10](../tools/scca-staging-trace/scca-staging-trace.php#L10), [L19](../tools/scca-staging-trace/scca-staging-trace.php#L19), [L34](../tools/scca-staging-trace/scca-staging-trace.php#L34), [L38](../tools/scca-staging-trace/scca-staging-trace.php#L38) |
| [tools/visitor-preview.php](../tools/visitor-preview.php) | [L4](../tools/visitor-preview.php#L4), [L5](../tools/visitor-preview.php#L5) |
| [tests/check-companion.php](../tests/check-companion.php) | [L40](../tests/check-companion.php#L40), [L44](../tests/check-companion.php#L44), [L45](../tests/check-companion.php#L45), [L46](../tests/check-companion.php#L46), [L48](../tests/check-companion.php#L48), [L52](../tests/check-companion.php#L52), [L53](../tests/check-companion.php#L53), [L69](../tests/check-companion.php#L69), [L70](../tests/check-companion.php#L70), [L92](../tests/check-companion.php#L92), [L95](../tests/check-companion.php#L95) |
| [tests/check-desk.php](../tests/check-desk.php) | [L45](../tests/check-desk.php#L45) |
