<?php

declare(strict_types=1);

namespace Webkul\RestaurantPos\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderTrackingEvent extends Model
{
    protected $table = 'restaurant_pos_order_tracking_events';

    protected $fillable = ['tracking_id', 'event_id', 'status', 'version', 'occurred_at', 'metadata', 'notified_at', 'provider_message_id', 'notification_error'];

    protected function casts(): array
    {
        return ['occurred_at' => 'datetime', 'notified_at' => 'datetime', 'metadata' => 'array'];
    }

    public function tracking(): BelongsTo
    {
        return $this->belongsTo(OrderTracking::class, 'tracking_id');
    }
}
