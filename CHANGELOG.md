# Changelog

## Merged `main` · G0–G5 Verification, Weekly JSON Extractor, Coalitions Hub & Code Audit Fixes · December 29, 2026

- **Merged `feature/dynamic-campaigns` (descending from `reconcile/canonical-baseline`) into `main`.** All **28/28 audit findings** now have evidenced code fixes or owner-approved policy dispositions (`A21`–`A23` confirmed keep-current-behavior).
- **Weekly JSON Playbook & Local Extractor:** Rewrote [docs/30-edition-import.md](docs/30-edition-import.md) into the authoritative Weekly JSON creation, 3-tier HTML-to-JSON handling, import/revision, and `MTWBuilder` code-integration guide; added zero-dependency [tools/mtw-extract.py](tools/mtw-extract.py) and [tests/check-mtw-extract.py](tests/check-mtw-extract.py); added UTF-8 BOM resilience to `scca_mtw_parse()`.
- **G2 Rehearsal & G5 Scale Benchmark (`A05`):** Added [tests/check-g2-rehearsal.php](tests/check-g2-rehearsal.php) (23/23 PASS including `30m`/`80i` max-scale and real `Dec 7` → `Dec 7 REVISED` correction) and [tests/check-g5-benchmark.php](tests/check-g5-benchmark.php) (`100`/`1k`/`10k` items). Added version-busted host-isolated transient cache (`scca_activity_bust()` + `scca_act_*`) and meeting-meta memoization in `activity.php`, cutting `10,000`-item warm p95 **144×** (`11.75s` → `81.4 ms`, `2` SQL queries). All **9/9 PHP test suites** passed on WordPress `7.2` + PHP `8.3.38` SQLite.
- **Coalitions Hub & Placements UX:** Added `coalitions.php` (6-tab Command Center `Coalitions` tab), `page-coalitions.php` (`/resources/coalitions/`), and user-friendly `Placements` admin banner & columns.
- **Post-merge deep code audit fixes:** Fixed inverted lookup in `scca_related_campaigns()`, fixed `scca_desk_demo_allowed()` cache key in `activity.php`, expanded `scca-issue-links` metabox to 8 slots, registered `scca_partner` on `scca_location`/`scca_issue_tag`, allowlisted `tags[]` and preserved `post_content` in `coalitions.php`, filtered test/paused outcomes in `scca_campaigns_outcomes_index()`, fixed Gutenberg `do_blocks` order & empty-date guards across campaign/public templates, fixed `hybrid.css` global `b` selector, eliminated `sca_task_nav()` full-campaign assembly overhead, and fixed archive `h1 → h2` heading hierarchy.

## Stabilization & Dynamic Campaigns (`reconcile/canonical-baseline` → `feature/dynamic-campaigns`) · December 28, 2026

- **Canonical baseline & anti-drift protocol:** Added [docs/00-canonical-baseline.md](docs/00-canonical-baseline.md) reconciling `docs/01`–`49`, installed 7 Anti-Drift Check Valves + 5-Line Handoff Check across [AGENTS.md](AGENTS.md), [README.md](README.md), and [HANDOFF.md](HANDOFF.md), imported G0/G1 evidence logs ([50](docs/50-g0-restore-evidence.md), [51](docs/51-g1-publication-containment.md)), and documented the deferred post-cutover anti-rot Phase 3A/3B/4 blueprint ([54](docs/54-post-cutover-phase-3-4-blueprint.md)).
- **G1 containment & 19/28 audit fixes (`reconcile/canonical-baseline`):** Ported the 12 clean G1 files (`publication.php`, production ZIP starter exclusion, host-matched preview/demo guards), fixed G1 closed-CPT double-escaping, partner overwrite (`A09`), 300s lock recovery (`A03`), exact-key-first matching (`A02`), undo `_scca_requires_meeting` check (`A17`), desk parent-snapshot check (`A18`), optimistic version checks across all four `save_post` metaboxes (`A19`), unified midnight handling (`A06`), multi-day events (`A26`), canonical JSON digests (`A28`), disk-checked thumbnails (`sca_has_photo()`), and dead-helper cleanup (`A11`–`A14`). Smoke-verified `5/5` live on `gomadr.com` (WP `7.2` / PHP `7.4.33`) along with live staging P0 fixes (`AccessiYes` off, `/contact-us/` footer link, Santa Rosa locations, Snippet IDs `5`/`6`, single `<h1>` on Board & Campaigns).
- **Dynamic Campaigns Hub (`feature/dynamic-campaigns`):** Added `campaigns.php`, Command Center `Campaigns` tab (6-tab desk), campaign-assignable external links, customizable modular `single-scca_issue.php` pages with `1`–`10` / `All` per-section item limits and timelines, `page-campaigns.php` (`/campaigns/`), homepage `Issues and campaigns` ordering & `/campaigns/` wiring, and automatic `Related campaign` sections on issue/topic/article pages (`scca_related_campaigns()`).

## Merged baseline and audit · December 28, 2026

Merged PR #1 into main at f86c301. The [full handoff](HANDOFF.md) records 28 open findings. [Seven stabilization gates and the QA log](docs/47-phase-2-5-handoff.md) now precede the original Phase 2.5 pilot. Updated the technical map and reference dictionaries and documented [integration contracts](docs/48-integration-contracts.md). This documentation checkpoint changes no runtime file, release version or deployment.

