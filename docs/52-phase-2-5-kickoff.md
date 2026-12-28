# 52 | Phase 2.5 kickoff — source-to-editor rehearsal

December 28, 2026 · **Preparatory development started** at the user's direction. Separate branch `codex/phase-2-5-pilot` descends from the G1 closeout ledger in PR #8, documentation commit b539bc40290f602490c38040585b1d557ffdf0ca. Actual gomadr.com application **9aa3667**, paired Site Core and theme **0.4.0-alpha.1**, strict Weekly JSON **0.1.0-draft**. G1 remains NEEDS FIX, 0/7 gates signed off; all 28 audit dispositions must carry forward. This branch is a draft, not a new installed release. No WP hooks, DB writes, schema/metadata changes, cron, live network collection, public readers, new routes, provider transactions or production migration. Labeled synthetic examples may be public on approved gomadr.com; this experiment is an offline engineering tool so the existing staging application is unchanged. Activation remains gated independently.

## Required reading and ownership

Read [11 technical map](11-technical-map.md), [42 codebase/maintenance contract](42-codebase-map.md), [43 function index](43-function-index.md), [44 vocabulary/flags](44-vocabulary.md), [45 weekly field dictionary](45-weekly-fields.md), [46 audit findings](46-audit-findings.md), [47 gate record](47-phase-2-5-handoff.md), [48 integration contracts](48-integration-contracts.md), [51 G1 evidence](51-g1-publication-containment.md) and [HANDOFF](../HANDOFF.md#full-audit-record-for-the-next-maintainer). Reuse established terms; document new terms, aliases, functions and tests in the references. Repeat these links, source revision, release pair, wire version, finding and gate statuses, gaps and next step in each successor handoff. Original acceptance matrices in [39](39-phase-2-5-organizing-and-civic-participation.md), [40](40-phase-2-5-agenda-minutes-notes-and-decisions.md), [41](41-phase-2-5-priority-deadlines-and-discovery.md) remain intact.

## 1. Start with one repeatable loop, not another public page

The most valuable unit is a staff-reviewed **appearance**, the agenda item at a particular sitting. One source may report a meeting, another the packet, another the minutes. None automatically carries a reliable editorial judgement. An appearance belongs to a meeting and can reference an issue tag, a future matter and motions; do not store every appearance as its own campaign or identify a matter by a generic title. The public can arrive through the weekly email, homepage, filter or historical URL and should see exactly the same reviewed facts with appropriate placement and eligible next actions. Staff should see outstanding work, not a second collection of copied meeting records.

First limited pilot: a city council and one county governing body, chosen after staff compare official notices; use the existing historical source registry in [26](26-meeting-sources.md) and [28](28-weekly-edition.md). Suggested starting discovery, **not certified feeds or live availability**:

| Coverage to establish | Existing recorded discovery path | Compare manually | Missing evidence |
| --- | --- | --- | --- |
| Santa Rosa council | https://www.srcity.org/1322/City-Council and https://santa-rosa.legistar.com/Calendar.aspx | Calendar vs official detail, staff report, corrected packet, special meeting; alternate postings | Current 2026/2027 window, IDs, packet updates, actual comment methods, staff owner |
| Sonoma County Board of Supervisors | https://sonoma-county.legistar.com/Calendar.aspx | Same sitting in notice, agenda, minutes; distinguish other county bodies and local city | Current year boundaries, native ID namespace, times, official records and source owner |
| Later cross-provider control | Historical Granicus and manual URLs in 26/28 | Compare Rohnert Park or Windsor official index vs RSS view | Feed availability, date/time semantics, row bounds, independent current verification |

Never assume year edits or RSS availability. The old two Legistar URLs scoped to 2025 and historical midnight pattern are documented risks, not verified present deficiencies. Complete the two-body worksheet independently before comparing a collector's output. For each source: agency, body, channel and native identity namespace, canonical official page, calendar/agenda, optional feed, backup notice, check date/range, observed vs interpreted date and original text, last manual verification, cadence owner, review due, accessibility and failure handling. Do not store private staff contact details or actual strategy in this public repo.

## 2. First executable increment: offline observation reconciliation

`experiments/phase-2-5/rehearse.py` is a deliberately nonintegrated function experiment. It receives fictional, precollected observation pairs and per-source collection results. It **returns only private review task suggestions**. There is no disk write, external call, WordPress import or public projection. An observation's temporary key (reviewed source namespace, native ID) is NOT the permanent meeting/appearance ID proposed in 40, not an existing importer key and not a new WP field. For different providers, equal IDs or titles never merge. Identical duplicates are ignored, conflicting duplicate observations held for source review. Sorted results are deterministic.

| Change in fictional source | Reviewer sees | What it must never do |
| --- | --- | --- |
| New observation with valid namespace | verify_source | Create/publish a meeting automatically |
| Same ID and same values, repeated/reordered rows | No change tasks for successful sources | Duplicate records or alerts for the identical comparison |
| Same detail/agenda URL but changed document hash | correct_record (agenda_sha256) | Assume a unchanged link means unchanged packet |
| New day, time or title | correct_record for changed observed fields | Retarget an old email or assign midnight without evidence |
| Listing disappearance | verify_source (missing_from_listing) | Cancel or withdraw the meeting automatically |
| Explicit changed status, e.g. cancelled | correct_record (status) | Automatically accept status, publish it, or keep stale guidance |
| Source failed or unchecked | verify_source for source | Interpret unread source as no meetings or mark coverage complete |
| Conflicting duplicate ID | verify_source (conflicting_native_id) | Decide which sitting exists without review |
| Unknown source | Error / registration required | Follow unreviewed endpoint or merge on title |

The prototype introduces temporary fixture data `source`, `native_id`, `body`, `date`, `start_time`, `title`, `status`, `agenda_url`, `agenda_sha256`; these are not the weekly JSON contract or stored keys. Checks map source to fictional collection result `read`, `failed`, `unchecked`; read does NOT imply coverage or staff review. Output is ordered tuples (source, native ID or empty, next_task, observed reason), using proposed task names verify_source and correct_record from 41. The comparison is in-memory and deterministic but not a durable deduplication, cross-source matcher, parser, coverage validator, deadline evaluator or public safety layer. It has no identity register, content extractor, fingerprint validation, temporal validation or server authorization. Those require separate design and implementation after gate review. Raw observations from a real collector must be treated as untrusted; the experiment accepts only built-in fictional inputs in the provided test suite.

### Evidence

On December 28, Python standard-library unittest in the local shell (3.12), `PYTHONDONTWRITEBYTECODE=1 python3 -m unittest discover -s experiments/phase-2-5 -v`. All **10** cases passed: namespace collision, replay/reorder, packet change, corrected date, unknown time, disappearance vs cancellation, failed/unchecked source containment, duplicate identity conflict, unregistered source rejection, immutable inputs/stable summary. No site, local WP or live source was contacted by this exercise. Tests are fixture unit checks, **not** A02/G2/Phase 2.5 B01–Bxx sign-offs. Current release packager scopes only the theme and plugin; it cannot include the experiment. Re-run clean ZIP/staging checks before any eventual build. Generated bytecode excluded.

## 3. Paper rehearsal across two weekly cycles (fictional, not a publication)

No real meeting, issue, position, contact, date or agency instruction is asserted below. Choose actual approved sources and staff before using the workflow. The two fixtures are deliberately from separate source namespaces with overlapping fictional native number 123. Staff compare against independent official readings.

| Event | Private Command Center work | What the editor may deliberately publish |
| --- | --- | --- |
| Week A: listing seen; packet still pending | verify_source; keep coverage pending with next check, no default time | Verified calendar fact only if current controls permit |
| Week A: agenda published, proposal affecting fictional creek | Confirm appearance, official number and authority; suggest priority, reason and review target per 41; staff separately review tags, facts, participation and public placement | Draft existing 0.1.0-draft file limited to supported fields. If approved, publish eligible agenda item under its stable meeting anchor; include factual Issue Summary and Why it matters in weekly section 3 |
| Before export: revised packet at same URL and corrected time | correct_record, reread prose; do not overwrite staff correction; compare two official notices. Invalidate affected unsent draft/export after actual feature exists. | Deliberate reviewed correction, retain stable ID/anchor; no invented or stale ask. Keep calendar inclusive of verified ordinary meetings. |
| Meeting occurs; observer notes that item may be continued | Private notes only; check_minutes/verify_outcome; independent task ownership and due date, not resident cutoff | No unsupported result; pending review if editorially approved |
| Week B: minutes verify continuance and next body's recommendation | Match to original appearance by authority/official locators; record distinct new appearance and matter link as proposed in 40; staff verifies result, evidence and correction separately | Once future approved read path exists, public historical outcome at original anchor plus eligible next step; no duplicate "new meeting" from outcome |
| Week B: alternate source failed/old listing rolls out | Coverage partial/unknown; review source separately, do not infer cancellation, recheck unresolved outcome | Publish only verified content; state scope, do not let missing feed silently imply whole-county coverage |

The weekly email has five sections described in 28; the current section 3 companion file is draft-first and strict. Do not add proposed triage fields or follow-up evidence to version 0.1.0-draft. Staff edits (and existing `_scca_mtw_priority=review` flag) are separate from proposed organizing priority, staff task due time, public method cutoff, placement and public approval. EveryAction remains the message sender and provider; no CRM data, auto-sends or live signup. The site is a living destination; an exported email revision stays historical. Initial pilot must demonstrate corrections without altering a sent snapshot. Do not synthesize a real link, date or position.

## 4. Integration sequence and proposed acceptance

| Slice | Owner and dependency | Acceptance / status |
| --- | --- | --- |
| 0 — Stabilization (parallel gated stream) | Release maintainer, G0–G6; [51](51-g1-publication-containment.md) | 0/7 signed off, G1 residual proof outstanding. Do not activate new features. |
| 1a — offline evidence rehearsal | Source/editorial maintainer | 10 fixture tests PASS; no durable state. This is the only executable increment currently added. |
| 1b — independent manual two-body coverage worksheet | Weekly editor + site owner | NOT TESTED; confirm authoritative sources, native namespaces, alternate/manual route, upcoming and archived meeting evidence, permission/scope/source owner. No live scraping in this increment. |
| 1c — first complete manual editorial journey | Weekly editor, partner and authority reviewer | NOT TESTED; one item across revision, cancellation or continuance, minutes and subsequent appearance; trace old email anchor, compare draft section 3, confirm no hidden credit/closed links. |
| 2a — ingestion after gate review | Import maintainer; G2/G5 prerequisites | NOT TESTED; reviewed source-collection adapter outside page rendering; allowlisted HTTPS, validate redirects/IP/content type, conditional GET, size & time bounds, per-host stagger/backoff, no arbitrary crawl, manual retry. Compare official calendar, RSS if available, detail and packet. Queue suggestions; never write/publish imported facts automatically. |
| 2b — matching and review | Core/desk; G2, G3 and G4 | NOT TESTED; one authority for stable meeting and appearance identity, alias/ambiguity review, complete preview, corrections, journal and undo. Test three replays, conflicting IDs, cancelled/held, revision, incomplete, stale editors. |
| 3 — contacts and decision outcome | Core/editor; G1 and G3; 39/40 | NOT TESTED; private-only notes and source evidence, approved projection with purpose, cutoff, effective status and parent, original anchor and subsequent appearance; fail closed on uncertainty. |
| 4 — prioritized queue and public website improvements | Desk/theme; G1–G6, 41 | NOT TESTED; one workflow for staff next task, independent rating and deadlines; homepage stays four chronological marked meetings and full calendar, preserve scope and routes. Compare mobile approaches A/B in 39; outcomes separate from upcoming count. |
| 5 — email and two-cycle pilot | Editor + EveryAction owner | NOT TESTED; optional copy-ready five sections, versioned export and human confirmation, no CRM writes or sends. Compare dense/quiet/corrected cycles and staff minutes, missed meetings, duplicate notices, wrong body/time, revision detection delay and broken routes. |

### Why not cron immediately?

Cron may check observations, never dictate editorial truth. Document 26 proposes daily calendar reconciliation over -7/+35 Pacific days, six-hour change feed checks, and more frequent promoted-meeting rechecks within 48 hours only if provider rules and limits permit. Those are hypotheses, not enabled schedules. Start manual and offline evidence, then shadow collection with bounded, monitored scheduler; independent review of missed specials, year boundary, outages, feed row caps and conflicting times. A source is not considered reviewed because its job returned HTTP 200. Failing sources remain on a manual checklist; no automatic publish, recurrence-derived meeting or deletion. Keep old calendar and verified weekly process until dual-run proves identity and coverage and release maintainer authorizes cutover.

## 5. Decisions, dead ends and next work

- Rejected: title/date-only matching across agencies; native ID alone across providers; empty listing as cancellation; feed HTTP success as coverage; cron publishing straight into WordPress; adding triage to strict current JSON; automatically generating actions or stances from agenda content; copying private notes/partner strategy or raw source PDFs into Git. Each trades a little immediate automation for long-term safety, continuity and reviewability.
- Scope choice: first prototype targets observation review rather than a new directory or public outcome feed, because source ownership and reliable revision history underpin every later feature. No Phase 2.5 runtime features or actual agency integration are implemented by this branch.
- Open decisions: exact city and county bodies; staff owners and backup process; official endpoints current/next year and whether RSS is complete; staff correction authority, source retention, actual scheduler and cache; minimum editorial proof for public outcomes or time-sensitive routes. User does not need to provide extra data to run fixture tests. Before first real collection, the maintainer must review the source worksheet and stabilized integration boundaries.
- Next commit: create the independent manual worksheet for the two approved bodies using authoritative source comparisons, explicitly mark each source checked/failed/pending and compare the full agenda index to the draft weekly coverage; then refine observation format and replay cases from the evidence without changing existing uploader. Continue outstanding G1 checks through PR #8 separately. No merge, deployment or release activation before gate decision.

## December 28, 2026 · Phase 2.5 pilot checkpoint

Successor: [53 live source review](53-phase-2-5-live-source-review.md). Manual checks now observed these two providers and seven RSS IDs; the earlier discovery-only assessment is superseded by the dated evidence, not by a certified feed. Offline workbench added; runtime hold unchanged.
