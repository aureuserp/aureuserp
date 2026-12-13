# employees Filament resources and pages

> Generated from the current Filament PHP classes. Field/action lists show the editable and visible surface; inspect callbacks, policies, and services for conditional effects.

## `ActivityPlanResource`

- File: `src/Filament/Clusters/Configurations/Resources/ActivityPlanResource.php`
- Model: `ActivityPlan::class`
- Registered pages/routes:
  - `index` -> `ListActivityPlans` at `/`
  - `view` -> `ViewActivityPlan` at `/{record}`
  - `edit` -> `EditActivityPlan` at `/{record}/edit`
- Form/table/infolist fields discovered: `Select: activity_type_id`, `TextInput: summary`, `RichEditor: note`, `Select: responsible_type`, `Select: responsible_id`, `TextInput: delay_count`, `Select: delay_unit`, `Select: delay_from`, `TextColumn: activityType.name`, `TextColumn: summary`, `TextColumn: responsible_type`, `TextColumn: responsible.name`, `TextColumn: delay_count`, `TextColumn: delay_unit`, `TextColumn: delay_from`, `TextColumn: creator.name`, `TextColumn: created_at`, `TextColumn: updated_at`, `TextEntry: activityType.name`, `TextEntry: summary`, `TextEntry: delay_count`, `TextEntry: delay_unit`, `TextEntry: delay_from`, `TextEntry: note`, `TextEntry: responsible_type`, `TextEntry: responsible.name`, `TextInput: name`, `Select: department_id`, `Select: company_id`, `Toggle: is_active`, `TextEntry: name`, `TextEntry: department.name`, `TextEntry: department.manager.name`, `TextEntry: company.name`, `IconEntry: is_active`, `TextColumn: name`, `TextColumn: department.name`, `TextColumn: department.manager.name`, `TextColumn: company.name`, `IconColumn: is_active`
- Actions discovered: `ViewAction`, `DeleteAction`, `CreateAction`, `EditAction`, `DeleteBulkAction`, `RestoreAction`, `ForceDeleteAction`, `RestoreBulkAction`, `ForceDeleteBulkAction`
- Action effects:
  - `ViewAction` - opens a read-only record view.
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
  - `CreateAction` - creates a model record through the resource form.
  - `EditAction` - updates the selected model record.
  - `DeleteBulkAction` - inspect the configured callback and target records before changing it.
  - `RestoreAction` - restores a soft-deleted record.
  - `ForceDeleteAction` - permanently deletes a soft-deleted record.
  - `RestoreBulkAction` - inspect the configured callback and target records before changing it.
  - `ForceDeleteBulkAction` - inspect the configured callback and target records before changing it.
- Supporting classes:
  - `src/Filament/Clusters/Configurations/Resources/ActivityPlanResource/Pages/EditActivityPlan.php` - Updates an existing model record and may expose delete/restore actions.
  - `src/Filament/Clusters/Configurations/Resources/ActivityPlanResource/Pages/ListActivityPlans.php` - Lists records with filters, bulk actions, saved views, and navigation to CRUD pages.
  - `src/Filament/Clusters/Configurations/Resources/ActivityPlanResource/Pages/ViewActivityPlan.php` - Displays a read-only record/infolist and record actions.
  - `src/Filament/Clusters/Configurations/Resources/ActivityPlanResource/RelationManagers/ActivityTemplateRelationManager.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Configurations/Resources/ActivityPlanResource/Schemas/ActivityPlanForm.php`
  - `src/Filament/Clusters/Configurations/Resources/ActivityPlanResource/Schemas/ActivityPlanInfolist.php`
  - `src/Filament/Clusters/Configurations/Resources/ActivityPlanResource/Tables/ActivityPlansTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `DepartureReasonResource`

- File: `src/Filament/Clusters/Configurations/Resources/DepartureReasonResource.php`
- Model: `DepartureReason::class`
- Registered pages/routes:
  - `index` -> `ListDepartureReasons` at `/`
- Form/table/infolist fields discovered: `TextInput: name`, `TextEntry: name`, `TextColumn: id`, `TextColumn: name`, `TextColumn: creator.name`, `TextColumn: created_at`, `TextColumn: updated_at`
- Actions discovered: `CreateAction`, `ViewAction`, `EditAction`, `DeleteAction`, `DeleteBulkAction`
- Action effects:
  - `CreateAction` - creates a model record through the resource form.
  - `ViewAction` - opens a read-only record view.
  - `EditAction` - updates the selected model record.
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
  - `DeleteBulkAction` - inspect the configured callback and target records before changing it.
- Supporting classes:
  - `src/Filament/Clusters/Configurations/Resources/DepartureReasonResource/Pages/ListDepartureReasons.php` - Lists records with filters, bulk actions, saved views, and navigation to CRUD pages.
  - `src/Filament/Clusters/Configurations/Resources/DepartureReasonResource/Schemas/DepartureReasonForm.php`
  - `src/Filament/Clusters/Configurations/Resources/DepartureReasonResource/Schemas/DepartureReasonInfolist.php`
  - `src/Filament/Clusters/Configurations/Resources/DepartureReasonResource/Tables/DepartureReasonsTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `EmployeeCategoryResource`

