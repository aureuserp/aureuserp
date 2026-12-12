<?php

use Webkul\Inventory\Enums\MoveState;
use Webkul\Inventory\Facades\Inventory;

require_once __DIR__.'/../../../../support/tests/Helpers/TestBootstrapHelper.php';
require_once __DIR__.'/../../Helpers/InventoryHelper.php';

beforeEach(function () {
    TestBootstrapHelper::ensurePluginInstalled('inventories');

    InventoryHelper::actingAsAdmin();

    $this->warehouse = InventoryHelper::warehouse();
    $this->product = InventoryHelper::product();
    $this->stock = $this->warehouse->lotStockLocation;
});

it('releases the excess reservation when a count drops on hand below the reserved quantity', function () {
    InventoryHelper::stockUp($this->product, $this->stock, 21);

    $operation = InventoryHelper::delivery($this->warehouse, [[$this->product, 21]]);

    Inventory::confirmTransfer($operation);

    expect(InventoryHelper::reserved($this->product, $this->stock))->toBe(21.0);

    InventoryHelper::applyInventoryAdjustment(InventoryHelper::quantOf($this->product, $this->stock), 10);

    $move = $operation->refresh()->moves->first()->refresh();

    expect($move->state)->toBe(MoveState::PARTIALLY_ASSIGNED)
        ->and((float) $move->quantity)->toBe(10.0);

    expect(InventoryHelper::onHand($this->product, $this->stock))->toBe(10.0)
        ->and(InventoryHelper::reserved($this->product, $this->stock))->toBe(10.0);
});

it('drops the move back to confirmed when the count removes every available unit', function () {
    InventoryHelper::stockUp($this->product, $this->stock, 10);

    $operation = InventoryHelper::delivery($this->warehouse, [[$this->product, 10]]);

    Inventory::confirmTransfer($operation);

    InventoryHelper::applyInventoryAdjustment(InventoryHelper::quantOf($this->product, $this->stock), 0);

    $move = $operation->refresh()->moves->first()->refresh();

    expect($move->state)->toBe(MoveState::CONFIRMED)
        ->and((float) $move->quantity)->toBe(0.0)
        ->and($move->lines)->toHaveCount(0);

    expect(InventoryHelper::reserved($this->product, $this->stock))->toBe(0.0);
});

it('leaves the reservation untouched when the count stays at or above the reserved quantity', function () {
    InventoryHelper::stockUp($this->product, $this->stock, 20);

    $operation = InventoryHelper::delivery($this->warehouse, [[$this->product, 10]]);

    Inventory::confirmTransfer($operation);

    InventoryHelper::applyInventoryAdjustment(InventoryHelper::quantOf($this->product, $this->stock), 15);

    $move = $operation->refresh()->moves->first()->refresh();

    expect($move->state)->toBe(MoveState::ASSIGNED)
        ->and((float) $move->quantity)->toBe(10.0);

    expect(InventoryHelper::onHand($this->product, $this->stock))->toBe(15.0)
        ->and(InventoryHelper::reserved($this->product, $this->stock))->toBe(10.0);
});

it('leaves the reservation untouched when the count raises the on hand quantity', function () {
    InventoryHelper::stockUp($this->product, $this->stock, 10);

    $operation = InventoryHelper::delivery($this->warehouse, [[$this->product, 10]]);

    Inventory::confirmTransfer($operation);

    InventoryHelper::applyInventoryAdjustment(InventoryHelper::quantOf($this->product, $this->stock), 20);

    $move = $operation->refresh()->moves->first()->refresh();

    expect($move->state)->toBe(MoveState::ASSIGNED)
        ->and((float) $move->quantity)->toBe(10.0);

    expect(InventoryHelper::reserved($this->product, $this->stock))->toBe(10.0);
});

it('rebalances the reservation across two deliveries when the count drops below the total reserved', function () {
    InventoryHelper::stockUp($this->product, $this->stock, 20);

    $first = InventoryHelper::delivery($this->warehouse, [[$this->product, 10]]);

    Inventory::confirmTransfer($first);

    $second = InventoryHelper::delivery($this->warehouse, [[$this->product, 10]]);

    Inventory::confirmTransfer($second);

    expect(InventoryHelper::reserved($this->product, $this->stock))->toBe(20.0);

    InventoryHelper::applyInventoryAdjustment(InventoryHelper::quantOf($this->product, $this->stock), 12);

    $firstMove = $first->refresh()->moves->first()->refresh();
    $secondMove = $second->refresh()->moves->first()->refresh();

    expect((float) $firstMove->quantity + (float) $secondMove->quantity)->toBe(12.0)
        ->and([$firstMove->state, $secondMove->state])->toContain(MoveState::PARTIALLY_ASSIGNED);

    expect(InventoryHelper::reserved($this->product, $this->stock))->toBe(12.0);
});

it('caps the total reservation at the counted on hand when two operations draw from abundant stock', function () {
    InventoryHelper::stockUp($this->product, $this->stock, 106);

    $first = InventoryHelper::delivery($this->warehouse, [[$this->product, 20]]);

    Inventory::confirmTransfer($first);

    $second = InventoryHelper::delivery($this->warehouse, [[$this->product, 5]]);

    Inventory::confirmTransfer($second);

    expect(InventoryHelper::reserved($this->product, $this->stock))->toBe(25.0);

    InventoryHelper::applyInventoryAdjustment(InventoryHelper::quantOf($this->product, $this->stock), 10);

    $firstMove = $first->refresh()->moves->first()->refresh();
    $secondMove = $second->refresh()->moves->first()->refresh();

    expect((float) $firstMove->quantity + (float) $secondMove->quantity)->toBe(10.0)
        ->and((float) $firstMove->quantity)->toBeLessThanOrEqual(10.0)
        ->and((float) $secondMove->quantity)->toBeLessThanOrEqual(10.0);

    expect(InventoryHelper::onHand($this->product, $this->stock))->toBe(10.0)
        ->and(InventoryHelper::reserved($this->product, $this->stock))->toBe(10.0);
});

it('releases the excess reservation for lot tracked stock when the count drops below reserved', function () {
    InventoryHelper::trackLots($this->warehouse->outType);

    $product = InventoryHelper::lotTrackedProduct();
    $lot = InventoryHelper::lot($product, 'LOT-A');

    InventoryHelper::stockUp($product, $this->stock, 10, $lot->id);

    $operation = InventoryHelper::delivery($this->warehouse, [[$product, 10]]);

    Inventory::confirmTransfer($operation);

    expect(InventoryHelper::reserved($product, $this->stock))->toBe(10.0);

    InventoryHelper::applyInventoryAdjustment(InventoryHelper::quantOf($product, $this->stock, $lot->id), 4);

    $move = $operation->refresh()->moves->first()->refresh();

    expect($move->state)->toBe(MoveState::PARTIALLY_ASSIGNED)
        ->and((float) $move->quantity)->toBe(4.0);

    expect(InventoryHelper::reserved($product, $this->stock))->toBe(4.0);
});
