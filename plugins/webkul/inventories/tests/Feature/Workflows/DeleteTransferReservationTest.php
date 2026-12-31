<?php

use Webkul\Inventory\Enums\MoveState;
use Webkul\Inventory\Facades\Inventory;

require_once __DIR__.'/../../../../support/tests/Helpers/TestBootstrapHelper.php';
require_once __DIR__.'/../../Helpers/InventoryHelper.php';

beforeEach(function (): void {
    TestBootstrapHelper::ensurePluginInstalled('inventories');

    InventoryHelper::actingAsAdmin();

    $this->warehouse = InventoryHelper::warehouse();
    $this->product = InventoryHelper::product();
    $this->stock = $this->warehouse->lotStockLocation;

    InventoryHelper::stockUp($this->product, $this->stock, 15);

    $this->delivery = InventoryHelper::delivery($this->warehouse, [[$this->product, 5]]);

    Inventory::confirmTransfer($this->delivery);

    $this->delivery->refresh();
});

it('releases the reserved stock when a ready delivery is deleted', function (): void {
    $move = $this->delivery->moves->first();

    expect(InventoryHelper::reserved($this->product, $this->stock))->toBe(5.0);

    $this->delivery->delete();

    expect(InventoryHelper::reserved($this->product, $this->stock))->toBe(0.0)
        ->and($move->refresh()->state)->toBe(MoveState::CANCELED)
        ->and($move->lines()->count())->toBe(0);
});

it('releases the reserved stock when a picked delivery is deleted', function (): void {
    $this->delivery->moves->first()->update(['is_picked' => true]);

    $this->delivery->refresh()->delete();

    expect(InventoryHelper::reserved($this->product, $this->stock))->toBe(0.0);
});
