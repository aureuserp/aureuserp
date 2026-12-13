# projects Filament resources and pages

> Generated from the current Filament PHP classes. Field/action lists show the editable and visible surface; inspect callbacks, policies, and services for conditional effects.

## `ActivityPlanResource`

- File: `src/Filament/Clusters/Configurations/Resources/ActivityPlanResource.php`
- Model: `ActivityPlan::class`
- Registered pages/routes:
  - `index` -> `ListActivityPlans` at `/`
  - `view` -> `ViewActivityPlan` at `/{record}`
  - `edit` -> `EditActivityPlan` at `/{record}/edit`
- Form/table/infolist fields discovered: `Select: activity_type_id`, `TextInput: summary`, `RichEditor: note`, `Select: responsible_type`, `Select: responsible_id`, `TextInput: delay_count`, `Select: delay_unit`, `Select: delay_from`, `TextColumn: activityType.name`, `TextColumn: summary`, `TextColumn: responsible_type`, `TextColumn: responsible.name`, `TextColumn: delay_count`, `TextColumn: delay_unit`, `TextColumn: delay_from`, `TextColumn: creator.name`, `TextColumn: created_at`, `TextColumn: updated_at`, `TextInput: name`, `Toggle: is_active`, `TextEntry: name`, `IconEntry: is_active`, `TextColumn: name`, `IconColumn: is_active`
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

## `MilestoneResource`

- File: `src/Filament/Clusters/Configurations/Resources/MilestoneResource.php`
- Model: `Milestone::class`
- Registered pages/routes:
  - `index` -> `Pages\ManageMilestones` at `/`
- Form/table/infolist fields discovered: `TextInput: name`, `DateTimePicker: deadline`, `Toggle: is_completed`, `Select: project_id`, `TextColumn: name`, `TextColumn: deadline`, `ToggleColumn: is_completed`, `TextColumn: completed_at`, `TextColumn: project.name`, `TextColumn: creator.name`, `TextColumn: created_at`, `TextColumn: updated_at`
- Actions discovered: `CreateAction`, `EditAction`, `DeleteAction`, `DeleteBulkAction`
- Action effects:
  - `CreateAction` - creates a model record through the resource form.
  - `EditAction` - updates the selected model record.
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
  - `DeleteBulkAction` - inspect the configured callback and target records before changing it.
- Supporting classes:
  - `src/Filament/Clusters/Configurations/Resources/MilestoneResource/Pages/ManageMilestones.php` - Hosts a combined record table; mutations exist only when its header/table actions register them.
  - `src/Filament/Clusters/Configurations/Resources/MilestoneResource/Schemas/MilestoneForm.php`
  - `src/Filament/Clusters/Configurations/Resources/MilestoneResource/Tables/MilestonesTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `ProjectStageResource`

- File: `src/Filament/Clusters/Configurations/Resources/ProjectStageResource.php`
- Model: `ProjectStage::class`
- Registered pages/routes:
  - `index` -> `ManageProjectStages` at `/`
- Form/table/infolist fields discovered: `TextInput: name`, `TextColumn: name`
- Actions discovered: `CreateAction`, `EditAction`, `RestoreAction`, `DeleteAction`, `ForceDeleteAction`, `RestoreBulkAction`, `DeleteBulkAction`, `ForceDeleteBulkAction`
- Action effects:
  - `CreateAction` - creates a model record through the resource form.
  - `EditAction` - updates the selected model record.
  - `RestoreAction` - restores a soft-deleted record.
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
  - `ForceDeleteAction` - permanently deletes a soft-deleted record.
  - `RestoreBulkAction` - inspect the configured callback and target records before changing it.
  - `DeleteBulkAction` - inspect the configured callback and target records before changing it.
  - `ForceDeleteBulkAction` - inspect the configured callback and target records before changing it.
- Supporting classes:
  - `src/Filament/Clusters/Configurations/Resources/ProjectStageResource/Pages/ManageProjectStages.php` - Hosts a combined record table; mutations exist only when its header/table actions register them.
  - `src/Filament/Clusters/Configurations/Resources/ProjectStageResource/Schemas/ProjectStageForm.php`
  - `src/Filament/Clusters/Configurations/Resources/ProjectStageResource/Tables/ProjectStagesTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `TagResource`

