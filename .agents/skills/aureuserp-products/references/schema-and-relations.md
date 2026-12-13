# products schema and relationships

> Generated from the current migrations and models. Read the named migration/model before changing a column because later migrations may modify earlier definitions.

## `products_attribute_options`

- Defined/altered by: `database/migrations/tenant/2025_01_05_104512_create_products_attribute_options_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->string('name');`
- `$table->string('color')->nullable();`
- `$table->decimal('extra_price', 15, 4)->nullable();`
- `$table->integer('sort')->nullable();`
- `$table->foreignId('attribute_id') ->constrained('products_attributes') ->cascadeOnDelete();`
- `$table->foreignId('creator_id') ->nullable() ->constrained('users') ->nullOnDelete();`
- `$table->timestamps();`

### Foreign-key links

- `attribute_id` -> `products_attributes` with `->cascadeOnDelete()`
- `creator_id` -> `users` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/products/src/Filament/Resources/ProductResource/Pages/ManageAttributes.php`
- `plugins/webkul/products/src/Http/Requests/ProductAttributeRequest.php`
- `plugins/webkul/products/src/Http/Requests/ProductAttributeValueRequest.php`
- `plugins/webkul/products/src/Models/AttributeOption.php`
- `plugins/webkul/products/src/ProductServiceProvider.php`

## `products_attributes`

- Defined/altered by: `database/migrations/tenant/2025_01_05_104456_create_products_attributes_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->string('name');`
- `$table->string('type');`
- `$table->integer('sort')->nullable();`
- `$table->foreignId('creator_id') ->nullable() ->constrained('users') ->nullOnDelete();`
- `$table->softDeletes();`
- `$table->timestamps();`

### Foreign-key links

- `creator_id` -> `users` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/products/src/Http/Requests/ProductAttributeRequest.php`
- `plugins/webkul/products/src/Http/Requests/ProductAttributeValueRequest.php`
- `plugins/webkul/products/src/Models/Attribute.php`
- `plugins/webkul/products/src/ProductServiceProvider.php`

## `products_categories`

- Defined/altered by: `database/migrations/tenant/2025_01_05_063925_create_products_categories_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->string('name')->index();`
- `$table->string('full_name')->nullable();`
- `$table->string('parent_path')->nullable();`
- `$table->foreignId('parent_id') ->nullable() ->constrained('products_categories') ->cascadeOnDelete();`
- `$table->foreignId('creator_id') ->nullable() ->constrained('users') ->nullOnDelete();`
- `$table->timestamps();`

### Foreign-key links

- `parent_id` -> `products_categories` with `->cascadeOnDelete()`
- `creator_id` -> `users` with `->nullOnDelete()`

### Code touching this table directly

- `app/Actions/Edge/PullSyncUpdates.php`
- `plugins/webkul/accounts/src/AccountServiceProvider.php`
- `plugins/webkul/products/src/Http/Requests/CategoryRequest.php`
- `plugins/webkul/products/src/Http/Requests/ProductRequest.php`
- `plugins/webkul/products/src/Models/Category.php`
- `plugins/webkul/products/src/ProductServiceProvider.php`
- `plugins/webkul/restaurant-kds/src/Http/Requests/SaveStationRequest.php`
- `plugins/webkul/restaurant-pos/src/Http/Requests/SaveMenuRequest.php`

## `products_packagings`

- Defined/altered by: `database/migrations/tenant/2025_01_05_105626_create_products_packagings_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->string('name');`
- `$table->string('barcode')->nullable();`
- `$table->decimal('qty', 12, 4)->nullable();`
- `$table->integer('sort')->nullable();`
- `$table->foreignId('product_id') ->constrained('products_products') ->cascadeOnDelete();`
- `$table->foreignId('creator_id') ->nullable() ->constrained('users') ->nullOnDelete();`
- `$table->foreignId('company_id') ->nullable() ->constrained('companies') ->nullOnDelete();`
- `$table->timestamps();`

### Foreign-key links

