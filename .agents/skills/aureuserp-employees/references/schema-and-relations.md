# employees schema and relationships

> Generated from the current migrations and models. Read the named migration/model before changing a column because later migrations may modify earlier definitions.

## `activity_plans`

- Defined/altered by: `database/migrations/tenant/2025_01_24_052852_add_department_id_to_activity_plans_table.php`

### Column, key, and index definitions

- `$table->foreignId('department_id')->nullable()->constrained('employees_departments')->onDelete('set null');`

### Foreign-key links

- `department_id` -> `employees_departments` with `->onDelete('set null')`

### Code touching this table directly

- `plugins/webkul/employees/src/EmployeeServiceProvider.php`
- `plugins/webkul/plugin-manager/src/Console/Commands/InstallERP.php`
- `plugins/webkul/support/src/Models/ActivityPlan.php`
- `plugins/webkul/support/src/SupportServiceProvider.php`

## `employees_calendar_attendances`

- Defined/altered by: `database/migrations/tenant/2024_12_11_100435_create_employees_calendar_attendances_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->integer('sort')->nullable()->comment('Sort Order');`
- `$table->string('name')->comment('Name');`
- `$table->string('day_of_week')->comment('Day of Week');`
- `$table->string('day_period')->comment('Day Period');`
- `$table->string('week_type')->nullable()->comment('Week Type');`
- `$table->string('display_type')->nullable()->comment('Display Type');`
- `$table->string('date_from')->nullable()->comment('Date From');`
- `$table->string('date_to')->nullable()->comment('Date To');`
- `$table->string('duration_days')->nullable()->comment('Durations Days');`
- `$table->string('hour_from')->comment('Hour From');`
- `$table->string('hour_to')->comment('Hour To');`
- `$table->unsignedBigInteger('calendar_id')->comment('Calendar ID');`
- `$table->unsignedBigInteger('creator_id')->nullable()->comment('Created By');`
- `$table->foreign('calendar_id')->references('id')->on('employees_calendars')->onDelete('cascade');`
- `$table->foreign('creator_id')->references('id')->on('users')->onDelete('set null');`
- `$table->timestamps();`

### Foreign-key links

- `calendar_id` -> `employees_calendars.id` with `->onDelete('cascade')`
- `creator_id` -> `users.id` with `->onDelete('set null')`

### Code touching this table directly


## `employees_calendar_leaves`

- Defined/altered by: `database/migrations/tenant/2024_12_11_100442_create_employees_calendar_leaves_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->string('name');`
- `$table->string('time_type');`
- `$table->string('date_from');`
- `$table->string('date_to');`
- `$table->unsignedBigInteger('company_id')->nullable();`
- `$table->unsignedBigInteger('calendar_id')->nullable();`
- `$table->unsignedBigInteger('creator_id')->nullable();`
- `$table->foreign('company_id')->references('id')->on('companies')->onDelete('set null');`
- `$table->foreign('calendar_id')->references('id')->on('employees_calendars')->onDelete('set null');`
- `$table->foreign('creator_id')->references('id')->on('users')->onDelete('set null');`
- `$table->timestamps();`

### Foreign-key links

- `company_id` -> `companies.id` with `->onDelete('set null')`
- `calendar_id` -> `employees_calendars.id` with `->onDelete('set null')`
- `creator_id` -> `users.id` with `->onDelete('set null')`

### Code touching this table directly


## `employees_calendars`

- Defined/altered by: `database/migrations/tenant/2024_12_11_100426_create_employees_calendars_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->string('name')->comment('Name');`
- `$table->string('timezone')->comment('Timezone');`
- `$table->float('hours_per_day')->nullable()->comment('Average Hour per Day');`
- `$table->boolean('is_active')->default(false)->comment('Status');`
- `$table->boolean('two_weeks_calendar')->nullable()->default(false)->comment('Calendar in 2 weeks mode');`
- `$table->boolean('flexible_hours')->nullable()->default(false)->comment('Flexible Hours');`
- `$table->float('full_time_required_hours')->nullable()->comment('Company Full Time');`
- `$table->unsignedBigInteger('creator_id')->nullable()->comment('Created By');`
- `$table->unsignedBigInteger('company_id')->nullable()->comment('Company');`
- `$table->foreign('creator_id')->references('id')->on('users')->onDelete('set null');`
- `$table->foreign('company_id')->references('id')->on('companies')->onDelete('set null');`
- `$table->softDeletes();`
- `$table->timestamps();`

### Foreign-key links

- `creator_id` -> `users.id` with `->onDelete('set null')`
- `company_id` -> `companies.id` with `->onDelete('set null')`

### Code touching this table directly


## `employees_categories`

