# purchases schema and relationships

> Generated from the current migrations and models. Read the named migration/model before changing a column because later migrations may modify earlier definitions.

## `accounts_account_move_lines`

- Defined/altered by: `database/migrations/tenant/2025_02_11_143351_alter_accounts_account_move_lines_table.php`

### Column, key, and index definitions

- `$table->foreignId('purchase_order_line_id') ->nullable() ->constrained('purchases_order_lines') ->nullOnDelete();`

### Foreign-key links

- `purchase_order_line_id` -> `purchases_order_lines` with `->nullOnDelete()`

### Code touching this table directly

- `app/Actions/Edge/ProcessSyncInboxEvents.php`
- `plugins/webkul/accounting/src/Filament/Clusters/Reporting/Pages/AgedPayable.php`
- `plugins/webkul/accounting/src/Filament/Clusters/Reporting/Pages/AgedReceivable.php`
- `plugins/webkul/accounting/src/Filament/Clusters/Reporting/Pages/BalanceSheet.php`
- `plugins/webkul/accounting/src/Filament/Clusters/Reporting/Pages/GeneralLedger.php`
- `plugins/webkul/accounting/src/Filament/Clusters/Reporting/Pages/PartnerLedger.php`
- `plugins/webkul/accounting/src/Filament/Clusters/Reporting/Pages/ProfitLoss.php`
- `plugins/webkul/accounting/src/Filament/Clusters/Reporting/Pages/TrialBalance.php`
- `plugins/webkul/accounts/src/AccountServiceProvider.php`
- `plugins/webkul/accounts/src/Http/Requests/InvoiceRequest.php`
- `plugins/webkul/accounts/src/Models/Account.php`
- `plugins/webkul/accounts/src/Models/Move.php`
- `plugins/webkul/accounts/src/Models/MoveLine.php`
- `plugins/webkul/purchases/src/PurchaseServiceProvider.php`
- `plugins/webkul/restaurant-reports/src/Filament/Widgets/TopSellingDishesWidget.php`

## `inventories_moves`

- Defined/altered by: `database/migrations/tenant/2025_03_17_111610_add_purchases_columns_to_inventories_moves_table_from_purchases.php`

### Column, key, and index definitions

- `$table->foreignId('purchase_order_line_id') ->nullable() ->constrained('purchases_order_lines') ->restrictOnDelete();`

### Foreign-key links

- `purchase_order_line_id` -> `purchases_order_lines` with `->restrictOnDelete()`

### Code touching this table directly

- `plugins/webkul/inventories/src/Filament/Clusters/Operations/Resources/OperationResource/Pages/ManageMoves.php`
- `plugins/webkul/inventories/src/Http/Requests/OperationRequest.php`
- `plugins/webkul/inventories/src/InventoryServiceProvider.php`
- `plugins/webkul/inventories/src/Models/Move.php`
- `plugins/webkul/manufacturing/src/ManufacturingServiceProvider.php`
- `plugins/webkul/purchases/src/PurchaseServiceProvider.php`
- `plugins/webkul/sales/src/SaleServiceProvider.php`

## `purchases_order_account_moves`

- Defined/altered by: `database/migrations/tenant/2025_02_11_142937_create_purchases_order_account_moves_table.php`

### Column, key, and index definitions

- `$table->foreignId('order_id') ->constrained('purchases_orders') ->cascadeOnDelete();`
- `$table->foreignId('move_id') ->constrained('accounts_account_moves') ->cascadeOnDelete();`

### Foreign-key links

- `order_id` -> `purchases_orders` with `->cascadeOnDelete()`
- `move_id` -> `accounts_account_moves` with `->cascadeOnDelete()`

### Code touching this table directly

- `plugins/webkul/purchases/src/Models/AccountMove.php`
- `plugins/webkul/purchases/src/Models/Bill.php`
- `plugins/webkul/purchases/src/Models/Order.php`
- `plugins/webkul/purchases/src/PurchaseServiceProvider.php`

## `purchases_order_groups`

- Defined/altered by: `database/migrations/tenant/2025_02_11_101100_create_purchases_order_groups_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->foreignId('creator_id') ->nullable() ->constrained('users') ->nullOnDelete();`
- `$table->timestamps();`

### Foreign-key links

