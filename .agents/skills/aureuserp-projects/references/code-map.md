# projects code map

> Generated from the current repository by `aureuserp-plugin-builder/scripts/refresh_plugin_maps.php`. Regenerate after structural changes; add business invariants to `SKILL.md`, not here.

## Package wiring

- Root: `plugins/webkul/projects`
- Namespace mappings: `Webkul\Project\ => src/`, `Webkul\Project\Database\Factories\ => database/factories/`, `Webkul\Project\Database\Seeders\ => database/seeders/`
- Laravel providers: `Webkul\Project\ProjectServiceProvider`
- Declared plugin dependencies: none
- Route files: `routes/api.php`

## Persistence

### Tables created

- `projects_milestones`
- `projects_project_stages`
- `projects_project_tag`
- `projects_projects`
- `projects_tags`
- `projects_task_stages`
- `projects_task_tag`
- `projects_task_users`
- `projects_tasks`
- `projects_user_project_favorites`

### Existing tables altered

- `analytic_records`
- `projects_tasks`

### Models

- `src/Models/ActivityPlan.php`
- `src/Models/Milestone.php`
- `src/Models/Project.php`
- `src/Models/ProjectStage.php`
- `src/Models/Tag.php`
- `src/Models/Task.php`
- `src/Models/TaskStage.php`
- `src/Models/Timesheet.php`

### Model relationship methods

- `Milestone::creator() -> BelongsTo`
- `Milestone::project() -> BelongsTo`
- `Project::company() -> BelongsTo`
- `Project::creator() -> BelongsTo`
- `Project::favoriteUsers() -> BelongsTo`
- `Project::milestones() -> HasMany`
- `Project::partner() -> BelongsTo`
- `Project::stage() -> BelongsTo`
- `Project::tags() -> BelongsTo`
- `Project::taskStages() -> HasMany`
- `Project::tasks() -> HasMany`
- `Project::user() -> BelongsTo`
- `ProjectStage::company() -> BelongsTo`
- `ProjectStage::creator() -> BelongsTo`
- `ProjectStage::projects() -> HasMany`
- `Tag::creator() -> BelongsTo`
- `Task::company() -> BelongsTo`
- `Task::creator() -> BelongsTo`
- `Task::milestone() -> BelongsTo`
- `Task::parent() -> BelongsTo`
- `Task::partner() -> BelongsTo`
- `Task::project() -> BelongsTo`
- `Task::stage() -> BelongsTo`
- `Task::subTasks() -> HasMany`
- `Task::tags() -> BelongsTo`
- `Task::timesheets() -> HasMany`
- `Task::users() -> BelongsTo`
- `TaskStage::company() -> BelongsTo`
- `TaskStage::creator() -> BelongsTo`
- `TaskStage::project() -> BelongsTo`
- `TaskStage::tasks() -> HasMany`
- `TaskStage::user() -> BelongsTo`
- `Timesheet::project() -> BelongsTo`

## Application entry points

### Actions

- None found

### Services

- None found

### Enums

- `src/Enums/ProjectVisibility.php`
- `src/Enums/TaskState.php`

### Jobs

- None found

### Events and listeners

- None found

### Controllers

- `src/Http/Controllers/API/V1/Controller.php`
- `src/Http/Controllers/API/V1/MilestoneController.php`
- `src/Http/Controllers/API/V1/ProjectController.php`
- `src/Http/Controllers/API/V1/ProjectStageController.php`
- `src/Http/Controllers/API/V1/TagController.php`
- `src/Http/Controllers/API/V1/TaskController.php`
- `src/Http/Controllers/API/V1/TaskStageController.php`

### Form requests

- `src/Http/Requests/MilestoneRequest.php`
- `src/Http/Requests/ProjectRequest.php`
- `src/Http/Requests/ProjectStageRequest.php`
- `src/Http/Requests/TagRequest.php`
- `src/Http/Requests/TaskRequest.php`
- `src/Http/Requests/TaskStageRequest.php`

### API resources

- `src/Http/Resources/V1/MilestoneResource.php`
- `src/Http/Resources/V1/ProjectResource.php`
- `src/Http/Resources/V1/ProjectStageResource.php`
- `src/Http/Resources/V1/TagResource.php`
- `src/Http/Resources/V1/TaskResource.php`
- `src/Http/Resources/V1/TaskStageResource.php`

### Policies