- `product_id` -> `products_products` with `->cascadeOnDelete()`
- `creator_id` -> `users` with `->nullOnDelete()`
- `company_id` -> `companies` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/inventories/src/Http/Requests/OperationRequest.php`
- `plugins/webkul/inventories/src/InventoryServiceProvider.php`
- `plugins/webkul/products/src/Models/Packaging.php`
- `plugins/webkul/products/src/ProductServiceProvider.php`
- `plugins/webkul/purchases/src/Http/Requests/PurchaseOrderRequest.php`
- `plugins/webkul/sales/src/Http/Requests/OrderRequest.php`

## `products_price_rule_items`

- Defined/altered by: `database/migrations/tenant/2025_01_05_113402_create_products_price_rule_items_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->string('apply_to');`
- `$table->string('display_apply_to');`
- `$table->string('base');`
- `$table->string('type');`
- `$table->decimal('min_quantity', 15, 4)->nullable()->default(0);`
- `$table->decimal('fixed_price', 15, 4)->nullable()->default(0);`
- `$table->decimal('price_discount', 15, 4)->nullable()->default(0);`
- `$table->decimal('price_round', 15, 4)->nullable()->default(0);`
- `$table->decimal('price_surcharge', 15, 4)->nullable()->default(0);`
- `$table->decimal('price_markup', 15, 4)->nullable()->default(0);`
- `$table->decimal('price_min_margin', 15, 4)->nullable()->default(0);`
- `$table->decimal('percent_price', 15, 4)->nullable()->default(0);`
- `$table->datetime('starts_at')->nullable();`
- `$table->datetime('ends_at')->nullable();`
- `$table->foreignId('price_rule_id') ->constrained('products_price_rules') ->cascadeOnDelete();`
- `$table->foreignId('base_price_rule_id') ->nullable() ->constrained('products_price_rules') ->nullOnDelete();`
- `$table->foreignId('product_id') ->constrained('products_products') ->cascadeOnDelete();`
- `$table->foreignId('category_id') ->constrained('products_categories') ->cascadeOnDelete();`
- `$table->foreignId('currency_id') ->nullable() ->constrained('currencies') ->nullOnDelete();`
- `$table->foreignId('company_id') ->nullable() ->constrained('companies') ->nullOnDelete();`
- `$table->foreignId('creator_id') ->nullable() ->constrained('users') ->nullOnDelete();`
- `$table->timestamps();`

### Foreign-key links

- `price_rule_id` -> `products_price_rules` with `->cascadeOnDelete()`
- `base_price_rule_id` -> `products_price_rules` with `->nullOnDelete()`
- `product_id` -> `products_products` with `->cascadeOnDelete()`
- `category_id` -> `products_categories` with `->cascadeOnDelete()`
- `currency_id` -> `currencies` with `->nullOnDelete()`
- `company_id` -> `companies` with `->nullOnDelete()`
- `creator_id` -> `users` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/products/src/Models/PriceRuleItem.php`
- `plugins/webkul/products/src/ProductServiceProvider.php`

## `products_price_rules`

- Defined/altered by: `database/migrations/tenant/2025_01_05_113357_create_products_price_rules_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->string('name');`
- `$table->integer('sort')->nullable();`
- `$table->foreignId('currency_id') ->constrained('currencies') ->restrictOnDelete();`
- `$table->foreignId('company_id') ->nullable() ->constrained('companies') ->nullOnDelete();`
- `$table->foreignId('creator_id') ->nullable() ->constrained('users') ->nullOnDelete();`
- `$table->softDeletes();`
- `$table->timestamps();`

### Foreign-key links

