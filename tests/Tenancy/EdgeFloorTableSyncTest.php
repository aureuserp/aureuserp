<?php

declare(strict_types=1);

use App\Actions\Edge\PullSyncUpdates;
use App\Jobs\ProvisionTenantDatabase;
use App\Models\EdgeDevice;
use App\Models\Tenant;
use Tests\TenancyTestCase;
use Webkul\RestaurantTables\Models\Floor;
use Webkul\RestaurantTables\Models\RestaurantTable;
use Webkul\Support\Models\Company;

uses(TenancyTestCase::class);

it('generates internal table codes and syncs tenant floors and tables to edge', function (): void {
    $tenant = Tenant::query()->create(['id' => 'edge-floor-table-sync']);
    ProvisionTenantDatabase::dispatchSync($tenant->getTenantKey());

    $result = $tenant->run(function (): array {
        $company = Company::query()->firstOrFail();
        $floor = Floor::query()->create([
            'company_id' => $company->getKey(),
            'code'       => 'MAIN',
            'name'       => 'Main',
            'sort'       => 1,
            'is_active'  => true,
        ]);
        $table = RestaurantTable::query()->create([
            'floor_id'  => $floor->getKey(),
            'name'      => 'Table 1',
            'capacity'  => 4,
            'shape'     => 'square',
            'is_active' => true,
        ]);
        $device = EdgeDevice::query()->create([
            'name'       => 'Main Branch Edge',
            'type'       => 'pos',
            'status'     => 'active',
            'company_id' => $company->getKey(),
            'abilities'  => ['edge:sync'],
        ]);

        return [
            'table'    => $table->toArray(),
            'snapshot' => app(PullSyncUpdates::class)->execute($device),
        ];
    });

    $floors = data_get($result, 'snapshot.configuration.sections.floors');
    $tables = data_get($result, 'snapshot.configuration.sections.tables');

    expect($result['table']['locator'])->toBeUuid()
        ->and($result['table']['code'])->toStartWith('TBL-')
        ->and($floors)->toHaveCount(1)
        ->and($floors[0])->toMatchArray(['code' => 'MAIN', 'name' => 'Main'])
        ->and($tables)->toHaveCount(1)
        ->and($tables[0])->toMatchArray([
            'id'           => $result['table']['locator'],
            'code'         => $result['table']['code'],
            'table_number' => 'Table 1',
            'floor_code'   => 'MAIN',
            'floor_name'   => 'Main',
            'capacity'     => 4,
        ]);
});
