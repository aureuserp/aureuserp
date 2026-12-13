<?php

declare(strict_types=1);

use App\Jobs\ProvisionTenantDatabase;
use App\Models\EdgeDevice;
use App\Models\Tenant;
use Illuminate\Support\Facades\DB;
use Tests\TenancyTestCase;
use Webkul\RestaurantPos\Models\OrderType;
use Webkul\Security\Models\User;
use Webkul\Shifts\Models\CashMovement;
use Webkul\Shifts\Models\Shift;
use Webkul\Shifts\Models\Vault;
use Webkul\Support\Models\Company;

uses(TenancyTestCase::class);

it('pulls downstream updates including order types, catalog, and tables via GET /api/v1/edge/sync/pull', function (): void {
    $tenant = Tenant::query()->create(['id' => 'pull-sync-tenant']);
    ProvisionTenantDatabase::dispatchSync($tenant->getTenantKey());
    $tenant->domains()->create(['domain' => 'pull-sync.example.test']);

    // Setup tenant order types
    $tenant->run(function (): void {
        OrderType::query()->create([
            'code'                      => 'dine_in',
            'name_ar'                   => 'صالة مطعم فاخر',
            'name_en'                   => 'VIP Dine-In',
            'requires_table'            => true,
            'requires_delivery_address' => false,
            'is_active'                 => true,
            'sort_order'                => 1,
        ]);

        OrderType::query()->create([
            'code'                      => 'drive_thru',
            'name_ar'                   => 'طلب سيارات',
            'name_en'                   => 'Drive Thru Express',
            'requires_table'            => false,
            'requires_delivery_address' => false,
            'is_active'                 => true,
            'sort_order'                => 2,
        ]);
    });

    [$device, $token] = $tenant->run(function (): array {
        $device = EdgeDevice::query()->create([
            'name'          => 'Main POS Terminal 1',
            'type'          => 'pos_terminal',
            'status'        => 'active',
            'abilities'     => ['edge:sync'],
            'token_version' => 1,
        ]);

        $plainTextToken = $device->createToken('edge-sync-token', ['edge:sync'])->plainTextToken;

        return [$device, $plainTextToken];
    });

    $url = 'http://pull-sync.example.test/api/v1/edge/sync/pull';

    // 1. Unauthenticated request should fail with 401
    $this->getJson($url)->assertUnauthorized();

    // 2. Authenticated device pulls updates successfully
    $response = $this->withHeader('Authorization', 'Bearer '.$token)->getJson($url.'?pre_order_enabled=1&pre_order_disabled_message=Kitchen+opens+at+10');

    $response->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonPath('device_id', $device->public_id)
        ->assertJsonCount(2, 'order_types')
        ->assertJsonPath('order_types.0.code', 'dine_in')
        ->assertJsonPath('order_types.0.name_ar', 'صالة مطعم فاخر')
        ->assertJsonPath('order_types.1.code', 'drive_thru');

    // Verify last_seen_at was updated on device
    $tenant->run(function () use ($device): void {
        $refreshed = EdgeDevice::query()->findOrFail($device->getKey());
        expect($refreshed->last_seen_at)->not->toBeNull()
            ->and($refreshed->metadata['pre_order_enabled'])->toBeTrue()
            ->and($refreshed->metadata['pre_order_disabled_message'])->toBe('Kitchen opens at 10');
    });
});

