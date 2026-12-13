<?php

namespace Webkul\RestaurantKds\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Webkul\Product\Models\Category;
use Webkul\Product\Models\Product;
use Webkul\RestaurantKds\Actions\SaveStation;

class RoutingRule extends Model
{
    protected $table = 'restaurant_kds_routing_rules';

    protected $guarded = [];

    protected static function booted(): void
    {
        static::saving(function (RoutingRule $routingRule): void {
            $station = $routingRule->station()->firstOrFail();
            $rules = $station->routingRules()
                ->whereKeyNot($routingRule->getKey())
                ->get()
                ->map(fn (RoutingRule $rule): array => $rule->only([
                    'product_id',
                    'product_category_id',
                    'order_type',
                    'priority',
                    'is_active',
                ]))
                ->push($routingRule->only([
                    'product_id',
                    'product_category_id',
                    'order_type',
                    'priority',
                    'is_active',
                ]))
                ->all();

            app(SaveStation::class)
                ->ensureExclusiveRouting($station, $rules);
        });
    }

    protected function casts(): array
    {
        return ['is_active'=>'boolean'];
    }

    public function station(): BelongsTo
    {
        return $this->belongsTo(Station::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function productCategory(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'product_category_id');
    }
}
