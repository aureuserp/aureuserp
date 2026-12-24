<?php

use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Webkul\Inventory\Database\Seeders\DatabaseSeeder as InventoryDatabaseSeeder;
use Webkul\Inventory\Enums\DeliveryStep;
use Webkul\Inventory\Enums\LocationType;
use Webkul\Inventory\Enums\ReceptionStep;
use Webkul\Inventory\Facades\Inventory;
use Webkul\Inventory\Models\Location;
use Webkul\Inventory\Models\OperationType;
use Webkul\Inventory\Models\Route;
use Webkul\Inventory\Models\Warehouse;
use Webkul\Inventory\Services\CompanyWarehouseProvisioner;
use Webkul\Inventory\Settings\WarehouseSettings;
use Webkul\Security\Models\User;
use Webkul\Support\Models\Company;
use Webkul\Support\Models\Scopes\CompanyScope;
use Webkul\Support\Services\CompanyContext;

require_once __DIR__.'/../../../../support/tests/Helpers/TestBootstrapHelper.php';
require_once __DIR__.'/../../Helpers/InventoryHelper.php';

beforeEach(function () {
    TestBootstrapHelper::ensurePluginInstalled('inventories');

    InventoryHelper::actingAsAdmin();
});

it('one step reception keeps only the receipt type active and archives storage and quality', function () {
    $wh = InventoryHelper::warehouse(ReceptionStep::ONE_STEP);

    expect(InventoryHelper::opTypeArchived($wh->in_type_id))->toBeFalse()
        ->and(InventoryHelper::opTypeArchived($wh->store_type_id))->toBeTrue()
        ->and(InventoryHelper::opTypeArchived($wh->qc_type_id))->toBeTrue()
        ->and(InventoryHelper::locationArchived($wh->input_stock_location_id))->toBeTrue()
        ->and(InventoryHelper::locationArchived($wh->qc_stock_location_id))->toBeTrue();

    expect(OperationType::find($wh->in_type_id)->destination_location_id)->toBe($wh->lot_stock_location_id);
});

it('two step reception activates storage, restores input, and routes receipt into input', function () {
    $wh = InventoryHelper::warehouse(ReceptionStep::TWO_STEPS);

    expect(InventoryHelper::opTypeArchived($wh->in_type_id))->toBeFalse()
        ->and(InventoryHelper::opTypeArchived($wh->store_type_id))->toBeFalse()
        ->and(InventoryHelper::opTypeArchived($wh->qc_type_id))->toBeTrue()
        ->and(InventoryHelper::locationArchived($wh->input_stock_location_id))->toBeFalse()
        ->and(InventoryHelper::locationArchived($wh->qc_stock_location_id))->toBeTrue();

    $in = OperationType::find($wh->in_type_id);
    $store = OperationType::find($wh->store_type_id);

    expect($in->destination_location_id)->toBe($wh->input_stock_location_id)
        ->and($store->source_location_id)->toBe($wh->input_stock_location_id)
        ->and($store->destination_location_id)->toBe($wh->lot_stock_location_id);
});

it('three step reception activates quality and routes receipt through input then quality then stock', function () {
    $wh = InventoryHelper::warehouse(ReceptionStep::THREE_STEPS);

    expect(InventoryHelper::opTypeArchived($wh->in_type_id))->toBeFalse()
        ->and(InventoryHelper::opTypeArchived($wh->qc_type_id))->toBeFalse()
        ->and(InventoryHelper::opTypeArchived($wh->store_type_id))->toBeFalse()
        ->and(InventoryHelper::locationArchived($wh->input_stock_location_id))->toBeFalse()
        ->and(InventoryHelper::locationArchived($wh->qc_stock_location_id))->toBeFalse();

    $in = OperationType::find($wh->in_type_id);
    $qc = OperationType::find($wh->qc_type_id);
    $store = OperationType::find($wh->store_type_id);

    expect($in->destination_location_id)->toBe($wh->input_stock_location_id)
        ->and($qc->source_location_id)->toBe($wh->input_stock_location_id)
        ->and($qc->destination_location_id)->toBe($wh->qc_stock_location_id)
        ->and($store->source_location_id)->toBe($wh->qc_stock_location_id)
        ->and($store->destination_location_id)->toBe($wh->lot_stock_location_id);
});

