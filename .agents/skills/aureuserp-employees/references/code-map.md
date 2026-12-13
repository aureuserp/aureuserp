# employees code map

> Generated from the current repository by `aureuserp-plugin-builder/scripts/refresh_plugin_maps.php`. Regenerate after structural changes; add business invariants to `SKILL.md`, not here.

## Package wiring

- Root: `plugins/webkul/employees`
- Namespace mappings: `Webkul\Employee\ => src/`, `Webkul\Employee\Database\Factories\ => database/factories/`, `Webkul\Employee\Database\Seeders\ => database/seeders/`
- Laravel providers: `Webkul\Employee\EmployeeServiceProvider`
- Declared plugin dependencies: none
- Route files: none

## Persistence

### Tables created

- `employees_calendar_attendances`
- `employees_calendar_leaves`
- `employees_calendars`
- `employees_categories`
- `employees_departments`
- `employees_departure_reasons`
- `employees_employee_categories`
- `employees_employee_resume_attachments`
- `employees_employee_resume_line_types`
- `employees_employee_resumes`
- `employees_employee_skills`
- `employees_employees`
- `employees_employment_types`
- `employees_job_positions`
- `employees_skill_levels`
- `employees_skill_types`
- `employees_skills`
- `employees_work_locations`
- `job_position_skills`

### Existing tables altered

- `activity_plans`
- `employees_departments`
- `employees_employees`

### Models

- `src/Models/ActivityPlan.php`
- `src/Models/Calendar.php`
- `src/Models/CalendarAttendance.php`
- `src/Models/CalendarLeave.php`
- `src/Models/Department.php`
- `src/Models/DepartureReason.php`
- `src/Models/Employee.php`
- `src/Models/EmployeeCategory.php`
- `src/Models/EmployeeEmployeeCategory.php`
- `src/Models/EmployeeJobPosition.php`
- `src/Models/EmployeeResume.php`
- `src/Models/EmployeeResumeAttachment.php`
- `src/Models/EmployeeResumeLineType.php`
- `src/Models/EmployeeSkill.php`
- `src/Models/EmploymentType.php`
- `src/Models/JobPositionSkill.php`
- `src/Models/Skill.php`
- `src/Models/SkillLevel.php`
- `src/Models/SkillType.php`
- `src/Models/WorkLocation.php`

### Model relationship methods

- `ActivityPlan::department() -> BelongsTo`
- `Department::company() -> BelongsTo`
- `Department::creator() -> BelongsTo`
- `Department::employees() -> HasMany`
- `Department::jobPositions() -> HasMany`
- `Department::manager() -> BelongsTo`
- `Department::masterDepartment() -> BelongsTo`
- `Department::parent() -> BelongsTo`
- `DepartureReason::creator() -> BelongsTo`
- `Employee::attendanceManager() -> BelongsTo`
- `Employee::calendar() -> BelongsTo`
- `Employee::coach() -> BelongsTo`
- `Employee::company() -> BelongsTo`
- `Employee::country() -> BelongsTo`
- `Employee::countryOfBirth() -> BelongsTo`
- `Employee::creator() -> BelongsTo`
- `Employee::department() -> BelongsTo`
- `Employee::departureReason() -> BelongsTo`
- `Employee::employmentType() -> BelongsTo`
- `Employee::job() -> BelongsTo`
- `Employee::leaveManager() -> BelongsTo`
- `Employee::parent() -> BelongsTo`
- `Employee::partner() -> BelongsTo`
- `Employee::privateCountry() -> BelongsTo`
- `Employee::privateState() -> BelongsTo`
- `Employee::skills() -> HasMany`
- `Employee::state() -> BelongsTo`
- `Employee::user() -> BelongsTo`
- `Employee::workLocation() -> BelongsTo`
- `EmployeeCategory::creator() -> BelongsTo`
- `EmployeeJobPosition::creator() -> BelongsTo`
- `EmployeeResume::attachments() -> HasMany`
- `EmployeeResume::creator() -> BelongsTo`
- `EmployeeResumeAttachment::creator() -> BelongsTo`
- `EmployeeResumeAttachment::resume() -> BelongsTo`
- `EmployeeSkill::creator() -> BelongsTo`
- `EmploymentType::creator() -> BelongsTo`
- `Skill::creator() -> BelongsTo`
- `Skill::employeeSkills() -> HasMany`
- `Skill::skillType() -> BelongsTo`
- `SkillLevel::employeeSkills() -> HasMany`
- `SkillLevel::skillType() -> BelongsTo`
- `SkillType::creator() -> BelongsTo`
- `SkillType::skillLevels() -> HasMany`
- `SkillType::skills() -> HasMany`
- `WorkLocation::company() -> BelongsTo`
- `WorkLocation::creator() -> BelongsTo`

## Application entry points

### Actions

- None found

### Services

- None found

### Enums

