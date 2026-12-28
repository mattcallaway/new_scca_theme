# 44 | SCCA vocabulary, records and controls

**Rechecked on main f86c301 · December 28, 2026.** [Audit home](42-codebase-map.md) · [Functions](43-function-index.md) · [Wire contract](45-weekly-fields.md) · [Conflicts](46-audit-findings.md)

Use the first column as the preferred wording for new handoffs, issue descriptions, tests and staff help. Existing keys stay intact until a reviewed migration. “Future” reserves a concept without creating a working field.

## Canonical concepts

| Preferred term | Code or storage | Meaning and boundary |
| --- | --- | --- |
| Jurisdiction | `scca_jurisdictions()` | Geographic government area. For a visitor selection use “place”. Physical meeting venue is separate. |
| Governing body | `scca_body` | Internal authority directory entry. Two bodies can govern the same area. |
| Meeting | `scca_meeting` | One sitting, including its date and status. “Occurrence” and “sitting” describe its identity. |
| Agenda item | `scca_item` | One item at one meeting. In the identity plan “appearance” means this same unit. Distinct from the legacy one-line meeting field. |
| Matter | Future, document 40 | Specific proceeding across appearances. An issue tag or similar title does not establish identity. |
| Issue | `scca_issue` | Public background or ongoing work. “Campaign” is a navigation or editorial label, not another registered type. |
| Issue tag | `scca_issue_tag` | Assigned subject term. “Topic” is the public request parameter's meaning. A suggestion has no filtering power. |
| Action | `scca_action` | Public ask. “Alert” means an eligible action in discovery. “Take Action” is the label. A destination link alone is not an action record. |
| Event | `scca_event` | Attendance opportunity distinct from a government meeting. |
| Partner | `scca_partner` | Public organization. “Coalitions” is the collection label. Project credit requires its own review. |
| Weekly edition | `scca_edition` | Internal editorial selection for a week. Never use this as the identity of the meeting or its agenda. |
| Placement | `scca_placement` | Internal proposed promotion record. The current homepage reads settings and meeting marks independently. |
| Outcome | `scca_outcome` | Internal result tied to an item. Reviewed public decisions, individual motions and evidence revisions are future work. |
| Import batch | `scca_mtw_batch` | Private operational journal. Several attempts may concern the same edition. |
| Selection | `scca_activity_selection()` | Validated place and issue selection plus ranked result lanes. |
| Scope | `scca_scope()` | Selection enriched with meeting groups, partners and marked order. Input file `scope` separately means document kind. |
| Activity hub | `scca_hub=1` | Paged public result view. Activity hubs in admin is a second, older item approval surface. |
| Published | WordPress `publish` | Publication status of one record. It does not imply eligibility, approval or placement. |
| Active | `scca_open()` | Public type passes current date, status, protection, pause and dependency checks. Historical discovery is a separate test. |
| Approved item | `_scca_public_item` | Explicit permission to surface an otherwise eligible internal agenda summary. |
| Marked meeting | `_scca_watch` | A candidate for the first four chronological slots. Avoid calling this “scheduled” or “published”. |
| Featured priority | `scca_config.lead` | Regional editorial feature. Different from an import review request or the proposed 1–3 importance scale. |
| Homepage review flag | `_scca_mtw_priority` | String `review` written from the import checkbox. It does not rank, publish or mark a record. |
| Organizing priority | Future `triage.priority` | Proposed 1–3 importance rating in document 41. Never reinterpret the checkbox value 1 as an importance rating. |

## Records, fields and sources of truth

[Public declarations and save path](../plugins/scca-site-core/scca-site-core.php) · [Internal definitions](../plugins/scca-site-core/organizing.php) · [Structured editor](../plugins/scca-site-core/organizing-admin.php)

Public custom types have archives under `organize/` plus the suffix, editor UI and REST support. Ordinary `post` and `page` keep WordPress behavior. Five internal organizing types exclude public queries, public search, navigation and REST. The private journal adds a sixth internal type without normal UI. Internal publication state does not create a public permalink.

### Simple post metadata

Every key below is shown in full. `scca_info($id,$key)` prepends `_scca_` and casts to string. Use typed reads for arrays. Checkbox writes generally use string `1` or the empty string. Missing legacy values have context-specific fallbacks.

