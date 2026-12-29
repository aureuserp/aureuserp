<?php

use Webkul\Sale\Models\Order;
use Webkul\Sale\Models\OrderLine;

require_once __DIR__.'/../../../../../support/tests/Helpers/SecurityHelper.php';
require_once __DIR__.'/../../../../../support/tests/Helpers/TestBootstrapHelper.php';

const SALES_ORDER_LINE_JSON_STRUCTURE = [
    'id',
    'order_id',
    'product_id',
    'product_qty',
    'price_unit',
    'product_uom_id',
];

beforeEach(function (): void {
    TestBootstrapHelper::ensurePluginInstalled('sales');
    SecurityHelper::disableUserEvents();
});

afterEach(fn () => SecurityHelper::restoreUserEvents());

function actingAsSalesOrderLineApiUser(array $permissions = []): void
{
    SecurityHelper::authenticateWithPermissions($permissions);
}

function salesOrderLineRoute(string $action, mixed $order, mixed $line = null): string
{
    $name = "admin.api.v1.sales.orders.lines.{$action}";

    $parameters = ['order' => $order];

    if ($line !== null) {
        $parameters['line'] = $line;
    }

    return route($name, $parameters);
}

function createSalesOrderWithLines(int $lineCount = 2): Order
{
    $order = Order::factory()->create();

    OrderLine::factory()->count($lineCount)->create([
        'order_id'         => $order->id,
        'company_id'       => $order->company_id,
        'currency_id'      => $order->currency_id,
        'order_partner_id' => $order->partner_id,
        'salesman_id'      => $order->user_id,
        'state'            => $order->state,
    ]);

    return $order->refresh();
}

it('requires authentication to list order lines', function (): void {
    $order = createSalesOrderWithLines();

    $this->getJson(salesOrderLineRoute('index', $order->id))
        ->assertUnauthorized();
});

it('forbids listing order lines without permission', function (): void {
    $order = createSalesOrderWithLines();

    actingAsSalesOrderLineApiUser();

    $this->getJson(salesOrderLineRoute('index', $order->id))
        ->assertForbidden();
});

it('lists order lines for authorized users', function (): void {
    $order = createSalesOrderWithLines(2);

    actingAsSalesOrderLineApiUser(['view_sale_order']);

    $this->getJson(salesOrderLineRoute('index', $order->id))
        ->assertOk()
        ->assertJsonCount(2, 'data')
        ->assertJsonStructure(['data' => ['*' => SALES_ORDER_LINE_JSON_STRUCTURE]]);
});

it('shows an order line for authorized users', function (): void {
    $order = createSalesOrderWithLines(1);
    $line = $order->lines()->firstOrFail();

    actingAsSalesOrderLineApiUser(['view_sale_order']);

    $this->getJson(salesOrderLineRoute('show', $order->id, $line->id))
        ->assertOk()
        ->assertJsonPath('data.id', $line->id)
        ->assertJsonPath('data.order_id', $order->id)
        ->assertJsonStructure(['data' => SALES_ORDER_LINE_JSON_STRUCTURE]);
});

it('returns 404 for a non-existent order when listing lines', function (): void {
    actingAsSalesOrderLineApiUser(['view_sale_order']);

    $this->getJson(salesOrderLineRoute('index', 999999))
        ->assertNotFound();
});

it('returns not found when line does not belong to the order', function (): void {
    $firstOrder = createSalesOrderWithLines(1);
    $secondOrder = createSalesOrderWithLines(1);
    $foreignLine = $secondOrder->lines()->firstOrFail();

    actingAsSalesOrderLineApiUser(['view_sale_order']);

    $this->getJson(salesOrderLineRoute('show', $firstOrder->id, $foreignLine->id))
        ->assertNotFound();
});

it('filters order lines by product id', function (): void {
    $order = createSalesOrderWithLines(2);
    $matchingLine = $order->lines()->firstOrFail();

    actingAsSalesOrderLineApiUser(['view_sale_order']);

    $response = $this->getJson(
        salesOrderLineRoute('index', $order->id).'?filter[product_id]='.$matchingLine->product_id
    )->assertOk();

    $productIds = collect($response->json('data'))->pluck('product_id')->unique()->values()->all();

    expect($productIds)->toBe([$matchingLine->product_id]);
});

it('sorts order lines by id descending', function (): void {
    $order = createSalesOrderWithLines(2);

    actingAsSalesOrderLineApiUser(['view_sale_order']);

    $response = $this->getJson(salesOrderLineRoute('index', $order->id).'?sort=-id')
        ->assertOk();

    $ids = collect($response->json('data'))->pluck('id')->values()->all();
    $sortedIds = collect($ids)->sortDesc()->values()->all();

    expect($ids)->toBe($sortedIds);
});

it('includes related product for order lines', function (): void {
    $order = createSalesOrderWithLines(1);

    actingAsSalesOrderLineApiUser(['view_sale_order']);

    $this->getJson(salesOrderLineRoute('index', $order->id).'?include=product')
        ->assertOk()
        ->assertJsonPath('data.0.product.id', fn ($id) => is_int($id));
});
