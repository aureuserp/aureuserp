<?php

declare(strict_types=1);

namespace Webkul\RestaurantPos\Actions;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Webkul\Inventory\Models\Warehouse;
use Webkul\RestaurantPos\Models\RestaurantInventoryConsumption;
use Webkul\RestaurantPos\Models\RestaurantInventoryWaste;
use Webkul\RestaurantPos\Models\RestaurantRecipe;

class ProcessInventoryConsumption
{
    /**
     * Process order inventory consumption or reversal idempotently
     */
    public function execute(string $eventType, array $payload, ?int $companyId = null): array
    {
        $orderNumber = $payload['order_number'] ?? null;
        if (! $orderNumber) {
            return [];
        }

        $reference = 'POS-'.$orderNumber;

        if ($eventType === 'sale_order.refunded') {
            return $this->processReversal($orderNumber, $reference, $companyId);
        }

        return $this->processConsumption($orderNumber, $reference, $payload, $companyId);
    }

    /**
     * Consume raw ingredients or direct products for an order
     */
    private function processConsumption(string $orderNumber, string $reference, array $payload, ?int $companyId): array
    {
        if (! Schema::hasTable('restaurant_pos_inventory_consumptions')) {
            return [];
        }

        // Idempotency: If already consumed for this reference, return existing without re-deducting
        $existing = RestaurantInventoryConsumption::query()
            ->where('reference', $reference)
            ->get();

        if ($existing->isNotEmpty()) {
            return $existing->toArray();
        }

        $items = $payload['items'] ?? [];
        $consumedResults = [];

        foreach ($items as $item) {
            $productId = (int) ($item['product_id'] ?? $item['item_id'] ?? 0);
            $qtySold = (float) ($item['quantity'] ?? 1);

            if ($productId <= 0 || $qtySold <= 0) {
                continue;
            }

            // Check if product has a recipe
            $recipe = null;
            if (Schema::hasTable('restaurant_pos_recipes')) {
                $recipe = RestaurantRecipe::query()
                    ->where('product_id', $productId)
                    ->where('is_active', true)
                    ->with('items')
                    ->first();
            }

            if ($recipe && $recipe->items->isNotEmpty()) {
                // Deduct each raw ingredient based on recipe yield & waste
                $yield = (float) ($recipe->yield_quantity > 0 ? $recipe->yield_quantity : 1.0);

                foreach ($recipe->items as $recipeItem) {
                    $rawProductId = $recipeItem->raw_product_id;
                    $wasteMultiplier = 1.0 + ((float) $recipeItem->waste_percent / 100.0);
                    $consumedQty = ($qtySold / $yield) * (float) $recipeItem->quantity * $wasteMultiplier;
                    $unitCost = (float) $recipeItem->unit_cost;
                    $totalCost = $consumedQty * $unitCost;

                    $record = RestaurantInventoryConsumption::query()->updateOrCreate(
                        [
                            'reference'      => $reference,
                            'raw_product_id' => $rawProductId,
                        ],
                        [
                            'company_id'        => $companyId,
                            'order_number'      => $orderNumber,
                            'product_id'        => $productId,
                            'quantity_consumed' => $consumedQty,
                            'unit_cost'         => $unitCost,
                            'total_cost'        => $totalCost,
                            'state'             => 'consumed',
                        ]
                    );

                    $this->adjustStockQuantity($rawProductId, -$consumedQty, $companyId);
                    $consumedResults[] = $record;
                }
            } else {
                // Direct product consumption (no recipe attached)
                $unitCost = (float) ($item['unit_price'] ?? 0);
                $totalCost = $qtySold * $unitCost;

                $record = RestaurantInventoryConsumption::query()->updateOrCreate(
                    [
                        'reference'      => $reference,
                        'raw_product_id' => $productId,
                    ],
                    [
                        'company_id'        => $companyId,
                        'order_number'      => $orderNumber,
                        'product_id'        => $productId,
                        'quantity_consumed' => $qtySold,
                        'unit_cost'         => $unitCost,
                        'total_cost'        => $totalCost,
                        'state'             => 'consumed',
                    ]
                );

                $this->adjustStockQuantity($productId, -$qtySold, $companyId);
                $consumedResults[] = $record;
            }
        }

        return $consumedResults;
    }

    /**
     * Reverse consumption upon order refund
     */
    private function processReversal(string $orderNumber, string $reference, ?int $companyId): array
    {
        if (! Schema::hasTable('restaurant_pos_inventory_consumptions')) {
            return [];
        }

        $consumptions = RestaurantInventoryConsumption::query()
            ->where('reference', $reference)
            ->where('state', 'consumed')
            ->get();

        $reversed = [];
        foreach ($consumptions as $consumption) {
            $consumption->update(['state' => 'reversed']);
            $this->adjustStockQuantity((int) $consumption->raw_product_id, (float) $consumption->quantity_consumed, $companyId);
            $reversed[] = $consumption;
        }

        return $reversed;
    }

    /**
     * Process waste/scrap logging from POS/Kitchen
     */
    public function logWaste(array $payload, ?int $companyId = null): ?RestaurantInventoryWaste
    {
        if (! Schema::hasTable('restaurant_pos_inventory_wastes')) {
            return null;
        }

        $productId = (int) ($payload['product_id'] ?? 0);
        $quantity = (float) ($payload['quantity'] ?? 0);
        $reference = $payload['reference'] ?? 'WASTE-'.now()->format('YmdHis').'-'.$productId;

        if ($productId <= 0 || $quantity <= 0) {
            return null;
        }

        // Idempotent check
        $existing = RestaurantInventoryWaste::query()->where('reference', $reference)->first();
        if ($existing) {
            return $existing;
        }

        $costAmount = (float) ($payload['cost_amount'] ?? 0);

        $waste = RestaurantInventoryWaste::query()->create([
            'company_id'  => $companyId,
            'product_id'  => $productId,
            'quantity'    => $quantity,
            'reason'      => $payload['reason'] ?? 'expired',
            'cost_amount' => $costAmount,
            'logged_by'   => $payload['logged_by'] ?? 'Cashier',
            'approved_by' => $payload['approved_by'] ?? null,
            'reference'   => $reference,
            'notes'       => $payload['notes'] ?? null,
        ]);

        $this->adjustStockQuantity($productId, -$quantity, $companyId);

        return $waste;
    }

    /**
     * Adjust physical inventory quantities if inventories_product_quantities table exists
     */
    private function adjustStockQuantity(int $productId, float $quantityDelta, ?int $companyId): void
    {
        if (! Schema::hasTable('inventories_product_quantities')) {
            return;
        }

        $locationId = Warehouse::query()->where('company_id', $companyId)
            ->whereNotNull('lot_stock_location_id')->orderBy('id')->value('lot_stock_location_id');

        if ($locationId === null) {
            throw new \RuntimeException('No stock location configured for the POS company.');
        }

        $stock = DB::table('inventories_product_quantities')
            ->where('product_id', $productId)
            ->where('company_id', $companyId)
            ->where('location_id', $locationId)
            ->whereNull('lot_id')
            ->whereNull('package_id')
            ->first();

        if ($stock) {
            DB::table('inventories_product_quantities')
                ->where('id', $stock->id)
                ->increment('quantity', $quantityDelta);
        } else {
            DB::table('inventories_product_quantities')->insert([
                'product_id'   => $productId,
                'quantity'     => $quantityDelta,
                'company_id'   => $companyId,
                'location_id'  => $locationId,
                'created_at'   => now(),
                'updated_at'   => now(),
            ]);
        }
    }
}
