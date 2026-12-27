# 01 | Public current-site discovery and audit

**Audit date:** December 27, 2026 (Pacific).  
**Scope:** public routes, rendered desktop homepage, text and link structure of representative sections. Read-only.  
**Confidence:** observations described below are dated snapshots, not statements of current policy or a complete crawl.

## Executive assessment

The strongest thing about the SCCA site is not its current visual design. It is the decades of substantive work, issue education, local government monitoring, election recommendations, events, and history already on the site. That is content a redesigned site can make dramatically more useful.

The site presently behaves like several independent websites competing on one homepage: an organizational brochure, electoral slate, event promotion, environmental health publication, news feed, meeting feed, and project directory. There is plenty to see, but little assistance determining what matters **now**, which issue a news story belongs to, what the next decision is, and whether an action is still relevant. The remedy is not a larger hero or additional attractive cards. It is a content model plus clear hierarchy, consistent navigation, searchable archives, and an editorial lifecycle.

### What to retain

- Recognizable existing landscape/green SCCA logo and the local Sonoma County identity.
- Deep institutional history and long-running grassroots mission.
- Current issue and advocacy content, including the environmental health archive.
- Local government calendar and Board Watcher participation pathway.
- Election recommendations, candidate articles, and historical material.
- Existing member, donation, event, job and contact pathways.
- Public URLs and valuable article archives; preserve the ability to link directly to a specific story.
- Use of an accessibility skip link observed on the homepage (retain and test native accessibility).

### What to change

- Replace the four giant navigation tiles with immediate explanations of what's happening locally and how to participate.
- Stop requiring editorial work in multiple homepage sections for one update.
- Separate dates of publication, last review, events, public decisions, voting deadlines, and action expiration.
- Make issues discoverable through relationship-driven topic and jurisdiction indexes.
- Create visible, predictable paths for meetings, endorsements, current issues, and meaningful participation.
- Make current and archival material unmistakable, without destroying history.
- Keep donation accessible without burying the public-information mission.

## Evidence: homepage