it('requires a fresh valid hmac signature for edge api requests', function (): void {
    $tenant = Tenant::query()->create(['id' => 'signed-edge-api-tenant']);
    ProvisionTenantDatabase::dispatchSync($tenant->getTenantKey());
    $tenant->domains()->create(['domain' => 'signed-edge-api.example.test']);

    [$device, $token, $signingSecret] = $tenant->run(function (): array {
        $device = EdgeDevice::query()->create([
            'name'      => 'Signed Branch Edge',
            'type'      => 'server',
            'status'    => 'active',
            'abilities' => ['edge:sync'],
        ]);

        return [$device, $device->createToken('signed-edge', ['edge:sync'])->plainTextToken, $device->signing_secret];
    });

    config(['edge.require_request_signatures' => true, 'cache.default' => 'array']);
    $requestUri = '/api/v1/edge/sync/pull?pending_sync_count=0';
    $url = 'http://signed-edge-api.example.test'.$requestUri;
    $timestamp = (string) now()->timestamp;
    $nonce = (string) str()->uuid();
    $canonical = implode("\n", [$timestamp, strtolower($nonce), 'GET', $requestUri, hash('sha256', '[]')]);
    $signingSecret = $tenant->run(fn (): string => EdgeDevice::query()->findOrFail($device->getKey())->signing_secret);
    $signature = hash_hmac('sha256', $canonical, $signingSecret);
    $headers = [
        'Authorization'    => 'Bearer '.$token,
        'X-Edge-Timestamp' => $timestamp,
        'X-Edge-Nonce'     => $nonce,
        'X-Edge-Signature' => $signature,
    ];

    $this->withHeader('Authorization', 'Bearer '.$token)->getJson($url)->assertUnauthorized();
    $this->withHeaders($headers)->getJson($url)->assertOk();
    $this->withHeaders($headers)->getJson($url)->assertStatus(409);
    $this->withHeaders([...$headers, 'X-Edge-Nonce' => (string) str()->uuid()])->getJson($url)->assertUnauthorized();
});

it('only pulls order types shared with or assigned to the edge device company', function (): void {
    $tenant = Tenant::query()->create(['id' => 'pull-company-scope-tenant']);
    ProvisionTenantDatabase::dispatchSync($tenant->getTenantKey());
    $tenant->domains()->create(['domain' => 'pull-company-scope.example.test']);

    [$device, $token] = $tenant->run(function (): array {
        $deviceCompany = Company::factory()->create(['is_active' => true, 'currency_id' => null]);
        $otherCompany = Company::factory()->create(['is_active' => true, 'currency_id' => null]);

        OrderType::query()->create([
            'code'      => 'shared_takeaway',
            'name_en'   => 'Shared Takeaway',
            'company_id'=> null,
            'is_active' => true,
        ]);
        OrderType::query()->create([
            'code'       => 'device_dine_in',
            'name_en'    => 'Device Dine In',
            'company_id' => $deviceCompany->getKey(),
            'is_active'  => true,
        ]);
        OrderType::query()->create([
            'code'       => 'other_delivery',
            'name_en'    => 'Other Company Delivery',
            'company_id' => $otherCompany->getKey(),
            'is_active'  => true,
        ]);

        $device = EdgeDevice::query()->create([
            'company_id'   => $deviceCompany->getKey(),
            'name'         => 'Company POS Terminal',
            'type'         => 'pos_terminal',
            'status'       => 'active',
            'abilities'    => ['edge:sync'],
        ]);

        return [$device, $device->createToken('edge-sync-token', ['edge:sync'])->plainTextToken];
    });

    $this->withHeader('Authorization', 'Bearer '.$token)
        ->getJson('http://pull-company-scope.example.test/api/v1/edge/sync/pull')
        ->assertOk()
        ->assertJsonCount(2, 'order_types')
        ->assertJsonPath('order_types.0.code', 'shared_takeaway')
        ->assertJsonPath('order_types.1.code', 'device_dine_in')
        ->assertJsonMissing(['code' => 'other_delivery']);
});

