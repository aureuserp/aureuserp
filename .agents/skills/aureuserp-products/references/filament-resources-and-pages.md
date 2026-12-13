# products Filament resources and pages

> Generated from the current Filament PHP classes. Field/action lists show the editable and visible surface; inspect callbacks, policies, and services for conditional effects.

## `AttributeResource`

- File: `src/Filament/Resources/AttributeResource.php`
- Model: `Attribute::class`
- Form/table/infolist fields discovered: `TextInput: name`, `Radio: type`, `ColorPicker: color`, `TextInput: extra_price`, `TextEntry: name`, `TextEntry: type`, `TextEntry: creator.name`, `TextEntry: created_at`, `TextEntry: updated_at`, `TextColumn: name`, `TextColumn: type`, `TextColumn: created_at`, `TextColumn: updated_at`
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
  - `src/Filament/Resources/AttributeResource/Pages/CreateAttribute.php` - Creates a new model record through the resource form.
  - `src/Filament/Resources/AttributeResource/Pages/EditAttribute.php` - Updates an existing model record and may expose delete/restore actions.
  - `src/Filament/Resources/AttributeResource/Pages/ListAttributes.php` - Lists records with filters, bulk actions, saved views, and navigation to CRUD pages.
  - `src/Filament/Resources/AttributeResource/Pages/ViewAttribute.php` - Displays a read-only record/infolist and record actions.
  - `src/Filament/Resources/AttributeResource/Schemas/AttributeForm.php`
  - `src/Filament/Resources/AttributeResource/Schemas/AttributeInfolist.php`
  - `src/Filament/Resources/AttributeResource/Tables/AttributesTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `CategoryResource`

- File: `src/Filament/Resources/CategoryResource.php`
- Model: `Category::class`
- Form/table/infolist fields discovered: `TextInput: name`, `Select: parent_id`, `TextEntry: name`, `TextEntry: parent.name`, `TextEntry: full_name`, `TextEntry: parent_path`, `TextEntry: creator.name`, `TextEntry: created_at`, `TextEntry: updated_at`, `TextColumn: name`, `TextColumn: full_name`, `TextColumn: parent_path`, `TextColumn: parent.name`, `TextColumn: creator.name`, `TextColumn: created_at`, `TextColumn: updated_at`
- Actions discovered: `ViewAction`, `DeleteAction`, `CreateAction`, `EditAction`, `DeleteBulkAction`
- Action effects:
  - `ViewAction` - opens a read-only record view.
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
  - `CreateAction` - creates a model record through the resource form.
  - `EditAction` - updates the selected model record.
  - `DeleteBulkAction` - inspect the configured callback and target records before changing it.
- Supporting classes:
  - `src/Filament/Resources/CategoryResource/Pages/CreateCategory.php` - Creates a new model record through the resource form.
  - `src/Filament/Resources/CategoryResource/Pages/EditCategory.php` - Updates an existing model record and may expose delete/restore actions.
  - `src/Filament/Resources/CategoryResource/Pages/ListCategories.php` - Lists records with filters, bulk actions, saved views, and navigation to CRUD pages.
  - `src/Filament/Resources/CategoryResource/Pages/ManageProducts.php` - Manages records through a parent relation and therefore affects both sides of that relation.
  - `src/Filament/Resources/CategoryResource/Pages/ViewCategory.php` - Displays a read-only record/infolist and record actions.
  - `src/Filament/Resources/CategoryResource/Schemas/CategoryForm.php`
  - `src/Filament/Resources/CategoryResource/Schemas/CategoryInfolist.php`
  - `src/Filament/Resources/CategoryResource/Tables/CategoriesTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `PackagingResource`

- File: `src/Filament/Resources/PackagingResource.php`
- Model: `Packaging::class`
- Form/table/infolist fields discovered: `TextInput: name`, `TextInput: barcode`, `Select: product_id`, `TextInput: qty`, `Select: company_id`, `TextEntry: name`, `TextEntry: barcode`, `TextEntry: product.name`, `TextEntry: qty`, `TextEntry: company.name`, `TextEntry: creator.name`, `TextEntry: created_at`, `TextEntry: updated_at`, `TextColumn: name`, `TextColumn: product.name`, `TextColumn: qty`, `TextColumn: barcode`, `TextColumn: company.name`, `TextColumn: created_at`, `TextColumn: updated_at`
- Actions discovered: `CreateAction`, `ViewAction`, `EditAction`, `DeleteAction`, `BulkAction: print`, `DeleteBulkAction`
- Action effects:
  - `CreateAction` - creates a model record through the resource form.
  - `ViewAction` - opens a read-only record view.
  - `EditAction` - updates the selected model record.
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
  - `BulkAction: print` - inspect the configured callback and target records before changing it.
  - `DeleteBulkAction` - inspect the configured callback and target records before changing it.
