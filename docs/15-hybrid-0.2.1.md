# Hybrid 0.2.1 • staging recovery

[Site Core ZIP](../dist/scca-site-core-0.2.1.zip) · [Theme ZIP](../dist/scca-action-theme-0.2.1.zip) · [Content and editing guide](14-hybrid-0.2.0.md)

## If restoring UpdraftPlus

Back up staging files and database separately first. Run the migration on a protected test installation. Keep outgoing email, campaign integrations and scheduled writers isolated. Do not run an import during restoration. A database restore may replace users, settings, activation choices and starter records. Complete it before installing this pair. Confirm the destination URL and admin access. Use [Updraft's migration search and replace](https://teamupdraft.com/docs/updraftplus/migration/explanations/search-and-replace-site-location-explained/) where available. Do not do raw SQL replacements on serialized settings. Review media, old URLs, builder pages, menus, forms, redirects and permalink settings. Keep the backup private.

This importer only handles bundled starter content. It never imports an Updraft archive, changes home/siteurl or performs global replacements. It shows the site, WordPress and media URLs so staff can identify configuration problems. Links to original SCCA articles intentionally point to the source until full stories are migrated. Do not rewrite these to nonexistent pages. Existing restored content can be selected directly without seeding.

## Test 0.2.1

1. Upload Site Core under Plugins and SCCA Action under Appearance → Themes. Replace previous copies, activate both, clear staging caches.
2. Open SCCA → Command Center as administrator. Confirm the destination and check the published totals. On a restored site assign published pages in Homepage first. Review before publishing any starter data.
3. On a clean staging site save any pending edits, then select Start / recheck import. Leave the tab open. Pause after any request and reload to Resume. Processing stops if the tab closes. There is no background worker.
4. Check the item report. A clean run checks 16 JPEG assets and 14 published records. 30 checked does not imply 30 successful. Address any errors, then start a recheck. After a timeout reload first. A stale lock expires after three minutes. Check PHP logs and admin AJAX access for repeated network failures.
5. Reload before editing homepage settings. Public Lorem ipsum is enabled by initial setup. Disable it when no longer needed. Review as a signed-out visitor. The calendar lists scheduled meetings, not confirmed votes.

The 0.2.0 single request could abort before the first page if a media operation failed. This was reproduced as a failure mode, not diagnosed on the host. Version 0.2.1 processes one item per authenticated request. It retains the old ID maps and protects matching slugs and page/post titles. Existing private or draft matches are flagged. Edited bodies and existing featured images are never rewritten. If an already published page has broken embedded URLs, repair it separately. Check for similarly named or nested pages before seeding. No bulk undo. Restore the snapshot for rollback.

## QA

Local WordPress 7.2 with PHP 8.4.29 and SQLite. Tested upgrade over populated 0.2.0, browser login, pause/reload/resume, settings save, 107 archive headings and filtering, five directory links, 320/390/880/1440 homepage widths, duplicate cursor rejection, simulated image failure with dependent item and successful recheck preserving the other 13 records. No gomadr.com admin access, restored production database or PHP 7.4 test. Images use the existing SCCA source collection converted to JPEG for starter uploads. The theme logo remains WebP.

SHA-256

- Plugin 3a4913333e706626993b23bc7d2cff6bd82a86037c7e5171f16a94b22540c34d
- Theme 3d40c62f1b3c42b36251ee3022d347d64a8b1d9fa174e0cb659d7068ee541752
