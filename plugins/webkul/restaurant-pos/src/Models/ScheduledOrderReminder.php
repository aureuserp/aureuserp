<?php

declare(strict_types=1);

namespace Webkul\RestaurantPos\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ScheduledOrderReminder extends Model
{
    protected $table = 'restaurant_pos_scheduled_order_reminders';

    protected $fillable = ['scheduled_order_id', 'channel', 'remind_at', 'status', 'attempts', 'claimed_at', 'sent_at', 'last_error', 'provider_message_id'];

    protected function casts(): array
    {
        return ['attempts' => 'integer', 'remind_at' => 'datetime', 'claimed_at' => 'datetime', 'sent_at' => 'datetime'];
    }

    public function scheduledOrder(): BelongsTo
    {
        return $this->belongsTo(ScheduledOrder::class);
    }
}
