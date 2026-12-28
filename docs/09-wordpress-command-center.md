# 09 | SCCA Command Center in WordPress

**Mobile-first requirement.** Design every public page, external form journey and WordPress staff workflow for phones first. Preserve full functionality on larger screens. See [mobile acceptance tests](10-mobile-first.md).

**December 27, 2026 · Planning only.** Staff need one easy place in WordPress admin to create, edit and promote important homepage content and to correct or annotate imported records. The following screens, labels, permissions and publishing behavior are proposals for staff review.

## What an organizer sees on Monday morning

Open **SCCA → Command Center** from the WordPress sidebar or the dashboard shortcut. Start with the live homepage in reading order. Place urgent changes above it only when something needs attention. Show the next scheduled change and its Pacific time. Give each row a descriptive title, current state and one obvious next step. Use familiar WordPress controls, short forms and text labels. Hide source mapping and technical details under an expandable section.

| Area | What staff see | Main controls |
|---|---|---|
| Needs review | Changed dates, cancellations, disputed fields, stale sources, missing links and expiring actions, ordered by public impact | Compare changes, assign review, resolve |
| Homepage | Live lead, supporting priorities, short introduction, issue and action lists, events, coalition spotlight and support message, with scheduled replacements | Add, edit, replace, move, schedule, remove from homepage |
| Meetings to Watch | Pacific week, selected agenda items, other imported candidates, official sources and current edition status | Add meeting or item, annotate, link issue or action, reorder, preview edition |
| Imports | New, changed, unmatched and previously reviewed records, searchable by title and filterable by source, body, week or status | Inspect original, correct, merge after review, exclude, restore |
| History | Who changed what, when, published state and affected locations | Compare revisions, preview restoration, undo placement |

Show **Add new**, **Preview homepage** and **Review changes** near the top. Remember the selected week and filters when returning from an edit. A quiet week should show the current home and the next useful task. Distinguish “No changes waiting” from “Source unavailable.” Keep import setup and site administration out of the daily editing path.

## Change the homepage without rebuilding it

1. Choose a spot and select **Add existing** or **Create new**. Search across issues, campaigns, actions, events, meeting items and approved partner initiatives. Show date, owner and status to distinguish similar titles. Offer a short creation form with just the fields required for that kind of content. Save incomplete work as a draft.
2. Offer **Edit everywhere** and **Edit homepage summary** as separate choices. Show every affected public location before a shared edit. A homepage summary can shorten a headline, change an excerpt or choose an approved image. Keep time, availability, source and form destination tied to the shared record. Allow direct editing of homepage-only information such as the introduction and support message. Keep the approved Donate and Join/Renew routes accessible.
3. Pick an existing approved EveryAction action or related meeting where useful. Display the actual destination, organization, purpose and deadline. Give a clear remedy for a closed action or missing link. Never require an editor to paste scripts.
4. Move rows with keyboard-accessible **Move up**, **Move down** or **Move to** controls. Optional dragging has the same behavior. Set start and end in Pacific time, or replace immediately. Explain what takes over when a placement ends. When two items compete for the lead, show the overlap and ask the editor to choose or adjust the schedule.
5. Preview phone and desktop at **Now** or a chosen date and time. Show a plain-language change summary, including linked pages, replacements and any missing information. Save a draft, submit for review, schedule or publish according to permission. Keep the current public arrangement intact until changes take effect together. Recheck eligibility at publication and expiry.
6. **Remove from homepage** ends only the placement. The issue, event, archive and emailed links survive. Offer undo and a revision comparison. Restoring a layout must recheck current dates, cancellations and form status.

Keep room for a quick correction. An organizer can open a single row, fix its summary, preview just that change and publish without releasing a coworker’s unrelated drafts. An authorized **Pause action** control should suspend an incorrect participation link across public views while its source is checked.

## Review and annotate automated content

Start with meetings. Use the same review controls for later authorized imports. Keep an original source snapshot, an editable set of selected corrections and a separate set of editorial notes. Each field shows where its current value came from.

| Field or action | Proposed behavior |
|---|---|
| Original source | Read-only provider value, official link, retrieval time, source identity and prior revision. Preserve it when staff make changes |
| Correct a fact | Choose the field, enter a replacement or explicitly mark it unknown, record evidence and a reason, then preview. Show which linked views will change |
| Public annotation | Add approved Issue Summary, Why it matters, a correction notice, participation instructions, related issues and actions. Attribute SCCA analysis separately from official text |
| Internal note | Clearly labeled staff-only follow-up, assignee and review date. Exclude from public pages, search, feeds, public APIs, email drafts and public exports |
| Follow source again | Show the latest source value and what would change. Remove only the chosen correction after confirmation. Preserve notes and the history |
| Exclude or match | Suppress an irrelevant import with a reason and stable source identity so it stays excluded on repeat imports. Preview both records before linking a duplicate. Preserve links and support reversal |

