# support schema and relationships

> Generated from the current migrations and models. Read the named migration/model before changing a column because later migrations may modify earlier definitions.

## `activity_plan_templates`

- Defined/altered by: `database/migrations/tenant/2024_12_12_115728_create_activity_plan_templates_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->integer('sort')->nullable()->comment('Sort Order');`
- `$table->unsignedBigInteger('plan_id')->comment('Plan ID');`
- `$table->unsignedBigInteger('activity_type_id')->comment('Activity Type');`
- `$table->unsignedBigInteger('responsible_id')->nullable()->comment('Responsible');`
- `$table->unsignedBigInteger('creator_id')->nullable()->comment('Created By');`
- `$table->integer('delay_count')->nullable()->comment('Delay count');`
- `$table->string('delay_unit')->comment('Delay unit');`
- `$table->string('delay_from')->comment('Delay From');`
- `$table->text('summary')->nullable()->comment('Summary');`
- `$table->string('responsible_type')->comment('Responsible Type');`
- `$table->text('note')->nullable()->comment('Note');`
- `$table->foreign('plan_id')->references('id')->on('activity_plans')->onDelete('cascade');`
- `$table->foreign('activity_type_id')->references('id')->on('activity_types')->onDelete('restrict');`
- `$table->foreign('responsible_id')->references('id')->on('users')->onDelete('set null');`
- `$table->foreign('creator_id')->references('id')->on('users')->onDelete('set null');`
- `$table->timestamps();`

### Foreign-key links

- `plan_id` -> `activity_plans.id` with `->onDelete('cascade')`
- `activity_type_id` -> `activity_types.id` with `->onDelete('restrict')`
- `responsible_id` -> `users.id` with `->onDelete('set null')`
- `creator_id` -> `users.id` with `->onDelete('set null')`

### Code touching this table directly

- `plugins/webkul/support/src/Http/Resources/V1/ActivityPlanResource.php`
- `plugins/webkul/support/src/Models/ActivityPlanTemplate.php`
- `plugins/webkul/support/src/SupportServiceProvider.php`

## `activity_plans`

- Defined/altered by: `database/migrations/tenant/2024_12_12_114620_create_activity_plans_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->string('plugin')->nullable()->comment('Plugin name');`
- `$table->string('name')->comment('Name of the plan');`
- `$table->boolean('is_active')->nullable()->default(false)->comment('Status');`
- `$table->unsignedBigInteger('creator_id')->nullable()->comment('Created By');`
- `$table->unsignedBigInteger('company_id')->nullable()->comment('Company');`
- `$table->foreign('creator_id')->references('id')->on('users')->onDelete('set null');`
- `$table->foreign('company_id')->references('id')->on('companies')->onDelete('set null');`
- `$table->softDeletes();`
- `$table->timestamps();`

### Foreign-key links

- `creator_id` -> `users.id` with `->onDelete('set null')`
- `company_id` -> `companies.id` with `->onDelete('set null')`

### Code touching this table directly

- `plugins/webkul/employees/src/EmployeeServiceProvider.php`
- `plugins/webkul/plugin-manager/src/Console/Commands/InstallERP.php`
- `plugins/webkul/support/src/Models/ActivityPlan.php`
- `plugins/webkul/support/src/SupportServiceProvider.php`

## `activity_type_suggestions`

- Defined/altered by: `database/migrations/tenant/2024_12_17_082318_create_activity_type_suggestions_table.php`

### Column, key, and index definitions

- `$table->unsignedBigInteger('activity_type_id')->comment('The primary activity type');`
- `$table->unsignedBigInteger('suggested_activity_type_id')->comment('The suggested activity type');`
- `$table->foreign('activity_type_id', 'activity_type_id') ->references('id') ->on('activity_types') ->onDelete('cascade');`
- `$table->foreign('suggested_activity_type_id', 'suggested_activity_type_id') ->references('id') ->on('activity_types') ->onDelete('cascade');`

### Foreign-key links

- No explicit foreign key was found in this plugin's migrations. Check later migrations and inherited tables.

### Code touching this table directly

- `plugins/webkul/support/src/Filament/Resources/ActivityTypeResource/Schemas/ActivityTypeForm.php`
- `plugins/webkul/support/src/Models/ActivityType.php`
- `plugins/webkul/support/src/Models/ActivityTypeSuggestion.php`
- `plugins/webkul/support/src/SupportServiceProvider.php`

## `activity_types`

- Defined/altered by: `database/migrations/tenant/2024_12_12_115256_create_activity_types_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->integer('sort')->nullable()->comment('Sort order');`
- `$table->integer('delay_count')->nullable()->comment('Delay count');`
- `$table->string('delay_unit')->comment('Delay unit');`
- `$table->string('delay_from')->comment('Delay from');`
- `$table->string('icon')->nullable()->comment('Icon');`
- `$table->string('decoration_type')->nullable()->comment('Decoration type');`
- `$table->string('chaining_type')->nullable()->default(ActivityChainingType::SUGGEST)->comment('Chaining type');`
- `$table->string('plugin')->nullable()->comment('Plugin name');`
- `$table->string('category')->nullable()->comment('Category');`
- `$table->string('name')->comment('Name');`
- `$table->text('summary')->nullable()->comment('Summary');`
- `$table->text('default_note')->nullable()->comment('Default Note');`
- `$table->boolean('is_active')->default(true)->comment('Status');`
- `$table->boolean('keep_done')->default(false)->comment('Keep Done');`
- `$table->unsignedBigInteger('creator_id')->nullable()->comment('Created By');`
- `$table->unsignedBigInteger('default_user_id')->nullable()->comment('Default User');`
- `$table->unsignedBigInteger('activity_plan_id')->nullable()->comment('Activity Plan');`
- `$table->unsignedBigInteger('triggered_next_type_id')->nullable()->comment('Triggered Next Type');`
- `$table->foreign('activity_plan_id')->references('id')->on('activity_plans')->onDelete('cascade');`
- `$table->foreign('creator_id')->references('id')->on('users')->onDelete('set null');`
- `$table->foreign('default_user_id')->references('id')->on('users')->onDelete('set null');`
- `$table->foreign('triggered_next_type_id')->references('id')->on('activity_types')->onDelete('restrict');`
- `$table->softDeletes();`
- `$table->timestamps();`

