# Official documentation for accounting

Use official documentation for upstream intent and the checked-out code for installed-version behavior.

## Developer documentation

- https://github.com/aureuserp/dev-docs/blob/master/src/master/plugins
- https://github.com/aureuserp/dev-docs/blob/master/src/master/api-reference/endpoints/accounts

## User guide

- https://github.com/aureuserp/user-guide/tree/main/src/master/finance

## Functional baseline extracted from the official guide

- Accounting UI is journal-centered: sales, purchase, bank, cash, and miscellaneous journals expose different operational queues.
- Draft documents awaiting validation, posted unpaid/partial documents, due/late amounts, and reconciled payments are different facts and must not be collapsed into one status.
- Financial dashboards and reports derive balances from posted journal entries/move lines and reconciliation, not document totals alone.

## How to use these sources

- Confirm the intended user workflow and terminology in the user guide before changing forms, states, or reports.
- Confirm upstream extension patterns in developer docs before changing providers, resources, policies, or APIs.
- If documentation and installed code differ, document the difference and preserve the local contract unless the task explicitly requests migration.
