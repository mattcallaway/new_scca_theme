# 07 | Organizing hub: priorities, participation and coalition infrastructure

**Mobile-first requirement.** Design every public page, external form journey and WordPress staff workflow for phones first. Preserve full functionality on larger screens. See [mobile acceptance tests](10-mobile-first.md).

The [WordPress Command Center](09-wordpress-command-center.md) brings homepage editing, weekly selection and import review together. Staff corrections survive repeat imports. Shared edits show their impact before publication, and internal notes stay private.

**December 27 snapshot update.** See [backup audit and weekly meetings plan](08-backup-audit-and-meeting-renewal.md) for observed builder dependencies, calendar coverage, date handling and migration checks. This offline review advances P1. Live source health, actual form behavior and media parity still need verification.

**December 27, 2026 | User-directed product correction; detailed requirements proposed for review.** This is planning only. Read with the information architecture, DESIGN.md and technical plan. Where earlier planning suggests a publication-first homepage, this document supersedes that emphasis. No real campaigns, coalition affiliations, forms or meeting items are established or approved by these examples.

## 1. The product is an organizing hub, not a newspaper

SCCA is a member-supported environmental advocacy and grassroots organizing organization. The site should help the public learn, take concrete action, participate in local government and connect with coalition partners. Education and action are coequal. Editorial typography, readable headlines, factual sources and a trustworthy archive are useful techniques, but a news stream is not the organizing principle.

A resident should be able to arrive from a newsletter, search engine, partner link or homepage, learn why a local issue matters, see what is happening next, and take an appropriate action without hunting through dated posts. A regular member should find this week's priorities immediately. A coalition partner should find SCCA's public collaborations and relevant action paths. A supporter should never have to search through the site to find how to join, renew or donate.

User-directed requirements:
- Information and action are prominent; durable issue education and timely action connect.
- Modular editorial promotion makes new issues, campaigns, events and partner initiatives prominent as priorities change.
- Current week's selected meetings and the specific issues from the Meetings to Watch email are easy to find and link.
- Current issue campaigns offer actionable paths, including approved EveryAction email advocacy and meeting/event signups where available.
- Coalition partners and their relevant initiatives are discoverable and highlightable.
- Membership and donation are persistently visible, with accessible participation for people who cannot donate.
- Original, recognizable design; neither a newspaper clone nor a generic AI-generated nonprofit landing page.

## 2. Homepage: a working front door

Proposed desktop hierarchy (not a wireframe or exact visual composition):

| Region | Job | Content source |
|---|---|---|
| Header | Orientation, direct access, support | Brand, Issues, Take Action, Meetings, Events, Coalitions, Elections/About routes, Search, persistent Donate; clear Join/Renew path |
| Priority feature | What matters most right now and what can I do? | One curated issue, action campaign, timely decision, event or coalition initiative, with context, current status and appropriate CTA |
| Meetings to Watch This Week | When and where can I participate? | Current published Pacific-time weekly edition; selected meetings and exact agenda items, links to issue/brief, agenda and participation |
| Take action | What can I do today or at the next meeting? | Active, reviewed email/comment, RSVP, volunteering or other opportunities, with specific labels and deadlines |
| Current issues | Understand beyond a single alert | Durable issue records, accessible topic/jurisdiction index, status and next milestone |
| Events and coalition work | Get connected and organize with others | Upcoming SCCA, joint or explicitly partner-led events and initiatives; discoverable coalition directory |
| Support SCCA | Sustain the work | Approved join, renew and donate choices and optional real, verified impact story |
| Updates and resources | Learn more; preserve public record | Unique contextual public updates, elections, educational resources and archives |

On mobile, make the header donation route directly visible or one deliberate tap away without hunting; preserve a meaningful first viewport with current priority and an early route to weekly meetings and action. Test whether a compact text-only priority/meetings layout works better than a large image. Maintain logical keyboard and screen-reader order. Do not rely on autoplay, carousels or hovering. A single-column list can contain more useful information than an impressive desktop hero.