- `currency_id` -> `currencies` with `->restrictOnDelete()`
- `company_id` -> `companies` with `->nullOnDelete()`
- `creator_id` -> `users` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/products/src/Models/PriceRule.php`
- `plugins/webkul/products/src/ProductServiceProvider.php`

## `products_product_attribute_values`

- Defined/altered by: `database/migrations/tenant/2025_01_05_104809_create_products_product_attribute_values_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->decimal('extra_price', 15, 4)->nullable();`
- `$table->foreignId('product_id') ->nullable() ->constrained('products_products') ->cascadeOnDelete();`
- `$table->foreignId('attribute_id') ->nullable() ->constrained('products_attributes') ->cascadeOnDelete();`
- `$table->foreignId('product_attribute_id') ->constrained('products_product_attributes') ->cascadeOnDelete();`
- `$table->foreignId('attribute_option_id') ->constrained('products_attribute_options') ->cascadeOnDelete();`

### Foreign-key links

- `product_id` -> `products_products` with `->cascadeOnDelete()`
- `attribute_id` -> `products_attributes` with `->cascadeOnDelete()`
- `product_attribute_id` -> `products_product_attributes` with `->cascadeOnDelete()`
- `attribute_option_id` -> `products_attribute_options` with `->cascadeOnDelete()`

### Code touching this table directly

- `plugins/webkul/products/src/Models/ProductAttribute.php`
- `plugins/webkul/products/src/Models/ProductAttributeValue.php`
- `plugins/webkul/products/src/ProductServiceProvider.php`

## `products_product_attributes`

- Defined/altered by: `database/migrations/tenant/2025_01_05_104759_create_products_product_attributes_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->integer('sort')->nullable();`
- `$table->foreignId('product_id') ->constrained('products_products') ->cascadeOnDelete();`
- `$table->foreignId('attribute_id') ->constrained('products_attributes') ->cascadeOnDelete();`
- `$table->foreignId('creator_id') ->nullable() ->constrained('users') ->nullOnDelete();`
- `$table->timestamps();`

### Foreign-key links

- `product_id` -> `products_products` with `->cascadeOnDelete()`
- `attribute_id` -> `products_attributes` with `->cascadeOnDelete()`
- `creator_id` -> `users` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/products/src/Http/Requests/ProductAttributeValueRequest.php`
- `plugins/webkul/products/src/Models/ProductAttribute.php`
- `plugins/webkul/products/src/ProductServiceProvider.php`

## `products_product_combinations`

- Defined/altered by: `database/migrations/tenant/2025_02_21_053249 _create_products_product_combinations_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->foreignId('product_id')->constrained('products_products')->cascadeOnDelete();`
- `$table->foreignId('product_attribute_value_id')->constrained('products_product_attribute_values')->cascadeOnDelete();`
- `$table->timestamps();`

### Foreign-key links

- `product_id` -> `products_products` with `->cascadeOnDelete()`
- `product_attribute_value_id` -> `products_product_attribute_values` with `->cascadeOnDelete()`

### Code touching this table directly

- `plugins/webkul/products/src/Models/ProductCombination.php`
- `plugins/webkul/products/src/ProductServiceProvider.php`

## `products_product_price_lists`

- Defined/altered by: `database/migrations/tenant/2025_02_18_112837_create_products_product_price_lists_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->integer('sort')->nullable()->comment('Sort Order');`
- `$table->foreignId('currency_id')->comment('Currency')->constrained('currencies')->restrictOnDelete();`
- `$table->foreignId('company_id')->nullable()->comment('Company')->constrained('companies')->nullOnDelete();`
- `$table->foreignId('creator_id')->nullable()->comment('Creator')->constrained('users')->nullOnDelete();`
- `$table->string('name')->comment('Name');`
- `$table->boolean('is_active')->default(true)->comment('Status');`
- `$table->timestamps();`

### Foreign-key links

