<?php

use Webkul\Account\Filament\Resources\PaymentResource\Pages\CreatePayment;
use Webkul\Account\Models\Move;
use Webkul\Account\Models\MoveLine;
use Webkul\Account\Models\Payment;
use Webkul\Inventory\Filament\Clusters\Operations\Resources\ReceiptResource\Pages\CreateReceipt;
use Webkul\Inventory\Models\Operation;
use Webkul\Partner\Models\Partner;
use Webkul\PointOfSale\Models\Order as PointOfSaleOrder;
use Webkul\PointOfSale\Models\Payment as PointOfSalePayment;
use Webkul\Purchase\Models\Order as PurchaseOrder;
use Webkul\Purchase\Models\Requisition;
use Webkul\Sale\Models\Order as SaleOrder;

require_once __DIR__.'/../../../../support/tests/Helpers/TestBootstrapHelper.php';
require_once __DIR__.'/../../../../accounts/tests/Helpers/AccountHelper.php';

beforeEach(function () {
    foreach (['accounts', 'sales', 'purchases', 'inventories', 'point-of-sale'] as $plugin) {
        TestBootstrapHelper::ensurePluginInstalled($plugin);
    }

    AccountHelper::actingAsAdmin();
});

it('keeps showing an archived contact on an existing document', function (string $document) {
    $partner = Partner::factory()->create();

    $record = (new $document)->forceFill(['partner_id' => $partner->id]);

    $partner->delete();

    expect($record->partner?->name)->toBe($partner->name);
})->with([
    'invoice or bill'        => Move::class,
    'journal item'           => MoveLine::class,
    'payment'                => Payment::class,
    'sales order'            => SaleOrder::class,
    'purchase order'         => PurchaseOrder::class,
    'purchase agreement'     => Requisition::class,
    'inventory operation'    => Operation::class,
    'point of sale order'    => PointOfSaleOrder::class,
    'point of sale payment'  => PointOfSalePayment::class,
]);

it('does not offer an archived contact on a new document', function (string $page) {
    URL::resolveMissingNamedRoutesUsing(fn () => '#');

    $active = Partner::factory()->create(['name' => 'Picker Active Contact']);

    $archived = Partner::factory()->create(['name' => 'Picker Archived Contact']);

    $archived->delete();

    $options = collect(Livewire\Livewire::test($page)->instance()->form->getFlatFields(withHidden: true))
        ->filter(fn ($field): bool => $field->getName() === 'partner_id')
        ->flatMap(fn ($field): array => array_keys($field->getSearchResults('Picker')));

    expect($options)->toContain($active->id)
        ->not->toContain($archived->id);
})->with([
    'payment' => CreatePayment::class,
    'receipt' => CreateReceipt::class,
]);