- `creator_id` -> `users` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/purchases/src/Models/OrderGroup.php`
- `plugins/webkul/purchases/src/PurchaseServiceProvider.php`

## `purchases_order_line_moves`

- Defined/altered by: `database/migrations/tenant/2026_04_22_115707_create_purchases_order_line_moves_table_from_purchases.php`

### Column, key, and index definitions

- `$table->foreignId('purchase_order_line_id') ->constrained('purchases_order_lines') ->cascadeOnDelete();`
- `$table->foreignId('inventory_move_id') ->constrained('inventories_moves') ->cascadeOnDelete();`

### Foreign-key links

- `purchase_order_line_id` -> `purchases_order_lines` with `->cascadeOnDelete()`
- `inventory_move_id` -> `inventories_moves` with `->cascadeOnDelete()`

### Code touching this table directly

- `plugins/webkul/inventories/src/InventoryServiceProvider.php`
- `plugins/webkul/inventories/src/Models/Move.php`
- `plugins/webkul/purchases/src/Models/OrderLine.php`
- `plugins/webkul/purchases/src/PurchaseServiceProvider.php`

## `purchases_order_line_taxes`

- Defined/altered by: `database/migrations/tenant/2025_02_11_135617_create_purchases_order_line_taxes_table.php`

### Column, key, and index definitions

- `$table->foreignId('order_line_id') ->constrained('purchases_order_lines') ->cascadeOnDelete();`
- `$table->foreignId('tax_id') ->constrained('accounts_taxes') ->cascadeOnDelete();`

### Foreign-key links

- `order_line_id` -> `purchases_order_lines` with `->cascadeOnDelete()`
- `tax_id` -> `accounts_taxes` with `->cascadeOnDelete()`

### Code touching this table directly

- `plugins/webkul/purchases/src/Models/OrderLine.php`
- `plugins/webkul/purchases/src/PurchaseServiceProvider.php`

## `purchases_order_lines`

- Defined/altered by: `database/migrations/tenant/2025_02_11_101118_create_purchases_order_lines_table.php`, `database/migrations/tenant/2025_03_17_101814_add_inventories_columns_to_purchases_order_lines_table_from_purchases.php`, `database/migrations/tenant/2026_03_11_103115_alter_purchases_order_lines_table.php`, `database/migrations/tenant/2026_04_23_043412_add_procurement_group_id_column_in_purchases_order_lines_table_from_purchases.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->text('name');`
- `$table->string('state')->nullable();`
- `$table->integer('sort')->nullable();`
- `$table->string('qty_received_method')->nullable();`
- `$table->string('display_type')->nullable();`
- `$table->decimal('product_qty', 15, 2);`
- `$table->double('product_uom_qty')->nullable();`
- `$table->double('product_packaging_qty')->nullable();`
- `$table->double('price_tax')->nullable();`
- `$table->decimal('discount', 15, 2)->default(0);`
- `$table->decimal('price_unit', 15, 2)->default(0);`
- `$table->decimal('price_subtotal', 15, 2)->default(0);`
- `$table->decimal('price_total', 15, 2)->default(0);`
- `$table->decimal('qty_invoiced', 15, 2)->default(0);`
- `$table->decimal('qty_received', 15, 2)->default(0);`
- `$table->decimal('qty_received_manual', 15, 2)->default(0);`
- `$table->decimal('qty_to_invoice', 15, 2)->default(0);`
- `$table->boolean('is_downpayment')->default(0);`
- `$table->timestamp('planned_at')->nullable();`
- `$table->string('product_description_variants')->nullable();`
- `$table->boolean('propagate_cancel')->nullable();`
- `$table->decimal('price_total_cc', 15, 2)->default(0);`
- `$table->index('planned_at');`
- `$table->index('product_id');`
- `$table->index('order_id');`
- `$table->index('partner_id');`
- `$table->foreignId('uom_id') ->nullable() ->constrained('unit_of_measures') ->nullOnDelete();`
- `$table->foreignId('product_id') ->nullable() ->constrained('products_products') ->nullOnDelete();`
- `$table->foreignId('product_packaging_id') ->nullable() ->constrained('products_packagings') ->nullOnDelete();`
- `$table->foreignId('order_id') ->constrained('purchases_orders') ->cascadeOnDelete();`
- `$table->foreignId('partner_id') ->nullable() ->constrained('partners_partners') ->nullOnDelete();`
- `$table->foreignId('currency_id') ->nullable() ->constrained('currencies') ->nullOnDelete();`
- `$table->foreignId('company_id') ->nullable() ->constrained('companies') ->nullOnDelete();`
- `$table->foreignId('creator_id') ->nullable() ->constrained('users') ->nullOnDelete();`
- `$table->timestamps();`
- `$table->foreignId('final_location_id') ->nullable() ->constrained('inventories_locations') ->restrictOnDelete();`
- `$table->foreignId('order_point_id') ->nullable() ->constrained('inventories_order_points') ->restrictOnDelete();`
- `$table->foreign('product_id') ->references('id') ->on('products_products') ->restrictOnDelete();`
- `$table->foreign('product_id') ->references('id') ->on('products_products') ->nullOnDelete();`
- `$table->foreignId('procurement_group_id') ->nullable() ->constrained('inventories_procurement_groups') ->nullOnDelete();`

### Foreign-key links

- `uom_id` -> `unit_of_measures` with `->nullOnDelete()`
- `product_id` -> `products_products` with `->nullOnDelete()`
- `product_packaging_id` -> `products_packagings` with `->nullOnDelete()`
- `order_id` -> `purchases_orders` with `->cascadeOnDelete()`
- `partner_id` -> `partners_partners` with `->nullOnDelete()`
- `currency_id` -> `currencies` with `->nullOnDelete()`
- `company_id` -> `companies` with `->nullOnDelete()`
- `creator_id` -> `users` with `->nullOnDelete()`
- `final_location_id` -> `inventories_locations` with `->restrictOnDelete()`
- `order_point_id` -> `inventories_order_points` with `->restrictOnDelete()`
- `product_id` -> `products_products.id` with `->restrictOnDelete()`
- `product_id` -> `products_products.id` with `->nullOnDelete()`
- `procurement_group_id` -> `inventories_procurement_groups` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/inventories/src/InventoryServiceProvider.php`
- `plugins/webkul/purchases/src/Http/Requests/PurchaseOrderRequest.php`
- `plugins/webkul/purchases/src/Models/OrderLine.php`
- `plugins/webkul/purchases/src/PurchaseServiceProvider.php`

