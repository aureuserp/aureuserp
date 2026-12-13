<?php

declare(strict_types=1);

namespace App\Providers;

use App\Http\Middleware\InitializeReadyTenantByDomain;
use Illuminate\Contracts\Http\Kernel;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Livewire\Livewire;
use Stancl\Tenancy\Events;
use Stancl\Tenancy\Listeners;
use Stancl\Tenancy\Middleware;
use Webkul\PluginManager\Package;
use Webkul\Security\PermissionRegistrar;
use Webkul\Support\SettingsRegistry;

class TenancyServiceProvider extends ServiceProvider
{
    // By default, no namespace is used to support the callable array syntax.
    public static string $controllerNamespace = '';

    public function events(): array
    {
        return [
            // Tenant events
            Events\CreatingTenant::class => [],
            Events\TenantCreated::class  => [],
            Events\SavingTenant::class   => [],
            Events\TenantSaved::class    => [],
            Events\UpdatingTenant::class => [],
            Events\TenantUpdated::class  => [],
            Events\DeletingTenant::class => [],
            // Database deletion belongs to an explicit retention workflow.
            Events\TenantDeleted::class  => [],

            // Domain events
            Events\CreatingDomain::class => [],
            Events\DomainCreated::class  => [],
            Events\SavingDomain::class   => [],
            Events\DomainSaved::class    => [],
            Events\UpdatingDomain::class => [],
            Events\DomainUpdated::class  => [],
            Events\DeletingDomain::class => [],
            Events\DomainDeleted::class  => [],

            // Database events
            Events\DatabaseCreated::class    => [],
            Events\DatabaseMigrated::class   => [],
            Events\DatabaseSeeded::class     => [],
            Events\DatabaseRolledBack::class => [],
            Events\DatabaseDeleted::class    => [],

            // Tenancy events
            Events\InitializingTenancy::class => [],
            Events\TenancyInitialized::class  => [
                Listeners\BootstrapTenancy::class,
            ],

            Events\EndingTenancy::class => [],
            Events\TenancyEnded::class  => [
                Listeners\RevertToCentralContext::class,
            ],

            Events\BootstrappingTenancy::class      => [],
            Events\TenancyBootstrapped::class       => [],
            Events\RevertingToCentralContext::class => [],
            Events\RevertedToCentralContext::class  => [],

            // Resource syncing
            Events\SyncedResourceSaved::class => [
                Listeners\UpdateSyncedResource::class,
            ],

            // Fired only when a synced resource is changed in a different DB than the origin DB (to avoid infinite loops)
            Events\SyncedResourceChangedInForeignDatabase::class => [],
        ];
    }

    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        $this->bootEvents();
        $this->mapRoutes();
        Livewire::addPersistentMiddleware([
            Middleware\PreventAccessFromCentralDomains::class,
            InitializeReadyTenantByDomain::class,
        ]);

        Event::listen(Events\TenancyBootstrapped::class, static function (): void {
            Package::resetPluginsCache();

            if (app()->bound(PermissionRegistrar::class)) {
                $registrar = app(PermissionRegistrar::class);
                $registrar->clearPermissionsCollection();

                try {
                    $registrar->forgetCachedPermissions();
                } catch (\Throwable) {
                    // cache store might be unavailable
                }
            }

            if (app()->bound(\Spatie\Permission\PermissionRegistrar::class)) {
                try {
                    app(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();
                } catch (\Throwable) {
                    // cache store might be unavailable
                }
            }

            if (app()->bound(SettingsRegistry::class)) {
                app(SettingsRegistry::class)->reset();
            }
        });

        Event::listen(Events\TenancyEnded::class, static function (): void {
            Package::resetPluginsCache();

            if (app()->bound(PermissionRegistrar::class)) {
                app(PermissionRegistrar::class)->clearPermissionsCollection();
            }

            if (app()->bound(SettingsRegistry::class)) {
                app(SettingsRegistry::class)->reset();
            }
        });

        $this->makeTenancyMiddlewareHighestPriority();
    }

    protected function bootEvents(): void
    {
        foreach ($this->events() as $event => $listeners) {
            foreach ($listeners as $listener) {
                Event::listen($event, $listener);
            }
        }
    }

    protected function mapRoutes(): void
    {
        $this->app->booted(function () {
            if (file_exists(base_path('routes/tenant.php'))) {
                Route::namespace(static::$controllerNamespace)
                    ->group(base_path('routes/tenant.php'));
            }
        });
    }

    protected function makeTenancyMiddlewareHighestPriority(): void
    {
        $tenancyMiddleware = [
            // Even higher priority than the initialization middleware
            Middleware\PreventAccessFromCentralDomains::class,

            InitializeReadyTenantByDomain::class,
            Middleware\InitializeTenancyBySubdomain::class,
            Middleware\InitializeTenancyByDomainOrSubdomain::class,
            Middleware\InitializeTenancyByPath::class,
            Middleware\InitializeTenancyByRequestData::class,
        ];

        foreach (array_reverse($tenancyMiddleware) as $middleware) {
            $this->app[Kernel::class]->prependToMiddlewarePriority($middleware);
        }
    }
}
