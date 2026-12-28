# 45 | Weekly JSON field dictionary

[Audit home](42-codebase-map.md) · [Data dictionary](44-vocabulary.md) · [Weekly schema](../plugins/scca-site-core/companion.schema.json) · [Reader](../plugins/scca-site-core/companion.php) · [Write mapping](../plugins/scca-site-core/companion-store.php)

**Current 0.1.0-draft only.** Enumerated from the committed schema. Required means required inside its containing object when present. Optional does not imply nullable. Brackets denote list members. Literal enum and constant values are exact. The parser also checks cross-references and dates. The [future triage fields](41-phase-2-5-priority-deadlines-and-discovery.md) are not accepted.

## Document

| Key | Presence | Type | Constraints |
| --- | --- | --- | --- |
| `format` | Required | literal | const `"scca.meetings-to-watch"` |
| `schema_version` | Required | literal | const `"0.1.0-draft"` |
| `scope` | Required | literal | enum `["weekly_edition", "section_3", "event_fragment", "correction"]` |
| `source` | Optional | object | See parent rules |
| `edition` | Required | object | See parent rules |
| `counts` | Required | object | See parent rules |
| `coverage_status` | Optional | literal | enum `["partial", "unknown", "complete"]` |
| `coverage` | Optional | array | maxItems `100` · members object |
| `meetings` | Required | array | maxItems `30` · members object |
| `agenda_items` | Required | array | maxItems `80` · members object |
| `events` | Required | array | maxItems `15` · members object |
| `review` | Required | object | See parent rules |

## source

| Key | Presence | Type | Constraints |
| --- | --- | --- | --- |
| `type` | Optional | string | minLength `1` · maxLength `250` |
| `filename` | Optional | string | minLength `1` · maxLength `250` |
| `sha256` | Optional | string | minLength `1` · maxLength `250` |
| `section` | Optional | string | minLength `1` · maxLength `250` |
| `email_sent_at` | Optional | string or null | minLength `1` · maxLength `250` |

## edition

| Key | Presence | Type | Constraints |
| --- | --- | --- | --- |
| `key` | Required | string or null | minLength `1` · maxLength `96` · pattern `"^[a-zA-Z0-9][a-zA-Z0-9_.:-]*$"` |
| `week_start` | Required | string or null | minLength `1` · maxLength `100` · pattern `"^[0-9]{4}-[0-9]{2}-[0-9]{2}$"` |
| `week_end` | Required | string or null | minLength `1` · maxLength `100` · pattern `"^[0-9]{4}-[0-9]{2}-[0-9]{2}$"` |
| `source_range_start` | Optional | string or null | minLength `1` · maxLength `100` · pattern `"^[0-9]{4}-[0-9]{2}-[0-9]{2}$"` |
| `source_range_end` | Optional | string or null | minLength `1` · maxLength `100` · pattern `"^[0-9]{4}-[0-9]{2}-[0-9]{2}$"` |
| `timezone` | Required | literal | const `"America/Los_Angeles"` |
| `revision` | Optional | integer or null | minimum `1` |
| `prepared_at` | Optional | string or null | minLength `1` · maxLength `250` |

## counts

| Key | Presence | Type | Constraints |
| --- | --- | --- | --- |
| `meetings` | Required | integer | minimum `0` · maximum `100` |
| `agenda_items` | Required | integer | minimum `0` · maximum `100` |
| `events` | Required | integer | minimum `0` · maximum `100` |

## coverage[]

| Key | Presence | Type | Constraints |
| --- | --- | --- | --- |
| `jurisdiction` | Required | literal | enum `["sonoma-county", "cloverdale", "cotati", "healdsburg", "petaluma", "rohnert-park", "santa-rosa", "sebastopol", "city-of-sonoma", "windsor"]` |
| `meeting_ref` | Optional | string or null | minLength `1` · maxLength `96` · pattern `"^[a-zA-Z0-9][a-zA-Z0-9_.:-]*$"` |
| `body` | Optional | string or null | minLength `1` · maxLength `250` |
| `status` | Required | string | minLength `1` · maxLength `250` |
| `independent_check_at` | Optional | string or null | minLength `1` · maxLength `250` |
| `url` | Optional | string or null | minLength `1` · maxLength `1800` · pattern `"^https://[^ <>]+$"` |

