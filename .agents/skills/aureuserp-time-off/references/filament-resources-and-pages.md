# time-off Filament resources and pages

> Generated from the current Filament PHP classes. Field/action lists show the editable and visible surface; inspect callbacks, policies, and services for conditional effects.

## `AccrualPlanResource`

- File: `src/Filament/Clusters/Configurations/Resources/AccrualPlanResource.php`
- Model: `LeaveAccrualPlan::class`
- Registered pages/routes:
  - `index` -> `ListAccrualPlans` at `/`
  - `create` -> `CreateAccrualPlan` at `/create`
  - `view` -> `ViewAccrualPlan` at `/{record}`
  - `edit` -> `EditAccrualPlan` at `/{record}/edit`
  - `milestones` -> `ManageMilestone` at `/{record}/milestones`
- Form/table/infolist fields discovered: `TextInput: name`, `Toggle: is_based_on_worked_time`, `Radio: accrued_gain_time`, `Radio: carryover_date`, `Select: carryover_day`, `Select: carryover_month`, `Toggle: is_active`, `TextEntry: name`, `IconEntry: is_based_on_worked_time`, `TextEntry: accrued_gain_time`, `TextEntry: carryover_date`, `TextEntry: carryover_day`, `TextEntry: carryover_month`, `TextColumn: name`, `TextColumn: leaveAccrualLevels`
- Actions discovered: `ViewAction`, `DeleteAction`, `CreateAction`, `EditAction`, `DeleteBulkAction`
- Action effects:
  - `ViewAction` - opens a read-only record view.
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
  - `CreateAction` - creates a model record through the resource form.
  - `EditAction` - updates the selected model record.
  - `DeleteBulkAction` - inspect the configured callback and target records before changing it.
