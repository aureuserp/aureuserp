# partners schema and relationships

> Generated from the current migrations and models. Read the named migration/model before changing a column because later migrations may modify earlier definitions.

## `partners_bank_accounts`

- Defined/altered by: `database/migrations/tenant/2024_12_11_101420_create_partners_bank_accounts_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->string('account_number')->unique();`
- `$table->string('account_holder_name');`
- `$table->boolean('is_active')->default(1);`
- `$table->boolean('can_send_money')->default(0);`
- `$table->foreignId('creator_id') ->nullable() ->constrained('users') ->nullOnDelete();`
- `$table->foreignId('partner_id') ->constrained('partners_partners') ->cascadeOnDelete();`
- `$table->foreignId('bank_id') ->constrained('banks') ->cascadeOnDelete();`
- `$table->softDeletes();`
- `$table->timestamps();`

### Foreign-key links

- `creator_id` -> `users` with `->nullOnDelete()`
- `partner_id` -> `partners_partners` with `->cascadeOnDelete()`
- `bank_id` -> `banks` with `->cascadeOnDelete()`

### Code touching this table directly

- `plugins/webkul/accounts/src/Http/Requests/InvoiceRequest.php`
- `plugins/webkul/accounts/src/Http/Requests/JournalRequest.php`
- `plugins/webkul/accounts/src/Http/Requests/MovePaymentRequest.php`
- `plugins/webkul/partners/src/Models/BankAccount.php`
- `plugins/webkul/partners/src/PartnerServiceProvider.php`

## `partners_industries`

- Defined/altered by: `database/migrations/tenant/2024_12_11_101127_create_partners_industries_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->string('name');`
- `$table->text('description')->nullable();`
- `$table->boolean('is_active')->default(1);`
- `$table->foreignId('creator_id') ->nullable() ->constrained('users') ->nullOnDelete();`
- `$table->softDeletes();`
- `$table->timestamps();`

### Foreign-key links