### Foreign-key links

- `activity_plan_id` -> `activity_plans.id` with `->onDelete('cascade')`
- `creator_id` -> `users.id` with `->onDelete('set null')`
- `default_user_id` -> `users.id` with `->onDelete('set null')`
- `triggered_next_type_id` -> `activity_types.id` with `->onDelete('restrict')`

### Code touching this table directly

- `plugins/webkul/support/src/Http/Resources/V1/ActivityPlanResource.php`
- `plugins/webkul/support/src/Http/Resources/V1/ActivityTypeResource.php`
- `plugins/webkul/support/src/Models/ActivityType.php`
- `plugins/webkul/support/src/SupportServiceProvider.php`

## `banks`

- Defined/altered by: `database/migrations/tenant/2024_12_10_101420_create_banks_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->string('name')->nullable();`
- `$table->string('code')->nullable();`
- `$table->string('email')->nullable();`
- `$table->string('phone')->nullable();`
- `$table->string('street1')->nullable();`
- `$table->string('street2')->nullable();`
- `$table->string('city')->nullable();`
- `$table->string('zip')->nullable();`
- `$table->foreignId('state_id') ->nullable() ->constrained('states') ->restrictOnDelete();`
- `$table->foreignId('country_id') ->nullable() ->constrained('countries') ->restrictOnDelete();`
- `$table->foreignId('creator_id') ->constrained('users') ->setNullOnDelete();`
- `$table->softDeletes();`
- `$table->timestamps();`

### Foreign-key links

- `state_id` -> `states` with `->restrictOnDelete()`
- `country_id` -> `countries` with `->restrictOnDelete()`
- `creator_id` -> `users` with `->setNullOnDelete()`

### Code touching this table directly

- `plugins/webkul/accounts/src/Models/PaymentRegister.php`
- `plugins/webkul/partners/src/Http/Requests/BankAccountRequest.php`
- `plugins/webkul/support/src/Filament/Resources/BankResource/Pages/ManageBanks.php`
- `plugins/webkul/support/src/Http/Controllers/API/V1/BankController.php`
- `plugins/webkul/support/src/SupportServiceProvider.php`

## `calendar_attendances`

- Defined/altered by: `database/migrations/tenant/2026_04_02_000001_create_calendars_table.php`, `database/migrations/tenant/2026_05_01_065935_add_resource_columns_in_calendar_attendances_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->integer('sort')->nullable()->comment('Sort Order');`
- `$table->string('name')->comment('Name');`
- `$table->string('day_of_week')->comment('Day of Week');`
- `$table->string('day_period')->comment('Day Period');`
- `$table->string('week_type')->nullable()->comment('Week Type');`
- `$table->string('display_type')->nullable()->comment('Display Type');`
- `$table->string('date_from')->nullable()->comment('Date From');`
- `$table->string('date_to')->nullable()->comment('Date To');`
- `$table->string('duration_days')->nullable()->comment('Durations Days');`
- `$table->string('hour_from')->comment('Hour From');`
- `$table->string('hour_to')->comment('Hour To');`
- `$table->unsignedBigInteger('calendar_id')->comment('Calendar ID');`
- `$table->unsignedBigInteger('creator_id')->nullable()->comment('Created By');`
- `$table->foreign('calendar_id')->references('id')->on('calendars')->onDelete('cascade');`
- `$table->foreign('creator_id')->references('id')->on('users')->onDelete('set null');`
- `$table->timestamps();`
- `$table->nullableMorphs('resource');`

### Foreign-key links

- `calendar_id` -> `calendars.id` with `->onDelete('cascade')`
- `creator_id` -> `users.id` with `->onDelete('set null')`

### Code touching this table directly

- `plugins/webkul/support/src/Models/CalendarAttendance.php`
- `plugins/webkul/support/src/SupportServiceProvider.php`

## `calendar_leaves`

- Defined/altered by: `database/migrations/tenant/2026_04_02_000001_create_calendars_table.php`, `database/migrations/tenant/2026_04_29_065935_add_resource_columns_in_calendar_leaves_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->string('name');`
- `$table->string('time_type');`
- `$table->string('date_from');`
- `$table->string('date_to');`
- `$table->unsignedBigInteger('company_id')->nullable();`
- `$table->unsignedBigInteger('calendar_id')->nullable();`
- `$table->unsignedBigInteger('creator_id')->nullable();`
- `$table->foreign('company_id')->references('id')->on('companies')->onDelete('set null');`
- `$table->foreign('calendar_id')->references('id')->on('calendars')->onDelete('set null');`
- `$table->foreign('creator_id')->references('id')->on('users')->onDelete('set null');`
- `$table->timestamps();`
- `$table->nullableMorphs('resource');`

