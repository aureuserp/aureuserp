# time-off schema and relationships

> Generated from the current migrations and models. Read the named migration/model before changing a column because later migrations may modify earlier definitions.

## `time_off_leave_accrual_levels`

- Defined/altered by: `database/migrations/tenant/2025_01_21_085833_create_time_off_leave_accrual_levels_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->integer('sort')->nullable()->comment('Sort order');`
- `$table->foreignId('accrual_plan_id')->constrained('time_off_leave_accrual_plans')->cascadeOnDelete();`
- `$table->integer('start_count')->nullable()->comment('Start After');`
- `$table->integer('first_day')->nullable()->comment('First Day');`
- `$table->integer('second_day')->nullable()->comment('Second Day');`
- `$table->integer('first_month_day')->nullable()->comment('First Month Day');`
- `$table->integer('second_month_day')->nullable()->comment('Second Month Day');`
- `$table->integer('yearly_day')->nullable()->comment('Yearly Day');`
- `$table->integer('postpone_max_days')->nullable()->comment('Postpone Max Days');`
- `$table->integer('accrual_validity_count')->nullable()->comment('Accrual Validity Count');`
- `$table->foreignId('creator_id')->nullable()->constrained('users')->nullOnDelete();`
- `$table->enum('start_type', collect(StartType::options())->keys()->toArray())->default(StartType::DAYS->value)->comment('Start Type');`
- `$table->enum('added_value_type', collect(AddedValueType::options())->keys()->toArray())->default(AddedValueType::DAYS->value)->comment('Added Value Type');`
- `$table->enum('frequency', collect(Frequency::options())->keys()->toArray())->default(Frequency::DAILY->value)->comment('Frequency');`
- `$table->enum('week_day', collect(Week::options())->keys()->toArray())->nullable()->comment('Week Day');`
- `$table->string('first_month')->nullable()->comment('First Month');`
- `$table->string('second_month')->nullable()->comment('Second Month');`
- `$table->string('yearly_month')->nullable()->comment('Yearly Month');`
- `$table->enum('action_with_unused_accruals', collect(CarryOverUnusedAccruals::options())->keys()->toArray())->default(CarryOverUnusedAccruals::ACCRUED_TIME_RESET_TO_ZERO->value)->comment('Action With Unused Accruals');`
- `$table->enum('accrual_validity_type', collect(AccrualValidityType::options())->keys()->toArray())->default(AccrualValidityType::DAYS->value)->nullable()->comment('Accrual Validity Type');`
- `$table->integer('added_value')->comment('Added Value');`
- `$table->integer('maximum_leave')->nullable()->comment('Maximum Leave');`
- `$table->integer('maximum_leave_yearly')->nullable()->comment('Maximum Leave Yearly');`
- `$table->boolean('cap_accrued_time')->nullable()->comment('Cap Accrued Time');`
- `$table->boolean('cap_accrued_time_yearly')->nullable()->comment('Cap Accrued Time Yearly');`
- `$table->boolean('accrual_validity')->nullable()->comment('Accrual Validity');`
- `$table->timestamps();`

### Foreign-key links

