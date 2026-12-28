# 35 | Phase 1 — Connect what we built

**December 28, 2026 · [Phase 2.5 priority and timing plan](41-phase-2-5-priority-deadlines-and-discovery.md).** Proposed extension to §4.2 keeps eligibility before ranking. The optional scoped highlights and Closing soon view use verified channel cutoffs. Four marked meetings stay chronological, the full agenda retains official order and past results use decision dates. Sorting never widens a selection.

**Sonoma County Conservation Action · December 27, 2026 · Planning proposal for review**

This phase follows the signed-out review of gomadr.com and scconservationaction.org. It is a new integration phase after the Command Center release. The earlier Stage 1 organizing foundation stays in place. Decisions below are recommended defaults until accepted. This document authorizes no implementation, publishing, setup, deployment or live data changes.

**Release test in one sentence.** A resident follows a link about water in Petaluma, sees the right decision, can verify where and when it happens, can take the right action if one exists, and can return after the vote without being sent to an unrelated city or a closed campaign.

[Evidence](#1-verified-starting-point) · [Scope](#2-what-phase-1-must-deliver) · [Selection](#3-one-selection-across-the-site) · [Public rules](#4-which-records-can-appear) · [Homepage](#5-what-each-part-of-the-homepage-does) · [Meetings](#6-reconcile-meetings-before-changing-the-display) · [Calendar](#7-one-meeting-experience-two-kinds-of-coverage) · [Staff](#8-the-staff-workflow) · [Destinations](#9-links-media-and-repeated-requests) · [Delivery](#12-build-order-and-dependencies) · [Acceptance](#13-acceptance-matrix) · [Release](#14-release-and-reversal)

## 1. Verified starting point

### Repository checkpoint before planning

Verified the remote [draft PR #1](https://github.com/mattcallaway/new_scca_theme/pull/1) against GitHub before drafting. Branch `codex/restored-site-recovery` was 25 commits ahead of and zero behind `main` at [fdf87f9](https://github.com/mattcallaway/new_scca_theme/commit/fdf87f96f5e16c6c499a4411c68cc7f4241a35ee). Main was `cbcd4046469d4077d1c77d43b05627afd3495d86`. That checkpoint contains the organizing records, companion schema and uploader, public activity features, desk controls, tests, [handoff](../HANDOFF.md), [changelog](../CHANGELOG.md) and [decision register](05-roadmap-and-decisions.md). The branch is the development baseline. A commit does not establish the installed version on either host.

| Retrieved from that commit | SHA-256 verified against release notes | Intended use |
| --- | --- | --- |
| [Site Core 0.3.0-alpha.4](../dist/scca-site-core-0.3.0-alpha.4.zip) | `6dc3d0f2d976deffdc4a447f2fbba906941c62eb383c717dffc3384440c3ed60` | [Command Center](34-command-center.md), meeting review and demo workflow |
| [SCCA Action gomadr 0.3.0-alpha.1.13](../dist/scca-action-gomadr-0.3.0-alpha.1.13.zip) | `01847a7238b98b38dd01636e9b0f4b69400148dc84b96a07f5bfc0ba7788a838` | [Activity hub theme](33-activity-hubs.md), staging only. Contains preview files |

Both downloaded archives passed ZIP integrity checks. This check covered Git artifacts. It did not rerun WordPress or establish that local, operator-held companion files, WordPress settings, menus, uploads, caches or production databases are in Git. Keep backups and private companion material outside the public repository. Preserve earlier release artifacts.

### Visitor evidence and open questions

The observations below come from the December 27 signed-out review. Reproduce them at the start of implementation. A crawled homepage differed from the interactive browser. Record exact URL, time, login state and cache state before diagnosing a discrepancy.

| Observation | What the repository explains | What remains to verify |
| --- | --- | --- |
| [Petaluma + Water](https://gomadr.com/?scca_hub=1&scca_place=petaluma&scca_topic=water) returned two synthetic agenda entries. Santa Rosa participation and upcoming decisions remained on the homepage. | [activity.js](../theme/scca-action/activity.js) replaces only `#local-result`. [front-page.php](../theme/scca-action/front-page.php) picks participation slots and watched meetings separately. | Reproduce with an ordinary public record, with and without scripting and with a warm cache. |
| A December 30 demo item appeared in the finder. The right column showed January 12, January 26 and May 11 Santa Rosa dates. | Public item approval, parent eligibility, homepage marking and the four-row cut are separate. [Demo activation](../plugins/scca-site-core/desk-actions.php) also requests homepage marks. | Whether staff used that operation, which marks persisted, whether an older template or cache was served. Earlier eligible marked December meetings would normally precede January. |
| The [full calendar](https://gomadr.com/city-county-board-calendar/) had eight visible midnight labels in the December view. | [Source notes](26-meeting-sources.md) identify earlier midnight values and fixed-year feed risks. | Check each against the actual agenda. Midnight can be real, unknown, all-day or a conversion error. The count alone proves none of these. |
| [Production](https://scconservationaction.org/) linked from Plastic Turf to an oak and forest page on gomadr.com. Volunteer links used different domains. | Restored editorial content, local page lookup, original URLs, configured destinations and theme fallbacks can disagree. | Identify each actual owner and intended destination. A domain substitution alone would preserve the wrong subject. |
| The SMART lead had a large white region despite a loaded image. | A successful network response alone cannot establish a visible photograph. | Inspect the asset and rendered box, responsive source, styles, optimization and cache separately. |
| Volunteer prompts repeated. The header and footer led to different coalition experiences. The footer archive was empty. | Multiple menus, explicit slots, extra volunteer link and archive templates coexist. | Agree on one current directory and link purpose per route. Verify the configured destinations in both environments. |

**Independent production concern.** Flag the Plastic Turf route to the site owner immediately. A later authorized correction should verify the real topic page, fix just the originating link and related media, and check the public result. Keep this separate from theme deployment. No production correction has been made here.

## 2. What Phase 1 must deliver

| Visitor or staff need | Phase 1 result | Evidence for sign-off |
| --- | --- | --- |
| “What affects my community?” | One explicit place and/or issue controls relevant content throughout the page. | Signed-out links reproduce the selection on another device. |
| “Can I do something?” | A valid relevant action, official participation route or clear explanation of what is available. | Every button reaches the named body, campaign or partner and respects deadlines. |
| “Which meeting do I attend?” | A single occurrence with relevant items, responsible body, date, reliable time status and source. | Homepage, hub, detail and calendar agree or explicitly explain uncertainty. |
| “Why isn't this showing?” | Staff see the actual inclusion and exclusion reasons for a selected place, topic and surface. | A staff member can diagnose a missing entry without inspecting metadata or republishing it. |
| “What if nothing matches?” | Clear scope, a safe next step and no misleading substitution. | Empty, unverified, error, expired and demo states are distinguishable. |
| “Can I trust this?” | Real content, consistent links, visible assets, accurate dates and controlled staging behavior. | Completed link, media, demo and transition checks. |

**Preserve** the hybrid layout, familiar colors and typography, existing WordPress editing workflow, URLs, historical content, reviewed donor routes, separate theme and Site Core packages, explicit human publication and mobile-first requirements. Use actual SCCA photography with known rights. No generated imagery.

**Defer** the Phase 2 visual overhaul and navigation rebuild, Phase 3 new EveryAction integrations and action types, Phase 4 coalition profiles and outcome tracking, new scrapers or scheduled jobs, translation UI, bulk retrospective tagging, new tracking services and platform changes. Existing partners, actions, posts and approved destinations may participate now. Plan translatable strings and longer labels from the outset. No Spanish rollout in this phase.

## 3. One selection across the site

### 3.1 Public vocabulary and location semantics

Use [the jurisdiction directory](../plugins/scca-site-core/organizing.php) for labels and stable keys. Present “City, town or county” and “Issue” with “All jurisdictions” and “All issues”. Explain scope near the controls. A person may follow a place where they work or organize. Do not infer residence, request location access, use IP lookup or persist preferences in a browser or CRM.

| Scope | Exact meaning | Must never happen |
| --- | --- | --- |
| Neither selected | Eligible activity across the county, with the staff homepage choices respected. | Treating the first returned city as the user's location. |
| Place only | A record explicitly relevant to that jurisdiction, or an approved agenda item inheriting that meeting's jurisdiction. | Assuming every county action belongs to every city. |
| Issue only | Assigned issue across all places, including an issue-only tagged article. | Treating a keyword, suggested tag or related phrase as approval. |
| Both | The same record must qualify for both dimensions under the field rules below. | Joining a water tag from one agenda item to a second unrelated item. |
| Sonoma County | County jurisdiction, key `sonoma-county`. | Using it as the “all places” reset or City of Sonoma. |
| City of Sonoma | Municipal jurisdiction, key `city-of-sonoma`. | Including county records merely because both labels contain Sonoma. |

Use all ten keys in tests. They are `sonoma-county`, `cloverdale`, `cotati`, `healdsburg`, `petaluma`, `rohnert-park`, `santa-rosa`, `sebastopol`, `city-of-sonoma` and `windsor`. Start with Water, Open Space, SMART, Transit, Climate, Housing, Land Use, Trees and Habitat. Preserve additional public assigned topics and acronym capitalization. “SMART” and “Transit” remain distinct unless both are assigned.

A county decision affecting Petaluma may be explicitly associated with Petaluma. Keep the county body visible as the decision maker. If a staff member adds an explicit place to a meeting, explain that the current override replaces inherited areas. Show the effective list before saving. Never infer a user's district from a city.

### 3.2 URL, navigation and state

| Destination | Example relative URL | Expected behavior |
| --- | --- | --- |
| Homepage | `/` | Regional default. Clear both filters and any old page number. |
| Place | `/?scca_place=petaluma#local-finder` | Place only. |
| Issue | `/?scca_topic=water#local-finder` | Issue across jurisdictions. |
| Combined | `/?scca_place=petaluma&scca_topic=water#local-finder` | Apply intersection everywhere in scope. |
| Full activity | `/?scca_hub=1&scca_place=petaluma&scca_topic=water` | Shareable heading “Water in Petaluma”, results and matching controls. |
| Next page | Same hub plus `&scca_slice=2` | Keep the pair, ten entries per page. Reset to page one on filter change. |
| Meeting detail | Existing permalink plus a validated return context when needed | Show the correct occurrence. Offer “Back to Water in Petaluma”. Keep the unfiltered meeting permalink canonical. |
| Calendar | Existing calendar page | Preserve place only if the calendar demonstrably supports it. Explain when the calendar shows all places or cannot filter by issue. |

Generate site-relative destinations through WordPress URL helpers. Reject malformed arrays, unknown keys and ambiguous repeated values. Display a recoverable invalid-selection message, keep valid choices available and offer reset. Never silently expand an invalid request into all results. A valid pair with no activity is a normal successful result. Out-of-range valid hub pages offer the first page without losing filters.

Use the URL as the authoritative state. Direct links from email win. Each applied selection becomes one navigable history entry. Back and Forward restore controls, results, labels, meeting links and scroll position together. Avoid history entries per keypress. Reset has a normal link target. Never append filtering or tracking parameters to government, donor or partner destinations. Preserve independently required, approved campaign parameters.

### 3.3 Rendering decision

**Recommended first delivery: a complete server-rendered GET for all affected modules.** One explicit “Show updates” control works with keyboard, touch, JavaScript disabled and an older cached page. Submit to the existing route with an anchor near results. A short status line states the applied scope and count. Choosing a value alone leaves the old applied scope labeled until submission. This trades instantaneous updates for a coherent first release. Compare with the current automatic behavior during usability review.

A later enhancement in this phase may restore automatic updates **only** after the full-page version passes. Fetch one response for the complete selection, validate scope and response version, and replace all dependent regions together. Keep existing `scca_panel=activity` compatible with the old script during transition. Do not expose a new public data endpoint for staff records. Abort superseded requests, ignore late successes, retain the existing bounded timeout as a starting point, and restore a real submission control on failure. Use a single polite status announcement. Do not move focus unexpectedly. If the response is inconsistent, preserve the previous clearly labeled view and offer a full reload.

**Alternatives considered.** Keeping the current isolated result is cheap but leaves unrelated actions visible. Independently fetching every module increases partial failure and makes cache consistency harder. Personalizing the entire site including archives, historical pages and donation flows would obscure their intended purpose. Scope the selection to discovery and clearly labeled return paths.

## 4. Which records can appear

### 4.1 Ownership and reusable rules

Site Core owns the answer to “what is public, relevant and current?” The theme owns how that answer is presented. The Command Center should preview the same answer with additional editor-only reasons. Keep the uploader draft-first. A weekly edition, a public meeting, an approved item and a featured homepage record remain separate decisions.

| Record | Existing source | Proposed Phase 1 interpretation |
| --- | --- | --- |
| Governing body | Internal `scca_body`, jurisdiction keys, official source and participation directory | Derive known jurisdiction keys. Never expose private body titles, notes or unreviewed links. Use a public meeting label and a verified public source for instructions. |
| Meeting | `scca_meeting`, date/time/place, source, status, watch, pause, end, body, location terms | Explicit locations override valid body areas, then stored areas as supported by the existing resolver. Report conflicts. Time and location belong to the occurrence. |
| Agenda item | Internal `scca_item`, `_scca_org_meeting`, `_scca_public_item`, number, summary, why, source, assigned issue tags | Require a qualifying parent and explicit public approval. Inherit place and date from that parent. Use the item's own approved tags. Only project approved fields into the public view. |
| News | Public WordPress post, `scca_location`, `scca_issue_tag` | Use the original public date, existing title, excerpt and permalink. Untagged news stays in the general archive. A tag does not turn news into a live event or alert. |
| Issue | `scca_issue`, areas, assigned tags, actions and partners | Use as background when eligible. A long-running issue can remain visible after one of its actions closes. |
| Action | `scca_action`, areas, issue tags, end, pause, approved destination | Require the matching scope, an eligible parent when specifically tied to one occurrence, valid inclusive last day and a useful verified next step for urgent treatment. |
| Event | `scca_event`, occurrence, location and issue terms, end and destination | Use occurrence date. A past event may be history. Suppress attendance and RSVP calls when closed. Flag inconsistent start/end rather than inferring multi-day attendance. |
| Partner | `scca_partner` with direct reviewed relationship from an eligible matching issue, action or item | Only show a published, open partner. Keep attribution linked to that specific work. Do not infer support for another issue or expose an internal relationship without editorial clearance. |
| Placement or edition | Internal `scca_placement` and weekly edition records | Internal metadata alone grants no public permission. No automatic promotion of previously saved placements, expired pins, edition notes or LLM suggestions. |

**Relationship precedence.** Existing single-value fields and newer plural links coexist. Read both for discovery, deduplicate by type and ID, prefer the reviewed structured relationship when both refer to the same target. If they point to conflicting actions, do not pick the newest arbitrarily. Show staff the conflict and use the verified official participation path until resolved. Do not rewrite old fields during reads or require a migration. A related issue does not automatically confer its place or tags on all its actions.

**Public field boundary.** Retain the narrow projection in [activity.php](../plugins/scca-site-core/activity.php). For an agenda item the allowed public fields are display title, number, meeting label, verified date/time and location, public summary, public rationale, approved tags, validated source and safe related links. Never return raw companion data, review notes, internal IDs as navigable private objects, unapproved suggestions, draft talking points, editor links or decisions about other records. Apply this to HTML, partials, metadata, feeds, search excerpts and structured data. Do not expose private data in hidden markup. Use existing editorial capabilities, nonce and stale-review safeguards for any later staff changes.

### 4.2 Eligibility before ranking

1. Check host and demo policy, publication, password, pause, privacy and required relationships. Check linked objects independently.
2. Resolve the Pacific date once for the whole response. Record source, local time and confidence separately. Do not sort by upload date.
3. Apply status and deadline gates per surface. A listing that loses eligibility cannot re-enter through a manual slot, related link, pinned placement, legacy fallback or cache.
4. Compute effective places and assigned tags. Apply the selected dimensions before limiting results.
5. Group by occurrence where appropriate, resolve duplicated actions, then sort and apply presentation limits. Explain hidden records to editors only.

| Condition | Current decisions or action | History, direct link and staff treatment |
| --- | --- | --- |
| Draft, pending WordPress publication, private, future publication, password-protected or trashed | Exclude from public selection | Respect WordPress access. Do not leak the title through linked public records. |
| Meeting published, schedule pending or changed | Hold upcoming promotion and any linked time-sensitive request | Staff verify revised agenda, correct links and reconfirm. Distinguish a schedule status from WordPress Scheduled publication. |
| Scheduled, public, date valid and today or later | Eligible for current discovery. Watch controls curated placement separately. | Preserve explicit confirmation status. Audit older blank statuses accepted by current functions before tightening them. |
| Legacy blank schedule status | Retain existing published, dated compatibility where currently eligible and flag for review. | Never describe a blank as independently verified. New imports require confirmation. |
| Paused meeting | Suppress discovery and dependent calls, including approved child summaries | Existing published permalink may remain accessible. Show inactive state. Pause is insufficient for confidential material. |
| Cancelled | Remove from active lists, suppress linked participation | If already public, preserve a clear cancellation notice at its existing link. No automatic substitution of the next meeting. |
| Held, past or expired | Never upcoming. No attendance or expired campaign buttons | Retain allowed history. Existing historical held/pending handling needs review. Display past pending only as an archived listing with no suggestion that a vote occurred. |
| Item published but unapproved, detached, orphaned or paused | Exclude item, its tags and its participation request | The parent may still qualify independently. A private item must not cause an issue-specific match. |
| Alert missing a valid final day or destination | Exclude as an actionable alert everywhere, including manual features | Flag the missing field. Keep legitimate informational content accessible outside active calls. |
| Explicit deadline passed, even if the issue remains active | No action through any route | Keep issue background, results and a relevant current alternative if independently eligible. |

Date-only end values remain inclusive through the end of that day in America/Los_Angeles. An earlier verified external cutoff wins. The current date-only fields cannot represent every timed deadline. Until timed support is separately approved, staff should close or pause the ask at the true cutoff or use verified official information without asserting the window is open. Do not promise attendance is still possible just because it is the same day. For a started meeting, show the actual start and link to current official information. Never manufacture a finish time.

**Ranking within qualified records**

- Alerts first in their own lane. Prefer an explicitly selected, relevant, open action, then the earliest closing eligible alert, then newer publication, then stable record ID. Always show the deadline. This intentionally changes the current publication-first alert sort. Show urgent alternatives in the hub.
- Upcoming occurrences in ascending Pacific date, known time first, then stable ID. Agenda items for one meeting follow verified agenda order or stable import order when unknown. Never use lexical ordering that puts 10 before 2.
- Recent activity by occurrence date for meetings/items/events and publication date for news. Use known time then stable ID to break ties. An edit or reimport must not make an old item appear new.
- Separate upcoming from recent. Do not force a choice between a decision tomorrow and a post published yesterday. Keep the recent summary and a compact upcoming pointer when distinct. A repeated meeting link can identify the parent without duplicating its entire text.
- Existing staff priority can order already eligible results in the intended slot only. Phase 1 does not turn the internal placement store into an unreviewed publisher. If there is no approved regional exception, keep the regional route available as an explicit opt-in.

## 5. What each part of the homepage does

**Recommended boundary.** The unfiltered page is the SCCA-wide front door. A filtered page answers the resident's selected question. Identity, navigation, membership and organizational history stay available. Unrelated news, actions and meetings should never appear to be answers to that question.

| Surface | No selection | Place or issue applied | No qualified result |
| --- | --- | --- | --- |
| Main feature | Existing dated editorial choice and current public fallback | Keep if explicitly relevant. Otherwise use the strongest relevant decision or campaign. If none, use the selected scope as a compact heading. | No unrelated photograph or article. Offer the regional homepage. |
| Finder | Current regional preview and controls | Show applied scope, nearest relevant decision, latest update and descriptive hub link. | Preserve selection and offer deliberate widening. |
| Take Action | Reviewed active priority or a safe general participation path | One matching action and deadline or verified same-body instructions. A specific meeting link must target that occurrence. | “No open action for this selection.” Offer information or a clearly general volunteer route. |
| Organize | One approved invitation | Matching partner or role tied to the selected work. General invitation can remain in a separate SCCA-wide area. | Omit empty partner space. Retain a single general involvement link. |
| Meetings to Watch | First four eligible watched meetings in chronological order | First four relevant watched occurrences. An approved matching item may supply a topic match. Show unmarked matches as wider discovery, never as staff picks. | Link to matching hub or calendar, with scope explained. |
| News and analysis | Up to three eligible stories as today | Up to three matching tagged posts, excluding the featured story | Omit section. Preserve all-news navigation. |
| Lower issues, actions, events, coalitions | Respect saved order and existing limits | Filter before limiting. Include partner names only through eligible reviewed relationships. | Collapse empty modules without leaving blank grid space. |
| Membership and utility links | Approved Donate, Join or renew and essential contacts | Remain stable. Do not imply a donation is earmarked for a particular campaign. | If no verified route, surface a staff warning and use only a verified informational fallback. |

**Proposed placement tradeoff.** Keep one regional lead only on the default view. This avoids a Geyserville story dominating Petaluma results. A second option is a permanent regional lead with a separately bounded local area beneath it. That preserves campaign prominence but costs a full phone screen before local content. Test both with a long lead on 360px. Prefer the first option unless a user test shows a material loss of access to urgent countywide work. A truly universal staff alert would require a separately reviewed explicit override and visible countywide label. Do not reinterpret every county post as universal.

**Two concrete arrangements for review**

- **A — Replace in place, recommended.** Keep the approved desktop columns. At a narrow width show the applied choice and reset first on filtered entry, then the current ask, next decision, recent update and relevant partner. On a default visit keep the existing feature and jump link. Use one text hierarchy, editorial rules, existing logo and verified local photography. A selected result can replace the lead without repeating the full copy in the finder.
- **B — Separate results destination.** The unfiltered home remains unchanged. Applying filters navigates directly to the full hub with actions and dates first and a visible return link. This has fewer moving parts, but it breaks the requested homepage synchronization. Retain as a fallback during testing if the hybrid layout cannot maintain an accessible reading order. Do not mix A and B by device without testing.

### Empty, partial and failure states

| State | Visitor-facing proposal | Staff response |
| --- | --- | --- |
| Valid pair, no matches | “No published updates for Water in Petaluma yet.” Offer “All Petaluma updates”, “Water across Sonoma County” and reset. | Check tagging and coverage. Zero matches cannot prove no meeting exists. |
| Matching updates, no alert | Show the next decision, official source and background. | Check expiration and destination. Do not manufacture an ask. |
| Matching meetings, none watched | “No featured meetings for this selection.” Link to matching activity and separately to the full calendar. | Show how many are eligible but unmarked. |
| No confirmed time | “Time to be confirmed” and official agenda if verified. | Verify before sending reminders. |
| Incomplete source or unavailable calendar | “We couldn't confirm the full schedule.” Show the verified official source for the appropriate body when available. | Identify source owner and last verified date. Do not display a stale success indicator. |
| Invalid or retired selection | Explain which selection needs changing without echoing arbitrary input. | Preserve valid old URLs through an explicit alias map only if reviewed. |
| Failed request | “Updates didn't load. Try again.” Keep previous results clearly labeled and offer ordinary GET. | Record non-sensitive diagnostic category. |
| Staging layout review | Identified placeholder only in designated preview areas. Empty-filter test mode must still demonstrate real zero results. | Verify the hostname marker and settings independently. The staging marker can enable preview even when an option is off. |
| Production with no content | Omit empty optional sections. Retain genuine help, calendar and membership routes. | Block release for visible demo copy, synthetic records or preview assets. |

## 6. Reconcile meetings before changing the display

### 6.1 Reproduce the December discrepancy

Do this read-only first on an authorized staging copy. Do not resolve uncertainty by publishing all drafts, reimporting the batch, toggling every watch flag or resetting the site.

1. Record the exact theme and plugin versions, environment marker, site/home hosts, front-page mode, site clock converted to Pacific time, selected settings, caching layers and signed-in versus visitor view.
2. Select one December Cotati meeting, one Petaluma item and one January Santa Rosa meeting. Trace each from edition and batch to body, occurrence, child, approval, tags and final public URL. Use anonymized identifiers in shared evidence.
3. Compare WordPress post status, password, schedule state, pause, date, final day, homepage mark, manual field overrides, parent link, public-item flag, assigned tags and effective jurisdictions. Check whether staff used Publish & activate, demo activation or a different workflow.
4. Compare [Site Core's open and record queries](../plugins/scca-site-core/scca-site-core.php), the activity resolver, [desk list](../plugins/scca-site-core/desk.php) and homepage for the same Pacific instant. Record the complete eligible ordered list before the four-row limit and positions after it.
5. Compare default home, selected home, combined hub, direct meeting, dashboard preview and calendar. Inspect the received HTML before scripting, then the settled interface. A working picker response may be fresher than a cached whole page.
6. Check dated/static front-page routing, old shortcodes, page-builder output, duplicate theme directories, plugin activation and caches. Compare cold and warm responses in the authorized test environment. Do not purge production to diagnose staging.
7. Classify the result as expected editorial exclusion, missing relationship, incompatible version, invalid data, divergent eligibility rule, cache mismatch, rendering fault or unresolved. Preserve the smallest reproducible case before proposing a fix.

**Decisive test.** At a frozen December 27, 2026 Pacific clock, with all ten original demo meetings confirmed, published, unpaused and marked, and no earlier eligible meetings, the first four should be the December 28 Cotati and Sonoma County meetings followed by the December 29 Cloverdale and Healdsburg meetings in time order. Verify against the fixture times before asserting the order. A January-only queue under those conditions is a failure. Once dates have passed use a disposable test clock or a clearly synthetic relative-date fixture. Never redraft genuine historical meetings to keep tests current.

### 6.2 One explanation per surface

For the same user and snapshot, the desk should report enough to distinguish these examples.

| Record | Finder or hub | Curated homepage | Required explanation |
| --- | --- | --- | --- |
| Active unmarked meeting with approved water item | Eligible under matching scope | Excluded | “Available in activity. Show on homepage is off.” |
| Watched meeting ranked fifth | Eligible | Outside the four visible rows | “Fifth of seven selected meetings. Earlier dates appear first.” |
| Marked meeting with no approved item | May match by place or its own explicit tag | Eligible by place | “Meeting visible. No agenda summaries approved.” |
| Published item, parent paused | Excluded | Excluded | “Parent meeting paused.” Link to parent for editors. |
| Active, watched meeting outside current selection | Available in its own scope | Excluded from filtered queue | Name the applied filter and provide reset. |
| Public archive entry after meeting | Recent activity only | Excluded | “Meeting date has passed.” Show original date. |

A topic match on a public child can qualify its parent for the **grouped meeting display**. Show only matching approved summaries under that heading. An explicitly tagged parent alone may appear as a meeting but cannot make an unrelated child a match. Do not count one meeting with six items as six meetings. Preserve individual agenda entries and their links on the hub.

## 7. One meeting experience, two kinds of coverage

### 7.1 Preserve the distinction

**Meetings to Watch** is SCCA's editorial selection. It explains the decision, who decides, what is at stake and a safe next step. **Full government calendar** is the broader schedule. It can contain meetings without an SCCA position, issue tag or approved summary. Keep the [existing calendar route](https://gomadr.com/city-county-board-calendar/), bookmarks, official source links and working list view. Preserve the existing meeting archive as a clearly labeled collection of SCCA meeting records. The header, footer and “All meetings” label must agree on which experience they promise.

Begin with presentation and links. Do not concatenate two independent feeds on the homepage or create a duplicate canonical WordPress meeting for every calendar row. Keep the existing calendar working even if a new mapping fails.

| Situation | Proposed public treatment |
| --- | --- |
| Curated meeting also appears on calendar | One occurrence per list. Link the curated entry to official details. Add a reciprocal SCCA analysis link only where a trustworthy mapping and supported integration exist. |
| Calendar only | Include in broad schedule without implying an SCCA position. Use the agency's own meeting details. |
| Curated only | Retain the verified SCCA entry. Flag the missing calendar match for staff. Absence from a feed cannot cancel a meeting. |
| Conflicting time, source or identity | Avoid merging. Suppress unverified instructions and flag for review. Keep a verified agency reference. |
| No watched meetings | State that no selections have been made. Link to broader coverage. Do not silently relabel the entire feed as curated. |
| Legacy shortcode fails or returns literal markup | Do not expose shortcode text or a fake empty week. Offer verified government directories and the calendar when usable. |
| Issue selected on a calendar without issue data | Present “Full calendar · all issues” and a separate return to the filtered hub. Never claim the full feed has been issue-classified. |

### 7.2 Calendar discovery and handoff

Inventory the posts, shortcodes, active snippets and plugins providing the weekly list, month/list toggle, municipality filter, calendar URLs and meeting archive. The current theme invokes `[mid_meetings_this_week]` when watched records are absent and suppresses duplicates. [sca_week_context](../theme/scca-action/functions.php) reads dates from rendered output. Treat that as a legacy display aid. Do not derive the next meeting, cancellation, coverage completeness or time confidence from HTML alone.

1. Capture the actual public routes, accepted parameters, URL persistence, markup, time source, timezone and behavior without JavaScript. Establish whether the calendar provides a supported public query or stable event ID. Record the integration owner, plugin version, maintenance status and test evidence.
2. If it supports reliable place filtering, map keys explicitly and test every city. “County Board of Supervisors” covers one body and cannot represent all county agencies. Never silently map a broader scope to a narrower one.
3. If it lacks dependable filtering, keep a clear unfiltered link and a separate filtered SCCA schedule. If no stable ID is available, use the confirmed official meeting URL rather than a guessed deep link. Do not scrape the public grid as a new database.
4. For a verified common ID, reconcile within the same provider and public body. Next best is an exact reviewed official occurrence URL. A similar body, date, time and session may suggest a match for staff only. Never merge shared-day council and commission meetings, a special and regular sitting, or a joint session solely by title or date.
5. Keep the original occurrence and official revision trail. A moved date needs human confirmation. Recheck the agenda, attendance instructions, action window, affected links and any weekly email correction. Preserve old links with a correction notice. Never silently repoint them to the next routine session.

### 7.3 Verify time quality

Maintain a reconciliation sheet in the authorized editorial workspace during implementation. Use only public, redacted examples in Git. For each suspicious row capture body, source URL, occurrence identifier, displayed local date and time, source field meaning, explicit timezone, official evidence, reviewed value, confidence, reviewer role and last check. Distinguish meeting start, meeting end, agenda posting, item time and comment deadline.

| Input class | Display and ordering | Next check |
| --- | --- | --- |
| Explicit local start confirmed by official agenda | Show local date, time and Pacific label. Sort chronologically. | Compare detail, calendar and rendered email. |
| Timestamp with explicit offset | Convert once to America/Los_Angeles before deriving local date. | Check rollover across midnight and daylight saving boundaries. |
| Missing, date-only or suspected placeholder midnight | Keep the day if reliable. Label time unconfirmed and sort after known times. | Compare the agenda or clerk notice. Do not rewrite every midnight. |
| Explicit genuine 12 a.m. or all-day item | Display 12 a.m. only when verified. Display “All day” only when specified. | Record the evidence and preserve original value. |
| Nonexistent spring time or ambiguous repeated fall hour | Hold time-sensitive promotion until the offset is verified. | Require source clarification. |
| Two authoritative sources disagree | Prefer the latest verified correction for that occurrence. Otherwise label uncertainty. | Assign to staff and check immediately before the meeting. |

Start with the eight visible midnight labels, plus one known correctly timed control. Follow [source discovery](26-meeting-sources.md) for Rohnert Park, Windsor and Cloverdale. Verify old year-specific Santa Rosa and county links across December/January. For each of the remaining jurisdictions record a tested route or an explicit coverage gap. A quiet week and a failed feed need different staff states. If the legacy provider cannot distinguish these cases, state that coverage is unverified and keep uncertain entries out of promoted schedules. Do not claim the calendar is complete.

**Weekly language.** “This week” means Monday through Sunday Pacific, with exact dates. “Upcoming” may extend beyond Sunday. Label the next week by dates during Sunday email preparation. Check the December 28, 2026–January 3, 2027 transition including the year on every January listing. Earlier dates may appear in history with past language. Avoid calling the next four entries this week's meetings if they span months.

### 7.4 Weekly email to website

Keep the [weekly companion](32-weekly-uploader.md) and current JSON schema unchanged in Phase 1. Treat the email and companion as sibling editorial outputs. A suggested issue slug can help review but cannot authorize a public tag, position, schedule or action. Make no automatic mail or EveryAction requests.

| Step | Staff responsibility | Verification |
| --- | --- | --- |
| Prepare | Match the weekly draft to agency evidence, distinguish event promotions from government items, resolve jurisdiction and source keys. | Verify official time, agenda item number, issue summary, SCCA rationale and any deadline. |
| Import | Preview the companion and inspect new, existing, ambiguous and held rows. | Reimporting the unchanged file must not multiply meetings or overwrite manual edits. |
| Review | Check body and place, confirm meeting, approve selected tags, review public summaries and destinations. | Private notes and proposed talking points stay private. Check whether past approvals would resume. |
| Promote | Choose homepage placement separately. Use a per-item review when only some items should become public. | Preview default home, the affected pair, full hub, meeting permalink and fallback. |
| Prepare links | Use a specific occurrence or item anchor for a dated request. Use the hub for a continuing issue. | Verify the public signed-out destination before adding it to email. A rolling hub cannot guarantee the same item will always be first. |
| Correct | Review changes, mark uncertain or withdrawn actions inactive, update the existing occurrence and assess whether a separate correction is warranted. | Revisit old links. Any actual email requires separate authorization. |
| Close | Remove elapsed requests, retain dated information and check the following week. | Confirm the public history makes no unsupported claim about a vote or outcome. |

## 8. The staff workflow

### A preview of what a visitor will see

Extend the existing [Command Center](34-command-center.md) in a later build. Keep the current Meetings, Homepage, Add & edit content and administrator setup paths. Provide a read-only **Preview public view** alongside existing controls. Use the same jurisdiction and issue labels as the public finder. The default regional queue and a filtered preview must be clearly distinguished.

For each meeting, show its effective place and origin, schedule state, date/time confidence, assigned versus suggested tags, eligible items versus total, watch state, rank, and next action. The staff preview should answer these questions in order.

1. **Is it public?** If blocked, identify the parent, post status, pause, approval, time or end date.
2. **Does it match?** Explain which places and approved tags are contributing. Show a missing or conflicting assignment.
3. **Is it featured?** Distinguish deliberate exclusion, rank overflow, placement and expiry.
4. **Is there a useful action?** Show the reviewed destination, effective deadline and any invalid or conflicting CTA.
5. **Where can I check it?** Link to the precise public view and the editor for the affected record.

Show the most useful reason first and expose additional reasons on demand. Suggested reason vocabulary for tests and staff support follows. These labels need no database migration.

| Reason | What staff see | Safe next step |
| --- | --- | --- |
| Parent unavailable | “Meeting is paused. Its six approved summaries are hidden.” | Open the meeting and review what resuming would expose. |
| Missing topic | “Water was suggested, but has not been assigned.” | Compare source with summary and review tag. |
| Missing place | “No effective jurisdiction.” | Check body mapping and any explicit override. |
| Unconfirmed | “The schedule needs confirmation.” | Open official details, then review activation. |
| Outside scope | “This record is tagged Santa Rosa. Preview is Petaluma.” | Reset preview or correct a genuine tagging error. |
| Rank overflow | “Marked for homepage, currently fifth.” | Open the full queue. No automatic displacement of other records. |
| No action | “Comment link expired or has no verified destination.” | Review timing and target. Do not reset expiration merely to restore visibility. |
| Conflicting data | “Calendar time and meeting time differ.” | Check the latest official notice and document the correction. |

Numbers in the messages illustrate the intended language. Always compute them from the current view. The preview must use the same public eligibility rules even for logged-in administrators. An editor's ability to edit drafts must never make those drafts pass a public preview. Show only permitted diagnostics and edit links. Do not count only records the editor can edit when describing a public queue.

### Controls and safety

- Keep publication, schedule confirmation, watch, pause, tag assignment and item approval distinct. Avoid extra toggles that duplicate the same state. Explain their consequences in the preview.
- Preserve selection across review and cancellation. State the number of meetings, linked items, skipped records and affected public views. “All on page” must never mean all matching records across pages.
- Recompute the plan on submission, require role and record permissions and reject stale approval. Identify partial completion and allow review of remaining changes. Avoid blind retries. Test edit collisions across the uploader, bulk menu and individual editor.
- Keep demo operations isolated to recognized test records and approved test hosts. “Return to drafts” retains records and tags. It is not a database rollback. Before migration check for synthetic records independently of the preview controls. A staging record may be published, labeled DEMO and lack the legacy sample flag.
- Keep visitor controls and diagnostics separate from staging setup and technical maintenance. Preserve errors, warnings and security notices. No hidden WordPress Quick Edit dependency.
- Add a weekly staff check for stale featured content, missing official sources, missing actions, unresolved midnight times, current campaigns and duplicate destinations. Do not require staff to re-enter the weekly edition in separate modules.

## 9. Links, media and repeated requests

### 9.1 Link audit with accountable owners

Audit the rendered experience and the originating records separately. Cover header, footer, menus, widgets, saved slots, builder blocks, post bodies, reusable patterns, media, responsive image candidates, attachment URLs, campaign destinations, forms, archive links, redirects, canonical URLs, weekly shortcode output and caches. Inspect desktop and mobile navigation independently.

For each route record source page, visible link text, intended purpose, actual URL, final host and path, redirect sequence, content match, owning field or plugin, environment, disposition, assigned role, evidence and retest date. Redact private parameters and tokens. A successful HTTP status with the wrong destination is a failure.

| Priority | Route | Acceptance |
| --- | --- | --- |
| P0 | Production Plastic Turf and media references | No production route or asset depends on gomadr.com. The target actually concerns plastic turf. No blanket replacement. |
| P0 | Donate, Join, Renew, EveryAction, petitions, volunteer signup and RSVP | Verify intended organization, form, action, deadline and environment without submitting. Staging must not accidentally send test data. Keep approved hosted fallbacks. |
| P0 | Comment, attend, agenda, deadline and meeting source | Correct public agency, body, occurrence, session and item. Avoid a generic council link for a commission vote. |
| P1 | Staff-selected lead, local links, volunteer and news | Correct site-local permalink where available. Clearly identify intentional exits. Check both HTTP redirects and the page subject. |
| P1 | Calendar, coalition directory, meeting archive and footer | One destination per promised task. Preserve older inbound links. Keep a useful directory while the new archive lacks content. |
| P2 | History, images, older articles and downloadable documents | Resolve broken paths or record a reviewed archival exception. Do not remove evidentiary links without a replacement plan. |

Production must not reference staging. Staging can intentionally point to a reviewed public resource with a clear label. Prefer WordPress IDs and permalink generation for same-site content. Model external links as external. Inspect mixed-content warnings, accidental redirects, PDF availability and inaccessible embedded forms. No automated form submissions, donation tests, mass search-and-replace or live database edits as part of the audit.

### 9.2 Lead photograph investigation

1. Reproduce signed out at the exact viewport and capture the image region, actual displayed source, intrinsic dimensions, computed box, crop, opacity and surrounding whitespace before and after loading. Compare the public lead, its underlying article and Media Library preview when authorized.
2. Inspect the selected featured image and any staging-only asset. Verify actual image content, transparent or white pixels, aspect ratio, alternative text, credit and permission. Compare original, generated sizes and responsive candidate. A nonzero natural width is insufficient.
3. Check layout reservation, image positioning, overlap, lazy-loading transitions, placeholder swaps, CSS visibility, cache rewriting, broken paths, HTTPS and optimization plugins. Isolate one variable at a time on a disposable copy. Never disable production plugins to run this test.
4. Test slow loading, blocked image, absent attachment, portrait, landscape, mobile crop and script failure. A genuine image must be visible with appropriate alt treatment. Otherwise collapse to a deliberate text-first lead with a nearby CTA. No dead white rectangle, stock replacement or generated substitute.
5. Recheck at 320, 360, 390, 430, 768, 1024 and 1440 CSS pixels. Capture before/after evidence using approved public material. Preserve the intentionally different mobile reading order.

### 9.3 One request per visitor task

Resolve CTAs centrally by purpose, referenced record and verified destination. Give the most relevant occurrence the primary link. Keep a separate source link for verification. A donation control in persistent navigation can coexist with a meaningful membership explanation lower down.

- If “Find a volunteer role” and “Volunteer with SCCA” lead to the same activity, keep one. Correct the domain before deduplication.
- If an agenda item already carries the matching action, the nearby Take Action area can point to that item or offer a genuinely different task. Never repeat the same headline and invitation three times.
- Keep “Official agenda”, “Send a comment” and “Attend meeting” distinct even when an agency hosts them on one page. State when a destination provides instructions rather than a direct form.
- Prefer precise labels such as “All Water updates in Petaluma”, “View the December 30 agenda” or “How to comment”. Do not promise that clicking has submitted anything.
- Preserve signed links, campaign parameters and meaningful fragments. Compare normalized identities for display only. Never strip or rewrite parameters on donation or advocacy URLs.

## 10. Technical handoff for a later implementation

### 10.1 Change map

These are inspection points and proposed responsibilities. No function, file format or dependency change is being made in this plan.

| Existing reference | What to inspect or change later | Explicit boundary |
| --- | --- | --- |
| [Site Core entry](../plugins/scca-site-core/scca-site-core.php) | `scca_clock`, `scca_open`, `scca_records`, `scca_week`, date validity and legacy fields | A current-week query and the next four watched entries have different time windows. Keep them named separately. |
| [Structure](../plugins/scca-site-core/organizing.php) | Body/meeting/item identity, jurisdictions, plural links, reference validation | Reuse existing types. Avoid a second place vocabulary or automatic migrations. |
| [Activity](../plugins/scca-site-core/activity.php) | `scca_activity_data`, `scca_activity_selection`, gates, grouping, URLs, ordering and public projection | Single reusable selection and visibility explanation. Separate staff-only diagnostics from public output. |
| [Public detail](../plugins/scca-site-core/display.php) | `scca_when`, `scca_destination`, related work and disabled links | Apply the same deadline and relationship checks as listings. Audit hardcoded calls in editorial prose separately. |
| [Importer](../plugins/scca-site-core/companion-store.php) and [schema](../plugins/scca-site-core/companion.schema.json) | Review draft creation, parent matching, tags, batch fingerprints and edited-record protection | No schema change, auto-publish, reimport rewrite or calendar job required. |
| [Desk](../plugins/scca-site-core/desk.php), [actions](../plugins/scca-site-core/desk-actions.php) and [hub review](../plugins/scca-site-core/activity-admin.php) | Explain actual eligibility, effective counts and preview. Preserve review, nonce, lock, capability and stale-state checks. | Public preview is read-only. Existing review actions remain explicit. |
| [Homepage](../theme/scca-action/front-page.php) | Consume selection for every contextual region before output. Group approved items. Define empty behavior and link priority. | Remove scattered eligibility decisions only after parity tests. Do not replace the whole design. |
| [Theme helpers](../theme/scca-action/functions.php), [hub rendering](../theme/scca-action/activity.php), [enhancement](../theme/scca-action/activity.js) | Scoped labels, fallback, title, canonical, forms, navigation, response verification and deduplication | HTML GET first. Old cached scripts must fail safely. |
| [Hybrid styling](../theme/scca-action/hybrid.css), [activity styling](../theme/scca-action/activity.css) | Empty sections, readable source order, image containment and focus | No new design system, generated art or component library. |
| [Archives and singles](../theme/scca-action/index.php), [header](../theme/scca-action/header.php), [footer](../theme/scca-action/footer-content.php) | Destination consistency, meaningful empty pages, calendar and return paths | Preserve public paths and legacy inbound traffic. |
| Installed calendar plugins, snippets, menus, page builders, optimizer and host cache | Inventory separately with responsible owner and safe fallback. | Never assume the Git tree contains active WordPress configuration. |

### 10.2 Proposed result contract

The following is a planning model for a request, not a new stored JSON format. Compute the request once, then pass the relevant pieces to the templates. Avoid duplicating content across modules or hardcoding case-by-case city checks.

| Layer | Information required |
| --- | --- |
| Applied scope | Validity, canonical place and topic keys, human labels, surface, page, effective Pacific instant and return URL |
| Eligible public entry | Public type and stable reference, public heading, effective scope, date and confidence, permitted summary, official source and reviewed CTA if eligible |
| Grouped occurrence | Meeting reference, date/time and timezone, responsible public label, matching approved children, source and a single primary next step |
| Module choices | Lead, nearest decision, latest update, active action, partner, watched queue, news and optional sections. Include reason for a public empty state. |
| Navigation | Reset, broader place-only and topic-only choices, scoped hub, pagination, permanent record and applicable calendar route |
| Editor explanation, separately authorized | Raw versus effective fields, blocker list, rank, actions affected, source discrepancy and permitted edit links |

**Selection pipeline.** Validate request → establish time and host policy → collect public candidates → check parent and destination eligibility → intersect dimensions → group occurrences → rank → assign primary tasks and remove duplicates → limit and paginate → render. Reuse the same resolved snapshot for counts, headings and links. Count occurrences separately from approved items and from action opportunities. A “2 items at 1 meeting” result is preferable to “3 updates” for the same agenda.

### 10.3 Cache, privacy and performance

- The existing activity collection is request-local and loads multiple published record sets without a fixed upper bound. Measure query count, duration, peak memory, markup size and response time on the smallest host before introducing another cache. Do not accidentally execute one full query set per module.
- Compare an empty archive, the ten-meeting rehearsal and a larger synthetic archive with many historic items, untagged news and repeated links. Test an important match beyond the first retrieval batch. Avoid taking the first six global entries and filtering those afterward.
- Cache keys must distinguish site, language readiness, page type, normalized place, topic, page, content revision and display mode. Confirm actual cache-plugin and CDN behavior using two anonymous sessions alternating Petaluma and Santa Rosa. Query strings may be ignored upstream. Prefer bypassing filtered pages until variation is proven.
- Never share staff previews, diagnostics, authenticated fragments or draft data. Bypass partial-response caches. A visitor who opens an ordinary URL must never inherit the last visitor's selection.
- Invalidate dependent views after publication, edit, tag/area assignment, approval or withdrawal, parent change, pause, watch change, schedule correction, configured destination change, trash/restore and relevant menu changes. Bound freshness to the next Pacific boundary or earlier known deadline. Test a page left open through expiry. Revalidate on return and avoid keeping a stale live button after refresh.
- Preserve clean hub titles and canonicals, remove partial and invalid selectors from discovery and avoid duplicate indexable versions of the same page. Confirm behavior with the installed SEO layer, normal home and static front page. Staging remains excluded from indexing and clearly separated from production.
- Use the [architecture performance goals](04-technical-architecture.md). When field data exists, review p75 LCP ≤ 2.5 seconds, INP ≤ 200 ms and CLS ≤ 0.1. Report lab results separately. Compare median of at least five like-for-like mobile runs, both cold and warm. Investigate more than 20% server response or query-count regression against the agreed baseline. This proposed investigation threshold is not an observed result.
- Keep logs minimal. No names, constituent contact data, form payloads, raw weekly uploads, credentials, precise visitor geography or individual political-interest profiles. No new analytics dependency. Baseline usability can be assessed through moderated tasks with consent.

## 11. Mobile and accessibility contract

Follow [mobile-first acceptance](10-mobile-first.md), [design direction](../DESIGN.md), [organizing modules](07-organizing-hub-and-action-modules.md) and [review criteria](06-design-research-and-review.md). Use WCAG 2.2 AA as the project target. Compliance is not established by this plan.

- Start at 360 CSS pixels. Include 320, 390, 430, small landscape, tablet and desktop. Use a real iOS Safari and Android Chrome check when available. Test Windows keyboard and a screen reader. Record missing device evidence honestly.
- Provide permanent labels, visible focus, logical source order, distinct headings, a working skip link and approximately 44 × 44 CSS pixel standalone targets. Do not hide the only action behind hover. Check both 200% text enlargement and 400% zoom/reflow. Keep space for extended labels and multi-line agency names.
- Keep controls reachable after selection. A short count and scope announcement should replace reading the entire page aloud. No focus theft or automatic jump when simply exploring a select. Use ordinary links for reset, widening, meeting details and pagination.
- Verify at least 4.5:1 contrast for ordinary text and 3:1 for large text and meaningful control boundaries. Check rust on paper, green links, focus, visited links and subdued date labels. Status must remain legible without color.
- Limit initial item copy while showing date, decision and useful next step. Prefer an accessible disclosure or link to remaining agenda items over a nested scrolling panel. A collapsed list must never hide cancellation or deadline warnings.
- Use text alternatives for relevant local photos. Decorative images have empty alt text. Label documents and give an accessible HTML summary when a decision depends on a PDF. Links should communicate whether they lead off site.
- Verify the desk on small screens too. Select one meeting, review the affected child items, cancel, return, change filter and repeat. Ensure a sticky control cannot cover focus, confirmation text or errors.
- Prepare English strings for localization and rehearse 30–50% expansion. Keep stable slug keys independent of translated labels. No language switcher, automatic translation or duplicate records in Phase 1.

## 12. Build order and dependencies

These are proposed future work packages. Each can be reviewed independently. Do not start implementation based on this document alone. Start with a narrow vertical slice before generalized interface changes.

| Package | Depends on | Responsible role | Deliverable and exit gate |
| --- | --- | --- | --- |
| P1-00 Baseline | None | Maintainer + staff editor | Capture versions, routes, cache behavior, active calendar owner, December discrepancy and current visitor task results. Evidence distinguishes facts from hypotheses. |
| P1-01 Safety inventory | P1-00 | Site administrator + editorial owner | P0 link and media register, staging/production boundaries and rollback copies. Escalate live hazards separately. |
| P1-02 Rehearsal data | P1-00 | QA + editor | Disposable known-date fixtures, selection matrix, approved public examples and private canaries with expected results. No real recipient or form traffic. |
| P1-03 Shared rules | P1-02 | Site Core maintainer | Read-only comparison of old versus proposed eligibility, jurisdiction resolution, deadline gates, meeting grouping and editor reasons. Explain each intentional difference. |
| P1-04 First visitor journey | P1-03 | Theme + Site Core maintainers | Petaluma + Water, a second city control, an empty combination, a valid alert and a closed one. Home, hub and meeting agree with GET only. |
| P1-05 Full synchronization | P1-04 | Theme maintainer | Apply scope to all specified modules, preserve saved ordering, eliminate duplicated asks, verify cross-links and all ten jurisdictions. |
| P1-06 Calendar bridge | P1-00, P1-03 | Calendar owner + editor | Verify time anomalies, calendar mapping, source confidence, alternate official routes and transition between lists. Unsupported filtering has a truthful fallback. |
| P1-07 Staff diagnosis | P1-03, P1-05, P1-06 | Site Core maintainer + weekly editor | Read-only, role-aware preview agrees with signed-out output. Staff can resolve every exclusion in section 6 without accidental publication. |
| P1-08 Hardening | P1-01, P1-05 through P1-07 | Maintainer + QA | Complete media and link checks, cache variation, progressive enhancement decision, responsiveness, older-client and assistive technology testing. |
| P1-09 Rehearsal and review | P1-08 | Editor + site owner | Full synthetic weekly cycle, corrections, expiry, recovery, evidence review and explicit go/no-go decision for the next stage. |

**Critical path.** Baseline → fixtures → shared rules → one end-to-end case → all modules → staff preview → hardening → rehearsal. Investigate links, images and calendar source quality in parallel with eligibility work. Estimate staffing after P1-00. The main unknowns are the installed calendar's capabilities, cache behavior and volume of legacy content needing human review.

**First demonstration.** From a clean homepage choose Petaluma and Water. Verify that the action, dates, lead and related work agree. Follow the full hub and meeting. Return, change the issue, clear the place and reset. Repeat without JavaScript. Pause the meeting on a disposable copy, reload the shared link and show the editor's explanation. Resume and verify that staff can predict exactly which previously approved items return. Stop if this requires hand-editing multiple modules.

## 13. Acceptance matrix

All future checks below start **NOT TESTED** for the proposed integration. Previous alpha checks are baseline evidence only. Use PASS, NEEDS FIX or NOT TESTED, accompanied by environment, version, timestamp, URL, fixture, expected and actual result, evidence and owner. Treat privacy, incorrect government routing, unintended publication, closed actions and broken fundraising paths as blockers.

### 13.1 Test data

- **Original synthetic week.** Ten jurisdictions, ten demo meetings, sixty items, nine topics. With the complete fixture, verify two matching items for each of the 90 place/topic intersections after approval. Validate fixture counts first. Run only on a disposable copy with the December 27 clock or a safe date-shifted synthetic variant. Do not commit the private upload.
- **Sparse week.** A place-only meeting, issue-only article, one untagged post, one eligible partner, unrelated Santa Rosa action, Petaluma action ending today, expired action, event, cancelled sitting, two sessions on one day and an approved item whose parent is paused. Include a deliberate empty pair. The fully populated demo alone cannot exercise an empty intersection.
- **Adversarial editorial cases.** Same titles across bodies, mixed tag approval, private dummy text unique to staff fields, missing dates, dates spanning New Year, linked records in trash, a missing image and a partner URL redirected to the wrong page. Use inert destinations and no real personal data.
- **Load and history.** More than four watched meetings, eleven or more hub entries, multiple items at one sitting, a historical archive, a current result beyond the first global batch, rapid changes and cache warming in two different scopes.

### 13.2 Required functional tests

| ID | Exercise | Pass condition |
| --- | --- | --- |
| S01 | Open unfiltered home | Regional choices and chronological staff queue appear. No phantom location. |
| S02 | Choose every place alone and every topic alone | Correct labels, assigned data and wider links. County and city remain distinct. |
| S03 | Run the 90 combined demo selections | Correct fixture IDs and scope on homepage and hub. No Santa Rosa action on a Petaluma selection. |
| S04 | Open a valid empty pair | No hidden widening. Each broader link drops only the advertised dimension. |
| S05 | Load malformed arrays, repeated keys and unknown slugs | Safe error, working reset, no private taxonomy disclosure or broad results masquerading as matches. |
| S06 | Share, reload, navigate Back and Forward, change page and reset | Controls, labels, URL, results and scope stay synchronized. Page one returns after a changed filter. |
| S07 | Disable scripts and simulate failure during a rapid selection change | GET remains usable. Only the final accepted selection can replace content. No partial mixed view. |
| M01 | Freeze the December snapshot and compare the four watched slots | Expected order or a specific reason for every discrepancy. The editor and visitor agree. |
| M02 | Unmark one otherwise public meeting | Leaves curated list, stays discoverable, next qualified occurrence fills the gap. |
| M03 | Toggle public approval, remove a tag and detach a parent on separate cases | Visibility and attribution change only as intended. No private item title or related tag leaks. |
| M04 | Pause, cancel, hold, reschedule and resume | Linked asks close appropriately, stale links show corrections, eligible records return only after review. |
| M05 | Two sessions, similar body names and one joint meeting | Distinct sessions remain distinct. Joined records use reviewed identity. |
| M06 | One parent with six children of which two match | One occurrence with two relevant items. No invented parent tag, duplicated meeting or unrelated child. |
| M07 | Missing time, true midnight, date-only, timezone offset, both daylight saving transitions and year change | Correct Pacific date and truthful time labels. No guessed noon or midnight. |
| M08 | Full calendar, shortcode missing, stale feed and unavailable provider | No raw code, false cancellation, unsupported claim of completeness or duplicate weekly list. |
| A01 | Test an action expiring yesterday, today and tomorrow, plus missing end | Correct eligible actions on each surface before and after Pacific midnight. |
| A02 | Earlier official cutoff, missing destination, old manual slot or closed partner ask | No stale solicitation in summaries, detail links, fallback slots or cached views. |
| A03 | One action linked to multiple items and an issue | Single clear primary action, with the source and relevant context preserved. |
| A04 | Explicitly map county work to a city, then remove that mapping | City visibility changes as expected. The actual governing body stays accurate. |
| A05 | Untagged, place-only, topic-only and both-dimension posts | Only appropriate records enter each scope. Old content remains accessible in archives. |
| A06 | Partner linked to a matching issue, inactive partner, unrelated event | Correct attribution, no inferred endorsement, no unrelated fallback. |
| E01 | Import twice, edit manually, import a correction | No duplicated record or silent overwrite. Review flags and differences are understandable. |
| E02 | Try staff review with restricted role, stale state and partial failure | Unauthorized changes fail. Successful prior work remains identifiable. Subsequent review shows the remainder. |
| E03 | Compare desk preview against a signed-out request with identical inputs | Same public IDs, order and visibility. No editor-only data in public markup. |
| E04 | Activate and reset approved demo on a disposable host | Scope stays within recognized fixtures. Unrelated records untouched. Release check detects public demo remnants. |
| L01 | Trace every P0 route and representative P1 destinations | Correct organization, host, topic, occurrence, action and accessible fallback. No submissions. |
| L02 | Render genuine, missing, slow and blocked images | Visible local asset or compact text-first fallback. No dead lead region or accidental cross-host media. |
| L03 | Visit the same destination through menu, header, footer and article | Consistent route for each task. Distinct archive and calendar purposes are named. |
| Q01 | Compare filtered requests across anonymous sessions, warm/cold cache and after corrections | No selection or approval leakage. Expired content leaves on time. |
| Q02 | Test ordinary and static home, old script and new server, previous theme and new plugin | Working fallback, preserved URLs, no fatal error or partial page displayed as the entire site. |
| Q03 | Run mobile widths, keyboards, screen readers, zoom, long labels and missing media | Tasks complete in logical order with readable text and visible actions. |
| Q04 | Measure realistic archive size against baseline | No hidden retrieval cutoff or new unbounded per-module scan. Report query cost and regressions. |
| Q05 | Inspect source HTML, partials, search, feeds, direct links and metadata with private canaries | No unapproved fields, staff notes, restricted records or actionable private URLs. |
| Q06 | Rehearse disabling the change and restoring previous packages on a copy | Prior behavior restored without losing newer edits, tags, approvals or submissions. |

### 13.3 Human review

Recruit a first-time resident, a regular reader of Meetings to Watch, a partner and a weekly editor where feasible. Avoid coaching and record the first wrong turn, time, confidence, completion and any misleading answer. Use comparable tasks on the current baseline and candidate. Suggested pilot targets, not measured claims:

| Task | Proposed target |
| --- | --- |
| Find the next matching decision and identify who decides | Within 60 seconds on a phone, correct jurisdiction and date |
| Locate an official agenda and the correct action or explain that none is open | Within 90 seconds, zero wrong recipients or expired calls |
| Follow a dated email link and discover a correction | Original occurrence and new status identified without help |
| Find Donate and general involvement from an interior page | Both found without returning to the homepage. No form submission |
| Diagnose an unmarked meeting and a missing tag | Editor explains each in under two minutes without republishing |
| Correct one occurrence | Other displays update from the one reviewed change. No duplicate editing |

Any participant sent to the wrong body, led to believe a cancelled meeting is active or unable to distinguish demo data from genuine content triggers a review regardless of average completion time.

### 13.4 Regression inventory

Retain [organizing checks](../tests/check-organizing.php), [companion checks](../tests/check-companion.php), [activity checks](../tests/check-activity.php), [desk checks](../tests/check-desk.php), [homepage selection](../tests/check-home.php), [staging checks](../tests/check-staging.py) and [release verification](../tests/check-release.py). Add future coverage for this matrix only after implementation is authorized. Run destructive fixture tests exclusively on disposable local installs. Prior testing used WordPress 7.2, SQLite and PHP 7.4.33 and 8.4.29. Recheck the actual host, database, cache stack and supported syntax before promising compatibility. Confirm production PHP independently before final release. A WordPress version number does not identify the installed PHP runtime.

## 14. Release and reversal

### Readiness gates

1. **Planning complete.** Review this proposed contract and confirm scope before development. Record any revised decisions with reasons.
2. **Local candidate.** Baseline reproduced, narrow journey passes, all high-risk cases and existing regression suites pass. Report remaining untested combinations. No live CRM, payment, email or government writes.
3. **Staging rehearsal, separately authorized.** Take a recoverable snapshot and record active packages and settings privately. Test compatibility with Site Core first, matching theme second, using versioned assets. Avoid publishing real or fictional material without explicit staging authorization. Review one full weekly cycle, an amendment and an expiry. Verify browser and cache differences.
4. **Phase 1 review.** Staff, engineering and editorial owners compare evidence. Block on any P0 issue, mixed jurisdiction, private leak, unsafe link, unreviewed demo, broken core flow or failed rollback. Document remaining lower-impact exceptions with owner and target date. Unverified critical cases stay open.
5. **Separate production decision.** Review [cutover safeguards](24-cutover.md), host versions, trusted form routes, backups, scheduling, indexing and media. Require a clean production theme package without preview files, test imagery or demo data. A successful Phase 1 rehearsal grants no production authorization.

### Recovery procedure for a future candidate

- Stop promotion if a public action is wrong, personal or staff data appears, dates conflict, layout blocks completion, or the cache serves another selection. Preserve the failing URL, versions and anonymized evidence. Escalate externally consequential content to the editorial owner.
- If only the enhancement fails, revert to the coherent GET path. If calendar mapping fails, restore the clearly labeled full calendar link and disable unsupported filtering. If the selection engine is unsafe, restore the previous approved theme first and then the prior compatible plugin as needed. Use the correct environment's packages.
- Restore changed settings separately from code. Do not bulk reset the demo, restore the entire database, delete new records or reverse approved editorial work as a shortcut. Reconcile any edits and submissions made since the snapshot. Restrict cache purges to the affected environment and approved scope.
- Recheck a default home, a Petaluma link, an agenda permalink, the full calendar, a closed action, volunteer and donation destinations and a staff edit. Record the outcome, owner and reason for any retry.

## 15. Decision record for this plan

This section keeps the Phase 1 proposals in one reviewable file. It does not supersede approved project constraints. Link accepted decisions into the general register during a later authorized implementation update.

| Decision | Proposed default | Evidence that would change it |
| --- | --- | --- |
| 01 Selection scope | Synchronize discovery modules. Keep membership and identity stable. | Testing shows a necessary regional alert becomes inaccessible. Require explicit governance before adding an exception. |
| 02 Navigation behavior | Full GET first, history-aware enhancement only after parity | Measured usability benefit with complete accessibility, cache and failure tests. |
| 03 Homepage placement | Retain four staff-selected occurrences. Link unmarked matches separately. | Staff explicitly prefer a labeled automatic fill and can distinguish it from endorsement. |
| 04 Timing | Preserve inclusive Pacific dates. Treat unverified times cautiously. | A proven source and reviewed model for timed cutoffs are available. |
| 05 Eligibility | Public rules shared by desk preview, discovery and detail. Existing approvals respected. | An identified route needs a documented, safe exception. |
| 06 Calendar | Keep the working calendar and bridge verified records. | Provider capability and a tested replacement meet or exceed coverage and recovery needs. |
| 07 Donations and forms | Verify existing destinations read-only. Defer new integration. | Separate authorization and a safe testing environment. |
| 08 Data and assets | Preserve existing records, taxonomies, genuine assets and URLs. No mass rewrite. | A documented mismatch cannot be resolved without a reviewed migration and rollback. |

**First step after approval.** Reproduce one December discrepancy on a disposable copy, capture the existing Petaluma + Water journey, and agree on the expected records before changing any template. The next review should demonstrate the same decision from the weekly email through the staff preview to the visitor's action and back again.