| Key | Applies to and means | Reader or effect |
| --- | --- | --- |
| `_scca_date`, `_scca_time` | Meeting or event, Pacific YYYY-MM-DD and optional HH:MM | Current eligibility, archive, sort and date label |
| `_scca_midnight_verified` | Staff confirms a genuine 00:00 | Otherwise visitor sees time unconfirmed. Check desk disagreement in findings. |
| `_scca_place` | Venue or remote instructions | Human-readable logistics only. Never a municipality key. |
| `_scca_watch` | Meeting mark | Filtered marked candidates in `scca_scope` |
| `_scca_item`, `_scca_why` | Older meeting title and public annotation | Fallback when there is no matching child and no topic filter |
| `_scca_source` | Meeting agenda URL | Official source link. Different from provenance and child source. |
| `_scca_issue`, `_scca_action`, `_scca_partner` | One related public record ID of each kind, except its own type | Legacy related links and CTA fallback. Do not silently mirror to plural fields. |
| `_scca_requires_meeting` | Optional action dependency, one meeting ID | Invalid, closed or demo parent blocks dependent action. A mere link from the item does not create this binding. |
| `_scca_public_partners` | Public partner credit on issues, actions and items | Permission separate from item approval and organization publication |
| `_scca_public_item` | Internal item permission | Written by desk or hub approvals. Needs parent and child eligibility too. |
| `_scca_url`, `_scca_label` | Public URL and link text on organizing records or page/post link box | Direct link wins when eligible. HTTPS syntax does not certify a provider. |
| `_scca_end` | Last active Pacific day, inclusive | Required on actions. Optional on other public types. No exact comment cutoff is implemented. |
| `_scca_paused` | Local suppression switch | Disables eligibility without changing WordPress publication. A published URL can still resolve. |
| `_scca_note` | Private staff annotation | Keep separate from public why and item draft points. |
| `_scca_credit`, `_scca_original` | Page/post headline attribution and legacy news target | Credit has no identified current front-page reader. Original participates in archive exclusion. |
| `_scca_sample` | Legacy sample marker | Title, visibility and cleanup logic. Different from recognized synthetic weekly keys. |

### Structured post metadata

