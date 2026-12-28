# 50 | G0 private restore evidence

**December 28, 2026 · G0 started and remains open.** The release maintainer rehearsed recovery from a local SCCA Updraft snapshot and checked the candidate on a disposable Windows setup. The project owner approved the G0 work and decisions in document 49. Review this evidence together before starting G1 code changes. The original Phase 2.5 features remain on hold.

## Candidate and snapshot

- Source [2ed0051cdd72f4eba993173008ed2d2c480c70b8](https://github.com/mattcallaway/new_scca_theme/commit/2ed0051cdd72f4eba993173008ed2d2c480c70b8). SCCA Action and Site Core both declare 0.4.0-alpha.1, WordPress 6.6 and PHP 7.2.24 minimums. Weekly JSON remains 0.1.0-draft.
- The clean Site Core ZIP SHA-256 is `0750cba3e2d7a1a94690984181ba60960f7d5e4708b99f741ff042be275e927e`.
- The clean SCCA Action ZIP SHA-256 is `730f46aa6818d4fdb1f39cc4ab224f8f398691dd2543e6e6587ac9eccf85e5be`.
- The December 27 backup identifies WordPress 6.8.13. The disposable runtime used WordPress 6.8.13, PHP 8.3.31 and MariaDB 10.11.14. The backup database contains no Site Core post types or SCCA homepage option, and the candidate plugin and theme were absent from its active configuration. This snapshot can establish legacy recovery and candidate boot. It cannot establish recovery of the current staging editorial records, selected IDs, batches, or active host configuration.

## Recorded checks

| Check | Status | Expected and observed |
| --- | --- | --- |
| Clean ZIP parity | PASS | All 20 plugin and 17 theme archive members match the Git blobs. The whole-file comparison initially failed against the Windows checkout because it used converted line endings. The stock release test passed against a byte-exact materialization of those blobs. |
| Recovery and staging packaging | PASS | The recovery fixture checked inventory, URLs and template source. The staging builder checked host rejection and staged ZIP contents. |
| Syntax and standalone selection | PASS | PHP lint passed on 32 project, tool and test files under PHP 8.3.31. Node accepted all four scripts. The standalone homepage selection check passed. |
| Two independent database imports | PASS | Imported the same gzip dump into two clean schemas on a MariaDB instance with TCP disabled, event scheduler off and local infile disabled. All 72 table checksums matched. Counts by status and selected option inventory were captured privately. Matching tables include settings, term assignments and relationship storage present in the snapshot. |
| Two independent file restores | PASS | Recovered 26,661 backed-up content files in each copy. The copies matched by path and SHA-256. The initial extraction hit the Windows path-length limit and passed on retry using extended paths. All 568 nonempty attachment-file references in both imports resolved to entries in the uploads archives. |
| Read-only WordPress boot | PASS | The local candidate theme and Site Core loaded against the restored schema using a SELECT-only database user. The first PHP named-pipe attempt failed and the guarded loopback-only retry passed. The probe confirmed mail and external WordPress HTTP were blocked. WP cron was disabled. The CLI probe used a clean content directory with only the candidate components and local isolation hooks. Restored third-party code and forms were not executed. |
| Existing WordPress integration tests | PASS | Organizing, activity, desk, connected and Weekly JSON companion checks passed in fresh disposable fixture databases. The companion used the existing local weekly and event files. Its first attempt timed out in WordPress bootstrap during the file restore and passed on retry. Mutation fixtures never ran in either restored schema. |
| Repository browser harness | NEEDS FIX | The 320 px harness failed on the first meeting permalink with scripts off. A diagnostic repeat found zero of two expected agenda sections and no synthetic private marker. The run stopped before the remaining cases and scripts-on pass. Reproduce on the verified private stack. No live disclosure was observed. |
| Read-only orphan review | NEEDS FIX | The limited SQL pass found one existing missing post parent, no orphan postmeta rows and no missing or trashed targets among the scalar SCCA fields checked. The missing-parent record needs private classification and an owner. The SCCA-specific typed, edition, batch, and cross-surface review still needs a current snapshot containing those records. |
| Complete restored stack and performance | NOT TESTED | Restored plugins and snippets, live staging and intended production inventories, real cache, calendar provider behavior, original agenda anchors, assistive devices, and performance remain unverified. |

## Read-only staging inventory

Observed in the authenticated gomadr.com dashboard on December 28, 2026. This is installed-state evidence for G0. Import and meeting counts below are aggregate observations, with no record IDs, account details, private content or raw Site Health export in Git.

| G0 check | Observed on staging | Remaining verification |
| --- | --- | --- |
| Installed candidate and runtime | SCCA Action and SCCA Site Core both report 0.4.0-alpha.1. Site Health reports WordPress 7.2, PHP 7.4.33 on LiteSpeed, and MariaDB 10.11.20. Site Health flags the PHP runtime as outdated. This combination differs from the legacy recovery lab. | Verify installed package provenance separately from version labels. Rehearse against this runtime profile on the private copy and confirm intended production compatibility through an authorized inventory. |
| Site settings and preview | Both WordPress URLs use gomadr.com. Single site, Pacific timezone, and `/%postname%/` permalinks. WordPress identifies its environment as `production` even though gomadr.com is the project staging host. The homepage Lorem ipsum option is on. | Capture these settings in the private inventory. Treat host, WordPress environment and the preview setting as separate inputs in the eventual G1 review. |
| Plugins, snippets and cache | Site Health lists 28 active plugins and reports `WP_CACHE` disabled. Code Snippets lists 7 active entries. Calendar and meeting code is active, including the Meeting Import Dashboard & Events Calendar shortcode and Meetings this Week. The UpdraftPlus screen shows scheduled backups. | Installed code does not establish which calendar feed supplies every event, whether scheduled jobs have run, or whether LiteSpeed or an upstream layer caches HTML. Verify those, menu and role assignments, and the installed snippet inventory on the private copy. |
| Meetings and imports | Command Center shows 20 meetings, 13 active, 7 paused, 10 identified as demo, and 3 in the homepage queue. These views overlap. Weekly JSON shows two completed batches, with displayed times of 06:53 and 07:18 on December 27. | Compare exact IDs, batch journals, term assignments, links and agenda anchors privately after restore. Signed-out homepage parity was outside this dashboard inspection. |
| Backup availability | UpdraftPlus lists four sets. The latest visible entry, December 27 at 20:27, is database only. The December 27 at 05:59 entry lists database, plugins, themes, uploads and others. Its displayed time precedes both displayed import-history times. An older set reports a missing uploads archive. | Confirm timestamps and backup contents privately. The newest visible database is a candidate for the completed batches. Establish a matching file set or use an authorized current private clone before claiming recovery parity. No backup was created, downloaded or restored during the dashboard inspection. |

**G0 remains open.** Dashboard evidence confirms that gomadr.com contains editorial state absent from the legacy snapshot. It does not establish recovery of the current staging state.

## Approved staging workflow

The project owner designated gomadr.com as the testing server and confirmed that it can be rebuilt from backups. Develop and review changes in GitHub, then test the approved candidate on gomadr.com. A separate local staging installation is optional. The earlier local checks remain evidence for the legacy snapshot and standalone fixtures.

1. Before changing staging, identify the recovery inputs for the current state. The owner reports having production backups and the working theme and plugin ZIPs. Record which staging database backup or replay steps recover settings, selected meetings, completed imports and agenda links. Keep backup contents and record identifiers private.
2. Use gomadr.com for site checks and the agreed recovery rehearsal. Compare the recovered site with the recorded baseline. Use staging-only test data and inert destinations for any authorized mutation checks that could otherwise trigger mail, payments, form submissions or scheduled external writes. Perform destructive rehearsals only during a coordinated, recoverable staging window.
3. Complete the [read-only orphan review](46-audit-findings.md#read-only-orphan-check-for-a-staging-copy), reproduce the meeting-detail browser failure on staging where the same test case can be established, and record restored-state and compatibility gaps. Use the [verification routes](42-codebase-map.md#verification-routes) according to each test's environment requirements.

G1 code changes remain on hold pending review of the restore evidence. Production deployment requires explicit authorization.

[Engineering handoff](../HANDOFF.md) · [Gate criteria](47-phase-2-5-handoff.md) · [Independent assessment](49-independent-assessment.md) · [Restored-site acceptance issue #4](https://github.com/mattcallaway/new_scca_theme/issues/4)

Every successor handoff must link the [technical map](11-technical-map.md) and [documents 42](42-codebase-map.md), [43](43-function-index.md), [44](44-vocabulary.md), [45](45-weekly-fields.md), [46](46-audit-findings.md), [47](47-phase-2-5-handoff.md) and [48](48-integration-contracts.md). Use the established vocabulary and document affected behavior, terminology, functions, flags and relationships alongside changes. Distinguish current behavior from future work. Carry forward the reviewed revision, release pair, wire version, open findings, gate status, checks run or skipped, and the next verification step. Record deployments separately and obtain explicit authorization before production deployment.
