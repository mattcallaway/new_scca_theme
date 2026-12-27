# 02 | Proposed information architecture and public content model

**Status:** proposal for planning review. No specific SCCA position, design or implementation is approved by this document.

## 1. Product concept: a civic information hub

A great SCCA website starts with three questions:

1. What is happening in Sonoma County that affects our environment and communities?
2. What does SCCA think, why, and what evidence supports it?
3. What can I do, and when?

The homepage is the front door; issue pages become the durable body of knowledge. News and updates provide chronology; meetings, alerts and events supply opportunities; election pages clearly express approved decisions by cycle. Organizational and history pages provide credibility. Every element should be useful to at least one resident task.

Do not make an internal political research database publicly accessible through this site. A future approved publishing interface could reuse selected, source-verified public information from other projects, but the public site is not their back end.

## 2. Audience jobs and representative paths

These are task-oriented design hypotheses, not personas inferred from analytics, political affiliation, or sensitive personal information.

| Visitor task | Primary journey | What success looks like |
|---|---|---|
| Resident affected by a proposed decision | Home or search -> issue page -> next decision -> official agenda/comment route | Understands consequence, responsible body, latest status and deadline in under a minute |
| Returning SCCA member | Home -> This Week -> curated Meetings to Watch -> meeting/alert | Knows which local decisions merit attention and how to participate |
| Environmentally concerned newcomer | About or topic -> concise explainer -> related issues -> subscribe/volunteer | Understands the organization and has a useful path without donating |
| Voter looking for SCCA recommendations | Elections -> election cycle -> jurisdiction/race -> endorsed position and rationale | Finds accurate, dated recommendations, differentiates old and current races |
| Reporter, student or researcher | Search -> issue, article or archived election -> source links and chronology | Can distinguish public evidence, SCCA analysis and verified outcome |
| Volunteer | Take Action -> Board Watchers, events or volunteer | Knows scope of involvement, next step and expected commitment |
| Donor / existing member | Donate or membership -> approved existing payment/renewal flow | Identifies recipient, contribution options and confirmation; can navigate back |
| Local partner | About -> coalitions/partners -> public contact/event | Knows ways to collaborate without implying automatic agreement on all issues |
| Staff/editor | admin -> create a record once -> preview and publish -> appears in relevant archives/home automatically | No editing four disconnected modules or duplicating dates and CTAs |

Validate with actual observed tasks and voluntary usability sessions. Do not create individually targeted political experiences.

## 3. Candidate navigation

Keep top-level labels short. Use persistent search, a clear Donate button and mobile menu. Proposed options:

| Primary | Contents |
|---|---|
| Issues | Explore topics; active issues; all issues; archive; issue detail |
| Meetings & Decisions | Curated Meetings to Watch; full local government calendar; Board Watchers; how to comment; decisions archive (later) |
| Elections | Current cycle; endorsed candidates and ballot positions; election archive; endorsement process explanation |
| News | News, statements, policy updates, stories, filter by topic/jurisdiction, all articles |
| Take Action | Current alerts, volunteer, Board Watchers, events, subscribe; jobs if appropriate |
| About | Mission, organizing, history, victories, staff & board, land acknowledgement, coalition/resource links, contact |
| Donate | Single persistent CTA; membership/ways to give/renew within the approved flow |

Home via linked logo. Potential utility navigation includes Events, Contact, Resources, Subscribe. Do not hide major content behind an icon alone; search must carry accessible text. Make all previously accessible top-level destinations reachable. Whether Events needs primary navigation and whether Meetings and Elections fit in the final header should be tested with actual tasks. Keep election access year-round; use timing to decide prominence rather than relabeling it repeatedly.

### Proposed route tree (not a migration map)

Existing URLs take precedence. Introduce new routes only after collision check and redirect planning.

- / (editorial briefing)
- /issues/ (hub)
  - /issues/topic/{topic}/ (browse topic)
  - /issues/{issue-slug}/ (canonical issue)