## `purchases_order_operations`

- Defined/altered by: `database/migrations/tenant/2025_03_17_115707_create_purchases_order_operations_table_from_purchases.php`

### Column, key, and index definitions

- `$table->foreignId('purchase_order_id') ->constrained('purchases_orders') ->cascadeOnDelete();`
- `$table->foreignId('inventory_operation_id') ->constrained('inventories_operations') ->cascadeOnDelete();`

### Foreign-key links

- `purchase_order_id` -> `purchases_orders` with `->cascadeOnDelete()`
- `inventory_operation_id` -> `inventories_operations` with `->cascadeOnDelete()`

### Code touching this table directly

- `plugins/webkul/inventories/src/InventoryServiceProvider.php`
- `plugins/webkul/inventories/src/Models/Operation.php`
- `plugins/webkul/purchases/src/Models/Order.php`
- `plugins/webkul/purchases/src/PurchaseServiceProvider.php`

## `purchases_orders`

- Defined/altered by: `database/migrations/tenant/2025_02_11_101110_create_purchases_orders_table.php`, `database/migrations/tenant/2025_03_17_101755_add_inventories_columns_to_purchases_orders_table_from_purchases.php`, `database/migrations/tenant/2026_03_13_181105_alter_purchases_orders_table.php`, `database/migrations/tenant/2026_04_15_044345_add_destination_address_id_in_purchases_orders_table.php`, `database/migrations/tenant/2026_04_23_043411_add_procurement_group_id_column_in_purchases_orders_table_from_purchases.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->string('name');`
- `$table->text('description')->nullable();`
- `$table->string('priority')->default(0);`
- `$table->string('origin')->nullable();`
- `$table->string('partner_reference')->nullable();`
- `$table->string('state')->nullable();`
- `$table->string('invoice_status')->default('no');`
- `$table->string('receipt_status')->default('no');`
- `$table->decimal('untaxed_amount', 15, 4)->default(0);`
- `$table->decimal('tax_amount', 15, 4)->default(0);`
- `$table->decimal('total_amount', 15, 4)->default(0);`
- `$table->decimal('total_cc_amount', 15, 4)->default(0);`
- `$table->decimal('currency_rate', 15, 6)->default(0);`
- `$table->integer('invoice_count')->default(0);`
- `$table->datetime('ordered_at');`
- `$table->datetime('approved_at')->nullable();`
- `$table->datetime('planned_at')->nullable();`
- `$table->datetime('calendar_start_at')->nullable();`
- `$table->datetime('effective_date')->nullable();`
- `$table->string('incoterm_location')->nullable();`
- `$table->boolean('mail_reminder_confirmed')->nullable()->default(0);`
- `$table->boolean('mail_reception_confirmed')->nullable()->default(0);`
- `$table->boolean('mail_reception_declined')->nullable()->default(0);`
- `$table->boolean('report_grids')->nullable()->default(0);`
- `$table->foreignId('requisition_id') ->nullable() ->constrained('purchases_requisitions') ->nullOnDelete();`
- `$table->foreignId('purchases_group_id') ->nullable() ->constrained('purchases_order_groups') ->nullOnDelete();`
- `$table->foreignId('partner_id') ->constrained('partners_partners') ->restrictOnDelete();`
- `$table->foreignId('currency_id') ->constrained('currencies') ->restrictOnDelete();`
- `$table->foreignId('fiscal_position_id') ->nullable() ->constrained('accounts_fiscal_positions') ->nullOnDelete();`
- `$table->foreignId('payment_term_id') ->nullable() ->constrained('accounts_payment_terms') ->nullOnDelete();`
- `$table->foreignId('incoterm_id') ->nullable() ->constrained('accounts_incoterms') ->nullOnDelete();`
- `$table->foreignId('user_id') ->nullable() ->constrained('users') ->nullOnDelete();`
- `$table->foreignId('company_id') ->constrained('companies') ->restrictOnDelete();`
- `$table->foreignId('creator_id') ->nullable() ->constrained('users') ->nullOnDelete();`
- `$table->timestamps();`
- `$table->index('name');`
- `$table->index('state');`
- `$table->index('priority');`
- `$table->index('ordered_at');`
- `$table->index('approved_at');`
- `$table->index('planned_at');`
- `$table->index('user_id');`
- `$table->index('company_id');`
- `$table->foreignId('operation_type_id') ->nullable() ->constrained('inventories_operation_types') ->restrictOnDelete();`
- `$table->foreign('requisition_id') ->references('id') ->on('purchases_requisitions') ->restrictOnDelete();`
- `$table->foreign('requisition_id') ->references('id') ->on('purchases_requisitions') ->nullOnDelete();`
- `$table->foreignId('destination_address_id') ->nullable() ->constrained('partners_partners') ->nullOnDelete();`
- `$table->foreignId('procurement_group_id') ->nullable() ->constrained('inventories_procurement_groups') ->nullOnDelete();`

