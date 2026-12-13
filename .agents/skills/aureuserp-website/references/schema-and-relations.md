# website schema and relationships

> Generated from the current migrations and models. Read the named migration/model before changing a column because later migrations may modify earlier definitions.

## `partners_partners`

- Defined/altered by: `database/migrations/tenant/2025_03_10_064655_alter_partners_partners_table.php`, `database/migrations/tenant/2026_08_03_100000_add_last_login_at_to_partners_partners_table.php`

### Column, key, and index definitions

- `$table->timestamp('email_verified_at')->nullable();`
- `$table->boolean('is_active')->default(true);`
- `$table->string('password')->nullable();`
- `$table->rememberToken();`
- `$table->timestamp('last_login_at')->nullable();`

### Foreign-key links

- No explicit foreign key was found in this plugin's migrations. Check later migrations and inherited tables.

### Code touching this table directly

- `plugins/webkul/accounting/src/Filament/Clusters/Reporting/Pages/AgedPayable.php`
- `plugins/webkul/accounting/src/Filament/Clusters/Reporting/Pages/AgedReceivable.php`
- `plugins/webkul/accounting/src/Filament/Clusters/Reporting/Pages/GeneralLedger.php`
- `plugins/webkul/accounting/src/Filament/Clusters/Reporting/Pages/PartnerLedger.php`
- `plugins/webkul/accounts/src/AccountServiceProvider.php`
- `plugins/webkul/accounts/src/Http/Requests/InvoiceRequest.php`
- `plugins/webkul/inventories/src/Http/Requests/OperationRequest.php`
- `plugins/webkul/inventories/src/Http/Requests/ProductQuantityRequest.php`
- `plugins/webkul/inventories/src/Http/Requests/RuleRequest.php`
- `plugins/webkul/inventories/src/Http/Requests/ScrapRequest.php`
- `plugins/webkul/inventories/src/Http/Requests/WarehouseRequest.php`
- `plugins/webkul/partners/src/Http/Requests/PartnerRequest.php`
- `plugins/webkul/partners/src/Models/Partner.php`
- `plugins/webkul/partners/src/PartnerServiceProvider.php`
- `plugins/webkul/plugin-manager/src/Console/Commands/InstallERP.php`
- `plugins/webkul/projects/src/Http/Requests/ProjectRequest.php`
- `plugins/webkul/projects/src/Http/Requests/TaskRequest.php`
- `plugins/webkul/purchases/src/Http/Requests/PurchaseAgreementRequest.php`
- `plugins/webkul/purchases/src/Http/Requests/PurchaseOrderRequest.php`
- `plugins/webkul/purchases/src/Http/Requests/VendorPriceListRequest.php`
- `plugins/webkul/sales/src/Http/Controllers/API/V1/OrderController.php`
- `plugins/webkul/sales/src/Http/Requests/OrderRequest.php`
- `plugins/webkul/website/src/WebsiteServiceProvider.php`

## `website_pages`

- Defined/altered by: `database/migrations/tenant/2025_03_10_094011_create_website_pages_table.php`, `database/migrations/tenant/2026_08_13_000001_make_website_pages_translatable.php`, `database/migrations/tenant/2026_11_05_184224_add_homepage_design_fields_to_website_pages_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->string('title');`
- `$table->text('content');`
- `$table->string('slug')->unique();`
- `$table->boolean('is_published')->default(0);`
- `$table->boolean('is_header_visible')->default(0);`
- `$table->boolean('is_footer_visible')->default(0);`
- `$table->datetime('published_at')->nullable();`
- `$table->string('meta_title')->nullable();`
- `$table->string('meta_keywords')->nullable();`
- `$table->text('meta_description')->nullable();`
- `$table->foreignId('creator_id') ->nullable() ->constrained('users') ->nullOnDelete();`
- `$table->softDeletes();`
- `$table->timestamps();`
- `$table->json('title')->change();`
- `$table->json('content')->change();`
- `$table->json('meta_title')->nullable()->change();`
- `$table->json('meta_keywords')->nullable()->change();`
- `$table->json('meta_description')->nullable()->change();`
- `$table->text('title')->change();`
- `$table->text('content')->change();`
- `$table->text('meta_title')->nullable()->change();`
- `$table->text('meta_keywords')->nullable()->change();`
- `$table->text('meta_description')->nullable()->change();`
- `$table->string('title')->change();`
- `$table->string('hero_image')->nullable()->after('content');`
- `$table->string('story_image')->nullable()->after('hero_image');`
- `$table->json('settings')->nullable()->after('story_image');`

### Foreign-key links

- `creator_id` -> `users` with `->nullOnDelete()`

### Code touching this table directly

- `app/Http/Controllers/TenantHomeController.php`
- `plugins/webkul/website/src/Models/Page.php`
- `plugins/webkul/website/src/WebsitePlugin.php`
- `plugins/webkul/website/src/WebsiteServiceProvider.php`

# Model map

## `Page`

- File: `src/Models/Page.php`
- Explicit table: `website_pages`
- Relationships:
  - `creator()` - BelongsTo -> User

## `Partner`

- File: `src/Models/Partner.php`
- Explicit table: Eloquent convention / inherited
- Relationships: none declared in this class.