- /meetings/ (curated weekly brief)
  - existing /city-county-board-calendar/ (all meetings)
  - /meetings/{record}/ (if canonical local meeting objects are justified)
  - /board-watchers/ (participation guide)
- /elections/ (index)
  - /elections/{cycle}/ (verified cycle)
  - /elections/{cycle}/{jurisdiction-or-race}/ (if record granularity justifies)
- /news/ (or retain existing /topics/news/ as canonical)
  - existing article slugs (leave intact)
- /events/ (upcoming/past index; resolve with existing /topics/events/)
- /take-action/ (current opportunities)
- /about-us/ (existing hub)
  - existing subordinate paths
- /our-victories/ (existing)
- /resources/ (existing index)
- /donate/ (existing)
- /contact-us/ (existing)
- /join-our-team/ (existing)
- search results (native query URL or a tested stable route).

Never implement overlapping WordPress rewrite paths without a route collision audit. Avoid moving all existing articles to new paths just for consistency. A navigation label is not necessarily the permalink slug.

## 4. Homepage information hierarchy

Editorial priority, not a fixed grid. Proposed modules in order:

1. **Header:** existing logo with readable organization name, main navigation, search, donate.
2. **Compact mission/introduction:** plain-language SCCA purpose (approved wording pending), accompanied by a local image only if it does not delay the briefing. Short path to About.
3. **Happening now:** one featured current issue or timely public decision (manual selection from approved records with expiration), latest verified date, plain-language stakes, one action or read-more path. If no selected feature, use up to three current issues, not an empty giant banner.
4. **This week in local government:** up to three verified upcoming, editorially selected agenda items or meetings. Show jurisdiction, day, time or “time to be confirmed,” decision subject and action deadline if applicable. Link to full civic calendar. Do not imply that the complete feed is SCCA's selected priorities.
5. **Explore issues:** up to six verified active issue records grouped or decorated by topic, with short summary and status. If no active issue is verified, label as recent coverage rather than inventing an active campaign.
6. **Latest updates:** 3–5 unique recent articles, each linked to relevant issue where available. Use real publish date and editorially written summary; do not render the same post again elsewhere.
7. **Take action / upcoming events:** active public-comment alerts, volunteer, subscribe, future events only. Past events move to archive automatically.
8. **Election module:** during an active election cycle, featured current dated recommendations can occupy section 3 or 4; otherwise a link to the archived cycle, outcomes if verified, and the standing Elections index. Do not expose stale Vote Yes/No calls as live guidance.
9. **Impact and support:** one verified outcome/story with partner credit and a clear link to membership/donate, plus participation alternatives.
10. **Footer:** consolidated site directory, address/contact only as approved, organizational links and disclosures, privacy and accessibility, copyright, membership/subscription.

No duplicate canonical record between modules unless the repetition is an explicit related link rather than a repeated card. If modules have no content, collapse them gracefully or use a meaningful empty state. A fresh homepage should not require custom layout edits every week.

## 5. Taxonomies and semantic separation

Start small. Pilot the taxonomy against existing content rather than registering dozens of speculative categories.

### Topic (multi-value)

Potential terms: Climate & energy; water & watersheds; land use & open space; forests & biodiversity; transportation; housing & equitable communities; toxics & environmental health; environmental justice; democracy & public participation. Avoid overlaps by publishing a concise term dictionary and parent/child rules. Treat Plastic Turf as an issue, not necessarily a top-level category. Confirm chosen vocabulary with SCCA staff and residents.

### Jurisdiction / geography (multi-value, governed)

County; each of the nine cities; regional bodies; special districts; state; federal. Consider an authoritative jurisdiction directory for decisions and meetings. Do not guess district boundaries or infer a resident's jurisdiction from personal information. Public geographic filters are user-selected. Multi-jurisdiction issues may have multiple terms; deciding body is a distinct field.

