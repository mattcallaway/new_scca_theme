# SCCA design contract | Grassroots organizing hub

**Canonical baseline:** Read [docs/00-canonical-baseline.md](docs/00-canonical-baseline.md) first. The approved homepage layout is `main` / `0.4.0-alpha.1` (`theme/scca-action/public.php` + `public.css`: reporting-first 3-column desktop opening band — Feature copy | Photo | `#local-finder`, followed by full-width `Meetings to Watch` and editorial bands). **No AI-generated imagery and no illustrations at all** — genuine SCCA/local photography only. Opt-in Lorem ipsum is allowed only as clearly labeled staging text (off by default, excluded from production). **Georgia** (headlines) + **system sans-serif** (UI/body) ship for launch; **Source Serif 4** + **Source Sans 3** are an optional post-launch self-hosted upgrade.

**Mobile-first requirement.** Design every public page, external form journey and WordPress staff workflow for phones first. Preserve full functionality on larger screens. See [mobile acceptance tests](docs/10-mobile-first.md).

**Version 0.4, December 27, 2026.** Design specification for the staging prototype. The user's requirement for distinct, non-generic design is binding. The creative choices and sample tokens below are proposed for review, not approved brand standards. See the staging guide for implementation status.

## 1. Identity and purpose

SCCA is a long-established local environmental and grassroots political organizing organization. Its website should work as a useful, independent organizing hub for public education, action and coalition building: informed, local, clear, engaged, and genuinely human. The visitor should identify the organization's purpose, see a relevant local issue or decision and know how to take meaningful action quickly. It should remain valuable even if the visitor never donates, subscribes, or volunteers.

**Contemporary environmental advocacy** is the selected direction. Pair SCCA’s original leaf wordmark and real local organizing imagery with concise issue explanations, visible deadlines and specific next steps. See the [brand and language plan](docs/12-brand-and-language-plan.md) for logo comparisons, proposed visual tests and English-only first release.

- Lead with useful substance: current priority, stakes, upcoming decision, source, dated status and a meaningful action. Membership/donation and coalition routes stay easy to find.
- Let text hierarchy, alignment, meaningful white space, and editorial rules organize the page. Most content is not a card.
- Use locally relevant photographs with provenance, rather than generic nature/people stock images or generated imagery. **No AI-generated imagery and no illustrations at all** (genuine SCCA/local photography only).
- Keep the site recognizable across homepage, article, issue, meeting, election, event, resources and participation pages. Consistency is about the visual system, not making every page the same.
- Readable and welcoming for older members, newcomers and mobile users. Optimize for finding information, not for design-award aesthetics or a SaaS conversion funnel.

### The recognition test

Cover up the logo and ask: could this be the website of an unrelated tech startup, nonprofit or generic environmental charity if we changed three nouns? If yes, revise the composition, authentic content and assets. The site should be identifiable by the local focus, editorial hierarchy, organizing history and chosen visual system. Merely swapping green for purple or serif for sans-serif is insufficient.

## 2. Proposed visual tokens

Palette is a working candidate grounded in the existing green identity and Sonoma County landscape; approved brand assets and contrast testing still matter. Use a limited set of named roles. Do not add new colors or arbitrary dimensions to make an individual section look “more interesting.” Token changes go through review and are recorded below.

| Token | Provisional value | Role |
|---|---|---|
| paper | #FAF8F2 | Warm near-white reading background |
| surface | #FFFFFF | Forms, image captions or exceptional contrast surface |
| ink | #212820 | Primary readable text |
| ink-secondary | #505A50 | Metadata, dates and explanatory text; not washed-out gray |
| evergreen | #1D5538 | Primary brand/action color, header emphasis, signature rule |
| evergreen-hover | #123D28 | Primary actionable hover |
| link | #205E46 | Inline links with underline, distinguishable without color |
| quiet-surface | #E9EFE6 | One editorial grouping where needed |
| rule | #C9D0C5 | Nonessential decorative divider only; not control boundary |
| control-border | #747E75 | Functional input/interactive boundary; test contrast in actual state |
| focus | #99501D | Visible focus outline; ensure contrast against adjacent colors; use dual outline where required |
| caution-text | #854519 | Caution or deadline attention, with literal status |
| caution-surface | #FCF0DE | Occasional caution background |
| alert-text | #8B342C | Error, closed/canceled or urgent verified state, with plain text |

