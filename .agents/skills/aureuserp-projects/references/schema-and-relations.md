# projects schema and relationships

> Generated from the current migrations and models. Read the named migration/model before changing a column because later migrations may modify earlier definitions.

## `analytic_records`

- Defined/altered by: `database/migrations/tenant/2024_12_18_145142_add_columns_to_analytic_records_table.php`

### Column, key, and index definitions

- `$table->foreignId('project_id') ->nullable() ->constrained('projects_projects') ->nullOnDelete();`
- `$table->foreignId('task_id') ->nullable() ->constrained('projects_tasks') ->nullOnDelete();`

### Foreign-key links

- `project_id` -> `projects_projects` with `->nullOnDelete()`
- `task_id` -> `projects_tasks` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/analytics/src/AnalyticServiceProvider.php`
- `plugins/webkul/analytics/src/Models/Record.php`
- `plugins/webkul/projects/src/Filament/Widgets/TopAssigneesWidget.php`
- `plugins/webkul/projects/src/Filament/Widgets/TopProjectsWidget.php`
- `plugins/webkul/projects/src/ProjectServiceProvider.php`

## `projects_milestones`

- Defined/altered by: `database/migrations/tenant/2024_12_12_074930_create_projects_milestones_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->string('name')->index();`
- `$table->datetime('deadline')->nullable()->index();`
- `$table->boolean('is_completed')->default(0);`
- `$table->datetime('completed_at')->nullable()->index();`
- `$table->foreignId('project_id') ->constrained('projects_projects') ->cascadeOnDelete();`
- `$table->foreignId('creator_id') ->nullable() ->constrained('users') ->nullOnDelete();`
- `$table->timestamps();`

### Foreign-key links

- `project_id` -> `projects_projects` with `->cascadeOnDelete()`
- `creator_id` -> `users` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/projects/src/Http/Requests/TaskRequest.php`
- `plugins/webkul/projects/src/Models/Milestone.php`
- `plugins/webkul/projects/src/ProjectServiceProvider.php`

## `projects_project_stages`

- Defined/altered by: `database/migrations/tenant/2024_12_12_074920_create_projects_project_stages_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->string('name');`
- `$table->json('tags')->nullable();`
- `$table->boolean('is_active')->default(1);`
- `$table->boolean('is_collapsed')->default(0);`
- `$table->integer('sort')->nullable();`
- `$table->foreignId('company_id') ->nullable() ->constrained('companies') ->nullOnDelete();`
- `$table->foreignId('creator_id') ->nullable() ->constrained('users') ->nullOnDelete();`
- `$table->softDeletes();`
- `$table->timestamps();`

### Foreign-key links

