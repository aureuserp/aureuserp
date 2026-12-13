# support code map

> Generated from the current repository by `aureuserp-plugin-builder/scripts/refresh_plugin_maps.php`. Regenerate after structural changes; add business invariants to `SKILL.md`, not here.

## Package wiring

- Root: `plugins/webkul/support`
- Namespace mappings: `Webkul\Support\ => src/`, `Webkul\Support\Database\Factories\ => database/factories/`, `Webkul\Support\Database\Seeders\ => database/seeders/`
- Laravel providers: `Webkul\Support\SupportServiceProvider`
- Declared plugin dependencies: none
- Route files: `routes/api.php`, `routes/web.php`

## Persistence

### Tables created

- `activity_plan_templates`
- `activity_plans`
- `activity_type_suggestions`
- `activity_types`
- `banks`
- `calendar_attendances`
- `calendar_leaves`
- `calendars`
- `companies`
- `countries`
- `currencies`
- `currency_rates`
- `email_logs`
- `plugin_dependencies`
- `quick_navigation_favorites`
- `sequences`
- `states`
- `unit_of_measure_categories`
- `unit_of_measures`
- `user_allowed_companies`
- `utm_campaigns`
- `utm_mediums`
- `utm_sources`
- `utm_stages`

### Existing tables altered

- `activity_type_suggestions`
- `calendar_attendances`
- `calendar_leaves`
- `companies`
- `countries`
- `states`
- `unit_of_measures`
- `utm_campaigns`
- `utm_stages`

### Models

- `src/Models/ActivityPlan.php`
- `src/Models/ActivityPlanTemplate.php`
- `src/Models/ActivityType.php`
- `src/Models/ActivityTypeSuggestion.php`
- `src/Models/Bank.php`
- `src/Models/Calendar.php`
- `src/Models/CalendarAttendance.php`
- `src/Models/CalendarLeave.php`
- `src/Models/Company.php`
- `src/Models/Concerns/HasContributedAttributes.php`
- `src/Models/Country.php`
- `src/Models/Currency.php`
- `src/Models/CurrencyRate.php`
- `src/Models/EmailLog.php`
- `src/Models/EmailTemplate.php`
- `src/Models/QuickNavigationFavorite.php`
- `src/Models/Scopes/AllowedCompanyScope.php`
- `src/Models/Scopes/CompaniesScope.php`
- `src/Models/Scopes/CompanyScope.php`
- `src/Models/Sequence.php`
- `src/Models/State.php`
- `src/Models/UOM.php`
- `src/Models/UOMCategory.php`
- `src/Models/UTMMedium.php`
- `src/Models/UTMSource.php`
- `src/Models/UtmCampaign.php`
- `src/Models/UtmStage.php`

### Model relationship methods

- `ActivityPlan::activityPlanTemplates() -> HasMany`
- `ActivityPlan::activityTypes() -> HasMany`
- `ActivityPlan::company() -> BelongsTo`
- `ActivityPlan::creator() -> BelongsTo`
- `ActivityPlanTemplate::activityPlan() -> BelongsTo`
- `ActivityPlanTemplate::activityType() -> BelongsTo`
- `ActivityPlanTemplate::assignedUser() -> BelongsTo`
- `ActivityPlanTemplate::creator() -> BelongsTo`
- `ActivityPlanTemplate::responsible() -> BelongsTo`
- `ActivityType::activityPlan() -> BelongsTo`
- `ActivityType::activityTypes() -> HasMany`
- `ActivityType::creator() -> BelongsTo`
- `ActivityType::defaultUser() -> BelongsTo`
- `ActivityType::suggestedActivityTypes() -> BelongsTo`
- `ActivityType::triggeredNextType() -> BelongsTo`
- `Bank::country() -> BelongsTo`
- `Bank::creator() -> BelongsTo`
- `Bank::state() -> BelongsTo`
- `Calendar::creator() -> BelongsTo`
- `CalendarAttendance::creator() -> BelongsTo`
- `CalendarAttendance::resource() -> MorphTo`
- `CalendarLeave::creator() -> BelongsTo`
- `CalendarLeave::resource() -> MorphTo`
- `Company::branches() -> HasMany`
- `Company::country() -> BelongsTo`
- `Company::creator() -> BelongsTo`
- `Company::currency() -> BelongsTo`
- `Company::parent() -> BelongsTo`
- `Company::state() -> BelongsTo`
- `Country::currency() -> BelongsTo`
- `Country::states() -> HasMany`
- `Currency::companies() -> HasMany`
- `Currency::rates() -> HasMany`
- `CurrencyRate::company() -> BelongsTo`
- `CurrencyRate::creator() -> BelongsTo`
- `QuickNavigationFavorite::user() -> BelongsTo`
- `Sequence::company() -> BelongsTo`
- `Sequence::scope() -> MorphTo`
- `State::country() -> BelongsTo`
- `UOM::category() -> BelongsTo`
- `UOM::creator() -> BelongsTo`
- `UOMCategory::creator() -> BelongsTo`
- `UOMCategory::uoms() -> HasMany`
- `UTMMedium::creator() -> BelongsTo`
- `UTMSource::creator() -> BelongsTo`
- `UtmCampaign::creator() -> BelongsTo`
- `UtmStage::creator() -> BelongsTo`