### Foreign-key links

- `requisition_id` -> `purchases_requisitions` with `->nullOnDelete()`
- `purchases_group_id` -> `purchases_order_groups` with `->nullOnDelete()`
- `partner_id` -> `partners_partners` with `->restrictOnDelete()`
- `currency_id` -> `currencies` with `->restrictOnDelete()`
- `fiscal_position_id` -> `accounts_fiscal_positions` with `->nullOnDelete()`
- `payment_term_id` -> `accounts_payment_terms` with `->nullOnDelete()`
- `incoterm_id` -> `accounts_incoterms` with `->nullOnDelete()`
- `user_id` -> `users` with `->nullOnDelete()`
- `company_id` -> `companies` with `->restrictOnDelete()`
- `creator_id` -> `users` with `->nullOnDelete()`
- `operation_type_id` -> `inventories_operation_types` with `->restrictOnDelete()`
- `requisition_id` -> `purchases_requisitions.id` with `->restrictOnDelete()`
- `requisition_id` -> `purchases_requisitions.id` with `->nullOnDelete()`
- `destination_address_id` -> `partners_partners` with `->nullOnDelete()`
- `procurement_group_id` -> `inventories_procurement_groups` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/inventories/src/InventoryServiceProvider.php`
- `plugins/webkul/purchases/src/Models/Order.php`
- `plugins/webkul/purchases/src/PurchaseServiceProvider.php`

## `purchases_requisition_lines`

- Defined/altered by: `database/migrations/tenant/2025_02_11_101105_create_purchases_requisition_lines_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->decimal('qty', 15, 4)->nullable()->default(0);`
- `$table->decimal('price_unit', 15, 4)->nullable()->default(0);`
- `$table->foreignId('requisition_id') ->constrained('purchases_requisitions') ->cascadeOnDelete();`
- `$table->foreignId('product_id') ->constrained('products_products') ->restrictOnDelete();`
- `$table->foreignId('uom_id') ->nullable() ->constrained('unit_of_measures') ->nullOnDelete();`
- `$table->foreignId('company_id') ->nullable() ->constrained('companies') ->nullOnDelete();`
- `$table->foreignId('creator_id') ->nullable() ->constrained('users') ->nullOnDelete();`
- `$table->timestamps();`

### Foreign-key links

- `requisition_id` -> `purchases_requisitions` with `->cascadeOnDelete()`
- `product_id` -> `products_products` with `->restrictOnDelete()`
- `uom_id` -> `unit_of_measures` with `->nullOnDelete()`
- `company_id` -> `companies` with `->nullOnDelete()`
- `creator_id` -> `users` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/purchases/src/Http/Requests/PurchaseAgreementRequest.php`
- `plugins/webkul/purchases/src/Models/RequisitionLine.php`
- `plugins/webkul/purchases/src/PurchaseServiceProvider.php`