- Defined/altered by: `database/migrations/tenant/2024_12_11_054555_create_employees_categories_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->string('name')->unique()->comment('Name');`
- `$table->string('color')->nullable()->comment('Color');`
- `$table->unsignedBigInteger('creator_id')->nullable()->comment('Created by');`
- `$table->foreign('creator_id')->references('id')->on('users')->onDelete('set null');`
- `$table->timestamps();`

### Foreign-key links

- `creator_id` -> `users.id` with `->onDelete('set null')`

### Code touching this table directly

- `plugins/webkul/employees/src/EmployeeServiceProvider.php`
- `plugins/webkul/employees/src/Models/EmployeeCategory.php`

## `employees_departments`

- Defined/altered by: `database/migrations/tenant/2024_12_11_051916_create_employees_departments_table.php`, `database/migrations/tenant/2025_01_08_104443_add_manager_id_to_employees_departments_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->unsignedBigInteger('company_id')->nullable();`
- `$table->unsignedBigInteger('parent_id')->nullable();`
- `$table->unsignedBigInteger('master_department_id')->nullable();`
- `$table->unsignedBigInteger('creator_id')->nullable();`
- `$table->string('name')->nullable();`
- `$table->string('complete_name')->nullable();`
- `$table->string('parent_path')->nullable();`
- `$table->text('color')->nullable();`
- `$table->softDeletes();`
- `$table->timestamps();`
- `$table->foreign('company_id')->references('id')->on('companies')->onDelete('set null');`
- `$table->foreign('parent_id')->references('id')->on('employees_departments')->onDelete('set null');`
- `$table->foreign('master_department_id')->references('id')->on('employees_departments')->onDelete('set null');`
- `$table->foreign('creator_id')->references('id')->on('users')->onDelete('set null');`
- `$table->unsignedBigInteger('manager_id')->nullable()->after('id');`
- `$table->foreign('manager_id')->references('id')->on('employees_employees')->onDelete('set null');`

### Foreign-key links

- `company_id` -> `companies.id` with `->onDelete('set null')`
- `parent_id` -> `employees_departments.id` with `->onDelete('set null')`
- `master_department_id` -> `employees_departments.id` with `->onDelete('set null')`
- `creator_id` -> `users.id` with `->onDelete('set null')`
- `manager_id` -> `employees_employees.id` with `->onDelete('set null')`

### Code touching this table directly

- `plugins/webkul/employees/src/EmployeeServiceProvider.php`
- `plugins/webkul/employees/src/Models/Department.php`

## `employees_departure_reasons`

- Defined/altered by: `database/migrations/tenant/2024_12_11_120605_create_employees_departure_reasons_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->integer('sort')->nullable()->comment('Sort Order');`
- `$table->integer('reason_code')->nullable()->comment('Reason Code');`
- `$table->string('name')->comment('Name');`
- `$table->unsignedBigInteger('creator_id')->nullable()->comment('Created By');`
- `$table->foreign('creator_id')->references('id')->on('users')->onDelete('set null');`
- `$table->timestamps();`

### Foreign-key links

- `creator_id` -> `users.id` with `->onDelete('set null')`

### Code touching this table directly

- `plugins/webkul/employees/src/EmployeeServiceProvider.php`
- `plugins/webkul/employees/src/Models/DepartureReason.php`

## `employees_employee_categories`

- Defined/altered by: `database/migrations/tenant/2024_12_12_140840_create_employees_employee_categories_table.php`

### Column, key, and index definitions

- `$table->unsignedBigInteger('employee_id')->nullable();`
- `$table->unsignedBigInteger('category_id')->nullable();`
- `$table->foreign('employee_id')->references('id')->on('employees_employees')->onDelete('cascade');`
- `$table->foreign('category_id')->references('id')->on('employees_categories')->onDelete('cascade');`

### Foreign-key links

- `employee_id` -> `employees_employees.id` with `->onDelete('cascade')`
- `category_id` -> `employees_categories.id` with `->onDelete('cascade')`

### Code touching this table directly

- `plugins/webkul/employees/src/EmployeeServiceProvider.php`
- `plugins/webkul/employees/src/Filament/Resources/EmployeeResource/Schemas/EmployeeForm.php`
- `plugins/webkul/employees/src/Models/Employee.php`
- `plugins/webkul/employees/src/Models/EmployeeEmployeeCategory.php`

## `employees_employee_resume_attachments`