- Supporting classes:
  - `src/Filament/Resources/PackagingResource/Pages/ManagePackagings.php` - Hosts a combined record table; mutations exist only when its header/table actions register them.
  - `src/Filament/Resources/PackagingResource/Schemas/PackagingForm.php`
  - `src/Filament/Resources/PackagingResource/Schemas/PackagingInfolist.php`
  - `src/Filament/Resources/PackagingResource/Tables/PackagingsTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `PriceListResource`

- File: `src/Filament/Resources/PriceListResource.php`
- Model: `PriceList::class`
- Registered pages/routes:
  - `index` -> `ListPriceLists` at `/`
  - `create` -> `CreatePriceList` at `/create`
  - `view` -> `ViewPriceList` at `/{record}`
  - `edit` -> `EditPriceList` at `/{record}/edit`
- Form/table/infolist fields discovered: none in local class (possibly inherited)
- Actions discovered: `ViewAction`, `DeleteAction`, `CreateAction`, `EditAction`, `DeleteBulkAction`
- Action effects:
  - `ViewAction` - opens a read-only record view.
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
  - `CreateAction` - creates a model record through the resource form.
  - `EditAction` - updates the selected model record.
  - `DeleteBulkAction` - inspect the configured callback and target records before changing it.
- Supporting classes:
  - `src/Filament/Resources/PriceListResource/Pages/CreatePriceList.php` - Creates a new model record through the resource form.
  - `src/Filament/Resources/PriceListResource/Pages/EditPriceList.php` - Updates an existing model record and may expose delete/restore actions.
  - `src/Filament/Resources/PriceListResource/Pages/ListPriceLists.php` - Lists records with filters, bulk actions, saved views, and navigation to CRUD pages.
  - `src/Filament/Resources/PriceListResource/Pages/ViewPriceList.php` - Displays a read-only record/infolist and record actions.
  - `src/Filament/Resources/PriceListResource/Schemas/PriceListForm.php`
  - `src/Filament/Resources/PriceListResource/Tables/PriceListsTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `ProductResource`

- File: `src/Filament/Resources/ProductResource.php`
- Model: `Product::class`
- Form/table/infolist fields discovered: `TextInput: quantity`, `Radio: format`, `Select: attribute_id`, `Select: options`, `TextColumn: attribute.name`, `TextColumn: values.attributeOption.name`, `TextColumn: combinations`, `TextInput: name`, `RichEditor: description`, `Select: tags`, `FileUpload: images`, `TextInput: weight`, `TextInput: volume`, `Radio: type`, `TextInput: reference`, `TextInput: barcode`, `Select: category_id`, `Select: company_id`, `TextInput: price`, `Select: uom_id`, `TextInput: cost`, `Select: uom_po_id`, `TextEntry: name`, `TextEntry: description`, `TextEntry: tags.name`, `ImageEntry: images`, `TextEntry: weight`, `TextEntry: volume`, `TextEntry: created_at`, `TextEntry: creator.name`, `TextEntry: updated_at`, `TextEntry: type`, `TextEntry: reference`, `TextEntry: barcode`, `TextEntry: category.full_name`, `TextEntry: company.name`, `TextEntry: price`, `TextEntry: cost`, `IconColumn: is_favorite`, `ImageColumn: images`, `TextColumn: name`, `TextColumn: variants_count`, `TextColumn: reference`, `TextColumn: tags.name`, `TextColumn: responsible.name`, `TextColumn: barcode`, `TextColumn: company.name`, `TextColumn: price`, `TextColumn: cost`, `TextColumn: category.name`, `TextColumn: type`, `TextColumn: deleted_at`, `TextColumn: created_at`, `TextColumn: updated_at`
- Actions discovered: `ChatterAction`, `Action: print`, `DeleteAction`, `CreateAction`, `GenerateVariantsAction`, `EditAction`, `ViewAction`, `RestoreAction`, `ForceDeleteAction`, `BulkAction: print`, `RestoreBulkAction`, `DeleteBulkAction`, `ForceDeleteBulkAction`
- Action effects:
  - `ChatterAction` - inspect the configured callback and target records before changing it.
  - `Action: print` - runs a custom callback/service; inspect authorization, transaction boundaries, and downstream effects.
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
  - `CreateAction` - creates a model record through the resource form.
  - `GenerateVariantsAction` - inspect the configured callback and target records before changing it.
  - `EditAction` - updates the selected model record.
  - `ViewAction` - opens a read-only record view.
  - `RestoreAction` - restores a soft-deleted record.
  - `ForceDeleteAction` - permanently deletes a soft-deleted record.
  - `BulkAction: print` - inspect the configured callback and target records before changing it.
  - `RestoreBulkAction` - inspect the configured callback and target records before changing it.
  - `DeleteBulkAction` - inspect the configured callback and target records before changing it.
  - `ForceDeleteBulkAction` - inspect the configured callback and target records before changing it.
- Supporting classes:
  - `src/Filament/Resources/ProductResource/Actions/GenerateVariantsAction.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Resources/ProductResource/Pages/CreateProduct.php` - Creates a new model record through the resource form.
  - `src/Filament/Resources/ProductResource/Pages/EditProduct.php` - Updates an existing model record and may expose delete/restore actions.
  - `src/Filament/Resources/ProductResource/Pages/ListProducts.php` - Lists records with filters, bulk actions, saved views, and navigation to CRUD pages.
  - `src/Filament/Resources/ProductResource/Pages/ManageAttributes.php` - Manages records through a parent relation and therefore affects both sides of that relation.
  - `src/Filament/Resources/ProductResource/Pages/ManageVariants.php` - Manages records through a parent relation and therefore affects both sides of that relation.
  - `src/Filament/Resources/ProductResource/Pages/ViewProduct.php` - Displays a read-only record/infolist and record actions.
  - `src/Filament/Resources/ProductResource/Schemas/ProductForm.php`
  - `src/Filament/Resources/ProductResource/Schemas/ProductInfolist.php`
  - `src/Filament/Resources/ProductResource/Support/ProductSchemaRegistry.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Resources/ProductResource/Tables/ProductsTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

