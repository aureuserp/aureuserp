# restaurant-pos Filament resources and pages

> Generated from the current Filament PHP classes. Field/action lists show the editable and visible surface; inspect callbacks, policies, and services for conditional effects.

## `BranchSyncCenterResource`

- File: `src/Filament/Resources/BranchSyncCenterResource.php`
- Model: `EdgeDevice::class`
- Registered pages/routes:
  - `index` -> `ManageBranchSyncCenter` at `/`
- Form/table/infolist fields discovered: `TextColumn: name`, `TextColumn: company.name`, `TextColumn: connection_state`, `TextColumn: configuration_state`, `TextColumn: reported_config_version`, `TextColumn: pending_sync_count`, `TextColumn: last_seen_at`, `TextColumn: config_applied_at`, `TextColumn: last_sync_error`
- Actions discovered: `Action: refreshConfiguration`, `Action: retryFailed`
- Action effects:
  - `Action: refreshConfiguration` - runs a custom callback/service; inspect authorization, transaction boundaries, and downstream effects.
  - `Action: retryFailed` - runs a custom callback/service; inspect authorization, transaction boundaries, and downstream effects.
- Supporting classes:
  - `src/Filament/Resources/BranchSyncCenterResource/Pages/ManageBranchSyncCenter.php` - Hosts a combined record table; mutations exist only when its header/table actions register them.
  - `src/Filament/Resources/BranchSyncCenterResource/Tables/BranchSyncCenterTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `EdgeDeviceResource`

- File: `src/Filament/Resources/EdgeDevices/EdgeDeviceResource.php`
- Model: `EdgeDevice::class`
- Registered pages/routes:
  - `index` -> `ManageEdgeDevices` at `/`
- Form/table/infolist fields discovered: `TextInput: name`, `Select: company_id`, `Select: type`, `DateTimePicker: expires_at`, `TextColumn: name`, `TextColumn: company.name`, `TextColumn: type`, `TextColumn: status`, `TextColumn: connection_state`, `TextColumn: pairing_token`, `TextColumn: pairing_token_expires_at`, `TextColumn: last_seen_at`, `TextColumn: pending_sync_count`
- Actions discovered: `Action: pairingToken`, `Action: revoke`, `Action: reactivate`, `EditAction`
- Action effects:
  - `Action: pairingToken` - runs a custom callback/service; inspect authorization, transaction boundaries, and downstream effects.
  - `Action: revoke` - runs a custom callback/service; inspect authorization, transaction boundaries, and downstream effects.
  - `Action: reactivate` - runs a custom callback/service; inspect authorization, transaction boundaries, and downstream effects.
  - `EditAction` - updates the selected model record.

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `InventoryWasteResource`

- File: `src/Filament/Resources/InventoryWasteResource.php`
- Model: `RestaurantInventoryWaste::class`
- Registered pages/routes:
  - `index` -> `ListInventoryWaste` at `/`
- Form/table/infolist fields discovered: `TextColumn: reference`, `TextColumn: product.name`, `TextColumn: quantity`, `TextColumn: reason`, `TextColumn: cost_amount`, `TextColumn: logged_by`, `TextColumn: approved_by`, `TextColumn: created_at`, `Select: company_id`, `Select: product_id`, `TextInput: quantity`, `Select: uom_id`, `Select: source_location_id`, `Select: destination_location_id`, `Select: reason`, `TextInput: cost_amount`, `TextInput: logged_by`, `TextInput: approved_by`, `Textarea: notes`
- Actions discovered: `CreateAction`
- Action effects:
  - `CreateAction` - creates a model record through the resource form.
- Supporting classes:
  - `src/Filament/Resources/InventoryWasteResource/Pages/ListInventoryWaste.php` - Lists records with filters, bulk actions, saved views, and navigation to CRUD pages.

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `MenuResource`

- File: `src/Filament/Resources/MenuResource.php`
- Model: `Menu::class`
- Registered pages/routes:
  - `index` -> `ManageMenus` at `/`
- Form/table/infolist fields discovered: `Select: profile_id`, `TextInput: name`, `TextInput: code`, `TextInput: sort`, `Toggle: is_active`, `Repeater: categories`, `Select: product_category_id`, `Repeater: items`, `Select: product_id`, `TextInput: display_name`, `TextInput: price_override`, `TextColumn: name`, `TextColumn: code`, `TextColumn: profile.name`, `TextColumn: channels`, `TextColumn: categories_count`, `IconColumn: is_active`
- Actions discovered: `EditAction`, `DeleteAction`, `CreateAction`
- Action effects:
  - `EditAction` - updates the selected model record.
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
  - `CreateAction` - creates a model record through the resource form.
- Supporting classes:
  - `src/Filament/Resources/MenuResource/Pages/ManageMenus.php` - Hosts a combined record table; mutations exist only when its header/table actions register them.

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `ModifierGroupResource`

- File: `src/Filament/Resources/ModifierGroupResource.php`
- Model: `ModifierGroup::class`
- Registered pages/routes:
  - `index` -> `ManageModifierGroups` at `/`
- Form/table/infolist fields discovered: `Select: profile_id`, `TextInput: name`, `TextInput: code`, `TextInput: minimum_selections`, `TextInput: maximum_selections`, `TextInput: free_allowance`, `TextInput: sort`, `Toggle: is_required`, `Toggle: is_active`, `Repeater: options`, `Select: product_id`, `Select: nested_modifier_group_id`, `TextInput: price_delta`, `TextColumn: name`, `TextColumn: code`, `TextColumn: profile.name`, `TextColumn: selection_rule`, `TextColumn: options_count`, `IconColumn: is_required`, `IconColumn: is_active`
- Actions discovered: `EditAction`, `DeleteAction`, `CreateAction`
- Action effects:
  - `EditAction` - updates the selected model record.
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
  - `CreateAction` - creates a model record through the resource form.
- Supporting classes:
  - `src/Filament/Resources/ModifierGroupResource/Pages/ManageModifierGroups.php` - Hosts a combined record table; mutations exist only when its header/table actions register them.

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `OrderTypeAssignmentResource`

- File: `src/Filament/Resources/OrderTypeAssignmentResource.php`
- Model: `OrderTypeAssignment::class`
- Registered pages/routes:
  - `index` -> `ManageOrderTypeAssignments` at `/`
- Form/table/infolist fields discovered: `TextColumn: display_number`, `TextColumn: shift_number`, `TextColumn: orderType.name`, `TextColumn: table_name`, `TextColumn: covers_count`, `TextColumn: guest_name`, `TextColumn: created_at`
- Actions discovered: none in local class (possibly inherited)
- Supporting classes:
  - `src/Filament/Resources/OrderTypeAssignmentResource/Pages/ManageOrderTypeAssignments.php` - Hosts a combined record table; mutations exist only when its header/table actions register them.
  - `src/Filament/Resources/OrderTypeAssignmentResource/Tables/OrderTypeAssignmentsTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `OrderTypeResource`