- Defined/altered by: `database/migrations/tenant/2026_08_09_000000_create_employees_employee_resume_attachments_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->unsignedBigInteger('employee_resume_id');`
- `$table->unsignedBigInteger('creator_id')->nullable()->comment('Created by');`
- `$table->string('name')->nullable()->comment('Name');`
- `$table->string('file_path')->comment('File Path');`
- `$table->string('original_file_name')->nullable()->comment('Original File Name');`
- `$table->string('mime_type')->nullable()->comment('Mime Type');`
- `$table->string('file_size')->nullable()->comment('File Size');`
- `$table->foreign('employee_resume_id')->references('id')->on('employees_employee_resumes')->cascadeOnDelete();`
- `$table->foreign('creator_id')->references('id')->on('users')->nullOnDelete();`
- `$table->timestamps();`

### Foreign-key links

- `employee_resume_id` -> `employees_employee_resumes.id` with `->cascadeOnDelete()`
- `creator_id` -> `users.id` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/employees/src/EmployeeServiceProvider.php`
- `plugins/webkul/employees/src/Models/EmployeeResumeAttachment.php`

## `employees_employee_resume_line_types`

- Defined/altered by: `database/migrations/tenant/2024_12_16_065746_create_employees_employee_resume_line_types_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->integer('sort');`
- `$table->string('name');`
- `$table->unsignedBigInteger('creator_id')->nullable()->comment('Created By');`
- `$table->foreign('creator_id')->references('id')->on('users')->onDelete('set null');`
- `$table->timestamps();`

### Foreign-key links

- `creator_id` -> `users.id` with `->onDelete('set null')`

### Code touching this table directly

- `plugins/webkul/employees/src/EmployeeServiceProvider.php`
- `plugins/webkul/employees/src/Models/EmployeeResumeLineType.php`

## `employees_employee_resumes`

- Defined/altered by: `database/migrations/tenant/2024_12_16_070029_create_employees_employee_resumes_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->unsignedBigInteger('employee_id');`
- `$table->unsignedBigInteger('employee_resume_line_type_id')->nullable();`
- `$table->unsignedBigInteger('creator_id')->nullable()->comment('Created by');`
- `$table->unsignedBigInteger('user_id')->nullable();`
- `$table->string('display_type');`
- `$table->date('start_date');`
- `$table->date('end_date')->nullable();`
- `$table->string('name');`
- `$table->text('description')->nullable();`
- `$table->foreign('employee_id')->references('id')->on('employees_employees')->cascadeOnDelete();`
- `$table->foreign('employee_resume_line_type_id')->references('id')->on('employees_employee_resume_line_types')->nullOnDelete();`
- `$table->foreign('creator_id')->references('id')->on('users')->nullOnDelete();`
- `$table->foreign('user_id')->references('id')->on('users')->nullOnDelete();`
- `$table->timestamps();`

### Foreign-key links

- `employee_id` -> `employees_employees.id` with `->cascadeOnDelete()`
- `employee_resume_line_type_id` -> `employees_employee_resume_line_types.id` with `->nullOnDelete()`
- `creator_id` -> `users.id` with `->nullOnDelete()`
- `user_id` -> `users.id` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/employees/src/EmployeeServiceProvider.php`
- `plugins/webkul/employees/src/Models/EmployeeResume.php`

## `employees_employee_skills`

- Defined/altered by: `database/migrations/tenant/2024_12_12_063354_create_employees_employee_skills_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->unsignedBigInteger('employee_id')->nullable();`
- `$table->unsignedBigInteger('skill_id')->nullable();`
- `$table->unsignedBigInteger('skill_level_id')->nullable();`
- `$table->unsignedBigInteger('skill_type_id')->nullable();`
- `$table->unsignedBigInteger('creator_id')->nullable()->comment('Created by');`
- `$table->foreign('employee_id')->references('id')->on('employees_employees')->onDelete('cascade');`
- `$table->foreign('skill_id')->references('id')->on('employees_skills')->onDelete('restrict');`
- `$table->foreign('skill_level_id')->references('id')->on('employees_skill_levels')->onDelete('restrict');`
- `$table->foreign('skill_type_id')->references('id')->on('employees_skill_types')->onDelete('restrict');`
- `$table->foreign('creator_id')->references('id')->on('users')->onDelete('set null');`
- `$table->timestamps();`
- `$table->softDeletes();`

### Foreign-key links

- `employee_id` -> `employees_employees.id` with `->onDelete('cascade')`
- `skill_id` -> `employees_skills.id` with `->onDelete('restrict')`
- `skill_level_id` -> `employees_skill_levels.id` with `->onDelete('restrict')`
- `skill_type_id` -> `employees_skill_types.id` with `->onDelete('restrict')`
- `creator_id` -> `users.id` with `->onDelete('set null')`

### Code touching this table directly

- `plugins/webkul/employees/src/EmployeeServiceProvider.php`
- `plugins/webkul/employees/src/Models/EmployeeSkill.php`

## `employees_employees`

