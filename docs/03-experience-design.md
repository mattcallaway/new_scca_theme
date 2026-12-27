# 03 | Proposed visual direction and user experience

**Mobile-first requirement.** Design every public page, external form journey and WordPress staff workflow for phones first. Preserve full functionality on larger screens. See [mobile acceptance tests](10-mobile-first.md).

**Status:** concept specification; not a design mockup or coded theme. All visual decisions require review against actual SCCA brand assets and accessibility tests. The later [DESIGN.md](../DESIGN.md) contract and [craft review](06-design-research-and-review.md) refine and supersede provisional styling in this document. Information architecture remains the priority.

## 1. Design positioning

A credible local environmental organizing hub for action, coalition building and public education, using strong civic editorial craft rather than a newspaper layout. See [organizing hub](07-organizing-hub-and-action-modules.md). Not a municipal government portal, a generic corporate charity template, a high-pressure conversion funnel, or a partisan campaign microsite.

The site should be pleasant, legible, quick and useful to a reader scanning today's local issues. Design for text-heavy policy information without producing walls of undifferentiated type. Use a strong headline, short brief, key facts, dates and clear action. Put visual interest in local photography, maps only when location genuinely matters, timelines and editorial typography. Do not use giant decorative headings, generic stock graphics or repeated category labels.

## 2. Visual language

- Keep the recognizable SCCA logo, subject to approved source asset and appropriate contrast/small-size treatment.
- Direction for palette (illustrative, not final tokens): dark evergreen primary, restrained leaf green accent, warm off-white background, charcoal text, a cool secondary blue for informational links and a distinct amber for limited caution. Use text/icons in addition to color for status. Verify all pairings.
- Use a strong, readable sans-serif UI/body font and possibly one restrained editorial serif for selected headlines if readability and weight permit. Prefer self-hosted or system fonts and minimal weights. Confirm licenses.
- Comfortable line lengths for articles (about 60–75 characters at default desktop text size), generous line height, and clearly distinct heading levels. Avoid all caps for extended text and long paragraphs on the homepage.
- Page gutters and a modest max-width; consistent spacing tokens. Do not wrap every content section in a redundant card or border.
- Real Sonoma County landscapes, field/organizing photographs, actual meeting venue photographs where relevant and licensed. Document credit, rights and alt text. Avoid unverified images of people or locations and synthetic representations of actual people.
- Preserve user-visible article context and dates. Visual vocabulary for active, monitoring, unknown, closed and historic should be calm and consistent.

## 3. Responsive layout concept

### Mobile (priority order)

```text
Logo / Search / Donate / Menu
Compact purpose
Featured priority + action
Meetings to Watch This Week
Active actions
Current issues
Upcoming events and coalition initiatives
Member support / Join or Renew
Updates, educational resources and elections (current guidance promoted when appropriate)
Footer
```

### Desktop

```text
[SCCA logo] Issues  Take Action  Meetings  Events  Coalitions  [Other routes] [Search] [Donate]
Approved compact mission / Join or Renew route
-------------------------------------------------------------------------------------------
Featured priority (issue, campaign, event,      | Meetings to Watch This Week
decision, or coalition initiative)              | Date/body: exact selected agenda item
Plain stakes and clear action or detail           | Why it matters / Issue / Agenda / Participate
-------------------------------------------------------------------------------------------
Active actions / concrete participation opportunities
-------------------------------------------------------------------------------------------
Current issues and campaigns                     Upcoming events and coalition initiatives
-------------------------------------------------------------------------------------------
Member support / verified impact                 Contextual updates and educational resources
Full site directory (including elections and archives)
```

If an eligible issue, action campaign, coalition initiative, election, decision or major event is the lead, the homepage editor may select it as the featured record instead of hardcoding a temporary banner. Mobile order is semantic HTML order; do not visually reorder in a way that conflicts with screen-reader and keyboard order.

Keep a visible Donate route and clear Join/Renew route. Header should remain useful without taking up a large fraction of small screens. Sticky behavior only if tested for zoom, keyboard focus, browser back, scrolling and anchored headings; don't use sticky donation overlays or obstructive popups.