- `src/Policies/ActivityPlanPolicy.php`
- `src/Policies/MilestonePolicy.php`
- `src/Policies/ProjectPolicy.php`
- `src/Policies/ProjectStagePolicy.php`
- `src/Policies/TagPolicy.php`
- `src/Policies/TaskPolicy.php`
- `src/Policies/TaskStagePolicy.php`
- `src/Policies/TimesheetPolicy.php`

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
- `src/Filament/Clusters/Configurations/Resources/MilestoneResource.php`
- `src/Filament/Clusters/Configurations/Resources/MilestoneResource/Pages/ManageMilestones.php`
- `src/Filament/Clusters/Configurations/Resources/MilestoneResource/Schemas/MilestoneForm.php`
- `src/Filament/Clusters/Configurations/Resources/MilestoneResource/Tables/MilestonesTable.php`
- `src/Filament/Clusters/Configurations/Resources/ProjectStageResource.php`
- `src/Filament/Clusters/Configurations/Resources/ProjectStageResource/Pages/ManageProjectStages.php`
- `src/Filament/Clusters/Configurations/Resources/ProjectStageResource/Schemas/ProjectStageForm.php`
- `src/Filament/Clusters/Configurations/Resources/ProjectStageResource/Tables/ProjectStagesTable.php`
- `src/Filament/Clusters/Configurations/Resources/TagResource.php`
- `src/Filament/Clusters/Configurations/Resources/TagResource/Pages/ManageTags.php`
- `src/Filament/Clusters/Configurations/Resources/TagResource/Schemas/TagForm.php`
- `src/Filament/Clusters/Configurations/Resources/TagResource/Tables/TagsTable.php`
- `src/Filament/Clusters/Configurations/Resources/TaskStageResource.php`
- `src/Filament/Clusters/Configurations/Resources/TaskStageResource/Pages/ManageTaskStages.php`
- `src/Filament/Clusters/Configurations/Resources/TaskStageResource/Schemas/TaskStageForm.php`
- `src/Filament/Clusters/Configurations/Resources/TaskStageResource/Tables/TaskStagesTable.php`
- `src/Filament/Clusters/PluginSettings.php`
- `src/Filament/Clusters/Settings/Pages/ManageTasks.php`
- `src/Filament/Clusters/Settings/Pages/ManageTime.php`
- `src/Filament/Pages/Dashboard.php`
- `src/Filament/Pages/Settings/ManageTasks.php`
- `src/Filament/Pages/Settings/ManageTime.php`
- `src/Filament/Resources/ProjectResource.php`
- `src/Filament/Resources/ProjectResource/Pages/CreateProject.php`
- `src/Filament/Resources/ProjectResource/Pages/EditProject.php`
- `src/Filament/Resources/ProjectResource/Pages/ListProjects.php`
- `src/Filament/Resources/ProjectResource/Pages/ManageMilestones.php`
- `src/Filament/Resources/ProjectResource/Pages/ManageTasks.php`
- `src/Filament/Resources/ProjectResource/Pages/ViewProject.php`
- `src/Filament/Resources/ProjectResource/RelationManagers/MilestonesRelationManager.php`
- `src/Filament/Resources/ProjectResource/RelationManagers/TaskStagesRelationManager.php`
- `src/Filament/Resources/ProjectResource/Schemas/ProjectForm.php`
- `src/Filament/Resources/ProjectResource/Schemas/ProjectInfolist.php`
- `src/Filament/Resources/ProjectResource/Tables/ProjectsTable.php`
- `src/Filament/Resources/TaskResource.php`
- `src/Filament/Resources/TaskResource/Pages/CreateTask.php`
- `src/Filament/Resources/TaskResource/Pages/EditTask.php`
- `src/Filament/Resources/TaskResource/Pages/ListTasks.php`
- `src/Filament/Resources/TaskResource/Pages/ManageSubTasks.php`
- `src/Filament/Resources/TaskResource/Pages/ManageTimesheets.php`
- `src/Filament/Resources/TaskResource/Pages/ViewTask.php`
- `src/Filament/Resources/TaskResource/RelationManagers/SubTasksRelationManager.php`
- `src/Filament/Resources/TaskResource/RelationManagers/TimesheetsRelationManager.php`
- `src/Filament/Resources/TaskResource/Schemas/TaskForm.php`
- `src/Filament/Resources/TaskResource/Schemas/TaskInfolist.php`
- `src/Filament/Resources/TaskResource/Tables/TasksTable.php`
- `src/Filament/Widgets/StatsOverviewWidget.php`
- `src/Filament/Widgets/TaskByStageChart.php`
- `src/Filament/Widgets/TaskByStateChart.php`
- `src/Filament/Widgets/TopAssigneesWidget.php`
- `src/Filament/Widgets/TopProjectsWidget.php`

## Cross-plugin namespaces imported

- `Analytic`
- `Chatter`
- `Field`
- `Partner`
- `PluginManager`
- `Security`
- `Support`
- `TableViews`

## Existing tests

- `tests/Feature/API/V1/MilestoneTest.php`
- `tests/Feature/API/V1/ProjectStageTest.php`
- `tests/Feature/API/V1/ProjectTest.php`
- `tests/Feature/API/V1/TagTest.php`
- `tests/Feature/API/V1/TaskStageTest.php`
- `tests/Feature/API/V1/TaskTest.php`
- `tests/Feature/Workflows/CompanyIsolationTest.php`
- `tests/Feature/Workflows/CompanyScopingInvariantsTest.php`
