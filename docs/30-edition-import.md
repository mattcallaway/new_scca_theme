# 30 | Let the weekly email bring its own website draft

**December 28, 2026 · [Phase 2.5 priority and timing plan](41-phase-2-5-priority-deadlines-and-discovery.md).** The proposed writer extension below applies only to a future compatible reader. The current uploader requires 0.1.0-draft and rejects the extra triage object.

December 27, 2026 · Proposed companion JSON agreement and rehearsal · No executable code or live import

[Local action experience](29-local-action.md) · [Source checks](26-meeting-sources.md) · [Weekly edition](28-weekly-edition.md)

## Change the starting point

The weekly email is already prepared with an LLM. Start by retaining that workflow. Ask for two outputs from one reviewed set of agenda notes, the familiar five-section EveryAction email and a companion JSON file containing structured public meeting material. This changes the first pilot proposed in 28. Staff can rehearse importing an existing week's work before building a WordPress writing environment or a full calendar collector.

Avoid asking a second model to reconstruct records by reading formatted email. Have the writer assemble the decisions once, then render the email and file from that same set. Let an editor amend the source material and regenerate both before approval. Later, WordPress could provide a starter file of official meeting identifiers, open issues and known sources for the next week's drafting session. Keep a manual upload path even if the process becomes largely automated.

## What to ask the weekly writer for

Suggested addition to the existing weekly instructions:

> Alongside the normal email, produce one companion JSON file for the same Pacific week and revision. Include reviewed jurisdiction coverage, the meetings used and each selected item with its official evidence. Use the supplied directory identifiers when available. Preserve item numbering, factual Issue Summary and Why it matters from the email. For each selected agenda item, include an `issue_tags` list using the supplied SCCA tag directory. Use an empty list when no tag fits and flag the item for staff review. Add a short web title and optional draft talking points. Distinguish verified facts from proposed advocacy. Identify gaps and changed sources. Leave unsupported facts unknown. Never invent meeting IDs, times, voting stages, positions, recipients, comment methods or deadlines. Include no personal data, CRM tokens, HTML, scripts, credentials or internal strategy. Reconcile the item counts, dates, numbers and links across both outputs. Flag differences for review.

### Future weekly generator instructions for 0.2.0-draft

