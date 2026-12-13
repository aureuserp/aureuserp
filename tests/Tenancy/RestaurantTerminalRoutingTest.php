<?php

declare(strict_types=1);

use App\Actions\Edge\PullSyncUpdates;
use App\Jobs\ProvisionTenantDatabase;
use App\Models\EdgeDevice;
use App\Models\Tenant;
use Database\Factories\UserFactory;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;
use Tests\TenancyTestCase;
use Webkul\RestaurantPos\Actions\AssignOrderType;
use Webkul\RestaurantPos\Models\OrderType;
use Webkul\RestaurantPos\Models\OrderTypeAssignment;
use Webkul\RestaurantPos\Models\Terminal;
use Webkul\RestaurantReports\Services\RestaurantOperationalReport;
use Webkul\Support\Models\Company;

uses(TenancyTestCase::class);

function setupRestaurantTerminalTables(): void
{
    if (! Schema::hasTable('restaurant_pos_profiles')) {
        (require base_path('plugins/webkul/restaurant-pos/database/migrations/tenant/2026_09_23_100000_create_restaurant_pos_profiles_table.php'))->up();
    }
    if (! Schema::hasTable('restaurant_pos_order_types')) {
        (require base_path('plugins/webkul/restaurant-pos/database/migrations/tenant/2026_09_25_110000_create_restaurant_pos_order_types_table.php'))->up();
    }
    if (! Schema::hasTable('restaurant_pos_order_type_assignments')) {
        (require base_path('plugins/webkul/restaurant-pos/database/migrations/tenant/2026_09_25_110001_create_restaurant_pos_order_type_assignments_table.php'))->up();
    }
    (require base_path('plugins/webkul/restaurant-pos/database/migrations/tenant/2026_10_20_000000_create_restaurant_pos_terminals_table.php'))->up();
    (require base_path('plugins/webkul/restaurant-pos/database/migrations/tenant/2026_11_05_154222_add_shift_display_number_to_restaurant_pos_order_type_assignments_table.php'))->up();
}

