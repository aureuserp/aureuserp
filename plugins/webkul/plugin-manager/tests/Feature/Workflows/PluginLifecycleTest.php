<?php

use Filament\Panel;
use Illuminate\Support\Facades\Event;
use Webkul\Account\Casts\CompanyProperty;
use Webkul\Crm\Filament\Support\SimilarLeads;
use Webkul\Crm\Services\ActivityLogRecorder;
use Webkul\Crm\Services\LeadScoring;
use Webkul\Field\Filament\Resources\FieldResource;
use Webkul\Field\Models\Field;
use Webkul\Inventory\Models\Move;
use Webkul\PluginManager\Models\Plugin;
use Webkul\PluginManager\Package;
use Webkul\PluginManager\PackageServiceProvider;
use Webkul\Product\Support\ProductUsageRegistry;
use Webkul\Sale\SalePlugin;
use Webkul\Security\Bouncer;
use Webkul\Security\Filament\Resources\RoleResource;
use Webkul\Support\Settings\CompanyAwareSettingsRepository;
use Webkul\TableViews\Filament\Components\PresetView;

require_once __DIR__.'/../../../../support/tests/Helpers/TestBootstrapHelper.php';

function setStaticState(string|object $target, string $property, mixed $value): void
{
    (new ReflectionProperty($target, $property))->setValue(is_object($target) ? $target : null, $value);
}

function staticState(string|object $target, string $property): mixed
{
    return (new ReflectionProperty($target, $property))->getValue(is_object($target) ? $target : null);
}

beforeEach(function (): void {
    TestBootstrapHelper::ensurePluginInstalled('sales');

    $this->cachedPlugins = Package::$plugins;
});

afterEach(function (): void {
    Package::resolveInstalledUsing(null);

    Package::flush();

    Package::$plugins = $this->cachedPlugins;
});

it('answers availability checks from the host resolver', function (): void {
    Package::resolveInstalledUsing(fn (string $plugin): bool => $plugin === 'only-this-plugin');

    expect(Package::isPluginInstalled('only-this-plugin'))->toBeTrue()
        ->and(Package::isPluginInstalled('products'))->toBeFalse();

    Package::resolveInstalledUsing(null);

    expect(Package::isPluginInstalled('only-this-plugin'))->toBeFalse()
        ->and(Package::isPluginInstalled('products'))->toBeTrue();
});

it('applies the resolver to the package boot gates', function (): void {
    $provider = new class(app()) extends PackageServiceProvider
    {
        public function configureCustomPackage(Package $package): void
        {
            $package->name('resolver-gated-plugin')
                ->hasMigrations(['2025_01_01_000000_create_resolver_gated_table'])
                ->runsMigrations();
        }
    };

    $registeredPaths = function (bool $available) use ($provider): array {
        Package::resolveInstalledUsing(fn (string $plugin): bool => $available && $plugin === 'resolver-gated-plugin');

        $before = app('migrator')->paths();

        $instance = new ($provider::class)(app());
        $instance->register();
        $instance->boot();

        return array_values(array_diff(app('migrator')->paths(), $before));
    };

    expect($registeredPaths(false))->toBeEmpty()
        ->and($registeredPaths(true))->not->toBeEmpty();
});

it('applies the resolver to plugin registration during the panel build', function (): void {
    $salesResources = function (bool $available): int {
        Package::resolveInstalledUsing(fn (string $plugin): bool => $available || $plugin !== 'sales');

        $panel = Panel::make()->id('admin');

        SalePlugin::make()->register($panel);

        return collect($panel->getResources())
            ->filter(fn (string $resource): bool => str_starts_with($resource, 'Webkul\\Sale\\'))
            ->count();
    };

    expect($salesResources(false))->toBe(0)
        ->and($salesResources(true))->toBeGreaterThan(0);
});

it('reloads installed plugins after a flush', function (): void {
    expect(Package::isPluginInstalled('products'))->toBeTrue();

    Plugin::where('name', 'products')->update(['is_installed' => false]);

    expect(Package::isPluginInstalled('products'))->toBeTrue();

    Package::flush();

    expect(Package::isPluginInstalled('products'))->toBeFalse();
});

it('runs flush callbacks and keeps the resolver registered', function (): void {
    $flushes = 0;

    Package::onFlush(function () use (&$flushes): void {
        $flushes++;
    });

    Package::resolveInstalledUsing(fn (string $plugin): bool => $plugin === 'resolved-plugin');

    Package::flush();

    expect($flushes)->toBe(1)
        ->and(Package::isPluginInstalled('resolved-plugin'))->toBeTrue();
});