- File: `src/Filament/Clusters/Configurations/Resources/EmployeeCategoryResource.php`
- Model: `EmployeeCategory::class`
- Registered pages/routes:
  - `index` -> `ListEmployeeCategories` at `/`
- Form/table/infolist fields discovered: `TextInput: name`, `ColorPicker: color`, `TextEntry: name`, `TextColumn: id`, `TextColumn: name`, `ColorColumn: color`, `TextColumn: creator.name`, `TextColumn: created_at`, `TextColumn: updated_at`
- Actions discovered: `CreateAction`, `ViewAction`, `EditAction`, `DeleteAction`, `DeleteBulkAction`
- Action effects:
  - `CreateAction` - creates a model record through the resource form.
  - `ViewAction` - opens a read-only record view.
  - `EditAction` - updates the selected model record.
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
  - `DeleteBulkAction` - inspect the configured callback and target records before changing it.
- Supporting classes:
  - `src/Filament/Clusters/Configurations/Resources/EmployeeCategoryResource/Pages/ListEmployeeCategories.php` - Lists records with filters, bulk actions, saved views, and navigation to CRUD pages.
  - `src/Filament/Clusters/Configurations/Resources/EmployeeCategoryResource/Schemas/EmployeeCategoryForm.php`
  - `src/Filament/Clusters/Configurations/Resources/EmployeeCategoryResource/Schemas/EmployeeCategoryInfolist.php`
  - `src/Filament/Clusters/Configurations/Resources/EmployeeCategoryResource/Tables/EmployeeCategoriesTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `EmploymentTypeResource`

- File: `src/Filament/Clusters/Configurations/Resources/EmploymentTypeResource.php`
- Model: `EmploymentType::class`
- Registered pages/routes:
  - `index` -> `ListEmploymentTypes` at `/`
- Form/table/infolist fields discovered: `TextInput: name`, `TextInput: code`, `Select: country_id`, `TextEntry: name`, `TextEntry: code`, `TextEntry: country.name`, `TextColumn: id`, `TextColumn: name`, `TextColumn: code`, `TextColumn: country.name`, `TextColumn: creator.name`, `TextColumn: created_at`, `TextColumn: updated_at`
- Actions discovered: `CreateAction`, `ViewAction`, `EditAction`, `DeleteAction`, `DeleteBulkAction`
- Action effects:
  - `CreateAction` - creates a model record through the resource form.
  - `ViewAction` - opens a read-only record view.
  - `EditAction` - updates the selected model record.
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
  - `DeleteBulkAction` - inspect the configured callback and target records before changing it.
- Supporting classes:
  - `src/Filament/Clusters/Configurations/Resources/EmploymentTypeResource/Pages/ListEmploymentTypes.php` - Lists records with filters, bulk actions, saved views, and navigation to CRUD pages.
  - `src/Filament/Clusters/Configurations/Resources/EmploymentTypeResource/Schemas/EmploymentTypeForm.php`
  - `src/Filament/Clusters/Configurations/Resources/EmploymentTypeResource/Schemas/EmploymentTypeInfolist.php`
  - `src/Filament/Clusters/Configurations/Resources/EmploymentTypeResource/Tables/EmploymentTypesTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `JobPositionResource`

