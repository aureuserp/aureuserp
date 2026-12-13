<?php

declare(strict_types=1);

use App\Jobs\ProvisionTenantDatabase;
use App\Models\Tenant;
use Tests\TenancyTestCase;
use Webkul\Security\Models\User;
use Webkul\Shifts\Models\CashMovement;
use Webkul\Shifts\Models\Shift;
use Webkul\Shifts\Models\Vault;

uses(TenancyTestCase::class);

it('opens a shift with opening float and records initial float movement', function (): void {
    $tenant = Tenant::query()->create(['id' => 'shifts-tenant-1']);
    ProvisionTenantDatabase::dispatchSync($tenant->getTenantKey());
    $tenant->domains()->create(['domain' => 'shifts-1.example.test']);

    [$user, $vault] = $tenant->run(function (): array {
        $user = User::factory()->create([
            'is_default' => true,
        ]);

        $vault = Vault::query()->create([
            'name'      => 'Main Cash Drawer 01',
            'code'      => 'CDR-01',
            'type'      => 'CASH_DRAWER',
            'is_active' => true,
        ]);

        return [$user, $vault];
    });

    $url = 'http://shifts-1.example.test/api/v1/shifts/open';
    $payload = [
        'vault_id'      => $vault->id,
        'opening_float' => 100.00,
        'notes'         => 'Morning shift opening',
    ];

    $response = $this->actingAs($user)->postJson($url, $payload);

    $response->assertCreated()
        ->assertJsonPath('success', true)
        ->assertJsonPath('data.vault_id', $vault->id)
        ->assertJsonPath('data.user_id', $user->id)
        ->assertJsonPath('data.opening_float', 100)
        ->assertJsonPath('data.status', 'OPEN');

    $tenant->run(function () use ($vault, $user): void {
        $shift = Shift::query()->firstOrFail();
        expect($shift->status)->toBe('OPEN')
            ->and((float) $shift->opening_float)->toBe(100.00)
            ->and($shift->vault_id)->toBe($vault->id)
            ->and($shift->user_id)->toBe($user->id);

        $floatMovement = CashMovement::query()
            ->where('shift_id', $shift->id)
            ->where('type', 'FLOAT_IN')
            ->first();

        expect($floatMovement)->not->toBeNull()
            ->and((float) $floatMovement->amount)->toBe(100.00)
            ->and($floatMovement->reason_category)->toBe('OPENING_FLOAT');
    });
});

it('prevents opening multiple active shifts for the same cashier or vault', function (): void {
    $tenant = Tenant::query()->create(['id' => 'shifts-tenant-2']);
    ProvisionTenantDatabase::dispatchSync($tenant->getTenantKey());
    $tenant->domains()->create(['domain' => 'shifts-2.example.test']);

    [$user1, $user2, $vault1, $vault2] = $tenant->run(function (): array {
        $user1 = User::factory()->create(['is_default' => true]);
        $user2 = User::factory()->create(['is_default' => false]);

        $vault1 = Vault::query()->create(['name' => 'Drawer 1', 'is_active' => true]);
        $vault2 = Vault::query()->create(['name' => 'Drawer 2', 'is_active' => true]);

        return [$user1, $user2, $vault1, $vault2];
    });

    $openUrl = 'http://shifts-2.example.test/api/v1/shifts/open';

    // 1. User1 opens shift on Vault1 -> OK
    $this->actingAs($user1)->postJson($openUrl, [
        'vault_id'      => $vault1->id,
        'opening_float' => 50.00,
    ])->assertCreated();

    // 2. User1 tries to open another shift on Vault2 -> Should fail (already has open shift)
    $this->actingAs($user1)->postJson($openUrl, [
        'vault_id'      => $vault2->id,
        'opening_float' => 50.00,
    ])->assertUnprocessable()
        ->assertJsonValidationErrors(['user_id']);

    // 3. User2 tries to open shift on Vault1 -> Should fail (vault already in use)
    $this->actingAs($user2)->postJson($openUrl, [
        'vault_id'      => $vault1->id,
        'opening_float' => 50.00,
    ])->assertUnprocessable()
        ->assertJsonValidationErrors(['vault_id']);
});