## meetings[]

| Key | Presence | Type | Constraints |
| --- | --- | --- | --- |
| `ref` | Required | string | minLength `1` · maxLength `96` · pattern `"^[a-zA-Z0-9][a-zA-Z0-9_.:-]*$"` |
| `source_key` | Optional | string or null | minLength `1` · maxLength `250` |
| `promote` | Optional | literal | const `false` |
| `review_status` | Optional | literal | const `"draft"` |
| `jurisdiction` | Required | literal | enum `["sonoma-county", "cloverdale", "cotati", "healdsburg", "petaluma", "rohnert-park", "santa-rosa", "sebastopol", "city-of-sonoma", "windsor"]` |
| `body` | Required | string | minLength `1` · maxLength `250` |
| `date` | Required | string | minLength `1` · maxLength `100` · pattern `"^[0-9]{4}-[0-9]{2}-[0-9]{2}$"` |
| `start_time` | Required | string or null | minLength `1` · maxLength `100` · pattern `"^([01][0-9]\|2[0-3]):[0-5][0-9]$"` |
| `timezone` | Required | literal | const `"America/Los_Angeles"` |
| `session_type` | Optional | string or null | minLength `1` · maxLength `250` |
| `location` | Optional | string or null | minLength `1` · maxLength `250` |
| `source_link` | Optional | object or null | See parent rules |
| `official_agenda_url` | Optional | string or null | minLength `1` · maxLength `1800` · pattern `"^https://[^ <>]+$"` |
| `participation_url` | Optional | string or null | minLength `1` · maxLength `1800` · pattern `"^https://[^ <>]+$"` |
| `meeting_status` | Optional | literal | enum `["scheduled", "pending", "cancelled", "changed", "held", "past_unverified", "unconfirmed"]` |

## meetings[].source_link

| Key | Presence | Type | Constraints |
| --- | --- | --- | --- |
| `kind` | Required | string | minLength `1` · maxLength `250` |
| `url` | Required | string | minLength `1` · maxLength `1800` · pattern `"^https://[^ <>]+$"` |

## agenda_items[]

| Key | Presence | Type | Constraints |
| --- | --- | --- | --- |
| `ref` | Required | string | minLength `1` · maxLength `96` · pattern `"^[a-zA-Z0-9][a-zA-Z0-9_.:-]*$"` |
| `source_key` | Optional | string or null | minLength `1` · maxLength `250` |
| `promote` | Optional | literal | const `false` |
| `review_status` | Optional | literal | const `"draft"` |
| `meeting_ref` | Required | string | minLength `1` · maxLength `96` · pattern `"^[a-zA-Z0-9][a-zA-Z0-9_.:-]*$"` |
| `number` | Required | string | minLength `1` · maxLength `96` |
| `numbers` | Optional | array | maxItems `20` · members string · minLength `1` · maxLength `96` |
| `title` | Required | string | minLength `1` · maxLength `500` |
| `title_source` | Optional | string | minLength `1` · maxLength `250` |
| `item_time` | Optional | string or null | minLength `1` · maxLength `100` · pattern `"^([01][0-9]\|2[0-3]):[0-5][0-9]$"` |
| `decision_stage` | Optional | string or null | minLength `1` · maxLength `250` |
| `issue_summary` | Required | string | minLength `1` · maxLength `6000` |
| `why_it_matters` | Required | string | minLength `1` · maxLength `6000` |
| `issue_tags` | Required | array | maxItems `25` · members string · minLength `1` · pattern `^[a-z0-9]+(-[a-z0-9]+)*$` · maxLength `64` |
| `tag_status` | Optional | literal | enum `["suggested", "approved"]` |
| `staff_report_url` | Optional | string or null | minLength `1` · maxLength `1800` · pattern `"^https://[^ <>]+$"` |
| `official_item_url` | Optional | string or null | minLength `1` · maxLength `1800` · pattern `"^https://[^ <>]+$"` |
| `talking_points` | Optional | string or null | minLength `1` · maxLength `6000` |
| `locator` | Optional | string or null | minLength `1` · maxLength `250` |

## events[]

