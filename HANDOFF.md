# Sonoma County Conservation Action | WordPress handoff

## Staging · 0.3.0-alpha.1.10 · December 27, 2026

[What works, dead ends and next steps](docs/23-alpha-hybrid.md) · [Deferred production cutover](docs/24-cutover.md)

Theme alpha.1.10 is on staging with Site Core 0.2.1. The hybrid uses host-bound preview content, the approved logo and an expandable weekly list. No production deployment. Earlier entries below describe historical baselines.


**Start with the restored installation.** All 120 published pages and 143 posts match the original by ID and slug. The most urgent work is to let the SCCA theme own the header and footer while preserving older page-builder content and participation forms. Do not rerun the starter importer as a substitute for restoration. Do not deactivate Nimble globally or repeat a blanket domain replacement.

[Restore audit](docs/16-restored-site-audit.md) · [Public inventory, 263 rows](docs/audit-2026-12-27/public-record-checks.csv) · [Open work and verification](docs/17-recovery-plan.md) · [Hybrid visual target](design/hybrid/README.md) · [Install guide](docs/15-hybrid-0.2.1.md)

## 1. Where the project stands

| Surface | Current knowledge |
|---|---|
| [Original public site](https://scconservationaction.org/) | Reference for original routes, Customizr/Nimble placements, source wording, images and approved workflows. Preserve it |
| [Staging](https://gomadr.com/) | Owner reported Updraft restoration and 0.2.1 installation. Signed-out HTML showed SCCA theme assets at 0.2.1 and the hybrid inside Nimble markup. Publicly reachable during the audit. Treat as public until access restrictions are confirmed |
| [Code baseline](https://github.com/mattcallaway/new_scca_theme/commit/457e5943444d1d40d924cb282d18830bfc084223) | Latest implementation checked for this handoff. Compare main and the working tree before changing code. Later documentation commits do not change ZIP versions |
| [Plugin](dist/scca-site-core-0.2.1.zip) and [theme](dist/scca-action-theme-0.2.1.zip) | Install as a pair, plugin first. Already reported installed. Verify active copies and settings privately if the rendered site differs |
| Production | No cutover. Current PHP version, server parity, provider configuration, private records and backup recoverability remain unverified. An older staging report of PHP 7.4.33 is historical only |

Read [AGENTS.md](AGENTS.md), [DESIGN.md](DESIGN.md), the [decision register](docs/05-roadmap-and-decisions.md) and the audit before implementation. Plans 01–12 explain the intended systems. Guides 13–15 explain staged releases. Documents 16–17 describe the restored evidence and proposed recovery. Prior detailed [0.1.1 handoff](https://github.com/mattcallaway/new_scca_theme/blob/457e5943444d1d40d924cb282d18830bfc084223/HANDOFF.md) is retained in Git history for original requirements and rationale.

## 2. Product direction and fixed constraints

Residents should quickly learn what changed in Sonoma County, who decides, why it matters, what SCCA's documented position is and how to participate. Information leads. Action and organizing follow closely. Give readers useful reporting even in a quiet week.

- Use the [newsroom, organizing and civic studies](design/review/README.md) as historical comparisons. The [hybrid](design/hybrid/README.md) is the selected direction. Desktop pairs editorial reporting, action and volunteer opportunities and government decisions. Mobile presents the lead and both participation links before the calendar. Preserve the position of the primary action even when photography is missing.
- Use the original SCCA identity, restrained typography, rules and actual people and places. No AI-generated imagery anywhere, including drafts, samples, illustrations, textures, icons and backgrounds. See the [SCCA source list](design/review/sources.json). Verify provenance and permissions independently. The old generated river fallback and its packaging requirement were removed in 0.2.0. A restored source thumbnail still references a ChatGPT-named file. Exclude it from future reuse.
- Use Lorem ipsum only as unmistakable staging filler. Never invent SCCA positions, votes, deadlines, endorsements, contacts, support links or public meeting details. The switch controls generated filler. Hardcoded legacy text must be handled separately.
- English first. Keep Spanish readiness in the architecture. Review existing Spanish destinations before redirecting. No new translation system or placeholder translation is authorized.
- Design both public and staff tasks for phones, keyboards and wider displays. Preserve routes, accessible alternatives and membership paths. Do not collect payment credentials or recreate the CRM in WordPress.
- Keep database dumps, ZIP backups, private URL mappings, user information, internal notes, CRM records, API keys, raw HTML captures and server logs outside Git. Only public summaries and vetted evidence belong here. This review does not authorize production changes, real submissions, outreach or irreversible migration.

## 3. How we got here

| Checkpoint | Evidence and operational consequence |
|---|---|
| 0.1.1 | [Original staging baseline](docs/13-staging-0.1.0.md) provided structured content, manual weekly curation and basic publishing controls. The large slogan and scene occupied the screen while the main action could lead to an empty section |
| [Design comparison](https://github.com/mattcallaway/new_scca_theme/commit/4e818d11d184d287f0cd2f114161862d3f7e347b) | Three responsive studies with authentic content, board and staff, history, land acknowledgment and 107 linked News entries. Static studies do not update themselves |
| [Hybrid](https://github.com/mattcallaway/new_scca_theme/commit/c986fbb7e1d7e04e0d27b81b39921e0248aee59b) | Combined the editorial lead, action and volunteer routes, civic schedule and archive. The historic SMART lead and Santa Rosa dates were independent examples |
| [0.2.0](https://github.com/mattcallaway/new_scca_theme/commit/b3483812df9928ed66873bfebed3c56944dfed6a) | [Hybrid implementation](docs/14-hybrid-0.2.0.md). Earlier local seed succeeded. Public staging showed only sample content before restore. Media-first processing could abort before pages were created. Exact host failure unknown |
| [0.2.1](docs/15-hybrid-0.2.1.md) | One authenticated request per item, saved progress, pause, resume, per-item failures, JPEG uploads, domain diagnostics, quiet-week fallback and footer improvements. Clean local behavior does not establish plugin compatibility on the restored site |
| After Updraft | The original site's public records returned. Nimble global markup and older widgets now interact with the hybrid. The current problem is integration and editorial assignment. The 107-story starter index is a category snapshot within the larger historical corpus. Do not add it to 143 or create duplicate posts |

## 4. Read the audit correctly

**Observed.** The [inventory](docs/audit-2026-12-27/public-record-checks.csv) compares public REST records. Of 263, 254 had equal extracted text and nine differ. We checked 90 rendered records, including all 63 whose API text was empty. Twenty-seven of the 90 exposed Nimble body locations. Thirty-six had EveryAction markers. These measures overlap. The [earlier backup study](docs/08-backup-audit-and-meeting-renewal.md) counted database bodies using a different method.

**Observed.** Six routes at two sizes had a Nimble header and a zero-height Nimble footer. ID 4059 still renders its board biographies. ID 4663 lost its Customizr-specific placement. ID 3988 retains a legacy weekly widget while the new decisions list is empty. A past event became the automatic lead. Multiple headings, incomplete archives, duplicated form scripts, legacy dollar-sign errors, three workstation links and a Spanish 404 are documented in the [route-level audit](docs/16-restored-site-audit.md).

**Inferred.** Layout ownership and missing theme locations explain part of the discrepancy. Confirm actual builder configuration and storage on a protected clone before writing a compatibility layer. A missing body, empty slot or 404 thumbnail alone does not establish deletion. Public media totals matched at 568 each. Files and derived sizes remain unverified.

**Unknown.** Current signed-in staff experience, precise hosting runtime, real form completion, cancellation handling, provider delivery, role assignments, cron ownership, backup restoration and full private metadata coverage. No public review establishes any of these.

## 5. Code map and ownership

| Entry point | Responsibility and traps |
|---|---|
| [front-page.php](theme/scca-action/front-page.php) | Selected lead and date window, fallback issue or post, central slots, up to four marked meetings, three news rows, history and lower sections. Static page content and loop hooks may introduce old widgets. Inspect emitted markup before removing anything |
| [header.php](theme/scca-action/header.php), [footer.php](theme/scca-action/footer.php), [menu.js](theme/scca-action/menu.js) | Intended site shell, support links, primary menu, mobile toggle, keyboard handling and starter archive filter. These files alone cannot fix global template interception |
| [functions.php](theme/scca-action/functions.php), [index.php](theme/scca-action/index.php) | Directory links, public summaries, placeholders, support URLs, generic records, archive and search behavior. Review filters before adding dedicated page templates |
| [style.css](theme/scca-action/style.css), [hybrid.css](theme/scca-action/hybrid.css), [theme.json](theme/scca-action/theme.json) | Base CSS, responsive hybrid rules and editor settings. Inspect conflicts with Nimble, old CSS, optimization and plugin output at each breakpoint |
| [scca-site-core.php](plugins/scca-site-core/scca-site-core.php) | Registers issues, actions, meetings, events and partners with organize routes. Owns time, eligibility, links, dates and protected metadata. Preserve publication, password, pause and expiration rules |
| [admin.php](plugins/scca-site-core/admin.php), [hybrid.php](plugins/scca-site-core/hybrid.php) | Command Center, stale-save detection, settings restore, homepage slots, labels, excerpts and editorial destinations. Current support links require administrators |
| [display.php](plugins/scca-site-core/display.php) | Public meeting details, agenda source, related work, action links and archive filtering. Never expose the private note as public copy |
| [import.php](plugins/scca-site-core/import.php), [import.js](plugins/scca-site-core/import.js), [starter.json](plugins/scca-site-core/starter.json) | Bundled starter fixture only. AJAX permission and nonce checks, cursor, lock, dependency handling and error report. This is not an Updraft reader, production converter, URL repair engine or meeting harvester |
| [package.py](tools/package.py), [check-release.py](tests/check-release.py) | Build, PHP lint and archive integrity checks. Keep versions in sync across headers, asset versions, build and release tests |

## 6. Staff workflow on the restored installation

1. Review SCCA → Command Center in a protected environment. Confirm public site, WordPress and media hosts, published counts and active theme. After a database restore confirm settings rather than assuming the previous staging configuration survived. Save pending edits first.
2. Use published real content. Set a current lead, optional Pacific placement dates and summary. Remove any stale introduction override. Check its title, excerpt, featured image and destination. A generic WordPress post has no inherent event expiry. An old post may be eligible when no staff lead is set.
3. Assign a verified active action and an organizing destination such as Get Involved. Separately assign board, history, acknowledgment, contact and news. Confirm the chosen News route. A category archive and the WordPress posts page are not interchangeable with a selectable page. Verify ordinary page content survives any starter archive filter.
4. Mark selected meetings in Organizing details. Verify date, body, official agenda, item number, public rationale, related issue and action. Review the first four chronologically. No verified date means no invented record. Keep official calendar alternatives visible. Check expired, paused, protected and untimed cases.
5. Review navigation and support links while signed out. Approved HTTPS destinations only. Check the primary menu, mobile path, secondary pages, join, renew, donation and footer. A URL passing syntax checks does not establish ownership. Preserve authorized providers and hosted fallbacks.
6. Turn off generated Lorem ipsum before public review. Search stored legacy layouts separately. Check for stale content behind caches. The settings restore control reverses the prior layout/settings only. It cannot undo changes to posts, media or users.

### Starter recovery, only if there is a deliberate need

Use [the recovery guide](docs/15-hybrid-0.2.1.md) on a clean test copy. Setup can publish seven pages, three posts, one action, three dated meetings and 16 images. Keep the tab open. Resume after a pause or reload. Inspect errors even at 30/30. Retry after fixing the dependency. The importer reuses recorded IDs and checks slugs and some titles. Review nested pages, renamed items, private matches and stale IDs manually. It does not rewrite existing bodies or recreate staff assignments on every recheck.

State includes `scca_config`, `scca_previous`, `scca_job`, `scca_import_lock`, `scca_starter_ids` and `scca_starter_media`. An abandoned lock expires after three minutes. Preserve these values. Never clear them to force an import. The legacy sample removal control concerns older demo records only.

## 7. Migration and meeting integrity

- Keep existing permalinks, post dates, author attribution, links, attachments and source IDs. Inventory WordPress bodies, shortcodes, Nimble placements, reusable sections and form dependencies separately. Resolve collisions before conversion. Preserve the original disclosure or historical status of dated political content.
- Check exact destinations rather than blind replacement. Many internal anchors already point to staging. Classify site navigation, email, citations, anchor-only destinations, campaign forms and media separately. Preview field-level changes, preserve serialized values through supported tools, skip conflicting edits and retain private before-images for rollback.
- The old calendar's feed, weekly widget and Site Core selections have different responsibilities. In the historical backup 349 of 480 rows stored midnight and 75 Sonoma labels pointed to a county source. These are warnings about old data, not a current feed count. Verify Santa Rosa and the county first, then the remaining cities. Preserve raw source, stable source key, Pacific date, verified time or explicit unknown, jurisdiction, cancellation and reschedule evidence. Missing feed entries need review. A scheduled meeting is not a confirmed vote.
- Plan for manual entry, field-level staff corrections, conflict review, visible failures, reliable refresh and dated approval. Keep public summaries and internal notes separate. Do not automatically turn a scraped item into an SCCA endorsement or call to action.
- Media reconciliation follows content recovery. Check upload originals and file paths before regenerating sizes. The clickable lead and important actions must remain usable when imagery fails.

## 8. Build, verify and roll back

Run from an isolated checkout with PHP CLI and Python 3. The packaging script writes versioned archives into dist. Use a clean worktree to avoid replacing a collaborator's outputs.

```sh
git status --short --branch
git log -5 --oneline
php -v
python3 tools/package.py
python3 tests/check-release.py
sha256sum dist/*0.2.1.zip
```

Compare with [published hashes](docs/15-hybrid-0.2.1.md). The release checks inspect ZIP structure, required files and absence of SVG in the release. They do not test a browser or a production restore. The local 0.2.1 exercise used WordPress 7.2, PHP 8.4.29 and SQLite. Upgrade, pause/reload/resume, placeholder saving, forced train-image failure, dependent lead retry, preservation of 13 successful records, 107 archive headings and widths 320/390/880/1440 were tested locally. The staging audit used a separate restored environment. Reproduce on the actual target database engine and runtime before deployment. The declared PHP minimum is not production certification.

Before changing site state, verify restorable copies of database, uploads, code and settings. Disable outgoing services and jobs in the clone. If evidence regresses, restore the appropriate layers and purge relevant caches. A theme switch alone cannot undo imports. Keep actual credentials, recovery details and operational access out of the repository.

## 9. Next session

Start with [P0-01 and P0-02](docs/17-recovery-plan.md). Capture template ownership and the four comparison routes on a protected clone. Reproduce 4663's missing content while preserving 4059. Prove one reversible global layout change before conversion. Check P0-03 in parallel with that review if resources permit. Do not promise an automated blanket correction.

At each checkpoint record the code SHA, environment, exact routes and widths, passing and failing tests, private evidence location, open decisions and rollback result. Update the [decision register](docs/05-roadmap-and-decisions.md), [changelog](CHANGELOG.md) and this handoff. Explicitly separate an installed version, a local test, a public observation and a proposal. No 0.3.0 ZIP or production deployment exists in this handoff.

## Unreleased local recovery candidate · December 27, 2026

See docs/18-recovery-candidate.md. Ordinary posts require editorial selection to lead. No deployment or release.

Alpha 1 diagnostic procedure is in docs/19-alpha-trace.md. The temporary plugin is separate from the release packages.

See docs/21-alpha-navigation.md for staging alpha.1.2 status. Site Core remains 0.2.1. Native global layout tested only in preview.

Alpha.1.4 supersedes the calendar suppression in alpha.1.2. Test build verified three sample selection rows, weekly output, one calendar link and a visible fallback footer in the authenticated staging homepage. See AGENTS.md for staging-only placeholder rules.

Latest staging update: theme 0.3.0-alpha.1.6, native header and footer published. See docs/22-alpha-layout.md for tests, rollback and administrator-only Canvass Hub recovery.
