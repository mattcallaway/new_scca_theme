# SCCA Action and Site Core | Developer handoff

**December 27, 2026 · Staging prototype 0.1.1 · Documentation-only handoff**

This guide is for a developer or AI coding agent taking over the [Sonoma County Conservation Action WordPress project](https://github.com/mattcallaway/new_scca_theme). The code baseline reviewed here is [d843fedd](https://github.com/mattcallaway/new_scca_theme/commit/d843fedd43b22e3d8e85388baa1012eacc977e02). Compare that revision with the current branch before work. Preserve subsequent changes. This handoff adds no template, package, plugin update or server change.

## 1. Read this before making changes

| Decision | What the next person must do |
|---|---|
| **No AI-generated images anywhere** | Apply this to final artwork, drafts, demos, stock selections, placeholders, generated illustrations, SVG artwork, backgrounds, textures and icons. A different file format or generation tool does not change the rule. See section 3 for an existing exception that needs correction. |
| **Confirm PHP on the actual production host before finalizing the release** | The test installation reported PHP 7.4.33. The owner expects a newer production runtime. Production PHP is **unknown**. Record it privately, test parity and decide the final supported minimum from evidence. See section 9. |
| Scope | Development has begun. The current request is a handoff only. The latest released theme and plugin remain 0.1.1. No production migration, activation, DNS work or real submissions are authorized by this document. |
| Public purpose | Help Sonoma County residents understand local environmental decisions, take action, join coalition work and sustain a member-supported organization. News serves those tasks. |
| Audience and access | Design for phones first, including staff work, meeting links, donations and external forms. Preserve desktop efficiency and keyboard access. |
| Language | English for the first release. Plan for Spanish from the start. Defer translations, multilingual plugins, alternate routes and language controls. |

These instructions supersede earlier design suggestions that allowed generated artwork or treated the staging PHP floor as a final decision. Earlier documents mix proposals and implementation. Inspect the actual code and test results before describing a capability as shipped.

### Start here in a new session

1. Read this file, [AGENTS.md](AGENTS.md), [DESIGN.md](DESIGN.md), [the technical map](docs/11-technical-map.md) and [the staging guide](docs/13-staging-0.1.0.md). The staging guide retains its original filename.
2. Inspect the working tree, current branch and latest commits. Record the exact revision, active package versions and target environment. Keep any local work intact.
3. Establish whether the 0.1.1 pair has actually been installed at gomadr.com. There is no confirmed successful host installation in the handoff record. Do not infer deployment from commits, a local screenshot or the existence of ZIP files.
4. If the next assignment is implementation, start with the outstanding image-policy correction and a repeatable staging baseline. If it is review only, document differences without changing the site.
5. Before proposing new dependencies, identify the staff task the current implementation cannot perform. Examine the smallest solution and the cost of retaining it through future theme changes.

## 2. Environments, ownership and release history

| Location | Purpose | Evidence and boundaries |
|---|---|---|
| [scconservationaction.org](https://scconservationaction.org/) | Production | Existing public site and historical URLs. A backup informed discovery. Current runtime, configuration and restore readiness need fresh confirmation. |
| [gomadr.com](https://gomadr.com/) | User-managed test server | Intended for a fresh WordPress installation. The theme upload failed on 0.1.0 because of its PHP 8.1 requirement. Verify the domain before any authorized changes. Keep this environment access-restricted and free of real supporter records. |
| GitHub main branch | Public source and sanitized planning history | Keep private backups, configuration details, diagnostic output, CRM records, credentials and unpublished organizational information outside Git. |
| Local disposable WordPress | Development and repeatable checks | SQLite was used for prior smoke tests. Rehearse with the production database family, cache and web server before launch. |

- [0.1.0 foundation](https://github.com/mattcallaway/new_scca_theme/commit/b1156112f0093e24931fe830ba0c187be671f304) introduced the theme, plugin and test workflow. Its PHP minimum blocked installation on the staging host.
- [0.1.1 compatibility release](https://github.com/mattcallaway/new_scca_theme/commit/d843fedd43b22e3d8e85388baa1012eacc977e02) removed incompatible arrow functions, match expressions and string helper usage. Both packages declare PHP 7.2.24 and WordPress 6.6 minimums. WordPress core and other dependencies may impose higher minimums. No data migration accompanied that fix.
- Existing installation files are `scca-site-core-0.1.1.zip` and `scca-action-theme-0.1.1.zip`. Earlier screenshots include sample records and an obsolete image treatment. Treat them as historical test evidence.

## 3. Brand, photography and the outstanding image issue

The selected direction is contemporary environmental advocacy. Preserve the recognizable SCCA leaf wordmark, strong green identity, specific local context, clear typography and visible action paths. Use dates, headings and spacing to separate tasks. Avoid automatic carousels, imitation newspaper layouts, interchangeable icon cards and invented impact claims. The original newsletters are useful for how they connect an issue to a meeting, an event or member support. Do not republish old appeals or assume permission to reuse every photograph.

**Known conflict in 0.1.1.** The prior assistant created `theme/scca-action/river.svg`. The front-page template displays it when the lead lacks a featured image. The existing ZIP includes it. The owner has since ruled out all AI-generated imagery. Do not approve the current visual fallback for release. It remains in the historical code because this turn requested documentation only.

At the next authorized code change, address the entire chain together.

- Remove the fallback reference from `front-page.php`, retire the asset and check `style.css` for an empty media column. Without approved media, use a comfortable text width and keep the action and weekly route early in the page.
- Review `tools/package.py` for what gets bundled. Change `tests/check-release.py`, which currently **requires** the old SVG. Inspect the final ZIP, cached pages, sample records and screenshots for residual references. Review other visual assets for provenance too.
- Keep the supplied logo separate from generated artwork. The earlier delivered ZIP included the high-resolution WebP. Git ignores `theme/scca-action/logo.webp`. A clean checkout needs the approved local file or a WordPress custom logo. Text is the fallback. Do not recreate the logo. Check legibility at 320 pixels.
- Prefer original SCCA field photography, approved partner media or human-created artwork with verified permission. For each asset record creator, source, usage rights, consent where relevant, credit, alt text, crop and approval. If origin is unclear, leave the space image-free. Do not use generative fill or synthetic reconstruction to solve a crop.
- Check the lead with no record, no photo, a missing attachment, a real portrait, a wide photo and a long title. Confirm no horizontal overflow or hidden controls, and repeat with keyboard and screen reader. Capture new test evidence without the old art.

The darker sampled logo green is approximately `#116C36`. The brighter `#00993C` is an accent candidate. Recheck contrast in actual states. See [brand and language plan](docs/12-brand-and-language-plan.md) and [design review](docs/06-design-research-and-review.md).

## 4. Code map and division of responsibility

The current theme uses PHP templates and theme.json with the block editor. The earlier full block theme proposal was not implemented. Staff change the homepage in the plugin. Preserve that boundary so a future visual redesign does not strand records.

| File | Where to look |
|---|---|
| [front-page.php](theme/scca-action/front-page.php) | Lead choice, feature window, weekly selection, ordered modules, support links and optional static-page content |
| [functions.php](theme/scca-action/functions.php) | Theme support, navigation, excerpts, support links and record rows |
| [header.php](theme/scca-action/header.php), [footer.php](theme/scca-action/footer.php), [menu.js](theme/scca-action/menu.js) | Logo, primary links, search, keyboard interaction and support routes |
| [index.php](theme/scca-action/index.php), [style.css](theme/scca-action/style.css), [theme.json](theme/scca-action/theme.json) | Generic single/archive/search rendering, date browsing, typography, spacing and breakpoints |
| [scca-site-core.php](plugins/scca-site-core/scca-site-core.php) | Registration, eligibility, date rules, field definitions, relationship pickers and save handling |
| [admin.php](plugins/scca-site-core/admin.php) | Command Center, homepage options, one-step restore and staging sample creation/removal |
| [display.php](plugins/scca-site-core/display.php) | Public details, related links, CTA selection, past/upcoming archive filtering and demo labels |
| [Build script](tools/package.py) and [archive checks](tests/check-release.py) | ZIP roots, versioned filenames, lint, expected members and theme settings |

### Current data model

| Record | What works now | Important limit |
|---|---|---|
| `scca_issue` | Durable issue page with related work and optional primary action | Campaigns share this model for now |
| `scca_action` | Purpose, managed HTTPS destination, label, last active date and pause control | No centralized form library, timed cutoff or submission tracking |
| `scca_meeting` | Manually entered date, time, location, watch flag, item, agenda URL and public explanation | One item per record. No automatic ingestion or independent edition records |
| `scca_event` | Date, optional time, place, action, issue and partner connections | No recurring event engine or automatic RSVP synchronization |
| `scca_partner` | Profile and links to associated work | Relationship roles and approval history still need design |

Settings live in `scca_config`, `scca_previous` and `scca_samples`. Per-record fields use the `_scca_` prefix. A leading underscore alone does not establish confidentiality. Keep sensitive material outside the prototype. Test staff-only data against every output surface before relying on it. Records use ordinary WordPress posts and metadata. The legacy calendar database is a separate migration concern.

## 5. Staff walkthrough and behavior to preserve

Use this walkthrough on an authorized, isolated test installation. Never seed fictional content into production.

1. Install Site Core first, then SCCA Action. Set the site timezone to Los Angeles. Keep Settings → Reading on latest posts for the first pass. Check the front page, menus and permalink routing before importing anything.
2. Open **SCCA → Command Center**. Administrators can publish five fictional records for testing. The sample meeting uses the day the samples were created. Move it to the test week if reopening the site later. Removing samples trashes those posts including staff edits. Check for lingering references and remove temporary support URLs separately.
3. Give an issue a concise title, an excerpt and a clear explanation. Create an action and connect it to the issue. Select the action on the issue to make it the primary button. The reverse association alone can surface related work without making it the primary CTA. A record’s own direct link takes priority over a related action.
4. Add a meeting with the official body, exact agenda item, official source, public summary, why it matters and verified participation instructions. Leave unknown time blank. Select the weekly checkbox. Keep internal follow-up separate from public text.
5. Choose a lead, optional start and end dates, homepage introduction and four section positions. The introduction overrides the active record’s summary and persists through lead changes. Clear it when record-specific copy is desired. The automatic lead selects an active issue. Verify fallback behavior when the scheduled lead is itself the newest issue.
6. Save and inspect the public result signed out. Check the issue, meeting and action in both directions. Pause the action, test a past date and confirm managed links close everywhere. Manually pasted body links require their own review. Restore previous homepage settings only reverses the last settings change. It cannot restore deleted content or arbitrary record history.
7. Configure verified Donate and Join/Renew HTTPS destinations using an administrator account. Blank destinations hide their controls. Confirm that the recipient, purpose, consent and confirmation are correct. Keep SCCA and affiliated entities distinct. Use provider-approved test flows only.

**Time semantics.** The current code uses America/Los_Angeles. The weekly list includes selected records from today through Sunday, including earlier meetings on the current day. It does not retain earlier days of the week on the homepage. Last active dates are inclusive through the local day. Staff must pause an action manually for an earlier cutoff. Treat exact deadlines, full-week historical context and cached-state invalidation as open work.

**Administrative scope.** The current screen exposes add links, a featured picker, date window, introduction, section order, support URLs, recent records, samples and one-step settings restore. It does not yet provide full placement revisions, future-state preview, inline import comparison, a review inbox or complete role-specific workflows. Recheck capabilities for contributors, editors and administrators. Separate permission to edit a record from permission to change payment destinations or manage imports.

## 6. Government meetings and editorial workflow

The highest-risk data work is meeting accuracy. Use the [sanitized backup findings](docs/08-backup-audit-and-meeting-renewal.md) for context. The snapshot had 480 legacy rows, 349 storing midnight, and 75 labeled Sonoma pointing to a county source. The last saved dates for Santa Rosa and the county-linked set were in December 2025. None of the snapshot rows extended beyond December 25, 2026. These historical counts cannot establish present coverage, cancellations or actual start times.

### Proposed import design

1. Maintain a private source register for the county, nine cities and any additional bodies in scope. Record body, jurisdiction, official URL, feed format, owner, coverage, last attempt, last success and latest usable record. Differentiate a stale feed, no scheduled meetings, an unavailable source and a week staff have not reviewed.
2. Inspect the existing manual and RSS workflows privately. Normalize one input format first and use the same validation for staff entry. Run a dry comparison with a few verified meetings before importing a historical batch. Keep old and new automated writers from running against the same records at once.
3. Match a source and stable event identifier. When missing, use body, official link and time as evidence and queue uncertainty for staff. Preserve a mapping from every old ID to its confirmed target or unresolved disposition. Preserve dated corrections and old links.
4. Separate date-only, verified time, unknown date and an actual midnight start. Reject invalid dates for review. Never substitute the import clock. If an event disappears, investigate it. Retain confirmed cancellations and reschedules explicitly.
5. Store source revisions separately from per-field staff corrections, public annotations and private notes. An unchanged source must leave edits intact. Update independent fields without replacing the entire record. On conflict show old source, new source and current public value. Offer keep correction, adopt source or enter a verified replacement. Record reviewer, evidence and time.
6. Suspend affected directions, registration or advocacy links if a material conflict makes them unsafe to use. Show an appropriate change notice, preserve the official source and leave unrelated actions active. Refresh all affected caches and keep historic item links intact.
7. Split meetings from individual agenda items when the model is ready. Give each selected item a durable link and allow a weekly edition to order references independently of calendar chronology. Keep the comprehensive calendar distinct from SCCA’s selections. A resident following an old email should see the current correction and its date.
8. Reuse approved public copy and links for email preparation. Keep private notes, merge fields, subscriber information and internal research outside public output. No automatic mailing or unreviewed publication.

**First proof case.** Create a meeting with two agenda items and feature the sixth meeting in a populated week. Correct an unknown start to 6 p.m., then simulate a revision to 5 p.m. Confirm only the disputed field needs attention, the annotation survives and a private reminder never appears. Resolve the new time, repeat the import, then cancel the meeting. Check the homepage, email link, issue, event archive, relevant actions and cached responses at each step.

## 7. Forms, content migration and dependencies

- EveryAction remains responsible for supported advocacy, RSVP, member and contribution transactions. The current plugin accepts direct HTTPS links. A valid-looking URL does not establish ownership. Future work includes approved destination records, role controls, review dates, purpose, expiry, visible fallbacks and accessible embeds where supported. Never store payment details or duplicate the CRM in WordPress.
- The backup review found 120 published pages and 143 published posts. Of 31 empty standard bodies, 26 had matching builder layouts, including the front page and government calendar. Compare the rendered page, builder sections, ordinary body, shortcodes, menus, assets and calls to action before mapping any route. Empty body alone is insufficient evidence for deletion.
- Media uploads were omitted from the backup. Obtain approved assets and verify provenance before migration. Review existing media for the image rule. Keep a private URL inventory, redirect decisions, missing media, test evidence and rollback mapping.
- Preserve public links from past newsletters, donation appeals, elections and time-sensitive campaigns. Verify canonical URLs, internal links, old calendar routes, search, form destinations, archive labels and error pages.
- ACF, The Events Calendar, Action Scheduler and Redirection are candidates in the technical plan. The 0.1.1 prototype requires none of them. Inventory what the host already supplies. Add a dependency only after documenting a concrete requirement, an owner, ongoing cost and an exit path.

## 8. Local build, testing and evidence

From the repository root, with Python 3 and PHP CLI available, the current release workflow is:

```sh
git status --short
git log -1 --oneline
python3 tools/package.py
python3 tests/check-release.py
```

The package script accepts an optional output directory and a PHP executable through the PHP environment variable. The check script expects dist. Review both scripts when bumping versions. They currently include the old artwork in the expected build. Passing the existing archive tests does not establish compliance with the new image rule.

| Evidence | What was established |
|---|---|
| 0.1.0 local baseline | Chromium checks at 320, 390 and 1366 pixels, menu and Escape, five archives, selected meeting detail, settings save/restore, sample removal and recreation. Browser runs used local SQLite |
| 0.1.1 compatibility | Extracted packages activated on local WordPress 6.6.2 with PHP 7.2.24 and WordPress 7.2 with PHP 7.4.33. Public route checks also ran with WordPress 6.6.2 on PHP 7.4.33 |
| 0.1.1 functional checks | Weekly selection, expired related action, staff note storage and absence from the tested public HTML, basic date and HTTPS validation |
| Outstanding | Actual staging installation, current production parity, MySQL/MariaDB, pretty links, role testing, editor field persistence, provider confirmations, physical devices, screen reader, cache expiry and full restore rehearsal |

For each next build record commit, ZIP versions, environment, test steps, expected and actual outcome, evidence and unresolved risks. Distinguish passed, failed and untested. Never carry a pass forward to a different package without identifying the original test baseline.

### Regression checklist

- [ ] Activate plugin then theme on a clean installation. Test standalone theme fallback, plugin deactivation and reactivation. Recheck stored records and navigation.
- [ ] Verify empty home, active lead, future lead, overlapping dates, expired lead, missing media, long titles and all sections empty. Confirm weekly and donation access.
- [ ] On phones and desktop, create, edit, pause, unpause, trash and restore records. Test simultaneous edits and failed saves. Verify permissions and no accidental publication of unrelated drafts.
- [ ] Check today, Sunday to Monday, daylight saving transitions, unknown time, genuine midnight, cancellation and a cutoff earlier than end of day.
- [ ] Test privacy using signed-out HTML, search, feeds, REST responses, preview links, caches, exports and email copy. Use fictional markers only.
- [ ] Check narrow widths, large text, keyboard-only use, visible focus, screen reader labels, form errors, slow connections, real mobile browsers and external handoffs.
- [ ] Rehearse with and without caches. Verify deadlines after a cache hit, not just after an administrator refresh. Check for stale links and duplicate import jobs.
- [ ] Verify source-controlled files, release ZIPs, demonstration fixtures and screenshots against the absolute image rule.

## 9. Required final-release PHP confirmation

**Leave the production target open until verified.** The test server may be antiquated. Treat the owner’s expectation of a current PHP release as a hypothesis. Do not automatically carry the staging minimum into the final build or increase it based on an assumption.

| Check | Record privately before final packaging |
|---|---|
| Active production runtime | Date, responsible reviewer, correct domain, PHP version serving WordPress, WordPress version and host-selected runtime. Compare Tools → Site Health → Info → Server with the hosting panel. Resolve discrepancies |
| Other runtimes | PHP used by scheduled workers and WP-CLI, if applicable. A shell version may differ from the web runtime |
| Compatibility | Theme, Site Core, WordPress, active plugins, extensions, database, mail, cache and scheduled jobs. Recheck current [WordPress requirements](https://wordpress.org/about/requirements/) and [PHP support status](https://www.php.net/supported-versions.php) at decision time |
| Representative rehearsal | Test the actual release ZIPs in a private production-like environment under the confirmed web runtime. Include activation, editor saves, form handoffs, scheduled work, cache expiry, error logging and rollback |
| Final decision | Record the supported minimum, why it was chosen, evidence, any temporary legacy testing needs, owner and date. Update both package headers, build checks, test matrix, release notes and installation guide consistently |

Keep unsupported PHP confined to isolated compatibility testing. If production is also on an unsupported branch, plan a separately approved host upgrade and repeat the rehearsal. Do not change server settings, downgrade production or publish sensitive environment inventories as part of a documentation update.

## 10. Suggested sequence and exit criteria

1. **Resolve the visual policy issue** during the next authorized implementation. Complete the text-only and approved-photo paths, asset review and package checks before issuing a successor build.
2. **Establish the staging baseline.** Confirm installation status, test the Command Center with an organizer on a phone and record the largest publishing obstacles.
3. **Prove meeting accuracy end to end.** Start with one verified source and the conflict scenario above. Expand source coverage only once repeat imports, manual fallback and correction preservation are demonstrated.
4. **Complete public workflows.** Add stable weekly editions, partner attribution, reusable form destinations, verified membership paths and mobile editing improvements. Plan translation-ready labels and shared facts while keeping this release English-only.
5. **Rehearse migration and final release.** Verify production PHP, media rights, URL parity, backups and restore. Use a protected clone. Test the final packages and establish rollback ownership. Production rollout remains a separate decision.

A theme switch can restore the previous appearance, but it cannot undo imported data or restore overwritten settings. Retain a verified database and media backup. Document how to stop scheduled writers, restore previous code and data, purge caches and check critical routes. Keep prior valid links functioning throughout.

## Reference index

- [Public discovery](docs/01-current-site-audit.md), [information architecture](docs/02-information-architecture.md), [experience design](docs/03-experience-design.md)
- [Technical architecture](docs/04-technical-architecture.md), [decisions and roadmap](docs/05-roadmap-and-decisions.md), [design research](docs/06-design-research-and-review.md)
- [Organizing hub](docs/07-organizing-hub-and-action-modules.md), [backup audit](docs/08-backup-audit-and-meeting-renewal.md), [Command Center](docs/09-wordpress-command-center.md)
- [Mobile acceptance](docs/10-mobile-first.md), [technical map](docs/11-technical-map.md), [brand and language](docs/12-brand-and-language-plan.md), [staging guide](docs/13-staging-0.1.0.md)
- [Release history](CHANGELOG.md), [design contract](DESIGN.md), [project instructions](AGENTS.md)

When handing off again, record what actually changed, the exact commit tested, open defects, what remains private and the next concrete task. Do not infer that a proposal, previous approval to develop or a successful local test permits deployment.
