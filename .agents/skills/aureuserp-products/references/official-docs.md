# Official documentation for products

Use official documentation for upstream intent and the checked-out code for installed-version behavior.

## Developer documentation

- https://github.com/aureuserp/dev-docs/blob/master/src/master/plugins
- https://github.com/aureuserp/dev-docs/blob/master/src/master/api-reference/endpoints/products

## User guide

- https://github.com/aureuserp/user-guide/tree/main/src/master/sales/sales/products-prices
- https://github.com/aureuserp/user-guide/tree/main/src/master/sales/sales/configuration

## Functional baseline extracted from the official guide

- Products are shared master data; sell/purchase/inventory/POS behavior is configured around the same product and variant records.
- Price lists, variants, attributes, packaging, UOM, taxes, and categories affect downstream quotation, stock, purchase, and POS behavior.

## How to use these sources

- Confirm the intended user workflow and terminology in the user guide before changing forms, states, or reports.
- Confirm upstream extension patterns in developer docs before changing providers, resources, policies, or APIs.
- If documentation and installed code differ, document the difference and preserve the local contract unless the task explicitly requests migration.