- File: `src/Filament/Clusters/Configurations/Resources/JobPositionResource.php`
- Model: `EmployeeJobPosition::class`
- Registered pages/routes:
  - `index` -> `ListJobPositions` at `/`
  - `create` -> `CreateJobPosition` at `/create`
  - `view` -> `ViewJobPosition` at `/{record}`
  - `edit` -> `EditJobPosition` at `/{record}/edit`
- Form/table/infolist fields discovered: `TextInput: name`, `Select: department_id`, `Select: company_id`, `RichEditor: description`, `RichEditor: requirements`, `TextInput: no_of_recruitment`, `TextInput: no_of_employee`, `TextInput: expected_employees`, `Select: employment_type_id`, `Toggle: is_active`, `TextEntry: name`, `TextEntry: department.name`, `TextEntry: company.name`, `TextEntry: description`, `TextEntry: requirements`, `TextEntry: expected_employees`, `TextEntry: no_of_employee`, `TextEntry: no_of_recruitment`, `TextEntry: employmentType.name`, `IconEntry: is_active`, `TextColumn: id`, `TextColumn: name`, `TextColumn: department.name`, `TextColumn: company.name`, `TextColumn: expected_employees`, `TextColumn: no_of_employee`, `IconColumn: is_active`, `TextColumn: creator.name`, `TextColumn: created_at`, `TextColumn: updated_at`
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
  - `src/Filament/Clusters/Configurations/Resources/JobPositionResource/Pages/CreateJobPosition.php` - Creates a new model record through the resource form.
  - `src/Filament/Clusters/Configurations/Resources/JobPositionResource/Pages/EditJobPosition.php` - Updates an existing model record and may expose delete/restore actions.
  - `src/Filament/Clusters/Configurations/Resources/JobPositionResource/Pages/ListJobPositions.php` - Lists records with filters, bulk actions, saved views, and navigation to CRUD pages.
  - `src/Filament/Clusters/Configurations/Resources/JobPositionResource/Pages/ViewJobPosition.php` - Displays a read-only record/infolist and record actions.
  - `src/Filament/Clusters/Configurations/Resources/JobPositionResource/Schemas/JobPositionForm.php`
  - `src/Filament/Clusters/Configurations/Resources/JobPositionResource/Schemas/JobPositionInfolist.php`
  - `src/Filament/Clusters/Configurations/Resources/JobPositionResource/Tables/JobPositionsTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `SkillTypeResource`

- File: `src/Filament/Clusters/Configurations/Resources/SkillTypeResource.php`
- Model: `SkillType::class`
- Registered pages/routes:
  - `index` -> `ListSkillTypes` at `/`
  - `view` -> `ViewSkillType` at `/{record}`
  - `edit` -> `EditSkillType` at `/{record}/edit`
- Form/table/infolist fields discovered: `TextInput: name`, `TextInput: level`, `Toggle: default_level`, `TextColumn: name`, `IconColumn: default_level`, `TextColumn: created_at`, `TextColumn: updated_at`, `TextEntry: name`, `IconEntry: default_level`, `Select: color`, `Toggle: is_active`, `TextEntry: color`, `IconEntry: is_active`, `TextColumn: id`, `TextColumn: color`, `TextColumn: skills.name`, `TextColumn: skillLevels.name`, `IconColumn: is_active`, `TextColumn: creator.name`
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
  - `src/Filament/Clusters/Configurations/Resources/SkillTypeResource/Pages/EditSkillType.php` - Updates an existing model record and may expose delete/restore actions.
  - `src/Filament/Clusters/Configurations/Resources/SkillTypeResource/Pages/ListSkillTypes.php` - Lists records with filters, bulk actions, saved views, and navigation to CRUD pages.
  - `src/Filament/Clusters/Configurations/Resources/SkillTypeResource/Pages/ViewSkillType.php` - Displays a read-only record/infolist and record actions.
  - `src/Filament/Clusters/Configurations/Resources/SkillTypeResource/RelationManagers/SkillLevelRelationManager.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Configurations/Resources/SkillTypeResource/RelationManagers/SkillsRelationManager.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Configurations/Resources/SkillTypeResource/Schemas/SkillTypeForm.php`
  - `src/Filament/Clusters/Configurations/Resources/SkillTypeResource/Schemas/SkillTypeInfolist.php`
  - `src/Filament/Clusters/Configurations/Resources/SkillTypeResource/Tables/SkillTypesTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `WorkLocationResource`