### Content kind (controlled)

Article/update; explainer; public statement; opinion/analysis; issue; meeting item; event; endorsement; action; victory/outcome; resource; institutional page. Editorial labels indicate nature of material. “News” is an archive of selected kinds, not necessarily a topic.

### Status and classification

Do not reuse WordPress publish status to represent real-world status. Draft/pending/published/private means publication permission; active/closed/archived means the real-world lifecycle. A published historical issue remains published.

## 6. Candidate record schema

Use native WP title, slug, excerpt, body, revisions, featured image, publish date and modified date where applicable. A custom post type should exist only if records require their own repeatable metadata, lifecycle, archive, relationships and editing experience. A simple evergreen page can remain a page. All record IDs stable; WordPress IDs are local identifiers, not cross-system keys. Fields below are proposed conceptual fields, not a final database migration.

| Record | Why distinct | Required data | Useful optional relations |
|---|---|---|---|
| Issue | Durable policy concern, not a post feed | canonical ID, title, plain-language summary, issue topic(s), affected geography, real-world status, reviewed date, public owner/organizational attribution, next milestone if verified, sources | updates, meetings, actions, outcome, related issues/positions, resource links |
| Article/Update | Timely coverage, public statement, analysis or explainer | title, publish date, excerpt, author/organizational attribution, kind, topic, evidence where factual | primary issue; additional related issue IDs; jurisdiction, decision/event, sources, correction note |
| SCCA position | A clearly attributable approved public position | approved public text or link, effective date, scope, jurisdiction, decision-maker, citation/approval reference suitable for publication, status | issue, decision, election; supersedes prior public position |
| Meeting/Decision item | A government proceeding and what is being decided | meeting ID/source ID, body/jurisdiction, meeting date, confirmed time or unknown, timezone, official agenda URL, item #/title, summary, why it matters, decision stage, last verification | issue, action, primary staff report, minutes/outcome; participation info, comment deadline, change notice |
| Event | SCCA/partner event distinct from publication date | event start/end (or date-only flag), timezone, venue/online, host(s), status, registration link only when live, reviewed date | accessibility details, cost, recap, recording, cohost, issue |
| Action Alert | A time-bounded, specific participation opportunity | action text, issue/event/decision link, target public body or purpose, verified active interval or manually confirmed ongoing flag, action destination, reviewed date | comment instructions, official document, completion status/recap |
| Election cycle | A dated archive and source of truth for current election views | election date/type, jurisdiction scope, cycle label, publication status, reviewed date | race/measure records, slate, guide, verified official result links |
| Endorsement | A dated organizational position, not inherently an ongoing campaign | cycle ID, race/measure ID, jurisdiction/district, type, public approved position (endorse/support/oppose/no position as appropriate), rationale, public announcement date/link, phase | approved related article, result from official source, outcome status; no private voter, supporter or questionnaire records |
| Outcome / victory | Verified outcome and SCCA's role, not simply a promotional statistic | title, date, outcome, public source, contribution wording, attribution, current significance | issue and related updates, partner credit; partial/ongoing status |
| Resource | Directory listing or how-to reference | title, descriptive destination, kind, jurisdiction/topic if relevant, verified date | organization, issue, accessibility or public process notes |

Position, election cycle, outcome and resource may initially be structured fields/blocks or pages. Do not create unnecessary standalone record types for a small archive. Start with two or three repeatable content types and add others when editorial workflow and volume justify it. Never automatically generate endorsements from candidate surveys, outcomes from articles, or official approval from publishing status.

### Relationship example (hypothetical shape, not policy status)

An issue on local tree protection can link to a verified background explainer, a dated council or board item, an active public comment alert, and a later outcome. The issue summary provides the latest verified state; historical articles keep their original dates, links, and language. When the meeting ends, the comment action closes while the issue can remain open. A newly published article does not reset the meeting deadline.

