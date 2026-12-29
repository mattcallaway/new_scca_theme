# 51 | G1 publication containment

**Canonical baseline:** [00-canonical-baseline.md](00-canonical-baseline.md) — supersedes any earlier Phase 2.5 kickoff notes below (all Phase 2.5 / Phase 3–4 work is deferred until after production cutover; the 12 clean G1 files from this branch were ported onto `reconcile/canonical-baseline` → `feature/dynamic-campaigns`).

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

Final local WordPress 7.2/PHP 8.4.29 SQLite runtime re-ran organizing, activity, desk, connected PHP checks and new G1 visibility test with PASS; source host/role sentinel test passed for clean and marked themes, lint and release packaging passed. This checks real WordPress capabilities and API behavior without changing gomadr.com host settings or impersonating actual staff. The local runtime is not the same PHP/database stack as the hosted site. On staging, admin UI and anonymous endpoint check passed; interactive editor and subscriber account requests on gomadr.com were not exercised. No need to hide testing data on approved staging. The actual phpMyAdmin entry point returned HTTP 403; no access settings changed. Read-only legacy marker/created-vs-reused starter provenance and prior/new total database checksums are not established by this run. Preserve source-backed and reused starter content and ordinary records unless an ownership inventory establishes explicit fixture status; do not bulk remove starter ID maps.

### G1 disposition at end of this run

| Finding | Result | Remaining sign-off proof |
| --- | --- | --- |
| A01 | PASS clean package exclusion; anonymous live denial; prior authenticated live denial and checksum comparison; staged handler host/role sentinel and clean role runtime pass | Actual staging interactive lower-role direct requests and explicit created/reused starter inventory. No new starter writes attempted. |
| A24 | PASS actual matched host read and preview-off/on transition on the preceding implementation (same preview gate in the installed pair), clean/marked host-policy tests on current candidate | No live host changes; split-host and marker mismatch tested in controlled WordPress/source environment. |
| A25 | PASS sampled live demo visibility under user-approved host policy and withdrawal/restoration; candidate denies explicit provenance markers at query/direct REST/oEmbed on unapproved/mixed hosts, maintains ordinary records, and strips historical closed-body links/shortcodes in REST/feed tests | Complete protected/withdrawn/hidden-credit and provider cutoff surface inventory on final hosted stack; legacy/starter provenance inventory, real upstream cache HIT and invalidation evidence. Avoid making a production-domain request or changing the real URL merely to test. |

**G1 remains open pending evidence; Phase 2.5 HOLD, 0/7 gate sign-offs.** Do not merge or begin G2/Phase 2.5 until the applicable gate criteria are met or reviewed by the user. The present approved staging content posture is intentional. The [gate record](47-phase-2-5-handoff.md), [finding register](46-audit-findings.md), and [engineering handoff](../HANDOFF.md) carry remaining work. Next: arrange a read-only redacted inventory via authorized WordPress export or host access, verify actual cache layer with its operator and inert closed/protected markers, and re-run sign-off on the exact application revision. No production changes or real transactions.



## Continuation closeout ledger · December 28, 2026 · G1 work recorded, not signed off

**User instruction:** record every gap and push all completed G1 work, then begin Phase 2.5. Approved visible synthetic content on gomadr.com is not a defect. Begin Phase 2.5 as a separate preparatory/review-only workstream; do not mark the stabilization checks passed, merge PR #8, deploy a new feature, or change production. A decision to release the activation hold still belongs to G6 or an explicit reviewed change to the gate criteria. The installed application remains 9aa3667, paired 0.4.0-alpha.1, Weekly JSON 0.1.0-draft, WordPress 7.2/PHP 7.4.33 on gomadr.com. Documentation-only commits do not change that application.

### Source, packaging and local reconciliation

Compared every file in the extracted working source with the original archive at 0641b0e41eec749492b3761d037806dd5e82d36c, then queried the remote branch (head 03aa5e5faf39a64a5bd27b6c4e1a9ced5cd2bad6). All eight intentional modified/added files match the remote Git blob IDs byte-for-byte. The source change is already committed and pushed at 9aa3667; there is no missing first-party source patch. The older recovery checkout at d9126f8 was clean and is not the G1 checkout. Do not overwrite the modern branch with that snapshot.