it('downgrading reception from three to one archives quality, storage, input and quality locations', function () {
    $wh = InventoryHelper::warehouse(ReceptionStep::THREE_STEPS);

    $wh->update(['reception_steps' => ReceptionStep::ONE_STEP]);
    $wh->refresh();

    expect(InventoryHelper::opTypeArchived($wh->in_type_id))->toBeFalse()
        ->and(InventoryHelper::opTypeArchived($wh->qc_type_id))->toBeTrue()
        ->and(InventoryHelper::opTypeArchived($wh->store_type_id))->toBeTrue()
        ->and(InventoryHelper::locationArchived($wh->input_stock_location_id))->toBeTrue()
        ->and(InventoryHelper::locationArchived($wh->qc_stock_location_id))->toBeTrue();

    expect(OperationType::find($wh->in_type_id)->destination_location_id)->toBe($wh->lot_stock_location_id);
});

it('upgrading reception from one to three restores quality and storage', function () {
    $wh = InventoryHelper::warehouse(ReceptionStep::ONE_STEP);

    expect(InventoryHelper::opTypeArchived($wh->qc_type_id))->toBeTrue();

    $wh->update(['reception_steps' => ReceptionStep::THREE_STEPS]);
    $wh->refresh();

    expect(InventoryHelper::opTypeArchived($wh->qc_type_id))->toBeFalse()
        ->and(InventoryHelper::opTypeArchived($wh->store_type_id))->toBeFalse()
        ->and(InventoryHelper::locationArchived($wh->input_stock_location_id))->toBeFalse()
        ->and(InventoryHelper::locationArchived($wh->qc_stock_location_id))->toBeFalse();
});

it('keeps the storage rule active only when reception has two or three steps', function () {
    $wh = InventoryHelper::warehouse(ReceptionStep::TWO_STEPS);

    expect(InventoryHelper::activeRuleExists($wh->input_stock_location_id, $wh->lot_stock_location_id, $wh->store_type_id))->toBeTrue();

    $wh->update(['reception_steps' => ReceptionStep::ONE_STEP]);
    $wh->refresh();

    expect(InventoryHelper::activeRuleExists($wh->input_stock_location_id, $wh->lot_stock_location_id, $wh->store_type_id))->toBeFalse();
});
it('one step delivery keeps only the delivery type active and archives pick and pack', function () {
    $wh = InventoryHelper::warehouse(ReceptionStep::ONE_STEP, DeliveryStep::ONE_STEP);

    expect(InventoryHelper::opTypeArchived($wh->out_type_id))->toBeFalse()
        ->and(InventoryHelper::opTypeArchived($wh->pick_type_id))->toBeTrue()
        ->and(InventoryHelper::opTypeArchived($wh->pack_type_id))->toBeTrue()
        ->and(InventoryHelper::locationArchived($wh->output_stock_location_id))->toBeTrue()
        ->and(InventoryHelper::locationArchived($wh->pack_stock_location_id))->toBeTrue();

    expect(OperationType::find($wh->out_type_id)->source_location_id)->toBe($wh->lot_stock_location_id);
});

it('two step delivery activates pick, restores output, and routes stock through output', function () {
    $wh = InventoryHelper::warehouse(ReceptionStep::ONE_STEP, DeliveryStep::TWO_STEPS);

    expect(InventoryHelper::opTypeArchived($wh->pick_type_id))->toBeFalse()
        ->and(InventoryHelper::opTypeArchived($wh->out_type_id))->toBeFalse()
        ->and(InventoryHelper::opTypeArchived($wh->pack_type_id))->toBeTrue()
        ->and(InventoryHelper::locationArchived($wh->output_stock_location_id))->toBeFalse()
        ->and(InventoryHelper::locationArchived($wh->pack_stock_location_id))->toBeTrue();

    $pick = OperationType::find($wh->pick_type_id);
    $out = OperationType::find($wh->out_type_id);

    expect($pick->source_location_id)->toBe($wh->lot_stock_location_id)
        ->and($pick->destination_location_id)->toBe($wh->output_stock_location_id)
        ->and($out->source_location_id)->toBe($wh->output_stock_location_id);
});