- `company_id` -> `companies` with `->nullOnDelete()`
- `creator_id` -> `users` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/projects/src/Http/Requests/ProjectRequest.php`
- `plugins/webkul/projects/src/Http/Requests/ProjectStageRequest.php`
- `plugins/webkul/projects/src/Models/ProjectStage.php`
- `plugins/webkul/projects/src/ProjectServiceProvider.php`

## `projects_project_tag`

- Defined/altered by: `database/migrations/tenant/2024_12_12_100232_create_projects_project_tag_table.php`

### Column, key, and index definitions

- `$table->foreignId('tag_id') ->constrained('projects_tags') ->cascadeOnDelete();`
- `$table->foreignId('project_id') ->constrained('projects_projects') ->cascadeOnDelete();`

### Foreign-key links

- `tag_id` -> `projects_tags` with `->cascadeOnDelete()`
- `project_id` -> `projects_projects` with `->cascadeOnDelete()`

### Code touching this table directly

- `plugins/webkul/projects/src/Filament/Widgets/TopProjectsWidget.php`
- `plugins/webkul/projects/src/Models/Project.php`
- `plugins/webkul/projects/src/ProjectServiceProvider.php`

## `projects_projects`

- Defined/altered by: `database/migrations/tenant/2024_12_12_074929_create_projects_projects_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->string('name')->index();`
- `$table->string('tasks_label')->nullable();`
- `$table->text('description')->nullable();`
- `$table->string('visibility')->nullable();`
- `$table->string('color')->nullable();`
- `$table->integer('sort')->nullable()->index();`
- `$table->date('start_date')->nullable();`
- `$table->date('end_date')->nullable();`
- `$table->decimal('allocated_hours')->nullable();`
- `$table->boolean('allow_timesheets')->default(0);`
- `$table->boolean('allow_milestones')->default(0);`
- `$table->boolean('allow_task_dependencies')->default(0);`
- `$table->boolean('is_active')->default(1);`
- `$table->foreignId('stage_id') ->nullable() ->constrained('projects_project_stages') ->restrictOnDelete();`
- `$table->foreignId('partner_id') ->nullable() ->constrained('partners_partners') ->nullOnDelete();`
- `$table->foreignId('company_id') ->nullable() ->constrained('companies') ->nullOnDelete();`
- `$table->foreignId('user_id') ->nullable() ->constrained('users') ->nullOnDelete();`
- `$table->foreignId('creator_id') ->nullable() ->constrained('users') ->nullOnDelete();`
- `$table->softDeletes();`
- `$table->timestamps();`

### Foreign-key links

- `stage_id` -> `projects_project_stages` with `->restrictOnDelete()`
- `partner_id` -> `partners_partners` with `->nullOnDelete()`
- `company_id` -> `companies` with `->nullOnDelete()`
- `user_id` -> `users` with `->nullOnDelete()`
- `creator_id` -> `users` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/projects/src/Filament/Resources/ProjectResource/Pages/ListProjects.php`
- `plugins/webkul/projects/src/Filament/Widgets/TopProjectsWidget.php`
- `plugins/webkul/projects/src/Http/Requests/MilestoneRequest.php`
- `plugins/webkul/projects/src/Http/Requests/TaskRequest.php`
- `plugins/webkul/projects/src/Http/Requests/TaskStageRequest.php`
- `plugins/webkul/projects/src/Models/Project.php`
- `plugins/webkul/projects/src/ProjectServiceProvider.php`

## `projects_tags`

- Defined/altered by: `database/migrations/tenant/2024_12_12_100230_create_projects_tags_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->string('name')->unique();`
- `$table->string('color')->nullable();`
- `$table->foreignId('creator_id') ->nullable() ->constrained('users') ->nullOnDelete();`
- `$table->softDeletes();`
- `$table->timestamps();`

### Foreign-key links

- `creator_id` -> `users` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/projects/src/Filament/Resources/TaskResource/Schemas/TaskForm.php`
- `plugins/webkul/projects/src/Http/Requests/ProjectRequest.php`
- `plugins/webkul/projects/src/Http/Requests/TagRequest.php`
- `plugins/webkul/projects/src/Http/Requests/TaskRequest.php`
- `plugins/webkul/projects/src/Models/Tag.php`
- `plugins/webkul/projects/src/ProjectServiceProvider.php`

## `projects_task_stages`

- Defined/altered by: `database/migrations/tenant/2024_12_12_101340_create_projects_task_stages_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->string('name');`
- `$table->boolean('is_active')->default(1);`
- `$table->boolean('is_collapsed')->default(0);`
- `$table->integer('sort')->nullable();`
- `$table->foreignId('project_id') ->constrained('projects_projects') ->cascadeOnDelete();`
- `$table->foreignId('company_id') ->nullable() ->constrained('companies') ->nullOnDelete();`
- `$table->foreignId('user_id') ->nullable() ->constrained('users') ->nullOnDelete();`
- `$table->foreignId('creator_id') ->nullable() ->constrained('users') ->nullOnDelete();`
- `$table->softDeletes();`
- `$table->timestamps();`

### Foreign-key links

- `project_id` -> `projects_projects` with `->cascadeOnDelete()`
- `company_id` -> `companies` with `->nullOnDelete()`
- `user_id` -> `users` with `->nullOnDelete()`
- `creator_id` -> `users` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/projects/src/Http/Requests/TaskRequest.php`
- `plugins/webkul/projects/src/Models/TaskStage.php`
- `plugins/webkul/projects/src/ProjectServiceProvider.php`