- `currency_id` -> `currencies` with `->restrictOnDelete()`
- `company_id` -> `companies` with `->nullOnDelete()`
- `creator_id` -> `users` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/products/src/Models/PriceList.php`
- `plugins/webkul/products/src/ProductServiceProvider.php`

## `products_product_suppliers`

- Defined/altered by: `database/migrations/tenant/2025_01_05_123412_create_products_product_suppliers_table.php`, `database/migrations/tenant/2026_04_15_044431_add_columns_in_products_product_suppliers_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->integer('sort')->nullable();`
- `$table->integer('delay')->default(0);`
- `$table->string('product_name')->nullable();`
- `$table->string('product_code')->nullable();`
- `$table->date('starts_at')->nullable();`
- `$table->date('ends_at')->nullable();`
- `$table->decimal('min_qty', 12, 4)->default(0);`
- `$table->decimal('price', 15, 4)->default(0);`
- `$table->decimal('discount', 15, 4)->default(0);`
- `$table->foreignId('product_id') ->nullable() ->constrained('products_products') ->nullOnDelete();`
- `$table->foreignId('partner_id') ->constrained('partners_partners') ->cascadeOnDelete();`
- `$table->foreignId('currency_id') ->constrained('currencies') ->restrictOnDelete();`
- `$table->foreignId('company_id') ->nullable() ->constrained('companies') ->nullOnDelete();`
- `$table->foreignId('creator_id') ->nullable() ->constrained('users') ->nullOnDelete();`
- `$table->timestamps();`
- `$table->decimal('price_discounted', 15, 4)->default(0);`
- `$table->foreignId('uom_id') ->nullable() ->constrained('unit_of_measures') ->nullOnDelete();`

### Foreign-key links

- `product_id` -> `products_products` with `->nullOnDelete()`
- `partner_id` -> `partners_partners` with `->cascadeOnDelete()`
- `currency_id` -> `currencies` with `->restrictOnDelete()`
- `company_id` -> `companies` with `->nullOnDelete()`
- `creator_id` -> `users` with `->nullOnDelete()`
- `uom_id` -> `unit_of_measures` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/products/src/Models/ProductSupplier.php`
- `plugins/webkul/products/src/ProductServiceProvider.php`

## `products_product_tag`

- Defined/altered by: `database/migrations/tenant/2025_01_05_100832_create_products_product_tag_table.php`

### Column, key, and index definitions

- `$table->foreignId('tag_id') ->constrained('products_tags') ->cascadeOnDelete();`
- `$table->foreignId('product_id') ->constrained('products_products') ->cascadeOnDelete();`

### Foreign-key links

- `tag_id` -> `products_tags` with `->cascadeOnDelete()`
- `product_id` -> `products_products` with `->cascadeOnDelete()`

### Code touching this table directly

- `plugins/webkul/products/src/Models/Product.php`
- `plugins/webkul/products/src/ProductServiceProvider.php`

## `products_products`

- Defined/altered by: `database/migrations/tenant/2025_01_05_100751_create_products_products_table.php`, `database/migrations/tenant/2025_07_28_080116_alter_products_products_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->string('type');`
- `$table->string('name');`
- `$table->string('service_tracking')->default('none');`
- `$table->string('reference')->nullable();`
- `$table->string('barcode')->nullable();`
- `$table->decimal('price', 15, 4)->nullable();`
- `$table->decimal('cost', 15, 4)->nullable();`
- `$table->decimal('volume', 15, 4)->nullable();`
- `$table->decimal('weight', 15, 4)->nullable();`
- `$table->text('description')->nullable();`
- `$table->text('description_purchase')->nullable();`
- `$table->text('description_sale')->nullable();`
- `$table->boolean('enable_sales')->nullable();`
- `$table->boolean('enable_purchase')->nullable();`
- `$table->boolean('is_favorite')->nullable();`
- `$table->boolean('is_configurable')->nullable();`
- `$table->integer('sort')->nullable();`
- `$table->json('images')->nullable();`
- `$table->foreignId('parent_id') ->nullable() ->constrained('products_products') ->cascadeOnDelete();`
- `$table->foreignId('uom_id') ->constrained('unit_of_measures') ->restrictOnDelete();`
- `$table->foreignId('uom_po_id') ->constrained('unit_of_measures') ->restrictOnDelete();`
- `$table->foreignId('category_id') ->constrained('products_categories') ->cascadeOnDelete();`
- `$table->foreignId('company_id') ->nullable() ->constrained('companies') ->nullOnDelete();`
- `$table->foreignId('creator_id') ->nullable() ->constrained('users') ->nullOnDelete();`
- `$table->softDeletes();`
- `$table->timestamps();`
- `$table->boolean('is_favorite')->default(0)->nullable(false)->change();`
- `$table->boolean('is_favorite')->nullable()->default(null)->change();`

