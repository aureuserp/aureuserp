<?php

use Webkul\Inventory\Enums\MoveState;
use Webkul\Inventory\Enums\ScrapState;
use Webkul\Inventory\Facades\Inventory;
use Webkul\Inventory\Models\Move;

require_once __DIR__.'/../../../../support/tests/Helpers/TestBootstrapHelper.php';
require_once __DIR__.'/../../Helpers/InventoryHelper.php';

beforeEach(function () {
    TestBootstrapHelper::ensurePluginInstalled('inventories');

    InventoryHelper::actingAsAdmin();

    $this->warehouse = InventoryHelper::warehouse();
    $this->product = InventoryHelper::product();
    $this->stock = $this->warehouse->lotStockLocation;
    $this->scrapLocation = InventoryHelper::scrapLocation();
});

it('moves the scrapped quantity out of stock into the scrap location on validate', function () {
    InventoryHelper::stockUp($this->product, $this->stock, 10);

    $scrap = InventoryHelper::scrap($this->product, $this->stock, $this->scrapLocation, 3);

    $scrap->validate();

    expect($scrap->refresh()->state)->toBe(ScrapState::DONE)
        ->and(InventoryHelper::onHand($this->product, $this->stock))->toBe(7.0)
        ->and(InventoryHelper::onHand($this->product, $this->scrapLocation))->toBe(3.0);
});

it('refuses to validate a scrap when the source has insufficient quantity', function () {
    InventoryHelper::stockUp($this->product, $this->stock, 2);

    $scrap = InventoryHelper::scrap($this->product, $this->stock, $this->scrapLocation, 5);

    expect($scrap->validate())->toBeFalse()
        ->and($scrap->refresh()->state)->toBe(ScrapState::DRAFT)
        ->and(InventoryHelper::onHand($this->product, $this->stock))->toBe(2.0);
});

it('records an inventory move for the scrap', function () {
    InventoryHelper::stockUp($this->product, $this->stock, 10);

    $scrap = InventoryHelper::scrap($this->product, $this->stock, $this->scrapLocation, 3);

    $scrap->validate();

    expect(Move::query()->where('scrap_id', $scrap->id)->exists())->toBeTrue();
});

it('scraps reserved stock and releases the reservation it no longer covers', function () {
    InventoryHelper::stockUp($this->product, $this->stock, 36);

    $delivery = InventoryHelper::delivery($this->warehouse, [[$this->product, 30]]);

    Inventory::confirmTransfer($delivery);

    expect(InventoryHelper::reserved($this->product, $this->stock))->toBe(30.0);

    $scrap = InventoryHelper::scrap($this->product, $this->stock, $this->scrapLocation, 12);

    expect($scrap->validate())->toBeTrue()
        ->and(InventoryHelper::onHand($this->product, $this->stock))->toBe(24.0)
        ->and(InventoryHelper::reserved($this->product, $this->stock))->toBe(24.0)
        ->and($delivery->refresh()->moves->first()->state)->toBe(MoveState::PARTIALLY_ASSIGNED);
});

it('reports the delivery whose reservation the scrap released', function () {
    InventoryHelper::stockUp($this->product, $this->stock, 36);

    $delivery = InventoryHelper::delivery($this->warehouse, [[$this->product, 30]]);

    Inventory::confirmTransfer($delivery);

    $scrap = InventoryHelper::scrap($this->product, $this->stock, $this->scrapLocation, 12);

    $scrap->validate();

    expect($scrap->releasedReservations)->toBe([
        'quantity'   => 6.0,
        'uom'        => $this->product->uom->name,
        'operations' => $delivery->refresh()->name,
    ]);
});

it('reports nothing when the scrap leaves every reservation intact', function () {
    InventoryHelper::stockUp($this->product, $this->stock, 36);

    $delivery = InventoryHelper::delivery($this->warehouse, [[$this->product, 20]]);

    Inventory::confirmTransfer($delivery);

    $scrap = InventoryHelper::scrap($this->product, $this->stock, $this->scrapLocation, 12);

    $scrap->validate();

    expect($scrap->releasedReservations)->toBe([]);
});

it('reports nothing when the over-reserved stock belongs to a picked line', function () {
    InventoryHelper::stockUp($this->product, $this->stock, 36);

    $delivery = InventoryHelper::delivery($this->warehouse, [[$this->product, 30]]);

    Inventory::confirmTransfer($delivery);

    $delivery->moveLines()->update(['is_picked' => true]);

    $scrap = InventoryHelper::scrap($this->product, $this->stock, $this->scrapLocation, 12);

    $scrap->validate();

    expect($scrap->releasedReservations)->toBe([]);
});