Append this block to the writer instructions above **only when the receiving site explicitly supports the proposed version**. Use [the complete field dictionary and example](41-phase-2-5-priority-deadlines-and-discovery.md#3-proposed-weekly-input-contract). For current uploads keep the old JSON exact. Editors can rehearse the triage recommendations in a separate worksheet using the item reference.

> For every processed agenda item supply one triage object. Use integer priority 1 for an organizing priority, 2 for active follow-up or 3 for monitoring. Give a short priority_reason tied to the decision’s consequence. Use the supplied SCCA priorities as context. Do not assume an organizational position. A routine item with a near deadline may still be a 3.
>
> Select one next_task and describe completion in task_note. Starting from the supplied preparation timestamp, propose review_by within 4, 24 or 72 elapsed hours respectively, earlier when needed. Set act_by for the staff task when appropriate. Explain the lead time in timing_reason. Use absolute Pacific timestamps with the correct UTC offset. When timing cannot be established, use null and flag timing_unknown. Flag short_notice when the useful preparation window has already narrowed or passed. Never change a source date to make it appear current.
>
> In deadlines, list each documented participation method separately. For each give the method, precision, at and on values, source_url, locator, source_text and applies_to. Preserve conditional rules and date-only evidence without inventing an hour. Leave deadlines empty if none are documented. Use flags for missing evidence, uncertainty or conflicts. Never turn an internal target, meeting start or generic agency contact into a public deadline.
>
> Reconcile item references, agenda numbers and tags with the original inventory. Preserve identity through corrections. Before returning the file, check every item for required triage fields, count the ratings and list timing gaps by item reference in a separate editor summary. Keep private ratings, task instructions and review flags out of public email copy. Leave publication and verification to SCCA staff.

### Original companion agreement

The agreement below defines the information to carry. A formal schema and sample files belong to a later implementation step.

| Group | Information needed | Handling |
|---|---|---|
| Edition | Format version, edition key, week start and end, timezone, revision, prepared time, scope and expected meeting/item counts | Distinguish a complete edition from a partial correction. Keep a stable edition key across revisions. |
| Coverage | Jurisdiction, actual bodies checked, check time, agency link and status | Distinguish missing source, packet pending, no meeting found and reviewed with no selection. Do not infer full coverage from highlights. |
| Meeting | File-local reference, known source ID if supplied, jurisdiction, body, sitting type, Pacific date, optional start, status, location, official detail and agenda links | A local reference only connects rows in this upload. It cannot establish identity across weeks. |
| Item | Meeting reference, official item number as text, exact title, file number when available, decision stage, document URL, revision and page or section | Preserve numbers like 7.A and leading zeros. Mark a missing locator for verification. |
| Issue tags | `issue_tags` on each agenda item, for example `["water", "open-space"]` or `["smart", "transportation"]` | Use stable lowercase identifiers. Display the approved labels Water, Open Space and SMART. Staff can correct tags before publication. |
| Editorial draft | Short public title, Issue Summary, Why it matters, proposed priority, related issue suggestions, suggested talking points and question to ask | Staff approve public analysis, SCCA position and homepage eligibility separately. |
| Participation | Official instructions URL, method, cutoff with timezone, evidence for each, suggested action type and known campaign reference if supplied | Treat as suggestions. Only staff may bind an approved form or confirm general-comment eligibility. |
| Changes | Prior record reference where known, reason for correction, evidence and questions to resolve | Missing rows never instruct deletion. Keep review notes out of public output. |

Unknown time means unknown. Publication date, retrieval time, meeting start, written comment deadline and action expiration have separate meanings. Keep an official agenda occurrence distinct from a staff-created standing issue. A draft can suggest a new priority for review without receiving pin privileges.

## Finding related decisions across jurisdictions

A single meeting may cover several unrelated topics. Tag each decision separately. For example, a hearing about protecting creekside land can appear under both Water and Open Space while remaining a single entry in the weekly list. A reader can filter by jurisdiction and topic or follow SMART across several jurisdictions. A shared tag suggests related reading and never automatically assigns a campaign, position or recipient.

Use the same directory for staff-pinned issues. Supply approved tags and aliases to the weekly writer. Deduplicate matches, flag unfamiliar labels for review and preserve staff corrections on repeat imports.

## What the editor does in WordPress

1. Open **Command Center → This week → Import email companion**. Choose the file and confirm the week. Show the current published edition alongside the incoming revision. Uploading alone changes no public content.
2. Check structure and safety. Require an authorized user, recognized version, bounded file and field sizes, valid dates, unique references, valid parent relationships and plain text. Reject malformed or executable content. Review unfamiliar source domains before any retrieval. Keep rejected uploads private and provide field-level error messages. Never let incoming text control system actions.
3. Show a dry run grouped by jurisdiction and meeting. For example, “12 selections match, 2 are new, 1 time conflicts, 1 packet needs review, 3 staff pins unchanged.” Separate simple text differences from changes that could send somebody to the wrong room or recipient.
4. Open a conflict to see **Official source / Current staff version / Incoming draft** with timestamps and the relevant evidence. Accept fields individually, retain corrections, link an existing issue or defer. Keep the last approved version intact. If an urgent conflict makes live guidance unreliable, offer an explicit pause and public notice.
5. Preview the regional schedule, each local action list, talking points and the corresponding email entries. Compare every selected item's body, number, title, time, deadline, source and action against the final email. Any change made only in EveryAction requires reconciliation before declaring the two versions aligned.
6. Approve selected records and publish a named revision. Show held items and coverage gaps. Refresh affected caches and verify links as a signed-out visitor. Record who approved what. Keep a reversible history. Publishing the website cannot send a campaign message or mark the email sent.

## Combining the scheduler, the writer and the staff

| Situation | Proposed result |
|---|---|
| Official calendar has a meeting the email omits | Keep it in the calendar if verified. Make no editorial selection. |
| Email finds a special meeting missed by the collector | Create a candidate with its official link and flag the coverage miss. Staff can verify manually. |
| Same file uploaded twice | Recognize identical content and show the earlier result. No duplicate records or alerts. |
| New revision has a renumbered item | Match by official identifiers and evidence. Show likely matches using body, subject and file number. Require review when uncertain. |
| New issue reappears at another body | Link the continuing issue to a new decision. Keep each occurrence's evidence and deadlines. |
| Staff corrected a time or pinned a priority | Preserve those choices. A conflicting observation goes to review. A missing pin in the file has no effect. |
| A file omits an item after an earlier export | Ask whether the selection changed. Require evidence for withdrawal or cancellation. |
| An older revision arrives after a newer one | Offer comparison only. Require deliberate restoration and recheck live deadlines. |
| A packet changes after publication | Reopen the affected decisions, identify emailed and public destinations, review a correction and preserve the sent snapshot. |

Keep raw observations and reviewed facts distinct. A model and a calendar may both repeat the same outdated packet. Agreement does not independently verify a deadline. A staff pin controls prominence, never the underlying meeting facts.

## First rehearsal

Use a past edition with two items at one meeting and a separate standing priority. Prepare the normal email and companion together. Have another editor compare the file with the actual official agenda. Import privately, choose a jurisdiction, open both item pages and review one disabled test form. Make a staff correction and pin the priority. Repeat the upload. Then revise the packet, renumber one item, withdraw another and close the written comment route while leaving a verified in-person option.

Success means zero duplicate meetings, preserved staff work, matching email and web facts, no unsupported recipient or agenda claim, a useful phone view, and a clear explanation of every held item. Measure minutes spent on retyping, verification and corrections separately. An import that saves typing while increasing verification work needs another pass. Rehearse rollback without reactivating closed actions.

The first useful milestone is an editor who can turn one completed weekly email into a reviewed local action list without entering its facts twice. Automatic monitoring can then catch what changed between drafting and the meeting.

## Event-only HTML example · December 27, 2026

Proposed companion format 0.1.0-draft. The Blue Green Eggs & Ham insert provides a regression case for a standalone event. A future uploader should recognize scope `event_fragment`, with one record under `events` and empty `meetings`, `agenda_items` and `coverage`. Set `coverage_status` to `unknown`. Leave the edition key, week and email revision null. An event date cannot identify the sending week. Do not replace an edition, create a government meeting, infer a council from the venue city or remove missing records.

- Decode HTML entities and preserve explicit date and visible text. Prefer the dated line over relative promotion copy. Keep the original event URL for reference. A December 10, 2026 Santa Rosa event from 5:30 to 7:30 p.m. converts to local times 17:30 and 19:30 with America/Los_Angeles inferred. Suppress past promotion and RSVP actions. Keep suggested tags separate from approved issue_tags.
- Preserve presentation tables and inline email styles. Use clear headings, direct links, separate item blocks and visible timezones. Optional comments and data attributes can aid extraction but must survive removal without changing the meaning. Strip CRM personalization. Keep identifiers in a separate companion created before mailing.
- For scope `weekly_edition`, reference each meeting by a file-local ref. Each agenda item should carry meeting_ref, the item number as text, official title, evidence, issue_tags and separate summary and analysis. Reconcile counts and link destinations before approval. Treat publication flags as draft guidance only.

The Stage 1 starter importer cannot accept these companion files. This note records expected behavior for future implementation.

## Section 3 conversion check · November 16–20, 2026

The supplied historical section produced seven meeting headers, 17 selected write-ups and 18 agenda numbers. Use scope `section_3`. Preserve the heading range separately from the Pacific edition week ending Sunday, November 22. Coverage is partial. The extraction matched the text of all 17 Issue Summary and Why it matters pairs and retained all eight source links. These checks measure fidelity to the email. They do not verify government records.

- Keep the combined entry 18 and 19 as one narrative with a display number and an array of two number strings. Separate a meeting's start from an item's time. The county meeting began on the schedule at 9 a.m. with items 50 and 52 listed for 1:30 and 2 p.m.
- Classify the destination independently of the anchor label. The seven header links include a video meeting link. A separate Windsor staff report belongs to item 14.3. Leave unknown direct agenda and official item URLs null.
- Preserve issue_summary and why_it_matters separately. Mark inferred issue_tags with tag_status suggested. Require staff review before assignment. Do not auto-publish any historical participation route.
