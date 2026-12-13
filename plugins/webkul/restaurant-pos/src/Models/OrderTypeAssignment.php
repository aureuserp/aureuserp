<?php

declare(strict_types=1);

namespace Webkul\RestaurantPos\Models;

use App\Models\EdgeDevice;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Webkul\Support\Models\Company;

class OrderTypeAssignment extends Model
{
    protected $table = 'restaurant_pos_order_type_assignments';

    protected $fillable = [
        'order_number',
        'display_number',
        'shift_public_id',
        'shift_number',
        'source_code',
        'shift_sequence',
        'order_uuid',
        'company_id',
        'order_type_id',
        'terminal_id',
        'edge_device_id',
        'created_by_user_id',
        'source_channel',
        'terminal_code',
        'terminal_name',
        'created_by_user_name',
        'source_created_at',
        'table_id',
        'table_name',
        'covers_count',
        'guest_name',
        'notes',
        'metadata',
    ];

    protected function casts(): array
    {
        return [
            'covers_count'      => 'integer',
            'shift_sequence'    => 'integer',
            'metadata'          => 'array',
            'source_created_at' => 'datetime',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function orderType(): BelongsTo
    {
        return $this->belongsTo(OrderType::class, 'order_type_id');
    }

    public function terminal(): BelongsTo
    {
        return $this->belongsTo(Terminal::class);
    }

    public function edgeDevice(): BelongsTo
    {
        return $this->belongsTo(EdgeDevice::class);
    }

    public function createdByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_user_id');
    }
}
