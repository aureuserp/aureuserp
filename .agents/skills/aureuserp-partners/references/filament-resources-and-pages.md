# partners Filament resources and pages

> Generated from the current Filament PHP classes. Field/action lists show the editable and visible surface; inspect callbacks, policies, and services for conditional effects.

## `AddressResource`

- File: `src/Filament/Resources/AddressResource.php`
- Model: `Address::class`
- Form/table/infolist fields discovered: `Radio: sub_type`, `Select: parent_id`, `TextInput: name`, `TextInput: email`, `TextInput: phone`, `TextInput: mobile`, `TextInput: street1`, `TextInput: street2`, `TextInput: city`, `TextInput: zip`, `Select: country_id`, `Select: state_id`, `TextInput: code`, `TextColumn: sub_type`, `TextColumn: name`, `TextColumn: country.name`, `TextColumn: state.name`, `TextColumn: street1`, `TextColumn: street2`, `TextColumn: city`, `TextColumn: zip`
- Actions discovered: `CreateAction`, `EditAction`, `DeleteAction`, `DeleteBulkAction`
- Action effects:
  - `CreateAction` - creates a model record through the resource form.
  - `EditAction` - updates the selected model record.
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
  - `DeleteBulkAction` - inspect the configured callback and target records before changing it.
- Supporting classes:
  - `src/Filament/Resources/AddressResource/Schemas/AddressForm.php`
  - `src/Filament/Resources/AddressResource/Tables/AddressesTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `BankAccountResource`

- File: `src/Filament/Resources/BankAccountResource.php`
- Model: `BankAccount::class`
- Form/table/infolist fields discovered: `TextInput: account_number`, `Toggle: can_send_money`, `Select: bank_id`, `Select: partner_id`, `TextColumn: account_number`, `TextColumn: bank.name`, `TextColumn: partner.name`, `IconColumn: can_send_money`, `TextColumn: deleted_at`, `TextColumn: created_at`, `TextColumn: updated_at`
- Actions discovered: `CreateAction`, `EditAction`, `RestoreAction`, `DeleteAction`, `ForceDeleteAction`, `RestoreBulkAction`, `DeleteBulkAction`, `ForceDeleteBulkAction`
- Action effects:
  - `CreateAction` - creates a model record through the resource form.
  - `EditAction` - updates the selected model record.
  - `RestoreAction` - restores a soft-deleted record.
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
  - `ForceDeleteAction` - permanently deletes a soft-deleted record.
  - `RestoreBulkAction` - inspect the configured callback and target records before changing it.
  - `DeleteBulkAction` - inspect the configured callback and target records before changing it.
  - `ForceDeleteBulkAction` - inspect the configured callback and target records before changing it.
- Supporting classes:
  - `src/Filament/Resources/BankAccountResource/Pages/ManageBankAccounts.php` - Hosts a combined record table; mutations exist only when its header/table actions register them.
  - `src/Filament/Resources/BankAccountResource/Schemas/BankAccountForm.php`
  - `src/Filament/Resources/BankAccountResource/Tables/BankAccountsTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `BankResource`

- File: `src/Filament/Resources/BankResource.php`
- Model: `Bank::class`
- Form/table/infolist fields discovered: none in local class (possibly inherited)
- Actions discovered: none in local class (possibly inherited)
- Supporting classes:
  - `src/Filament/Resources/BankResource/Pages/ManageBanks.php` - Inspect the parent class and actions to determine mutation and navigation effects.

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `IndustryResource`

- File: `src/Filament/Resources/IndustryResource.php`
- Model: `Industry::class`
- Form/table/infolist fields discovered: `TextInput: name`, `TextInput: description`, `TextColumn: name`, `TextColumn: description`
- Actions discovered: `CreateAction`, `EditAction`, `RestoreAction`, `DeleteAction`, `ForceDeleteAction`, `RestoreBulkAction`, `DeleteBulkAction`, `ForceDeleteBulkAction`
- Action effects:
  - `CreateAction` - creates a model record through the resource form.
  - `EditAction` - updates the selected model record.
  - `RestoreAction` - restores a soft-deleted record.
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
  - `ForceDeleteAction` - permanently deletes a soft-deleted record.
  - `RestoreBulkAction` - inspect the configured callback and target records before changing it.
  - `DeleteBulkAction` - inspect the configured callback and target records before changing it.
  - `ForceDeleteBulkAction` - inspect the configured callback and target records before changing it.
