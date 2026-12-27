# 17 | Recovery work queue for the proposed 0.3.0 release

December 27, 2026 · All issues below are open. [Observed evidence](16-restored-site-audit.md) · [Handoff](../HANDOFF.md). Suggested roles identify the kind of review needed. No assignments or production changes have been made.

## First engineering session

1. Record the actual branch, package hashes, WordPress and PHP versions and active dependencies privately. Preserve concurrent changes. Establish a restricted clone of restored staging with a tested database and uploads snapshot. Suppress email, provider writes, tracking and scheduled imports. Capture the original settings before touching cache or builder options.
2. Record the owner and output of global header, footer, template and each Nimble location on home, Board, Canvass Hub, Donate and one conventional article. Use ID 4059 as a positive control and 4663 as a known missing placement. Compare with the original host.
3. Test one reversible change to global template ownership on the clone. Keep Nimble available for interior modules. Check the native WordPress menu assignment independently of the builder menu. The current fallback only lists the five custom archives. Stage a usable menu before removing the old one.
4. Compare with and without optimization, clear targeted caches, test logged-out and staff sessions and save the before/after counts. If content or form destinations regress, restore the recorded settings. Do not address the symptom by globally hiding the old header with CSS.
5. Submit a small compatibility change with before/after evidence. Start a separate change for the migration inventory. Do not batch unrelated database writes with the theme switch.

## Issue register

| ID | Work and likely owner | Acceptance evidence |
|---|---|---|
| P0-01 | Theme and builder integration. Restore theme header, footer, utility links, support routes and keyboard navigation | One header and footer, visible focus, functional search, Escape and mobile menu. No duplicate page shells. Board biographies still visible |
| P0-02 | Content recovery. Map missing Customizr locations and nested builder modules | 4663 source text accounted for and reviewed before exposure. ID 3988 has a record for every old section showing keep, move, archive or omit. No accidental duplicate widgets |
| P0-03 | Integration maintainer. Find the legacy smooth-scroll snippet, remove or scope it, consolidate EveryAction loading and correct malformed URLs | No recurring dollar-sign or duplicate initialization errors on the six audited views. One supported script per page, usable form or approved fallback. Verify without transactions |
| P0-04 | Editor and developer. Prevent old events and closed links from becoming automatic leads. Keep a manual override for eligible stories | A fixture matching the expired December event cannot win auto-selection. A current story, action and organizer can be assigned separately. A quiet week remains useful |
| P0-05 | Calendar maintainer. Stop duplicate weekly output while retaining public calendar access | One homepage decision list, no stale dates and a working full calendar link. Unknown start times are explicitly unknown. Legacy calendar remains available |
| P0-06 | Theme developer. Handle empty archives and missing URLs | Real missing routes retain HTTP 404 and offer search, news and home. No empty archive as the only participation path |
| P1-01 | Migration developer. Read-only inventory by site, type and ID | Compare all 263 records against the CSV. Capture builder location, body, shortcodes, reusable dependencies, forms, rendered text and proposed destination separately. Explain all nine text differences |
| P1-02 | Content and engineering. URL repair preview | Separate broken targets, legitimate redirects, original citations, relative links, mail, media and provider destinations. Show source field, old value, proposed target, reason, owner and status. No write on preview |
| P1-03 | Migration developer. Reviewed conversion batches | Use supported WordPress APIs and serialization-aware handling. Skip changed records on conflict. Preserve slugs, dates, authors, revisions, relationships, approved text and staff edits. Second run creates no duplicates. Demonstrate per-batch rollback |
| P2-01 | Editorial and UX. Populate the hybrid from real content | One concrete lead, two participation routes and a dated government column. Directory, historical narrative, acknowledgment, campaigns, victories and readable news archives work at phone and desktop widths |
| P2-02 | Meeting workflow. Reconcile imported records with manual selections | Separate provenance, jurisdiction, status, verified time, source agenda and SCCA position. Staff edits survive refresh. Record omissions, conflicts and last success. No unsupervised promotion |
| P3-01 | Media review | Reconcile 568 public attachment records per site against approved files and generated sizes. Quarantine uncertain imagery, restore approved originals before regenerating derivatives, verify captions, alt text and missing-media behavior |

## Verification and rollback

- Check 320, 390, 880 and 1440 CSS pixels, then physical phones and desktop keyboards. Test zoom, long titles, enlarged type, contrast, skip link, focus order, provider handoff, accessibility overlays, search, pagination, footer and no-photo behavior. Verify a stalled embed does not prevent navigation.
- Test staff permissions and responsive publishing with an administrator and an editor. Include stale edits, date boundaries in Pacific time, missing dates, action deadlines, cancellation, no selected items and one-step settings restore. Dates without confirmed times must never become invented midnight meetings.
- Check at least one legacy builder page, conventional page, news post, category, election archive, campaign, form, calendar, custom archive and intentional 404. Compare old and new rendered text and link destinations, including hashes. An HTTP 200 alone is insufficient.
- Save change IDs, counts, version hashes and redacted evidence. Keep record-level diffs and operational logs private. Roll back settings, code, changed records and media separately. Stop if a known public route loses material content, an action points to the wrong provider or an import overwrites staff work.
- Release requires a new explicit decision. Confirm the actual production runtime, restore rehearsal, source permissions, editorial sign-off, ownership of scheduled jobs and an approved rollback window before proposing cutover.
