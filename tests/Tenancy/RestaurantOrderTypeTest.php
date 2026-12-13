<?php

declare(strict_types=1);

use App\Jobs\ProvisionTenantDatabase;
use App\Models\EdgeDevice;
use App\Models\Tenant;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TenancyTestCase;
use Webkul\RestaurantPos\Actions\AssignOrderType;
use Webkul\RestaurantPos\Models\OrderType;
use Webkul\RestaurantPos\Models\OrderTypeAssignment;

uses(TenancyTestCase::class);

function setupRestaurantPosTables(): void
{
    if (! Schema::hasTable('restaurant_pos_order_types')) {
        (require base_path('plugins/webkul/restaurant-pos/database/migrations/tenant/2026_09_25_110000_create_restaurant_pos_order_types_table.php'))->up();
    }
    if (! Schema::hasTable('restaurant_pos_order_type_assignments')) {
        (require base_path('plugins/webkul/restaurant-pos/database/migrations/tenant/2026_09_25_110001_create_restaurant_pos_order_type_assignments_table.php'))->up();
    }
}

it('creates and manages restaurant order types with requirements', function (): void {
    $tenant = Tenant::query()->create(['id' => 'ordertype-tenant']);
    ProvisionTenantDatabase::dispatchSync($tenant->getTenantKey());

    $tenant->run(function (): void {
        setupRestaurantPosTables();

        $dineIn = OrderType::query()->create([
            'code'                      => 'dine_in',
            'name'                      => 'Dine In',
            'name_ar'                   => 'صالة',
            'name_en'                   => 'Dine In',
            'is_active'                 => true,
            'requires_table'            => true,
            'requires_customer'         => false,
            'requires_delivery_address' => false,
            'sort_order'                => 1,
            'color'                     => '#10B981',
        ]);

        $takeaway = OrderType::query()->create([
            'code'                      => 'takeaway',
            'name'                      => 'Takeaway',
            'name_ar'                   => 'سفري',
            'name_en'                   => 'Takeaway',
            'is_active'                 => true,
            'requires_table'            => false,
            'requires_customer'         => false,
            'requires_delivery_address' => false,
            'sort_order'                => 2,
        ]);

        $delivery = OrderType::query()->create([
            'code'                      => 'delivery',
            'name'                      => 'Delivery',
            'name_ar'                   => 'توصيل',
            'name_en'                   => 'Delivery',
            'is_active'                 => true,
            'requires_table'            => false,
            'requires_customer'         => true,
            'requires_delivery_address' => true,
            'sort_order'                => 3,
        ]);

        expect(OrderType::query()->count())->toBe(3)
            ->and($dineIn->requires_table)->toBeTrue()
            ->and($takeaway->requires_table)->toBeFalse()
            ->and($delivery->requires_delivery_address)->toBeTrue();
    });
});

it('assigns order type to an order number and links them accurately', function (): void {
    $tenant = Tenant::query()->create(['id' => 'ordertype-assign-tenant']);
    ProvisionTenantDatabase::dispatchSync($tenant->getTenantKey());

    $tenant->run(function (): void {
        setupRestaurantPosTables();

        $orderType = OrderType::query()->create([
            'code'           => 'dine_in',
            'name'           => 'Dine In',
            'name_ar'        => 'صالة',
            'requires_table' => true,
        ]);

        $assignment = app(AssignOrderType::class)->execute([
            'order_number'    => 'ORD-771101',
            'order_uuid'      => '019dd35e-c3f4-7000-8000-000000000010',
            'order_type_id'   => $orderType->getKey(),
            'table_id'        => 5,
            'table_name'      => 'T-05',
            'covers_count'    => 4,
            'guest_name'      => 'Mohamed Ali',
            'notes'           => 'VIP table near window',
        ]);

        expect($assignment->order_number)->toBe('ORD-771101')
            ->and($assignment->orderType->code)->toBe('dine_in')
            ->and($assignment->table_name)->toBe('T-05')
            ->and($assignment->covers_count)->toBe(4);

        // Updating the same order number modifies without duplicate row
        app(AssignOrderType::class)->execute([
            'order_number' => 'ORD-771101',
            'order_type_id'=> $orderType->getKey(),
            'table_name'   => 'T-05 (Updated)',
            'covers_count' => 6,
        ]);

        expect(OrderTypeAssignment::query()->count())->toBe(1)
            ->and(OrderTypeAssignment::query()->first()->table_name)->toBe('T-05 (Updated)')
            ->and(OrderTypeAssignment::query()->first()->covers_count)->toBe(6);
    });
});

