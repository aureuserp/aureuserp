<?php

declare(strict_types=1);

namespace Webkul\Shifts\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;
use Webkul\Security\Models\User;
use Webkul\Support\Models\Company;

class Shift extends Model
{
    protected $table = 'shifts';

    protected $fillable = [
        'public_id',
        'company_id',
        'shift_number',
        'user_id',
        'vault_id',
        'opening_float',
        'status',
        'opened_at',
        'closed_at',
        'closed_by_user_id',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'opening_float' => 'decimal:4',
            'opened_at'     => 'datetime',
            'closed_at'     => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Shift $shift): void {
            if (empty($shift->public_id)) {
                $shift->public_id = (string) Str::uuid();
            }

            if (empty($shift->shift_number)) {
                $shift->shift_number = 'SH-'.strtoupper(Str::random(8));
            }
        });
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function closedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'closed_by_user_id');
    }

    public function vault(): BelongsTo
    {
        return $this->belongsTo(Vault::class);
    }

    public function movements(): HasMany
    {
        return $this->hasMany(CashMovement::class);
    }

    public function reconciliation(): HasOne
    {
        return $this->hasOne(ShiftReconciliation::class);
    }

    public function isOpen(): bool
    {
        return $this->status === 'OPEN';
    }

    public function isClosed(): bool
    {
        return $this->status === 'CLOSED';
    }
}