## Connected public experience · 0.4.0-alpha.1 · December 27, 2026

[Install, test results, open issues and remaining plan](docs/37-connected-public-experience.md) · [Site Core ZIP](dist/scca-site-core-0.4.0-alpha.1.zip) · [gomadr.com theme ZIP](dist/scca-action-gomadr-0.4.0-alpha.1.zip)

Install Site Core first, then the paired staging theme. This supersedes the earlier separate upgrade instructions below. No records need reimporting. Production remains unchanged.

The [Phase 1 selection rules](docs/35-phase-1-connect-what-we-built.md) and [Phase 2 composition A](docs/36-phase-2-redesign-the-public-experience.md) guide this alpha. Keep the shared GET filters, four marked meetings, individual agenda links, visible membership paths and Command Center public preview together. Confirm legacy destinations, calendar coverage, cache behavior, accessibility and editorial approval before release.

## Earlier build · Command Center · Site Core 0.3.0-alpha.4 · December 27, 2026

[Staff walkthrough and verification](docs/34-command-center.md) · [Plugin ZIP](dist/scca-site-core-0.3.0-alpha.4.zip)

Meeting controls now open first. Review publication, homepage placement, agenda approvals and issue tags separately. On gomadr.com use Activate demo for the existing fictional import and Return to drafts after testing. Keep the alpha.1.13 theme. Local testing only.

## Activity hubs · December 27, 2026

Site Core 0.3.0-alpha.3 and SCCA Action 0.3.0-alpha.1.13 add [municipality and issue selection](docs/33-activity-hubs.md), explicit agenda review and shareable paginated activity pages. Local candidate only.

## Site Core 0.3.0-alpha.2 · December 27, 2026

[Weekly JSON](docs/32-weekly-uploader.md) adds companion validation, temporary editor previews, date rehearsal, draft import, duplicate checks, protected source evidence, history and guarded rollback. No deployment.

## Site Core 0.3.0-alpha.1 · December 27, 2026

[Stage 1](docs/31-organizing-foundation.md) adds governing bodies, agenda items, weekly editions, placements, outcomes, jurisdiction keys, shared issue tags, staff editing and relationship validation. Unscheduled legacy records retain existing eligibility rules. Added plugin-only packaging and local integration coverage. No theme or server changes.

## Staging · 0.3.0-alpha.1.10 · December 27, 2026

[What works, dead ends and next steps](docs/23-alpha-hybrid.md) · [Deferred production cutover](docs/24-cutover.md)

Theme alpha.1.10 is on staging with Site Core 0.2.1. The hybrid uses host-bound preview content, the approved logo and an expandable weekly list. No production deployment. Earlier entries below describe historical baselines.

## Post-restore review · December 27, 2026

Updated [handoff](HANDOFF.md), [audit](docs/16-restored-site-audit.md), ID-level evidence and [proposed recovery queue](docs/17-recovery-plan.md). The owner restored Updraft backups on staging. Public records matched by ID and slug. Layout compatibility, forms, links and editorial assignments remain open. Documentation only. No 0.3.0 release.

## 0.2.1 · December 27, 2026

[Resumable staging setup](docs/15-hybrid-0.2.1.md). Per-item progress and errors, pause and resume, JPEG starter uploads, retry, upload and site diagnostics, official calendar fallbacks and footer links. Tested on a clean installation and an upgrade. No automatic domain rewrite.

## 0.2.0 · December 27, 2026

[Hybrid theme and Site Core](docs/14-hybrid-0.2.0.md). Published after [three studies](design/review/README.md) and a [hybrid prototype](design/hybrid/README.md). Editorial lead, action and organizing slots, upcoming government column, news links, directory pages, optional starter import and staging placeholders. Removed the generated river asset and release requirement.

## 0.1.1 · PHP compatibility for staging

Use both updated packages together. Minimum declared PHP is 7.2.24, subject to WordPress core's own requirements. Replaced arrow functions, match expressions and PHP 8 string helpers. No data migration. Keep legacy runtimes isolated from production.

## 0.1.0 · December 27, 2026 · Staging prototype

Initial SCCA Action hybrid theme and Site Core plugin. Includes five record types, scheduled lead, section ordering, manual weekly selection, shared actions, HTTPS destinations, staff annotations, optional sample records and a custom river illustration. See [setup, testing and known limits](docs/13-staging-0.1.0.md).

## Unreleased local recovery candidate · December 27, 2026

See docs/18-recovery-candidate.md. Ordinary posts require editorial selection to lead. No deployment or release.

## 0.3.0-alpha.1.6 (staging)
Published native layout on staging and added a scoped historical location preview. See docs/22-alpha-layout.md.

## 0.3.0-alpha.1.11 and .12 · December 27, 2026
- Added a staging-only credentialless visitor preview. Exclude the tool from release packages.
- Restored the hybrid's utility links, explicit Donate and news archive access from published local destinations. Staff settings take precedence.
- Kept the menu compact through script initialization and delayed the wide navigation breakpoint. See [signed-out tests](docs/25-visitors.md).
