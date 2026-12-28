# 31 | Stage 1 — organizing records

**December 28, 2026 · [Phase 2.5 priority and timing plan](41-phase-2-5-priority-deadlines-and-discovery.md).** Priority belongs to an appearance. A strategic issue can have its own review date. Preserve permanent and legacy keys through every rating change. Store staff overrides separately from the structured relationship save path to avoid deleting omitted metadata.

December 27, 2026 · Site Core 0.3.0-alpha.1 · Local testing only

[Installable plugin ZIP](../dist/scca-site-core-0.3.0-alpha.1.zip) · [Weekly import proposal](30-edition-import.md) · [Local action proposal](29-local-action.md)

## Try the foundation

Use a disposable WordPress installation. Under Plugins → Add Plugin → Upload Plugin, choose the ZIP. If WordPress recognizes Site Core, replace the current plugin and check the active version. No theme replacement, permalink reset, starter import or migration is required. On a public staging site keep existing public records untouched. Use a local or restricted copy for fictional exercises and keep outgoing forms and email disabled.

1. As an editor open SCCA → Governing bodies. Give a body its full name, select its jurisdiction and enter verified HTTPS sources if available. Save as a draft. City of Sonoma and Sonoma County have different keys.
2. Under Meetings, save a draft with a Pacific date and connect it to the body in Organizing relationships. A blank time means unknown. The original single-item controls still drive the existing public presentation.
3. Create two Agenda items referencing that same meeting. Use the title for the official description. Enter numbers as text, attach sources, distinguish summary from analysis and add speaking points. Choose multiple issues, actions or partners as appropriate. Expand the checkbox lists to pick more than one.
4. Add issue tags through WordPress. Check the slug in the tag directory. Water, Open Space and SMART should use water, open-space and smart. These are examples. No sample terms or content are inserted on activation.
5. Create a Weekly edition, choose the Monday that begins the meeting week and select both items. A different week should produce a relationship error. An independent draft Placement can point at an existing issue without assigning it an agenda number.
6. Record a result under Outcomes and link the next occurrence when known. Reopen each record to inspect saved values. On a disposable copy try a mismatched jurisdiction, then save the same relationship form from two tabs.

A WordPress post may save its title or other panels even when relationship validation fails. Read the notice and reload the saved relationships. The new panels are basic record editors. They do not publish a new weekly page, schedule a pin, approve advocacy, send email or import JSON.

## Data ownership

| Structure | Storage and behavior |
|---|---|
| Jurisdictions | Ten stable keys from scca_jurisdictions(). An extension can add regions through the matching filter. Keep keys stable. Bodies may serve several jurisdictions. |
| Governing bodies | Internal scca_body posts with area keys, official source and participation directory. |
| Meetings | Existing scca_meeting posts own the date, time, location and legacy display. Added body, optional source key and schedule status. |
| Agenda items | Internal scca_item posts belong to one meeting when linked. Separate occurrences can share issue, action and partner IDs. Staff lookup via scca_agenda_items accepts an optional tag slug. |
| Issues, actions, partners and events | Existing public types remain intact. Added issue and action relationships are independent of old single-link fields. Related work is stored directionally. No reciprocal copies are created automatically. |
| Issue tags | Shared staff taxonomy scca_issue_tag on items, issues and actions. Term slugs provide the future JSON vocabulary. WordPress manages term assignments separately from post revisions. |
| Editions | Internal scca_edition holds a Pacific Monday, selected item IDs and coverage notes. Date validation runs when selections are saved. This is a working list, not a frozen email snapshot. |
| Placements | Internal scca_placement holds a target, optional geographic and meeting limits, display area, date window and review date. An issue may stand alone. No current homepage slots are replaced. |
| Outcomes | Internal scca_outcome links an occurrence to evidence, a result and an optional next item. |

[Schema and validation](../plugins/scca-site-core/organizing.php) · [Editor controls](../plugins/scca-site-core/organizing-admin.php)

Protected metadata uses the _scca_org_ prefix with revision support. The five internal post types have no public routes, REST exposure or search listings. The editor panel checks user capabilities, a per-record nonce and the loaded relationships before replacing values. Incomplete planning records are allowed. A save cannot certify accuracy or publication readiness. These records are not a secure store for secrets or supporter information.

A blank legacy schedule status or Scheduled retains normal Site Core eligibility. Pending, changed, cancelled and held records drop out of active Site Core queries and lose their Site Core action button. This does not retract previously sent messages, remove historic permalinks, change the independent calendar snippets or guarantee suppression in other plugins. Keep the legacy and new workflows separate until reconciliation.

## QA log

- **PASS** — Local WordPress 7.2 with the SQLite integration, default theme and disposable data. PHP 7.4.33 and 8.4.29 each passed all 25 [integration checks](../tests/check-organizing.php) using the extracted plugin. Covered an editor, an author and anonymous access, two items, three tags, week boundaries, pin scope, stale saves, invalid references, revision restore, cancellation and HTML output of the item panel.
- **PASS** — Local PHP 7.4.33 replacement of 0.2.1 preserved the test meeting metadata, eligibility and current Command Center settings. No automatic data conversion.
- **PASS** — The standalone homepage test initially stopped at a missing wp_list_pluck stub. Added the missing test helper. The unchanged theme's selection test then passed on both runtimes.
- **PASS** — PHP lint and ZIP integrity, plugin directory compared byte-for-byte against the extracted archive. SHA-256 for this candidate is cbcc8bddf3c5132d7531d1da3cefca2533393a981db298f3bcd0e2f8aeee6935.
- **NOT TESTED** — Hosting environment, MySQL/MariaDB, PHP 7.2, full browser workflow, mobile and keyboard usability, external delivery and production restore. No WordPress server was modified by this checkpoint.

Reproduce on a disposable local WordPress site with WP_ENVIRONMENT_TYPE set to local and this plugin active. The integration test creates and removes local fixtures and a temporary user. Never run it on staging or production.

```sh
python3 tools/package.py /tmp/fresh-output --plugin-only
php tests/check-home.php
SCCA_DISPOSABLE=yes php tests/check-organizing.php /absolute/path/to/local/wordpress/wp-load.php
```

## Next work

Define the companion JSON schema against these records. WordPress IDs are local. Match external identities with verified provider keys and explicit crosswalks. Add duplicate detection, immutable edition exports, missing-link checks after parent edits, tag review and an approval gate before any public rendering. Large directories will need searchable controls. Revalidate meeting dates, eligibility, deadlines and placements before publishing. A stored issue link alone cannot authorize a campaign.

To back out on a test copy, restore the prior plugin files. The extra records and metadata remain in the database. Earlier versions ignore the new cancellation status. Use the old pause control before reverting any affected public meeting.
