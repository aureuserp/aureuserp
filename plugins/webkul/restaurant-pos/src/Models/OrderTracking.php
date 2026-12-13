<?php

declare(strict_types=1);

namespace Webkul\RestaurantPos\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Webkul\Support\Models\Company;

class OrderTracking extends Model
{
    protected $table = 'restaurant_pos_order_trackings';

    protected $fillable = [
        'public_id', 'company_id', 'order_type_id', 'order_uuid', 'order_number', 'order_type_code',
        'status', 'version', 'token_hash', 'customer_name', 'customer_phone', 'source_created_at',
        'source_updated_at', 'expires_at', 'last_notified_at', 'metadata',
    ];

    protected function casts(): array
    {
        return [
            'metadata'          => 'array',
            'source_created_at' => 'datetime',
            'source_updated_at' => 'datetime',
            'expires_at'        => 'datetime',
            'last_notified_at'  => 'datetime',
        ];
    }

    public function orderType(): BelongsTo
    {
        return $this->belongsTo(OrderType::class);
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function events(): HasMany
    {
        return $this->hasMany(OrderTrackingEvent::class, 'tracking_id')->orderBy('version');
    }
}
