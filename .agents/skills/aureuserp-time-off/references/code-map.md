# time-off code map

> Generated from the current repository by `aureuserp-plugin-builder/scripts/refresh_plugin_maps.php`. Regenerate after structural changes; add business invariants to `SKILL.md`, not here.

## Package wiring

- Root: `plugins/webkul/time-off`
- Namespace mappings: `Webkul\TimeOff\ => src/`, `Webkul\TimeOff\Database\Factories\ => database/factories/`, `Webkul\TimeOff\Database\Seeders\ => database/seeders/`
- Laravel providers: `Webkul\TimeOff\TimeOffServiceProvider`
- Declared plugin dependencies: `employees`
- Route files: none

## Persistence

### Tables created

- `time_off_leave_accrual_levels`
- `time_off_leave_accrual_plans`
- `time_off_leave_allocations`
- `time_off_leave_mandatory_days`
- `time_off_leave_types`
- `time_off_leaves`
- `time_off_user_leave_types`

### Existing tables altered

- `time_off_leave_allocations`
- `time_off_leaves`

### Models

- `src/Models/ActivityType.php`
- `src/Models/CalendarLeave.php`
- `src/Models/Leave.php`
- `src/Models/LeaveAccrualLevel.php`
- `src/Models/LeaveAccrualPlan.php`
- `src/Models/LeaveAllocation.php`
- `src/Models/LeaveMandatoryDay.php`
- `src/Models/LeaveType.php`
- `src/Models/UserLeaveType.php`

### Model relationship methods

- `Leave::calendar() -> BelongsTo`
- `Leave::company() -> BelongsTo`
- `Leave::creator() -> BelongsTo`
- `Leave::department() -> BelongsTo`
- `Leave::employee() -> BelongsTo`
- `Leave::employeeCompany() -> BelongsTo`
- `Leave::firstApprover() -> BelongsTo`
- `Leave::holidayStatus() -> BelongsTo`
- `Leave::manager() -> BelongsTo`
- `Leave::secondApprover() -> BelongsTo`
- `Leave::user() -> BelongsTo`
- `LeaveAccrualLevel::creator() -> BelongsTo`
- `LeaveAccrualPlan::creator() -> BelongsTo`
- `LeaveAllocation::creator() -> BelongsTo`
- `LeaveMandatoryDay::creator() -> BelongsTo`
- `LeaveType::creator() -> BelongsTo`

## Application entry points

### Actions

- None found

### Services

- None found

### Enums

- `src/Enums/AccrualValidityType.php`
- `src/Enums/AccruedGainTime.php`
- `src/Enums/AddedValueType.php`
- `src/Enums/AllocationType.php`
- `src/Enums/AllocationValidationType.php`
- `src/Enums/CarryOverUnusedAccruals.php`
- `src/Enums/CarryoverDate.php`
- `src/Enums/CarryoverDay.php`
- `src/Enums/CarryoverMonth.php`
- `src/Enums/EmployeeRequest.php`
- `src/Enums/Frequency.php`
- `src/Enums/LeaveType.php`
- `src/Enums/LeaveValidationType.php`
- `src/Enums/RequestDateFromPeriod.php`
- `src/Enums/RequestUnit.php`
- `src/Enums/RequiresAllocation.php`
- `src/Enums/StartType.php`
- `src/Enums/State.php`
- `src/Enums/TimeType.php`
- `src/Enums/TransitionMode.php`

### Jobs

- None found

### Events and listeners

- None found

### Controllers

- None found

### Form requests

- None found

### API resources

- `src/Http/Resources/V1/LeaveAccrualPlanResource.php`
- `src/Http/Resources/V1/LeaveAllocationResource.php`
- `src/Http/Resources/V1/LeaveResource.php`
- `src/Http/Resources/V1/LeaveTypeResource.php`

### Policies

- `src/Policies/ActivityTypePolicy.php`
- `src/Policies/CalendarLeavePolicy.php`
- `src/Policies/LeaveAccrualPlanPolicy.php`
- `src/Policies/LeaveAllocationPolicy.php`
- `src/Policies/LeaveMandatoryDayPolicy.php`
- `src/Policies/LeavePolicy.php`
- `src/Policies/LeaveTypePolicy.php`

## Filament surface

