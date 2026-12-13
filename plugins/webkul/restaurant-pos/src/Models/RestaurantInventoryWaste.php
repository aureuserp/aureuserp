<?php

declare(strict_types=1);

namespace Webkul\RestaurantPos\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Webkul\Product\Models\Product;

class RestaurantInventoryWaste extends Model
{
    protected $table = 'restaurant_pos_inventory_wastes';

    protected $fillable = [
        'company_id',
        'product_id',
        'quantity',
        'reason',
        'cost_amount',
        'logged_by',
        'approved_by',
        'reference',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'quantity'    => 'decimal:4',
            'cost_amount' => 'decimal:4',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
