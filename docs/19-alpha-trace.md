# Alpha 1 | Template diagnosis

Temporary staging plugin only. Excluded from both release packages. PHP lint and test on a restricted clone with page caching disabled before activation. Do not use on production. No settings, database writes, external requests or form submissions added by this code.

With the front-end admin toolbar enabled, open Home (3988), Board (4059), Canvass Hub (4663), Donate and one ordinary article. Select Trace this page and expand SCCA template trace at the bottom. Record template, menu assignment and hook counts privately. Do not share trace URLs. Missing output may indicate a missing footer hook or an intercepted response. Compare the normal signed-out page separately.

Counts show hooks reached by footer time, not which modules rendered. Multiple loops can inflate counts. Compare Board biographies with Canvass Hub and inspect the builder's global settings before changing template ownership. If the menu is unassigned, map the existing navigation before switching headers. Stop if a participation route disappears. Deactivate and remove the temporary plugin after diagnosis.

Pending PHP runtime tests and staging review. No template overrides activated.
