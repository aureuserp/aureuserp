# website Filament resources and pages

> Generated from the current Filament PHP classes. Field/action lists show the editable and visible surface; inspect callbacks, policies, and services for conditional effects.

## `PageResource`

- File: `src/Filament/Admin/Resources/PageResource.php`
- Model: `PageModel::class`
- Registered pages/routes:
  - `index` -> `ListPages` at `/`
  - `create` -> `CreatePage` at `/create`
  - `view` -> `ViewPage` at `/{record}`
  - `edit` -> `EditPage` at `/{record}/edit`
- Form/table/infolist fields discovered: `TextInput: title`, `TextInput: slug`, `RichEditor: content`, `FileUpload: hero_image`, `FileUpload: story_image`, `TextInput: settings.primary_cta_label`, `TextInput: settings.primary_cta_url`, `TextInput: settings.reservation_label`, `TextInput: settings.reservation_url`, `TextInput: settings.story_title`, `TextInput: settings.reservation_title`, `Textarea: settings.reservation_description`, `TextInput: settings.opening_hours`, `Repeater: settings.testimonials`, `TextInput: name`, `Textarea: quote`, `TextInput: meta_title`, `TextInput: meta_keywords`, `Textarea: meta_description`, `Toggle: is_header_visible`, `Toggle: is_footer_visible`, `TextEntry: title`, `TextEntry: content`, `TextEntry: meta_title`, `TextEntry: meta_keywords`, `TextEntry: meta_description`, `TextEntry: creator.name`, `TextEntry: published_at`, `TextEntry: created_at`, `TextEntry: updated_at`, `IconEntry: is_published`, `IconEntry: is_header_visible`, `IconEntry: is_footer_visible`, `TextColumn: title`, `TextColumn: slug`, `TextColumn: creator.name`, `IconColumn: is_published`, `IconColumn: is_header_visible`, `IconColumn: is_footer_visible`, `TextColumn: updated_at`, `TextColumn: created_at`
- Actions discovered: `Action: publish`, `Action: draft`, `DeleteAction`, `CreateAction`, `ViewAction`, `EditAction`, `RestoreAction`, `ForceDeleteAction`, `RestoreBulkAction`, `DeleteBulkAction`, `ForceDeleteBulkAction`
- Action effects:
  - `Action: publish` - runs a custom callback/service; inspect authorization, transaction boundaries, and downstream effects.
  - `Action: draft` - runs a custom callback/service; inspect authorization, transaction boundaries, and downstream effects.
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
  - `CreateAction` - creates a model record through the resource form.
  - `ViewAction` - opens a read-only record view.
  - `EditAction` - updates the selected model record.
  - `RestoreAction` - restores a soft-deleted record.
  - `ForceDeleteAction` - permanently deletes a soft-deleted record.
  - `RestoreBulkAction` - inspect the configured callback and target records before changing it.
  - `DeleteBulkAction` - inspect the configured callback and target records before changing it.
  - `ForceDeleteBulkAction` - inspect the configured callback and target records before changing it.
- Supporting classes:
  - `src/Filament/Admin/Resources/PageResource/Pages/CreatePage.php` - Creates a new model record through the resource form.
  - `src/Filament/Admin/Resources/PageResource/Pages/EditPage.php` - Updates an existing model record and may expose delete/restore actions.
  - `src/Filament/Admin/Resources/PageResource/Pages/ListPages.php` - Lists records with filters, bulk actions, saved views, and navigation to CRUD pages.
  - `src/Filament/Admin/Resources/PageResource/Pages/ViewPage.php` - Displays a read-only record/infolist and record actions.
  - `src/Filament/Admin/Resources/PageResource/Schemas/PageForm.php`
  - `src/Filament/Admin/Resources/PageResource/Schemas/PageInfolist.php`
  - `src/Filament/Admin/Resources/PageResource/Tables/PagesTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `PartnerResource`

- File: `src/Filament/Admin/Resources/PartnerResource.php`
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
  - `src/Filament/Admin/Resources/PartnerResource/Pages/CreatePartner.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Admin/Resources/PartnerResource/Pages/EditPartner.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Admin/Resources/PartnerResource/Pages/ListPartners.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Admin/Resources/PartnerResource/Pages/ManageAddresses.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Admin/Resources/PartnerResource/Pages/ManageContacts.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Admin/Resources/PartnerResource/Pages/ViewPartner.php` - Inspect the parent class and actions to determine mutation and navigation effects.

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `PageResource`

- File: `src/Filament/Customer/Resources/PageResource.php`
- Model: `Page::class`
- Registered pages/routes:
  - `view` -> `ViewPage` at `/{record}`
- Form/table/infolist fields discovered: none in local class (possibly inherited)
- Actions discovered: none in local class (possibly inherited)
- Supporting classes:
  - `src/Filament/Customer/Resources/PageResource/Pages/ViewPage.php` - Displays a read-only record/infolist and record actions.

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

# Standalone/custom pages

- `src/Filament/Admin/Clusters/Settings/Pages/ManageContacts.php` - Persists application/plugin settings rather than a normal Eloquent resource.
- `src/Filament/Admin/Pages/Settings/ManageContacts.php` - Inspect the parent class and actions to determine mutation and navigation effects.
- `src/Filament/Admin/Pages/WebsiteDashboard.php` - Aggregates operational data into widgets; it should not become a second source of truth.
- `src/Filament/Customer/Pages/Homepage.php` - Custom workflow page; inspect its actions and service calls before changing behavior.
