# support Filament resources and pages

> Generated from the current Filament PHP classes. Field/action lists show the editable and visible surface; inspect callbacks, policies, and services for conditional effects.

## `ActivityTypeResource`

- File: `src/Filament/Resources/ActivityTypeResource.php`
- Model: `ActivityType::class`
- Registered pages/routes:
  - `index` -> `ListActivityTypes` at `/`
  - `create` -> `CreateActivityType` at `/create`
  - `view` -> `ViewActivityType` at `/{record}`
  - `edit` -> `EditActivityType` at `/{record}/edit`
- Form/table/infolist fields discovered: `TextInput: name`, `Select: category`, `Select: default_user_id`, `Textarea: summary`, `RichEditor: default_note`, `TextInput: delay_count`, `Select: delay_unit`, `Select: delay_from`, `Select: decoration_type`, `Select: chaining_type`, `Select: activity_type_suggestions`, `Select: triggered_next_type_id`, `Toggle: is_active`, `Toggle: keep_done`, `TextEntry: name`, `TextEntry: category`, `TextEntry: defaultUser.name`, `TextEntry: plugin`, `TextEntry: summary`, `TextEntry: default_note`, `TextEntry: delay_count`, `TextEntry: delay_unit`, `TextEntry: delay_from`, `TextEntry: icon`, `TextEntry: decoration_type`, `TextEntry: chaining_type`, `TextEntry: suggestedActivityTypes.name`, `TextEntry: triggeredNextType.name`, `IconEntry: is_active`, `IconEntry: keep_done`, `TextColumn: name`, `TextColumn: summary`, `TextColumn: delay_count`, `TextColumn: delay_from`, `TextColumn: category`, `IconColumn: is_active`, `TextColumn: created_at`, `TextColumn: updated_at`
- Actions discovered: `ViewAction`, `DeleteAction`, `CreateAction`, `EditAction`, `RestoreAction`, `ForceDeleteAction`, `RestoreBulkAction`, `DeleteBulkAction`, `ForceDeleteBulkAction`
- Action effects:
  - `ViewAction` - opens a read-only record view.
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
  - `CreateAction` - creates a model record through the resource form.
  - `EditAction` - updates the selected model record.
  - `RestoreAction` - restores a soft-deleted record.
  - `ForceDeleteAction` - permanently deletes a soft-deleted record.
  - `RestoreBulkAction` - inspect the configured callback and target records before changing it.
  - `DeleteBulkAction` - inspect the configured callback and target records before changing it.
  - `ForceDeleteBulkAction` - inspect the configured callback and target records before changing it.
- Supporting classes:
  - `src/Filament/Resources/ActivityTypeResource/Pages/CreateActivityType.php` - Creates a new model record through the resource form.
  - `src/Filament/Resources/ActivityTypeResource/Pages/EditActivityType.php` - Updates an existing model record and may expose delete/restore actions.
  - `src/Filament/Resources/ActivityTypeResource/Pages/ListActivityTypes.php` - Lists records with filters, bulk actions, saved views, and navigation to CRUD pages.
  - `src/Filament/Resources/ActivityTypeResource/Pages/ViewActivityType.php` - Displays a read-only record/infolist and record actions.
  - `src/Filament/Resources/ActivityTypeResource/Schemas/ActivityTypeForm.php`
  - `src/Filament/Resources/ActivityTypeResource/Schemas/ActivityTypeInfolist.php`
  - `src/Filament/Resources/ActivityTypeResource/Tables/ActivityTypesTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `BankResource`

- File: `src/Filament/Resources/BankResource.php`
- Model: `Bank::class`
- Form/table/infolist fields discovered: `TextInput: name`, `TextInput: code`, `TextInput: email`, `TextInput: phone`, `Select: country_id`, `Select: state_id`, `TextInput: street1`, `TextInput: street2`, `TextInput: city`, `TextInput: zip`, `TextColumn: name`, `TextColumn: code`, `TextColumn: country.name`, `TextColumn: deleted_at`, `TextColumn: created_at`, `TextColumn: updated_at`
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
  - `src/Filament/Resources/BankResource/Pages/ManageBanks.php` - Hosts a combined record table; mutations exist only when its header/table actions register them.
  - `src/Filament/Resources/BankResource/Schemas/BankForm.php`
  - `src/Filament/Resources/BankResource/Tables/BanksTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `CalendarResource`

- File: `src/Filament/Resources/CalendarResource.php`
- Model: `Calendar::class`
- Registered pages/routes:
  - `index` -> `ListCalendars` at `/`
  - `create` -> `CreateCalendar` at `/create`
  - `view` -> `ViewCalendar` at `/{record}`
  - `edit` -> `EditCalendar` at `/{record}/edit`
