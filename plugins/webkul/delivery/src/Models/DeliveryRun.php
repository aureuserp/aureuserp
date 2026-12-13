<?php

declare(strict_types=1);

namespace Webkul\Delivery\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Webkul\Support\Models\Company;

class DeliveryRun extends Model
{
    protected $table = 'delivery_runs';

    protected $guarded = [];

    protected function casts(): array
    {
        return ['departed_at' => 'datetime', 'completed_at' => 'datetime'];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function driver(): BelongsTo
    {
        return $this->belongsTo(Driver::class);
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(TaskProjection::class, 'run_id');
    }
}