- Supporting classes:
  - `src/Filament/Clusters/Configurations/Resources/AccrualPlanResource/Pages/CreateAccrualPlan.php` - Creates a new model record through the resource form.
  - `src/Filament/Clusters/Configurations/Resources/AccrualPlanResource/Pages/EditAccrualPlan.php` - Updates an existing model record and may expose delete/restore actions.
  - `src/Filament/Clusters/Configurations/Resources/AccrualPlanResource/Pages/ListAccrualPlans.php` - Lists records with filters, bulk actions, saved views, and navigation to CRUD pages.
  - `src/Filament/Clusters/Configurations/Resources/AccrualPlanResource/Pages/ManageMilestone.php` - Manages records through a parent relation and therefore affects both sides of that relation.
  - `src/Filament/Clusters/Configurations/Resources/AccrualPlanResource/Pages/ViewAccrualPlan.php` - Displays a read-only record/infolist and record actions.
  - `src/Filament/Clusters/Configurations/Resources/AccrualPlanResource/RelationManagers/MilestoneRelationManager.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Configurations/Resources/AccrualPlanResource/Schemas/AccrualPlanForm.php`
  - `src/Filament/Clusters/Configurations/Resources/AccrualPlanResource/Schemas/AccrualPlanInfolist.php`
  - `src/Filament/Clusters/Configurations/Resources/AccrualPlanResource/Tables/AccrualPlansTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `ActivityTypeResource`

- File: `src/Filament/Clusters/Configurations/Resources/ActivityTypeResource.php`
- Model: `ActivityType::class`
- Registered pages/routes:
  - `index` -> `ListActivityTypes` at `/`
  - `create` -> `CreateActivityType` at `/create`
  - `edit` -> `EditActivityType` at `/{record}/edit`
  - `view` -> `ViewActivityType` at `/{record}`
- Form/table/infolist fields discovered: none in local class (possibly inherited)
- Actions discovered: none in local class (possibly inherited)
- Supporting classes:
  - `src/Filament/Clusters/Configurations/Resources/ActivityTypeResource/Pages/CreateActivityType.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Configurations/Resources/ActivityTypeResource/Pages/EditActivityType.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Configurations/Resources/ActivityTypeResource/Pages/ListActivityTypes.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Configurations/Resources/ActivityTypeResource/Pages/ViewActivityType.php` - Inspect the parent class and actions to determine mutation and navigation effects.

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `LeaveTypeResource`

- File: `src/Filament/Clusters/Configurations/Resources/LeaveTypeResource.php`
- Model: `LeaveType::class`
- Registered pages/routes:
  - `index` -> `ListLeaveTypes` at `/`
  - `create` -> `CreateLeaveType` at `/create`
  - `view` -> `ViewLeaveType` at `/{record}`
  - `edit` -> `EditLeaveType` at `/{record}/edit`
- Form/table/infolist fields discovered: `TextInput: name`, `Radio: leave_validation_type`, `Radio: requires_allocation`, `Radio: employee_requests`, `Radio: allocation_validation_type`, `ColorPicker: color`, `Select: time_off_user_leave_types`, `Select: request_unit`, `Toggle: include_public_holidays_in_duration`, `Toggle: support_document`, `Toggle: show_on_dashboard`, `Select: time_type`, `Toggle: allows_negative`, `TextInput: max_allowed_negative`, `TextEntry: name`, `TextEntry: leave_validation_type`, `TextEntry: requires_allocation`, `TextEntry: employee_requests`, `TextEntry: allocation_validation_type`, `TextEntry: notifiedTimeOffOfficers`, `TextEntry: request_unit`, `IconEntry: include_public_holidays_in_duration`, `IconEntry: support_document`, `IconEntry: show_on_dashboard`, `TextEntry: time_type`, `IconEntry: allows_negative`, `TextEntry: max_allowed_negative`, `TextColumn: name`, `TextColumn: leave_validation_type`, `TextColumn: notifiedTimeOffOfficers.name`, `TextColumn: requires_allocation`, `TextColumn: allocation_validation_type`, `TextColumn: employee_requests`, `ColorColumn: color`, `TextColumn: company.name`
- Actions discovered: `ViewAction`, `DeleteAction`, `CreateAction`, `EditAction`, `RestoreAction`, `DeleteBulkAction`, `ForceDeleteBulkAction`, `RestoreBulkAction`
- Action effects:
  - `ViewAction` - opens a read-only record view.
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
  - `CreateAction` - creates a model record through the resource form.
  - `EditAction` - updates the selected model record.
  - `RestoreAction` - restores a soft-deleted record.
  - `DeleteBulkAction` - inspect the configured callback and target records before changing it.
  - `ForceDeleteBulkAction` - inspect the configured callback and target records before changing it.
  - `RestoreBulkAction` - inspect the configured callback and target records before changing it.
- Supporting classes:
  - `src/Filament/Clusters/Configurations/Resources/LeaveTypeResource/Pages/CreateLeaveType.php` - Creates a new model record through the resource form.
  - `src/Filament/Clusters/Configurations/Resources/LeaveTypeResource/Pages/EditLeaveType.php` - Updates an existing model record and may expose delete/restore actions.
  - `src/Filament/Clusters/Configurations/Resources/LeaveTypeResource/Pages/ListLeaveTypes.php` - Lists records with filters, bulk actions, saved views, and navigation to CRUD pages.
  - `src/Filament/Clusters/Configurations/Resources/LeaveTypeResource/Pages/ViewLeaveType.php` - Displays a read-only record/infolist and record actions.
  - `src/Filament/Clusters/Configurations/Resources/LeaveTypeResource/Schemas/LeaveTypeForm.php`
  - `src/Filament/Clusters/Configurations/Resources/LeaveTypeResource/Schemas/LeaveTypeInfolist.php`
  - `src/Filament/Clusters/Configurations/Resources/LeaveTypeResource/Tables/LeaveTypesTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `MandatoryDayResource`

