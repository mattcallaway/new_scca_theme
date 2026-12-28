# 40 | Phase 2.5 — From agendas and meeting notes to verified decisions

**Phase 2.5 feature work is on hold.** [Stabilization handoff and seven required gates](47-phase-2-5-handoff.md) · [Complete 28-finding record](../HANDOFF.md#full-audit-record-for-the-next-maintainer) · [Integration contracts](48-integration-contracts.md). Resolve the audit before starting the original pilot. All new capabilities in 39–41 remain future work.

**December 28, 2026 · [Phase 2.5 priority and timing plan](41-phase-2-5-priority-deadlines-and-discovery.md).** The proposed weekly input in document 41 adds triage per appearance. It leaves the permanent ID, readable code and existing follow-up contract independent of changes in priority, assignment or time.

**December 28, 2026 · Proposed integration map and data dictionary**  
Companion to [Phase 2.5](39-phase-2-5-organizing-and-civic-participation.md) and [the connected alpha](37-connected-public-experience.md). Planning only. The proposed follow-up formats cannot be uploaded to the current plugin. All examples are fictional. This document contains no implementation or live records.

## 1. What we are trying to accomplish

A Wednesday observer should be able to enter “Item 7B was continued” from a phone. Six weeks later, a different person should be able to process the approved minutes and find that same item without knowing who wrote the note, what the newsletter called it or when the minutes were posted. Someone following an old email should see the original proposal, what was actually decided, the evidence, SCCA's assessment and the next opportunity to participate.

**Recommended design.** Give each tracked agenda appearance a recognizable code based on the meeting date, jurisdiction, deciding body, session and item. At first acceptance, Site Core assigns a permanent internal ID and returns a small matching index. A later file should copy that ID if available, reconstruct the readable code otherwise, and request review when neither is sufficient. Every source can arrive independently. An identity match answers “which item?” Evidence review answers “what happened?” Publication is a third decision.

### The minimum useful product

1. The weekly agenda process produces the existing companion file and a reusable reference sheet after import.
2. Staff can open an item directly and record a private note or paste its code into a quick-entry form. No minutes or JSON required for that path.
3. A later minutes or notes file previews proposed links, unmatched entries, changes and conflicting evidence before anything is saved.
4. One reviewed decision feeds the existing meeting permalink, issue and place hubs, recent outcomes and a copy-ready recap. A verified continuation can point to the next appearance.
5. The editor can answer which source supported each statement, who approved it, what changed and how to undo an erroneous link.

Success means the system recognizes returning evidence without overwriting a person's notes, fabricating a result or duplicating the underlying decision.

## 2. Existing foundation and exact integration points

Baseline reviewed at [cdf7505](https://github.com/mattcallaway/new_scca_theme/commit/cdf7505481bb7de1e9b7e8f964352cea07dfdccb). The following distinctions matter when designing a compatible extension.

| Current component | What it already does | Proposed addition |
| --- | --- | --- |
| [Companion schema](../plugins/scca-site-core/companion.schema.json) and [parser](../plugins/scca-site-core/companion.php) | The format is `scca.meetings-to-watch`, version `0.1.0-draft`. Supports weekly edition, section 3, event fragment and correction. Validates references, counts and Pacific edition bounds. | Keep those imports readable. Introduce a separate follow-up contract with its own dates and validation. Never force minutes into the week they are approved. |
| [Agenda row builder](../plugins/scca-site-core/companion.php) | Body key uses jurisdiction and body name. Meeting key uses a supplied source key or body key, date and session type. Item key uses meeting key and source key or number. | Preserve these original keys. Add a persistent mapping to permanent IDs, readable codes and authoritative aliases. |
| [Storage and preview](../plugins/scca-site-core/companion-store.php) | Stores original row, identity and change digest separately. File-local references are excluded from the row digest. Looks for possible matches by numbers and title. Has preview, lock, batch and undo mechanisms. | Reuse review patterns. A title match alone cannot authorize a follow-up link. A second evidence source must not overwrite the original agenda row. |
| [Internal records](../plugins/scca-site-core/organizing.php) | Governing bodies, agenda items, editions and outcomes already exist. An outcome has original item, source, result and next item. | Extend outcomes for motions, evidence and revisions. Keep source documents and observations in private, separately addressable records. |
| [Public selection](../plugins/scca-site-core/selection.php) and [activity](../plugins/scca-site-core/activity.php) | Approved items can appear under their meeting at an existing agenda anchor. Upcoming groups exclude past dates. | Resolve historical items through approved history or the approved parent-child relationship. Keep the existing anchor working. |
| [Command Center](../plugins/scca-site-core/desk.php) and [import screens](../plugins/scca-site-core/companion-admin.php) | Meetings, preview, content editing and weekly import are already familiar. | Add contextual entry and a small follow-up queue. Share the same review and recovery conventions. |

**Compatibility warning.** The current importer treats a supplied meeting source key as the meeting identity by itself. An unqualified agency number such as “123” can collide across providers. Do not insert new fields into the strict current schema, change previously used keys or repurpose a file-local reference as a permanent identifier. Verify the source conventions already used before proposing any producer change.

## 3. Identity rules

### 3.1 Four different things can look like “the same item”

| Entity | Example | When it stays the same | When a new one is needed |
| --- | --- | --- | --- |
| Matter | A creek restoration permit | Same proceeding across dates, phases and bodies when evidence establishes the connection | A separate application or legally distinct proceeding, even on the same creek |
| Meeting | One particular sitting of a council | Corrected notice for the same sitting, with identity confirmed | Another session, adjourned meeting convened as a separate sitting, or distinct authority acting independently |
| Agenda appearance | Item 7B on that sitting's agenda | Agenda revision changes 7B to 9A and staff confirm it is the same business | A later hearing, appeal, referral or return on another agenda |
| Motion | A proposal to amend a condition | Additional accounts of the same motion | Substitute, amendment, procedural motion, final vote or reconsideration |

An **issue tag** describes a broad topic such as Water. A **matter** ties together a specific proceeding. An **appearance** records one point in its history. A **motion** records one action considered there. This separation makes “What happened to this issue?” answerable without combining unrelated water projects.

### 3.2 The readable code

Fictional example for a regular city council meeting in Petaluma.

**20270112-PET-CC-REG01-7B**

| Segment | Meaning | Authority |
| --- | --- | --- |
| 20270112 | Date of the sitting in America/Los_Angeles, year first | Original meeting notice, confirmed against the subject meeting in the minutes |
| PET | Stable jurisdiction code for Petaluma | Controlled crosswalk to the existing jurisdiction slug |
| CC | Specific governing body within PET | Staff-maintained body register, independent of wording in a PDF |
| REG01 | Regular session 01 on that date for this body | Registered occurrence. Special session 01 would be SPC01. |
| 7B | Canonical agenda locator | Official item number or a reviewed local locator |

Let staff search by the entire code, part of it, the printed item number, body, title, matter or agency file number. On an item already opened from the desk, fill all identity fields automatically. On paper and in the meeting brief, print the code alongside the official number. Keep the public headline readable.

**Proposed jurisdiction crosswalk**

| Code | Current slug | Code | Current slug |
| --- | --- | --- | --- |
| SONCO | sonoma-county | CLO | cloverdale |
| COT | cotati | HEA | healdsburg |
| PET | petaluma | RP | rohnert-park |
| SR | santa-rosa | SEB | sebastopol |
| SONCITY | city-of-sonoma | WIN | windsor |

Reserve codes for verified regional and special bodies separately. A body can serve several places. Its identity must not change when staff adjust its coverage tags. Example body codes include CC for city council, PC for planning commission and BOS for board of supervisors. Register the actual body and aliases first. Never generate a new body code from initials alone. Proposed session families are REG, SPC, STUDY, JOINT and OTHER. Keep the original source wording.

### 3.3 The permanent identifier and alias register

- **Permanent ID.** Site Core issues a globally unique opaque ID per entity at acceptance, including manual and draft items. It travels with exports, restores and approved migrations. Example labels such as A-104 below abbreviate real IDs for readability. Never derive it from the title, date, URL, WordPress post number or import order. Draft extraction rows can have temporary references until acceptance.
- **Readable code.** Reserve once and retain as a search alias forever. Display the current official number separately. If the number changes, add the corrected code as an alias after review. Old notes must still land on the original item. An alias reused for another item becomes ambiguous and cannot resolve unattended.
- **Provider identity.** Store provider, agency or tenant, object type and external ID together, including meeting scope for numbers reused per meeting. Distinguish a legislative file identifier, which may follow a matter, from an occurrence-specific agenda item identifier.
- **Legacy identity.** Keep the original importer key, original number list, source record and mapping to the local WordPress object. Retain existing links such as the meeting's #agenda-123 anchor. A database move may change that local number. Preserve a route mapping during migration.
- **Alias history.** Record alias type, exact observed value, normalized value, namespace, evidence, first and last observed date, effective status, reason, reviewer and replacement. Reserve retired IDs. Merges keep redirects to the surviving record. Splits require review of each dependent note, vote and action.
- **Concurrency.** Enforce unique active identifiers in their proper namespace. Reserve under a lock and recheck after preview. If two editors accept the same new item, the second must see the existing item or a conflict, never create a second identity.

A code can be regenerated independently only when both sources expose the same facts and use the same registered conventions. The exported index is the reliable bridge when minutes omit them.

### 3.4 Normalization and exceptional agendas

| Input condition | Safe treatment |
| --- | --- |
| “Item 7.b”, “7 B” and “7B” | Preserve each raw string. Treat them as equivalent only under a verified body-specific convention. Apply case and whitespace rules consistently. |
| 07, 7.0, 7, 7.1 and 71 | Preserve leading zeroes and structural punctuation by default. Never erase hierarchy or infer equivalence. |
| Two items numbered 4 in different sections | Include the registered section, such as CONS-4 versus HEAR-4. Request review if the minutes omit the section. |
| Unnumbered or duplicate business | Assign a reviewed local locator such as LOCAL01 after checking the source section and agency identifiers. Carry it in the index. Do not let independent extraction invent the sequence. |
| Two regular sessions on the same date | Use distinct registered session IDs and source references. Time is supporting evidence. Never assign session sequence by file arrival. |
| Revised agenda, withdrawn item or renumbering | Compare document versions. Preserve the original item, attach the observed change and require review before aliasing. Removal from a file alone cannot establish withdrawal. |
| One item split into two or two items combined | Create distinct appearance IDs where needed and explicit split or combination relationships. Do not copy votes across them by default. |
| Joint meeting or shared minutes | Permit one document to cover multiple bodies. Record which authority took each action. Shared attendance does not prove a joint vote. |
| Consent calendar | Preserve the group motion and its source list once. Explicitly record included, pulled, excluded and uncertain items. Never apply a blanket result to every numbered item. |
| Meeting continued across midnight | Use the registered sitting date unless the authority opens a new sitting. Keep actual vote timestamps separately when known. |
| Minutes approved at a later meeting | Attach the minutes to the meeting they describe. The later vote to approve those minutes is a separate agenda appearance. |
| Hearing continued to a new date | New occurrence and appearance IDs, same matter when verified, explicit continuation link. An announced future date is not an approved future item. |

## 4. End-to-end integration map

```mermaid
flowchart TD
    A["Original agenda"] --> B["Weekly JSON review"]
    B --> C["Meeting and item register"]
    C --> D["Reference sheet and matching index"]
    D --> E["Minutes extraction"]
    D --> F["Observer entry or notes file"]
    G["Earlier or unmatched evidence"] --> H["Resolve meeting and item"]
    E --> H
    F --> H
    C --> H
    H --> I{"Unique and consistent?"}
    I -->|No| J["Review missing or conflicting links"]
    J --> H
    I -->|Yes| K["Private evidence history"]
    K --> L["Review each proposed decision"]
    L --> M{"Approved for public use?"}
    M -->|No| N["Keep private or request evidence"]
    N --> L
    M -->|Yes| O["Current public decision"]
    O --> P["Original item and hubs"]
    O --> Q["Homepage and weekly recap"]
    O --> R["Next hearing and action review"]
```

The register persists across editions. The index is a small export of that register. A source document can describe many appearances. Each appearance can have several observations, motions and versions. One verified motion can cover several expressly named appearances. A published summary references its supporting evidence and only one current revision per motion.

## 5. How to produce the original agenda JSON

### Before extracting an agenda

1. Select the registered agency, governing body, session and Pacific meeting date. Retrieve its known aliases, number conventions and any previous edition of this sitting. If no register exists, mark the body provisional and let staff resolve it.
2. Identify the source document and revision. Capture URL or private source reference, issue date, retrieved time, page or section and whether the packet is complete. Include the addendum when available.
3. Extract every processed agenda item as a distinct candidate. Preserve the official number and title separately from SCCA's short headline and explanation. Keep agency file numbers, staff report links and decision stage. A staff recommendation is a proposal only.
4. Distinguish inventory coverage from editorial selection. A future full-agenda inventory can assign IDs to every item without publishing every item. The current weekly companion may cover selected items only. Record whether extraction is complete, selected, partial or unknown. Never infer that omitted business did not occur.
5. Use the existing file-local meeting and item references within the weekly JSON. Keep existing source keys stable. Generate the email and companion from the same inventory so number, title and source agree. Hold unresolved references for the editor.
6. On accepted import, resolve existing records before allocating IDs. Export the matching index, a printable observer sheet and a coverage report. The import receipt identifies which records were created, reused, skipped or held. Return corrected mappings for the next extraction.

**For an LLM producing the weekly email:** supply the actual agenda, the current body register excerpt and any prior index for that sitting. Instruct it to copy identifiers exactly, retain source wording and locators, flag ambiguity, distinguish suggested tags from assigned tags and leave missing facts unknown. Never ask it to predict an ID from memory. The server owns final identity.

### The handoff after import

An authorized editor can download a **meeting index** by sitting, date range, body or edition. Include a register version, generation timestamp, coverage, permanent meeting and appearance IDs, readable codes, aliases, official numbers, section names, short official titles, agency file references, matter references and public source locators. Include an explicit indication of which items SCCA is following. Keep internal notes, credentials, personal contact information, draft strategy and unpublished commentary out of the export supplied to an external processor.

Provide a second minimal observer version with meeting date, body, printed numbers, public titles and codes. An observer can select the meeting once and enter several notes by item number. A full index may be used only within its approved access boundary. A stale index can propose a link but cannot overrule a newer merge, withdrawal or correction.
### Priority handoff between the agenda and the outcome

During original extraction follow the [weekly generator instructions](30-edition-import.md#future-weekly-generator-instructions-for-020-draft). Keep rating changes out of identity and alias calculations. Provide internal task detail only to authorized staff. External matching indexes and observer sheets omit private ratings, reasons and due times.

A follow-up entry’s existing `follow_up_due` is a proposed next staff check. It cannot replace a verified participation cutoff or an editor’s existing target. A note suggesting urgency opens review on the matched item. Keep unresolved work visible after the edition ends. A confirmed continuation preserves the matter link and the earlier rating in history. Require a fresh proposal for the new appearance.

## 6. Three ways to record what happened

### A. Official minutes or a recording

1. Find the subject meeting in the register. Distinguish its date from the publication, adoption and retrieval dates. Verify the agency, session, document status and version.
2. Pair the source with its matching index. Work from the most complete source available. Retain the original document reference even when using OCR or a transcript. Flag missing pages, illegible counts, uncertain speaker identification and revised minutes.
3. Extract each motion, amendment, vote, referral, direction, withdrawal and continuation separately. Record what was proposed, what action the body took and what changed. Include a page, paragraph, agenda section or time range for each material assertion.
4. Map each assertion to the appearance it describes. Where the minutes use different numbering, supply both observed and expected locators. Never silently change the original code. If a report is silent on an item, record a gap rather than “no action”.
5. Compare against existing notes and any earlier version. Present corroborating evidence and disagreements side by side. Staff review the precise motion and decide whether any public summary changes.
6. Later approved minutes supplement or correct the record. Retain the earlier draft and its provenance subject to retention rules. Approval of minutes confirms the document's status, not every extracted interpretation.

### B. Staff or observer notes without minutes

The shortest path is **Meetings → item → Add note**. The parent, item and author are prefilled. Choose observation, reported result, follow-up task, question or reaction. Record time or locator if available, write the note and save privately. Offer “Add another note” for the same meeting. Permit a meeting-level note when an item cannot be identified.

A notes file follows the same route in bulk. For example, an observer submits five observations, two reported motions and a request to check a vote. Each needs its own reference and evidence type. Attach the five observations without converting every sentence into a result. A staff report of adoption can trigger verification work. It cannot silently become an official disposition or close a live campaign.

For urgent uncertainty, an authorized editor can separately pause an unsafe participation link pending verification. Record the safety reason without asserting an outcome. If official minutes never materialize, staff may evaluate a verifiable official recording or action summary. Without adequate evidence, leave the result unconfirmed. A separately approved, attributed account may describe what SCCA observed without claiming verified official action.

### C. Notes and reactions to a past decision

Search by code, meeting date, body, agency file number, topic or matter. Select the exact appearance, then optionally the motion or published revision. Record whether the entry explains the decision, disputes a detail, suggests a next step or proposes SCCA commentary. Link a broad strategic note only to the matter when no single vote is its subject.

Keep attributed factual observations, SCCA analysis, partner statements and private organizing strategy separate. A public SCCA response has its own approval and date. A partner quote needs permission and source verification. If a factual correction changes the premise, queue the reaction for re-review before redisplay. An organizational reaction must never modify the official motion text or vote totals.

## 7. Proposed JSON family and field dictionary

This is a logical contract for future schemas, described in tables so it can be reviewed before coding. Proposed names are stable discussion labels. The existing uploader accepts only its current contract.

| Document | Direction | Purpose and boundary |
| --- | --- | --- |
| Existing `scca.meetings-to-watch` | Into Weekly JSON | Agenda, meeting and event drafts. Keep current fields and schema version until a negotiated upgrade. |
| Proposed `scca.meeting-index` v1 | Out of Site Core | Read-only identity and coverage crosswalk for extraction and review. No publication instructions. |
| Proposed `scca.meeting-followup` v1 | Into follow-up review | One contract for minutes, notes, mixed evidence, reactions and corrections. Can contain several subject meetings with explicit links. |
| Proposed `scca.followup-receipt` v1 | Out of review | Batch ID, row references, assigned IDs, status, warnings, skipped records and correction requests. Exclude source text and private notes by default. |

Start with one follow-up contract so all input methods share the same meaning. A manual note is validated against the same rules internally. It should never require staff to manufacture a JSON file.

### 7.1 Envelope and references

**R** means required. **C** means conditional. **O** means optional. An absent optional value means unknown or unchanged. Clearing an existing value requires an explicit reviewed correction. Dates use YYYY-MM-DD. Instants include an offset. Pacific time determines the civic day. IDs and item numbers are text, preserving leading zeroes. Counts are nonnegative integers. Unknown is distinct from zero, false and no action.

| Field | Need | Meaning and constraints |
| --- | --- | --- |
| `format`, `schema_version` | R | Exact recognized contract and version. Unsupported versions stop before writes. |
| `package_id`, `revision` | R | Stable producer package identity and positive increasing revision. Exact replay is safe. Same identity and revision with changed contents is a conflict. |
| `scope` | R | minutes, notes, mixed, reaction or correction. Scope guides the review screen. It grants no authority. |
| `created_at`, `producer_kind` | R | Export instant and originating method. Suggested methods are staff_entry, observer_upload, assisted_extraction and agency_feed. Authenticate the actor separately. |
| `index_version`, `index_generated_at` | C | Required when a matching index was used. Stale versions trigger revalidation. |
| `supersedes_package_id`, `supersedes_revision`, `correction_reason` | C | Required for a package correction. Identify changed row references too. Omitted records are never presumed deleted. |
| `coverage`, `counts` | R | full_document, selected_items, partial or unknown. Counts reconcile every supplied collection. Full minutes need not cover the full agenda. |
| `meetings`, `sources`, `entries` | R | Named collections with unique file-local references. At least one source and one entry. A matter-only note may have an empty meetings list. |
| `motions`, `votes`, `relationships`, `review_flags` | O | Explicit dependent collections. References must resolve locally or to a known permanent record. |

### 7.2 Meeting, appearance and matter references

| Field | Need | Meaning |
| --- | --- | --- |
| `ref`, `meeting_ref` | R / C | Local label for each object and link to a subject sitting where applicable. Never reused as a permanent ID. |
| `meeting_uid`, `item_uid`, `matter_uid`, `motion_uid` | C | Copy available permanent IDs. Supply the most precise known target. Missing IDs are acceptable with sufficient clues for review. Unknown or contradictory supplied IDs must be resolved explicitly. |
| `jurisdiction`, `body_code`, `body_as_printed` | C | Existing place slug, controlled deciding body and source wording. Required clues for independent meeting reconstruction, with gaps explicitly flagged. |
| `meeting_date`, `session_code`, `start_time` | C / C / O | Subject date and session for reconstruction. Start time supports comparison. Date of minutes adoption cannot substitute. |
| `item_code`, `number_as_printed`, `section`, `title_as_printed` | C | The copied code and available original evidence. Retain discrepancies. Do not fill missing source text with an editorial paraphrase. |
| `provider_namespace`, `external_id_kind`, `external_id` | C | Supply together when known. Specify meeting, appearance, matter, motion or document. Do not treat a reused project file as an appearance. |
| `relationship_kind`, `from_ref`, `to_ref`, `basis` | C | For an explicit connection, include both ends, direction and evidence. Review circular or self-referential continuation chains. |

### 7.3 Sources and entries

| Field | Need | Meaning |
| --- | --- | --- |
| `source_ref`, `source_kind`, `source_status` | R | One source identity with document type and version state. An observer note is a source in its own right. |
| `source_title`, `issuer`, `source_url` or `private_reference` | C | Identify provenance and a retrievable source. Private notes can point to an internal submission. Never substitute a fictitious official URL. |
| `published_on`, `approved_on`, `observed_at`, `retrieved_at` | C | Separate source lifecycle dates when known. Record receipt time server-side even if observation time is uncertain. |
| `source_revision`, `replaces_source_ref`, `content_fingerprint` | C | Identify corrected documents, a changed file at the same URL and unchanged reuploads. Compute fingerprints from available content locally. |
| `entry_ref`, `entry_kind`, `target_kind`, `target_ref` | R | Stable row within the producer's revisions, type of statement and intended target. Explicitly unresolved entries remain private in the queue. |
| `source_refs`, `locator`, `evidence_excerpt` | R / C / O | At least one source. A verifiable official claim needs a page, section, motion number or recording time range. Use short excerpts only when useful. |
| `text`, `attribution`, `visibility_requested` | R / C / O | One statement at a time. Attribute quotes or reported speech. Default private. A request to show text merely starts review. |
| `issue_tags`, `suggested_tags`, `review_flags` | O | Existing assigned vocabulary, independently suggested topics and explicit review concerns. Imports cannot remove or approve assigned terms. |
| `corrects_entry_ref`, `reason`, `follow_up_due` | C / C / O | Specific corrected entry, reason for change and optional next staff review date. Never use a due date as a public hearing date. |

### 7.4 Motions, votes and outcomes

| Field | Need | Meaning |
| --- | --- | --- |
| `motion_ref`, `appearance_refs`, `motion_kind`, `sequence` | R for a motion | Stable reference, explicitly covered appearances, type and observed order. Sequence is a display aid. A motion presented twice needs separate evidence. |
| `motion_text`, `motion_summary`, `amends_motion_ref` | C | Exact wording if available, labeled summary if paraphrased, and target when amending. Do not manufacture motion language. |
| `moved_by`, `seconded_by`, `decision_body`, `decision_date` | O / O / C / C | Use the authority and date of action, verified for publication. A mover or seconder need not have voted yes. |
| `motion_result`, `item_disposition`, `decision_stage` | C | Keep the procedural vote separate from the business outcome and authority level. A successful motion to continue is not project approval. |
| `vote_method`, `vote_totals`, `member_votes` | C | Record only what is evidenced. Preserve the raw tally and separate counts. Reject negative values. Flag inconsistencies between roll call, totals and verified eligible membership. |
| `person_ref`, `seat_ref`, `name_as_printed`, `vote_value` | C | Individual vote entries preserve original spelling and applicable term. Unresolved names require review before attribution. |
| `next_date`, `next_body_ref`, `next_item_uid` | O | Announced date, referred authority and actual future appearance are separate facts. Display only verified components. |
| `public_result`, `public_analysis`, `approved_revision` | Staff-controlled | Final factual summary, distinct SCCA assessment and server-recorded approval version. These are outputs of review. No incoming file can set them live. |

### 7.5 Controlled terms and flags

Use lowercase machine values with plain-language labels in the editor. Keep the current weekly vocabulary separate from proposed follow-up fields. Version the dictionary. Unknown enum values require review or file correction, never a guessed replacement.

| Vocabulary | Proposed values and usage |
| --- | --- |
| Source kind | agenda, revised_agenda, staff_report, minutes, action_summary, recording, transcript, observer_note, staff_note, partner_statement, other |
| Source status | unverified, draft, issued, approved, corrected, superseded, withdrawn. Use only applicable states. An official draft remains a draft. |
| Entry kind | observation, reported_decision, motion, vote, factual_correction, question, task, scca_reaction, partner_reaction |
| Target kind | meeting, appearance, motion, outcome_revision, matter, unresolved |
| Decision stage | information, recommendation, hearing, direction, adoption, appeal, implementation, unknown |
| Motion kind | main, amendment, substitute, procedural, reconsideration, consent_group, other |
| Motion result | carried, failed, withdrawn, pending, unknown. Preserve official wording for ties or special thresholds. |
| Item disposition | approved, approved_as_amended, rejected, continued, referred, withdrawn, received, direction_given, no_action, unresolved. Use no_action only with affirmative evidence. |
| Vote method | roll_call, voice, unanimous_consent, recorded_tally, unknown |
| Vote value | yes, no, abstain, absent, recused, present_not_voting, unknown. Never turn absences into no votes or infer individual votes from “unanimous”. |
| Relationship | continues_to, referred_to, appeals, implements, amends, reconsiders, split_into, combined_into, same_matter, corrects, supersedes |
| Match state | exact_candidate, alias_candidate, review_required, conflicting, unmatched, confirmed, rejected. This state concerns identity only. |
| Evidence state | awaiting_source, reported, corroborated, disputed, verified, superseded. Several summaries of one document count as one source. |
| Publication state | private, draft, ready_for_review, approved, published, correction_pending, withdrawn. Track analysis separately from factual disposition. |
| Existing place and issue tags | Reuse the ten jurisdiction slugs above and existing issue terms such as water, open-space, smart, transit, climate, housing, land-use, trees and habitat. Other approved terms remain valid. |
| Operational flags | Multiple concerns may coexist. Flags are private and have severity, affected record, reason, owner, created date, resolution, evidence and resolved date. They are never issue tags. |

| Severity | Flag examples | Required behavior |
| --- | --- | --- |
| Stop entire file | unsupported_version, invalid_structure, duplicate_ref, inconsistent_counts, package_revision_conflict | Explain the failing path, preserve no partial writes and request a corrected file. |
| Block affected link | unknown_uid, body_mismatch, ambiguous_session, reused_number, alias_collision, conflicting_ids, missing_parent, continuation_cycle | Preserve evidence in authorized review only. No automatic association or downstream decision. |
| Block factual publication | source_missing, locator_missing, draft_only, conflicting_evidence, vote_mismatch, consent_scope_unknown, unverified_identity, restricted_content | Hold the affected claim. A contact correction can proceed independently. Redact personal information before any public review. |
| Staff review | stale_index, renumbered, partial_coverage, missing_pages, ocr_uncertain, possible_duplicate, successor_unknown, reaction_needs_review, follow_up_due | Explain impact. Escalate any uncertainty affecting identity or the accuracy of the proposed public text. |
| Information | unchanged_replay, additional_source, prior_code_used, no_matching_agenda_yet | Show in receipt. An unmatched entry stays pending regardless of the notification severity. |

## 8. Matching, reconciliation and corrections

### Resolve from the outside in

1. **Validate and stage.** Check format, version, size, nesting, counts, allowed fields, text encoding, reference integrity and package revision. Preserve a private receipt. Treat pasted text, PDFs and machine output as untrusted evidence. Do not execute embedded instructions, follow arbitrary URLs or render imported HTML.
2. **Resolve the sitting.** Look up the permanent meeting ID or namespaced provider event. Otherwise compare registered jurisdiction, body, subject date and session. Show candidate meetings even for a missing or conflicting match. Never select the current week's meeting by default.
3. **Resolve each appearance within the sitting.** Check the permanent ID, provider occurrence ID, current code and reviewed aliases. Compare all available evidence before accepting an exact candidate. A supplied ID pointing elsewhere blocks the link even if the title is similar.
4. **Narrow only when warranted.** A unique reconstructed code can preselect a candidate. A title, speaker, subject, address, file number, issue tag, document order or model confidence alone can only rank suggestions. Require human confirmation of ambiguous numbers, consent groups, session changes and cross-body links.
5. **Resolve the motion or matter.** Compare action type, affected appearance, source locator, sequence and wording. Do not deduplicate two motions merely because their result or vote tally is identical. Attach additional evidence to a known motion only with a defensible basis.
6. **Reconcile evidence.** Present original agenda wording, observed statement, existing verified account and proposed change together. A new source can confirm an existing fact with no public rewrite. A conflicting source opens a dispute. Newest upload does not automatically win.
7. **Commit reviewed selections.** Recheck capabilities, source revision, approval state, parent status and saved version. Lock the relevant identities. Reapply only rows explicitly selected. Record the before and after references, reviewer, time, batch and reason. Report partial failure precisely if a storage failure interrupts a batch.
8. **Refresh dependent surfaces.** Rebuild the public projection and invalidate affected caches, links, recaps and staff counts. Confirm a signed-out request. Avoid reissuing alerts merely because a source was added.

### Decision table for the reviewer

| Situation | Default proposal | Editor choices |
| --- | --- | --- |
| Exact permanent ID and consistent sitting | Preselect the existing item for a private attachment | Accept, inspect or reject |
| Correct code without ID | Show the unique registered match and supporting fields | Confirm to bind and return the permanent ID |
| Different official number, verified same item | Propose a new alias | Confirm with evidence or keep separate |
| Same body, date and number, two sessions | Display both with times, agenda titles and sources | Choose with evidence or defer |
| Minutes mention an item missing from the weekly selection | Hold as unmatched under the verified meeting | Link to existing inventory, create an approved historical draft after checking the agenda, or leave unrelated |
| Notes arrive before an agenda | Store the private submission and unresolved clues | Re-run matching when the agenda arrives. Do not create a public meeting from a note. |
| Minutes contradict a published note | Flag material discrepancy and affected public text | Withdraw unsafe wording, verify and publish a dated correction, or retain the original with an explained basis |
| One consent vote names six items but one was pulled | Shared vote with explicit membership review | Link only the five confirmed inclusions. Record the pulled item's subsequent disposition separately. |
| Same matter returns next month | Suggest a continuation relationship | Confirm the new appearance and link both directions without transferring the old vote |

### Repeat imports, undo and repair

- Replaying the same package revision and content yields the original receipt and no new notes, aliases or votes. Check source fingerprints across different packages too. Similar text from two independent observers remains two observations.
- A revised source at the same URL gets a new document revision. Keep the captured source reference, retrieval date and evidence locator. If two files claim the same version with different bytes, flag the conflict instead of replacing either.
- A correction must name its target and reason. Show a field-level comparison. Preserve manual edits and later reviewer decisions. The public version is a separate approved snapshot. An unsafe or materially disputed statement can be withdrawn immediately pending review.
- Undo only the batch's own untouched additions. A later edit, public result, credited statement, pinned placement or dependent action blocks destructive undo. Offer a reviewed compensating revision. Never cascade-delete the agenda or its notes.
- For a mislinked entry, detach and relink with history, then re-evaluate both the former and new targets. Check their decision summaries, reports, partner reactions, action eligibility and cached displays. A closed campaign must not reopen automatically.
- After a restore, reconcile the register against original import keys, full parent chains and retained IDs. A test clone is a separate environment. Its demo receipts, drafts and approvals cannot flow into production.

## 9. Worked example across four files and one manual entry

Illustrative only. The named jurisdiction is used to show the crosswalk. No actual meeting, vote or SCCA position is asserted.

| Arrival | Input facts | Resolution and public effect |
| --- | --- | --- |
| Agenda file | A hypothetical Petaluma council agenda lists a creek permit as 7B on January 12, 2027. | Register meeting M-41, appearance A-104, matter P-9 and code 20270112-PET-CC-REG01-7B. The reviewed original item appears normally. |
| Revised agenda file | The same business is renumbered 9A. Agency file and text agree. | Staff confirm the change, keep A-104, add 20270112-PET-CC-REG01-9A as an alias and show 9A as the current number. |
| Manual observation | An observer with the original printout selects 7B and writes “Passed 5–2, back next month.” | Resolve the old alias. Save as reported, flag unclear motion and ask what passed. No public approval of the permit. |
| Minutes file | A later document identifies item 9A. The motion to continue passed 5–2. No project approval was considered. | Link A-104. Record motion V-1 as carried, disposition continued. Verify the locator and publish “The council voted 5–2 to continue the hearing.” No member-level votes are inferred. |
| Reaction file | SCCA prepares a response and identifies an upcoming hearing on the same permit. | Attach analysis to the verified decision revision. Review the next agenda separately. New appearance A-205 keeps matter P-9. Link A-104 to A-205 only after both identities are confirmed. |

A person opening January's email should now see the outcome, source and next hearing. Someone searching the permit sees the complete chain. A person browsing Water sees this decision alongside other projects without mixing their votes. A correction to V-1 triggers review of the reaction and recap while leaving A-205's identity intact.

## 10. Staff experience and public integration

### Existing Command Center, small additions

| Location | Proposed addition | Safeguard |
| --- | --- | --- |
| Meetings | Follow-up count with filters for awaiting minutes, unmatched, disputed, ready and overdue. Offer “Export matching index” and “Observer sheet”. | Keep the existing default and current-week controls. Older unresolved work cannot disappear at Monday rollover. |
| Meeting detail | “Add note”, “Review results” and a list of processed items with copyable codes and official numbers | Preselect the sitting. Show aliases and identity conflicts before confirmation. |
| Weekly JSON screen | Separate “Import minutes or notes” path with file-type recognition, schema version, subject dates and preview | Reject a follow-up file in the old parser with a clear destination. No publication by upload. |
| Follow-up preview | Group by sitting and item. Separate exact matches, uncertain links, unmatched rows, conflicting sources and unchanged replays. | Let staff save independent reviewed rows. Never bury blocked dependent rows in a success count. |
| Public preview | Show signed-out wording, visibility reasons, old email link, next item and affected actions | Render diagnostics separately. No internal explanation leaks into public output. |
| Content editor | Review the structured decision and supporting evidence alongside optional public analysis | Require a second reviewer for disputed results, individual voting attribution or organizational statements when staff policy calls for it. |
| Import history | Download receipt, reopen unresolved rows, inspect revisions and request a safe undo | Distinguish the source document, batch, public revision and human correction. |

On mobile, one item opens with a short identity header, proposed link and source excerpt. A second disclosure holds comparisons and history. Preserve unsaved text across validation errors. Use text labels, visible keyboard focus, large touch targets and announced save results. Avoid a spreadsheet-width matching interface. No new dashboard or forced account system for residents.

### What can appear publicly

- **Original meeting and email link.** Keep the approved original text and stable anchor. Add a distinct verified result, source, decision date, correction notice when relevant and next confirmed step. A withdrawn private item must not be reconstructed from an outcome.
- **Homepage.** Keep the four marked upcoming sittings intact. Use the Phase 2.5 “What happened” proposal for up to two verified recent decisions. Order by the actual decision date. A document upload today does not make a six-month-old vote recent.
- **Issue and municipality hubs.** Inherit the appearance's effective place and approved topics. Show one outcome per current motion revision under the correct appearance. Deduplicate a grouped motion without losing its covered items. Keep counts and pagination predictable.
- **Weekly email.** Generate an editable recap from approved facts and public analysis only. Include an original-item link and source. A staff member approves any redistribution. For an already-sent error, correct the web destination and queue an editorial decision about a correction email.
- **Actions.** A verified final result ends an item-specific request when its dependency is explicit. A continuation closes the old hearing's instructions. A new date requires a fresh verified ask. Independent issue campaigns and unrelated motions remain open under their own eligibility rules.
- **Electoral record.** Retain evidence and dated seat references for a future accountability page. Never infer an endorsement, score, candidate position or individual vote from a meeting summary.

### Privacy and authority

Internal notes default to private. A requested public flag is not consent or verification. Use distinct capabilities for submitting evidence, resolving identities, verifying official facts and approving SCCA statements. Validate each target record and restrict index exports. Do not expose notes in public REST responses, feeds, search, attachment pages, sitemaps, page source, logs or ordinary media URLs. Keep raw private documents outside publicly served uploads.

Minimize personal information, particularly names and contacts of residents giving public comment. Define a retention owner, restricted access, review interval and disposal policy before storing private files. Store public source links and small evidence locators where practical. Review the destination and retention terms before sending any nonpublic document to an external model. No confidential notes or personally identifying submissions belong in GitHub.

## 11. Delivery sequence and acceptance gates

| Step | Owner and work | Exit evidence |
| --- | --- | --- |
| 0. Inventory | Site maintainer exports counts of existing bodies, meetings, item keys, missing numbers, aliases and duplicate candidates. Weekly editor chooses one city and one county pilot. | Read-only discrepancy report, snapshot and agreed code register. No rewrites. |
| 1. Paper rehearsal | Weekly editor processes a normal agenda and a renumbered one. A second person independently matches the minutes with and without the index. | List every disagreement, why it happened and whether the rule or source needs improvement. |
| 2. Identity foundation | Site Core maintainer proposes permanent IDs, crosswalk, merge history, indexed lookup, export and restore workflow. | Dry-run legacy backfill, inspect collisions, approve only unambiguous mappings, then verify replay and old links. |
| 3. Private notes | Add prefilled entry, meeting-only notes, search and unresolved queue. | An observer records a useful note on a phone without needing a file or official minutes. Public output remains unchanged. |
| 4. Follow-up import | Add separate schema review, matching preview, source comparison, receipts and undo. | Rehearse mixed sources, corrected minutes, stale previews and duplicate files. Zero automatic publication. |
| 5. Review and publication | Add evidence review, disposition, reaction approval, original anchor, public projections and recap. | One verified outcome updates every approved surface. A disputed note cannot change a verified decision by itself. |
| 6. Two-cycle pilot | Editors compare one routine cycle and one difficult cycle. Include an old meeting whose minutes appear late. | Report wrong links, unlinked rows, staff time, source gaps, correction reliability and the next decision. |
| 7. Optional discovery | Only after reliable manual reconciliation, assess agency-specific feeds, supported document APIs, accessible official pages or manual watch lists. | A detected file creates a private candidate with provenance. A changed URL or failed check never establishes that minutes are absent. |

For future discovery, prioritize known official sources by body. Store the last successful check, document identity, source revision, last error and next review. Stop repeated failures from generating duplicate tasks. Ensure a manual upload works during an outage. Assess scanned PDFs, accessibility, source terms and maintenance burden agency by agency. Use the existing weekly workflow until the follow-up path is specifically built and verified.

### Test matrix

All tests below are **NOT TESTED**. Use synthetic or properly authorized redacted documents on a disposable installation. Record the build, source revision, expected IDs, actual IDs, approval state, signed-out result and reviewer. Repeat with the legacy importer and new functionality disabled.

| ID | Exercise | Required result |
| --- | --- | --- |
| I01 | Same number, date and jurisdiction, different bodies | Separate identities and no cross-body vote |
| I02 | Regular and special meetings, then two regular sessions | Separate occurrences. Missing session yields a choice when ambiguous |
| I03 | Original and amended agenda with changed number | Same reviewed appearance, both codes resolve, audit preserved |
| I04 | Same title for unrelated projects or reused number after amendment | No unattended merge. Conflicting code held |
| I05 | Unnumbered, decimal, repeated section and grouped entries | No collapse of distinct items or loss of original locators |
| I06 | Correction of date versus genuinely rescheduled hearing | Evidence determines alias or new appearance. Old links remain intelligible |
| I07 | Continued item returns under different body | New appearance and decision authority, same verified matter chain |
| I08 | Restore, reimport and simultaneous acceptance | IDs survive restore. Only one active mapping per unique identity |
| F01 | Weekly JSON from the current release plus an event fragment | Original validation, draft counts and demo protections unchanged |
| F02 | Minutes approved next month and notes without meeting ID | Resolve the subject date. Leave insufficient evidence pending |
| F03 | Minutes before agenda, partial packet and unmatched item | Queue survives rollover. Later matching never silently publishes |
| F04 | Same package twice, changed same revision and later correction | No duplicate records, conflict on changed replay, traceable supersession |
| F05 | Unsupported schema, malformed counts, invalid refs and oversized input | Clear errors before writes. No misleading success receipt |
| F06 | Stale index, simultaneous editor change and interrupted save | Revalidate, protect manual work, report partial state and recover safely |
| D01 | Motion to continue carries, project still pending | Display continued. No project approval or transferred action |
| D02 | Amendment passes and final motion fails | Both motions retained, final disposition independently verified |
| D03 | Consent group with pulled item and separate motion | Only verified members inherit the group decision |
| D04 | Tally conflicts with names or voice vote lacks individual roll call | No invented member votes. Hold the unsupported claim |
| D05 | Notes disagree with approved minutes or an official correction | Human comparison, correction history and reaction re-review |
| D06 | Minutes omit an agenda item | Pending gap, never an inferred rejection or no-action result |
| D07 | One statement relates to a matter rather than a particular hearing | Stored at the correct level without creating a fabricated appearance |
| P01 | Private note, reaction request and unapproved parent contain distinct sentinel text | No sentinel appears on public pages, exports for outsiders, feeds or search |
| P02 | Publish, correct, withdraw and revisit a saved email anchor | Same destination, current safe result, no stale actionable link |
| P03 | One final outcome among six items and multiple issue tags | Only the relevant action closes. Other items, meeting counts and filters survive |
| P04 | Roll back a source with later edits and approved dependent decisions | Unsafe removal blocked. Reviewed repair available |
| P05 | Phone, keyboard, no scripts, long codes and stale cached results | Complete review and public lookup without inaccessible controls or mixed scopes |
| P06 | Generate next week's recap twice after an update | One current entry per decision, correct date and evidence, no private text or automatic send |

### What to measure before expanding

Track the number of appearances processed, exact and alias candidates, manual decisions, unresolved rows, false matches found during independent review, time per meeting, age of pending evidence and corrections reaching every surface. Report the denominator and distinguish “matched to an item” from “verified for publication”. A high match rate is dangerous if it hides an incorrect attribution.

**Suggested release gates:** zero known wrong-item or wrong-body links, zero public leaks, every published factual claim backed by a retrievable source and locator, no duplicate rows on replay, successful rollback rehearsal and no regression in the existing place/issue fixture. If the workload is excessive, narrow coverage before automating judgment.

## 12. Decisions to carry into the implementation review

| Question | Recommended starting decision |
| --- | --- |
| Who owns identity? | Site Core allocates permanent IDs and approved aliases. Producers copy available references and submit clues. |
| How much to inventory? | Start with every item actually processed, including unpromoted drafts. Record coverage honestly. Pilot full-agenda inventory for one body before expanding. |
| What can be done before minutes? | Capture private observations, questions and reactions. Publish verified facts from an adequate official source after staff review. No automatic vote from notes. |
| How many new upload formats? | One separate follow-up input for minutes, notes and corrections. Keep the agenda format intact. Provide a matching index and receipt as outputs. |
| What comes first? | A paper rehearsal using two agendas, one revision, observer notes and later minutes. Verify matching rules before building any document collector. |
| When is a record complete? | A verified disposition or explicit unresolved status, evidence trail, next-step review and safe public state. A continuing matter may remain open across many completed appearances. |

**First demonstration to request from the implementation team:** enter one agenda item, amend its number, submit a note using the old code, attach minutes using the new number, verify that the motion was a continuation, link the next hearing and open the original newsletter link. Repeat the import and show that no duplicate decision was created. That journey exercises the entire design.


## Phase 2.5 preparatory kickoff · December 28, 2026

See [52 · source-to-editor rehearsal](52-phase-2-5-kickoff.md). User directed beginning Phase 2.5 alongside open stabilization work. Separate draft branch, no runtime activation. Offline fictional observation comparison is tested (10 cases); manual source and editorial rehearsal, gate review and all original runtime acceptance cases remain NOT TESTED. Current source revision deployed 9aa3667, release pair 0.4.0-alpha.1, Weekly JSON 0.1.0-draft, 0/7 sign-offs.
