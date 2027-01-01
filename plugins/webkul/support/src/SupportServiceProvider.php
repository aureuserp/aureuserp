<?php

namespace Webkul\Support;

use Filament\Navigation\NavigationItem;
use Filament\Panel;
use Filament\Support\Assets\Js;
use Filament\Support\Facades\FilamentAsset;
use Filament\Support\Facades\FilamentView;
use Filament\View\PanelsRenderHook;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;
use Livewire\Livewire;
use RuntimeException;
use Webkul\PluginManager\Package;
use Webkul\PluginManager\PackageServiceProvider;
use Webkul\Security\Livewire\AcceptInvitation;
use Webkul\Security\Models\Role;
use Webkul\Security\Policies\RolePolicy;
use Webkul\Support\Database\Dialects\DatabaseDialect;
use Webkul\Support\Database\Dialects\MySqlDialect;
use Webkul\Support\Database\Dialects\PostgresDialect;
use Webkul\Support\Http\Controllers\CompanyContextController;
use Webkul\Support\Livewire\QuickNavigation;
use Webkul\Support\Services\CompanyContext;
use Webkul\Support\Settings\CompanyAwareSettingsRepository;
use Webkul\Support\Support\VersionedCss;
use Webkul\Support\Traits\HasFilamentDefaults;
use Webkul\Support\Traits\HasPanelCustomization;
use Webkul\Support\Traits\HasRouterMacros;
use Webkul\Support\Traits\HasRtlSupport;

class SupportServiceProvider extends PackageServiceProvider
{
    use HasFilamentDefaults, HasPanelCustomization;
    use HasRouterMacros;
    use HasRtlSupport;

    public static string $name = 'support';

    public static string $viewNamespace = 'support';

    public function configureCustomPackage(Package $package): void
    {
        $package->name(static::$name)
            ->isCore()
            ->hasViews()
            ->hasTranslations()
            ->hasRoutes(['api', 'web'])
            ->hasMigrations([
                '2024_11_05_105102_create_plugins_table',
                '2024_11_05_105112_create_plugin_dependencies_table',
                '2024_12_06_061927_create_currencies_table',
                '2024_12_10_092651_create_countries_table',
                '2024_12_10_092657_create_states_table',
                '2024_12_10_092657_create_companies_table',
                '2024_12_10_100944_create_user_allowed_companies_table',
                '2024_12_10_101420_create_banks_table',
                '2024_12_12_114620_create_activity_plans_table',
                '2024_12_12_115256_create_activity_types_table',
                '2024_12_12_115728_create_activity_plan_templates_table',
                '2024_12_17_082318_create_activity_type_suggestions_table',
                '2025_01_03_061444_create_email_templates_table',
                '2025_01_03_061445_create_email_logs_table',
                '2025_01_03_105625_create_unit_of_measure_categories_table',
                '2025_01_03_105627_create_unit_of_measures_table',
                '2025_01_07_125015_add_partner_id_to_companies_table',
                '2025_01_09_111545_create_utm_mediums_table',
                '2025_01_09_114324_create_utm_sources_table',
                '2025_01_10_094256_create_utm_stages_table',
                '2025_01_10_094325_create_utm_campaigns_table',
                '2025_04_04_061507_add_address_columns_in_companies_table',
                '2025_04_04_062023_alter_companies_table',
                '2025_08_08_104317_alter_utm_stages_table',
                '2025_08_08_104814_alter_utm_campaigns_table',
                '2025_10_10_080114_create_currency_rates_table',
                '2025_11_14_102615_alter_currency_rates_table',
                '2026_03_18_000001_alter_unit_of_measures_factor_precision',
                '2026_04_02_000001_create_calendars_table',
                '2026_04_29_065935_add_resource_columns_in_calendar_leaves_table',
                '2026_05_01_065935_add_resource_columns_in_calendar_attendances_table',
                '2026_07_10_000000_fix_unit_of_measures_factor_precision',
                '2026_07_16_000001_create_quick_navigation_favorites_table',
                '2026_07_30_110000_null_company_on_utm_campaigns',
                '2026_08_03_120000_create_sequences_table',
                '2026_11_02_000001_alter_currencies_rounding_precision',
                '2026_11_06_100000_add_key_to_unit_of_measures_tables',
            ])
            ->runsMigrations()
            ->hasSettings([
                '2026_06_12_000001_create_brand_settings',
                '2026_12_08_000001_create_document_layout_settings',
            ])
            ->runsSettings()
            ->hasSeeder('Webkul\\Support\\Database\\Seeders\\DatabaseSeeder');
    }