- Defined/altered by: `database/migrations/tenant/2024_12_12_063353_create_employees_employees_table.php`, `database/migrations/tenant/2025_08_20_082638_add_unique_user_id_to_employees_employees_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->string('time_zone')->nullable()->comment('Employee Timezone');`
- `$table->string('work_permit')->nullable()->comment('Work permit document');`
- `$table->unsignedBigInteger('address_id')->nullable()->comment('Company address ID');`
- `$table->unsignedBigInteger('leave_manager_id')->nullable()->comment('Leave manager ID');`
- `$table->unsignedBigInteger('bank_account_id')->nullable();`
- `$table->unsignedBigInteger('private_state_id')->nullable()->comment('Private State');`
- `$table->unsignedBigInteger('private_country_id')->nullable()->comment('Private Country');`
- `$table->unsignedBigInteger('company_id')->nullable()->comment('Company');`
- `$table->unsignedBigInteger('user_id')->nullable()->comment('Related user');`
- `$table->unsignedBigInteger('creator_id')->nullable()->comment('Created by');`
- `$table->unsignedBigInteger('calendar_id')->nullable()->comment('Calendar');`
- `$table->unsignedBigInteger('department_id')->nullable()->comment('Department');`
- `$table->unsignedBigInteger('job_id')->nullable()->comment('Job Position');`
- `$table->unsignedBigInteger('partner_id')->nullable()->comment('Partner');`
- `$table->unsignedBigInteger('work_location_id')->nullable()->comment('Work Location');`
- `$table->unsignedBigInteger('parent_id')->nullable()->comment('Parent');`
- `$table->unsignedBigInteger('coach_id')->nullable()->comment('Coach');`
- `$table->unsignedBigInteger('country_id')->nullable()->comment('Country');`
- `$table->unsignedBigInteger('state_id')->nullable()->comment('State');`
- `$table->unsignedBigInteger('country_of_birth')->nullable()->comment('Country of Birth');`
- `$table->unsignedBigInteger('departure_reason_id')->nullable()->comment('Departure Reason');`
- `$table->unsignedBigInteger('attendance_manager_id')->nullable();`
- `$table->string('name')->nullable()->comment('Employee Name');`
- `$table->string('job_title')->nullable()->comment('Job Title');`
- `$table->string('work_phone')->nullable()->comment('Work Phone');`
- `$table->string('mobile_phone')->nullable()->comment('Mobile Phone');`
- `$table->string('color')->nullable()->comment('Color');`
- `$table->integer('children')->nullable()->comment('Children');`
- `$table->integer('distance_home_work')->default(0)->nullable()->comment('Distance Home Work');`
- `$table->integer('km_home_work')->default(0)->nullable()->comment('Km Home Work');`
- `$table->string('distance_home_work_unit')->default('km')->nullable()->comment('Distance Home Work Unit');`
- `$table->string('work_email')->nullable()->comment('Work Email');`
- `$table->string('private_phone')->nullable()->comment('Private Phone');`
- `$table->string('private_email')->nullable()->comment('Private Email');`
- `$table->string('private_street1')->nullable()->comment('Private Street 1');`
- `$table->string('private_street2')->nullable()->comment('Private Street 2');`
- `$table->string('private_city')->nullable()->comment('Private City');`
- `$table->string('private_zip')->nullable()->comment('Private Postcode');`
- `$table->string('private_car_plate')->nullable()->comment('Private Car Plate');`
- `$table->string('lang')->nullable()->comment('Language');`
- `$table->string('gender')->nullable()->comment('Gender');`
- `$table->string('birthday')->nullable()->comment('Birthday');`
- `$table->string('marital')->default(MaritalStatus::Single)->comment('Marital status');`
- `$table->string('spouse_complete_name')->nullable()->comment('Spouse Complete Name');`
- `$table->string('spouse_birthdate')->nullable()->comment('Spouse Birthdate');`
- `$table->string('place_of_birth')->nullable()->comment('Place of Birth');`
- `$table->string('ssnid')->nullable()->comment('SSN ID');`
- `$table->string('sinid')->nullable()->comment('SIN ID');`
- `$table->string('identification_id')->nullable()->comment('Identification ID');`
- `$table->string('passport_id')->nullable()->comment('Passport ID');`
- `$table->string('permit_no')->nullable()->comment('Permit No');`
- `$table->string('visa_no')->nullable()->comment('Visa No');`
- `$table->string('certificate')->nullable()->comment('Certificate');`
- `$table->string('study_field')->nullable()->comment('Study Field');`
- `$table->string('study_school')->nullable()->comment('Study School');`
- `$table->string('emergency_contact')->nullable()->comment('Emergency Contact');`
- `$table->string('emergency_phone')->nullable()->comment('Emergency Phone');`
- `$table->string('employee_type')->default('employee')->comment('Employee Type');`
- `$table->string('barcode')->nullable()->comment('Barcode');`
- `$table->string('pin')->nullable()->comment('Pin');`
- `$table->string('visa_expire')->nullable()->comment('Visa Expire');`
- `$table->string('work_permit_expiration_date')->nullable()->comment('Work Permit Expiration Date');`
- `$table->string('departure_date')->nullable()->comment('Departure Date');`
- `$table->text('departure_description')->nullable()->comment('Departure Description');`
- `$table->text('additional_note')->nullable()->comment('Additional Note');`
- `$table->text('notes')->nullable()->comment('Notes');`
- `$table->boolean('is_active')->default(false)->comment('Status');`
- `$table->boolean('is_flexible')->nullable()->comment('Is Flexible');`
- `$table->boolean('is_fully_flexible')->nullable()->comment('Is Fully Flexible');`
- `$table->boolean('work_permit_scheduled_activity')->nullable()->comment('Work Permit Scheduled Activity');`
- `$table->foreign('private_state_id')->references('id')->on('states')->onDelete('set null');`
- `$table->foreign('private_country_id')->references('id')->on('countries')->onDelete('set null');`
- `$table->foreign('company_id')->references('id')->on('companies')->onDelete('set null');`
- `$table->foreign('user_id')->references('id')->on('users')->onDelete('restrict');`
- `$table->foreign('creator_id')->references('id')->on('users')->onDelete('set null');`
- `$table->foreign('calendar_id')->references('id')->on('calendars')->onDelete('set null');`
- `$table->foreign('department_id')->references('id')->on('employees_departments')->onDelete('set null');`
- `$table->foreign('job_id')->references('id')->on('employees_job_positions')->onDelete('set null');`
- `$table->foreign('partner_id')->references('id')->on('partners_partners')->onDelete('set null');`
- `$table->foreign('work_location_id')->references('id')->on('employees_work_locations')->onDelete('set null');`
- `$table->foreign('parent_id')->references('id')->on('employees_employees')->onDelete('set null');`
- `$table->foreign('coach_id')->references('id')->on('employees_employees')->onDelete('set null');`
- `$table->foreign('state_id')->references('id')->on('states')->onDelete('set null');`
- `$table->foreign('country_id')->references('id')->on('countries')->onDelete('set null');`
- `$table->foreign('country_of_birth')->references('id')->on('countries')->onDelete('set null');`
- `$table->foreign('departure_reason_id')->references('id')->on('employees_departure_reasons')->onDelete('restrict');`
- `$table->foreign('bank_account_id')->references('id')->on('partners_bank_accounts')->onDelete('set null');`
- `$table->foreign('leave_manager_id')->references('id')->on('users')->onDelete('set null');`
- `$table->foreign('attendance_manager_id')->references('id')->on('users')->onDelete('set null');`
- `$table->softDeletes();`
- `$table->timestamps();`
- `$table->unique('user_id');`

