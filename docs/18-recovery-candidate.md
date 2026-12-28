# Local recovery candidate | December 27, 2026

Base cbcd4046469d4077d1c77d43b05627afd3495d86. Unreleased. No database changes. Keep generated inventory output private.

P0-04. Staging still shows 4799 above the news and a December 25 meeting after it. The template promotes the first post without calling scca_open. The event has no REST body and its date lives in builder content. Retain scheduled staff priority and active issues. Allow an assigned history feature, then a neutral link to decisions. Ordinary posts remain dated news. Staff must still set an end date for manually featured ordinary posts. Check for duplicate manual slots. No provider changes.

P0-06. A dedicated missing-page template sends 404 before header output. Empty results offer navigation and search. News prefers the assigned slot then category then posts archive. Without a separate destination the home link remains. Builder overrides could bypass these templates.

P1. Run python3 tools/reconcile.py to regenerate JSON from the December audit. Negative delta means fewer extracted characters on staging. Page 27 and post 3233 account for 1,673 characters of reduction. Compare raw fields, embeds and rendered output before deciding whether text was lost. Empty REST content alone proves nothing. The preview helper only proposes exact-host substitutions for supplied URLs. The CSV contains counts, not actual URLs. No changes are applied.

PASS offline checks via python3 -B tests/check-recovery.py. Existing release ZIP integrity checked separately. NOT TESTED PHP lint, runtime, responsive rendering, database or rollback on WordPress. On a restricted clone verify 4799 cannot auto-lead, scheduled overrides expire, empty weeks and 404s offer working links, and 4059 retains biographies. Compare 4663 and 3988 builder locations before altering global templates. Header ownership, calendar duplication, scripts, forms, admin inventory and link extraction remain open. Keep 0.2.1 packages unchanged.

Run php tests/check-home.php for the standalone homepage fixture before WordPress QA. This fixture has not been executed in the authoring environment.
