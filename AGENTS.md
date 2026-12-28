# Project instructions for design and development agents

## Canonical Baseline · Start Here

**Read [00-canonical-baseline.md](docs/00-canonical-baseline.md) first.** It is the owner-approved single source of truth reconciling `docs/01`–`docs/49`. Where any older document or lower section conflicts with `docs/00-canonical-baseline.md`, **`docs/00-canonical-baseline.md` wins**.

Key locked decisions (see [00-canonical-baseline.md](docs/00-canonical-baseline.md) for full details):
- **Homepage & product:** **Preserve `main` / `0.4.0-alpha.1`'s live front-page layout** (reporting-first 3-column desktop opening band: Feature copy | Photo | `#local-finder`, followed by full-width `Meetings to Watch` and editorial bands). Do **NOT** revert it.
- **Meetings & workflow:** Keep the 4-meeting chronological homepage cap + full calendar/hub link; start with LLM companion JSON upload (`0.1.0-draft`), deferring automated scrapers until post-launch.
- **Architecture, type & imagery:** Permanent hybrid PHP theme (D05 block-theme retired); **Georgia** headlines + **system sans-serif** UI/body for launch (`Source Serif 4` + `Source Sans 3` optional post-launch); strict ban on AI-generated imagery **and no illustrations at all** (genuine SCCA/local photography only); remove `AccessiYes Accessibility Widget` before production cutover.
- **Command Center & hubs:** Keep the 6-tab Command Center (`Meetings`, `Public preview`, `Homepage`, `Campaigns`, `Coalitions`, `Add & edit content`, plus conditional `Staging setup` on staging only) + `Weekly JSON` uploader, Municipality + Issue Activity Hubs, Dynamic Campaigns Hub (`/campaigns/` + customizable `single-scca_issue.php`), and Coalitions Hub (`/resources/coalitions/`).
- **Phase 2.5 & branches:** **Defer ALL of Phase 2.5 (`docs/38`–`41`, `codex/phase-2-5-pilot`) and Phase 3/4 ([54-post-cutover-phase-3-4-blueprint.md](docs/54-post-cutover-phase-3-4-blueprint.md)) until after production cutover.** Review/merge `feature/dynamic-campaigns` (which descends from `reconcile/canonical-baseline` with the 12 clean G1 files, High/Medium fixes, and G0/G1 logs `docs/50`–`51`); follow G0–G6 → close P0 recovery → production cutover.

## Anti-Drift Check Valves (Mandatory for Every LLM Session)

1. **No Prepend-Stacking:** Never prepend new status banners onto older docs (`docs/01`–`49`). Update only `docs/00-canonical-baseline.md` (decisions/scope) and `HANDOFF.md` (live state).
2. **No Silent Pivots:** Never change a locked decision in `docs/00-canonical-baseline.md` §1 (layout, scope, schema, policy) without stopping to get explicit owner approval.
3. **One Active Track / Gate-Before-Next-Phase:** Do not start a new phase, schema version (`0.2.0-draft`), or speculative doc (`docs/55+`) while open P0s or current gates remain unsigned. (`docs/54` is the sole owner-approved post-cutover blueprint.)
4. **Verify-Reality-First:** Never copy deployment/version claims from older docs as fact. Tag every claim `VERIFIED LIVE`, `VERIFIED LOCAL`, or `UNVERIFIED` with commit hash and installed versions.
5. **Exact Vocabulary:** Use `Homepage Lead`, `Review Flag`, `Publish` / `Show in Hubs` / `Create Tag`, `Working Edition`, and `Command Center` (see `docs/00-canonical-baseline.md` §2). Never overload an existing term.
6. **Branch Hygiene:** One branch per active gate/task from `main`; never stack future-phase experiments on unmerged stabilization branches.
7. **5-Line Handoff:** Every handoff must state: (1) Goal served, (2) Any locked decision changed (`NO` unless owner-approved), (3) Verified vs. unverified checks, (4) Exact commit + `gomadr.com` installed versions, (5) Single next step.

## First task · Stabilize merged main before production cutover