- Form/table/infolist fields discovered: `TextInput: name`, `Select: day_of_week`, `Select: day_period`, `Select: week_type`, `TimePicker: hour_from`, `TimePicker: hour_to`, `DatePicker: date_from`, `DatePicker: date_to`, `Select: display_type`, `TextInput: duration_days`, `TextColumn: name`, `TextColumn: day_of_week`, `TextColumn: day_period`, `TextColumn: hour_from`, `TextColumn: hour_to`, `TextColumn: date_from`, `TextColumn: date_to`, `TextColumn: display_type`, `TextColumn: created_at`, `TextColumn: updated_at`, `TextEntry: name`, `TextEntry: day_of_week`, `TextEntry: day_period`, `TextEntry: week_type`, `TextEntry: hour_from`, `TextEntry: hour_to`, `TextEntry: date_from`, `TextEntry: date_to`, `TextEntry: display_type`, `TextEntry: duration_days`, `Select: timezone`, `Select: company_id`, `TextInput: hours_per_day`, `TextInput: full_time_required_hours`, `Toggle: is_active`, `Toggle: two_weeks_calendar`, `Toggle: flexible_hours`, `TextEntry: timezone`, `TextEntry: company.name`, `TextEntry: hours_per_day`, `TextEntry: full_time_required_hours`, `IconEntry: is_active`, `IconEntry: two_weeks_calendar`, `IconEntry: flexible_hours`, `TextColumn: id`, `TextColumn: timezone`, `TextColumn: company.name`, `IconColumn: flexible_hours`, `IconColumn: is_active`, `TextColumn: hours_per_day`, `TextColumn: creator.name`
- Actions discovered: `ViewAction`, `DeleteAction`, `CreateAction`, `EditAction`, `RestoreAction`, `DeleteBulkAction`, `ForceDeleteBulkAction`, `RestoreBulkAction`, `ForceDeleteAction`
- Action effects:
  - `ViewAction` - opens a read-only record view.
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
  - `CreateAction` - creates a model record through the resource form.
  - `EditAction` - updates the selected model record.
  - `RestoreAction` - restores a soft-deleted record.
  - `DeleteBulkAction` - inspect the configured callback and target records before changing it.
  - `ForceDeleteBulkAction` - inspect the configured callback and target records before changing it.
  - `RestoreBulkAction` - inspect the configured callback and target records before changing it.
  - `ForceDeleteAction` - permanently deletes a soft-deleted record.
