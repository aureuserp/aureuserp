<?php

declare(strict_types=1);

use App\Jobs\ProvisionTenantDatabase;
use App\Models\EdgeDevice;
use App\Models\Tenant;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TenancyTestCase;
use Webkul\Inventory\Models\Location;
use Webkul\Inventory\Models\Move;
use Webkul\Inventory\Models\Product as InventoryProduct;
use Webkul\Inventory\Models\ProductQuantity;
use Webkul\Product\Models\Product;
use Webkul\RestaurantPos\Actions\RecordInventoryWaste;
use Webkul\RestaurantPos\Models\RestaurantInventoryConsumption;
use Webkul\RestaurantPos\Models\RestaurantInventoryWaste;
use Webkul\RestaurantPos\Models\RestaurantRecipe;
use Webkul\RestaurantPos\Models\RestaurantRecipeItem;
use Webkul\Support\Models\Company;
use Webkul\Support\Models\UOM;

uses(TenancyTestCase::class);

function setupRestaurantRecipeAndInventoryTables(): void
{
    if (! Schema::hasTable('restaurant_pos_order_types')) {
        (require base_path('plugins/webkul/restaurant-pos/database/migrations/tenant/2026_09_25_110000_create_restaurant_pos_order_types_table.php'))->up();
    }
    if (! Schema::hasTable('restaurant_pos_order_type_assignments')) {
        (require base_path('plugins/webkul/restaurant-pos/database/migrations/tenant/2026_09_25_110001_create_restaurant_pos_order_type_assignments_table.php'))->up();
    }
    if (! Schema::hasTable('restaurant_pos_recipes')) {
        (require base_path('plugins/webkul/restaurant-pos/database/migrations/tenant/2026_09_25_120000_create_restaurant_pos_recipes_tables.php'))->up();
    }

    if (! Schema::hasTable('products_products')) {
        Schema::create('products_products', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->decimal('price', 15, 4)->default(0);
            $table->boolean('enable_sales')->default(true);
            $table->timestamps();
        });
    }

    if (! Schema::hasTable('inventories_product_quantities')) {
        Schema::create('inventories_product_quantities', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('product_id');
            $table->decimal('quantity', 15, 4)->default(0);
            $table->foreignId('company_id')->nullable();
            $table->timestamps();
        });
    }
}

it('creates and manages restaurant recipes with ingredients and waste percentages', function (): void {
    $tenant = Tenant::query()->create(['id' => 'recipe-tenant']);
    ProvisionTenantDatabase::dispatchSync($tenant->getTenantKey());

    $tenant->run(function (): void {
        setupRestaurantRecipeAndInventoryTables();

        // 1. Create Finished Meal & Raw Ingredients
        $burgerProduct = Product::factory()->create(['name' => 'Double Deluxe Beef Burger', 'price' => 165.0])->getKey();
        $pattyRaw = Product::factory()->create(['name' => 'Beef Patty', 'price' => 25.0])->getKey();
        $bunRaw = Product::factory()->create(['name' => 'Burger Bun', 'price' => 5.0])->getKey();

        // 2. Create Recipe
        $recipe = RestaurantRecipe::query()->create([
            'product_id'     => $burgerProduct,
            'name'           => 'Double Deluxe Recipe',
            'yield_quantity' => 1.0,
            'estimated_cost' => 55.0,
            'is_active'      => true,
        ]);

        $recipe->items()->createMany([
            [
                'raw_product_id' => $pattyRaw,
                'quantity'       => 2.0,
                'waste_percent'  => 5.0, // 5% cooking shrinkage
                'unit_cost'      => 25.0,
            ],
            [
                'raw_product_id' => $bunRaw,
                'quantity'       => 1.0,
                'waste_percent'  => 0.0,
                'unit_cost'      => 5.0,
            ],
        ]);

        expect(RestaurantRecipe::query()->count())->toBe(1)
            ->and($recipe->items)->toHaveCount(2)
            ->and((float) $recipe->items->first()->quantity)->toBe(2.0)
            ->and((float) $recipe->items->first()->waste_percent)->toBe(5.0);
    });
});

