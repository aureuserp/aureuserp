# products code map

> Generated from the current repository by `aureuserp-plugin-builder/scripts/refresh_plugin_maps.php`. Regenerate after structural changes; add business invariants to `SKILL.md`, not here.

## Package wiring

- Root: `plugins/webkul/products`
- Namespace mappings: `Webkul\Product\ => src/`, `Webkul\Product\Database\Factories\ => database/factories/`, `Webkul\Product\Database\Seeders\ => database/seeders/`
- Laravel providers: `Webkul\Product\ProductServiceProvider`
- Declared plugin dependencies: none
- Route files: `routes/api.php`

## Persistence

### Tables created

- `products_attribute_options`
- `products_attributes`
- `products_categories`
- `products_packagings`
- `products_price_rule_items`
- `products_price_rules`
- `products_product_attribute_values`
- `products_product_attributes`
- `products_product_combinations`
- `products_product_price_lists`
- `products_product_suppliers`
- `products_product_tag`
- `products_products`
- `products_tags`

### Existing tables altered

- `products_product_suppliers`
- `products_products`

### Models

- `src/Models/Attribute.php`
- `src/Models/AttributeOption.php`
- `src/Models/Category.php`
- `src/Models/Packaging.php`
- `src/Models/PriceList.php`
- `src/Models/PriceRule.php`
- `src/Models/PriceRuleItem.php`
- `src/Models/Product.php`
- `src/Models/ProductAttribute.php`
- `src/Models/ProductAttributeValue.php`
- `src/Models/ProductCombination.php`
- `src/Models/ProductSupplier.php`
- `src/Models/Tag.php`

### Model relationship methods

- `Attribute::creator() -> BelongsTo`
- `Attribute::options() -> HasMany`
- `Attribute::productAttributes() -> HasMany`
- `AttributeOption::attribute() -> BelongsTo`
- `AttributeOption::creator() -> BelongsTo`
- `Category::children() -> HasMany`
- `Category::creator() -> BelongsTo`
- `Category::parent() -> BelongsTo`
- `Category::priceRuleItems() -> HasMany`
- `Category::products() -> HasMany`
- `Packaging::company() -> BelongsTo`
- `Packaging::creator() -> BelongsTo`
- `Packaging::product() -> BelongsTo`
- `PriceList::creator() -> BelongsTo`
- `PriceRule::company() -> BelongsTo`
- `PriceRule::creator() -> BelongsTo`
- `PriceRule::currency() -> BelongsTo`
- `PriceRule::items() -> HasMany`
- `PriceRuleItem::basePriceRule() -> BelongsTo`
- `PriceRuleItem::category() -> BelongsTo`
- `PriceRuleItem::company() -> BelongsTo`
- `PriceRuleItem::creator() -> BelongsTo`
- `PriceRuleItem::currency() -> BelongsTo`
- `PriceRuleItem::priceRule() -> BelongsTo`
- `PriceRuleItem::product() -> BelongsTo`
- `Product::attribute_values() -> HasMany`
- `Product::attributes() -> HasMany`
- `Product::category() -> BelongsTo`
- `Product::combinations() -> HasMany`
- `Product::company() -> BelongsTo`
- `Product::creator() -> BelongsTo`
- `Product::parent() -> BelongsTo`
- `Product::priceRuleItems() -> HasMany`
- `Product::sellers() -> HasMany`
- `Product::tags() -> BelongsTo`
- `Product::uom() -> BelongsTo`
- `Product::uomPO() -> BelongsTo`
- `Product::variants() -> HasMany`
- `ProductAttribute::attribute() -> BelongsTo`
- `ProductAttribute::creator() -> BelongsTo`
- `ProductAttribute::options() -> BelongsTo`
- `ProductAttribute::product() -> BelongsTo`
- `ProductAttribute::values() -> HasMany`
- `ProductAttributeValue::attribute() -> BelongsTo`
- `ProductAttributeValue::attributeOption() -> BelongsTo`
- `ProductAttributeValue::creator() -> BelongsTo`
- `ProductAttributeValue::product() -> BelongsTo`
- `ProductAttributeValue::productAttribute() -> BelongsTo`
- `ProductCombination::product() -> BelongsTo`
- `ProductCombination::productAttributeValue() -> BelongsTo`
- `ProductSupplier::company() -> BelongsTo`
- `ProductSupplier::creator() -> BelongsTo`
- `ProductSupplier::currency() -> BelongsTo`
- `ProductSupplier::partner() -> BelongsTo`
- `ProductSupplier::product() -> BelongsTo`
- `ProductSupplier::uom() -> BelongsTo`
- `Tag::creator() -> BelongsTo`

