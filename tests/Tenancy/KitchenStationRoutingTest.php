<?php

declare(strict_types=1);

use App\Models\Tenant;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;
use Stancl\Tenancy\Jobs\CreateDatabase;
use Tests\TenancyTestCase;
use Webkul\RestaurantKds\Actions\SaveStation;

uses(TenancyTestCase::class);

beforeEach(function (): void {
    $tenant = Tenant::query()->create(['id' => 'kitchen-routing']);
    app()->call([new CreateDatabase($tenant), 'handle']);
    tenancy()->initialize($tenant);

    Schema::create('restaurant_pos_profiles', function (Blueprint $table): void {
        $table->id();
    });
    Schema::create('products_categories', function (Blueprint $table): void {
        $table->id();
    });
    Schema::create('products_products', function (Blueprint $table): void {
        $table->id();
        $table->foreignId('category_id')->nullable();
        $table->boolean('enable_sales')->default(true);
    });
    Schema::create('restaurant_kds_stations', function (Blueprint $table): void {
        $table->id();
        $table->foreignId('profile_id');
        $table->string('code');
        $table->string('name');
        $table->string('display_mode')->default('station');
        $table->unsignedInteger('target_seconds')->default(600);
        $table->json('settings')->nullable();
        $table->boolean('is_active')->default(true);
        $table->unsignedInteger('sort')->default(0);
        $table->timestamps();
    });
    Schema::create('restaurant_kds_routing_rules', function (Blueprint $table): void {
        $table->id();
        $table->foreignId('station_id');
        $table->foreignId('product_id')->nullable();
        $table->foreignId('product_category_id')->nullable();
        $table->string('order_type')->nullable();
        $table->unsignedInteger('priority')->default(0);
        $table->boolean('is_active')->default(true);
        $table->timestamps();
    });

    Schema::getConnection()->table('restaurant_pos_profiles')->insert(['id' => 1]);
    Schema::getConnection()->table('products_categories')->insert(['id' => 10]);
    Schema::getConnection()->table('products_products')->insert([
        'id' => 100, 'category_id' => 10, 'enable_sales' => true,
    ]);
});

it('prevents a product from being routed to another preparation station through its category', function (): void {
    $action = app(SaveStation::class);

    $action->execute([
        'profile_id'     => 1, 'code' => 'grill', 'name' => 'Grill', 'display_mode' => 'station',
        'target_seconds' => 600, 'routing_rules' => [['product_category_id' => 10]],
    ]);

    expect(fn () => $action->execute([
        'profile_id'     => 1, 'code' => 'fryer', 'name' => 'Fryer', 'display_mode' => 'station',
        'target_seconds' => 600, 'routing_rules' => [['product_id' => 100]],
    ]))->toThrow(ValidationException::class, 'already routed');
});

it('allows expo to observe routed products without owning their route', function (): void {
    $action = app(SaveStation::class);

    $action->execute([
        'profile_id'     => 1, 'code' => 'grill', 'name' => 'Grill', 'display_mode' => 'station',
        'target_seconds' => 600, 'routing_rules' => [['product_id' => 100]],
    ]);

    $expo = $action->execute([
        'profile_id'     => 1, 'code' => 'expo', 'name' => 'Expo', 'display_mode' => 'expo',
        'target_seconds' => 600, 'routing_rules' => [['product_id' => 100]],
    ]);

    expect($expo->routingRules)->toHaveCount(1);
});