- File: `src/Filament/Clusters/Configurations/Resources/WorkLocationResource.php`
- Model: `WorkLocation::class`
- Registered pages/routes:
  - `index` -> `ListWorkLocations` at `/`
- Form/table/infolist fields discovered: `TextInput: name`, `TextInput: location_number`, `Select: company_id`, `Toggle: is_active`, `TextEntry: name`, `TextEntry: location_type`, `TextEntry: location_number`, `TextEntry: company.name`, `IconEntry: is_active`, `TextColumn: id`, `TextColumn: name`, `TextColumn: location_type`, `IconColumn: is_active`, `TextColumn: company.name`, `TextColumn: location_number`, `TextColumn: creator.name`, `TextColumn: created_at`, `TextColumn: updated_at`, `TextColumn: deleted_at`
- Actions discovered: `CreateAction`, `ViewAction`, `EditAction`, `DeleteAction`, `RestoreAction`, `ForceDeleteAction`, `DeleteBulkAction`, `ForceDeleteBulkAction`
- Action effects:
  - `CreateAction` - creates a model record through the resource form.
  - `ViewAction` - opens a read-only record view.
  - `EditAction` - updates the selected model record.
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
  - `RestoreAction` - restores a soft-deleted record.
  - `ForceDeleteAction` - permanently deletes a soft-deleted record.
  - `DeleteBulkAction` - inspect the configured callback and target records before changing it.
  - `ForceDeleteBulkAction` - inspect the configured callback and target records before changing it.
- Supporting classes:
  - `src/Filament/Clusters/Configurations/Resources/WorkLocationResource/Pages/ListWorkLocations.php` - Lists records with filters, bulk actions, saved views, and navigation to CRUD pages.
  - `src/Filament/Clusters/Configurations/Resources/WorkLocationResource/Schemas/WorkLocationForm.php`
  - `src/Filament/Clusters/Configurations/Resources/WorkLocationResource/Schemas/WorkLocationInfolist.php`
  - `src/Filament/Clusters/Configurations/Resources/WorkLocationResource/Tables/WorkLocationsTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `EmployeeSkillResource`

- File: `src/Filament/Clusters/Reportings/Resources/EmployeeSkillResource.php`
- Model: `EmployeeSkill::class`
- Registered pages/routes:
  - `index` -> `ListEmployeeSkills` at `/`
- Form/table/infolist fields discovered: `TextEntry: employee.name`, `TextEntry: skill.name`, `TextEntry: skillLevel.name`, `TextEntry: skillType.name`, `TextEntry: creator.name`, `TextEntry: employee.user.name`, `TextColumn: id`, `TextColumn: employee.name`, `TextColumn: skill.name`, `TextColumn: skillLevel.name`, `TextColumn: skillType.name`, `TextColumn: creator.name`, `TextColumn: employee.user.name`, `TextColumn: created_at`
- Actions discovered: `ViewAction`
- Action effects:
  - `ViewAction` - opens a read-only record view.
- Supporting classes:
  - `src/Filament/Clusters/Reportings/Resources/EmployeeSkillResource/Pages/ListEmployeeSkills.php` - Lists records with filters, bulk actions, saved views, and navigation to CRUD pages.
  - `src/Filament/Clusters/Reportings/Resources/EmployeeSkillResource/Schemas/EmployeeSkillInfolist.php`
  - `src/Filament/Clusters/Reportings/Resources/EmployeeSkillResource/Tables/EmployeeSkillsTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `DepartmentResource`