| Key | Presence | Type | Constraints |
| --- | --- | --- | --- |
| `ref` | Required | string | minLength `1` · maxLength `96` · pattern `"^[a-zA-Z0-9][a-zA-Z0-9_.:-]*$"` |
| `source_key` | Optional | string or null | minLength `1` · maxLength `250` |
| `promote` | Optional | literal | const `false` |
| `review_status` | Optional | literal | const `"draft"` |
| `title` | Required | string | minLength `1` · maxLength `250` |
| `tagline` | Optional | string or null | minLength `1` · maxLength `250` |
| `description` | Required | string | minLength `1` · maxLength `6000` |
| `organizers` | Optional | array | maxItems `100` · members string · minLength `1` · maxLength `250` |
| `speakers` | Optional | array | maxItems `100` · members object |
| `start_local` | Required | string | minLength `1` · maxLength `100` · pattern `"^[0-9]{4}-[0-9]{2}-[0-9]{2}T([01][0-9]\|2[0-3]):[0-5][0-9]$"` |
| `end_local` | Optional | string or null | minLength `1` · maxLength `100` · pattern `"^[0-9]{4}-[0-9]{2}-[0-9]{2}T([01][0-9]\|2[0-3]):[0-5][0-9]$"` |
| `timezone` | Required | literal | const `"America/Los_Angeles"` |
| `location` | Optional | object or null | See parent rules |
| `admission` | Optional | string | minLength `1` · maxLength `250` |
| `parking` | Optional | string | minLength `1` · maxLength `250` |
| `refreshments` | Optional | string | minLength `1` · maxLength `250` |
| `seating` | Optional | string | minLength `1` · maxLength `250` |
| `rsvp` | Optional | object or null | See parent rules |
| `issue_tags` | Optional | array | maxItems `25` · members string · minLength `1` · pattern `^[a-z0-9]+(-[a-z0-9]+)*$` · maxLength `64` |
| `suggested_issue_tags` | Optional | array | maxItems `25` · members string · minLength `1` · pattern `^[a-z0-9]+(-[a-z0-9]+)*$` · maxLength `64` |
| `display_status` | Optional | string | minLength `1` · maxLength `250` |

## events[].speakers[]

| Key | Presence | Type | Constraints |
| --- | --- | --- | --- |
| `name` | Required | string | minLength `1` · maxLength `250` |
| `role` | Optional | string | minLength `1` · maxLength `250` |
| `topic` | Optional | string | minLength `1` · maxLength `6000` |

## events[].location

| Key | Presence | Type | Constraints |
| --- | --- | --- | --- |
| `venue` | Optional | string or null | minLength `1` · maxLength `250` |
| `street` | Optional | string or null | minLength `1` · maxLength `250` |
| `room` | Optional | string or null | minLength `1` · maxLength `250` |
| `city` | Optional | string or null | minLength `1` · maxLength `250` |

## events[].rsvp

| Key | Presence | Type | Constraints |
| --- | --- | --- | --- |
| `label` | Optional | string | minLength `1` · maxLength `250` |
| `url` | Required | string | minLength `1` · maxLength `1800` · pattern `"^https://[^ <>]+$"` |
| `deadline` | Optional | string or null | minLength `1` · maxLength `100` · pattern `"^[0-9]{4}-[0-9]{2}-[0-9]{2}T([01][0-9]\|2[0-3]):[0-5][0-9]$"` |
| `show_button` | Optional | literal | const `false` |

## review

| Key | Presence | Type | Constraints |
| --- | --- | --- | --- |
| `publish` | Required | literal | const `false` |
| `as_of` | Optional | string | minLength `1` · maxLength `100` · pattern `"^[0-9]{4}-[0-9]{2}-[0-9]{2}$"` |
| `notes` | Optional | array | maxItems `30` · members string · minLength `1` · maxLength `6000` |

## From accepted input to stored records

