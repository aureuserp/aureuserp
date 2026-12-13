<?php

declare(strict_types=1);

namespace Webkul\RestaurantPos\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Webkul\Support\Models\Company;

class ScheduledOrder extends Model
{
    protected $table = 'restaurant_pos_scheduled_orders';

    protected $fillable = ['company_id', 'profile_id', 'order_type_id', 'source_channel', 'customer_name', 'customer_phone', 'table_id', 'table_name', 'covers_count', 'scheduled_at', 'release_at', 'status', 'payload', 'total', 'version', 'edge_order_id', 'rejection_reason', 'released_at', 'acknowledged_at', 'cancelled_at'];

    protected static function booted(): void
    {
        static::creating(function (self $order): void {
            $order->public_id ??= (string) Str::uuid();
            $order->version = max(1, (int) $order->version);
        });

        static::saving(function (self $order): void {
            $orderTypeCompanyId = $order->orderType()->value('company_id');
            if ($orderTypeCompanyId !== null && (int) $orderTypeCompanyId !== (int) $order->company_id) {
                throw ValidationException::withMessages(['order_type_id' => __('restaurant-pos::filament.scheduled_orders.validation.order_type_company')]);
            }
        });
    }

    protected function casts(): array
    {
        return ['payload' => 'array', 'total' => 'decimal:4', 'version' => 'integer', 'covers_count' => 'integer', 'scheduled_at' => 'datetime', 'release_at' => 'datetime', 'released_at' => 'datetime', 'acknowledged_at' => 'datetime', 'cancelled_at' => 'datetime'];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function profile(): BelongsTo
    {
        return $this->belongsTo(Profile::class);
    }

    public function orderType(): BelongsTo
    {
        return $this->belongsTo(OrderType::class);
    }

    public function reminders(): HasMany
    {
        return $this->hasMany(ScheduledOrderReminder::class);
    }
}
