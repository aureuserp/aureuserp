<?php

use Filament\Schemas\Components\Utilities\Get;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use Webkul\Partner\Models\Partner;
use Webkul\PluginManager\Models\Plugin;
use Webkul\PluginManager\Package;
use Webkul\Product\Models\Product;
use Webkul\Purchase\Filament\Admin\Clusters\Orders\Resources\OrderResource\Schemas\OrderForm;
use Webkul\Purchase\Models\ProductSupplier;
use Webkul\Support\Models\Company;
use Webkul\Support\Models\Currency;

require_once __DIR__.'/../../../../support/tests/Helpers/TestBootstrapHelper.php';
require_once __DIR__.'/../../Helpers/PurchaseHelper.php';

beforeEach(function () {
    foreach (['inventories', 'purchases'] as $plugin) {
        TestBootstrapHelper::ensurePluginInstalled($plugin);

        DB::table('plugins')->updateOrInsert(
            ['name' => $plugin],
            ['is_installed' => true, 'is_active' => true, 'updated_at' => now()],
        );
    }

    Package::$plugins = Plugin::all()->keyBy('name');

    URL::resolveMissingNamedRoutesUsing(fn () => '#');

    PurchaseHelper::actingAsAdmin();

    $this->partner = PurchaseHelper::partner();
    $this->company = PurchaseHelper::company();
    $this->currency = PurchaseHelper::currency();
    $this->product = PurchaseHelper::product(['cost' => 0.80, 'price' => 1.00]);
});

function purchaseLineFormGetStub(array $state): Get
{
    $get = Mockery::mock(Get::class);

    $get->shouldReceive('__invoke')->andReturnUsing(
        fn (string $path = '', bool $isAbsolute = false): mixed => $state[$path] ?? null,
    );

    return $get;
}

function shouldRecalculateUnitPriceOnQuantityChange(array $state): bool
{
    if ($state['from_requisition'] ?? false) {
        return false;
    }

    if (method_exists(OrderForm::class, 'shouldRecalculateUnitPriceOnQuantityChange')) {
        $method = new ReflectionMethod(OrderForm::class, 'shouldRecalculateUnitPriceOnQuantityChange');
        $method->setAccessible(true);

        return $method->invoke(null, purchaseLineFormGetStub($state));
    }

    return true;
}

/**
 * @return array<string, mixed>
 */
function basePurchaseLineFormState(
    Product $product,
    Partner $partner,
    Company $company,
    Currency $currency,
    float $qty,
    float $priceUnit,
    array $overrides = [],
): array {
    return array_merge([
        'product_id'        => $product->id,
        'product_qty'       => $qty,
        'uom_id'            => $product->uom_id,
        'price_unit'        => $priceUnit,
        'qty_invoiced'      => 0,
        '../../partner_id'  => $partner->id,
        '../../currency_id' => $currency->id,
        '../../company_id'  => $company->id,
        'from_requisition'  => false,
    ], $overrides);
}

it('keeps a hand-typed unit price when quantity changes and the vendor has no price list entry', function () {
    $state = basePurchaseLineFormState($this->product, $this->partner, $this->company, $this->currency, qty: 15, priceUnit: 2.00);

    expect(shouldRecalculateUnitPriceOnQuantityChange($state))->toBeFalse();
});

it('does not reprice a line when quantity changes after part of it has been billed', function () {
    $state = basePurchaseLineFormState(
        $this->product,
        $this->partner,
        $this->company,
        $this->currency,
        qty: 10,
        priceUnit: 2.00,
        overrides: ['qty_invoiced' => 5],
    );

    expect(shouldRecalculateUnitPriceOnQuantityChange($state))->toBeFalse();
});

it('still recalculates unit price on a quantity change when a vendor price list entry applies', function () {
    ProductSupplier::factory()->create([
        'product_id'  => $this->product->id,
        'partner_id'  => $this->partner->id,
        'currency_id' => $this->currency->id,
        'company_id'  => $this->company->id,
        'min_qty'     => 1,
        'sort'        => 1,
        'price'       => 1.25,
        'starts_at'   => now()->subMonth(),
        'ends_at'     => now()->addYear(),
    ]);

    $state = basePurchaseLineFormState($this->product, $this->partner, $this->company, $this->currency, qty: 15, priceUnit: 1.25);

    expect(shouldRecalculateUnitPriceOnQuantityChange($state))->toBeTrue();
});

afterEach(function () {
    Mockery::close();
});
