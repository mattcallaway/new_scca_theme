# SCCA 0.1.1 | Staging guide

Development started December 27, 2026. Use a clean, access-restricted testing site. Keep production, old snippets and real supporter data separate. This build uses PHP 7.2.24+ and WordPress 6.6+ as declared minimums. WordPress itself may require a newer runtime. Do not downgrade PHP. Use a currently supported PHP branch for public deployment.

### 0.1.1 compatibility checks

Local test ZIPs were extracted into fresh WordPress directories with SQLite. Activated on WordPress 6.6.2 / PHP 7.2.24 and WordPress 7.2 / PHP 7.4.33. Both passed homepage, meeting detail and issue archive HTTP checks, weekly selection, expired related action, staff note save and public HTML exclusion, date and HTTPS validation. Also checked rendering on WordPress 6.6.2 / PHP 7.4.33. No hosting-panel upload, mail delivery or external provider test. PHP 7.2 and 7.4 are [end of life](https://www.php.net/eol.php). Use these only on access-restricted test systems.

## Install on gomadr.com

1. Confirm you are on the testing domain and have a backup. Use HTTPS and restrict public access. Turn off indexing. Set the WordPress timezone to Los Angeles. Leave Settings → Reading on latest posts initially.
2. Under Plugins → Add Plugin → Upload Plugin, select scca-site-core-0.1.1.zip, install and activate.
3. Under Appearance → Themes → Add Theme → Upload Theme, select scca-action-theme-0.1.1.zip, install and activate. The theme uses the supplied full-color logo in the delivered ZIP. A custom logo can override it.
4. Open SCCA → Command Center as an administrator. Choose Publish staging samples at the bottom. This publishes five fictional records. Never use this on a public advocacy site. The sample meeting is dated today in Pacific time, so change its date to keep it visible on another day.
5. View the homepage. Leave Donate and Join or renew blank until you have approved HTTPS destinations. Those controls appear only when configured. For a visual rehearsal use https://example.org/donate and https://example.org/join as inert stand-ins, as in the screenshots. They have no working form. No payments or emails are required.
6. If links return 404 after activation, save Settings → Permalinks once and verify the site's rewrite support. Keep page caching off for the first test, especially near a date boundary.

## Try editing

- Use the SCCA menu to create an issue. Add a title, excerpt, body and optional featured image. The river illustration appears when there is no lead photo. Set a descriptive image alt in Media.
- Add an action. In Organizing details below the editor, enter a public HTTPS form link, specific link text, end date and related issue. Select this action on the issue if it should be the main button. The reverse relation alone places it under related work. Never paste scripts, private form URLs or credentials.
- Add a meeting. Use one record per selected agenda item in this version. Enter body name as the title, a summary as the excerpt, date, optional time, agenda title, official source, public annotation and related issue. Check the weekly selection box. Leave an unknown time blank. The weekly list shows selected items from today through Sunday inclusive. Meetings stay visible for their entire local day.
- Pick a lead, date window and section order. Select each of the four sections once. The optional introduction overrides the displayed summary across lead changes. Save and view the site. Restore previous settings reverses one layout change, including support destinations for administrators. This does not undo record edits.
- Pause an action or set yesterday as its last day. Check both the homepage and meeting. The managed action link should disappear. Links inserted manually into body text remain until edited.
- Trash sample records only when finished with sample edits. They are moved to WordPress Trash, including edits. Remove references from real records and clear test destinations separately.

## Architecture and boundaries

The prototype uses a hybrid PHP theme with theme.json and WordPress block editing. The homepage is managed in the plugin. Full Site Editor template customization is outside 0.1.1. No additional form builder or paid extension is required. Campaigns currently use issues and related actions. Manually entered meetings and annotations are available. Automated import, source comparison, separate multi-item weekly editions, conflict handling, future-state previews, structured election guides, native form embeds and Spanish implementation are deferred. Current public and admin strings are English. A full localization pass remains due.

Use a trusted administrator or editor for testing. Additional role mapping, editorial approval gates, metadata revision history, complete translation coverage, mobile accessibility review and cache integration remain open. Date cutoffs operate at end of Pacific day. Use the pause control for earlier closures. Private staff notes are protected metadata and must never contain confidential case data. No private backup contents are required.

## Test record and rollback

Previous 0.1.0 baseline on local WordPress 7.2, PHP 8.4.29, SQLite integration and headless Chromium. Tested source activation on a fresh local installation. PHP lint passed. Both ZIPs passed archive integrity and root checks. Browser checks covered homepage widths 320, 390 and 1366, mobile menu and Escape, five populated archives, meeting detail, a private note absent from public HTML, homepage save/restore and sample removal/recreation. Command Center fit 320 pixels. Additional PHP checks covered weekly selection, valid dates, link protocol and expiry of an action related to a meeting.

Still to verify on staging: ZIP upload through the host UI, actual MySQL/MariaDB behavior, pretty permalinks, editor metadata saves in the host configuration, provider handoffs, real iOS and Android, assistive technology, media replacement, cache boundaries and hosting compatibility. No live forms were submitted.

To roll back, switch to a stock theme then deactivate SCCA Site Core. Records and settings remain in the database. Restore the staging backup to return to a completely clean state.

## Build

With Python 3 and PHP CLI, run `python3 tools/package.py` from the repository root. Output goes to dist. The private test ZIP includes the supplied logo. The repository build can use a local copy at theme/scca-action/logo.webp or a custom logo selected through WordPress. Without a logo it displays SCCA as text.
