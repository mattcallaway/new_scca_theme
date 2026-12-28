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

## Next G0 checkpoint

1. Obtain a current authorized copy of the staging database and matching files, or access to an existing private disposable staging clone. Inventory installed PHP, WordPress, database, theme, plugins, snippets, cron, roles, timezone, cache, permalinks, menus and calendar provider before any repair. Confirm intended production compatibility without changing production.
2. Reproduce both recoveries with the current snapshot under the same isolation. Compare IDs, record counts, relationships, settings, term assignments, uploads and original agenda anchors. Complete the [read-only orphan review](46-audit-findings.md#read-only-orphan-check-for-a-staging-copy), explain each exception, and capture a comparable pre-change timing baseline. Run the remaining [verification routes](42-codebase-map.md#verification-routes) with private fixtures where appropriate. Reproduce the meeting-detail browser result against a verified environment and retest the full browser matrix.
3. Review the restore evidence with the project owner. All 28 audit dispositions remain open, no gate has sign-off, and G1 code changes await that review. The private database, file copies, record IDs and raw logs remain outside Git.

[Engineering handoff](../HANDOFF.md) · [Gate criteria](47-phase-2-5-handoff.md) · [Independent assessment](49-independent-assessment.md) · [Restored-site acceptance issue #4](https://github.com/mattcallaway/new_scca_theme/issues/4)

Every successor handoff must link the [technical map](11-technical-map.md) and [documents 42](42-codebase-map.md), [43](43-function-index.md), [44](44-vocabulary.md), [45](45-weekly-fields.md), [46](46-audit-findings.md), [47](47-phase-2-5-handoff.md) and [48](48-integration-contracts.md). Use the established vocabulary and document affected behavior, terminology, functions, flags and relationships alongside changes. Distinguish current behavior from future work. Carry forward the reviewed revision, release pair, wire version, open findings, gate status, checks run or skipped, and the next verification step. Record deployments separately and obtain explicit authorization before production deployment.
