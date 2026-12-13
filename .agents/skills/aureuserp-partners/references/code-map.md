# partners code map

> Generated from the current repository by `aureuserp-plugin-builder/scripts/refresh_plugin_maps.php`. Regenerate after structural changes; add business invariants to `SKILL.md`, not here.

## Package wiring

- Root: `plugins/webkul/partners`
- Namespace mappings: `Webkul\Partner\ => src/`, `Webkul\Partner\Database\Factories\ => database/factories/`, `Webkul\Partner\Database\Seeders\ => database/seeders/`
- Laravel providers: `Webkul\Partner\PartnerServiceProvider`
- Declared plugin dependencies: none
- Route files: `routes/api.php`

## Persistence

### Tables created

- `partners_bank_accounts`
- `partners_industries`
- `partners_partner_tag`
- `partners_partners`
- `partners_tags`
- `partners_titles`

### Existing tables altered

- `partners_partners`

### Models

- `src/Models/Address.php`
- `src/Models/Bank.php`
- `src/Models/BankAccount.php`
- `src/Models/Industry.php`
- `src/Models/Partner.php`
- `src/Models/Tag.php`
- `src/Models/Title.php`

### Model relationship methods

- `BankAccount::bank() -> BelongsTo`
- `BankAccount::creator() -> BelongsTo`
- `BankAccount::partner() -> BelongsTo`
- `Industry::creator() -> BelongsTo`
- `Partner::addresses() -> HasMany`
- `Partner::bankAccounts() -> HasMany`
- `Partner::company() -> BelongsTo`
- `Partner::contacts() -> HasMany`
- `Partner::country() -> BelongsTo`
- `Partner::creator() -> BelongsTo`
- `Partner::industry() -> BelongsTo`
- `Partner::parent() -> BelongsTo`
- `Partner::state() -> BelongsTo`
- `Partner::tags() -> BelongsTo`
- `Partner::title() -> BelongsTo`
- `Partner::user() -> BelongsTo`
- `Tag::creator() -> BelongsTo`
- `Title::creator() -> BelongsTo`

## Application entry points

### Actions

- None found

### Services

- None found

### Enums

- `src/Enums/AccountType.php`
- `src/Enums/AddressType.php`

### Jobs

- None found

### Events and listeners

- None found

### Controllers

- `src/Http/Controllers/API/V1/AddressController.php`
- `src/Http/Controllers/API/V1/BankAccountController.php`
- `src/Http/Controllers/API/V1/Controller.php`
- `src/Http/Controllers/API/V1/IndustryController.php`
- `src/Http/Controllers/API/V1/PartnerController.php`
- `src/Http/Controllers/API/V1/TagController.php`
- `src/Http/Controllers/API/V1/TitleController.php`

### Form requests

- `src/Http/Requests/AddressRequest.php`
- `src/Http/Requests/BankAccountRequest.php`
- `src/Http/Requests/IndustryRequest.php`
- `src/Http/Requests/PartnerRequest.php`
- `src/Http/Requests/TagRequest.php`
- `src/Http/Requests/TitleRequest.php`

### API resources

- `src/Http/Resources/V1/AddressResource.php`
- `src/Http/Resources/V1/BankAccountResource.php`
- `src/Http/Resources/V1/IndustryResource.php`
- `src/Http/Resources/V1/PartnerResource.php`
- `src/Http/Resources/V1/TagResource.php`
- `src/Http/Resources/V1/TitleResource.php`

### Policies

- `src/Policies/AddressPolicy.php`
- `src/Policies/BankAccountPolicy.php`
- `src/Policies/BankPolicy.php`
- `src/Policies/IndustryPolicy.php`
- `src/Policies/PartnerPolicy.php`
- `src/Policies/TagPolicy.php`
- `src/Policies/TitlePolicy.php`

## Filament surface

- `src/Filament/Resources/AddressResource.php`
- `src/Filament/Resources/AddressResource/Schemas/AddressForm.php`
- `src/Filament/Resources/AddressResource/Tables/AddressesTable.php`
- `src/Filament/Resources/BankAccountResource.php`
- `src/Filament/Resources/BankAccountResource/Pages/ManageBankAccounts.php`
- `src/Filament/Resources/BankAccountResource/Schemas/BankAccountForm.php`
- `src/Filament/Resources/BankAccountResource/Tables/BankAccountsTable.php`
- `src/Filament/Resources/BankResource.php`
- `src/Filament/Resources/BankResource/Pages/ManageBanks.php`
- `src/Filament/Resources/IndustryResource.php`
- `src/Filament/Resources/IndustryResource/Pages/ManageIndustries.php`
- `src/Filament/Resources/IndustryResource/Schemas/IndustryForm.php`
- `src/Filament/Resources/IndustryResource/Tables/IndustriesTable.php`
- `src/Filament/Resources/PartnerResource.php`
- `src/Filament/Resources/PartnerResource/Pages/CreatePartner.php`
- `src/Filament/Resources/PartnerResource/Pages/EditPartner.php`
- `src/Filament/Resources/PartnerResource/Pages/ListPartners.php`
- `src/Filament/Resources/PartnerResource/Pages/ManageAddresses.php`
- `src/Filament/Resources/PartnerResource/Pages/ManageContacts.php`
- `src/Filament/Resources/PartnerResource/Pages/ViewPartner.php`
- `src/Filament/Resources/PartnerResource/RelationManagers/AddressesRelationManager.php`
- `src/Filament/Resources/PartnerResource/RelationManagers/ContactsRelationManager.php`
- `src/Filament/Resources/PartnerResource/Schemas/PartnerForm.php`
- `src/Filament/Resources/PartnerResource/Schemas/PartnerInfolist.php`
- `src/Filament/Resources/PartnerResource/Support/PartnerSchemaRegistry.php`
- `src/Filament/Resources/PartnerResource/Tables/PartnersTable.php`
- `src/Filament/Resources/TagResource.php`
- `src/Filament/Resources/TagResource/Pages/ManageTags.php`
- `src/Filament/Resources/TagResource/Schemas/TagForm.php`
- `src/Filament/Resources/TagResource/Tables/TagsTable.php`
- `src/Filament/Resources/TitleResource.php`
- `src/Filament/Resources/TitleResource/Pages/ManageTitles.php`
- `src/Filament/Resources/TitleResource/Schemas/TitleForm.php`
- `src/Filament/Resources/TitleResource/Tables/TitlesTable.php`

## Cross-plugin namespaces imported

- `Chatter`
- `Field`
- `PluginManager`
- `Security`
- `Support`
- `TableViews`

## Existing tests

- `tests/Feature/API/V1/AddressTest.php`
- `tests/Feature/API/V1/BankAccountTest.php`
- `tests/Feature/API/V1/IndustryTest.php`
- `tests/Feature/API/V1/PartnerTest.php`
- `tests/Feature/API/V1/TagTest.php`
- `tests/Feature/API/V1/TitleTest.php`
- `tests/Feature/Filament/PartnerTypeViewsTest.php`
- `tests/Feature/Filament/ResourceGlobalSearchSmokeTest.php`
- `tests/Feature/Workflows/CompanyIsolationTest.php`
- `tests/Feature/Workflows/CompanyScopingInvariantsTest.php`
