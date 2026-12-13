# recruitments code map

> Generated from the current repository by `aureuserp-plugin-builder/scripts/refresh_plugin_maps.php`. Regenerate after structural changes; add business invariants to `SKILL.md`, not here.

## Package wiring

- Root: `plugins/webkul/recruitments`
- Namespace mappings: `Webkul\Recruitment\ => src/`, `Webkul\Recruitment\Database\Factories\ => database/factories/`, `Webkul\Recruitment\Database\Seeders\ => database/seeders/`
- Laravel providers: `Webkul\Recruitment\RecruitmentServiceProvider`
- Declared plugin dependencies: `employees`
- Route files: none

## Persistence

### Tables created

- `recruitments_applicant_applicant_categories`
- `recruitments_applicant_categories`
- `recruitments_applicant_interviewers`
- `recruitments_applicants`
- `recruitments_candidate_applicant_categories`
- `recruitments_candidate_skills`
- `recruitments_candidates`
- `recruitments_degrees`
- `recruitments_job_position_interviewers`
- `recruitments_refuse_reasons`
- `recruitments_stages`
- `recruitments_stages_jobs`

### Existing tables altered

- `employees_job_positions`
- `recruitments_stages`

### Models

- `src/Models/ActivityPlan.php`
- `src/Models/ActivityType.php`
- `src/Models/Applicant.php`
- `src/Models/ApplicantApplicantCategory.php`
- `src/Models/ApplicantCategory.php`
- `src/Models/ApplicantInterviewer.php`
- `src/Models/Candidate.php`
- `src/Models/CandidateApplicantCategory.php`
- `src/Models/CandidateSkill.php`
- `src/Models/Degree.php`
- `src/Models/Department.php`
- `src/Models/EmploymentType.php`
- `src/Models/JobByPosition.php`
- `src/Models/JobPosition.php`
- `src/Models/JobPositionInterviewer.php`
- `src/Models/RefuseReason.php`
- `src/Models/SkillType.php`
- `src/Models/Stage.php`
- `src/Models/StageJob.php`
- `src/Models/UTMMedium.php`
- `src/Models/UTMSource.php`

### Model relationship methods

- `Applicant::candidate() -> BelongsTo`
- `Applicant::company() -> BelongsTo`
- `Applicant::creator() -> BelongsTo`
- `Applicant::department() -> BelongsTo`
- `Applicant::job() -> BelongsTo`
- `Applicant::lastStage() -> BelongsTo`
- `Applicant::medium() -> BelongsTo`
- `Applicant::recruiter() -> BelongsTo`
- `Applicant::refuseReason() -> BelongsTo`
- `Applicant::skills() -> HasMany`
- `Applicant::source() -> BelongsTo`
- `Applicant::stage() -> BelongsTo`
- `ApplicantCategory::creator() -> BelongsTo`
- `Candidate::creator() -> BelongsTo`
- `Candidate::skills() -> HasMany`
- `CandidateSkill::creator() -> BelongsTo`
- `Degree::creator() -> BelongsTo`
- `JobPosition::address() -> BelongsTo`
- `JobPosition::industry() -> BelongsTo`
- `JobPosition::manager() -> BelongsTo`
- `JobPosition::recruiter() -> BelongsTo`
- `RefuseReason::creator() -> BelongsTo`
- `Stage::creator() -> BelongsTo`

## Application entry points

### Actions

- None found

### Services

- None found

### Enums

- `src/Enums/ApplicationStatus.php`
- `src/Enums/RecruitmentState.php`

### Jobs

- None found

### Events and listeners

- None found

### Controllers

- None found

### Form requests

- None found

### API resources

- `src/Http/Resources/V1/ApplicantCategoryResource.php`
- `src/Http/Resources/V1/ApplicantResource.php`
- `src/Http/Resources/V1/CandidateResource.php`
- `src/Http/Resources/V1/DegreeResource.php`
- `src/Http/Resources/V1/JobPositionResource.php`
- `src/Http/Resources/V1/RefuseReasonResource.php`
- `src/Http/Resources/V1/StageResource.php`

### Policies

- `src/Policies/ActivityPlanPolicy.php`
- `src/Policies/ActivityTypePolicy.php`
- `src/Policies/ApplicantCategoryPolicy.php`
- `src/Policies/ApplicantPolicy.php`
- `src/Policies/CandidatePolicy.php`
- `src/Policies/DegreePolicy.php`
- `src/Policies/DepartmentPolicy.php`
- `src/Policies/EmploymentTypePolicy.php`
- `src/Policies/JobByPositionPolicy.php`
- `src/Policies/JobPositionPolicy.php`
- `src/Policies/RefuseReasonPolicy.php`
- `src/Policies/SkillTypePolicy.php`
- `src/Policies/StagePolicy.php`
- `src/Policies/UTMMediumPolicy.php`
- `src/Policies/UTMSourcePolicy.php`

## Filament surface