- File: `src/Filament/Clusters/Configurations/Resources/TagResource.php`
- Model: `Tag::class`
- Registered pages/routes:
  - `index` -> `ManageTags` at `/`
- Form/table/infolist fields discovered: `TextInput: name`, `ColorPicker: color`, `TextColumn: name`, `ColorColumn: color`
- Actions discovered: `CreateAction`, `EditAction`, `RestoreAction`, `DeleteAction`, `ForceDeleteAction`, `RestoreBulkAction`, `DeleteBulkAction`, `ForceDeleteBulkAction`
- Action effects:
  - `CreateAction` - creates a model record through the resource form.
  - `EditAction` - updates the selected model record.
  - `RestoreAction` - restores a soft-deleted record.
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
  - `ForceDeleteAction` - permanently deletes a soft-deleted record.
  - `RestoreBulkAction` - inspect the configured callback and target records before changing it.
  - `DeleteBulkAction` - inspect the configured callback and target records before changing it.
  - `ForceDeleteBulkAction` - inspect the configured callback and target records before changing it.
- Supporting classes:
  - `src/Filament/Clusters/Configurations/Resources/TagResource/Pages/ManageTags.php` - Hosts a combined record table; mutations exist only when its header/table actions register them.
  - `src/Filament/Clusters/Configurations/Resources/TagResource/Schemas/TagForm.php`
  - `src/Filament/Clusters/Configurations/Resources/TagResource/Tables/TagsTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `TaskStageResource`

- File: `src/Filament/Clusters/Configurations/Resources/TaskStageResource.php`
- Model: `TaskStage::class`
- Registered pages/routes:
  - `index` -> `ManageTaskStages` at `/`
- Form/table/infolist fields discovered: `TextInput: name`, `Select: project_id`, `TextColumn: name`, `TextColumn: project.name`
- Actions discovered: `CreateAction`, `EditAction`, `RestoreAction`, `DeleteAction`, `ForceDeleteAction`, `RestoreBulkAction`, `DeleteBulkAction`, `ForceDeleteBulkAction`
- Action effects:
  - `CreateAction` - creates a model record through the resource form.
  - `EditAction` - updates the selected model record.
  - `RestoreAction` - restores a soft-deleted record.
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
  - `ForceDeleteAction` - permanently deletes a soft-deleted record.
  - `RestoreBulkAction` - inspect the configured callback and target records before changing it.
  - `DeleteBulkAction` - inspect the configured callback and target records before changing it.
  - `ForceDeleteBulkAction` - inspect the configured callback and target records before changing it.
- Supporting classes:
  - `src/Filament/Clusters/Configurations/Resources/TaskStageResource/Pages/ManageTaskStages.php` - Hosts a combined record table; mutations exist only when its header/table actions register them.
  - `src/Filament/Clusters/Configurations/Resources/TaskStageResource/Schemas/TaskStageForm.php`
  - `src/Filament/Clusters/Configurations/Resources/TaskStageResource/Tables/TaskStagesTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `ProjectResource`

- File: `src/Filament/Resources/ProjectResource.php`
- Model: `Project::class`
- Registered pages/routes:
  - `index` -> `ListProjects` at `/`
  - `create` -> `CreateProject` at `/create`
  - `edit` -> `EditProject` at `/{record}/edit`
  - `view` -> `ViewProject` at `/{record}`
  - `milestones` -> `ManageMilestones` at `/{record}/milestones`
  - `tasks` -> `ManageTasks` at `/{record}/tasks`
