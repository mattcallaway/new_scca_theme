# 16 | Public restore audit · December 27, 2026

[Project handoff](../HANDOFF.md) · [Implementation queue](17-recovery-plan.md) · [Record checks](audit-2026-12-27/public-record-checks.csv)

**Conclusion.** The restored [staging site](https://gomadr.com/) contains every published post and page ID in the [original site](https://scconservationaction.org/) snapshot. The presentation is mixed. The hybrid homepage is running inside the previous builder's header and footer. Several pages need layout recovery. Reimporting everything or replacing the domain again would risk damaging working records.

## Evidence and scope

This is a dated record of signed-out observations, not a live status monitor. No database login, private data, write operation, payment, registration or form submission was used in the restore audit. The owner reported the Updraft restore and installation of 0.2.1. Theme asset versions and the rendered hybrid template were visible. Exact server files, configuration, plugin versions, runtime and backup integrity need operator confirmation.

| Check | Observed | Interpretation |
|---|---|---|
| Public WordPress REST pages and posts on both hosts | 120 pages plus 143 posts. Same 263 IDs and slugs, no extras or omissions | Covers published standard types only. Does not verify drafts, revisions, custom tables, private records or attachments on disk |
| Extracted REST content text | 254 identical, 9 different. 63 staging records had zero extracted text | Empty strings can match. Equal text does not establish equal markup, links, forms or visual presentation |
| Staging HTML matched to inventory | 90 records including all 63 with zero REST text. Other 173 checked through REST only | Additional route checks included categories, custom archives, pagination, search, a deliberate missing path and legacy aliases |
| Among those 63 | 27 yielded at least 90 characters in the main HTML area, including headings. 36 had less | Triage threshold only. A form, media page or working directory can have very little text |
| Among the 90 | 27 had Nimble body locations, 36 had EveryAction containers, 22 had multiple H1s, 7 had thin text without that form marker | Overlapping signals. An embed container does not prove a functional form |
| Public media endpoint | 568 records on each host | Count comparison only. Staging logo, lead and news thumbnail requests returned 404 |
| Standard body links | 241 internal anchor occurrences resolved to gomadr.com in the staging sample of 263 bodies | Occurrences include relative links. No implication that all targets work. Separate rendered builder links still reach the original host |

### How to reproduce the counts

1. On each host request `/wp-json/wp/v2/pages` and `/wp-json/wp/v2/posts` with `per_page=100`, successive page numbers and `_fields=id,slug,link,title,content,date`. Use pagination headers. Compare by numeric ID, then slug. Record public media totals separately.
2. Parse `content.rendered` as HTML. Join stripped text nodes with one space, compare lengths and exact strings. Do not include titles in this calculation. For anchors resolve relative URLs against the record permalink. Inspect rendered builder output separately.
3. Fetch all zero-text permalinks, representative navigation destinations and the flagged routes below. Within `#nimble-content` or the main landmark, record stripped HTML text **including** headings, body `.nb-loc` identifiers, H1 counts, `.ngp-form` and source-domain anchors. This is an HTML proxy, not a visibility or accessibility test. Blank HTML fields on REST-only rows mean untested.
4. Recheck signed out with a fresh browser profile at 390 × 844 and 1440 × 1000. Record the final URL, template owner, scroll width, rendered height, console errors and actual visible controls. Test the menu, keyboard, calendar and provider load without submitting. Distinguish a stale search index or cached response from fresh HTML.
5. Compare against the public [ID-level evidence](audit-2026-12-27/public-record-checks.csv). The private working file is named SCCA-Restore-Inventory.csv. It adds both URL columns. Keep raw exports, candidate redirects, server logs and form details private.

The earlier [backup review](08-backup-audit-and-meeting-renewal.md) found 31 blank standard database bodies and 26 with corresponding builder layouts. That earlier snapshot and the 63 empty REST text extractions measure different things. Neither is a deletion list.

### Nine differences requiring review

| IDs | Observed difference | Check next |
|---|---|---|
| 3374, 385, 163 | Changing form field text on memorial, hiring and contact pages | Compare labels and hidden anti-spam fields in a browser before treating them as editorial edits |
| 2607, 2605, 2951, 1464 | Domain text changed in terms, privacy, radio spots and a historic endorsement article | Distinguish displayed organization identity, citations and links |
| 27, 3233 | PAC and 2022 endorsements had shorter extracted text | Compare candidate names, captions, markup and attachments directly. Names are still visible on staging. No deletion established |

## What a visitor sees

[Restored homepage at both widths](audit-2026-12-27/SCCA-Restored-Homepage.jpg) · [Mobile interiors](audit-2026-12-27/SCCA-Restored-Mobile.jpg) · [Hybrid target](../design/hybrid/README.md)

![Restored homepage with an old header, incomplete lead and second calendar](audit-2026-12-27/SCCA-Restored-Homepage.jpg)

Home, Board & Staff, News, Calendar, Donate and the SMART article were inspected at both widths. The menu opened on mobile. Those pages had no document-level horizontal overflow in the checks. All twelve views used `nimble-header` and a zero-height `nimble-footer`. The legacy header uses space intended for organizational navigation. The old floating accessibility control can overlap reading or controls. Retain accessible functionality while testing spacing and keyboard use.

![Board, news, government calendar and donations in the phone viewport](audit-2026-12-27/SCCA-Restored-Mobile.jpg)

**Historical comparison only.** Before the Updraft restore the public 0.2.0 installation showed a sample page, Hello World and no published media or structured meetings. The pre-restore [desktop](audit-2026-12-27/SCCA-Desktop-Comparison.jpg) and [phone](audit-2026-12-27/SCCA-Mobile-Comparison.jpg) comparisons place that installation on the left and the design on the right. The cookie banner obscured much of that phone view. The host-side cause of the earlier import failure is unknown. These images must not be used to measure post-restore content.

## Builder and placement evidence

The original homepage used Customizr with Nimble. Staging used the SCCA Action theme with Nimble-generated global markup. Template ownership is observable. The precise plugin settings or hooks responsible need a private clone and an isolation test.

| Route | Evidence and consequence |
|---|---|
| [Original home](https://scconservationaction.org/) and [staging home](https://gomadr.com/), ID 3988 | Only `loop_start` remained among the six original non-header locations. Missing `__after_header`, `__before_main_wrapper`, `before_content`, `after_content`, `__before_footer`. Recover the underlying material and decide placement section by section. Do not automatically republish historic endorsements or event promotions |
| [Original Canvass Hub](https://scconservationaction.org/canvass-hub/) and [staging](https://gomadr.com/canvass-hub/), ID 4663 | Both had local Nimble markers. Original `__before_main_wrapper` had 403 extracted characters. Staging showed 11, the heading alone. Verify the stored module before rebuilding. Its original scheduling text is historical |
| [Board](https://gomadr.com/scca-board-staff/), 4059 | Four matching placements across sites including `before_content` and `loop_end`. Biographies render. Three H1s. Use this as a preservation test |
| [History](https://gomadr.com/about-us/scca-history/) and [land acknowledgment](https://gomadr.com/land-acknowledgement/) | History narrative and onward link survived. Acknowledgment text and iframe are present with duplicate title treatment. Preserve approved wording and check map behavior separately |
| [Victories](https://gomadr.com/our-victories/) | Legacy listing precedes the page heading. Preserve the archive while consolidating the editorial hierarchy |
| [Meetings to Watch](https://gomadr.com/meetings-to-watch-this-week/), 4257 | Duplicated labels and published Lorem ipsum appear inside old builder output. The new placeholder toggle cannot remove stored text |
| [News page](https://gomadr.com/news/) and [News category](https://gomadr.com/topics/news/) | Distinct destinations. Category and pagination worked. Early items have little summary text. Preserve both routes until canonical behavior is approved |
| [SMART reporting](https://gomadr.com/smart-gives-the-green-light-to-a-geyserville-station/) | Substantial conventional article text. Compare with builder-dependent reporting before changing the single template |

## Participation and script failures

- [Donate](https://gomadr.com/donate/) contained two EveryAction loader references. Both browser widths reported duplicate NVTag initialization. A spinner was visible. [Volunteer](https://gomadr.com/volunteer/) contained an embed container but no usable form during the initial check. Longer follow-up requests timed out. Treat both as unverified high-priority paths. No payment failure or success was demonstrated.
- [Contact](https://gomadr.com/contact-us/) and [employment](https://gomadr.com/join-our-team/) included Gravity Forms markup. Delivery, CAPTCHA and application processing were not tested. [Get Involved](https://gomadr.com/get-involved/) and [Support](https://gomadr.com/support/) are distinct working content routes.
- Browser traces identified a legacy inline smooth-scrolling block calling bare `$` and throwing `$ is not a function`. Identify the owning snippet on a clone. Autoptimize is present, but its presence alone does not prove it caused the error.
- [Blue Green Eggs & Ham](https://gomadr.com/blue-green-eggs-ham-2026/), 4799, advertised December 10 and still led the December 27 homepage. Two buttons pointed at the original host's RSVP fragment. A script reference had embedded quote characters. Archive the event and close stale calls to action before deciding which links to retain.

## Calendars and URL exceptions

[All meetings](https://gomadr.com/organize/meeting/) returned an empty custom archive while [the legacy calendar](https://gomadr.com/city-county-board-calendar/) initialized FullCalendar and showed eight events in the phone check. Presence does not verify coverage. A third meeting surface beneath the homepage showed a December 25 Rohnert Park item at midnight on December 27. Separate schedule discovery from editorial selection. The legacy Events category and Coalitions resource page contained content even though the five new organizing archives were empty.

| Source | Problem | Disposition to test |
|---|---|---|
| [GND](https://gomadr.com/gnd/) | [Spanish destination](https://gomadr.com/gnd-es/) returned 404 | Check original and archive for an approved target. No invented translation |
| [Media Resources](https://gomadr.com/resources/media-resources/) | Three workstation-only file links | Recover authorized documents or remove dead links after review |
| [Government Resources](https://gomadr.com/resources/government-resources/) | Bare email treated as relative link | Confirm current mailbox and use mailto |
| [Resources](https://gomadr.com/resources/) and legacy issue links | Double slashes, older aliases and attachment destinations | Several normalized or redirected successfully. Record final targets before editing |
| Deliberately missing route | HTTP 404 with an Updates heading and generic empty search | Retain HTTP 404 and provide a recovery page |

Media is deferred except for layout resilience and provenance. An old thumbnail request explicitly referenced a ChatGPT-named file. Exclude it from promotion even after files are recovered. No replacement illustrations were created for this audit.