Each suffix below expands to `_scca_org_<suffix>`. References are local post IDs. Core [registers](../plugins/scca-site-core/organizing.php#L90) and [validates](../plugins/scca-site-core/organizing.php#L143) single references as integers. Plural references are arrays of IDs and areas are arrays of slugs. Remaining structured fields are strings. The scalar accessor `scca_info` casts its result to a string, including when reading an ID. Normalize IDs before strict comparisons. The schema registers single metadata values with revision support and no REST exposure. Existing save behavior deletes missing keys after a complete authorized submission. A partial new control needs a distinct save contract.

| Type | All suffixes | Meaning |
| --- | --- | --- |
| `scca_body` | `areas`, `source`, `participation` | Jurisdictions, official source and participation instructions URL |
| `scca_meeting` | `body`, `source_key`, `status` | Body ID, upstream identity and schedule state |
| `scca_item` | `meeting`, `number`, `source_key`, `source`, `locator`, `stage` | Parent, official number as text, source ID, document, page or section, decision stage |
| `scca_item` | `summary`, `why`, `points`, `issues`, `actions`, `partners` | Approved summary and consequence, private draft talking points, linked public IDs |
| `scca_issue` | `areas`, `actions`, `partners` | Issue coverage and related IDs |
| `scca_action` | `areas`, `issues`, `partners` | Action coverage and related IDs |
| `scca_edition` | `week`, `items`, `coverage` | Pacific Monday, selected IDs and coverage notes or imported summary |
| `scca_placement` | `target`, `areas`, `body`, `meeting`, `slot`, `start`, `end`, `review` | Proposed target ID, context, `home` or `local` and date window. This end is separate from the target's end. |
| `scca_outcome` | `item`, `source`, `result`, `next` | Original agenda ID, evidence URL, narrative and successor item ID |

### Tags, terms and area precedence

[Taxonomy extensions and assignment](../plugins/scca-site-core/activity.php) · [Public label exceptions](../theme/scca-action/activity.php)

- `scca_issue_tag` attaches to issue, agenda item, action, ordinary post, meeting and event. Seed picker labels are `water` Water, `open-space` Open Space, `smart` SMART, `transit` Transit, `climate` Climate, `housing` Housing, `land-use` Land Use, `trees` Trees and `habitat` Habitat. Additional eligible assigned terms extend the picker. The theme also normalizes `ceqa` to CEQA and `citybus` to CityBus. These are display exceptions, not additional defaults.
- `scca_location` is hierarchical and attaches to ordinary posts, meetings and events. The directory is installed on an eligible editor visit. Its option caches the configured slug list. Core prevents normal ad hoc term management here. The issue-tag REST guard and location vocabulary have different rules.
- Registered area keys are `sonoma-county` Sonoma County, `cloverdale` Cloverdale, `cotati` Cotati, `healdsburg` Healdsburg, `petaluma` Petaluma, `rohnert-park` Rohnert Park, `santa-rosa` Santa Rosa, `sebastopol` Sebastopol, `city-of-sonoma` City of Sonoma and `windsor` Windsor. County government is not a wildcard. All places uses an empty filter.
- Explicit assigned locations win. For meetings a recognized draft or published body replaces the saved area fallback before the directory intersection. An empty body area list can therefore yield no place. Items inherit the parent location and carry their own tags. Issues and actions use structured areas. A partner enters scoped work through approved links, never a place guessed from its name.
- Suggested strings in a companion, assigned term IDs, approved public items and selected hub slugs have different jobs. Do not collapse them. Changing the directory requires corresponding schema, UI, seed and fixture review.

## State and control dictionary

| Vocabulary | Values and effect |
| --- | --- |
| WordPress publication | `draft`, `pending`, `future`, `private` and `publish` appear in editorial reads. `trash` participates in removal. A password suppresses public eligibility. WordPress scheduled publication differs from meeting schedule. |
| Meeting schedule | `pending` unconfirmed, `scheduled` confirmed, `changed` requires recheck, `cancelled` cancelled, `held` completed. Blank legacy status passes the schedule gate. Historical discovery permits held or pending only for elapsed dates with other gates satisfied. |
| Desk tabs | `meetings` default, `preview` read-only visitor diagnostics, `homepage` settings, `content` shortcuts, `setup` administrator starter |
| Desk views | `all`, `review`, `active`, `paused`, `home`, `past`, `demo`. Sets overlap. Home count includes eligible overflow beyond four. |
| Meeting operations | `activate` publishes, schedules and clears pause. `resume` clears pause where allowed. `pause` suppresses. `show` and `hide` only change watch. |
| Item operations | `tags` adds reviewed suggestions. `approve` publishes and sets public_item. `withdraw` clears public_item while keeping underlying content. |
| Demo operations | `demo_on` combines activation, watch, child publication, approval and tag assignment for recognized fixtures. `demo_off` drafts them, clears approval and watch, pauses parents and sets pending. Existing term assignments remain. |
| Weekly operations | `upload` creates temporary preview, `apply` creates selected drafts, `undo` attempts guarded trash. Preview row states `new`, `existing`, `conflict` and `blocked` are distinct from batch states. |
| Journal states | `working`, `complete`, `incomplete`, `partially rolled back`, `rolled back`. Import failure may leave journaled drafts. |
| Settings operations | `save` validates version and replaces settings, `undo` restores the previous layout with role restrictions, `remove` trashes legacy samples. Starter `start` and `step` use a separate job. |

### Private operational data

| Storage | Contract |
| --- | --- |
| `_scca_mtw_key`, `_scca_mtw_digest` | Normalized row identity versus detection of source changes. Neither is an approval. |
| `_scca_mtw_source`, `_scca_mtw_batch` | Original source row and local batch ID on a created record. Staff edits can differ from source. |
| `_scca_mtw_tags`, `_scca_mtw_priority` | Suggested slug array and optional homepage review string. No 1–3 score. |
| `_scca_mtw_coverage`, `_scca_log` | Raw coverage array on edition and private batch journal containing state, created snapshots, counts, revision, notes, matches and later trashed IDs |
| `scca_config` | Option with lead ID, from, until, intro, donate, join, order, lorem, starter_ready, slots and labels. Empty dates permit open ends. The four order entries must be a permutation of action, issue, event, partner. |
| `scca_config.slots` | action, organize, history, board, land, news and contact. Post IDs selected through the hybrid controls. |
| `scca_config.labels` | eyebrow, action, organize, decisions, news, history, calendar, more and name. See findings for unused labels. |
| `scca_previous`, `scca_samples`, `scca_location_keys` | Previous settings snapshot, old sample IDs, seeded location keys |
| `scca_job`, `scca_starter_ids`, `scca_starter_media` | Job run, total, log, errors and next key, plus entry and image ID maps. Starter is independent of Weekly JSON. |
| `scca_import_lock`, `scca_mtw_busy` | Starter option lock with 180-second stale check and shared weekly/desk operation lock with finally cleanup. Different recovery behavior. |
| `scca_mtw_{user}_{token}`, `scca_mtw_notice_{user}`, `scca_org_error_{user}_{id}` | Hour-long preview and short-lived per-user notices for import and structured saves. Never copy tokens into reports. |

The **staging plugin package** contains the starter publisher and uses the same WordPress plugin directory as the clean package. The starter is available only when both site hosts pass the demo allowlist. The **staging theme package** carries the host marker for visual preview. The marker and the Homepage placeholder switch must both permit preview. Agenda item publication still requires its own editorial approval. See [G1 verification](51-g1-publication-containment.md).

### Request and rendering contracts

- Public GET keys are `scca_hub=1`, `scca_place`, `scca_topic`, `scca_slice`, `scca_past=1` and legacy `scca_panel=activity`. Missing selection dimensions mean all. Invalid arrays, repeated or unknown filter values fail closed in the current scope path. `#agenda-<item ID>` links to approved content within the parent. `#local-finder` and `#meetings` are in-page destinations.
- Admin page slugs include `scca`, `scca-weekly`, `scca-hubs` and staging `scca-visitor`. Desk requests use `tab`, `view`, `q`, `pg`, `record`, `op` and `ids`. Confirmation submits reviewed selection and signature. Setup uses AJAX run, mode and cursor. `scca_trace` is diagnostic only.
- Transport action names are `scca_settings`, `scca_weekly`, `scca_desk` and `scca_review_hubs` under admin-post plus `scca_import` under authenticated AJAX. Post editor inputs include `scca_values`, `scca_token`, `hybrid_links`, `scca_link_token`, `scca_org`, `scca_org_complete`, `scca_org_version`, `scca_org_nonce`, `scca_public_credit` and `scca_credit_nonce`. Nonces are request checks, not publication flags.
- Activity rows carry `id`, `kind`, `title`, `date`, `sort`, `places`, `tags`, `text`, `why`, `body`, `number`, `source` and `parent`. The public row body is a meeting label, not an internal body post. Parent is a local ID. The selection returns `place`, `topic`, `valid`, `label`, `alerts`, `upcoming` and `recent`. Scope adds `filtered`, `by_type`, `groups`, `watched`, `partners` and `partner_work`.
- Public “deadline” today means an inclusive date on an eligible record. Future internal `review_by`, `act_by` and evidence-based `deadlines` remain distinct. See [document 41](41-phase-2-5-priority-deadlines-and-discovery.md).

## Additional control dictionary on merged main

[Writer responsibilities and reader order](48-integration-contracts.md) · [Benchmarks](47-phase-2-5-handoff.md). Names below supplement the current keys above. A form name is scoped to its handler. Do not introduce matching database fields simply because a request contains a value.

| Names | Boundary and permitted meaning |
| --- | --- |
| `scca_hub`, `scca_panel`, `scca_past` | Public routing switches for the full hub, older summary and historical archive. Values are listed above. |
| `preview`, `batch`, `batch_page`, `done` | Weekly GET preview token, selected journal ID, history page of ten, rollback result. No GET value grants write access. |
| `changed`, `saved`, `reviewed` | GET feedback for desk changes, homepage save and older review count. POST `reviewed` is confirmation in the desk and weekly forms. |
| `pg`, `hub_page`, `scca_slice` | Separate paging for desk (20), older review (30) and public results (10). Keep each route's existing parameter. |
| `scca_trace`, `width` | Staging diagnostics nonce and visitor preview width. Width accepts 320, 390, 880, 1050 or 1440, default 390. |
| `op`, `mode`, `ids`, `signature` | Weekly and desk operations use op. Settings and starter actions use mode. Desk IDs are reviewed meeting selections. The signature covers the reconstructed plan. |
| `token`, `pick`, `edit`, `complete`, `confirm`, `companion` | Weekly preview or batch identifier, row-key selections, row edits, end-of-form marker, rollback acknowledgement and uploaded file. |
| `records`, `decision` | Older review targets individual item IDs with include or remove. Only include requests enable visibility. |
| `version`, `scca_org_version` | Hashes of previous settings and prior structured fields respectively. Neither is a release number or JSON schema version. |
| `run`, `cursor`, `next` | Starter run identifier, expected number of attempted steps and next entry key. Errors are logged separately from progress. |
| `desk_when`, `desk_state`, `desk_items` | Meeting post-list columns for Pacific date, visibility and agenda items. These are derived labels. |
| `rows`, `skip`, `op`, `today` | Desk plan including row operations and excluded IDs with reasons. Each change contains `meta`, `tags`, `status`, `hash` and a parent snapshot where applicable. |
| `created`, `trashed`, `counts`, `matches`, `revision`, `notes`, `state` | Private batch log. Created maps IDs to snapshots. Trashed tracks rollback. Counts describe the submission and matches describe planning outcomes. Neither counts successfully published records. |
| `#local-activity`, `#local-result`, `#activity-ID`, `#scca-about` | Full picker target, legacy summary, result row and support band. Preserve the separate meeting anchor `#agenda-ID`. |

### Controlled language for handoffs

Use **assign tags**, **publish and approve item**, **mark meeting**, **activate meeting**, **credit partner**, **flag for homepage review** and **select regional lead** as separate verbs. Never use “approve everything” or “make live” as an acceptance criterion. Say **staff review time** for private follow-up, **public cutoff** for a verified participation method and **last active day** for the current inclusive date.

| Future vocabulary only | Definition owner | Existing value to preserve |
| --- | --- | --- |
| Verified authority, representative lookup, opportunity and partner consent | [39 · Civic participation](39-phase-2-5-organizing-and-civic-participation.md) | Internal governing body, public partner, record-level permission and manually approved external destinations |
| Permanent appearance ID, matter, alias, motion, source revision, outcome review and supersession | [40 · Identity and controlled values](40-phase-2-5-agenda-minutes-notes-and-decisions.md) | Current row key, local post ID, item number, original evidence and agenda anchor |
| Suggested priority, effective priority, staff override, review time, task state and method-specific deadline | [41 · Triage dictionary](41-phase-2-5-priority-deadlines-and-discovery.md) | Existing review string, configured lead, action end date and watch flag |

Treat the controlled lists in those plans as proposed extensions. Register the final spelling, type, ownership, default, visibility, aliases, migration and test here before introducing a new runtime meaning.


## G1 fixture publication policy (clarified December 28)

**Approved test host:** matching WordPress home and site hosts of gomadr.com or www.gomadr.com, or matching localhost/127.0.0.1 in WordPress local environment. Existing `scca_desk_demo_allowed()` is the server-side owner. The visible synthetic fixture workflow is permitted on gomadr.com; it is not production content. **Restricted fixture:** any record with a truthy `_scca_sample` or a source key prefixed `scca-demo:`, outside that allowlist. Do not infer fixture ownership from the title or the starter's reuse map. **Visual placeholder:** generated preview copy gated separately by the matching theme marker, host, environment and Homepage switch. **Closed organizing history:** published ordinary title and readable text can remain; stored participation links, form markup and shortcode output must not stay actionable. Official agenda/source citations generated by the detail renderer remain distinct. See [51](51-g1-publication-containment.md).


## Phase 2.5 observation rehearsal · future, non-runtime

[52](52-phase-2-5-kickoff.md) uses a **source namespace + native ID** to identify a fictional observation, not a permanent meeting or appearance. `read`, `failed`, `unchecked` are experiment-only collection results, not editorial coverage statuses. `verify_source` and `correct_record` are suggested task names from 41. Observation reason labels (new_observation, missing_from_listing, conflicting_native_id, failed, unchecked or changed field names) are private ephemeral test output, not new stored flags. No new WordPress field, enum, public state or alias is introduced.

## December 28, 2026 · Phase 2.5 pilot checkpoint

**Pilot experiment vocabulary, not production enum changes:** source observation, feed revision, coverage window, “Matched sampled IDs” (not coverage complete), “Partial / unverified”; review tasks `verify_source`, `check_minutes`, `correct_record`, `verify_outcome`; receipt dispositions `evidence reviewed`, `defer`, `publication_authorized=false`. Keep due date separate from public deadline. See [53](53-phase-2-5-live-source-review.md).