- `src/Filament/Actions/HolidayAction.php`
- `src/Filament/Clusters/Configurations.php`
- `src/Filament/Clusters/Configurations/Resources/AccrualPlanResource.php`
- `src/Filament/Clusters/Configurations/Resources/AccrualPlanResource/Pages/CreateAccrualPlan.php`
- `src/Filament/Clusters/Configurations/Resources/AccrualPlanResource/Pages/EditAccrualPlan.php`
- `src/Filament/Clusters/Configurations/Resources/AccrualPlanResource/Pages/ListAccrualPlans.php`
- `src/Filament/Clusters/Configurations/Resources/AccrualPlanResource/Pages/ManageMilestone.php`
- `src/Filament/Clusters/Configurations/Resources/AccrualPlanResource/Pages/ViewAccrualPlan.php`
- `src/Filament/Clusters/Configurations/Resources/AccrualPlanResource/RelationManagers/MilestoneRelationManager.php`
- `src/Filament/Clusters/Configurations/Resources/AccrualPlanResource/Schemas/AccrualPlanForm.php`
- `src/Filament/Clusters/Configurations/Resources/AccrualPlanResource/Schemas/AccrualPlanInfolist.php`
- `src/Filament/Clusters/Configurations/Resources/AccrualPlanResource/Tables/AccrualPlansTable.php`
- `src/Filament/Clusters/Configurations/Resources/ActivityTypeResource.php`
- `src/Filament/Clusters/Configurations/Resources/ActivityTypeResource/Pages/CreateActivityType.php`
- `src/Filament/Clusters/Configurations/Resources/ActivityTypeResource/Pages/EditActivityType.php`
- `src/Filament/Clusters/Configurations/Resources/ActivityTypeResource/Pages/ListActivityTypes.php`
- `src/Filament/Clusters/Configurations/Resources/ActivityTypeResource/Pages/ViewActivityType.php`
- `src/Filament/Clusters/Configurations/Resources/LeaveTypeResource.php`
- `src/Filament/Clusters/Configurations/Resources/LeaveTypeResource/Pages/CreateLeaveType.php`
- `src/Filament/Clusters/Configurations/Resources/LeaveTypeResource/Pages/EditLeaveType.php`
- `src/Filament/Clusters/Configurations/Resources/LeaveTypeResource/Pages/ListLeaveTypes.php`
- `src/Filament/Clusters/Configurations/Resources/LeaveTypeResource/Pages/ViewLeaveType.php`
- `src/Filament/Clusters/Configurations/Resources/LeaveTypeResource/Schemas/LeaveTypeForm.php`
- `src/Filament/Clusters/Configurations/Resources/LeaveTypeResource/Schemas/LeaveTypeInfolist.php`
- `src/Filament/Clusters/Configurations/Resources/LeaveTypeResource/Tables/LeaveTypesTable.php`
- `src/Filament/Clusters/Configurations/Resources/MandatoryDayResource.php`
- `src/Filament/Clusters/Configurations/Resources/MandatoryDayResource/Pages/ListMandatoryDays.php`
- `src/Filament/Clusters/Configurations/Resources/MandatoryDayResource/Schemas/MandatoryDayForm.php`
- `src/Filament/Clusters/Configurations/Resources/MandatoryDayResource/Schemas/MandatoryDayInfolist.php`
- `src/Filament/Clusters/Configurations/Resources/MandatoryDayResource/Tables/MandatoryDaysTable.php`
- `src/Filament/Clusters/Configurations/Resources/PublicHolidayResource.php`
- `src/Filament/Clusters/Configurations/Resources/PublicHolidayResource/Pages/ListPublicHolidays.php`
- `src/Filament/Clusters/Configurations/Resources/PublicHolidayResource/Schemas/PublicHolidayForm.php`
- `src/Filament/Clusters/Configurations/Resources/PublicHolidayResource/Schemas/PublicHolidayInfolist.php`
- `src/Filament/Clusters/Configurations/Resources/PublicHolidayResource/Tables/PublicHolidaysTable.php`
- `src/Filament/Clusters/Management.php`
- `src/Filament/Clusters/Management/Resources/AllocationResource.php`
- `src/Filament/Clusters/Management/Resources/AllocationResource/Pages/CreateAllocation.php`
- `src/Filament/Clusters/Management/Resources/AllocationResource/Pages/EditAllocation.php`
- `src/Filament/Clusters/Management/Resources/AllocationResource/Pages/ListAllocations.php`
- `src/Filament/Clusters/Management/Resources/AllocationResource/Pages/ViewAllocation.php`
- `src/Filament/Clusters/Management/Resources/AllocationResource/Schemas/AllocationForm.php`
- `src/Filament/Clusters/Management/Resources/AllocationResource/Schemas/AllocationInfolist.php`
- `src/Filament/Clusters/Management/Resources/AllocationResource/Tables/AllocationsTable.php`
- `src/Filament/Clusters/Management/Resources/TimeOffResource.php`
- `src/Filament/Clusters/Management/Resources/TimeOffResource/Pages/CreateTimeOff.php`
- `src/Filament/Clusters/Management/Resources/TimeOffResource/Pages/EditTimeOff.php`
- `src/Filament/Clusters/Management/Resources/TimeOffResource/Pages/ListTimeOff.php`
- `src/Filament/Clusters/Management/Resources/TimeOffResource/Pages/ViewTimeOff.php`
- `src/Filament/Clusters/Management/Resources/TimeOffResource/Schemas/TimeOffForm.php`
- `src/Filament/Clusters/Management/Resources/TimeOffResource/Schemas/TimeOffInfolist.php`
- `src/Filament/Clusters/Management/Resources/TimeOffResource/Tables/TimeOffsTable.php`
- `src/Filament/Clusters/MyTime.php`
- `src/Filament/Clusters/MyTime/Resources/MyAllocationResource.php`
- `src/Filament/Clusters/MyTime/Resources/MyAllocationResource/Pages/CreateMyAllocation.php`
- `src/Filament/Clusters/MyTime/Resources/MyAllocationResource/Pages/EditMyAllocation.php`
- `src/Filament/Clusters/MyTime/Resources/MyAllocationResource/Pages/ListMyAllocations.php`
- `src/Filament/Clusters/MyTime/Resources/MyAllocationResource/Pages/ViewMyAllocation.php`
- `src/Filament/Clusters/MyTime/Resources/MyAllocationResource/Schemas/MyAllocationForm.php`
- `src/Filament/Clusters/MyTime/Resources/MyAllocationResource/Schemas/MyAllocationInfolist.php`
- `src/Filament/Clusters/MyTime/Resources/MyAllocationResource/Tables/MyAllocationsTable.php`
- `src/Filament/Clusters/MyTime/Resources/MyTimeOffResource.php`
- `src/Filament/Clusters/MyTime/Resources/MyTimeOffResource/Pages/CreateMyTimeOff.php`
- `src/Filament/Clusters/MyTime/Resources/MyTimeOffResource/Pages/EditMyTimeOff.php`
- `src/Filament/Clusters/MyTime/Resources/MyTimeOffResource/Pages/ListMyTimeOffs.php`
- `src/Filament/Clusters/MyTime/Resources/MyTimeOffResource/Pages/ViewMyTimeOff.php`
- `src/Filament/Clusters/MyTime/Resources/MyTimeOffResource/Schemas/MyTimeOffInfolist.php`
- `src/Filament/Clusters/Overview.php`
- `src/Filament/Clusters/Reporting.php`
- `src/Filament/Clusters/Reporting/Resources/ByEmployeeResource.php`
- `src/Filament/Clusters/Reporting/Resources/ByEmployeeResource/Pages/CreateByEmployee.php`
- `src/Filament/Clusters/Reporting/Resources/ByEmployeeResource/Pages/EditByEmployee.php`
- `src/Filament/Clusters/Reporting/Resources/ByEmployeeResource/Pages/ListByEmployees.php`
- `src/Filament/Clusters/Reporting/Resources/ByEmployeeResource/Pages/ViewByEmployee.php`
- `src/Filament/Pages/ByType.php`
- `src/Filament/Pages/Dashboard.php`
- `src/Filament/Pages/Overview.php`
- `src/Filament/Widgets/CalendarWidget.php`
- `src/Filament/Widgets/LeaveTypeWidget.php`
- `src/Filament/Widgets/MyTimeOffWidget.php`
- `src/Filament/Widgets/OverviewCalendarWidget.php`

## Cross-plugin namespaces imported

- `Chatter`
- `Employee`
- `Field`
- `FullCalendar`
- `PluginManager`
- `Security`
- `Support`
- `TableViews`

## Existing tests

- None found
