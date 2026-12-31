<?php

use Illuminate\Support\Facades\URL;
use Livewire\Livewire;
use Webkul\Invoice\Filament\Clusters\Customers\Resources\ProductResource\Pages\ListProducts;
use Webkul\Invoice\Models\Product;
use Webkul\PluginManager\Models\Plugin;
use Webkul\PluginManager\Package;

require_once __DIR__.'/../../../../support/tests/Helpers/TestBootstrapHelper.php';
require_once __DIR__.'/../../../../support/tests/Helpers/FilamentHelper.php';

beforeEach(function () {
    TestBootstrapHelper::ensurePluginInstalled('products');
    TestBootstrapHelper::ensurePluginInstalled('invoices');

    Package::$plugins = Plugin::all()->keyBy('name');

    URL::resolveMissingNamedRoutesUsing(fn () => '#');
});

it('refuses a star change on a product from a view-only user', function () {
    FilamentHelper::actingAs(['view_any_invoice_product', 'view_invoice_product']);

    $product = Product::factory()->create(['is_favorite' => false]);

    rescue(fn () => Livewire::test(ListProducts::class)
        ->call('callTableColumnAction', 'is_favorite', $product->getKey())
        ->call('mountTableAction', 'toggleFavorite', $product->getKey())
        ->call('callMountedAction'), report: false);

    expect((bool) $product->refresh()->is_favorite)->toBeFalse();
});

it('lets a user who may update products star them', function () {
    FilamentHelper::actingAs(['view_any_invoice_product', 'view_invoice_product', 'update_invoice_product']);

    $product = Product::factory()->create(['is_favorite' => false]);

    Livewire::test(ListProducts::class)->callTableAction('toggleFavorite', $product);

    expect((bool) $product->refresh()->is_favorite)->toBeTrue();
});
