# 39 | Phase 2.5 — Organizing and civic participation

**Phase 2.5 feature work is on hold.** [Stabilization handoff and seven required gates](47-phase-2-5-handoff.md) · [Complete 28-finding record](../HANDOFF.md#full-audit-record-for-the-next-maintainer) · [Integration contracts](48-integration-contracts.md). Resolve the audit before starting the original pilot. All new capabilities in 39–41 remain future work.

**December 28, 2026 · [Phase 2.5 priority and timing plan](41-phase-2-5-priority-deadlines-and-discovery.md).** Companion to ``4–8. Use [agenda identity and outcomes](40-phase-2-5-agenda-minutes-notes-and-decisions.md) with the proposed writer triage fields, staff review queue and public method cutoffs. Extend the two-cycle pilot with the 21 checks in document 41. No runtime changes.

**December 28, 2026 · Implementation plan for review · No production or staging changes**

[Current paired alpha](37-connected-public-experience.md) · [Ideas behind this plan](38-organizing-and-elections-ideas.md) · [Technical map](11-technical-map.md) · [Phase 1 rules](35-phase-1-connect-what-we-built.md) · [Phase 2 design](36-phase-2-redesign-the-public-experience.md)

**December 28 follow-up.** See [From agendas and meeting notes to verified decisions](40-phase-2-5-agenda-minutes-notes-and-decisions.md) for the proposed identity register, matching index, minutes and notes workflow, data dictionary, decision verification and acceptance cases. Use it to refine sections 4.2 and 6 before implementing the outcome pilot. The current weekly importer remains unchanged.

## 1. What success looks like

A resident follows a weekly email to one hearing. From that page they can tell who decides, submit comment through the right channel, see the result next week and join a group working on the issue. A resident arriving between hearings can still find an official, a recent decision and a useful way to help. The weekly editor records each fact once. A correction follows that fact across the site.

**Recommended first release.** Run one city and one county body through two weekly cycles. Start with one shared issue, three consenting partners, one past decision with evidence and one real volunteer opportunity. Pick bodies with different submission rules and at least one recommendation that goes elsewhere for a final vote. These are pilot targets, not claims about current coverage. Staff select the actual examples. Use fictional fixtures for development.

| Delivery boundary | Deliverable | Proof before expansion |
| --- | --- | --- |
| Essential 2.5 | Decision authority, verified public contacts, outcomes, partner discovery, opportunity links, official representative lookup handoffs and staff follow-up | Complete both resident journeys on a phone and prove that stale instructions disappear |
| Pilot extension | Office and term pages, links to dated election material, Board Watcher interest, repeatable weekly recap | Editorial ownership, source checks and manageable weekly workload |
| Separate decisions after evidence | Address-to-district service, multi-layer GIS, automatic subscriptions, partner accounts, individual voting records at scale, ratings and automated interpretation | Coverage, privacy, consent, maintenance and editorial review agreed separately |

Phase 3 remains undecided. A successful pilot can justify more coverage within 2.5, a narrower maintenance release, or a separate proposal.

## 2. Protect the working site

Use the paired **0.4.0-alpha.1** packages and the source at [the last implementation commit](https://github.com/mattcallaway/new_scca_theme/commit/c32022892ae806dc0ec14bfdc974db1d99bad540). Document 38 added ideas only. Confirm the installed versions separately.

- Keep Meetings to Watch, the lead and finder, four chronological marked meetings, issue and place intersections, optional lower-section order, visible Donate, distinct renewal link, search and existing six navigation groups. Keep full calendar and SCCA archive distinct.
- Keep the current Command Center opening on Meetings, all existing tabs, draft-first Weekly JSON, permissions, review and confirmation screens, demo isolation and rollback controls. Staff may continue manual entry without an import or provider.
- Preserve existing URLs, agenda anchors, issue tags, public approvals and original article dates. No automatic conversion of historical records, appointment of an officeholder, public release of notes or change to a real endorsement.
- Start with links to reviewed external services. No purchase, live send, payment, subscriber capture, voter file, CRM import, page-builder conversion, automatic agenda fetching or new public API is required.
- Keep English copy short and translatable. Allow longer labels, translated dates and text expansion later. No Spanish implementation or generated imagery. Use the existing wordmark and typographic hierarchy. A directory works without logos.

## 3. How people move through the site

| Entry | First useful answer | Next step | Recovery |
| --- | --- | --- | --- |
| Weekly email with old item anchor | Current status and original motion at the existing anchor | Official comment or verified outcome, then follow the next hearing | When withdrawn, retain a neutral correction on the public parent if approved. Never reveal a suppressed item title. |
| Homepage with Petaluma + Water | Matching meeting, decision maker and deadline | Read item, submit via verified channel, find a group | Explicit links to all Petaluma or countywide Water. No Santa Rosa fallback. |
| Resident outside municipal limits | County route and official district lookup | Find county office and applicable agencies | Postal city alone cannot assign a council. Offer manual browsing. |
| Visitor with one evening | Specific task and named host | Read logistics and open confirmed signup | Closed event leaves partner profile and active alternatives in scope |
| Election visitor | What the office decides, who currently serves and when the information was checked | Dated election guide and documented decisions | Historical endorsement stays in its cycle even if the office changes hands |
| Partner reporting a change | Clearly labeled correction route | Staff verify the change and preview impacted pages | Leave unverified changes private and suppress a known bad destination |

### Homepage placement decision

Compare two treatments on the same fixture. **A, recommended**, uses a small text link group immediately after the existing finder form and result, one decision-maker link in each relevant meeting row and a short “What happened” list directly below the schedule. **B** keeps the finder untouched, puts links below the schedule and leaves outcomes inside the issue and place hubs. B reduces height on phones but makes local tools harder to discover. Test both before fixing placement.

For A, use “Find my representatives”, “Find a group” and “Elections” only when their destinations are ready. At narrow widths let the links wrap. If they push the first meeting too far down, use a native “Local resources” disclosure after the result. Keep the existing jump to meetings ahead of optional material. Preserve the primary action and avoid adding a competing row of buttons.

| Surface | Proposed rule | Empty or conflicting data |
| --- | --- | --- |
| Meeting row | Body, decision stage, date and item remain first. Add one contextual “Who decides?” link. Keep full instructions on detail. | No profile means no extra link. Keep the reviewed agenda. |
| Item detail | Status first, then current action, source, authority and separate background. Reuse the existing item anchor. | Unknown cutoff means “Check the official notice”. Never infer midnight or promise late comment. |
| What happened | Up to two distinct verified decisions from the last 30 Pacific days. Sort by decision date then stable ID. Use decision date rather than edit time. | Hide when empty. When an item is already featured, show one compact pointer instead of duplicate copy. Preserve valid older results on hubs. |
| Working together | Reuse the existing partner section and its configured position. Show a credited project and at most one open task per partner. | Respect a hidden section. A directory link can remain visible. Never refill a filtered view with unrelated partners. |
| Issue and place hubs | Show the outcome alongside its original item with one link to subsequent action. For the pilot keep the existing ten-entry pagination and add a separate small recent-results block. | Do not change the count of original updates or let a repeated result shift page boundaries. |
| Office, partner and election pages | Use the site header, reading width, support routes and scoped return link. Distinguish browsing all areas from staying in the selection. | Give unverified offices a safe directory route. An election with no approved guide can still link to official information. |

All numeric limits here are proposed defaults. On a quiet week keep an ordinary campaign or volunteer opportunity in the existing editorial slots. A lack of meetings never generates a fictitious call to action.

## 4. The editorial model

### 4.1 Who decides, and how to participate

An office represents a constituency. A body takes a decision. A clerk can receive formal comment. A commission can recommend a proposal that a different body finally adopts. Do not collapse these roles into one target.

1. Link the meeting to its existing governing body. Give each public profile its own reviewed display label, role, remit, official page and contact methods. Retain a single public alias for each body even when imported names vary.
2. At item level capture whether it is information only, recommendation, hearing, adoption, appeal or implementation. Pair the role with short approved language. “Makes a recommendation to…” is materially different from “Has final authority”.
3. Offer separate purposes for contact. The office phone or email supports constituent contact. The agency's verified comment instructions control the public record. A link to an SCCA advocacy form must say who receives it. Never claim delivery on a click.
4. Resolve each purpose independently. A reviewed item-specific instruction takes precedence over the current meeting notice, then a verified standing body rule explicitly applicable to that meeting. A cancellation, superseding instruction, conflict or closed window blocks older instructions. Keep the official reference when safe.
5. Show the agenda number, source, checked date, method, applicable time zone, accommodations and whether the agency says submissions are public. Warn before an external handoff. Keep mail links optional beside copyable contact information.
6. Missing or stale instructions should generate a staff check. An agency homepage can be a research link without being presented as a submission route.

### 4.2 Outcomes and continuity

A meeting date passing creates work for the editor. It does not establish a vote. Build the public account around a decision, its source and its consequences.

| State | Evidence required | Resident sees | Staff action |
| --- | --- | --- | --- |
| Follow-up due | Past approved item without verified disposition | Original proposal labeled historical, outcome pending where appropriate | Check minutes, recording or official action summary |
| Draft or conflicting | Incomplete or disputed evidence | No unverified disposition | Resolve source conflict and record internal notes |
| Continued | Confirmed continuation, with new date only when verified | Continuation and safe next link if approved | Associate the next item and recheck instructions |
| Approved, amended, rejected, withdrawn or no action | Exact motion or documented disposition, decision date, URL and locator | Factual account, source and separately labeled SCCA analysis | Identify next decision, implementation or follow-up |
| Corrected or withdrawn from publication | Dated editorial correction with evidence | Corrected result and approved correction note, or a neutral status | Preserve private revision history and invalidate every affected surface |

Keep one effective result per motion and allow several motions per agenda item. Use a stable motion identifier and mark later corrections as replacements. Keep recommendation, adoption and implementation as separate decisions. Avoid cycles in next-item references. Never attach a successor's vote to the current officeholder. Log votes only with evidence distinguishing yes, no, abstention, absence and recusal. Leave individual vote aggregation out of the first pilot.

At weekly close, generate a **copy-ready recap** from reviewed fields with date, decision, one-sentence result, source and next link. Preview it as plain text and safe HTML. A staff member checks it before using it in the email. No automatic send. Old emails should continue to reach a corrected web record.

### 4.3 Coalition discovery and volunteer roles

Start from an accessible text list. Keep A–Z browsing and add search by name or alias, issue, service area and type of help. Add time and remote/in-person filters only when enough records have the fields. Use the existing selection for place and topic. A separate “Also show countywide groups” choice can widen service area with a visible label. City of Sonoma, Sonoma County and coverage across the county are three different concepts.

- A result answers what the group does, where it works, what it needs now and how to reach a real organizer. A profile adds approved joint projects, current events, membership or volunteer destinations and a correction link.
- Model three permissions independently. A public listing does not imply consent to credit a particular campaign. A project credit never implies an endorsement. Identify SCCA-led, joint and partner-led activities.
- In the pilot, attach volunteer instructions to an existing action or event. Record the host, task, duration band, delivery mode, deadline, owner and approved destination. Show an opportunity only while its parent and signup are eligible. Deduplicate by record ID.
- For Board Watchers, offer a clearly bounded role such as covering one meeting each month. Only publish staff-confirmed openings and public training information. Names, attendance, schedules and coverage reports stay private.
- Let partners suggest corrections through an existing reviewed contact channel. Later, if volume warrants it, create a private submission queue with validation, moderation, spam handling, retention limits and a change preview. A submission can never edit a live profile directly.

### 4.4 Representative finder and electoral continuity

**Path A for the pilot** provides manual office browsing and labeled official handoffs from the shared finder. Show supported jurisdictions and gaps. Consult [Santa Rosa](https://www.srcity.org/2864/Find-My-Council-District), [Sonoma County GIS](https://gis-sonomacounty.hub.arcgis.com/datasets/7251ad8619ed461b8c118dfcf103d1ef_0/about), [California Legislature](https://findyourrep.legislature.ca.gov/) and [U.S. House](https://ziplook.house.gov/) as starting points. Verify each link and purpose on staging. A GIS layer is a data source, not necessarily a resident-friendly lookup.

**Path B for a later pilot** adds verified office profiles with stable seat ID, jurisdiction, elected or appointed status, at-large or district designation, authority, official contact and effective service dates. Store each person's term separately. Show vacancy, acting appointment and incoming officeholder explicitly. Link current election guidance, historical board-approved recommendations and certified results as distinct dated records. Campaign and government contacts must never share a submission button.

**Path C needs a separate decision** on address lookup. Inventory city, county, state, congressional, statewide and special district coverage with dates, licensing, update owner and comparison source. Test boundary points and unincorporated addresses before exposing each layer. ZIP can narrow candidates. Never infer a unique district from it. Use a verified geocoder and date-appropriate boundaries only after privacy review. No raw address in URLs, analytics, WordPress, CRM or logs. Inspect upstream retention, request logging and error reports. When safe handling is uncertain, retain official handoffs. No login, browser location prompt or voter match required.

## 5. Command Center additions

**Do not rebuild the dashboard.** Retain the navigation, existing desk styling and default Meetings view in [desk.php](../plugins/scca-site-core/desk.php). First test inline additions. Compare a single optional “Follow-up” tab only if two weeks of use show the inline queue interrupts the meeting workflow.

| Existing location | Addition | Limit and recovery |
| --- | --- | --- |
| Meetings | One collapsed “Follow-up needed (n)” row below the current controls. List overdue instructions, missing outcomes and broken public routes first. | Show five tasks, then a filtered full list. Keep existing demo and meeting actions in place. No automatic focus or blocking dialog. |
| Meeting or item row | Contextual links to check a contact, record a result or link the next hearing | Open the ordinary WordPress edit screen with a validated return path. Return to the same selection and item. |
| Public preview | Reuse the place and issue form. Add sections for official routes, outcomes, credited partners and exclusion reasons. | Show actual visitor text separately from editor diagnostics. Include a signed-out review link. No draft override on public URLs. |
| Homepage | Preserve current feature controls and lower order. Add one collapsed section for pilot visibility and links to approved destinations. | Enabling a region does not approve records. Saving unrelated settings must preserve unknown or hidden values. |
| Add & edit content | Add direct links for existing Governing bodies and Outcomes beside the existing content types. Surface filtered partner and action lists. | Reuse editors and standard permission checks. No duplicate directory administration. |
| Staging setup | Keep administrator-only test switches, coverage report and reset instructions here | A test flag cannot publish a record or enable a live external transaction. |

### Weekly operating procedure

1. **Before import**, the weekly editor checks unresolved decisions from the previous edition. A staff correction must win over an imported suggestion. Keep draft talking points, notes and proposed relationships private.
2. **After import**, resolve the governing body, review issue tags and check which body actually decides. A missing contact does not prevent a useful meeting from being published. It prevents an unverified participation prompt.
3. **Before promotion**, show the exact current and proposed public text, affected pages, destination host, deadline, selected scope and any superseded link. Approve each substantive change deliberately. Allow safe filtering of the queue. Never bulk-approve votes, endorsements or imported contact details.
4. **On meeting day**, a correction or cancellation must invalidate the associated participation route on home, detail, hub and directory. Staff preview shows why it closed. Independent long-running issues remain available.
5. **After the meeting**, check the first available official record. If minutes are pending, enter a next-review date and leave the public result unconfirmed. A second editor can resolve contested language. Queue state should survive refresh and staff turnover.
6. **At weekly close**, preview the recap, review stale organization links and compare upcoming priorities against the next email.

Each task needs a source record, reason, due date, suggested owner and safe edit link. Derive tasks from current records. Deduplicate by record and reason. A snooze requires a review date and never extends a closed action. A stale editor sees a conflict and a reload link. No overnight job is required for accurate public eligibility. Scheduled reminders can come later.

## 6. Implementation contract for Site Core and SCCA Action

### 6.1 Storage and permission boundaries

Use native WordPress data and additive metadata first. Proposed field names below describe future work. Existing schema and public flags remain authoritative for the current build. Avoid a new table until a measured query or relationship problem warrants it.

| Existing resource | Existing behavior to retain | Proposed additive data and validation |
| --- | --- | --- |
| Internal `scca_body` | Areas, source and participation URL. Internal title and notes are private. | Public label, remit, approved official homepage, contact purposes, audience, verification time, review date and reviewer. Only an approved projection may be read publicly. |
| `scca_meeting` and internal `scca_item` | Meeting holds date, status, watch and body. Item holds meeting, issue summary, source, stage, related records and explicit approval. | Optional reviewed authority statement and method override. Validate purpose, source, applicability, cutoff and zone. No inheritance of draft points. |
| Internal `scca_outcome` | Structured keys `item`, `source`, `result`, `next` | Add decision date, motion key, controlled disposition, locator, optional separate interpretation, effective revision and public approval. Validate original item, source, dates, predecessor and next item. |
| `scca_partner` | Published profile and independently approved work relationships | Service areas, directory topics, aliases, public contact, verification date, staff owner and listing consent. Keep editorial tags distinct from another organization's positions. |
| `scca_action`, `scca_event` | Current open, pause, date, dependency and destination rules | Optional opportunity description, host, time band, access information and mode. Review both host and destination. Preserve existing date semantics when no precise cutoff exists. |
| Office and elections | Existing published pages and dated guides | Pilot uses curated links. Add structured seats, terms and cycles only if the second pilot proves their value. Never make an internal body post public to create an office URL. |

Do not overload `_scca_public_item` or `_scca_public_partners` as outcome or directory approval. Suggested new keys include `_scca_civic_review`, `_scca_civic_checked_at`, `_scca_civic_review_due` and a server-computed digest of approved public fields and relationship IDs. An edited destination must lose its old approval. For a corrected record keep the last safe approved revision until replacement, except when unsafe, explicitly withdrawn or invalidated by its parent. In those cases hide it immediately.

Read [organizing.php](../plugins/scca-site-core/organizing.php) and [organizing-admin.php](../plugins/scca-site-core/organizing-admin.php) together. The structured save path removes omitted keys. A partial review form must never post an incomplete relationship array. Use a separate namespaced handler or a complete validated merge with a version check. Preserve unrelated values on Quick Edit, autosaves, imports and older forms. Prefer the existing editor permission plus per-record edit and publish capability checks. Validate nonces, exact IDs, types, field lengths, destination scheme and approved host, date ranges and conflicts on the server. Escape output by context. Record approval, withdrawal and correction events privately.

### 6.2 Read path and integration points

| File and current function | Proposed change | Guard against |
| --- | --- | --- |
| [activity.php](../plugins/scca-site-core/activity.php) · `scca_activity_data()`, `scca_activity_selection()` | Reuse authorized item IDs, dates, inherited places and assigned tags. Preserve the master selection. | Counting a result as a new meeting or inferring place from text |
| [selection.php](../plugins/scca-site-core/selection.php) · `scca_scope()`, `scca_meeting_page()`, `scca_preview_scope()` | Add a companion read function returning plain public fields, keyed by meeting and item. Reuse for both preview and theme. | Upcoming groups exclude past items. Deriving outcomes from those groups would lose history. |
| [display.php](../plugins/scca-site-core/display.php) and [core](../plugins/scca-site-core/scca-site-core.php) · `scca_destination()`, `scca_open()` | Centralize any extra timed and purpose-specific conditions before emitting links. | Reopening a cancelled action through a directory, an older URL or an expired fallback |
| [desk-actions.php](../plugins/scca-site-core/desk-actions.php) · `scca_desk_plan()`, `scca_desk_apply()` | Follow the preview, signature and revalidation pattern in a separate review handler. | Treating approval as a simple meeting bulk operation or overwriting another editor |
| [public.php](../theme/scca-action/public.php) · `sca_public_home()`, `sca_decision_list()` | Add guarded calls for resources, authority link and results. Reuse the existing partner band. | Duplicating the lead or moving configured sections |
| [theme activity.php](../theme/scca-action/activity.php) · `sca_hub_full()`, `sca_hub_row()` | Add a status and anchored source link for the original item. Retain GET selection, pagination and reset. | Producing an empty page after a filter change or linking to a hidden successor |

**Read contract.** Suggested `scca_civic_view($scope)` returns `resources`, `authority_by_meeting`, `routes_by_item`, `results_by_item`, `recent_results` and `opportunities_by_partner`. Each public entry contains only the approved label, status, public date, short text and validated links needed by that surface. An invalid scope returns empty collections. Staff-only diagnostics are calculated separately behind the existing capability gate. No raw posts, emails of individual volunteers or arbitrary metadata enter the public payload.

### 6.3 Illustrative PHP for a later implementation

These sketches are documentation only. Functions containing `civic` and the rendering helper below are proposed. They are intentionally absent from the current ZIPs.

**Find eligible historical candidates using the existing selection.** Use the full selected history before pagination. Do not require the meeting to remain open for an outcome to be visible.

```php
function scca_civic_history_ids($scope) {
    if (empty($scope['valid'])) return [];
    $ids = [];
    foreach ($scope['recent'] as $row) {
        if ($row['kind'] !== 'scca_item' || empty($row['parent'])) continue;
        $ids[(int) $row['id']] = true;
    }
    return array_keys($ids);
}
```

This is the background candidate set for dated history. An untagged detail can use the approved child under its own parent. For same-day confirmed results, also check approved selected children for today. A verified final disposition should close the affected item prompt immediately, even before the Pacific day ends. Do not close unrelated items at the same sitting. Get reviewed outcomes in batches and verify the parent, approval digest and motion on every read.

**Add the homepage block at the existing handoff in `sca_public_home()`.** Keep the first line once. Leave the existing lower-section loop after this insertion.

```php
sca_decision_list($s, $preview, $featured['id'] ?? $id);
if (function_exists('scca_civic_view') && $s['valid']) {
    $view = scca_civic_view($s);
    if (!empty($view['recent_results'])) {
        sca_render_civic_results($view['recent_results'], $s);
    }
}
```

**Preserve the old item destination.** Reuse the same helper as the current theme. Pass an approved original child and its parent, never the internal outcome's permalink.

```php
$url = scca_public_link($parent_id, $scope, $approved_item_id);
printf('<a href="%s">%s</a>', esc_url($url), esc_html($public_label));
```

**Append an editor link inside the existing content tab.** Repeat for governing bodies. The real handler must still enforce its own permissions.

```php
$type = get_post_type_object('scca_outcome');
if ($type && current_user_can($type->cap->edit_posts)) {
    scca_desk_link(
        __('Review outcomes', 'scca-site-core'),
        admin_url('edit.php?post_type=scca_outcome'),
        'desk-btn'
    );
}
```

### 6.4 Performance, cache and upgrade strategy

- Keep the existing taxonomy keys and `scca_place` and `scca_topic` parameters. Directory-only search, mode and duration parameters must be allowlisted and reset paging on change. A search miss must not trigger a wider result.
- Profile current requests first. The existing activity function already reads a broad set of records. Do not scan the archive again for each row. Batch-load related outcomes and contacts once per request, partition by IDs and reuse the public view. Compare 10, 100 and 1,000 synthetic items on the same host. Confirm query growth is bounded per batch rather than per rendered card.
- Start with request-local caching. For later persistent caches include normalized selection, date, content revision and next cutoff. Invalidate on status, tags, relationship, withdrawal, contact and successor changes. Never share an authenticated preview with public caches. Test actual host caches and browser Back.
- Preserve date-only inclusive Pacific end dates. If a reviewed precise cutoff is introduced, store an explicit instant and display Pacific time. Test daylight transitions and reject ambiguous local timestamps until clarified. A timed rule can shorten an active window, never extend an expired parent.
- Default each new module off. Read old records without implicit approval. New plugin plus old theme must keep existing pages operable. New theme plus old plugin must omit unavailable additions. No permalink flush per request, dependency on JavaScript, new front-end framework or required paid plugin.

## 7. Build sequence and expected outcomes

Deliver each step as an independently reviewable change. Record results on the implementation branch. No pilot data belongs in the public repository.

| Step | Work and dependency | Expected outcome and exit check |
| --- | --- | --- |
| 0 · Baseline | Record branch SHA, installed theme and plugin versions, PHP, WP, active calendar provider, menu assignments and cache layers. Snapshot staging. Review open issues below. | Capture signed-out home, original email anchor, scoped hub, desk and quiet week. Establish current query count, timings, matched IDs and a rollback point. |
| 1 · Editorial rehearsal | Weekly editor and partner lead choose the pilot records. Verify official endpoints, public consent, motion source and future review owner manually. | A worksheet maps each public sentence or link to evidence, owner, effective dates and correction procedure. Resolve ambiguous jurisdiction before release. |
| 2 · Shared read and review rules | Site Core maintainer adds opt-in fields, validation, reason codes, approved public projections and separate queue logic. No public theme changes. | Compare staff diagnostics and signed-out public objects. Snapshot preexisting metadata before and after each save. No existing record becomes public. |
| 3 · First complete journey | Build authority and participation detail, outcome review and corrected original anchor for one decision. Exercise continued, amended and withdrawn cases. | A staff member can publish a sourced result once, close only the applicable ask, reopen the old email and see the right next step. Stop here if the link or privacy model fails. |
| 4 · Homepage and Command Center | Add the compact resource links, inline queue, preview additions and outcomes list. Compare treatment A and B on the same data. | Four meeting slots and existing controls remain intact. Review a full and empty week on a phone. Confirm changes propagate in one fresh signed-out request. |
| 5 · Coalition and opportunities | Add the directory, manual search, accessible filters, project credit and one open task with approved fallback. | Find a relevant group by place and topic. Expire the task without removing the group. Revoke consent and verify all affected listings. |
| 6 · Office and election links | Add official handoffs with coverage labels. Pilot a stable seat page with reviewed term and dated elections content only when staffed. | Distinguish sitting official, incoming officeholder, historic endorsement and campaign contact without collecting an address. |
| 7 · Two weekly cycles | Run a routine week and a week with corrections or no hearing. Rehearse rollback and issue triage. | Report resident success, staff time, broken routes, unresolved cases and an explicit recommendation. No automatic progression to Phase 3. |

### Release dependencies already on GitHub

- [#2 Routes](https://github.com/mattcallaway/new_scca_theme/issues/2) blocks reuse of unverified destinations. Include the previously reported Plastic Turf problem and every new outbound route.
- [#3 Calendar](https://github.com/mattcallaway/new_scca_theme/issues/3) covers identity, conflicting times and the full schedule. Keep the bridge independent of this pilot.
- [#4 Acceptance](https://github.com/mattcallaway/new_scca_theme/issues/4) carries restored-host, device, accessibility and rollback proof. A local pass does not resolve it.
- [#5 Editorial rehearsal](https://github.com/mattcallaway/new_scca_theme/issues/5) can include the two layout treatments, partner permissions, staff workload and real media.
- [#6 Lifecycle](https://github.com/mattcallaway/new_scca_theme/issues/6) covers direct access, cache, stale asks, old embeds and privacy. Verify suppression beyond the homepage.

## 8. Functional and integration acceptance matrix

**All new checks start NOT TESTED.** Historical passes in document 37 establish the baseline only. Use PASS, NEEDS FIX or NOT TESTED. Record build, device, operator, Pacific test time, fixture IDs, URL without personal data, expected and observed results, redacted evidence, issue, owner and retest. Never submit a live form during QA.

### Fixtures and repeatability

- On disposable local WP, rerun the existing organizing, activity, desk, companion, homepage, connected and browser checks described in [document 37](37-connected-public-experience.md). Keep the original 10 × 9 demo assertion separate from new sparse fixtures. Use a controlled test clock or shifted synthetic dates once the demo week is past.
- Add a proposed `tests/check-civic.php` with the existing CLI, local-environment and disposable-site guards. Seed two bodies with similar names, one unincorporated location, two same-day sittings, six items with two matching a topic, one stale contact, distinct motions, a private sentinel, a draft partner, a live project and an expired role. Clean up in a finally block.
- Extend [browser coverage](../tests/check-connected-browser.py) on loopback. Test with scripts enabled and disabled, keyboard, screen reader and actual phones separately. Simulate external destinations locally. Use a second signed-out browser for expiry and cache checks.

| ID | Exercise | Pass condition |
| --- | --- | --- |
| B01 | Compare all features off to baseline | Same lead, four watched IDs, ordering, links, menu, donation, renewal and lower-section visibility |
| B02 | Recheck all 90 complete demo combinations | Two matching items per pair in the unchanged fixture. Correct selection on contact, outcome, group and return links |
| B03 | Valid empty pair, unknown slug, array and duplicate request keys | No hidden widening, unrelated action or private tag. Clear and broader links work |
| B04 | No watched items, failed legacy shortcode and historical-only week | Honest empty state, no raw shortcode or fake result. Full calendar and archive remain distinguishable |
| B05 | Old theme with new core, reverse pairing and plugin disabled | No fatal error. Unsupported additions disappear. Original fallback remains usable |
| G01 | Commission recommendation followed by council adoption | Two roles and decisions, correct agencies, no final-vote claim at recommendation stage |
| G02 | Office email, formal comment URL and advocacy form differ | Labels match purpose and destination. No unsupported promise that comment was filed |
| G03 | Change room, cancel one of two sessions, remove official URL | Old instructions disappear everywhere. Separate sitting and unrelated issue stay available |
| G04 | Unverified midnight, date-only expiration, time-zone transition and earlier cutoff | No fabricated hour. Correct Pacific boundary. No late prompt in a warm cache |
| G05 | Pass an old item cutoff while general body submission remains open | The expired item does not inherit a replacement ask. Approved reference remains available |
| O01 | Date passes without minutes | One staff task. No invented vote. Closed directions disappear |
| O02 | Publish a result after the meeting leaves upcoming groups | Correct item and source on detail and matching hubs. Home shows it once within the display window |
| O03 | Same-day disposition, two motions and corrected text | Correct prompt closes immediately. Separate motion remains. Correction leaves one effective result per motion |
| O04 | Continue, reschedule and then unpublish the successor | Old anchor still resolves. Only an approved successor is linked. No dangling, self or circular link |
| O05 | Pause or protect the original, withdraw item approval or remove assigned tags | Related result leaves disallowed views and recap. No hidden title, notes, volunteer names or IDs exposed in markup |
| O06 | Copy weekly recap before and after a correction | Current public text, original stable link and evidence match the web view. Nothing is sent |
| P01 | Search a partner alias, change place, topic and help type, reload and use Back | Stable URL and result order, labeled filters, original scope on return, reset to page one |
| P02 | Countywide partner without local assignment and City of Sonoma visitor | Wider service area clearly labeled. No inferred local project or campaign endorsement |
| P03 | Withdraw credit, then expire a signup while listing remains approved | Project attribution disappears first. Closed opportunity loses its link without removing the organization |
| P04 | Partner suggests a new URL or lead organization | Existing public record unchanged pending independent review. Wrong-host link can be suppressed immediately |
| E01 | Unincorporated address, missing office, ambiguous ZIP and at-large seat | Correct manual route and honest coverage. No guessed representative or address collection |
| E02 | Vacancy, incoming member and prior-cycle recommendation | Current term, future service, historic endorsement and official contacts correctly separated |
| D01 | Editor, administrator, contributor and signed-out access | Existing menu permissions preserved. Unauthorized direct saves and draft preview requests rejected |
| D02 | Missing nonce, reused stale confirmation and concurrent editor | No unintended writes. Explain conflict and preserve the newer edit |
| D03 | Import the same edition again after a staff correction | No duplicated decision or task, silent approval, lost relationship or overwritten local instruction |
| D04 | Save only a contact, toggle homepage settings and perform Quick Edit | Unrelated structured keys, order, URLs, existing approvals and demo state unchanged |
| D05 | Insert private sentinel in notes and review queue | Absent from HTML, inline state, search, feeds, REST, sitemap, snippets, share previews, print and public exports |
| U01 | 320, 360, 390, 768, 1024 and 1440px, 200–400% zoom and long labels | No clipped office names, horizontal page scroll or obstructed controls. Important actions remain legible and reachable |
| U02 | Keyboard only, Escape, visible focus, screen reader, no scripts and printed page | Logical heading and focus order, labeled inputs and errors, meaningful links, usable source and contact information |
| U03 | Large archive, alternating scopes, old email, cached return and provider outage | No stale CTA or data crossover. Record query count and latency against baseline. Failure leaves safe reference links |
| U04 | Roll back a published pilot correction and deactivate additions | No reopened invalid participation path. Existing meeting schedule, controls and approved data survive |

## 9. Pilot review and failure recovery

**Proposed targets for discussion.** Observe five residents across phone and desktop, including one outside city limits, and two staff editors. Ask each resident to identify the actual decision maker, find the correct comment channel, explain an outcome and locate a useful volunteer role. Aim for four of five completing each task unaided and zero wrong-agency handoffs. Measure confusion and time rather than claiming statistical significance. Compare front-page height and time to first meeting with the alpha.

Have each editor complete the weekly workflow without developer help. Record baseline and added minutes, tasks left after seven days and records requiring duplicate entry. Proposed initial budget is 30 additional minutes per week for the pilot, excluding external research. If exceeded, remove optional fields or narrow coverage before adding automation. Count verified outcomes and active partner opportunities. A click is not evidence of a submitted comment, volunteer or donation.

**Stop conditions.** Private disclosure, false attribution, wrong office or provider, an expired ask remaining actionable, data loss, a broken old URL or inaccessible core task blocks expansion. Disable the affected module, remove the bad public link, preserve evidence privately and verify from a fresh anonymous session. Record a correction when appropriate.

**Rollback rehearsal.** Before enabling anything, save both prior packages, relevant settings, record counts and a database snapshot. Disable dependent modules in reverse order, clear caches and check the original email URL, scoped home, partner directory, public archive, donation and desk. Pause actions that rely on a newer closure rule before reverting code. Restore the earlier theme first and matching core second. Keep added metadata dormant. Recover a database only when a data change actually needs reversal and reconcile intervening edits. Repeat baseline checks and attach the result to the acceptance issue.

**Decision meeting.** Bring the two weekly recaps, acceptance log, unresolved blockers, staffing estimate, partner feedback and coverage gaps. Choose to maintain the small pilot, extend to another jurisdiction, revisit an unsuccessful workflow or scope a later project. Neither a successful import nor a good-looking homepage alone is a reason to begin Phase 3.


## Phase 2.5 preparatory kickoff · December 28, 2026

See [52 · source-to-editor rehearsal](52-phase-2-5-kickoff.md). User directed beginning Phase 2.5 alongside open stabilization work. Separate draft branch, no runtime activation. Offline fictional observation comparison is tested (10 cases); manual source and editorial rehearsal, gate review and all original runtime acceptance cases remain NOT TESTED. Current source revision deployed 9aa3667, release pair 0.4.0-alpha.1, Weekly JSON 0.1.0-draft, 0/7 sign-offs.