Navigation options are hypotheses: test whether Elections belongs in the primary row or prominent secondary navigation year-round, and how About and News/Updates fit without crowding out organizing tasks. Preserve direct access to legacy destinations. A persistent Donate button and clear membership/renewal path serve a different job than a time-sensitive action CTA.

### Modular placement rules

A collection of reusable editorial modules is not a grid of interchangeable cards. Modules have different shapes and purposes in the design system. The theme renders them consistently; staff change content selection and ordering without CSS, custom HTML or template edits. The homepage contains a few deliberate slots:

- **Lead priority:** one deliberate choice; eligible issue, action, event, meeting/decision or coalition initiative. Optional feature image, not required. Context plus specific next step.
- **Secondary priorities:** optional compact text links or brief listings; select and reorder approved records. Do not duplicate the lead.
- **Weekly meetings:** reserved prominent position, driven by current published edition rather than a news query.
- **Active actions:** ranked reviewed opportunities; manual priority within eligible state, plus deadline-sensitive default.
- **Upcoming events and coalition work:** independent modules with selectable prominence and links to full indexes.
- **Persistent routes:** donation/membership, primary navigation and search do not disappear because the featured record changes.

A proposed placement record consists of slot key, referenced canonical record ID/type, optional approved display excerpt, sequence/priority, display start/expiry (Pacific policy, timezone-aware storage), editorial review status and last modified by an authorized role. Default to canonical content, not duplicated strings. Preview draft placement, mobile/desktop and empty/expired behavior before publish. A pinned item still respects real-world cancellation, expiry, stale/unknown state and publication permission. Display end never extends an action deadline. On expiry use another eligible item or collapse the optional region; never manufacture an urgent CTA. Keep a simple revision/rollback history. A feature can be scheduled before it goes live, but publication still requires authorization.

Example: an upcoming event can occupy lead for several days, then revert to its event listing when promotion ends. The same event URL, dates, host and RSVP information stay canonical. A single issue can be promoted when a council hearing approaches, then become monitoring or outcome information after the hearing; the issue remains available, with the action closed. An approved partner initiative can temporarily occupy the same lead slot; it retains clear partner attribution.

## 3. Connect issues, campaigns, meetings and action

The conceptual model is relational, not an instruction to create a custom post type for each noun.

| Record | Public role and core fields | Relationships |
|---|---|---|
| Issue | Durable title, stakes, context, geography/topics, verified status/review, public evidence and documented SCCA position where approved | Many related actions, meetings, updates, initiatives and partners |
| Campaign/initiative | Organized effort with concrete public purpose, lead organization(s), issue context, reviewed status, timeframe and action options; may be a structured issue section initially | One or more issues; actions; partner/coalition relationships; event(s)/decisions |
| Meeting and agenda item | Official body, date/time, official agenda/item number/title, source/revision, selected public summary, why it matters, participation info/status | One meeting to many selected items; each item may link to one or more issues and actions |
| Weekly edition | Published reviewed date range, introductory context if needed, curated ordered agenda items, current/archive status | References agenda item records, does not copy changing time/status or duplicate issues |
| Action | Specific public participation opportunity, purpose, responsible body or host, authorized CTA, instructions, deadline/ongoing confirmation, status/review, destination | Related issue, initiative, agenda item, event and/or partner; optional approved form binding |
| Event | Date/time, place/online, host(s) and role, accessibility info where known, registration status, source/review | Issue, initiative, action or partner |
| Partner | Approved public name, website/contact route, public description, verified relationship, logo rights if used, review date | Initiatives, events, issues; relationship roles and dates |
| Form binding | Approved public integration reference, type/purpose, hosted URL, embed method if supported, owning service/org, active review and safe fallback | Reusable by actions with identical purpose; not a member/response record |
| Placement | Slot, approved record reference, order, schedule/expiry, revision | References public eligible content; does not create a separate version of facts |
| Update/outcome | Dated public coverage, evidence, attribution, actual result or latest status | Issue, meeting item, initiative/event, partners as appropriate |

