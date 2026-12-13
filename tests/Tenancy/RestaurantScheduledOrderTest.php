<?php

declare(strict_types=1);

use App\Actions\Edge\ProcessSyncInboxEvents;
use App\Actions\Edge\PullSyncUpdates;
use App\Jobs\ProvisionTenantDatabase;
use App\Jobs\SendScheduledOrderWhatsappReminder;
use App\Models\EdgeDevice;
use App\Models\Tenant;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\ValidationException;
use Tests\TenancyTestCase;
use WallaceMartinss\FilamentEvolution\Enums\StatusConnectionEnum;
use WallaceMartinss\FilamentEvolution\Models\WhatsappInstance;
use WallaceMartinss\FilamentEvolution\Services\EvolutionClient;
use Webkul\RestaurantPos\Actions\ScheduleOrder;
use Webkul\RestaurantPos\Models\OrderType;
use Webkul\RestaurantPos\Models\ScheduledOrder;
use Webkul\Support\Models\Company;

uses(TenancyTestCase::class);

it('releases a due scheduled order to its branch and acknowledges it idempotently', function (): void {
    $tenant = Tenant::query()->create(['id' => 'scheduled-order-tenant']);
    ProvisionTenantDatabase::dispatchSync($tenant->getTenantKey());

    $tenant->run(function (): void {
        $company = Company::query()->firstOrFail();
        $orderType = OrderType::query()->create(['company_id' => $company->getKey(), 'code' => 'takeaway', 'name' => 'Takeaway', 'is_active' => true]);
        $edge = EdgeDevice::query()->create(['company_id' => $company->getKey(), 'name' => 'Branch Edge', 'type' => 'server', 'status' => 'active', 'abilities' => ['edge:sync']]);

        $order = app(ScheduleOrder::class)->execute([
            'company_id'             => $company->getKey(),
            'order_type_id'          => $orderType->getKey(),
            'order_type_code'        => 'takeaway',
            'customer_name'          => 'Scheduled Guest',
            'scheduled_at'           => now()->addMinutes(20),
            'release_minutes_before' => 30,
            'reminder_minutes'       => [15, 5],
            'total'                  => 125,
            'payload'                => ['items' => [['product_id' => 1, 'name' => 'Meal', 'quantity' => 1, 'unit_price' => 125]]],
        ]);

        expect($order->status)->toBe('scheduled')->and($order->reminders)->toHaveCount(2);

        $updates = app(PullSyncUpdates::class)->execute($edge);
        expect($updates['pending_cloud_orders'])->toHaveCount(1)
            ->and($updates['pending_cloud_orders'][0]['intent_type'])->toBe('scheduled_order')
            ->and($order->refresh()->status)->toBe('released');

        $event = ['event_id' => (string) str()->uuid(), 'aggregate_id' => $order->public_id, 'aggregate_version' => 2, 'event_type' => 'scheduled_order.accepted', 'occurred_at' => now()->toIso8601String(), 'payload' => ['scheduled_order_id' => $order->public_id, 'edge_order_id' => (string) str()->uuid()]];
        app(ProcessSyncInboxEvents::class)->process($event, $edge);
        app(ProcessSyncInboxEvents::class)->process($event, $edge);

        expect($order->refresh()->status)->toBe('accepted')->and($order->version)->toBe(2)->and($order->acknowledged_at)->not->toBeNull();
    });
});

it('rejects past scheduled orders', function (): void {
    $tenant = Tenant::query()->create(['id' => 'past-scheduled-order-tenant']);
    ProvisionTenantDatabase::dispatchSync($tenant->getTenantKey());

    $tenant->run(function (): void {
        $company = Company::query()->firstOrFail();
        $orderType = OrderType::query()->create(['company_id' => $company->getKey(), 'code' => 'takeaway', 'name' => 'Takeaway', 'is_active' => true]);

        expect(fn () => app(ScheduleOrder::class)->execute(['company_id' => $company->getKey(), 'order_type_id' => $orderType->getKey(), 'customer_name' => 'Late Guest', 'scheduled_at' => now()->subMinute()]))->toThrow(ValidationException::class);
        expect(ScheduledOrder::query()->count())->toBe(0);
    });
});

it('sends a due reminder through the configured Evolution API instance once', function (): void {
    $tenant = Tenant::query()->create(['id' => 'scheduled-order-whatsapp-tenant']);
    ProvisionTenantDatabase::dispatchSync($tenant->getTenantKey());

    $tenant->run(function (): void {
        $company = Company::query()->firstOrFail();
        $orderType = OrderType::query()->create(['company_id' => $company->getKey(), 'code' => 'takeaway', 'name' => 'Takeaway', 'is_active' => true]);
        config(['filament-evolution.api.base_url' => 'https://evolution.example.test', 'filament-evolution.api.api_key' => 'tenant-secret-key']);
        app()->forgetInstance(EvolutionClient::class);
        WhatsappInstance::query()->create(['name' => 'cairo-branch', 'number' => '201000000000', 'status' => StatusConnectionEnum::OPEN]);

        $order = app(ScheduleOrder::class)->execute([
            'company_id'       => $company->getKey(),
            'order_type_id'    => $orderType->getKey(),
            'order_type_code'  => 'takeaway',
            'customer_name'    => 'Ahmed',
            'customer_phone'   => '01012345678',
            'scheduled_at'     => now()->addHour(),
            'reminder_minutes' => [30],
            'total'            => 100,
        ]);
        $reminder = $order->reminders()->firstOrFail();
        $reminder->update(['status' => 'processing', 'remind_at' => now()->subMinute()]);

        Http::fake(['https://evolution.example.test/*' => Http::response(['key' => ['id' => 'EVOLUTION-MSG-1'], 'status' => 'PENDING'], 201)]);

        $job = new SendScheduledOrderWhatsappReminder($reminder->getKey());
        $job->handle(app(EvolutionClient::class));
        $job->handle(app(EvolutionClient::class));

        Http::assertSentCount(1);
        Http::assertSent(fn ($request): bool => $request->url() === 'https://evolution.example.test/message/sendText/cairo-branch'
            && $request->hasHeader('apikey', 'tenant-secret-key')
            && $request['number'] === '201012345678');
        expect($reminder->refresh()->status)->toBe('sent')
            ->and($reminder->provider_message_id)->toBe('EVOLUTION-MSG-1')
            ->and($reminder->attempts)->toBe(1);
    });
});
