<?php

declare(strict_types=1);

namespace Webkul\RestaurantPos\Actions;

use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Webkul\Inventory\Enums\ScrapState;
use Webkul\Inventory\Models\Location;
use Webkul\Inventory\Models\Product;
use Webkul\Inventory\Models\Scrap;
use Webkul\RestaurantPos\Models\RestaurantInventoryWaste;

class RecordInventoryWaste
{
    /** @param array<string, mixed> $attributes */
    public function execute(array $attributes): RestaurantInventoryWaste
    {
        return DB::transaction(function () use ($attributes): RestaurantInventoryWaste {
            $product = Product::query()->findOrFail($attributes['product_id']);
            $source = Location::query()->findOrFail($attributes['source_location_id']);
            $destination = Location::query()->where('is_scrap', true)->findOrFail($attributes['destination_location_id']);
            $companyId = (int) $attributes['company_id'];

            if ((int) $source->company_id !== $companyId || (int) $destination->company_id !== $companyId) {
                throw ValidationException::withMessages([
                    'company_id' => __('restaurant-pos::filament.waste.validation.location_company'),
                ]);
            }

            $scrap = Scrap::query()->create([
                'origin'                  => __('restaurant-pos::filament.waste.origin'),
                'state'                   => ScrapState::DRAFT,
                'qty'                     => $attributes['quantity'],
                'product_id'              => $product->getKey(),
                'uom_id'                  => $attributes['uom_id'] ?? $product->uom_id,
                'source_location_id'      => $source->getKey(),
                'destination_location_id' => $destination->getKey(),
                'company_id'              => $companyId,
            ]);

            if (! $scrap->validate()) {
                throw ValidationException::withMessages([
                    'quantity' => __('restaurant-pos::filament.waste.validation.insufficient_stock'),
                ]);
            }

            return RestaurantInventoryWaste::query()->create([
                'company_id' => $companyId,
                'product_id' => $product->getKey(),
                'quantity'   => $attributes['quantity'],
                'reason'     => $attributes['reason'],
                'cost_amount'=> $attributes['cost_amount'] ?? 0,
                'logged_by'  => $attributes['logged_by'] ?? auth()->user()?->name,
                'approved_by'=> $attributes['approved_by'] ?? null,
                'reference'  => $scrap->name,
                'notes'      => $attributes['notes'] ?? null,
            ]);
        });
    }
}