**HOLD · 0 of 7 gates signed off on `main`.** Start with a verified private restore (G0), then prevent unintended writes and public exposure (G1), then complete G2–G6 and close P0 recovery items (preserving `main`'s approved front-page layout). Follow [00-canonical-baseline.md](docs/00-canonical-baseline.md), [47-phase-2-5-handoff.md](docs/47-phase-2-5-handoff.md), [48-integration-contracts.md](docs/48-integration-contracts.md), and [49-independent-assessment.md](docs/49-independent-assessment.md). The [full audit record](HANDOFF.md#full-audit-record-for-the-next-maintainer) covers A01–A28. All Phase 2.5 goals in documents 38–41 are **deferred until after production cutover**. This order supersedes earlier instructions below.

[PR #1](https://github.com/mattcallaway/new_scca_theme/pull/1) merged into main at [f86c301](https://github.com/mattcallaway/new_scca_theme/commit/f86c301dd3b53b183aa88dd78f8e02d0b0940d38) (`main` is at `2ed0051`). The release pair remains 0.4.0-alpha.1 with Weekly JSON 0.1.0-draft. Merge and documentation updates do not deploy WordPress.

## Required reading for every change and handoff

Read [00-canonical-baseline.md](docs/00-canonical-baseline.md), [technical map](docs/11-technical-map.md), [codebase map and maintenance contract](docs/42-codebase-map.md), [function index](docs/43-function-index.md), [vocabulary and flags](docs/44-vocabulary.md), [weekly field dictionary](docs/45-weekly-fields.md), [audit findings](docs/46-audit-findings.md), [gate record](docs/47-phase-2-5-handoff.md), [reader and writer contracts](docs/48-integration-contracts.md), [independent assessment](docs/49-independent-assessment.md), [G0 evidence](docs/50-g0-restore-evidence.md), and [G1 evidence](docs/51-g1-publication-containment.md) before planning, coding or handing off work.

Use the established terms and keys from [00-canonical-baseline.md](docs/00-canonical-baseline.md) §2 and [44-vocabulary.md](docs/44-vocabulary.md). Search for an existing owner before adding a helper, flag or synonym. Document new terms, aliases, functions, tests and behavior in the affected references in the same change. Mark proposals as future work until verified. **Repeat this requirement, the links, and the 5-Line Handoff Check in every successor handoff**, including replacements and summaries.

Development of the staging prototype is authorized under [00-canonical-baseline.md](docs/00-canonical-baseline.md). Keep production deployment, real transactions, server changes and migration separate. Exclude private uploads, backups and credentials from Git.
Read in order:
1. [README.md](README.md) for project goals and status.
2. [DESIGN.md](DESIGN.md) for the SCCA design contract, deliberate visual vocabulary and prohibited generic defaults.
3. [Current-site audit](docs/01-current-site-audit.md) and [information architecture](docs/02-information-architecture.md) for evidence and user tasks.
4. [Experience design](docs/03-experience-design.md), [technical architecture](docs/04-technical-architecture.md) and [roadmap](docs/05-roadmap-and-decisions.md) for scope and constraints.
5. [Organizing hub and action modules](docs/07-organizing-hub-and-action-modules.md) for historical organizing-hub context (subordinate to [00-canonical-baseline.md](docs/00-canonical-baseline.md) §1 where layout or framing differs).
6. [Design research and review gate](docs/06-design-research-and-review.md) before preparing or reviewing visual work.
7. [WordPress Command Center](docs/09-wordpress-command-center.md) for staff editing and import review. Preserve field corrections and separate public annotations from internal notes.
8. [Mobile-first design](docs/10-mobile-first.md) for every public and administrative task. Start on a phone and verify wider layouts and external handoffs.
9. [Brand and language plan](docs/12-brand-and-language-plan.md) for contemporary environmental advocacy and English-only first release. Plan for future Spanish support without implementing it.

## Core design instructions (do not override casually)

- Design an original information- and action-first organizing hub using approved SCCA brand and genuine local assets. Avoid generic AI-produced layouts: redundant labels/copy, enormous centered slogan heroes, identical icon cards, gratuitous rounded boxes, gradients, glass, glow, decorative animation and fake statistics. Use typography, alignment, editorial rules and purposeful spacing.
- Make weekly selected agenda items, current issue campaigns, coalition initiatives and events first-class reusable records. Staff must be able to promote eligible records without code or duplication. Keep verified membership/donation routes easy to find, use approved EveryAction bindings and hosted fallbacks, and honor expiration/cancellation across every module. Preserve the approved reporting-first 3-column opening band in [00-canonical-baseline.md](docs/00-canonical-baseline.md).
- Before any page, identify the visitor's main task, real content and information hierarchy. Sketch two genuinely different layouts. Explain the specific SCCA connection and which real assets are needed. Do not jump from a vague prompt to code.
- Use the project's own reviewed design tokens. Launch typography (Georgia + system sans) and genuine-photography-only rules are locked in [00-canonical-baseline.md](docs/00-canonical-baseline.md); other color/spacing values in DESIGN.md are provisional until approved. Read approved decisions before changing them; log and explain any exception or change. Use visual references for principles, not as layouts/assets to copy.
- Keep necessary context, dates, source links, instructions, error states, statuses and accessibility labels. Cut empty text, not relevant information.
- Never invent public positions, sources, results, deadlines, images of real events, quotes, numbers, logos, supporters or testimonials. Preserve dated context, correctly attribute facts and positions. Draft copy needs authorized review.
- Plan responsive and accessible behavior from the outset. Verify real content with long headlines, missing images, archived/expired/canceled states, empty results and keyboard/mobile interactions. Test and report PASS / NEEDS FIX / NOT TESTED with evidence. Do not claim a rendered test you have not performed.
- Preserve existing routes and trusted donation/membership/RSVP/calendar workflows. Do not blindly add a new library, UI kit, animation package, accessibility overlay, external design skill or headless stack. Verify necessity, security, maintenance, rights and compatibility before proposing dependencies; install only when authorized.
- Keep private administrative data, credentials, CRM records, internal political strategy and private materials out of this public repository. No live member or voter data in examples or fixtures.
- Update relevant Markdown and decision register when findings change. Use Git to document progress when authorized; distinguish production changes from planning docs. Do not hide limitations. Review sources, preserve prior evidence, and never invent a successful commit.

## Review output

Each later visual proposal must state: task, content hierarchy, design contract conformance, real assets, mobile order, edge cases, contrast/keyboard considerations, rejected defaults, any deliberate exception and next decision. A later build must also include rendered evidence, source-integrity and functional tests, integration safety and QA results. No “looks premium” acceptance criterion.

## Staging content policy
Clearly labeled synthetic/demo records and Lorem ipsum placeholders are **allowed on approved staging (`gomadr.com`) and local dev** for layout review and G1/G2 testing, under strict guardrails: **opt-in only (off by default)**, **excluded from production ZIPs**, and **real outbound forms/emails suppressed**. Prefer real content immediately when available and keep the weekly calendar accessible. Never present invented dates, agencies, positions, events, donation targets or calls to action as real SCCA content. Use `tools/staging-theme.py` with the test hostname and a separate ZIP destination. Never deploy a preview ZIP to production. Check that any public release contains no `staging-preview.php` or starter writer and disable preview/demo settings before cutover.
