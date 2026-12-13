# contacts Filament resources and pages

> Generated from the current Filament PHP classes. Field/action lists show the editable and visible surface; inspect callbacks, policies, and services for conditional effects.

## `BankAccountResource`

- File: `src/Filament/Clusters/Configurations/Resources/BankAccountResource.php`
- Model: `BankAccount::class`
- Registered pages/routes:
  - `index` -> `ManageBankAccounts` at `/`
- Form/table/infolist fields discovered: none in local class (possibly inherited)
- Actions discovered: none in local class (possibly inherited)
- Supporting classes:
  - `src/Filament/Clusters/Configurations/Resources/BankAccountResource/Pages/ManageBankAccounts.php` - Inspect the parent class and actions to determine mutation and navigation effects.

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `BankResource`

- File: `src/Filament/Clusters/Configurations/Resources/BankResource.php`
- Model: `Bank::class`
- Registered pages/routes:
  - `index` -> `ManageBanks` at `/`
- Form/table/infolist fields discovered: none in local class (possibly inherited)
- Actions discovered: none in local class (possibly inherited)
- Supporting classes:
  - `src/Filament/Clusters/Configurations/Resources/BankResource/Pages/ManageBanks.php` - Inspect the parent class and actions to determine mutation and navigation effects.

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `IndustryResource`

- File: `src/Filament/Clusters/Configurations/Resources/IndustryResource.php`
- Model: `Industry::class`
- Registered pages/routes:
  - `index` -> `ManageIndustries` at `/`
- Form/table/infolist fields discovered: none in local class (possibly inherited)
- Actions discovered: none in local class (possibly inherited)
- Supporting classes:
  - `src/Filament/Clusters/Configurations/Resources/IndustryResource/Pages/ManageIndustries.php` - Inspect the parent class and actions to determine mutation and navigation effects.

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `TagResource`

- File: `src/Filament/Clusters/Configurations/Resources/TagResource.php`
- Model: `Tag::class`
- Registered pages/routes:
  - `index` -> `ManageTags` at `/`
- Form/table/infolist fields discovered: none in local class (possibly inherited)
- Actions discovered: none in local class (possibly inherited)
- Supporting classes:
  - `src/Filament/Clusters/Configurations/Resources/TagResource/Pages/ManageTags.php` - Inspect the parent class and actions to determine mutation and navigation effects.

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `TitleResource`

- File: `src/Filament/Clusters/Configurations/Resources/TitleResource.php`
- Model: `Title::class`
- Registered pages/routes:
  - `index` -> `ManageTitles` at `/`
- Form/table/infolist fields discovered: none in local class (possibly inherited)
- Actions discovered: none in local class (possibly inherited)
- Supporting classes:
  - `src/Filament/Clusters/Configurations/Resources/TitleResource/Pages/ManageTitles.php` - Inspect the parent class and actions to determine mutation and navigation effects.

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `AddressResource`

- File: `src/Filament/Resources/AddressResource.php`
- Model: `Address::class`
- Form/table/infolist fields discovered: none in local class (possibly inherited)
- Actions discovered: none in local class (possibly inherited)

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `PartnerResource`

- File: `src/Filament/Resources/PartnerResource.php`
- Model: `Partner::class`
- Registered pages/routes:
  - `index` -> `ListPartners` at `/`
  - `create` -> `CreatePartner` at `/create`
  - `view` -> `ViewPartner` at `/{record}`
  - `edit` -> `EditPartner` at `/{record}/edit`
  - `contacts` -> `ManageContacts` at `/{record}/contacts`
  - `addresses` -> `ManageAddresses` at `/{record}/addresses`
- Form/table/infolist fields discovered: none in local class (possibly inherited)
- Actions discovered: none in local class (possibly inherited)
- Supporting classes:
  - `src/Filament/Resources/PartnerResource/Pages/CreatePartner.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Resources/PartnerResource/Pages/EditPartner.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Resources/PartnerResource/Pages/ListPartners.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Resources/PartnerResource/Pages/ManageAddresses.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Resources/PartnerResource/Pages/ManageBankAccounts.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Resources/PartnerResource/Pages/ManageContacts.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Resources/PartnerResource/Pages/ViewPartner.php` - Inspect the parent class and actions to determine mutation and navigation effects.

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

