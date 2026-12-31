<?php

use Webkul\Partner\Models\Partner;

require_once __DIR__.'/../../../../support/tests/Helpers/TestBootstrapHelper.php';
require_once __DIR__.'/../../Helpers/InventoryHelper.php';

beforeEach(function () {
    TestBootstrapHelper::ensurePluginInstalled('inventories');

    InventoryHelper::actingAsAdmin();

    $this->warehouse = InventoryHelper::warehouse();
    $this->product = InventoryHelper::product();
});

it('headings the party of a delivery picking operations print as the delivery address', function () {
    $delivery = InventoryHelper::operation($this->warehouse->outType, [[$this->product, 1]]);
    $delivery->update(['partner_id' => Partner::factory()->create()->id]);

    $html = view('inventories::filament.clusters.operations.actions.print-picking-operations', [
        'records' => [$delivery],
    ])->render();

    expect($html)
        ->toContain(__('inventories::app.documents.delivery-address'))
        ->not->toContain(__('inventories::app.documents.vendor-address'));
});

it('keeps the vendor address heading on a receipt picking operations print', function () {
    $receipt = InventoryHelper::receipt($this->warehouse, [[$this->product, 1]]);
    $receipt->update(['partner_id' => Partner::factory()->create()->id]);

    $html = view('inventories::filament.clusters.operations.actions.print-picking-operations', [
        'records' => [$receipt],
    ])->render();

    expect($html)->toContain(__('inventories::app.documents.vendor-address'));
});