## `projects_task_tag`

- Defined/altered by: `database/migrations/tenant/2024_12_12_101352_create_projects_task_tag_table.php`

### Column, key, and index definitions

- `$table->foreignId('tag_id') ->constrained('projects_tags') ->cascadeOnDelete();`
- `$table->foreignId('task_id') ->constrained('projects_tasks') ->cascadeOnDelete();`

### Foreign-key links

- `tag_id` -> `projects_tags` with `->cascadeOnDelete()`
- `task_id` -> `projects_tasks` with `->cascadeOnDelete()`

### Code touching this table directly

- `plugins/webkul/projects/src/Filament/Widgets/StatsOverviewWidget.php`
- `plugins/webkul/projects/src/Filament/Widgets/TaskByStageChart.php`
- `plugins/webkul/projects/src/Filament/Widgets/TaskByStateChart.php`
- `plugins/webkul/projects/src/Models/Task.php`
- `plugins/webkul/projects/src/ProjectServiceProvider.php`

## `projects_task_users`

- Defined/altered by: `database/migrations/tenant/2024_12_12_101350_create_projects_task_users_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->foreignId('task_id') ->constrained('projects_tasks') ->cascadeOnDelete();`
- `$table->foreignId('user_id') ->constrained('users') ->cascadeOnDelete();`
- `$table->foreignId('stage_id') ->nullable() ->constrained('projects_task_stages') ->nullOnDelete();`
- `$table->unique(['task_id', 'user_id']);`
- `$table->timestamps();`

### Foreign-key links

- `task_id` -> `projects_tasks` with `->cascadeOnDelete()`
- `user_id` -> `users` with `->cascadeOnDelete()`
- `stage_id` -> `projects_task_stages` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/projects/src/Models/Task.php`
- `plugins/webkul/projects/src/ProjectServiceProvider.php`

## `projects_tasks`

- Defined/altered by: `database/migrations/tenant/2024_12_12_101344_create_projects_tasks_table.php`, `database/migrations/tenant/2025_09_24_062711_remove_tags_column_from_projects_tasks_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->string('title')->index();`
- `$table->text('description')->nullable();`
- `$table->string('color')->nullable();`
- `$table->boolean('priority')->default(0)->index();`
- `$table->string('state')->index();`
- `$table->json('tags')->nullable();`
- `$table->integer('sort')->nullable();`
- `$table->boolean('is_active')->default(1);`
- `$table->boolean('is_recurring')->default(0);`
- `$table->datetime('deadline')->nullable()->index();`
- `$table->decimal('working_hours_open')->default(0);`
- `$table->decimal('working_hours_close')->default(0);`
- `$table->decimal('allocated_hours')->default(0);`
- `$table->decimal('remaining_hours')->default(0);`
- `$table->decimal('effective_hours')->default(0);`
- `$table->decimal('total_hours_spent')->default(0);`
- `$table->decimal('overtime')->default(0);`
- `$table->decimal('progress')->default(0);`
- `$table->decimal('subtask_effective_hours')->default(0);`
- `$table->foreignId('project_id') ->nullable() ->constrained('projects_projects') ->nullOnDelete();`
- `$table->foreignId('milestone_id') ->nullable() ->constrained('projects_milestones') ->nullOnDelete();`
- `$table->foreignId('stage_id') ->nullable() ->constrained('projects_task_stages') ->restrictOnDelete();`
- `$table->foreignId('partner_id') ->nullable() ->constrained('partners_partners') ->nullOnDelete();`
- `$table->foreignId('parent_id') ->nullable() ->constrained('projects_tasks') ->nullOnDelete();`
- `$table->foreignId('company_id') ->nullable() ->constrained('companies') ->nullOnDelete();`
- `$table->foreignId('creator_id') ->nullable() ->constrained('users') ->nullOnDelete();`
- `$table->softDeletes();`
- `$table->timestamps();`
- `$table->json('tags')->nullable();`

### Foreign-key links

- `project_id` -> `projects_projects` with `->nullOnDelete()`
- `milestone_id` -> `projects_milestones` with `->nullOnDelete()`
- `stage_id` -> `projects_task_stages` with `->restrictOnDelete()`
- `partner_id` -> `partners_partners` with `->nullOnDelete()`
- `parent_id` -> `projects_tasks` with `->nullOnDelete()`
- `company_id` -> `companies` with `->nullOnDelete()`
- `creator_id` -> `users` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/projects/src/Http/Requests/TaskRequest.php`
- `plugins/webkul/projects/src/Models/Task.php`
- `plugins/webkul/projects/src/ProjectServiceProvider.php`

