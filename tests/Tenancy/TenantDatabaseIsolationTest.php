<?php

declare(strict_types=1);

use App\Http\Middleware\InitializeTenancyForLivewireRequest;
use App\Jobs\ProvisionTenantDatabase;
use App\Models\Tenant;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Request;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Livewire\Livewire;
use Stancl\Tenancy\Middleware\InitializeTenancyByDomain;
use Stancl\Tenancy\Middleware\PreventAccessFromCentralDomains;
use Tests\TenancyTestCase;
use Webkul\PluginManager\PackageServiceProvider;

uses(TenancyTestCase::class);

it('keeps tenant livewire requests on the central session store and restores tenancy', function () {
    expect(config('session.connection'))
        ->toBe(config('tenancy.database.central_connection'))
        ->and(Livewire::getPersistentMiddleware())
        ->toContain(PreventAccessFromCentralDomains::class, InitializeTenancyByDomain::class);
});

it('initializes the tenant before starting a livewire session', function () {
    $tenant = Tenant::create(['id' => 'livewire-session']);
    $tenant->domains()->create(['domain' => 'livewire-session.example.test']);
    ProvisionTenantDatabase::dispatchSync($tenant->getTenantKey());

    $webMiddleware = app('router')->getMiddlewareGroups()['web'];
    $tenancyMiddlewarePosition = array_search(InitializeTenancyForLivewireRequest::class, $webMiddleware, true);
    $sessionMiddlewarePosition = array_search(StartSession::class, $webMiddleware, true);

    expect($tenancyMiddlewarePosition)
        ->not->toBeFalse()
        ->toBeLessThan($sessionMiddlewarePosition);

    $request = Request::create('http://livewire-session.example.test/livewire/update', 'POST');
    $request->headers->set('X-Livewire', '1');

    app(InitializeTenancyForLivewireRequest::class)->handle($request, function () use ($tenant) {
        expect(tenancy()->initialized)->toBeTrue()
            ->and(tenancy()->tenant->getTenantKey())->toBe($tenant->getTenantKey())
            ->and(DB::getDefaultConnection())->toBe('tenant');

        return response()->noContent();
    });
});

it('stores each tenant users in a separate database', function () {
    $firstTenant = Tenant::create(['id' => 'first']);
    $secondTenant = Tenant::create(['id' => 'second']);
    ProvisionTenantDatabase::dispatchSync($firstTenant->getTenantKey());
    ProvisionTenantDatabase::dispatchSync($secondTenant->getTenantKey());

    $firstTenant->run(function (): void {
        expect(Schema::hasTable('plugins'))->toBeTrue();

        DB::table('users')->insert([
            'name'     => 'First tenant user',
            'email'    => 'owner@example.com',
            'password' => 'secret',
        ]);

        expect(DB::table('users')->pluck('name')->all())
            ->toBe(['First tenant user']);
    });

    $secondTenant->run(function (): void {
        expect(DB::table('users')->count())->toBe(0);

        DB::table('users')->insert([
            'name'     => 'Second tenant user',
            'email'    => 'owner@example.com',
            'password' => 'secret',
        ]);

        expect(DB::table('users')->pluck('name')->all())
            ->toBe(['Second tenant user']);
    });

    $firstTenant->run(function (): void {
        expect(DB::table('users')->pluck('name')->all())
            ->toBe(['First tenant user']);
    });

    expect($firstTenant->database()->getName())
        ->not->toBe($secondTenant->database()->getName());

    $firstTenantDatabase = database_path($firstTenant->database()->getName());
    $firstTenant->delete();

    expect($firstTenantDatabase)->toBeFile();
});

it('resolves tenant routes by domain and rejects central domains', function () {
    $tenant = Tenant::create(['id' => 'restaurant']);
    $tenant->domains()->create(['domain' => 'restaurant.example.test']);

    $this->get('http://restaurant.example.test/tenant/health')
        ->assertOk()
        ->assertExactJson([
            'status'    => 'ok',
            'tenant_id' => 'restaurant',
        ]);

    $this->get('http://localhost/tenant/health')->assertNotFound();
});

