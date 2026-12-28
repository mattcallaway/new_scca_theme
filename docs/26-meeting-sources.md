# 26 | How would we know we missed a meeting?

December 27, 2026 · Design notes for discussion · No jobs configured or feeds certified

Start with [the backup audit](08-backup-audit-and-meeting-renewal.md) and [the current handoff](../HANDOFF.md). The most useful output of an importer may be the short list of things a human still needs to check.

## The year buried in the URL

Both saved Legistar calendar URLs specify Mode=2025 and name 2025 in the title. Both corresponding histories in the snapshot stop December 16, 2025. That coincidence makes fixed-year scope the first thing to investigate. It does not establish what the endpoints return today. A job can complete successfully every week and still keep rereading last year's meetings.

For each source, start at the agency's public page, select a known meeting and compare the listing, detail, agenda, staff report and feed. Repeat for a special meeting, a revision and the first meeting across New Year. Check whether the feed lists meeting dates, agenda postings, minutes or just the latest changes. Never assume changing a year parameter repairs a feed. Confirm the agency's actual current and next-year links.

| Coverage to investigate | Evidence in the old setup | First check |
|---|---|---|
| Santa Rosa | Legistar calendar scoped to 2025 | Compare [the council page](https://www.srcity.org/1322/City-Council) with [Legistar](https://santa-rosa.legistar.com/Calendar.aspx). Keep an alternate official posting route. |
| Sonoma County | 2025 Legistar feed assigned to Sonoma | Map bodies individually from [county listings](https://sonoma-county.legistar.com/Calendar.aspx). Never file all county committees as supervisors or as City of Sonoma. |
| Rohnert Park and Windsor | Granicus agenda feeds, views 4 and 6 respectively. All historical rows for each stored midnight. | Compare posting date with the meeting's own local start. Check which bodies each view includes and whether revisions replace files. |
| Cloverdale | Named City Council feed, 46 of 48 stored midnight | Check actual category and time coverage before claiming coverage of commissions. |
| City of Sonoma, Cotati, Petaluma, Healdsburg, Sebastopol | No distinct scheduled source established by the snapshot | Enter known URLs with named staff coverage. Even an entirely manual source belongs on the weekly checklist. |

These are starting points. Direct automated reading of the two Legistar calendars and the Rohnert Park publisher was inconclusive in this review. The Santa Rosa council page carried alternate preliminary agenda links for December 15, 2026 during a Legistar outage. That is a concrete reason to keep the agency landing page separately from its vendor. One vendor incident can affect several jurisdictions together.

## Give every body a row, including quiet ones

One jurisdiction can have several boards. One board can publish through several channels. For each expected body store the canonical agency page, calendar, alert feed if available, agenda and packet locations, backup route, scope, timezone, typical cadence, staff owner and last manual comparison. Record evidence for each channel's limitations. Keep a change history when an agency switches vendors.

Show last attempted check, last successful read, last interpretable listing, latest covered meeting date and last staff verification separately. A short list reaching only yesterday could be normal over a recess. Compare with known dates, past cadence and independent official postings. Flag unexplained gaps. Let a reviewer document a verified recess through a specific date. Never manufacture events from recurrence.

A week's worklist should distinguish **unchecked**, **check failed**, **schedule seen, agenda pending**, **reviewed, no meeting found**, **reviewed, nothing selected** and **selected**. Track per meeting once there are several. A new packet reopens that meeting. A week cannot claim full review while a required body remains unchecked. A partial edition can still help residents if its scope is explicit.

## How often to look

A starting experiment, adjustable to agency limits and staff capacity:

- Each night reconcile the previous seven days and next 35 days against available calendars. Follow pagination. Flag a feed that hits a row cap or truncates the window. Keep unresolved continuances on the watch list past the window.
- Every six hours check change feeds and upcoming agenda indexes. Prefer a supported structured source, then RSS or calendar data, then a stable public listing. Where a portal requires interaction or blocks retrieval, give staff a direct link and a manual check task. A new RSS entry is a reason to open the meeting.
- For promoted meetings within 48 hours, consider hourly checks of the specific notice and relevant attachments where allowed. Recheck before email export and near the actual participation deadline. Keep watching after the email leaves.
- Prefer a host scheduler if available. If WordPress scheduling depends on visits, monitor overdue work independently. Show the oldest overdue check and provide a manual retry. Stagger requests by host, use conditional requests, respect rate limits, back off on repeated failures and prevent overlapping runs. Do not let one failed publisher block the others.

Keep scheduled retrieval outside page rendering. Restrict fetching to reviewed public sources and validate redirects and file types. Bound response size, duration and retries. Treat agenda text as untrusted material. Never copy arbitrary markup, public commenters' contact details or whole packet archives into the publishing workflow.

## What counts as a change?

1. Keep a dated observation with source, native ID, link, retrieval time, original date text and document fingerprint. Keep necessary evidence privately under an agreed retention policy. Distinguish when a document appeared from when the meeting occurs.
2. Match on source and stable event ID. Cross-reference other channels using body, official detail link and date. A title and time alone cannot settle identity. Queue uncertain matches side by side. A merge needs a reversible history and preserved old links.
3. Compare changed fields and documents. Recheck linked files even if the calendar row stayed identical. Ignore layout changes after comparison. A new file at the same URL needs review even if its title is unchanged. When text extraction fails or the PDF is scanned, show the official document and request a human read.
4. Separate observed facts, accepted facts, staff corrections with reasons, public analysis and private notes. A newer conflicting time reopens review and flags affected guidance. Never silently overwrite a correction. Unknown time stays unknown. Preserve a genuine verified midnight. Keep Pacific local dates, explicit timezone and separate comment cutoffs.
5. Distinguish disappearance, explicit cancellation, date change, item withdrawal and continuance. Missing from a rolling feed proves little. With credible conflicting instructions, temporarily withhold the affected participation link and show a verification notice. Retain the last verified record and official source. Require a reviewer for the public explanation and restoration.
6. Log one actionable change per affected decision with all destinations. Replaying the same evidence should add zero duplicate rows and zero repeat alerts. Group vendor failures together. Escalate only when a new risk or deadline warrants it.

## Trial before replacing anything

Run privately beside the old calendar. Start with Santa Rosa, the county and one Granicus source to expose two different failure modes. Have staff independently list expected meetings from official pages before looking at the import. Compare actual meetings found, missed specials, false duplicates, wrong bodies or times, detection delay, changes missed and minutes spent reviewing. Include a holiday, a year boundary and an outage by replaying examples if necessary.

Keep the old calendar intact and a private disposition for each of its 480 historical rows. Avoid two jobs writing to the same records. Require a reversible switch, tested old links and an explicit coverage statement before replacing the public listing. If a source is unreliable, keep it manual while the others advance.

## December 28, 2026 · Phase 2.5 pilot checkpoint

[53](53-phase-2-5-live-source-review.md) supersedes the historical 2025-only discovery assumptions for the Santa Rosa/County pilot with dated Dec 2026/Jan 2027 observations. Three sampled RSS windows, seven matches, County Dec RSS unchecked, independent coverage incomplete; no permanent feed certification.
