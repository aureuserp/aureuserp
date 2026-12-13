# maintenance Filament resources and pages

> Generated from the current Filament PHP classes. Field/action lists show the editable and visible surface; inspect callbacks, policies, and services for conditional effects.

## `EquipmentCategoryResource`

- File: `src/Filament/Clusters/Configurations/Resources/EquipmentCategoryResource.php`
- Model: `EquipmentCategory::class`
- Registered pages/routes:
  - `index` -> `ListEquipmentCategories` at `/`
  - `create` -> `CreateEquipmentCategory` at `/create`
  - `view` -> `ViewEquipmentCategory` at `/{record}`
  - `edit` -> `EditEquipmentCategory` at `/{record}/edit`
- Form/table/infolist fields discovered: `TextInput: name`, `Select: technician_user_id`, `Select: company_id`, `Textarea: note`, `TextEntry: name`, `TextEntry: technician.name`, `TextEntry: company.name`, `TextEntry: note`, `TextColumn: name`, `TextColumn: technician.name`, `TextColumn: company.name`, `TextColumn: created_at`
- Actions discovered: `ViewAction`, `DeleteAction`, `CreateAction`, `EditAction`, `DeleteBulkAction`
- Action effects:
  - `ViewAction` - opens a read-only record view.
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
  - `CreateAction` - creates a model record through the resource form.
  - `EditAction` - updates the selected model record.
  - `DeleteBulkAction` - inspect the configured callback and target records before changing it.
- Supporting classes:
  - `src/Filament/Clusters/Configurations/Resources/EquipmentCategoryResource/Pages/CreateEquipmentCategory.php` - Creates a new model record through the resource form.
  - `src/Filament/Clusters/Configurations/Resources/EquipmentCategoryResource/Pages/EditEquipmentCategory.php` - Updates an existing model record and may expose delete/restore actions.
  - `src/Filament/Clusters/Configurations/Resources/EquipmentCategoryResource/Pages/ListEquipmentCategories.php` - Lists records with filters, bulk actions, saved views, and navigation to CRUD pages.
  - `src/Filament/Clusters/Configurations/Resources/EquipmentCategoryResource/Pages/ViewEquipmentCategory.php` - Displays a read-only record/infolist and record actions.
  - `src/Filament/Clusters/Configurations/Resources/EquipmentCategoryResource/Schemas/EquipmentCategoryForm.php`
  - `src/Filament/Clusters/Configurations/Resources/EquipmentCategoryResource/Schemas/EquipmentCategoryInfolist.php`
  - `src/Filament/Clusters/Configurations/Resources/EquipmentCategoryResource/Tables/EquipmentCategoriesTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `StageResource`

- File: `src/Filament/Clusters/Configurations/Resources/StageResource.php`
- Model: `Stage::class`
- Registered pages/routes:
  - `index` -> `ManageStages` at `/`
- Form/table/infolist fields discovered: `TextInput: name`, `Toggle: done`, `TextEntry: name`, `IconEntry: done`, `TextColumn: name`, `IconColumn: done`, `TextColumn: created_at`
- Actions discovered: `CreateAction`, `EditAction`, `DeleteAction`, `DeleteBulkAction`
- Action effects:
  - `CreateAction` - creates a model record through the resource form.
  - `EditAction` - updates the selected model record.
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
  - `DeleteBulkAction` - inspect the configured callback and target records before changing it.
- Supporting classes:
  - `src/Filament/Clusters/Configurations/Resources/StageResource/Pages/ManageStages.php` - Hosts a combined record table; mutations exist only when its header/table actions register them.
  - `src/Filament/Clusters/Configurations/Resources/StageResource/Schemas/StageForm.php`
  - `src/Filament/Clusters/Configurations/Resources/StageResource/Schemas/StageInfolist.php`
  - `src/Filament/Clusters/Configurations/Resources/StageResource/Tables/StagesTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `TeamResource`

- File: `src/Filament/Clusters/Configurations/Resources/TeamResource.php`
- Model: `Team::class`
- Registered pages/routes:
  - `index` -> `ManageTeams` at `/`
