<?php

namespace Webkul\RestaurantTables\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class RestaurantTable extends Model
{
    protected $table = 'restaurant_tables';

    protected $guarded = [];

    protected function casts(): array
    {
        return ['position' => 'array', 'is_active' => 'boolean'];
    }

    protected static function booted(): void
    {
        static::creating(function (RestaurantTable $table): void {
            $table->locator ??= (string) Str::uuid();
            $table->code ??= self::generateCode();
        });
    }

    private static function generateCode(): string
    {
        do {
            $code = 'TBL-'.Str::upper(Str::random(10));
        } while (self::query()->where('code', $code)->exists());

        return $code;
    }

    public function floor(): BelongsTo
    {
        return $this->belongsTo(Floor::class);
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class, 'table_id');
    }
}