Source: [homepage](https://scconservationaction.org/), opened via web and via live rendered desktop browser on audit date.

| ID | Observation | Implication | Priority |
|---|---|---|---|
| H01 | Desktop header has an oversized prominent SCCA logo and a long horizontal menu with nine primary links (Home, About Us, News, Campaigns, Events, Our Victories, Resources, Support, Contact Us). Several have submenus. | Important topics are assigned through organization-centric categories; civic participation and election content are difficult to identify directly. Simplify navigation without deleting destinations. | P1 |
| H02 | First screen is a landscape background with four large image tiles linking to Campaigns, Events, Our Victories and News; these repeat menu destinations. At the observed ~1348px-wide viewport they occupy most of the height above the CTA. | There is no substantive issue information in the opening screen. Replace duplicated navigation with editorial priority and a concise mission. Preserve meaningful local imagery. | P1 |
| H03 | Donation/support button is immediately below the tiles; the lengthy 2026 endorsement panel follows. | Participation should not be synonymous with donation. The election panel needs a season-aware placement and a dedicated archive. | P1 |
| H04 | Homepage lists city council candidates and ballot positions under 2026 endorsements without a visible election-phase or post-election state in the observed section. It uses generic voting language. | Current election guidance and historical endorsements can look alike after an election. A verified date, cycle, election phase, position and results (when confirmed) should be modeled separately. No candidate or measure fact was independently adjudicated here. | P0 |
| H05 | Gala heading and rotating slide gallery appear below endorsements; another heading says a blue wave is coming. | Promotional modules can linger after their dates. Use an event record and automatic transition to recap/past event. Avoid autoscrolling content as a default. | P1 |
| H06 | Environmental Health news, Latest News, News, and Events sections overlap; at least one article, Blue Green Eggs & Ham 2026, appears repeatedly. | The same post can be tagged multiple ways but should not occupy multiple homepage slots. Deduplicate current homepage queries by canonical record ID. | P1 |
| H07 | Its mission appears toward the lower half of the homepage and again near the footer, with different wording visible. | Consolidate the site-wide statement after verifying approved wording. Explain the organization's purpose at the top and use the longer mission on About. | P1 |
| H08 | Board meetings are farther down the page. On Dec 27 the rendered list includes a Dec 25 Rohnert Park meeting with a midnight time and repeated date/time text. | Date-window logic and upstream missing-time handling need verification. Do not pretend midnight is an actual meeting time; show unknown until verified. Distinguish past vs upcoming and full calendar vs editorially curated items. | P0 |
| H09 | Plastic Turf feature's generic “Read More” and its default-image resource resolve to an external domain; the destination URL path references oak/forest protection rather than the visible turf topic. | This is a concrete content/link mismatch candidate to review. Confirm final redirect/destination and intended article; replace generic link with explicit issue label and approved canonical target. | P0 |
| H10 | Rendered semantic outline includes multiple top-level headings for navigation tiles and feature sections, plus whole mission paragraphs styled as headings. | Establish a predictable heading hierarchy and document title. Multiple H1 elements alone are not a WCAG determination, but the observed structure does not communicate content hierarchy consistently. | P1 |
| H11 | Some images in the public accessibility tree expose “default img” or unnamed links. | Audit useful alternatives, decorative image treatment, and descriptive link text. | P1 |
| H12 | Public header does not visibly expose search, dedicated elections index, or meetings as primary destinations in the observed menu. | Provide a prominent site search and direct routes to current issues, meetings, and election information. Check actual search support before concluding it is absent everywhere. | P1 |

P0 = accuracy or high-risk task problem; P1 = substantial experience/editorial improvement; P2 = refinement. Priorities here are project proposals, not an instruction to change production.

## Representative route inventory

This is the start of a content registry, not an exhaustive URL list. Counts are displayed archive counts at audit time, not unique total posts. Pages can be unavailable to the research crawler; no assumption that they are broken for real visitors.

| Route | Observed role / state | Proposed treatment |
|---|---|---|
| [/](https://scconservationaction.org/) | Many manually or dynamically assembled modules; long initial navigation block | Replace with a query-driven dashboard and stable editorial introduction |
| [/about-us/](https://scconservationaction.org/about-us/) | Mission, organizing model, election work, watchdogging and history; mentions 25 years and historical counts | Retain as About + how SCCA works. Review outdated organizational claims and reconcile with history route; written chronology not marketing statistics |
| Board & Staff, History, Land Acknowledgement (About submenu) | Menu destinations observed, individual content not fully audited | Preserve each permalink; confirm current ownership and accurate details |
| [/topics/news/](https://scconservationaction.org/topics/news/) | 107 posts shown; chronological archive paginated; news includes events, election endorsements, commentary, policy updates; inconsistent excerpts | Retain all stories, add purpose-specific metadata and related issue pages, one search/filter experience. Preserve archive URLs and category compatibility |
| [/campaigns/](https://scconservationaction.org/campaigns/) | States mission areas and advocacy methods; label “active campaigns for 2018” remains visible | Replace manually maintained current list with verified issue register; maintain original archived content where useful |
| [/campaigns/trees/](https://scconservationaction.org/campaigns/trees/) | Oak/forest protection page with time-dependent campaign asks and multiple articles/CTAs | Review current status and position. Preserve historical source; centralize issue summary/timeline and active actions |
| [/news/timber/](https://scconservationaction.org/news/timber/) | Felta Creek Timber Harvest Plan page labels an August 2017 item as current status and asks readers to stay tuned | Mark as historical until status reviewed; use actual dated milestones. Do not silently renew old public-comment recipient/period |
| [/news/trading/](https://scconservationaction.org/news/trading/) | Laguna water quality trading page has a June 21 comment deadline with no year visible in the CTA and substantial policy background | Separate evergreen explainer from dated action; verify and expire historical action prominently |
| [/news/toxicfree/](https://scconservationaction.org/news/toxicfree/) | Menu route observed; crawler verification challenge | Review on staging/read-only audit before classification |
| [/plastic-turf/](https://scconservationaction.org/plastic-turf/) | Menu route observed; crawler verification challenge | Review intended primary topic destination and repair homepage routing after confirmation |
| [/topics/events/](https://scconservationaction.org/topics/events/) | 32 posts shown; mixture of current and historical event posts, chronological by publication date; Past Events category overlaps | Event index sorted by verified event date, not publication date; clear upcoming/past/canceled status. Keep original links |
| [/blue-green-eggs-ham-2026/](https://scconservationaction.org/blue-green-eggs-ham-2026/) | Dec 10, 2026 event details, still showing RSVP CTAs after date | Use canonical event record; automatic past-event view, recap/photos/resources if available; active RSVP only before deadline and subject to cancellation |
| [/our-victories/](https://scconservationaction.org/our-victories/) | Public search identifies organizational historical achievements; direct crawler response challenge | Revisit content; distinguish verified outcome, SCCA role and partner credit; link relevant historical issues |
| [/resources/](https://scconservationaction.org/resources/) | Collection of links to coalitions, information sources, related organizations, government and media; little navigational context | Keep as searchable resource directory, grouped by resident task and jurisdiction; periodic verified link review |
| [/city-county-board-calendar/](https://scconservationaction.org/city-county-board-calendar/) | Board Watcher invitation, volunteer CTA, View Mode and Municipality selectors | Make this a high-value dedicated Civic Calendar/Meetings hub. Keep the existing calendar integration until assessed. Full feed and curated meetings must be separate |
| [/scca-2026-general-election-endorsements/](https://scconservationaction.org/scca-2026-general-election-endorsements/) | Search index and News archive identify general-election slate page dated September 2026 | Keep as cycle archive, link related endorsement records and dated election results if independently confirmed |
| [/topics/campaigns/](https://scconservationaction.org/topics/campaigns/) | A taxonomy archive with election/candidate-related articles; different from /campaigns/ | Clarify distinction; map both legacy URLs. Do not conflate a campaign page and post category |
| [/donate/](https://scconservationaction.org/donate/) | Support destination, planned giving and CAFE link; interactive donation form availability not validated | Preserve transaction destination and verify real end-to-end flow on staging with test mode. Verify recipient and all approved language |
| [/support/](https://scconservationaction.org/support/) | Public search identifies older support information, with different organizational description from About | Resolve canonical support navigation and approve current organizational description; distinguish SCCA from CAFE. Do not assume organizational or tax status from a legacy page |
| [/join-our-team/](https://scconservationaction.org/join-our-team/) | Public search finds a recruiting page containing older organizational time references | Retain Jobs/Join Our Team, make open/closed roles explicit and editable |
| [/contact-us/](https://scconservationaction.org/contact-us/) | Contact form, optional phone/comments, CAPTCHA | Preserve contact flow; test keyboard usability, reliable delivery, accessible validation and privacy. No real submission during this audit |

## The underlying issue: multiple kinds of time

Separate these in every record and display the relevant one:

- publish date (when this article was published);
- modified date (technical update, not verification of facts);
- reviewed date (staff reviewed content);
- event start/end and timezone;
- meeting start/end plus status and verification time;
- public-comment deadline;
- election day/cycle or election phase;
- outcome date and authoritative source; and
- action open/close/canceled state.

A future date, published status, active category label, recent modification, or old endorsement are not evidence by themselves of a live campaign or an open action. Old information remains discoverable but loses its “act now” affordance.

## Audit not performed or not verified

- No access to an authenticated WordPress administrator session in the observed browser. Public homepage showed the anonymous header and no admin toolbar; this does not prove the user's separate browser is logged out.
- Public homepage markup/accessibility tree contains Nimble-related identifiers, but the exact active theme, builder, plugin settings, versions and storage format were not inspected. Treat page-builder integration and theme dependencies as an audit target, not a conclusion.
- No admin reads, writes, test submissions, software installs, theme changes or credentials accessed.
- Missing exhaustive crawl, sitemap inventory, media/licensing inventory, database counts, content storage types, hidden pages, URL response status checks, redirects, current plugin dependencies, content backups, external CRM delivery tests, security/configuration review, real-user analytics, mobile rendering, Lighthouse/field performance metrics, and assistive-tech tests.
- Some public pages returned a web-crawler verification challenge. No conclusion on their real visitor availability.
- Editorial position and policy facts on old pages were not re-adjudicated. The audit evaluates presentation and freshness signals, not correctness of policy positions.

## Next read-only discovery deliverables

1. Authorized private backend inventory, sanitizing any public output. Capture active theme, child theme, builder/template usage, plugin roles, custom code hooks, content types, taxonomies, date fields, menu/header/footer settings, widgets, shortcodes, embeds, custom calendar source and integration ownership. Store sensitive implementation details privately.
2. Complete public URL registry with source URL, HTTP result, type, WordPress ID when verified, title, publish/modified dates, topic, jurisdiction, status, primary links and suggested disposition. Include a record of non-indexed routes and inbound links when authorized, without private user identifiers.
3. Site search review, mobile and keyboard testing, representative performance baseline, and accessible form checks.
4. Content classification pilot: one current issue, one historic campaign, one endorsement cycle, one current/past event, one agenda alert, one general article. Test whether each can be represented without duplicate copies.
5. Decide archive and redirects only once records are mapped. Do not delete content merely because it is old.