it('serves two plugin sets from the same process', function (): void {
    $tenantPlugins = ['products', 'sales'];

    Package::resolveInstalledUsing(function (string $plugin) use (&$tenantPlugins): bool {
        return in_array($plugin, $tenantPlugins, true);
    });

    expect(Package::isPluginInstalled('sales'))->toBeTrue()
        ->and(Package::isPluginInstalled('inventories'))->toBeFalse();

    setStaticState(Bouncer::class, 'authorizedUserIdsCache', [101]);

    $tenantPlugins = ['products', 'inventories'];

    Package::flush();

    expect(Package::isPluginInstalled('sales'))->toBeFalse()
        ->and(Package::isPluginInstalled('inventories'))->toBeTrue()
        ->and(staticState(Bouncer::class, 'authorizedUserIdsCache'))->toBeNull();
});

it('clears the request caches each plugin registers', function (): void {
    $recorder = app(ActivityLogRecorder::class);

    setStaticState(Bouncer::class, 'authorizedUserIdsCache', [1, 2]);
    setStaticState(PresetView::class, 'cachedFavoriteTableViews', collect(['favorite']));
    setStaticState(RoleResource::class, 'permissions', collect(['view_any_role']));
    setStaticState(RoleResource::class, 'permissionsCollection', collect(['view_role']));
    setStaticState(RoleResource::class, 'allFormPermissions', collect(['create_role']));
    setStaticState(CompanyProperty::class, 'pending', new WeakMap);
    setStaticState(CompanyAwareSettingsRepository::class, 'hasCompanyColumn', true);
    setStaticState(ProductUsageRegistry::class, 'tableExists', ['sales_order_lines' => true]);
    setStaticState(ProductUsageRegistry::class, 'productColumns', ['sales_order_lines' => ['product_id']]);
    setStaticState(SimilarLeads::class, 'counts', [7 => 3]);
    setStaticState(LeadScoring::class, 'refreshScheduled', true);
    setStaticState($recorder, 'postedMessages', [7 => [['id' => 1]]]);
    setStaticState(Field::class, 'customizableCache', [Plugin::class => collect(['custom_field'])]);
    Move::markNextAsAdditional();

    Package::flush();

    expect(staticState(Bouncer::class, 'authorizedUserIdsCache'))->toBeNull()
        ->and(staticState(PresetView::class, 'cachedFavoriteTableViews'))->toBeNull()
        ->and(staticState(RoleResource::class, 'permissions'))->toBeNull()
        ->and(staticState(RoleResource::class, 'permissionsCollection'))->toBeNull()
        ->and(staticState(RoleResource::class, 'allFormPermissions'))->toBeNull()
        ->and(staticState(CompanyProperty::class, 'pending'))->toBeNull()
        ->and(staticState(CompanyAwareSettingsRepository::class, 'hasCompanyColumn'))->toBeNull()
        ->and(staticState(ProductUsageRegistry::class, 'tableExists'))->toBe([])
        ->and(staticState(ProductUsageRegistry::class, 'productColumns'))->toBe([])
        ->and(staticState(SimilarLeads::class, 'counts'))->toBe([])
        ->and(staticState(LeadScoring::class, 'refreshScheduled'))->toBeFalse()
        ->and(staticState($recorder, 'postedMessages'))->toBe([])
        ->and(staticState(Field::class, 'customizableCache'))->toBe([])
        ->and(Move::flagsNextAsAdditional())->toBeFalse();
});

it('runs flush callbacks while events are faked', function (): void {
    $flushes = 0;

    Package::onFlush(function () use (&$flushes): void {
        $flushes++;
    });

    setStaticState(Bouncer::class, 'authorizedUserIdsCache', [1]);

    Event::fake();

    Package::flush();

    expect($flushes)->toBe(1)
        ->and(staticState(Bouncer::class, 'authorizedUserIdsCache'))->toBeNull();
});

it('keeps the product usage models registered across a flush', function (): void {
    $registeredModels = ProductUsageRegistry::models();

    ProductUsageRegistry::register(Plugin::class);

    $models = ProductUsageRegistry::models();

    Package::flush();

    expect(ProductUsageRegistry::models())->toBe($models)
        ->and($models)->toContain(Plugin::class);

    ProductUsageRegistry::flush();

    ProductUsageRegistry::register(...$registeredModels);
});

it('lists custom field models only from available plugins', function (): void {
    $salesAvailable = true;

    Package::resolveInstalledUsing(function (string $plugin) use (&$salesAvailable): bool {
        return $plugin !== 'sales' || $salesAvailable;
    });

    Package::flush();

    $salesModels = fn (): array => FieldResource::getCustomizableResourceOptions('sales');

    expect($salesModels())->not->toBeEmpty();

    $salesAvailable = false;

    Package::flush();

    expect($salesModels())->toBeEmpty()
        ->and(FieldResource::getCustomizableResourceOptions('security'))->not->toBeEmpty();

    $salesAvailable = true;

    Package::flush();

    expect($salesModels())->not->toBeEmpty();
});