[Row construction](../plugins/scca-site-core/companion.php#L118) · [Matching](../plugins/scca-site-core/companion-store.php#L23) · [Field conversion](../plugins/scca-site-core/companion-store.php#L114) · [Apply](../plugins/scca-site-core/companion-store.php#L173)

| Group | Identity inputs in order | Destination for a newly selected row |
| --- | --- | --- |
| Body | jurisdiction, body name | Internal body title and structured areas. Repeated identical bodies share a row. |
| Meeting | source_key alone if present, otherwise body key, date, session_type or empty | Structured body ID and source key. Only cancelled survives as cancelled, otherwise pending. Date, start time, location and official agenda URL become ordinary meeting fields. Paused. |
| Item | meeting key, then source_key or number | Internal meeting ID, primary number, source key, official item URL with staff report fallback, locator and stage. Reviewed summary, why and points override input. Staff can add issue and action references. |
| Event | source_key alone if present, otherwise title and local start date | Sanitized description with literal shortcode brackets escaped. Start splits into date and time. End supplies date only. Nonempty location components join with commas. Paused. |
| Edition | week_start when meetings are present | Week, selected item IDs, coverage status defaulting to unknown and separate coverage detail. Event-only input generates no edition. |

- The row key uses group plus a digest of normalized components. Whitespace is collapsed and trimmed, then strings are lowercased. The separate change digest includes title and source row excluding local ref and meeting_ref. A WordPress ID, a file reference, a comparison digest and a persistent match key are different identifiers.
- Duplicate numbers within one meeting are checked across primary and alternate numbers. The planner can also find earlier numbers and titles. Inspect ambiguous sessions. Never reconstruct permanent identity from a title or from a tag.
- The stored source is the row used to build the new draft. A synthesized body row contains just the jurisdiction. Do not assume a recoverable copy of the entire upload. Retain the original document under the editorial retention policy.
- Item tags become suggestions. Explicit import tag approval assigns terms where permitted. It cannot approve the public summary. The optional homepage review checkbox writes `review` to `_scca_mtw_priority`. Both are preview choices outside the wire schema.
- Input context such as participation links, alternate source links, item time, tag review status and event RSVP details does not automatically supply public buttons, timed cutoffs or publication consent. Check the destination fields in [44](44-vocabulary.md). Preserve an independently reviewed public action.
- New records start as drafts. Existing matches can supply references. Re-preview after changes and inspect the batch history on interruption. Undo checks snapshots and known incoming links before trashing created rows. It cannot undo external edits, provider activity or the starter import.

## Parser checks beyond a schema-only review

[Parser and semantic validation](../plugins/scca-site-core/companion.php#L24) · [Preview controls](../plugins/scca-site-core/companion-admin.php#L66) · [Apply and snapshots](../plugins/scca-site-core/companion-store.php#L173)

- Upload a JSON file up to 1 MiB. Decode depth is 24. Unknown keys fail. The reader validates plain text, URL credentials, HTTPS, real dates and Pacific time round trips in addition to schema constraints. The narrow historical S3 exception is for source-link evidence only.
- Outside an event fragment, supply a keyed Monday–Sunday edition. A correction requires a nonempty revision. An event fragment must have events and zero meetings and items. Validate counts against actual arrays. The array limits of 30 meetings, 80 items and 15 events still apply even though individual count fields permit larger numbers.
- References must be unique across groups. A coverage meeting reference must resolve within its jurisdiction. Meeting dates belong to the edition. Validate the primary number plus alternatives against the same parent. An event end must be later than its start.
- The import form edits title, description, summary, why, points, tags, related issue and action IDs, explicit tag assignment and homepage review where applicable. Suggested tag edits allow up to 25 lowercase hyphenated slugs of at most 64 characters each. These staff choices are separate from the upload.
- Reconcile selected, reused, held, omitted and created rows by group. Selecting a child without selecting its new parent can omit that child from the work list. Existing matches do not receive refreshed text from this path. Reordering source object properties can change comparison even if the identity key is stable. See A20 and A28.
- The current format has no numeric priority, minutes, staff task or verified participation deadline contract. [G2](47-phase-2-5-handoff.md) must pass on current fixtures. Only after all gates may a new version be implemented and tested alongside this format.


[Phase 2.5 observation rehearsal](52-phase-2-5-kickoff.md) fixture fields are **not** accepted by this strict 0.1.0-draft parser. No schema or writer version change; do not upload observation arrays or proposed triage/follow-up content.

## December 28, 2026 · Phase 2.5 pilot checkpoint

[53](53-phase-2-5-live-source-review.md) introduces only a local dated worksheet and review receipts; these are **not** strict Weekly JSON fields. Wire contract remains 0.1.0-draft; no new production field, data migration or import authorization.