it('three step delivery activates pack and routes stock through pack then output then customer', function () {
    $wh = InventoryHelper::warehouse(ReceptionStep::ONE_STEP, DeliveryStep::THREE_STEPS);

    expect(InventoryHelper::opTypeArchived($wh->pick_type_id))->toBeFalse()
        ->and(InventoryHelper::opTypeArchived($wh->pack_type_id))->toBeFalse()
        ->and(InventoryHelper::opTypeArchived($wh->out_type_id))->toBeFalse()
        ->and(InventoryHelper::locationArchived($wh->output_stock_location_id))->toBeFalse()
        ->and(InventoryHelper::locationArchived($wh->pack_stock_location_id))->toBeFalse();

    $pick = OperationType::find($wh->pick_type_id);
    $pack = OperationType::find($wh->pack_type_id);
    $out = OperationType::find($wh->out_type_id);

    expect($pick->source_location_id)->toBe($wh->lot_stock_location_id)
        ->and($pick->destination_location_id)->toBe($wh->pack_stock_location_id)
        ->and($pack->source_location_id)->toBe($wh->pack_stock_location_id)
        ->and($pack->destination_location_id)->toBe($wh->output_stock_location_id)
        ->and($out->source_location_id)->toBe($wh->output_stock_location_id);
});

it('downgrading delivery from three to one archives pick, pack and their locations', function () {
    $wh = InventoryHelper::warehouse(ReceptionStep::ONE_STEP, DeliveryStep::THREE_STEPS);

    $wh->update(['delivery_steps' => DeliveryStep::ONE_STEP]);
    $wh->refresh();

    expect(InventoryHelper::opTypeArchived($wh->pick_type_id))->toBeTrue()
        ->and(InventoryHelper::opTypeArchived($wh->pack_type_id))->toBeTrue()
        ->and(InventoryHelper::locationArchived($wh->output_stock_location_id))->toBeTrue()
        ->and(InventoryHelper::locationArchived($wh->pack_stock_location_id))->toBeTrue();

    expect(OperationType::find($wh->out_type_id)->source_location_id)->toBe($wh->lot_stock_location_id);
});

it('upgrading delivery from one to three restores pick and pack', function () {
    $wh = InventoryHelper::warehouse(ReceptionStep::ONE_STEP, DeliveryStep::ONE_STEP);

    expect(InventoryHelper::opTypeArchived($wh->pick_type_id))->toBeTrue();

    $wh->update(['delivery_steps' => DeliveryStep::THREE_STEPS]);
    $wh->refresh();

    expect(InventoryHelper::opTypeArchived($wh->pick_type_id))->toBeFalse()
        ->and(InventoryHelper::opTypeArchived($wh->pack_type_id))->toBeFalse()
        ->and(InventoryHelper::locationArchived($wh->output_stock_location_id))->toBeFalse()
        ->and(InventoryHelper::locationArchived($wh->pack_stock_location_id))->toBeFalse();
});
it('activates cross dock only when both reception and delivery are multi step', function () {
    $wh = InventoryHelper::warehouse(ReceptionStep::TWO_STEPS, DeliveryStep::TWO_STEPS);

    expect(InventoryHelper::opTypeArchived($wh->xdock_type_id))->toBeFalse()
        ->and(InventoryHelper::routeArchived($wh->crossdock_route_id))->toBeFalse();
});

it('archives cross dock when reception is single step', function () {
    $wh = InventoryHelper::warehouse(ReceptionStep::ONE_STEP, DeliveryStep::TWO_STEPS);

    expect(InventoryHelper::opTypeArchived($wh->xdock_type_id))->toBeTrue()
        ->and(InventoryHelper::routeArchived($wh->crossdock_route_id))->toBeTrue();
});

it('archives cross dock when delivery is single step', function () {
    $wh = InventoryHelper::warehouse(ReceptionStep::TWO_STEPS, DeliveryStep::ONE_STEP);

    expect(InventoryHelper::opTypeArchived($wh->xdock_type_id))->toBeTrue()
        ->and(InventoryHelper::routeArchived($wh->crossdock_route_id))->toBeTrue();
});