## Application entry points

### Actions

- None found

### Services

- `src/Services/CompanyContext.php`
- `src/Services/EmailService.php`
- `src/Services/EmailTemplateService.php`
- `src/Services/ImageService.php`
- `src/Services/QuickNavigationFavorites.php`
- `src/Services/QuickNavigationRecents.php`
- `src/Services/QuickNavigator.php`
- `src/Services/SchemaRegistry.php`
- `src/Services/SequenceService.php`

### Enums

- `src/Enums/ActivityChainingType.php`
- `src/Enums/ActivityDecorationType.php`
- `src/Enums/ActivityDelayFrom.php`
- `src/Enums/ActivityDelayInterval.php`
- `src/Enums/ActivityDelayUnit.php`
- `src/Enums/ActivityResponsibleType.php`
- `src/Enums/ActivityTypeAction.php`
- `src/Enums/CalendarDisplayType.php`
- `src/Enums/CompanyStatus.php`
- `src/Enums/DayOfWeek.php`
- `src/Enums/DayPeriod.php`
- `src/Enums/NavigationGroup.php`
- `src/Enums/SequenceResetFrequency.php`
- `src/Enums/UOMType.php`
- `src/Enums/Week.php`
- `src/Enums/WeekType.php`

### Jobs

- None found

### Events and listeners

- None found

### Controllers

- `src/Http/Controllers/API/V1/BankController.php`
- `src/Http/Controllers/API/V1/Controller.php`
- `src/Http/Controllers/API/V1/CountryController.php`
- `src/Http/Controllers/API/V1/CurrencyController.php`
- `src/Http/Controllers/API/V1/CurrencyRateController.php`
- `src/Http/Controllers/API/V1/StateController.php`
- `src/Http/Controllers/API/V1/UOMCategoryController.php`
- `src/Http/Controllers/API/V1/UOMController.php`
- `src/Http/Controllers/CompanyContextController.php`
- `src/Http/Controllers/ImageCacheController.php`
- `src/Http/Controllers/ImageController.php`

### Form requests

- `src/Http/Requests/BankRequest.php`
- `src/Http/Requests/CountryRequest.php`
- `src/Http/Requests/CurrencyRateRequest.php`
- `src/Http/Requests/CurrencyRequest.php`
- `src/Http/Requests/StateRequest.php`
- `src/Http/Requests/UOMCategoryRequest.php`
- `src/Http/Requests/UOMRequest.php`

### API resources

- `src/Http/Resources/V1/ActivityPlanResource.php`
- `src/Http/Resources/V1/ActivityPlanTemplateResource.php`
- `src/Http/Resources/V1/ActivityTypeResource.php`
- `src/Http/Resources/V1/ActivityTypeSuggestionResource.php`
- `src/Http/Resources/V1/BankResource.php`
- `src/Http/Resources/V1/CalendarAttendanceResource.php`
- `src/Http/Resources/V1/CalendarResource.php`
- `src/Http/Resources/V1/CompanyResource.php`
- `src/Http/Resources/V1/CountryResource.php`
- `src/Http/Resources/V1/CurrencyRateResource.php`
- `src/Http/Resources/V1/CurrencyResource.php`
- `src/Http/Resources/V1/EmailLogResource.php`
- `src/Http/Resources/V1/EmailTemplateResource.php`
- `src/Http/Resources/V1/StateResource.php`
- `src/Http/Resources/V1/UOMCategoryResource.php`
- `src/Http/Resources/V1/UOMResource.php`
- `src/Http/Resources/V1/UTMMediumResource.php`
- `src/Http/Resources/V1/UTMSourceResource.php`
- `src/Http/Resources/V1/UtmCampaignResource.php`
- `src/Http/Resources/V1/UtmStageResource.php`

