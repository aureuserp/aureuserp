<?php

declare(strict_types=1);

use App\Actions\Edge\ProcessSyncInboxEvents;
use App\Actions\Edge\PullSyncUpdates;
use App\Jobs\ProvisionTenantDatabase;
use App\Models\EdgeDevice;
use App\Models\Tenant;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Tests\TenancyTestCase;
use Webkul\Security\Models\User;
use Webkul\Support\Models\Company;

uses(TenancyTestCase::class);

it('syncs tenant staff identifiers permissions and offline verifiers to edge without web passwords', function (): void {
    $tenant = Tenant::query()->create(['id' => 'edge-staff-auth']);
    ProvisionTenantDatabase::dispatchSync($tenant->getTenantKey());

    [$staff, $waitlistCount] = $tenant->run(function (): array {
        $company = Company::query()->firstOrFail();
        $userId = DB::table('users')->insertGetId([
            'name'               => 'Dining Room Waiter',
            'email'              => 'waiter@example.test',
            'password'           => Hash::make('web-password'),
            'user_id'            => 'WTR001',
            'is_active'          => true,
            'default_company_id' => $company->getKey(),
            'created_at'         => now(),
            'updated_at'         => now(),
        ]);
        $user = User::query()->findOrFail($userId);
        $user->edge_pin = '4826';
        $user->saveQuietly();
        $user->allowedCompanies()->syncWithoutDetaching([$company->getKey()]);
        $user->assignRole(Role::query()->create(['name' => 'waiter', 'guard_name' => 'web']));

        $device = EdgeDevice::query()->create([
            'name'       => 'Restaurant Edge',
            'type'       => 'pos',
            'status'     => 'active',
            'company_id' => $company->getKey(),
            'abilities'  => ['edge:sync'],
        ]);

        $snapshot = app(PullSyncUpdates::class)->execute($device);

        app(ProcessSyncInboxEvents::class)->process([
            'event_id'          => '019dd35e-c3f4-7000-8000-000000000099',
            'aggregate_type'    => 'waitlist_entry',
            'aggregate_id'      => '019dd35e-c3f4-7000-8000-000000000100',
            'aggregate_version' => 1,
            'event_type'        => 'waitlist.entry_upserted',
            'schema_version'    => 1,
            'occurred_at'       => now()->toIso8601String(),
            'payload'           => [
                'id'                     => '019dd35e-c3f4-7000-8000-000000000100',
                'guest_name'             => 'Ahmed Guest',
                'party_size'             => 4,
                'estimated_wait_minutes' => 20,
                'status'                 => 'WAITING',
                'version'                => 1,
                'requested_at'           => now()->toIso8601String(),
                'updated_at'             => now()->toIso8601String(),
            ],
        ], $device);

        return [
            collect(data_get($snapshot, 'configuration.sections.staff_users'))->firstWhere('user_id', 'WTR001'),
            DB::table('restaurant_waitlist_entries')->where('public_id', '019dd35e-c3f4-7000-8000-000000000100')->count(),
        ];
    });

    expect($staff)->toBeArray()
        ->and($staff['cloud_user_id'])->not->toBeNull()
        ->and($staff['user_id'])->toBe('WTR001')
        ->and($staff['password_hash'])->toStartWith('pbkdf2-sha256$210000$')
        ->and($staff['can_login_offline'])->toBeTrue()
        ->and($staff['capabilities'])->toContain('edge.tables.view')
        ->and($staff)->not->toHaveKey('password')
        ->and($waitlistCount)->toBe(1);
});