- `accrual_plan_id` -> `time_off_leave_accrual_plans` with `->cascadeOnDelete()`
- `creator_id` -> `users` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/time-off/src/Models/LeaveAccrualLevel.php`
- `plugins/webkul/time-off/src/TimeOffServiceProvider.php`

## `time_off_leave_accrual_plans`

- Defined/altered by: `database/migrations/tenant/2025_01_21_073921_create_time_off_leave_accrual_plans_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->foreignId('time_off_type_id')->nullable()->constrained('time_off_leave_types')->onDelete('cascade');`
- `$table->foreignId('company_id')->nullable()->constrained('companies')->onDelete('cascade');`
- `$table->integer('carryover_day')->nullable();`
- `$table->foreignId('creator_id')->nullable()->constrained('users')->onDelete('cascade');`
- `$table->string('name');`
- `$table->enum('transition_mode', collect(TransitionMode::options())->keys()->toArray())->default(TransitionMode::IMMEDIATELY->value)->comment('Transition Mode');`
- `$table->enum('accrued_gain_time', collect(AccruedGainTime::options())->keys()->toArray())->default(AccruedGainTime::END->value)->comment('Accrued Gain Time');`
- `$table->enum('carryover_date', collect(CarryoverDate::options())->keys()->toArray())->default(CarryoverDate::YEAR_START->value)->comment('Carryover Date');`
- `$table->enum('carryover_month', collect(CarryoverMonth::options())->keys()->toArray())->default(CarryoverMonth::JAN->value)->comment('Carryover Month');`
- `$table->string('added_value_type')->nullable();`
- `$table->boolean('is_active')->nullable();`
- `$table->boolean('is_based_on_worked_time')->nullable();`
- `$table->timestamps();`

### Foreign-key links

- `time_off_type_id` -> `time_off_leave_types` with `->onDelete('cascade')`
- `company_id` -> `companies` with `->onDelete('cascade')`
- `creator_id` -> `users` with `->onDelete('cascade')`

### Code touching this table directly

- `plugins/webkul/time-off/src/Models/LeaveAccrualPlan.php`
- `plugins/webkul/time-off/src/TimeOffServiceProvider.php`

## `time_off_leave_allocations`

- Defined/altered by: `database/migrations/tenant/2025_01_22_101656_create_time_off_leave_allocations_table.php`, `database/migrations/tenant/2026_07_22_120000_add_company_id_to_time_off_leave_allocations_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->foreignId('holiday_status_id')->constrained('time_off_leave_types')->restrictOnDelete();`
- `$table->foreignId('employee_id')->constrained('employees_employees')->restrictOnDelete();`
- `$table->foreignId('employee_company_id')->nullable()->constrained('companies')->nullOnDelete();`
- `$table->foreignId('manager_id')->nullable()->constrained('employees_employees')->nullOnDelete();`
- `$table->foreignId('approver_id')->nullable()->constrained('employees_employees')->nullOnDelete();`
- `$table->foreignId('second_approver_id')->nullable()->constrained('employees_employees')->nullOnDelete();`
- `$table->foreignId('department_id')->nullable()->constrained('employees_departments')->nullOnDelete();`
- `$table->foreignId('accrual_plan_id')->nullable()->constrained('time_off_leave_accrual_plans')->nullOnDelete();`
- `$table->foreignId('creator_id')->nullable()->constrained('users')->nullOnDelete();`
- `$table->string('name')->nullable();`
- `$table->enum('state', collect(State::options())->keys()->toArray())->default(State::CONFIRM->value)->nullable();`
- `$table->enum('allocation_type', collect(AllocationType::options())->keys()->toArray())->nullable()->default(AllocationType::REGULAR->value);`
- `$table->timestamp('date_from');`
- `$table->timestamp('date_to')->nullable();`
- `$table->timestamp('last_executed_carryover_date')->nullable();`
- `$table->timestamp('last_called')->nullable();`
- `$table->timestamp('actual_last_called')->nullable();`
- `$table->timestamp('next_call')->nullable();`
- `$table->timestamp('carried_over_days_expiration_date')->nullable();`
- `$table->text('notes')->nullable();`
- `$table->boolean('already_accrued')->nullable();`
- `$table->decimal('number_of_days', 15, 4)->nullable()->default(0);`
- `$table->decimal('number_of_hours_display', 15, 4)->nullable()->default(0);`
- `$table->decimal('yearly_accrued_amount', 15, 4)->nullable()->default(0);`
- `$table->decimal('expiring_carryover_days', 15, 4)->nullable()->default(0);`
- `$table->timestamps();`
- `$table->foreignId('company_id')->nullable()->after('employee_company_id')->constrained('companies')->nullOnDelete();`

### Foreign-key links

- `holiday_status_id` -> `time_off_leave_types` with `->restrictOnDelete()`
- `employee_id` -> `employees_employees` with `->restrictOnDelete()`
- `employee_company_id` -> `companies` with `->nullOnDelete()`
- `manager_id` -> `employees_employees` with `->nullOnDelete()`
- `approver_id` -> `employees_employees` with `->nullOnDelete()`
- `second_approver_id` -> `employees_employees` with `->nullOnDelete()`
- `department_id` -> `employees_departments` with `->nullOnDelete()`
- `accrual_plan_id` -> `time_off_leave_accrual_plans` with `->nullOnDelete()`
- `creator_id` -> `users` with `->nullOnDelete()`
- `company_id` -> `companies` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/time-off/src/Models/LeaveAllocation.php`
- `plugins/webkul/time-off/src/TimeOffServiceProvider.php`

## `time_off_leave_mandatory_days`

- Defined/altered by: `database/migrations/tenant/2025_01_20_130725_create_time_off_leave_mandatory_days_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->foreignId('company_id')->nullable()->constrained('companies')->restrictOnDelete();`
- `$table->foreignId('creator_id')->nullable()->constrained('users')->nullOnDelete();`
- `$table->string('color')->nullable()->comment('Color code for the day');`
- `$table->string('name')->comment('Name of the day');`
- `$table->timestamp('start_date')->comment('Start date of the day');`
- `$table->timestamp('end_date')->comment('End date of the day');`
- `$table->timestamps();`

### Foreign-key links

