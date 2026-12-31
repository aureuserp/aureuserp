<?php

use Webkul\Support\Models\Currency;

require_once __DIR__.'/../../../Helpers/SecurityHelper.php';
require_once __DIR__.'/../../../Helpers/TestBootstrapHelper.php';

const CURRENCY_JSON_STRUCTURE = [
    'id',
    'name',
    'symbol',
    'iso_numeric',
    'decimal_places',
    'full_name',
    'rounding',
    'active',
];

beforeEach(function (): void {
    TestBootstrapHelper::ensureERPInstalled();
    SecurityHelper::disableUserEvents();
});
afterEach(fn () => SecurityHelper::restoreUserEvents());

/**
 * Authenticate with the given permissions and return a fluent test instance.
 */
function actingWithPermissions(array $permissions): void
{
    SecurityHelper::authenticateWithPermissions($permissions);
}

function currencyRoute(string $action, mixed $currency = null): string
{
    $name = "admin.api.v1.support.currencies.{$action}";

    return $currency ? route($name, $currency) : route($name);
}

it('requires authentication to list currencies', function (): void {
    $this->getJson(currencyRoute('index'))
        ->assertUnauthorized();
});

it('forbids listing currencies without permission', function (): void {
    actingWithPermissions([]);

    $this->getJson(currencyRoute('index'))
        ->assertForbidden();
});

it('lists currencies for authorized users', function (): void {
    actingWithPermissions(['view_any_support_currency']);

    $response = $this->getJson(currencyRoute('index'))
        ->assertOk()
        ->assertJsonStructure(['data' => ['*' => CURRENCY_JSON_STRUCTURE]]);

    // Verify we have data (seeded currencies)
    expect($response->json('data'))->not->toBeEmpty();
});

it('creates a currency with valid payload', function (): void {
    actingWithPermissions(['create_support_currency']);

    $payload = Currency::factory()->make([
        'name' => 'Test Currency '.uniqid(),
        'code' => 'TST'.rand(100, 999),
    ])->toArray();

    $this->postJson(currencyRoute('store'), $payload)
        ->assertCreated()
        ->assertJsonPath('message', 'Currency created successfully.')
        ->assertJsonPath('data.name', $payload['name'])
        ->assertJsonStructure(['data' => CURRENCY_JSON_STRUCTURE]);

    $this->assertDatabaseHas('currencies', [
        'name' => $payload['name'],
    ]);
});

it('validates required fields when creating a currency', function (string $field): void {
    actingWithPermissions(['create_support_currency']);

    $payload = Currency::factory()->make()->toArray();
    unset($payload[$field]);

    $this->postJson(currencyRoute('store'), $payload)
        ->assertUnprocessable()
        ->assertJsonValidationErrors([$field]);
})->with(['name', 'symbol', 'decimal_places', 'active']);

it('rejects a rounding outside the allowed range', function (float|int|null $rounding): void {
    actingWithPermissions(['create_support_currency']);

    $payload = Currency::factory()->make([
        'name'     => 'Test Currency '.uniqid(),
        'rounding' => $rounding,
    ])->toArray();

    $this->postJson(currencyRoute('store'), $payload)
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['rounding']);
})->with([0, -0.01, 0.0000001, 1000000, null]);

it('rejects decimal places outside the allowed range', function (int|float $decimalPlaces): void {
    actingWithPermissions(['create_support_currency']);

    $payload = Currency::factory()->make([
        'name'           => 'Test Currency '.uniqid(),
        'decimal_places' => $decimalPlaces,
    ])->toArray();

    $this->postJson(currencyRoute('store'), $payload)
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['decimal_places']);
})->with([-1, 7, 10, 1.5]);

it('accepts the largest allowed decimal places', function (): void {
    actingWithPermissions(['create_support_currency']);

    $payload = Currency::factory()->make([
        'name'           => 'Test Currency '.uniqid(),
        'decimal_places' => 6,
        'rounding'       => 0.000001,
    ])->toArray();

    $this->postJson(currencyRoute('store'), $payload)
        ->assertCreated()
        ->assertJsonPath('data.decimal_places', 6);
});

it('shows a currency for authorized users', function (): void {
    actingWithPermissions(['view_support_currency']);

    $currency = Currency::factory()->create();

    $this->getJson(currencyRoute('show', $currency))
        ->assertOk()
        ->assertJsonPath('data.id', $currency->id)
        ->assertJsonStructure(['data' => CURRENCY_JSON_STRUCTURE]);
});

it('returns 404 for a non-existent currency', function (): void {
    actingWithPermissions(['view_support_currency']);

    $this->getJson(currencyRoute('show', 999999))
        ->assertNotFound();
});

it('updates a currency for authorized users', function (): void {
    actingWithPermissions(['update_support_currency']);

    $currency = Currency::factory()->create([
        'name' => 'Original Currency '.uniqid(),
    ]);
    $updatedName = 'Updated Currency '.uniqid();

    $this->patchJson(currencyRoute('update', $currency), ['name' => $updatedName])
        ->assertOk()
        ->assertJsonPath('message', 'Currency updated successfully.')
        ->assertJsonPath('data.name', $updatedName);

    $this->assertDatabaseHas('currencies', [
        'id'   => $currency->id,
        'name' => $updatedName,
    ]);
});

it('forbids updating a currency without permission', function (): void {
    actingWithPermissions([]);

    $currency = Currency::factory()->create();

    $this->patchJson(currencyRoute('update', $currency), ['name' => 'New Name'])
        ->assertForbidden();
});

it('deletes a currency for authorized users', function (): void {
    actingWithPermissions(['delete_support_currency']);

    $currency = Currency::factory()->create();

    $this->deleteJson(currencyRoute('destroy', $currency))
        ->assertOk()
        ->assertJsonPath('message', 'Currency deleted successfully.');

    $this->assertDatabaseMissing('currencies', [
        'id' => $currency->id,
    ]);
});

it('forbids deleting a currency without permission', function (): void {
    actingWithPermissions([]);

    $currency = Currency::factory()->create();

    $this->deleteJson(currencyRoute('destroy', $currency))
        ->assertForbidden();
});
