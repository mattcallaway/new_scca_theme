# 37 | Connected public experience and Command Center preview

**December 27, 2026 · Site Core and SCCA Action 0.4.0-alpha.1 · Staging review**

This is the first paired build of [Phase 1](35-phase-1-connect-what-we-built.md) and [Phase 2](36-phase-2-redesign-the-public-experience.md). It implements the recommended two-area homepage. The design comparison, restored-site verification, content approvals and launch gates remain open. Nothing has been deployed to either WordPress server by this change.

## Install on gomadr.com

1. Record active versions and take a staging snapshot, especially if the site contains recent editorial changes. Keep the previous two ZIPs available.
2. Under Plugins → Add Plugin → Upload Plugin, choose [scca-site-core-0.4.0-alpha.1.zip](../dist/scca-site-core-0.4.0-alpha.1.zip). Replace the installed version and confirm it is active.
3. Under Appearance → Themes → Add Theme → Upload Theme, choose [scca-action-gomadr-0.4.0-alpha.1.zip](../dist/scca-action-gomadr-0.4.0-alpha.1.zip). Replace the installed theme and confirm SCCA Action is active. Both version screens should read 0.4.0-alpha.1.
4. Clear staging page, object and asset caches. Compare a signed-out window with **SCCA → Command Center → Public preview**. Existing posts, menu assignments, issue tags, editions, dates, images and meeting approvals stay in place. There is no import or database conversion step for an upgrade.
5. Use the host-specific ZIP only on gomadr.com. It carries the existing preview tools and study assets. The [clean theme build](../dist/scca-action-theme-0.4.0-alpha.1.zip) excludes those files. Neither build has production sign-off.

### Rehearse one decision from start to finish

Use the existing fictional week on staging. If the demonstration is already published, go directly to Public preview. Otherwise use Meetings → Activate demo, inspect the proposed changes and confirm. This changes the publication state and tags of the recognized demo records. Run it only on a test site. The week of December 28, 2026 ages out normally. After it passes, use a fresh synthetic edition on a disposable site. Preserve real dates.

- Select **Petaluma** and **Water** and press Preview. Check the effective place, first four positions, counts and explanations. Open View homepage, then the matching hub. The complete demonstration has one Petaluma sitting and two Water items. Additional real records on a restored site can change totals.
- Follow the issue title. The address retains both filters and points at the specific approved agenda section. Check its source, explanation and action. Use the full-meeting link to see the other approved items. Return through the hub. Repeat with Santa Rosa, then compare City of Sonoma with Sonoma County.
- Remove the homepage mark on one test meeting. It should leave the curated queue while remaining discoverable. Restore the mark. Pause it and check that associated public items and explicitly dependent alerts leave discovery. Restore only after verifying the record.
- Use Return demo to drafts after the rehearsal. Confirm in a fresh signed-out request. This is a visibility change. Imported records and assigned terms remain in WordPress.

## Editorial decisions people can control

| Staff task | Where to work | Public consequence |
| --- | --- | --- |
| Choose a regional lead | Command Center → Homepage, feature dates and optional introduction | One eligible priority. A dated news post can be chosen explicitly. A historic event post cannot become an alert just because it was imported recently. |
| Pick a place and issue | Public preview or homepage, then Show updates on the public form | Both dimensions must match the same record. A place comes from the meeting for an agenda item. The item's assigned tags determine its issues. |
| Fix missing coverage | Meetings and Public preview → Meeting checks | Inspect status, watch placement, override, unverified midnight, missing source, approved items, actual tags and outstanding suggestions. Publishing, approving, tagging and promoting remain distinct. |
| Add a meeting-specific alert | Take Action → Organizing details | Supply an HTTPS destination, meaningful link label and final active day. Choose **Only valid for this meeting** when the ask depends on a particular sitting. Select matching jurisdictions and tags. Link the action from the item's relationships for an item-level prompt. |
| Keep a standalone campaign running | Leave the meeting dependency empty on a genuinely independent action | It can stay open through its own inclusive end date. Staff must explicitly bind older meeting-dependent actions. An incoming link alone cannot establish that dependency. |
| Show an ongoing issue | Meeting → Related issue | Eligible background appears apart from the official agenda. A filtered view also requires a matching issue. |
| Credit a partner | Link the partner, then approve public credit on the issue, alert or agenda item | The filtered homepage can name a public partner with a link to the specific work. Existing internal links alone do not enable that placement. Recheck approval after editing relationships. |
| Correct a suspicious time | Meeting or event → Organizing details | Missing or unverified 00:00 becomes “Time to be confirmed” and sorts after known times that day. Confirm a real midnight start explicitly. This does not rewrite the external calendar. |
| Restore a missing article | Edit the original post and assign SCCA locations and Issue tags | Its original date and permalink are retained. Untagged posts remain in general news. No title matching or bulk backfill is performed. |

