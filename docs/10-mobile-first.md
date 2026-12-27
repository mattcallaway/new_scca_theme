# 10 | Mobile-first design and acceptance plan

**December 27, 2026.** Mobile usability covers the entire project. Start each design and staff workflow on a narrow phone, then expand it for larger screens. Preserve desktop efficiency and keyboard access. The specific dimensions, layout choices and release checks below are proposals. No rendered testing has occurred.

Use extended English labels to rehearse future language expansion across public and staff screens. See [brand and language plan](12-brand-and-language-plan.md). Spanish implementation is deferred.

## Start with the task

A resident standing outside a meeting should be able to open an email link, verify the room and time, and find the correct participation instructions. An organizer at the same meeting should be able to flag a room change, check its source and publish a correction from a phone. Use these as paired tests throughout design.

| Surface | Phone behavior | Wider screens |
|---|---|---|
| Header and homepage | Show identity, Donate and a labeled menu. Keep search and Join/Renew easy to reach. Put the current priority, specific action and a direct weekly meetings link before any large photo. Keep current events and coalition work discoverable | Pair the priority with weekly items when space permits. Preserve reading order |
| Issues, campaigns, partner pages and events | Put stakes, time, place, host and open action near the top as relevant. Let long names wrap. Link directions and participation details directly. Keep sources and background available | Use secondary space for related meetings and resources |
| Weekly edition and calendar | Default to a readable upcoming list with day headings and filters. Provide month view as an option. Direct links land at the named agenda item with visible heading, change notice, issue and action. Preserve filter state on return | Offer list and calendar views with adjacent detail when useful |
| Search, elections, archives and educational material | Show current status, jurisdiction and date before supporting details. Provide labeled filters, clear reset and shareable links. Give wide comparisons an equivalent labeled list. Explain key facts in HTML beside PDF links | Expand comparisons into tables with headers and preserve the list option |
| EveryAction, donation, membership, volunteer and contact | Show purpose, recipient and next step before handoff. Keep a direct hosted link accessible if an embed fails. Check consent, errors, completion and return to SCCA with keyboard open. Preserve entered values where provider permits | Keep forms comfortably sized with visible labels and a clear return path |
| WordPress Command Center | One column with urgent changes, live priorities and Add new. Give each item named controls. Open a focused editor with back navigation, draft recovery, schedule and preview. Offer Move up/down without dragging | Pair list and preview or compare fields side by side |
| Import review and annotations | Show changed fields first. Stack previous source, new source and public value under each field name. Keep the source link, edit reason, public annotation and staff-only note visually distinct. Confirm scope before saving | Compare in columns, retaining explicit labels and keyboard order |

## Shared design rules

- Begin sketches at 360 CSS pixels. Check 320, 390 and 430 widths, landscape, tablet and desktop. Choose breakpoints where actual content stops fitting. Let readers zoom. Avoid page-wide horizontal scrolling, cut-off labels, fixed-height headlines and hover-only controls.
- Aim for 44 by 44 CSS pixel touch areas for standalone controls with separation between adjacent actions. Use persistent field labels, descriptive links, visible focus and logical keyboard order. Test a screen reader, text enlargement, reduced motion and high contrast. Keep anchors, focus, errors and save buttons clear of the virtual keyboard and fixed controls.
- Use the right input type and autocomplete where suitable. State Pacific time explicitly for schedules. Preserve edits on validation failure. Show a clear pending, saved or failed state. After an interrupted submission, verify the outcome before offering retry, particularly for donations and advocacy messages.
- Prioritize readable HTML, responsive photographs and stable image dimensions. Defer nonessential imagery, calendar scripts and third-party forms until needed. Keep the weekly list, direct links and urgent corrections usable on slow connections. Check cached views after a correction. Never cache private drafts in public pages.
- Apply the same review to existing plugins, official agendas, embeds and hosted flows. Record which steps SCCA controls. If an external destination fails, document the limitation and provide a verified alternative where available. A working link alone cannot establish successful completion.

## Acceptance before release

Test the following on actual iOS Safari and Android Chrome when available, plus narrow emulation, tablet, desktop keyboard and screen reader. Include a slow connection and a dropped connection while saving. Use safe test data and approved test environments for external forms.

1. From a weekly email, open a specific item, read the latest correction, find official participation instructions and return to the same item.
2. From home, find an issue, a partner-led event and a dated election recommendation. Confirm long titles and missing photos do not hide actions.
3. Find Donate and Join/Renew from an interior page. Follow an advocacy and an RSVP path with the embed available and blocked. Verify form errors and completion or record the provider step as untested.
4. From WordPress admin, add an event, feature it for a weekend, change the order, preview expiry and undo the placement with touch alone.
5. Resolve a changed meeting time, add separate public and private notes, and verify that only approved public information appears on the homepage, issue and edition. Repeat the import and check that the correction survives.
6. Interrupt a staff save, reopen the draft and handle a concurrent edit without losing work or publishing twice.

Record device, browser, viewport, input method, network condition, result, evidence and owner for each failure. Separate observed passes from untested steps. Prioritize inaccessible actions, misleading meeting information, exposed notes and lost edits before visual refinements.
