<?php

declare(strict_types=1);

use App\Actions\Edge\NotifyEdgeDevices;
use App\Actions\Edge\ProcessSyncInboxEvents;
use App\Actions\Edge\PullSyncUpdates;
use App\Events\EdgeCommandAvailable;
use App\Jobs\ProvisionTenantDatabase;
use App\Models\EdgeDevice;
use App\Models\SyncOutboxMessage;
use App\Models\Tenant;
use Illuminate\Broadcasting\BroadcastEvent;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Queue;
use Tests\TenancyTestCase;
use Webkul\Delivery\Actions\IngestExternalOrder;
use Webkul\Delivery\Models\Channel;
use Webkul\Delivery\Models\ExternalOrder;
use Webkul\Support\Models\Company;

uses(TenancyTestCase::class);

it('reliably delivers an external order to its branch and records edge acknowledgements', function (): void {
    $tenant = Tenant::query()->create(['id' => 'edge-delivery-command-tenant']);
    ProvisionTenantDatabase::dispatchSync($tenant->getTenantKey());

    $tenant->run(function (): void {
        $company = Company::query()->firstOrFail();
        $edge = EdgeDevice::query()->create([
            'company_id'   => $company->getKey(),
            'name'         => 'Main Branch Edge',
            'type'         => 'server',
            'status'       => 'active',
            'abilities'    => ['edge:sync'],
            'last_seen_at' => now()->subMinutes(3),
        ]);
        $channel = Channel::query()->create([
            'company_id'        => $company->getKey(),
            'provider'          => 'call_center',
            'external_store_id' => 'main-branch',
            'is_active'         => true,
        ]);
        $attributes = [
            'external_order_id' => 'CALL-1001',
            'payload'           => [
                'customer' => ['name' => 'Ahmed', 'phone' => '01000000000'],
                'items'    => [['product_id' => 1, 'name' => 'Meal', 'quantity' => 1, 'unit_price' => 120]],
                'total'    => 120,
            ],
        ];

        $order = app(IngestExternalOrder::class)->execute($channel, $attributes);
        $replayedOrder = app(IngestExternalOrder::class)->execute($channel, $attributes);

        expect($order->status)->toBe('queued_offline')
            ->and($replayedOrder->getKey())->toBe($order->getKey())
            ->and(SyncOutboxMessage::query()->count())->toBe(1);

        $firstPull = app(PullSyncUpdates::class)->execute($edge);
        $secondPull = app(PullSyncUpdates::class)->execute($edge);
        $command = $firstPull['cloud_commands'][0];

        expect($firstPull['cloud_commands'])->toHaveCount(1)
            ->and($secondPull['cloud_commands'])->toHaveCount(1)
            ->and($command['command_type'])->toBe('delivery.external_order.created')
            ->and(SyncOutboxMessage::query()->firstOrFail()->attempts)->toBe(2);

        app(ProcessSyncInboxEvents::class)->process([
            'event_id'          => $command['message_id'],
            'aggregate_id'      => $command['message_id'],
            'aggregate_version' => 1,
            'event_type'        => 'cloud_command.acknowledged',
            'payload'           => ['message_id' => $command['message_id']],
        ], $edge);

        expect(SyncOutboxMessage::query()->firstOrFail()->status)->toBe('acked')
            ->and(ExternalOrder::query()->findOrFail($order->getKey())->status)->toBe('delivered_to_edge')
            ->and(app(PullSyncUpdates::class)->execute($edge)['cloud_commands'])->toBe([]);

        $edgeOrderId = (string) str()->uuid();
        app(ProcessSyncInboxEvents::class)->process([
            'event_id'          => (string) str()->uuid(),
            'aggregate_id'      => (string) $order->getKey(),
            'aggregate_version' => 2,
            'event_type'        => 'delivery_order.accepted',
            'payload'           => ['external_order_id' => $order->getKey(), 'edge_order_id' => $edgeOrderId],
        ], $edge);

        expect($order->refresh()->status)->toBe('accepted')
            ->and($order->edge_order_id)->toBe($edgeOrderId);
    });
});

it('reports online degraded and offline edge heartbeat states', function (): void {
    $device = new EdgeDevice(['last_seen_at' => now()]);
    expect($device->connectionState())->toBe('online');

    $device->last_seen_at = now()->subMinute();
    expect($device->connectionState())->toBe('degraded');

    $device->last_seen_at = now()->subMinutes(3);
    expect($device->connectionState())->toBe('offline');
});

it('marks branch configuration stale and broadcasts an immediate edge refresh hint', function (): void {
    $tenant = Tenant::query()->create(['id' => 'edge-realtime-refresh-tenant']);
    ProvisionTenantDatabase::dispatchSync($tenant->getTenantKey());

    $tenant->run(function (): void {
        Event::fake([EdgeCommandAvailable::class]);
        $company = Company::query()->firstOrFail();
        $device = EdgeDevice::query()->create([
            'company_id' => $company->getKey(),
            'name'       => 'Realtime Branch Edge',
            'type'       => 'server',
            'status'     => 'active',
            'abilities'  => ['edge:sync'],
        ]);

        app(NotifyEdgeDevices::class)->execute($company->getKey());

        expect($device->refresh()->config_refresh_requested_at)->not->toBeNull();
        Event::assertDispatched(EdgeCommandAvailable::class, fn (EdgeCommandAvailable $event): bool => $event->edgePublicId === $device->public_id);
    });
});

it('queues edge refresh hints without requiring the broadcaster during the request', function (): void {
    $tenant = Tenant::query()->create(['id' => 'edge-queued-refresh-tenant']);
    ProvisionTenantDatabase::dispatchSync($tenant->getTenantKey());

    $tenant->run(function (): void {
        Queue::fake();
        $company = Company::query()->firstOrFail();
        $device = EdgeDevice::query()->create([
            'company_id' => $company->getKey(),
            'name'       => 'Queued Refresh Edge',
            'type'       => 'server',
            'status'     => 'active',
            'abilities'  => ['edge:sync'],
        ]);

        app(NotifyEdgeDevices::class)->execute($company->getKey());

        expect($device->refresh()->config_refresh_requested_at)->not->toBeNull();
        Queue::assertPushed(BroadcastEvent::class, function (BroadcastEvent $job) use ($device): bool {
            return $job->event instanceof EdgeCommandAvailable
                && $job->event->edgePublicId === $device->public_id;
        });
    });
});
