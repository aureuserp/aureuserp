<?php

namespace App\Actions\Edge;

use App\Models\EdgeDevice;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Symfony\Component\HttpKernel\Exception\UnprocessableEntityHttpException;
use Webkul\PluginManager\Models\Plugin;
use Webkul\RestaurantPos\Models\CatalogPublication;

class PairEdgeDevice
{
    /**
     * @param  array{pairing_token: string, device?: array{fingerprint?: ?string, hostname?: ?string, edge_version?: ?string}}  $payload
     * @return array<string, mixed>
     */
    public function execute(array $payload): array
    {
        return DB::transaction(function () use ($payload): array {
            /** @var EdgeDevice|null $device */
            $device = EdgeDevice::query()
                ->where('pairing_token', $payload['pairing_token'])
                ->lockForUpdate()
                ->first();

            if (! $device || ! $device->hasValidPairingToken()) {
                throw new UnprocessableEntityHttpException('The pairing token is invalid or has expired.');
            }

            if ($device->status === 'revoked') {
                throw new HttpException(403, 'This edge device has been revoked.');
            }

            $deviceInfo = $payload['device'] ?? [];
            $metadata = array_merge($device->metadata ?? [], [
                'paired_at'    => now()->toIso8601String(),
                'fingerprint'  => $deviceInfo['fingerprint'] ?? null,
                'hostname'     => $deviceInfo['hostname'] ?? null,
                'edge_version' => $deviceInfo['edge_version'] ?? null,
            ]);

            $device->forceFill([
                'pairing_token'            => null,
                'pairing_token_expires_at' => null,
                'status'                   => 'active',
                'last_seen_at'             => now(),
                'metadata'                 => $metadata,
                'signing_secret'           => base64_encode(random_bytes(32)),
            ])->save();

            $device->tokens()->delete();
            $device->increment('token_version');
            $device->refresh();

            $abilities = $device->abilities ?? ['edge:sync'];
            $token = $device->createToken(
                'edge:'.$device->public_id.':v'.$device->token_version,
                $abilities,
                $device->expires_at,
            );

            $allowedPlugins = Schema::hasTable('plugins') && Schema::hasTable('plugin_dependencies')
                ? Plugin::enabledNames()
                : [];

            $licenseData = [
                'edge_id'         => $device->public_id,
                'tenant_id'       => tenant('id'),
                'company_id'      => $device->company_id,
                'type'            => $device->type,
                'token_version'   => $device->token_version,
                'allowed_plugins' => $allowedPlugins,
                'abilities'       => $abilities,
                'issued_at'       => now()->toIso8601String(),
                'expires_at'      => $device->expires_at?->toIso8601String(),
            ];

            $signature = hash_hmac('sha256', json_encode($licenseData, JSON_THROW_ON_ERROR), (string) config('app.key'));
            $signedLicense = base64_encode(json_encode([
                'data'      => $licenseData,
                'signature' => $signature,
            ], JSON_THROW_ON_ERROR));

            $snapshot = null;
            if (class_exists(CatalogPublication::class)
                && Schema::hasTable('restaurant_pos_catalog_publications')
                && Schema::hasTable('restaurant_pos_profiles')) {
                $publication = $device->company_id === null
                    ? null
                    : CatalogPublication::query()
                        ->whereHas('profile', fn ($query) => $query->where('company_id', $device->company_id))
                        ->latest('version')
                        ->first();

                if ($publication) {
                    $snapshot = [
                        'id'       => (string) $publication->getKey(),
                        'version'  => $publication->version,
                        'checksum' => $publication->checksum,
                    ];
                }
            }

            return [
                'edge_id'           => $device->public_id,
                'tenant_id'         => tenant('id'),
                'branch_id'         => $device->company_id,
                'edge_profile'      => strtoupper($device->type),
                'device_credential' => $token->plainTextToken,
                'device_signing_key'=> $device->signing_secret,
                'license'           => $signedLicense,
                'manifest_version'  => 1,
                'allowed_plugins'   => $allowedPlugins,
                'snapshot'          => $snapshot,
            ];
        });
    }
}
