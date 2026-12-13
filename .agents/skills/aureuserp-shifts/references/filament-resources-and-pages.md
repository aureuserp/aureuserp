# shifts Filament resources and pages

> Generated from the current Filament PHP classes. Field/action lists show the editable and visible surface; inspect callbacks, policies, and services for conditional effects.

## `ShiftResource`

- File: `src/Filament/Resources/ShiftResource.php`
- Model: `Shift::class`
- Registered pages/routes:
  - `index` -> `ManageShifts` at `/`
- Form/table/infolist fields discovered: `TextColumn: shift_number`, `TextColumn: company.name`, `TextColumn: user.name`, `TextColumn: vault.name`, `TextColumn: opening_float`, `TextColumn: status`, `TextColumn: opened_at`, `TextColumn: closed_at`
- Actions discovered: none in local class (possibly inherited)
- Supporting classes:
  - `src/Filament/Resources/ShiftResource/Pages/ManageShifts.php` - Hosts a combined record table; mutations exist only when its header/table actions register them.
  - `src/Filament/Resources/ShiftResource/Tables/ShiftsTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `VaultResource`

- File: `src/Filament/Resources/VaultResource.php`
- Model: `Vault::class`
- Registered pages/routes:
  - `index` -> `ManageVaults` at `/`
- Form/table/infolist fields discovered: `Select: company_id`, `TextInput: name`, `TextInput: code`, `Select: type`, `Toggle: is_active`, `Textarea: description`, `TextColumn: company.name`, `TextColumn: name`, `TextColumn: code`, `TextColumn: type`, `TextColumn: shifts_count`, `IconColumn: is_active`
- Actions discovered: `CreateAction`, `EditAction`
- Action effects:
  - `CreateAction` - creates a model record through the resource form.
  - `EditAction` - updates the selected model record.
- Supporting classes:
  - `src/Filament/Resources/VaultResource/Pages/ManageVaults.php` - Hosts a combined record table; mutations exist only when its header/table actions register them.
  - `src/Filament/Resources/VaultResource/Schemas/VaultForm.php`
  - `src/Filament/Resources/VaultResource/Tables/VaultsTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