### Data provenance

- Public evidence: source URL, title, publisher/body, document date, locator (agenda item, page/section where known), checked date; if useful, archival citation.
- Separate factual summary, documented organizational position, and interpretation. Display clearly labeled source links. Never hide conflicting or outdated evidence.
- Record correction or supersession transparently if facts change. Explicitly mark unknown values. Do not coerce missing time to midnight or unknown outcome to loss/win.
- Do not store member/donor personal information, private candidate surveys, internal approval deliberations or API credentials in a publicly queryable record or public Git.

## 7. Publication and freshness

| State | Public UI | Transition |
|---|---|---|
| Issue under review | No live priority placement; publicly published prior version may remain with date/context | Authorized reviewer verifies and assigns current state |
| Active / monitoring | Status, latest reviewed date, current stakes, linked milestones | Review when new agenda/decision or review deadline occurs |
| Upcoming meeting/event | Time or unknown, official link, participation instructions, source check date | Time elapsed, cancellation, reschedule or verified completion |
| Alert open | One action, deadline, destination | Explicit open flag plus verified time-window; close immediately on cancellation or expired date |
| Past / closed | Archived label, date, recap or outcome if known; no active RSVP or comment CTA | Automatic temporal display plus editorial outcome review |
| Decision made | Dated outcome and source; note next implementation stage if known | New verified milestone; no implied finality from a vote alone |
| Stale / unknown | “Status needs review” or last-verified date; excluded from active modules | Reviewer confirms state or archives |
| Superseded | Link to replacement, preserve prior historical record and dates | Authorized correction or updated position |

The system may auto-hide expired CTAs and time-sensitive homepage placement, but may not auto-publish editorial claims or declare a policy victory based on a clock. Use Pacific time for local dates. Internally store timezone-aware datetime and date-only separately. Set a review interval by kind; use upcoming deadlines or explicit cancellation, not random publication age alone. No active countdown based on an unverified date.

## 8. Discovery, search, filters, and related content

- Global search across published public pages/posts and approved structured records, with relevance and recent/active signals where suitable.
- Search result cards display content kind, title, readable summary, topic/jurisdiction, relevant date/status and canonical link.
- Filter on topic, jurisdiction, kind, status, year/election cycle; default to current where the user specifically asks “what's happening now,” offer an archive toggle and clear active filter chips.
- Fast server-rendered results with URL-encoded filters (shareable, browser back works); accessible pagination and counts. No account required to browse.
- Issue hubs show timeline combining linked articles, decisions, actions, and outcomes; filterable without cloning any article.
- Empty state: explain filters, allow clearing, offer relevant broader topic and archive; no fake records.
- News feed sorted by publish date; event calendar by start; current alerts by deadline; decision archive by decision/meeting date; election archive by cycle. Do not sort every type by article publication date.
- Add synonyms and common local terminology only after search-data review, e.g. UGB -> Urban Growth Boundary, city names, common issue titles. Verify labels and search terms.
- Accessible breadcrumbs and in-page headings for long articles, with a direct link to the related issue or cycle.
- Keep canonical URL and stable anchors. Design shared queries so a new record appears in all appropriate places automatically.

## 9. Content governance decisions before build

1. Confirm actual priority topics and active issues.
2. Confirm public mission and SCCA vs affiliated entity explanations.
3. Confirm current vs historical election conventions, public announcement approval, and outcome source policy.
4. Determine owning editor and review cadence by record kind. Use a small workflow, not an enterprise newsroom process.
5. Inventory the existing calendar and rebuild only if preservation with better presentation is infeasible.
6. Clarify which newsletters/weekly briefs are intended for public archival publication. If not public, do not publish automatically.
7. Confirm whether bilingual or multilingual support is in scope and who would review translations.
8. Decide what content to keep unchanged, refresh, consolidate, archive, or redirect. Preserve direct links by default.
