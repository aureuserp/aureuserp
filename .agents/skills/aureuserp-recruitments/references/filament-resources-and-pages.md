# recruitments Filament resources and pages

> Generated from the current Filament PHP classes. Field/action lists show the editable and visible surface; inspect callbacks, policies, and services for conditional effects.

## `ApplicantResource`

- File: `src/Filament/Clusters/Applications/Resources/ApplicantResource.php`
- Model: `Applicant::class`
- Registered pages/routes:
  - `index` -> `ListApplicants` at `/`
  - `view` -> `ViewApplicant` at `/{record}`
  - `edit` -> `EditApplicant` at `/{record}/edit`
  - `skills` -> `ManageSkill` at `/{record}/skills`
- Form/table/infolist fields discovered: `Toggle: notify`, `TextInput: email`, `Select: candidate_id`, `TextEntry: application_status`, `TextInput: candidate.email_from`, `TextInput: candidate.phone`, `TextInput: candidate.linkedin_profile`, `Select: job_id`, `DatePicker: date_closed`, `Select: recruiter`, `Select: recruitments_applicant_interviewers`, `Select: recruitments_applicant_applicant_categories`, `RichEditor: applicant_notes`, `Select: degree_id`, `DatePicker: availability_date`, `Select: department_id`, `TextInput: salary_expected`, `TextInput: salary_expected_extra`, `TextInput: salary_proposed`, `TextInput: salary_proposed_extra`, `Select: source_id`, `Select: medium_id`, `TextEntry: priority`, `TextEntry: candidate.name`, `TextEntry: candidate.email_from`, `TextEntry: candidate.phone`, `TextEntry: candidate.linkedin_profile`, `TextEntry: job.name`, `TextEntry: recruiter.name`, `TextEntry: categories.name`, `TextEntry: interviewer.name`, `TextEntry: applicant_notes`, `TextEntry: degree.name`, `TextEntry: availability_date`, `TextEntry: salary_expected`, `TextEntry: salary_expected_extra`, `TextEntry: salary_proposed`, `TextEntry: salary_proposed_extra`, `TextEntry: source.name`, `TextEntry: medium.name`, `TextColumn: candidate.partner.name`, `TextColumn: create_date`, `TextColumn: job.name`, `TextColumn: stage.name`, `TextColumn: candidate.name`, `TextColumn: application_status`, `TextColumn: refuseReason.name`, `TextColumn: priority`, `TextColumn: categories.name`, `TextColumn: candidate.email_from`, `TextColumn: recruiter.name`, `TextColumn: interviewer.name`, `TextColumn: candidate.phone`, `TextColumn: medium.name`, `TextColumn: source.name`, `TextColumn: salary_expected`, `TextColumn: candidate.availability_date`
- Actions discovered: `Action: state`, `Action: gotoEmployee`, `ChatterAction`, `Action: createEmployee`, `DeleteAction`, `ForceDeleteAction`, `RestoreAction`, `Action: refuse`, `Action: restore`, `CreateAction`, `Action: Refuse`, `Action: Restore`, `Action: good`, `Action: veryGood`, `Action: excellent`, `ActivityTableAction`, `ViewAction`, `EditAction`, `DeleteBulkAction`, `ForceDeleteBulkAction`, `RestoreBulkAction`
- Action effects:
  - `Action: state` - runs a custom callback/service; inspect authorization, transaction boundaries, and downstream effects.
  - `Action: gotoEmployee` - runs a custom callback/service; inspect authorization, transaction boundaries, and downstream effects.
  - `ChatterAction` - inspect the configured callback and target records before changing it.
  - `Action: createEmployee` - runs a custom callback/service; inspect authorization, transaction boundaries, and downstream effects.
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
  - `ForceDeleteAction` - permanently deletes a soft-deleted record.
  - `RestoreAction` - restores a soft-deleted record.
  - `Action: refuse` - runs a custom callback/service; inspect authorization, transaction boundaries, and downstream effects.
  - `Action: restore` - runs a custom callback/service; inspect authorization, transaction boundaries, and downstream effects.
  - `CreateAction` - creates a model record through the resource form.
  - `Action: Refuse` - runs a custom callback/service; inspect authorization, transaction boundaries, and downstream effects.
  - `Action: Restore` - runs a custom callback/service; inspect authorization, transaction boundaries, and downstream effects.
  - `Action: good` - runs a custom callback/service; inspect authorization, transaction boundaries, and downstream effects.
  - `Action: veryGood` - runs a custom callback/service; inspect authorization, transaction boundaries, and downstream effects.
  - `Action: excellent` - runs a custom callback/service; inspect authorization, transaction boundaries, and downstream effects.
  - `ActivityTableAction` - inspect the configured callback and target records before changing it.
  - `ViewAction` - opens a read-only record view.
  - `EditAction` - updates the selected model record.
  - `DeleteBulkAction` - inspect the configured callback and target records before changing it.
  - `ForceDeleteBulkAction` - inspect the configured callback and target records before changing it.
  - `RestoreBulkAction` - inspect the configured callback and target records before changing it.