- Form/table/infolist fields discovered: `TextInput: name`, `Select: users`, `Select: company_id`, `TextColumn: name`, `TextColumn: company.name`, `TextColumn: users.name`, `TextColumn: created_at`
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
  - `src/Filament/Clusters/Configurations/Resources/TeamResource/Pages/ManageTeams.php` - Hosts a combined record table; mutations exist only when its header/table actions register them.
  - `src/Filament/Clusters/Configurations/Resources/TeamResource/Schemas/TeamForm.php`
  - `src/Filament/Clusters/Configurations/Resources/TeamResource/Tables/TeamsTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `MaintenanceRequestResource`

- File: `src/Filament/Clusters/Maintenance/Resources/MaintenanceRequestResource.php`
- Model: `MaintenanceRequest::class`
- Registered pages/routes:
  - `index` -> `ListMaintenanceRequests` at `/`
  - `create` -> `CreateMaintenanceRequest` at `/create`
  - `view` -> `ViewMaintenanceRequest` at `/{record}`
  - `edit` -> `EditMaintenanceRequest` at `/{record}/edit`
- Form/table/infolist fields discovered: `TextInput: name`, `Select: equipment_id`, `Select: category_id`, `DatePicker: requested_at`, `Radio: maintenance_type`, `Checkbox: recurring_maintenance`, `TextInput: repeat_interval`, `Select: repeat_unit`, `Select: repeat_type`, `Textarea: description`, `Radio: instruction_type`, `FileUpload: instruction_pdf`, `TextInput: instruction_google_slide`, `Textarea: instruction_text`, `Select: maintenance_team_id`, `Select: user_id`, `DateTimePicker: scheduled_at`, `TextInput: duration`, `TextInput: priority`, `Select: company_id`, `TextEntry: name`, `TextEntry: equipment.name`, `TextEntry: category.name`, `TextEntry: requested_at`, `TextEntry: maintenance_type`, `TextEntry: description`, `TextEntry: team.name`, `TextEntry: user.name`, `TextEntry: scheduled_at`, `TextEntry: duration`, `TextEntry: priority`, `TextEntry: company.name`, `TextColumn: name`, `TextColumn: creator.name`, `TextColumn: user.name`, `TextColumn: category.name`, `TextColumn: stage.name`, `TextColumn: company.name`
- Actions discovered: `ChatterAction`, `DeleteAction`, `CreateAction`, `ActivityTableAction`, `ViewAction`, `EditAction`, `RestoreAction`, `ForceDeleteAction`, `RestoreBulkAction`, `DeleteBulkAction`, `ForceDeleteBulkAction`
- Action effects:
  - `ChatterAction` - inspect the configured callback and target records before changing it.
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
  - `CreateAction` - creates a model record through the resource form.
  - `ActivityTableAction` - inspect the configured callback and target records before changing it.
  - `ViewAction` - opens a read-only record view.
  - `EditAction` - updates the selected model record.
  - `RestoreAction` - restores a soft-deleted record.
  - `ForceDeleteAction` - permanently deletes a soft-deleted record.
  - `RestoreBulkAction` - inspect the configured callback and target records before changing it.
  - `DeleteBulkAction` - inspect the configured callback and target records before changing it.
  - `ForceDeleteBulkAction` - inspect the configured callback and target records before changing it.
- Supporting classes:
  - `src/Filament/Clusters/Maintenance/Resources/MaintenanceRequestResource/Pages/CreateMaintenanceRequest.php` - Creates a new model record through the resource form.
  - `src/Filament/Clusters/Maintenance/Resources/MaintenanceRequestResource/Pages/EditMaintenanceRequest.php` - Updates an existing model record and may expose delete/restore actions.
  - `src/Filament/Clusters/Maintenance/Resources/MaintenanceRequestResource/Pages/ListMaintenanceRequests.php` - Lists records with filters, bulk actions, saved views, and navigation to CRUD pages.
  - `src/Filament/Clusters/Maintenance/Resources/MaintenanceRequestResource/Pages/ViewMaintenanceRequest.php` - Displays a read-only record/infolist and record actions.
  - `src/Filament/Clusters/Maintenance/Resources/MaintenanceRequestResource/Schemas/MaintenanceRequestForm.php`
  - `src/Filament/Clusters/Maintenance/Resources/MaintenanceRequestResource/Schemas/MaintenanceRequestInfolist.php`
  - `src/Filament/Clusters/Maintenance/Resources/MaintenanceRequestResource/Tables/MaintenanceRequestsTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `EquipmentResource`

