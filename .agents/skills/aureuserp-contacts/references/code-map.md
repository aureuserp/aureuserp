# contacts code map

> Generated from the current repository by `aureuserp-plugin-builder/scripts/refresh_plugin_maps.php`. Regenerate after structural changes; add business invariants to `SKILL.md`, not here.

## Package wiring

- Root: `plugins/webkul/contacts`
- Namespace mappings: `Webkul\Contact\ => src/`, `Webkul\Contact\Database\Factories\ => database/factories/`, `Webkul\Contact\Database\Seeders\ => database/seeders/`
- Laravel providers: `Webkul\Contact\ContactServiceProvider`
- Declared plugin dependencies: none
- Route files: none

## Persistence

### Tables created

- None found

### Existing tables altered

- None found

### Models

- `src/Models/Address.php`
- `src/Models/Bank.php`
- `src/Models/BankAccount.php`
- `src/Models/Industry.php`
- `src/Models/Partner.php`
- `src/Models/Tag.php`
- `src/Models/Title.php`

### Model relationship methods

- None found

## Application entry points

### Actions

- None found

### Services

- None found

### Enums

- None found

### Jobs

- None found

### Events and listeners

- None found

### Controllers

- None found

### Form requests

- None found

### API resources

- None found

### Policies

- `src/Policies/AddressPolicy.php`
- `src/Policies/BankAccountPolicy.php`
- `src/Policies/BankPolicy.php`
- `src/Policies/IndustryPolicy.php`
- `src/Policies/PartnerPolicy.php`
- `src/Policies/TagPolicy.php`
- `src/Policies/TitlePolicy.php`

## Filament surface

- `src/Filament/Clusters/Configurations.php`
- `src/Filament/Clusters/Configurations/Resources/BankAccountResource.php`
- `src/Filament/Clusters/Configurations/Resources/BankAccountResource/Pages/ManageBankAccounts.php`
- `src/Filament/Clusters/Configurations/Resources/BankResource.php`
- `src/Filament/Clusters/Configurations/Resources/BankResource/Pages/ManageBanks.php`
- `src/Filament/Clusters/Configurations/Resources/IndustryResource.php`
- `src/Filament/Clusters/Configurations/Resources/IndustryResource/Pages/ManageIndustries.php`
- `src/Filament/Clusters/Configurations/Resources/TagResource.php`
- `src/Filament/Clusters/Configurations/Resources/TagResource/Pages/ManageTags.php`
- `src/Filament/Clusters/Configurations/Resources/TitleResource.php`
- `src/Filament/Clusters/Configurations/Resources/TitleResource/Pages/ManageTitles.php`
- `src/Filament/Resources/AddressResource.php`
- `src/Filament/Resources/PartnerResource.php`
- `src/Filament/Resources/PartnerResource/Pages/CreatePartner.php`
- `src/Filament/Resources/PartnerResource/Pages/EditPartner.php`
- `src/Filament/Resources/PartnerResource/Pages/ListPartners.php`
- `src/Filament/Resources/PartnerResource/Pages/ManageAddresses.php`
- `src/Filament/Resources/PartnerResource/Pages/ManageBankAccounts.php`
- `src/Filament/Resources/PartnerResource/Pages/ManageContacts.php`
- `src/Filament/Resources/PartnerResource/Pages/ViewPartner.php`

## Cross-plugin namespaces imported

- `Account`
- `Partner`
- `PluginManager`
- `Security`
- `Support`

## Existing tests

- None found
