# time-off HTTP API and web routes

> Generated from route, controller, Form Request, and JsonResource classes. Read middleware and policies before changing exposure or authorization.

## Routes

- No plugin route files found. UI may be registered entirely through Filament.

## Controllers and endpoint effects

- No plugin HTTP controllers found.

## Form Request writable fields

- No plugin Form Request classes found.

## JSON Resource fields

- `src/Http/Resources/V1/LeaveAccrualPlanResource.php`: `id`, `name`, `transition_mode`, `accrued_gain_time`, `carryover_date`, `carryover_month`, `carryover_day`, `added_value_type`, `is_active`, `is_based_on_worked_time`, `time_off_type_id`, `company_id`, `creator_id`, `created_at`, `updated_at`, `timeOffType`, `company`, `creator`
- `src/Http/Resources/V1/LeaveAllocationResource.php`: `id`, `name`, `state`, `allocation_type`, `date_from`, `date_to`, `last_executed_carryover_date`, `last_called`, `actual_last_called`, `next_call`, `carried_over_days_expiration_date`, `notes`, `already_accrued`, `number_of_days`, `number_of_hours_display`, `yearly_accrued_amount`, `expiring_carryover_days`, `holiday_status_id`, `employee_id`, `employee_company_id`, `manager_id`, `approver_id`, `second_approver_id`, `department_id`, `accrual_plan_id`, `creator_id`, `created_at`, `updated_at`, `holidayStatus`, `employee`, `employeeCompany`, `manager`, `approver`, `secondApprover`, `department`, `accrualPlan`, `creator`
- `src/Http/Resources/V1/LeaveResource.php`: `id`, `private_name`, `attachment`, `state`, `duration_display`, `request_date_from_period`, `request_date_from`, `request_date_to`, `notes`, `request_unit_half`, `request_unit_hours`, `date_from`, `date_to`, `number_of_days`, `number_of_hours`, `request_hour_from`, `request_hour_to`, `user_id`, `manager_id`, `holiday_status_id`, `employee_id`, `employee_company_id`, `company_id`, `department_id`, `calendar_id`, `meeting_id`, `first_approver_id`, `second_approver_id`, `creator_id`, `created_at`, `updated_at`, `user`, `manager`, `holidayStatus`, `employee`, `employeeCompany`, `company`, `department`, `calendar`, `firstApprover`, `secondApprover`, `creator`
- `src/Http/Resources/V1/LeaveTypeResource.php`: `id`, `sort`, `color`, `max_allowed_negative`, `leave_validation_type`, `requires_allocation`, `employee_requests`, `allocation_validation_type`, `time_type`, `request_unit`, `name`, `create_calendar_meeting`, `is_active`, `show_on_dashboard`, `unpaid`, `include_public_holidays_in_duration`, `support_document`, `allows_negative`, `company_id`, `creator_id`, `created_at`, `updated_at`, `deleted_at`, `company`, `creator`, `notifiedTimeOffOfficers`