- Supporting classes:
  - `src/Filament/Clusters/Applications/Resources/ApplicantResource/Pages/EditApplicant.php` - Updates an existing model record and may expose delete/restore actions.
  - `src/Filament/Clusters/Applications/Resources/ApplicantResource/Pages/ListApplicants.php` - Lists records with filters, bulk actions, saved views, and navigation to CRUD pages.
  - `src/Filament/Clusters/Applications/Resources/ApplicantResource/Pages/ManageSkill.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Applications/Resources/ApplicantResource/Pages/ViewApplicant.php` - Displays a read-only record/infolist and record actions.
  - `src/Filament/Clusters/Applications/Resources/ApplicantResource/RelationManagers/SkillsRelationManager.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Applications/Resources/ApplicantResource/Schemas/ApplicantForm.php`
  - `src/Filament/Clusters/Applications/Resources/ApplicantResource/Schemas/ApplicantInfolist.php`
  - `src/Filament/Clusters/Applications/Resources/ApplicantResource/Tables/ApplicantsTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `CandidateResource`

- File: `src/Filament/Clusters/Applications/Resources/CandidateResource.php`
- Model: `Candidate::class`
- Registered pages/routes:
  - `index` -> `ListCandidates` at `/`
  - `create` -> `CreateCandidate` at `/create`
  - `edit` -> `EditCandidate` at `/{record}/edit`
  - `view` -> `ViewCandidate` at `/{record}`
  - `skills` -> `ManageSkill` at `/{record}/skills`
- Form/table/infolist fields discovered: `TextInput: name`, `TextInput: email_from`, `TextInput: phone`, `TextInput: linkedin_profile`, `Select: degree_id`, `Select: recruitments_candidate_categories`, `Select: manager_id`, `DatePicker: availability_date`, `Toggle: is_active`, `TextEntry: evaluation`, `TextEntry: name`, `TextEntry: partner.name`, `TextEntry: email_from`, `TextEntry: phone`, `TextEntry: linkedin_profile`, `TextEntry: company.name`, `TextEntry: degree.name`, `TextEntry: categories.name`, `TextEntry: manager.name`, `TextEntry: availability_date`, `IconEntry: is_active`, `TextEntry: priority`, `TextEntry: email_cc`, `IconEntry: message_bounced`, `TextColumn: name`, `TextColumn: categories.name`, `TextColumn: priority`
- Actions discovered: `Action: gotoEmployee`, `Action: createEmployee`, `ChatterAction`, `DeleteAction`, `CreateAction`, `ActivityTableAction`, `ViewAction`, `EditAction`, `DeleteBulkAction`
- Action effects:
  - `Action: gotoEmployee` - runs a custom callback/service; inspect authorization, transaction boundaries, and downstream effects.
  - `Action: createEmployee` - runs a custom callback/service; inspect authorization, transaction boundaries, and downstream effects.
  - `ChatterAction` - inspect the configured callback and target records before changing it.
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
  - `CreateAction` - creates a model record through the resource form.
  - `ActivityTableAction` - inspect the configured callback and target records before changing it.
  - `ViewAction` - opens a read-only record view.
  - `EditAction` - updates the selected model record.
  - `DeleteBulkAction` - inspect the configured callback and target records before changing it.
- Supporting classes:
  - `src/Filament/Clusters/Applications/Resources/CandidateResource/Pages/CreateCandidate.php` - Creates a new model record through the resource form.
  - `src/Filament/Clusters/Applications/Resources/CandidateResource/Pages/EditCandidate.php` - Updates an existing model record and may expose delete/restore actions.
  - `src/Filament/Clusters/Applications/Resources/CandidateResource/Pages/ListCandidates.php` - Lists records with filters, bulk actions, saved views, and navigation to CRUD pages.
  - `src/Filament/Clusters/Applications/Resources/CandidateResource/Pages/ManageSkill.php` - Manages records through a parent relation and therefore affects both sides of that relation.
  - `src/Filament/Clusters/Applications/Resources/CandidateResource/Pages/ViewCandidate.php` - Displays a read-only record/infolist and record actions.
  - `src/Filament/Clusters/Applications/Resources/CandidateResource/RelationManagers/SkillsRelationManager.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Applications/Resources/CandidateResource/Schemas/CandidateForm.php`
  - `src/Filament/Clusters/Applications/Resources/CandidateResource/Schemas/CandidateInfolist.php`
  - `src/Filament/Clusters/Applications/Resources/CandidateResource/Tables/CandidatesTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `JobByPositionResource`

