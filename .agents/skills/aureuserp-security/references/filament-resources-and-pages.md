# security Filament resources and pages

> Generated from the current Filament PHP classes. Field/action lists show the editable and visible surface; inspect callbacks, policies, and services for conditional effects.

## `CompanyResource`

- File: `src/Filament/Resources/CompanyResource.php`
- Model: `Company::class`
- Registered pages/routes:
  - `index` -> `ListCompanies` at `/`
  - `create` -> `CreateCompany` at `/create`
  - `view` -> `ViewCompany` at `/{record}`
  - `edit` -> `EditCompany` at `/{record}/edit`
- Form/table/infolist fields discovered: none in local class (possibly inherited)
- Actions discovered: none in local class (possibly inherited)
- Supporting classes:
  - `src/Filament/Resources/CompanyResource/Pages/CreateCompany.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Resources/CompanyResource/Pages/EditCompany.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Resources/CompanyResource/Pages/ListCompanies.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Resources/CompanyResource/Pages/ViewCompany.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Resources/CompanyResource/RelationManagers/BranchesRelationManager.php` - Inspect the parent class and actions to determine mutation and navigation effects.

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `RoleResource`

- File: `src/Filament/Resources/RoleResource.php`
- Model: inherited/dynamic
- Registered pages/routes:
  - `index` -> `ListRoles` at `/`
  - `create` -> `CreateRole` at `/create`
  - `view` -> `ViewRole` at `/{record}`
  - `edit` -> `EditRole` at `/{record}/edit`
- Form/table/infolist fields discovered: `TextInput: name`, `Select: guard_name`, `Hidden: permissions_sync_mode`, `Toggle: select_all`, `TextColumn: name`, `TextColumn: guard_name`, `TextColumn: permissions_count`, `TextColumn: updated_at`
- Actions discovered: `DeleteAction`, `CreateAction`, `EditAction`, `DeleteBulkAction`
- Action effects:
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
  - `CreateAction` - creates a model record through the resource form.
  - `EditAction` - updates the selected model record.
  - `DeleteBulkAction` - inspect the configured callback and target records before changing it.
- Supporting classes:
  - `src/Filament/Resources/RoleResource/Pages/CreateRole.php` - Creates a new model record through the resource form.
  - `src/Filament/Resources/RoleResource/Pages/EditRole.php` - Updates an existing model record and may expose delete/restore actions.
  - `src/Filament/Resources/RoleResource/Pages/ListRoles.php` - Lists records with filters, bulk actions, saved views, and navigation to CRUD pages.
  - `src/Filament/Resources/RoleResource/Pages/ViewRole.php` - Displays a read-only record/infolist and record actions.
  - `src/Filament/Resources/RoleResource/Schemas/RoleForm.php`
  - `src/Filament/Resources/RoleResource/Tables/RolesTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `TeamResource`

- File: `src/Filament/Resources/TeamResource.php`
- Model: `Team::class`
- Registered pages/routes:
  - `index` -> `ManageTeams` at `/`
- Form/table/infolist fields discovered: `TextInput: name`, `TextEntry: name`, `TextColumn: name`, `TextColumn: creator.name`
- Actions discovered: `CreateAction`, `ViewAction`, `EditAction`, `DeleteAction`
- Action effects:
  - `CreateAction` - creates a model record through the resource form.
  - `ViewAction` - opens a read-only record view.
  - `EditAction` - updates the selected model record.
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
- Supporting classes:
  - `src/Filament/Resources/TeamResource/Pages/ManageTeams.php` - Hosts a combined record table; mutations exist only when its header/table actions register them.
  - `src/Filament/Resources/TeamResource/Schemas/TeamForm.php`
  - `src/Filament/Resources/TeamResource/Schemas/TeamInfolist.php`
  - `src/Filament/Resources/TeamResource/Tables/TeamsTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `UserResource`

- File: `src/Filament/Resources/UserResource.php`
- Model: `User::class`
- Registered pages/routes:
  - `index` -> `ListUsers` at `/`
  - `create` -> `CreateUser` at `/create`
  - `edit` -> `EditUser` at `/{record}/edit`
  - `view` -> `ViewUsers` at `/{record}`
- Form/table/infolist fields discovered: `TextInput: new_password`, `TextInput: new_password_confirmation`, `TextInput: email`, `TextInput: name`, `TextInput: user_id`, `TextInput: edge_pin`, `TextInput: password`, `TextInput: password_confirmation`, `Select: roles`, `Select: resource_permission`, `Select: teams`, `FileUpload: avatar`, `Select: language`, `Toggle: is_active`, `Select: allowed_companies`, `Select: default_company_id`, `TextEntry: name`, `TextEntry: email`, `TextEntry: user_id`, `TextEntry: language`, `TextEntry: roles.name`, `TextEntry: teams.name`, `TextEntry: resource_permission`, `ImageEntry: partner.avatar`, `TextEntry: allowedCompanies.name`, `TextEntry: defaultCompany.name`, `IconEntry: is_active`, `ImageColumn: partner.avatar`, `TextColumn: name`, `TextColumn: user_id`, `TextColumn: email`, `TextColumn: teams.name`, `TextColumn: roles.name`, `TextColumn: resource_permission`, `TextColumn: defaultCompany.name`, `TextColumn: allowedCompanies.name`, `TextColumn: created_at`, `TextColumn: updated_at`
- Actions discovered: `Action: changePassword`, `ViewAction`, `DeleteAction`, `CreateAction`, `Action: inviteUser`, `EditAction`, `RestoreAction`, `DeleteBulkAction`, `ForceDeleteBulkAction`, `RestoreBulkAction`
- Action effects:
  - `Action: changePassword` - runs a custom callback/service; inspect authorization, transaction boundaries, and downstream effects.
  - `ViewAction` - opens a read-only record view.
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
  - `CreateAction` - creates a model record through the resource form.
  - `Action: inviteUser` - runs a custom callback/service; inspect authorization, transaction boundaries, and downstream effects.
  - `EditAction` - updates the selected model record.
  - `RestoreAction` - restores a soft-deleted record.
  - `DeleteBulkAction` - inspect the configured callback and target records before changing it.
  - `ForceDeleteBulkAction` - inspect the configured callback and target records before changing it.
  - `RestoreBulkAction` - inspect the configured callback and target records before changing it.
- Supporting classes:
  - `src/Filament/Resources/UserResource/Pages/CreateUser.php` - Creates a new model record through the resource form.
  - `src/Filament/Resources/UserResource/Pages/EditUser.php` - Updates an existing model record and may expose delete/restore actions.
  - `src/Filament/Resources/UserResource/Pages/ListUsers.php` - Lists records with filters, bulk actions, saved views, and navigation to CRUD pages.
  - `src/Filament/Resources/UserResource/Pages/ViewUsers.php` - Displays a read-only record/infolist and record actions.
  - `src/Filament/Resources/UserResource/Schemas/UserForm.php`
  - `src/Filament/Resources/UserResource/Schemas/UserInfolist.php`
  - `src/Filament/Resources/UserResource/Tables/UsersTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

# Standalone/custom pages

- `src/Filament/Clusters/Settings/Pages/ManageActivity.php` - Persists application/plugin settings rather than a normal Eloquent resource. Actions: `Action: manageActivityTypes`.
- `src/Filament/Clusters/Settings/Pages/ManageCurrency.php` - Persists application/plugin settings rather than a normal Eloquent resource.
- `src/Filament/Clusters/Settings/Pages/ManageUsers.php` - Persists application/plugin settings rather than a normal Eloquent resource.
