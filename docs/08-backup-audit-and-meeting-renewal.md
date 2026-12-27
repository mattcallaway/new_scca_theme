# 08 | Backup audit and weekly meetings plan

**Mobile-first requirement.** Design every public page, external form journey and WordPress staff workflow for phones first. Preserve full functionality on larger screens. See [mobile acceptance tests](10-mobile-first.md).

The [WordPress Command Center](09-wordpress-command-center.md) brings homepage editing, weekly selection and import review together. Staff corrections survive repeat imports. Shared edits show their impact before publication, and internal notes stay private.

**Public planning summary · December 27, 2026**

This offline review supplements [the public audit](01-current-site-audit.md) and [the organizing hub plan](07-organizing-hub-and-action-modules.md). The findings describe the supplied snapshot. Live feed health, form behavior and restoration remain untested. Uploaded media was outside the review. The public summary excludes raw exports, code, private records, configuration and operational diagnostics.

## Migration findings

The review covered the database snapshot, archive inventories and seven exported snippets. Six snippets support meetings and one serves a separate administrative purpose.

| Published snapshot records | Count | Planning consequence |
|---|---:|---|
| Standard pages and posts | 120 pages and 143 posts | Preserve URLs, dates, internal links and historical context |
| Empty standard bodies | 19 pages and 12 posts | Inspect alternate rendering sources before classifying any as empty |
| Published builder layout records | 33 | 16 page references, 16 post references and one global layout |
| Layout references matched by slug to published target IDs | 16 pages and 13 posts | 14 of those pages and 12 posts have blank bodies. Compare both sources for the three with body text. Resolve three remaining post references before disposition |
| Published builder sections | 17 | Check reuse and global dependencies before replacing any section |

The [homepage](https://scconservationaction.org/) and [government calendar](https://scconservationaction.org/city-county-board-calendar/) both rely on separately stored layouts. A body-only migration would miss their meeting displays. Before switching templates, compare each affected route with its rendered original. Track global sections, navigation, shortcodes, forms and media. Check the remaining five blank pages individually before deciding their disposition.

Existing content includes EveryAction references. Inventory giving, renewal, advocacy, meeting signups, volunteer and contact flows by purpose and recipient. Count confirmed destinations separately from mentions in historical content. Preserve approved links and provide a hosted fallback for embedded forms. Test in a controlled environment without sending messages or making payments.

## Calendar findings

The homepage takes the first five entries from Monday through Sunday, including earlier days. It repeats the timestamp. This explains the display observed in public audit H08. The list can omit a later decision selected by organizers.

| Stored label | Rows | Stored midnight | Latest stored date |
|---|---:|---:|---|
| Santa Rosa | 54 | 0 | Dec 16, 2025 |
| Sonoma | 75 | 0 | Dec 16, 2025 |
| Rohnert Park | 156 | 156 | Dec 25, 2026 |
| Windsor | 147 | 147 | Dec 9, 2026 |
| Cloverdale | 48 | 46 | Dec 16, 2026 |
| **Total** | **480** | **349 (72.7%)** | **Dec 25, 2026** |

No records in this snapshot extend past December 25, 2026. A date without a recognized time can appear as midnight. Treat those times as unverified until checked against an official source. Preserve genuine confirmed midnight starts. The dates above describe stored coverage only. They cannot establish whether meetings occurred or why two sources end in 2025.

All 75 entries labeled Sonoma linked to a county source. Confirm each governing body before relabeling. Distinguish the City of Sonoma, county committees and the Board of Supervisors. Verify coverage for every jurisdiction offered in the filter, including Cotati, Petaluma, Healdsburg and Sebastopol. An empty list cannot establish that no meetings are scheduled.

## Proposed renewal sequence

### 1. Establish reliable meeting records

- Reconcile all 480 records against official sources where available. Keep a private mapping of legacy records, confirmed matches, possible duplicates and unresolved dates. Preserve evidence for corrections.
- Track jurisdiction, governing body and source separately. Record last successful retrieval and latest usable date. Distinguish an empty response, stale coverage and a failed request.
- Give each meeting a stable identity across title edits and rescheduling. Preserve staff corrections, flag ambiguous matches, and review disappearances before treating them as cancellations.
- Distinguish verified local times, dates awaiting a time and dates awaiting review. Never substitute the import time. Apply the same rules to automated and manual entries.
- Keep meeting management independent of theme presentation. Evaluate a dedicated WordPress plugin alongside adapting the existing tools. Preserve current public links, calendar list and month views during transition. Confirm repeat imports and rollback on staging.

### 2. Separate the full calendar from Meetings to Watch

The calendar answers which meetings are listed and how complete coverage is. The weekly edition answers which decisions SCCA has selected and why a resident might participate. A scheduled feed can supply candidates for review. Staff choose the items and approve the public text.

| Staff step | Public result |
|---|---|
| Confirm body, date, time, location, official agenda and participation instructions | One reusable meeting with source and last review |
| Select an agenda item and enter number, official title, Issue Summary and Why it matters | Stable item link for the weekly email, including an official document link and an optional issue connection |
| Attach a relevant campaign, partner role or approved EveryAction action | Clear next step, destination and independently verified deadline. Distinguish organizer RSVP from official registration or public comment |
| Publish the weekly selection in deliberate order | Homepage shows upcoming selections first and a link to the complete dated edition. A featured late-week item stays reachable even with more than five meetings |
| Correct a changed meeting or record a cancellation | Update all affected views, flag the change for email arrivals, suspend affected actions and preserve a dated correction. Review unrelated actions individually |
| Close the week | Keep original item links and past edition. Record verified outcomes separately. Keep durable issues open where appropriate |

If the edition is missing, offer the full calendar and a dated link to the previous edition. If source coverage is uncertain, say which listings are available and link official calendars. Distinguish a reviewed week with no selections from an unpublished edition or an import failure. Never republish private email content or automate sending as part of this plan.

### 3. Prove the transition on an authorized staging copy

| Scenario | Expected evidence |
|---|---|
| Builder-dependent homepage, calendar, donation and mixed-body pages | Before/after route comparison includes global sections, shortcodes, external destinations, keyboard flow and fallback links. Media comparison awaits uploads |
| County committee and City of Sonoma on the same day | Filters show the correct jurisdiction and body with no cross-listing |
| Date only, malformed title, actual midnight and Pacific week rollover | Each has a distinct correct display or review state. Past dates never appear as upcoming |
| Reimport, changed title, reschedule and cancellation | Stable links, one meeting identity, documented changes and no stale CTA in cached views |
| Six meetings and two selected items from one meeting | Staff can feature the sixth meeting. Each item has its own email link and issue/action relationships |
| Stale source, missing edition and zero selected items | Three distinguishable public states and an editor warning when needed |
| Hosted form, blocked embed and expired advocacy deadline | Correct fallback and recipient when open. Closed action disappears across all views. No test affects real supporters or officials |

These are proposed checks. Runtime results remain untested. Next planning evidence should include one approved public weekly edition, a source-by-source coverage check and a route comparison with media available. Keep raw exports, private technical diagnostics and form identifiers outside the public repository.
