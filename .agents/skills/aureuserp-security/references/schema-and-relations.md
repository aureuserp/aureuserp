# security schema and relationships

> Generated from the current migrations and models. Read the named migration/model before changing a column because later migrations may modify earlier definitions.

## `roles`

- Defined/altered by: `database/migrations/tenant/2025_08_21_082229_alter_roles_table.php`

### Column, key, and index definitions

- `$table->boolean('is_default')->default(false)->after('id');`

### Foreign-key links

- No explicit foreign key was found in this plugin's migrations. Check later migrations and inherited tables.

### Code touching this table directly

- `app/Actions/Edge/PullSyncUpdates.php`
- `app/Jobs/ProvisionTenantDatabase.php`
- `plugins/webkul/plugin-manager/src/Console/Commands/InstallERP.php`
- `plugins/webkul/security/src/Filament/Resources/UserResource.php`
- `plugins/webkul/security/src/Filament/Resources/UserResource/Pages/CreateUser.php`
- `plugins/webkul/security/src/Filament/Resources/UserResource/Schemas/UserForm.php`
- `plugins/webkul/security/src/Filament/Resources/UserResource/Schemas/UserInfolist.php`
- `plugins/webkul/security/src/Filament/Resources/UserResource/Tables/UsersTable.php`
- `plugins/webkul/security/src/Http/Resources/V1/PermissionResource.php`
- `plugins/webkul/security/src/PermissionRegistrar.php`
- `plugins/webkul/security/src/SecurityServiceProvider.php`

## `teams`

- Defined/altered by: `database/migrations/tenant/2024_11_12_125715_create_teams_table.php`, `database/migrations/tenant/2025_08_01_071239_alter_teams_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->string('name');`
- `$table->timestamps();`
- `$table->unsignedBigInteger('creator_id')->nullable()->after('id');`
- `$table->foreign('creator_id') ->references('id') ->on('users') ->nullOnDelete();`

### Foreign-key links

