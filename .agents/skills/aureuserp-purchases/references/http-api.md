# purchases HTTP API and web routes

> Generated from route, controller, Form Request, and JsonResource classes. Read middleware and policies before changing exposure or authorization.

## Routes

### `routes/api.php`

- `Route::name('admin.api.v1.purchases.')->prefix('admin/api/v1/purchases')->middleware(['auth:sanctum'])->group(function () { Route::apiResource('vendor-price-lists', VendorPriceListController::class);`
- `Route::apiResource('purchase-orders', PurchaseOrderController::class);`
- `Route::prefix('purchase-orders/{id}')->name('purchase-orders.')->group(function () { Route::post('confirm', [PurchaseOrderController::class, 'confirm'])->name('confirm');`
- `Route::post('cancel', [PurchaseOrderController::class, 'cancel'])->name('cancel');`
- `Route::post('draft', [PurchaseOrderController::class, 'draft'])->name('draft');`
- `Route::post('toggle-lock', [PurchaseOrderController::class, 'toggleLock'])->name('toggle-lock');`
- `Route::post('confirm-receipt-date', [PurchaseOrderController::class, 'confirmReceiptDate'])->name('confirm-receipt-date');`
- `Route::apiResource('purchase-orders.lines', PurchaseOrderLineController::class)->only(['index', 'show']);`
- `Route::apiResource('purchase-orders.receipts', PurchaseOrderReceiptController::class)->only(['index']);`
- `Route::apiResource('purchase-orders.bills', PurchaseOrderBillController::class)->only(['index']);`
- `Route::softDeletableApiResource('purchase-agreements', PurchaseAgreementController::class);`
- `Route::prefix('purchase-agreements/{id}')->name('purchase-agreements.')->group(function () { Route::post('confirm', [PurchaseAgreementController::class, 'confirm'])->name('confirm');`
- `Route::post('close', [PurchaseAgreementController::class, 'close'])->name('close');`
- `Route::post('cancel', [PurchaseAgreementController::class, 'cancel'])->name('cancel');`
- `Route::apiResource('purchase-agreements.lines', PurchaseAgreementLineController::class)->only(['index', 'show']);`

### `routes/web.php`

- `Route::middleware(['web'])->group(function () { Route::middleware('signed') ->get('purchase/{order}/{action}', RespondQuotation::class) ->name('purchases.quotations.respond');`

## Controllers and endpoint effects

### `Controller`

- File: `src/Http/Controllers/API/V1/Controller.php`
- Public endpoint methods: none detected.

### `PurchaseAgreementController`

- File: `src/Http/Controllers/API/V1/PurchaseAgreementController.php`
- Public methods:
  - `index()`
  - `store(PurchaseAgreementRequest $request)`
  - `show(string $id)`
  - `update(PurchaseAgreementRequest $request, string $id)`
  - `confirm(string $id)`
  - `close(string $id)`
  - `cancel(string $id)`
  - `destroy(string $id)`
  - `restore(string $id)`
  - `forceDestroy(string $id)`
- Gate abilities: `viewAny`, `create`, `view`, `update`, `delete`, `restore`, `forceDelete`

### `PurchaseAgreementLineController`

- File: `src/Http/Controllers/API/V1/PurchaseAgreementLineController.php`
- Public methods:
  - `index(string $purchaseAgreement)`
  - `show(string $purchaseAgreement, string $line)`
- Gate abilities: `view`

### `PurchaseOrderBillController`

- File: `src/Http/Controllers/API/V1/PurchaseOrderBillController.php`
- Public methods:
  - `index(string $purchaseOrder)`
- Gate abilities: `view`

### `PurchaseOrderController`

- File: `src/Http/Controllers/API/V1/PurchaseOrderController.php`
- Public methods:
  - `index()`
  - `store(PurchaseOrderRequest $request)`
  - `show(string $id)`
  - `update(PurchaseOrderRequest $request, string $id)`
  - `destroy(string $id)`
  - `confirm(string $id)`
  - `cancel(string $id)`
  - `draft(string $id)`
  - `toggleLock(string $id)`
  - `confirmReceiptDate(string $id)`
- Gate abilities: `viewAny`, `create`, `view`, `update`, `delete`

### `PurchaseOrderLineController`

- File: `src/Http/Controllers/API/V1/PurchaseOrderLineController.php`
- Public methods:
  - `index(string $purchaseOrder)`
  - `show(string $purchaseOrder, string $line)`
- Gate abilities: `view`

### `PurchaseOrderReceiptController`

- File: `src/Http/Controllers/API/V1/PurchaseOrderReceiptController.php`
- Public methods:
  - `index(string $purchaseOrder)`
