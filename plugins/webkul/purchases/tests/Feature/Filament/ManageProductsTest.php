<?php

use Illuminate\Support\Facades\URL;
use Livewire\Livewire;
use Webkul\Product\Settings\ProductSettings;
use Webkul\Purchase\Enums\OrderState;
use Webkul\Purchase\Filament\Admin\Clusters\Orders\Resources\PurchaseAgreementResource\Pages\CreatePurchaseAgreement;
use Webkul\Purchase\Filament\Admin\Clusters\Orders\Resources\QuotationResource\Pages\EditQuotation;
use Webkul\Purchase\Filament\Admin\Clusters\Settings\Pages\ManageProducts;

require_once __DIR__.'/../../../../support/tests/Helpers/TestBootstrapHelper.php';
require_once __DIR__.'/../../../../support/tests/Helpers/FilamentHelper.php';
require_once __DIR__.'/../../Helpers/PurchaseHelper.php';

beforeEach(function () {
    foreach (['inventories', 'purchases', 'accounts'] as $plugin) {
        TestBootstrapHelper::ensurePluginInstalled($plugin);
    }

    URL::resolveMissingNamedRoutesUsing(fn () => '#');

    settings(ProductSettings::class)->fill([
        'enable_variants'   => true,
        'enable_uom'        => false,
        'enable_packagings' => false,
    ])->save();
});

it('fills the purchase product settings page from the shared product settings', function () {
    settings(ProductSettings::class)->fill([
        'enable_variants'   => false,
        'enable_uom'        => true,
        'enable_packagings' => true,
    ])->save();

    FilamentHelper::actingAs(['page_purchase_manage_products']);

    Livewire::test(ManageProducts::class)
        ->assertFormSet([
            'enable_variants'   => false,
            'enable_uom'        => true,
            'enable_packagings' => true,
        ]);
});

it('shows units and packagings on purchase documents once enabled in the purchase settings', function () {
    $user = FilamentHelper::actingAs([
        'page_purchase_manage_products',
        'view_any_purchase_quotation',
        'update_purchase_quotation',
        'view_any_purchase_purchase::agreement',
        'create_purchase_purchase::agreement',
    ]);

    $order = PurchaseHelper::order([
        'state'   => OrderState::DRAFT,
        'user_id' => $user->id,
    ]);

    PurchaseHelper::line($order, PurchaseHelper::product(), qty: 2, priceUnit: 100);

    Livewire::test(EditQuotation::class, ['record' => $order->id])
        ->assertDontSeeHtml('.uom_id')
        ->assertDontSeeHtml('.product_packaging_qty');

    Livewire::test(CreatePurchaseAgreement::class)
        ->assertDontSeeHtml('.uom_id');

    Livewire::test(ManageProducts::class)
        ->fillForm([
            'enable_uom'        => true,
            'enable_packagings' => true,
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    app()->forgetScopedInstances();

    Livewire::test(EditQuotation::class, ['record' => $order->id])
        ->assertSeeHtml('.uom_id')
        ->assertSeeHtml('.product_packaging_qty');

    Livewire::test(CreatePurchaseAgreement::class)
        ->assertSeeHtml('.uom_id');
});
