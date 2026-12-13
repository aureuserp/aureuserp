# products HTTP API and web routes

> Generated from route, controller, Form Request, and JsonResource classes. Read middleware and policies before changing exposure or authorization.

## Routes

### `routes/api.php`

- `Route::name('admin.api.v1.products.')->prefix('admin/api/v1/products')->middleware(['auth:sanctum'])->group(function () { Route::apiResource('categories', CategoryController::class);`
- `Route::softDeletableApiResource('tags', TagController::class);`
- `Route::softDeletableApiResource('attributes', AttributeController::class);`
- `Route::apiResource('attributes.options', AttributeOptionController::class);`
- `Route::softDeletableApiResource('products', ProductController::class);`
- `Route::apiResource('products.attributes', ProductAttributeController::class);`
- `Route::softDeletableApiResource('products.variants', ProductVariantController::class);`
- `Route::apiResource('packagings', PackagingController::class);`

## Controllers and endpoint effects

### `AttributeController`

- File: `src/Http/Controllers/API/V1/AttributeController.php`
- Public methods:
  - `index()`
  - `store(AttributeRequest $request)`
  - `show(string $id)`
  - `update(AttributeRequest $request, string $id)`
  - `destroy(string $id)`
  - `restore(string $id)`
  - `forceDestroy(string $id)`
- Gate abilities: `viewAny`, `create`, `view`, `update`, `delete`, `restore`, `forceDelete`

### `AttributeOptionController`

- File: `src/Http/Controllers/API/V1/AttributeOptionController.php`
- Public methods:
  - `index(string $attribute)`
  - `store(AttributeOptionRequest $request, string $attribute)`
  - `show(string $attribute, string $option)`
  - `update(AttributeOptionRequest $request, string $attribute, string $option)`
  - `destroy(string $attribute, string $option)`
- Gate abilities: `view`, `update`

### `CategoryController`

- File: `src/Http/Controllers/API/V1/CategoryController.php`
- Public methods:
  - `index()`
  - `store(CategoryRequest $request)`
  - `show(string $id)`
  - `update(CategoryRequest $request, string $id)`
  - `destroy(string $id)`
- Gate abilities: `viewAny`, `create`, `view`, `update`, `delete`

### `Controller`

- File: `src/Http/Controllers/API/V1/Controller.php`
- Public endpoint methods: none detected.

### `PackagingController`

- File: `src/Http/Controllers/API/V1/PackagingController.php`
- Public methods:
  - `index()`
  - `store(PackagingRequest $request)`
  - `show(string $id)`
  - `update(PackagingRequest $request, string $id)`
  - `destroy(string $id)`
- Gate abilities: `viewAny`, `create`, `view`, `update`, `delete`

### `ProductAttributeController`

- File: `src/Http/Controllers/API/V1/ProductAttributeController.php`
- Public methods:
  - `index(string $product)`
  - `store(ProductAttributeRequest $request, string $product)`
  - `show(string $product, string $attribute)`
  - `update(ProductAttributeRequest $request, string $product, string $attribute)`
  - `destroy(string $product, string $attribute)`
- Gate abilities: `view`, `update`

### `ProductController`

- File: `src/Http/Controllers/API/V1/ProductController.php`
- Public methods:
  - `index()`
  - `store(ProductRequest $request)`
  - `show(string $id)`
  - `update(ProductRequest $request, string $id)`
  - `destroy(string $id)`
  - `restore(string $id)`
  - `forceDestroy(string $id)`
- Gate abilities: `viewAny`, `create`, `view`, `update`, `delete`, `restore`, `forceDelete`

### `ProductVariantController`

- File: `src/Http/Controllers/API/V1/ProductVariantController.php`
- Public methods:
  - `index(string $product)`
  - `store(string $product)`
  - `show(string $product, string $variant)`
  - `update(ProductRequest $request, string $product, string $variant)`
  - `destroy(string $product, string $variant)`
  - `restore(string $product, string $variant)`
  - `forceDestroy(string $product, string $variant)`
- Gate abilities: `viewAny`, `create`, `view`, `update`, `delete`, `restore`, `forceDelete`

### `TagController`