Keep distinct editorial publication status, public real-world/campaign status, action availability, feature eligibility, evidence state and relationship role. Do not derive SCCA endorsement from association or a published article. An action ending does not imply the campaign or issue is resolved. An issue may have multiple campaigns/opportunities; each ends independently. Existing posts can remain posts linked to an issue. Pilot with real public examples before choosing the minimum viable schema.

### Issue/campaign page structure

1. Plain-language description and stakes; where this is happening and latest verified status.
2. Current actions with deadline and clear destination (if no open action, give honest monitoring or educational path; no dead/expired button).
3. What is being proposed, who decides, next milestone and official source. Separate SCCA's documented position and rationale from a factual account.
4. Relevant upcoming meetings, each linking to specific agenda item and official materials.
5. Coalition involvement with explicitly labeled roles; past and related work.
6. Background, educational resources, dated updates and outcomes; subscribe/volunteer/support when useful.

Do not require a visitor to read a long history before reaching the active action, or strip away the action's context. Closed campaigns remain understandable and link to successor opportunities only when verified.

## 4. Meetings to Watch: web edition and email workflow

This week's curated brief is distinct from the comprehensive city/county calendar. It lists selected agenda items, not a claim that every government meeting has been reviewed. Use official sources and calendar details; don't assume source feed is current or correct. Every selected item should have meaningful information and a stable link/anchor that can be shared directly from the weekly email.