- File: `src/Filament/Clusters/Configurations/Resources/MandatoryDayResource.php`
- Model: `LeaveMandatoryDay::class`
- Registered pages/routes:
  - `index` -> `ListMandatoryDays` at `/`
- Form/table/infolist fields discovered: `ColorPicker: color`, `TextInput: name`, `DatePicker: start_date`, `DatePicker: end_date`, `TextEntry: name`, `TextEntry: start_date`, `TextEntry: end_date`, `TextColumn: name`, `TextColumn: company.name`, `TextColumn: creator.name`, `TextColumn: start_date`, `TextColumn: end_date`
- Actions discovered: `CreateAction`, `ViewAction`, `EditAction`, `DeleteAction`, `DeleteBulkAction`
- Action effects:
  - `CreateAction` - creates a model record through the resource form.
  - `ViewAction` - opens a read-only record view.
  - `EditAction` - updates the selected model record.
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
  - `DeleteBulkAction` - inspect the configured callback and target records before changing it.
- Supporting classes:
  - `src/Filament/Clusters/Configurations/Resources/MandatoryDayResource/Pages/ListMandatoryDays.php` - Lists records with filters, bulk actions, saved views, and navigation to CRUD pages.
  - `src/Filament/Clusters/Configurations/Resources/MandatoryDayResource/Schemas/MandatoryDayForm.php`
  - `src/Filament/Clusters/Configurations/Resources/MandatoryDayResource/Schemas/MandatoryDayInfolist.php`
  - `src/Filament/Clusters/Configurations/Resources/MandatoryDayResource/Tables/MandatoryDaysTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `PublicHolidayResource`

- File: `src/Filament/Clusters/Configurations/Resources/PublicHolidayResource.php`
- Model: `CalendarLeave::class`
- Registered pages/routes:
  - `index` -> `ListPublicHolidays` at `/`
- Form/table/infolist fields discovered: `Hidden: time_type`, `TextInput: name`, `DatePicker: date_from`, `DatePicker: date_to`, `Select: calendar`, `TextEntry: name`, `TextEntry: date_from`, `TextEntry: date_to`, `TextColumn: name`, `TextColumn: date_from`, `TextColumn: date_to`, `TextColumn: calendar.name`
- Actions discovered: `CreateAction`, `ViewAction`, `EditAction`, `DeleteAction`, `DeleteBulkAction`
- Action effects:
  - `CreateAction` - creates a model record through the resource form.
  - `ViewAction` - opens a read-only record view.
  - `EditAction` - updates the selected model record.
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
  - `DeleteBulkAction` - inspect the configured callback and target records before changing it.
- Supporting classes:
  - `src/Filament/Clusters/Configurations/Resources/PublicHolidayResource/Pages/ListPublicHolidays.php` - Lists records with filters, bulk actions, saved views, and navigation to CRUD pages.
  - `src/Filament/Clusters/Configurations/Resources/PublicHolidayResource/Schemas/PublicHolidayForm.php`
  - `src/Filament/Clusters/Configurations/Resources/PublicHolidayResource/Schemas/PublicHolidayInfolist.php`
  - `src/Filament/Clusters/Configurations/Resources/PublicHolidayResource/Tables/PublicHolidaysTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `AllocationResource`

- File: `src/Filament/Clusters/Management/Resources/AllocationResource.php`
- Model: `LeaveAllocation::class`
- Registered pages/routes:
  - `index` -> `ListAllocations` at `/`
  - `create` -> `CreateAllocation` at `/create`
  - `edit` -> `EditAllocation` at `/{record}/edit`
  - `view` -> `ViewAllocation` at `/{record}`
