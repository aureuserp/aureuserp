# restaurant-pos code map

> Generated from the current repository by `aureuserp-plugin-builder/scripts/refresh_plugin_maps.php`. Regenerate after structural changes; add business invariants to `SKILL.md`, not here.

## Package wiring

- Root: `plugins/webkul/restaurant-pos`
- Namespace mappings: `Webkul\RestaurantPos\ => src/`
- Laravel providers: `Webkul\RestaurantPos\RestaurantPosServiceProvider`
- Declared plugin dependencies: `products`, `sales`, `payments`, `inventories`
- Route files: `routes/api.php`

## Persistence

### Tables created

- `restaurant_pos_catalog_publications`
- `restaurant_pos_combo_choices`
- `restaurant_pos_combo_groups`
- `restaurant_pos_inventory_consumptions`
- `restaurant_pos_inventory_wastes`
- `restaurant_pos_menu_categories`
- `restaurant_pos_menu_item_modifier_groups`
- `restaurant_pos_menu_item_prices`
- `restaurant_pos_menu_items`
- `restaurant_pos_menus`
- `restaurant_pos_modifier_groups`
- `restaurant_pos_modifier_options`
- `restaurant_pos_order_tracking_events`
- `restaurant_pos_order_trackings`
- `restaurant_pos_order_type_assignments`
- `restaurant_pos_order_types`
- `restaurant_pos_profiles`
- `restaurant_pos_recipe_items`
- `restaurant_pos_recipes`
- `restaurant_pos_scheduled_order_reminders`
- `restaurant_pos_scheduled_orders`
- `restaurant_pos_terminal_user_assignments`
- `restaurant_pos_terminals`
- `whatsapp_instances`
- `whatsapp_messages`
- `whatsapp_webhooks`

### Existing tables altered

- `restaurant_pos_order_type_assignments`
- `restaurant_pos_order_types`

### Models

- `src/Models/CatalogPublication.php`
- `src/Models/ComboChoice.php`
- `src/Models/ComboGroup.php`
- `src/Models/Menu.php`
- `src/Models/MenuCategory.php`
- `src/Models/MenuItem.php`
- `src/Models/MenuItemPrice.php`
- `src/Models/ModifierGroup.php`
- `src/Models/ModifierOption.php`
- `src/Models/OrderTracking.php`
- `src/Models/OrderTrackingEvent.php`
- `src/Models/OrderType.php`
- `src/Models/OrderTypeAssignment.php`
- `src/Models/Profile.php`
- `src/Models/RestaurantInventoryConsumption.php`
- `src/Models/RestaurantInventoryWaste.php`
- `src/Models/RestaurantRecipe.php`
- `src/Models/RestaurantRecipeItem.php`
- `src/Models/ScheduledOrder.php`
- `src/Models/ScheduledOrderReminder.php`
- `src/Models/Terminal.php`
- `src/Models/TerminalUserAssignment.php`

### Model relationship methods

- `CatalogPublication::profile() -> BelongsTo`
- `ComboChoice::group() -> BelongsTo`
- `ComboChoice::product() -> BelongsTo`
- `ComboGroup::choices() -> HasMany`
- `ComboGroup::menuItem() -> BelongsTo`
- `Menu::categories() -> HasMany`
- `Menu::profile() -> BelongsTo`
- `MenuCategory::items() -> HasMany`
- `MenuCategory::menu() -> BelongsTo`
- `MenuCategory::productCategory() -> BelongsTo`
- `MenuItem::category() -> BelongsTo`
- `MenuItem::comboGroups() -> HasMany`
- `MenuItem::modifierGroups() -> BelongsTo`
- `MenuItem::prices() -> HasMany`
- `MenuItem::product() -> BelongsTo`
- `MenuItemPrice::menuItem() -> BelongsTo`
- `ModifierGroup::menuItems() -> BelongsTo`
- `ModifierGroup::options() -> HasMany`
- `ModifierGroup::profile() -> BelongsTo`
- `ModifierOption::group() -> BelongsTo`
- `ModifierOption::nestedGroup() -> BelongsTo`
- `ModifierOption::product() -> BelongsTo`
- `OrderTracking::company() -> BelongsTo`
- `OrderTracking::events() -> HasMany`
- `OrderTracking::orderType() -> BelongsTo`
- `OrderTrackingEvent::tracking() -> BelongsTo`
- `OrderType::assignments() -> HasMany`
- `OrderType::company() -> BelongsTo`
- `OrderTypeAssignment::company() -> BelongsTo`
- `OrderTypeAssignment::createdByUser() -> BelongsTo`
- `OrderTypeAssignment::edgeDevice() -> BelongsTo`
- `OrderTypeAssignment::orderType() -> BelongsTo`
- `OrderTypeAssignment::terminal() -> BelongsTo`
- `Profile::company() -> BelongsTo`
- `Profile::menus() -> HasMany`
- `Profile::modifierGroups() -> HasMany`
- `Profile::publications() -> HasMany`
- `RestaurantInventoryConsumption::product() -> BelongsTo`
- `RestaurantInventoryConsumption::rawProduct() -> BelongsTo`
- `RestaurantInventoryWaste::product() -> BelongsTo`
- `RestaurantRecipe::company() -> BelongsTo`
- `RestaurantRecipe::items() -> HasMany`
- `RestaurantRecipe::product() -> BelongsTo`
- `RestaurantRecipe::uom() -> BelongsTo`
- `RestaurantRecipeItem::rawProduct() -> BelongsTo`
- `RestaurantRecipeItem::recipe() -> BelongsTo`
- `RestaurantRecipeItem::uom() -> BelongsTo`
- `ScheduledOrder::company() -> BelongsTo`
- `ScheduledOrder::orderType() -> BelongsTo`
- `ScheduledOrder::profile() -> BelongsTo`
- `ScheduledOrder::reminders() -> HasMany`
- `ScheduledOrderReminder::scheduledOrder() -> BelongsTo`
- `Terminal::company() -> BelongsTo`
- `Terminal::edgeDevice() -> BelongsTo`
- `Terminal::orders() -> HasMany`
- `Terminal::profile() -> BelongsTo`
- `Terminal::userAssignments() -> HasMany`
- `Terminal::users() -> BelongsTo`
- `TerminalUserAssignment::terminal() -> BelongsTo`
- `TerminalUserAssignment::user() -> BelongsTo`

