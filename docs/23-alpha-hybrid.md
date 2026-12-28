# Alpha 1 field log | December 27, 2026

**Staging theme 0.3.0-alpha.1.10 · Site Core 0.2.1 · draft PR 1.** The public website and restored records are unchanged. This is the working status for this branch. Earlier reports are dated evidence.

## What works

The first screen lets a reader open a dated report, comment at Santa Rosa City Council, volunteer, or inspect local meetings. The selected three-column design places the report and archive photograph on the left, participation in the center and decisions on the right. On phones two shortcuts precede the calendar. A photo-first alternative pushed participation below a tall image and was rejected. The separate Santa Rosa instructions do not imply a vote on Geyserville.

- Alpha.1.7 uses the real published August 21 SMART article on staging if the lead is unassigned and there is no eligible issue or history selection. The question headline and summary come from the approved study. It reuses the study’s train and three portrait assets in the staging build only. The two participation examples require empty slots. Staff assignments take precedence. No records were seeded.
- The real full calendar remains linked even when the structured archive is empty. The legacy weekly disclosure labels an elapsed week’s entries separately when all recognizable US numeric dates precede the Pacific date. This does not infer times, parse every legacy format or check cancellations. Three clearly marked sample rows appear when staff selections are empty.
- Alpha.1.8 hides failed decorative story images, adds a bundled brand fallback and increases mobile shortcut height to 44 CSS pixels. Alpha.1.9 suppresses the staging filler when legacy sections or forms own the body. Alpha.1.10 directly links the owner-specified 1024 × 354 JPEG in the header. The homepage link follows the current host. WordPress logo settings no longer override the brand. Keep this intentional production asset reference during URL review.
- Rebuild with `python tools/staging-theme.py gomadr.com /tmp/scca-action.zip`. This includes a host-bound marker. Use only on staging. The installed ZIP SHA-256 was 7c8fb67d90d52670cf16effb59acf917e039e8217562681f06007b3687b941dc. ZIP timestamps can differ on rebuild.

## Evidence and limits

| Check | Observed |
|---|---|
| Authenticated desktop 1348 px | Final build showed one masthead and footer, 25 links and three sample selections. Requested JPEG decoded 1024 × 354 and displayed 172 × 59. No horizontal overflow. |
| Customizer phone 305 px usable | Same JPEG at 110 × 38. Both shortcuts above the calendar. Five Campaigns children opened on .9. No overflow. |
| Tablet 705 px usable | On .9 both width readings were 705. Four study images decoded. |
| Content | News category and page, campaigns, resources, victories, weekly meetings and support returned bodies. Contact, recruitment and volunteer rendered forms. No submissions. Empty structured archive had a full-calendar exit. |
| Further review | Volunteer had six main H1s, Campaigns three, Victories two and legacy weekly page three. Determine which belong to editors, widgets or providers before changing hierarchy. |
| Not proved | Fresh anonymous cache parity, real phones, exact 320/390/880/1440 matrix, screen reader and zoom, provider delivery, production runtime and restore. No final screenshot artifact. |

## Dead ends and reversals

1. Newest-post selection elevated an expired event. Keep untyped articles in dated news. A blanket weekly suppression then removed useful context. The list was restored with a separate disclosure and a persistent full-calendar link.
2. Native header markup alone could not replace global Nimble ownership. The initial published footer fallback recovered its absence. Switching the builder setting after preview fixed the shell. A first-input search selector targeted Customizer hidden fields. Select the visible search control by name.
3. A legacy action call alone returned only the review label. Registering before template callbacks recovered the 408-character Hub module and one link. It remains administrator-only. Do not mass-enable historical placements.
4. Preloading is distinct from executing a provider script. A blanket loader shutdown risks other forms. A Donate-only exclusion eliminated the duplicate warning. An immediate form count was zero but asynchronous rendering completed. The event provider returned a closed notice.
5. The configured custom logo failed despite an attachment record. The bundled WebP worked. The requested explicit JPEG now loads directly. Two missing thumbnails remain a media reconciliation task. An empty native body produced filler alongside three real builder sections. The scoped display guard passed on the weekly page.
6. Direct Git transport failed earlier, so work started from a GitHub archive. Ignored tracked ZIPs and logo had to be included to match Git trees. PHP CLI and the local Chromium binary were unavailable. The authenticated browser provided runtime evidence. A later screenshot timed out, so final verification used rendered dimensions. A public retrieval returned stale material and a fresh query was inconclusive.
7. The old release tool named new packages 0.2.1. It now derives component versions and refuses existing outputs and preview files. Use a fresh directory. The historical distribution artifacts remain intact.

## Where this goes

Finish anonymous and accessibility checks, provider coverage and editorial review of missing locations. Then connect reviewed editorial choices to the same layout, replace sample selections with verified agenda items and separate calendar imports from staff annotations. See [cutover procedure](24-cutover.md). Revert staging by reinstalling the previous staging build from commit f4088cb and following [layout rollback](22-alpha-layout.md) only if plugin settings also need reversal.