- `company_id` -> `companies` with `->restrictOnDelete()`
- `creator_id` -> `users` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/time-off/src/Models/LeaveMandatoryDay.php`
- `plugins/webkul/time-off/src/TimeOffServiceProvider.php`

## `time_off_leave_types`

- Defined/altered by: `database/migrations/tenant/2025_01_17_080711_create_time_off_leave_types_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->integer('sort')->nullable()->comment('Sort Order');`
- `$table->string('color')->nullable()->comment('Color');`
- `$table->foreignId('company_id')->nullable()->constrained('companies')->nullOnDelete();`
- `$table->integer('max_allowed_negative')->nullable()->comment('Max Allowed Negative');`
- `$table->foreignId('creator_id')->nullable()->constrained('users')->nullOnDelete();`
- `$table->enum('leave_validation_type', collect(LeaveValidationType::options())->keys()->toArray())->default(LeaveValidationType::HR->value)->nullable()->comment('Leave Validation Type');`
- `$table->enum('requires_allocation', collect(RequiresAllocation::options())->keys()->toArray())->default(RequiresAllocation::NO)->comment('Requires Allocation');`
- `$table->enum('employee_requests', collect(EmployeeRequest::options())->keys()->toArray())->default(EmployeeRequest::NO)->comment('Employee Requests');`
- `$table->enum('allocation_validation_type', collect(AllocationValidationType::options())->keys()->toArray())->default(AllocationValidationType::HR->value)->nullable()->comment('Allocation Validation Type');`
- `$table->enum('time_type', collect(TimeType::options())->keys()->toArray())->default(TimeType::LEAVE->value)->nullable()->comment('Time Type');`
- `$table->enum('request_unit', collect(RequestUnit::options())->keys()->toArray())->default(RequestUnit::DAY)->comment('Request Unit');`
- `$table->string('name')->comment('Name');`
- `$table->boolean('create_calendar_meeting')->nullable()->comment('Create Calendar Meeting');`
- `$table->boolean('is_active')->nullable()->comment('Is Active');`
- `$table->boolean('show_on_dashboard')->nullable()->comment('Show On Dashboard');`
- `$table->boolean('unpaid')->nullable()->comment('Unpaid');`
- `$table->boolean('include_public_holidays_in_duration')->nullable()->comment('Include Public Holidays In Duration');`
- `$table->boolean('support_document')->nullable()->comment('Support Document Required');`
- `$table->boolean('allows_negative')->nullable()->comment('Allows Negative');`
- `$table->softDeletes();`
- `$table->timestamps();`

### Foreign-key links

- `company_id` -> `companies` with `->nullOnDelete()`
- `creator_id` -> `users` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/time-off/src/Models/LeaveType.php`
- `plugins/webkul/time-off/src/TimeOffServiceProvider.php`

## `time_off_leaves`

- Defined/altered by: `database/migrations/tenant/2025_01_17_080712_create_time_off_leaves_table.php`, `database/migrations/tenant/2025_08_13_120000_alter_private_name_column_in_time_off_leaves_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();`
- `$table->foreignId('manager_id')->nullable()->constrained('employees_employees')->nullOnDelete();`
- `$table->foreignId('holiday_status_id')->nullable()->constrained('time_off_leave_types')->restrictOnDelete();`
- `$table->foreignId('employee_id')->constrained('employees_employees')->restrictOnDelete();`
- `$table->foreignId('employee_company_id')->nullable()->constrained('companies')->nullOnDelete();`
- `$table->foreignId('company_id')->nullable()->constrained('companies')->nullOnDelete();`
- `$table->foreignId('department_id')->nullable()->constrained('employees_departments')->nullOnDelete();`
- `$table->foreignId('calendar_id')->nullable()->constrained('calendars')->nullOnDelete();`
- `$table->integer('meeting_id')->nullable();`
- `$table->foreignId('first_approver_id')->nullable()->constrained('employees_employees')->nullOnDelete();`
- `$table->foreignId('second_approver_id')->nullable()->constrained('employees_employees')->nullOnDelete();`
- `$table->foreignId('creator_id')->nullable()->constrained('users')->nullOnDelete();`
- `$table->string('private_name')->nullable();`
- `$table->string('state')->nullable();`
- `$table->string('duration_display')->nullable();`
- `$table->string('request_date_from_period')->nullable();`
- `$table->timestamp('request_date_from')->nullable();`
- `$table->timestamp('request_date_to')->nullable();`
- `$table->text('notes')->nullable();`
- `$table->string('attachment')->nullable();`
- `$table->boolean('request_unit_half')->nullable();`
- `$table->boolean('request_unit_hours')->nullable();`
- `$table->timestamp('date_from')->nullable();`
- `$table->timestamp('date_to')->nullable();`
- `$table->decimal('number_of_days', 15, 4)->nullable()->default(0);`
- `$table->decimal('number_of_hours', 15, 4)->nullable()->default(0);`
- `$table->decimal('request_hour_from', 15, 4)->nullable()->default(0);`
- `$table->decimal('request_hour_to', 15, 4)->nullable()->default(0);`
- `$table->timestamps();`
- `$table->text('private_name')->nullable()->change();`
- `$table->string('private_name')->nullable()->change();`