### Policies

- `src/Policies/ActivityPlanPolicy.php`
- `src/Policies/ActivityTypePolicy.php`
- `src/Policies/BankPolicy.php`
- `src/Policies/CalendarPolicy.php`
- `src/Policies/CompanyPolicy.php`
- `src/Policies/CountryPolicy.php`
- `src/Policies/CurrencyPolicy.php`
- `src/Policies/StatePolicy.php`
- `src/Policies/UOMCategoryPolicy.php`
- `src/Policies/UOMPolicy.php`

## Filament surface

- `src/Filament/Clusters/Settings.php`
- `src/Filament/Clusters/Settings/Pages/ManageBranding.php`
- `src/Filament/Concerns/CanBeHidden.php`
- `src/Filament/Concerns/CanBeSummarized.php`
- `src/Filament/Concerns/HandlesCrossCompanyException.php`
- `src/Filament/Concerns/HasRepeatableEntryColumnManager.php`
- `src/Filament/Concerns/HasRepeaterColumnManager.php`
- `src/Filament/Concerns/HasTranslationFallback.php`
- `src/Filament/Concerns/TranslatableCreateRecord.php`
- `src/Filament/Concerns/TranslatableEditRecord.php`
- `src/Filament/Concerns/TranslatableListRecords.php`
- `src/Filament/Concerns/TranslatableManageRecords.php`
- `src/Filament/Concerns/TranslatableViewRecord.php`
- `src/Filament/Contributions/AbstractSchemaRegistry.php`
- `src/Filament/Contributions/SchemaRegistry.php`
- `src/Filament/Forms/Components/DashboardDateRange.php`
- `src/Filament/Forms/Components/Repeater.php`
- `src/Filament/Forms/Components/Repeater/TableColumn.php`
- `src/Filament/Infolists/Components/RepeatableEntry.php`
- `src/Filament/Infolists/Components/Repeater/TableColumn.php`
- `src/Filament/Pages/Help.php`
- `src/Filament/Pages/Profile.php`
- `src/Filament/Resources/ActivityTypeResource.php`
- `src/Filament/Resources/ActivityTypeResource/Pages/CreateActivityType.php`
- `src/Filament/Resources/ActivityTypeResource/Pages/EditActivityType.php`
- `src/Filament/Resources/ActivityTypeResource/Pages/ListActivityTypes.php`
- `src/Filament/Resources/ActivityTypeResource/Pages/ViewActivityType.php`
- `src/Filament/Resources/ActivityTypeResource/Schemas/ActivityTypeForm.php`
- `src/Filament/Resources/ActivityTypeResource/Schemas/ActivityTypeInfolist.php`
- `src/Filament/Resources/ActivityTypeResource/Tables/ActivityTypesTable.php`
- `src/Filament/Resources/BankResource.php`
- `src/Filament/Resources/BankResource/Pages/ManageBanks.php`
- `src/Filament/Resources/BankResource/Schemas/BankForm.php`
- `src/Filament/Resources/BankResource/Tables/BanksTable.php`
- `src/Filament/Resources/CalendarResource.php`
- `src/Filament/Resources/CalendarResource/Pages/CreateCalendar.php`
- `src/Filament/Resources/CalendarResource/Pages/EditCalendar.php`
- `src/Filament/Resources/CalendarResource/Pages/ListCalendars.php`
- `src/Filament/Resources/CalendarResource/Pages/ViewCalendar.php`
- `src/Filament/Resources/CalendarResource/RelationManagers/CalendarAttendance.php`
- `src/Filament/Resources/CalendarResource/Schemas/CalendarForm.php`
- `src/Filament/Resources/CalendarResource/Schemas/CalendarInfolist.php`
- `src/Filament/Resources/CalendarResource/Tables/CalendarsTable.php`
- `src/Filament/Resources/CompanyResource.php`
- `src/Filament/Resources/CompanyResource/Pages/CreateCompany.php`
- `src/Filament/Resources/CompanyResource/Pages/EditCompany.php`
- `src/Filament/Resources/CompanyResource/Pages/ListCompanies.php`
- `src/Filament/Resources/CompanyResource/Pages/ViewCompany.php`
- `src/Filament/Resources/CompanyResource/RelationManagers/BranchesRelationManager.php`
- `src/Filament/Resources/CompanyResource/Schemas/CompanyForm.php`
- `src/Filament/Resources/CompanyResource/Schemas/CompanyInfolist.php`
- `src/Filament/Resources/CompanyResource/Tables/CompaniesTable.php`
- `src/Filament/Resources/CountryResource.php`
- `src/Filament/Resources/CurrencyResource.php`
- `src/Filament/Resources/CurrencyResource/Pages/CreateCurrency.php`
- `src/Filament/Resources/CurrencyResource/Pages/EditCurrency.php`
- `src/Filament/Resources/CurrencyResource/Pages/ListCurrencies.php`
- `src/Filament/Resources/CurrencyResource/Pages/ViewCurrency.php`
- `src/Filament/Resources/CurrencyResource/Schemas/CurrencyForm.php`
- `src/Filament/Resources/CurrencyResource/Schemas/CurrencyInfolist.php`
- `src/Filament/Resources/CurrencyResource/Tables/CurrenciesTable.php`
- `src/Filament/Resources/SequenceResource.php`
- `src/Filament/Resources/SequenceResource/Pages/ManageSequences.php`
- `src/Filament/Resources/StateResource.php`
- `src/Filament/Resources/UOMCategoryResource.php`
- `src/Filament/Resources/UOMCategoryResource/Pages/CreateUOMCategory.php`
- `src/Filament/Resources/UOMCategoryResource/Pages/EditUOMCategory.php`
- `src/Filament/Resources/UOMCategoryResource/Pages/ListUOMCategories.php`
- `src/Filament/Resources/UOMCategoryResource/Pages/ViewUOMCategory.php`
- `src/Filament/Resources/UOMCategoryResource/Schemas/UOMCategoryForm.php`
- `src/Filament/Resources/UOMCategoryResource/Tables/UOMCategoriesTable.php`
- `src/Filament/Summarizers/Average.php`
- `src/Filament/Summarizers/Count.php`
- `src/Filament/Summarizers/Range.php`
- `src/Filament/Summarizers/Sum.php`
- `src/Filament/Summarizers/Summarizer.php`
- `src/Filament/Tables/Columns/ProgressBarEntry.php`
- `src/Filament/Tables/Infolists/ProgressBarEntry.php`
- `src/Filament/TranslatableContentDriver.php`
- `src/Filament/Widgets/RecordNavigationTabs.php`

