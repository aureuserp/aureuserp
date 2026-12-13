<?php

declare(strict_types=1);

use App\Jobs\ProvisionTenantDatabase;
use App\Models\Tenant;
use Tests\TenancyTestCase;
use Webkul\Security\Models\User;

uses(TenancyTestCase::class);

it('enforces restaurant resource permissions on tenant admin APIs', function (): void {
    $tenant = Tenant::query()->create(['id' => 'restaurant-auth']);
    ProvisionTenantDatabase::dispatchSync($tenant->getTenantKey());
    $tenant->domains()->create(['domain' => 'restaurant-auth.example.test']);

    [$limitedUser, $administrator] = $tenant->run(fn (): array => [
        User::factory()->create(['is_default' => false]),
        User::factory()->create(['is_default' => true]),
    ]);

    $url = 'http://restaurant-auth.example.test/admin/api/v1/restaurant-kds/stations';

    $this->actingAs($limitedUser)->getJson($url)->assertForbidden();
    $this->actingAs($administrator)->getJson($url)->assertOk();

    $sessionsUrl = 'http://restaurant-auth.example.test/admin/api/v1/restaurant-tables/session-projections';

    $this->actingAs($limitedUser)->getJson($sessionsUrl)->assertForbidden();
    $this->actingAs($administrator)->getJson($sessionsUrl)->assertOk();
});