it('archives cross dock when a multi step warehouse drops reception back to one step', function () {
    $wh = InventoryHelper::warehouse(ReceptionStep::TWO_STEPS, DeliveryStep::TWO_STEPS);

    expect(InventoryHelper::opTypeArchived($wh->xdock_type_id))->toBeFalse();

    $wh->update(['reception_steps' => ReceptionStep::ONE_STEP]);
    $wh->refresh();

    expect(InventoryHelper::opTypeArchived($wh->xdock_type_id))->toBeTrue()
        ->and(InventoryHelper::routeArchived($wh->crossdock_route_id))->toBeTrue();
});

it('restores cross dock when a single step warehouse becomes multi step on both sides', function () {
    $wh = InventoryHelper::warehouse(ReceptionStep::ONE_STEP, DeliveryStep::ONE_STEP);

    expect(InventoryHelper::opTypeArchived($wh->xdock_type_id))->toBeTrue();

    $wh->update([
        'reception_steps' => ReceptionStep::TWO_STEPS,
        'delivery_steps'  => DeliveryStep::TWO_STEPS,
    ]);
    $wh->refresh();

    expect(InventoryHelper::opTypeArchived($wh->xdock_type_id))->toBeFalse()
        ->and(InventoryHelper::routeArchived($wh->crossdock_route_id))->toBeFalse();
});

it('throws when converting a stock location that holds products into a view', function () {
    $wh = InventoryHelper::warehouse();
    $product = InventoryHelper::product();

    InventoryHelper::stockUp($product, $wh->lotStockLocation, 10);

    expect(fn () => $wh->lotStockLocation->update(['type' => LocationType::VIEW]))
        ->toThrow(Exception::class, 'type can not be changed to view');
});

it('throws when converting an internal location that holds stock', function () {
    $wh = InventoryHelper::warehouse();
    $product = InventoryHelper::product();
    $shelf = InventoryHelper::sublocation($wh->lotStockLocation, 'Shelf A');

    InventoryHelper::stockUp($product, $shelf, 10);

    expect(fn () => $shelf->update(['is_scrap' => true]))
        ->toThrow(Exception::class, "Internal locations having stock can't be converted");
});

it('throws when changing the company of a location', function () {
    $wh = InventoryHelper::warehouse();
    $otherCompany = Company::factory()->create();

    expect(fn () => $wh->lotStockLocation->update(['company_id' => $otherCompany->id]))
        ->toThrow(Exception::class, 'Changing the company of this record is forbidden');
});

it('throws when archiving a location that is used by a warehouse', function () {
    $wh = InventoryHelper::warehouse();

    expect(fn () => $wh->lotStockLocation->delete())
        ->toThrow(Exception::class, 'is used by warehouse');
});

it('throws when archiving a warehouse that has an ongoing operation', function () {
    $wh = InventoryHelper::warehouse();
    $product = InventoryHelper::product();

    $operation = InventoryHelper::receipt($wh, [[$product, 10]]);

    Inventory::confirmTransfer($operation);

    expect(fn () => $wh->delete())
        ->toThrow(Exception::class, 'ongoing operations');
});

function setWarehouseStorageLocations(bool $enabled): void
{
    $settings = settings(WarehouseSettings::class);

    $settings->enable_locations = $enabled;

    $settings->save();
}

function warehouseStorageLocationsEnabled(): bool
{
    return settings(WarehouseSettings::class)->enable_locations;
}

function allowCompanies(Company ...$companies): void
{
    $user = Auth::user();

    $ids = collect($companies)->pluck('id')->all();

    $user->allowedCompanies()->syncWithoutDetaching($ids);

    $active = array_merge(
        session(CompanyContext::SESSION_KEY, []),
        $ids,
        array_filter([$user->default_company_id]),
    );

    session([CompanyContext::SESSION_KEY => array_values(array_unique($active))]);

    app()->forgetInstance(CompanyContext::class);
}

function warehouseFor(Company $company, string $name, string $code): Warehouse
{
    allowCompanies($company);

    return Warehouse::factory()->create([
        'company_id' => $company->id,
        'name'       => $name,
        'code'       => $code,
        'sort'       => 1,
    ]);
}

function companyWithoutWarehouse(): Company
{
    app()->bind(CompanyWarehouseProvisioner::class, fn () => new class extends CompanyWarehouseProvisioner
    {
        public function provision(Company $company): ?Warehouse
        {
            return null;
        }
    });

    try {
        return Company::factory()->create();
    } finally {
        unset(app()[CompanyWarehouseProvisioner::class]);
    }
}

