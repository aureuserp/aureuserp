# sales HTTP API and web routes

> Generated from route, controller, Form Request, and JsonResource classes. Read middleware and policies before changing exposure or authorization.

## Routes

### `routes/api.php`

- `Route::name('admin.api.v1.sales.')->prefix('admin/api/v1/sales')->middleware(['auth:sanctum'])->group(function () { Route::softDeletableApiResource('orders', OrderController::class);`
- `Route::prefix('orders/{id}')->name('orders.')->group(function () { Route::post('confirm', [OrderController::class, 'confirm'])->name('confirm');`
- `Route::post('cancel', [OrderController::class, 'cancel'])->name('cancel');`
- `Route::post('set-as-quotation', [OrderController::class, 'setAsQuotation'])->name('set-as-quotation');`
- `Route::post('toggle-lock', [OrderController::class, 'toggleLock'])->name('toggle-lock');`
- `Route::apiResource('orders.lines', OrderLineController::class)->only(['index', 'show']);`
- `Route::apiResource('orders.deliveries', OrderDeliveryController::class)->only(['index']);`
- `Route::apiResource('orders.invoices', OrderInvoiceController::class)->only(['index']);`
- `Route::apiResource('tags', TagController::class);`

## Controllers and endpoint effects

### `Controller`

- File: `src/Http/Controllers/API/V1/Controller.php`
- Public endpoint methods: none detected.

### `OrderController`

- File: `src/Http/Controllers/API/V1/OrderController.php`
- Public methods:
  - `index()`
  - `store(OrderRequest $request)`
  - `show(string $id)`
  - `update(OrderRequest $request, string $id)`
  - `confirm(string $id)`
  - `cancel(Request $request, string $id)`
  - `setAsQuotation(string $id)`
  - `toggleLock(string $id)`
  - `destroy(string $id)`
  - `restore(string $id)`
  - `forceDestroy(string $id)`
- Gate abilities: `viewAny`, `create`, `view`, `update`, `delete`, `restore`, `forceDelete`

### `OrderDeliveryController`

- File: `src/Http/Controllers/API/V1/OrderDeliveryController.php`
- Public methods:
  - `index(string $order)`
- Gate abilities: `view`

### `OrderInvoiceController`

- File: `src/Http/Controllers/API/V1/OrderInvoiceController.php`
- Public methods:
  - `index(string $order)`
- Gate abilities: `view`

### `OrderLineController`

- File: `src/Http/Controllers/API/V1/OrderLineController.php`
- Public methods:
  - `index(string $order)`
  - `show(string $order, string $line)`
- Gate abilities: `view`

### `TagController`

- File: `src/Http/Controllers/API/V1/TagController.php`
- Public methods:
  - `index()`
  - `store(TagRequest $request)`
  - `show(string $id)`
  - `update(TagRequest $request, string $id)`
  - `destroy(string $id)`
- Gate abilities: `viewAny`, `create`, `view`, `update`, `delete`

## Form Request writable fields

- `src/Http/Requests/OrderRequest.php`: `partner_id`, `payment_term_id`, `date_order`, `validity_date`, `commitment_date`, `client_order_ref`, `origin`, `note`, `user_id`, `company_id`, `currency_id`, `campaign_id`, `utm_source_id`, `medium_id`, `sales_order_tags`, `sales_order_tags.*`, `lines`, `lines.*.id`, `lines.*.product_id`, `lines.*.product_qty`, `lines.*.qty_delivered`, `lines.*.product_packaging_qty`, `lines.*.price_unit`, `lines.*.discount`, `lines.*.customer_lead`, `lines.*.product_uom_id`, `lines.*.product_packaging_id`, `lines.*.taxes`, `lines.*.taxes.*`, `example`, `taxes`
- `src/Http/Requests/TagRequest.php`: `name`, `color`

## JSON Resource fields

- `src/Http/Resources/V1/OrderLineResource.php`: `id`, `sort`, `name`, `display_type`, `product_uom_qty`, `product_qty`, `qty_delivered`, `qty_invoiced`, `qty_to_invoice`, `product_packaging_qty`, `price_unit`, `technical_price_unit`, `discount`, `price_subtotal`, `price_tax`, `price_total`, `price_reduce_taxexcl`, `price_reduce_taxinc`, `purchase_price`, `margin`, `margin_percent`, `untaxed_amount_invoiced`, `untaxed_amount_to_invoice`, `state`, `invoice_status`, `qty_delivered_method`, `virtual_id`, `linked_virtual_id`, `is_downpayment`, `is_expense`, `customer_lead`, `analytic_distribution`, `order_id`, `product_id`, `linked_sale_order_sale_id`, `product_uom_id`, `product_packaging_id`, `currency_id`, `order_partner_id`, `salesman_id`, `warehouse_id`, `route_id`, `company_id`, `created_at`, `updated_at`, `product`, `linked_sale_order_sale`, `product_uom`, `product_packaging`, `currency`, `order_partner`, `salesman`, `warehouse`, `order`, `route`, `company`
- `src/Http/Resources/V1/OrderResource.php`: `id`, `name`, `state`, `invoice_status`, `client_order_ref`, `origin`, `reference`, `date_order`, `validity_date`, `commitment_date`, `currency_rate`, `amount_untaxed`, `amount_tax`, `amount_total`, `locked`, `require_signature`, `require_payment`, `signed_by`, `signed_on`, `prepayment_percent`, `note`, `access_token`, `partner_id`, `partner_invoice_id`, `partner_shipping_id`, `user_id`, `team_id`, `company_id`, `currency_id`, `payment_term_id`, `fiscal_position_id`, `journal_id`, `campaign_id`, `utm_source_id`, `medium_id`, `warehouse_id`, `created_at`, `updated_at`, `deleted_at`, `partner`, `partner_invoice`, `partner_shipping`, `user`, `team`, `company`, `currency`, `payment_term`, `fiscal_position`, `journal`, `campaign`, `utm_source`, `medium`, `warehouse`, `lines`
- `src/Http/Resources/V1/TagResource.php`: `id`, `name`, `color`, `creator_id`, `created_at`, `updated_at`, `creator`
