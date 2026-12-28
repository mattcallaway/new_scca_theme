# 51 | G1 publication containment

This first G1 candidate covers the starter publisher and visual preview. The base is `2ed0051`, and the approved staging recovery evidence is in [PR #7](https://github.com/mattcallaway/new_scca_theme/pull/7). The WordPress staging installation still uses the existing 0.4.0-alpha.1 packages. Build outputs for this review are test artifacts.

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
- NOT TESTED · Candidate activation on gomadr.com, the full no-write and public exposure matrix, and warm cache transitions. Record those runtime results by surface before closing A01, A24, A25 or G1.

Consult the [technical map](11-technical-map.md), [codebase map](42-codebase-map.md), [function index](43-function-index.md), [vocabulary](44-vocabulary.md), [Weekly JSON field dictionary](45-weekly-fields.md), [finding register](46-audit-findings.md), [gate record](47-phase-2-5-handoff.md) and [integration contracts](48-integration-contracts.md) before changing code. Use the established terms and record new behavior and test outcomes in the same change. Repeat these requirements, the revision, the release pair, the wire version, open findings, gate status and next verification step in every successor handoff.