- Form/table/infolist fields discovered: `TextInput: name`, `Select: holiday_status_id`, `Select: employee_id`, `Radio: allocation_type`, `DatePicker: date_from`, `DatePicker: date_to`, `TextInput: number_of_days`, `RichEditor: notes`, `TextEntry: name`, `TextEntry: holidayStatus.name`, `TextEntry: allocation_type`, `TextEntry: date_from`, `TextEntry: date_to`, `TextEntry: notes`, `TextEntry: number_of_days`, `TextEntry: state`, `TextColumn: employee.name`, `TextColumn: holidayStatus.name`, `TextColumn: number_of_days`, `TextColumn: allocation_type`, `TextColumn: state`
- Actions discovered: `ChatterAction`, `Action: approved`, `Action: refuse`, `Action: mark_as_ready_to_confirm`, `DeleteAction`, `CreateAction`, `EditAction`, `ActivityTableAction`, `ViewAction`, `Action: approve`, `DeleteBulkAction`
- Action effects:
  - `ChatterAction` - inspect the configured callback and target records before changing it.
  - `Action: approved` - runs a custom callback/service; inspect authorization, transaction boundaries, and downstream effects.
  - `Action: refuse` - runs a custom callback/service; inspect authorization, transaction boundaries, and downstream effects.
  - `Action: mark_as_ready_to_confirm` - runs a custom callback/service; inspect authorization, transaction boundaries, and downstream effects.
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
  - `CreateAction` - creates a model record through the resource form.
  - `EditAction` - updates the selected model record.
  - `ActivityTableAction` - inspect the configured callback and target records before changing it.
  - `ViewAction` - opens a read-only record view.
  - `Action: approve` - runs a custom callback/service; inspect authorization, transaction boundaries, and downstream effects.
  - `DeleteBulkAction` - inspect the configured callback and target records before changing it.
- Supporting classes:
  - `src/Filament/Clusters/Management/Resources/AllocationResource/Pages/CreateAllocation.php` - Creates a new model record through the resource form.
  - `src/Filament/Clusters/Management/Resources/AllocationResource/Pages/EditAllocation.php` - Updates an existing model record and may expose delete/restore actions.
  - `src/Filament/Clusters/Management/Resources/AllocationResource/Pages/ListAllocations.php` - Lists records with filters, bulk actions, saved views, and navigation to CRUD pages.
  - `src/Filament/Clusters/Management/Resources/AllocationResource/Pages/ViewAllocation.php` - Displays a read-only record/infolist and record actions.
  - `src/Filament/Clusters/Management/Resources/AllocationResource/Schemas/AllocationForm.php`
  - `src/Filament/Clusters/Management/Resources/AllocationResource/Schemas/AllocationInfolist.php`
  - `src/Filament/Clusters/Management/Resources/AllocationResource/Tables/AllocationsTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `TimeOffResource`

- File: `src/Filament/Clusters/Management/Resources/TimeOffResource.php`
- Model: `Leave::class`
- Registered pages/routes:
  - `index` -> `ListTimeOff` at `/`
  - `create` -> `CreateTimeOff` at `/create`
  - `edit` -> `EditTimeOff` at `/{record}/edit`
  - `view` -> `ViewTimeOff` at `/{record}`
- Form/table/infolist fields discovered: `TextEntry: holidayStatus.name`, `TextEntry: request_unit_half`, `TextEntry: request_date_from`, `TextEntry: request_date_to`, `TextEntry: request_date_from_period`, `TextEntry: private_name`, `TextEntry: duration_display`, `ImageEntry: attachment`, `TextColumn: employee.name`, `TextColumn: holidayStatus.name`, `TextColumn: private_name`, `TextColumn: date_from`, `TextColumn: date_to`, `TextColumn: duration_display`, `TextColumn: state`
- Actions discovered: `ChatterAction`, `ViewAction`, `DeleteAction`, `CreateAction`, `EditAction`, `ActivityTableAction`, `Action: approve`, `Action: refuse`, `DeleteBulkAction`
- Action effects:
  - `ChatterAction` - inspect the configured callback and target records before changing it.
  - `ViewAction` - opens a read-only record view.
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
  - `CreateAction` - creates a model record through the resource form.
  - `EditAction` - updates the selected model record.
  - `ActivityTableAction` - inspect the configured callback and target records before changing it.
  - `Action: approve` - runs a custom callback/service; inspect authorization, transaction boundaries, and downstream effects.
  - `Action: refuse` - runs a custom callback/service; inspect authorization, transaction boundaries, and downstream effects.
  - `DeleteBulkAction` - inspect the configured callback and target records before changing it.
- Supporting classes:
  - `src/Filament/Clusters/Management/Resources/TimeOffResource/Pages/CreateTimeOff.php` - Creates a new model record through the resource form.
  - `src/Filament/Clusters/Management/Resources/TimeOffResource/Pages/EditTimeOff.php` - Updates an existing model record and may expose delete/restore actions.
  - `src/Filament/Clusters/Management/Resources/TimeOffResource/Pages/ListTimeOff.php` - Lists records with filters, bulk actions, saved views, and navigation to CRUD pages.
  - `src/Filament/Clusters/Management/Resources/TimeOffResource/Pages/ViewTimeOff.php` - Displays a read-only record/infolist and record actions.
  - `src/Filament/Clusters/Management/Resources/TimeOffResource/Schemas/TimeOffForm.php`
  - `src/Filament/Clusters/Management/Resources/TimeOffResource/Schemas/TimeOffInfolist.php`
  - `src/Filament/Clusters/Management/Resources/TimeOffResource/Tables/TimeOffsTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `MyAllocationResource`