- `creator_id` -> `users` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/partners/src/Http/Requests/PartnerRequest.php`
- `plugins/webkul/partners/src/Models/Industry.php`
- `plugins/webkul/partners/src/PartnerServiceProvider.php`

## `partners_partner_tag`

- Defined/altered by: `database/migrations/tenant/2024_12_11_111929_create_partners_partner_tag_table.php`

### Column, key, and index definitions

- `$table->foreignId('tag_id') ->constrained('partners_tags') ->cascadeOnDelete();`
- `$table->foreignId('partner_id') ->constrained('partners_partners') ->cascadeOnDelete();`

### Foreign-key links

- `tag_id` -> `partners_tags` with `->cascadeOnDelete()`
- `partner_id` -> `partners_partners` with `->cascadeOnDelete()`

### Code touching this table directly

- `plugins/webkul/partners/src/Models/Partner.php`
- `plugins/webkul/partners/src/PartnerServiceProvider.php`

## `partners_partners`

- Defined/altered by: `database/migrations/tenant/2024_12_11_101220_create_partners_partners_table.php`, `database/migrations/tenant/2025_03_28_115218_add_address_columns_in_partners_partners_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->string('account_type')->default('individual');`
- `$table->string('sub_type')->nullable()->index()->default('partner');`
- `$table->string('name')->index();`
- `$table->string('avatar')->nullable();`
- `$table->string('email')->nullable();`
- `$table->string('job_title')->nullable();`
- `$table->string('website')->nullable();`
- `$table->string('tax_id')->nullable()->index();`
- `$table->string('phone')->nullable()->index();`
- `$table->string('mobile')->nullable()->index();`
- `$table->string('color')->nullable();`
- `$table->string('company_registry')->nullable()->index();`
- `$table->string('reference')->nullable()->index();`
- `$table->foreignId('parent_id') ->nullable() ->constrained('partners_partners') ->nullOnDelete();`
- `$table->foreignId('creator_id') ->nullable() ->constrained('users') ->nullOnDelete();`
- `$table->foreignId('user_id') ->nullable() ->constrained('users') ->nullOnDelete();`
- `$table->foreignId('title_id') ->nullable() ->constrained('partners_titles') ->nullOnDelete();`
- `$table->foreignId('company_id') ->nullable() ->constrained('companies') ->nullOnDelete();`
- `$table->foreignId('industry_id') ->nullable() ->constrained('partners_industries') ->nullOnDelete();`
- `$table->softDeletes();`
- `$table->timestamps();`
- `$table->string('street1')->nullable()->comment('Street 1');`
- `$table->string('street2')->nullable()->comment('Street 2');`
- `$table->string('city')->nullable()->comment('City');`
- `$table->string('zip')->nullable()->comment('Zip');`
- `$table->foreignId('state_id') ->nullable() ->constrained('states') ->restrictOnDelete();`
- `$table->foreignId('country_id') ->nullable() ->constrained('countries') ->restrictOnDelete();`

### Foreign-key links

- `parent_id` -> `partners_partners` with `->nullOnDelete()`
- `creator_id` -> `users` with `->nullOnDelete()`
- `user_id` -> `users` with `->nullOnDelete()`
- `title_id` -> `partners_titles` with `->nullOnDelete()`
- `company_id` -> `companies` with `->nullOnDelete()`
- `industry_id` -> `partners_industries` with `->nullOnDelete()`
- `state_id` -> `states` with `->restrictOnDelete()`
- `country_id` -> `countries` with `->restrictOnDelete()`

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

## `partners_tags`

- Defined/altered by: `database/migrations/tenant/2024_12_11_101927_create_partners_tags_table.php`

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

- `plugins/webkul/partners/src/Filament/Resources/PartnerResource/Schemas/PartnerForm.php`
- `plugins/webkul/partners/src/Models/Tag.php`
- `plugins/webkul/partners/src/PartnerServiceProvider.php`

## `partners_titles`

- Defined/altered by: `database/migrations/tenant/2024_12_11_101127_create_partners_titles_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->string('name');`
- `$table->string('short_name');`
- `$table->foreignId('creator_id') ->nullable() ->constrained('users') ->nullOnDelete();`
- `$table->timestamps();`

### Foreign-key links

- `creator_id` -> `users` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/partners/src/Filament/Resources/PartnerResource/Schemas/PartnerForm.php`
- `plugins/webkul/partners/src/Http/Requests/PartnerRequest.php`
- `plugins/webkul/partners/src/Models/Title.php`
- `plugins/webkul/partners/src/PartnerServiceProvider.php`

# Model map

## `Address`

- File: `src/Models/Address.php`
- Explicit table: Eloquent convention / inherited
- Relationships: none declared in this class.

## `Bank`

- File: `src/Models/Bank.php`
- Explicit table: Eloquent convention / inherited
- Relationships: none declared in this class.

## `BankAccount`

- File: `src/Models/BankAccount.php`
- Explicit table: `partners_bank_accounts`
- Relationships:
  - `bank()` - BelongsTo -> Bank
  - `partner()` - BelongsTo -> Partner
  - `creator()` - BelongsTo -> User via `creator_id`

## `Industry`

- File: `src/Models/Industry.php`
- Explicit table: `partners_industries`
- Relationships:
  - `creator()` - BelongsTo -> User

## `Partner`

- File: `src/Models/Partner.php`
- Explicit table: `partners_partners`
- Relationships:
  - `country()` - BelongsTo -> Country
  - `state()` - BelongsTo -> State
  - `parent()` - BelongsTo -> self
  - `creator()` - BelongsTo -> User
  - `user()` - BelongsTo -> User
  - `title()` - BelongsTo -> Title
  - `company()` - BelongsTo -> Company
  - `industry()` - BelongsTo -> Industry
  - `addresses()` - HasMany -> self via `parent_id`
  - `contacts()` - HasMany -> self via `parent_id`
  - `bankAccounts()` - HasMany -> BankAccount via `partner_id`
  - `tags()` - BelongsToMany -> Tag

## `Tag`

- File: `src/Models/Tag.php`
- Explicit table: `partners_tags`
- Relationships:
  - `creator()` - BelongsTo -> User

## `Title`

- File: `src/Models/Title.php`
- Explicit table: `partners_titles`
- Relationships:
  - `creator()` - BelongsTo -> User

