# Official documentation for full-calendar

Use official documentation for upstream intent and the checked-out code for installed-version behavior.

## Developer documentation

- https://github.com/aureuserp/dev-docs/blob/master/src/master/plugins
- https://github.com/aureuserp/dev-docs/blob/master/src/master/advanced

## User guide

- No direct user-guide section was identified. Use the nearest consuming module's guide and current code.

## Functional baseline extracted from the official guide

- Shared platform plugins provide reusable behavior to domain modules and should not become owners of domain-specific state.

## How to use these sources

- Confirm the intended user workflow and terminology in the user guide before changing forms, states, or reports.
- Confirm upstream extension patterns in developer docs before changing providers, resources, policies, or APIs.
- If documentation and installed code differ, document the difference and preserve the local contract unless the task explicitly requests migration.
