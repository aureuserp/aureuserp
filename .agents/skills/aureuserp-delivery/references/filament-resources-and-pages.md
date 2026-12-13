# delivery Filament resources and pages

> Generated from the current Filament PHP classes. Field/action lists show the editable and visible surface; inspect callbacks, policies, and services for conditional effects.

## `DriverResource`

- File: `src/Filament/Resources/DriverResource.php`
- Model: `Driver::class`
- Registered pages/routes:
  - `index` -> `ManageDrivers` at `/`
- Form/table/infolist fields discovered: `Select: company_id`, `TextInput: name`, `TextInput: phone`, `TextInput: external_reference`, `Select: status`, `Toggle: is_active`, `TextColumn: company.name`, `TextColumn: name`, `TextColumn: phone`, `TextColumn: status`, `IconColumn: is_active`
- Actions discovered: `EditAction`, `DeleteAction`, `CreateAction`
- Action effects:
  - `EditAction` - updates the selected model record.
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
  - `CreateAction` - creates a model record through the resource form.
- Supporting classes:
  - `src/Filament/Resources/DriverResource/Pages/ManageDrivers.php` - Hosts a combined record table; mutations exist only when its header/table actions register them.
  - `src/Filament/Resources/DriverResource/Schemas/DriverForm.php`
  - `src/Filament/Resources/DriverResource/Tables/DriversTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `ExternalOrderResource`

- File: `src/Filament/Resources/ExternalOrderResource.php`
- Model: `ExternalOrder::class`
- Registered pages/routes:
  - `index` -> `ManageExternalOrders` at `/`
- Form/table/infolist fields discovered: `TextColumn: channel.provider`, `TextColumn: external_order_id`, `TextColumn: edge_order_id`, `TextColumn: status`, `TextColumn: mapping_errors`, `TextColumn: received_at`, `TextColumn: acknowledged_at`
- Actions discovered: none in local class (possibly inherited)
- Supporting classes:
  - `src/Filament/Resources/ExternalOrderResource/Pages/ManageExternalOrders.php` - Hosts a combined record table; mutations exist only when its header/table actions register them.

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `TaskProjectionResource`

- File: `src/Filament/Resources/TaskProjectionResource.php`
- Model: `TaskProjection::class`
- Registered pages/routes:
  - `index` -> `ManageTaskProjections` at `/`
- Form/table/infolist fields discovered: `TextColumn: order_number`, `TextColumn: company.name`, `TextColumn: driver.name`, `TextColumn: status`, `TextColumn: cod_amount`, `TextColumn: cod_settled_at`, `TextColumn: source_updated_at`
- Actions discovered: `Action: settle_cod`
- Action effects:
  - `Action: settle_cod` - runs a custom callback/service; inspect authorization, transaction boundaries, and downstream effects.
- Supporting classes:
  - `src/Filament/Resources/TaskProjectionResource/Pages/ManageTaskProjections.php` - Hosts a combined record table; mutations exist only when its header/table actions register them.

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `ZoneResource`

- File: `src/Filament/Resources/ZoneResource.php`
- Model: `Zone::class`
- Registered pages/routes:
  - `index` -> `ManageZones` at `/`
- Form/table/infolist fields discovered: `Select: company_id`, `TextInput: name`, `TextInput: delivery_fee`, `TextInput: minimum_order`, `Toggle: is_active`, `TextColumn: company.name`, `TextColumn: name`, `TextColumn: delivery_fee`, `TextColumn: minimum_order`, `IconColumn: is_active`
- Actions discovered: `EditAction`, `DeleteAction`, `CreateAction`
- Action effects:
  - `EditAction` - updates the selected model record.
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
  - `CreateAction` - creates a model record through the resource form.
- Supporting classes:
  - `src/Filament/Resources/ZoneResource/Pages/ManageZones.php` - Hosts a combined record table; mutations exist only when its header/table actions register them.
  - `src/Filament/Resources/ZoneResource/Schemas/ZoneForm.php`
  - `src/Filament/Resources/ZoneResource/Tables/ZonesTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

# Standalone/custom pages

- `src/Filament/Pages/DeliveryBoard.php` - Custom workflow page; inspect its actions and service calls before changing behavior.
- `src/Filament/Pages/DeliveryReport.php` - Custom workflow page; inspect its actions and service calls before changing behavior.