### Foreign-key links

- `company_id` -> `companies.id` with `->onDelete('set null')`
- `calendar_id` -> `calendars.id` with `->onDelete('set null')`
- `creator_id` -> `users.id` with `->onDelete('set null')`

### Code touching this table directly

- `plugins/webkul/support/src/Models/CalendarLeave.php`
- `plugins/webkul/support/src/SupportServiceProvider.php`

## `calendars`

- Defined/altered by: `database/migrations/tenant/2026_04_02_000001_create_calendars_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->string('name')->comment('Name');`
- `$table->string('timezone')->comment('Timezone');`
- `$table->float('hours_per_day')->nullable()->comment('Average Hour per Day');`
- `$table->boolean('is_active')->default(false)->comment('Status');`
- `$table->boolean('two_weeks_calendar')->nullable()->default(false)->comment('Calendar in 2 weeks mode');`
- `$table->boolean('flexible_hours')->nullable()->default(false)->comment('Flexible Hours');`
- `$table->float('full_time_required_hours')->nullable()->comment('Company Full Time');`
- `$table->unsignedBigInteger('creator_id')->nullable()->comment('Created By');`
- `$table->unsignedBigInteger('company_id')->nullable()->comment('Company');`
- `$table->foreign('creator_id')->references('id')->on('users')->onDelete('set null');`
- `$table->foreign('company_id')->references('id')->on('companies')->onDelete('set null');`
- `$table->softDeletes();`
- `$table->timestamps();`

### Foreign-key links

- `creator_id` -> `users.id` with `->onDelete('set null')`
- `company_id` -> `companies.id` with `->onDelete('set null')`

### Code touching this table directly

- `plugins/webkul/support/src/Models/Calendar.php`
- `plugins/webkul/support/src/SupportServiceProvider.php`

## `companies`

- Defined/altered by: `database/migrations/tenant/2024_12_10_092657_create_companies_table.php`, `database/migrations/tenant/2025_01_07_125015_add_partner_id_to_companies_table.php`, `database/migrations/tenant/2025_04_04_061507_add_address_columns_in_companies_table.php`, `database/migrations/tenant/2025_04_04_062023_alter_companies_table.php`, `database/migrations/tenant/2026_03_09_000001_add_unique_index_to_companies_name.php`, `database/migrations/tenant/2026_10_15_213107_add_business_type_to_companies_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->foreignId('parent_id') ->nullable() ->constrained('companies') ->cascadeOnDelete();`
- `$table->foreignId('currency_id') ->nullable() ->constrained('currencies') ->nullOnDelete();`
- `$table->foreignId('creator_id') ->nullable() ->constrained('users') ->nullOnDelete();`
- `$table->integer('sort')->nullable();`
- `$table->string('name')->nullable(false);`
- `$table->string('company_id')->unique();`
- `$table->string('tax_id')->unique()->nullable();`
- `$table->string('registration_number')->nullable();`
- `$table->string('email')->nullable();`
- `$table->string('phone')->nullable();`
- `$table->string('mobile')->nullable();`
- `$table->string('website')->nullable();`
- `$table->string('color')->nullable();`
- `$table->boolean('is_active')->default(true);`
- `$table->date('founded_date')->nullable();`
- `$table->softDeletes();`
- `$table->timestamps();`
- `$table->foreignId('partner_id') ->constrained('partners_partners') ->restrictOnDelete();`
- `$table->string('street1')->nullable()->comment('Street 1');`
- `$table->string('street2')->nullable()->comment('Street 2');`
- `$table->string('city')->nullable()->comment('City');`
- `$table->string('zip')->nullable()->comment('Zip');`
- `$table->foreignId('state_id') ->nullable() ->constrained('states') ->restrictOnDelete();`
- `$table->foreignId('country_id') ->nullable() ->constrained('countries') ->restrictOnDelete();`
- `$table->string('company_id')->nullable()->change();`
- `$table->string('company_id')->nullable(false)->change();`
- `$table->unique('name');`
- `$table->string('business_type', 32)->nullable()->after('name');`

### Foreign-key links

- `parent_id` -> `companies` with `->cascadeOnDelete()`
- `currency_id` -> `currencies` with `->nullOnDelete()`
- `creator_id` -> `users` with `->nullOnDelete()`
- `partner_id` -> `partners_partners` with `->restrictOnDelete()`
- `state_id` -> `states` with `->restrictOnDelete()`
- `country_id` -> `countries` with `->restrictOnDelete()`

### Code touching this table directly

