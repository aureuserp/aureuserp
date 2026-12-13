# website code map

> Generated from the current repository by `aureuserp-plugin-builder/scripts/refresh_plugin_maps.php`. Regenerate after structural changes; add business invariants to `SKILL.md`, not here.

## Package wiring

- Root: `plugins/webkul/website`
- Namespace mappings: `Webkul\Website\ => src/`, `Webkul\Website\Database\Factories\ => database/factories/`, `Webkul\Website\Database\Seeders\ => database/seeders/`
- Laravel providers: `Webkul\Website\WebsiteServiceProvider`
- Declared plugin dependencies: none
- Route files: none

## Persistence

### Tables created

- `website_pages`

### Existing tables altered

- `partners_partners`
- `website_pages`

### Models

- `src/Models/Page.php`
- `src/Models/Partner.php`

### Model relationship methods

- `Page::creator() -> BelongsTo`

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

- `src/Http/Resources/V1/PageResource.php`

### Policies

- `src/Policies/PagePolicy.php`
- `src/Policies/PartnerPolicy.php`

## Filament surface

- `src/Filament/Admin/Actions/Portal/ChangePortalPasswordAction.php`
- `src/Filament/Admin/Actions/Portal/GrantPortalAccessAction.php`
- `src/Filament/Admin/Actions/Portal/PortalAccessActionGroup.php`
- `src/Filament/Admin/Actions/Portal/RevokePortalAccessAction.php`
- `src/Filament/Admin/Actions/Portal/SendPortalPasswordResetAction.php`
- `src/Filament/Admin/Clusters/Configurations.php`
- `src/Filament/Admin/Clusters/PluginSettings.php`
- `src/Filament/Admin/Clusters/Settings/Pages/ManageContacts.php`
- `src/Filament/Admin/Pages/Settings/ManageContacts.php`
- `src/Filament/Admin/Pages/WebsiteDashboard.php`
- `src/Filament/Admin/Resources/PageResource.php`
- `src/Filament/Admin/Resources/PageResource/Pages/CreatePage.php`
- `src/Filament/Admin/Resources/PageResource/Pages/EditPage.php`
- `src/Filament/Admin/Resources/PageResource/Pages/ListPages.php`
- `src/Filament/Admin/Resources/PageResource/Pages/ViewPage.php`
- `src/Filament/Admin/Resources/PageResource/Schemas/PageForm.php`
- `src/Filament/Admin/Resources/PageResource/Schemas/PageInfolist.php`
- `src/Filament/Admin/Resources/PageResource/Tables/PagesTable.php`
- `src/Filament/Admin/Resources/PartnerResource.php`
- `src/Filament/Admin/Resources/PartnerResource/Pages/CreatePartner.php`
- `src/Filament/Admin/Resources/PartnerResource/Pages/EditPartner.php`
- `src/Filament/Admin/Resources/PartnerResource/Pages/ListPartners.php`
- `src/Filament/Admin/Resources/PartnerResource/Pages/ManageAddresses.php`
- `src/Filament/Admin/Resources/PartnerResource/Pages/ManageContacts.php`
- `src/Filament/Admin/Resources/PartnerResource/Pages/ViewPartner.php`
- `src/Filament/Admin/Widgets/BlogAuthorsChart.php`
- `src/Filament/Admin/Widgets/BlogChart.php`
- `src/Filament/Admin/Widgets/BlogStatusPieChart.php`
- `src/Filament/Admin/Widgets/CategoriesPieChart.php`
- `src/Filament/Admin/Widgets/RecentBlogsTable.php`
- `src/Filament/Admin/Widgets/StatsOverview.php`
- `src/Filament/Admin/Widgets/TopCategoriesTable.php`
- `src/Filament/Customer/Auth/Login.php`
- `src/Filament/Customer/Auth/PasswordReset/RequestPasswordReset.php`
- `src/Filament/Customer/Auth/PasswordReset/ResetPassword.php`
- `src/Filament/Customer/Auth/Register.php`
- `src/Filament/Customer/Clusters/Account.php`
- `src/Filament/Customer/Pages/Homepage.php`
- `src/Filament/Customer/Resources/PageResource.php`
- `src/Filament/Customer/Resources/PageResource/Pages/ViewPage.php`

## Cross-plugin namespaces imported

- `Blog`
- `Field`
- `Partner`
- `PluginManager`
- `Security`
- `Support`
- `TableViews`

## Existing tests

- None found