it('automatically consumes raw ingredients upon syncing order created from Edge idempotently', function (): void {
    $tenant = Tenant::query()->create(['id' => 'inventory-sync-tenant']);
    ProvisionTenantDatabase::dispatchSync($tenant->getTenantKey());
    $tenant->domains()->create(['domain' => 'inventory-sync-tenant.example.test']);

    $tenant->run(function (): void {
        setupRestaurantRecipeAndInventoryTables();

        // Create Burger & Raw Ingredients
        $burgerId = Product::factory()->create(['name' => 'Double Burger', 'price' => 165.0])->getKey();
        $pattyId = Product::factory()->create(['name' => 'Beef Patty', 'price' => 25.0])->getKey();
        $bunId = Product::factory()->create(['name' => 'Burger Bun', 'price' => 5.0])->getKey();

        // Initial inventory stock
        DB::table('inventories_product_quantities')->insert([
            ['product_id' => $pattyId, 'location_id' => 12, 'quantity' => 100.0, 'incoming_at' => now(), 'created_at' => now(), 'updated_at' => now()],
            ['product_id' => $bunId, 'location_id' => 12, 'quantity' => 50.0, 'incoming_at' => now(), 'created_at' => now(), 'updated_at' => now()],
        ]);

        $recipe = RestaurantRecipe::query()->create([
            'product_id'     => $burgerId,
            'name'           => 'Double Burger Recipe',
            'yield_quantity' => 1.0,
            'is_active'      => true,
        ]);

        RestaurantRecipeItem::query()->create([
            'recipe_id'      => $recipe->id,
            'raw_product_id' => $pattyId,
            'quantity'       => 2.0,
            'waste_percent'  => 0.0,
            'unit_cost'      => 25.0,
        ]);

        RestaurantRecipeItem::query()->create([
            'recipe_id'      => $recipe->id,
            'raw_product_id' => $bunId,
            'quantity'       => 1.0,
            'waste_percent'  => 0.0,
            'unit_cost'      => 5.0,
        ]);
    });

    $token = $tenant->run(function (): string {
        $device = EdgeDevice::query()->create([
            'name'      => 'Register 1',
            'type'      => 'pos',
            'status'    => 'active',
            'abilities' => ['edge:sync'],
        ]);

        return $device->createToken('edge-token', ['edge:sync'])->plainTextToken;
    });

    $url = 'http://inventory-sync-tenant.example.test/api/v1/edge/sync/events';

    // 2 burgers ordered => requires 4 patties, 2 buns
    $orderPayload = [
        'events' => [
            [
                'event_id'          => '019dd35e-c3f4-7000-8000-000000000030',
                'aggregate_type'    => 'sale_order',
                'aggregate_id'      => 'ORD-INV-001',
                'aggregate_version' => 1,
                'event_type'        => 'sale_order.created',
                'schema_version'    => 1,
                'occurred_at'       => now()->toIso8601String(),
                'payload'           => [
                    'order_number' => 'ORD-INV-001',
                    'order_type'   => 'dine_in',
                    'total'        => 330.0,
                    'items'        => [
                        ['product_id' => 1, 'quantity' => 2, 'unit_price' => 165.0],
                    ],
                ],
            ],
        ],
    ];

    // 1. First sync push
    $this->withToken($token)
        ->postJson($url, $orderPayload)
        ->assertStatus(202)
        ->assertJsonPath('accepted', 1);

    $tenant->run(function (): void {
        // Assert consumption logged accurately
        $consumptions = RestaurantInventoryConsumption::query()->where('order_number', 'ORD-INV-001')->get();
        expect($consumptions)->toHaveCount(2);

        $pattyConsumption = $consumptions->firstWhere('raw_product_id', 2);
        expect($pattyConsumption)->not->toBeNull()
            ->and((float) $pattyConsumption->quantity_consumed)->toBe(4.0) // 2 burgers * 2 patties
            ->and($pattyConsumption->state)->toBe('consumed');

        $bunConsumption = $consumptions->firstWhere('raw_product_id', 3);
        expect($bunConsumption)->not->toBeNull()
            ->and((float) $bunConsumption->quantity_consumed)->toBe(2.0); // 2 burgers * 1 bun

        // Assert physical stock decremented in inventories_product_quantities
        $pattyStock = DB::table('inventories_product_quantities')->where('product_id', 2)->value('quantity');
        $bunStock = DB::table('inventories_product_quantities')->where('product_id', 3)->value('quantity');
        expect((float) $pattyStock)->toBe(96.0) // 100 - 4
            ->and((float) $bunStock)->toBe(48.0); // 50 - 2
    });

    // 2. Replay same event (Idempotency check)
    $this->withToken($token)
        ->postJson($url, $orderPayload)
        ->assertStatus(202);

    $tenant->run(function (): void {
        // Quantities and counts must stay EXACTLY identical (no duplicate deduction)
        expect(RestaurantInventoryConsumption::query()->where('order_number', 'ORD-INV-001')->count())->toBe(2);

        $pattyStock = DB::table('inventories_product_quantities')->where('product_id', 2)->value('quantity');
        expect((float) $pattyStock)->toBe(96.0);
    });

    // 3. Refund event: reverses inventory deduction and restores stock
    $refundPayload = [
        'events' => [
            [
                'event_id'          => '019dd35e-c3f4-7000-8000-000000000031',
                'aggregate_type'    => 'sale_order',
                'aggregate_id'      => 'ORD-INV-001',
                'aggregate_version' => 2,
                'event_type'        => 'sale_order.refunded',
                'schema_version'    => 1,
                'occurred_at'       => now()->toIso8601String(),
                'payload'           => [
                    'order_number' => 'ORD-INV-001',
                    'reason'       => 'Customer canceled before prep',
                ],
            ],
        ],
    ];

    $this->withToken($token)
        ->postJson($url, $refundPayload)
        ->assertStatus(202);

    $tenant->run(function (): void {
        // Assert consumption marked reversed
        $consumptions = RestaurantInventoryConsumption::query()->where('order_number', 'ORD-INV-001')->get();
        expect($consumptions->first()->state)->toBe('reversed');

        // Assert physical stock restored back to 100 and 50
        $pattyStock = DB::table('inventories_product_quantities')->where('product_id', 2)->value('quantity');
        $bunStock = DB::table('inventories_product_quantities')->where('product_id', 3)->value('quantity');
        expect((float) $pattyStock)->toBe(100.0)
            ->and((float) $bunStock)->toBe(50.0);
    });
});