- File: `src/Filament/Clusters/Applications/Resources/JobByPositionResource.php`
- Model: `JobByPosition::class`
- Registered pages/routes:
  - `index` -> `ListJobByPositions` at `/`
- Form/table/infolist fields discovered: `TextColumn: name`, `TextColumn: department.manager.name`, `TextColumn: company.name`
- Actions discovered: `Action: applications`, `EditAction: to_recruitment`, `Action: total_applications`
- Action effects:
  - `Action: applications` - runs a custom callback/service; inspect authorization, transaction boundaries, and downstream effects.
  - `EditAction: to_recruitment` - updates the selected model record.
  - `Action: total_applications` - runs a custom callback/service; inspect authorization, transaction boundaries, and downstream effects.
- Supporting classes:
  - `src/Filament/Clusters/Applications/Resources/JobByPositionResource/Pages/ListJobByPositions.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Applications/Resources/JobByPositionResource/Tables/JobByPositionsTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `ActivityPlanResource`

- File: `src/Filament/Clusters/Configurations/Resources/ActivityPlanResource.php`
- Model: `ActivityPlan::class`
- Registered pages/routes:
  - `index` -> `ListActivityPlans` at `/`
  - `edit` -> `EditActivityPlan` at `/{record}/edit`
  - `view` -> `ViewActivityPlan` at `/{record}`
- Form/table/infolist fields discovered: `TextColumn: name`, `TextColumn: department.name`, `TextColumn: department.manager.name`, `TextColumn: company.name`, `IconColumn: is_active`, `TextColumn: creator.name`, `TextColumn: created_at`, `TextColumn: updated_at`
- Actions discovered: `ViewAction`, `EditAction`, `RestoreAction`, `DeleteAction`, `ForceDeleteAction`, `RestoreBulkAction`, `DeleteBulkAction`, `ForceDeleteBulkAction`, `CreateAction`
- Action effects:
  - `ViewAction` - opens a read-only record view.
  - `EditAction` - updates the selected model record.
  - `RestoreAction` - restores a soft-deleted record.
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
  - `ForceDeleteAction` - permanently deletes a soft-deleted record.
  - `RestoreBulkAction` - inspect the configured callback and target records before changing it.
  - `DeleteBulkAction` - inspect the configured callback and target records before changing it.
  - `ForceDeleteBulkAction` - inspect the configured callback and target records before changing it.
  - `CreateAction` - creates a model record through the resource form.
- Supporting classes:
  - `src/Filament/Clusters/Configurations/Resources/ActivityPlanResource/Pages/EditActivityPlan.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Configurations/Resources/ActivityPlanResource/Pages/ListActivityPlans.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Configurations/Resources/ActivityPlanResource/Pages/ViewActivityPlan.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Configurations/Resources/ActivityPlanResource/Tables/ActivityPlansTable.php`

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

## `ApplicantCategoryResource`

- File: `src/Filament/Clusters/Configurations/Resources/ApplicantCategoryResource.php`
- Model: `ApplicantCategory::class`
- Registered pages/routes:
  - `index` -> `ListApplicantCategories` at `/`
- Form/table/infolist fields discovered: `TextInput: name`, `ColorPicker: color`, `TextEntry: name`, `TextColumn: id`, `TextColumn: name`, `ColorColumn: color`, `TextColumn: creator.name`, `TextColumn: created_at`, `TextColumn: updated_at`
- Actions discovered: `CreateAction`, `ViewAction`, `EditAction`, `DeleteAction`, `DeleteBulkAction`
- Action effects:
  - `CreateAction` - creates a model record through the resource form.
  - `ViewAction` - opens a read-only record view.
  - `EditAction` - updates the selected model record.
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
  - `DeleteBulkAction` - inspect the configured callback and target records before changing it.
- Supporting classes:
  - `src/Filament/Clusters/Configurations/Resources/ApplicantCategoryResource/Pages/ListApplicantCategories.php` - Lists records with filters, bulk actions, saved views, and navigation to CRUD pages.
  - `src/Filament/Clusters/Configurations/Resources/ApplicantCategoryResource/Schemas/ApplicantCategoryForm.php`
  - `src/Filament/Clusters/Configurations/Resources/ApplicantCategoryResource/Schemas/ApplicantCategoryInfolist.php`
  - `src/Filament/Clusters/Configurations/Resources/ApplicantCategoryResource/Tables/ApplicantCategoriesTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `DegreeResource`