### What happens on the next import

Compare each incoming field with the last source value and any staff correction. Keep a distinct state for following the source, a deliberate blank, an unknown value and a replacement. One corrected field must never freeze the whole record.

| Incoming change | Public behavior and staff decision |
|---|---|
| Identical data | No duplicate record or repeated alert. Keep corrections and notes |
| Independent low-risk field changes | Refresh fields approved for automatic updates. Keep all other corrections intact. Preserve the last reviewed public text for fields requiring review |
| Source now agrees with a correction | Mark agreement. Offer to resume following the source. Keep the correction history |
| Source conflicts with a correction | Compare previous source, incoming value and current public value side by side. Offer **Keep correction**, **Use source** or **Enter new value**. Record the decision against this revision |
| Date, venue, participation link, deadline or cancellation changes | Prioritize review. Flag disputed details publicly, hide unsafe instructions and pause affected actions and promotions pending confirmation. Preserve stable URLs, unaffected opportunities and the official source link |
| Source disappears or fails | Keep the last checked information with a freshness warning. Flag for staff review. Never infer cancellation from absence alone |

**Illustrative rehearsal.** A feed supplies a date without a time. An organizer verifies 6 p.m. on the official agenda, cites it, adds a public explanation and leaves a private reminder to check the room. A repeat import leaves all three intact. A later feed revision says 5 p.m. Staff see the conflict and the affected homepage, weekly edition and issue page. Visitors see that the time is under review. Once staff confirm the correct time, one decision updates all linked views. Previously sent email stays unchanged, and its item link opens the corrected record. No automatic email is sent.

## Implementation boundaries for planning

- Keep content, import history, corrections, permissions and placement schedules independent of the theme. Reuse WordPress editing and revision tools where they cover the data. Verify that relationship and schedule changes can also be restored. Evaluate the smallest suitable site plugin alongside existing tools.
- Map capabilities to actual staff duties. Separate drafting, publishing, resolving source conflicts, editing support destinations and changing import settings. Check permissions on every save. Keep the user who made a change, time, reason and affected fields in restricted history. Agree retention and access with SCCA before implementation.
- Detect concurrent edits and new imports between preview and save. Present the changed fields for reconciliation. Preserve unsaved work, keep drafts out of public caches, and refresh affected displays on publication, expiry, correction or pause.
- Provide visible focus, labeled fields, keyboard operation, readable status text, inline errors and an announced save result. Avoid color-only signals and drag-only interactions. Allow narrow-screen review without horizontal scrolling through a comparison table.

## Proposed first release and review tests

Include homepage quick edits, record selection and creation, scheduling, weekly curation, import comparisons, field corrections, public and private annotations, permissions, preview and recovery. Defer bulk conflict handling and additional import connectors until staff validate the single-record workflow.

| Staff rehearsal | Pass condition |
|---|---|
| Replace a lead event with a partner campaign for a weekend | Preview before, during and after. One lead is visible at a time. The weekly module and giving routes remain reachable |
| Change an introduction and shorten one featured title | Only the intended homepage text changes. A separate shared edit lists all affected locations |
| Select the sixth meeting of a week and annotate two agenda items | Both items have stable links, distinct public explanations and correct issue/action links |
| Repeat the import, then change one corrected field | No lost edits, duplicate warnings or accidental publication. A reviewer can resolve that field and restore source tracking |
| Cancel a featured meeting and restore an old homepage revision | Affected actions stay paused. Historical links still work. Other campaigns remain active |
| Save as a contributor while a publisher edits the same record | No overwrite or permission escalation. A private note never appears in public output or email |
| Complete an edit by keyboard and on a phone | Staff can reorder, preview, recover from a validation error and confirm the result without code |

During usability review, record time, errors and requests for help for each task. Ask staff to explain which changes are public, which apply everywhere and what the next import will do. These checks remain untested.

Related plans include [organizing modules](07-organizing-hub-and-action-modules.md), [weekly meeting renewal](08-backup-audit-and-meeting-renewal.md) and [technical architecture](04-technical-architecture.md).

## December 28, 2026 · Phase 2.5 pilot checkpoint

[53](53-phase-2-5-live-source-review.md) begins a separate review-lane prototype: source coverage, evidence changes, pending agenda/minutes, revision-bound notes/defer dates. Existing WP Command Center remains unchanged; use existing preview and apply boundaries after gate review.