**Important behavior change.** Check every existing alert before judging the ten-place demo. An open alert now requires a published, accessible record with a valid end date and HTTPS destination. The end date is inclusive in Pacific time. A valid URL format cannot establish approval, correct ownership or a successful handoff. Review the target manually. Earlier same-day cutoffs still need staff intervention.

## Design and engineering decisions

| Plan area | Behavior in this build | Remaining boundary |
| --- | --- | --- |
| Phase 1 §§3–5, selection | [Site Core selection](../plugins/scca-site-core/selection.php) and [activity](../plugins/scca-site-core/activity.php) assemble eligible records for home, hubs and preview. Full GET requests synchronize the page. Reset and broader links are explicit. Unknown values, arrays and repeated keys fail closed. | No background panel swap. Requests send cache controls. Confirm proxy behavior and full-volume query cost. |
| Phase 1 §§6–8, meetings | Four chronological marked occurrences, a single representative item per row, additional-item counts, source and detail links, grouped approved sections, and direct anchors. A matching parent and child do not produce duplicate discovery entries. [Detail routing](../plugins/scca-site-core/display.php) suppresses active instructions on inactive records. | No automatic occurrence reconciliation. The government calendar, editorial calendar and archive stay separate. A missing feed cannot cancel an occurrence. |
| Phase 1 §§8–11, desk and handoffs | Read-only preview uses the visitor's selection, with editor-only reasons, links and alert checks. Current fields, draft-first uploader, review workflow and original menu data are retained. | Alerts without a declared dependency need editorial review. Inspect legacy bodies and redirects. No new CRM submission, scraping or transaction code. |
| Phase 2 §§4–7, orientation | [Homepage and navigation](../theme/scca-action/public.php) present Take Action, Meetings, Issues, Campaigns, Get Involved and About, with separate submenu buttons, search and available support links. The lead and finder precede a full-width schedule. | Menu labels are grouped heuristically from the assigned menu. This does not repair stored URLs. Duplicate titles, builder links and ambiguous labels require route review. |
| Phase 2 §§8–9, participation | Regional priority and lower sections respect existing controls. A distinct action ending within seven days may receive the notice strip. A changed or cancelled featured meeting takes priority there. Scoped results favor an eligible alert, then upcoming activity and dated context. Hubs paginate by ten. | Seven days is a provisional presentation choice. Actual provider status and real-world urgency require editorial confirmation. Custom legacy pages retain their existing bodies. |
| Phase 2 §§10–13, identity | [Public styles](../theme/scca-action/public.css) retain the SCCA wordmark, Georgia headings, green, restrained rust, printed schedule rules and visible focus. A relevant photograph can sit beside the explanation on wide screens. On phones the priority and finder precede meetings, with a selected scope first and optional media later. No new font, tracking script or generated image. | Existing approved study imagery is staging-only. Confirm attribution and alternative text before launch. English only. String extraction, expansion testing and Spanish editorial workflow remain future work. |

**Why this composition.** Someone arriving from the weekly email should be able to check a decision, find the official source and act without reading an entire edition. Someone arriving through the front door should also see SCCA's regional work and membership path. The nearby finder and full-width schedule make both tasks visible. The meeting-first alternative in document 36 remains a comparison for the staff trial. This release makes no claim about which design users prefer.

## Verification log

Local rehearsal on December 27, 2026. WordPress 7.2, SQLite, PHP 7.4.33 and 8.4.29. Isolated data and disabled outbound mail and external WordPress HTTP. The browser used Chromium and loopback HTTP with external requests blocked. No live forms were submitted. Results are observations of the alpha, not a complete pass of the two acceptance matrices.