## `purchases_requisitions`

- Defined/altered by: `database/migrations/tenant/2025_02_11_101101_create_purchases_requisitions_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->string('name');`
- `$table->string('type');`
- `$table->string('state');`
- `$table->string('reference')->nullable();`
- `$table->date('starts_at')->nullable();`
- `$table->date('ends_at')->nullable();`
- `$table->text('description')->nullable();`
- `$table->foreignId('currency_id') ->constrained('currencies') ->restrictOnDelete();`
- `$table->foreignId('partner_id') ->constrained('partners_partners') ->restrictOnDelete();`
- `$table->foreignId('user_id') ->nullable() ->constrained('users') ->nullOnDelete();`
- `$table->foreignId('company_id') ->constrained('companies') ->restrictOnDelete();`
- `$table->foreignId('creator_id') ->nullable() ->constrained('users') ->nullOnDelete();`
- `$table->softDeletes();`
- `$table->timestamps();`

### Foreign-key links

- `currency_id` -> `currencies` with `->restrictOnDelete()`
- `partner_id` -> `partners_partners` with `->restrictOnDelete()`
- `user_id` -> `users` with `->nullOnDelete()`
- `company_id` -> `companies` with `->restrictOnDelete()`
- `creator_id` -> `users` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/purchases/src/Http/Requests/PurchaseOrderRequest.php`
- `plugins/webkul/purchases/src/Models/Requisition.php`
- `plugins/webkul/purchases/src/PurchaseServiceProvider.php`

# Model map

## `AccountMove`

- File: `src/Models/AccountMove.php`
- Explicit table: Eloquent convention / inherited
- Relationships:
  - `purchaseOrders()` - BelongsToMany -> Order

## `AccountMoveLine`

- File: `src/Models/AccountMoveLine.php`
- Explicit table: Eloquent convention / inherited
- Relationships:
  - `purchaseOrderLine()` - BelongsTo -> OrderLine via `purchase_order_line_id`

## `Attribute`

- File: `src/Models/Attribute.php`
- Explicit table: Eloquent convention / inherited
- Relationships: none declared in this class.

## `Bill`

- File: `src/Models/Bill.php`
- Explicit table: Eloquent convention / inherited
- Relationships:
  - `purchaseOrders()` - BelongsToMany -> Order

## `Category`

- File: `src/Models/Category.php`
- Explicit table: Eloquent convention / inherited
- Relationships: none declared in this class.

## `Currency`

- File: `src/Models/Currency.php`
- Explicit table: Eloquent convention / inherited
- Relationships: none declared in this class.

## `CustomerPurchaseOrder`

- File: `src/Models/CustomerPurchaseOrder.php`
- Explicit table: Eloquent convention / inherited
- Relationships: none declared in this class.

## `Order`

- File: `src/Models/Order.php`
- Explicit table: `purchases_orders`
- Relationships:
  - `requisition()` - BelongsTo -> Requisition
  - `group()` - BelongsTo -> OrderGroup
  - `partner()` - BelongsTo -> Partner
  - `fiscalPosition()` - BelongsTo -> FiscalPosition
  - `paymentTerm()` - BelongsTo -> PaymentTerm
  - `incoterm()` - BelongsTo -> Incoterm
  - `currency()` - BelongsTo -> Currency
  - `user()` - BelongsTo -> User
  - `company()` - BelongsTo -> Company
  - `creator()` - BelongsTo -> User
  - `destinationAddress()` - BelongsTo -> Partner via `destination_address_id`
  - `lines()` - HasMany -> OrderLine via `order_id`
  - `accountMoves()` - BelongsToMany -> AccountMove
  - `bills()` - BelongsToMany -> Bill
  - `operationType()` - BelongsTo -> OperationType via `operation_type_id`
  - `operations()` - BelongsToMany -> Receipt
  - `procurementGroup()` - BelongsTo -> ProcurementGroup via `procurement_group_id`

## `OrderGroup`

- File: `src/Models/OrderGroup.php`
- Explicit table: `purchases_order_groups`
- Relationships:
  - `creator()` - BelongsTo -> User

## `OrderLine`

- File: `src/Models/OrderLine.php`
- Explicit table: `purchases_order_lines`
- Relationships:
  - `order()` - BelongsTo -> Order
  - `partner()` - BelongsTo -> Partner
  - `product()` - BelongsTo -> Product
  - `productPackaging()` - BelongsTo -> Packaging
  - `uom()` - BelongsTo -> UOM
  - `taxes()` - BelongsToMany -> Tax
  - `currency()` - BelongsTo -> Currency
  - `user()` - BelongsTo -> User
  - `company()` - BelongsTo -> Company
  - `creator()` - BelongsTo -> User
  - `accountMoveLines()` - HasMany -> AccountMoveLine via `purchase_order_line_id`
  - `inventoryMoves()` - HasMany -> InventoryMove via `purchase_order_line_id`
  - `moveDestinations()` - BelongsToMany -> InventoryMove
  - `finalLocation()` - BelongsTo -> Location via `final_location_id`
  - `orderPoint()` - BelongsTo -> OrderPoint via `order_point_id`
  - `procurementGroup()` - BelongsTo -> ProcurementGroup via `procurement_group_id`

## `Packaging`

- File: `src/Models/Packaging.php`
- Explicit table: Eloquent convention / inherited
- Relationships: none declared in this class.

## `Partner`

- File: `src/Models/Partner.php`
- Explicit table: Eloquent convention / inherited
- Relationships:
  - `orders()` - HasMany -> Order
  - `accountMoves()` - HasMany -> Move

## `Product`

- File: `src/Models/Product.php`
- Explicit table: Eloquent convention / inherited
- Relationships:
  - `sellers()` - HasMany -> ProductSupplier

## `ProductSupplier`

- File: `src/Models/ProductSupplier.php`
- Explicit table: Eloquent convention / inherited
- Relationships: none declared in this class.

## `PurchaseOrder`

- File: `src/Models/PurchaseOrder.php`
- Explicit table: Eloquent convention / inherited
- Relationships: none declared in this class.

## `Quotation`

- File: `src/Models/Quotation.php`
- Explicit table: Eloquent convention / inherited
- Relationships: none declared in this class.

## `Requisition`

- File: `src/Models/Requisition.php`
- Explicit table: `purchases_requisitions`
- Relationships:
  - `partner()` - BelongsTo -> Partner
  - `currency()` - BelongsTo -> Currency
  - `user()` - BelongsTo -> User
  - `company()` - BelongsTo -> Company
  - `creator()` - BelongsTo -> User
  - `lines()` - HasMany -> RequisitionLine
  - `orders()` - HasMany -> Order

## `RequisitionLine`

- File: `src/Models/RequisitionLine.php`
- Explicit table: `purchases_requisition_lines`
- Relationships:
  - `requisition()` - BelongsTo -> Requisition
  - `product()` - BelongsTo -> Product
  - `uom()` - BelongsTo -> UOM
  - `company()` - BelongsTo -> Company
  - `creator()` - BelongsTo -> User

## `UOMCategory`

- File: `src/Models/UOMCategory.php`
- Explicit table: Eloquent convention / inherited
- Relationships: none declared in this class.