it('isolates terminal queues by branch scope and records order provenance', function (): void {
    $tenant = Tenant::query()->create(['id' => 'terminal-routing-tenant']);
    config(['tenancy.essential_plugins' => []]);
    ProvisionTenantDatabase::dispatchSync($tenant->getTenantKey());

    $tenant->run(function (): void {
        setupRestaurantTerminalTables();

        $cairoBranch = Company::factory()->create(['currency_id' => null, 'is_active' => true]);
        $gizaBranch = Company::factory()->create(['currency_id' => null, 'is_active' => true]);
        $cashier = UserFactory::new()->create(['name' => 'Call Center Cashier']);
        $otherCashier = UserFactory::new()->create(['name' => 'Hall Cashier']);

        $takeaway = OrderType::query()->create(['code' => 'takeaway', 'name' => 'Takeaway', 'is_active' => true]);
        $dineIn = OrderType::query()->create(['code' => 'dine_in', 'name' => 'Dine In', 'is_active' => true]);

        $edge = EdgeDevice::query()->create([
            'company_id' => $cairoBranch->getKey(),
            'name'       => 'Cairo Edge',
            'type'       => 'server',
            'status'     => 'active',
            'abilities'  => ['edge:sync'],
        ]);

        $terminal = Terminal::query()->create([
            'company_id'               => $cairoBranch->getKey(),
            'edge_device_id'           => $edge->getKey(),
            'code'                     => 'CALL-01',
            'name'                     => 'Call Center 1',
            'order_type_codes'         => ['takeaway'],
            'source_channels'          => ['call_center', 'online'],
            'requires_user_assignment' => true,
            'is_active'                => true,
        ]);
        $terminal->users()->attach($cashier->getKey());

        $assignment = app(AssignOrderType::class)->execute([
            'company_id'        => $cairoBranch->getKey(),
            'edge_device_id'    => $edge->getKey(),
            'terminal_public_id'=> $terminal->public_id,
            'user_id'           => $cashier->getKey(),
            'order_number'      => 'ORD-1001',
            'display_number'    => 'C-001',
            'shift_public_id'   => '019f1234-0000-7000-8000-000000000099',
            'shift_number'      => 'SHF-105',
            'source_code'       => 'C',
            'shift_sequence'    => 1,
            'order_uuid'        => '019f1234-0000-7000-8000-000000000001',
            'order_type_id'     => $takeaway->getKey(),
            'source_channel'    => 'call_center',
            'source_created_at' => now()->subMinute(),
            'metadata'          => ['total' => 125.50],
        ]);

        expect($assignment->company_id)->toBe($cairoBranch->getKey())
            ->and($assignment->terminal_id)->toBe($terminal->getKey())
            ->and($assignment->edge_device_id)->toBe($edge->getKey())
            ->and($assignment->created_by_user_id)->toBe($cashier->getKey())
            ->and($assignment->terminal_code)->toBe('CALL-01')
            ->and($assignment->created_by_user_name)->toBe('Call Center Cashier')
            ->and($assignment->source_channel)->toBe('call_center')
            ->and($assignment->display_number)->toBe('C-001')
            ->and($assignment->shift_number)->toBe('SHF-105')
            ->and($assignment->source_code)->toBe('C')
            ->and($assignment->shift_sequence)->toBe(1);

        expect(fn () => app(AssignOrderType::class)->execute([
            'company_id'        => $cairoBranch->getKey(),
            'edge_device_id'    => $edge->getKey(),
            'terminal_public_id'=> $terminal->public_id,
            'user_id'           => $cashier->getKey(),
            'order_number'      => 'ORD-1001-DUPLICATE',
            'order_uuid'        => '019f1234-0000-7000-8000-000000000002',
            'display_number'    => 'C-001',
            'shift_public_id'   => '019f1234-0000-7000-8000-000000000099',
            'shift_number'      => 'SHF-105',
            'source_code'       => 'C',
            'shift_sequence'    => 1,
            'order_type_id'     => $takeaway->getKey(),
            'source_channel'    => 'call_center',
        ]))->toThrow(QueryException::class);

        expect(fn () => app(AssignOrderType::class)->execute([
            'company_id'        => $cairoBranch->getKey(),
            'terminal_public_id'=> $terminal->public_id,
            'user_id'           => $cashier->getKey(),
            'order_number'      => 'ORD-1002',
            'order_type_id'     => $dineIn->getKey(),
            'source_channel'    => 'call_center',
        ]))->toThrow(ValidationException::class);

        expect(fn () => app(AssignOrderType::class)->execute([
            'company_id'        => $cairoBranch->getKey(),
            'terminal_public_id'=> $terminal->public_id,
            'user_id'           => $otherCashier->getKey(),
            'order_number'      => 'ORD-1003',
            'order_type_id'     => $takeaway->getKey(),
            'source_channel'    => 'online',
        ]))->toThrow(ValidationException::class);

        app(AssignOrderType::class)->execute([
            'company_id'     => $gizaBranch->getKey(),
            'order_number'   => 'ORD-1001',
            'order_type_id'  => $takeaway->getKey(),
            'source_channel' => 'pos',
            'metadata'       => ['total' => 80],
        ]);

        expect(OrderTypeAssignment::query()->where('order_number', 'ORD-1001')->count())->toBe(2);

        $configuration = app(PullSyncUpdates::class)->execute($edge);
        expect($configuration['terminals'])->toHaveCount(1)
            ->and($configuration['terminals'][0]['id'])->toBe($terminal->public_id)
            ->and($configuration['terminals'][0]['users'][0]['id'])->toBe($cashier->getKey());

        $report = app(RestaurantOperationalReport::class)->terminalPerformance(
            now()->subDay(),
            now()->addDay(),
            ['company_id' => $cairoBranch->getKey()],
        );

        expect($report['summary']['orders_count'])->toBe(1)
            ->and($report['summary']['total_sales'])->toBe(125.5)
            ->and($report['by_terminal'][0]['terminal_code'])->toBe('CALL-01')
            ->and($report['by_user'][0]['user_name'])->toBe('Call Center Cashier')
            ->and($report['by_channel'][0]['source_channel'])->toBe('call_center');

        $nextShiftAssignment = app(AssignOrderType::class)->execute([
            'company_id'        => $cairoBranch->getKey(),
            'edge_device_id'    => $edge->getKey(),
            'terminal_public_id'=> $terminal->public_id,
            'user_id'           => $cashier->getKey(),
            'order_number'      => 'ORD-1001-NEXT-SHIFT',
            'order_uuid'        => '019f1234-0000-7000-8000-000000000003',
            'display_number'    => 'C-001',
            'shift_public_id'   => '019f1234-0000-7000-8000-000000000100',
            'shift_number'      => 'SHF-106',
            'source_code'       => 'C',
            'shift_sequence'    => 1,
            'order_type_id'     => $takeaway->getKey(),
            'source_channel'    => 'call_center',
        ]);

        expect($nextShiftAssignment->display_number)->toBe('C-001')
            ->and($nextShiftAssignment->shift_number)->toBe('SHF-106');
    });
});
