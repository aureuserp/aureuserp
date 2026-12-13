<?php

declare(strict_types=1);

namespace Webkul\RestaurantPos\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Webkul\Product\Models\Product;
use Webkul\Support\Models\Company;
use Webkul\Support\Models\UOM;

class RestaurantRecipe extends Model
{
    protected $table = 'restaurant_pos_recipes';

    protected $fillable = [
        'company_id',
        'product_id',
        'code',
        'name',
        'type',
        'yield_quantity',
        'uom_id',
        'estimated_cost',
        'is_active',
        'instructions',
    ];

    protected function casts(): array
    {
        return [
            'yield_quantity' => 'decimal:4',
            'estimated_cost' => 'decimal:4',
            'is_active'      => 'boolean',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function uom(): BelongsTo
    {
        return $this->belongsTo(UOM::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(RestaurantRecipeItem::class, 'recipe_id');
    }
}