## Cross-plugin namespaces imported

- `Chatter`
- `Field`
- `Partner`
- `PluginManager`
- `Security`

## Existing tests

- `tests/Feature/API/V1/BankTest.php`
- `tests/Feature/API/V1/CountryTest.php`
- `tests/Feature/API/V1/CurrencyRateTest.php`
- `tests/Feature/API/V1/CurrencyTest.php`
- `tests/Feature/API/V1/StateTest.php`
- `tests/Feature/API/V1/UOMCategoryTest.php`
- `tests/Feature/API/V1/UOMTest.php`
- `tests/Feature/Filament/ResourceGlobalSearchSmokeTest.php`
- `tests/Feature/Locale/ProfileLanguageUpdateTest.php`
- `tests/Feature/Locale/SetLocaleMiddlewareTest.php`
- `tests/Feature/Workflows/CompanyIsolationTest.php`
- `tests/Feature/Workflows/CompanyScopingInvariantsTest.php`
- `tests/Feature/Workflows/DefaultCurrencyResolutionTest.php`
- `tests/Helpers/CompanyHelper.php`
- `tests/Helpers/CompanyScopeHelper.php`
- `tests/Helpers/FilamentHelper.php`
- `tests/Helpers/SecurityHelper.php`
- `tests/Helpers/TestBootstrapHelper.php`
