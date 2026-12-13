# maintenance code map

> Generated from the current repository by `aureuserp-plugin-builder/scripts/refresh_plugin_maps.php`. Regenerate after structural changes; add business invariants to `SKILL.md`, not here.

## Package wiring

- Root: `plugins/webkul/maintenance`
- Namespace mappings: `Webkul\Maintenance\ => src/`, `Webkul\Maintenance\Database\Factories\ => database/factories/`, `Webkul\Maintenance\Database\Seeders\ => database/seeders/`
- Laravel providers: `Webkul\Maintenance\MaintenanceServiceProvider`
- Declared plugin dependencies: none
- Route files: none

## Persistence

### Tables created

- `maintenance_equipment_categories`
- `maintenance_equipments`
- `maintenance_requests`
- `maintenance_stages`
- `maintenance_team_users`
- `maintenance_teams`

### Existing tables altered

- None found

### Models

- `src/Models/Equipment.php`
- `src/Models/EquipmentCategory.php`
- `src/Models/MaintenanceRequest.php`
- `src/Models/Stage.php`
- `src/Models/Team.php`

### Model relationship methods

- `Equipment::category() -> BelongsTo`
- `Equipment::company() -> BelongsTo`
- `Equipment::creator() -> BelongsTo`
- `Equipment::owner() -> BelongsTo`
- `Equipment::partner() -> BelongsTo`
- `Equipment::requests() -> HasMany`
- `Equipment::team() -> BelongsTo`
- `Equipment::technician() -> BelongsTo`
- `EquipmentCategory::company() -> BelongsTo`
- `EquipmentCategory::creator() -> BelongsTo`
- `EquipmentCategory::equipments() -> HasMany`
- `EquipmentCategory::requests() -> HasMany`
- `EquipmentCategory::technician() -> BelongsTo`
- `MaintenanceRequest::category() -> BelongsTo`
- `MaintenanceRequest::company() -> BelongsTo`
- `MaintenanceRequest::creator() -> BelongsTo`
- `MaintenanceRequest::equipment() -> BelongsTo`
- `MaintenanceRequest::stage() -> BelongsTo`
- `MaintenanceRequest::team() -> BelongsTo`
- `MaintenanceRequest::user() -> BelongsTo`
- `Stage::creator() -> BelongsTo`
- `Stage::requests() -> HasMany`
- `Team::company() -> BelongsTo`
- `Team::creator() -> BelongsTo`
- `Team::equipments() -> HasMany`
- `Team::requests() -> HasMany`
- `Team::users() -> BelongsTo`

## Application entry points

### Actions

- None found

### Services

- None found

### Enums

- `src/Enums/MaintenanceRepeatType.php`
- `src/Enums/MaintenanceRepeatUnit.php`
- `src/Enums/MaintenanceRequestType.php`

### Jobs

- None found

### Events and listeners

- None found

### Controllers

- None found

### Form requests

- None found

### API resources

- None found

### Policies

- `src/Policies/EquipmentCategoryPolicy.php`
- `src/Policies/EquipmentPolicy.php`
- `src/Policies/MaintenanceRequestPolicy.php`
- `src/Policies/StagePolicy.php`
- `src/Policies/TeamPolicy.php`

## Filament surface

- `src/Filament/Clusters/Configurations.php`
- `src/Filament/Clusters/Configurations/Resources/EquipmentCategoryResource.php`
- `src/Filament/Clusters/Configurations/Resources/EquipmentCategoryResource/Pages/CreateEquipmentCategory.php`
- `src/Filament/Clusters/Configurations/Resources/EquipmentCategoryResource/Pages/EditEquipmentCategory.php`
- `src/Filament/Clusters/Configurations/Resources/EquipmentCategoryResource/Pages/ListEquipmentCategories.php`
- `src/Filament/Clusters/Configurations/Resources/EquipmentCategoryResource/Pages/ViewEquipmentCategory.php`
- `src/Filament/Clusters/Configurations/Resources/EquipmentCategoryResource/Schemas/EquipmentCategoryForm.php`
- `src/Filament/Clusters/Configurations/Resources/EquipmentCategoryResource/Schemas/EquipmentCategoryInfolist.php`
- `src/Filament/Clusters/Configurations/Resources/EquipmentCategoryResource/Tables/EquipmentCategoriesTable.php`
- `src/Filament/Clusters/Configurations/Resources/StageResource.php`
- `src/Filament/Clusters/Configurations/Resources/StageResource/Pages/ManageStages.php`
- `src/Filament/Clusters/Configurations/Resources/StageResource/Schemas/StageForm.php`
- `src/Filament/Clusters/Configurations/Resources/StageResource/Schemas/StageInfolist.php`
- `src/Filament/Clusters/Configurations/Resources/StageResource/Tables/StagesTable.php`
- `src/Filament/Clusters/Configurations/Resources/TeamResource.php`
- `src/Filament/Clusters/Configurations/Resources/TeamResource/Pages/ManageTeams.php`
- `src/Filament/Clusters/Configurations/Resources/TeamResource/Schemas/TeamForm.php`
- `src/Filament/Clusters/Configurations/Resources/TeamResource/Tables/TeamsTable.php`
- `src/Filament/Clusters/Maintenance.php`
- `src/Filament/Clusters/Maintenance/Pages/Calendar.php`
- `src/Filament/Clusters/Maintenance/Resources/MaintenanceRequestResource.php`
- `src/Filament/Clusters/Maintenance/Resources/MaintenanceRequestResource/Pages/CreateMaintenanceRequest.php`
- `src/Filament/Clusters/Maintenance/Resources/MaintenanceRequestResource/Pages/EditMaintenanceRequest.php`
- `src/Filament/Clusters/Maintenance/Resources/MaintenanceRequestResource/Pages/ListMaintenanceRequests.php`
- `src/Filament/Clusters/Maintenance/Resources/MaintenanceRequestResource/Pages/ViewMaintenanceRequest.php`
- `src/Filament/Clusters/Maintenance/Resources/MaintenanceRequestResource/Schemas/MaintenanceRequestForm.php`
- `src/Filament/Clusters/Maintenance/Resources/MaintenanceRequestResource/Schemas/MaintenanceRequestInfolist.php`
- `src/Filament/Clusters/Maintenance/Resources/MaintenanceRequestResource/Tables/MaintenanceRequestsTable.php`
- `src/Filament/Resources/EquipmentResource.php`
- `src/Filament/Resources/EquipmentResource/Pages/CreateEquipment.php`
- `src/Filament/Resources/EquipmentResource/Pages/EditEquipment.php`
- `src/Filament/Resources/EquipmentResource/Pages/ListEquipment.php`
- `src/Filament/Resources/EquipmentResource/Pages/ViewEquipment.php`
- `src/Filament/Resources/EquipmentResource/Schemas/EquipmentForm.php`
- `src/Filament/Resources/EquipmentResource/Schemas/EquipmentInfolist.php`
- `src/Filament/Resources/EquipmentResource/Tables/EquipmentTable.php`
- `src/Filament/Widgets/MaintenanceCalendarWidget.php`

## Cross-plugin namespaces imported

- `Chatter`
- `Field`
- `FullCalendar`
- `Partner`
- `PluginManager`
- `Security`
- `Support`
- `TableViews`

## Existing tests

- None found