### Foreign-key links

- `private_state_id` -> `states.id` with `->onDelete('set null')`
- `private_country_id` -> `countries.id` with `->onDelete('set null')`
- `company_id` -> `companies.id` with `->onDelete('set null')`
- `user_id` -> `users.id` with `->onDelete('restrict')`
- `creator_id` -> `users.id` with `->onDelete('set null')`
- `calendar_id` -> `calendars.id` with `->onDelete('set null')`
- `department_id` -> `employees_departments.id` with `->onDelete('set null')`
- `job_id` -> `employees_job_positions.id` with `->onDelete('set null')`
- `partner_id` -> `partners_partners.id` with `->onDelete('set null')`
- `work_location_id` -> `employees_work_locations.id` with `->onDelete('set null')`
- `parent_id` -> `employees_employees.id` with `->onDelete('set null')`
- `coach_id` -> `employees_employees.id` with `->onDelete('set null')`
- `state_id` -> `states.id` with `->onDelete('set null')`
- `country_id` -> `countries.id` with `->onDelete('set null')`
- `country_of_birth` -> `countries.id` with `->onDelete('set null')`
- `departure_reason_id` -> `employees_departure_reasons.id` with `->onDelete('restrict')`
- `bank_account_id` -> `partners_bank_accounts.id` with `->onDelete('set null')`
- `leave_manager_id` -> `users.id` with `->onDelete('set null')`
- `attendance_manager_id` -> `users.id` with `->onDelete('set null')`

### Code touching this table directly

- `plugins/webkul/employees/src/EmployeeServiceProvider.php`
- `plugins/webkul/employees/src/Models/Employee.php`

## `employees_employment_types`

