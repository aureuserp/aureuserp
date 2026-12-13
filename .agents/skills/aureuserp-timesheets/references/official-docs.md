# Official documentation for timesheets

Use official documentation for upstream intent and the checked-out code for installed-version behavior.

## Developer documentation

- https://github.com/aureuserp/dev-docs/blob/master/src/master/plugins

## User guide

- https://github.com/aureuserp/user-guide/tree/main/src/master/services/timesheets

## Functional baseline extracted from the official guide

- Timesheets are employee time facts linked to project/task and used by utilization, analytic, and billing flows.

## How to use these sources

- Confirm the intended user workflow and terminology in the user guide before changing forms, states, or reports.
- Confirm upstream extension patterns in developer docs before changing providers, resources, policies, or APIs.
- If documentation and installed code differ, document the difference and preserve the local contract unless the task explicitly requests migration.