- File: `src/Filament/Clusters/Configurations/Resources/DegreeResource.php`
- Model: `Degree::class`
- Registered pages/routes:
  - `index` -> `ListDegrees` at `/`
- Form/table/infolist fields discovered: `TextInput: name`, `TextEntry: name`, `TextColumn: id`, `TextColumn: name`, `TextColumn: creator.name`, `TextColumn: created_at`, `TextColumn: updated_at`
- Actions discovered: `CreateAction`, `ViewAction`, `EditAction`, `DeleteAction`, `DeleteBulkAction`
- Action effects:
  - `CreateAction` - creates a model record through the resource form.
  - `ViewAction` - opens a read-only record view.
  - `EditAction` - updates the selected model record.
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
  - `DeleteBulkAction` - inspect the configured callback and target records before changing it.
- Supporting classes:
  - `src/Filament/Clusters/Configurations/Resources/DegreeResource/Pages/ListDegrees.php` - Lists records with filters, bulk actions, saved views, and navigation to CRUD pages.
  - `src/Filament/Clusters/Configurations/Resources/DegreeResource/Schemas/DegreeForm.php`
  - `src/Filament/Clusters/Configurations/Resources/DegreeResource/Schemas/DegreeInfolist.php`
  - `src/Filament/Clusters/Configurations/Resources/DegreeResource/Tables/DegreesTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `DepartmentResource`

- File: `src/Filament/Clusters/Configurations/Resources/DepartmentResource.php`
- Model: `Department::class`
- Registered pages/routes:
  - `index` -> `ListDepartments` at `/`
  - `create` -> `CreateDepartment` at `/create`
  - `edit` -> `EditDepartment` at `/{record}/edit`
  - `view` -> `ViewDepartment` at `/{record}`
  - `employees` -> `ManageEmployee` at `/{record}/employees`
- Form/table/infolist fields discovered: none in local class (possibly inherited)
- Actions discovered: none in local class (possibly inherited)
- Supporting classes:
  - `src/Filament/Clusters/Configurations/Resources/DepartmentResource/Pages/CreateDepartment.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Configurations/Resources/DepartmentResource/Pages/EditDepartment.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Configurations/Resources/DepartmentResource/Pages/ListDepartments.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Configurations/Resources/DepartmentResource/Pages/ManageEmployee.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Configurations/Resources/DepartmentResource/Pages/ViewDepartment.php` - Inspect the parent class and actions to determine mutation and navigation effects.

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `EmploymentTypeResource`

- File: `src/Filament/Clusters/Configurations/Resources/EmploymentTypeResource.php`
- Model: `EmploymentType::class`
- Registered pages/routes:
  - `index` -> `ListEmploymentTypes` at `/`
- Form/table/infolist fields discovered: none in local class (possibly inherited)
- Actions discovered: none in local class (possibly inherited)
- Supporting classes:
  - `src/Filament/Clusters/Configurations/Resources/EmploymentTypeResource/Pages/ListEmploymentTypes.php` - Inspect the parent class and actions to determine mutation and navigation effects.

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `JobPositionResource`

- File: `src/Filament/Clusters/Configurations/Resources/JobPositionResource.php`
- Model: `JobPosition::class`
- Registered pages/routes:
  - `index` -> `ListJobPositions` at `/`
  - `create` -> `CreateJobPosition` at `/create`
  - `edit` -> `EditJobPosition` at `/{record}/edit`
  - `view` -> `ViewJobPosition` at `/{record}`
- Form/table/infolist fields discovered: `TextInput: name`, `Select: department_id`, `Select: manager_id`, `Select: company_id`, `Select: recruiter_id`, `Select: recruitments_job_position_interviewers`, `Select: address_id`, `Select: industry_id`, `RichEditor: description`, `RichEditor: requirements`, `DatePicker: date_from`, `DatePicker: date_to`, `TextInput: no_of_recruitment`, `TextInput: no_of_employee`, `TextInput: expected_employees`, `TextInput: no_of_hired_employee`, `Select: job_position_skills`, `Select: employment_type_id`, `Toggle: is_active`, `TextEntry: name`, `TextEntry: department.name`, `TextEntry: manager.name`, `TextEntry: company.name`, `TextEntry: recruiter.name`, `TextEntry: interviewers.name`, `TextEntry: address.name`, `TextEntry: industry.name`, `TextEntry: description`, `TextEntry: requirements`, `TextEntry: date_from`, `TextEntry: date_to`, `TextEntry: expected_employees`, `TextEntry: no_of_employee`, `TextEntry: no_of_recruitment`, `TextEntry: employmentType.name`, `IconEntry: is_active`, `TextEntry: skills.name`, `TextColumn: id`, `TextColumn: name`, `TextColumn: department.name`, `TextColumn: company.name`, `TextColumn: expected_employees`, `TextColumn: no_of_employee`, `IconColumn: is_active`, `TextColumn: creator.name`, `TextColumn: created_at`, `TextColumn: updated_at`
- Actions discovered: `ViewAction`, `EditAction`, `DeleteAction`, `RestoreAction`, `DeleteBulkAction`, `ForceDeleteBulkAction`, `RestoreBulkAction`, `CreateAction`
- Action effects:
  - `ViewAction` - opens a read-only record view.
  - `EditAction` - updates the selected model record.
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
  - `RestoreAction` - restores a soft-deleted record.
  - `DeleteBulkAction` - inspect the configured callback and target records before changing it.
  - `ForceDeleteBulkAction` - inspect the configured callback and target records before changing it.
  - `RestoreBulkAction` - inspect the configured callback and target records before changing it.
  - `CreateAction` - creates a model record through the resource form.
- Supporting classes:
  - `src/Filament/Clusters/Configurations/Resources/JobPositionResource/Pages/CreateJobPosition.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Configurations/Resources/JobPositionResource/Pages/EditJobPosition.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Configurations/Resources/JobPositionResource/Pages/ListJobPositions.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Configurations/Resources/JobPositionResource/Pages/ViewJobPosition.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Configurations/Resources/JobPositionResource/Schemas/JobPositionForm.php`
  - `src/Filament/Clusters/Configurations/Resources/JobPositionResource/Schemas/JobPositionInfolist.php`
  - `src/Filament/Clusters/Configurations/Resources/JobPositionResource/Tables/JobPositionsTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `RefuseReasonResource`

