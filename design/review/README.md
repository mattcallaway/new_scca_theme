# SCCA design review • December 27, 2026

Download [SCCA.html](SCCA.html) and open it locally in a browser. Switch concepts at the top while keeping the same page. The screenshots omit the comparison controls. Each shows 1440 × 1000 and 390 × 844 opening views. Links to articles, membership, campaigns and other services leave the prototype for SCCA. No forms are simulated.

## Assessment of staging 0.1.1

The staging homepage observed at gomadr.com showed the general introductory headline, generated landscape, a button pointing to an empty weekly section and a footer with only Home. Take Action returned an empty archive. The visual hierarchy gives the least specific material the most space. The staging site was publicly reachable. Its exact installed package versions remain unverified.

Keep the original leaf mark, restrained rules, visible focus styles, structured Site Core records, scheduling and staff placement controls. Replace the generic split hero. The same sca_row layout currently serves meetings, issues, partners and actions, although a hearing needs a date and agenda while a campaign needs a position and a next step. Give each its own presentation. On phones put the decision and deadline ahead of optional photography. Let a single section fill the row when others are empty.

Before release remove river.svg from the active theme, fallback and release test together. Keep lead copy attached to the selected record. Verify approved support links, PHP parity, old builder pages, redirects, missing bios, accessible navigation, keyboard focus, contrast, long headlines and external forms on real devices. This review changes no production files.

## A • Environmental newsroom

![Newsroom desktop and mobile](SCCA-A.jpg)

Best starting point for returning readers. The SMART story leads, with a dated news column beside it and below it on phones. Typography and rules distinguish coverage from navigation. The August article is a photo test, not a recommendation to keep it featured in December. Editors need a rotation schedule.

## B • Grassroots organizing

![Organizing desktop and mobile](SCCA-B.jpg)

The Windsor anniversary and portraits put local people first. Participation comes before the portrait grid on phones. This works well for membership drives. Campaigns can fall too far down on smaller screens. Replace the anniversary with a real active ask when one exists.

## C • Civic institution

![Civic desktop and mobile](SCCA-C.jpg)

The Kortum photograph, quiet masthead and dated index suit institutional history. This is the strongest About direction. Its photo-first mobile order puts timely action too low for a busy week.

## Recommendation

Use A for the homepage, B for recruitment and C for history. On a hearing week pair one editorial lead with a compact list of verified public meetings, decision-makers, dates, requested actions and original agendas. During a quiet week substitute dated coverage or active campaigns. No fabricated meetings or deadlines appear here.

## Content snapshot and limits

All three share the same four destinations, available in the directory below the lead and news. Headlines and introductory copy on home are edited for comparison.

- [Board and staff](https://scconservationaction.org/scca-board-staff/) includes 11 portraits and available biographies. The source has an ellipsis for the executive director. No biography was invented.
- [History](https://scconservationaction.org/about-us/scca-history/) includes the timeline introduction, narrative and onward history link.
- [Land acknowledgment](https://scconservationaction.org/land-acknowledgement/) retains the source paragraphs and links to the original page for the interactive map. No third-party map key is copied.
- [News](https://scconservationaction.org/topics/news/) indexes 107 distinct stories across 11 pages, with dates, available excerpts, local search and original article links. Full articles remain on SCCA.
- [Image provenance](sources.json) lists the SCCA logo, historic photographs, portraits, SMART and Hokusai artwork. Images were compressed for offline use. No generated imagery was added. Source thumbnails explicitly labeled ChatGPT were excluded. Confirm publication rights before launch.

Chromium checks covered home and the four interior pages in all three designs at 320, 390, 880 and 1440 pixels. Images decoded, no horizontal document overflow was detected and the archive returned matches for Geyserville. These are static design studies, independent of WordPress. The source data is a snapshot and will not refresh automatically.