- Defined/altered by: `database/migrations/tenant/2024_12_11_073130_create_employees_employment_types_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->integer('sort')->nullable()->comment('Sort order');`
- `$table->string('name')->comment('Employment type name');`
- `$table->string('code')->nullable()->comment('Employment type code');`
- `$table->unsignedBigInteger('country_id')->nullable();`
- `$table->unsignedBigInteger('creator_id')->nullable()->comment('Created by');`
- `$table->foreign('country_id')->references('id')->on('countries')->onDelete('set null');`
- `$table->foreign('creator_id')->references('id')->on('users')->onDelete('set null');`
- `$table->timestamps();`

### Foreign-key links

- `country_id` -> `countries.id` with `->onDelete('set null')`
- `creator_id` -> `users.id` with `->onDelete('set null')`

### Code touching this table directly

- `plugins/webkul/employees/src/EmployeeServiceProvider.php`
- `plugins/webkul/employees/src/Models/EmploymentType.php`

## `employees_job_positions`

- Defined/altered by: `database/migrations/tenant/2024_12_11_081046_create_employees_job_positions_table.php`

### Column, key, and index definitions

- `$table->id('id');`
- `$table->integer('sort')->nullable()->comment('Sort order');`
- `$table->integer('expected_employees')->nullable()->comment('Expected Employees');`
- `$table->integer('no_of_employee')->nullable()->comment('No of employees');`
- `$table->integer('no_of_recruitment')->nullable()->comment('No of recruitment');`
- `$table->unsignedBigInteger('department_id')->nullable()->comment('Department');`
- `$table->unsignedBigInteger('company_id')->nullable()->comment('Company');`
- `$table->unsignedBigInteger('creator_id')->nullable()->comment('Created By');`
- `$table->unsignedBigInteger('employment_type_id')->nullable()->comment('Employment Type');`
- `$table->string('name')->comment('Job Position Name');`
- `$table->text('description')->nullable()->comment('Job Description');`
- `$table->text('requirements')->nullable()->comment('Requirements');`
- `$table->boolean('is_active')->default(false)->comment('Active Status');`
- `$table->foreign('department_id')->references('id')->on('employees_departments')->onDelete('set null');`
- `$table->foreign('creator_id')->references('id')->on('users')->onDelete('set null');`
- `$table->foreign('company_id')->references('id')->on('companies')->onDelete('set null');`
- `$table->foreign('employment_type_id')->references('id')->on('employees_employment_types')->onDelete('set null');`
- `$table->softDeletes();`
- `$table->timestamps();`

### Foreign-key links

- `department_id` -> `employees_departments.id` with `->onDelete('set null')`
- `creator_id` -> `users.id` with `->onDelete('set null')`
- `company_id` -> `companies.id` with `->onDelete('set null')`
- `employment_type_id` -> `employees_employment_types.id` with `->onDelete('set null')`

### Code touching this table directly

- `plugins/webkul/employees/src/EmployeeServiceProvider.php`
- `plugins/webkul/employees/src/Models/EmployeeJobPosition.php`
- `plugins/webkul/recruitments/src/RecruitmentServiceProvider.php`

## `employees_skill_levels`

- Defined/altered by: `database/migrations/tenant/2024_12_11_075011_create_employees_skill_levels_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->string('name')->comment('Name');`
- `$table->integer('level')->nullable()->comment('Level');`
- `$table->boolean('default_level')->nullable()->comment('Default Levell');`
- `$table->unsignedBigInteger('skill_type_id')->nullable()->index()->comment('Skill Type');`
- `$table->unsignedBigInteger('creator_id')->nullable()->index()->comment('Created by');`
- `$table->foreign('skill_type_id')->references('id')->on('employees_skill_types')->onDelete('cascade');`
- `$table->foreign('creator_id')->references('id')->on('users')->onDelete('set null');`
- `$table->timestamps();`
- `$table->softDeletes();`

### Foreign-key links

- `skill_type_id` -> `employees_skill_types.id` with `->onDelete('cascade')`
- `creator_id` -> `users.id` with `->onDelete('set null')`

### Code touching this table directly

- `plugins/webkul/employees/src/EmployeeServiceProvider.php`
- `plugins/webkul/employees/src/Models/SkillLevel.php`

## `employees_skill_types`

- Defined/altered by: `database/migrations/tenant/2024_12_11_075004_create_employees_skill_types_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->string('name')->comment('Name');`
- `$table->string('color')->nullable()->comment('Color');`
- `$table->boolean('is_active')->default(false)->comment('Active Status');`
- `$table->unsignedBigInteger('creator_id')->nullable()->comment('Created By');`
- `$table->foreign('creator_id')->references('id')->on('users')->onDelete('set null');`
- `$table->timestamps();`
- `$table->softDeletes();`

### Foreign-key links

- `creator_id` -> `users.id` with `->onDelete('set null')`

### Code touching this table directly

