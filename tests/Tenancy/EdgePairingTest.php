<?php

declare(strict_types=1);

use App\Jobs\ProvisionTenantDatabase;
use App\Models\EdgeDevice;
use App\Models\Tenant;
use Tests\TenancyTestCase;
use Webkul\Security\Models\User;

uses(TenancyTestCase::class);

it('pairs an edge device using a valid one-time pairing token and returns credentials and license', function (): void {
    $tenant = Tenant::query()->create(['id' => 'pair-tenant']);
    ProvisionTenantDatabase::dispatchSync($tenant->getTenantKey());
    $tenant->domains()->create(['domain' => 'pair-tenant.example.test']);

    $pairingToken = $tenant->run(function (): string {
        $device = EdgeDevice::query()->create([
            'name'      => 'Main POS Terminal',
            'type'      => 'pos',
            'status'    => 'pending',
            'abilities' => ['edge:sync', 'restaurant-tables:sync'],
        ]);

        $device->createToken('superseded-edge-credential', ['edge:sync']);

        return $device->generatePairingToken(60);
    });

    $url = 'http://pair-tenant.example.test/api/v1/edge/pair';
    $payload = [
        'pairing_token' => $pairingToken,
        'device'        => [
            'fingerprint'  => 'fp-9988776655',
            'hostname'     => 'pos-terminal-01',
            'edge_version' => '2.0.0',
        ],
    ];

    $response = $this->postJson($url, $payload);

    $response->assertOk()
        ->assertJsonStructure([
            'edge_id',
            'tenant_id',
            'branch_id',
            'edge_profile',
            'device_credential',
            'device_signing_key',
            'license',
            'manifest_version',
            'websocket' => ['app_key', 'host', 'port', 'scheme', 'auth_endpoint', 'channel'],
        ])
        ->assertJsonPath('tenant_id', 'pair-tenant')
        ->assertJsonPath('edge_profile', 'POS')
        ->assertJsonPath('website_name', 'pair-tenant.example.test');

    $deviceCredential = $response->json('device_credential');
    expect($deviceCredential)->toBeString()->not->toBeEmpty()
        ->and($response->json('device_signing_key'))->toBeString()->not->toBeEmpty()
        ->and($response->json('websocket.channel'))->toStartWith('private-edge.');

    $tenant->run(function (): void {
        $device = EdgeDevice::query()->firstOrFail();

        expect($device->status)->toBe('active')
            ->and($device->pairing_token)->toBeNull()
            ->and($device->pairing_token_expires_at)->toBeNull()
            ->and($device->metadata['fingerprint'])->toBe('fp-9988776655')
            ->and($device->metadata['hostname'])->toBe('pos-terminal-01')
            ->and($device->signing_secret)->toBeString()->not->toBeEmpty()
            ->and($device->tokens()->count())->toBe(1);
    });

    // Attempting to reuse the one-time token must fail
    $this->postJson($url, $payload)->assertUnprocessable();
});

it('rejects pairing when the pairing token is invalid or expired', function (): void {
    $tenant = Tenant::query()->create(['id' => 'expired-tenant']);
    ProvisionTenantDatabase::dispatchSync($tenant->getTenantKey());
    $tenant->domains()->create(['domain' => 'expired-tenant.example.test']);

    $url = 'http://expired-tenant.example.test/api/v1/edge/pair';

    // Non-existent token
    $this->postJson($url, ['pairing_token' => 'NON-EXISTENT-TOKEN'])->assertUnprocessable();

    // Expired token
    $tenant->run(function (): void {
        $device = EdgeDevice::query()->create([
            'name'                     => 'POS Terminal',
            'type'                     => 'pos',
            'status'                   => 'pending',
            'pairing_token'            => 'PAIR-EXPIRED123',
            'pairing_token_expires_at' => now()->subMinute(),
            'abilities'                => ['edge:sync'],
        ]);
    });

    $this->postJson($url, ['pairing_token' => 'PAIR-EXPIRED123'])->assertUnprocessable();
});

it('rejects pairing when the device is revoked', function (): void {
    $tenant = Tenant::query()->create(['id' => 'revoked-tenant']);
    ProvisionTenantDatabase::dispatchSync($tenant->getTenantKey());
    $tenant->domains()->create(['domain' => 'revoked-tenant.example.test']);

    $tenant->run(function (): void {
        EdgeDevice::query()->create([
            'name'                     => 'POS Terminal',
            'type'                     => 'pos',
            'status'                   => 'revoked',
            'revoked_at'               => now(),
            'pairing_token'            => 'PAIR-REVOKED123',
            'pairing_token_expires_at' => now()->addHour(),
            'abilities'                => ['edge:sync'],
        ]);
    });

    $url = 'http://revoked-tenant.example.test/api/v1/edge/pair';
    $this->postJson($url, ['pairing_token' => 'PAIR-REVOKED123'])->assertUnprocessable();
});

it('allows an admin to generate a new pairing token for an edge device', function (): void {
    $tenant = Tenant::query()->create(['id' => 'admin-pair-tenant']);
    ProvisionTenantDatabase::dispatchSync($tenant->getTenantKey());
    $tenant->domains()->create(['domain' => 'admin-pair-tenant.example.test']);

    [$adminToken, $deviceId] = $tenant->run(function (): array {
        $admin = User::query()->create([
            'name'       => 'Tenant Admin',
            'email'      => 'admin@example.test',
            'password'   => bcrypt('secret'),
            'is_default' => true,
        ]);

        $device = EdgeDevice::query()->create([
            'name'      => 'POS Counter 1',
            'type'      => 'pos',
            'status'    => 'pending',
            'abilities' => ['edge:sync'],
        ]);

        return [$admin->createToken('admin-token', ['manage_edge_devices'])->plainTextToken, $device->getKey()];
    });

    $url = "http://admin-pair-tenant.example.test/admin/api/v1/edge-devices/{$deviceId}/pairing-token";
    $response = $this->withHeaders(['Authorization' => 'Bearer '.$adminToken])->postJson($url);

    $response->assertOk()
        ->assertJsonStructure([
            'data',
            'pairing_token',
            'expires_at',
        ]);

    $generatedToken = $response->json('pairing_token');
    expect($generatedToken)->toStartWith('PAIR-');

    $tenant->run(function () use ($deviceId, $generatedToken): void {
        $device = EdgeDevice::query()->findOrFail($deviceId);
        expect($device->pairing_token)->toBe($generatedToken)
            ->and($device->hasValidPairingToken())->toBeTrue();
    });
});
