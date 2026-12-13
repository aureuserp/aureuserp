<?php

declare(strict_types=1);

namespace Webkul\RestaurantPos\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Webkul\Product\Models\Product;
use Webkul\Support\Models\UOM;

class RestaurantRecipeItem extends Model
{
    protected $table = 'restaurant_pos_recipe_items';

    protected $fillable = [
        'recipe_id',
        'raw_product_id',
        'quantity',
        'uom_id',
        'waste_percent',
        'unit_cost',
        'is_optional',
    ];

    protected function casts(): array
    {
        return [
            'quantity'      => 'decimal:4',
            'waste_percent' => 'decimal:2',
            'unit_cost'     => 'decimal:4',
            'is_optional'   => 'boolean',
        ];
    }

    public function recipe(): BelongsTo
    {
        return $this->belongsTo(RestaurantRecipe::class, 'recipe_id');
    }

    public function rawProduct(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'raw_product_id');
    }

    public function uom(): BelongsTo
    {
        return $this->belongsTo(UOM::class);
    }
}