- File: `src/Filament/Resources/OrderTypeResource.php`
- Model: `OrderType::class`
- Registered pages/routes:
  - `index` -> `ManageOrderTypes` at `/`
- Form/table/infolist fields discovered: `TextInput: name`, `TextInput: code`, `TextInput: name_ar`, `TextInput: name_en`, `TextInput: sort_order`, `ColorPicker: color`, `Toggle: is_active`, `Toggle: requires_table`, `Toggle: requires_customer`, `Toggle: requires_delivery_address`, `Toggle: customer_tracking_enabled`, `Toggle: customer_whatsapp_enabled`, `Select: customer_notification_statuses`, `TextColumn: code`, `TextColumn: name`, `TextColumn: name_ar`, `ColorColumn: color`, `IconColumn: is_active`, `IconColumn: requires_table`, `IconColumn: requires_delivery_address`, `TextColumn: sort_order`
- Actions discovered: `CreateAction`, `EditAction`, `DeleteAction`
- Action effects:
  - `CreateAction` - creates a model record through the resource form.
  - `EditAction` - updates the selected model record.
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
- Supporting classes:
  - `src/Filament/Resources/OrderTypeResource/Pages/ManageOrderTypes.php` - Hosts a combined record table; mutations exist only when its header/table actions register them.
  - `src/Filament/Resources/OrderTypeResource/Schemas/OrderTypeForm.php`
  - `src/Filament/Resources/OrderTypeResource/Tables/OrderTypesTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `ProfileResource`

- File: `src/Filament/Resources/Profiles/ProfileResource.php`
- Model: `Profile::class`
- Registered pages/routes:
  - `index` -> `ManageProfiles` at `/`
- Form/table/infolist fields discovered: none in local class (possibly inherited)
- Actions discovered: none in local class (possibly inherited)

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `RecipeResource`

- File: `src/Filament/Resources/RecipeResource.php`
- Model: `RestaurantRecipe::class`
- Registered pages/routes:
  - `index` -> `ManageRecipes` at `/`
- Form/table/infolist fields discovered: `Select: company_id`, `Select: product_id`, `TextInput: name`, `TextInput: code`, `Select: type`, `TextInput: yield_quantity`, `Select: uom_id`, `TextInput: estimated_cost`, `Toggle: is_active`, `Textarea: instructions`, `Repeater: items`, `Select: raw_product_id`, `TextInput: quantity`, `TextInput: waste_percent`, `TextInput: unit_cost`, `Toggle: is_optional`, `TextColumn: name`, `TextColumn: product.name`, `TextColumn: company.name`, `TextColumn: type`, `TextColumn: items_count`, `TextColumn: estimated_cost`, `IconColumn: is_active`
- Actions discovered: `EditAction`, `DeleteAction`, `CreateAction`
- Action effects:
  - `EditAction` - updates the selected model record.
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
  - `CreateAction` - creates a model record through the resource form.
- Supporting classes:
  - `src/Filament/Resources/RecipeResource/Pages/ManageRecipes.php` - Hosts a combined record table; mutations exist only when its header/table actions register them.

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `ScheduledOrderResource`

- File: `src/Filament/Resources/ScheduledOrderResource.php`
- Model: `ScheduledOrder::class`
- Registered pages/routes:
  - `index` -> `ManageScheduledOrders` at `/`
- Form/table/infolist fields discovered: `TextColumn: public_id`, `TextColumn: company.name`, `TextColumn: customer_name`, `TextColumn: customer_phone`, `TextColumn: orderType.name`, `TextColumn: scheduled_at`, `TextColumn: status`, `TextColumn: total`, `Select: company_id`, `Select: order_type_id`, `TextInput: customer_name`, `TextInput: customer_phone`, `DateTimePicker: scheduled_at`, `TextInput: release_minutes_before`, `TagsInput: reminder_minutes`, `TextInput: covers_count`, `TextInput: total`, `Textarea: notes`
- Actions discovered: `Action: cancel`, `CreateAction`
- Action effects:
  - `Action: cancel` - runs a custom callback/service; inspect authorization, transaction boundaries, and downstream effects.
  - `CreateAction` - creates a model record through the resource form.
- Supporting classes:
  - `src/Filament/Resources/ScheduledOrderResource/Pages/ManageScheduledOrders.php` - Hosts a combined record table; mutations exist only when its header/table actions register them.

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `TerminalResource`

- File: `src/Filament/Resources/TerminalResource.php`
- Model: `Terminal::class`
- Registered pages/routes:
  - `index` -> `ManageTerminals` at `/`
- Form/table/infolist fields discovered: `Select: company_id`, `Select: profile_id`, `Select: edge_device_id`, `TextInput: code`, `TextInput: name`, `Select: users`, `Select: order_type_codes`, `Select: source_channels`, `Toggle: requires_user_assignment`, `Toggle: is_active`, `TextColumn: company.name`, `TextColumn: code`, `TextColumn: name`, `TextColumn: edgeDevice.name`, `TextColumn: order_type_codes`, `TextColumn: source_channels`, `TextColumn: users_count`, `IconColumn: requires_user_assignment`, `IconColumn: is_active`
- Actions discovered: `EditAction`, `DeleteAction`, `CreateAction`
- Action effects:
  - `EditAction` - updates the selected model record.
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
  - `CreateAction` - creates a model record through the resource form.
- Supporting classes:
  - `src/Filament/Resources/TerminalResource/Pages/ManageTerminals.php` - Hosts a combined record table; mutations exist only when its header/table actions register them.
  - `src/Filament/Resources/TerminalResource/Schemas/TerminalForm.php`
  - `src/Filament/Resources/TerminalResource/Tables/TerminalsTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

# Standalone/custom pages

- `src/Filament/Resources/EdgeDevices/Pages/ManageEdgeDevices.php` - Hosts a combined record table; mutations exist only when its header/table actions register them. Actions: `CreateAction`.
- `src/Filament/Resources/Profiles/Pages/ManageProfiles.php` - Hosts a combined record table; mutations exist only when its header/table actions register them. Actions: `CreateAction`.
