# security code map

> Generated from the current repository by `aureuserp-plugin-builder/scripts/refresh_plugin_maps.php`. Regenerate after structural changes; add business invariants to `SKILL.md`, not here.

## Package wiring

- Root: `plugins/webkul/security`
- Namespace mappings: `Webkul\Security\ => src/`, `Webkul\Security\Database\Factories\ => database/factories/`, `Webkul\Security\Database\Seeders\ => database/seeders/`
- Laravel providers: `Webkul\Security\SecurityServiceProvider`
- Declared plugin dependencies: none
- Route files: `routes/api.php`, `routes/web.php`

## Persistence

### Tables created

- `teams`
- `user_invitations`
- `user_team`

### Existing tables altered

- `roles`
- `teams`
- `users`

### Models

- `src/Models/Company.php`
- `src/Models/Invitation.php`
- `src/Models/Permission.php`
- `src/Models/Role.php`
- `src/Models/Scopes/OwnershipScope.php`
- `src/Models/Team.php`
- `src/Models/User.php`

### Model relationship methods

- `Team::creator() -> BelongsTo`
- `Team::users() -> BelongsTo`
- `User::allowedCompanies() -> BelongsTo`
- `User::companies() -> HasMany`
- `User::creator() -> BelongsTo`
- `User::defaultCompany() -> BelongsTo`
- `User::departments() -> HasMany`
- `User::employee() -> HasOne`
- `User::partner() -> BelongsTo`
- `User::teams() -> BelongsTo`

## Application entry points

### Actions

- None found

### Services

- None found

### Enums

- `src/Enums/CompanyStatus.php`
- `src/Enums/PermissionType.php`

### Jobs

- None found

### Events and listeners

- None found

### Controllers

- `src/Http/Controllers/API/V1/AuthController.php`
- `src/Http/Controllers/API/V1/Controller.php`

### Form requests

- None found

### API resources

- `src/Http/Resources/V1/InvitationResource.php`
- `src/Http/Resources/V1/PermissionResource.php`
- `src/Http/Resources/V1/RoleResource.php`
- `src/Http/Resources/V1/TeamResource.php`
- `src/Http/Resources/V1/UserResource.php`

### Policies

- `src/Policies/CompanyPolicy.php`
- `src/Policies/RolePolicy.php`
- `src/Policies/TeamPolicy.php`
- `src/Policies/UserPolicy.php`

## Filament surface

- `src/Filament/Clusters/Settings/Pages/ManageActivity.php`
- `src/Filament/Clusters/Settings/Pages/ManageCurrency.php`
- `src/Filament/Clusters/Settings/Pages/ManageUsers.php`
- `src/Filament/Resources/CompanyResource.php`
- `src/Filament/Resources/CompanyResource/Pages/CreateCompany.php`
- `src/Filament/Resources/CompanyResource/Pages/EditCompany.php`
- `src/Filament/Resources/CompanyResource/Pages/ListCompanies.php`
- `src/Filament/Resources/CompanyResource/Pages/ViewCompany.php`
- `src/Filament/Resources/CompanyResource/RelationManagers/BranchesRelationManager.php`
- `src/Filament/Resources/RoleResource.php`
- `src/Filament/Resources/RoleResource/Pages/CreateRole.php`
- `src/Filament/Resources/RoleResource/Pages/EditRole.php`
- `src/Filament/Resources/RoleResource/Pages/ListRoles.php`
- `src/Filament/Resources/RoleResource/Pages/ViewRole.php`
- `src/Filament/Resources/RoleResource/Schemas/RoleForm.php`
- `src/Filament/Resources/RoleResource/Tables/RolesTable.php`
- `src/Filament/Resources/TeamResource.php`
- `src/Filament/Resources/TeamResource/Pages/ManageTeams.php`
- `src/Filament/Resources/TeamResource/Schemas/TeamForm.php`
- `src/Filament/Resources/TeamResource/Schemas/TeamInfolist.php`
- `src/Filament/Resources/TeamResource/Tables/TeamsTable.php`
- `src/Filament/Resources/UserResource.php`
- `src/Filament/Resources/UserResource/Pages/CreateUser.php`
- `src/Filament/Resources/UserResource/Pages/EditUser.php`
- `src/Filament/Resources/UserResource/Pages/ListUsers.php`
- `src/Filament/Resources/UserResource/Pages/ViewUsers.php`
- `src/Filament/Resources/UserResource/Schemas/UserForm.php`
- `src/Filament/Resources/UserResource/Schemas/UserInfolist.php`
- `src/Filament/Resources/UserResource/Tables/UsersTable.php`

## Cross-plugin namespaces imported

- `Employee`
- `Field`
- `Partner`
- `PluginManager`
- `Project`
- `Support`

## Existing tests

- None found
