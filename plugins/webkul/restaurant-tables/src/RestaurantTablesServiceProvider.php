<?php

namespace Webkul\RestaurantTables;

use Filament\Panel;
use Illuminate\Support\Facades\Gate;
use Webkul\PluginManager\Console\Commands\InstallCommand;
use Webkul\PluginManager\Package;
use Webkul\PluginManager\PackageServiceProvider;
use Webkul\RestaurantTables\Models\Floor;
use Webkul\RestaurantTables\Models\Reservation;
use Webkul\RestaurantTables\Models\RestaurantTable;
use Webkul\RestaurantTables\Models\TableSessionProjection;
use Webkul\RestaurantTables\Models\WaitlistEntry;
use Webkul\RestaurantTables\Policies\FloorPolicy;
use Webkul\RestaurantTables\Policies\ReservationPolicy;
use Webkul\RestaurantTables\Policies\RestaurantTablePolicy;
use Webkul\RestaurantTables\Policies\TableSessionProjectionPolicy;
use Webkul\RestaurantTables\Policies\WaitlistEntryPolicy;

class RestaurantTablesServiceProvider extends PackageServiceProvider
{
    public static string $name = 'restaurant-tables';

    public function configureCustomPackage(Package $package): void
    {
        $package->name(static::$name)->hasTranslations()->hasMigrations([
            '2026_09_23_110000_create_restaurant_floors_table',
            '2026_09_23_110001_create_restaurant_tables_table',
            '2026_09_23_110002_create_restaurant_reservations_table',
            '2026_09_23_110003_create_restaurant_table_session_projections_table',
            '2026_10_30_081121_add_operational_indexes_to_restaurant_table_session_projections',
            '2026_10_30_101939_create_restaurant_waitlist_entries_table',
        ])->runsMigrations()->hasDependencies(['restaurant-pos'])
            ->hasInstallCommand(fn (InstallCommand $command) => $command->installDependencies()->runsMigrations())
            ->icon('restaurant-tables');
    }

    public function packageRegistered(): void
    {
        Panel::configureUsing(fn (Panel $panel) => $panel->plugin(RestaurantTablesPlugin::make()));
    }

    public function packageBooted(): void
    {
        Gate::policy(Floor::class, FloorPolicy::class);
        Gate::policy(RestaurantTable::class, RestaurantTablePolicy::class);
        Gate::policy(Reservation::class, ReservationPolicy::class);
        Gate::policy(TableSessionProjection::class, TableSessionProjectionPolicy::class);
        Gate::policy(WaitlistEntry::class, WaitlistEntryPolicy::class);
        $this->loadRoutesFrom(__DIR__.'/../routes/api.php');
    }
}
