<?php

use Illuminate\Support\Facades\Mail;
use Illuminate\Testing\TestResponse;
use Webkul\Partner\Models\Partner;
use Webkul\Product\Enums\PriceRuleApplyTo;
use Webkul\Product\Enums\PriceRuleType;
use Webkul\Product\Models\PriceList;
use Webkul\Sale\Enums\OrderState;
use Webkul\Sale\Mail\SaleOrderCancelQuotation;
use Webkul\Sale\Models\Order;
use Webkul\Sale\Models\OrderLine;
use Webkul\Security\Enums\PermissionType;
use Webkul\Security\Models\User;
use Webkul\Support\Models\Company;
use Webkul\Support\Models\Currency;

require_once __DIR__.'/../../../../../support/tests/Helpers/SecurityHelper.php';
require_once __DIR__.'/../../../../../support/tests/Helpers/TestBootstrapHelper.php';

const SALES_ORDER_JSON_STRUCTURE = [
    'id',
    'partner_id',
    'payment_term_id',
    'company_id',
    'currency_id',
    'date_order',
    'state',
    'lines',
];

const SALES_ORDER_REQUIRED_FIELDS = [
    'partner_id',
    'payment_term_id',
    'date_order',
    'lines',
];

beforeEach(function (): void {
    TestBootstrapHelper::ensurePluginInstalled('sales');
    SecurityHelper::disableUserEvents();
});

afterEach(fn () => SecurityHelper::restoreUserEvents());

function actingAsSalesOrderApiUser(array $permissions = []): User
{
    $user = SecurityHelper::authenticateWithPermissions($permissions);

    $user->forceFill([
        'resource_permission' => PermissionType::GLOBAL,
    ])->saveQuietly();

    return $user;
}

function salesOrderRoute(string $action, mixed $order = null): string
{
    $name = "admin.api.v1.sales.orders.{$action}";

    return $order ? route($name, $order) : route($name);
}

function makeLinePayload(array $context, array $overrides = []): array
{
    $line = OrderLine::factory()->make([
        'company_id'       => $context['company_id'],
        'currency_id'      => $context['currency_id'],
        'order_partner_id' => $context['partner_id'],
        'salesman_id'      => $context['user_id'],
    ])->toArray();

    return array_merge([
        'product_id'     => $line['product_id'],
        'product_qty'    => $line['product_qty'],
        'price_unit'     => $line['price_unit'],
        'product_uom_id' => $line['product_uom_id'],
    ], $overrides);
}

function salesOrderPayload(int $lineCount = 2, array $overrides = []): array
{
    $companyId = current_company_id() ?? Company::factory()->create(['currency_id' => 1])->id;

    $order = Order::factory()
        ->withPaymentTerms()
        ->make([
            'company_id'  => $companyId,
            'currency_id' => 1,
        ])
        ->toArray();

    $order['lines'] = collect(range(1, $lineCount))
        ->map(fn () => makeLinePayload([
            'company_id'  => $order['company_id'],
            'currency_id' => $order['currency_id'],
            'partner_id'  => $order['partner_id'],
            'user_id'     => $order['user_id'],
        ]))
        ->all();

    return array_replace_recursive($order, $overrides);
}

function createOrderViaApi(array $overrides = []): TestResponse
{
    return test()
        ->postJson(salesOrderRoute('store'), salesOrderPayload(overrides: $overrides))
        ->assertCreated();
}

it('requires authentication to list orders', function (): void {
    $this->getJson(salesOrderRoute('index'))
        ->assertUnauthorized();
});

it('forbids listing orders without permission', function (): void {
    actingAsSalesOrderApiUser();

    $this->getJson(salesOrderRoute('index'))
        ->assertForbidden();
});

it('creates an order with lines in a single API call', function (): void {
    actingAsSalesOrderApiUser(['create_sale_order']);

    $payload = salesOrderPayload(lineCount: 2);
    $response = $this->postJson(salesOrderRoute('store'), $payload);

    $response
        ->assertCreated()
        ->assertJsonPath('message', 'Order created successfully.')
        ->assertJsonPath('data.partner_id', $payload['partner_id'])
        ->assertJsonCount(2, 'data.lines')
        ->assertJsonStructure(['data' => SALES_ORDER_JSON_STRUCTURE]);

    $orderId = $response->json('data.id');

    $this->assertDatabaseHas('sales_orders', [
        'id'              => $orderId,
        'partner_id'      => $payload['partner_id'],
        'payment_term_id' => $payload['payment_term_id'],
    ]);

    $this->assertDatabaseCount('sales_order_lines', 2);
});

it('validates required fields when creating an order', function (string $field): void {
    actingAsSalesOrderApiUser(['create_sale_order']);

    $payload = salesOrderPayload();
    unset($payload[$field]);

    $this->postJson(salesOrderRoute('store'), $payload)
        ->assertUnprocessable()
        ->assertJsonValidationErrors([$field]);
})->with(SALES_ORDER_REQUIRED_FIELDS);

it('shows an order for authorized users', function (): void {
    actingAsSalesOrderApiUser(['view_sale_order']);

    $order = Order::factory()->create();

    $this->getJson(salesOrderRoute('show', $order).'?include=lines')
        ->assertOk()
        ->assertJsonPath('data.id', $order->id)
        ->assertJsonStructure(['data' => SALES_ORDER_JSON_STRUCTURE]);
});

it('returns 404 for a non-existent order', function (): void {
    actingAsSalesOrderApiUser(['view_sale_order']);

    $this->getJson(salesOrderRoute('show', 999999))
        ->assertNotFound();
});