## Application entry points

### Actions

- `src/Actions/AssignOrderType.php`
- `src/Actions/ProcessInventoryConsumption.php`
- `src/Actions/ProjectOrderTracking.php`
- `src/Actions/PublishCatalog.php`
- `src/Actions/RecordInventoryWaste.php`
- `src/Actions/SaveMenu.php`
- `src/Actions/SaveModifierGroup.php`
- `src/Actions/ScheduleOrder.php`

### Services

- None found

### Enums

- None found

### Jobs

- None found

### Events and listeners

- None found

### Controllers

- `src/Http/Controllers/LatestCatalogController.php`
- `src/Http/Controllers/MenuController.php`
- `src/Http/Controllers/ModifierGroupController.php`
- `src/Http/Controllers/ProfileController.php`
- `src/Http/Controllers/PublishCatalogController.php`
- `src/Http/Controllers/TerminalController.php`
- `src/Http/Controllers/TerminalWorkQueueController.php`

### Form requests

- `src/Http/Requests/SaveMenuRequest.php`
- `src/Http/Requests/SaveModifierGroupRequest.php`
- `src/Http/Requests/SaveProfileRequest.php`
- `src/Http/Requests/SaveTerminalRequest.php`
- `src/Http/Requests/TerminalWorkQueueRequest.php`

### API resources

- `src/Http/Resources/CatalogPublicationResource.php`
- `src/Http/Resources/MenuResource.php`
- `src/Http/Resources/ModifierGroupResource.php`
- `src/Http/Resources/ProfileResource.php`
- `src/Http/Resources/TerminalOrderResource.php`
- `src/Http/Resources/TerminalResource.php`

### Policies

- `src/Policies/MenuPolicy.php`
- `src/Policies/ModifierGroupPolicy.php`
- `src/Policies/OrderTypeAssignmentPolicy.php`
- `src/Policies/OrderTypePolicy.php`
- `src/Policies/ProfilePolicy.php`
- `src/Policies/RestaurantInventoryWastePolicy.php`
- `src/Policies/RestaurantRecipePolicy.php`
- `src/Policies/ScheduledOrderPolicy.php`
- `src/Policies/TerminalPolicy.php`

## Filament surface

- `src/Filament/Resources/BranchSyncCenterResource.php`
- `src/Filament/Resources/BranchSyncCenterResource/Pages/ManageBranchSyncCenter.php`
- `src/Filament/Resources/BranchSyncCenterResource/Tables/BranchSyncCenterTable.php`
- `src/Filament/Resources/EdgeDevices/EdgeDeviceResource.php`
- `src/Filament/Resources/EdgeDevices/Pages/ManageEdgeDevices.php`
- `src/Filament/Resources/InventoryWasteResource.php`
- `src/Filament/Resources/InventoryWasteResource/Pages/ListInventoryWaste.php`
- `src/Filament/Resources/MenuResource.php`
- `src/Filament/Resources/MenuResource/Pages/ManageMenus.php`
- `src/Filament/Resources/ModifierGroupResource.php`
- `src/Filament/Resources/ModifierGroupResource/Pages/ManageModifierGroups.php`
- `src/Filament/Resources/OrderTrackingResource.php`
- `src/Filament/Resources/OrderTrackingResource/Pages/ListOrderTrackings.php`
- `src/Filament/Resources/OrderTypeAssignmentResource.php`
- `src/Filament/Resources/OrderTypeAssignmentResource/Pages/ManageOrderTypeAssignments.php`
- `src/Filament/Resources/OrderTypeAssignmentResource/Tables/OrderTypeAssignmentsTable.php`
- `src/Filament/Resources/OrderTypeResource.php`
- `src/Filament/Resources/OrderTypeResource/Pages/ManageOrderTypes.php`
- `src/Filament/Resources/OrderTypeResource/Schemas/OrderTypeForm.php`
- `src/Filament/Resources/OrderTypeResource/Tables/OrderTypesTable.php`
- `src/Filament/Resources/Profiles/Pages/ManageProfiles.php`
- `src/Filament/Resources/Profiles/ProfileResource.php`
- `src/Filament/Resources/Profiles/Schemas/ProfileForm.php`
- `src/Filament/Resources/Profiles/Tables/ProfilesTable.php`
- `src/Filament/Resources/RecipeResource.php`
- `src/Filament/Resources/RecipeResource/Pages/ManageRecipes.php`
- `src/Filament/Resources/ScheduledOrderResource.php`
- `src/Filament/Resources/ScheduledOrderResource/Pages/ManageScheduledOrders.php`
- `src/Filament/Resources/TerminalResource.php`
- `src/Filament/Resources/TerminalResource/Pages/ManageTerminals.php`
- `src/Filament/Resources/TerminalResource/Schemas/TerminalForm.php`
- `src/Filament/Resources/TerminalResource/Tables/TerminalsTable.php`
- `src/Filament/Widgets/EdgeConnectivityWidget.php`

## Cross-plugin namespaces imported

- `Account`
- `Accounting`
- `Inventory`
- `Partner`
- `PluginManager`
- `Product`
- `Security`
- `Support`

## Existing tests

- None found
