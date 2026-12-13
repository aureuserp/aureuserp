<?php

declare(strict_types=1);

namespace Webkul\RestaurantTables\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Webkul\Support\Models\Company;

class WaitlistEntry extends Model
{
    protected $table = 'restaurant_waitlist_entries';

    protected $fillable = [
        'public_id', 'company_id', 'table_id', 'guest_name', 'guest_phone', 'party_size',
        'requested_at', 'estimated_wait_minutes', 'status', 'notes', 'version',
        'notified_at', 'seated_at', 'cancelled_at',
    ];

    protected function casts(): array
    {
        return [
            'requested_at' => 'datetime', 'notified_at' => 'datetime', 'seated_at' => 'datetime',
            'cancelled_at' => 'datetime', 'version' => 'integer', 'party_size' => 'integer',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function table(): BelongsTo
    {
        return $this->belongsTo(RestaurantTable::class, 'table_id');
    }

    protected static function booted(): void
    {
        static::saving(function (WaitlistEntry $entry): void {
            if ($entry->table_id !== null && ! RestaurantTable::query()
                ->whereKey($entry->table_id)
                ->whereHas('floor', fn ($query) => $query->where('company_id', $entry->company_id))
                ->exists()) {
                throw ValidationException::withMessages([
                    'table_id' => __('restaurant-tables::filament.resources.waitlist.validation.table_company'),
                ]);
            }
        });

        static::creating(function (WaitlistEntry $entry): void {
            $entry->public_id ??= (string) Str::uuid();
            $entry->requested_at ??= now();
            $entry->version ??= 1;
        });

        static::updating(function (WaitlistEntry $entry): void {
            $entry->version = (int) $entry->getOriginal('version') + 1;

            if ($entry->isDirty('status')) {
                $timestampField = match ($entry->status) {
                    'notified'             => 'notified_at',
                    'seated'               => 'seated_at',
                    'cancelled', 'no_show' => 'cancelled_at',
                    default                => null,
                };

                if ($timestampField !== null && $entry->{$timestampField} === null) {
                    $entry->{$timestampField} = now();
                }
            }
        });
    }
}