- File: `src/Http/Controllers/API/V1/TagController.php`
- Public methods:
  - `index()`
  - `store(TagRequest $request)`
  - `show(string $id)`
  - `update(TagRequest $request, string $id)`
  - `destroy(string $id)`
  - `restore(string $id)`
  - `forceDestroy(string $id)`
- Gate abilities: `viewAny`, `create`, `view`, `update`, `delete`, `restore`, `forceDelete`

## Form Request writable fields

- `src/Http/Requests/AttributeOptionRequest.php`: `name`, `color`, `extra_price`, `sort`
- `src/Http/Requests/AttributeRequest.php`: `name`, `type`, `sort`
- `src/Http/Requests/CategoryRequest.php`: `name`, `parent_id`
- `src/Http/Requests/PackagingRequest.php`: `name`, `barcode`, `qty`, `sort`, `product_id`, `company_id`
- `src/Http/Requests/ProductAttributeRequest.php`: `attribute_id`, `sort`, `options`, `options.*`, `example`
- `src/Http/Requests/ProductAttributeValueRequest.php`: `extra_price`, `attribute_id`, `product_attribute_id`, `attribute_option_id`
- `src/Http/Requests/ProductRequest.php`: `type`, `name`, `service_tracking`, `reference`, `barcode`, `price`, `cost`, `volume`, `weight`, `description`, `description_purchase`, `description_sale`, `enable_sales`, `enable_purchase`, `is_favorite`, `images`, `images.*`, `uom_id`, `uom_po_id`, `category_id`, `company_id`, `tags`, `tags.*`, `is_configurable`, `example`
- `src/Http/Requests/TagRequest.php`: `name`, `color`

## JSON Resource fields

- `src/Http/Resources/V1/AttributeOptionResource.php`: `id`, `name`, `color`, `extra_price`, `sort`, `attribute_id`, `created_at`, `updated_at`, `attribute`, `creator`
- `src/Http/Resources/V1/AttributeResource.php`: `id`, `name`, `type`, `sort`, `creator_id`, `created_at`, `updated_at`, `deleted_at`, `creator`, `options`
- `src/Http/Resources/V1/CategoryResource.php`: `id`, `name`, `full_name`, `parent_path`, `parent_id`, `creator_id`, `created_at`, `updated_at`, `parent`, `creator`, `children`
- `src/Http/Resources/V1/PackagingResource.php`: `id`, `name`, `barcode`, `qty`, `sort`, `product_id`, `creator_id`, `created_at`, `updated_at`, `product`, `creator`, `company`
- `src/Http/Resources/V1/PriceListResource.php`: `id`, `name`, `sort`, `is_active`, `currency_id`, `creator_id`, `company_id`, `created_at`, `updated_at`, `currency`, `creator`, `company`
- `src/Http/Resources/V1/ProductAttributeResource.php`: `id`, `sort`, `product_id`, `attribute_id`, `creator_id`, `created_at`, `updated_at`, `attribute`, `creator`, `values`
- `src/Http/Resources/V1/ProductAttributeValueResource.php`: `id`, `extra_price`, `product_id`, `attribute_id`, `product_attribute_id`, `attribute_option_id`, `attribute`, `product_attribute`, `attribute_option`
- `src/Http/Resources/V1/ProductResource.php`: `id`, `type`, `name`, `service_tracking`, `reference`, `barcode`, `price`, `cost`, `volume`, `weight`, `description`, `description_purchase`, `description_sale`, `enable_sales`, `enable_purchase`, `is_favorite`, `is_configurable`, `images`, `sort`, `parent_id`, `uom_id`, `uom_po_id`, `category_id`, `creator_id`, `company_id`, `created_at`, `updated_at`, `deleted_at`, `parent`, `uom`, `uom_po`, `category`, `creator`, `company`, `tags`
- `src/Http/Resources/V1/ProductSupplierResource.php`: `id`, `sort`, `delay`, `product_name`, `product_code`, `starts_at`, `ends_at`, `min_qty`, `price`, `discount`, `product_id`, `partner_id`, `currency_id`, `creator_id`, `company_id`, `created_at`, `updated_at`, `product`, `partner`, `currency`, `creator`, `company`
- `src/Http/Resources/V1/TagResource.php`: `id`, `name`, `color`, `created_at`, `updated_at`, `deleted_at`, `creator`
