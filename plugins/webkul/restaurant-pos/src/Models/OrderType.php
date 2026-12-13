<?php

declare(strict_types=1);

namespace Webkul\RestaurantPos\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Webkul\Support\Models\Company;

class OrderType extends Model
{
    protected $table = 'restaurant_pos_order_types';

    protected $fillable = [
        'company_id',
        'code',
        'name',
        'name_ar',
        'name_en',
        'is_active',
        'customer_tracking_enabled',
        'customer_whatsapp_enabled',
        'customer_notification_statuses',
        'requires_table',
        'requires_customer',
        'requires_delivery_address',
        'sort_order',
        'color',
        'icon',
    ];

    protected static function booted(): void
    {
        static::saving(function (self $orderType): void {
            $orderType->name ??= $orderType->name_ar ?? $orderType->name_en ?? $orderType->code;
        });
    }

    protected function casts(): array
    {
        return [
            'is_active'                      => 'boolean',
            'customer_tracking_enabled'      => 'boolean',
            'customer_whatsapp_enabled'      => 'boolean',
            'customer_notification_statuses' => 'array',
            'requires_table'                 => 'boolean',
            'requires_customer'              => 'boolean',
            'requires_delivery_address'      => 'boolean',
            'sort_order'                     => 'integer',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(OrderTypeAssignment::class, 'order_type_id');
    }
}
