# Sonoma County Conservation Action | Information-first WordPress redesign

**Status: discovery and planning only. Started December 27, 2026.**

This repository is the design and planning workspace for [scconservationaction.org](https://scconservationaction.org/). It is not an installable WordPress theme yet. No implementation, changes to the live site, theme activation, or migration have been approved.

## North star

Make SCCA's website the easiest place for Sonoma County residents to understand local environmental issues, see what decisions are coming, discover SCCA's documented positions and find a meaningful way to participate.

Build a living civic information hub with a recognizable SCCA identity, not just a nonprofit brochure, a timeline of unrelated posts, or a donation funnel. Residents should understand why an issue matters before they are asked to act. Members should be able to find timely opportunities to organize. The website should be useful even when a visitor cannot give money.

## Design principles

- Information first; photography in support of the content rather than competing with it.
- Distinct original SCCA civic-editorial identity is a required design gate. Read [DESIGN.md](DESIGN.md) before visual work; reject generic AI-default layouts, redundant UI copy and decorative filler.
- Clear purpose, current priorities, next decisions, evidence and concrete action.
- Give each issue, event, and endorsement a canonical home; relate news and updates to it instead of duplicating content.
- Clearly distinguish active, historical, closed, and unknown states. Never treat old advocacy as a current position without review.
- Accessible, responsive, fast, searchable, and resilient when integrations fail.
- Sustainable editing for a small organizing team. Avoid one-off homepage HTML and page-builder dependence.
- Protect existing permalinks, archives, and established donation/RSVP workflows.
- No sensitive data in this public repository. Store backend inventory, private member records, credentials, unpublished materials and internal organizational decisions in appropriately restricted locations.

## Planning documents

| Document | Purpose |
|---|---|
| [01 Current-site audit](docs/01-current-site-audit.md) | Public evidence, route inventory, strengths, issues, and review boundaries |
| [02 Information architecture and content model](docs/02-information-architecture.md) | Audience journeys, navigation, homepage, content types, relationship schema, lifecycle |
| [03 Experience and design system](docs/03-experience-design.md) | Layout, visual direction, components, responsive UX, accessibility |
| [04 Technical architecture and migration](docs/04-technical-architecture.md) | Theme/plugin boundary, editorial workflow, integrations, staged migration and QA |
| [05 Roadmap and decisions](docs/05-roadmap-and-decisions.md) | Planning sequence, prioritized backlog, decisions, acceptance criteria |
| [06 Design research and review](docs/06-design-research-and-review.md) | User-supplied design references, original design exploration, quality gates |
| [DESIGN.md](DESIGN.md) | Project visual contract, candidate token values, editorial composition, anti-generic standards |
| [AGENTS.md](AGENTS.md) | Standing project-specific instructions for future agents and reviews |

## Evidence and collaboration

Label claims OBSERVED (directly visible), INFERRED (supported interpretation), UNKNOWN (not tested), or PROPOSED (a design decision to review). Reference the exact public page and date observed. Add new findings without silently replacing earlier evidence. Preserve existing URLs unless a separately approved redirect plan requires a change.

These documents are proposals, not adopted SCCA policy or final design requirements. Review editorial authority, content and integration ownership, active priorities, public language, and migration safety before implementation. In future, use small planning pull requests and maintain a dated decision log. Avoid adding credentials, production exports, actual subscriber information, or private internal records even temporarily.

The project remains in planning until there is explicit approval to start a prototype.