- `src/Enums/CalendarDisplayType.php`
- `src/Enums/Colors.php`
- `src/Enums/DayOfWeek.php`
- `src/Enums/DayPeriod.php`
- `src/Enums/DistanceUnit.php`
- `src/Enums/Gender.php`
- `src/Enums/MaritalStatus.php`
- `src/Enums/ResumeDisplayType.php`
- `src/Enums/WeekType.php`
- `src/Enums/WorkLocation.php`

### Jobs

- None found

### Events and listeners

- None found

### Controllers

- None found

### Form requests

- None found

### API resources

- `src/Http/Resources/V1/DepartmentResource.php`
- `src/Http/Resources/V1/DepartureReasonResource.php`
- `src/Http/Resources/V1/EmployeeResource.php`
- `src/Http/Resources/V1/WorkLocationResource.php`

### Policies

- `src/Policies/ActivityPlanPolicy.php`
- `src/Policies/DepartmentPolicy.php`
- `src/Policies/DepartureReasonPolicy.php`
- `src/Policies/EmployeeCategoryPolicy.php`
- `src/Policies/EmployeeJobPositionPolicy.php`
- `src/Policies/EmployeePolicy.php`
- `src/Policies/EmployeeSkillPolicy.php`
- `src/Policies/EmploymentTypePolicy.php`
- `src/Policies/SkillTypePolicy.php`
- `src/Policies/WorkLocationPolicy.php`

## Filament surface

