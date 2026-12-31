<?php

namespace Webkul\Support\Models;

use Exception;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Auth;
use Webkul\Security\Models\User;
use Webkul\Support\Database\Factories\UOMCategoryFactory;

class UOMCategory extends Model
{
    use HasFactory;

    protected $table = 'unit_of_measure_categories';

    protected $fillable = [
        'key',
        'name',
        'creator_id',
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function uoms(): HasMany
    {
        return $this->hasMany(UOM::class, 'category_id');
    }

    protected static function newFactory(): UOMCategoryFactory
    {
        return UOMCategoryFactory::new();
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($uomCategory): void {
            $uomCategory->creator_id ??= Auth::id();
        });

        static::deleting(function (self $uomCategory): void {
            if ($uomCategory->uoms()->withTrashed()->exists()) {
                throw new Exception(__('support::models/uom.category-has-uoms', [
                    'category' => $uomCategory->name,
                ]));
            }
        });
    }
}