- File: `src/Filament/Resources/DepartmentResource.php`
- Model: `Department::class`
- Registered pages/routes:
  - `index` -> `ListDepartments` at `/`
  - `create` -> `CreateDepartment` at `/create`
  - `view` -> `ViewDepartment` at `/{record}`
  - `edit` -> `EditDepartment` at `/{record}/edit`
  - `employees` -> `ManageEmployee` at `/{record}/employees`
- Form/table/infolist fields discovered: `TextInput: name`, `Select: parent_id`, `Select: manager_id`, `Select: company_id`, `ColorPicker: color`, `TextEntry: name`, `TextEntry: manager.name`, `TextEntry: company.name`, `TextEntry: hierarchy`, `ImageColumn: manager.partner.avatar`, `TextColumn: name`, `TextColumn: manager.name`, `TextColumn: company.name`
- Actions discovered: `ChatterAction`, `ViewAction`, `DeleteAction`, `CreateAction`, `EditAction`, `RestoreAction`, `ForceDeleteAction`, `RestoreBulkAction`, `DeleteBulkAction`, `ForceDeleteBulkAction`
- Action effects:
  - `ChatterAction` - inspect the configured callback and target records before changing it.
  - `ViewAction` - opens a read-only record view.
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
  - `CreateAction` - creates a model record through the resource form.
  - `EditAction` - updates the selected model record.
  - `RestoreAction` - restores a soft-deleted record.
  - `ForceDeleteAction` - permanently deletes a soft-deleted record.
  - `RestoreBulkAction` - inspect the configured callback and target records before changing it.
  - `DeleteBulkAction` - inspect the configured callback and target records before changing it.
  - `ForceDeleteBulkAction` - inspect the configured callback and target records before changing it.
