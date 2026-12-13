# Official documentation for purchases

Use official documentation for upstream intent and the checked-out code for installed-version behavior.

## Developer documentation

- https://github.com/aureuserp/dev-docs/blob/master/src/master/plugins
- https://github.com/aureuserp/dev-docs/blob/master/src/master/api-reference/endpoints/sales

## User guide

- https://github.com/aureuserp/user-guide/tree/main/src/master/sales/sales
- https://github.com/aureuserp/user-guide/tree/main/src/master/supply-chain

## Functional baseline extracted from the official guide

- Sales follows quotation to confirmed order, delivery, invoicing, payment, and optional upsell paths; purchases follows requisition/RFQ to order, receipt, and vendor bill.
- Ordered, delivered/received, and invoiced quantities are independent progress measures and support partial workflows.

## How to use these sources

- Confirm the intended user workflow and terminology in the user guide before changing forms, states, or reports.
- Confirm upstream extension patterns in developer docs before changing providers, resources, policies, or APIs.
- If documentation and installed code differ, document the difference and preserve the local contract unless the task explicitly requests migration.