| Path | Remote and local matching Git blob |
| --- | --- |
| plugins/scca-site-core/desk-actions.php | 7f103d84ed1ee38ebf47734c1ac1aeffff31936a |
| plugins/scca-site-core/hybrid.php | 24cdd6544a65633fc1553629e7a444c8c4216b03 |
| plugins/scca-site-core/publication.php | 56f9ee893e48c33bc9cd58332539b73330022dc5 |
| plugins/scca-site-core/scca-site-core.php | 0b1e8da3d210acaa4f7c60d3d7880e3492a5244d |
| plugins/scca-site-core/selection.php | 4cb0e29f5322d0678352038ca85d823b295d78ea |
| tests/check-g1-publication.php | e077d950eceb1b33ab66828b34c4b68e8e47c1fd |
| tests/check-g1-visibility.php | 916fd6fbe7c6f62df251d88dbfe039716c473249 |
| theme/scca-action/functions.php | 5f0e3d9c1215cf69b027f7b396de76bfe346559a |


Generated Python bytecode, ZIPs, local WordPress database/backups, private raw HTTP captures, session data and IDs are deliberately excluded. Historical dist archives are not replaced. Original working ZIPs were rehashed:

| Built artifact | SHA-256 | Deployment |
| --- | --- | --- |
| Clean Core | f680a83aa3b0fb2e7e0f94e79cc4aa7a28e5683336eb391e83f048477c96d368 | Installed |
| Clean theme | 81ed5d0556ada361f5bf2860e79f59bfc93de9201c4d9b46b796aa2345cc9077 | Built, not the installed staging variant |
| Staging-only Core | 8d66e80619b50ca0bc30227dd95c2997c48de7cdbc0be65c8f1b10952ea93767 | Built/tested, NOT installed |
| gomadr-marked theme | 86aae1e3bcf87226a0b404820ecc24305bbe1ca2c041e34df589103b66a1fa68 | Installed |

These are digests of this run's artifacts, not promises of reproducible ZIP timestamps. Rebuild from source into new destinations, inspect members and record fresh digests. The current clean package check with the fresh output directory, staging-only plugin check with the staging output directory and `--staging-plugin-only`, historical no-argument release check, staging packaging check, recovery check, homepage selection, source G1 host check, PHP lint and JS syntax were rerun in this continuation and passed. Reproduce the earlier WordPress runtime tests only on a local disposable test copy with the clean Core active, e.g. `SCCA_DISPOSABLE=yes php tests/check-g1-visibility.php /path/to/wp-load.php`; do not run destructive fixture tests on gomadr.com. The hosted approved testing site may show labeled demos without restricting visitors.

### Outstanding G1 evidence, in execution order

Each case needs a redacted record of revision/package pair, Pacific time, host/environment, effective capabilities, fixture status, request/surface, expected/actual status, marker/link counts, before/after durable state where applicable, owner and retest. Raw IDs, URLs with private tokens and database contents stay private. PASS below means only the stated scope. Missing proof is not a defect confirmed or a pass.

