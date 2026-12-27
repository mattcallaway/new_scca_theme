# Sonoma County Conservation Action | Information- and action-first WordPress redesign

## Staging · 0.3.0-alpha.1.10 · December 27, 2026

[What works, dead ends and next steps](docs/23-alpha-hybrid.md) · [Deferred production cutover](docs/24-cutover.md)

Theme alpha.1.10 is on staging with Site Core 0.2.1. The hybrid uses host-bound preview content, the approved logo and an expandable weekly list. No production deployment. Earlier entries below describe historical baselines.


[Installation, test results and known limitations](docs/15-hybrid-0.2.1.md) · [Changelog](CHANGELOG.md)

**[Start with HANDOFF.md](HANDOFF.md)** · [Restored-site audit](docs/16-restored-site-audit.md) · [263 record checks](docs/audit-2026-12-27/public-record-checks.csv) · [Open work for 0.3.0](docs/17-recovery-plan.md)

Staging has been restored through Updraft. All 263 public page and post IDs matched, but legacy Nimble layouts still control the global shell and some content is missing from view. Preserve those layouts while testing ownership. Do not seed a restored database automatically. The next release is proposed.

[Design comparison](design/review/README.md) · [Selected hybrid](design/hybrid/README.md) · [Site Core 0.2.1](dist/scca-site-core-0.2.1.zip) · [SCCA Action 0.2.1](dist/scca-action-theme-0.2.1.zip)

Development is underway for the SCCA Action theme and SCCA Site Core plugin. Build the two WordPress ZIPs with `python3 tools/package.py` and check them with `python3 tests/check-release.py`. Use a private test site. Production rollout and migration remain separate decisions.

## North star

Make SCCA's website the easiest place for Sonoma County residents to understand local environmental issues, see what decisions are coming, discover SCCA's documented positions and find a meaningful way to participate.

Build a living, member-supported organizing hub for action, coalition building and public education, with a recognizable SCCA identity. Information leads, followed closely by action and organizing. Current priorities, this week’s selected agenda items, active campaigns, events, coalition work and support routes are visible and connected. Modular promotion lets staff move approved records into prominence without recreating them. Membership and donation remain easy to find, and people can participate without giving. See [07 Organizing hub](docs/07-organizing-hub-and-action-modules.md) for the user-directed requirements and proposed workflow.

## Design principles

- Information first; photography in support of the content rather than competing with it.
- Distinct original SCCA civic-editorial identity is a required design gate. Read [DESIGN.md](DESIGN.md) before visual work; reject generic AI-default layouts, redundant UI copy and decorative filler.
- Clear purpose, flexible current priorities, next decisions, evidence and concrete action; weekly meeting items link to relevant issues and approved actions.
- Give each issue, event, and endorsement a canonical home; relate news and updates to it instead of duplicating content.
- Clearly distinguish active, historical, closed, and unknown states. Never treat old advocacy as a current position without review.
- Mobile-first across public pages, forms, third-party handoffs and WordPress admin. Preserve keyboard and desktop access, speed and resilience.
- Sustainable editing for a small organizing team. Avoid one-off homepage HTML and page-builder dependence.
- Protect existing permalinks, archives, and established donation/RSVP workflows. Reuse approved EveryAction form links and supported embeds; make coalition partners and initiatives discoverable.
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
| [07 Organizing hub and action modules](docs/07-organizing-hub-and-action-modules.md) | Primary product direction, modular promotion, weekly meetings, EveryAction, coalitions, membership, acceptance tests |
| [08 Backup audit and weekly meetings plan](docs/08-backup-audit-and-meeting-renewal.md) | Verified snapshot findings, builder migration, meeting data quality, weekly workflow and test scenarios |
| [09 WordPress Command Center](docs/09-wordpress-command-center.md) | Homepage editing, weekly curation, import corrections, annotations and recovery |
| [10 Mobile-first design](docs/10-mobile-first.md) | Public and staff phone workflows, provider handoffs and device tests |
| [11 Technical map](docs/11-technical-map.md) | Theme, core, service and plugin responsibilities, custom modules, build order and buying decisions |
| [12 Brand and language plan](docs/12-brand-and-language-plan.md) | Contemporary environmental advocacy, supplied visual references and future Spanish readiness |
| [DESIGN.md](DESIGN.md) | Project visual contract, candidate token values, editorial composition, anti-generic standards |
| [AGENTS.md](AGENTS.md) | Standing project-specific instructions for future agents and reviews |

## Implementation and evidence

- [13 · Historical staging](docs/13-staging-0.1.0.md)
- [14 · Hybrid implementation](docs/14-hybrid-0.2.0.md)
- [15 · Import recovery](docs/15-hybrid-0.2.1.md)
- [16 · Restore audit and visual evidence](docs/16-restored-site-audit.md)
- [17 · Recovery register and acceptance tests](docs/17-recovery-plan.md)

## Evidence and collaboration

Label claims OBSERVED (directly visible), INFERRED (supported interpretation), UNKNOWN (not tested), or PROPOSED (a design decision to review). Reference the exact public page and date observed. Add new findings without silently replacing earlier evidence. Preserve existing URLs unless a separately approved redirect plan requires a change.

These documents are proposals, not adopted SCCA policy or final design requirements. Review editorial authority, content and integration ownership, active priorities, public language, and migration safety before implementation. In future, use small planning pull requests and maintain a dated decision log. Avoid adding credentials, production exports, actual subscriber information, or private internal records even temporarily.

The design documents describe the intended product. The release guides describe local testing. The restored-site audit records public behavior.