- File: `src/Filament/Clusters/Configurations/Resources/RefuseReasonResource.php`
- Model: `RefuseReason::class`
- Registered pages/routes:
  - `index` -> `ListRefuseReasons` at `/`
- Form/table/infolist fields discovered: `TextInput: name`, `Select: template`, `TextEntry: name`, `TextColumn: id`, `TextColumn: name`, `TextColumn: template`, `TextColumn: creator.name`, `TextColumn: created_at`, `TextColumn: updated_at`
- Actions discovered: `CreateAction`, `ViewAction`, `EditAction`, `DeleteAction`, `DeleteBulkAction`
- Action effects:
  - `CreateAction` - creates a model record through the resource form.
  - `ViewAction` - opens a read-only record view.
  - `EditAction` - updates the selected model record.
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
  - `DeleteBulkAction` - inspect the configured callback and target records before changing it.
- Supporting classes:
  - `src/Filament/Clusters/Configurations/Resources/RefuseReasonResource/Pages/ListRefuseReasons.php` - Lists records with filters, bulk actions, saved views, and navigation to CRUD pages.
  - `src/Filament/Clusters/Configurations/Resources/RefuseReasonResource/Schemas/RefuseReasonForm.php`
  - `src/Filament/Clusters/Configurations/Resources/RefuseReasonResource/Schemas/RefuseReasonInfolist.php`
  - `src/Filament/Clusters/Configurations/Resources/RefuseReasonResource/Tables/RefuseReasonsTable.php`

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
- Form/table/infolist fields discovered: none in local class (possibly inherited)
- Actions discovered: none in local class (possibly inherited)
- Supporting classes:
  - `src/Filament/Clusters/Configurations/Resources/SkillTypeResource/Pages/EditSkillType.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Configurations/Resources/SkillTypeResource/Pages/ListSkillTypes.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Configurations/Resources/SkillTypeResource/Pages/ViewSkillType.php` - Inspect the parent class and actions to determine mutation and navigation effects.

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `StageResource`