    public function packageBooted(): void
    {
        Gate::before(function ($user, string $ability) {
            if ($ability !== 'bypass_company_scope') {
                return null;
            }

            if ($user && method_exists($user, 'hasRole') && $user->hasRole(array_filter([config('filament-shield.super_admin.name'), 'super_admin']))) {
                return true;
            }

            return null;
        });

        Livewire::component('accept-invitation', AcceptInvitation::class);

        Route::post('company-context/set', [CompanyContextController::class, 'set'])
            ->middleware(['web', 'auth'])
            ->name('company-context.set');

        FilamentView::registerRenderHook(
            PanelsRenderHook::GLOBAL_SEARCH_BEFORE,
            function (): string {
                if (filament()->getCurrentPanel()?->getId() !== 'admin') {
                    return '';
                }

                return view('support::company-switcher', [
                    'companies' => app(CompanyContext::class)->allowedCompanies(),
                    'active'    => app(CompanyContext::class)->activeIds(),
                ])->render();
            },
        );

        FilamentView::registerRenderHook(
            PanelsRenderHook::GLOBAL_SEARCH_END,
            function (): string {
                if (filament()->getCurrentPanel()?->getId() !== 'admin') {
                    return '';
                }

                return view('support::global-search')->render();
            },
        );

        FilamentView::registerRenderHook(
            PanelsRenderHook::PAGE_HEADER_WIDGETS_BEFORE,
            function (): string {
                $page = Livewire::current();

                if (! method_exists($page, 'getRecordNavigationTabs')) {
                    return '';
                }

                $navigationItems = collect($page->getRecordNavigationTabs())
                    ->filter(fn (NavigationItem $item): bool => $item->isVisible());

                if ($navigationItems->isEmpty()) {
                    return '';
                }

                return view('support::filament.pages.record-navigation', [
                    'navigationItems' => $navigationItems,
                ])->render();
            },
        );

        Livewire::component('quick-navigation', QuickNavigation::class);

        Gate::policy(Role::class, RolePolicy::class);

        $this->app['router']->get('cache/{filename}', [
            'uses' => 'Webkul\Support\Http\Controllers\ImageCacheController@getImage',
            'as'   => 'image_cache',
        ])->where(['filename' => '[ \w\\.\\/\\-\\@\(\)\=]+']);

        FilamentAsset::register([
            VersionedCss::make('support', __DIR__.'/../resources/dist/support.css'),
            Js::make('dashboard-charts', __DIR__.'/../resources/js/dashboard-charts.js'),
        ], 'support');

        $this->registerFilamentDefaults();

        $this->registerRtlSupport();
    }

    public function packageRegistered(): void
    {
        $this->app->scoped(SettingsRegistry::class);

        Package::onFlush(static fn () => CompanyAwareSettingsRepository::flushState());

        $this->app->singleton(DatabaseDialect::class, function () {
            $driver = DB::connection()->getDriverName();

            return match ($driver) {
                'pgsql'            => new PostgresDialect,
                'mysql', 'mariadb' => new MySqlDialect,
                default            => throw new RuntimeException(
                    "No DatabaseDialect implementation is registered for the [{$driver}] database driver. ".
                    'Supported drivers: mysql, mariadb, pgsql.'
                ),
            };
        });

        Panel::configureUsing(function (Panel $panel): void {
            $panel->plugin(SupportPlugin::make());
        });

        $this->registerPanelCustomization();

        $this->app->scoped(CompanyContext::class);

        $this->registerLanguageSwitch();

        $this->registerHooks();

        $this->registerRouterMacros();
    }
}