## Application entry points

### Actions

- None found

### Services

- None found

### Enums

- `src/Enums/AttributeType.php`
- `src/Enums/PriceRuleApplyTo.php`
- `src/Enums/PriceRuleBase.php`
- `src/Enums/PriceRuleType.php`
- `src/Enums/ProductRemoval.php`
- `src/Enums/ProductType.php`

### Jobs

- None found

### Events and listeners

- None found

### Controllers

- `src/Http/Controllers/API/V1/AttributeController.php`
- `src/Http/Controllers/API/V1/AttributeOptionController.php`
- `src/Http/Controllers/API/V1/CategoryController.php`
- `src/Http/Controllers/API/V1/Controller.php`
- `src/Http/Controllers/API/V1/PackagingController.php`
- `src/Http/Controllers/API/V1/ProductAttributeController.php`
- `src/Http/Controllers/API/V1/ProductController.php`
- `src/Http/Controllers/API/V1/ProductVariantController.php`
- `src/Http/Controllers/API/V1/TagController.php`

### Form requests

- `src/Http/Requests/AttributeOptionRequest.php`
- `src/Http/Requests/AttributeRequest.php`
- `src/Http/Requests/CategoryRequest.php`
- `src/Http/Requests/PackagingRequest.php`
- `src/Http/Requests/ProductAttributeRequest.php`
- `src/Http/Requests/ProductAttributeValueRequest.php`
- `src/Http/Requests/ProductRequest.php`
- `src/Http/Requests/TagRequest.php`

### API resources

- `src/Http/Resources/V1/AttributeOptionResource.php`
- `src/Http/Resources/V1/AttributeResource.php`
- `src/Http/Resources/V1/CategoryResource.php`
- `src/Http/Resources/V1/PackagingResource.php`
- `src/Http/Resources/V1/PriceListResource.php`
- `src/Http/Resources/V1/ProductAttributeResource.php`
- `src/Http/Resources/V1/ProductAttributeValueResource.php`
- `src/Http/Resources/V1/ProductResource.php`
- `src/Http/Resources/V1/ProductSupplierResource.php`
- `src/Http/Resources/V1/TagResource.php`

### Policies

- `src/Policies/AttributePolicy.php`
- `src/Policies/CategoryPolicy.php`
- `src/Policies/PackagingPolicy.php`
- `src/Policies/PriceListPolicy.php`
- `src/Policies/ProductPolicy.php`
- `src/Policies/TagPolicy.php`

## Filament surface