- Supporting classes:
  - `src/Filament/Resources/DepartmentResource/Pages/CreateDepartment.php` - Creates a new model record through the resource form.
  - `src/Filament/Resources/DepartmentResource/Pages/EditDepartment.php` - Updates an existing model record and may expose delete/restore actions.
  - `src/Filament/Resources/DepartmentResource/Pages/ListDepartments.php` - Lists records with filters, bulk actions, saved views, and navigation to CRUD pages.
  - `src/Filament/Resources/DepartmentResource/Pages/ManageEmployee.php` - Manages records through a parent relation and therefore affects both sides of that relation.
  - `src/Filament/Resources/DepartmentResource/Pages/ViewDepartment.php` - Displays a read-only record/infolist and record actions.
  - `src/Filament/Resources/DepartmentResource/Schemas/DepartmentForm.php`
  - `src/Filament/Resources/DepartmentResource/Schemas/DepartmentInfolist.php`
  - `src/Filament/Resources/DepartmentResource/Tables/DepartmentsTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `EmployeeResource`

- File: `src/Filament/Resources/EmployeeResource.php`
- Model: `Employee::class`
- Registered pages/routes:
  - `index` -> `ListEmployees` at `/`
  - `create` -> `CreateEmployee` at `/create`
  - `edit` -> `EditEmployee` at `/{record}/edit`
  - `view` -> `ViewEmployee` at `/{record}`
  - `skills` -> `ManageSkill` at `/{record}/skills`
  - `resumes` -> `ManageResume` at `/{record}/resumes`
- Form/table/infolist fields discovered: `TextInput: name`, `TextInput: job_title`, `FileUpload: avatar`, `TextInput: work_email`, `Select: department_id`, `TextInput: mobile_phone`, `Select: job_id`, `TextInput: work_phone`, `Select: parent_id`, `Select: employees_employee_categories`, `Select: coach_id`, `Select: address_id`, `Select: work_location_id`, `Select: leave_manager_id`, `Select: attendance_manager_id`, `Select: calendar_id`, `Select: time_zone`, `Select: company_id`, `ColorPicker: color`, `TextInput: private_street1`, `TextInput: private_street2`, `TextInput: private_city`, `TextInput: private_zip`, `Select: private_country_id`, `Select: private_state_id`, `TextInput: code`, `Select: country_id`, `TextInput: private_phone`, `Select: bank_account_id`, `TextInput: account_number`, `Hidden: account_holder_name`, `Hidden: partner_id`, `Select: bank_id`, `Toggle: is_active`, `Toggle: can_send_money`, `TextInput: private_email`, `TextInput: private_car_plate`, `TextInput: distance_home_work`, `TextInput: km_home_work`, `Select: distance_home_work_unit`, `TextInput: emergency_contact`, `TextInput: emergency_phone`, `Select: marital`, `TextInput: spouse_complete_name`, `DatePicker: spouse_birthdate`, `TextInput: children`, `Select: certificate`, `TextInput: study_field`, `TextInput: study_school`, `Toggle: state_required`, `Toggle: zip_required`, `Select: state_id`, `TextInput: identification_id`, `TextInput: ssnid`, `TextInput: sinid`, `TextInput: passport_id`, `Select: gender`, `DatePicker: birthday`, `Select: country_of_birth`, `TextInput: visa_no`, `TextInput: permit_no`, `DatePicker: visa_expire`, `DatePicker: work_permit_expiration_date`, `FileUpload: work_permit`, `Toggle: is_flexible`, `Toggle: is_fully_flexible`, `Toggle: work_permit_scheduled_activity`, `Select: user_id`, `Select: departure_reason_id`, `DatePicker: departure_date`, `Textarea: departure_description`, `TextInput: lang`, `Textarea: additional_note`, `Textarea: notes`, `TextInput: barcode`, `TextInput: pin`, `TextInput: email`, `TextInput: phone`, `TextInput: street1`, `TextInput: street2`, `TextInput: city`, `TextInput: zip`, `TextEntry: name`, `TextEntry: job_title`, `ImageEntry: partner.avatar`, `TextEntry: work_email`, `TextEntry: department.complete_name`, `TextEntry: mobile_phone`, `TextEntry: job.name`, `TextEntry: work_phone`, `TextEntry: parent.name`, `TextEntry: categories.name`, `TextEntry: coach.name`, `TextEntry: companyAddress.name`, `TextEntry: workLocation.name`, `TextEntry: leaveManager.name`, `TextEntry: attendanceManager.name`, `TextEntry: calendar.name`, `TextEntry: time_zone`, `TextEntry: company.name`, `TextEntry: private_street1`, `TextEntry: private_street2`, `TextEntry: private_city`, `TextEntry: private_zip`, `TextEntry: privateCountry.name`, `TextEntry: privateState.name`, `TextEntry: private_phone`, `TextEntry: private_email`, `TextEntry: private_car_plate`, `TextEntry: distance_home_work`, `TextEntry: emergency_contact`, `TextEntry: emergency_phone`, `TextEntry: visa_no`, `TextEntry: permit_no`, `TextEntry: visa_expire`, `TextEntry: work_permit_expiration_date`, `ImageEntry: work_permit`, `TextEntry: country.name`, `TextEntry: state.name`, `TextEntry: identification_id`, `TextEntry: ssnid`, `TextEntry: sinid`, `TextEntry: passport_id`, `TextEntry: gender`, `TextEntry: birthday`, `TextEntry: countryOfBirth.name`, `TextEntry: country.phone_code`, `IconEntry: is_active`, `IconEntry: is_flexible`, `IconEntry: is_fully_flexible`, `IconEntry: work_permit_scheduled_activity`, `TextEntry: user.name`, `TextEntry: departureReason.name`, `TextEntry: departure_date`, `TextEntry: departure_description`, `TextEntry: lang`, `TextEntry: additional_note`, `TextEntry: notes`, `TextEntry: barcode`, `TextEntry: pin`, `TextEntry: duration`, `TextEntry: description`, `TextEntry: attachments`, `TextEntry: skill.name`, `TextEntry: skillLevel.name`, `ImageColumn: partner.avatar`, `TextColumn: name`, `TextColumn: job_title`, `TextColumn: work_email`, `TextColumn: work_phone`, `TextColumn: categories.name`
- Actions discovered: `ChatterAction`, `DeleteAction`, `CreateAction`, `Action: open_mailbox`, `Action: open_mobile_phone`, `Action: open_work_phone`, `Action: open_private_phone`, `Action: open_private_email`, `Action: open_emergency_phone`, `Action: generate_bar_code`, `ActivityTableAction`, `ViewAction`, `EditAction`, `RestoreAction`, `DeleteBulkAction`, `ForceDeleteBulkAction`
- Action effects:
  - `ChatterAction` - inspect the configured callback and target records before changing it.
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
  - `CreateAction` - creates a model record through the resource form.
  - `Action: open_mailbox` - runs a custom callback/service; inspect authorization, transaction boundaries, and downstream effects.
  - `Action: open_mobile_phone` - runs a custom callback/service; inspect authorization, transaction boundaries, and downstream effects.
  - `Action: open_work_phone` - runs a custom callback/service; inspect authorization, transaction boundaries, and downstream effects.
  - `Action: open_private_phone` - runs a custom callback/service; inspect authorization, transaction boundaries, and downstream effects.
  - `Action: open_private_email` - runs a custom callback/service; inspect authorization, transaction boundaries, and downstream effects.
  - `Action: open_emergency_phone` - runs a custom callback/service; inspect authorization, transaction boundaries, and downstream effects.
  - `Action: generate_bar_code` - runs a custom callback/service; inspect authorization, transaction boundaries, and downstream effects.
  - `ActivityTableAction` - inspect the configured callback and target records before changing it.
  - `ViewAction` - opens a read-only record view.
  - `EditAction` - updates the selected model record.
  - `RestoreAction` - restores a soft-deleted record.
  - `DeleteBulkAction` - inspect the configured callback and target records before changing it.
  - `ForceDeleteBulkAction` - inspect the configured callback and target records before changing it.
- Supporting classes:
  - `src/Filament/Resources/EmployeeResource/Pages/CreateEmployee.php` - Creates a new model record through the resource form.
  - `src/Filament/Resources/EmployeeResource/Pages/EditEmployee.php` - Updates an existing model record and may expose delete/restore actions.
  - `src/Filament/Resources/EmployeeResource/Pages/ListEmployees.php` - Lists records with filters, bulk actions, saved views, and navigation to CRUD pages.
  - `src/Filament/Resources/EmployeeResource/Pages/ManageResume.php` - Manages records through a parent relation and therefore affects both sides of that relation.
  - `src/Filament/Resources/EmployeeResource/Pages/ManageSkill.php` - Manages records through a parent relation and therefore affects both sides of that relation.
  - `src/Filament/Resources/EmployeeResource/Pages/ViewEmployee.php` - Displays a read-only record/infolist and record actions.
  - `src/Filament/Resources/EmployeeResource/RelationManagers/ResumeRelationManager.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Resources/EmployeeResource/RelationManagers/SkillsRelationManager.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Resources/EmployeeResource/Schemas/EmployeeForm.php`
  - `src/Filament/Resources/EmployeeResource/Schemas/EmployeeInfolist.php`
  - `src/Filament/Resources/EmployeeResource/Tables/EmployeesTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