- `plugins/webkul/employees/src/EmployeeServiceProvider.php`
- `plugins/webkul/employees/src/Models/SkillType.php`

## `employees_skills`

- Defined/altered by: `database/migrations/tenant/2024_12_11_075017_create_employees_skills_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->integer('sort')->nullable()->comment('Sort Order');`
- `$table->string('name')->comment('Name');`
- `$table->unsignedBigInteger('skill_type_id')->nullable()->index()->comment('Skill Type');`
- `$table->unsignedBigInteger('creator_id')->nullable()->index()->comment('Created by');`
- `$table->foreign('skill_type_id')->references('id')->on('employees_skill_types')->onDelete('cascade');`
- `$table->foreign('creator_id')->references('id')->on('users')->onDelete('set null');`
- `$table->timestamps();`
- `$table->softDeletes();`

### Foreign-key links

- `skill_type_id` -> `employees_skill_types.id` with `->onDelete('cascade')`
- `creator_id` -> `users.id` with `->onDelete('set null')`

### Code touching this table directly

- `plugins/webkul/employees/src/EmployeeServiceProvider.php`
- `plugins/webkul/employees/src/Models/Skill.php`

## `employees_work_locations`

- Defined/altered by: `database/migrations/tenant/2024_12_11_045350_create_employees_work_locations_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->string('name')->comment('Work Location');`
- `$table->string('location_type')->comment('Cover Image');`
- `$table->string('location_number')->nullable()->comment('Location Number');`
- `$table->boolean('is_active')->nullable()->default(false)->comment('Status');`
- `$table->unsignedBigInteger('company_id')->comment('Company');`
- `$table->unsignedBigInteger('creator_id')->nullable()->comment('Created by');`
- `$table->foreign('company_id')->references('id')->on('companies')->onDelete('restrict');`
- `$table->foreign('creator_id')->references('id')->on('users')->onDelete('set null');`
- `$table->timestamps();`
- `$table->softDeletes();`

### Foreign-key links

- `company_id` -> `companies.id` with `->onDelete('restrict')`
- `creator_id` -> `users.id` with `->onDelete('set null')`

### Code touching this table directly

- `plugins/webkul/employees/src/EmployeeServiceProvider.php`
- `plugins/webkul/employees/src/Models/WorkLocation.php`

## `job_position_skills`

- Defined/altered by: `database/migrations/tenant/2025_01_15_045708_create_job_position_skills_table.php`

### Column, key, and index definitions

- `$table->unsignedBigInteger('job_position_id');`
- `$table->unsignedBigInteger('skill_id');`
- `$table->foreign('job_position_id')->references('id')->on('employees_job_positions')->onDelete('cascade');`
- `$table->foreign('skill_id')->references('id')->on('employees_skills')->onDelete('cascade');`

### Foreign-key links

- `job_position_id` -> `employees_job_positions.id` with `->onDelete('cascade')`
- `skill_id` -> `employees_skills.id` with `->onDelete('cascade')`

### Code touching this table directly

- `plugins/webkul/employees/src/EmployeeServiceProvider.php`
- `plugins/webkul/employees/src/Models/JobPositionSkill.php`
- `plugins/webkul/recruitments/src/Filament/Clusters/Configurations/Resources/JobPositionResource/Schemas/JobPositionForm.php`
- `plugins/webkul/recruitments/src/Models/JobPosition.php`

# Model map

## `ActivityPlan`

- File: `src/Models/ActivityPlan.php`
- Explicit table: Eloquent convention / inherited
- Relationships:
  - `department()` - BelongsTo -> Department

## `Calendar`

- File: `src/Models/Calendar.php`
- Explicit table: Eloquent convention / inherited
- Relationships: none declared in this class.

## `CalendarAttendance`

- File: `src/Models/CalendarAttendance.php`
- Explicit table: Eloquent convention / inherited
- Relationships: none declared in this class.

## `CalendarLeave`

- File: `src/Models/CalendarLeave.php`
- Explicit table: Eloquent convention / inherited
- Relationships: none declared in this class.

## `Department`

- File: `src/Models/Department.php`
- Explicit table: `employees_departments`
- Relationships:
  - `creator()` - BelongsTo -> User via `creator_id`
  - `parent()` - BelongsTo -> Department via `parent_id`
  - `masterDepartment()` - BelongsTo -> Department via `master_department_id`
  - `jobPositions()` - HasMany -> EmployeeJobPosition
  - `employees()` - HasMany -> Employee
  - `company()` - BelongsTo -> Company
  - `manager()` - BelongsTo -> Employee via `manager_id`

## `DepartureReason`

- File: `src/Models/DepartureReason.php`
- Explicit table: `employees_departure_reasons`
- Relationships:
  - `creator()` - BelongsTo -> User via `creator_id`

## `Employee`

