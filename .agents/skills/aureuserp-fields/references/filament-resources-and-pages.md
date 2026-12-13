# fields Filament resources and pages

> Generated from the current Filament PHP classes. Field/action lists show the editable and visible surface; inspect callbacks, policies, and services for conditional effects.

## `FieldResource`

- File: `src/Filament/Resources/FieldResource.php`
- Model: `Field::class`
- Registered pages/routes:
  - `index` -> `ListFields` at `/`
  - `create` -> `CreateField` at `/create`
  - `edit` -> `EditField` at `/{record}/edit`
- Form/table/infolist fields discovered: `TextInput: name`, `TextInput: code`, `Repeater: options`, `Select: type`, `Select: input_type`, `Toggle: is_multiselect`, `TextInput: sort`, `Select: plugin`, `Select: customizable_type`, `Repeater: validations`, `Select: validation`, `TextInput: field`, `TextInput: value`, `Repeater: settings`, `Select: setting`, `Select: value`, `Toggle: use_in_table`, `Repeater: table_settings`, `Repeater: infolist_settings`, `TextColumn: code`, `TextColumn: name`, `TextColumn: type`, `TextColumn: customizable_type`, `TextColumn: created_at`
- Actions discovered: `DeleteAction`, `CreateAction`, `EditAction`, `RestoreAction`, `ForceDeleteAction`, `RestoreBulkAction`, `DeleteBulkAction`, `ForceDeleteBulkAction`
- Action effects:
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
  - `CreateAction` - creates a model record through the resource form.
  - `EditAction` - updates the selected model record.
  - `RestoreAction` - restores a soft-deleted record.
  - `ForceDeleteAction` - permanently deletes a soft-deleted record.
  - `RestoreBulkAction` - inspect the configured callback and target records before changing it.
  - `DeleteBulkAction` - inspect the configured callback and target records before changing it.
  - `ForceDeleteBulkAction` - inspect the configured callback and target records before changing it.
- Supporting classes:
  - `src/Filament/Resources/FieldResource/Pages/CreateField.php` - Creates a new model record through the resource form.
  - `src/Filament/Resources/FieldResource/Pages/EditField.php` - Updates an existing model record and may expose delete/restore actions.
  - `src/Filament/Resources/FieldResource/Pages/ListFields.php` - Lists records with filters, bulk actions, saved views, and navigation to CRUD pages.
  - `src/Filament/Resources/FieldResource/Schemas/FieldForm.php`
  - `src/Filament/Resources/FieldResource/Tables/FieldsTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

