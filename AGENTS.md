# Project instructions for design and development agents

## First task · Stabilize merged main before Phase 2.5

**HOLD · 0 of 7 gates signed off.** Start with a verified private restore, then prevent unintended writes and public exposure. Follow the [Phase 2.5 handoff and benchmarks](docs/47-phase-2-5-handoff.md) and [integration contracts](docs/48-integration-contracts.md). The [full audit record](HANDOFF.md#full-audit-record-for-the-next-maintainer) covers A01–A28. Original Phase 2.5 goals in documents 39–41 are **future work**. This order supersedes earlier instructions below.

[PR #1](https://github.com/mattcallaway/new_scca_theme/pull/1) merged into main at [f86c301](https://github.com/mattcallaway/new_scca_theme/commit/f86c301dd3b53b183aa88dd78f8e02d0b0940d38). The release pair remains 0.4.0-alpha.1 with Weekly JSON 0.1.0-draft. Merge and documentation updates do not deploy WordPress.

## User-directed preparatory Phase 2.5 track · December 28

[52 · kickoff](docs/52-phase-2-5-kickoff.md). The user directed beginning Phase 2.5 and recording all G1 gaps. Separate draft branch allows planning, fictional editorial rehearsal, user-directed manual read-only official-source observations and offline tests only while runtime activation remains held; no gate sign-off inferred. Do not add public or durable readers/writers, change the installed pair, fetch live sources automatically, send provider traffic or merge/deploy based on a fixture pass. See [53 · pilot checkpoint](docs/53-phase-2-5-live-source-review.md) for the evidence and resume steps. Continue G0–G6 independently; all 28 dispositions, current revision and wire version carry forward.

## Required reading for every change and handoff

Read the [technical map](docs/11-technical-map.md), [codebase map and maintenance contract](docs/42-codebase-map.md), [function index](docs/43-function-index.md), [vocabulary and flags](docs/44-vocabulary.md), [weekly field dictionary](docs/45-weekly-fields.md), [audit findings](docs/46-audit-findings.md), [gate record](docs/47-phase-2-5-handoff.md) and [reader and writer contracts](docs/48-integration-contracts.md) before planning, coding or handing off work.

Use the established terms and keys. Search for an existing owner before adding a helper, flag or synonym. Document new terms, aliases, functions, tests and behavior in the affected references in the same change. Mark proposals as future work until verified. **Repeat this requirement and the links in every successor handoff**, including replacements and summaries. Carry forward the revision, release pair, schema version, all finding dispositions, gate statuses, verification gaps and next check.

Development of the staging prototype is authorized. See [current scope](docs/13-staging-0.1.0.md). Keep production deployment, real transactions, server changes and migration separate. Exclude private uploads, backups and credentials from Git.
Read in order:
1. [README.md](README.md) for project goals and status.
2. [DESIGN.md](DESIGN.md) for the SCCA design contract, deliberate visual vocabulary and prohibited generic defaults.
3. [Current-site audit](docs/01-current-site-audit.md) and [information architecture](docs/02-information-architecture.md) for evidence and user tasks.
4. [Experience design](docs/03-experience-design.md), [technical architecture](docs/04-technical-architecture.md) and [roadmap](docs/05-roadmap-and-decisions.md) for scope and constraints.
5. [Organizing hub and action modules](docs/07-organizing-hub-and-action-modules.md) for the user-directed organizing purpose, placement rules and workflows; this supersedes publication-first framing.
6. [Design research and review gate](docs/06-design-research-and-review.md) before preparing or reviewing visual work.
7. [WordPress Command Center](docs/09-wordpress-command-center.md) for staff editing and import review. Preserve field corrections and separate public annotations from internal notes.
8. [Mobile-first design](docs/10-mobile-first.md) for every public and administrative task. Start on a phone and verify wider layouts and external handoffs.
9. [Brand and language plan](docs/12-brand-and-language-plan.md) for contemporary environmental advocacy and English-only first release. Plan for future Spanish support without implementing it.

## Core design instructions (do not override casually)

- Design an original information- and action-first organizing hub using approved SCCA brand and genuine local assets. Avoid generic AI-produced layouts: redundant labels/copy, enormous centered slogan heroes, identical icon cards, gratuitous rounded boxes, gradients, glass, glow, decorative animation and fake statistics. Use typography, alignment, editorial rules and purposeful spacing.
- Make weekly selected agenda items, current issue campaigns, coalition initiatives and events first-class reusable records. Staff must be able to promote eligible records without code or duplication. Keep verified membership/donation routes easy to find, use approved EveryAction bindings and hosted fallbacks, and honor expiration/cancellation across every module. Do not make news the primary site structure.
- Before any page, identify the visitor's main task, real content and information hierarchy. Sketch two genuinely different layouts. Explain the specific SCCA connection and which real assets are needed. Do not jump from a vague prompt to code.
- Use the project's own reviewed design tokens. Values in DESIGN.md are provisional until approved. Read approved decisions before changing them; log and explain any exception or change. Use visual references for principles, not as layouts/assets to copy.
- Keep necessary context, dates, source links, instructions, error states, statuses and accessibility labels. Cut empty text, not relevant information.
- Never invent public positions, sources, results, deadlines, images of real events, quotes, numbers, logos, supporters or testimonials. Preserve dated context, correctly attribute facts and positions. Draft copy needs authorized review.
- Plan responsive and accessible behavior from the outset. Verify real content with long headlines, missing images, archived/expired/canceled states, empty results and keyboard/mobile interactions. Test and report PASS / NEEDS FIX / NOT TESTED with evidence. Do not claim a rendered test you have not performed.
- Preserve existing routes and trusted donation/membership/RSVP/calendar workflows. Do not blindly add a new library, UI kit, animation package, accessibility overlay, external design skill or headless stack. Verify necessity, security, maintenance, rights and compatibility before proposing dependencies; install only when authorized.
- Keep private administrative data, credentials, CRM records, internal political strategy and private materials out of this public repository. No live member or voter data in examples or fixtures.
- Update relevant Markdown and decision register when findings change. Use Git to document progress when authorized; distinguish production changes from planning docs. Do not hide limitations. Review sources, preserve prior evidence, and never invent a successful commit.

## Review output

Each later visual proposal must state: task, content hierarchy, design contract conformance, real assets, mobile order, edge cases, contrast/keyboard considerations, rejected defaults, any deliberate exception and next decision. A later build must also include rendered evidence, source-integrity and functional tests, integration safety and QA results. No “looks premium” acceptance criterion.

## Staging content policy
On the testing server, fill empty editorial areas with visibly identified Lorem ipsum placeholders so reviewers can judge layout and density. This includes Meetings to Watch when no upcoming staff selections exist, lead stories, participation, history and empty content areas. Prefer real content immediately when available. Keep the weekly calendar accessible. Never invent dates, agencies, positions, events, donation targets or calls to action. Database-backed synthetic fixtures may be activated and shown on the explicitly approved gomadr.com testing server with matching home and site hosts, or on a matching local loopback test installation. Keep them clearly fictional, and never attach live participation or provider forms. Never publish synthetic fixtures on any unapproved or mismatched host. The visual placeholder switch is independent. Do not change real record assignments to test demos. Use tools/staging-theme.py with the test hostname and a separate ZIP destination. Never deploy a preview ZIP to production. Check the public release contains no staging-preview.php and disable preview settings before cutover.