- File: `src/Filament/Clusters/Configurations/Resources/StageResource.php`
- Model: `Stage::class`
- Registered pages/routes:
  - `index` -> `ListStages` at `/`
  - `create` -> `CreateStage` at `/create`
  - `edit` -> `EditStage` at `/{record}/edit`
  - `view` -> `ViewStages` at `/{record}`
- Form/table/infolist fields discovered: `TextInput: name`, `RichEditor: requirements`, `TextInput: legend_normal`, `TextInput: legend_blocked`, `TextInput: legend_done`, `Select: recruitments_job_positions`, `Toggle: fold`, `Toggle: hired_stage`, `Toggle: is_default`, `TextEntry: name`, `TextEntry: sort`, `TextEntry: requirements`, `TextEntry: jobs.name`, `IconEntry: fold`, `IconEntry: hired_stage`, `IconEntry: is_default`, `TextEntry: legend_normal`, `TextEntry: legend_blocked`, `TextEntry: legend_done`, `TextColumn: id`, `TextColumn: name`, `TextColumn: jobs.name`, `IconColumn: is_default`, `IconColumn: fold`, `IconColumn: hired_stage`, `TextColumn: creator.name`, `TextColumn: created_at`, `TextColumn: updated_at`
- Actions discovered: `ViewAction`, `DeleteAction`, `CreateAction`, `EditAction`, `DeleteBulkAction`
- Action effects:
  - `ViewAction` - opens a read-only record view.
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
  - `CreateAction` - creates a model record through the resource form.
  - `EditAction` - updates the selected model record.
  - `DeleteBulkAction` - inspect the configured callback and target records before changing it.
