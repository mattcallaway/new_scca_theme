# Activity hubs | Find what is happening here

**December 28, 2026 · [Phase 2.5 priority and timing plan](41-phase-2-5-priority-deadlines-and-discovery.md).** Proposed hub additions include SCCA priorities, Closing soon and Decisions views. Apply place and topic to the same approved appearance before sorting and pagination. Expose only reviewed emphasis and verified channel deadlines. Retain the default chronology and the existing scoped return path.

December 27, 2026 · Test candidate · No deployment

[Site Core 0.3.0-alpha.3](../dist/scca-site-core-0.3.0-alpha.3.zip) · [SCCA Action 0.3.0-alpha.1.13 for gomadr.com](../dist/scca-action-gomadr-0.3.0-alpha.1.13.zip)

## Install and see the result

Install the plugin ZIP first through Plugins → Add Plugin → Upload. Replace the existing Site Core and keep it active. Upload the gomadr theme through Appearance → Themes and replace SCCA Action. This ZIP contains hostname-limited study assets and a visitor helper. Use it only on gomadr.com. Leave the restored database, legacy calendar and starter importer alone. Purge caches and verify the signed-out homepage. No new WordPress pages or permalink flush are needed.

The homepage middle column now has Municipality and Issue selectors. Leave either unrestricted or use both. Selection changes refresh only this panel. A standard GET form works without JavaScript. Read more opens the corresponding activity hub. The weekly meetings column still uses its own upcoming selections, independent of historical hub content.

| Example selection | Shareable query on the site root |
|---|---|
| Sonoma County | `/?scca_hub=1&scca_place=sonoma-county` |
| City of Sonoma | `/?scca_hub=1&scca_place=city-of-sonoma` |
| Water across jurisdictions | `/?scca_hub=1&scca_topic=water` |
| Water in Windsor | `/?scca_hub=1&scca_place=windsor&scca_topic=water` |

## Editorial workflow

**News and blog posts.** In the WordPress post editor use **SCCA locations** and **Issue tags**. These are separate from ordinary blog categories and Tags. Select as many jurisdictions and topics as apply. The ten locations are populated on the first editor visit. Staff can add issue terms. Prefer consistent slugs such as water, open-space and smart. Nine starting choices remain discoverable before backfill. Further topics appear when eligible material uses them. Nothing infers location from text or retags the archive.

**Agenda items.** Visit **SCCA → Activity hubs**. Each row shows what is missing and links to its item and meeting. A public meeting alone does not authorize displaying the internal item text. For a historical upload, check the meeting date, publish the meeting and clear Pause only when appropriate. For an upcoming meeting choose Scheduled. For past meetings the imported Pending state can remain, since a date does not establish an outcome. Cancelled and changed records are excluded. A blank legacy status is accepted. An unpaused meeting with an eligible location can appear as a meeting link before item approval.

Publish the reviewed agenda item in WordPress, assign approved Issue tags, then select it on Activity hubs and choose **Include selected in hubs**. The public projection includes the item title, number, date, parent meeting title, summary, Why it matters, verified-by-staff source field and tags. Review those fields first. Approval persists until removed. Notes, source JSON, proposed talking points and unassigned tag suggestions remain outside this projection. Hubs do not create public routes for internal post types.

An agenda item inherits the meeting's selected location, falling back to the governing body's jurisdiction keys. The internal body can remain a draft. The public display uses the published meeting title. Topic tags belong to each decision. Apply a topic to the meeting itself only when the whole meeting concerns it. A covered meeting is suppressed in the unfiltered place stream to avoid repeating it above its items.

**Alerts and campaigns.** In Organizing relationships select Jurisdictions. Assign Issue tags and a final active day. Only published, unpaused alerts with a valid end date appear, through that date in Pacific time. Undated evergreen work belongs in an Issue or a separately assigned homepage slot. Links in articles and meeting pages lead back to the corresponding place and issue hubs.

## Ordering and layout

On the homepage an eligible alert gets a separate callout. The next scheduled entry can appear above the newest agenda item or news article. Agenda dates come from the meeting, not the import timestamp. A place plus an issue is an intersection. Empty results offer a wider scope without silently replacing the selection. The combined hub shows alerts first, then the nearest upcoming meetings or events, then dated history in descending order. Pagination uses ten records per page. An action or event must be explicitly associated with the relevant place or topic.

The mobile order is lead, local finder, weekly column and lead photograph. The short jump link reaches the weekly column. Desktop preserves the hybrid grid, Georgia headings, SCCA colors, editorial rules and existing art. The picker uses visible native selects instead of a nested scrolling panel or new images. Explicit homepage slot choices survive. The finder replaces the example city and watchdog panels. Volunteer and Donate remain available.

## QA and limitations

- **Pass** — Local WordPress 7.2 and SQLite on PHP 7.4.33 and 8.4.29. Each passed 20 [activity checks](../tests/check-activity.php), 32 uploader checks, 25 organizing checks and homepage selection. Tested distinct Sonoma locations, combined filters, ordering, passwords, hidden items, date boundaries, expiry, approval and disclosure restrictions.
- **Pass** — Local Chromium at 320, 390, 768 and 1440 CSS pixels. Tested both ordinary and static front pages, combined picker navigation, single-issue results, empty intersection, page two and horizontal fit. The 320 px run disabled JavaScript. The 17-entry November example loaded in the review screen. The editor initially lacked Issue tags. Enabling its REST support and restricting the directory to editors resolved the missing sidebar control. Verified the block editor displays both panels and all ten places.
- **Pass** — Both package checks and staging build check. The local staging test used a hostname marker for loopback. Rendered examples are from private local data and a test navigation menu. No live assignments, user records, starter import or media changes.
- **Not tested** — Actual gomadr activation or meeting statuses, MySQL, production cache, third-party builders, physical devices, assistive technology and high-volume performance. The first build groups eligible records in memory. Test query costs as archives grow. Ensure page caches vary on scca_hub, scca_place, scca_topic and scca_slice. Bypass caching for scca_panel and expire or purge cached alerts at Pacific midnight.
- **Rollback** — Restore the prior theme first, then the earlier Site Core ZIP. The new term associations and review flags remain in the database. A restored older theme cannot render the hubs.

## Package verification

- Site Core SHA-256 `e80a7222a36b464ffa675387a5968f5964c7ac039feeda9a8d18ce3923a2254c`
- gomadr theme SHA-256 `01847a7238b98b38dd01636e9b0f4b69400148dc84b96a07f5bfc0ba7788a838`

Run the standalone checks with a disposable local installation and active plugin and theme. Keep the private companion examples outside Git.

```sh
SCCA_DISPOSABLE=yes php tests/check-activity.php /path/to/local/wordpress/wp-load.php
php tests/check-home.php
python3 tests/check-staging.py
```
