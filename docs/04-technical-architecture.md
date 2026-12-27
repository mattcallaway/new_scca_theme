# 04 | WordPress architecture, integration, migration and quality plan

**Mobile-first requirement.** Design every public page, external form journey and WordPress staff workflow for phones first. Preserve full functionality on larger screens. See [mobile acceptance tests](10-mobile-first.md).

The [WordPress Command Center](09-wordpress-command-center.md) brings homepage editing, weekly selection and import review together. Staff corrections survive repeat imports. Shared edits show their impact before publication, and internal notes stay private.

**December 27 snapshot update.** See [backup audit and weekly meetings plan](08-backup-audit-and-meeting-renewal.md) for observed builder dependencies, calendar coverage, date handling and migration checks. This offline review advances P1. Live source health, actual form behavior and media parity still need verification.

**Status:** proposed technical approach. Confirm WordPress version, active architecture, plugin dependencies, host features and editor needs privately before adopting.

The [technical map](11-technical-map.md) recommends one block theme and one portable SCCA Site Core plugin with six modules. It identifies which services to reuse, what to build and when optional dependencies are justified.

## 1. Architecture principle

Separate how the information is organized from how it looks. A theme redesign should not make public information disappear when the theme changes again. A theme is presentation; durable content types, relationships, status logic, and integrations belong in WordPress core or a small portable site functionality plugin.

Use WordPress, keep server-rendered public pages, and minimize dependencies. Treat [DESIGN.md](../DESIGN.md) as the visual contract, with approved tokens mapped to theme.json/CSS only after review; favor native semantic WP blocks, real editorial lists, and a minimal custom pattern set over generic external UI kits. Avoid a headless rewrite, front-end framework, or a complex custom database for the initial project. Those are different projects requiring a proven need. PHP and JavaScript should be additive and progressively enhanced.

## 2. Theme strategy options

| Option | Strengths | Risks | Decision criterion |
|---|---|---|---|
| Native block theme + WordPress core blocks/patterns, small site plugin | Modern WP editing, shared style tokens, editable templates, portable content, fewer page builder requirements | Site Editor training, old builder migration, database-stored overrides can drift from Git, compatibility unknown | Preferred if actual WP environment, required plugins and editor practices support it |
| Custom classic/hybrid theme + block editor for content and theme.json | Mature PHP templates, predictable source-controlled layout, useful if important old integrations require it | More PHP ownership and harder whole-site editing, potential duplicated styling | Fallback if staging audit exposes blockers for block theme |
| Child theme of maintained theme | Fastest way to test layout, inherit fixes | Parent dependency, potential old builder coupling, limited architecture flexibility | Only if parent demonstrably meets performance/accessibility and design goals |
| Continue existing builder, restyle | Least initial content migration work | Preserves layout lock-in and fragmented homepage editing, may constrain semantic output | Short-term compatibility bridge only, not assumed long-term strategy |
| Headless CMS and custom front end | Tight custom experience | Extra hosting/build/preview/cache/search/SEO/auth work, higher maintenance for small staff | Not recommended unless a future requirement cannot be met with native WP |