- Gate abilities: `view`

### `VendorPriceListController`

- File: `src/Http/Controllers/API/V1/VendorPriceListController.php`
- Public methods:
  - `index()`
  - `store(VendorPriceListRequest $request)`
  - `show(string $id)`
  - `update(VendorPriceListRequest $request, string $id)`
  - `destroy(string $id)`
- Gate abilities: `viewAny`, `create`, `view`, `update`, `delete`

## Form Request writable fields

- `src/Http/Requests/PurchaseAgreementRequest.php`: `partner_id`, `type`, `currency_id`, `company_id`, `user_id`, `starts_at`, `ends_at`, `reference`, `description`, `lines`, `lines.*.id`, `lines.*.product_id`, `lines.*.qty`, `lines.*.uom_id`, `lines.*.price_unit`, `example`
- `src/Http/Requests/PurchaseOrderRequest.php`: `partner_id`, `currency_id`, `ordered_at`, `company_id`, `partner_reference`, `requisition_id`, `planned_at`, `user_id`, `payment_term_id`, `incoterm_id`, `description`, `origin`, `lines`, `lines.*.id`, `lines.*.product_id`, `lines.*.planned_at`, `lines.*.product_qty`, `lines.*.uom_id`, `lines.*.product_packaging_qty`, `lines.*.product_packaging_id`, `lines.*.price_unit`, `lines.*.taxes`, `lines.*.taxes.*`, `lines.*.discount`, `lines.*.qty_received`, `lines.*.qty_received_manual`, `example`, `taxes`
- `src/Http/Requests/VendorPriceListRequest.php`: `partner_id`, `product_id`, `currency_id`, `company_id`, `product_name`, `product_code`, `delay`, `min_qty`, `price`, `discount`, `starts_at`, `ends_at`

## JSON Resource fields

- `src/Http/Resources/V1/OrderLineResource.php`: `id`, `name`, `state`, `sort`, `qty_received_method`, `display_type`, `product_qty`, `product_uom_qty`, `product_packaging_qty`, `price_tax`, `discount`, `price_unit`, `price_subtotal`, `price_total`, `qty_invoiced`, `qty_received`, `qty_received_manual`, `qty_to_invoice`, `is_downpayment`, `planned_at`, `product_description_variants`, `propagate_cancel`, `price_total_cc`, `uom_id`, `product_id`, `product_packaging_id`, `order_id`, `partner_id`, `currency_id`, `company_id`, `creator_id`, `final_location_id`, `order_point_id`, `created_at`, `updated_at`, `uom`, `product`, `product_packaging`, `order`, `partner`, `currency`, `company`, `creator`, `final_location`, `taxes`
- `src/Http/Resources/V1/OrderResource.php`: `id`, `name`, `description`, `priority`, `origin`, `partner_reference`, `state`, `invoice_status`, `receipt_status`, `untaxed_amount`, `tax_amount`, `total_amount`, `total_cc_amount`, `currency_rate`, `mail_reminder_confirmed`, `mail_reception_confirmed`, `mail_reception_declined`, `invoice_count`, `ordered_at`, `approved_at`, `planned_at`, `calendar_start_at`, `incoterm_location`, `effective_date`, `report_grids`, `requisition_id`, `purchases_group_id`, `partner_id`, `currency_id`, `fiscal_position_id`, `payment_term_id`, `incoterm_id`, `user_id`, `company_id`, `creator_id`, `operation_type_id`, `created_at`, `updated_at`, `partner`, `currency`, `fiscal_position`, `payment_term`, `incoterm`, `user`, `company`, `creator`, `operation_type`, `requisition`, `lines`
- `src/Http/Resources/V1/RequisitionLineResource.php`: `id`, `qty`, `price_unit`, `requisition_id`, `product_id`, `uom_id`, `company_id`, `creator_id`, `created_at`, `updated_at`, `requisition`, `product`, `uom`, `company`, `creator`
- `src/Http/Resources/V1/RequisitionResource.php`: `id`, `name`, `type`, `state`, `reference`, `starts_at`, `ends_at`, `description`, `currency_id`, `partner_id`, `user_id`, `company_id`, `creator_id`, `created_at`, `updated_at`, `deleted_at`, `currency`, `partner`, `user`, `company`, `creator`, `lines`
- `src/Http/Resources/V1/VendorPriceListResource.php`: `id`, `sort`, `delay`, `product_name`, `product_code`, `starts_at`, `ends_at`, `min_qty`, `price`, `discount`, `product_id`, `partner_id`, `currency_id`, `company_id`, `creator_id`, `created_at`, `updated_at`, `product`, `partner`, `currency`, `company`, `creator`
