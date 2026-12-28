# 27 | A week at the Command Center

**December 28, 2026 · [Phase 2.5 priority and timing plan](41-phase-2-5-priority-deadlines-and-discovery.md).** For the proposed day-to-day queue, show the earliest unresolved task and a separate view of priority 1 matters. Completing a review does not complete an outreach task. Waiting work needs a next check and stays discoverable across editions.

December 27, 2026 · Proposed workflow, staffing and experiments · No changes to WordPress

Read with [the original admin plan](09-wordpress-command-center.md), [source coverage](26-meeting-sources.md) and [the engineering handoff](../HANDOFF.md). Use the existing Command Center as the entrance. Resist adding another dashboard for each new feature.

## Where the current model runs out

Observed at branch revision d8c6076. [Site Core](../plugins/scca-site-core/scca-site-core.php) already gives a meeting a date, optional time, location, watch checkbox, one item/title, source, public explanation and relationships. The current week query starts with eligible records dated today or later through Sunday. A date alone cannot tell whether public comment closed at noon. A single item cannot handle two unrelated hearings at one council meeting. An upcoming query cannot reconstruct what members saw on Monday when it is now Friday.

Keep [homepage assignments and settings history](../plugins/scca-site-core/admin.php). Extend their preview and stale-save protections to the decisions staff actually make. Preserve the [hybrid homepage](../theme/scca-action/front-page.php) limit of four selected meetings as a display choice. Ten things worth covering still belong in the edition.

## What should I do first?

Open to **Today** with the edition week, next real deadline and the live homepage in reading order. Interrupt only for consequential changes. On a phone the first screen might read as follows, using entirely fictional data.

> **Tuesday hearing moved. Members already received the old time.**  
> Public comment instructions paused. Compare the notice and review a correction.
>
> **Two agendas still need a reader.**  
> One new packet. One agency calendar unavailable since yesterday. Open coverage.
>
> **This week’s email**  
> Four decisions ready. One waiting for a source. Resume draft.

When nothing needs attention, collapse that list. Show scheduled replacements and the next task. Avoid a wall of totals. Let staff choose **This week**, **Next week** or an explicit date range without changing the live site. A Friday editor should be able to finish next week's edition while this week's homepage remains intact.

### Five places to work

| View | Default question | Staff action |
|---|---|---|
| Today | What changed that could mislead someone? | Compare, pause, assign or resolve. Sort first by consequences for published or emailed guidance, then deadline. |
| Coverage | Have we looked everywhere we promised to look? | Open official agenda, claim review, mark reviewed, record a gap, add a missed meeting or flag an item. |
| Edition | What should members understand this week? | Group by day and body. Edit one decision, read it in context, check links and preview web and email. |
| Homepage | What should a resident do right now? | Promote an approved item, event, campaign or partner initiative. Preview the replacement and what appears after expiry. |
| Follow-up | What happened, and when will this come back? | Request an observer report, verify a result, update an issue or carry a question forward. |

Put source settings and detailed logs behind the affected row. Keep search by body, project alias, address, file number and issue available throughout. Show owner, backup and last check. Offer **Take over** with a visible history when a colleague is away.

## A dry run through one decision

Fictional exercise only. An unnamed city is considering a creek crossing. Its packet also includes an unrelated water rate hearing.

