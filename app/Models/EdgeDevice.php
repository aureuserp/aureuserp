<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Str;
use Laravel\Sanctum\HasApiTokens;
use Webkul\Support\Models\Company;

class EdgeDevice extends Authenticatable
{
    use HasApiTokens;

    protected $fillable = [
        'public_id',
        'company_id',
        'name',
        'type',
        'status',
        'pairing_token',
        'pairing_token_expires_at',
        'abilities',
        'token_version',
        'last_seen_at',
        'desired_config_version',
        'reported_config_version',
        'reported_config_checksum',
        'config_applied_at',
        'config_refresh_requested_at',
        'pending_sync_count',
        'last_sync_error',
        'expires_at',
        'revoked_at',
        'metadata',
    ];

    protected static function booted(): void
    {
        static::creating(function (self $device): void {
            $device->public_id ??= (string) Str::uuid();
            $device->signing_secret ??= base64_encode(random_bytes(32));
        });
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function isUsable(): bool
    {
        return $this->status === 'active'
            && $this->revoked_at === null
            && ($this->expires_at === null || $this->expires_at->isFuture());
    }

    public function connectionState(): string
    {
        if ($this->last_seen_at === null || $this->last_seen_at->lt(now()->subMinutes(2))) {
            return 'offline';
        }

        if ($this->last_seen_at->lt(now()->subSeconds(45))) {
            return 'degraded';
        }

        return 'online';
    }

    public function isOnline(): bool
    {
        return $this->connectionState() === 'online';
    }

    public function generatePairingToken(int $expiresInMinutes = 1440): string
    {
        $token = 'PAIR-'.strtoupper(Str::random(12));

        $this->forceFill([
            'pairing_token'            => $token,
            'pairing_token_expires_at' => now()->addMinutes($expiresInMinutes),
        ])->save();

        return $token;
    }

    public function hasValidPairingToken(): bool
    {
        return $this->pairing_token !== null
            && $this->status !== 'revoked'
            && $this->revoked_at === null
            && ($this->expires_at === null || $this->expires_at->isFuture())
            && $this->pairing_token_expires_at?->isFuture() === true;
    }

    protected function casts(): array
    {
        return [
            'abilities'                   => 'array',
            'signing_secret'              => 'encrypted',
            'metadata'                    => 'array',
            'company_id'                  => 'integer',
            'pairing_token_expires_at'    => 'datetime',
            'last_seen_at'                => 'datetime',
            'config_applied_at'           => 'datetime',
            'config_refresh_requested_at' => 'datetime',
            'pending_sync_count'          => 'integer',
            'expires_at'                  => 'datetime',
            'revoked_at'                  => 'datetime',
        ];
    }

    protected $hidden = [
        'signing_secret',
        'pairing_token',
    ];
}