function totalWarehouseCount(): int
{
    return Warehouse::query()->withoutGlobalScope(CompanyScope::class)->count();
}

it('counts warehouses per company rather than globally', function () {
    $baseline = Warehouse::maxPerCompany();
    $totalBefore = totalWarehouseCount();

    warehouseFor(companyWithoutWarehouse(), 'Alpha WH', 'AWH');
    warehouseFor(companyWithoutWarehouse(), 'Beta WH', 'BWH');

    expect(totalWarehouseCount())->toBe($totalBefore + 2)
        ->and(Warehouse::maxPerCompany())->toBe($baseline);
});

it('reports the highest per company warehouse count', function () {
    $target = Warehouse::maxPerCompany() + 2;

    $company = companyWithoutWarehouse();

    for ($i = 1; $i <= $target; $i++) {
        warehouseFor($company, "Stacked WH {$i}", "SWH{$i}");
    }

    expect(Warehouse::countForCompany($company->id))->toBe($target)
        ->and(Warehouse::maxPerCompany())->toBe($target);
});

it('counts warehouses for a company ignoring the active company scope', function () {
    $company = companyWithoutWarehouse();

    warehouseFor($company, 'Hidden WH', 'HWH');

    $unscoped = Warehouse::query()
        ->withoutGlobalScope(CompanyScope::class)
        ->where('company_id', $company->id)
        ->count();

    expect(Warehouse::countForCompany($company->id))->toBe($unscoped)
        ->and($unscoped)->toBe(1);
});

it('excludes archived warehouses from the per company count', function () {
    $company = companyWithoutWarehouse();

    warehouseFor($company, 'Kept WH', 'KWH');
    $removed = warehouseFor($company, 'Removed WH', 'RWH');

    expect(Warehouse::countForCompany($company->id))->toBe(2);

    $removed->delete();

    expect(Warehouse::countForCompany($company->id))->toBe(1);
});

it('leaves storage locations disabled for the first warehouse of a company', function () {
    setWarehouseStorageLocations(false);

    $company = companyWithoutWarehouse();

    warehouseFor($company, 'Solo WH', 'SOLO');

    expect(Warehouse::countForCompany($company->id))->toBe(1)
        ->and(warehouseStorageLocationsEnabled())->toBeFalse();
});

it('enables storage locations once a company owns a second warehouse', function () {
    setWarehouseStorageLocations(false);

    $company = companyWithoutWarehouse();

    warehouseFor($company, 'First WH', 'FWH');

    expect(warehouseStorageLocationsEnabled())->toBeFalse();

    warehouseFor($company, 'Second WH', 'SWH');

    expect(Warehouse::countForCompany($company->id))->toBe(2)
        ->and(warehouseStorageLocationsEnabled())->toBeTrue();
});

it('does not enable storage locations when warehouses are spread across companies', function () {
    setWarehouseStorageLocations(false);

    warehouseFor(companyWithoutWarehouse(), 'Split A', 'SPA');
    warehouseFor(companyWithoutWarehouse(), 'Split B', 'SPB');

    expect(warehouseStorageLocationsEnabled())->toBeFalse();
});

it('enables storage locations when a warehouse moves into a company that already has one', function () {
    setWarehouseStorageLocations(false);

    $target = companyWithoutWarehouse();

    warehouseFor($target, 'Resident WH', 'RES');
    $moving = warehouseFor(companyWithoutWarehouse(), 'Moving WH', 'MOV');

    expect(warehouseStorageLocationsEnabled())->toBeFalse();

    $moving->update(['company_id' => $target->id]);

    expect(Warehouse::countForCompany($target->id))->toBe(2)
        ->and(warehouseStorageLocationsEnabled())->toBeTrue();
});

it('keeps storage locations enabled after a company drops back to one warehouse', function () {
    setWarehouseStorageLocations(false);

    $company = companyWithoutWarehouse();

    warehouseFor($company, 'Stay WH', 'STAY');
    $removed = warehouseFor($company, 'Gone WH', 'GONE');

    expect(warehouseStorageLocationsEnabled())->toBeTrue();

    $removed->delete();

    expect(Warehouse::countForCompany($company->id))->toBe(1)
        ->and(warehouseStorageLocationsEnabled())->toBeTrue();
});

