# Hybrid 0.2.0 • gomadr.com test guide

Back up the staging database and uploads. Keep staging private. Upload [Site Core](../dist/scca-site-core-0.2.0.zip) via Plugins → Add New → Upload Plugin, then [SCCA Action](../dist/scca-action-theme-0.2.0.zip) via Appearance → Themes → Add New → Upload Theme. Replace older copies and verify both active. Clear caches. If archive links return 404, save Settings → Permalinks.

## Start with the populated design

In SCCA → Command Center, use **Install hybrid starter content** once as administrator. This publishes real content on the current installation. It creates seven pages, three linked news posts, one action, three calendar entries and 16 media attachments on a clean install. The 107-entry news index links to the original site. This is not a full migration. The acknowledgment links to the original map. No payment, signup or email forms are installed. Standard WordPress publishing hooks and connected services may run. Disable outbound syndication on staging.

Previously imported IDs and matching slugs are skipped. Existing homepage choices can take precedence. There is no bulk removal button for this import. Restore the backup to undo published content and media. Restore previous layout in Command Center affects settings only. Old demonstration records from 0.1.1 have a separate removal control. Review any edits to them first.

## Staff guide

- Choose a lead and optional dates. Clear the summary override to use the excerpt. Change titles, text, excerpts and featured images in Pages, Posts or SCCA records. Use SCCA homepage links for the label and HTTPS destinations. A headline can point to an original article. Clear its destination to use the local post.
- Select an action and organizing page. Set the last active day and pause switch on an action in Organizing details. A blank slot can fall back to a current action or coalition.
- For meetings enter a Pacific date, optional time, agency, agenda item, URL and public explanation. Check Show in upcoming decisions. The first four marked dates from today onward appear. Confirm any actual votes against an official agenda. The supplied Santa Rosa dates are calendar entries only. February was omitted because the special meeting date is unresolved. Dates [come from the city calendar](https://www.srcity.org/DocumentCenter/View/50959/2027-CC-Meeting-Calendar_FINAL).
- New posts feed News. The legacy index is editable in Pages → News. Its filter searches the imported index. Recent local stories appear separately. Change directory pages and labels under SCCA. Use Appearance → Menus for primary navigation and the custom logo setting for branding. Administrators can add approved HTTPS membership and donation links.
- Save homepage after editing. Turn off public Lorem ipsum before sharing publicly. The toggle controls empty homepage areas, empty page bodies and archives without writing filler into posts. It does not create fictitious events or populate missing facts. Recheck calendar dates and assignments before launch.

## Verification

Local WordPress 7.2, PHP 8.4.29, SQLite. PHP lint, packaging, clean activation, repeated import, settings toggle, archive filtering and four homepage widths tested. No outbound email test, remote installation, production PHP parity or MySQL test. [Provenance](../design/review/sources.json) covers the SCCA imagery. The organizing image combines existing portraits. No generated illustrations. Earlier prototypes are historical.

SHA-256

- Plugin e454d12f4881baf56c507d4d5b68c6aa8d97d1f54e079bbabb015da9e57c8ecc
- Theme 5217f73bc8528bd021d2a42f58765a0e5c46a70717dd92416ce35c3a3d39d9c6
