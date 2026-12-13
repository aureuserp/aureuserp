# Official documentation for inventories

Use official documentation for upstream intent and the checked-out code for installed-version behavior.

## Developer documentation

- https://github.com/aureuserp/dev-docs/blob/master/src/master/plugins
- https://github.com/aureuserp/dev-docs/blob/master/src/master/api-reference/endpoints/inventory

## User guide

- https://github.com/aureuserp/user-guide/tree/main/src/master/supply-chain/inventories

## Functional baseline extracted from the official guide

- Inventory work is organized by operation types: receipts, delivery orders, internal transfers, dropships, quantities, and scraps.
- Ready, waiting, late, backorder, and open-operation counts are distinct operational states shown by warehouse and scheduled date.
- Locations, routes/rules, lots/serials, packages, putaway, and multi-step flows are feature-dependent and must remain internally consistent.

## How to use these sources

- Confirm the intended user workflow and terminology in the user guide before changing forms, states, or reports.
- Confirm upstream extension patterns in developer docs before changing providers, resources, policies, or APIs.
- If documentation and installed code differ, document the difference and preserve the local contract unless the task explicitly requests migration.