it('allows two companies to own warehouses with the same name and code', function () {
    $first = warehouseFor(Company::factory()->create(), 'Shared WH', 'SHR');
    $second = warehouseFor(Company::factory()->create(), 'Shared WH', 'SHR');

    expect($first->name)->toBe($second->name)
        ->and($first->code)->toBe($second->code)
        ->and($first->company_id)->not->toBe($second->company_id);
});

it('provisions keyed locations, operation types, routes and rules unique per warehouse', function () {
    $first = InventoryHelper::warehouse();

    $second = InventoryHelper::warehouse();

    foreach ([$first, $second] as $warehouse) {
        foreach (['inventories_locations' => 6, 'inventories_operation_types' => 8, 'inventories_rules' => 12] as $table => $count) {
            $keys = DB::table($table)->where('warehouse_id', $warehouse->id)->whereNotNull('key')->pluck('key');

            expect($keys->count())->toBeGreaterThanOrEqual($count)
                ->and($keys->unique())->toHaveCount($keys->count());
        }
    }

    expect(DB::table('inventories_operation_types')->where('id', $first->in_type_id)->value('key'))->toBe('operation-type.receipts')
        ->and(DB::table('inventories_locations')->where('id', $second->lot_stock_location_id)->value('key'))->toBe('location.stock')
        ->and(DB::table('inventories_routes')->where('id', $first->reception_route_id)->value('key'))->toBe('route.reception');
});

it('names provisioned rows in the active locale', function () {
    App::setLocale('fr');

    $warehouse = InventoryHelper::warehouse();

    App::setLocale('en');

    expect(DB::table('inventories_locations')->where('id', $warehouse->lot_stock_location_id)->value('name'))->toBe('Stock')
        ->and(DB::table('inventories_operation_types')->where('id', $warehouse->in_type_id)->value('name'))->toBe('Réceptions');
});

it('keeps a renamed route when the warehouse is saved without step changes', function () {
    $warehouse = InventoryHelper::warehouse();

    Route::withTrashed()->whereKey($warehouse->reception_route_id)->update(['name' => 'Inbound']);

    $warehouse->refresh()->update(['sort' => 3]);

    expect(Route::withTrashed()->whereKey($warehouse->reception_route_id)->value('name'))->toBe('Inbound');
});

it('restores inventory keys from the seeded ids and the warehouse structure when names are translated', function () {
    InventoryHelper::warehouse(ReceptionStep::THREE_STEPS, DeliveryStep::THREE_STEPS);

    $otherCompany = companyWithoutWarehouse();

    warehouseFor($otherCompany, 'Entrepôt', 'ENT');

    $otherPluginKeys = [
        'location.pre-production',
        'location.post-production',
        'operation-type.manufacturing',
        'operation-type.pick-components',
        'operation-type.store-finished-product',
        'operation-type.pos-orders',
        'operation-type.pos-returns',
        'route.manufacture',
        'rule.stock-pre-production',
        'rule.pre-production-production',
        'rule.post-production-stock',
    ];

    $expected = [];

    foreach (['inventories_locations', 'inventories_operation_types', 'inventories_routes', 'inventories_rules'] as $table) {
        $expected[$table] = DB::table($table)->whereNotNull('key')->whereNotIn('key', $otherPluginKeys)->pluck('key', 'id')->all();

        foreach (array_keys($expected[$table]) as $id) {
            DB::table($table)->where('id', $id)->update(['key' => null, 'name' => "Nom {$id}"]);
        }
    }

    (require __DIR__.'/../../../database/migrations/2026_11_06_100000_backfill_inventories_keys.php')->backfill();

    expect(collect($expected['inventories_rules'])->countBy()->get('rule.vendors-stock'))->toBeGreaterThanOrEqual(2)
        ->and($expected['inventories_rules'])->toContain('rule.buy', 'rule.dropship', 'rule.stock-customers-pick')
        ->and($expected['inventories_locations'])->toContain('location.vendors', 'location.scrap')
        ->and(DB::table('inventories_locations')->where('company_id', $otherCompany->id)->whereIn('id', array_keys($expected['inventories_locations']))->pluck('key')->all())
        ->toContain('location.inventory-adjustment', 'location.production', 'location.scrap');

    foreach ($expected as $table => $keys) {
        expect(DB::table($table)->whereIn('id', array_keys($keys))->pluck('key', 'id')->all())->toEqual($keys);
    }
});