- File: `src/Filament/Clusters/MyTime/Resources/MyAllocationResource.php`
- Model: `LeaveAllocation::class`
- Registered pages/routes:
  - `index` -> `ListMyAllocations` at `/`
  - `create` -> `CreateMyAllocation` at `/create`
  - `edit` -> `EditMyAllocation` at `/{record}/edit`
  - `view` -> `ViewMyAllocation` at `/{record}`
- Form/table/infolist fields discovered: `TextInput: name`, `Select: holiday_status_id`, `Radio: allocation_type`, `DatePicker: date_from`, `DatePicker: date_to`, `TextInput: number_of_days`, `RichEditor: notes`, `TextEntry: name`, `TextEntry: holidayStatus.name`, `TextEntry: allocation_type`, `TextEntry: date_from`, `TextEntry: date_to`, `TextEntry: notes`, `TextEntry: number_of_days`, `TextEntry: state`, `TextColumn: holidayStatus.name`, `TextColumn: number_of_days`, `TextColumn: allocation_type`, `TextColumn: state`
- Actions discovered: `ChatterAction`, `ViewAction`, `DeleteAction`, `CreateAction`, `EditAction`, `Action: approve`, `Action: refuse`, `DeleteBulkAction`
- Action effects:
  - `ChatterAction` - inspect the configured callback and target records before changing it.
  - `ViewAction` - opens a read-only record view.
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
  - `CreateAction` - creates a model record through the resource form.
  - `EditAction` - updates the selected model record.
  - `Action: approve` - runs a custom callback/service; inspect authorization, transaction boundaries, and downstream effects.
  - `Action: refuse` - runs a custom callback/service; inspect authorization, transaction boundaries, and downstream effects.
  - `DeleteBulkAction` - inspect the configured callback and target records before changing it.
