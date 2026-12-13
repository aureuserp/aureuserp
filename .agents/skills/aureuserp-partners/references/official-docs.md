# Official documentation for partners

Use official documentation for upstream intent and the checked-out code for installed-version behavior.

## Developer documentation

- https://github.com/aureuserp/dev-docs/blob/master/src/master/plugins
- https://github.com/aureuserp/dev-docs/blob/master/src/master/api-reference/endpoints/partners

## User guide

- https://github.com/aureuserp/user-guide/tree/main/src/master/getting-started/contacts

## Functional baseline extracted from the official guide

- A partner can represent a person or company and is reused as customer, vendor, contact, address, and financial counterparty.
- Contact/address/bank/tag changes therefore affect every module referencing the canonical partner rather than a local copy.

## How to use these sources

- Confirm the intended user workflow and terminology in the user guide before changing forms, states, or reports.
- Confirm upstream extension patterns in developer docs before changing providers, resources, policies, or APIs.
- If documentation and installed code differ, document the difference and preserve the local contract unless the task explicitly requests migration.
