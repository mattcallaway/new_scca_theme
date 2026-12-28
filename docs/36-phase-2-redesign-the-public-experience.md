# 36 | Phase 2 — Redesign the public experience

**December 28, 2026 · [Phase 2.5 priority and timing plan](41-phase-2-5-priority-deadlines-and-discovery.md).** Proposed presentation extension preserves composition A and existing lead controls. Add a compact verified deadline or explicitly approved SCCA priority link within a meeting. No new banner, numeric staff score or automatic placement. A method closing must not hide a different valid method.

**Sonoma County Conservation Action · December 27, 2026 · Design and delivery plan for review**

**Recommended direction.** Open with a decision people can understand. Keep the place and issue finder close to it. Give each action a responsible decision maker, an honest deadline and a route a person can actually use. Make SCCA's organizing work visible through real Sonoma County places, people and outcomes. Keep membership support within reach throughout the journey.

**Scope of this change.** One planning document. No implementation, prototype, design asset, new dependency, menu edit, server change, publication, migration or live transaction. All proposed copy, layouts, measurements and thresholds below await review. The rendered examples and usability trials described here are future work.

| Read this first if you are… | Sections |
| --- | --- |
| Deciding what to approve | [Brief](#1-brief-and-boundaries), [homepage alternatives](#5-two-homepage-compositions), [decisions](#19-decision-record) |
| Editing the site or writing the weekly email | [Meeting experience](#7-meetings-to-watch-and-agenda-items), [campaigns](#8-campaigns-actions-and-membership), [staff controls](#13-how-staff-run-the-design) |
| Designing navigation and templates | [Tasks](#3-visitor-tasks-and-content-rehearsal), [navigation](#4-navigation-and-route-preservation), [homepage rules](#6-homepage-composition-rules), [other pages](#9-hubs-and-supporting-pages), [visual direction](#10-visual-system-and-identity) |
| Preparing implementation or QA | [WordPress handoff](#14-wordpress-handoff), [delivery](#15-delivery-sequence), [testing](#16-visitor-and-staff-research), [acceptance](#17-acceptance-matrix), [release](#18-release-and-recovery) |

## 1. Brief and boundaries

### The decision to make

Imagine a Petaluma resident opening a weekly email on a phone outside a meeting. Their immediate questions are whether the hearing is still happening, what the item means, where to go and how to speak. A neighbor who reaches the homepage after the vote needs the decision and the next opportunity. A long-time member may want to renew without reading another appeal. All three deserve a short, recognizable path.

The homepage can give one story special weight without forcing every visitor through that story. The main design problem is **how to preserve the context of a local decision while giving people different ways to enter, participate and return**.

### Relationship to prior work

This is the public redesign phase in the December 27 assessment. The earlier roadmap also uses P2 for a discovery milestone and backlog priority. Use work IDs beginning with **UX2** for this plan to avoid confusing those efforts.

The remote checkpoint is [658e443](https://github.com/mattcallaway/new_scca_theme/commit/658e443215fce32b35d74329aab481a7416ee777) on [draft PR #1](https://github.com/mattcallaway/new_scca_theme/pull/1). It contains the [Phase 1 plan](35-phase-1-connect-what-we-built.md). The latest documented packages at that checkpoint are SCCA Action 0.3.0-alpha.1.13 for gomadr and Site Core 0.3.0-alpha.4. Phase 1 is a proposal at this checkpoint. Do not assume synchronized modules, consistent eligibility or corrected live links are already available.

| Area | Phase 2 responsibility | Dependency or later work |
| --- | --- | --- |
| Navigation | Simplify labels, organize the menu, make mobile navigation predictable, preserve old paths | Phase 1 verifies destinations, link owners, calendar and form routes |
| Homepage | Set reading order, feature a campaign or decision, show relevant local activity and usable empty states | Phase 1 decides which records qualify for each selection |
| Meetings and agenda | Explain the decision, help a reader attend, comment, verify or follow up | Phase 1 reconciles identity, time, status, public approval and scope |
| Action | Present the best approved current next step and the existing safe fallback | Phase 3 handles new EveryAction bindings, petition systems and action infrastructure |
| Partners and results | Give approved partner activity and documented victories meaningful placement | Phase 4 handles enhanced profiles, voting histories and outcome tracking |
| Membership | Make verified Donate and Join or renew paths easy to find and understand | No payment processing, CRM writes, new giving rules or assumptions about tax treatment |
| Editorial work | Specify role-based preview, modular placement and guardrails required for the design | Preserve the Command Center and importer. Do not rebuild their workflows |
| Language and media | Prepare for longer labels, preserve authentic local identity and test image-free layouts | English only for now. No generated imagery in drafts, production, textures, illustrations, icons or placeholders |

**Can proceed before Phase 1 implementation:** route inventory, content selection, rights review, plain-text navigation tests, paired layout studies and evaluation scripts after separate approval for those activities. **Must wait for Phase 1 evidence:** declaring any selected experience accurate, connecting modules to live data, certifying dates or treating a preview as release-ready.

### Definition of success

A first-time visitor can describe the issue, name the actual decision maker, identify a useful next step and verify its source. A returning visitor can reach their familiar calendar, campaign, election record or donation route. A staff editor can change the priority once and explain what visitors will see as it opens, closes or moves. The site remains worth visiting when there is no campaign deadline.

## 2. What the evidence says

Use the [design contract](../DESIGN.md), [selected hybrid](../design/hybrid/README.md), [restored-site audit](16-restored-site-audit.md), [navigation evidence](21-alpha-navigation.md), [layout checks](22-alpha-layout.md), [hybrid field notes](23-alpha-hybrid.md) and [December visitor findings](35-phase-1-connect-what-we-built.md#1-verified-starting-point) together. These are dated observations from different builds. This planning pass reviewed repository files and prior evidence. It did not remeasure either server.

| Evidence | Interpretation for design | What to verify before choosing a layout |
| --- | --- | --- |
| The earlier staging header exposed 25 primary links and five submenu controls. The utility strip, primary navigation and footer repeat destinations. | A large menu places the burden of understanding SCCA's internal categories on a new visitor. | Which labels do residents choose first? Which older routes are used directly from email or search? |
| The selected hybrid has a wide lead, participation in the middle and a schedule alongside. The narrower middle now also holds the finder. | The additional task changes the space calculation. A long result competes with a separate action and volunteer request. | Compare the same long result with one, four and zero upcoming meetings. |
| The observed August SMART story, Santa Rosa action and unrelated local results shared the first screen. | Proximity can imply a relationship even when each fact is accurate. | Can a reader identify who actually decides the station question? |
| Selecting Petaluma and Water changed the finder but left Santa Rosa prompts elsewhere. | A layout can clarify scope only if the record set is correct. | Require the Phase 1 scope test. Styling cannot repair an incorrect destination. |
| The SMART lead showed a blank region despite a loaded asset. An earlier photo-first mobile option delayed useful links. | A photograph earns its space through evidence and context. The task must survive a failed image. | Inspect actual crops, loading, responsive sources and reserved height with the optimizer active. |
| “All meetings” and the footer meeting archive served different purposes. The coalition directory and new archive differed too. | Similar labels need distinct promises. | Verify a useful destination before surfacing each route. |
| The original homepage gave extensive space to election endorsements after the election. | Dated public work requires clear historical context and a planned end to promotional treatment. | Check election-week and post-election layouts without creating new endorsement records. |
| The restored site has legacy builder content and embedded forms. | A native theme header does not guarantee every page is free of its old navigation or styles. | Inspect representative templates, empty pages, forms and the calendar individually. |

**Keep** the original leaf wordmark, strong green typography, rust emphasis, fine rules, dated public information, visible donation control and the ability to compare a decision with an action. **Change** the equal visual competition, generic “Read more” links, repeated volunteer requests, ambiguous destinations and content that leaves a hole when it is unavailable.

The [design research](06-design-research-and-review.md) and [brand notes](12-brand-and-language-plan.md) provide useful constraints. Avoid a centered slogan above a stock landscape, a screen of interchangeable icon tiles, rotating headlines, decorative badges, gradients, fake counters, automatic motion and generic “Make a difference” copy. Use the date, locality, item number, source and an intelligible verb as the main visual signals.

## 3. Visitor tasks and content rehearsal

### 3.1 Paths worth designing first

| Visitor intent | Likely entrance | First thing that must be legible | Successful exit or return |
| --- | --- | --- | --- |
| “The email says item 12. Is the meeting still on?” | Dated email link | Correct occurrence, updated status and item | Verified attendance instructions or explicit cancellation, then a route to current activity |
| “What's happening with water in Petaluma?” | Home or a shared combined hub | Selected scope and nearest relevant decision | Matching item, comment path if open, or a clear absence of a current ask |
| “I heard about a campaign. What does SCCA want?” | Search or social link | Goal, responsible body, SCCA position and evidence | One appropriate action or current status |
| “I only have a few minutes.” | Take Action | Real choices with deadlines and method | A verified destination with an accurate description of the next step |
| “Which meetings are coming up?” | Menu or reminder | SCCA selections and full calendar clearly distinguished | Correct public agency, meeting date, time confidence and official link |
| “Where can I volunteer regularly?” | Get Involved | Role, activity and contact or signup path | A credible next step and expectations where verified |
| “Who else is working on this?” | Issue or partner link | Named partners and their specific involvement | Approved partner information or joint event |
| “What did we accomplish?” | Member email or About | Dated, documented outcome and credit | Related work, ongoing concern or membership |
| “Is this endorsement current?” | Search result from an old election | Election date, cycle and archived/current status | Correct cycle, process and approved position |
| “I want to renew.” | Any interior page | Recognizable membership language | Correct approved route without a forced general appeal or form submission during QA |

### 3.2 Use the same material to compare designs

Prepare a content manifest before drawing screens. Record the public URL or authorized test identifier, content owner, evidence date, status, allowed public fields, caption and rights status, link target, review date and approved fallback. The manifest is a test aid. Real people, private notes, raw uploads and contact lists stay outside Git.

| Rehearsal set | Material | What it exposes |
| --- | --- | --- |
| A · Local reporting | The dated August 21 Geyserville SMART article and a verified local image if cleared | Long headline, independence from a Santa Rosa calendar, honest distinction between planning and implementation |
| B · Decisions | December 28 synthetic week and Petaluma + Water example from Phase 1 | Several issues at one sitting, multiple tags, testing a selection and returning to it |
| C · Urgent | A reviewed historical campaign represented at a frozen open state and again after close, with inert links | Deadline prominence, action retirement, link safety and the new hierarchy after expiry |
| D · Sparse | One tagged post, no approved local action, zero featured meetings, no lead photo | Whether the site remains credible and useful without filler |
| E · Dense | Four featured meetings, six agenda entries on one, a partner event, an eligible alert and a long source name | Prioritization, duplication, wrapping, overflow, focus and scroll cost |
| F · Legacy | Board and staff biographies, history, full calendar, donation page, resource directory and a dated event | Old builder styles, repeated mastheads, embedded content and deep links |
| G · Trust | A correction, a cancelled meeting, an expired form, a lapsed election cycle and a partner-led event | Whether a visitor can avoid the wrong action and tell who is responsible |

Use genuine past material with its date visible or conspicuous fictional labels in isolated test views. Never publish rehearsal data, impersonate an agency, invent an SCCA position or label a historical success as a current opportunity. Existing staging previews can support density checks. Run true empty states separately.

## 4. Navigation and route preservation

### 4.1 Two navigation options for a fair test

| | A · Six specific choices | B · Five broader choices |
| --- | --- | --- |
| Primary labels | Take Action, Meetings, Issues, Campaigns, Get Involved, About | Take Action, Local Government, Our Work, Get Involved, About |
| Strength | Meetings and issue browsing are explicit. Campaigns remain prominent. | Fewer labels and more room for long text. Combines related educational material. |
| Main risk | People may confuse Take Action with Get Involved, or Issues with Campaigns. | “Our Work” hides the difference between a topic, campaign and election. “Local Government” may sound like a government website. |
| Same in both | Visible Donate, search, home through the full logo, direct access to membership, contact, elections, news and partners | Same destinations, content and control behavior |

**Recommend A for the first prototype.** SCCA's meeting coverage deserves a visible name. Test “Meetings” against “Meetings & Decisions” and “Get Involved” against “Volunteer & Join”. If participants repeatedly choose the wrong branch, change grouping before adjusting font size. Collapse to a menu before labels collide. Do not compress everything to fit a desktop row.

### 4.2 Recommended destination map

Each top-level label goes to a useful overview. A separate disclosure opens its children. Never require a second click on a label that appears to be a link but only toggles a panel.

| Primary destination | First content on overview | Children and permanent routes |
| --- | --- | --- |
| **Take Action** | Current, verified opportunities with method and closing date | Open actions, how to comment, attend a meeting, contact a decision maker where a verified resource exists |
| **Meetings** | Curated Meetings to Watch, followed by clear access to broader coverage | Full government calendar, find by place, meeting archive, how to follow a board |
| **Issues** | Browse by issue and place with latest local activity | All approved topics, place directory, issue background, environmental health and relevant resources |
| **Campaigns** | Current SCCA and joint campaigns with goal and status | Active work, campaigns with partners, documented victories, past campaigns and election work |
| **Get Involved** | Choose a role or support route | Volunteer, become a board watcher, events, coalition directory, join or renew, email updates where verified, jobs |
| **About** | Who SCCA is, how it organizes and how to reach it | Mission, board and staff, history, land acknowledgment, contact, media and public resources |
| **Donate** | Direct approved giving path | No disclosure or intermediate marketing page required |

**Utilities.** Keep News, Elections, Contact and Join or renew accessible with plain labels. Test one short utility line on wide screens. Remove the existing date strip when it adds no meaningful time context. Show the Pacific date beside meeting coverage instead. On phones move utilities into the first level of the menu with clear grouping and put a membership link in the footer. Preserve a visible search affordance. During a verified election window, surface the cycle in the homepage priority area as staff choose. Do not bury elections solely in archived campaigns.

**Footer.** Group practical links under “Find local information”, “Work with us” and “About SCCA”. Include the approved donor and membership links, contact, privacy and required organizational disclosures. Use one clearly named route for the staff meeting archive and another for the full public calendar. Do not generate the entire footer from post types if doing so points at empty archives. Preserve a Home text link in the footer for people who do not recognize a logo as navigation.

### 4.3 Crosswalk for the inherited menu

This table identifies the intended home for existing material. A navigation move leaves the underlying page URL unchanged. Inventory actual menu IDs and slugs in an authorized copy before editing. Do not manufacture a permalink from a proposed label.

| Existing route or group | Future discovery path | Migration check |
| --- | --- | --- |
| Home, logo, site name | Logo and footer Home | Correct local root, useful accessible name, clears a public filter deliberately |
| About Us, Board & Staff, History, Land Acknowledgement | About and footer | Preserve deep links and biographies. Confirm preferred spelling with staff without silently renaming slugs. |
| News, Environmental Health | News utility, Issues and contextual links | Keep the original archive reachable even before retrospective tagging |
| Oak and forest lands, toxic-free work, Felta Creek, water quality trading, Plastic Turf | Campaigns and corresponding issue background | Verify current or archival status individually. Confirm the subject matches the target. |
| Events | Get Involved and a dated contextual link | Show upcoming and past separately. Never use a past RSVP as an open invitation. |
| Our Victories | Campaigns and About | Keep old victory links, dates, evidence and coalition credit |
| Media, government and information resources | About resources, plus relevant sections under Meetings and Issues | Preserve the resource directory and official links. Do not duplicate editable page bodies. |
| Related Organizations, Coalitions | Get Involved and partner-led campaign sections | Prefer the verified substantive directory until profiles are ready |
| Support, Donate, membership | Dedicated Donate and Join or renew | If the organization has one shared form, disclose its actual choices. Do not invent separate workflows. |
| Get Involved, Join Our Team, Contact | Get Involved for participation and employment, Contact utility for general inquiries | Test employment versus volunteering wording and the correct receiving organization |
| Elections, endorsements, old voter guides | Elections utility with dated archive | Make the cycle unambiguous even when a visitor arrives directly |
| Existing calendar page and public meeting archive | Meetings with two descriptive child links | Test bookmarked routes, full calendar month/list and return from a meeting |

**Acceptance for the crosswalk.** Every existing navigation destination has an owner, old URL, proposed entry point, verified final destination and disposition. Keep aliases by linking to the same canonical content. If a genuine URL change becomes necessary, plan a specific permanent redirect, retain supported query parameters and test the final subject. No blanket domain substitutions, catch-all redirects to Home or destructive menu replacement.

### 4.4 Menu, search and keyboard behavior

- **Wide header:** full wordmark, primary choices, search and Donate. Align the logo and labels without resizing the type to keep a failing row. Expand a single group below its trigger, within the viewport. Close sibling groups. Parent pages remain linkable.
- **Phone header:** start with logo, Donate and a text Menu control. Include search at the top of the expanded panel when a separate search control would crowd the wordmark. Test a visible search alternative with real labels. Keep critical navigation usable with no scripting. No sticky bottom bar covering sources or form buttons.
- **Interaction:** Enter follows a parent link. Enter or Space toggles a disclosure. Expose name, expanded state and controlled region. Escape closes the innermost open panel and returns focus to its trigger. Tab follows visible content once. Outside click may dismiss but cannot be the only exit. Opening search closes the menu and vice versa. Avoid hover-only navigation and nested flyouts.
- **Mobile pattern:** prefer a push-down disclosure in document order. If an overlay is later chosen, explicitly manage background focus, close control, scroll position and focus return. Validate closing on navigation and viewport changes.
- **Search:** real label and submit control, visible focus, query retained on results, distinct page title and useful recovery suggestions. Show type, place, date and expired status when available. Keep old articles findable. Do not show private agenda post types or internal matching notes. An agenda match should lead to its public meeting or hub only if the approved projection supports that feature. Defer a new search index.
- **No menu assigned:** use a short reviewed set of verified routes. Never guess links or expose an unreviewed list of all pages as the designed navigation. Test missing plugin and missing settings separately.

## 5. Two homepage compositions

Both studies should use the same text, dates, source links, priority status, SCCA logo and available photograph. Compare them first at 360px and then at desktop width. Change one variable at a time. Do not give one option better content, shorter headlines or a more appealing image.

### A — Lead decision with a nearby local finder

**Recommended first study.** Evolve the chosen hybrid. The top row has two unequal areas. A wide left area presents one specific priority. A narrower right area asks “What's happening in your community?” and holds both filters, the applied scope and a compact outcome. Put Meetings to Watch across the available width immediately below. On broad screens align its date, decision and participation text so a resident can compare meetings. Move the general volunteering invitation away from the action for a specific hearing.

| Reading sequence | Desktop treatment | Phone treatment |
| --- | --- | --- |
| Header | Compact masthead and stable Donate | Wordmark, Donate, Menu |
| Exceptional notice | One short, clearly dated line across the page when warranted | Full message wraps. No carousel, ticker or clipped alert. |
| Priority | Roughly three-fifths width. Place, status, headline, consequence, next step, one relevant image if useful. | Place and status, headline, short explanation and primary task. A text jump reaches the schedule. |
| Local finder | Remaining width. Both labels, selections, submit, applied scope and next relevant pointer. | Immediately after the brief priority. On a selected arrival the applied scope comes before the result. |
| Meetings | A shared date column and broader issue text. Actions stay adjacent to the relevant item. | Date and status above the decision, action and source. No sideways scrolling. |
| Photograph | Can sit below priority text while the finder occupies the other side. Keep it compact enough that the schedule starts promptly. | A nonessential photo can follow the first decision group. Keep documentary evidence beside its explanation. |
| Continuing work | Staff-ordered campaigns, relevant events and coalition work. Follow with documented impact, news and member support where useful. | One meaningful sequence. Collapse absent sections completely. |

**Why try it.** With only two competing areas, the finder can explain a match and a campaign can show its action without an unrelated volunteer pitch. A four-month schedule no longer occupies the same visual rank as an urgent decision. The primary risk is pushing meeting coverage too far down, particularly with long priorities. Compare first meaningful links, time to the first decision and scroll effort against the existing hybrid.

### B — Local decisions first, with a separate campaign feature

Start with a short place-and-issue form across the content width. Immediately below, show the next decisions as a compact dated list with one adjacent explanation for the most urgent verified action. A larger documentary photograph and the staff campaign feature follow the decisions. Put partner and member participation near that feature. This arrangement applies the visitor's selection before giving any particular campaign space.

On mobile show the site identity, urgent notice if qualified, compact choices, first relevant decision and a link to the rest. Follow with the campaign and authentic image. On a quiet week the form should lead directly into a current issue or brief explanation of what is available, without an empty calendar consuming the first screen.

**Why try it.** Frequent weekly readers may reach the right hearing faster. The risk is that visitors see an impersonal calendar and miss SCCA's point of view or a countywide priority. Avoid the look of a search engine home screen by including one concrete example of the work in the first reading sequence.

### How to choose

Keep the current three-column hybrid as the comparison control. Rehearse all three with a deadline tomorrow, a quiet week, an active regional campaign, a combined filter and a missing photograph. Ask participants to name the priority, responsible agency and next action before explaining the interface. Record first click, task time, backtracking, wrong agency and ability to get to membership. A mistaken recipient or implied endorsement disqualifies a composition until repaired.

Prefer A if it preserves the local lookup performance of B and improves comprehension of SCCA's role. Prefer B if weekly tasks are substantially faster without making the priority or membership hard to find. Keep the current hybrid if neither alternative improves task completion. The change from the selected three-column study requires explicit design acceptance before implementation.

## 6. Homepage composition rules

### 6.1 One clear role for each module

| Module | Required content and primary task | Editorial control and limiting rule | Empty or closed state |
| --- | --- | --- | --- |
| Urgent notice | Named subject, action verb, genuine cutoff and direct next step or safety correction | At most one. Use verified time-sensitive content. A cancellation affecting the featured item takes precedence over the original ask. | Leave no empty strip. No countdown, invented urgency or auto-rotation. |
| Featured priority | Place or scope, status, human headline, one or two explanatory sentences, primary link, optional source and photo | One active eligible choice. Respect feature dates and approved fallback. A general post can lead for education without becoming an alert. | Use allowed current background or a compact introduction to the finder. No obsolete request. |
| Local finder | Two persistent labels, Show updates, reset, scope heading, nearest decision and latest distinct update | Single selection for the page. A compact preview leads to the full hub. | Use wider choices specified by Phase 1. No unrelated generic action. |
| Meetings to Watch | Responsible body, actual date and time status, decision summary, verified participation path and source | Up to four marked eligible occurrences, grouped by meeting. Show which sitting owns each action. | Tell readers whether there are no selections or coverage is unconfirmed. Link to the broader calendar. |
| Campaigns | Active public goal, status and next step | Start with one substantial feature and up to two shorter links when available. Exclude the existing lead. | Collapse if none. Keep the campaign directory accessible from navigation. |
| Events | Date/time, location or online status, host and accurate participation label | Show the next few approved events, with urgency based on real registration dates. | Past events stay in the archive. No “Register” after close. |
| Coalition work | Named partner, specific shared work, origin and purposeful link | Use a current joint effort or a credited partner activity. Guard against implied endorsement. | Offer the verified directory where useful. Never fill with a wall of logos. |
| Results and history | One documented change, its date, who contributed and supporting source | Distinguish a milestone from an outcome. Use an existing approved record or historical article. | Omit if no credible evidence is available. |
| News and education | Up to three dated updates or explainers, plain links to all news | Prioritize useful context over raw recency. Do not repeat the feature or reclassify a recap as an event. | Skip the block. Retain archive access. |
| Membership | A concrete reason member support matters, verified primary route and renewal path | One modest contextual invitation plus persistent header Donate. No automatic interception. | Only verified routes. Flag missing links privately. |

The limits above are presentation proposals except where Phase 1 already specifies behavior. A maximum is not a quota. Resist the urge to invent content to balance two sides of a layout.

### 6.2 When the same record qualifies more than once

1. Show any urgent correction with the affected decision before considering promotional slots. A visitor must not miss a moved room because the same meeting already has a headline.
2. Use one primary explanation and action per decision. If an urgent notice already carries the sole action, let the feature explain the stakes and point to the detail. Avoid two identical large buttons.
3. Keep a chronological entry in Meetings to Watch even if the meeting is also the lead. Use a short reference and a precise link to the fuller explanation. A person scanning dates should still find it.
4. Collapse repetitive partner, event and news entries. A relevant source, accessible alternative, separate membership task or distinct action can remain even when it shares a URL. Deduplicate by task and record before comparing destination strings.
5. Never hide a deadline, cancellation, source or host attribution to satisfy a visual content limit. If space runs out, shorten the introduction or move background to detail.

### 6.3 Regional and filtered home

| Scenario | First meaningful content | What must change elsewhere |
| --- | --- | --- |
| No selection, active campaign | Staff priority and one genuine next step | Regional finder and separate upcoming decisions stay available. |
| Petaluma + Water with an approved action | “Water in Petaluma”, applicable action and its deadline | Meetings, matching posts and partner work reflect the same pair. No unrelated Santa Rosa instructions. |
| Water across the county | Scope label and nearest water decision with the jurisdiction named | Each row identifies its own decision maker. City-specific forms remain attached to the correct city. |
| Sonoma County jurisdiction | Clearly named county authority | Avoid conflating it with all jurisdictions or City of Sonoma. |
| Current decision, no approved action | What is being considered and how to verify it | Show attendance or source information where verified. No invented SCCA position. |
| Nothing matches both filters | A short explanation and deliberate links to broaden the place or topic | Keep both choices visible. Do not reintroduce an unrelated feature halfway down the page. |
| No upcoming meetings this week | Honest coverage statement and next known date under “Upcoming” | Keep the broader calendar available. Do not suggest no government meetings exist. |
| Major site-wide matter during a narrow selection | A separate regional link only where Phase 1 permits it | An exception must have a reviewed basis and scope label. No implicit override. |
| All optional content absent | Identity, useful navigation, finder or verified directory, contact and membership | No empty columns, orphaned headings, test text or unexplained blank image. |

### 6.4 Three editorial rehearsals

**Ordinary week.** Start with an approved continuing campaign. The latest article is supporting evidence. A visitor can reach this week's selected decisions without reading the article. One relevant partner contribution is visible near its subject.

**Deadline week.** A confirmed cutoff is approaching. Give the deadline and direct action the clearest emphasis. If it is the same campaign as the feature, show the issue once. When the window closes, test the change in a warm cache and on an already-open page. Background remains useful and the closed form disappears.

**Week after the decision.** Preserve the dated item and correction trail. If minutes or a verified update are unavailable, say the outcome has not been confirmed. If an approved update exists, link to it and credit the people or partners accurately. Do not automatically declare a victory.

## 7. Meetings to Watch and agenda items

### 7.1 Design the decision before the calendar

A meeting date helps someone plan. The reason to attend usually lives in an individual agenda item. Use the meeting as the parent and the question being decided as the dominant text. Make participation and sourcing available without requiring a reader to interpret an agenda PDF first.

**Preferred presentation.** One chronological group per occurrence. The date, status, location and official materials appear once. Beneath them, show public item summaries with enough separation to tell which action belongs to which item. Use a prominent but compact date treatment drawn from SCCA's printed notices. Avoid a repeated card for every agenda number.

**Alternate presentation.** A sorted list of decisions across bodies with a smaller date and agency line under each. This can work on an issue hub where the reader is comparing one topic across jurisdictions. It risks repeating the same attendance details and hiding that several items occur at one hearing. Use grouped occurrences for the homepage and meeting view. Test the decision list on issue-first views only.

| Surface | Information required before leaving it | Deeper material |
| --- | --- | --- |
| Homepage group | Status, date, agency, first matching decision, brief stakes, next step and number of further matching items | One descriptive link to the correct sitting and a separate official agenda |
| Weekly list | Actual week range, selected dates, authority, location or online status, issue headings and corrections | Item anchors, full meeting and full calendar |
| Activity hub | Issue, official item number when known, parent meeting, relevant summary, public rationale and agency | Item-specific action and source when available, full meeting context |
| Meeting permalink | Full occurrence identity, time confidence, venue, participation method, published items, sources and status | Longer public explanation, related campaign or outcome, historical updates |
| Full government calendar | Broader coverage, source and agency, indicators of verified SCCA coverage where supported | Existing calendar controls, agency details and linked analysis |
| Historical record | Original date, past status, corrections, proposal at the time and verified outcome if available | Continuing issue and subsequent activity |

### 7.2 Reading order on an occurrence page

1. **Correction or cancellation.** A status change should precede any old attendance information. Preserve the original date for recognition when appropriate.
2. **Who, when and where.** Full governing body, session type, date including year, verified local time, Pacific label, venue or online details and a verified route to the official notice. An item number is not a time estimate.
3. **Issues SCCA is following.** A short in-page index when multiple items exist. Use the public title and item number. Clearly distinguish the selected subset from the complete agency agenda.
4. **What is being decided.** A direct factual summary followed by the separate SCCA interpretation. State whether it is a hearing, recommendation, discussion or vote only when verified.
5. **What a resident can do.** One specific method, correct recipient and cutoff. Offer a distinct accessible alternative when confirmed. A link to instructions must say so.
6. **Evidence and continuation.** Staff report or agenda locator, public source, related issue, latest verified correction and return to the prior scope. Public history should remain understandable without the original email.

### 7.3 Example of the content hierarchy

The following is an English text specification for the existing synthetic test case. It is deliberately incomplete where real evidence is missing. It must never appear as a genuine public notice.

> **DEMO · Fictional meeting for layout review**  
> Wednesday, December 30, 2026 · Petaluma test forum  
> No meeting to attend
>
> **D05.A · Water and wildlife**  
> A one-sentence description of the proposal belongs here.
>
> **Why SCCA is following it**  
> A reviewed explanation should identify the local impact and distinguish it from the agency's description.
>
> **Other water items at this meeting**  
> D05.B · Creeks and open space

An approved real item can add a verified action such as “Read the public comment instructions” and a separate “Official agenda” link. Omit active participation controls from the synthetic example. Never imply that a particular Petaluma vote, room, time or comment deadline exists.

### 7.4 Multiple items, ongoing concerns and direct links

- With one item show the summary without an extra expansion step. With several, show the most relevant approved item and a link labeled with the remaining count. Prefer the existing official order unless an approved urgent priority warrants a clear exception.
- On the detail page preserve the complete approved list, a stable link for each public occurrence and a way back to the top. Do not rely on the ordinal position in a list, a headline slug alone or the current order of hub pagination for email links.
- If a dated email points to an item below a disclosure, reveal that item and its correction automatically when safely supported. With scripting off the anchor must still lead to readable content. Never expose a private object as a public item endpoint.
- When an item is withdrawn, the public meeting may retain a general correction without revealing withdrawn text. If the original item has no authorized public history, direct readers to the meeting status and relevant official source. Verify the response with the editorial owner.
- In a filtered view, indicate how many matching approved items are displayed. Offer “See the full meeting” to expand context. Distinguish additional SCCA summaries from the agency's full agenda.
- A staff-highlighted recurring concern belongs under a clearly separate heading such as “An ongoing issue in this community”. It is never assigned a fictional agenda number. Do not imply that open comment permits discussion of that concern without verified participation rules. Present only reviewed content the underlying system can safely support. Keep unsupported placement ideas out of the initial public build.

### 7.5 States that must be visually different

| State | Lead wording or treatment | Action treatment |
| --- | --- | --- |
| Official details confirmed | Actual date, time, venue and source | Appropriate verified action |
| Time unknown | “Time to be confirmed” near the date | Link to verified official information. No invented start time. |
| Changed | Prominent correction with current information and date checked | Hold obsolete directions and links until revalidated. |
| Cancelled | Explicit cancellation and original occurrence identity | No attendance or comment invitation for that sitting |
| Started or same-day uncertainty | Give the start time and official status route | No unsupported “Join now” or assurance of open comment |
| Past, outcome unknown | “This meeting has passed” with dated proposal | Link to minutes if verified or to continuing activity |
| Decision verified | Date, outcome, evidence and any next step | Only independently active follow-up |
| No public items | Meeting facts and official source where eligible | No claim of SCCA support or opposition |
| Unverified coverage | Explain the limit of what SCCA has checked | Provide the appropriate agency route if available |

The label and date must carry the meaning even when color is unavailable. Never use dimmed text for information that prevents a wasted trip.

## 8. Campaigns, actions and membership

### 8.1 Give a campaign a public goal

A campaign page should answer “What is SCCA trying to change, who can change it, and where can I help?” An issue hub instead gathers related activity across time and jurisdictions. A news article explains one development. Preserve those distinctions in titles, breadcrumbs and links.

| Component | Recommended order and content | Editorial checks |
| --- | --- | --- |
| Campaign opening | Name the desired change in specific language, identify the place or body and state the current stage | An existing campaign page or issue record must have approved content. Do not infer a campaign from a tag. |
| Next step | One open request with cutoff and target, or a factual status update | Confirm the recipient and final destination. Remove obsolete asks in both fields and body copy. |
| Why it matters | Concise local consequence, an explicit SCCA position when authorized, link to evidence | Separate verified facts, analysis and desired change. No fabricated consensus. |
| What happens next | Next milestone, associated meeting and current official material | Describe the scope of the decision. Planning authorization is distinct from construction funding. |
| Work with others | Identify the partner, activity and lead organization | Verify permission, role and destination. A coalition relationship does not establish every partner's position. |
| Background and record | Short dated history with supporting articles and source documents | Use existing content. Do not create an unsourced timeline. |
| Further participation | Volunteer or membership invitation when the primary task is complete | Keep support accessible without implying earmarking or required payment. |

**Alternative treatments for review.** For a time-sensitive campaign put the decision and next step immediately together. For an enduring issue with no current deadline open with an explanatory question and recent developments, then a way to follow it. Avoid empty “Act now” framing on an educational page.

**Historical SMART rehearsal.** Present the August 21 article with its original date and the distinction between a planning step and later funding or construction approval. Use “Read the station update” when that is the supported next step. A Santa Rosa comment form cannot serve as a substitute. Check the current stage with the editorial owner before using this material as an active campaign.

### 8.2 Action index and destination contract

Organize the first view by what a visitor can actually do. Separate expiring decisions from ongoing roles. Show the method, date, place and responsible organization before the link. A short list of real opportunities is better than a grid promising petitions, calls and forms that have no active destination.

| Actual destination | Suitable link text | Avoid |
| --- | --- | --- |
| Official guidance | “How to comment at the meeting” | “Send my comment” |
| Approved form for an open campaign | “Write to [verified decision maker]” | Promising that clicking alone sends a message |
| Published public notes | “Read SCCA's talking points” | Exposing proposed staff notes or unpublished email drafts |
| Meeting details | “View attendance details” | “Attend now” when time or method is uncertain |
| Partner registration | “Register with [partner]” | Presenting the event as SCCA-hosted |
| Closed action | “See what happened” when supported, otherwise “Follow this issue” | A disabled button with no explanation |
| No matching action | “See all [place] activity” or a separately labeled broader route | An unrelated action chosen simply because it is new |

Use estimated effort only where measured or reviewed. Do not promise one minute for a form the team has not tested. Keep an approved external fallback visible if an existing embed fails. Respect an external confirmation page. Do not simulate success, intercept submissions, transmit the visitor's filter selection or create tracking profiles.

### 8.3 Member support

**Persistent route.** Donate should be discoverable in the first header on home and interior pages. If a sticky header is considered, prove it does not cover anchors, error summaries, disclosures or form controls at large text sizes. A standard header with a reliable footer is the first choice.

**Contextual route.** After a substantial explanation, use one short sentence connecting member support to monitoring decisions, researching proposals and bringing residents together. A possible line for staff review is “Member support helps SCCA follow local decisions and keep residents informed.” Use “Join or renew” only when the destination supports the advertised task. Avoid unsupported claims about donation use, benefits or deductibility.

**Giving page.** Put the recognizable giving purpose and the path to the verified form ahead of a long appeal. Preserve donor disclosures and accessibility. Distinguish the primary organization from any separate educational fund or legacy giving program. Check labels, organization name, form host, recurrence choices, keyboard order, loading, privacy and fallback read-only. Do not preselect a gift, invent fund information or complete a real transaction.

**Differentiate membership, volunteer and newsletter choices.** Public comment is never conditional on donating. Keep the campaign step visually dominant on a decision page. The member route should remain easy to find without planting an appeal between the decision and its official source.

## 9. Hubs and supporting pages

### 9.1 Place, issue and combined hubs

Keep one consistent finder on the homepage and full hubs. A scope heading such as “Water in Petaluma” verifies what the visitor selected. Beneath it make the filters and reset available without forcing readers to reopen a menu. Use current string labels for places and acronyms. Make “All jurisdictions” distinct from “Sonoma County”.

| Part | Visitor experience | Fallback |
| --- | --- | --- |
| Current selection | Visible choices, applied heading and concise result count that distinguishes decisions from meetings | On invalid input explain the error and offer a safe reset |
| Open action | Named target, method and real closing date | Omit the action when none qualifies |
| Next decision | Nearest relevant sitting, item title, public rationale and source | A short explanation of available coverage and a correctly scoped calendar route |
| Recent activity | Newest relevant item or article, original date and type | Preserve genuine historical dates, even after a recent import |
| Related work | Issue background, appropriate partner or event, named organizer | Avoid an unrelated partner or a list assembled from a keyword guess |
| More | Existing ten-entry hub pagination with both filters retained, links to each wider scope | An invalid page offers the first page in the same scope |

Do not count a featured summary twice when it reappears in a dated list. If the hub continues to paginate individual agenda entries, keep the governing body and date on each page where needed for comprehension. Grouping in the presentation must not silently change page boundaries, skip a child item or duplicate the same item across pages. Avoid an infinite scroll that prevents a reader from returning to a shared page.

**Example of deliberate widening.** For an empty Water in Petaluma selection, offer “All Petaluma updates”, “Water across all jurisdictions” and “Clear both filters”. A municipal route drops only the issue. An issue route drops only the place. A reset restores regional discovery. A message about no published matches must not imply that an agency has no business scheduled.

### 9.2 Template coverage and edge cases

| Template or route | Opening and primary task | Special review |
| --- | --- | --- |
| News index | Dated headlines, useful excerpts and links to the full archive | Untagged older posts remain visible. Avoid requiring complete taxonomy backfill. |
| Article | Headline, publication date, actual byline where appropriate, readable body and sources | If a later development exists, link to it prominently without rewriting the historical record. Avoid displaying internal account names as public authors. |
| Issue background | Plain-language issue explanation and current activity link | Keep source, position and related topics distinct. Do not treat the issue taxonomy and a public issue description as two competing homepages. |
| Government calendar | Clearly labeled full schedule, usable date and place controls, visible list alternative | Preserve plugin behavior. Provide usable agency links where the calendar cannot be operated. Test unknown times and unaudited coverage. |
| Event | Actual date, venue, access information, organizer, registration status and verified RSVP | Separate partner-hosted, co-hosted and SCCA-hosted. A recap can remain after registration closes. |
| Coalition directory | Partner name, what the organization does with SCCA and a credible route to its work | Use the current maintained resource page when richer records are unavailable. Do not imply universal agreement. |
| Victories | Specific result, date, responsible body and contributions | Verify outcome and attribution. Do not equate a proposal, request or first reading with final success. |
| Elections | Named election date and geography first, current authorized selections and archive links | Keep official board-approved language. Preserve old guide URLs, show cycle status and remove expired voting instructions. No automatic endorsements. |
| About, staff and history | Mission in concrete language, current organizational links and accessible biography headings | Test long biographies, archival photos, land acknowledgment and legacy builder content at narrow widths. Preserve approved language. |
| Get Involved | Distinct paths for volunteering, following a board, jobs and membership | Show actual opportunities and commitment only when confirmed. Make contact or an approved interest form usable when no role is open. |
| Contact and resources | Verified contact methods and a short subject-based directory | Preserve essential organizational and privacy information. Avoid duplicating sensitive internal directories. |
| Search, archive and 404 | Explain what was searched, which archive is open or why the page is missing | Retain a real 404, an accessible search and recovery links. Avoid a generic “No items found” dead end. |
| Existing external forms | Recognizable receiving organization, purpose, expected next step and fallback | No fake confirmation or additional data collection. Verify the handoff on narrow and wide windows. |

**Alternative for dense supporting pages.** Use a continuous reading column for an article, history or campaign narrative. Use a short in-page contents list and anchored sections for long directories, staff biographies or agendas. Test the same content both ways when reading length alone cannot determine which is better. Do not turn every paragraph into an accordion.

## 10. Visual system and identity

### 10.1 What should make the design recognizable

Use the SCCA wordmark with the sharpest approved source on a white header. Retain its full proportions, including the organization name. The [brand study](12-brand-and-language-plan.md) places the original marks near 2.9 units wide to one high. Do not detach the leaf or reconstruct lettering to make it fit. If the name becomes illegible at phone size, give it another line of space or relocate search before shrinking the logo further.

Borrow specific habits from SCCA's printed materials. Use the short index and rule lines from *News and Views* to organize a meeting schedule. Use the juxtaposition of local work, an event invitation and a member appeal from the 2023 newsletter to decide what belongs near a campaign. Preserve the original art and reporting. Avoid pretending that civic work is an abstract “green lifestyle”.

**A useful visual test.** Hide the logo from a review screen. Can the reader still tell this is a Sonoma County organizing group from a named agency, real place, specific decision, credited local photograph and clear request? If the screen could belong unchanged to any nonprofit, revise the content hierarchy first.

### 10.2 Proposed type and spacing

Retain the existing Georgia-led editorial headings and practical system sans-serif for controls, explanatory copy and dates as the first comparison. Test alternatives only when a concrete readability issue is demonstrated. Do not introduce a hosted font dependency simply to refresh the page.

| Element | Phone starting point | Wider starting point | Behavior |
| --- | --- | --- | --- |
| Main headline | 29–35px equivalent | 38–48px | Tight but readable line height around 1.12. Avoid manual line breaks and cropping. |
| Section heading | 23–27px | 27–33px | Give the section a real purpose. Avoid stacking redundant uppercase labels over it. |
| Item or campaign link | 19–22px | 20–25px | One descriptive link. Wrapping is preferable to an ellipsis that hides the subject. |
| Explanatory text | 17–18px | 17–19px | Line height around 1.5–1.65. Aim for roughly 55–75 characters per line in extended reading. |
| Date, deadline, source and status | 15–17px | 15–17px | Critical information must read as ordinary content. Keep figures aligned where useful. |
| Form labels and choices | At least 16px equivalent | 16–18px | Reserve room for complete place and issue names. Pair short labels with useful instructions. |
| Captions and secondary metadata | 14–16px | 14–16px | Never use caption styling for the only copy of an important deadline. |

Treat these as relative sizing targets, not fixed pixel instructions. Begin with about 16px of phone gutter and increase at comfortable reading widths. Use a small spacing step for label-to-value relationships, a larger step between decisions and generous separation between distinct tasks. Start around 8, 16, 24 and 40px equivalent. The current hybrid reaches 1280px. Retain that outer limit for the first study and constrain prose separately.

Use space and alignment before adding backgrounds. Give one pale paper area a specific purpose, such as the weekly schedule. Let the rest breathe on white. Avoid a visible border around every paragraph. Never stretch a short region to match a neighboring column if it produces an empty hole.

### 10.3 Color checks on the existing palette

The following approximate ratios are computed from the indicated flat sRGB values. They are a planning check, not rendered accessibility certification. Existing CSS defines several overlapping greens across [style.css](../theme/scca-action/style.css) and [hybrid.css](../theme/scca-action/hybrid.css). Consolidate by purpose only after comparing the current and proposed pages.

| Candidate foreground | White | Paper #F6F6EB | Proposed role |
| --- | --- | --- | --- |
| #12372F | 13.02 to 1 | 11.96 to 1 | Primary reading text |
| #00543B | 9.01 to 1 | 8.28 to 1 | Headings and recognizable links |
| #993E21 | 6.85 to 1 | 6.30 to 1 | Restrained emphasis and action fill with white text |
| #4D625B | 6.53 to 1 | 6.01 to 1 | Secondary information |
| #BA5804 | 4.68 to 1 | 4.30 to 1 | Candidate focus indicator on light backgrounds. Avoid ordinary small text on paper. |
| #C6D6CD | 1.51 to 1 | 1.39 to 1 | Decorative separator only. Insufficient for an essential input boundary. |
| #00993C | 3.74 to 1 | 3.43 to 1 | Existing bright logo green and restrained accents. Avoid ordinary small text on light surfaces. |

Use at least 4.5 to 1 for ordinary text, 3 to 1 for qualifying large text, and 3 to 1 for essential control states and boundaries against adjacent colors. Check focus against dark buttons as well as light pages. Add a contrasting separation line where needed. Always pair color with a word, outline, underline or shape. A green link in dark green body copy needs a visible cue at rest.

**Action emphasis.** Keep Donate consistently identifiable. Use a deep green primary action alongside the decision and reserve rust for the donation button or exceptional status emphasis during the initial study. Test whether making both buttons rust creates ambiguity. Consider a plain underlined secondary source. Do not use red for a routine deadline that remains weeks away.

### 10.4 Component state inventory

For each component document default, hover, keyboard focus, pressed, current, busy, error and unavailable states where relevant. Do not force interaction states onto static text.

| Component | Essential states to design |
| --- | --- |
| Header and submenu | Closed, open, active destination, narrow fallback, keyboard close, no script, missing assigned menu |
| Finder | No selection, one selection, intersection, pending submit, applied, zero, invalid, loading, failure and reset |
| Feature | Photo, text-only, long headline, missing asset, scheduled handoff and closed action |
| Agenda group | Single, multiple, disclosure expanded, anchor arrival, unknown time, cancelled, past and withdrawn |
| Campaign request | Open, instructions only, external form, unavailable destination, ended and archived |
| Supporting link | Internal, external, document, inaccessible source fallback and visited |
| Image and credit | Approved wide, phone crop, unknown dimensions, absent, blocked, caption without decorative overlay |
| Staff preview | Default, selected, role-limited, expired, unresolved route and mismatch with visitor response |

## 11. Photography and public evidence

### 11.1 Art direction

A picture should identify the place being discussed, show the people doing the work or document what changed. Preserve recognizability and tell the truth about when it was taken. Do not substitute a generic forest for a specific creek or present an unrelated council audience as people attending a named hearing.

| Need | First source to seek | If unavailable |
| --- | --- | --- |
| Featured local decision | Approved site photograph, agency image licensed for this use or an SCCA field photo | Text-first treatment plus verified source |
| Organizing invitation | Cleared SCCA member or canvass photographs with an accurate event caption | Describe the actual role, place and approved contact |
| Coalition work | Partner-authorized image and agreed credit tied to the joint activity | Name the partner and link to the work |
| Historical outcome | Cleared newsletter photograph, original campaign material or documentary photograph with date | Dated outcome with evidence and credit |
| Event | Actual venue, organizer-supplied authorized image or genuine prior-year photo labeled by year | Accessible date, venue, audience and registration information as text |
| Board and staff | Approved current portraits | Maintain an intentional typographic biography list |

### 11.2 Asset checklist

Record the original asset reference, photographer or owner, capture date or known range, place, caption, usage rights, consent where applicable, credit requirement, editor, review date, approved contexts and meaningful crop area. Keep private releases and personal details out of Git. Confirm use of identifiable community members and children before publication. Check visible addresses, sign-in lists, badges, screens and location metadata. Do not publish sensitive originals merely because they are in the media library.

Use only authentic approved photographs and supplied brand material. No AI-generated imagery at any stage. Do not invent a local scene, recolor a mark, erase evidence from a photograph or add a synthetic backdrop. For layout work with no approved asset use a text-only composition. Never use a generic placeholder silhouette to imply a real staff member.

**Crop rehearsal.** Test a wide landscape near 3:2 and a squarer crop where the subject survives. Respect the original composition. Inspect faces, banners and contextual evidence at each breakpoint. Prefer the whole image or text-only mode when cropping would change the meaning. Keep captions, dates and participation text outside the image. A photo of a flyer must have equivalent accessible information.

**Delivery.** Use responsive WordPress image candidates and intrinsic dimensions. Prioritize only relevant initial imagery. Defer offscreen assets where appropriate. Test the fallback with a blocked optimizer, slow network, failed image and disabled scripting. A loaded file with invisible content is still a failure. Verify the actual visible photograph and its credit, not just a successful request.

## 12. Mobile, accessibility and future languages

### 12.1 Breakpoint review

The current CSS has important changes around 440, 680, 690, 990 and 1280px. Test either side of those transitions before deleting or combining conditions. These are existing implementation risks, not approved device categories. Choose later breakpoints where real content stops fitting.

| View | Check first | Failure to watch for |
| --- | --- | --- |
| 320px | Wordmark, reachable Donate and Menu, one fully readable select per row | Clipped Sonoma County name, oversized buttons, two-axis scrolling |
| 360–390px | Main task, complete decision date and source, reset and next meeting | Image before urgent context, controls below a tall introduction |
| 430px and landscape | Long labels, expanded menu, anchor destinations and software keyboard | Hidden submit or close buttons, scroll trapping |
| 680–690px region | Home and hub controls at transition widths | Form changes columns while its container is too narrow |
| 768–990px | Reading order and transitions between single and multi-column displays | CSS visual order differs from keyboard or screen reader order |
| 1024–1280px | Menu density, empty module behavior and schedule widths | Nearly fitting desktop header, orphaned dates, excessive blank space |
| 1440px and larger | Line measure, hierarchy and genuine image scale | Overextended prose and important details stranded on the far right |

### 12.2 Access requirements

Follow [mobile acceptance](10-mobile-first.md) and the [experience design baseline](03-experience-design.md). Target WCAG 2.2 AA and document practical barriers even where a formal criterion is uncertain.

- One recognizable main heading and logical headings below it. Landmark names distinguish navigation regions. Skip links lead to useful content. Preserve a useful document order when CSS is absent. Do not duplicate the same interactive form for different breakpoints.
- Design around roughly 44 × 44 CSS pixel standalone controls with room between adjacent targets. Keep small inline citations readable and avoid large invisible click areas that overlap neighboring links.
- Test keyboard-only completion, visible focus, 200% text enlargement, 400% zoom and text spacing changes. No page-wide horizontal scroll except where genuinely essential content has an accessible alternative. Check browser high-contrast and reduced-motion settings. Essential meaning survives images and colors turned off.
- Test actual announcements with VoiceOver on iOS and a desktop screen reader such as NVDA. Verify Android Chrome with TalkBack where available. Reading order must match the page logic, especially for multiple agenda items and external forms.
- A filter update announces the applied result succinctly. No unsolicited focus jumps. Preserve pending selections on a recoverable error. A full-page submission can land at a clearly named results heading. Back restores the prior context.
- External form errors must remain readable and reachable. Test iframes, focus return and a direct hosted fallback. Do not modify vendor internals or claim inaccessible third-party steps have passed. Document the provider and an approved alternative.
- Test a print preview of a meeting and a campaign brief. Include agency, date, status, approved text and official source. Avoid clipped disclosures, duplicated navigation, dark fills and links whose meaning depends entirely on color. Test copying a single item link from a phone.

### 12.3 Spanish readiness without rollout

Use stable language-independent keys and complete translatable sentences. Keep plural rules, date formats and link phrases flexible. Do not construct visible sentences by concatenating fixed English fragments. Set language metadata appropriately and keep public place names and agency names editable without changing identifiers.

Stress every primary label, menu row, date, status, button and error with 30–50% longer English strings. Allow wrapping and a second line without reducing type. Check words with accents in names, searches and headings. Plan separate editorial review for translations, especially instructions, ballot content, dates, official documents and provider forms. Future fallback must identify the language of an external destination honestly. No language selector, translated content, machine translation or translation plugin deployment belongs to Phase 2.

## 13. How staff run the design

### 13.1 Existing controls versus proposed needs

Start from [Command Center behavior](34-command-center.md) and [the editing plan](09-wordpress-command-center.md). Reuse stored choices and prefer fewer decisions per weekly update. A visual rearrangement must not silently rewrite a saved title, end date, URL, homepage order or partner association.

| Staff task | Existing starting point | Phase 2 requirement or dependency |
| --- | --- | --- |
| Feature a campaign | Featured priority, start, end and lead summary override | Preview actual mobile headline, photo and fallback. An override cannot suppress an urgent correction. |
| Prioritize an action | Take action slot and linked public destination | Show the eligible CTA and date. Explain when an incompatible selection or expiry prevents display. |
| Highlight an event or partner | Existing eligible record or slot and lower module order | Permit verified editorial prominence within relevant scope. Do not repurpose a history slot to fake an event feature. |
| Feature meetings | Publish and activate, separate homepage mark and agenda review | Display grouped occurrence, public item count, context and overflow. Show which visitor task each link serves. |
| Change lower order | Existing four-position order for actions, issues, events and partners | Preserve saved choices. Explain omitted duplicate or empty modules. Extra section positions require separate approval. |
| Review membership | Administrator-owned donation and join URLs | Show a safe destination preview. Editors can report missing links without receiving permission to edit them. |
| Review labels | Existing section headings and link labels | Check clarity, language expansion and actual destination. Identify inherited old language before proposing new defaults. |
| Maintain navigation | WordPress primary menu, page assignments and existing helper links | Assign one owner per destination. Avoid creating a second editable navigation tree in Site Core. |
| Verify the public view | Signed-out checks and proposed Phase 1 preview | Show regional, selected, no-image, elapsed and sparse cases. Label editorial simulation clearly. |

**Modularity boundary.** Keep the finder and the route to upcoming decisions dependable. Let editors choose the priority, select relevant participation and reorder established optional content. Preserve a stable location for Donate. If the team needs arbitrary template editing, capture it as a separate product decision. Do not introduce another page builder or a free-form drag interface merely to move one event up the page.

### 13.2 A weekly rehearsal for the editorial team

1. **Prepare.** Review the selected campaign, upcoming official notices and any expiring request. Verify that the planned text corresponds to an actual eligible record.
2. **Review the weekly companion.** Confirm schedules, places, suggested tags, public summaries and home selections using the existing approval process. An imported title or LLM suggestion is never sufficient for an SCCA position.
3. **Check the proposed priority.** Review the real heading, place, action, deadline, credit and image crop. Inspect what takes its place when the feature ends. Confirm the assignment has not duplicated another module.
4. **Rehearse the visitor journey.** Compare the default homepage, Petaluma + Water, a quiet place, an issue hub and a dated email link. Check one phone and one larger view signed out. Follow approved destinations without submitting anything.
5. **Verify correction handling.** On a disposable copy change one occurrence to cancelled and another to moved. Check the original permalink, menu destinations, old email anchor and homepage.
6. **Close the week.** Check for obsolete requests and registration prompts, label archive material correctly and bring forward approved results. Do not assume the weekly email is the authoritative record of a later decision.

### 13.3 Editorial voice and length

Use a recognizable local subject, an active verb and the consequence. Explain agency abbreviations on first use where needed. Tell the reader if SCCA is recommending a position, asking them to participate or providing information. Name a coalition partner's request as theirs. Avoid vague urgency, repeated “learn more” links and claims about public support that lack evidence.

Start with a 6–14 word headline, a 25–55 word lead, a 20–45 word meeting summary and a 2–7 word action label. These are editing prompts. Never mechanically truncate official names, time limits, vote conditions, critical caveats or source information. The long-content tests must still pass.

| Weak label | Better draft when supported | Reason |
| --- | --- | --- |
| Read more | All Water updates in Petaluma | Names the resulting scope |
| View all | Full government calendar | Distinguishes the wider schedule from the curated list |
| Act now | How to comment on this item | Matches an instructions page |
| Get involved | Volunteer to follow a board | Identifies the commitment |
| Our partners | Who is working on this campaign | Gives relationship context |
| Latest news | Recent updates on this issue | Only appropriate when the data is scoped |

Treat every example as provisional wording. No approved organization language, political position or agency instruction changes through this plan.

## 14. WordPress handoff

### 14.1 Ownership map for future work

| Reference | Future responsibility | Guardrail |
| --- | --- | --- |
| [header.php](../theme/scca-action/header.php) and [functions.php](../theme/scca-action/functions.php) | Wordmark, menu location, utility destinations, search, donation and fallback | The current mark has an absolute production source and a packaged fallback. Verify approved local asset handling, cache and image failure without assuming cross-domain availability. |
| [menu.js](../theme/scca-action/menu.js) | Disclosure controls, mobile behavior, search focus and Escape | Preserve meaningful parent links, no-script access and hidden-input safeguards. No hover-only interactions. |
| [front-page.php](../theme/scca-action/front-page.php) | Priority layout, finder location, schedule grouping and staff module order | Consume the Phase 1 eligible selection. Do not introduce a second local filter or a hardcoded agency fallback. |
| [activity.php](../theme/scca-action/activity.php) and [activity.js](../theme/scca-action/activity.js) | Applied scope, labels, public summaries, hub pagination and progressive enhancement | Preserve existing query vocabulary, direct links and HTML GET. The original partial replaces one result only. Confirm Phase 1 synchronization before enabling any enhanced redesign. |
| [index.php](../theme/scca-action/index.php) and [404.php](../theme/scca-action/404.php) | Reading widths, detail hierarchy, archive labels, search and recovery | Distinguish types deliberately. Avoid placing a tall featured image before the date or cancellation notice. Preserve actual HTTP status and protected content. |
| [footer.php](../theme/scca-action/footer.php) and [footer-content.php](../theme/scca-action/footer-content.php) | Stable support links, useful directories, disclosure and consistent destinations | Preserve one footer and the existing WordPress footer hook. Reconcile auto-generated archive links with the route crosswalk. |
| [style.css](../theme/scca-action/style.css), [hybrid.css](../theme/scca-action/hybrid.css), [activity.css](../theme/scca-action/activity.css) | Responsive spacing, hierarchy, interactive states and image containment | Document which layer owns each rule. Remove conflicting overrides only with visual parity evidence. Avoid global element styling that breaks embedded providers. |
| [Core activity](../plugins/scca-site-core/activity.php) and [detail rendering](../plugins/scca-site-core/display.php) | Public selection, dates, destinations, related work and field visibility | Keep authority in Site Core. Review the existing content filter before adding detail markup or duplicating date, source and participation links. |
| [Homepage settings](../plugins/scca-site-core/hybrid.php) and [desk](../plugins/scca-site-core/desk.php) | Existing fields, effective labels, preview and editorial explanation | Avoid changing saved values or access rights. Any genuinely new fields require an explicit data and rollback decision. |
| WordPress menus, Nimble, calendar, shortcodes, optimization and provider settings | Installation-specific integration, maintained separately from the theme package | Inventory the actual configuration on an authorized copy. A theme ZIP cannot carry production menu assignments, media rights or provider configuration. |

### 14.2 Legacy content and failure handling

- Treat [the restore inventory](16-restored-site-audit.md) as historical evidence. Check a native page, a builder page, a legacy custom layout, a staff biography, an archive, a form, a calendar, a long post, a protected record and a missing page. Confirm one header, one main region, one footer, no doubled title and intact source order.
- Keep the existing Canvass Hub recovery path and any restricted material isolated. Test the public shell without exposing protected content. Do not move administrator-only previews into visitor templates.
- Preserve old saved menu locations and destinations during the staging rehearsal. Prepare proposed assignments separately. Test a missing menu, missing individual destinations, unpublished targets, callback failures and a partially restored site.
- Confirm the expected behavior with the theme alone, the current Site Core candidate, the approved Phase 1 baseline and a temporarily unavailable enhancement. If the plugin is absent, present ordinary public content and verified navigation. Remove unavailable participation controls and private explanations.
- Check that builder CSS, delayed styles, cached optimization and an admin toolbar cannot push the entire schedule below a blank region. Verify both a direct anonymous browser and an authorized editor preview using the [signed-out check notes](25-visitors.md). An empty preview proves nothing.
- Keep local asset URLs, source attribution, public links, labels and deadline rules independent. Never hardcode the study article, an old donation endpoint or a specific municipality into a general-purpose production template.
- Preserve English URLs and hub parameters such as `scca_place`, `scca_topic`, `scca_hub` and `scca_slice`. Keep the active-filter return path local and validated. Ensure old email links still lead to the intended occurrence when the homepage priority changes.
- Retain audience privacy. Do not save a visitor's issue interests to a profile, expose private editorial data or add new tracking services for a visual redesign. Never pass issue or jurisdiction selections to external forms without a separately approved purpose.

### 14.3 Performance and compatibility

Use the [technical architecture](04-technical-architecture.md) and Phase 1 measurements. Record the actual WordPress, PHP, database, plugin, optimizer, cache and browser versions at the start of a future build. The old test server and the eventual production host may differ. Confirm both before promising compatibility. Do not raise the minimum PHP requirement silently.

Compare identical content on the accepted Phase 1 baseline and each design candidate. Measure the regional home, selected home, full hub, long meeting, article and existing donation handoff. Run at least five comparable phone trials under each cold and warm condition. Report the median and outliers. Separate provider time from first-party time.

| Review item | Proposed budget or decision |
| --- | --- |
| Existing project field goals | When sufficient field data exists, p75 LCP ≤ 2.5 seconds, INP ≤ 200 ms and CLS ≤ 0.1. Keep lab and field reports distinct. |
| Visual stability | No late image or menu movement that shifts the intended action under a finger. Investigate any repeated shift even below an aggregate threshold. |
| Design overhead | Start with no new external typeface request, framework, carousel, icon library, map service or tracking script. Justify any exception with measured benefit. |
| Page weight | Compare transferred bytes, responsive image size, request count and blocking resources. Investigate a greater than 10% increase in first-party transfer on the same test page. |
| Server and content cost | Reuse the Phase 1 result per request. Investigate repeated full queries, a greater than 20% server or query-count regression, or any hidden result truncation. |
| Slow and missing resources | Text, dates, source and main navigation remain available without the photograph, optional scripts or third-party embed. |

These are proposed review thresholds. No performance scores are claimed here.

## 15. Delivery sequence

Use small reviewable changes after separate implementation approval. Keep the original layout available for comparison and recovery until acceptance. Do not bundle menu data, homepage design, meeting rules and form changes into a single irreversible cutover.

| ID | Depends on | Lead role | Deliverable and exit evidence |
| --- | --- | --- | --- |
| UX2-00 Baseline | Phase 1 status review | Maintainer + editor | Record installed versions, which Phase 1 contracts pass, old routes, task results, approved assets and unresolved defects. Distinguish data faults from layout faults. |
| UX2-01 Navigation rehearsal | 00 | Organizer + content editor | Two text-only trees, route crosswalk and first-click findings for residents, members and partners. Every existing destination accounted for. |
| UX2-02 Content and rights | 00 | Editorial lead + photographer or archive owner | Same approved content in both studies, rights notes, image-free alternatives, corrections and sparse cases. |
| UX2-03 Layout comparison | 01, 02 | Designer + organizer | Both compositions at 360px and wide size, plus narrow and dense stress cases. Record strengths, wrong turns and chosen direction. |
| UX2-04 Interaction specification | 03 | Designer + accessibility reviewer | Header, selection, calendar, disclosure, action and reading order states, with no-script and focus behavior. |
| UX2-05 First complete path | 04 and passing Phase 1 selection, dates and eligibility | Theme maintainer | Later prototype of home → Petaluma + Water → meeting → safe official route → return. Includes closed state and mobile check. |
| UX2-06 Campaign and support | 05 and P0 destination verification | Editorial + membership leads | Active, informational and archived campaigns, approved giving and renewal paths, partner attribution and no-action states. |
| UX2-07 Remaining templates | 05, 06 | Theme maintainer + content owners | Directory, calendar, news, history, event, election, search, 404, archive and legacy-page coverage. Verify links from every menu group. |
| UX2-08 Editorial rehearsal | 06, 07 | Weekly editor + administrator | Change the priority and order, check expiration, remove an image, correct a meeting and inspect signed-out output without duplicate editing. |
| UX2-09 Quality and recovery | 08 | QA + accessibility reviewer + host owner | Complete accessibility, form handoff, browser, cache, performance, link and rollback evidence. Identify unresolved owner-dependent tasks. |
| UX2-10 Review | 09 | SCCA decision owner | Accept, revise or retain the baseline. Record conditions for a later release and any new requirements for Phase 3. |

**Critical path.** Route and evidence inventory → shared test material → two phone compositions → one complete visitor path → remaining templates → staff rehearsal → quality and recovery review. Work on image rights and route verification can proceed independently of visual design. Do not estimate the calendar integration or legacy builder recovery until their actual behavior is known.

**First design review package.** Present the same dated lead, two selected decisions, one open action, one partner opportunity and one genuine image in both compositions. Include a quiet week and the same layout after the action closes. Show the old hybrid beside them. Provide the reader task, phone order, supporting asset provenance, fallback when missing, accessibility notes and exact differences from current behavior. Record the choice and reason before authorizing a build.

**First later implementation review.** Demonstrate one real route end to end on a disposable copy. Start at a shared Petaluma + Water URL with scripting disabled. Confirm the selected scope, open the correct decision, locate the official source and return. Repeat after cancelling the sitting and again with an unavailable photograph. The editor must be able to explain the result. Expand only when this small case is dependable.

## 16. Visitor and staff research

### 16.1 Test the names separately from the appearance

Begin with a short text-only navigation exercise. Give each participant one goal at a time. Do not display a screenshot, identify the intended category or mention the menu label in the task prompt. Alternate navigation A and B across participants. Record their first choice, second choice, words they expected and whether multiple destinations seemed equivalent.

Then test the phone and desktop compositions with the same information. Alternate starting order to reduce learning effects. Preserve the control design. Include a first-time resident, a frequent weekly reader, a member, a coalition representative, a person using keyboard or assistive technology and a staff editor where feasible. Seek different levels of familiarity with local government. A small qualitative round is useful for identifying failure patterns and cannot establish population-wide conversion rates.

| Neutral task prompt | Successful outcome | Evidence to record |
| --- | --- | --- |
| “You care about water in Petaluma. Find the next relevant public decision.” | Correct scope, agency and date, or an accurate explanation that no match is published | First choice, elapsed time, wrong jurisdiction, mistaken assumptions |
| “This email is from last week. Can you still speak at the meeting?” | Recognizes amended, cancelled or past status before trying an active form | First visible status, source used, attempted wrong action |
| “You want to see meetings SCCA didn't select.” | Opens the full schedule and understands coverage | Choice between curated list, meeting archive and calendar |
| “You have time to help regularly. What could you sign up for?” | Identifies an actual role and the verified handoff | Confusion with a one-time comment or an employment listing |
| “You want to know who is organizing this event.” | Identifies the correct partner or SCCA role and host | Which label or credit made the relationship clear |
| “You found an old candidate page. Is this the current recommendation?” | Names the correct cycle and finds the appropriate archive or current source | Whether the date and status were visible before scrolling |
| “You are a member and want to renew from this article.” | Reaches the correct route without an unrelated detour or real submission | Link label, number of decisions and any uncertainty about the fund |
| “A photograph is unavailable and the meeting was moved. Update the priority for tomorrow.” | Editor can predict and verify the public result without rewriting multiple modules | Steps, blockers, accidental changes and ability to undo |

### 16.2 Proposed review targets

- Correctly identify the next local decision within 60 seconds on a phone. Find the appropriate participation route or explain closure within 90 seconds. Compare against the Phase 1 baseline using the same test data.
- Find the full calendar and an approved support route within two purposeful navigation choices from an interior page. Count opening the mobile menu separately from choosing a destination.
- After a short look, ask the participant what the organization is working on, where the decision happens and what they could do. Treat an invented relationship between adjacent stories as a serious failure.
- A repeat wrong turn by two independent participants deserves a label or hierarchy review. A single wrong recipient, accidental contribution attempt, private disclosure, missed cancellation or false official attribution stops acceptance of that path.
- Rehearse selecting and then removing a dated priority without asking an editor to update more than one source record for the same fact. Record effort separately from legitimate source and publication review.
- Do not optimize for clicks alone. A correct decision to stop because a hearing was cancelled is a successful task.

Keep findings anonymous and minimal. Record task, variant, device, entered route, first decision, result, elapsed time, observed confusion and proposed revision. Do not collect names, real donor data, political profiles, personal selections or recordings without separate approval. Rehearse using safe fixtures and stop before a submission.

## 17. Acceptance matrix

All proposed Phase 2 tests begin **NOT TESTED**. Earlier project evidence informs the baseline. It cannot establish a pass for an unbuilt design. Record PASS, NEEDS FIX or NOT TESTED with version, URL, fixture, device, input method, cache state, observed outcome, redacted evidence, severity, owner and retest date.

### Navigation and discovery

| ID | Exercise | Pass condition |
| --- | --- | --- |
| N01 | Crosswalk the inherited primary menu, utility strip and footer | All prior useful routes have a reviewed destination or documented owner decision. |
| N02 | Use a parent link, open a submenu, switch siblings, close with Escape | Each link and disclosure performs its own task. Focus returns predictably. |
| N03 | Open Menu and search at 320px, then rotate and resize | No hidden controls, trapped focus, clipped text or stranded overlay. |
| N04 | Navigate without scripts and with no assigned menu | Approved core routes remain usable. No duplicate menus or invented destinations. |
| N05 | Reach the full calendar and the staff archive from header and footer | Names predict destinations. A calendar and an archive cannot be mistaken for one another. |
| N06 | Search a known article, inactive campaign, protected item and nonsense query | Correct public results, honest dates, no private text and useful recovery. |
| N07 | Open a missing URL, old campaign bookmark and old weekly link | Real 404 where appropriate, retained valid routes and precise correction path. |
| N08 | Reach a current election page, historical guide, partner directory, employment page and contact | Distinct labels and correct destination for each task. |

### Homepage and scope

| ID | Exercise | Pass condition |
| --- | --- | --- |
| H01 | Compare normal, sparse and dense weeks in both compositions | Primary subject, local lookup and next decision remain identifiable. No empty scaffolding. |
| H02 | Run the Phase 1 ten-place and nine-topic fixture | All 90 combinations preserve the correct scope across the redesigned modules. |
| H03 | Open Petaluma + Water by URL and switch to another city | All affected prompts change together. No unrelated Santa Rosa CTA remains. |
| H04 | Select City of Sonoma, Sonoma County and all jurisdictions | Different scopes and decision makers are evident without consulting help. |
| H05 | Submit an empty intersection, invalid choice and reset | No silent widening. Explicit broader links remove only the intended dimension. |
| H06 | Choose a priority that is also first in the calendar, current campaign and latest article | One substantive explanation. The chronological pointer, source and correct action remain available. |
| H07 | Expire the priority with a warm cache and no replacement photo | Closed prompts leave, the chosen fallback is accurate and no blank lead area appears. |
| H08 | Make a time-sensitive correction while a campaign occupies the feature | The correction precedes affected instructions without producing a competing promotional banner. |
| H09 | Reorder optional sections, hide one and clear the feature | Saved order survives. Core orientation, calendar and support remain accessible. |

### Meeting and campaign tasks

| ID | Exercise | Pass condition |
| --- | --- | --- |
| M01 | Compare one, four and five eligible watched meetings | Four visible when available, correct chronological grouping, honest route to additional coverage. |
| M02 | Six items, two water matches and one withdrawn item | Matching approved items only. No hidden-title leakage or double counting. |
| M03 | Follow an item link from an old email into a disclosure | Target and current status readable with and without JavaScript. |
| M04 | Review a changed room, cancelled session, past meeting and unconfirmed outcome | Old directions and actions cannot mislead. No unsupported result. |
| M05 | Compare two sessions on the same date and a commission versus council | Correct recipient, sitting and source for each. No merged or false link. |
| M06 | Compare unknown, confirmed midnight, date-only, expired and cross-year times | Date, year, time confidence and Pacific wording remain accurate on phone and in print. |
| M07 | Show a continuing concern beside a formal agenda | The two are distinct and the ongoing issue carries no fabricated item number. |
| M08 | Disable the calendar enhancement or simulate unavailable coverage | Existing broad schedule or verified agency fallback accessible without false completeness claims. |
| C01 | Active campaign with a close date, one without an ask and one archived | The appropriate action, information or outcome leads in each state. |
| C02 | Click an official guidance page, hosted form and partner registration path | Link wording describes the actual receiving party and next step. No submission. |
| C03 | Compare lead, related work, body copy and footer after a campaign closes | No live-looking expired invitation survives. Historical context remains available. |
| C04 | Inspect an event and an old election recommendation after their dates | No expired RSVP or voting instruction appears current. |
| C05 | Open a joint campaign, a partner-led event and a documented victory | Credit is explicit. No invented endorsement, attribution or outcome. |
| C06 | Follow Donate, Join or renew and a general volunteer path from interior pages | Correct approved destinations remain distinct, identifiable and unaffected by filters. |

### Accessibility, trust and delivery

| ID | Exercise | Pass condition |
| --- | --- | --- |
| Q01 | Keyboard-only journey from first focus through finder, agenda, source and return | Logical order, screening of hidden controls, visible focus and no trap. |
| Q02 | Use screen readers on mobile and desktop | Labels, headings, scope, disclosure state and corrections are intelligible without visual context. |
| Q03 | Zoom, increase spacing, use long words and extended labels | No clipped agency, headline, deadline, error or action. |
| Q04 | Test contrast, grayscale, forced colors and reduced motion | Meaning survives without color. Controls and focus remain identifiable. |
| Q05 | Compare actual photographs, empty assets, failed optimizer and poor connection | Accurate credit, meaningful alternative, stable text and no blank lead void. |
| Q06 | Review approved hero image, captions, people and partner marks | Provenance and permissions recorded. No AI-generated or unapproved image. |
| Q07 | Check real devices, critical breakpoint edges and shifted orientation | No unintended page-wide scrolling, obscured content, overflow or target collisions. |
| Q08 | Inspect legacy builder layouts, forms, calendar and restricted records | One public shell, correct access, working content and usable fallbacks. |
| Q09 | Inspect print output, links and dated source references | Reader can identify the body, date, status, current source and decision in print. |
| Q10 | Repeat performance runs, anonymous cache variation and return from a stale tab | No cross-scope mix, hidden priority or persistence of a closed form. |
| Q11 | Review rendered links, scripts, public markup, metadata, partials and search | No staging dependency on production pages, preview content, staff notes or private identifiers. |
| Q12 | Rehearse package rollback, restore menu assignment and inspect staff settings | Previous approved experience restored without losing new edits or submissions. |

### Editorial and release evidence

| ID | Exercise | Pass condition |
| --- | --- | --- |
| E01 | Feature a current event, review, remove it and preview the next eligible choice | No duplicate content or unrelated placement. Staff can explain the result. |
| E02 | Compare staff and signed-out views of the same scope and clock | Public content agrees. Diagnostics and restricted controls stay private. |
| E03 | Review an unapproved summary, stale edit and insufficient editor role | No accidental public content, approval bypass or expanded privileges. |
| E04 | Preview with approved test filler, then real empty states and clean release configuration | Distinct, documented outputs. No placeholder text, previews or synthetic records in release evidence. |
| E05 | Complete a weekly handoff from email through a later correction | One updated source, correct dated link, approved text and clear follow-up. |

Retain [homepage regression checks](../tests/check-home.php), [activity checks](../tests/check-activity.php), [meeting desk checks](../tests/check-desk.php), [staging checks](../tests/check-staging.py) and the [Phase 1 acceptance matrix](35-phase-1-connect-what-we-built.md#13-acceptance-matrix). Layout changes may require deliberate test updates. Preserve behavioral assertions and record why any old visual expectation is superseded.

## 18. Release and recovery

### Evidence required before design acceptance

- Side-by-side comparisons of the existing hybrid and both alternatives with identical content. Include phone and desktop, an empty week, closed action, long headline and failed image.
- Navigation crosswalk and tested first choices, actual approved asset register, reviewed sample copy and an explicit record of any departure from the selected hybrid.
- On a later build, include signed-out screenshots, keyboard and assistive technology findings, route checks, contrast measurements, load observations and editor rehearsal. Distinguish a local screenshot from staging and production.
- A named owner for each unresolved issue, the environment affected, risk, disposition and next check. Leave untested critical routes open. A favorable aesthetic score cannot waive a failed participation journey.

### Severity and stop conditions

| Priority | Examples | Response |
| --- | --- | --- |
| P0 · stop | Wrong recipient, incorrect attendance instruction, public private data, wrong donation fund, accidental submission, false current endorsement, unrecoverable edit | Halt the affected release. Preserve redacted evidence. Escalate to the responsible owner. |
| P1 · repair before approval | Inaccessible primary controls, missing calendar route, clipped deadline, mixed scope, disappearing correction, stale primary appeal or broken mobile navigation | Repair and rerun the complete affected journey. |
| P2 · review | Minor uneven spacing, noncritical archive discrepancy, secondary label confusion | Document owner, risk and follow-up. Escalate if it affects comprehension or blocks a task. |

### Future safe rollout

1. Preserve a private record of current theme and plugin versions, assigned menu locations and IDs, homepage slot IDs, fallback routes, builder ownership, relevant settings and reviewed assets. Verify recovery on a disposable copy.
2. Compare the accepted Phase 1 configuration with the Phase 2 candidate on the same data. Keep independent changes to packages, menu assignments and editorial content reversible. Never silently modify saved homepage values on activation.
3. After separate staging approval, test the signed-out experience under the actual cache and optimizer. Review one ordinary weekly cycle, one cancellation, one expired priority and one failed embed. No real submissions or outbound messages.
4. If an enhancement fails, restore the accessible base interaction. If the composition or navigation fails, restore the prior compatible theme and original menu assignment, then only affected settings. Keep newer records, tags and author corrections. Avoid a full database restore or mass demo reset.
5. Verify home, a combined activity link, a dated meeting, a past campaign, the full calendar, a partner destination, Donate, the editor preview and an old bookmark. Record the recovery evidence.
6. A production release requires a separate decision and the [cutover procedure](24-cutover.md). Verify production PHP and installed integrations independently. Never deploy the gomadr preview ZIP, staging assets or a copied test database.

## 19. Decision record

The following choices are proposals for the next review. They remain in this single planning file until a later approved update to the project register.

| Decision | Recommended starting point | Evidence that would change it |
| --- | --- | --- |
| UX2-D01 Navigation | Six task-oriented labels with Meetings explicit, preserved utility links and visible Donate | The five-label tree produces fewer wrong turns without making issues, elections or volunteering harder to find. |
| UX2-D02 Homepage | Test the two-area lead and finder with meetings immediately below | A meeting-first study wins weekly tasks while preserving advocacy and membership, or the existing hybrid performs better. |
| UX2-D03 Featured content | One relevant priority with dated context, consequence and next step | A documented exceptional need for a temporary correction or independently approved regional override. |
| UX2-D04 Meeting unit | Group by sitting on home and detail, emphasize the issue on topic hubs | Users consistently miss decisions or misunderstand grouping in comparative tests. |
| UX2-D05 Editorial authority | Preserve explicit public review and Phase 1 eligibility. The theme presents the result. | A required datum is unavailable and needs a separately reviewed Site Core change. |
| UX2-D06 Photography | Authentic, cleared, context-specific media with an intentional text-only alternative | Missing rights or poor crop leads to omission. No generated substitute. |
| UX2-D07 Brand | Preserve wordmark, Georgia-led hierarchy, green text, measured rust and printed-notice cues | A documented accessibility, legibility or approved identity issue. |
| UX2-D08 Membership | Visible Donate with distinct renewal and contextual support after useful content | Approved provider capabilities or observed donor confusion require clearer wording. |
| UX2-D09 Modularity | Stable orientation and discovery with staff-directed priority and existing lower slots | A weekly rehearsal demonstrates a concrete need for additional bounded placement controls. |
| UX2-D10 Language | English now, flexible strings and layouts for Spanish later | Separate authorization for translation, review and maintenance. |
| UX2-D11 Delivery | Review navigation and two mobile studies before any template rewrite | A critical existing route defect needs its own independently authorized repair. |

**Recommended next step after approval.** Run the navigation exercise and prepare two 360px studies using the same local story, one real cleared image, a dated decision, a verified participation route and the no-image fallback. Ask staff and residents to find the decision, explain it and locate the correct next step. Use their results to decide whether to change the existing hybrid. Then carry the chosen pattern through the complete Petaluma + Water journey before extending it to the rest of the site.
