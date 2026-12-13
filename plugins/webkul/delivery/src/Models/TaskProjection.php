<?php

namespace Webkul\Delivery\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Webkul\Support\Models\Company;

class TaskProjection extends Model
{
    protected $table = 'delivery_task_projections';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'payload'           => 'array',
            'delivery_fee'      => 'decimal:4',
            'cod_amount'        => 'decimal:4',
            'source_updated_at' => 'datetime',
            'last_synced_at'    => 'datetime',
            'assigned_at'       => 'datetime',
            'dispatched_at'     => 'datetime',
            'delivered_at'      => 'datetime',
            'failed_at'         => 'datetime',
            'cancelled_at'      => 'datetime',
            'cod_settled_at'    => 'datetime',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function zone(): BelongsTo
    {
        return $this->belongsTo(Zone::class);
    }

    public function driver(): BelongsTo
    {
        return $this->belongsTo(Driver::class);
    }

    public function run(): BelongsTo
    {
        return $this->belongsTo(DeliveryRun::class, 'run_id');
    }
}