- `app/Actions/Edge/ProcessSyncInboxEvents.php`
- `app/Http/Controllers/TenantHomeController.php`
- `app/Http/Requests/Edge/RegisterEdgeDeviceRequest.php`
- `app/Jobs/ProvisionTenantDatabase.php`
- `plugins/webkul/accounting/src/Filament/Clusters/Reporting/Pages/Concerns/ShowsCurrencyNotice.php`
- `plugins/webkul/accounting/src/Support/CompanyRateMap.php`
- `plugins/webkul/accounts/src/AccountServiceProvider.php`
- `plugins/webkul/accounts/src/Filament/Resources/AccountResource/Schemas/AccountForm.php`
- `plugins/webkul/accounts/src/Filament/Resources/PartnerResource/Schemas/AccountPartnerSchema.php`
- `plugins/webkul/accounts/src/Http/Controllers/API/V1/AccountController.php`
- `plugins/webkul/accounts/src/Http/Requests/FiscalPositionRequest.php`
- `plugins/webkul/accounts/src/Http/Requests/JournalRequest.php`
- `plugins/webkul/accounts/src/Http/Requests/PaymentTermRequest.php`
- `plugins/webkul/accounts/src/Http/Requests/TaxGroupRequest.php`
- `plugins/webkul/accounts/src/Http/Requests/TaxRequest.php`
- `plugins/webkul/accounts/src/Http/Resources/V1/AccountResource.php`
- `plugins/webkul/accounts/src/Models/Account.php`
- `plugins/webkul/accounts/src/Models/MoveLine.php`
- `plugins/webkul/accounts/src/Models/PaymentRegister.php`
- `plugins/webkul/accounts/src/Services/AccountingSetupService.php`
- `plugins/webkul/accounts/src/Services/Reconciler.php`
- `plugins/webkul/delivery/src/Http/Requests/SaveChannelRequest.php`
- `plugins/webkul/delivery/src/Http/Requests/SaveDriverRequest.php`
- `plugins/webkul/delivery/src/Http/Requests/SaveZoneRequest.php`
- `plugins/webkul/delivery/src/Http/Requests/SyncTasksRequest.php`
- `plugins/webkul/inventories/src/Http/Requests/LocationRequest.php`
- `plugins/webkul/inventories/src/Http/Requests/OperationTypeRequest.php`
- `plugins/webkul/inventories/src/Http/Requests/PackageTypeRequest.php`
- `plugins/webkul/inventories/src/Http/Requests/ProductQuantityRequest.php`
- `plugins/webkul/inventories/src/Http/Requests/RouteRequest.php`
- `plugins/webkul/inventories/src/Http/Requests/RuleRequest.php`
- `plugins/webkul/inventories/src/Http/Requests/ScrapRequest.php`
- `plugins/webkul/inventories/src/Http/Requests/StorageCategoryRequest.php`
- `plugins/webkul/inventories/src/Http/Requests/WarehouseRequest.php`
- `plugins/webkul/inventories/src/Support/StockScope.php`
- `plugins/webkul/partners/src/Filament/Resources/PartnerResource/Pages/ListPartners.php`
- `plugins/webkul/partners/src/Http/Requests/IndustryRequest.php`
- `plugins/webkul/partners/src/Http/Requests/PartnerRequest.php`
- `plugins/webkul/products/src/Http/Requests/PackagingRequest.php`
- `plugins/webkul/projects/src/Http/Requests/ProjectRequest.php`
- … 26 additional files; search the table name before editing.

## `countries`

- Defined/altered by: `database/migrations/tenant/2024_12_10_092651_create_countries_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->unsignedBigInteger('currency_id')->nullable();`
- `$table->string('phone_code')->nullable();`
- `$table->string('code', 2)->nullable();`
- `$table->string('name')->nullable();`
- `$table->boolean('state_required')->default(false);`
- `$table->boolean('zip_required')->default(false);`
- `$table->foreign('currency_id')->references('id')->on('currencies')->onDelete('set null')->onUpdate('no action');`
- `$table->timestamps();`

### Foreign-key links

- `currency_id` -> `currencies.id` with `->onDelete('set null')->onUpdate('no action')`

### Code touching this table directly

- `plugins/webkul/accounts/src/Http/Requests/FiscalPositionRequest.php`
- `plugins/webkul/accounts/src/Http/Requests/TaxGroupRequest.php`
- `plugins/webkul/accounts/src/Http/Requests/TaxRequest.php`
- `plugins/webkul/partners/src/Http/Requests/AddressRequest.php`
- `plugins/webkul/partners/src/Http/Requests/PartnerRequest.php`
- `plugins/webkul/plugin-manager/src/Console/Commands/InstallERP.php`
- `plugins/webkul/support/src/Http/Controllers/API/V1/CountryController.php`
- `plugins/webkul/support/src/Http/Requests/BankRequest.php`
- `plugins/webkul/support/src/Http/Requests/StateRequest.php`
- `plugins/webkul/support/src/SupportServiceProvider.php`

## `currencies`

- Defined/altered by: `database/migrations/tenant/2024_12_06_061927_create_currencies_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->string('name');`
- `$table->string('symbol')->nullable();`
- `$table->integer('iso_numeric')->nullable();`
- `$table->tinyInteger('decimal_places')->nullable();`
- `$table->string('full_name')->nullable();`
- `$table->decimal('rounding', 8, 2)->default(0.00);`
- `$table->boolean('active')->default(true);`
- `$table->timestamps();`

### Foreign-key links

- No explicit foreign key was found in this plugin's migrations. Check later migrations and inherited tables.

### Code touching this table directly