## 4. Component inventory

| Component | Required content | Interaction and failure behavior |
|---|---|---|
| Site header | logo, short navigation, search, donate, membership path | Mobile menu with focus management, Escape close and clear current path. No hover-only controls |
| Coalition initiative/listing | approved partner identity, role, initiative/issue, date/status, public destination | Explicit attribution; no automatic endorsement; text-first directory |
| Reusable action/form | purpose, specific CTA, destination, active state, verified deadline, approved form binding | Hosted fallback, only approved supported embed, closed/unknown states, no raw arbitrary code |
| Issue summary feature | title, plain summary, key status, reviewed date, topic, CTA | One primary link or action and no repeated destination. Do not render unverified “current” labels |
| Compact issue listing | title, summary, status, jurisdiction/topic | One clear title link; default to unboxed editorial list, no duplicate nested links; works with or without image |
| Meeting/decision row | date, time or unknown, body, item, stakes, verified source | Agenda and participation link separate; flag past/canceled/unknown. Avoid date duplication |
| Weekly briefing | week range, curated verified items and a full-calendar link | Empty state says there are no selected upcoming items, not that government is closed |
| Action block | specific request, deadline, target/purpose, verification, public source | Removed from active feed when closed, date and closure remain visible in archive; never a misleading dead button |
| Article teaser / full article | title, summary/body, author, published date, related issue, sources | Fallback no-image design; meaningful link text, accessible headings and responsive embeds |
| Election summary | cycle, jurisdiction, office/measure, dated approved recommendation, rationale | Historical cycle labeled; results distinct from positions; no generic “vote now” after election |
| Event card / page | actual date/time, location, host, registration status | Upcoming vs past clear; no stale RSVP, preserve recap and resources |
| Status + date | literal status and meaningful date label | readable regardless of color; never an unlabeled badge; use timezone only where material |
| Source note | source title/body, date, locator when known | Direct official link, maintain source accessibility; qualify uncertainty |
| Timeline | dated decisions/updates/outcomes grouped by issue | chronological, semantic lists, expandable detail only where necessary |
| Filter/search panel | query, topic, jurisdiction, kind, status, year where relevant | accessible state labels, URL state, clear/reset, no wide unusable tables |
| Resource entry | title and reason to use, kind, jurisdiction, verified date | External links may identify destination without opening surprise tabs |
| Support module | short approved benefit/impact statement, donation/renewal link, other participation choices | preserve payment workflow; no public member tracking; don't claim tax benefits without approval |
| Footer | contact, institutional links, legal/privacy/accessibility and resource directory | keyboard usable; no third-party trackers introduced by theme |

## 5. Template narrative requirements

### Canonical issue (example template, not public copy)

- Issue title, geography, optional image, status and last verified.
- A short paragraph: what is happening, why it matters locally, what SCCA is doing (approved position or clearly attributed work).
- “Next decision” or “latest verified development,” not an empty placeholder if unknown.
- Active action only where verified; otherwise “Follow updates” or a link to background.
- Background, evidence and relevant public position, source list.
- An issue timeline (news, decisions, actions, outcomes) generated from relationships.
- Related issues, topic and contact/participation link.
- Historical or unverified status visibly distinguished at top. Do not replace a historical explanation with a modern claim silently.

### Meetings to Watch

- Clearly state date range, editorial selection and links to full calendar.
- Each curated item: body, verified meeting date/time, agenda item number/title, Issue Summary, Why it matters, what is being decided now, comment access and official agenda/source (when available).
- A canceled/postponed notice replaces action instructions. If a meeting time is unknown, do not show midnight by default.
- No raw imported listing should imply SCCA endorsement of action or issue.
- Keep guides for becoming a Board Watcher and submitting public comment accessible.

### Election cycle and single endorsement

- Heading includes election date/cycle, status (upcoming or archive), statement date and scope.
- Filter by jurisdiction, office or measure; show approved position and links to rationale.
- Keep recommendation separate from certified result and sourced outcome. Do not imply an endorsement based on a related article.
- Use visual “archive” treatment after election with old guidance still readable in context.

### News article