- Form/table/infolist fields discovered: `TextInput: name`, `RichEditor: description`, `Select: user_id`, `Select: partner_id`, `DatePicker: start_date`, `DatePicker: end_date`, `TextInput: allocated_hours`, `Select: tags`, `Select: company_id`, `Radio: visibility`, `Toggle: allow_timesheets`, `Toggle: allow_milestones`, `TextEntry: name`, `TextEntry: description`, `TextEntry: user.name`, `TextEntry: partner.name`, `TextEntry: planned_date`, `TextEntry: allocated_hours`, `TextEntry: remaining_hours`, `TextEntry: stage.name`, `TextEntry: tags.name`, `TextEntry: tasks_count`, `TextEntry: milestones_completion`, `TextEntry: created_at`, `TextEntry: creator.name`, `TextEntry: updated_at`, `TextEntry: visibility`, `IconEntry: allow_timesheets`, `IconEntry: allow_milestones`, `TextColumn: name`, `TextColumn: partner.name`, `TextColumn: start_date`, `TextColumn: end_date`, `TextColumn: planned_date`, `TextColumn: remaining_hours`, `TextColumn: user.name`, `TextColumn: tags.name`
- Actions discovered: `ChatterAction`, `DeleteAction`, `CreateAction`, `ViewAction`, `EditAction`, `RestoreAction`, `ForceDeleteAction`, `ActivityTableAction`, `Action: is_favorite_by_user`, `Action: tasks`, `Action: milestones`
- Action effects:
  - `ChatterAction` - inspect the configured callback and target records before changing it.
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
  - `CreateAction` - creates a model record through the resource form.
  - `ViewAction` - opens a read-only record view.
  - `EditAction` - updates the selected model record.
  - `RestoreAction` - restores a soft-deleted record.
  - `ForceDeleteAction` - permanently deletes a soft-deleted record.
  - `ActivityTableAction` - inspect the configured callback and target records before changing it.
  - `Action: is_favorite_by_user` - runs a custom callback/service; inspect authorization, transaction boundaries, and downstream effects.
  - `Action: tasks` - runs a custom callback/service; inspect authorization, transaction boundaries, and downstream effects.
  - `Action: milestones` - runs a custom callback/service; inspect authorization, transaction boundaries, and downstream effects.