it('serves the marketing homepage only from central domains', function () {
    $tenant = Tenant::create(['id' => 'tenant-homepage']);
    $tenant->domains()->create(['domain' => 'tenant-homepage.example.test']);
    ProvisionTenantDatabase::dispatchSync($tenant->getTenantKey());

    $tenant->run(function (): void {
        $partnerId = DB::table('partners_partners')->insertGetId([
            'account_type' => 'company',
            'sub_type'     => 'company',
            'name'         => 'Aster Market',
            'created_at'   => now(),
            'updated_at'   => now(),
        ]);

        $companyId = DB::table('companies')->insertGetId([
            'name'          => 'Aster Market',
            'business_type' => 'retail',
            'company_id'    => 'aster-market',
            'partner_id'    => $partnerId,
            'is_active'     => true,
            'created_at'    => now(),
            'updated_at'    => now(),
        ]);

        if (! Schema::hasTable('restaurant_pos_profiles')) {
            Schema::create('restaurant_pos_profiles', function (Blueprint $table): void {
                $table->id();
                $table->unsignedBigInteger('company_id');
                $table->string('code');
                $table->string('name');
                $table->json('enabled_order_types');
                $table->json('settings')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('restaurant_pos_catalog_publications')) {
            Schema::create('restaurant_pos_catalog_publications', function (Blueprint $table): void {
                $table->id();
                $table->unsignedBigInteger('profile_id');
                $table->unsignedBigInteger('version');
                $table->char('checksum', 64);
                $table->json('payload');
                $table->timestamp('published_at');
                $table->timestamps();
            });
        }

        $profileId = DB::table('restaurant_pos_profiles')->insertGetId([
            'company_id'         => $companyId,
            'code'               => 'aster-public',
            'name'               => 'Aster Market',
            'enabled_order_types'=> json_encode(['takeaway'], JSON_THROW_ON_ERROR),
            'settings'           => json_encode([], JSON_THROW_ON_ERROR),
            'is_active'          => true,
            'created_at'         => now(),
            'updated_at'         => now(),
        ]);

        DB::table('restaurant_pos_catalog_publications')->insert([
            'profile_id'  => $profileId,
            'version'     => 1,
            'checksum'    => str_repeat('a', 64),
            'payload'     => json_encode([
                'products' => [
                    [
                        'name'        => 'Fresh Coffee',
                        'category'    => 'Hot Drinks',
                        'description' => 'Roasted daily',
                        'price'       => 45,
                    ],
                ],
                'menus' => [],
            ], JSON_THROW_ON_ERROR),
            'published_at' => now(),
            'created_at'   => now(),
            'updated_at'   => now(),
        ]);

        $oldProfileId = DB::table('restaurant_pos_profiles')->insertGetId([
            'company_id'          => $companyId,
            'code'                => 'aster-old',
            'name'                => 'Old Aster Catalog',
            'enabled_order_types' => json_encode(['takeaway'], JSON_THROW_ON_ERROR),
            'settings'            => json_encode([], JSON_THROW_ON_ERROR),
            'is_active'           => true,
            'created_at'          => now()->subDay(),
            'updated_at'          => now()->subDay(),
        ]);

        DB::table('restaurant_pos_catalog_publications')->insert([
            'profile_id'   => $oldProfileId,
            'version'      => 99,
            'checksum'     => str_repeat('b', 64),
            'payload'      => json_encode([
                'products' => [
                    [
                        'name'     => 'Outdated Coffee',
                        'category' => 'Hot Drinks',
                        'price'    => 99,
                    ],
                ],
                'menus' => [],
            ], JSON_THROW_ON_ERROR),
            'published_at' => now()->subDay(),
            'created_at'   => now()->subDay(),
            'updated_at'   => now()->subDay(),
        ]);
    });

    $this->get('http://cashier.test/')
        ->assertOk()
        ->assertSee('المنظومة السحابية');

    $this->get('http://tenant-homepage.example.test/')
        ->assertOk()
        ->assertSee('Aster Market')
        ->assertSee('Fresh Coffee')
        ->assertSee('Hot Drinks')
        ->assertDontSee('Outdated Coffee')
        ->assertDontSee('المنظومة السحابية');

    $this->get('http://tenant-homepage.example.test/admin/login')
        ->assertOk()
        ->assertSee('tenant-homepage.example.test/css/filament/filament/app.css', false)
        ->assertDontSee('cashier.test/css/filament/filament/app.css', false);

    $tenant->run(function (): void {
        DB::table('companies')
            ->where('company_id', 'aster-market')
            ->update(['business_type' => 'restaurant']);

        DB::table('restaurant_pos_catalog_publications')->update([
            'payload' => json_encode([
                'products' => [],
                'menus'    => [
                    [
                        'name'       => 'Dinner Specials',
                        'categories' => [
                            [
                                'name'  => 'Main Dishes',
                                'items' => [
                                    [
                                        'name'        => 'Pasta',
                                        'description' => 'Freshly made',
                                        'price'       => 80,
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ], JSON_THROW_ON_ERROR),
        ]);
    });

    $this->get('http://tenant-homepage.example.test/')
        ->assertOk()
        ->assertSee('Dinner Specials')
        ->assertSee('Main Dishes')
        ->assertSee('Pasta');
});

it('keeps every declared plugin migration in its tenant directory', function () {
    foreach (array_keys(app()->getLoadedProviders()) as $providerClass) {
        if (! is_subclass_of($providerClass, PackageServiceProvider::class)) {
            continue;
        }

        $provider = app()->getProvider($providerClass);
        $package = Closure::bind(fn () => $this->package, $provider, $providerClass)();

        foreach ($package->migrationFileNames as $migration) {
            $path = $package->basePath("../database/migrations/tenant/{$migration}.php");

            expect(file_exists($path))->toBeTrue("{$providerClass}: {$path}");
        }
    }

    expect(collect(glob(database_path('migrations/*.php')))->map(fn (string $path): string => basename($path))->sort()->values()->all())
        ->toBe([
            '2019_09_15_000010_create_tenants_table.php',
            '2019_09_15_000020_create_domains_table.php',
            '2026_09_23_061706_create_platform_api_requests_table.php',
            '2026_10_15_203334_create_sessions_table.php',
            '2026_10_15_221339_create_cache_table.php',
            '2026_10_16_074403_create_jobs_table.php',
            '2026_10_16_074405_create_failed_jobs_table.php',
        ]);
});

it('does not register tenant plugin migrations on the central migrator', function () {
    $migrationPaths = collect(app('migrator')->paths())
        ->map(fn (string $path): string => str_replace('\\', '/', $path));

    expect($migrationPaths)
        ->not->toContain(str_replace('\\', '/', base_path('plugins/webkul/security/database/settings')))
        ->not->toContain(str_replace('\\', '/', base_path('plugins/webkul/support/database/settings')));
});

it('runs core setting migrations inside tenant databases', function () {
    $tenantMigrationPaths = collect(config('tenancy.migration_parameters.--path'))
        ->map(fn (string $path): string => str_replace('\\', '/', $path));

    expect($tenantMigrationPaths)
        ->toContain(str_replace('\\', '/', base_path('plugins/webkul/security/database/settings')))
        ->toContain(str_replace('\\', '/', base_path('plugins/webkul/support/database/settings')));
});