- `src/Filament/Clusters/Applications.php`
- `src/Filament/Clusters/Applications/Resources/ApplicantResource.php`
- `src/Filament/Clusters/Applications/Resources/ApplicantResource/Pages/EditApplicant.php`
- `src/Filament/Clusters/Applications/Resources/ApplicantResource/Pages/ListApplicants.php`
- `src/Filament/Clusters/Applications/Resources/ApplicantResource/Pages/ManageSkill.php`
- `src/Filament/Clusters/Applications/Resources/ApplicantResource/Pages/ViewApplicant.php`
- `src/Filament/Clusters/Applications/Resources/ApplicantResource/RelationManagers/SkillsRelationManager.php`
- `src/Filament/Clusters/Applications/Resources/ApplicantResource/Schemas/ApplicantForm.php`
- `src/Filament/Clusters/Applications/Resources/ApplicantResource/Schemas/ApplicantInfolist.php`
- `src/Filament/Clusters/Applications/Resources/ApplicantResource/Tables/ApplicantsTable.php`
- `src/Filament/Clusters/Applications/Resources/CandidateResource.php`
- `src/Filament/Clusters/Applications/Resources/CandidateResource/Pages/CreateCandidate.php`
- `src/Filament/Clusters/Applications/Resources/CandidateResource/Pages/EditCandidate.php`
- `src/Filament/Clusters/Applications/Resources/CandidateResource/Pages/ListCandidates.php`
- `src/Filament/Clusters/Applications/Resources/CandidateResource/Pages/ManageSkill.php`
- `src/Filament/Clusters/Applications/Resources/CandidateResource/Pages/ViewCandidate.php`
- `src/Filament/Clusters/Applications/Resources/CandidateResource/RelationManagers/SkillsRelationManager.php`
- `src/Filament/Clusters/Applications/Resources/CandidateResource/Schemas/CandidateForm.php`
- `src/Filament/Clusters/Applications/Resources/CandidateResource/Schemas/CandidateInfolist.php`
- `src/Filament/Clusters/Applications/Resources/CandidateResource/Tables/CandidatesTable.php`
- `src/Filament/Clusters/Applications/Resources/JobByPositionResource.php`
- `src/Filament/Clusters/Applications/Resources/JobByPositionResource/Pages/ListJobByPositions.php`
- `src/Filament/Clusters/Applications/Resources/JobByPositionResource/Tables/JobByPositionsTable.php`
- `src/Filament/Clusters/Configurations.php`
- `src/Filament/Clusters/Configurations/Resources/ActivityPlanResource.php`
- `src/Filament/Clusters/Configurations/Resources/ActivityPlanResource/Pages/EditActivityPlan.php`
- `src/Filament/Clusters/Configurations/Resources/ActivityPlanResource/Pages/ListActivityPlans.php`
- `src/Filament/Clusters/Configurations/Resources/ActivityPlanResource/Pages/ViewActivityPlan.php`
- `src/Filament/Clusters/Configurations/Resources/ActivityPlanResource/Tables/ActivityPlansTable.php`
- `src/Filament/Clusters/Configurations/Resources/ActivityTypeResource.php`
- `src/Filament/Clusters/Configurations/Resources/ActivityTypeResource/Pages/CreateActivityType.php`
- `src/Filament/Clusters/Configurations/Resources/ActivityTypeResource/Pages/EditActivityType.php`
- `src/Filament/Clusters/Configurations/Resources/ActivityTypeResource/Pages/ListActivityTypes.php`
- `src/Filament/Clusters/Configurations/Resources/ActivityTypeResource/Pages/ViewActivityType.php`
- `src/Filament/Clusters/Configurations/Resources/ApplicantCategoryResource.php`
- `src/Filament/Clusters/Configurations/Resources/ApplicantCategoryResource/Pages/ListApplicantCategories.php`
- `src/Filament/Clusters/Configurations/Resources/ApplicantCategoryResource/Schemas/ApplicantCategoryForm.php`
- `src/Filament/Clusters/Configurations/Resources/ApplicantCategoryResource/Schemas/ApplicantCategoryInfolist.php`
- `src/Filament/Clusters/Configurations/Resources/ApplicantCategoryResource/Tables/ApplicantCategoriesTable.php`
- `src/Filament/Clusters/Configurations/Resources/DegreeResource.php`
- `src/Filament/Clusters/Configurations/Resources/DegreeResource/Pages/ListDegrees.php`
- `src/Filament/Clusters/Configurations/Resources/DegreeResource/Schemas/DegreeForm.php`
- `src/Filament/Clusters/Configurations/Resources/DegreeResource/Schemas/DegreeInfolist.php`
- `src/Filament/Clusters/Configurations/Resources/DegreeResource/Tables/DegreesTable.php`
- `src/Filament/Clusters/Configurations/Resources/DepartmentResource.php`
- `src/Filament/Clusters/Configurations/Resources/DepartmentResource/Pages/CreateDepartment.php`
- `src/Filament/Clusters/Configurations/Resources/DepartmentResource/Pages/EditDepartment.php`
- `src/Filament/Clusters/Configurations/Resources/DepartmentResource/Pages/ListDepartments.php`
- `src/Filament/Clusters/Configurations/Resources/DepartmentResource/Pages/ManageEmployee.php`
- `src/Filament/Clusters/Configurations/Resources/DepartmentResource/Pages/ViewDepartment.php`
- `src/Filament/Clusters/Configurations/Resources/EmploymentTypeResource.php`
- `src/Filament/Clusters/Configurations/Resources/EmploymentTypeResource/Pages/ListEmploymentTypes.php`
- `src/Filament/Clusters/Configurations/Resources/JobPositionResource.php`
- `src/Filament/Clusters/Configurations/Resources/JobPositionResource/Pages/CreateJobPosition.php`
- `src/Filament/Clusters/Configurations/Resources/JobPositionResource/Pages/EditJobPosition.php`
- `src/Filament/Clusters/Configurations/Resources/JobPositionResource/Pages/ListJobPositions.php`
- `src/Filament/Clusters/Configurations/Resources/JobPositionResource/Pages/ViewJobPosition.php`
- `src/Filament/Clusters/Configurations/Resources/JobPositionResource/Schemas/JobPositionForm.php`
- `src/Filament/Clusters/Configurations/Resources/JobPositionResource/Schemas/JobPositionInfolist.php`
- `src/Filament/Clusters/Configurations/Resources/JobPositionResource/Tables/JobPositionsTable.php`
- `src/Filament/Clusters/Configurations/Resources/RefuseReasonResource.php`
- `src/Filament/Clusters/Configurations/Resources/RefuseReasonResource/Pages/ListRefuseReasons.php`
- `src/Filament/Clusters/Configurations/Resources/RefuseReasonResource/Schemas/RefuseReasonForm.php`
- `src/Filament/Clusters/Configurations/Resources/RefuseReasonResource/Schemas/RefuseReasonInfolist.php`
- `src/Filament/Clusters/Configurations/Resources/RefuseReasonResource/Tables/RefuseReasonsTable.php`
- `src/Filament/Clusters/Configurations/Resources/SkillTypeResource.php`
- `src/Filament/Clusters/Configurations/Resources/SkillTypeResource/Pages/EditSkillType.php`
- `src/Filament/Clusters/Configurations/Resources/SkillTypeResource/Pages/ListSkillTypes.php`
- `src/Filament/Clusters/Configurations/Resources/SkillTypeResource/Pages/ViewSkillType.php`
- `src/Filament/Clusters/Configurations/Resources/StageResource.php`
- `src/Filament/Clusters/Configurations/Resources/StageResource/Pages/CreateStage.php`
- `src/Filament/Clusters/Configurations/Resources/StageResource/Pages/EditStage.php`
- `src/Filament/Clusters/Configurations/Resources/StageResource/Pages/ListStages.php`
- `src/Filament/Clusters/Configurations/Resources/StageResource/Pages/ViewStages.php`
- `src/Filament/Clusters/Configurations/Resources/StageResource/Schemas/StageForm.php`
- `src/Filament/Clusters/Configurations/Resources/StageResource/Schemas/StageInfolist.php`
- `src/Filament/Clusters/Configurations/Resources/StageResource/Tables/StagesTable.php`
- `src/Filament/Clusters/Configurations/Resources/UTMMediumResource.php`
- `src/Filament/Clusters/Configurations/Resources/UTMMediumResource/Pages/ListUTMMedia.php`
- `src/Filament/Clusters/Configurations/Resources/UTMMediumResource/Schemas/UTMMediumForm.php`
- `src/Filament/Clusters/Configurations/Resources/UTMMediumResource/Schemas/UTMMediumInfolist.php`
- `src/Filament/Clusters/Configurations/Resources/UTMMediumResource/Tables/UTMMediaTable.php`
- `src/Filament/Clusters/Configurations/Resources/UTMSourceResource.php`
- `src/Filament/Clusters/Configurations/Resources/UTMSourceResource/Pages/ListUTMSources.php`
- `src/Filament/Clusters/Configurations/Resources/UTMSourceResource/Schemas/UTMSourceForm.php`
- `src/Filament/Clusters/Configurations/Resources/UTMSourceResource/Schemas/UTMSourceInfolist.php`
- `src/Filament/Clusters/Configurations/Resources/UTMSourceResource/Tables/UTMSourcesTable.php`
- `src/Filament/Pages/Recruitments.php`
- `src/Filament/Widgets/ApplicantChartWidget.php`
- `src/Filament/Widgets/JobPositionStatsWidget.php`

## Cross-plugin namespaces imported

- `Chatter`
- `Employee`
- `Field`
- `Partner`
- `PluginManager`
- `Security`
- `Support`
- `TableViews`

## Existing tests

- None found