- Supporting classes:
  - `src/Filament/Resources/ProjectResource/Pages/CreateProject.php` - Creates a new model record through the resource form.
  - `src/Filament/Resources/ProjectResource/Pages/EditProject.php` - Updates an existing model record and may expose delete/restore actions.
  - `src/Filament/Resources/ProjectResource/Pages/ListProjects.php` - Lists records with filters, bulk actions, saved views, and navigation to CRUD pages.
  - `src/Filament/Resources/ProjectResource/Pages/ManageMilestones.php` - Manages records through a parent relation and therefore affects both sides of that relation.
  - `src/Filament/Resources/ProjectResource/Pages/ManageTasks.php` - Manages records through a parent relation and therefore affects both sides of that relation.
  - `src/Filament/Resources/ProjectResource/Pages/ViewProject.php` - Displays a read-only record/infolist and record actions.
  - `src/Filament/Resources/ProjectResource/RelationManagers/MilestonesRelationManager.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Resources/ProjectResource/RelationManagers/TaskStagesRelationManager.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Resources/ProjectResource/Schemas/ProjectForm.php`
  - `src/Filament/Resources/ProjectResource/Schemas/ProjectInfolist.php`
  - `src/Filament/Resources/ProjectResource/Tables/ProjectsTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `TaskResource`

- File: `src/Filament/Resources/TaskResource.php`
- Model: `Task::class`
- Registered pages/routes:
  - `index` -> `ListTasks` at `/`
  - `create` -> `CreateTask` at `/create`
  - `edit` -> `EditTask` at `/{record}/edit`
  - `view` -> `ViewTask` at `/{record}`
  - `timesheets` -> `ManageTimesheets` at `/{record}/timesheets`
  - `sub-tasks` -> `ManageSubTasks` at `/{record}/sub-tasks`
- Form/table/infolist fields discovered: `Hidden: type`, `DatePicker: date`, `Select: user_id`, `TextInput: name`, `TextInput: unit_amount`, `TextColumn: date`, `TextColumn: user.name`, `TextColumn: name`, `TextColumn: unit_amount`, `TextInput: title`, `Select: tags`, `ColorPicker: color`, `RichEditor: description`, `Select: project_id`, `Select: milestone_id`, `DateTimePicker: deadline`, `Toggle: is_completed`, `Hidden: project_id`, `Select: partner_id`, `Select: users`, `TextInput: allocated_hours`, `TextEntry: title`, `TextEntry: state`, `IconEntry: priority`, `TextEntry: description`, `TextEntry: tags.name`, `TextEntry: project.name`, `TextEntry: milestone.name`, `TextEntry: stage.name`, `TextEntry: partner.name`, `TextEntry: users.name`, `TextEntry: deadline`, `TextEntry: allocated_hours`, `TextEntry: total_hours_spent`, `TextEntry: remaining_hours`, `TextEntry: progress`, `TextEntry: created_at`, `TextEntry: creator.name`, `TextEntry: updated_at`, `TextEntry: subtasks_count`, `TextEntry: timesheets_count`, `TextColumn: id`, `IconColumn: priority`, `IconColumn: state`, `TextColumn: title`, `TextColumn: project.name`, `TextColumn: milestone.name`, `TextColumn: partner.name`, `TextColumn: users.name`, `TextColumn: allocated_hours`, `TextColumn: total_hours_spent`, `TextColumn: remaining_hours`, `TextColumn: deadline`, `TextColumn: tags.name`, `TextColumn: stage.name`
- Actions discovered: `ChatterAction`, `DeleteAction`, `CreateAction`, `ViewAction`, `EditAction`, `RestoreAction`, `ForceDeleteAction`, `Action: updateState`, `ActivityTableAction`, `RestoreBulkAction`, `DeleteBulkAction`, `ForceDeleteBulkAction`
- Action effects:
  - `ChatterAction` - inspect the configured callback and target records before changing it.
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
  - `CreateAction` - creates a model record through the resource form.
  - `ViewAction` - opens a read-only record view.
  - `EditAction` - updates the selected model record.
  - `RestoreAction` - restores a soft-deleted record.
  - `ForceDeleteAction` - permanently deletes a soft-deleted record.
  - `Action: updateState` - runs a custom callback/service; inspect authorization, transaction boundaries, and downstream effects.
  - `ActivityTableAction` - inspect the configured callback and target records before changing it.
  - `RestoreBulkAction` - inspect the configured callback and target records before changing it.
  - `DeleteBulkAction` - inspect the configured callback and target records before changing it.
  - `ForceDeleteBulkAction` - inspect the configured callback and target records before changing it.
- Supporting classes:
  - `src/Filament/Resources/TaskResource/Pages/CreateTask.php` - Creates a new model record through the resource form.
  - `src/Filament/Resources/TaskResource/Pages/EditTask.php` - Updates an existing model record and may expose delete/restore actions.
  - `src/Filament/Resources/TaskResource/Pages/ListTasks.php` - Lists records with filters, bulk actions, saved views, and navigation to CRUD pages.
  - `src/Filament/Resources/TaskResource/Pages/ManageSubTasks.php` - Manages records through a parent relation and therefore affects both sides of that relation.
  - `src/Filament/Resources/TaskResource/Pages/ManageTimesheets.php` - Manages records through a parent relation and therefore affects both sides of that relation.
  - `src/Filament/Resources/TaskResource/Pages/ViewTask.php` - Displays a read-only record/infolist and record actions.
  - `src/Filament/Resources/TaskResource/RelationManagers/SubTasksRelationManager.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Resources/TaskResource/RelationManagers/TimesheetsRelationManager.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Resources/TaskResource/Schemas/TaskForm.php`
  - `src/Filament/Resources/TaskResource/Schemas/TaskInfolist.php`
  - `src/Filament/Resources/TaskResource/Tables/TasksTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

# Standalone/custom pages

- `src/Filament/Clusters/Settings/Pages/ManageTasks.php` - Persists application/plugin settings rather than a normal Eloquent resource.
- `src/Filament/Clusters/Settings/Pages/ManageTime.php` - Persists application/plugin settings rather than a normal Eloquent resource.
- `src/Filament/Pages/Dashboard.php` - Aggregates operational data into widgets; it should not become a second source of truth.
- `src/Filament/Pages/Settings/ManageTasks.php` - Inspect the parent class and actions to determine mutation and navigation effects.
- `src/Filament/Pages/Settings/ManageTime.php` - Inspect the parent class and actions to determine mutation and navigation effects.