### Foreign-key links

- `user_id` -> `users` with `->nullOnDelete()`
- `manager_id` -> `employees_employees` with `->nullOnDelete()`
- `holiday_status_id` -> `time_off_leave_types` with `->restrictOnDelete()`
- `employee_id` -> `employees_employees` with `->restrictOnDelete()`
- `employee_company_id` -> `companies` with `->nullOnDelete()`
- `company_id` -> `companies` with `->nullOnDelete()`
- `department_id` -> `employees_departments` with `->nullOnDelete()`
- `calendar_id` -> `calendars` with `->nullOnDelete()`
- `first_approver_id` -> `employees_employees` with `->nullOnDelete()`
- `second_approver_id` -> `employees_employees` with `->nullOnDelete()`
- `creator_id` -> `users` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/time-off/src/Models/Leave.php`
- `plugins/webkul/time-off/src/TimeOffServiceProvider.php`

## `time_off_user_leave_types`

- Defined/altered by: `database/migrations/tenant/2025_01_20_080058_create_time_off_user_leave_types_table.php`

### Column, key, and index definitions

- `$table->foreignId('user_id')->constrained('users')->cascadeOnDelete();`
- `$table->foreignId('leave_type_id')->constrained('time_off_leave_types')->cascadeOnDelete();`

### Foreign-key links

- `user_id` -> `users` with `->cascadeOnDelete()`
- `leave_type_id` -> `time_off_leave_types` with `->cascadeOnDelete()`

### Code touching this table directly

- `plugins/webkul/time-off/src/Filament/Clusters/Configurations/Resources/LeaveTypeResource/Schemas/LeaveTypeForm.php`
- `plugins/webkul/time-off/src/Models/LeaveType.php`
- `plugins/webkul/time-off/src/Models/UserLeaveType.php`
- `plugins/webkul/time-off/src/TimeOffServiceProvider.php`

# Model map

## `ActivityType`

- File: `src/Models/ActivityType.php`
- Explicit table: Eloquent convention / inherited
- Relationships: none declared in this class.

## `CalendarLeave`

- File: `src/Models/CalendarLeave.php`
- Explicit table: Eloquent convention / inherited
- Relationships: none declared in this class.

## `Leave`

- File: `src/Models/Leave.php`
- Explicit table: `time_off_leaves`
- Relationships:
  - `user()` - BelongsTo -> User via `user_id`
  - `manager()` - BelongsTo -> Employee via `manager_id`
  - `holidayStatus()` - BelongsTo -> LeaveType via `holiday_status_id`
  - `employee()` - BelongsTo -> Employee via `employee_id`
  - `employeeCompany()` - BelongsTo -> Company via `employee_company_id`
  - `company()` - BelongsTo -> Company via `company_id`
  - `department()` - BelongsTo -> Department via `department_id`
  - `calendar()` - BelongsTo -> Calendar via `calendar_id`
  - `firstApprover()` - BelongsTo -> Employee via `first_approver_id`
  - `secondApprover()` - BelongsTo -> Employee via `second_approver_id`
  - `creator()` - BelongsTo -> User via `creator_id`

## `LeaveAccrualLevel`

- File: `src/Models/LeaveAccrualLevel.php`
- Explicit table: `time_off_leave_accrual_levels`
- Relationships:
  - `creator()` - BelongsTo -> User via `creator_id`

## `LeaveAccrualPlan`

- File: `src/Models/LeaveAccrualPlan.php`
- Explicit table: `time_off_leave_accrual_plans`
- Relationships:
  - `creator()` - BelongsTo -> User via `creator_id`

## `LeaveAllocation`

- File: `src/Models/LeaveAllocation.php`
- Explicit table: `time_off_leave_allocations`
- Relationships:
  - `creator()` - BelongsTo -> User via `user_id`

## `LeaveMandatoryDay`

- File: `src/Models/LeaveMandatoryDay.php`
- Explicit table: `time_off_leave_mandatory_days`
- Relationships:
  - `creator()` - BelongsTo -> User via `creator_id`

## `LeaveType`

- File: `src/Models/LeaveType.php`
- Explicit table: `time_off_leave_types`
- Relationships:
  - `creator()` - BelongsTo -> User via `creator_id`

## `UserLeaveType`

- File: `src/Models/UserLeaveType.php`
- Explicit table: `time_off_user_leave_types`
- Relationships: none declared in this class.

