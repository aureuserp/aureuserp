<?php

declare(strict_types=1);

namespace Webkul\RestaurantPos\Models;

use App\Models\EdgeDevice;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;
use Webkul\Support\Models\Company;

class Terminal extends Model
{
    protected $table = 'restaurant_pos_terminals';

    protected $fillable = [
        'public_id',
        'company_id',
        'profile_id',
        'edge_device_id',
        'code',
        'name',
        'order_type_codes',
        'source_channels',
        'requires_user_assignment',
        'is_active',
        'settings',
    ];

    protected static function booted(): void
    {
        static::creating(function (self $terminal): void {
            $terminal->public_id ??= (string) Str::uuid();
        });
    }

    protected function casts(): array
    {
        return [
            'order_type_codes'         => 'array',
            'source_channels'          => 'array',
            'requires_user_assignment' => 'boolean',
            'is_active'                => 'boolean',
            'settings'                 => 'array',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function profile(): BelongsTo
    {
        return $this->belongsTo(Profile::class);
    }

    public function edgeDevice(): BelongsTo
    {
        return $this->belongsTo(EdgeDevice::class);
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'restaurant_pos_terminal_user_assignments')
            ->using(TerminalUserAssignment::class)
            ->withPivot(['order_type_codes', 'source_channels', 'can_view_all'])
            ->withTimestamps();
    }

    public function userAssignments(): HasMany
    {
        return $this->hasMany(TerminalUserAssignment::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(OrderTypeAssignment::class);
    }

    public function accepts(string $orderTypeCode, string $sourceChannel): bool
    {
        return $this->acceptsValue($this->order_type_codes, $orderTypeCode)
            && $this->acceptsValue($this->source_channels, $sourceChannel);
    }

    private function acceptsValue(?array $configuredValues, string $value): bool
    {
        return $configuredValues === null
            || $configuredValues === []
            || in_array('*', $configuredValues, true)
            || in_array($value, $configuredValues, true);
    }
}