it('logs waste and scrap events from Edge and deducts inventory', function (): void {
    $tenant = Tenant::query()->create(['id' => 'waste-sync-tenant']);
    ProvisionTenantDatabase::dispatchSync($tenant->getTenantKey());
    $tenant->domains()->create(['domain' => 'waste-sync-tenant.example.test']);

    $tenant->run(function (): void {
        setupRestaurantRecipeAndInventoryTables();

        $milkId = Product::factory()->create(['name' => 'Fresh Milk', 'price' => 30.0])->getKey();
        DB::table('inventories_product_quantities')->insert(['product_id' => $milkId, 'location_id' => 12, 'quantity' => 20.0, 'incoming_at' => now(), 'created_at' => now(), 'updated_at' => now()]);
    });

    $token = $tenant->run(function (): string {
        $device = EdgeDevice::query()->create([
            'name'      => 'Register 1',
            'type'      => 'pos',
            'status'    => 'active',
            'abilities' => ['edge:sync'],
        ]);

        return $device->createToken('edge-token', ['edge:sync'])->plainTextToken;
    });

    $url = 'http://waste-sync-tenant.example.test/api/v1/edge/sync/events';
    $wastePayload = [
        'events' => [
            [
                'event_id'          => '019dd35e-c3f4-7000-8000-000000000040',
                'aggregate_type'    => 'inventory_waste',
                'aggregate_id'      => 'WASTE-001',
                'aggregate_version' => 1,
                'event_type'        => 'inventory.waste_logged',
                'schema_version'    => 1,
                'occurred_at'       => now()->toIso8601String(),
                'payload'           => [
                    'product_id'  => 1,
                    'quantity'    => 3.0,
                    'reason'      => 'expired',
                    'cost_amount' => 90.0,
                    'logged_by'   => 'Chef Omar',
                    'reference'   => 'WASTE-REF-001',
                ],
            ],
        ],
    ];

    $this->withToken($token)
        ->postJson($url, $wastePayload)
        ->assertStatus(202);

    $tenant->run(function (): void {
        $waste = RestaurantInventoryWaste::query()->where('reference', 'WASTE-REF-001')->first();
        expect($waste)->not->toBeNull()
            ->and((float) $waste->quantity)->toBe(3.0)
            ->and($waste->reason)->toBe('expired')
            ->and($waste->logged_by)->toBe('Chef Omar');

        // Assert stock decremented from 20 to 17
        $stock = DB::table('inventories_product_quantities')->where('product_id', 1)->value('quantity');
        expect((float) $stock)->toBe(17.0);
    });
});

it('records admin waste through an inventory scrap move', function (): void {
    $tenant = Tenant::query()->create(['id' => 'admin-waste-tenant']);
    ProvisionTenantDatabase::dispatchSync($tenant->getTenantKey());

    $tenant->run(function (): void {
        $company = Company::query()->firstOrFail();
        $uom = UOM::query()->firstOrFail();
        $product = InventoryProduct::factory()->create([
            'company_id'  => $company->getKey(),
            'uom_id'      => $uom->getKey(),
            'uom_po_id'   => $uom->getKey(),
            'is_storable' => true,
        ]);
        $source = Location::query()->where('company_id', $company->getKey())->where('is_scrap', false)->firstOrFail();
        $destination = Location::query()->where('company_id', $company->getKey())->where('is_scrap', true)->firstOrFail();

        ProductQuantity::factory()->create([
            'company_id'        => $company->getKey(),
            'product_id'        => $product->getKey(),
            'location_id'       => $source->getKey(),
            'quantity'          => 10,
            'reserved_quantity' => 0,
        ]);

        $waste = app(RecordInventoryWaste::class)->execute([
            'company_id'              => $company->getKey(),
            'product_id'              => $product->getKey(),
            'uom_id'                  => $uom->getKey(),
            'source_location_id'      => $source->getKey(),
            'destination_location_id' => $destination->getKey(),
            'quantity'                => 3,
            'reason'                  => 'prep_waste',
            'cost_amount'             => 12,
        ]);

        expect((float) ProductQuantity::query()->where('product_id', $product->getKey())->where('location_id', $source->getKey())->value('quantity'))->toBe(7.0)
            ->and((float) ProductQuantity::query()->where('product_id', $product->getKey())->where('location_id', $destination->getKey())->value('quantity'))->toBe(3.0)
            ->and(Move::query()->whereHas('scrap', fn ($query) => $query->where('name', $waste->reference))->exists())->toBeTrue()
            ->and($waste->reason)->toBe('prep_waste');
    });
});
