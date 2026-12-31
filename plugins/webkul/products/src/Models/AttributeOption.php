<?php

namespace Webkul\Product\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;
use Spatie\EloquentSortable\Sortable;
use Spatie\EloquentSortable\SortableTrait;
use Webkul\Product\Database\Factories\AttributeOptionFactory;
use Webkul\Product\Exceptions\VariantInUseException;
use Webkul\Product\Support\VariantUsage;
use Webkul\Security\Models\User;

class AttributeOption extends Model implements Sortable
{
    use HasFactory, SortableTrait;

    protected $table = 'products_attribute_options';

    protected $fillable = [
        'name',
        'color',
        'extra_price',
        'sort',
        'attribute_id',
        'creator_id',
    ];

    public $sortable = [
        'order_column_name'  => 'sort',
        'sort_when_creating' => true,
    ];

    public function attribute(): BelongsTo
    {
        return $this->belongsTo(Attribute::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    protected static function newFactory(): AttributeOptionFactory
    {
        return AttributeOptionFactory::new();
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($attributeOption): void {
            $attributeOption->creator_id ??= Auth::id();
        });

        static::deleting(function (self $attributeOption): void {
            if (VariantUsage::optionsHaveVariantsInUse([$attributeOption->getKey()])) {
                throw VariantInUseException::make('values');
            }
        });
    }
}