- `creator_id` -> `users.id` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/maintenance/src/Filament/Clusters/Configurations/Resources/TeamResource/Pages/ManageTeams.php`
- `plugins/webkul/maintenance/src/MaintenanceServiceProvider.php`
- `plugins/webkul/maintenance/src/Models/Team.php`
- `plugins/webkul/sales/src/Models/Team.php`
- `plugins/webkul/sales/src/SaleServiceProvider.php`
- `plugins/webkul/security/src/Bouncer.php`
- `plugins/webkul/security/src/Filament/Resources/UserResource/Schemas/UserForm.php`
- `plugins/webkul/security/src/Filament/Resources/UserResource/Schemas/UserInfolist.php`
- `plugins/webkul/security/src/Filament/Resources/UserResource/Tables/UsersTable.php`
- `plugins/webkul/security/src/Models/User.php`
- `plugins/webkul/security/src/PermissionRegistrar.php`
- `plugins/webkul/security/src/SecurityServiceProvider.php`
- `plugins/webkul/security/src/Traits/HasScopedPermissions.php`

## `user_invitations`

- Defined/altered by: `database/migrations/tenant/2024_11_11_112529_create_user_invitations_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->string('email');`
- `$table->timestamps();`

### Foreign-key links

- No explicit foreign key was found in this plugin's migrations. Check later migrations and inherited tables.

### Code touching this table directly

- `plugins/webkul/security/src/Models/Invitation.php`
- `plugins/webkul/security/src/SecurityServiceProvider.php`

## `user_team`

- Defined/altered by: `database/migrations/tenant/2024_11_12_130019_create_user_team_table.php`

### Column, key, and index definitions

- `$table->unsignedBigInteger('user_id');`
- `$table->unsignedBigInteger('team_id');`
- `$table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();`
- `$table->foreign('team_id')->references('id')->on('teams')->cascadeOnDelete();`

### Foreign-key links

- `user_id` -> `users.id` with `->cascadeOnDelete()`
- `team_id` -> `teams.id` with `->cascadeOnDelete()`

### Code touching this table directly

- `plugins/webkul/security/src/Bouncer.php`
- `plugins/webkul/security/src/Models/Team.php`
- `plugins/webkul/security/src/Models/User.php`
- `plugins/webkul/security/src/SecurityServiceProvider.php`

## `users`

- Defined/altered by: `database/migrations/tenant/2024_12_10_101127_add_default_company_id_column_to_users_table.php`, `database/migrations/tenant/2024_12_13_130906_add_partner_id_to_users_table.php`, `database/migrations/tenant/2025_08_01_073954_alter_users_table.php`, `database/migrations/tenant/2025_08_21_101646_alter_users_table.php`, `database/migrations/tenant/2026_01_23_074142_add_multi_factor_auth_columns_in_users_table.php`, `database/migrations/tenant/2026_11_06_123132_add_edge_login_fields_to_users_table.php`

### Column, key, and index definitions

- `$table->foreignId('default_company_id') ->nullable() ->constrained('companies') ->restrictOnDelete();`
- `$table->foreignId('partner_id') ->nullable() ->constrained('partners_partners') ->restrictOnDelete();`
- `$table->unsignedBigInteger('creator_id')->nullable()->after('id');`
- `$table->foreign('creator_id') ->references('id') ->on('users') ->nullOnDelete();`
- `$table->boolean('is_default')->default(false)->after('id');`
- `$table->text('app_authentication_secret')->nullable();`
- `$table->text('app_authentication_recovery_codes')->nullable();`
- `$table->boolean('has_email_authentication')->default(false);`
- `$table->string('user_id', 50)->nullable()->unique()->after('id');`
- `$table->text('edge_password_hash')->nullable()->after('password');`
- `$table->timestamp('edge_credentials_updated_at')->nullable()->after('edge_password_hash');`

### Foreign-key links

- `default_company_id` -> `companies` with `->restrictOnDelete()`
- `partner_id` -> `partners_partners` with `->restrictOnDelete()`
- `creator_id` -> `users.id` with `->nullOnDelete()`

### Code touching this table directly

- `app/Actions/Edge/ProcessSyncInboxEvents.php`
- `app/Actions/Edge/PullSyncUpdates.php`
- `plugins/webkul/accounting/src/Filament/Clusters/Reporting/Pages/PartnerLedger.php`
- `plugins/webkul/accounts/src/Filament/Resources/PartnerResource.php`
- `plugins/webkul/accounts/src/Http/Requests/InvoiceRequest.php`
- `plugins/webkul/chatter/src/Services/ChatterNotificationService.php`
- `plugins/webkul/chatter/src/Traits/HasChatter.php`
- `plugins/webkul/contacts/src/Filament/Resources/PartnerResource.php`
- `plugins/webkul/employees/src/Filament/Resources/DepartmentResource/Pages/ManageEmployee.php`
- `plugins/webkul/employees/src/Filament/Resources/EmployeeResource/Pages/ListEmployees.php`
- `plugins/webkul/inventories/src/Http/Requests/OperationRequest.php`
- `plugins/webkul/inventories/src/Http/Requests/ProductQuantityRequest.php`
- `plugins/webkul/inventories/src/Http/Requests/ProductRequest.php`
- `plugins/webkul/maintenance/src/Filament/Clusters/Configurations/Resources/TeamResource/Schemas/TeamForm.php`
- `plugins/webkul/maintenance/src/Filament/Clusters/Configurations/Resources/TeamResource/Tables/TeamsTable.php`
- `plugins/webkul/maintenance/src/MaintenanceServiceProvider.php`
- `plugins/webkul/maintenance/src/Models/Team.php`
- `plugins/webkul/partners/src/Filament/Resources/PartnerResource/Pages/ManageContacts.php`
- `plugins/webkul/partners/src/Http/Requests/PartnerRequest.php`
- `plugins/webkul/products/src/Http/Requests/ProductRequest.php`
- `plugins/webkul/projects/src/Filament/Resources/ProjectResource/Pages/ManageTasks.php`
- `plugins/webkul/projects/src/Filament/Resources/TaskResource/Pages/ListTasks.php`
- `plugins/webkul/projects/src/Filament/Resources/TaskResource/Pages/ManageSubTasks.php`
- `plugins/webkul/projects/src/Filament/Resources/TaskResource/RelationManagers/SubTasksRelationManager.php`
- `plugins/webkul/projects/src/Filament/Resources/TaskResource/Schemas/TaskForm.php`
- `plugins/webkul/projects/src/Filament/Resources/TaskResource/Schemas/TaskInfolist.php`
- `plugins/webkul/projects/src/Filament/Resources/TaskResource/Tables/TasksTable.php`
- `plugins/webkul/projects/src/Filament/Widgets/StatsOverviewWidget.php`
- `plugins/webkul/projects/src/Filament/Widgets/TaskByStageChart.php`
- `plugins/webkul/projects/src/Filament/Widgets/TaskByStateChart.php`
- `plugins/webkul/projects/src/Filament/Widgets/TopAssigneesWidget.php`
- `plugins/webkul/projects/src/Http/Controllers/API/V1/TaskController.php`
- `plugins/webkul/projects/src/Http/Requests/ProjectRequest.php`
- `plugins/webkul/projects/src/Http/Requests/TaskRequest.php`
- `plugins/webkul/projects/src/Http/Resources/V1/TaskResource.php`
- `plugins/webkul/projects/src/Models/Task.php`
- `plugins/webkul/projects/src/Policies/TaskPolicy.php`
- `plugins/webkul/projects/src/Policies/TimesheetPolicy.php`
- `plugins/webkul/projects/src/ProjectServiceProvider.php`
- `plugins/webkul/purchases/src/Filament/Admin/Clusters/Orders/Resources/VendorResource.php`
- … 33 additional files; search the table name before editing.

# Model map

## `Company`

- File: `src/Models/Company.php`
- Explicit table: Eloquent convention / inherited
- Relationships: none declared in this class.

## `Invitation`

- File: `src/Models/Invitation.php`
- Explicit table: `user_invitations`
- Relationships: none declared in this class.

## `Permission`

- File: `src/Models/Permission.php`
- Explicit table: Eloquent convention / inherited
- Relationships: none declared in this class.

## `Role`

- File: `src/Models/Role.php`
- Explicit table: Eloquent convention / inherited
- Relationships: none declared in this class.

## `OwnershipScope`

- File: `src/Models/Scopes/OwnershipScope.php`
- Explicit table: Eloquent convention / inherited
- Relationships: none declared in this class.

## `Team`

- File: `src/Models/Team.php`
- Explicit table: Eloquent convention / inherited
- Relationships:
  - `creator()` - BelongsTo -> User via `creator_id`
  - `users()` - BelongsToMany -> User

## `User`

- File: `src/Models/User.php`
- Explicit table: Eloquent convention / inherited
- Relationships:
  - `creator()` - BelongsTo -> User via `creator_id`
  - `teams()` - BelongsToMany -> Team
  - `employee()` - HasOne -> Employee via `user_id`
  - `departments()` - HasMany -> Department via `manager_id`
  - `companies()` - HasMany -> Company
  - `partner()` - BelongsTo -> Partner via `partner_id`
  - `allowedCompanies()` - BelongsToMany -> Company
  - `defaultCompany()` - BelongsTo -> Company via `default_company_id`

