# 06 | Research synthesis and design craftsmanship review

**Mobile-first requirement.** Design every public page, external form journey and WordPress staff workflow for phones first. Preserve full functionality on larger screens. See [mobile acceptance tests](10-mobile-first.md).

**Date:** 2026-12-27. **Status:** Research and project-specific standards for planning. No dependency installed, no automated scanner or benchmark rerun, no theme built. The source list below combines the two batches of references provided by Matt. One source was repeated and reviewed once.

## 1. Research findings and project decisions

The articles and community discussions converge on a point: an underspecified brief invites an averaged design. Some focus on visual systems, some on writing, some on component reuse, some on critique. Many also promote tools. We should extract the shared principles and test them on SCCA's real jobs, not import all of their recommendations or confuse tool marketing with evidence.

| Source (user-provided) | Relevant insight | Decision for SCCA | Limits |
|---|---|---|---|
| [Peter Yang, no-ai-slop](https://github.com/petergyang/no-ai-slop) | Writing can become formulaic even when polished; preserve specific voice, edit for clarity and avoid boilerplate rhetorical patterns | Editorial review of headings, summaries, CTA labels and public copy; maintain authorized local voice | It is a writing review skill, not a website layout checker. No installation requested |
| [daily.dev, how to make websites not look AI-generated](https://daily.dev/blog/how-to-make-website-not-look-ai-generated/) | Reported test of 1,100 generated pages using different model/setup combinations. Unnecessary secondary labels, prominent statistic rows, badge-heavy headlines, low-contrast dark UI, gradient use and mixed-face headlines are recurring signals. Effects vary by setup | Reduce redundant UI text; use custom DESIGN.md; conduct a page-by-page heuristic review after rendering | Their reported scores are tool-specific, not proof of authorship, quality, generalizable accuracy or SCCA performance. No independent replication |
| [Abhijay Vuyyuru, How to Make Your Website NOT Look Like AI Slop](https://abhijayvuyyuru.substack.com/p/how-to-make-your-website-not-look) | Specify audience and purpose, bring references, approve strategy before code, refine sections individually and verify actual interactions | Art direction and page-by-page task briefs precede creation; preserve decisions; report test evidence | Written principally for landing pages. Do not force SCCA into one conversion funnel |
| [MindStudio, design system approach](https://www.mindstudio.ai/blog/claude-design-avoid-ai-slop-design-system) | Give concrete tokens and negative constraints; test one component before expanding; keep shared design specification current | One SCCA contract at repository root, plus review before novel designs; provisional named tokens and exact roles | Vendor content; its example palettes and font choices are not SCCA branding; no tool adoption implied |
| [Mohamed Elkholy, Anti-Slop Framework for AI Frontend Craftsmanship](https://moelkholy1995.medium.com/beyond-make-it-beautiful-the-anti-slop-framework-for-ai-frontend-craftsmanship-c99bbee6c994) | Strategy and layout decisions before code; explicit composition, interaction restraint, typography, accessibility and final audit | Responsive content-led composition, native controls, purposeful motion, independent visual and functional review | Examples target React/Tailwind and design skills; native WP constraints differ |
| [James Presbitero, 5 AI Website Design Tips](https://unpromptable.substack.com/p/5-ai-website-design-tips-for-websites) | Develop taste, use real assets, make a rough sketch, direct iteration and evolve brand-specific decisions | Actual SCCA photos/archives/identity assets, reference board and multiple wireframes with owner critique | Personal experience; no guaranteed conversion or external tool claims adopted |
| [r/lovable discussion](https://www.reddit.com/r/lovable/comments/1txecyk/how_do_you_stop_aibuilt_websites_from_looking/) | Some builders report drift toward generic default styling. Commenters suggest a locked moodboard/spec, section-by-section critique, more meaningful headings, real photographs; others emphasize usefulness over design awards | Check real usability first; preserve distinctive composition across iteration, remove decorative labels, use real local photos, compare desktop/mobile | Anecdotal opinions and potential promotions, not a controlled evaluation |
| [r/vibecoding discussion](https://www.reddit.com/r/vibecoding/comments/1ubewk8/any_advice_to_escape_the_ai_slop_web_design_look/) | Sketch deliberately, specify visual and interaction decisions, use reference systems selectively, establish user task, test mobile | Take useful structural principles from several references and define original SCCA patterns and reusable tokens | Community advice is varied; do not duplicate existing commercial sites or accept all recommendations |
| [Artem Himich, AI website design without AI slop](https://artemhimich.com/blog/ai-website-design-without-ai-slop) | Specific section references and proven components may improve execution compared with vague prompts | Look at real patterns for navbar, useful typography/section arrangements and state behavior. Use WP core/accessible components first; selectively adapt a reviewed pattern if worthwhile | Studio article includes paid library promotion and animation-heavy examples. References are not automatically licensed, and copying full designs or fancy motion would undermine purpose |

## 2. What the sources do *not* establish

- No color, font, shadow, component or radius proves that a website was AI-generated.
- Eliminating purple gradients and pill badges does not establish a distinctive identity. A standard emerald nonprofit palette with a serif headline and card grid can still look generic.
- The conclusion is not to introduce complexity, irregularity, unconventional navigation or motion to disguise how work was produced. Design for SCCA's audience. Some familiar accessible conventions are desirable.
- A heavily animated high-end studio homepage is not evidence of a better issue reference page or meeting calendar. The site must be a trustworthy civic tool first.
- The best tool for one LLM/setup may degrade others. We will not install a stack of third-party skills or automated packages merely to chase scores. No scheduled recurring task requested.
- Inspiration is not authorization to reproduce distinctive proprietary layouts, copyrighted images or unsourced claims. Extract useful principles and make an original design.

## 3. Creative exploration plan

Before theme coding, gather a small reference board with 10–15 examples, annotated individually. Include relevant examples of actual local or regional editorial publications, credible environmental/civic nonprofits, public meeting/calendar tools, archival reference sites, and typography/layout studies. These are research categories, not selected references. Choose relevant examples and inspect them in a later approved research stage.

For every reference, record what it does well (headline rhythm, mobile nav, meeting list, captions, archive filters, hierarchy, editorial grid, readable issue summary), what is unsuitable, what can be adapted as a principle, and actual source/license constraints. Avoid assembling ten examples from AI design showcases alone.

Collect actual approved SCCA assets before choosing exact look:
- original logo variants (and meaning of green), brand materials, newsletters/mailer examples;
- real Sonoma County/organizing photos, captions/permissions, historical images, existing event illustrations;
- approved public mission and organization identity, appropriate headline/copy cadence;
- examples of primary content types: one issue, article, meeting/decision, election cycle, past/upcoming event, action and verified victory;
- representative long titles, missing photos, dates/status combinations, old campaign assets.

Evaluate these layout directions with same actual content and user tasks:

**A. Modular organizing front door (recommended):** compact identity, reviewed lead issue/action/event/coalition initiative, prominent linked Meetings to Watch items, concrete actions, issues, events and coalition directory; persistent member support. Employ editorial rhythm and real assets without newspaper positioning. See [07](07-organizing-hub-and-action-modules.md).

**B. County field guide:** topic and jurisdiction discovery, practical issue indexes, locality and photographs, prominent participation paths. Useful for searching history and policy background. Guard against becoming a tourist guide or map-heavy decoration.

**C. Grassroots bulletin:** compact, high-information weekly briefing combined with issue indexes and actions, less imagery and a distinct signature header. Useful when time-sensitive organizing is prominent. Guard against reducing the site to an email newsletter or cluttered activism feed.

Create low-fidelity desktop and mobile sketches for two strongest options. Test actual tasks with each. Choose or combine intentionally. Do not render a high-fidelity hero/table/card mockup before deciding hierarchy. Do not substitute one reference site's look.

## 4. Audit of our own initial concept

The first planning sketch and initial experience plan were meant to illustrate hierarchy and not a final visual design. They nonetheless risked relying on card-like containers, a generic lead photograph, a topic grid and a conventional nonprofit header. These are precisely the patterns to scrutinize. The previous example visual should not be treated as a style prescription.

Changes to the planning baseline:
- A text-first issue directory or compact linked index takes precedence over identical issue cards.
- A simple actionable lead/meeting composition takes precedence over boxed sections; reusable placements and current opportunities are the primary product, not an article feed. Use rules and columns rather than bordered panels around unrelated things.
- Header and footer serve actual navigation needs; don't overdecorate an already long menu.
- Do not use “Happening Now,” “Current Priority Issue,” or other placeholders as automatic duplicate labels. A meaningful section title is appropriate where readers need it.
- Real and specifically relevant SCCA assets matter more than generic green landscapes, even when the latter look attractive.
- Require distinguishability review, task testing, token ownership and actual responsive behavior before proceeding.

## 5. Design review gate (future prototype, template change, release)

A skilled reviewer should use rendered pages, not CSS inspection alone. Choose a real representative issue and legitimate fixture states. Compare at 320/390/768/1024/1440 widths as useful and on at least one actual phone when available; 200% zoom and keyboard/assistive technology checks. Adjust widths to actual users/content, never certify from a single screenshot. Record evidence and date.

### A. Purpose and editorial structure

- [ ] Main user task immediately clear; first screen contains useful actual information.
- [ ] Fold is not consumed by a generic giant hero/duplicated nav; mobile order follows actual tasks.
- [ ] Section order matches user intent; lead item has emphasis because of importance, not a fixed marketing pattern.
- [ ] Headings are specific and understandable; no second labels/explanations repeating same content.
- [ ] News/meetings/issue/action items do not repeat without a clear reason.
- [ ] Links describe concrete destinations; live vs archived action and actual dates are clear.
- [ ] Source/position distinction, authority and provenance as appropriate.
- [ ] No invented proof, stock-like fabricated story, false quote or unverified fact.

### B. Visual craft and originality

- [ ] Recognition test: recognizable local/editorial identity even without logo; content is rooted in SCCA work.
- [ ] Coherent type scale and readable measure; strong hierarchy without overstyled headline words.
- [ ] Composition intentional beyond 3-card symmetry; lists/text/rules favored when useful.
- [ ] Consistent spacing, roles, color, type, shape and motion tokens; exceptions logged.
- [ ] Photos are appropriate, locally relevant, approved and credited; missing photo layout works.
- [ ] No unnecessary decorative pills, cards, bento boxes, gradients, glass, glows, ornamental icons or fake metrics.
- [ ] Useful status labels, separators, accessible cards, CTA and support links remain when justified.
- [ ] Look across issue, article, calendar, election, event, homepage and mobile to catch style drift.

### C. Responsive, functional and access checks (must not be sacrificed for aesthetics)

- [ ] Navigation/search, focus/order, modal/dropdown, links, forms, errors/empty/loading states work; form tests only in authorized safe mode.
- [ ] Long titles, headlines without images, empty lists, stale/expired/canceled/unknown states look intentional.
- [ ] No clipped text/meaning, overlap, hidden content, horizontal page scrolling, tap-target crowding or illegible tables.
- [ ] WCAG 2.2 AA target reviewed with numeric contrast where applicable, native semantics, keyboard and screen-reader checks; do not merely claim overlay handles it.
- [ ] Accurate media alt text/captions, reduced motion, readable status without color, visible focus.
- [ ] Performance and asset budgets acceptable, page readable without decorative JavaScript, no gratuitous animation.
- [ ] Existing URL/metadata paths preserved, no broken or placeholder links.
- [ ] Donate, signup, events and calendar still use approved flows. No actual real-account or production-form submission during planning.

### D. Review procedure

Render the page with real or clearly labeled test fixtures. Save safe screenshots only for private/staging or public authorized review. Independently critique with fresh context or a human reviewer where possible. Review results as **PASS, NEEDS FIX, NOT TESTED**, evidence, proposed fix, responsible role and urgency. Retain old and new view where useful to evaluate why a change helps. No fake performance or accessibility pass.

A failed P0 accuracy, access or integration check blocks release; a major generic-design issue blocks visual approval. Fix source, render again, re-test affected paths. Open items go to decision register. Use an optional static heuristic tool only after reviewing source and dependencies and obtaining approval to run; its result is not proof of AI authorship or design quality. Do not optimize to a single detector by removing useful labels, contrast, accessible controls or real data.

## 6. Suggested tiny rubric (0–2 on each, explicitly subjective)

For each prototype compare alternative designs using: task clarity, local identity, editorial hierarchy, specificity of copy/assets, efficient information density, distinct page jobs, consistent design vocabulary, mobile fidelity, accessible states, and source/lifecycle trust. Score 0 = fails, 1 = partial, 2 = strong, with evidence. No score substitutes for user task completion or a functional release gate. No fixed aggregate threshold adopted until reviewing actual examples. Include a staff editor task as well as public visitor tasks.

## 7. Decisions and next work

1. Review draft DESIGN.md (especially typography/color and content composition) against actual approved SCCA materials.
2. Perform read-only backend and public task discovery, privately retain sensitive dependencies as described in earlier audit.
3. Assemble annotated visual reference board using legitimate source material and real SCCA assets.
4. Sketch two distinct compositions using the same real public issue, a meeting schedule and article.
5. Approve original design vocabulary and architecture before implementing a prototype.
6. Later, apply QA gate and log changes. Do not skip design strategy, imply approval or treat the research links as tool installation instructions.

All links above are references supplied by Matt and consulted during planning. The document records our interpretation and decisions, not verbatim external prompts.
