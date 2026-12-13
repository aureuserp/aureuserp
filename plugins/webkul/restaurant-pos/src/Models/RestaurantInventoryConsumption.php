<?php

declare(strict_types=1);

namespace Webkul\RestaurantPos\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Webkul\Product\Models\Product;

class RestaurantInventoryConsumption extends Model
{
    protected $table = 'restaurant_pos_inventory_consumptions';

    protected $fillable = [
        'company_id',
        'order_number',
        'reference',
        'product_id',
        'raw_product_id',
        'quantity_consumed',
        'unit_cost',
        'total_cost',
        'state',
    ];

    protected function casts(): array
    {
        return [
            'quantity_consumed'  => 'decimal:4',
            'unit_cost'          => 'decimal:4',
            'total_cost'         => 'decimal:4',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function rawProduct(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'raw_product_id');
    }
}
