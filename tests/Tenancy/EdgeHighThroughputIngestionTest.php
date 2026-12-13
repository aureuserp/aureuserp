<?php

declare(strict_types=1);

use App\Jobs\ProcessSyncInboxEvent;
use App\Jobs\ProvisionTenantDatabase;
use App\Models\EdgeDevice;
use App\Models\SyncInboxEvent;
use App\Models\Tenant;
use Illuminate\Support\Facades\Queue;
use Tests\TenancyTestCase;

uses(TenancyTestCase::class);

it('durably accepts a large edge batch before processing it on queue workers', function (): void {
    $tenant = Tenant::query()->create(['id' => 'edge-high-throughput-tenant']);
    ProvisionTenantDatabase::dispatchSync($tenant->getTenantKey());
    $tenant->domains()->create(['domain' => 'edge-high-throughput.example.test']);

    [$token, $events] = $tenant->run(function (): array {
        $device = EdgeDevice::query()->create([
            'name'      => 'High Throughput Edge',
            'type'      => 'server',
            'status'    => 'active',
            'abilities' => ['edge:sync'],
        ]);

        $events = collect(range(1, 100))->map(fn (int $sequence): array => [
            'event_id'          => (string) str()->uuid(),
            'aggregate_type'    => 'sale_order',
            'aggregate_id'      => 'LOAD-'.$sequence,
            'aggregate_version' => 1,
            'event_type'        => 'sale_order.created',
            'schema_version'    => 1,
            'occurred_at'       => now()->toIso8601String(),
            'payload'           => [
                'order_number' => 'L'.str_pad((string) $sequence, 6, '0', STR_PAD_LEFT),
                'total'        => 100,
                'items'        => [],
            ],
        ])->all();

        return [$device->createToken('load-test', ['edge:sync'])->plainTextToken, $events];
    });

    Queue::fake();
    config(['edge.process_events_inline' => false]);

    $this->withHeader('Authorization', 'Bearer '.$token)
        ->postJson('http://edge-high-throughput.example.test/api/v1/edge/sync/events', ['events' => $events])
        ->assertAccepted()
        ->assertJsonPath('accepted', 100)
        ->assertJsonPath('duplicates', 0);

    $tenant->run(function (): void {
        expect(SyncInboxEvent::query()->where('status', 'received')->count())->toBe(100);
    });

    Queue::assertPushed(ProcessSyncInboxEvent::class, 100);
});
