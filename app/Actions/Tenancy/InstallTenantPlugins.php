<?php

namespace App\Actions\Tenancy;

use Illuminate\Support\Facades\Artisan;
use RuntimeException;
use Webkul\PluginManager\Models\Plugin;
use Webkul\PluginManager\Package;

class InstallTenantPlugins
{
    /** @param array<int, string> $pluginNames */
    public function execute(array $pluginNames): void
    {
        Package::$plugins = [];

        try {
            $packages = Plugin::getAllPluginPackages();
            $installed = [];
            $installing = [];

            foreach (array_values(array_unique($pluginNames)) as $pluginName) {
                $this->install($pluginName, $packages, $installed, $installing);
            }

            Package::syncPostgresSequences();
        } finally {
            Package::$plugins = [];
        }
    }

    /**
     * @param  array<string, Package>  $packages
     * @param  array<string, true>  $installed
     * @param  array<string, true>  $installing
     */
    private function install(string $pluginName, array $packages, array &$installed, array &$installing): void
    {
        if (isset($installed[$pluginName])) {
            return;
        }

        $package = $packages[$pluginName] ?? null;

        if (! $package) {
            throw new RuntimeException("Tenant plugin [{$pluginName}] is not registered in the application.");
        }

        if (isset($installing[$pluginName])) {
            throw new RuntimeException("Circular tenant plugin dependency detected at [{$pluginName}].");
        }

        $installing[$pluginName] = true;

        foreach ($package->dependencies as $dependency) {
            $this->install($dependency, $packages, $installed, $installing);
        }

        $wasInstalled = Plugin::query()
            ->where('name', $pluginName)
            ->where('is_installed', true)
            ->exists();

        $this->runMigrations($package);

        if (! $wasInstalled) {
            foreach ($package->seederClasses as $seeder) {
                $this->runArtisanCommand('db:seed', [
                    '--class' => $seeder,
                    '--force' => true,
                ], "Seeder [{$seeder}] failed");
            }
        }

        $plugin = Plugin::query()->where('name', $pluginName)->firstOrFail();
        $plugin->update([
            'is_active'    => true,
            'is_installed' => true,
        ]);
        $dependencyIds = Plugin::query()
            ->whereIn('name', $package->dependencies)
            ->pluck('id')
            ->all();

        $plugin->dependencies()->syncWithoutDetaching($dependencyIds);

        unset($installing[$pluginName]);
        $installed[$pluginName] = true;
    }

    private function runMigrations(Package $package): void
    {
        foreach ($package->migrationFileNames as $migration) {
            $this->runMigrationFile(
                $package,
                $this->resolvePackageFile($package, "database/migrations/tenant/{$migration}.php"),
                $migration,
            );
        }

        foreach ($package->settingFileNames as $setting) {
            $this->runMigrationFile(
                $package,
                $this->resolvePackageFile($package, "database/settings/{$setting}.php"),
                $setting,
            );
        }
    }

    private function runMigrationFile(Package $package, string $path, string $migration): void
    {
        $this->runArtisanCommand('migrate', [
            '--path'     => $path,
            '--realpath' => true,
            '--force'    => true,
        ], "Migration [{$migration}] for plugin [{$package->name}] failed");
    }

    private function resolvePackageFile(Package $package, string $relativePath): string
    {
        $path = $package->basePath($relativePath);

        if (is_file($path)) {
            return $path;
        }

        $legacyPath = $package->basePath('../'.$relativePath);

        if (is_file($legacyPath)) {
            return $legacyPath;
        }

        throw new RuntimeException("Plugin file [{$relativePath}] for [{$package->name}] does not exist.");
    }

    /** @param array<string, mixed> $parameters */
    private function runArtisanCommand(string $command, array $parameters, string $failureMessage): void
    {
        $exitCode = Artisan::call($command, $parameters);

        if ($exitCode !== 0) {
            throw new RuntimeException("{$failureMessage} with exit code {$exitCode}.");
        }
    }
}