- Supporting classes:
  - `src/Filament/Resources/IndustryResource/Pages/ManageIndustries.php` - Hosts a combined record table; mutations exist only when its header/table actions register them.
  - `src/Filament/Resources/IndustryResource/Schemas/IndustryForm.php`
  - `src/Filament/Resources/IndustryResource/Tables/IndustriesTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `PartnerResource`

- File: `src/Filament/Resources/PartnerResource.php`
- Model: `Partner::class`
- Form/table/infolist fields discovered: `Radio: account_type`, `TextInput: name`, `Select: parent_id`, `FileUpload: avatar`, `TextInput: tax_id`, `TextInput: job_title`, `TextInput: phone`, `TextInput: mobile`, `TextInput: email`, `TextInput: website`, `Select: title_id`, `TextInput: short_name`, `Select: tags`, `ColorPicker: color`, `TextInput: street1`, `TextInput: street2`, `TextInput: city`, `TextInput: zip`, `Select: country_id`, `Select: state_id`, `TextInput: code`, `Select: user_id`, `TextInput: company_registry`, `TextInput: reference`, `Select: industry_id`, `TextEntry: account_type`, `TextEntry: name`, `TextEntry: parent.name`, `ImageEntry: avatar`, `TextEntry: tax_id`, `TextEntry: job_title`, `TextEntry: phone`, `TextEntry: mobile`, `TextEntry: email`, `TextEntry: website`, `TextEntry: title.name`, `TextEntry: tags.name`, `TextEntry: street1`, `TextEntry: street2`, `TextEntry: city`, `TextEntry: zip`, `TextEntry: country.name`, `TextEntry: state.name`, `TextEntry: user.name`, `TextEntry: company_registry`, `TextEntry: reference`, `TextEntry: industry.name`, `ImageColumn: avatar`, `TextColumn: name`, `TextColumn: parent.name`, `TextColumn: job_title`, `TextColumn: email`, `TextColumn: phone`, `TextColumn: tags.name`
- Actions discovered: `ChatterAction`, `ViewAction`, `DeleteAction`, `CreateAction`, `EditAction`, `ActivityTableAction`, `RestoreAction`, `ForceDeleteAction`, `RestoreBulkAction`, `DeleteBulkAction`, `ForceDeleteBulkAction`
- Action effects:
  - `ChatterAction` - inspect the configured callback and target records before changing it.
  - `ViewAction` - opens a read-only record view.
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
  - `CreateAction` - creates a model record through the resource form.
  - `EditAction` - updates the selected model record.
  - `ActivityTableAction` - inspect the configured callback and target records before changing it.
  - `RestoreAction` - restores a soft-deleted record.
  - `ForceDeleteAction` - permanently deletes a soft-deleted record.
  - `RestoreBulkAction` - inspect the configured callback and target records before changing it.
  - `DeleteBulkAction` - inspect the configured callback and target records before changing it.
  - `ForceDeleteBulkAction` - inspect the configured callback and target records before changing it.
- Supporting classes:
  - `src/Filament/Resources/PartnerResource/Pages/CreatePartner.php` - Creates a new model record through the resource form.
  - `src/Filament/Resources/PartnerResource/Pages/EditPartner.php` - Updates an existing model record and may expose delete/restore actions.
  - `src/Filament/Resources/PartnerResource/Pages/ListPartners.php` - Lists records with filters, bulk actions, saved views, and navigation to CRUD pages.
  - `src/Filament/Resources/PartnerResource/Pages/ManageAddresses.php` - Manages records through a parent relation and therefore affects both sides of that relation.
  - `src/Filament/Resources/PartnerResource/Pages/ManageContacts.php` - Manages records through a parent relation and therefore affects both sides of that relation.
  - `src/Filament/Resources/PartnerResource/Pages/ViewPartner.php` - Displays a read-only record/infolist and record actions.
  - `src/Filament/Resources/PartnerResource/RelationManagers/AddressesRelationManager.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Resources/PartnerResource/RelationManagers/ContactsRelationManager.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Resources/PartnerResource/Schemas/PartnerForm.php`
  - `src/Filament/Resources/PartnerResource/Schemas/PartnerInfolist.php`
  - `src/Filament/Resources/PartnerResource/Support/PartnerSchemaRegistry.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Resources/PartnerResource/Tables/PartnersTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `TagResource`

- File: `src/Filament/Resources/TagResource.php`
- Model: `Tag::class`
- Form/table/infolist fields discovered: `TextInput: name`, `ColorPicker: color`, `TextColumn: name`, `ColorColumn: color`
- Actions discovered: `CreateAction`, `EditAction`, `RestoreAction`, `DeleteAction`, `ForceDeleteAction`, `RestoreBulkAction`, `DeleteBulkAction`, `ForceDeleteBulkAction`
- Action effects:
  - `CreateAction` - creates a model record through the resource form.
  - `EditAction` - updates the selected model record.
  - `RestoreAction` - restores a soft-deleted record.
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
  - `ForceDeleteAction` - permanently deletes a soft-deleted record.
  - `RestoreBulkAction` - inspect the configured callback and target records before changing it.
  - `DeleteBulkAction` - inspect the configured callback and target records before changing it.
  - `ForceDeleteBulkAction` - inspect the configured callback and target records before changing it.
- Supporting classes:
  - `src/Filament/Resources/TagResource/Pages/ManageTags.php` - Hosts a combined record table; mutations exist only when its header/table actions register them.
  - `src/Filament/Resources/TagResource/Schemas/TagForm.php`
  - `src/Filament/Resources/TagResource/Tables/TagsTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `TitleResource`

- File: `src/Filament/Resources/TitleResource.php`
- Model: `Title::class`
- Form/table/infolist fields discovered: `TextInput: name`, `TextInput: short_name`, `TextColumn: name`, `TextColumn: short_name`, `TextColumn: created_at`, `TextColumn: updated_at`
- Actions discovered: `CreateAction`, `EditAction`, `DeleteAction`, `DeleteBulkAction`
- Action effects:
  - `CreateAction` - creates a model record through the resource form.
  - `EditAction` - updates the selected model record.
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
  - `DeleteBulkAction` - inspect the configured callback and target records before changing it.
- Supporting classes:
  - `src/Filament/Resources/TitleResource/Pages/ManageTitles.php` - Hosts a combined record table; mutations exist only when its header/table actions register them.
  - `src/Filament/Resources/TitleResource/Schemas/TitleForm.php`
  - `src/Filament/Resources/TitleResource/Tables/TitlesTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