it('calculates expected cash and reconciles blind close accurately (E11.3 & E11.4)', function (): void {
    $tenant = Tenant::query()->create(['id' => 'shifts-tenant-3']);
    ProvisionTenantDatabase::dispatchSync($tenant->getTenantKey());
    $tenant->domains()->create(['domain' => 'shifts-3.example.test']);

    [$user, $vault] = $tenant->run(function (): array {
        $user = User::factory()->create(['is_default' => true]);
        $vault = Vault::query()->create(['name' => 'Drawer 01', 'is_active' => true]);

        return [$user, $vault];
    });

    $openUrl = 'http://shifts-3.example.test/api/v1/shifts/open';

    // Open shift with 100.00 opening float
    $openRes = $this->actingAs($user)->postJson($openUrl, [
        'vault_id'      => $vault->id,
        'opening_float' => 100.00,
    ])->assertCreated();

    $shiftId = $openRes->json('data.id');

    // Current shift endpoint does NOT leak expected cash (E11.4)
    $currentRes = $this->actingAs($user)->getJson('http://shifts-3.example.test/api/v1/shifts/current');
    $currentRes->assertOk()
        ->assertJsonPath('data.status', 'OPEN')
        ->assertJsonMissing(['expected_cash_in_drawer']);

    // Record Safe Drop of 50.00
    $movementUrl = "http://shifts-3.example.test/api/v1/shifts/{$shiftId}/movements";
    $this->actingAs($user)->postJson($movementUrl, [
        'type'            => 'SAFE_DROP',
        'amount'          => 50.00,
        'reason_category' => 'MID_DAY_DROP',
        'description'     => 'Safe drop to main treasury',
    ])->assertCreated()
        ->assertJsonPath('data.type', 'SAFE_DROP')
        ->assertJsonPath('data.amount', 50);

    // Blind close shift:
    // Expected cash formula: Opening Float (100) + Net Cash Sales (200) - Safe Drop (50) = 250.00
    // Actual counted cash = 240.00 (blind count with 10.00 deficit)
    $closeUrl = "http://shifts-3.example.test/api/v1/shifts/{$shiftId}/close";
    $closeRes = $this->actingAs($user)->postJson($closeUrl, [
        'actual_counted_cash' => 240.00,
        'cash_sales'          => 200.00,
        'cash_returns'        => 0.00,
        'card_sales'          => 150.00,
        'total_orders'        => 12,
        'variance_reason'     => 'Minor cash discrepancy at checkout',
    ]);

    $closeRes->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonPath('data.opening_float', 100)
        ->assertJsonPath('data.expected_cash_in_drawer', 250)
        ->assertJsonPath('data.actual_counted_cash', 240)
        ->assertJsonPath('data.cash_variance', -10)
        ->assertJsonPath('data.status', 'CLOSED');

    $tenant->run(function () use ($shiftId): void {
        $shift = Shift::query()->with('reconciliation')->findOrFail($shiftId);
        expect($shift->status)->toBe('CLOSED')
            ->and($shift->closed_at)->not->toBeNull()
            ->and((float) $shift->reconciliation->expected_cash_in_drawer)->toBe(250.00)
            ->and((float) $shift->reconciliation->actual_counted_cash)->toBe(240.00)
            ->and((float) $shift->reconciliation->cash_variance)->toBe(-10.00);
    });

    // Generate Z-Report (E11.6)
    $zReportUrl = "http://shifts-3.example.test/api/v1/shifts/{$shiftId}/z-report";
    $zReportRes = $this->actingAs($user)->getJson($zReportUrl);

    $zReportRes->assertOk()
        ->assertJsonPath('data.report_type', 'Z_REPORT')
        ->assertJsonPath('data.is_immutable', true)
        ->assertJsonPath('data.cash_summary.opening_float', 100)
        ->assertJsonPath('data.cash_summary.expected_cash_in_drawer', 250)
        ->assertJsonPath('data.cash_summary.actual_counted_cash', 240)
        ->assertJsonPath('data.cash_summary.cash_variance', -10)
        ->assertJsonPath('data.sales_summary.card_sales', 150);
});