- Supporting classes:
  - `src/Filament/Clusters/Configurations/Resources/StageResource/Pages/CreateStage.php` - Creates a new model record through the resource form.
  - `src/Filament/Clusters/Configurations/Resources/StageResource/Pages/EditStage.php` - Updates an existing model record and may expose delete/restore actions.
  - `src/Filament/Clusters/Configurations/Resources/StageResource/Pages/ListStages.php` - Lists records with filters, bulk actions, saved views, and navigation to CRUD pages.
  - `src/Filament/Clusters/Configurations/Resources/StageResource/Pages/ViewStages.php` - Displays a read-only record/infolist and record actions.
  - `src/Filament/Clusters/Configurations/Resources/StageResource/Schemas/StageForm.php`
  - `src/Filament/Clusters/Configurations/Resources/StageResource/Schemas/StageInfolist.php`
  - `src/Filament/Clusters/Configurations/Resources/StageResource/Tables/StagesTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `UTMMediumResource`

- File: `src/Filament/Clusters/Configurations/Resources/UTMMediumResource.php`
- Model: `UTMMedium::class`
- Registered pages/routes:
  - `index` -> `ListUTMMedia` at `/`
- Form/table/infolist fields discovered: `TextInput: name`, `TextEntry: name`, `TextColumn: id`, `TextColumn: name`, `TextColumn: creator.name`, `TextColumn: created_at`, `TextColumn: updated_at`
- Actions discovered: `CreateAction`, `ViewAction`, `EditAction`, `DeleteAction`, `DeleteBulkAction`
- Action effects:
  - `CreateAction` - creates a model record through the resource form.
  - `ViewAction` - opens a read-only record view.
  - `EditAction` - updates the selected model record.
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
  - `DeleteBulkAction` - inspect the configured callback and target records before changing it.
- Supporting classes:
  - `src/Filament/Clusters/Configurations/Resources/UTMMediumResource/Pages/ListUTMMedia.php` - Lists records with filters, bulk actions, saved views, and navigation to CRUD pages.
  - `src/Filament/Clusters/Configurations/Resources/UTMMediumResource/Schemas/UTMMediumForm.php`
  - `src/Filament/Clusters/Configurations/Resources/UTMMediumResource/Schemas/UTMMediumInfolist.php`
  - `src/Filament/Clusters/Configurations/Resources/UTMMediumResource/Tables/UTMMediaTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `UTMSourceResource`

- File: `src/Filament/Clusters/Configurations/Resources/UTMSourceResource.php`
- Model: `UTMSource::class`
- Registered pages/routes:
  - `index` -> `ListUTMSources` at `/`
- Form/table/infolist fields discovered: `TextInput: name`, `TextEntry: name`, `TextColumn: id`, `TextColumn: name`, `TextColumn: creator.name`, `TextColumn: created_at`, `TextColumn: updated_at`
- Actions discovered: `CreateAction`, `ViewAction`, `EditAction`, `DeleteAction`, `DeleteBulkAction`
- Action effects:
  - `CreateAction` - creates a model record through the resource form.
  - `ViewAction` - opens a read-only record view.
  - `EditAction` - updates the selected model record.
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
  - `DeleteBulkAction` - inspect the configured callback and target records before changing it.
- Supporting classes:
  - `src/Filament/Clusters/Configurations/Resources/UTMSourceResource/Pages/ListUTMSources.php` - Lists records with filters, bulk actions, saved views, and navigation to CRUD pages.
  - `src/Filament/Clusters/Configurations/Resources/UTMSourceResource/Schemas/UTMSourceForm.php`
  - `src/Filament/Clusters/Configurations/Resources/UTMSourceResource/Schemas/UTMSourceInfolist.php`
  - `src/Filament/Clusters/Configurations/Resources/UTMSourceResource/Tables/UTMSourcesTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

# Standalone/custom pages

- `src/Filament/Pages/Recruitments.php` - Aggregates operational data into widgets; it should not become a second source of truth.
