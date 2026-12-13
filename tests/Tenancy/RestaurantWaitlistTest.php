<?php

declare(strict_types=1);

use App\Jobs\ProvisionTenantDatabase;
use App\Models\Tenant;
use Illuminate\Validation\ValidationException;
use Tests\TenancyTestCase;
use Webkul\RestaurantTables\Models\Floor;
use Webkul\RestaurantTables\Models\RestaurantTable;
use Webkul\RestaurantTables\Models\WaitlistEntry;
use Webkul\Support\Models\Company;

uses(TenancyTestCase::class);

it('tracks a waitlist guest lifecycle with audit timestamps and versions', function (): void {
    $tenant = Tenant::query()->create(['id' => 'waitlist-tenant']);
    ProvisionTenantDatabase::dispatchSync($tenant->getTenantKey());

    $tenant->run(function (): void {
        $company = Company::query()->firstOrFail();
        $floor = Floor::query()->create(['company_id' => $company->getKey(), 'code' => 'MAIN', 'name' => 'Main']);
        $table = RestaurantTable::query()->create(['floor_id' => $floor->getKey(), 'code' => 'T1', 'name' => 'Table 1', 'capacity' => 4]);
        $entry = WaitlistEntry::query()->create([
            'company_id'             => $company->getKey(),
            'table_id'               => $table->getKey(),
            'guest_name'             => 'Ahmed',
            'party_size'             => 4,
            'estimated_wait_minutes' => 20,
            'status'                 => 'waiting',
        ]);

        expect($entry->public_id)->not->toBeEmpty()
            ->and($entry->version)->toBe(1)
            ->and($entry->requested_at)->not->toBeNull();

        $entry->update(['status' => 'notified']);
        expect($entry->refresh()->version)->toBe(2)
            ->and($entry->notified_at)->not->toBeNull();

        $entry->update(['status' => 'seated']);
        expect($entry->refresh()->version)->toBe(3)
            ->and($entry->seated_at)->not->toBeNull();
    });
});

it('rejects a waitlist table from another company', function (): void {
    $tenant = Tenant::query()->create(['id' => 'waitlist-scope-tenant']);
    ProvisionTenantDatabase::dispatchSync($tenant->getTenantKey());

    $tenant->run(function (): void {
        $firstCompany = Company::query()->firstOrFail();
        $secondCompany = Company::factory()->create();
        $floor = Floor::query()->create(['company_id' => $firstCompany->getKey(), 'code' => 'MAIN', 'name' => 'Main']);
        $table = RestaurantTable::query()->create(['floor_id' => $floor->getKey(), 'code' => 'T1', 'name' => 'Table 1', 'capacity' => 4]);

        expect(fn () => WaitlistEntry::query()->create([
            'company_id' => $secondCompany->getKey(),
            'table_id'   => $table->getKey(),
            'guest_name' => 'Guest',
            'party_size' => 2,
            'status'     => 'waiting',
        ]))->toThrow(ValidationException::class);
    });
});