Proposed public structure:
- Edition's actual Pacific-local week/date range and publication/last reviewed date.
- Group by day and decision-making body. Confirm time and location or mark unknown; link official agenda and official public participation instructions.
- For each selected item: exact official item number/title, concise **Issue Summary** (what is proposed, and what the body can decide), **Why it matters** (actual local consequences and SCCA's sourced analysis), direct agenda/staff-report link, deadline if verified, associated canonical issue(s) when one exists.
- An authorized action can be attached to one selected item, a whole meeting, or a broader initiative. Offer relevant email/comment/attendance instructions and the decision-maker, not a generic CTA. Do not assume all meetings accept remote/public comment in the same way.
- Show changed/canceled/rescheduled status and updated source; preserve historical edition and dated context. Prior meetings remain visible in the edition when useful, labeled past/closed without open RSVP or comment action. A missing agenda or unverified item is not actionable merely because it is listed.
- Link the full public calendar separately; highlight specific issue items rather than embedding an enormous calendar above everything else.
- If the current edition has not been published, say so, link full calendar and label most recent published edition with actual dates. Never show last week's edition as current. Do not invent a meeting or agenda item to fill the space.

Ideal weekly staff workflow:
1. Identify upcoming meetings/items from authoritative agendas using the existing Meetings to Watch editorial process.
2. Create/update meeting and selected item records; relate existing issue and initiative records or link source directly when no durable issue exists. Draft summary and rationale, then review facts, SCCA attribution, participation details and timing.
3. Preview the web edition and verify all item links, forms and statuses before authorized publication. Generate/reuse approved public text and stable links for the email draft; no automatic mailing or publication. Existing email workflow can remain; no need to move private or personalized content to the public website.
4. Make authorized corrections when agendas change; maintain review and edition history, and show updated status to arrivals from old emails.
5. Past editions are an archive. Retain canonical issue and item identities, track outcomes separately.

In later planning, assess an import/draft-assist from the existing editorial email format or agenda research workflow. Only approved public text/data should cross the boundary. Personal merge tokens, internal Board Watcher records, subscriber data, unpublished selection notes, strategy and private emails stay out of public WordPress/Git. No auto-publishing LLM interpretation or silent source replacement.

## 5. EveryAction: approved action destinations as reusable content

Bonterra's documented Online Actions form types may include advocacy, contribution, event signup, petition, signup and volunteer; actual availability is account/package-dependent. Published forms have link/embed options, and email advocacy is a documented form type. Smart Contribution offers documented sharing options; do not assume every form supports the same inline/modal placement. Relevant official sources:
- [Create an Online Actions form](https://community.bonterratech.com/online-actions-20/how-do-i-create-an-online-actions-form-274?fid=20&tid=274)
- [Online Actions forms dashboard](https://community.bonterratech.com/online-actions-20/how-do-i-use-the-online-action-forms-dashboard-827)
- [Email advocacy forms](https://community.bonterratech.com/advocacy-18/how-do-i-create-email-advocacy-forms-834)
- [Smart Contribution form](https://community.bonterratech.com/smart-contribution-form-327/how-do-i-create-a-smart-contribution-form-809?fid=65&tid=809)

**UNKNOWN:** SCCA's exact account entitlements, form configuration, public domains, current embeds, allowed sharing options, reporting/consent setup and payment ownership have not been inspected or tested. Preserve working routes until authorized verification; no real form creation, submission, email sending or donation test at planning stage.

Proposed editing flow: choose or create an approved form in EveryAction using authorized access; copy verified public share URL, choose approved link/embed method, select purpose and owning organization, set meaningful CTA and review/expiry; attach the reusable binding to the relevant Action, Event or membership flow. Preview; verify the form matches the advertised purpose and intended recipient. The same action can appear on its issue, campaign, agenda item and homepage without different form IDs or conflicting deadline text. Any separate purposes require separate appropriately approved bindings.

Design a first-class action treatment rather than a generic “Learn more” button. Show who/what the action addresses, what will happen, and privacy/consent context where appropriate before the visitor submits. Prefer approved hosted links as reliable baseline, with accessible inline embed only where the particular provider configuration permits and works on mobile. Always provide a hosted fallback if an embed fails/ is blocked. Avoid auto-opening modals or causing the third-party form to load on every page without need. Use allowlisted, validated public destinations and approved integration templates; do not permit arbitrary JavaScript/HTML pasted by an ordinary editor. Where link acceptance is supported, verify allowed domains after account discovery; do not assume all EveryAction URLs share one domain.

EveryAction remains the form/CRM owner, with actual payment custody and recipient confirmed separately. WordPress should not recreate the supporter database, collect payment details or expose personal form submissions. Credentials and admin form details stay private. Distinguish SCCA, CAFE and any other entity with separately verified public form recipient, consent and attribution. Never conflate an advocacy signup, event RSVP, donation and membership consent. Check confirmation/error experience, mobile/keyboard functionality, redirects, duplicate submission, expiration and external service failure using approved staging/test workflows; no sending public officials real test advocacy or making real transactions. Measure aggregate task completion only when authorized and privacy-conscious; clicks are not proof of submission or attendance.

## 6. Coalition navigation and shared organizing

Give Coalitions/Partners a direct discoverable home and link relevant public collaborations from issues, events, campaign pages and selected featured modules. A useful directory is a small curated directory of verified public relationships, not a random logo wall. Show each organization's approved public description, link to their site, relevant joint or partner-led initiatives and events, and ways to collaborate through official public contacts. Do not list private participants, contacts or political deliberations. Logo permissions and listing consent/accuracy should be checked.

Relationships carry role, scope, applicable dates and review/source, e.g. SCCA-led with cohost, jointly organized, partner-led with documented SCCA support, independently related public education resource. A partner association never implies blanket endorsement of all its positions or automatic approval of its own advocacy. For an external CTA identify the responsible organization and destination. Partner-led items can be prominent after editorial review without implying SCCA owns the action. If a partner's issue is also a durable SCCA issue, link instead of duplicating background. A future reviewed partner submission workflow could simplify coordination; do not enable automatic external publishing or unmoderated listings.

## 7. Membership is part of the organizing model

Persistent header Donate and a clear Join/Renew path, also present in mobile navigation, footer and relevant support pages. An appropriate occasional membership module can be featured without displacing access to information or weekly decisions. Explain that supporters sustain the grassroots organizing and education work using approved organizational language and verified evidence. Let people distinguish joining, renewing and making a contribution, subject to actual program rules and options. Confirm correct recipient, recurring options, giving details and legal language before publishing; no invented amounts, benefits or tax claims.

Maintain useful non-financial actions, education and coalition opportunities without a donation gate or obstructive donation popup. A supporter who follows a trusted historical donation link should continue to reach the correct approved workflow.

## 8. MVP boundaries and acceptance scenarios

MVP planning: editable feature/placement controls, one primary issue/campaign flow and action record, weekly edition with linked agenda items, active action list, upcoming events, partner directory/relations and visible donation/membership routes; approved hosted EveryAction links with reusable bindings and only tested embeds; native archive/search and URL preservation. Use existing WordPress capabilities/integrations where they meet these needs; implementation choice remains open. Later: improved editorial drafting/import, richer relationship exploration, calendar/CRM integration enhancements, partner submission and multilingual workflow after review. No automated email campaign sending, private CRM sync or invented new public information in MVP.

| Test scenario | Acceptance condition |
|---|---|
| Promote an upcoming event, then a coalition campaign | One editor can preview/reorder/schedule eligible records, without code or copying source content. After expiry the correct next feature or fallback appears; persistent meetings and donation remain reachable |
| Open an item from the weekly email | Stable link leads directly to selected item with exact title/date, why it matters, official agenda and relevant next action; canonical issue and full calendar reachable |
| An agenda is revised or meeting canceled | Source update reflected consistently once published; open actions close if affected, no misleading old feature; archive context remains |
| Current edition is missing | No old edition mislabeled current; honest fallback and full calendar link |
| Email advocacy or event signup | Verified active binding from appropriate issue/item/event, meaningful CTA, hosted fallback, correct organization/purpose, usable mobile and keyboard flow; no personal data in WP |
| Closed action paired with ongoing issue | Action correctly closed on every surface; issue and other active opportunities remain visible |
| Partner-led public activity | Discoverable through coalition directory and relevant feature/issue; role/attribution clear, external CTA destination explicit, permission verified |
| Find membership or donate | Immediately find donation route and clear join/renew option on desktop/mobile; appropriate approved destination; no donation gate blocking other tasks |
| Weekly staff editing | One canonical update propagates to relevant modules; no need to re-edit multiple pages or insert raw code; preview, review and rollback available |
| Accessible real content | Long agenda titles, text-only lead, missing photo, unclear event time, expired form, zero upcoming items, narrow mobile and keyboard navigation all function honestly |

Measure baseline and later task-test time/success for a new visitor finding and explaining an issue, a returning member locating this week's item and official agenda, someone reaching an appropriate active action, finding a partner/initiative, and finding member support. Measure authorized aggregate form completion separately from link clicks and staff time to publish/change weekly priorities. Do not promise conversion improvements without evidence.

## 9. Next planning decisions

- Inventory actual editor workflow, current calendar/plugin, EveryAction form destinations and approved existing support routes (read-only, privately). Establish which shareable public fields are already present and who maintains them.
- Model five to six public examples, including a real recent weekly email's approved public items, an active and a closed action, a joint/partner-led initiative and event. Do not make up current status; use authorized public examples or explicitly synthetic fixtures.
- Validate agreed top navigation and two genuinely different homepage compositions, both with prominent weekly items/actions and persistent support. Use existing SCCA assets and the anti-generic design review gate.
- Choose editorial controls and source-of-truth per field, minimal WordPress record model, reuse of existing calendar/events/forms, publishing and review workflow; preserve routes.
- Review what the team can realistically maintain weekly, which public relationships and membership language can be published, and whether approved staged form testing is available. No prototype or site changes until planning signoff.