- Title, brief lead, byline or organization, published date and updated/reviewed if relevant.
- Clearly distinguish reporting, statement, analysis, explainer. Rich body with accessible images, captions, tables and links.
- Source links and related issue; correction note if warranted.
- Avoid huge hero image by default, sidebar distractions and duplicated article lists.

### Events

- Upcoming list uses real event start time, not order of published posts. Put date, location, hosts and RSVP status above promotional copy.
- Event detail includes access needs, cost, practical info, sponsor/partner wording as verified, and a clear RSVP link only if open.
- Past event page preserves historical details and provides recap/media only if supplied and approved. Do not retroactively alter original factual records without explanation.
- Canceled events show explicit state and omit RSVP.

### About, victories and history

Show how SCCA organizes, verified history, board/staff and land acknowledgment, and attributable outcomes. Avoid unsupported current membership or annual door counts; preserve dated figures with clear source and timeframe. Credit coalitions and partner roles faithfully. Maintain separate approved organizational identities and donation destinations.

## 6. Accessibility baseline (proposed WCAG 2.2 AA target)

Reference: [W3C WCAG 2.2](https://www.w3.org/TR/WCAG22/). This is a design target, not a certification of the existing site or a future guarantee.

- Use native landmarks, meaningful document title, coherent H1 and heading structure, semantic list/table markup, skip link, logical keyboard sequence and visible focus.
- Contrast targets: at least 4.5:1 for ordinary text and 3:1 for large text, with applicable WCAG exceptions; visible focus indicators and readable controls; never rely on color alone.
- Test keyboard-only navigation, screen-reader landmark traversal, 200% zoom, text resize, reflow at 320 CSS px without two-dimensional scrolling for ordinary text, and touch comfort. Prefer generously sized targets.
- Labels and accessible validation for search and forms, programmatically associated errors, no forced hover interaction, clear external destinations.
- Reduced motion preference, no autoplay carousels or videos as default. If unavoidable, provide proper controls.
- Accurate alt text for informative images; empty alternatives for decorative assets; captions or transcripts for meaningful media when available.
- Event times, dates, status and links understandable without imagery. Calendar has a list alternative and keyboard navigation.
- Form privacy and error feedback; ensure CAPTCHA/access alternative if required. Accessibility overlay does not replace semantic implementation.
- Test actual content including long headlines, missing image, large text, status combinations, table overflow, localized date formatting and archived events.
- Automated tests are useful signals, not substitutes for human checks.

## 7. Visual/editorial test cases

Use real representative text in local or staging prototypes with no private material:

1. One current issue with long title and multiple related decisions.
2. Historic issue with expired action alert and unknown outcome.
3. No selected feature, no upcoming event, no curated meetings; layout must remain intentional.
4. 2026 election archive with multiple jurisdictions and no live vote CTA.
5. Event with date-only or unknown time, canceled and completed versions.
6. Article without thumbnail and an extra-long title.
7. Calendar meeting imported with unknown date/time, postponed status or changed URL.
8. Mobile search results with multiple filters; back button retains state.
9. Keyboard user completes path to meeting agenda or donation destination; no hidden controls.
10. Slow response or broken embed: core information and accessible alternative still render.

## 8. Prototype options for review

- A: Modular organizing front door: featured priority and action, weekly selected agenda items, active campaigns and coalition initiatives. Recommended first design; purpose is action and education, not a news feed.
- B: Issue directory-first: compact lead and dominant topic/jurisdiction browse. Useful if public-site traffic is mostly seeking historical references.
- C: Action-forward bulletin: compact list of urgent or timely participation opportunities plus information and source context. Useful as an alternative composition or seasonal emphasis; never omit weekly meetings, coalition routes or member support.
- D: Conventional nonprofit landing page: hero, broad appeal, mission and donation. Do not recommend as baseline; it sacrifices civic utility.

Compare A and B with five real tasks, not visual preference alone. Use the same verified content and actual approved assets. Deliberate variations in composition matter more than color swaps. The craft review adds a third bulletin direction if useful. Build clickable low-fidelity wireframes after information architecture is reviewed; no live site changes at this stage.
