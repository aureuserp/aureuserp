<?php

namespace Webkul\Delivery\Actions;

use App\Actions\Edge\PullSyncUpdates;
use App\Events\EdgeCommandAvailable;
use App\Models\EdgeDevice;
use App\Models\SyncOutboxMessage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;
use Webkul\Delivery\Models\Channel;
use Webkul\Delivery\Models\ExternalOrder;
use Webkul\Delivery\Models\Zone;
use Webkul\Security\Models\User;

class IngestExternalOrder
{
    public function reassignPending(ExternalOrder $order, int $deviceId, User $operator, ?int $zoneId = null): void
    {
        DB::transaction(function () use ($order, $deviceId, $operator, $zoneId): void {
            $channel = $order->channel()->firstOrFail();
            $message = SyncOutboxMessage::query()->where('command_type', 'delivery.external_order.created')
                ->where('payload->external_order_id', $order->getKey())->where('status', '!=', 'cancelled')->lockForUpdate()->first();
            $current = ExternalOrder::query()->lockForUpdate()->findOrFail($order->getKey());
            if (! $message || ! in_array($message->status, ['pending', 'dispatched', 'acked'], true)
                || ! in_array($current->status, ['pending_edge', 'queued_offline', 'delivered_to_edge'], true)) {
                throw ValidationException::withMessages(['device_id' => __('delivery::filament.external_orders.already_dispatched')]);
            }
            $companyId = (int) ($message->payload['company_id'] ?? $channel->company_id);
            $device = EdgeDevice::query()->where('type', 'server')->find($deviceId);
            abort_unless(self::canRouteTo($operator, (int) $channel->company_id) && self::canRouteTo($operator, $companyId), 403);
            if (! $device?->isUsable() || $device->company_id === null
                || ! self::canRouteTo($operator, (int) $device->company_id)
                || ($channel->provider !== 'call_center' && (int) $device->company_id !== $companyId)) {
                throw ValidationException::withMessages(['device_id' => __('delivery::filament.external_orders.invalid_device')]);
            }
            if ((int) $message->target_edge_device_id === $deviceId) {
                return;
            }
            $nextPayload = array_replace($message->payload, ['company_id' => (int) $device->company_id]);
            if ((int) $device->company_id !== $companyId) {
                $nextPayload['order'] = $this->routeToBranch($nextPayload['order'], $device, $zoneId);
            }
            if ($message->status !== 'pending' || (int) $message->attempts !== 0) {
                if (! $message->target_edge_device_id) {
                    throw ValidationException::withMessages(['device_id' => __('delivery::filament.external_orders.already_dispatched')]);
                }
                $withdrawal = SyncOutboxMessage::query()->where('command_type', 'delivery.external_order.withdraw')
                    ->where('payload->original_command_id', $message->message_id)->first();
                $withdrawal ??= SyncOutboxMessage::query()->create([
                    'command_type'          => 'delivery.external_order.withdraw',
                    'target_edge_device_id' => $message->target_edge_device_id,
                    'schema_version'        => 1,
                    'payload'               => [
                        'original_command_id' => $message->message_id,
                        'next_device_id'      => $deviceId,
                        'next_company_id'     => (int) $device->company_id,
                        'next_order'          => $nextPayload['order'],
                    ],
                    'status'                => 'pending',
                ]);
                if ((int) $withdrawal->payload['next_device_id'] !== $deviceId
                    || (isset($withdrawal->payload['next_order']) && $withdrawal->payload['next_order'] !== $nextPayload['order'])
                    || $withdrawal->last_error !== null) {
                    throw ValidationException::withMessages(['device_id' => __('delivery::filament.external_orders.already_dispatched')]);
                }
                $currentDevice = $message->targetEdgeDevice;
                if ($currentDevice) {
                    DB::afterCommit(fn () => EdgeCommandAvailable::dispatch($currentDevice->public_id, $withdrawal->message_id));
                }

                return;
            }
            $message->update([
                'target_edge_device_id' => $device->getKey(),
                'payload'               => $nextPayload,
            ]);
            $current->update(['status' => $device->isOnline() ? 'pending_edge' : 'queued_offline']);
            DB::afterCommit(fn () => EdgeCommandAvailable::dispatch($device->public_id, $message->message_id));
        }, 3);
    }