- `app/Actions/Edge/ProcessSyncInboxEvents.php`
- `app/Jobs/ProvisionTenantDatabase.php`
- `plugins/webkul/accounts/src/Http/Requests/AccountRequest.php`
- `plugins/webkul/accounts/src/Http/Requests/InvoiceRequest.php`
- `plugins/webkul/accounts/src/Http/Requests/JournalRequest.php`
- `plugins/webkul/accounts/src/Http/Requests/MovePaymentRequest.php`
- `plugins/webkul/accounts/src/Models/Move.php`
- `plugins/webkul/accounts/src/Models/MoveLine.php`
- `plugins/webkul/accounts/src/Services/Reconciler.php`
- `plugins/webkul/plugin-manager/src/Console/Commands/InstallERP.php`
- `plugins/webkul/purchases/src/Http/Requests/PurchaseAgreementRequest.php`
- `plugins/webkul/purchases/src/Http/Requests/PurchaseOrderRequest.php`
- `plugins/webkul/purchases/src/Http/Requests/VendorPriceListRequest.php`
- `plugins/webkul/sales/src/Http/Requests/OrderRequest.php`
- `plugins/webkul/support/src/Filament/Resources/CompanyResource/RelationManagers/BranchesRelationManager.php`
- `plugins/webkul/support/src/Filament/Resources/CompanyResource/Schemas/CompanyForm.php`
- `plugins/webkul/support/src/Http/Controllers/API/V1/CurrencyController.php`
- `plugins/webkul/support/src/Http/Requests/CountryRequest.php`
- `plugins/webkul/support/src/Http/Requests/CurrencyRequest.php`
- `plugins/webkul/support/src/SupportServiceProvider.php`

## `currency_rates`

- Defined/altered by: `database/migrations/tenant/2025_10_10_080114_create_currency_rates_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->string('name');`
- `$table->decimal('rate', 15, 6)->default(1.000000);`
- `$table->foreignId('currency_id') ->constrained('currencies') ->cascadeOnDelete();`
- `$table->foreignId('creator_id') ->nullable() ->constrained('users') ->nullOnDelete();`
- `$table->foreignId('company_id') ->nullable() ->constrained('companies') ->nullOnDelete();`
- `$table->timestamps();`

### Foreign-key links

- `currency_id` -> `currencies` with `->cascadeOnDelete()`
- `creator_id` -> `users` with `->nullOnDelete()`
- `company_id` -> `companies` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/support/src/SupportServiceProvider.php`

## `email_logs`

- Defined/altered by: `database/migrations/tenant/2025_01_03_061445_create_email_logs_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->string('recipient_email');`
- `$table->string('recipient_name');`
- `$table->string('subject');`
- `$table->string('status');`
- `$table->text('error_message')->nullable();`
- `$table->timestamp('sent_at');`
- `$table->timestamps();`

### Foreign-key links

- No explicit foreign key was found in this plugin's migrations. Check later migrations and inherited tables.

### Code touching this table directly

- `plugins/webkul/support/src/SupportServiceProvider.php`

## `plugin_dependencies`

- Defined/altered by: `database/migrations/tenant/2024_11_05_105112_create_plugin_dependencies_table.php`

### Column, key, and index definitions

- `$table->foreignId('plugin_id') ->constrained('plugins') ->cascadeOnDelete();`
- `$table->foreignId('dependency_id') ->constrained('plugins') ->cascadeOnDelete();`
- `$table->unique(['plugin_id', 'dependency_id']);`

### Foreign-key links

- `plugin_id` -> `plugins` with `->cascadeOnDelete()`
- `dependency_id` -> `plugins` with `->cascadeOnDelete()`

### Code touching this table directly

- `plugins/webkul/plugin-manager/src/Models/Plugin.php`
- `plugins/webkul/support/src/SupportServiceProvider.php`

## `quick_navigation_favorites`

- Defined/altered by: `database/migrations/tenant/2026_07_16_000001_create_quick_navigation_favorites_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->foreignId('user_id')->constrained()->cascadeOnDelete();`
- `$table->string('label');`
- `$table->string('url', 1024);`
- `$table->unsignedInteger('sort')->default(0);`
- `$table->timestamps();`
- `$table->index(['user_id', 'sort']);`

### Foreign-key links

- `user_id` -> `user (Laravel convention; confirm target table)` with `->cascadeOnDelete()`

### Code touching this table directly

- `plugins/webkul/support/src/Models/QuickNavigationFavorite.php`
- `plugins/webkul/support/src/SupportServiceProvider.php`

## `sequences`

- Defined/altered by: `database/migrations/tenant/2026_08_03_120000_create_sequences_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->string('code')->nullable();`
- `$table->string('scope_type')->nullable();`
- `$table->unsignedBigInteger('scope_id')->nullable();`
- `$table->string('variant')->default('');`
- `$table->string('name')->nullable();`
- `$table->string('prefix')->nullable();`
- `$table->string('suffix')->nullable();`
- `$table->unsignedTinyInteger('padding')->default(5);`
- `$table->unsignedBigInteger('next_number')->default(1);`
- `$table->unsignedInteger('step')->default(1);`
- `$table->string('reset_frequency')->default('never');`
- `$table->string('period_key')->nullable();`
- `$table->foreignId('company_id') ->nullable() ->constrained('companies') ->restrictOnDelete();`
- `$table->unsignedBigInteger('company_scope')->storedAs('coalesce(company_id, 0)');`
- `$table->timestamps();`
- `$table->unique(['code', 'company_scope']);`
- `$table->unique(['scope_type', 'scope_id', 'variant', 'company_scope'], 'sequences_scope_unique');`

### Foreign-key links

- `company_id` -> `companies` with `->restrictOnDelete()`

### Code touching this table directly

- `plugins/webkul/accounts/src/AccountServiceProvider.php`
- `plugins/webkul/accounts/src/Models/Journal.php`
- `plugins/webkul/inventories/src/InventoryServiceProvider.php`
- `plugins/webkul/inventories/src/Models/OperationType.php`
- `plugins/webkul/manufacturing/src/ManufacturingServiceProvider.php`
- `plugins/webkul/purchases/src/PurchaseServiceProvider.php`
- `plugins/webkul/sales/src/SaleServiceProvider.php`
- `plugins/webkul/support/src/Database/Dialects/DatabaseDialect.php`
- `plugins/webkul/support/src/Filament/Resources/SequenceResource/Pages/ManageSequences.php`
- `plugins/webkul/support/src/Models/Company.php`
- `plugins/webkul/support/src/Models/Sequence.php`
- `plugins/webkul/support/src/Services/SequenceService.php`
- `plugins/webkul/support/src/SupportServiceProvider.php`

## `states`

- Defined/altered by: `database/migrations/tenant/2024_12_10_092657_create_states_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->unsignedBigInteger('country_id');`
- `$table->string('name');`
- `$table->string('code');`
- `$table->foreign('country_id') ->references('id') ->on('countries') ->onDelete('cascade') ->onUpdate('no action');`
- `$table->timestamps();`

### Foreign-key links

- `country_id` -> `countries.id` with `->onDelete('cascade') ->onUpdate('no action')`

### Code touching this table directly

- `plugins/webkul/employees/src/Filament/Resources/EmployeeResource/Schemas/EmployeeForm.php`
- `plugins/webkul/inventories/src/InventoryManager.php`
- `plugins/webkul/partners/src/Filament/Resources/AddressResource/Schemas/AddressForm.php`
- `plugins/webkul/partners/src/Filament/Resources/PartnerResource/Schemas/PartnerForm.php`
- `plugins/webkul/partners/src/Http/Requests/AddressRequest.php`
- `plugins/webkul/partners/src/Http/Requests/PartnerRequest.php`
- `plugins/webkul/support/src/Filament/Resources/CompanyResource/RelationManagers/BranchesRelationManager.php`
- `plugins/webkul/support/src/Filament/Resources/CompanyResource/Schemas/CompanyForm.php`
- `plugins/webkul/support/src/Http/Controllers/API/V1/CountryController.php`
- `plugins/webkul/support/src/Http/Controllers/API/V1/StateController.php`
- `plugins/webkul/support/src/Http/Requests/BankRequest.php`
- `plugins/webkul/support/src/Http/Resources/V1/CountryResource.php`
- `plugins/webkul/support/src/Models/Country.php`
- `plugins/webkul/support/src/SupportServiceProvider.php`

## `unit_of_measure_categories`

- Defined/altered by: `database/migrations/tenant/2025_01_03_105625_create_unit_of_measure_categories_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->string('name');`
- `$table->foreignId('creator_id') ->nullable() ->constrained('users') ->nullOnDelete();`
- `$table->timestamps();`

### Foreign-key links

- `creator_id` -> `users` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/plugin-manager/src/Console/Commands/InstallERP.php`
- `plugins/webkul/support/src/Http/Requests/UOMRequest.php`
- `plugins/webkul/support/src/Models/UOMCategory.php`
- `plugins/webkul/support/src/SupportServiceProvider.php`

