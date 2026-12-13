# Official documentation for restaurant-reports

The official POS guide is the upstream baseline. Restaurant KDS, QR ordering, delivery projections, shifts, and Branch Edge are local extensions; their current code and local workflow references are authoritative.

## Developer documentation

- https://github.com/aureuserp/dev-docs/blob/master/src/master/plugins

## User guide

- https://github.com/aureuserp/user-guide/tree/main/src/master/sales/point-of-sale

## Functional baseline extracted from the official guide

- Official POS separates manager administration from the cashier terminal while both consume the same configured data.
- Admin operations include registers, orders, sessions, payments, preparation printers, customers, products, reporting, floors, taxes, categories/attributes, and settings.
- Restaurant terminals start from floors/tables and add guests, transfer/merge, split/early receipt, eat-in/take-out, active-order, refund, invoice, and reprint workflows.
- Sessions, orders, receipts, and tracking references are separate identifiers; local Edge additions must preserve stable Cloud identities during replay.

## How to use these sources

- Confirm the intended user workflow and terminology in the user guide before changing forms, states, or reports.
- Confirm upstream extension patterns in developer docs before changing providers, resources, policies, or APIs.
- If documentation and installed code differ, document the difference and preserve the local contract unless the task explicitly requests migration.