    public static function canRouteTo(User $operator, int $companyId): bool
    {
        return $operator->is_default || ($operator->can('update_delivery_channel') && $operator->allowedCompanies()->whereKey($companyId)->exists());
    }

    private function routeToBranch(array $order, EdgeDevice $device, ?int $zoneId): array
    {
        $address = $order['delivery_address'] ?? $order['customer']['address'] ?? null;
        $type = strtolower((string) ($order['order_type'] ?? ($address ? 'delivery' : 'takeaway')));
        $items = collect($order['items'] ?? []);
        $productIds = $items->map(fn ($item) => is_array($item) ? ($item['product_id'] ?? $item['menu_item_id'] ?? $item['item_id'] ?? null) : null);
        if (! in_array($type, ['delivery', 'takeaway'], true) || $items->isEmpty()
            || ! app(PullSyncUpdates::class)->canReceiveExternalOrder($device, $type, $productIds->all())) {
            throw ValidationException::withMessages(['device_id' => __('delivery::filament.external_orders.branch_incompatible')]);
        }

        if ($type === 'delivery') {
            $zone = Zone::query()->where('company_id', $device->company_id)->where('is_active', true)->find($zoneId);
            if (! $zone || ! is_string($address) || trim($address) === '') {
                throw ValidationException::withMessages(['zone_id' => __('delivery::filament.external_orders.invalid_zone')]);
            }
            $order['delivery_zone_id'] = $zone->getKey();
            $order['delivery_zone'] = $zone->name;
            $order['delivery_fee'] = (float) $zone->delivery_fee;
        }

        return $order;
    }

    public function execute(Channel $channel, array $attributes): ExternalOrder
    {
        return DB::transaction(function () use ($channel, $attributes): ExternalOrder {
            $channel = Channel::query()->lockForUpdate()->findOrFail($channel->getKey());
            $existing = $channel->externalOrders()->where('external_order_id', $attributes['external_order_id'])->first();
            if ($existing) {
                abort_if($existing->payload !== $attributes['payload'], 409, 'The external order ID was already used with a different payload.');

                return $existing;
            }
            abort_unless($channel->is_active, 404);

            $device = Schema::hasTable('edge_devices')
                ? EdgeDevice::query()
                    ->where('company_id', $channel->company_id)
                    ->where('status', 'active')
                    ->whereNull('revoked_at')
                    ->where(fn ($query) => $query->whereNull('expires_at')->orWhere('expires_at', '>', now()))
                    ->where('type', 'server')
                    ->latest('last_seen_at')
                    ->first()
                : null;

            $order = $channel->externalOrders()->create([
                'external_order_id' => $attributes['external_order_id'],
                'status'            => $device?->isOnline() ? 'pending_edge' : 'queued_offline',
                'payload'           => $attributes['payload'],
                'received_at'       => $attributes['received_at'] ?? now(),
            ]);

            if (Schema::hasTable('sync_outbox_messages')) {
                $message = SyncOutboxMessage::query()->create([
                    'target_edge_device_id' => $device?->getKey(),
                    'command_type'          => 'delivery.external_order.created',
                    'schema_version'        => 1,
                    'payload'               => [
                        'external_order_id' => $order->getKey(),
                        'provider_order_id' => $order->external_order_id,
                        'source_channel'    => $channel->provider,
                        'company_id'        => (int) $channel->company_id,
                        'order'             => $order->payload,
                    ],
                    'status'                => 'pending',
                ]);

                if ($device !== null) {
                    DB::afterCommit(fn () => EdgeCommandAvailable::dispatch($device->public_id, $message->message_id));
                }
            }

            return $order;
        }, 3);
    }
}
