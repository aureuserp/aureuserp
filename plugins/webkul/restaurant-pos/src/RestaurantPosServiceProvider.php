<?php

namespace Webkul\RestaurantPos;

use Filament\Panel;
use Illuminate\Support\Facades\Gate;
use Webkul\PluginManager\Console\Commands\InstallCommand;
use Webkul\PluginManager\Package;
use Webkul\PluginManager\PackageServiceProvider;
use Webkul\RestaurantPos\Models\Menu;
use Webkul\RestaurantPos\Models\ModifierGroup;
use Webkul\RestaurantPos\Models\RestaurantInventoryWaste;
use Webkul\RestaurantPos\Models\RestaurantRecipe;
use Webkul\RestaurantPos\Models\ScheduledOrder;
use Webkul\RestaurantPos\Models\Terminal;
use Webkul\RestaurantPos\Policies\MenuPolicy;
use Webkul\RestaurantPos\Policies\ModifierGroupPolicy;
use Webkul\RestaurantPos\Policies\RestaurantInventoryWastePolicy;
use Webkul\RestaurantPos\Policies\RestaurantRecipePolicy;
use Webkul\RestaurantPos\Policies\ScheduledOrderPolicy;
use Webkul\RestaurantPos\Policies\TerminalPolicy;

class RestaurantPosServiceProvider extends PackageServiceProvider
{
    public static string $name = 'restaurant-pos';

    public function configureCustomPackage(Package $package): void
    {
        $package->name(static::$name)
            ->hasTranslations()
            ->hasMigrations([
                '2026_09_23_100000_create_restaurant_pos_profiles_table',
                '2026_09_23_100001_create_restaurant_pos_catalog_publications_table',
                '2026_09_23_100002_create_restaurant_pos_menus_table',
                '2026_09_23_100003_create_restaurant_pos_modifier_groups_table',
                '2026_09_23_100004_create_restaurant_pos_menu_pricing_and_combos_tables',
                '2026_09_25_110000_create_restaurant_pos_order_types_table',
                '2026_09_25_110001_create_restaurant_pos_order_type_assignments_table',
                '2026_09_25_120000_create_restaurant_pos_recipes_tables',
                '2026_10_20_000000_create_restaurant_pos_terminals_table',
                '2026_11_02_000000_create_restaurant_pos_scheduled_orders_tables',
                '2026_11_02_000001_create_whatsapp_evolution_tables',
                '2026_11_02_181043_create_restaurant_pos_order_tracking_tables',
            ])
            ->runsMigrations()
            ->hasDependencies(['products', 'sales', 'payments', 'inventories'])
            ->hasInstallCommand(function (InstallCommand $command): void {
                $command->installDependencies()->runsMigrations();
            })
            ->icon('restaurant-pos');
    }

    public function packageRegistered(): void
    {
        Panel::configureUsing(function (Panel $panel): void {
            $panel->plugin(RestaurantPosPlugin::make());
        });
    }

    public function packageBooted(): void
    {
        Gate::policy(Menu::class, MenuPolicy::class);
        Gate::policy(ModifierGroup::class, ModifierGroupPolicy::class);
        Gate::policy(RestaurantRecipe::class, RestaurantRecipePolicy::class);
        Gate::policy(RestaurantInventoryWaste::class, RestaurantInventoryWastePolicy::class);
        Gate::policy(Terminal::class, TerminalPolicy::class);
        Gate::policy(ScheduledOrder::class, ScheduledOrderPolicy::class);
        $this->loadRoutesFrom(__DIR__.'/../routes/api.php');
    }
}
