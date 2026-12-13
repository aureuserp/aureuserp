# shifts code map

> Generated from the current repository by `aureuserp-plugin-builder/scripts/refresh_plugin_maps.php`. Regenerate after structural changes; add business invariants to `SKILL.md`, not here.

## Package wiring

- Root: `plugins/webkul/shifts`
- Namespace mappings: `Webkul\Shifts\ => src/`
- Laravel providers: none declared in composer
- Declared plugin dependencies: none
- Route files: `routes/api.php`

## Persistence

### Tables created

- `cash_movements`
- `shift_reconciliations`
- `shifts`
- `shifts_vaults`

### Existing tables altered

- None found

### Models

- `src/Models/CashMovement.php`
- `src/Models/Shift.php`
- `src/Models/ShiftReconciliation.php`
- `src/Models/Vault.php`

### Model relationship methods

- `CashMovement::authorizedBy() -> BelongsTo`
- `CashMovement::company() -> BelongsTo`
- `CashMovement::shift() -> BelongsTo`
- `CashMovement::user() -> BelongsTo`
- `CashMovement::vault() -> BelongsTo`
- `Shift::closedByUser() -> BelongsTo`
- `Shift::company() -> BelongsTo`
- `Shift::movements() -> HasMany`
- `Shift::reconciliation() -> HasOne`
- `Shift::user() -> BelongsTo`
- `Shift::vault() -> BelongsTo`
- `ShiftReconciliation::approvedByUser() -> BelongsTo`
- `ShiftReconciliation::shift() -> BelongsTo`
- `Vault::cashMovements() -> HasMany`
- `Vault::company() -> BelongsTo`
- `Vault::shifts() -> HasMany`

## Application entry points

### Actions

- `src/Actions/CalculateExpectedCashAction.php`
- `src/Actions/CloseShiftAction.php`
- `src/Actions/GenerateZReportAction.php`
- `src/Actions/OpenShiftAction.php`
- `src/Actions/RecordCashMovementAction.php`

### Services

- None found

### Enums

- None found

### Jobs

- None found

### Events and listeners

- None found

### Controllers

- `src/Http/Controllers/Api/ShiftController.php`

### Form requests

- `src/Http/Requests/CashMovementRequest.php`
- `src/Http/Requests/CloseShiftRequest.php`
- `src/Http/Requests/OpenShiftRequest.php`

### API resources

- None found

### Policies

- `src/Policies/ShiftPolicy.php`
- `src/Policies/VaultPolicy.php`

## Filament surface

- `src/Filament/Resources/ShiftResource.php`
- `src/Filament/Resources/ShiftResource/Pages/ManageShifts.php`
- `src/Filament/Resources/ShiftResource/Tables/ShiftsTable.php`
- `src/Filament/Resources/VaultResource.php`
- `src/Filament/Resources/VaultResource/Pages/ManageVaults.php`
- `src/Filament/Resources/VaultResource/Schemas/VaultForm.php`
- `src/Filament/Resources/VaultResource/Tables/VaultsTable.php`

## Cross-plugin namespaces imported

- `PluginManager`
- `Security`
- `Support`

## Existing tests

- None found