- Supporting classes:
  - `src/Filament/Resources/CalendarResource/Pages/CreateCalendar.php` - Creates a new model record through the resource form.
  - `src/Filament/Resources/CalendarResource/Pages/EditCalendar.php` - Updates an existing model record and may expose delete/restore actions.
  - `src/Filament/Resources/CalendarResource/Pages/ListCalendars.php` - Lists records with filters, bulk actions, saved views, and navigation to CRUD pages.
  - `src/Filament/Resources/CalendarResource/Pages/ViewCalendar.php` - Displays a read-only record/infolist and record actions.
  - `src/Filament/Resources/CalendarResource/RelationManagers/CalendarAttendance.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Resources/CalendarResource/Schemas/CalendarForm.php`
  - `src/Filament/Resources/CalendarResource/Schemas/CalendarInfolist.php`
  - `src/Filament/Resources/CalendarResource/Tables/CalendarsTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `CompanyResource`

- File: `src/Filament/Resources/CompanyResource.php`
- Model: `Company::class`
- Registered pages/routes:
  - `index` -> `ListCompanies` at `/`
  - `create` -> `CreateCompany` at `/create`
  - `view` -> `ViewCompany` at `/{record}`
  - `edit` -> `EditCompany` at `/{record}/edit`
- Form/table/infolist fields discovered: `TextInput: name`, `TextInput: registration_number`, `TextInput: company_id`, `TextInput: tax_id`, `ColorPicker: color`, `FileUpload: avatar`, `TextInput: street1`, `TextInput: street2`, `TextInput: city`, `TextInput: zip`, `Select: country_id`, `Select: state_id`, `TextInput: code`, `Select: currency_id`, `TextInput: full_name`, `TextInput: symbol`, `TextInput: iso_numeric`, `TextInput: decimal_places`, `TextInput: rounding`, `Toggle: active`, `DatePicker: founded_date`, `Toggle: is_active`, `TextInput: phone`, `TextInput: mobile`, `TextInput: email`, `ImageColumn: partner.avatar`, `TextColumn: name`, `TextColumn: email`, `TextColumn: city`, `TextColumn: country.name`, `TextColumn: currency.full_name`, `IconColumn: is_active`, `TextColumn: created_at`, `TextColumn: updated_at`, `TextEntry: name`, `TextEntry: registration_number`, `TextEntry: tax_id`, `TextEntry: color`, `ImageEntry: partner.avatar`, `TextEntry: address.street1`, `TextEntry: address.street2`, `TextEntry: address.city`, `TextEntry: address.zip`, `TextEntry: address.country.name`, `TextEntry: address.state.name`, `TextEntry: currency.full_name`, `TextEntry: founded_date`, `IconEntry: is_active`, `TextEntry: phone`, `TextEntry: mobile`, `TextEntry: email`, `Select: business_type`, `TextInput: website`, `TextEntry: company_id`, `TextEntry: website`, `TextEntry: street1`, `TextEntry: street2`, `TextEntry: city`, `TextEntry: zip`, `TextEntry: country.name`, `TextEntry: state.name`, `TextColumn: branches.name`, `TextColumn: creator.name`
- Actions discovered: `ViewAction`, `DeleteAction`, `CreateAction`, `EditAction`, `RestoreAction`, `DeleteBulkAction`, `ForceDeleteBulkAction`, `RestoreBulkAction`, `ForceDeleteAction`
- Action effects:
  - `ViewAction` - opens a read-only record view.
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
  - `CreateAction` - creates a model record through the resource form.
  - `EditAction` - updates the selected model record.
  - `RestoreAction` - restores a soft-deleted record.
  - `DeleteBulkAction` - inspect the configured callback and target records before changing it.
  - `ForceDeleteBulkAction` - inspect the configured callback and target records before changing it.
  - `RestoreBulkAction` - inspect the configured callback and target records before changing it.
  - `ForceDeleteAction` - permanently deletes a soft-deleted record.
- Supporting classes:
  - `src/Filament/Resources/CompanyResource/Pages/CreateCompany.php` - Creates a new model record through the resource form.
  - `src/Filament/Resources/CompanyResource/Pages/EditCompany.php` - Updates an existing model record and may expose delete/restore actions.
  - `src/Filament/Resources/CompanyResource/Pages/ListCompanies.php` - Lists records with filters, bulk actions, saved views, and navigation to CRUD pages.
  - `src/Filament/Resources/CompanyResource/Pages/ViewCompany.php` - Displays a read-only record/infolist and record actions.
  - `src/Filament/Resources/CompanyResource/RelationManagers/BranchesRelationManager.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Resources/CompanyResource/Schemas/CompanyForm.php`
  - `src/Filament/Resources/CompanyResource/Schemas/CompanyInfolist.php`
  - `src/Filament/Resources/CompanyResource/Tables/CompaniesTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `CountryResource`

- File: `src/Filament/Resources/CountryResource.php`
- Model: `Country::class`
- Form/table/infolist fields discovered: none in local class (possibly inherited)
- Actions discovered: none in local class (possibly inherited)

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `CurrencyResource`

- File: `src/Filament/Resources/CurrencyResource.php`
- Model: `Currency::class`
- Registered pages/routes:
  - `index` -> `ListCurrencies` at `/`
  - `create` -> `CreateCurrency` at `/create`
  - `view` -> `ViewCurrency` at `/{record}`
  - `edit` -> `EditCurrency` at `/{record}/edit`
- Form/table/infolist fields discovered: `TextInput: name`, `TextInput: symbol`, `TextInput: full_name`, `TextInput: iso_numeric`, `TextInput: decimal_places`, `TextInput: rounding`, `Toggle: active`, `Repeater: rates`, `DatePicker: name`, `TextInput: rate`, `TextInput: rate_temp`, `TextEntry: name`, `TextEntry: symbol`, `TextEntry: full_name`, `TextEntry: iso_numeric`, `TextEntry: decimal_places`, `TextEntry: rounding`, `IconEntry: active`, `TextEntry: rate`, `TextEntry: rate_temp`, `TextColumn: name`, `TextColumn: symbol`, `TextColumn: full_name`, `TextColumn: iso_numeric`, `TextColumn: decimal_places`, `TextColumn: rounding`, `ToggleColumn: active`, `TextColumn: created_at`, `TextColumn: updated_at`
- Actions discovered: `ViewAction`, `DeleteAction`, `CreateAction`, `EditAction`, `DeleteBulkAction`
- Action effects:
  - `ViewAction` - opens a read-only record view.
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
  - `CreateAction` - creates a model record through the resource form.
  - `EditAction` - updates the selected model record.
  - `DeleteBulkAction` - inspect the configured callback and target records before changing it.