## `unit_of_measures`

- Defined/altered by: `database/migrations/tenant/2025_01_03_105627_create_unit_of_measures_table.php`, `database/migrations/tenant/2026_03_18_000001_alter_unit_of_measures_factor_precision.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->string('type');`
- `$table->string('name');`
- `$table->decimal('factor', 15, 4)->nullable()->default(0);`
- `$table->decimal('rounding', 15, 4)->nullable()->default(0);`
- `$table->foreignId('category_id') ->constrained('unit_of_measure_categories') ->restrictOnDelete();`
- `$table->foreignId('creator_id') ->nullable() ->constrained('users') ->nullOnDelete();`
- `$table->softDeletes();`
- `$table->timestamps();`
- `$table->double('factor')->nullable()->default(0)->change();`
- `$table->decimal('factor', 15, 4)->nullable()->default(0)->change();`

### Foreign-key links

- `category_id` -> `unit_of_measure_categories` with `->restrictOnDelete()`
- `creator_id` -> `users` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/accounts/src/Http/Requests/InvoiceRequest.php`
- `plugins/webkul/inventories/src/Http/Requests/OperationRequest.php`
- `plugins/webkul/inventories/src/Http/Requests/ScrapRequest.php`
- `plugins/webkul/plugin-manager/src/Console/Commands/InstallERP.php`
- `plugins/webkul/purchases/src/Http/Requests/PurchaseAgreementRequest.php`
- `plugins/webkul/purchases/src/Http/Requests/PurchaseOrderRequest.php`
- `plugins/webkul/sales/src/Http/Requests/OrderRequest.php`
- `plugins/webkul/support/src/Models/UOM.php`
- `plugins/webkul/support/src/SupportServiceProvider.php`

## `user_allowed_companies`

- Defined/altered by: `database/migrations/tenant/2024_12_10_100944_create_user_allowed_companies_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->unsignedBigInteger('user_id');`
- `$table->unsignedBigInteger('company_id');`
- `$table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');`
- `$table->foreign('company_id')->references('id')->on('companies')->onDelete('cascade');`

### Foreign-key links

- `user_id` -> `users.id` with `->onDelete('cascade')`
- `company_id` -> `companies.id` with `->onDelete('cascade')`

### Code touching this table directly

- `plugins/webkul/security/src/Models/User.php`
- `plugins/webkul/support/src/Models/Scopes/AllowedCompanyScope.php`
- `plugins/webkul/support/src/SupportServiceProvider.php`

## `utm_campaigns`