| ID | Completed / previous observation | Remaining case and acceptance | Accountable role | Status |
| --- | --- | --- | --- | --- |
| A01.1 | Clean Core omits starter JSON, JS and PHP; live signed-out POST 400 / old JS 404; prior authenticated denial and checksum comparison; source rejected mismatched hosts and denied roles before database option sentinel | On the installed pair, administrator, editor and lower-role (subscriber or applicable actual custom role) each exercise direct old starter endpoint and demo/desk/settings action with valid role-appropriate nonce where available; independently check capabilities, allow only intentionally authorized demo actions and verify denied cases change zero records, media, terms, options, locks or jobs. Never activate starter on shared staging. | Core + WP administrator | NOT TESTED complete hosted role matrix |
| A01.2 | Clean replacement and restored staging posture verified; no new records this run | Read-only review of old starter IDs, explicit marker presence, actual created vs reused ownership, source links, sample media and reference counts. Classify independently; retain ordinary/reused/source-backed records. Do not equate membership in an old ID map with synthetic content; no cleanup absent a reviewed plan. Compare redacted counts and hash of normalized relevant state. | WP administrator + release maintainer | NOT TESTED; database UI 403 |
| A24.1 | Both actual URLs match gomadr.com; user permits public demos; clean and marked source cases exercised, including split pairs and mismatched marker. Previous matching-theme live switch-off/on transition used the same preview predicate | Record clean/marked fixture matrix for equal allowed, equal disallowed, both split directions, marker mismatch and switch off/on at final pair; ensure zero generated placeholders when off, marked fixtures independent of placeholder setting. Do not change live WordPress hosts just to test; use the controlled host-predicate test for split hosts. If operator requires final-host switch rerun, restore original switch and check independent signed-out home/hub. | Theme + release maintainer | PASS sampled and source; NOT TESTED all combinations on final hosted pair |
| A25.1 | 70 marked demo rows withdrawn and restored; sampled home/hub/archive/single/search/REST/feeds/sitemaps changed accordingly; local explicit marker query/REST/oEmbed protection, private-field checks and ordinary records retained | Inventory the full surface × eligibility matrix below including restricted private notes, unapproved children, hidden credit, protected post and withdrawn marker, stale action, expired/cancelled meeting-bound ask. Use fictional inert fixtures, no real transactions. Verify marker and actionable URL/form counts independently; retain neutral eligible historical text where permitted. | Core + editorial reviewer | NEEDS FIX / unverified full hosted coverage |
| A25.2 | Exact same URLs show withdrawal/restoration from independent no-cookie reads; home/hub/direct ordinary single no-store/private; other surfaces Vary only; no Age/cache-hit observed | Operator identifies WordPress, server, reverse proxy/CDN and persistent-object cache layers. Prewarm same route, establish HIT or record operator-confirmed absence, withdraw eligibility, inspect same route immediately and independently, confirm no stale restricted payload or stale actionable destination, then restore approved fixture and repeat. Log actual purge/invalidation and cache headers; no cache-busting substitutes for proof. | Hosting/cache operator + release maintainer | NOT TESTED upstream HIT/invalidation |
| A25.3 | Candidate strips closed stored URLs/shortcodes in source runtime feeds/REST; demo not connected to provider forms | Inspect closed/paused/expired/cancelled/protected/withdrawn cases on WordPress and provider handoff surfaces using only inert links/forms; verify no submit capability or clickable expired instruction through direct, embed, cached and search/feed entry points; distinguish ordinary unrelated active campaign. Review actual provider/snippet registration without sending traffic or modifying real bindings. | Core + provider owner | NOT TESTED full provider/closure matrix |

#### Proposed evidence rows for A25.1/A25.3

Use test markers for private note, unapproved child, protected/withdrawn item, hidden partner credit, closed ask and explicit synthetic provenance. The following are expectations, not observations from this continuation; exact fixture status and visibility expectations must be recorded per case.

| Surface | Permitted content | Must not appear |
| --- | --- | --- |
| Home, legacy panel, full hub, current/past archives, direct single, item anchor | Eligible ordinary records; labeled explicit demos only on approved matched test host; neutral eligible historical facts | Restricted title or note, unauthorized child/credit, active closed link/form |
| WordPress search and REST search; REST index, collection and direct item including ID/include filters | Public authorized fields only; permitted records and eligible historical text | Restricted raw marker/field, protected record, private type, unsafe URL/shortcode |
| RSS ordinary and type feed; root/child sitemap; oEmbed and shared direct link | Eligible public payload/permalink where authorized | Restricted title, excerpt, permalink, hidden credit or active closed link/form |
| Warm cache and independent signed-out session | Same current eligibility for same URL, scope and host | Cross-filter reuse or stale restricted/closed payload following mutation |

Do not plant a live provider destination or change the staging host, account roles, ordinary homepage selections, or hosting security to satisfy a test. The final shared-demo posture remains 10 active demo meetings/60 items, three ordinary homepage selections, Homepage preview on. No extra site mutation was performed in this documentation continuation. Document legacy inventory securely; request only the precise role/access/export or operator proof needed.

### Gate and release decision

**0/7 signed off. G1 remains NEEDS FIX; A01/A24/A25 retain partial scopes above.** G0, G2, G3, G4, G5 and G6 have their independent acceptance requirements in [47](47-phase-2-5-handoff.md), and all finding dispositions remain in [46](46-audit-findings.md) and [HANDOFF](../HANDOFF.md). The companion check requires two fixture JSON inputs, missing from the prior invocation; no PASS claimed (G2). No desktop/mobile full browser suite, restored-host snapshot proof, performance or editorial sign-off is inferred. Keep PR #8 open for review. Preparatory Phase 2.5 rehearsal can proceed on a distinct draft branch per user direction; activation and changes in public readers, persisted state, writers/schema, live fetch or provider traffic remain blocked until the gate review. No production migration or deployment.