- Supporting classes:
  - `src/Filament/Resources/CurrencyResource/Pages/CreateCurrency.php` - Creates a new model record through the resource form.
  - `src/Filament/Resources/CurrencyResource/Pages/EditCurrency.php` - Updates an existing model record and may expose delete/restore actions.
  - `src/Filament/Resources/CurrencyResource/Pages/ListCurrencies.php` - Lists records with filters, bulk actions, saved views, and navigation to CRUD pages.
  - `src/Filament/Resources/CurrencyResource/Pages/ViewCurrency.php` - Displays a read-only record/infolist and record actions.
  - `src/Filament/Resources/CurrencyResource/Schemas/CurrencyForm.php`
  - `src/Filament/Resources/CurrencyResource/Schemas/CurrencyInfolist.php`
  - `src/Filament/Resources/CurrencyResource/Tables/CurrenciesTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `SequenceResource`

- File: `src/Filament/Resources/SequenceResource.php`
- Model: `Sequence::class`
- Registered pages/routes:
  - `index` -> `ManageSequences` at `/`
- Form/table/infolist fields discovered: `TextInput: name`, `TextEntry: applies_to`, `TextInput: code`, `Select: company_id`, `TextInput: prefix`, `TextInput: suffix`, `TextInput: padding`, `TextInput: next_number`, `TextInput: step`, `Select: reset_frequency`, `TextColumn: name`, `TextColumn: code`, `TextColumn: scope`, `TextColumn: company.name`, `TextColumn: next_preview`, `TextColumn: next_number`, `TextColumn: reset_frequency`
- Actions discovered: `EditAction`, `DeleteAction`, `DeleteBulkAction`, `CreateAction`
- Action effects:
  - `EditAction` - updates the selected model record.
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
  - `DeleteBulkAction` - inspect the configured callback and target records before changing it.
  - `CreateAction` - creates a model record through the resource form.
- Supporting classes:
  - `src/Filament/Resources/SequenceResource/Pages/ManageSequences.php` - Hosts a combined record table; mutations exist only when its header/table actions register them.

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `StateResource`

- File: `src/Filament/Resources/StateResource.php`
- Model: `State::class`
- Form/table/infolist fields discovered: none in local class (possibly inherited)
- Actions discovered: none in local class (possibly inherited)

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `UOMCategoryResource`

- File: `src/Filament/Resources/UOMCategoryResource.php`
- Model: `UOMCategory::class`
- Registered pages/routes:
  - `index` -> `ListUOMCategories` at `/`
  - `create` -> `CreateUOMCategory` at `/create`
  - `view` -> `ViewUOMCategory` at `/{record}`
  - `edit` -> `EditUOMCategory` at `/{record}/edit`
- Form/table/infolist fields discovered: `TextInput: name`, `Repeater: uoms`, `Select: type`, `TextInput: ratio`, `TextInput: rounding`, `TextColumn: name`, `TextColumn: uoms.name`, `TextColumn: created_at`, `TextColumn: updated_at`
- Actions discovered: `ViewAction`, `DeleteAction`, `CreateAction`, `EditAction`, `DeleteBulkAction`
- Action effects:
  - `ViewAction` - opens a read-only record view.
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
  - `CreateAction` - creates a model record through the resource form.
  - `EditAction` - updates the selected model record.
  - `DeleteBulkAction` - inspect the configured callback and target records before changing it.
- Supporting classes:
  - `src/Filament/Resources/UOMCategoryResource/Pages/CreateUOMCategory.php` - Creates a new model record through the resource form.
  - `src/Filament/Resources/UOMCategoryResource/Pages/EditUOMCategory.php` - Updates an existing model record and may expose delete/restore actions.
  - `src/Filament/Resources/UOMCategoryResource/Pages/ListUOMCategories.php` - Lists records with filters, bulk actions, saved views, and navigation to CRUD pages.
  - `src/Filament/Resources/UOMCategoryResource/Pages/ViewUOMCategory.php` - Displays a read-only record/infolist and record actions.
  - `src/Filament/Resources/UOMCategoryResource/Schemas/UOMCategoryForm.php`
  - `src/Filament/Resources/UOMCategoryResource/Tables/UOMCategoriesTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

# Standalone/custom pages

- `src/Filament/Clusters/Settings/Pages/ManageBranding.php` - Persists application/plugin settings rather than a normal Eloquent resource. Actions: `Action: reset`.
- `src/Filament/Pages/Help.php` - Custom workflow page; inspect its actions and service calls before changing behavior.
- `src/Filament/Pages/Profile.php` - Custom workflow page; inspect its actions and service calls before changing behavior. Actions: `Action: updateProfile`, `Action: updatePassword`.
