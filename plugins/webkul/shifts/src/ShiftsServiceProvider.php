<?php

declare(strict_types=1);

namespace Webkul\Shifts;

use Filament\Panel;
use Webkul\PluginManager\Console\Commands\InstallCommand;
use Webkul\PluginManager\Package;
use Webkul\PluginManager\PackageServiceProvider;

class ShiftsServiceProvider extends PackageServiceProvider
{
    public static string $name = 'shifts';

    public function configureCustomPackage(Package $package): void
    {
        $package->name(static::$name)
            ->hasTranslations()
            ->hasMigrations([
                '2026_09_25_100000_create_shifts_vaults_table',
                '2026_09_25_100001_create_shifts_table',
                '2026_09_25_100002_create_shift_reconciliations_table',
                '2026_09_25_100003_create_cash_movements_table',
            ])
            ->runsMigrations()
            ->hasInstallCommand(function (InstallCommand $command): void {
                $command->installDependencies()->runsMigrations();
            })
            ->icon('shifts');
    }

    public function packageRegistered(): void
    {
        Panel::configureUsing(function (Panel $panel): void {
            $panel->plugin(ShiftsPlugin::make());
        });
    }

    public function packageBooted(): void
    {
        $this->loadRoutesFrom(__DIR__.'/../routes/api.php');
    }
}