it('updates an order and syncs its lines via API payload', function (): void {
    actingAsSalesOrderApiUser(['create_sale_order', 'update_sale_order']);

    $order = Order::factory()->create();

    [$lineToKeepId, $lineToDeleteId] = OrderLine::factory()->count(2)->create([
        'order_id'         => $order->id,
        'company_id'       => $order->company_id,
        'currency_id'      => $order->currency_id,
        'order_partner_id' => $order->partner_id,
        'salesman_id'      => $order->user_id,
        'state'            => $order->state,
    ])->pluck('id')->values()->all();

    $updatePayload = [
        'lines' => [
            [
                'id'          => $lineToKeepId,
                'product_id'  => OrderLine::query()->find($lineToKeepId)->product_id,
                'product_qty' => 5,
                'price_unit'  => 125,
            ],
        ],
    ];

    $this->patchJson(salesOrderRoute('update', $order), $updatePayload)
        ->assertOk()
        ->assertJsonPath('message', 'Order updated successfully.')
        ->assertJsonCount(1, 'data.lines');

    $this->assertDatabaseHas('sales_order_lines', [
        'id'          => $lineToKeepId,
        'product_qty' => 5,
        'price_unit'  => 125,
    ]);

    $this->assertDatabaseMissing('sales_order_lines', ['id' => $lineToDeleteId]);

    expect(OrderLine::query()->where('order_id', $order->id)->count())->toBe(1);
});

it('forbids updating an order without permission', function (): void {
    actingAsSalesOrderApiUser();

    $order = Order::factory()->create();

    $this->patchJson(salesOrderRoute('update', $order), [])
        ->assertForbidden();
});

it('rejects confirming orders that are not draft or sent', function (OrderState $state): void {
    actingAsSalesOrderApiUser(['update_sale_order']);

    $order = Order::factory()->create(['state' => $state]);

    $this->postJson(salesOrderRoute('confirm', $order->id))
        ->assertUnprocessable()
        ->assertJsonPath('message', 'Only draft or sent orders can be confirmed.');
})->with([
    'cancelled order' => [OrderState::CANCEL],
    'sale order'      => [OrderState::SALE],
]);

it('rejects cancellation by email without changing the order when a recipient has no address', function (): void {
    Mail::fake();

    actingAsSalesOrderApiUser(['update_sale_order']);

    $customer = Partner::factory()->create(['email' => null]);
    $order = Order::factory()->create(['partner_id' => $customer->id, 'state' => OrderState::DRAFT]);

    $this->postJson(salesOrderRoute('cancel', $order->id), [
        'partners'    => [$customer->id],
        'subject'     => 'Quotation cancellation',
        'description' => 'Your quotation has been cancelled.',
    ])->assertUnprocessable()
        ->assertJsonValidationErrors('partners');

    expect($order->refresh()->state)->toBe(OrderState::DRAFT);

    Mail::assertNotSent(SaleOrderCancelQuotation::class);
});

it('soft deletes an order for authorized users', function (): void {
    actingAsSalesOrderApiUser(['delete_sale_order']);

    $order = Order::factory()->create();

    $this->deleteJson(salesOrderRoute('destroy', $order))
        ->assertOk()
        ->assertJsonPath('message', 'Order deleted successfully.');

    $this->assertSoftDeleted('sales_orders', ['id' => $order->id]);
});

it('forbids deleting an order without permission', function (): void {
    actingAsSalesOrderApiUser();

    $order = Order::factory()->create();

    $this->deleteJson(salesOrderRoute('destroy', $order))
        ->assertForbidden();
});

it('restores a soft deleted order for authorized users', function (): void {
    actingAsSalesOrderApiUser(['restore_sale_order']);

    $order = Order::factory()->create();
    $order->delete();

    $this->postJson(salesOrderRoute('restore', $order->id))
        ->assertOk()
        ->assertJsonPath('message', 'Order restored successfully.');

    $this->assertNotSoftDeleted('sales_orders', ['id' => $order->id]);
});

it('force deletes an order for authorized users', function (): void {
    actingAsSalesOrderApiUser(['force_delete_sale_order']);

    $order = Order::factory()->create();
    $order->delete();

    $this->deleteJson(salesOrderRoute('force-destroy', $order->id))
        ->assertOk()
        ->assertJsonPath('message', 'Order permanently deleted.');

    $this->assertDatabaseMissing('sales_orders', ['id' => $order->id]);
});

it('takes the order currency from the price list sent in the payload', function (): void {
    actingAsSalesOrderApiUser(['create_sale_order']);

    $otherCurrency = Currency::query()->whereKeyNot(1)->first();

    $priceList = PriceList::factory()->create(['currency_id' => $otherCurrency->id]);

    $response = createOrderViaApi(['price_list_id' => $priceList->id]);

    $response->assertJsonPath('data.price_list_id', $priceList->id)
        ->assertJsonPath('data.currency_id', $otherCurrency->id);

    expect(Order::query()->find($response->json('data.id'))->currency_id)->toBe($otherCurrency->id);
});

it('prices an order line from the price list when no unit price is sent', function (): void {
    actingAsSalesOrderApiUser(['create_sale_order']);

    $priceList = PriceList::factory()->create(['currency_id' => 1]);

    $priceList->items()->create([
        'apply_to'    => PriceRuleApplyTo::GLOBAL,
        'type'        => PriceRuleType::FIXED,
        'fixed_price' => 77,
    ]);

    $payload = salesOrderPayload(lineCount: 1, overrides: ['price_list_id' => $priceList->id]);

    unset($payload['lines'][0]['price_unit']);

    $response = test()
        ->postJson(salesOrderRoute('store'), $payload)
        ->assertCreated();

    expect((float) OrderLine::query()->where('order_id', $response->json('data.id'))->value('price_unit'))->toBe(77.0);
});