- Defined/altered by: `database/migrations/tenant/2025_01_10_094325_create_utm_campaigns_table.php`, `database/migrations/tenant/2025_08_08_104814_alter_utm_campaigns_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->foreignId('user_id')->nullable()->comment('Responsible user')->constrained('users')->restrictOnDelete();`
- `$table->foreignId('stage_id')->comment('Stage')->constrained('utm_stages')->restrictOnDelete();`
- `$table->string('color')->nullable()->comment('Color');`
- `$table->foreignId('created_by')->nullable()->comment('Created By')->constrained('users')->nullOnDelete();`
- `$table->string('name')->comment('Campaign Identifier');`
- `$table->string('title')->comment('Campaign Name');`
- `$table->boolean('is_active')->comment('Is Active')->default(false);`
- `$table->boolean('is_auto_campaign')->comment('Is Auto Campaign')->default(false);`
- `$table->foreignId('company_id')->nullable()->comment('Company')->constrained('companies')->nullOnDelete();`
- `$table->timestamps();`
- `$table->renameColumn('created_by', 'creator_id');`
- `$table->foreign('creator_id') ->references('id') ->on('users') ->nullOnDelete();`
- `$table->renameColumn('creator_id', 'created_by');`
- `$table->foreign('created_by') ->references('id') ->on('users') ->nullOnDelete();`

### Foreign-key links

- `user_id` -> `users` with `->restrictOnDelete()`
- `stage_id` -> `utm_stages` with `->restrictOnDelete()`
- `created_by` -> `users` with `->nullOnDelete()`
- `company_id` -> `companies` with `->nullOnDelete()`
- `creator_id` -> `users.id` with `->nullOnDelete()`
- `created_by` -> `users.id` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/plugin-manager/src/Console/Commands/InstallERP.php`
- `plugins/webkul/sales/src/Http/Requests/OrderRequest.php`
- `plugins/webkul/support/src/Models/UtmCampaign.php`
- `plugins/webkul/support/src/SupportServiceProvider.php`

## `utm_mediums`

- Defined/altered by: `database/migrations/tenant/2025_01_09_111545_create_utm_mediums_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->foreignId('creator_id')->nullable()->constrained('users')->nullOnDelete();`
- `$table->string('name')->comment('Name');`
- `$table->timestamps();`

### Foreign-key links

- `creator_id` -> `users` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/plugin-manager/src/Console/Commands/InstallERP.php`
- `plugins/webkul/sales/src/Http/Requests/OrderRequest.php`
- `plugins/webkul/support/src/Models/UTMMedium.php`
- `plugins/webkul/support/src/SupportServiceProvider.php`

## `utm_sources`

- Defined/altered by: `database/migrations/tenant/2025_01_09_114324_create_utm_sources_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->foreignId('creator_id')->nullable()->constrained('users')->nullOnDelete();`
- `$table->string('name')->comment('Name');`
- `$table->timestamps();`

### Foreign-key links

- `creator_id` -> `users` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/sales/src/Http/Requests/OrderRequest.php`
- `plugins/webkul/support/src/Models/UTMSource.php`
- `plugins/webkul/support/src/SupportServiceProvider.php`

## `utm_stages`

- Defined/altered by: `database/migrations/tenant/2025_01_10_094256_create_utm_stages_table.php`, `database/migrations/tenant/2025_08_08_104317_alter_utm_stages_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->integer('sort')->nullable()->comment('Sort Order');`
- `$table->string('name')->comment('Name');`
- `$table->foreignId('created_by')->nullable()->comment('Created By')->constrained('users')->nullOnDelete();`
- `$table->timestamps();`
- `$table->renameColumn('created_by', 'creator_id');`
- `$table->foreign('creator_id') ->references('id') ->on('users') ->nullOnDelete();`
- `$table->renameColumn('creator_id', 'created_by');`
- `$table->foreign('created_by') ->references('id') ->on('users') ->nullOnDelete();`

### Foreign-key links

- `created_by` -> `users` with `->nullOnDelete()`
- `creator_id` -> `users.id` with `->nullOnDelete()`
- `created_by` -> `users.id` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/plugin-manager/src/Console/Commands/InstallERP.php`
- `plugins/webkul/support/src/Models/UtmStage.php`
- `plugins/webkul/support/src/SupportServiceProvider.php`

# Model map

## `ActivityPlan`

- File: `src/Models/ActivityPlan.php`
- Explicit table: `activity_plans`
- Relationships:
  - `company()` - BelongsTo -> Company via `company_id`
  - `creator()` - BelongsTo -> User via `creator_id`
  - `activityTypes()` - HasMany -> ActivityType via `activity_plan_id`
  - `activityPlanTemplates()` - HasMany -> ActivityPlanTemplate via `plan_id`

## `ActivityPlanTemplate`

- File: `src/Models/ActivityPlanTemplate.php`
- Explicit table: `activity_plan_templates`
- Relationships:
  - `activityPlan()` - BelongsTo -> ActivityPlan via `plan_id`
  - `activityType()` - BelongsTo -> ActivityType via `activity_type_id`
  - `responsible()` - BelongsTo -> User via `responsible_id`
  - `creator()` - BelongsTo -> User via `creator_id`
  - `assignedUser()` - BelongsTo -> User via `user_id`

## `ActivityType`

