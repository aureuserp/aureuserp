<?php

declare(strict_types=1);

use App\Actions\Edge\ProcessSyncInboxEvents;
use App\Jobs\ProvisionTenantDatabase;
use App\Jobs\SendOrderTrackingWhatsapp;
use App\Models\EdgeDevice;
use App\Models\Tenant;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Queue;
use Tests\TenancyTestCase;
use WallaceMartinss\FilamentEvolution\Enums\StatusConnectionEnum;
use WallaceMartinss\FilamentEvolution\Models\WhatsappInstance;
use WallaceMartinss\FilamentEvolution\Services\EvolutionClient;
use Webkul\RestaurantPos\Models\OrderTracking;
use Webkul\RestaurantPos\Models\OrderType;
use Webkul\Support\Models\Company;

uses(TenancyTestCase::class);

it('projects versioned edge order statuses without exposing the tracking token', function (): void {
    $tenant = Tenant::query()->create(['id' => 'customer-order-tracking-tenant']);
    ProvisionTenantDatabase::dispatchSync($tenant->getTenantKey());

    $tenant->run(function (): void {
        Queue::fake();
        $company = Company::query()->firstOrFail();
        OrderType::query()->create([
            'company_id'                     => $company->getKey(),
            'code'                           => 'takeaway',
            'name'                           => 'Takeaway',
            'is_active'                      => true,
            'customer_tracking_enabled'      => true,
            'customer_whatsapp_enabled'      => true,
            'customer_notification_statuses' => ['received', 'ready_for_pickup'],
        ]);
        $edge = EdgeDevice::query()->create([
            'company_id' => $company->getKey(),
            'name'       => 'Branch Edge',
            'type'       => 'server',
            'status'     => 'active',
            'abilities'  => ['edge:sync'],
        ]);
        $orderUuid = (string) str()->uuid();
        $token = str()->random(64);

        $received = [
            'event_id'          => (string) str()->uuid(),
            'aggregate_id'      => $orderUuid,
            'aggregate_version' => 1,
            'event_type'        => 'sale_order.created',
            'occurred_at'       => now()->subMinute()->toIso8601String(),
            'payload'           => ['order_uuid' => $orderUuid, 'order_number' => 'T-100', 'order_type' => 'TAKEAWAY', 'order_status' => 'PENDING', 'tracking_token' => $token, 'customer_phone' => '01012345678', 'tracking_whatsapp_consent' => true],
        ];
        $ready = [
            ...$received,
            'event_id'          => (string) str()->uuid(),
            'aggregate_version' => 2,
            'event_type'        => 'sale_order.status_changed',
            'occurred_at'       => now()->toIso8601String(),
            'payload'           => [...$received['payload'], 'order_status' => 'READY', 'tracking_status' => 'READY'],
        ];

        app(ProcessSyncInboxEvents::class)->process($received, $edge);
        app(ProcessSyncInboxEvents::class)->process($ready, $edge);
        app(ProcessSyncInboxEvents::class)->process($received, $edge);

        $tracking = OrderTracking::query()->with('events')->sole();
        expect($tracking->status)->toBe('ready_for_pickup')
            ->and($tracking->version)->toBe(2)
            ->and($tracking->token_hash)->toBe(hash('sha256', $token))
            ->and($tracking->getAttributes())->not->toHaveKey('tracking_token')
            ->and($tracking->events)->toHaveCount(2);
        Queue::assertPushed(SendOrderTrackingWhatsapp::class, 2);

        config(['filament-evolution.api.base_url' => 'https://evolution.example.test', 'filament-evolution.api.api_key' => 'tenant-secret-key']);
        app()->forgetInstance(EvolutionClient::class);
        WhatsappInstance::query()->create(['name' => 'cairo-branch', 'number' => '201000000000', 'status' => StatusConnectionEnum::OPEN]);
        Http::fake(['https://evolution.example.test/*' => Http::response(['key' => ['id' => 'TRACKING-MSG-1']], 201)]);

        $readyEvent = $tracking->events->last();
        $job = new SendOrderTrackingWhatsapp($readyEvent->getKey(), 'https://tenant.example.test/orders/track/'.$token);
        $job->handle(app(EvolutionClient::class));
        $job->handle(app(EvolutionClient::class));

        Http::assertSentCount(1);
        expect($readyEvent->refresh()->provider_message_id)->toBe('TRACKING-MSG-1')
            ->and($readyEvent->notified_at)->not->toBeNull();
    });
});
