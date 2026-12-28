# Stage 2 | Weekly JSON uploader

**December 28, 2026 · [Phase 2.5 priority and timing plan](41-phase-2-5-priority-deadlines-and-discovery.md).** The existing reader described below accepts only 0.1.0-draft. A future reader must dispatch by version before validation and retain the legacy path. The proposed 0.2.0-draft requires agenda-item triage. Show counts by suggested priority, short notice, missed targets and conflicts in preview. A changed recommendation is a field-level review against the same item. Never reset staff edits or public approvals by reimport.

December 27, 2026 · Site Core 0.3.0-alpha.2 · Test candidate

[Plugin ZIP](../dist/scca-site-core-0.3.0-alpha.2.zip) · [JSON Schema](../plugins/scca-site-core/companion.schema.json) · [Record model](31-organizing-foundation.md) · [Editorial plan](30-edition-import.md)

## Ten-minute rehearsal

1. On the test installation use Plugins → Add Plugin → Upload Plugin. Replace Site Core with the linked ZIP and activate if needed. Keep the current theme and restored data. Do not run the old starter importer.
2. As an editor or administrator open SCCA → Weekly JSON, also linked from the Command Center. Choose the original November Section 3 JSON. Select **Validate and preview**. Only the uploader's temporary review copy is stored at this point. It expires after one hour.
3. Look for seven meetings, 17 write-ups and zero events. One explanation covers items 18 and 19 together. On an empty site expect up to 32 records including seven governing bodies and one edition. Existing records can reduce that count.
4. Expand **Rehearse as this week** to see the same weekdays on the current Pacific Monday–Sunday calendar. This is an editor-only simulation. It changes neither the uploaded file nor saved dates. Past schedules, voting information and links must never be passed off as current. There is no public homepage date override.
5. Expand a meeting and one item. Edit the draft title, summary, significance or speaking points. Enter lowercase tag slugs separated by commas. Only check tag approval if shared terms should be created. Choose an issue or action if appropriate. The priority flag requests review and never creates a public placement.
6. Deselect any new items to omit. Skipping a new meeting skips all its items. Review the edition selection separately. Confirm and choose **Create selected drafts**. Open the resulting batch links to inspect records, source data and parent relationships. Meeting and event drafts start paused. Check source URLs manually. Do not publish the historical examples.
7. Upload the same file again. Previously imported records should be recognized. Try the separate December event file. It should offer exactly one event draft with its historical RSVP stored as source evidence only. No meeting, body or edition should be added.
8. In Import history open each batch. Check the rollback confirmation and select **Roll back batch**. Do this before modifying the resulting drafts if testing a clean rollback. The tool uses WordPress Trash. Shared taxonomy terms remain available. Existing content and independent batches remain intact.

## Input contract

The plugin accepts UTF-8 JSON up to 1 MiB with format scca.meetings-to-watch, schema_version 0.1.0-draft and a review object with publish set to false. The file picker does not accept HTML. Use the linked schema for structure and [the reader](../plugins/scca-site-core/companion.php) for additional consistency checks.

| Scope | Meaning |
|---|---|
| section_3 | Selected meeting coverage. An omitted jurisdiction says nothing about that jurisdiction's actual schedule. |
| weekly_edition | A Pacific calendar week with source facts, selections and optional events. |
| event_fragment | One or more events, zero meetings and zero agenda items. Unknown edition dates may be null. |
| correction | Supply edition key, week and a positive revision. Include referenced parent meetings. New records can be drafted. Changed records require manual reconciliation. |

Limits per upload are 30 meetings, 80 item entries and 15 events. Supply unique file-local references, correct counts, valid Monday–Sunday dates, 24-hour Pacific times or null, and HTTPS evidence URLs. Plain text only. Keep compound and leading-zero numbers as strings. Give a provider-qualified source_key where stable external identity exists. Local refs are only for relationships inside this file. One historical Windsor S3 hostname contains an underscore. Its source link is accepted as inert evidence only. Validation does not establish availability, authorship or truth.