- File: `src/Models/ActivityType.php`
- Explicit table: `activity_types`
- Relationships:
  - `activityPlan()` - BelongsTo -> ActivityPlan via `activity_plan_id`
  - `triggeredNextType()` - BelongsTo -> self via `triggered_next_type_id`
  - `activityTypes()` - HasMany -> self via `triggered_next_type_id`
  - `suggestedActivityTypes()` - BelongsToMany -> self
  - `creator()` - BelongsTo -> User via `creator_id`
  - `defaultUser()` - BelongsTo -> User via `default_user_id`

## `ActivityTypeSuggestion`

- File: `src/Models/ActivityTypeSuggestion.php`
- Explicit table: `activity_type_suggestions`
- Relationships: none declared in this class.

## `Bank`

- File: `src/Models/Bank.php`
- Explicit table: Eloquent convention / inherited
- Relationships:
  - `country()` - BelongsTo -> Country
  - `state()` - BelongsTo -> State
  - `creator()` - BelongsTo -> User

## `Calendar`

- File: `src/Models/Calendar.php`
- Explicit table: `calendars`
- Relationships:
  - `creator()` - BelongsTo -> User via `creator_id`

## `CalendarAttendance`

- File: `src/Models/CalendarAttendance.php`
- Explicit table: `calendar_attendances`
- Relationships:
  - `creator()` - BelongsTo -> User via `creator_id`
  - `resource()` - MorphTo

## `CalendarLeave`

- File: `src/Models/CalendarLeave.php`
- Explicit table: `calendar_leaves`
- Relationships:
  - `creator()` - BelongsTo -> User via `creator_id`
  - `resource()` - MorphTo

## `Company`

- File: `src/Models/Company.php`
- Explicit table: Eloquent convention / inherited
- Relationships:
  - `country()` - BelongsTo -> Country
  - `state()` - BelongsTo -> State
  - `creator()` - BelongsTo -> User via `creator_id`
  - `parent()` - BelongsTo -> Company via `parent_id`
  - `branches()` - HasMany -> Company via `parent_id`
  - `currency()` - BelongsTo -> Currency

## `HasContributedAttributes`

- File: `src/Models/Concerns/HasContributedAttributes.php`
- Explicit table: Eloquent convention / inherited
- Relationships: none declared in this class.

## `Country`

- File: `src/Models/Country.php`
- Explicit table: Eloquent convention / inherited
- Relationships:
  - `currency()` - BelongsTo -> Currency via `currency_id`
  - `states()` - HasMany -> State via `country_id`

## `Currency`

- File: `src/Models/Currency.php`
- Explicit table: Eloquent convention / inherited
- Relationships:
  - `rates()` - HasMany -> CurrencyRate
  - `companies()` - HasMany -> Company

## `CurrencyRate`

- File: `src/Models/CurrencyRate.php`
- Explicit table: Eloquent convention / inherited
- Relationships:
  - `creator()` - BelongsTo -> User
  - `company()` - BelongsTo -> Company

## `EmailLog`

- File: `src/Models/EmailLog.php`
- Explicit table: Eloquent convention / inherited
- Relationships: none declared in this class.

## `EmailTemplate`

- File: `src/Models/EmailTemplate.php`
- Explicit table: Eloquent convention / inherited
- Relationships: none declared in this class.

## `QuickNavigationFavorite`

- File: `src/Models/QuickNavigationFavorite.php`
- Explicit table: `quick_navigation_favorites`
- Relationships:
  - `user()` - BelongsTo -> User

## `AllowedCompanyScope`

- File: `src/Models/Scopes/AllowedCompanyScope.php`
- Explicit table: Eloquent convention / inherited
- Relationships: none declared in this class.

## `CompaniesScope`

- File: `src/Models/Scopes/CompaniesScope.php`
- Explicit table: Eloquent convention / inherited
- Relationships: none declared in this class.

## `CompanyScope`

- File: `src/Models/Scopes/CompanyScope.php`
- Explicit table: Eloquent convention / inherited
- Relationships: none declared in this class.

## `Sequence`

- File: `src/Models/Sequence.php`
- Explicit table: `sequences`
- Relationships:
  - `scope()` - MorphTo
  - `company()` - BelongsTo -> Company

## `State`

- File: `src/Models/State.php`
- Explicit table: Eloquent convention / inherited
- Relationships:
  - `country()` - BelongsTo -> Country via `country_id`

## `UOM`

- File: `src/Models/UOM.php`
- Explicit table: `unit_of_measures`
- Relationships:
  - `category()` - BelongsTo -> UOMCategory
  - `creator()` - BelongsTo -> User

## `UOMCategory`

- File: `src/Models/UOMCategory.php`
- Explicit table: `unit_of_measure_categories`
- Relationships:
  - `creator()` - BelongsTo -> User
  - `uoms()` - HasMany -> UOM via `category_id`

## `UTMMedium`

- File: `src/Models/UTMMedium.php`
- Explicit table: `utm_mediums`
- Relationships:
  - `creator()` - BelongsTo -> User via `creator_id`

## `UTMSource`

- File: `src/Models/UTMSource.php`
- Explicit table: `utm_sources`
- Relationships:
  - `creator()` - BelongsTo -> User via `creator_id`

## `UtmCampaign`

- File: `src/Models/UtmCampaign.php`
- Explicit table: `utm_campaigns`
- Relationships:
  - `creator()` - BelongsTo -> User via `creator_id`

## `UtmStage`

- File: `src/Models/UtmStage.php`
- Explicit table: `utm_stages`
- Relationships:
  - `creator()` - BelongsTo -> User via `creator_id`