- `src/Filament/Resources/AttributeResource.php`
- `src/Filament/Resources/AttributeResource/Pages/CreateAttribute.php`
- `src/Filament/Resources/AttributeResource/Pages/EditAttribute.php`
- `src/Filament/Resources/AttributeResource/Pages/ListAttributes.php`
- `src/Filament/Resources/AttributeResource/Pages/ViewAttribute.php`
- `src/Filament/Resources/AttributeResource/Schemas/AttributeForm.php`
- `src/Filament/Resources/AttributeResource/Schemas/AttributeInfolist.php`
- `src/Filament/Resources/AttributeResource/Tables/AttributesTable.php`
- `src/Filament/Resources/CategoryResource.php`
- `src/Filament/Resources/CategoryResource/Pages/CreateCategory.php`
- `src/Filament/Resources/CategoryResource/Pages/EditCategory.php`
- `src/Filament/Resources/CategoryResource/Pages/ListCategories.php`
- `src/Filament/Resources/CategoryResource/Pages/ManageProducts.php`
- `src/Filament/Resources/CategoryResource/Pages/ViewCategory.php`
- `src/Filament/Resources/CategoryResource/Schemas/CategoryForm.php`
- `src/Filament/Resources/CategoryResource/Schemas/CategoryInfolist.php`
- `src/Filament/Resources/CategoryResource/Tables/CategoriesTable.php`
- `src/Filament/Resources/PackagingResource.php`
- `src/Filament/Resources/PackagingResource/Pages/ManagePackagings.php`
- `src/Filament/Resources/PackagingResource/Schemas/PackagingForm.php`
- `src/Filament/Resources/PackagingResource/Schemas/PackagingInfolist.php`
- `src/Filament/Resources/PackagingResource/Tables/PackagingsTable.php`
- `src/Filament/Resources/PriceListResource.php`
- `src/Filament/Resources/PriceListResource/Pages/CreatePriceList.php`
- `src/Filament/Resources/PriceListResource/Pages/EditPriceList.php`
- `src/Filament/Resources/PriceListResource/Pages/ListPriceLists.php`
- `src/Filament/Resources/PriceListResource/Pages/ViewPriceList.php`
- `src/Filament/Resources/PriceListResource/Schemas/PriceListForm.php`
- `src/Filament/Resources/PriceListResource/Tables/PriceListsTable.php`
- `src/Filament/Resources/ProductResource.php`
- `src/Filament/Resources/ProductResource/Actions/GenerateVariantsAction.php`
- `src/Filament/Resources/ProductResource/Pages/CreateProduct.php`
- `src/Filament/Resources/ProductResource/Pages/EditProduct.php`
- `src/Filament/Resources/ProductResource/Pages/ListProducts.php`
- `src/Filament/Resources/ProductResource/Pages/ManageAttributes.php`
- `src/Filament/Resources/ProductResource/Pages/ManageVariants.php`
- `src/Filament/Resources/ProductResource/Pages/ViewProduct.php`
- `src/Filament/Resources/ProductResource/Schemas/ProductForm.php`
- `src/Filament/Resources/ProductResource/Schemas/ProductInfolist.php`
- `src/Filament/Resources/ProductResource/Support/ProductSchemaRegistry.php`
- `src/Filament/Resources/ProductResource/Tables/ProductsTable.php`

## Cross-plugin namespaces imported

- `Chatter`
- `Field`
- `Partner`
- `PluginManager`
- `Security`
- `Support`
- `TableViews`

## Existing tests

- `tests/Feature/API/V1/AttributeOptionTest.php`
- `tests/Feature/API/V1/AttributeTest.php`
- `tests/Feature/API/V1/CategoryTest.php`
- `tests/Feature/API/V1/PackagingTest.php`
- `tests/Feature/API/V1/ProductAttributeTest.php`
- `tests/Feature/API/V1/ProductTest.php`
- `tests/Feature/API/V1/ProductVariantTest.php`
- `tests/Feature/API/V1/TagTest.php`
- `tests/Feature/Filament/GenerateVariantsActionTest.php`
- `tests/Feature/Filament/ManageAttributesGuardTest.php`
- `tests/Feature/Filament/ResourceGlobalSearchSmokeTest.php`
- `tests/Feature/Workflows/AttributeDeleteTest.php`
- `tests/Feature/Workflows/AttributeRowDeleteTest.php`
- `tests/Feature/Workflows/CompanyIsolationTest.php`
- `tests/Feature/Workflows/CompanyScopingInvariantsTest.php`
- `tests/Feature/Workflows/ProductUsageRegistryTest.php`
