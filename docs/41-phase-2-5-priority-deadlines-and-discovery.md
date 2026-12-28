# 41 | Phase 2.5 — Priority, deadlines and finding the right agenda item

**Phase 2.5 feature work is on hold.** [Stabilization handoff and seven required gates](47-phase-2-5-handoff.md) · [Complete 28-finding record](../HANDOFF.md#full-audit-record-for-the-next-maintainer) · [Integration contracts](48-integration-contracts.md). Resolve the audit before starting the original pilot. All new capabilities in 39–41 remain future work.

**December 28, 2026 · Proposed workflow and data contract · Planning only**

[Weekly writer](30-edition-import.md) · [Uploader](32-weekly-uploader.md) · [Desk](34-command-center.md) · [Phase 2.5](39-phase-2-5-organizing-and-civic-participation.md) · [Identity and evidence](40-phase-2-5-agenda-minutes-notes-and-decisions.md)

**Current compatibility.** The paired 0.4.0-alpha.1 release accepts the strict weekly format `0.1.0-draft`. It rejects extra properties. Keep today's uploads unchanged. This document proposes `0.2.0-draft` for future testing. The examples are planning fixtures. No corresponding schema, interpreter, controls, queue or public ranking has shipped.

## 1. The three questions

1. **How important is the decision to SCCA?** Give each appearance a priority and a sentence explaining it.
2. **When must someone on staff do something?** Give the next task an owner, a review target and, where appropriate, a completion target. The writer proposes the task and timing. Staff own the final plan.
3. **How long does a resident have to participate?** Verify the deadline for each participation method against the agency or organizer. A staff target can be earlier. It never becomes public evidence.

A major watershed vote next month belongs on the priority list. An ordinary hearing closing for comments this afternoon deserves immediate attention too. Give editors both views. A recently imported old decision belongs in history even when its follow-up is urgent.

## 2. Priority dictionary

Use the number in machine-readable files. Always pair it with the label in the desk. **1 is highest.** These are editorial judgments about a specific decision. They say nothing about whether SCCA supports it, whether its source is reliable or whether it has been cleared for publication.

| Value | Staff label | Assign when | Expected follow-through |
| --- | --- | --- | --- |
| 1 | Organizing priority | A consequential or hard-to-reverse step, a material threat or opportunity tied to a current campaign, or a decision requiring coordinated turnout | Named owner, review the ask and evidence, confirm coverage or record a deliberate decision to monitor, then verify outcome |
| 2 | Active follow-up | A substantive planning step, recommendation, amendment or implementation issue that staff should track or explain | Review the source, decide whether outreach is warranted, set the next check and record disposition |
| 3 | Monitor | Routine reports, early information or background worth retaining for the record | Keep searchable. Recheck on a trigger or during a scheduled sweep. Escalate if authority, consequence or timing changes. |
| Missing legacy value | Unrated | Old import, manual record pending assessment or unclassified inventory | Keep visible to staff and preserve existing public eligibility. Never quietly demote it to 3. |

**Writer rubric.** Identify what power the body has at this stage, what changes if it acts, who is affected and what practical intervention remains. Use those facts in the reason. An imminent deadline changes urgency on its own. It does not automatically turn a 3 into a 1. Do not use a keyword count, issue tag, agency prestige, title length or how much space the email gives an item. No quota for priority 1. Use a tentative judgment and request review if the evidence is thin.

**Issues versus appearances.** A staff editor may separately mark a long-running issue or specific matter as a strategic priority, with a reason, owner and review date. The weekly writer receives that current brief as context. Display the issue's rating beside the item's rating. Do not overwrite either. A routine update under a major campaign can remain a 3. A 1 on a previously routine matter surfaces that matter in the staff priority view. Show the count and nearest due task of its unresolved children. Do not permanently promote an entire topic or every item under it.

A tag such as Water classifies subject matter. A matter identifies a specific proceeding. Priority describes the importance of the present decision. Urgency is calculated from time. Publication, featured placement, recommendation, verification and partner credit remain independent.

## 3. Proposed weekly input contract

Continue using `scca.meetings-to-watch`. In the new version require a `triage` object on every entry in `agenda_items`, including a correction containing that item. Keep meeting and event objects unchanged. An event-only file with no agenda items needs no triage. A meeting's displayed priority is a summary of qualifying items, never a second editorial value that can drift.

### 3.1 Writer-supplied fields

Paths are relative to the item's proposed `triage` object. R means required, C means conditional. Use plain text, exact enums and explicit null for unknown times.

| Field | Need and type | Meaning and checks |
| --- | --- | --- |
| `priority` | R, integer 1–3 | Editorial suggestion. Reject numeric strings, fractions and out-of-range values. |
| `priority_reason` | R, 1–240 characters | Explain the consequence or uncertainty using the supplied record. Internal by default. |
| `next_task` | R, enum | verify_source, confirm_comment, prepare_action, coordinate_partner, arrange_coverage, monitor, check_minutes, verify_outcome or correct_record |
| `task_note` | R, 1–280 characters | One specific completion condition. No private names, personal data or organizing strategy in a companion file. |
| `review_by` | R, timestamp or null | Proposed first staff review, anchored to the edition's preparation instant. Null requires a timing flag and an immediate triage task. |
| `act_by` | R, timestamp or null | Proposed completion target for this staff task. Null if there is no meaningful completion deadline. Never represent this as an agency fact. |
| `timing_reason` | R, 1–240 characters | Explain the planning assumption and lead time. Note any obstacle to safe scheduling. |
| `deadlines` | R, list, 0–8 entries | Evidence-backed public cutoff candidates by method. Empty means none documented. Never infer that participation remains open. |
| `flags` | R, unique list | Allowed writer concerns below. Use an empty list when none apply. |

Each deadline entry describes **one method for one appearance**.

| Entry field | Need | Meaning |
| --- | --- | --- |
| `method` | R | written_comment, speaker_signup, hearing_registration, testimony, petition, rsvp or other. For other require a short `method_label`. |
| `precision` | R | exact, date_only or conditional. A relative rule such as “before the chair closes the item” remains conditional. |
| `at` and `on` | R, nullable | For exact, supply only the timestamp in at. For date_only, supply only the local date in on. Conditional requires both null. |
| `source_url`, `locator`, `source_text` | R | Official HTTPS evidence, page or section, and a concise source instruction. A campaign signup may use its verified organizer. This is evidence, never an automatic action destination. |
| `applies_to` | R | item or meeting. Carry a meeting-wide rule only when verified applicable to this item. Deduplicate identical meeting-wide rules during review. |

Dates use YYYY-MM-DD. Timestamp examples use ISO 8601 with the actual Pacific offset for that instant. Validate against America/Los_Angeles and store the absolute instant and original source wording. Reject nonexistent spring-forward times. Require an explicit offset for a repeated autumn hour. Do not store a decreasing number of hours as the authoritative value. The same file imported tomorrow must retain yesterday's target.

### 3.2 Example of one proposed triage object

This is an illustrative excerpt, not an upload. Assume a fictional January 12 hearing, a January 10 preparation date and written comments closing January 11. The reserved example domain represents a source that would require replacement and verification.

```json
{
  "priority": 1,
  "priority_reason": "The council will consider final adoption of a creek setback amendment.",
  "next_task": "confirm_comment",
  "task_note": "Verify the clerk's submission route and prepare the public instructions.",
  "review_by": "2027-01-10T14:00:00-08:00",
  "act_by": "2027-01-11T09:00:00-08:00",
  "timing_reason": "Leave six hours for residents after the instructions are ready.",
  "deadlines": [
    {
      "method": "written_comment",
      "precision": "exact",
      "at": "2027-01-11T15:00:00-08:00",
      "on": null,
      "source_url": "https://example.invalid/agenda",
      "locator": "Public comment instructions, page 2",
      "source_text": "Written comments must arrive by 3 pm Pacific on January 11.",
      "applies_to": "meeting"
    }
  ],
  "flags": []
}
```

A monitoring item can have a review target, null act_by and an empty deadlines list. A late-arriving alert can have an already elapsed target. Preserve the true time, flag the miss and ask what can still be done. No deadline entry may confer publication, automatic promotion or an open status.

### 3.3 Staff and derived fields

| Owner | Fields or values | Behavior |
| --- | --- | --- |
| Import record | Proposed values, edition revision, prepared time, item UID or legacy key, source fingerprint | Immutable per received revision. Never put priority, deadlines or tags into the identity key. |
| Staff | Confirmed rating, review and action targets, reason for change, task owner, workflow state, next check, short note and overrides | Editable per field. Keep proposed, current and previous versions visible. A deliberate clear survives reimport. |
| Staff verification | Method, evidence, checked time, applicability, final cutoff, public label permission and withdrawal reason | Independent of priority approval. A changed source, method, time or parent invalidates the old verification pending review. |
| Derived | Effective priority, next unresolved due time, urgency bucket, time left, stale state, last meaningful change, meeting roll-up | Compute at read time from current facts and clock. Never accept these as authoritative import fields. |

Writer flags are `priority_uncertain`, `timing_unknown`, `short_notice`, `deadline_missing`, `deadline_conflict`, `source_unclear`, `stage_unclear` and `coverage_needed`. Use deadline_missing when a cutoff matters but cannot be established. A routine report without a call to action needs no artificial warning.

Server or staff flags include `unrated`, `unassigned`, `overdue`, `deadline_changed`, `stale_source`, `override_conflict`, `action_closed`, `awaiting_minutes`, `result_disputed` and `needs_recheck`. Derive changing conditions from current records. Preserve resolved concerns in audit history. Do not overload the issue taxonomy, the current review_status field or homepage watch flag.

## 4. How the original writer chooses timing

Use the preparation timestamp supplied with the edition, the agenda and staff's current priorities. If preparation time is unavailable, request it or use null and timing_unknown. Never reconstruct “now” from an old email's delivery date.

| Proposed pilot default | First review | Follow-up once the sitting has passed |
| --- | --- | --- |
| 1 · Organizing priority | Within 4 elapsed hours | Check the next Pacific calendar day. If evidence is pending, assign another check within 3 days. |
| 2 · Active follow-up | Within 24 elapsed hours | Check within 3 calendar days and review unresolved cases weekly. |
| 3 · Monitor | Within 72 elapsed hours | Include in the next seven-day sweep or attach a specific trigger. |

These are planning suggestions to test against staff capacity. They are not agency rules or promises of round-the-clock staffing.

1. Determine the earliest relevant constraint for the proposed task. Prefer an applicable verified source cutoff. A known meeting start can constrain preparation or attendance, never a substitute written-comment cutoff.
2. For an outreach task, aim to finish at least six hours before the relevant public cutoff. For coordinated turnout, propose at least 24 hours before the hearing where feasible. Explain any different lead time. Use the earlier of the priority review window and the time needed to finish the task, leaving staff preparation time.
3. If the available window is already shorter, mark short_notice and request immediate review. Do not move the external deadline. If the cutoff passed, propose checking another channel or the outcome. Never backdate a new ask.
4. Staff may adjust for weekends, field shifts, holidays and actual capacity. Present the exact day, time and zone before confirming. Never silently roll a public cutoff to the next business day.
5. Completion of a staff review ends that review timer only. The work remains open until completed, deliberately closed or superseded. A waiting task requires a next check. A passed meeting triggers outcome review without inventing a vote.

## 5. Interpreter, review and staff control

### Compatibility and matching

- Dispatch by exact format and version before validating. Keep the existing strict legacy reader and its count, size, scope and date checks. The current [reader](../plugins/scca-site-core/companion.php) implements a limited schema subset. Extend it deliberately or add explicit semantic checks for the new version. Test both schemas. Never strip unknown fields and call the import successful.
- For a legacy file, preserve existing staff values and public visibility. Mark previously unrated items for review. Do not assign invented deadlines, trigger a public priority label or generate thousands of overdue tasks from old material. Limit initial review to current and unresolved work. Backfill history in deliberate batches.
- For new files require the object, correct types, known enums, field limits, nonblank reasons and valid Pacific instants. Reject impossible values with a path such as `agenda_items[3].triage.priority`. Reject inconsistent precision, unexpected fields and review_by later than act_by when both exist. Require an explanation when a preparation target would miss its applicable cutoff.
- Hold contradictory deadline evidence or an ambiguous item for reconciliation. Make a late upload reviewable, showing the missed target. A file containing no deadline proof cannot create a new public timed link. Do not discard unrelated valid records during human review.
- Keep [the existing match keys](../plugins/scca-site-core/companion-store.php) and the [permanent identity proposal](40-phase-2-5-agenda-minutes-notes-and-decisions.md). A triage-only correction must resolve to the same appearance. Compare original record content, triage suggestions and verified evidence separately. Do not let a timing edit create a duplicate, change an agenda number, reopen an action or bump an old item into recent news.
- The current import digest includes row content. A changed triage field would affect it. Show a field-level diff with separate choices to keep staff values, accept selected suggestions or defer. Replaying an identical revision is a no-op. An older revision never resets a newer decision.
- If a revised official notice suggests an earlier or contradictory cutoff, flag the affected destination immediately for review and withhold unsafe instructions. A proposed extension never reopens a closed action. Record who checked the original notice and when.
- Store triage metadata separately from the original source and the existing relationship editor. Never post an incomplete structured relationship form to save a priority. Recheck capability, nonce, parent, saved version and relevant source on confirmation. Protect later edits during rollback. Track previous and new values and reason.

### Weekly workflow

| Step | Human task | What the system should do |
| --- | --- | --- |
| Prepare | Supply the writer with the agenda, edition timestamp, body directory, matching index when available and current campaign brief | Produce email and companion from one inventory. Every processed appearance gets its own suggested priority and task. |
| Import | Open Weekly JSON and review totals | Report counts by priority, unassigned 1s, short notice, deadline conflicts and incomplete times. Clearly distinguish suggested values from verified ones. |
| Triage | Confirm or change priority, assign an owner and set targets | Show deadline evidence alongside proposed times. Keep a private unassigned queue until someone accepts responsibility. |
| Prepare participation | Verify the correct channel and link any eligible action | Preview the exact public label, deadline, affected page and what will replace the action when it closes. |
| Publish | Use the existing publication, item approval, issue tagging and homepage controls | A rating cannot approve an item, apply a tag, activate a meeting or publish a placement. |
| Monitor | Check approaching or changed deadlines | Close only elapsed methods. Retain still-valid attendance or testimony paths. Flag items needing correction. |
| Follow up | Add a note, import minutes or verify a decision | Resolve the original item ID, retain the rating history and create a dated follow-up task. Keep reports private pending evidence review. |
| Close or continue | Record the outcome and next step | Close completed tasks. A later appearance gets a fresh assessment. Carry the matter link and show prior priority for context. Never copy an expired date forward. |

### One editable workflow per task

Use states **Needs review → Assigned → In progress → Waiting → Done**, with **Dismissed** for an explained decision to stop and **Reopened** as a recorded transition back to review. A task may move directly to Done. Require a reason for dismissing a priority 1. Waiting always has a next-check date. Review complete, work complete, public action closed and outcome verified are independent conditions.

Use the appearance ID, task kind and cycle to prevent duplicate open tasks. Allow a comment check and an outcome check to coexist. Meeting-wide outreach can be one shared task across several items. Show every affected item before closing it. A designated editor can reassign an absent staffer's queue. Record the change. No automated message is sent.

## 6. Command Center design for a growing archive

Preserve the default Meetings view and existing tabs in [desk.php](../plugins/scca-site-core/desk.php). Extend the Phase 2.5 inline follow-up area. On phones show one compact heading with actionable totals, up to five rows and a “View all follow-up” link into the same tab. Do not hide overdue work behind the current week's date filter.

### What should I do first?

Use two complementary views. **Due next** is the default work queue. **Organizing priorities** groups unresolved 1s and strategic matters regardless of meeting date. A task may be found in both, but total counts should reflect distinct task IDs. Show separate totals for tasks, appearances and meetings.

1. Pin safety exceptions first, such as cancelled instructions still displayed, uncertain agency identity or conflicting public cutoff. Only affected staff see private reasons.
2. For the remaining queue, calculate the next staff due time from the earliest incomplete review, outstanding task, waiting recheck or relevant imminent participation cutoff requiring intervention. Exclude completed timers. After a cutoff passes, replace the obsolete outreach prompt with a closure check if needed.
3. Show overdue, due within 24 hours, due in 24–72 hours, later and unscheduled. Put missing timing that prevents assessment in immediate review. Within a bucket sort by earliest due instant, then priority 1–3, unassigned first on ties, meeting time and stable ID. At exactly 24 hours use the first window, at exactly 72 hours the second. Avoid a second copy at a boundary.
4. Keep a visible count of open priority 1 items and an explicit view of unowned and unrated work. In the priority view sort by effective rating, nearest pending due time, oldest meaningful staff review and stable ID. With no date, sort last within the rating. A priority 1 with no owner is a separate warning even when scheduled for next month.
5. A source change or imminent cutoff can interrupt a snooze. Snoozing never postpones a public deadline. Recompute on every request and expose the evaluation time in Pacific time.

**Example at 9 am Pacific.** A priority 3 speaker signup requires verification by 10 am. A priority 1 turnout plan is due in three days. The signup leads Due next and the turnout plan leads Organizing priorities. A staffer completes the check at 9:20. The task leaves that queue. The public signup continues until its own verified cutoff.

### Row and editor

The collapsed row shows priority and text label, nearest due time, task verb, body, official number, short title and owner. Use actual dates beside relative labels. Put “Review”, “Assign” and “Mark complete” within keyboard reach. Expand for source, reason, original suggestion, editable targets, notes, related matter, history, partner, public destination and a link to the exact approved item.

- Provide shortcuts for My tasks, Unassigned, Priority 1, Due today, Next seven days, Awaiting minutes, No verified result, Changed since review, Missing tags and Closed this month. “Today” means Pacific calendar day. “Next 24 hours” is a rolling interval.
- In [Public preview](../plugins/scca-site-core/selection.php), show the actual visitor selection, public ordering, matched counts and a separate editor explanation such as “Priority 1, excluded because parent paused”. Offer time previews just before and after a cutoff without changing the site clock or writing scheduled state.
- In Homepage keep the independent existing lead choice, ordering and four marked slots. Add a compact preview of the highlighted item for each sitting. Staff may select an eligible item for that sitting with an expiry. The selection never widens a visitor's issue or place filter.
- Permit bulk assignment or scheduling with preview, per-row permissions, exclusion reasons and undo. Never bulk-verify public deadlines, outcomes, partner consent or publication by changing priority.

### Find, sort and group

| Dimension | Staff interface | Public interface |
| --- | --- | --- |
| Search | Code, old alias, agency file number, agenda number, title, body, matter, approved tags and official source | Public titles, agency, public file number, assigned tags and approved summaries only |
| Geography and authority | Place, body, session, decision stage, joint authority, source | Place, body and verified stage. Distinguish county government from countywide coverage. |
| Importance and timing | Proposed versus confirmed rating, due buckets, public cutoff, overdue, no date, stale review | SCCA priorities, open for action, closing soon, upcoming, past decisions. Never expose staff ratings or internal deadlines. |
| Work and evidence | Owner, task state, source type, verification, unresolved conflict, waiting for minutes, corrected since review | Verified decision or explicitly approved pending status, official source and outcome date |
| Relationships | Matter, campaign, partner, action type, edition, import batch, parent and successor | Approved projects, linked actions, related decisions, public matter history and credited partners |
| Date basis | Choose meeting date, staff due date, verified cutoff, decision date, last staff review or import date explicitly | Label meeting, participation and decision dates separately. Never sort decisions by import time. |
| Data quality | Untagged, missing body or source, duplicate candidates, stale URLs, demo, archived and protected | No private diagnostics, suggested tags, draft counts, owner names or private notes |

Use **AND across dimensions**. Within a multi-choice dimension use **OR**, visibly stated. Place and topic must match the same eligible appearance. A meeting with a Water item and a separate Transit item cannot use the Transit deadline to boost Water. Support grouping by meeting, matter, body, owner or next due day. Preserve the item-level rows beneath each group. Avoid duplicates from multiple tags or partner links.

Save staff filters per user, with a clear “All work” reset. Preserve paging and selection when returning from an edit. Use labeled sort controls, removable filters and server-rendered pagination. Start with 25 staff rows and retain the existing ten-entry public hub pages. Filter and sort before slicing. Changing filters resets to page one. Keep internal searches and IDs out of public URLs, analytics and exports.

## 7. What presentation code should expect

Site Core calculates a safe public view. Theme templates consume a reviewed label, relevant order, displayable cutoff and current destination. The raw triage object stays private. A missing new field must leave the current site usable.

| Public surface | Ordering and placement |
| --- | --- |
| Existing homepage lead | Explicit staff selection and its dates remain authoritative. No imported score can replace it. |
| Meetings to Watch | Preserve up to four eligible marked sittings in chronological Pacific order. Show an eligible confirmed highlight inside each sitting, then the count and link to other matching items. |
| Highlight within a meeting | Select an eligible staff pin first, then a matching verified action closing within 24 hours, then publicly emphasized priority 1, then other eligible items. Break ties by nearest valid cutoff, natural agenda number and stable ID. With no priority or actionable cutoff, retain existing order. |
| Meeting details | Keep official agenda order and stable anchors. A short “SCCA is following” link can point to a highlighted item. Never rearrange the official record or repeat the same explanation. |
| Issue and place hubs | Maintain the default open alerts, upcoming activity and recent-history lanes. Add optional “SCCA priorities”, “Closing soon” and “Decisions” views in scope. Existing alert pin and eligibility rules still apply. |
| Quiet weeks and overflow | Let eligible priority items outside the first four sittings appear through the scoped hub. A compact link can lead to them. No automatic fifth homepage meeting or new permanent banner. |
| Closed actions and outcomes | Remove elapsed channel links, retain eligible alternatives and show verified results by decision date. An important past item never looks like a current call for testimony. |

“SCCA priority” requires explicit staff approval of public emphasis in addition to an effective rating of 1 and ordinary publication eligibility. Keep the internal score private. An editor may opt out of public emphasis while keeping an item high in the desk. Unapproved suggestions have no effect on the public sort. All other ratings are equal for visitor-facing ranking. If there are no reviewed highlights, use official order.

**Closing soon** uses the next verified, still-open, actionable method within 72 hours, ordered by cutoff. The 24-hour window above determines the more urgent within-meeting pointer. Show “Written comments close Monday, Jan 11 at 3 pm Pacific”, never a bare countdown. Exact cutoffs close at the stated instant. An agency date without a time may display “Due Jan 11, check agency instructions for time”. Do not make up 11:59 pm, promise availability on that day or use it in timed ranking. Conditional instructions retain their actual wording. The existing SCCA date-only campaign end stays inclusive in Pacific time unless a verified earlier restriction applies.

A verified written comment deadline can pass while an in-person hearing remains open. Disable only the expired method. A paused parent, cancellation, withdrawn item, unsafe destination, superseding instructions or verified final result blocks the applicable ask, regardless of priority. No reopening by a later staff review target. If an older theme cannot enforce method-level closure, Site Core must withhold the unsafe link.

**Public read contract, proposed.** Return only public item reference, scope-safe title and link, label when approved, open method label, applicable verified cutoff and precision, source link, approved status and next safe URL. Sort server-side. Keep evidence conflicts, staff targets, reasons, owner, priority integers and internal task IDs out of rendered markup, browser payloads and public endpoints. Use the same resolver for home, hub, meeting detail, direct action URL and staff preview.

## 8. Follow-up, sorting at scale and recovery

**Keep identity stable.** The meeting index in document 40 can include approved public emphasis and verified public method information where relevant. The external observer sheet never carries private task notes, proposed ratings or owner assignments. A separate staff-only review export may carry triage with appropriate access controls. Minutes and notes carry the appearance ID. They can suggest a task or timing change but cannot set the effective priority, verify a cutoff or close a campaign.

**Keep work visible across weeks.** After a decision, record the rating at the time, unresolved evidence, actual disposition and next owner. A verified continuation creates a new task to confirm the new sitting. It does not turn an announced date into an approved public meeting. An unresolved high-priority matter remains in staff views until deliberately handed off or closed. Completed items move to history without losing searchability.

**Performance plan.** Benchmark a disposable copy at 100, 1,000 and 10,000 appearances with multi-tag matches and multiple tasks. The current activity projection reads a broad candidate set. Do not add a second full archive scan per homepage section. Measure cold and warm query counts, memory, latency, result parity and update cost. Batch related records and use narrow, paginated queries for the desk. If profiling shows repeated post-meta sorting is too costly, propose a rebuildable lookup index keyed by stable item and task IDs with due time, effective rating, state, body and date. Keep canonical records authoritative. Test rebuilding, reconciliation and fallback before switching reads.

**Freshness.** Derive urgency at request time. A cache must expire before the next relevant review threshold, verified deadline, status change or Pacific midnight. Invalidate affected scopes on edits and verification changes. Bypass shared caches for staff previews. Test a real reverse proxy, old browser tab and Back navigation. An open-page refresh may update labels but server checks control the final handoff. If timing cannot be trusted, show the safe official source and suppress the time-sensitive prompt. No dependence on a timely cron run. Do not schedule emails or send reminders in the pilot.

## 9. Delivery plan

| Step | Deliverable | Expected outcome before moving on |
| --- | --- | --- |
| 1 · Paper rehearsal | Two weekly editors separately rate a mixed issue set, including a consequential distant vote, short notice and a routine update | Compare reasons and timing differences. Agree what counts as a 1 and identify unusable timing defaults. |
| 2 · Versioned input | New schema, semantic rules, original generation instructions, legacy fixtures and a triage-only correction fixture | Both readers recognize their own version. No changed identities or silent data loss. Keep the new producer disabled until its target reader is available. |
| 3 · Private desk | Separate proposal and staff fields, due queue, issue grouping, ownership and conflict preview | Editors can schedule, find, defer and close work on a phone. No public output changes. |
| 4 · Presentation | One shared eligibility and time resolver, preview clock, scoped highlighting, hub filters and method-specific expiry | Compare signed-out results before and after cutoff. Keep current placement, archive order and independent asks. |
| 5 · Outcomes | Connect minutes, observer notes, continuation and archive history to existing item IDs | A result ends only applicable work. A fresh hearing has fresh timing. Replays do not duplicate tasks. |
| 6 · Pilot and reversal | Rehearse two weekly cycles, including a quiet week or emergency correction | Record missed deadlines, queue size, rate of staff overrides, unowned 1s, false priorities, timing accuracy and staff minutes. Tune defaults before broader rollout. |

Rollback in reverse order. Disable public highlighting first, preserve safety closures, switch the writer back to the old contract before retiring the new reader, and keep proposed and reviewed history dormant. A downgrade must never resurface an elapsed ask. Pause affected legacy records manually when needed. Recheck the original weekly uploads and scoped links.

## 10. Acceptance matrix

**All checks are proposed and NOT TESTED.** Use the existing disposable-site safeguards and a controlled Pacific clock. Log scope, underlying item IDs, input revision, expected ordering, observed result, reviewer and any required fix. Never test on real supporter submissions.

| ID | Exercise | Pass condition |
| --- | --- | --- |
| T01 | Current weekly, correction, section 3 and event-only files | Existing results and demo protections preserved. Legacy rating absent, no invented deadline. |
| T02 | New item with 0, 4, “1”, fractional rating, missing reason or unexpected key | Clear error at the right path. No partial or silent acceptance. |
| T03 | Conflicting offsets, spring gap, autumn repeat, date-only and conditional instructions | Invalid times rejected. No invented exact cutoff. |
| T04 | Reimport a file tomorrow, then submit a timing-only correction | Same ID, unchanged absolute targets on replay, reviewed change on correction, no duplicate item. |
| T05 | Editor overrides and clears values, then a revised file arrives | Local decisions survive. Explicit conflict review and audit trail. |
| T06 | Priority 3 due today, 1 due next week and a 1 without owner | Correct different orders in Due next and Organizing priorities. Assignment warning visible. |
| T07 | Exactly 24 and 72 hours, Pacific midnight, weekend and overdue review | Each task in one bucket. Time passage updates without scheduled jobs. |
| T08 | Complete review while action preparation remains open | Only the completed timer disappears. Waiting requires a next check. |
| T09 | Review deadline passes with no public cutoff | Staff see overdue. Public sees no false countdown or closed status. |
| T10 | Comment closes at 3 pm, testimony remains valid at 6 pm | Comment visible at 2:59, closed at 3. Testimony remains, including direct and cached routes. |
| T11 | Change official cutoff to an earlier time, then suggest an extension | Unsafe prompt withheld immediately. Extension requires re-verification. |
| T12 | Priority 1 is draft, paused, unapproved, cancelled, in another place or under another topic | No exposure or boost outside effective scope. No title in filters or counts. |
| T13 | Six items in one sitting, two Water matches, highest rating on Transit | Correct Water highlight and counts. Full agenda order and anchors intact. |
| T14 | Five watched meetings, urgent fifth, selected regional lead | First four chronological slots and lead remain. Fifth discoverable via matching hub. |
| T15 | Sort across 26 tasks and 11 hub entries with overlapping tags | Stable pagination, accurate unique counts and reset. A matching late record can rank first. |
| T16 | Note reports passage, then verified minutes show continuation | No closure on unverified note. Correct outcome and independent successor targets. |
| T17 | Backfill historical items and import the same minutes twice | No false recent activity, mass overdue queue or repeated task. |
| T18 | Staff-only reason contains a sentinel, protected item has a distinctive title | Absent from public HTML, JSON, feeds, search, exports, cache and anonymous counts. |
| T19 | Concurrent edit, stale bulk confirmation, unauthorized assignment, restore or undo | No lost field, no unauthorized write and no reopened expired route. |
| T20 | Phone, keyboard, assistive technology and disabled scripts | Labels readable without color, exact dates available, filtering and edits possible without hidden controls. |
| T21 | Existing ten-place by nine-topic demo, large archive and warm cache | Same 90 scoped intersections on the unchanged demo, correct date transitions, no per-row archive scan. |

**Decision for the first rehearsal:** trial priority 1 as highest, the 4/24/72-hour review windows, separate completion targets and independently verified public cutoffs. Confirm or adjust them with real editorial workload. No automatic escalation into an SCCA position or public advocacy request.


## Phase 2.5 preparatory kickoff · December 28, 2026

See [52 · source-to-editor rehearsal](52-phase-2-5-kickoff.md). User directed beginning Phase 2.5 alongside open stabilization work. Separate draft branch, no runtime activation. Offline fictional observation comparison is tested (10 cases); manual source and editorial rehearsal, gate review and all original runtime acceptance cases remain NOT TESTED. Current source revision deployed 9aa3667, release pair 0.4.0-alpha.1, Weekly JSON 0.1.0-draft, 0/7 sign-offs.