it('keeps user changes, stock and other warehouses when the inventory seeders run again', function () {
    $seededWarehouse = Warehouse::query()->findOrFail(1);

    $quantity = InventoryHelper::addProductQuantity(InventoryHelper::product(), Location::query()->findOrFail($seededWarehouse->lot_stock_location_id), 5);

    $otherWarehouse = InventoryHelper::warehouse();

    DB::table('inventories_locations')->where('id', $seededWarehouse->lot_stock_location_id)->update(['name' => 'Stock principal']);

    DB::table('inventories_warehouses')->where('id', 1)->update(['code' => 'MTL']);

    DB::table('inventories_rules')->where('key', 'rule.dropship')->delete();

    $counts = collect(['inventories_locations', 'inventories_operation_types', 'inventories_routes', 'inventories_warehouses', 'inventories_route_warehouses'])
        ->mapWithKeys(fn (string $table): array => [$table => DB::table($table)->count()]);

    Artisan::call('db:seed', ['--class' => InventoryDatabaseSeeder::class, '--force' => true]);

    expect(DB::table('inventories_product_quantities')->where('id', $quantity->id)->value('quantity'))->toEqual(5)
        ->and(DB::table('inventories_locations')->where('id', $seededWarehouse->lot_stock_location_id)->value('name'))->toBe('Stock principal')
        ->and(DB::table('inventories_warehouses')->where('id', 1)->value('code'))->toBe('MTL')
        ->and(DB::table('inventories_operation_types')->where('id', $otherWarehouse->in_type_id)->value('warehouse_id'))->toBe($otherWarehouse->id)
        ->and(DB::table('inventories_rules')->where('key', 'rule.dropship')->exists())->toBeTrue()
        ->and(collect($counts->keys())->mapWithKeys(fn (string $table): array => [$table => DB::table($table)->count()]))->toEqual($counts);
});

it('creates a default warehouse with its operation types when a company is created', function () {
    $company = Company::factory()->create();

    $warehouse = Warehouse::withoutGlobalScope(CompanyScope::class)->where('company_id', $company->id)->first();

    expect($warehouse)->not->toBeNull()
        ->and($warehouse->in_type_id)->not->toBeNull()
        ->and($warehouse->out_type_id)->not->toBeNull()
        ->and($warehouse->lot_stock_location_id)->not->toBeNull()
        ->and(OperationType::withoutGlobalScope(CompanyScope::class)->find($warehouse->in_type_id)->company_id)->toBe($company->id);
});

it('does not create a warehouse for a company created without a signed in user', function () {
    Auth::logout();

    $company = Company::factory()->create();

    expect(Warehouse::withoutGlobalScope(CompanyScope::class)->where('company_id', $company->id)->exists())->toBeFalse();
});

it('links the default warehouse records when a company is created by a user without company bypass', function () {
    $current = Company::factory()->create();

    $user = User::factory()->create(['default_company_id' => $current->id]);

    $user->allowedCompanies()->sync([$current->id]);

    expect($user->hasRole('super_admin'))->toBeFalse();

    Auth::login($user);

    session([CompanyContext::SESSION_KEY => [$current->id]]);

    app()->forgetInstance(CompanyContext::class);

    $company = Company::factory()->create();

    $warehouse = Warehouse::withoutGlobalScope(CompanyScope::class)->where('company_id', $company->id)->firstOrFail();

    expect(Location::withoutGlobalScope(CompanyScope::class)->where('company_id', $company->id)->whereNull('warehouse_id')->where('type', LocationType::INTERNAL)->count())->toBe(0)
        ->and(OperationType::withoutGlobalScope(CompanyScope::class)->where('company_id', $company->id)->whereNull('warehouse_id')->count())->toBe(0)
        ->and(Location::withoutGlobalScope(CompanyScope::class)->find($warehouse->lot_stock_location_id)->warehouse_id)->toBe($warehouse->id);
});