it('syncs shift lifecycle events from edge to cloud and records them in shifts and cash movements idempotently', function (): void {
    $tenant = Tenant::query()->create(['id' => 'shift-sync-tenant']);
    ProvisionTenantDatabase::dispatchSync($tenant->getTenantKey());
    $tenant->domains()->create(['domain' => 'shift-sync.example.test']);

    $tenant->run(function (): void {
        User::factory()->create(['is_default' => true]);

        Vault::query()->create([
            'name'      => 'Main Cash Drawer',
            'code'      => 'CDR-MAIN',
            'type'      => 'CASH_DRAWER',
            'is_active' => true,
        ]);
    });

    [$device, $token] = $tenant->run(function (): array {
        $device = EdgeDevice::query()->create([
            'name'          => 'Register 01',
            'type'          => 'pos_terminal',
            'status'        => 'active',
            'abilities'     => ['edge:sync'],
            'token_version' => 1,
        ]);

        $plainTextToken = $device->createToken('edge-sync-token', ['edge:sync'])->plainTextToken;

        return [$device, $plainTextToken];
    });

    $url = 'http://shift-sync.example.test/api/v1/edge/sync/events';

    // 1. Event: shift.opened
    $openEvent = [
        'event_id'          => '019dd35e-1111-7000-8000-000000000001',
        'aggregate_type'    => 'shift',
        'aggregate_id'      => 'SHF-990001',
        'aggregate_version' => 1,
        'event_type'        => 'shift.opened',
        'schema_version'    => 1,
        'occurred_at'       => now()->toIso8601String(),
        'payload'           => [
            'shift_number'  => 'SHF-990001',
            'shift_id'      => 'shift-990001',
            'cashier_name'  => 'أحمد نبيل',
            'opening_float' => 500.00,
            'opened_at'     => now()->toIso8601String(),
        ],
    ];

    $this->withHeader('Authorization', 'Bearer '.$token)
        ->postJson($url, ['events' => [$openEvent]])
        ->assertStatus(202)
        ->assertJsonPath('accepted', 1);

    // Verify shift was created in DB
    $tenant->run(function (): void {
        $shift = Shift::query()->where('shift_number', 'SHF-990001')->firstOrFail();
        expect($shift->status)->toBe('OPEN')
            ->and((float) $shift->opening_float)->toBe(500.00)
            ->and($shift->notes)->toContain('أحمد نبيل');
    });

    // 2. Event: shift.cash_movement (Safe drop)
    $movementEvent = [
        'event_id'          => '019dd35e-2222-7000-8000-000000000002',
        'aggregate_type'    => 'shift',
        'aggregate_id'      => 'SHF-990001',
        'aggregate_version' => 1,
        'event_type'        => 'shift.cash_movement',
        'schema_version'    => 1,
        'occurred_at'       => now()->toIso8601String(),
        'payload'           => [
            'shift_number' => 'SHF-990001',
            'type'         => 'SAFE_DROP',
            'amount'       => 200.00,
            'reason'       => 'توريد للخزينة الرئيسية',
            'created_at'   => now()->toIso8601String(),
        ],
    ];

    $this->withHeader('Authorization', 'Bearer '.$token)
        ->postJson($url, ['events' => [$movementEvent]])
        ->assertStatus(202)
        ->assertJsonPath('accepted', 1);

    $tenant->run(function (): void {
        $movement = CashMovement::query()->where('type', 'SAFE_DROP')->firstOrFail();
        expect((float) $movement->amount)->toBe(200.00)
            ->and($movement->description)->toBe('توريد للخزينة الرئيسية');
    });

    // 3. Event: shift.closed (Z-Report)
    $closeEvent = [
        'event_id'          => '019dd35e-3333-7000-8000-000000000003',
        'aggregate_type'    => 'shift',
        'aggregate_id'      => 'SHF-990001',
        'aggregate_version' => 1,
        'event_type'        => 'shift.closed',
        'schema_version'    => 1,
        'occurred_at'       => now()->toIso8601String(),
        'payload'           => [
            'shift_number'  => 'SHF-990001',
            'expected_cash' => 1450.00,
            'actual_cash'   => 1450.00,
            'variance'      => 0.00,
            'closed_at'     => now()->toIso8601String(),
        ],
    ];

    $this->withHeader('Authorization', 'Bearer '.$token)
        ->postJson($url, ['events' => [$closeEvent]])
        ->assertStatus(202)
        ->assertJsonPath('accepted', 1);

    $tenant->run(function (): void {
        $shift = Shift::query()->where('shift_number', 'SHF-990001')->firstOrFail();
        expect($shift->status)->toBe('CLOSED')
            ->and($shift->closed_at)->not->toBeNull();

        $recon = DB::table('shift_reconciliations')->where('shift_id', $shift->id)->first();
        expect($recon)->not->toBeNull()
            ->and((float) $recon->actual_counted_cash)->toBe(1450.00)
            ->and((float) $recon->cash_variance)->toBe(0.00);
    });

    // 4. Idempotency test: Replay the same events again
    $replayResponse = $this->withHeader('Authorization', 'Bearer '.$token)
        ->postJson($url, ['events' => [$openEvent, $movementEvent, $closeEvent]])
        ->assertStatus(202);

    expect($replayResponse->json('duplicates'))->toBe(3)
        ->and($replayResponse->json('accepted'))->toBe(0);
});
