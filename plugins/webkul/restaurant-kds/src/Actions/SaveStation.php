<?php

namespace Webkul\RestaurantKds\Actions;

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Webkul\RestaurantKds\Models\Station;

class SaveStation
{
    public function execute(array $attributes, ?Station $station = null): Station
    {
        return DB::transaction(function () use ($attributes, $station): Station {
            $station ??= new Station;
            $rules = Arr::pull($attributes, 'routing_rules');

            $station->fill($attributes)->save();

            $this->ensureExclusiveRouting($station, $rules);

            $ids = [];

            foreach ($rules as $ruleData) {
                $id = Arr::pull($ruleData, 'id');
                $rule = $id ? $station->routingRules()->findOrFail($id) : $station->routingRules()->make();

                $rule->fill($ruleData)->save();
                $ids[] = $rule->getKey();
            }

            $station->routingRules()->whereNotIn('id', $ids)->delete();

            return $station->refresh()->load('routingRules');
        });
    }

    /** @param array<int, array<string, mixed>> $rules */
    public function ensureExclusiveRouting(Station $station, array $rules): void
    {
        if ($station->display_mode === 'expo') {
            return;
        }

        $productIds = collect($rules)->pluck('product_id')->filter()->map(fn ($id): int => (int) $id)->unique();
        $categoryIds = collect($rules)->pluck('product_category_id')->filter()->map(fn ($id): int => (int) $id)->unique();

        $otherRules = DB::table('restaurant_kds_routing_rules')
            ->join('restaurant_kds_stations', 'restaurant_kds_stations.id', '=', 'restaurant_kds_routing_rules.station_id')
            ->where('restaurant_kds_stations.profile_id', $station->profile_id)
            ->where('restaurant_kds_stations.display_mode', '!=', 'expo')
            ->where('restaurant_kds_stations.id', '!=', $station->getKey())
            ->where('restaurant_kds_routing_rules.is_active', true)
            ->get([
                'restaurant_kds_routing_rules.product_id',
                'restaurant_kds_routing_rules.product_category_id',
                'restaurant_kds_stations.name as station_name',
            ]);

        foreach ($otherRules as $otherRule) {
            $hasDirectConflict = ($otherRule->product_id && $productIds->contains((int) $otherRule->product_id))
                || ($otherRule->product_category_id && $categoryIds->contains((int) $otherRule->product_category_id));

            $hasCategoryConflict = $otherRule->product_category_id
                && DB::table('products_products')
                    ->whereIn('id', $productIds)
                    ->where('category_id', $otherRule->product_category_id)
                    ->exists();

            $hasProductConflict = $otherRule->product_id
                && DB::table('products_products')
                    ->where('id', $otherRule->product_id)
                    ->whereIn('category_id', $categoryIds)
                    ->exists();

            if ($hasDirectConflict || $hasCategoryConflict || $hasProductConflict) {
                throw ValidationException::withMessages([
                    'routing_rules' => "The selected product or category is already routed to station [{$otherRule->station_name}].",
                ]);
            }
        }
    }
}
