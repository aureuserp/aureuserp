# Official documentation for manufacturing

Use official documentation for upstream intent and the checked-out code for installed-version behavior.

## Developer documentation

- https://github.com/aureuserp/dev-docs/blob/master/src/master/plugins

## User guide

- https://github.com/aureuserp/user-guide/tree/main/src/master/supply-chain/manufacturing

## Functional baseline extracted from the official guide

- Manufacturing connects BOMs, manufacturing/work orders, work centers, component consumption, finished/byproduct stock moves, productivity, and unbuild reversal.

## How to use these sources

- Confirm the intended user workflow and terminology in the user guide before changing forms, states, or reports.
- Confirm upstream extension patterns in developer docs before changing providers, resources, policies, or APIs.
- If documentation and installed code differ, document the difference and preserve the local contract unless the task explicitly requests migration.