1. **Thursday.** A calendar notice arrives for Tuesday without a packet. A staffer marks the crossing as expected based on last month's continuance. Keep that expectation private. The city has yet to confirm it appears on the agenda.
2. **Friday.** A packet appears. A reviewer opens the source beside the item list and selects two items under one meeting. The crossing is a design study. Write “Council will decide whether to fund a study.” Avoid implying construction approval. Link the staff report page and the existing creek issue. Assign the rate hearing to another reader.
3. **Sunday.** The reviewer gives the crossing a one-sentence explanation for the homepage and a deeper email analysis. A coalition partner has a field walk. Link its approved event with attribution. Leave the rate hearing in the weekly edition only. Both share verified attendance details.
4. **Monday.** Publish the web edition and export the reviewed email. Record the actual send separately. The meeting has one homepage row with the crossing visible. The email groups both items under one jurisdiction and time.
5. **Tuesday morning.** A supplemental agenda drops the crossing and moves rates from item 8 to 7. Keep the meeting, rate hearing and partner walk. Suspend only the crossing's hearing-specific ask. Ask a reviewer to confirm the new numbering against title and file ID. Keep the original edition link usable with a dated correction. Offer staff a correction draft and a list of affected placements.
6. **Wednesday.** An observer believes the crossing will return next month. Record the tip privately. Leave the issue open with “Next date unconfirmed” if approved. When a new agenda appears, suggest a connection to the existing issue. Carry over the background and sources for review. Start fresh on date, number, action and deadline.

This exercise should work when the entire meeting was entered manually, when the feed later discovers it and when two staffers edit different items at once.

## Editing one item on a phone

Start with **Open official item** and **Flag for review**. A flag requires a meeting and a source or an explanation of what is missing. It saves a private draft in seconds. Then disclose fields as needed:

- **Decision** — official number and title, short public title, source locator, decision stage, what can change today and what comes later.
- **Explain** — Issue Summary, Why it matters, relevant local impacts and optional longer analysis. Show whose position is being expressed. Permit monitoring without a position.
- **Participate** — official instructions, distinct written and in-person deadlines, accessibility details, verified action or form, and fallback. Leave uncertain fields unconfirmed.
- **Connect** — existing issues, partner, earlier occurrence, related campaign and next check. Suggest similar items with the reason for the match.
- **Place** — calendar entry, weekly selection, homepage priority and optional email inclusion. Show eligibility and conflicts in plain English. Never require a photo.
- **Private notes** — separate permission and storage. Exclude from public interfaces, exports, previews, search indexes and shared caches.

Preserve scroll and unsaved work when opening a PDF. Offer keyboard-accessible move controls alongside any drag interaction. On narrow screens stack previous, incoming and proposed values with field labels. Let staff accept a changed room while preserving a corrected time. Make the reason and expiry of an override visible. A stale editor must see the intervening change before saving. Show an undo preview with affected locations. Restoring an old version must recheck expired links.

## Where should automation stop?

A source can say a proposal exists. A reader determines what the board is being asked to do. An editor decides whether SCCA should feature it. Give staff a queue for routine review and a faster **Pause guidance** control for credible urgent changes. Keep approvals attributable even if one authorized organizer fills multiple roles. Separate ability to edit text, approve positions, manage provider destinations and send through EveryAction. Existing SCCA approval processes still govern.

A watch list could recognize a parcel number, planning file, project alias, watershed, agency or recurring contract. Show the matching phrase and packet page. Include consent items and attachments. Sample agendas with zero matches and let reviewers flag missed terms. Start with staff-maintained terms before considering machine summaries. Measure missed decisions and time saved. A relevance score should never decide a public position.

## The quieter half of the system

After the meeting, ask **What happened?** Give Board Watchers a route to report attendance, amendments, a continuance, a recording timestamp or a question. Keep reporter details private. Separate an observer account, posted video, draft minutes and final minutes. Publish only reviewed outcomes with attribution. A lack of evidence leaves the result pending.

A campaign page can then tell a short story across months. What changed? Which body acts next? What can a neighbor still do? A closed comment form should give way to the result or an approved follow-up. The public calendar remains useful to people who never subscribe. Members who do subscribe can follow through without searching old email.

## Test with staff before expanding the interface

Have a regular editor and a substitute independently find an unchecked body, flag two items, correct a time, promote one item, replace it with an event, prepare an edition and handle a post-send withdrawal. Repeat the urgent correction on a phone. Watch where they copy text, lose their place, hesitate over permissions or need a developer. Record elapsed time, incorrect destinations, duplicate entry and missing evidence. Remove the least useful controls before adding more.
