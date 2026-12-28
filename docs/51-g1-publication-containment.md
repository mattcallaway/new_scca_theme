# 51 | G1 publication containment

This first G1 candidate covers the starter publisher and visual preview. The base is `2ed0051`, and the approved staging recovery evidence is in [PR #7](https://github.com/mattcallaway/new_scca_theme/pull/7). On December 28, 2026 the staging installation was updated from this candidate’s application code at [`f4ac46c`](https://github.com/mattcallaway/new_scca_theme/commit/f4ac46c754f5907ad583fe94eb562e6aac52012c). The test packages retain the 0.4.0-alpha.1 headers. The **clean Site Core ZIP** and **gomadr-marked SCCA Action ZIP** were installed on gomadr.com, and WordPress reported success for both replacements. The original installed package archives remain the code rollback inputs.

| Finding | Candidate behavior | Remaining verification |
| --- | --- | --- |
| A01 | The default clean Site Core ZIP excludes `import.php`, `import.js` and `starter.json`. The explicit staging plugin ZIP retains the writer and requires both WordPress hosts to pass the demo allowlist. The AJAX handler rejects an unapproved host before checking the nonce or accessing the option lock. | Verify zero durable changes on the staging candidate under the full role and host matrix. Inventory previously created or reused starter records before considering removal. |
| A24 | WordPress home and site hosts must match. The production domain is blocked. A marked package also needs a matching marker, with either a test environment or the existing approved staging host. All paths require the Homepage placeholder switch. | Verify the installed gomadr.com theme with the switch on and off and exercise marked and clean packages through the signed-out surface matrix. |
| A25 | Open. | Verify restricted markers and closed participation links across homepage, hubs, direct URLs, search, archives, REST, feeds, sitemap and cache. Include ordinary publication controls, legacy samples and already-published starter records. |

Build the clean pair with `tools/package.py <fresh-directory>`. Build the staging-only plugin with `tools/package.py <fresh-directory> --staging-plugin-only`. The staging ZIP has its own filename and installs into `scca-site-core/`. Use the existing host-specific staging theme builder for gomadr.com. Preserve the committed release archives.

## Signed-out staging baseline

On the currently installed alpha, six read-only requests to gomadr.com returned HTTP 200. The existing synthetic meeting title marker appeared in the Local Activity hub, meeting archive, and unfiltered public meeting REST collection. It was absent from the sampled home, root sitemap index, and ordinary posts feed. This is evidence from the approved staging host before candidate installation. It does not verify suppression on unapproved hosts, in child sitemaps or post-type feeds, or after an eligibility or cache change.

## Verification

- PASS · `check-g1-publication.php` under PHP 8.3.31 for both the clean theme and a freshly built gomadr.com theme. It checks denied starter requests before database option access, preview hosts, and the placeholder switch.
- PASS · Clean pair, staging plugin and historical release package checks, staging theme packaging tests, PHP lint during packaging, and standalone homepage selection.
- PASS · Candidate package replacement on gomadr.com. Three ordered homepage selections and both completed import batches match the pre-install baseline.
- NOT TESTED · Full role and split-host matrix, live preview-off transition, protected and withdrawn fixtures, provider cutoffs, and upstream warm-cache invalidation.

## Post-install staging results

| Check | Result | Evidence |
| --- | --- | --- |
| Starter UI and asset | PASS | Staging setup is absent from Command Center and the old starter script returns HTTP 404. The installed clean plugin is the no-publisher candidate. |
| Starter request and durable records | PASS for sampled request | The authenticated starter request returned the unregistered-action body `0`. Against the reproduced staging baseline, the post-check database archive matched extended checksums for posts, post metadata, terms, term relationships and term taxonomy. Counts by type and status matched. Attachment count remained 584. The starter job, lock, ID and media options and current and previous homepage options matched. |
| Anonymous starter request | PASS | Signed-out POST to the old starter action returned HTTP 400 with body `0`. |
| Preview and scope | PASS for sampled reads | The enabled signed-out homepage showed the staging-preview label. Petaluma → Santa Rosa → Petaluma scoped hub reads returned the expected scope each time, and the legacy panel rendered. These responses advertised `no-cache`. This did not exercise an upstream warm-cache state transition or change the staff preview switch. |
| Existing demo records on the approved staging host | OBSERVED | The sampled demo title appeared in the hub, meeting archive, search, meeting REST collection, direct meeting URL and meeting feed. The meeting child sitemap listed its permalink. The title was absent from the sampled homepage, ordinary posts feed and root sitemap index. These records predate this candidate. Decide and verify their permitted visibility during A25. |
| Private field and type checks | PASS for sampled reads | The checked private field names were absent from the public response samples, and neither the internal agenda item type nor the import batch type was listed by the public REST type index. No new private database canary was planted during this pass. |

**G1 remains open.** Review A25 public visibility, test preview-off and the denied-role and mismatched-host cases with safe fixtures, and verify eligibility changes through the actual staging cache. Use the original matching package pair if rollback is needed. Keep backup archives and record IDs private.

## Handoff prompt

> Continue G1 in [PR #8](https://github.com/mattcallaway/new_scca_theme/pull/8). Read AGENTS.md, HANDOFF.md, and docs 47–51. Use gomadr.com for testing. Verify the remaining A25 exposure, host, role, and preview-off cases. Record evidence in GitHub and update HANDOFF.md. Keep Phase 2.5 on hold until all gates pass. Production deployment requires explicit authorization.

Consult the [technical map](11-technical-map.md), [codebase map](42-codebase-map.md), [function index](43-function-index.md), [vocabulary](44-vocabulary.md), [Weekly JSON field dictionary](45-weekly-fields.md), [finding register](46-audit-findings.md), [gate record](47-phase-2-5-handoff.md) and [integration contracts](48-integration-contracts.md) before changing code. Use the established terms and record new behavior and test outcomes in the same change. Repeat these requirements, the revision, the release pair, the wire version, open findings, gate status and next verification step in every successor handoff.


## Follow-up · Dec 28, 2026 · User-reviewed staging policy and candidate

**Policy clarified by the user:** gomadr.com is the testing server. Labeled visual placeholders and synthetic database-backed fixtures may remain visible there. Do not require a closed staging environment or suppress approved test data just because a visitor is signed out. Contain stored marked fixtures on all unapproved or mismatched WordPress hosts; do not confuse this with the separate generated-placeholder switch. Do not infer that every reused starter record is synthetic. Ordinary published historical titles and readable text remain; closed embedded participation URLs and forms do not.

Candidate source adds query-level suppression for explicit marker metadata outside the matched allowlist, direct REST/HTML/oEmbed guard, ordinary slot and local-page link check, early closed SCCA body/excerpt sanitation and desk access before lock acquisition. Existing host allowlist now rejects all nonmatching pairs, including gomadr.com vs www.gomadr.com. The source key and sample metadata names are unchanged. No schema change. The clean package still omits the starter publisher.

**Test results before staging replacement:** fresh PHP 8.4.29 CLI on a local WordPress 7.2 SQLite disposable runtime (no mail, no external writes); source archive verified against branch head 0641b0e. `check-g1-visibility.php` passed actual WordPress query, numeric ID, empty include, REST single and collection, child sitemap, oEmbed, legacy sample and ordinary slot checks, authorized REST editing, closed/active body, feed/excerpt, four role cases and host pairs. `check-g1-publication.php` passed both clean and marked theme tests, including staging starter capability checks with a sentinel before persistent option access. Current clean package checks, historical archive check (without directory argument), staging packaging, recovery, PHP lint, home selection and JS syntax passed. Existing organizing, activity, desk and connected PHP checks passed in the disposable installation before the final policy clarification; repeat on the final pair. The first numeric-ID test failed because WP ignores post__not_in for an explicit ID; the final candidate resolves that case. An oEmbed test originally called the filter without core's width/height arguments; corrected to call the WordPress entry point. A historic dist parity test using an explicit dist argument failed as expected because previous release ZIPs predate the clean builder; preserve those archives, use fresh output for release parity. The companion test requires two JSON fixtures not supplied to that invocation.

Candidate clean Core SHA-256 `f680a83aa3b0fb2e7e0f94e79cc4aa7a28e5683336eb391e83f048477c96d368`; gomadr-marked theme SHA-256 `86aae1e3bcf87226a0b404820ecc24305bbe1ca2c041e34df589103b66a1fa68`. Fresh archives only; release headers remain 0.4.0-alpha.1; Weekly JSON 0.1.0-draft. Shared staging deployment and restoration evidence follow separately. G1 and Phase 2.5 remain HOLD pending remaining gates.


## Staging deployment and two-state public evidence · Dec 28, 2026

Application revision installed: [9aa3667](https://github.com/mattcallaway/new_scca_theme/commit/9aa3667706ef38f85f95e638de814ac4ce88e06a). Core and theme replacement comparisons both reported versions 0.4.0-alpha.1, WordPress 6.6 minimum and PHP 7.2.24 minimum. WordPress reported successful replacements. Actual staging WordPress 7.2, HTTP PHP 7.4.33. The installed clean plugin still has no Setup tab, and old AJAX and JS endpoints returned HTTP 400/body `0` and 404 respectively in a new anonymous check. No starter publisher or staging plugin ZIP was installed. Both General settings URL fields read exactly `https://gomadr.com`; no site URL, role or provider settings changed.

**Reversible staging actions.** Prior to replacement, the signed-out preview (credentialless frame, no logged-in class and no toolbar) displayed the existing 10 active fictional meetings and 60 approved agenda items. The Command Center Return to drafts review contained exactly 70 DEMO rows, 70 Publish → Draft, zero skipped. The result reported 70 updated, 0 active demos, 3 active ordinary meetings, Homepage 3. Saved the Homepage placeholder switch off (Changes saved), and the staging-only visitor tool became unavailable as designed. A fresh independent HTTP client using no cookie jar confirmed no generated placeholder or demo marker on the sampled surfaces below; direct demo URL returned 404 and ordinary source-backed published meeting still returned 200. Direct demo REST read while draft returned 401. The signed-out search form itself may echo the search phrase; the result check counted only actual demo-title/permalink markers, not input echo.

After successful candidate replacement, the user confirmed intentional staging visibility. The Activate demo review contained 70 DEMO rows, 70 Draft → Publish and zero skipped. Result: 70 updated, 10 active demos, Active 13, Homepage 13. Activation also enables watch on the ten demos, unlike the initial baseline. A separate reviewed bulk Remove from homepage on the Demo 10 view selected exactly those ten demo meetings (zero skipped); result 10 updated, Active 13, Homepage 3. No ordinary row was selected. Re-enabled the Homepage placeholder switch (Changes saved). Credentialless homepage showed the staging banner, fictional hub lead, three ordinary meeting cards and full-calendar link. Final active demos and placeholder copy intentionally remain visible. No new synthetic records created on gomadr.com, none deleted, and no real provider call or transaction made. The staging-only visitor tool is restored.

| Signed-out surface, identical URLs (no cache-busting query) | Withdrawn and switch off | Restored and switch on |
| --- | --- | --- |
| Homepage | 200, demo absent, generated preview absent | 200, demo hub lead present, banner + 3 placeholder elements |
| Local activity hub | 200, demo absent | 200, demo present |
| Upcoming meeting archive | 200, demo absent | 200, demo present |
| Past meeting archive | 200, demo absent | 200, demo absent (synthetic meetings are upcoming) |
| Previously public demo single | 404, no demo marker | 200, clearly labeled synthetic |
| Search | 200, no matching demo results | 200, demo results |
| Meeting REST collection | 200, 10 ordinary meeting records | 200, 20 meeting records (10 demo) |
| REST search | 200, empty array | 200, demo matches |
| Meeting RSS feed | 200, demo absent | 200, demo present |
| Ordinary posts feed | 200, demo absent | 200, demo absent |
| Root sitemap index | 200, demo absent | 200, demo absent |
| Meeting child sitemap | 200, demo absent | 200, demo URLs present |
| Ordinary source-backed published meeting single | 200, retained | 200, retained |

At both stages home/hub and direct ordinary single provided `Cache-Control: no-cache, must-revalidate, max-age=0, no-store, private` and `Vary: User-Agent`. Archive/search/feed/sitemap samples provided Vary without an explicit Cache-Control header. REST responses provided Vary Origin,User-Agent. No Age or cache-hit header was observed, and no explicit purge was performed. The same exact URLs independently reflected withdrawal and restoration, including REST, feed and child sitemap. **PASS sampled transition/freshness; NOT TESTED an identified upstream warm HIT or cache-provider purge/invalidation.** Do not claim cache infrastructure coverage.

Final local WordPress 7.2/PHP 8.4.29 SQLite runtime re-ran organizing, activity, desk, connected PHP checks and new G1 visibility test with PASS; source host/role sentinel test passed for clean and marked themes, lint and release packaging passed. This checks real WordPress capabilities and API behavior without changing gomadr.com host settings or impersonating actual staff. The local runtime is not the same PHP/database stack as the hosted site. On staging, admin UI and anonymous endpoint check passed; interactive editor and subscriber account requests on gomadr.com were not exercised. No need to hide testing data on approved staging. The actual phpMyAdmin entry point returned HTTP 403; no access settings changed. Read-only legacy marker/created-vs-reused starter provenance and prior/new total database checksums are not established by this run. Preserve the five source-backed starter pages/posts and ordinary records unless an ownership inventory establishes explicit fixture status; do not bulk remove starter ID maps.

### G1 disposition at end of this run

| Finding | Result | Remaining sign-off proof |
| --- | --- | --- |
| A01 | PASS clean package exclusion; anonymous live denial; prior authenticated live denial and checksum comparison; staged handler host/role sentinel and clean role runtime pass | Actual staging interactive lower-role direct requests and explicit created/reused starter inventory. No new starter writes attempted. |
| A24 | PASS actual matched host read and preview-off/on transition on the preceding implementation (same preview gate in the installed pair), clean/marked host-policy tests on current candidate | No live host changes; split-host and marker mismatch tested in controlled WordPress/source environment. |
| A25 | PASS sampled live demo visibility under user-approved host policy and withdrawal/restoration; candidate denies explicit provenance markers at query/direct REST/oEmbed on unapproved/mixed hosts, maintains ordinary records, and strips historical closed-body links/shortcodes in REST/feed tests | Complete protected/withdrawn/hidden-credit and provider cutoff surface inventory on final hosted stack; legacy/starter provenance inventory, real upstream cache HIT and invalidation evidence. Avoid making a production-domain request or changing the real URL merely to test. |

**G1 remains open pending evidence; Phase 2.5 HOLD, 0/7 gate sign-offs.** Do not merge or begin G2/Phase 2.5 until the applicable gate criteria are met or reviewed by the user. The present approved staging content posture is intentional. The [gate record](47-phase-2-5-handoff.md), [finding register](46-audit-findings.md), and [engineering handoff](../HANDOFF.md) carry remaining work. Next: arrange a read-only redacted inventory via authorized WordPress export or host access, verify actual cache layer with its operator and inert closed/protected markers, and re-run sign-off on the exact application revision. No production changes or real transactions.