Official WordPress guidance:
- [Theme types](https://developer.wordpress.org/block-editor/how-to-guides/themes/).
- [Theme handbook: global settings and styles](https://developer.wordpress.org/themes/global-settings-and-styles/introduction-to-theme-json/).
- [Custom post types should live in a plugin](https://developer.wordpress.org/plugins/post-types/registering-custom-post-types/).

Do not pin a theme.json schema version, PHP runtime or WordPress minimum version until environment is checked and a compatibility matrix is documented.

### Proposed future tree (no code yet)

```text
README.md
docs/
theme/
  style.css
  theme.json
  templates/
    index.html
    front-page.html
    page.html
    single.html
    archive.html
    search.html
    404.html
    [type-specific templates when justified]
  parts/
    header.html
    footer.html
  patterns/
    [editorial and task-based patterns]
  assets/
    css/
    js/           # only progressive enhancement when needed
    images/       # only owned/licensed approved assets
plugin/
  scca-site-core/
    scca-site-core.php
    includes/
      [register records, fields, validation, queries, integrations]
tests/
  [fixtures, unit/integration, accessibility and browser smoke tests]
migration/
  [versioned script and mapping manifest; no data dumps in public Git]
```

One deployable theme, one proposed separately deployable site plugin, no production credentials. Decide whether plugin ships in same repo or separate only after ownership/versioning clarified.

## 3. Responsibility boundaries

| Layer | Owns |
|---|---|
| WordPress core | Standard posts/pages/media, revisions, roles, taxonomies, canonical links, search baseline, block editor |
| Theme | Global design tokens, templates, layout, CSS, template parts, patterns, accessible front-end presentation |
| Site functionality plugin (if approved) | Durable CPT/metadata/taxonomies; relations; canonical query helpers; expiry/verification logic; editor controls; source validation; calendar adapters or safe integration glue if needed |
| Existing specialized plugins/services | Confirm roles first: forms, CRM, calendars, payment processing, caching, SEO, backups, spam prevention or other service-specific responsibilities |
| Content owner/editor | Accurate facts, authorized positions, sources, publication review, review date, selecting featured record |
| Repository | Code + sanitized documentation and fixtures; no production DB, uploads, secrets, real member data or private internal records |
| Hosting/staging | Backup, HTTPS, access controls, deploy/rollback, scheduled tasks, cache and environment config |

No payment details, volunteer data or member records in the public content model or theme. Public donation and signup should link/embed trusted existing workflows, preserving ownership and consent. SCCA and CAFE or other affiliated entities must not be silently conflated.

## 4. Public editorial functionality

### Minimal viable content implementation

1. Existing pages/posts remain intact. Prioritize the organizing homepage, issue/action and weekly agenda-item flow; retain readable article/archive styles.
2. Pilot a durable Issue record type if normal pages + metadata do not meet required relationship/aggregation needs.
3. Pilot Event metadata (reuse existing event plugin if it already meets needs) to distinguish date/state from article publish date.
4. Pilot Meetings to Watch and Action Alert fields, using existing calendar as a source and editor review for public agenda interpretations.
5. Election cycle may be a normal page with structured repeating blocks initially. Escalate to structured records only if filtering/scale demand it and link handling is safe.
6. News gets kind, topic, jurisdiction and related issue as needed; no need to migrate every article into a new type.
7. Permit source-linked public outcomes. Pilot coalition directory and role-bearing initiative relationships, reusable approved form bindings and placement slots; choose the smallest model covering the actual organizing workflow. See [07](07-organizing-hub-and-action-modules.md).

### Query and date rules

- Store date-only independently of unknown time; zone-aware timestamps for actual known times. Use Pacific-local boundaries for calendar displays.
- Select upcoming events by event start/valid cancellation rules, not post date. Historical events remain public.
- Active action is an authorized published record with a verified action destination and applicable start/end or explicitly reviewed ongoing status, not simply a future timestamp.
- No “current” feature when date expired, status unknown, record unpublished or cancellation recorded. Clear/update cached pages when expiry or editorial state changes.
- Use shared helper/query policies so home, topic archive, search, related cards and calendar agree. Test deterministic date boundary behavior and fallback with fixed test clocks.
- Avoid expensive broad meta queries. Measure before adding indexes/custom storage or dedicated search. Limit queries, paginate, avoid all-post loads, cache public non-personalized results, invalidate on source/content changes.
- Use a canonical identity key per imported item, e.g. source/provider ID + jurisdiction/body; avoid conflating distinct agenda items in the same meeting. Store provenance and last successful sync separately from last fetch attempt.
- Never infer an editorial position, verified time, approval or decision outcome from missing metadata. Surface unknowns and exclude from urgent modules when appropriate.

### Site Editor guardrails

- Reusable templates and patterns, locked structural layout where necessary but editor-controlled body and selections.
- Consistent field labels and validation. Show preview of cards and actual archive output before publishing.
- Review archive status and source links as part of editor checklist.
- Global header/footer and tokens should have a defined maintainer. Avoid competing template overrides in database and Git: document what changes are allowed in UI and how updates are exported/versioned.
- Avoid a giant editable homepage with arbitrary HTML and duplicate lists. Use a constrained placement editor for record references, ordered slots, optional scheduled promotion/expiry, preview and revision. Keep weekly meetings and support routes prominent. Validate record eligibility independently of editorial placement.
- If editor needs freeform article or event-specific layout, offer patterns rather than requiring code.
- Maintain revision history and safe access controls; no blanket escalation of editor privileges.

### Integrations to inventory and verify before implementation

| Area | Public clues | Private read-only discovery needed | Proposed approach |
|---|---|---|---|
| Theme/page builder | Homepage public DOM shows builder-like identifiers | Active theme/child theme, stored builder metadata, custom CSS, widgets/templates, shortcode usage; document private details securely | Preserve builder during migration until representative fixtures work under replacement |
| Local meeting calendar | Public calendar filters and homepage agenda feed | Source/provider, original code/plugin, sync schedule/timezone, parsed time fields, failure paths, current cache, data owner | Retain functionality; separate public all-meetings feed from staff-selected agenda brief |
| Membership and donation | Existing support/donation destinations and some external action-form links | Current service/provider, authorized form/embed URLs, tracking requirements, recipient language, sandbox/test flow | Preserve links/form IDs via approved configuration; do not collect credit cards in WP |
| EveryAction advocacy and reusable actions | Account/package and sharing options not yet verified | Inventory approved URLs, supported link/embed methods, owner, purpose, confirmation/consent, safe test method | Reusable form binding; link baseline with supported accessible embeds and hosted fallback; no arbitrary scripts/CRM/payment data in WP |
| Weekly edition and partner records | Public fields and partner permissions unconfirmed | Review authorized public weekly items, stable links, evidence and roles | Ordered agenda item references with public issue/action links; verified partner relations and curated feature eligibility; no auto-send/publish |
| Volunteer/newsletter/RSVP | Board Watcher CTA, event RSVP, action alerts | Approved destinations, privacy/consent, submissions ownership, confirmations, external service dependency | Reuse service; use accessible fallback link; never test real member submission without explicit approved plan |
| Contact form | Form fields and CAPTCHA publicly visible | Actual form handling, routing owner, spam protection, expected validation and notification | Re-render or retain plugin, test using authorized safe staging address |
| SEO/analytics | Existing indexed routes/archives | Current SEO plugin/config and analytics access, canonical metadata, sitemap, consent rules, inbound traffic reporting | Baseline, preserve metadata where appropriate; aggregate privacy-conscious measurements only |
| Media | Homepage hero, article images, gallery | Rights/credit, dimensions, externally hotlinked assets, storage, media usage in old builder | Reuse approved assets; optimize, use responsive sizes/native lazy loading where appropriate |
| Hosting and backups | Not assessed | Private host/staging, backup verification, restore plan, deployment access and scheduling environment | No production work until staging restore/rehearsal proven |
| Custom code | Not assessed | Private inventory of snippets, custom widgets/shortcodes/JS/CSS and ownership | Move only needed behavior into documented, narrowly scoped components |

Do not store secrets, active plugin versions, private URLs/tokens, server topology, security gaps, CRM identifiers that expose data, or analytics user-level records in the public project. A sanitized compatibility summary can identify generic functionality and decisions without exposing security-sensitive details.

## 5. Legacy migration method

**No destructive bulk migration and no direct theme switch on production.**

### A. Snapshot and measure (read-only / privately authorized)

- Inventory pages/posts/attachment usage, categories/tags, CPTs and statuses, legacy builder content, URLs, menus, widgets, options, active integrations, published forms and current redirects.
- Build a public URL manifest and restricted migration mapping with stable WP IDs where necessary; do not attach a real export to Git.
- Identify high priority pages by current needs, verified analytics and inbound links if available. Establish baseline for search, rendering, important tasks, redirects and forms.
- Verify backups and documented restore on staging before making changes.

### B. Local/staging rehearsal

- Use sanitized fixture content or access-controlled staging clone with private/personal data removed or protected appropriately. Keep staging out of public index.
- Build new theme independently. Rehearse working article, page, archive, issue, event, calendar and old embedded components alongside legacy site.
- Test that deactivating theme does not remove durable records. Switching from old theme may expose old builder shortcodes/layout markers; detect and design a content migration bridge before removing any dependency.
- Never overwrite original raw content automatically. Version migration transformation with dry-run output, source ID, destination ID, disposition, warnings, checksum where useful, and reversible procedure.
- Reconcile counts: source count by status/type, mapped count, unchanged count, archived count, transformed count, exception count. Every source record has one disposition and any duplicates justified.
- Prove repeated run is idempotent (no duplicate posts/tags/relations). Validate URL/email hyperlinks and images in staging.

### C. Redirect and legacy policy

- Keep original slugs wherever possible. For moved canonical pages, one-hop permanent redirect to meaningful equivalent; retain old content if no accurate equivalent exists.
- Do not redirect all deleted or unfamiliar URLs to home. Preserve appropriate 404/410 decisions only after review.
- Keep historical articles dates and links. Mark older campaigns as archives or awaiting review instead of making them vanish.
- Update internal links to canonical destinations and verify navigation, sitemaps, canonical tags, Open Graph, structured data and search index.
- Address the known external/mismatched CTA only after verification; do not automatically rewrite all external links.
- Reconcile route collisions: /campaigns/ vs /topics/campaigns/; /topics/news/ vs a proposed news path; /topics/events/ vs proposed events hub; past event pages; /donate/ vs /support/.

### D. Approval and rollout (future, separate authorization)

- Freeze architecture and content mapping; get editorial and technical acceptance. Ensure transition plan for new content created during staging work.
- Take full verified backup, record exact deployed code revision, compatibility plan and rollback authority. Rehearse backup/restore, theme switch and plugin changes with staging.
- Deploy only approved version in agreed window. Smoke test key URLs, forms, filters, agenda/calendar, image and navigation output, redirects and cache.
- Rollback if material content loss, donation/signup failure, broken high-priority links, stale time-bound CTA rendering, or critical accessibility/runtime regression. Data changes may require restoring affected content/mapping in addition to switching themes.
- Monitor public errors, search indexing, form delivery, cache/date expiry and feedback; do not infer success merely from a homepage load.

## 6. Performance, quality and SEO acceptance

Targets (not measurements of current site):
- Core Web Vitals goals at 75th percentile when field data is available: LCP <= 2.5s, INP <= 200ms, CLS <= 0.1. Establish baseline then set project budgets. Reference [Web Vitals](https://web.dev/articles/vitals). Lab testing is not field measurement.
- Fast HTML delivery and server-rendered core content; no front-end JS needed to read issue, article, event or meeting instructions. Avoid heavy hero slider, redundant fonts, unnecessary icon libraries and third-party scripts.
- Use native responsive images, dimensions and appropriate lazy loading below fold. Manage compressed images and avoid lazy-loading critical lead image if used.
- Cache non-personalized query results without serving stale deadlines. Define TTL and explicit invalidation; calendar failure shows last successful check and verified/unknown status rather than fictional events.
- Unique descriptive title and meta description, visible one-page semantic summary, canonical URL, relevant breadcrumbs and structured data only when semantically accurate. Old content should be indexed or noindexed through approved policy, not blanket deletion.
- No accessibility regressions on key user tasks. See experience plan; independently test with user keyboard and at least one screen reader.
- Inputs escaped/validated and outputs escaped according to WP context. Use nonces/capabilities for administrative mutations and avoid unexpected public REST fields. Never expose drafts, private metadata or private records. Use standard WordPress APIs and least privilege.
- No unnecessary consent-sensitive tracking, no hidden targeting or collection of personal records by theme.
- Testing includes theme/unit/plugin checks where appropriate, staging integration tests, content fixtures, manual desktop/mobile QA, date-state query tests, forms in approved test mode, link checker and visual regression of representative pages.
- On site switch, verify content persists if presentation changes, and the old theme/backup recovery procedure remains valid.

## 7. Decisions requiring technical discovery

- Theme type and minimum supported runtime.
- Whether legacy builder can coexist temporarily and which legacy routes need migration.
- Whether existing event and calendar systems can supply verified lifecycle fields and whether a minimal adapter is needed.
- Content storage and editor UI for issue relations and dates.
- Plugin ownership, update model and documentation; whether site functionality should be separate repo eventually.
- WP search baseline vs enhancement; do not add an index before realistic content tests.
- Hosting/stage/deploy and rollback method.
- Form accessibility, ownership, test mode and integration boundaries.
- Whether search/analytics data can be reviewed safely at aggregate level.

The current phase is to answer these questions and approve a specification, not install a new theme or plugin.
