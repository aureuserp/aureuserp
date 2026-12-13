<?php

namespace Webkul\Delivery\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Webkul\Support\Models\Company;

class Zone extends Model
{
    protected $table = 'delivery_zones';

    protected $guarded = [];

    protected function casts(): array
    {
        return ['geometry' => 'array', 'delivery_fee' => 'decimal:4', 'minimum_order' => 'decimal:4', 'is_active' => 'boolean'];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }
}
