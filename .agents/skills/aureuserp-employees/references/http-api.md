# employees HTTP API and web routes

> Generated from route, controller, Form Request, and JsonResource classes. Read middleware and policies before changing exposure or authorization.

## Routes

- No plugin route files found. UI may be registered entirely through Filament.

## Controllers and endpoint effects

- No plugin HTTP controllers found.

## Form Request writable fields

- No plugin Form Request classes found.

## JSON Resource fields

- `src/Http/Resources/V1/DepartmentResource.php`: `id`, `name`, `complete_name`, `parent_path`, `color`, `manager_id`, `company_id`, `parent_id`, `master_department_id`, `creator_id`, `created_at`, `updated_at`, `deleted_at`, `creator`, `parent`, `company`, `manager`, `children`
- `src/Http/Resources/V1/DepartureReasonResource.php`: `id`, `sort`, `reason_code`, `name`, `creator_id`, `created_at`, `updated_at`, `creator`, `employees`
- `src/Http/Resources/V1/EmployeeResource.php`: `id`, `name`, `job_title`, `work_phone`, `mobile_phone`, `color`, `work_email`, `children`, `distance_home_work`, `km_home_work`, `distance_home_work_unit`, `private_phone`, `private_email`, `private_street1`, `private_street2`, `private_city`, `private_zip`, `private_car_plate`, `lang`, `gender`, `birthday`, `marital`, `spouse_complete_name`, `spouse_birthdate`, `place_of_birth`, `ssnid`, `sinid`, `identification_id`, `passport_id`, `permit_no`, `visa_no`, `certificate`, `study_field`, `study_school`, `emergency_contact`, `emergency_phone`, `employee_type`, `barcode`, `pin`, `time_zone`, `work_permit`, `visa_expire`, `work_permit_expiration_date`, `departure_date`, `departure_description`, `additional_note`, `notes`, `is_active`, `is_flexible`, `is_fully_flexible`, `work_permit_scheduled_activity`, `company_id`, `user_id`, `creator_id`, `calendar_id`, `department_id`, `job_id`, `attendance_manager_id`, `partner_id`, `work_location_id`, `parent_id`, `coach_id`, `country_id`, `state_id`, `country_of_birth`, `bank_account_id`, `departure_reason_id`, `private_state_id`, `private_country_id`, `address_id`, `leave_manager_id`, `created_at`, `updated_at`, `deleted_at`, `company`, `user`, `creator`, `calendar`, `department`, `partner`, `work_location`, `parent`, `coach`, `country`, `state`, `bank_account`, `private_state`, `private_country`, `attendance_manager`, `leave_manager`, `departure_reason`
- `src/Http/Resources/V1/WorkLocationResource.php`: `id`, `name`, `location_type`, `location_number`, `is_active`, `company_id`, `creator_id`, `created_at`, `updated_at`, `deleted_at`, `company`, `creator`
