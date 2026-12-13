# restaurant-tables Filament resources and pages

> Generated from the current Filament PHP classes. Field/action lists show the editable and visible surface; inspect callbacks, policies, and services for conditional effects.

## `FloorResource`

- File: `src/Filament/Resources/FloorResource.php`
- Model: `Floor::class`
- Registered pages/routes:
  - `index` -> `ManageFloors` at `/`
- Form/table/infolist fields discovered: `Select: company_id`, `TextInput: code`, `TextInput: name`, `TextInput: sort`, `Toggle: is_active`, `TextColumn: company.name`, `TextColumn: code`, `TextColumn: name`, `TextColumn: tables_count`, `TextColumn: sort`, `IconColumn: is_active`
- Actions discovered: `CreateAction`, `EditAction`, `DeleteAction`
- Action effects:
  - `CreateAction` - creates a model record through the resource form.
  - `EditAction` - updates the selected model record.
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
- Supporting classes:
  - `src/Filament/Resources/FloorResource/Pages/ManageFloors.php` - Hosts a combined record table; mutations exist only when its header/table actions register them.
  - `src/Filament/Resources/FloorResource/Schemas/FloorForm.php`
  - `src/Filament/Resources/FloorResource/Tables/FloorsTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `ReservationResource`

- File: `src/Filament/Resources/ReservationResource.php`
- Model: `Reservation::class`
- Registered pages/routes:
  - `index` -> `ManageReservations` at `/`
- Form/table/infolist fields discovered: `Select: company_id`, `TextInput: guest_name`, `TextInput: guest_phone`, `TextInput: party_size`, `Select: table_id`, `DateTimePicker: starts_at`, `DateTimePicker: ends_at`, `Select: status`, `TextInput: deposit_amount`, `Textarea: notes`, `TextColumn: guest_name`, `TextColumn: guest_phone`, `TextColumn: party_size`, `TextColumn: table.name`, `TextColumn: starts_at`, `TextColumn: status`, `TextColumn: deposit_amount`
- Actions discovered: `CreateAction`, `EditAction`, `DeleteAction`
- Action effects:
  - `CreateAction` - creates a model record through the resource form.
  - `EditAction` - updates the selected model record.
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
- Supporting classes:
  - `src/Filament/Resources/ReservationResource/Pages/ManageReservations.php` - Hosts a combined record table; mutations exist only when its header/table actions register them.
  - `src/Filament/Resources/ReservationResource/Schemas/ReservationForm.php`
  - `src/Filament/Resources/ReservationResource/Tables/ReservationsTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `RestaurantTableResource`

- File: `src/Filament/Resources/RestaurantTableResource.php`
- Model: `RestaurantTable::class`
- Registered pages/routes:
  - `index` -> `ManageRestaurantTables` at `/`
- Form/table/infolist fields discovered: `Select: floor_id`, `TextInput: name_prefix`, `TextInput: start_number`, `TextInput: quantity`, `TextInput: capacity`, `Select: shape`, `Toggle: is_active`, `TextInput: name`, `TextColumn: floor.name`, `TextColumn: code`, `TextColumn: name`, `TextColumn: capacity`, `TextColumn: shape`, `TextColumn: reservations_count`, `IconColumn: is_active`
- Actions discovered: `CreateAction`, `Action: createMultipleTables`, `EditAction`, `DeleteAction`
- Action effects:
  - `CreateAction` - creates a model record through the resource form.
  - `Action: createMultipleTables` - runs a custom callback/service; inspect authorization, transaction boundaries, and downstream effects.
  - `EditAction` - updates the selected model record.
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
- Supporting classes:
  - `src/Filament/Resources/RestaurantTableResource/Pages/ManageRestaurantTables.php` - Hosts a combined record table; mutations exist only when its header/table actions register them.
  - `src/Filament/Resources/RestaurantTableResource/Schemas/RestaurantTableForm.php`
  - `src/Filament/Resources/RestaurantTableResource/Tables/RestaurantTablesTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `TableSessionResource`

- File: `src/Filament/Resources/TableSessionResource.php`
- Model: `TableSessionProjection::class`
- Registered pages/routes:
  - `index` -> `ListTableSessions` at `/`
- Form/table/infolist fields discovered: `TextColumn: table.name`, `TextColumn: table.floor.name`, `TextColumn: status`, `TextColumn: guest_count`, `TextColumn: waiter_reference`, `TextColumn: edge_order_id`, `TextColumn: version`, `TextColumn: source_updated_at`, `TextColumn: last_synced_at`
- Actions discovered: none in local class (possibly inherited)
- Supporting classes:
  - `src/Filament/Resources/TableSessionResource/Pages/ListTableSessions.php` - Lists records with filters, bulk actions, saved views, and navigation to CRUD pages.

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `WaitlistEntryResource`

- File: `src/Filament/Resources/WaitlistEntryResource.php`
- Model: `WaitlistEntry::class`
- Registered pages/routes:
  - `index` -> `ManageWaitlistEntries` at `/`
- Form/table/infolist fields discovered: `Select: company_id`, `Select: table_id`, `TextInput: guest_name`, `TextInput: guest_phone`, `TextInput: party_size`, `TextInput: estimated_wait_minutes`, `DateTimePicker: requested_at`, `Select: status`, `Textarea: notes`, `TextColumn: guest_name`, `TextColumn: guest_phone`, `TextColumn: party_size`, `TextColumn: table.name`, `TextColumn: status`, `TextColumn: estimated_wait_minutes`, `TextColumn: requested_at`
- Actions discovered: `EditAction`, `DeleteAction`, `CreateAction`
- Action effects:
  - `EditAction` - updates the selected model record.
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
  - `CreateAction` - creates a model record through the resource form.
- Supporting classes:
  - `src/Filament/Resources/WaitlistEntryResource/Pages/ManageWaitlistEntries.php` - Hosts a combined record table; mutations exist only when its header/table actions register them.

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