- File: `src/Filament/Resources/EquipmentResource.php`
- Model: `Equipment::class`
- Registered pages/routes:
  - `index` -> `ListEquipment` at `/`
  - `create` -> `CreateEquipment` at `/create`
  - `view` -> `ViewEquipment` at `/{record}`
  - `edit` -> `EditEquipment` at `/{record}/edit`
- Form/table/infolist fields discovered: `TextInput: name`, `Textarea: note`, `Select: partner_id`, `TextInput: partner_ref`, `TextInput: model`, `TextInput: serial_no`, `DatePicker: effective_date`, `TextInput: cost`, `DatePicker: warranty_date`, `Select: category_id`, `Select: maintenance_team_id`, `Select: company_id`, `Select: technician_user_id`, `Select: owner_user_id`, `TextInput: location`, `TextInput: expected_mtbf`, `TextEntry: name`, `TextEntry: note`, `TextEntry: partner.name`, `TextEntry: partner_ref`, `TextEntry: model`, `TextEntry: serial_no`, `TextEntry: effective_date`, `TextEntry: cost`, `TextEntry: warranty_date`, `TextEntry: category.name`, `TextEntry: team.name`, `TextEntry: company.name`, `TextEntry: technician.name`, `TextEntry: owner.name`, `TextEntry: location`, `TextEntry: expected_mtbf`, `TextEntry: maintenance_count`, `TextEntry: maintenance_open_count`, `TextEntry: assigned_at`, `TextEntry: scraped_at`, `TextColumn: name`, `TextColumn: owner.name`, `TextColumn: serial_no`, `TextColumn: technician.name`, `TextColumn: category.name`, `TextColumn: company.name`, `TextColumn: created_at`
- Actions discovered: `ViewAction`, `DeleteAction`, `CreateAction`, `EditAction`, `RestoreAction`, `ForceDeleteAction`, `RestoreBulkAction`, `DeleteBulkAction`, `ForceDeleteBulkAction`
- Action effects:
  - `ViewAction` - opens a read-only record view.
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
  - `CreateAction` - creates a model record through the resource form.
  - `EditAction` - updates the selected model record.
  - `RestoreAction` - restores a soft-deleted record.
  - `ForceDeleteAction` - permanently deletes a soft-deleted record.
  - `RestoreBulkAction` - inspect the configured callback and target records before changing it.
  - `DeleteBulkAction` - inspect the configured callback and target records before changing it.
  - `ForceDeleteBulkAction` - inspect the configured callback and target records before changing it.
- Supporting classes:
  - `src/Filament/Resources/EquipmentResource/Pages/CreateEquipment.php` - Creates a new model record through the resource form.
  - `src/Filament/Resources/EquipmentResource/Pages/EditEquipment.php` - Updates an existing model record and may expose delete/restore actions.
  - `src/Filament/Resources/EquipmentResource/Pages/ListEquipment.php` - Lists records with filters, bulk actions, saved views, and navigation to CRUD pages.
  - `src/Filament/Resources/EquipmentResource/Pages/ViewEquipment.php` - Displays a read-only record/infolist and record actions.
  - `src/Filament/Resources/EquipmentResource/Schemas/EquipmentForm.php`
  - `src/Filament/Resources/EquipmentResource/Schemas/EquipmentInfolist.php`
  - `src/Filament/Resources/EquipmentResource/Tables/EquipmentTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

# Standalone/custom pages

- `src/Filament/Clusters/Maintenance/Pages/Calendar.php` - Aggregates operational data into widgets; it should not become a second source of truth.