- Supporting classes:
  - `src/Filament/Clusters/MyTime/Resources/MyAllocationResource/Pages/CreateMyAllocation.php` - Creates a new model record through the resource form.
  - `src/Filament/Clusters/MyTime/Resources/MyAllocationResource/Pages/EditMyAllocation.php` - Updates an existing model record and may expose delete/restore actions.
  - `src/Filament/Clusters/MyTime/Resources/MyAllocationResource/Pages/ListMyAllocations.php` - Lists records with filters, bulk actions, saved views, and navigation to CRUD pages.
  - `src/Filament/Clusters/MyTime/Resources/MyAllocationResource/Pages/ViewMyAllocation.php` - Displays a read-only record/infolist and record actions.
  - `src/Filament/Clusters/MyTime/Resources/MyAllocationResource/Schemas/MyAllocationForm.php`
  - `src/Filament/Clusters/MyTime/Resources/MyAllocationResource/Schemas/MyAllocationInfolist.php`
  - `src/Filament/Clusters/MyTime/Resources/MyAllocationResource/Tables/MyAllocationsTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `MyTimeOffResource`

- File: `src/Filament/Clusters/MyTime/Resources/MyTimeOffResource.php`
- Model: `Leave::class`
- Registered pages/routes:
  - `index` -> `ListMyTimeOffs` at `/`
  - `create` -> `CreateMyTimeOff` at `/create`
  - `edit` -> `EditMyTimeOff` at `/{record}/edit`
  - `view` -> `ViewMyTimeOff` at `/{record}`
- Form/table/infolist fields discovered: `TextEntry: holidayStatus.name`, `TextEntry: request_unit_half`, `TextEntry: request_date_from`, `TextEntry: request_date_to`, `TextEntry: request_date_from_period`, `TextEntry: private_name`, `TextEntry: duration_display`, `ImageEntry: attachment`
- Actions discovered: `ChatterAction`, `ViewAction`, `DeleteAction`, `CreateAction`, `EditAction`
- Action effects:
  - `ChatterAction` - inspect the configured callback and target records before changing it.
  - `ViewAction` - opens a read-only record view.
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
  - `CreateAction` - creates a model record through the resource form.
  - `EditAction` - updates the selected model record.
- Supporting classes:
  - `src/Filament/Clusters/MyTime/Resources/MyTimeOffResource/Pages/CreateMyTimeOff.php` - Creates a new model record through the resource form.
  - `src/Filament/Clusters/MyTime/Resources/MyTimeOffResource/Pages/EditMyTimeOff.php` - Updates an existing model record and may expose delete/restore actions.
  - `src/Filament/Clusters/MyTime/Resources/MyTimeOffResource/Pages/ListMyTimeOffs.php` - Lists records with filters, bulk actions, saved views, and navigation to CRUD pages.
  - `src/Filament/Clusters/MyTime/Resources/MyTimeOffResource/Pages/ViewMyTimeOff.php` - Displays a read-only record/infolist and record actions.
  - `src/Filament/Clusters/MyTime/Resources/MyTimeOffResource/Schemas/MyTimeOffInfolist.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `ByEmployeeResource`

- File: `src/Filament/Clusters/Reporting/Resources/ByEmployeeResource.php`
- Model: `Leave::class`
- Registered pages/routes:
  - `index` -> `ListByEmployees` at `/`
  - `create` -> `CreateByEmployee` at `/create`
  - `edit` -> `EditByEmployee` at `/{record}/edit`
  - `view` -> `ViewByEmployee` at `/{record}`
- Form/table/infolist fields discovered: none in local class (possibly inherited)
- Actions discovered: none in local class (possibly inherited)
- Supporting classes:
  - `src/Filament/Clusters/Reporting/Resources/ByEmployeeResource/Pages/CreateByEmployee.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Reporting/Resources/ByEmployeeResource/Pages/EditByEmployee.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Reporting/Resources/ByEmployeeResource/Pages/ListByEmployees.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Reporting/Resources/ByEmployeeResource/Pages/ViewByEmployee.php` - Inspect the parent class and actions to determine mutation and navigation effects.

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

# Standalone/custom pages

- `src/Filament/Pages/ByType.php` - Aggregates operational data into widgets; it should not become a second source of truth.
- `src/Filament/Pages/Dashboard.php` - Aggregates operational data into widgets; it should not become a second source of truth.
- `src/Filament/Pages/Overview.php` - Aggregates operational data into widgets; it should not become a second source of truth.