### Foreign-key links

- `parent_id` -> `products_products` with `->cascadeOnDelete()`
- `uom_id` -> `unit_of_measures` with `->restrictOnDelete()`
- `uom_po_id` -> `unit_of_measures` with `->restrictOnDelete()`
- `category_id` -> `products_categories` with `->cascadeOnDelete()`
- `company_id` -> `companies` with `->nullOnDelete()`
- `creator_id` -> `users` with `->nullOnDelete()`

### Code touching this table directly

- `app/Actions/Edge/PullSyncUpdates.php`
- `plugins/webkul/accounts/src/AccountServiceProvider.php`
- `plugins/webkul/accounts/src/Http/Requests/InvoiceRequest.php`
- `plugins/webkul/inventories/src/Http/Requests/LotRequest.php`
- `plugins/webkul/inventories/src/Http/Requests/OperationRequest.php`
- `plugins/webkul/inventories/src/Http/Requests/ProductQuantityRequest.php`
- `plugins/webkul/inventories/src/Http/Requests/ScrapRequest.php`
- `plugins/webkul/inventories/src/InventoryServiceProvider.php`
- `plugins/webkul/products/src/Http/Requests/PackagingRequest.php`
- `plugins/webkul/products/src/Models/Product.php`
- `plugins/webkul/products/src/ProductServiceProvider.php`
- `plugins/webkul/purchases/src/Http/Requests/PurchaseAgreementRequest.php`
- `plugins/webkul/purchases/src/Http/Requests/PurchaseOrderRequest.php`
- `plugins/webkul/purchases/src/Http/Requests/VendorPriceListRequest.php`
- `plugins/webkul/restaurant-kds/src/Actions/SaveStation.php`
- `plugins/webkul/restaurant-kds/src/Http/Requests/SaveStationRequest.php`
- `plugins/webkul/restaurant-pos/src/Http/Requests/SaveMenuRequest.php`
- `plugins/webkul/restaurant-pos/src/Http/Requests/SaveModifierGroupRequest.php`
- `plugins/webkul/sales/src/Http/Requests/OrderRequest.php`

## `products_tags`

- Defined/altered by: `database/migrations/tenant/2025_01_05_100830_create_products_tags_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->string('name')->unique();`
- `$table->string('color')->nullable();`
- `$table->foreignId('creator_id') ->nullable() ->constrained('users') ->nullOnDelete();`
- `$table->softDeletes();`
- `$table->timestamps();`

### Foreign-key links