- File: `src/Models/Employee.php`
- Explicit table: `employees_employees`
- Relationships:
  - `privateState()` - BelongsTo -> State via `private_state_id`
  - `privateCountry()` - BelongsTo -> Country via `private_country_id`
  - `company()` - BelongsTo -> Company via `company_id`
  - `user()` - BelongsTo -> User via `user_id`
  - `creator()` - BelongsTo -> User via `creator_id`
  - `calendar()` - BelongsTo -> Calendar via `calendar_id`
  - `department()` - BelongsTo -> Department via `department_id`
  - `job()` - BelongsTo -> EmployeeJobPosition via `job_id`
  - `partner()` - BelongsTo -> Partner via `partner_id`
  - `workLocation()` - BelongsTo -> WorkLocation via `work_location_id`
  - `parent()` - BelongsTo -> self via `parent_id`
  - `coach()` - BelongsTo -> self via `coach_id`
  - `country()` - BelongsTo -> Country via `country_id`
  - `state()` - BelongsTo -> State via `state_id`
  - `countryOfBirth()` - BelongsTo -> Country via `country_of_birth`
  - `departureReason()` - BelongsTo -> DepartureReason via `departure_reason_id`
  - `employmentType()` - BelongsTo -> EmploymentType via `employee_type`
  - `skills()` - HasMany -> EmployeeSkill via `employee_id`
  - `leaveManager()` - BelongsTo -> User via `leave_manager_id`
  - `attendanceManager()` - BelongsTo -> User via `attendance_manager_id`

## `EmployeeCategory`

- File: `src/Models/EmployeeCategory.php`
- Explicit table: `employees_categories`
- Relationships:
  - `creator()` - BelongsTo -> User via `creator_id`

## `EmployeeEmployeeCategory`

- File: `src/Models/EmployeeEmployeeCategory.php`
- Explicit table: `employees_employee_categories`
- Relationships: none declared in this class.

## `EmployeeJobPosition`

- File: `src/Models/EmployeeJobPosition.php`
- Explicit table: `employees_job_positions`
- Relationships:
  - `creator()` - BelongsTo -> User via `creator_id`

## `EmployeeResume`

- File: `src/Models/EmployeeResume.php`
- Explicit table: `employees_employee_resumes`
- Relationships:
  - `creator()` - BelongsTo -> User via `creator_id`
  - `attachments()` - HasMany -> EmployeeResumeAttachment via `employee_resume_id`

## `EmployeeResumeAttachment`

- File: `src/Models/EmployeeResumeAttachment.php`
- Explicit table: `employees_employee_resume_attachments`
- Relationships:
  - `resume()` - BelongsTo -> EmployeeResume via `employee_resume_id`
  - `creator()` - BelongsTo -> User via `creator_id`

## `EmployeeResumeLineType`

- File: `src/Models/EmployeeResumeLineType.php`
- Explicit table: `employees_employee_resume_line_types`
- Relationships: none declared in this class.

## `EmployeeSkill`

- File: `src/Models/EmployeeSkill.php`
- Explicit table: `employees_employee_skills`
- Relationships:
  - `creator()` - BelongsTo -> User via `creator_id`

## `EmploymentType`

- File: `src/Models/EmploymentType.php`
- Explicit table: `employees_employment_types`
- Relationships:
  - `creator()` - BelongsTo -> User via `creator_id`

## `JobPositionSkill`

- File: `src/Models/JobPositionSkill.php`
- Explicit table: `job_position_skills`
- Relationships: none declared in this class.

## `Skill`

- File: `src/Models/Skill.php`
- Explicit table: `employees_skills`
- Relationships:
  - `skillType()` - BelongsTo -> SkillType via `skill_type_id`
  - `employeeSkills()` - HasMany -> EmployeeSkill via `skill_id`
  - `creator()` - BelongsTo -> User via `creator_id`

## `SkillLevel`

- File: `src/Models/SkillLevel.php`
- Explicit table: `employees_skill_levels`
- Relationships:
  - `skillType()` - BelongsTo -> SkillType via `skill_type_id`
  - `employeeSkills()` - HasMany -> EmployeeSkill via `skill_level_id`

## `SkillType`

- File: `src/Models/SkillType.php`
- Explicit table: `employees_skill_types`
- Relationships:
  - `skillLevels()` - HasMany -> SkillLevel via `skill_type_id`
  - `skills()` - HasMany -> Skill via `skill_type_id`
  - `creator()` - BelongsTo -> User via `creator_id`

## `WorkLocation`

- File: `src/Models/WorkLocation.php`
- Explicit table: `employees_work_locations`
- Relationships:
  - `company()` - BelongsTo -> Company
  - `creator()` - BelongsTo -> User via `creator_id`