| Status | Check and evidence |
| --- | --- |
| PASS | Built and linted clean packages. Release checks verified ZIP roots, required files and source byte parity. Staging packaging checked the hostname restriction and study assets. Installed the matched staging ZIPs into a fresh local WordPress site. |
| PASS | On each PHP runtime, 25 organizing, 20 activity, 15 desk and 32 companion assertions, plus homepage selection and [connected checks](../tests/check-connected.php). Companion tests used the private November weekly section and December event data in isolation. |
| PASS | The synthetic suite exercised all 90 homepage intersections, a separate Santa Rosa action, two matching children per sitting, hidden-text sentinel, invalid query keys, a cancelled dependency, partner approval and scoped detail. |
| PASS | Separate PHP 7.4 rehearsal of the original all-jurisdictions JSON through the importer and desk functions. 81 new plan entries, 70 records in demo activation, ten meetings and sixty items, exactly two matches in each of 90 pairs. Return to drafts covered 70 records. A fresh request reported zero public meetings on that isolated site. |
| PASS | Chromium on PHP 7.4 measured homepage scroll width equal to viewport at 320, 390, 768, 1024, 1280 and 1440 CSS pixels. Inspected a 390px admin preview, 320px menu and hub, 390px filtered home and item target, and desktop and phone lead media using a local host simulation. |
| PASS | [Browser checks](../tests/check-connected-browser.py) exercised Petaluma + Water, scoped detail, Back and Forward, invalid repeated keys and second hub page with scripts on and off. Escape closed submenu and menu with scripts on. The invalid selection response carried no-store and private headers. |
| NOT TESTED | Real restored database and calendar plugin, server caches, production PHP, PHP 7.2, MySQL performance, device and screen-reader matrix, actual redirects, donation and provider completion, and staff or visitor preference. |

For repeatable tests use a fresh local WordPress install with both packages active, an administrator and no preexisting SCCA data. Run PHP checks only with `WP_ENVIRONMENT_TYPE=local` and `SCCA_DISPOSABLE=yes`. Pass the absolute local `wp-load.php` path to each integration test. The standalone home test takes no arguments. The companion test also takes the two private fixture paths. Use a separate fresh site for the browser harness. Run the connected test once with `--leave-local`, serve the installation at `http://127.0.0.1:8126/` and run the Python browser test with Playwright and Chromium available. The optional `SCCA_CHROME` variable selects an existing Chromium executable. Destroy the fixture site when done. Never run these fixtures on gomadr.com or production.

## Remaining plan and release gates

| Order | Suggested owner and issue | Exit evidence |
| --- | --- | --- |
| 1 | Site administrator and content lead · [#2 inherited routes](https://github.com/mattcallaway/new_scca_theme/issues/2) | Recheck the reported Plastic Turf misdirection first. Record each legacy destination and final host, including donor, join, RSVP and calendar links. Resolve ambiguous menu placement. |
| 2 | Weekly editor and calendar maintainer · [#3 calendar](https://github.com/mattcallaway/new_scca_theme/issues/3) | Explain each December watch discrepancy, validate suspect times, prove two-session separation and document any safe bridge to the calendar. |
| 3 | Site Core maintainer · [#6 lifecycle](https://github.com/mattcallaway/new_scca_theme/issues/6) | Audit existing alert bindings, historic embeds, search, feeds, public APIs, sitemap and cache boundaries. Benchmark full archive queries. Demonstrate expiry, corrections and recovery without stale actions. |
| 4 | Organizing staff and design reviewer · [#5 editorial trial](https://github.com/mattcallaway/new_scca_theme/issues/5) | Compare both Phase 2 studies and the old hybrid on the same tasks. Approve real copy, image rights, partner wording and a staff training example. |
| 5 | QA lead and host administrator · [#4 acceptance](https://github.com/mattcallaway/new_scca_theme/issues/4) | Complete both matrices on restored staging, including mobile assistive technology, zoom, real cache behavior, confirmed server versions and rollback. Record unresolved failures and obtain launch approval separately. |

Stop a rollout for private material, a wrong agency or provider, closed participation still offered, inaccessible navigation or scope mixing. Preserve the failing URL and a redacted reproduction. For staging reversal restore the [prior theme](../dist/scca-action-gomadr-0.3.0-alpha.1.13.zip) first and [prior plugin](../dist/scca-site-core-0.3.0-alpha.4.zip) second, then clear caches. Prior code ignores the new dependency and attribution settings. Pause affected records before downgrading. Restore a database snapshot only if an editorial or import change must be reversed and preserve subsequent work.

## Artifact checksums

| Build | SHA-256 |
| --- | --- |
| Site Core | `0750cba3e2d7a1a94690984181ba60960f7d5e4708b99f741ff042be275e927e` |
| gomadr.com theme | `b6f5272e26f9c7c8d78547f7627acceb04cc58b271229bc9530093a2c623ae54` |
| Clean theme | `730f46aa6818d4fdb1f39cc4ab224f8f398691dd2543e6e6587ac9eccf85e5be` |