- `creator_id` -> `users` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/products/src/Filament/Resources/ProductResource/Schemas/ProductForm.php`
- `plugins/webkul/products/src/Http/Requests/ProductRequest.php`
- `plugins/webkul/products/src/Http/Requests/TagRequest.php`
- `plugins/webkul/products/src/Models/Tag.php`
- `plugins/webkul/products/src/ProductServiceProvider.php`

# Model map

## `Attribute`

- File: `src/Models/Attribute.php`
- Explicit table: `products_attributes`
- Relationships:
  - `options()` - HasMany -> AttributeOption
  - `productAttributes()` - HasMany -> ProductAttribute
  - `creator()` - BelongsTo -> User

## `AttributeOption`

- File: `src/Models/AttributeOption.php`
- Explicit table: `products_attribute_options`
- Relationships:
  - `attribute()` - BelongsTo -> Attribute
  - `creator()` - BelongsTo -> User

## `Category`

- File: `src/Models/Category.php`
- Explicit table: `products_categories`
- Relationships:
  - `parent()` - BelongsTo -> self
  - `children()` - HasMany -> self via `parent_id`
  - `products()` - HasMany -> Product
  - `creator()` - BelongsTo -> User
  - `priceRuleItems()` - HasMany -> PriceRuleItem

## `Packaging`

- File: `src/Models/Packaging.php`
- Explicit table: `products_packagings`
- Relationships:
  - `product()` - BelongsTo -> Product
  - `company()` - BelongsTo -> Company
  - `creator()` - BelongsTo -> User

## `PriceList`

- File: `src/Models/PriceList.php`
- Explicit table: `products_product_price_lists`
- Relationships:
  - `creator()` - BelongsTo -> User

## `PriceRule`

- File: `src/Models/PriceRule.php`
- Explicit table: `products_price_rules`
- Relationships:
  - `currency()` - BelongsTo -> Currency
  - `company()` - BelongsTo -> Company
  - `creator()` - BelongsTo -> User
  - `items()` - HasMany -> PriceRuleItem

## `PriceRuleItem`

- File: `src/Models/PriceRuleItem.php`
- Explicit table: `products_price_rule_items`
- Relationships:
  - `priceRule()` - BelongsTo -> PriceRule
  - `basePriceRule()` - BelongsTo -> PriceRule
  - `product()` - BelongsTo -> Product
  - `category()` - BelongsTo -> Category
  - `currency()` - BelongsTo -> Currency
  - `company()` - BelongsTo -> Company
  - `creator()` - BelongsTo -> User

## `Product`

- File: `src/Models/Product.php`
- Explicit table: `products_products`
- Relationships:
  - `parent()` - BelongsTo -> self
  - `uom()` - BelongsTo -> UOM via `uom_id`
  - `uomPO()` - BelongsTo -> UOM via `uom_po_id`
  - `category()` - BelongsTo -> Category
  - `tags()` - BelongsToMany -> Tag
  - `company()` - BelongsTo -> Company
  - `creator()` - BelongsTo -> User
  - `attributes()` - HasMany -> ProductAttribute
  - `attribute_values()` - HasMany -> ProductAttributeValue via `product_id`
  - `variants()` - HasMany -> self via `parent_id`
  - `combinations()` - HasMany -> ProductCombination via `product_id`
  - `priceRuleItems()` - HasMany -> PriceRuleItem
  - `sellers()` - HasMany -> ProductSupplier

## `ProductAttribute`

- File: `src/Models/ProductAttribute.php`
- Explicit table: `products_product_attributes`
- Relationships:
  - `product()` - BelongsTo -> Product
  - `attribute()` - BelongsTo -> Attribute
  - `options()` - BelongsToMany -> AttributeOption
  - `values()` - HasMany -> ProductAttributeValue via `product_attribute_id`
  - `creator()` - BelongsTo -> User

## `ProductAttributeValue`

- File: `src/Models/ProductAttributeValue.php`
- Explicit table: `products_product_attribute_values`
- Relationships:
  - `product()` - BelongsTo -> Product
  - `attribute()` - BelongsTo -> Attribute
  - `productAttribute()` - BelongsTo -> ProductAttribute
  - `attributeOption()` - BelongsTo -> AttributeOption
  - `creator()` - BelongsTo -> User

## `ProductCombination`

- File: `src/Models/ProductCombination.php`
- Explicit table: `products_product_combinations`
- Relationships:
  - `product()` - BelongsTo -> Product via `product_id`
  - `productAttributeValue()` - BelongsTo -> ProductAttributeValue via `product_attribute_value_id`

## `ProductSupplier`

- File: `src/Models/ProductSupplier.php`
- Explicit table: `products_product_suppliers`
- Relationships:
  - `product()` - BelongsTo -> Product
  - `partner()` - BelongsTo -> Partner
  - `currency()` - BelongsTo -> Currency
  - `uom()` - BelongsTo -> UOM via `uom_id`
  - `creator()` - BelongsTo -> User
  - `company()` - BelongsTo -> Company

## `Tag`

- File: `src/Models/Tag.php`
- Explicit table: `products_tags`
- Relationships:
  - `creator()` - BelongsTo -> User

