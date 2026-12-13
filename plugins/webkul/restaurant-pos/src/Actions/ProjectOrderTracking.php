<?php

declare(strict_types=1);

namespace Webkul\RestaurantPos\Actions;

use App\Jobs\SendOrderTrackingWhatsapp;
use App\Models\EdgeDevice;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Webkul\RestaurantPos\Models\OrderTracking;
use Webkul\RestaurantPos\Models\OrderType;

class ProjectOrderTracking
{
    private const STATUSES = ['received', 'confirmed', 'preparing', 'prepared', 'ready_for_pickup', 'dispatched', 'delivered', 'cancelled'];

    public function execute(array $event, EdgeDevice $device): ?OrderTracking
    {
        $payload = $event['payload'] ?? [];
        $token = $payload['tracking_token'] ?? null;
        $orderUuid = $payload['order_uuid'] ?? $event['aggregate_id'] ?? null;
        $status = $this->normalizeStatus((string) ($payload['tracking_status'] ?? $payload['order_status'] ?? 'received'));

        if ($device->company_id === null || ! is_string($token) || ! preg_match('/^[A-Za-z0-9_-]{32,128}$/D', $token)
            || ! is_string($orderUuid) || ! Str::isUuid($orderUuid)) {
            return null;
        }

        $orderTypeCode = strtolower((string) ($payload['order_type'] ?? 'takeaway'));
        $orderType = OrderType::query()
            ->where('company_id', $device->company_id)
            ->whereRaw('LOWER(code) = ?', [$orderTypeCode])
            ->first();

        if (! $orderType?->customer_tracking_enabled) {
            return null;
        }

        return DB::transaction(function () use ($device, $event, $payload, $token, $orderUuid, $status, $orderType, $orderTypeCode): OrderTracking {
            $version = max(1, (int) ($event['aggregate_version'] ?? 1));
            $tracking = OrderTracking::query()->lockForUpdate()->firstOrNew(['order_uuid' => $orderUuid]);
            $tokenHash = hash('sha256', $token);
            if ($tracking->exists && ((int) $tracking->company_id !== (int) $device->company_id || ! hash_equals($tracking->token_hash, $tokenHash))) {
                return $tracking;
            }

            if ($tracking->exists && (int) $tracking->version >= $version) {
                return $tracking;
            }
            $statusChanged = ! $tracking->exists || $tracking->status !== $status;

            $tracking->fill([
                'public_id'         => $tracking->public_id ?: (string) Str::uuid(),
                'company_id'        => $device->company_id,
                'order_type_id'     => $orderType->getKey(),
                'order_number'      => (string) ($payload['order_number'] ?? $orderUuid),
                'order_type_code'   => $orderTypeCode,
                'status'            => $status,
                'version'           => $version,
                'token_hash'        => $tokenHash,
                'customer_name'     => $payload['customer_name'] ?? null,
                'customer_phone'    => $payload['customer_phone'] ?? null,
                'source_created_at' => $tracking->source_created_at ?: ($payload['created_at'] ?? $event['occurred_at'] ?? now()),
                'source_updated_at' => $event['occurred_at'] ?? now(),
                'expires_at'        => $tracking->exists ? $tracking->expires_at : now()->addDays(30),
                'metadata'          => [
                    'branch_name'      => $payload['branch_name'] ?? null,
                    'whatsapp_consent' => $tracking->metadata['whatsapp_consent'] ?? (($payload['tracking_whatsapp_consent'] ?? false) === true),
                ],
            ])->save();

            $trackingEvent = $tracking->events()->firstOrCreate(
                ['event_id' => $event['event_id']],
                ['status' => $status, 'version' => $version, 'occurred_at' => $event['occurred_at'] ?? now()],
            );

            if ($statusChanged && $trackingEvent->wasRecentlyCreated && $orderType->customer_whatsapp_enabled
                && ($tracking->metadata['whatsapp_consent'] ?? false) && filled($tracking->customer_phone)
                && ! $tracking->expires_at?->isPast()
                && in_array($status, $orderType->customer_notification_statuses ?? [], true)) {
                $trackingUrl = route('tenant.orders.track', ['token' => $token]);
                DB::afterCommit(fn () => SendOrderTrackingWhatsapp::dispatch($trackingEvent->getKey(), $trackingUrl));
            }

            return $tracking;
        }, 3);
    }

    private function normalizeStatus(string $status): string
    {
        $normalized = match (strtoupper($status)) {
            'PENDING', 'RECEIVED'            => 'received',
            'CONFIRMED'                      => 'confirmed',
            'PREPARING'                      => 'preparing',
            'PREPARED'                       => 'prepared',
            'READY', 'READY_FOR_PICKUP'      => 'ready_for_pickup',
            'OUT_FOR_DELIVERY', 'DISPATCHED' => 'dispatched',
            'COMPLETED', 'DELIVERED'         => 'delivered',
            'VOIDED', 'CANCELLED'            => 'cancelled',
            default                          => 'received',
        };

        return in_array($normalized, self::STATUSES, true) ? $normalized : 'received';
    }
}