Calculated static candidate contrast ratios (sRGB, rounded): ink/paper 14.24:1, secondary/paper 6.77:1, evergreen/paper 8.21:1, link/paper 7.19:1, white/evergreen 8.72:1, caution/caution-surface 6.52:1, alert/paper 7.53:1. Focus/paper 5.62:1. The decorative rule is intentionally low contrast (1.49:1); never use that alone as a required interactive boundary. These are calculations on color values, not a claim that any future page meets WCAG.

### Typography

**Launch typography (locked in [docs/00-canonical-baseline.md](docs/00-canonical-baseline.md)):** **Georgia** for editorial titles and feature headlines; **system sans-serif** for navigation, metadata, forms, lists, utility UI, and body copy (zero external font overhead). Optional post-launch upgrade: self-hosted **Source Serif 4** + **Source Sans 3** after confirming font licenses, loading budgets, and accessibility. *(Doc 12's inverted sans-headline/serif-body proposal is retired.)*

- One typographic voice per heading: no alternating serif/sans, italic words or gradient words for decoration.
- Provisional sizing: feature display 40–52px desktop, 30–38px mobile; article title 34–44px desktop / 28–36px mobile; H2 26–32px; H3 20–24px; body 17–18px at 1.55–1.65 line-height; utility 15–16px; metadata 14px. Use responsive rem/clamp tokens, not fixed pixel text. Respect user zoom and default sizing.
- Weights: normal 400, semibold 600, bold 700 when supported. No all-caps body or lengthy tracked labels. Date/number alignment may use tabular numerals.
- Reading column aim 60–75 characters. Headings wrap naturally. Never enforce a line clamp on essential text; no fixed-height boxes requiring every article title to be identical length.
- Logo typography remains from approved assets. No fake wordmark re-creation.
- Use visible descriptive link text, with underline for inline content links. Navigation current item has more than a color change.

### Layout, spacing and shape

- Spacing steps: 4, 8, 12, 16, 24, 32, 48, 64 CSS px equivalents; convert to rem for accessibility where appropriate. Major section rhythm should serve content density, not huge uniform blank gaps.
- Page width candidate: 1180–1240px max, generous 16–24px small-screen gutters and 32–40px wide gutters; readable inner columns narrower. Rather than a rigid grid of equal rectangles, use editorial columns (roughly 2:1 feature/briefing) and rules, lists, inset source notes.
- No omnipresent radius: flat editorial surfaces and image crops (0); buttons/inputs 3–4px; exceptional interactive panel 4–6px with a purpose. No stadium pills except a truly compact removable filter chip if appropriate.
- No drop shadows for standard article lists, sections or navigation. A subtle shadow is allowed for an actual overlay/menu if required to distinguish elevation. No gradients, glow, glass blur, grain overlays or 3D shapes by default.
- Real photographs predominantly rectangular; a consistent editorial treatment, natural colors, accessible alt and caption/credit. Crop to support the story, not just to fill a grid. Fallback no-image composition is a first-class layout.
- One intentionally emphasized item per section. Alignment and whitespace establish relationships; dividers are appropriate in headlines/meeting indexes. No ornamental icons or decorative numbering.
- No full-screen above-the-fold marketing hero; show information and navigation in the first useful viewport. Header size is tested against actual menu, logo, zoom and small-mobile needs, not fixed by arbitrary height rule.

## 3. Layout families (distinct jobs, common visual language)

### Homepage: modular organizing front door

Compact header with SCCA identity, action-oriented navigation, search, visible Donate and a clear Join/Renew route. Use a compact approved mission identifier where helpful.

Desktop: the approved `0.4.0-alpha.1` layout (`theme/scca-action/public.php` + `public.css`) — a 3-column reporting-first opening band (Feature copy | real local photograph | `#local-finder` community picker), followed by the full-width `Meetings to Watch` band (4-meeting chronological cap + full calendar/hub link) and lower editorial sections. When no verified lead exists, use eligible reviewed records or a concise fallback without false urgency.

Below: active actions, compact issue directory, upcoming events, coalition initiatives and support; unique contextual updates and election guidance where relevant. Modules may be reordered/featured according to reviewed priorities, but weekly meetings and support routes remain accessible. Staff select reusable records with scheduling, expiration and validation; no custom homepage HTML, duplicate cards, autoplay or carousels. See [organizing hub](docs/07-organizing-hub-and-action-modules.md) for placement policy.

Mobile: follow the same semantic task order, including actionable next steps and meetings early. Keep giving clearly discoverable in header/mobile navigation. Long titles, no image, no current Working Edition and expired actions must still look intentional.

### Issue and campaign page: understand and act

Title, geography, meaningful status and last review; summary of stakes; next verified decision or last known milestone; clearly attributed SCCA position or documented activity; source links; chronological updates. Place active verified campaign actions and linked agenda items early, alongside clear priorities; show coalition roles. Use a main reading column and modest supporting index/timeline at wide widths. On small screens, inline relevant source/next-decision information in task order. No fake metrics, status badges without source, or identical cards for every source.

### Meeting/decision brief: compact civic agenda

Schedule as a true readable list (or semantic table if columns are meaningful). Clear date/time, body and item. Prefer text over decorative icons. Details give issue summary and why it matters with official agenda/source and participation path if known; unknown, canceled and postponed states are precise. Distinguish SCCA's selected items from the comprehensive public calendar.

### News and article: regional editorial

Headlines, real dates, captions, optional thumbnails, readable excerpts, topic/issue relationships. News is not a mosaic of interchangeable image cards. Use a dominant recent item only when hierarchy serves the reader. Article templates provide a focused reading column, citations, related issue and corrected/updated information where needed. No second competing hero above article title.

### Election cycle: reference, not promotion

Dates, election cycle, jurisdiction, race or measure, documented recommendation/position and rationale. Show outcome separately if verified. A historical slate remains navigable but cannot look like a live voting alert. Compact list/table comparison with accessible mobile behavior. No speculative score, fake endorsement or invented counts.

### Events and take action: purposeful activity

Date/time, venue, host, details, active RSVP/action status. The visual priority is actual opportunity and meaningful deadline. Closed items remain readable in archive with no stale CTA. One primary action per purpose, not repeated identical “learn more” or “get involved” buttons.

### Coalition and partner work

A discoverable directory with clear public relationship roles, partner-led or joint initiatives, relevant issues, events, and appropriate external links. Use real approved partner identity; avoid a decorative logo wall or implied blanket endorsement. Partner records can occupy featured placement with clear attribution.

### About, history and support

Real people, events and institutional history; approved public language and correctly attributed contributions. Use dated records/photographs for history, avoid giant unlabeled statistic strips, decorative awards, quote walls or AI illustrations implying real field work. Keep persistent Donate and accessible Join/Renew routes, trusted support links and approved donation language. No donation gate or intrusive popup. Design specificity comes from organization, geography, history and work.

## 4. Components and motion (semantic before cosmetic)

| Element | Convention |
|---|---|
| Standard actionable button | Flat evergreen, white label, 3–4px corners, real verb and object if needed; visible focus; disabled states understandable. No gradient or glowing outline. |
| Secondary action | Text link or restrained outlined control, not a second primary button. No adjacent redundant destination. |
| Metadata | Plain text such as “Reviewed Dec 18, 2026” or actual jurisdiction/date, only if relevant. Never “FEATURED,” “LATEST,” “DISCOVER,” or generic eyebrows purely for decoration. |
| Status | Literal labeled state plus date where applicable; not color-only. A small label is justified when it changes meaning (canceled, archived, active deadline). |
| Article/issue list | Semantic list; headline, readable excerpt and relevant date. Optional thumbnail with rights and rationale. No boxes unless an interactive or contextual boundary is actually needed. |
| Meeting list | Chronological with date labels, decision body, title, time and source as appropriate. No repeated dates in both label and description. |
| Filters | Clear accessible label and current selections; native controls where practical; removable filters only when genuinely active; search/back state works. |
| Menu/overlay | Keyboard, touch and focus behavior; explicit open/close, no hover-only links; minimal motion. |
| Forms | Labels, instructions only where useful, accessible validation and error/success states; preserve existing workflows and authorization. |
| Data display | Use real sourced data, units and dates. No decorative statistics, simulated records or fake proof. |
| Source links | Specific meaningful destination; distinguish official record from SCCA interpretation when needed. |

Motion should help the visitor understand changes: menu disclosure, focus, button feedback. Ordinary updates, search, links and filtering should be responsive without entrance effects or artificial delay. No scroll-triggered fade on every section, marquee, autoplay, parallax, or motion-led homepage. Prefer CSS transitions on applicable properties, around 120–200ms if needed, avoid transition: all; reduced-motion mode removes nonessential motion. Do not add a JS animation library just for a subtle hover.

## 5. Editorial copy rules

The no-ai-slop repository is about writing, not a visual-design detector. Its editing concerns are useful to SCCA copy. Preserve specific organizational voice and established policies; do not use a generic writing template.

- Actual headline subject plus local stakes: explain the issue rather than the site's ambition.
- Plain verbs and concrete nouns. Avoid canned uplift, vague transformations, theatrical fragments, binary contrast clichés, inflated superlatives, “unlock,” “empower,” “make a difference” as empty copy, and introductions that restate the heading.
- Headings are headings, not heading + eyebrow + tagline + introductory paragraph + summary of the same meaning. Remove redundant secondary labels and descriptions while preserving needed instructions, dates, error messages and accessibility labels.
- Never fabricate quotes, statistics, endorsements, outcomes, supporters, logos, photos, public dates, meeting details, testimonials, member impact or approval. Attributable claims must be verified and current; old claims remain clearly historical.
- In editorial/public communications follow SCCA voice and approved style, including no em dashes. No mass replacement in genuine source quotations; paraphrase rather than misquote if needed.
- For dates and deadlines use actual sources; if unknown, say unknown or omit an unnecessary module. A “take action” block is only shown for a legitimate action.
- If copy sounds like any nonprofit, revise using specific Sonoma County language and context. Do not invent a locally specific example to make a line persuasive.
- Do not change the approved mission, political position or legal/donation language without authority. Layout simplification does not authorize editorial changes.

## 6. Explicit reject list and exceptions

Reject a design whose composition is based on:
- centered oversized slogan, pill eyebrow, generic CTA and three equally weighted feature cards;
- repeating rounded card grids, nested cards, bento boxes detached from information hierarchy;
- glassmorphism, pastel rainbow/aurora gradients, glow, floating blobs, ornamental pseudo-3D imagery, sparkle icons;
- dark mode by default or low-contrast dim copy chosen only for appearance;
- interchangeable stock/generative photographs, repeated icons, false screenshots, placeholder testimonials, unsourced number strips;
- text whose only job is to decorate or restate surrounding structure;
- imported design system copied from a tech product, another newspaper, or a generic anti-slop aesthetic;
- arbitrary changes in font, radius, shadows, hex values or section rhythm between pages;
- flashy animations hiding weak structure, slow-loading assets, invisible focus or scroll/input jank;
- layout tuned for one perfect short title or desktop screenshot while mobile, long titles or missing data break.

Exceptions must be concrete and content-driven. A well-structured compact grid of comparable issue links, a status label tied to a real date, a card boundary for a selectable item, an accent panel for a genuine deadline, an accessible menu animation, or one meaningful impact statistic can all be right. Document the job, why simpler structure is insufficient, accessibility behavior, and owner approval. Do not overcorrect into a monotonous all-serif, nostalgic newspaper costume or inaccessible “brutalist” design. Good typography and working conventions matter more than avoiding every single indicator.

## 7. Anti-generic review workflow

Before creating code, read this contract, the information architecture, the existing-site audit, and the current status/decisions. Start with a single page's user task and verified content. Make a rough desktop/mobile sketch. Compare at least two different compositions, not two color themes. Collect real design references and inspect specific helpful principles without tracing their full interface.

Use a component proof before a full visual prototype: links and navigation, headline and metadata, meeting row, primary button in all states, no-photo article item, alert and expired state. Verify tokens and semantics. Iterate one distinct section at a time, record deliberate changes and exceptions. Build only after approval of planning and staging scope.

For each later visual prototype or pull request, run the design review in [docs/06-design-research-and-review.md](docs/06-design-research-and-review.md). Review actual rendered desktop/mobile pages and real interaction states. A heuristic detector may be an optional signal after authorization and inspection, never proof of authorship or replacement for usability.

### Change log

- 2026-12-27: Recorded the selected art direction and Spanish planning scope. Logo, typography and exact color applications remain proposals.

- 2026-12-27: Mobile-first scope now includes staff editing, imports, forms and external handoffs.

- 2026-12-27: User clarified action, coalition building and education as the purpose, not newspaper publication. Updated product and layout hierarchy; retained deliberate editorial craft and candidate tokens. See [organizing hub](docs/07-organizing-hub-and-action-modules.md).
- 2026-12-27: Added design contract in response to user's requirement for recognizable human art direction and provided anti-generic design references. Proposed local civic editorial direction and candidate tokens; exact visual assets/fonts and layout approval remain pending. No external skills installed.