it('syncs orders from edge and assigns order types and posts accounting idempotently', function (): void {
    $tenant = Tenant::query()->create(['id' => 'ordertype-sync-tenant']);
    ProvisionTenantDatabase::dispatchSync($tenant->getTenantKey());
    $tenant->domains()->create(['domain' => 'ordertype-sync-tenant.example.test']);

    // Setup accounting tables mock in tenant DB for E10 test
    $tenant->run(function (): void {
        setupRestaurantPosTables();

        if (! Schema::hasTable('accounts_account_moves')) {
            Schema::create('accounts_account_moves', function (Blueprint $table): void {
                $table->id();
                $table->string('name')->nullable();
                $table->string('reference')->unique();
                $table->string('move_type')->default('out_invoice');
                $table->string('state')->default('draft');
                $table->string('payment_state')->default('not_paid');
                $table->decimal('amount_untaxed', 15, 4)->default(0);
                $table->decimal('amount_tax', 15, 4)->default(0);
                $table->decimal('amount_total', 15, 4)->default(0);
                $table->date('date')->nullable();
                $table->timestamps();
            });
        }
    });

    $token = $tenant->run(function (): string {
        $device = EdgeDevice::query()->create([
            'name'      => 'Terminal 1',
            'type'      => 'pos',
            'status'    => 'active',
            'abilities' => ['edge:sync'],
        ]);

        return $device->createToken('edge-token', ['edge:sync'])->plainTextToken;
    });

    $url = 'http://ordertype-sync-tenant.example.test/api/v1/edge/sync/events';
    $payload = [
        'events' => [
            [
                'event_id'          => '019dd35e-c3f4-7000-8000-000000000021',
                'aggregate_type'    => 'sale_order',
                'aggregate_id'      => 'ORD-990001',
                'aggregate_version' => 1,
                'event_type'        => 'sale_order.created',
                'schema_version'    => 1,
                'occurred_at'       => now()->toIso8601String(),
                'payload'           => [
                    'order_number'   => 'ORD-990001',
                    'order_uuid'     => '019dd35e-c3f4-7000-8000-000000000021',
                    'order_type'     => 'dine_in',
                    'table_name'     => 'طاولة 3',
                    'covers_count'   => 3,
                    'customer_name'  => 'أحمد محمود',
                    'order_status'   => 'PREPARING',
                    'payment_status' => 'PAID',
                    'subtotal'       => 200.0,
                    'tax_amount'     => 28.0,
                    'total'          => 228.0,
                    'items'          => [
                        ['item_id' => 1, 'quantity' => 2, 'unit_price' => 100.0],
                    ],
                ],
            ],
        ],
    ];

    // First push: accepts event, assigns order type, posts accounting move
    $this->withToken($token)
        ->postJson($url, $payload)
        ->assertStatus(202)
        ->assertJsonPath('accepted', 1);

    $tenant->run(function (): void {
        // 1. Verify order type assignment
        $assignment = OrderTypeAssignment::query()->where('order_number', 'ORD-990001')->first();
        expect($assignment)->not->toBeNull()
            ->and($assignment->table_name)->toBe('طاولة 3')
            ->and($assignment->covers_count)->toBe(3)
            ->and($assignment->orderType->code)->toBe('dine_in');

        // 2. Verify ERP accounting move
        $move = DB::table('accounts_account_moves')->where('reference', 'POS-ORD-990001')->first();
        expect($move)->not->toBeNull()
            ->and((float) $move->amount_total)->toBe(228.0)
            ->and($move->state)->toBe('posted');

        expect(DB::table('accounts_account_moves')->count())->toBe(1);
    });

    // Replay the EXACT same event (simulating network retry)
    $this->withToken($token)
        ->postJson($url, $payload)
        ->assertStatus(202)
        ->assertJsonPath('accepted', 0)
        ->assertJsonPath('duplicates', 1);

    // E10 Idempotency verification: accounting moves count MUST still be 1 (No duplicate posting!)
    $tenant->run(function (): void {
        expect(DB::table('accounts_account_moves')->count())->toBe(1);
        expect(OrderTypeAssignment::query()->count())->toBe(1);
    });

    // Send refund event
    $refundPayload = [
        'events' => [
            [
                'event_id'          => '019dd35e-c3f4-7000-8000-000000000022',
                'aggregate_type'    => 'sale_order',
                'aggregate_id'      => 'ORD-990001',
                'aggregate_version' => 2,
                'event_type'        => 'sale_order.refunded',
                'schema_version'    => 1,
                'occurred_at'       => now()->toIso8601String(),
                'payload'           => [
                    'order_number' => 'ORD-990001',
                    'refund_reason'=> 'Customer return',
                ],
            ],
        ],
    ];

    $this->withToken($token)
        ->postJson($url, $refundPayload)
        ->assertStatus(202)
        ->assertJsonPath('accepted', 1);

    // Verify refund move created
    $tenant->run(function (): void {
        $refundMove = DB::table('accounts_account_moves')->where('reference', 'REFUND-POS-ORD-990001')->first();
        expect($refundMove)->not->toBeNull()
            ->and($refundMove->move_type)->toBe('out_refund')
            ->and((float) $refundMove->amount_untaxed)->toBe(200.0)
            ->and((float) $refundMove->amount_tax)->toBe(28.0)
            ->and((float) $refundMove->amount_total)->toBe(228.0);

        expect(DB::table('accounts_account_moves')->count())->toBe(2);
    });
});
