# projects HTTP API and web routes

> Generated from route, controller, Form Request, and JsonResource classes. Read middleware and policies before changing exposure or authorization.

## Routes

### `routes/api.php`

- `Route::name('admin.api.v1.projects.')->prefix('admin/api/v1/projects')->middleware(['auth:sanctum'])->group(function () { Route::softDeletableApiResource('projects', ProjectController::class);`
- `Route::softDeletableApiResource('tasks', TaskController::class);`
- `Route::softDeletableApiResource('project-stages', ProjectStageController::class);`
- `Route::softDeletableApiResource('task-stages', TaskStageController::class);`
- `Route::apiResource('milestones', MilestoneController::class);`
- `Route::softDeletableApiResource('tags', TagController::class);`

## Controllers and endpoint effects

### `Controller`

- File: `src/Http/Controllers/API/V1/Controller.php`
- Public endpoint methods: none detected.

### `MilestoneController`

- File: `src/Http/Controllers/API/V1/MilestoneController.php`
- Public methods:
  - `index()`
  - `store(MilestoneRequest $request)`
  - `show(string $id)`
  - `update(MilestoneRequest $request, string $id)`
  - `destroy(string $id)`
- Gate abilities: `viewAny`, `create`, `view`, `update`, `delete`

### `ProjectController`

- File: `src/Http/Controllers/API/V1/ProjectController.php`
- Public methods:
  - `index()`
  - `store(ProjectRequest $request)`
  - `show(string $id)`
  - `update(ProjectRequest $request, string $id)`
  - `destroy(string $id)`
  - `restore(string $id)`
  - `forceDestroy(string $id)`
- Gate abilities: `viewAny`, `create`, `view`, `update`, `delete`, `restore`, `forceDelete`

### `ProjectStageController`

- File: `src/Http/Controllers/API/V1/ProjectStageController.php`
- Public methods:
  - `index()`
  - `store(ProjectStageRequest $request)`
  - `show(string $id)`
  - `update(ProjectStageRequest $request, string $id)`
  - `destroy(string $id)`
  - `restore(string $id)`
  - `forceDestroy(string $id)`
- Gate abilities: `viewAny`, `create`, `view`, `update`, `delete`, `restore`, `forceDelete`

### `TagController`

- File: `src/Http/Controllers/API/V1/TagController.php`
- Public methods:
  - `index()`
  - `store(TagRequest $request)`
  - `show(string $id)`
  - `update(TagRequest $request, string $id)`
  - `destroy(string $id)`
  - `restore(string $id)`
  - `forceDestroy(string $id)`
- Gate abilities: `viewAny`, `create`, `view`, `update`, `delete`, `restore`, `forceDelete`

### `TaskController`

- File: `src/Http/Controllers/API/V1/TaskController.php`
- Public methods:
  - `index()`
  - `store(TaskRequest $request)`
  - `show(string $id)`
  - `update(TaskRequest $request, string $id)`
  - `destroy(string $id)`
  - `restore(string $id)`
  - `forceDestroy(string $id)`
- Gate abilities: `viewAny`, `create`, `view`, `update`, `delete`, `restore`, `forceDelete`

### `TaskStageController`

- File: `src/Http/Controllers/API/V1/TaskStageController.php`
- Public methods:
  - `index()`
  - `store(TaskStageRequest $request)`
  - `show(string $id)`
  - `update(TaskStageRequest $request, string $id)`
  - `destroy(string $id)`
  - `restore(string $id)`
  - `forceDestroy(string $id)`
- Gate abilities: `viewAny`, `create`, `view`, `update`, `delete`, `restore`, `forceDelete`

## Form Request writable fields

- `src/Http/Requests/MilestoneRequest.php`: `name`, `deadline`, `is_completed`, `project_id`
- `src/Http/Requests/ProjectRequest.php`: `name`, `description`, `visibility`, `stage_id`, `user_id`, `partner_id`, `company_id`, `start_date`, `end_date`, `allocated_hours`, `allow_timesheets`, `allow_milestones`, `tags`, `tags.*`, `example`
- `src/Http/Requests/ProjectStageRequest.php`: `name`
- `src/Http/Requests/TagRequest.php`: `name`, `color`
- `src/Http/Requests/TaskRequest.php`: `title`, `description`, `state`, `stage_id`, `project_id`, `milestone_id`, `partner_id`, `parent_id`, `deadline`, `allocated_hours`, `priority`, `users`, `users.*`, `tags`, `tags.*`, `example`
- `src/Http/Requests/TaskStageRequest.php`: `name`, `project_id`

## JSON Resource fields

- `src/Http/Resources/V1/MilestoneResource.php`: `id`, `name`, `deadline`, `is_completed`, `completed_at`, `project_id`, `creator_id`, `created_at`, `updated_at`, `project`, `creator`
- `src/Http/Resources/V1/ProjectResource.php`: `id`, `name`, `tasks_label`, `description`, `visibility`, `color`, `sort`, `start_date`, `end_date`, `allocated_hours`, `allow_timesheets`, `allow_milestones`, `allow_task_dependencies`, `is_active`, `stage_id`, `partner_id`, `company_id`, `user_id`, `creator_id`, `created_at`, `updated_at`, `deleted_at`, `stage`, `partner`, `company`, `user`, `creator`, `tasks`, `taskStages`, `milestones`, `tags`, `favoriteUsers`
- `src/Http/Resources/V1/ProjectStageResource.php`: `id`, `name`, `is_active`, `is_collapsed`, `sort`, `company_id`, `creator_id`, `created_at`, `updated_at`, `deleted_at`, `creator`, `company`, `projects`
- `src/Http/Resources/V1/TagResource.php`: `id`, `name`, `color`, `creator_id`, `created_at`, `updated_at`, `deleted_at`, `creator`
- `src/Http/Resources/V1/TaskResource.php`: `id`, `title`, `description`, `color`, `priority`, `state`, `sort`, `is_active`, `is_recurring`, `deadline`, `working_hours_open`, `working_hours_close`, `allocated_hours`, `remaining_hours`, `effective_hours`, `total_hours_spent`, `subtask_effective_hours`, `overtime`, `progress`, `stage_id`, `project_id`, `partner_id`, `parent_id`, `company_id`, `creator_id`, `created_at`, `updated_at`, `deleted_at`, `stage`, `project`, `milestone`, `partner`, `parent`, `company`, `creator`, `subTasks`, `users`, `tags`
- `src/Http/Resources/V1/TaskStageResource.php`: `id`, `name`, `is_active`, `is_collapsed`, `sort`, `project_id`, `company_id`, `user_id`, `creator_id`, `created_at`, `updated_at`, `deleted_at`, `project`, `user`, `creator`, `company`, `tasks`
