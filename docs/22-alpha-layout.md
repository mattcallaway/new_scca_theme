# Theme 0.3.0-alpha.1.6 | December 27 staging

Published the native global header and footer through Nimble on staging. Site Core remains 0.2.1. Standalone release packages are unchanged. Rebuild the staging theme with tools/staging-theme.py and the test hostname. Public release remains blocked.

## Observations
- Authenticated homepage outside preview had one masthead, one theme footer, 25 primary links and three placeholder selections. Five desktop submenus opened with Enter, fit the viewport and closed with Escape. Real weekly output still includes elapsed dates in the current week. Full calendar loaded eight entries.
- Global WPCode header removed only the broken smooth scrolling block. Body and footer text compared equal before and after. No matching dollar alias failure on a fresh home load. The conditional action loader now skips the Donate page only. A fresh visit rendered a form, 27 inputs and two embedded frames without the duplicate NVTag warning. The December event provider showed a closed notice. No submissions or payments tested.
- Board and Staff page control retained biographies. History and Land Acknowledgement displayed content. Empty meetings archive and intentional missing page offered Home, News and search. The legacy Spanish path now resolves to a historical page with very little content. Check its wording before treating it as restored.
- Calling the legacy hook alone failed. Registering the location at wp before Nimble schedules template callbacks restored 408 characters and one link on 4663. This staging preview requires manage_options and an unprotected page. Review dates and destination before any wider display. Do not bulk-enable old locations.
- Public search retrieval still returned a pre-update snapshot. Fresh anonymous rendering, cache parity, mobile devices, provider coverage beyond the sampled pages, and HTTP status verification remain open.

## Rollback
Reinstall the prior staging theme to revert the scoped registration. Select Nimble site wide header and footer in the builder to reverse the layout choice. Remove the Donate-only early return in the conditional provider snippet to restore prior behavior. Original global scroll code is described in the restore audit and was removed because its dollar alias and selectors fail. Keep legacy calendar snippets active. No theme rollback changes plugin settings.