No uploaded publication flags, executable markup, delivery instructions or credentials are needed. The importer never fetches remote evidence, submits forms or sends a mailing. Use public material only. Keep the source companion privately with the reviewed edition. Previews use per-user WordPress transients. Discarded previews expire automatically. Saved records use protected source metadata, visible to editors through Weekly import · staff review. Review notes may be retained in the private batch journal. Other installed plugins and site-wide notification rules require independent checks.

## Matches and corrections

[Storage and rollback](../plugins/scca-site-core/companion-store.php) · [Editor controls](../plugins/scca-site-core/companion-admin.php)

The importer is deliberately additive. It matches existing body names within jurisdictions, meetings by source key or body/date/session, items by parent and source key or number, events by source key or title/date, and editions by week. Secondary comparisons can hold ambiguous matches. A correction with an apparent date move can be held against the body's other sitting in the same week. A changed source can still evade matching if several identifiers change. Compare doubtful cases manually, particularly joint meetings, split agenda items and reschedules.

An existing match is never overwritten. Differences are flagged and the editor can open the saved record. An unresolved meeting holds dependent items. If a previously imported edition gains a new item, add it to the saved edition manually after review. Corrections do not automatically merge, unpublish or retract earlier guidance. An absent row never deletes a record. Staff pins remain separate. The preview checks for fresh matches and changed existing records before committing. A refresh or rejected submission may lose unsaved form edits.

## Recovery boundaries

Each run records the created IDs and content fingerprints. With a partial failure inspect history before retrying. Rollback first checks draft status, editing rights, fingerprints and other Site Core references. Changed, published, missing or reused records block the operation. Roll back dependent batches first. WordPress shutdowns, plugin hooks or database failures can interrupt a run. This is a journaled operation, not an atomic database transaction. Review partial batches and Trash if interrupted. Do not restore a batch from Trash after reimporting the same data without checking for duplicates.

The site option scca_mtw_busy serializes imports and rollback. A fatal shutdown may leave it behind. A site administrator should verify no job is active and reconcile partial records before clearing an abandoned lock. The tool cannot detect references in free text, third-party tables or external email. Large archives need performance testing before production. Reverting plugin code alone does not remove drafts.

## QA log

- Both supplied JSON files passed the bundled Draft 2020-12 schema with an independent validator. Local WordPress 7.2 used the SQLite integration and external delivery was disabled.
- The standalone suite uses the original private files as arguments. Do not commit those files. Run on a disposable local WordPress with Site Core active and WP_ENVIRONMENT_TYPE set to local.

```sh
python3 tools/package.py /tmp/new-output --plugin-only
SCCA_DISPOSABLE=yes php tests/check-companion.php /path/to/wp-load.php /path/to/november.json /path/to/event.json
SCCA_DISPOSABLE=yes php tests/check-organizing.php /path/to/wp-load.php
php tests/check-home.php
```

- Initial checks identified a historical underscore-bearing hostname and a failure applying event-only data to the relationship schema. The reader now distinguishes archival source links and event fields.
- Not tested on the shared host, production, MySQL/MariaDB, physical mobile devices, PHP 7.2, live integrations or with concurrent editors under load. No new public homepage behavior is included.
- ZIP SHA-256 · 628caed75ecc25f3e2ff26f975445d71275ffc51653fe1dbd0873930e362ac60
- **PASS** — Extracted ZIP matched plugin sources. PHP 7.4.33 and PHP 8.4.29 each passed 32 companion checks, 25 organizing checks and homepage selection. Coverage includes exclusion, repeat uploads, validation failures, stale matches, corrections, preserving manual edits, pin protection and isolated rollback.
- **PASS** — Local Chromium, 390 CSS pixels, editor account, PHP 7.4.33, with script requests blocked. Both original uploads, previews, draft submissions, history and rollbacks completed without horizontal overflow. Tested the rehearsal panel and tag and priority controls. This verifies the server-rendered workflow only.