## `projects_user_project_favorites`

- Defined/altered by: `database/migrations/tenant/2024_12_12_100227_create_projects_user_project_favorites_table.php`

### Column, key, and index definitions

- `$table->foreignId('project_id') ->constrained('projects_projects') ->cascadeOnDelete();`
- `$table->foreignId('user_id') ->constrained('users') ->cascadeOnDelete();`

### Foreign-key links

- `project_id` -> `projects_projects` with `->cascadeOnDelete()`
- `user_id` -> `users` with `->cascadeOnDelete()`

### Code touching this table directly

- `plugins/webkul/projects/src/Filament/Resources/ProjectResource/Pages/ListProjects.php`
- `plugins/webkul/projects/src/Models/Project.php`
- `plugins/webkul/projects/src/ProjectServiceProvider.php`

# Model map

## `ActivityPlan`

- File: `src/Models/ActivityPlan.php`
- Explicit table: Eloquent convention / inherited
- Relationships: none declared in this class.

## `Milestone`

- File: `src/Models/Milestone.php`
- Explicit table: `projects_milestones`
- Relationships:
  - `project()` - BelongsTo -> Project
  - `creator()` - BelongsTo -> User

## `Project`

- File: `src/Models/Project.php`
- Explicit table: `projects_projects`
- Relationships:
  - `partner()` - BelongsTo -> Partner
  - `creator()` - BelongsTo -> User
  - `user()` - BelongsTo -> User
  - `stage()` - BelongsTo -> ProjectStage
  - `taskStages()` - HasMany -> TaskStage
  - `favoriteUsers()` - BelongsToMany -> User
  - `milestones()` - HasMany -> Milestone
  - `tasks()` - HasMany -> Task
  - `company()` - BelongsTo -> Company
  - `tags()` - BelongsToMany -> Tag

## `ProjectStage`

- File: `src/Models/ProjectStage.php`
- Explicit table: `projects_project_stages`
- Relationships:
  - `creator()` - BelongsTo -> User
  - `company()` - BelongsTo -> Company
  - `projects()` - HasMany -> Project via `stage_id`

## `Tag`

- File: `src/Models/Tag.php`
- Explicit table: `projects_tags`
- Relationships:
  - `creator()` - BelongsTo -> User

## `Task`

- File: `src/Models/Task.php`
- Explicit table: `projects_tasks`
- Relationships:
  - `parent()` - BelongsTo -> self
  - `subTasks()` - HasMany -> self via `parent_id`
  - `project()` - BelongsTo -> Project
  - `milestone()` - BelongsTo -> Milestone
  - `stage()` - BelongsTo -> TaskStage
  - `partner()` - BelongsTo -> Partner
  - `creator()` - BelongsTo -> User
  - `users()` - BelongsToMany -> User
  - `company()` - BelongsTo -> Company
  - `tags()` - BelongsToMany -> Tag
  - `timesheets()` - HasMany -> Timesheet

## `TaskStage`

- File: `src/Models/TaskStage.php`
- Explicit table: `projects_task_stages`
- Relationships:
  - `project()` - BelongsTo -> Project
  - `tasks()` - HasMany -> Task via `stage_id`
  - `user()` - BelongsTo -> User
  - `creator()` - BelongsTo -> User
  - `company()` - BelongsTo -> Company

## `Timesheet`

- File: `src/Models/Timesheet.php`
- Explicit table: Eloquent convention / inherited
- Relationships:
  - `project()` - BelongsTo -> Project

