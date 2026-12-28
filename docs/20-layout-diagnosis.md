# Alpha 1 | Layout diagnosis, December 27

The SCCA theme is active and Main is assigned to Primary navigation. Nimble Builder > Site wide options > Site wide header and footer selects the Nimble layout. Page overrides remain possible. No PHP override or global builder deactivation is indicated yet.

Preview the active theme header and footer without publishing first. Compare Main's nested links against sca_nav (currently depth 1). Verify keyboard and mobile access, Donate, Join, footer links and search before committing the switch. Recheck Board, Canvass Hub, home and a form. This switch alone does not restore Customizr body hooks. Discard preview if content disappears.

The global header contains legacy smooth scrolling with an unscoped dollar alias and unquoted hash selectors. The homepage console reproduces the alias error. Test removal of that block alone, preserving unrelated code. Check anchor navigation, reduced motion and form fragments.

A separate enabled header snippet emits the provider action tag via wp_head. Preload is not a second execution. Inventory per-page script elements and form containers before deduplicating. Verify each form without submitting. Weekly meetings and full calendar include legacy snippet dependencies. Keep both available until replacement coverage is proven.

Inspection only. No settings published, plugins changed or restore tested.