- `src/Filament/Clusters/Configurations.php`
- `src/Filament/Clusters/Configurations/Resources/ActivityPlanResource.php`
- `src/Filament/Clusters/Configurations/Resources/ActivityPlanResource/Pages/EditActivityPlan.php`
- `src/Filament/Clusters/Configurations/Resources/ActivityPlanResource/Pages/ListActivityPlans.php`
- `src/Filament/Clusters/Configurations/Resources/ActivityPlanResource/Pages/ViewActivityPlan.php`
- `src/Filament/Clusters/Configurations/Resources/ActivityPlanResource/RelationManagers/ActivityTemplateRelationManager.php`
- `src/Filament/Clusters/Configurations/Resources/ActivityPlanResource/Schemas/ActivityPlanForm.php`
- `src/Filament/Clusters/Configurations/Resources/ActivityPlanResource/Schemas/ActivityPlanInfolist.php`
- `src/Filament/Clusters/Configurations/Resources/ActivityPlanResource/Tables/ActivityPlansTable.php`
- `src/Filament/Clusters/Configurations/Resources/DepartureReasonResource.php`
- `src/Filament/Clusters/Configurations/Resources/DepartureReasonResource/Pages/ListDepartureReasons.php`
- `src/Filament/Clusters/Configurations/Resources/DepartureReasonResource/Schemas/DepartureReasonForm.php`
- `src/Filament/Clusters/Configurations/Resources/DepartureReasonResource/Schemas/DepartureReasonInfolist.php`
- `src/Filament/Clusters/Configurations/Resources/DepartureReasonResource/Tables/DepartureReasonsTable.php`
- `src/Filament/Clusters/Configurations/Resources/EmployeeCategoryResource.php`
- `src/Filament/Clusters/Configurations/Resources/EmployeeCategoryResource/Pages/ListEmployeeCategories.php`
- `src/Filament/Clusters/Configurations/Resources/EmployeeCategoryResource/Schemas/EmployeeCategoryForm.php`
- `src/Filament/Clusters/Configurations/Resources/EmployeeCategoryResource/Schemas/EmployeeCategoryInfolist.php`
- `src/Filament/Clusters/Configurations/Resources/EmployeeCategoryResource/Tables/EmployeeCategoriesTable.php`
- `src/Filament/Clusters/Configurations/Resources/EmploymentTypeResource.php`
- `src/Filament/Clusters/Configurations/Resources/EmploymentTypeResource/Pages/ListEmploymentTypes.php`
- `src/Filament/Clusters/Configurations/Resources/EmploymentTypeResource/Schemas/EmploymentTypeForm.php`
- `src/Filament/Clusters/Configurations/Resources/EmploymentTypeResource/Schemas/EmploymentTypeInfolist.php`
- `src/Filament/Clusters/Configurations/Resources/EmploymentTypeResource/Tables/EmploymentTypesTable.php`
- `src/Filament/Clusters/Configurations/Resources/JobPositionResource.php`
- `src/Filament/Clusters/Configurations/Resources/JobPositionResource/Pages/CreateJobPosition.php`
- `src/Filament/Clusters/Configurations/Resources/JobPositionResource/Pages/EditJobPosition.php`
- `src/Filament/Clusters/Configurations/Resources/JobPositionResource/Pages/ListJobPositions.php`
- `src/Filament/Clusters/Configurations/Resources/JobPositionResource/Pages/ViewJobPosition.php`
- `src/Filament/Clusters/Configurations/Resources/JobPositionResource/Schemas/JobPositionForm.php`
- `src/Filament/Clusters/Configurations/Resources/JobPositionResource/Schemas/JobPositionInfolist.php`
- `src/Filament/Clusters/Configurations/Resources/JobPositionResource/Tables/JobPositionsTable.php`
- `src/Filament/Clusters/Configurations/Resources/SkillTypeResource.php`
- `src/Filament/Clusters/Configurations/Resources/SkillTypeResource/Pages/EditSkillType.php`
- `src/Filament/Clusters/Configurations/Resources/SkillTypeResource/Pages/ListSkillTypes.php`
- `src/Filament/Clusters/Configurations/Resources/SkillTypeResource/Pages/ViewSkillType.php`
- `src/Filament/Clusters/Configurations/Resources/SkillTypeResource/RelationManagers/SkillLevelRelationManager.php`
- `src/Filament/Clusters/Configurations/Resources/SkillTypeResource/RelationManagers/SkillsRelationManager.php`
- `src/Filament/Clusters/Configurations/Resources/SkillTypeResource/Schemas/SkillTypeForm.php`
- `src/Filament/Clusters/Configurations/Resources/SkillTypeResource/Schemas/SkillTypeInfolist.php`
- `src/Filament/Clusters/Configurations/Resources/SkillTypeResource/Tables/SkillTypesTable.php`
- `src/Filament/Clusters/Configurations/Resources/WorkLocationResource.php`
- `src/Filament/Clusters/Configurations/Resources/WorkLocationResource/Pages/ListWorkLocations.php`
- `src/Filament/Clusters/Configurations/Resources/WorkLocationResource/Schemas/WorkLocationForm.php`
- `src/Filament/Clusters/Configurations/Resources/WorkLocationResource/Schemas/WorkLocationInfolist.php`
- `src/Filament/Clusters/Configurations/Resources/WorkLocationResource/Tables/WorkLocationsTable.php`
- `src/Filament/Clusters/Reportings.php`
- `src/Filament/Clusters/Reportings/Resources/EmployeeSkillResource.php`
- `src/Filament/Clusters/Reportings/Resources/EmployeeSkillResource/Pages/ListEmployeeSkills.php`
- `src/Filament/Clusters/Reportings/Resources/EmployeeSkillResource/Schemas/EmployeeSkillInfolist.php`
- `src/Filament/Clusters/Reportings/Resources/EmployeeSkillResource/Tables/EmployeeSkillsTable.php`
- `src/Filament/Resources/DepartmentResource.php`
- `src/Filament/Resources/DepartmentResource/Pages/CreateDepartment.php`
- `src/Filament/Resources/DepartmentResource/Pages/EditDepartment.php`
- `src/Filament/Resources/DepartmentResource/Pages/ListDepartments.php`
- `src/Filament/Resources/DepartmentResource/Pages/ManageEmployee.php`
- `src/Filament/Resources/DepartmentResource/Pages/ViewDepartment.php`
- `src/Filament/Resources/DepartmentResource/Schemas/DepartmentForm.php`
- `src/Filament/Resources/DepartmentResource/Schemas/DepartmentInfolist.php`
- `src/Filament/Resources/DepartmentResource/Tables/DepartmentsTable.php`
- `src/Filament/Resources/EmployeeResource.php`
- `src/Filament/Resources/EmployeeResource/Pages/CreateEmployee.php`
- `src/Filament/Resources/EmployeeResource/Pages/EditEmployee.php`
- `src/Filament/Resources/EmployeeResource/Pages/ListEmployees.php`
- `src/Filament/Resources/EmployeeResource/Pages/ManageResume.php`
- `src/Filament/Resources/EmployeeResource/Pages/ManageSkill.php`
- `src/Filament/Resources/EmployeeResource/Pages/ViewEmployee.php`
- `src/Filament/Resources/EmployeeResource/RelationManagers/ResumeRelationManager.php`
- `src/Filament/Resources/EmployeeResource/RelationManagers/SkillsRelationManager.php`
- `src/Filament/Resources/EmployeeResource/Schemas/EmployeeForm.php`
- `src/Filament/Resources/EmployeeResource/Schemas/EmployeeInfolist.php`
- `src/Filament/Resources/EmployeeResource/Tables/EmployeesTable.php`

## Cross-plugin namespaces imported

- `Chatter`
- `Field`
- `Partner`
- `PluginManager`
- `Security`
- `Support`
- `TableViews`

## Existing tests

- `tests/Feature/Filament/ManageResumeTest.php`
- `tests/Feature/Filament/ResumeAttachmentUploadTest.php`
- `tests/Feature/Models/EmployeeFactoryTest.php`
- `tests/Feature/Models/EmployeeResumeAttachmentTest.php`
- `tests/Feature/Models/EmployeeResumeTest.php`
- `tests/Helpers/EmployeeHelper.php`
