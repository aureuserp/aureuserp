# sales schema and relationships

> Generated from the current migrations and models. Read the named migration/model before changing a column because later migrations may modify earlier definitions.

## `inventories_moves`

- Defined/altered by: `database/migrations/tenant/2025_04_07_111610_add_sales_columns_to_inventories_moves_table_from_sales.php`

### Column, key, and index definitions

- `$table->foreignId('sale_order_line_id') ->nullable() ->constrained('sales_order_lines') ->restrictOnDelete();`

### Foreign-key links

- `sale_order_line_id` -> `sales_order_lines` with `->restrictOnDelete()`

### Code touching this table directly

- `plugins/webkul/inventories/src/Filament/Clusters/Operations/Resources/OperationResource/Pages/ManageMoves.php`
- `plugins/webkul/inventories/src/Http/Requests/OperationRequest.php`
- `plugins/webkul/inventories/src/InventoryServiceProvider.php`
- `plugins/webkul/inventories/src/Models/Move.php`
- `plugins/webkul/manufacturing/src/ManufacturingServiceProvider.php`
- `plugins/webkul/purchases/src/PurchaseServiceProvider.php`
- `plugins/webkul/sales/src/SaleServiceProvider.php`

## `inventories_operations`

- Defined/altered by: `database/migrations/tenant/2025_04_07_111609_add_sales_columns_to_inventories_operations_table_from_sales.php`

### Column, key, and index definitions

- `$table->foreignId('sale_order_id') ->nullable() ->constrained('sales_orders') ->restrictOnDelete();`

### Foreign-key links

- `sale_order_id` -> `sales_orders` with `->restrictOnDelete()`

### Code touching this table directly

- `plugins/webkul/barcode/src/Livewire/Dashboard.php`
- `plugins/webkul/inventories/src/InventoryServiceProvider.php`
- `plugins/webkul/inventories/src/Models/Operation.php`
- `plugins/webkul/sales/src/SaleServiceProvider.php`

## `inventories_procurement_groups`

- Defined/altered by: `database/migrations/tenant/2026_04_08_043511_add_sale_order_id_column_in_inventories_procurement_groups_table_from_sales.php`

### Column, key, and index definitions

- `$table->foreignId('sale_order_id') ->nullable() ->constrained('sales_orders') ->restrictOnDelete();`

### Foreign-key links

- `sale_order_id` -> `sales_orders` with `->restrictOnDelete()`

### Code touching this table directly

- `plugins/webkul/inventories/src/InventoryServiceProvider.php`
- `plugins/webkul/inventories/src/Models/ProcurementGroup.php`
- `plugins/webkul/sales/src/SaleServiceProvider.php`

## `products_categories`

- Defined/altered by: `database/migrations/tenant/2025_01_28_102329_create_add_columns_to_product_categories_table.php`

### Column, key, and index definitions

- `$table->json('product_properties_definition')->nullable()->comment('Product Properties Definition');`

### Foreign-key links

- No explicit foreign key was found in this plugin's migrations. Check later migrations and inherited tables.

### Code touching this table directly

- `app/Actions/Edge/PullSyncUpdates.php`
- `plugins/webkul/accounts/src/AccountServiceProvider.php`
- `plugins/webkul/products/src/Http/Requests/CategoryRequest.php`
- `plugins/webkul/products/src/Http/Requests/ProductRequest.php`
- `plugins/webkul/products/src/Models/Category.php`
- `plugins/webkul/products/src/ProductServiceProvider.php`
- `plugins/webkul/restaurant-kds/src/Http/Requests/SaveStationRequest.php`
- `plugins/webkul/restaurant-pos/src/Http/Requests/SaveMenuRequest.php`

## `sales_advance_payment_invoice_order_sales`

- Defined/altered by: `database/migrations/tenant/2025_03_06_133458_create_sales_advance_payment_invoice_order_sales_table.php`

### Column, key, and index definitions

- `$table->unsignedBigInteger('advance_payment_invoice_id');`
- `$table->unsignedBigInteger('order_id');`
- `$table->foreign('advance_payment_invoice_id', 'sapios_api_fk') ->references('id') ->on('sales_advance_payment_invoices') ->cascadeOnDelete();`
- `$table->foreign('order_id', 'sapios_order_fk') ->references('id') ->on('sales_orders') ->cascadeOnDelete();`

### Foreign-key links

- No explicit foreign key was found in this plugin's migrations. Check later migrations and inherited tables.

### Code touching this table directly

- `plugins/webkul/sales/src/Models/AdvancedPaymentInvoice.php`
- `plugins/webkul/sales/src/Models/AdvancedPaymentInvoiceOrderSale.php`
- `plugins/webkul/sales/src/SaleServiceProvider.php`

## `sales_advance_payment_invoices`

- Defined/altered by: `database/migrations/tenant/2025_03_06_133433_create_sales_advance_payment_invoices_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->foreignId('currency_id')->nullable()->comment('Currency')->constrained('currencies')->nullOnDelete();`
- `$table->foreignId('company_id')->nullable()->comment('Company')->constrained('companies')->nullOnDelete();`
- `$table->foreignId('creator_id')->nullable()->comment('Created By')->constrained('users')->nullOnDelete();`
- `$table->string('advance_payment_method')->comment('Create Invoice');`
- `$table->decimal('fixed_amount', 15, 4)->default(0)->nullable()->comment('Fixed Amount');`
- `$table->decimal('amount', 15, 4)->default(0)->nullable()->comment('Amount');`
- `$table->boolean('deduct_down_payments')->default(0)->comment('Deduct Down Payments');`
- `$table->boolean('consolidated_billing')->default(0)->comment('Consolidated Billing');`
- `$table->timestamps();`

### Foreign-key links

- `currency_id` -> `currencies` with `->nullOnDelete()`
- `company_id` -> `companies` with `->nullOnDelete()`
- `creator_id` -> `users` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/sales/src/Models/AdvancedPaymentInvoice.php`
- `plugins/webkul/sales/src/SaleServiceProvider.php`

## `sales_order_invoices`

- Defined/altered by: `database/migrations/tenant/2025_03_05_124400_create_sales_order_invoices_table.php`

### Column, key, and index definitions

- `$table->foreignId('order_id') ->constrained('sales_orders') ->cascadeOnDelete();`
- `$table->foreignId('move_id') ->constrained('accounts_account_moves') ->cascadeOnDelete();`

### Foreign-key links

- `order_id` -> `sales_orders` with `->cascadeOnDelete()`
- `move_id` -> `accounts_account_moves` with `->cascadeOnDelete()`

### Code touching this table directly

- `plugins/webkul/sales/src/Models/Invoice.php`
- `plugins/webkul/sales/src/Models/Order.php`
- `plugins/webkul/sales/src/SaleServiceProvider.php`

## `sales_order_line_invoices`

- Defined/altered by: `database/migrations/tenant/2025_03_05_124400_create_sales_order_line_invoices_table.php`

### Column, key, and index definitions

- `$table->foreignId('order_line_id') ->constrained('sales_order_lines') ->cascadeOnDelete();`
- `$table->foreignId('invoice_line_id') ->constrained('accounts_account_move_lines') ->cascadeOnDelete();`

### Foreign-key links

- `order_line_id` -> `sales_order_lines` with `->cascadeOnDelete()`
- `invoice_line_id` -> `accounts_account_move_lines` with `->cascadeOnDelete()`

### Code touching this table directly

- `plugins/webkul/sales/src/Listeners/ComputeSaleOrderFromMoveListener.php`
- `plugins/webkul/sales/src/Models/OrderLine.php`
- `plugins/webkul/sales/src/SaleServiceProvider.php`

## `sales_order_line_taxes`

- Defined/altered by: `database/migrations/tenant/2025_03_05_124300_create_sales_order_line_taxes_table.php`

### Column, key, and index definitions

- `$table->foreignId('order_line_id') ->constrained('sales_order_lines') ->cascadeOnDelete();`
- `$table->foreignId('tax_id') ->constrained('accounts_taxes') ->cascadeOnDelete();`

### Foreign-key links

- `order_line_id` -> `sales_order_lines` with `->cascadeOnDelete()`
- `tax_id` -> `accounts_taxes` with `->cascadeOnDelete()`

### Code touching this table directly

- `plugins/webkul/sales/src/Models/OrderLine.php`
- `plugins/webkul/sales/src/SaleServiceProvider.php`

## `sales_order_lines`

- Defined/altered by: `database/migrations/tenant/2025_02_05_102851_create_sales_order_lines_table.php`, `database/migrations/tenant/2025_04_09_101814_add_inventories_columns_to_sales_order_lines_table_from_sales.php`, `database/migrations/tenant/2026_03_11_095519_alter_sales_order_lines_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->integer('sort')->nullable()->comment('Sort Order');`
- `$table->foreignId('order_id')->comment('Order Reference')->constrained('sales_orders')->cascadeOnDelete();`
- `$table->foreignId('company_id')->nullable()->comment('Company Reference')->constrained('companies')->nullOnDelete();`
- `$table->foreignId('currency_id')->nullable()->comment('Currency Reference')->constrained('currencies')->nullOnDelete();`
- `$table->foreignId('order_partner_id')->nullable()->comment('Order Partner Reference')->constrained('partners_partners')->nullOnDelete();`
- `$table->foreignId('salesman_id')->nullable()->comment('Salesman Reference')->constrained('users')->nullOnDelete();`
- `$table->foreignId('product_id')->nullable()->comment('Product Reference')->constrained('products_products')->nullOnDelete();`
- `$table->foreignId('product_uom_id')->nullable()->comment('Product UOM Reference')->constrained('unit_of_measures')->nullOnDelete();`
- `$table->foreignId('linked_sale_order_sale_id')->nullable()->comment('Linked Sale Order Sale Reference')->constrained('sales_order_lines')->nullOnDelete();`
- `$table->foreignId('product_packaging_id')->nullable()->comment('Product Packaging Reference')->constrained('products_packagings')->nullOnDelete();`
- `$table->foreignId('creator_id')->nullable()->comment('Creator Reference')->constrained('users')->nullOnDelete();`
- `$table->string('state')->nullable()->comment('Order State');`
- `$table->string('display_type')->nullable()->comment('Display Type');`
- `$table->string('virtual_id')->nullable()->comment('Virtual ID');`
- `$table->string('linked_virtual_id')->nullable()->comment('Linked Virtual ID');`
- `$table->string('qty_delivered_method')->nullable()->comment('Quantity Delivered Method');`
- `$table->string('invoice_status')->nullable()->comment('Invoice Status');`
- `$table->string('analytic_distribution')->nullable()->comment('Analytic Distribution Status');`
- `$table->string('name')->comment('Name');`
- `$table->decimal('product_uom_qty', 15, 4)->comment('Product UOM Quantity')->default(0);`
- `$table->decimal('product_qty', 15, 4)->comment('Product Quantity')->default(0);`
- `$table->decimal('price_unit', 15, 4)->comment('Price Unit')->default(0);`
- `$table->decimal('discount', 15, 4)->nullable()->comment('Discount')->default(0);`
- `$table->decimal('price_subtotal', 15, 4)->nullable()->comment('Price Subtotal')->default(0);`
- `$table->decimal('price_total', 15, 4)->nullable()->comment('Price Total')->default(0);`
- `$table->decimal('price_reduce_taxexcl', 15, 4)->nullable()->comment('Price Reduce Tax excl')->default(0);`
- `$table->decimal('price_reduce_taxinc', 15, 4)->nullable()->comment('Price Reduce Tax incl')->default(0);`
- `$table->decimal('purchase_price', 15, 4)->nullable()->comment('Cost')->default(0);`
- `$table->decimal('margin', 15, 4)->nullable()->comment('Margin')->default(0);`
- `$table->decimal('margin_percent', 15, 4)->nullable()->comment('Margin (%)')->default(0);`
- `$table->decimal('qty_delivered', 15, 4)->nullable()->comment('Delivery Quantity')->default(0);`
- `$table->decimal('qty_invoiced', 15, 4)->nullable()->comment('Invoiced Quantity')->default(0);`
- `$table->decimal('qty_to_invoice', 15, 4)->nullable()->comment('Quantity To Invoice')->default(0);`
- `$table->decimal('untaxed_amount_invoiced', 15, 4)->nullable()->comment('Untaxed Invoiced Amount')->default(0);`
- `$table->decimal('untaxed_amount_to_invoice', 15, 4)->nullable()->comment('Untaxed Amount To Invoice')->default(0);`
- `$table->boolean('is_downpayment')->default(false)->nullable()->comment('Is a down payment');`
- `$table->boolean('is_expense')->default(false)->nullable()->comment('Is expense');`
- `$table->timestamp('create_date')->nullable()->comment('Created on');`
- `$table->timestamp('write_date')->nullable()->comment('Last Updated on');`
- `$table->decimal('technical_price_unit', 15, 4)->nullable()->comment('Technical Price Unit')->default(0);`
- `$table->decimal('price_tax', 15, 4)->nullable()->comment('Total Tax')->default(0);`
- `$table->decimal('product_packaging_qty', 15, 4)->nullable()->comment('Packaging Quantity')->default(0);`
- `$table->decimal('customer_lead', 15, 4)->comment('Lead Time')->default(0);`
- `$table->timestamps();`
- `$table->foreignId('route_id') ->nullable() ->constrained('inventories_routes') ->restrictOnDelete();`
- `$table->foreignId('warehouse_id') ->nullable() ->constrained('inventories_warehouses') ->nullOnDelete();`
- `$table->foreign('product_id') ->references('id') ->on('products_products') ->restrictOnDelete();`
- `$table->foreign('product_id') ->references('id') ->on('products_products') ->nullOnDelete();`

### Foreign-key links

- `order_id` -> `sales_orders` with `->cascadeOnDelete()`
- `company_id` -> `companies` with `->nullOnDelete()`
- `currency_id` -> `currencies` with `->nullOnDelete()`
- `order_partner_id` -> `partners_partners` with `->nullOnDelete()`
- `salesman_id` -> `users` with `->nullOnDelete()`
- `product_id` -> `products_products` with `->nullOnDelete()`
- `product_uom_id` -> `unit_of_measures` with `->nullOnDelete()`
- `linked_sale_order_sale_id` -> `sales_order_lines` with `->nullOnDelete()`
- `product_packaging_id` -> `products_packagings` with `->nullOnDelete()`
- `creator_id` -> `users` with `->nullOnDelete()`
- `route_id` -> `inventories_routes` with `->restrictOnDelete()`
- `warehouse_id` -> `inventories_warehouses` with `->nullOnDelete()`
- `product_id` -> `products_products.id` with `->restrictOnDelete()`
- `product_id` -> `products_products.id` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/inventories/src/InventoryServiceProvider.php`
- `plugins/webkul/sales/src/Http/Requests/OrderRequest.php`
- `plugins/webkul/sales/src/Models/OrderLine.php`
- `plugins/webkul/sales/src/SaleServiceProvider.php`

## `sales_order_options`

- Defined/altered by: `database/migrations/tenant/2025_03_05_073635_create_sales_order_options_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->integer('sort')->nullable()->default(0);`
- `$table->foreignId('order_id')->nullable()->comment('Sale Order Reference')->constrained('sales_orders')->cascadeOnDelete();`
- `$table->foreignId('product_id')->comment('Product')->constrained('products_products')->restrictOnDelete();`
- `$table->foreignId('line_id')->nullable()->comment('Sale Order Line Reference')->constrained('sales_order_lines')->nullOnDelete();`
- `$table->foreignId('uom_id')->nullable()->constrained('unit_of_measures')->nullOnDelete();`
- `$table->foreignId('creator_id')->nullable()->constrained('users')->nullOnDelete();`
- `$table->string('name')->comment('Description');`
- `$table->decimal('quantity', 15, 4)->nullable()->comment('Quantity');`
- `$table->decimal('price_unit', 15, 4)->nullable()->comment('Price Unit');`
- `$table->decimal('discount', 5, 2)->nullable()->comment('Discount (%)');`
- `$table->timestamps();`

### Foreign-key links

- `order_id` -> `sales_orders` with `->cascadeOnDelete()`
- `product_id` -> `products_products` with `->restrictOnDelete()`
- `line_id` -> `sales_order_lines` with `->nullOnDelete()`
- `uom_id` -> `unit_of_measures` with `->nullOnDelete()`
- `creator_id` -> `users` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/sales/src/Models/OrderOption.php`
- `plugins/webkul/sales/src/SaleServiceProvider.php`

## `sales_order_tags`

- Defined/altered by: `database/migrations/tenant/2025_03_05_124400_create_sales_order_tags_table.php`

### Column, key, and index definitions

- `$table->unsignedBigInteger('order_id')->nullable();`
- `$table->unsignedBigInteger('tag_id')->nullable();`
- `$table->foreign('order_id')->references('id')->on('sales_orders')->onDelete('cascade');`
- `$table->foreign('tag_id')->references('id')->on('sales_tags')->onDelete('cascade');`

### Foreign-key links

- `order_id` -> `sales_orders.id` with `->onDelete('cascade')`
- `tag_id` -> `sales_tags.id` with `->onDelete('cascade')`

### Code touching this table directly

- `plugins/webkul/sales/src/Filament/Clusters/Orders/Resources/QuotationResource/Schemas/QuotationForm.php`
- `plugins/webkul/sales/src/Http/Controllers/API/V1/OrderController.php`
- `plugins/webkul/sales/src/Http/Requests/OrderRequest.php`
- `plugins/webkul/sales/src/Models/Order.php`
- `plugins/webkul/sales/src/SaleServiceProvider.php`

## `sales_order_template_products`

- Defined/altered by: `database/migrations/tenant/2025_02_05_080609_create_sales_order_template_products_table.php`, `database/migrations/tenant/2026_03_11_103613_alter_sales_order_template_products_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->integer('sort')->nullable()->comment('Sort');`
- `$table->foreignId('order_template_id')->comment('Order Template')->constrained('sales_order_templates')->cascadeOnDelete();`
- `$table->foreignId('company_id')->nullable()->comment('Company')->constrained('companies')->nullOnDelete();`
- `$table->foreignId('product_id')->nullable()->comment('Product')->constrained('products_products')->nullOnDelete();`
- `$table->foreignId('product_uom_id')->nullable()->comment('UOM')->constrained('unit_of_measures')->nullOnDelete();`
- `$table->foreignId('creator_id')->nullable()->comment('Creator')->constrained('users')->nullOnDelete();`
- `$table->string('display_type')->nullable()->comment('Display Type');`
- `$table->string('name')->nullable()->comment('Name');`
- `$table->decimal('quantity', 15, 4)->comment('Quantity')->default(0);`
- `$table->timestamps();`
- `$table->foreign('product_id') ->references('id') ->on('products_products') ->restrictOnDelete();`
- `$table->foreign('product_id') ->references('id') ->on('products_products') ->nullOnDelete();`

### Foreign-key links

- `order_template_id` -> `sales_order_templates` with `->cascadeOnDelete()`
- `company_id` -> `companies` with `->nullOnDelete()`
- `product_id` -> `products_products` with `->nullOnDelete()`
- `product_uom_id` -> `unit_of_measures` with `->nullOnDelete()`
- `creator_id` -> `users` with `->nullOnDelete()`
- `product_id` -> `products_products.id` with `->restrictOnDelete()`
- `product_id` -> `products_products.id` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/sales/src/Models/OrderTemplateProduct.php`
- `plugins/webkul/sales/src/SaleServiceProvider.php`

## `sales_order_templates`

- Defined/altered by: `database/migrations/tenant/2025_01_28_122700_create_sales_order_templates_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->integer('sort')->nullable()->default(0);`
- `$table->foreignId('company_id')->nullable()->constrained('companies')->nullOnDelete();`
- `$table->integer('number_of_days')->nullable()->comment('Quotation Duration');`
- `$table->foreignId('creator_id')->nullable()->constrained('users')->nullOnDelete();`
- `$table->string('name')->comment('Quotation Template');`
- `$table->text('note')->nullable()->comment('Terms & Conditions');`
- `$table->integer('journal_id')->nullable()->comment('Invoicing Journal');`
- `$table->boolean('is_active')->nullable()->default(false)->comment('Status');`
- `$table->boolean('require_signature')->nullable()->default(false)->comment('Require Signature');`
- `$table->boolean('require_payment')->nullable()->default(false)->comment('Require Payment');`
- `$table->decimal('prepayment_percentage', 15, 4)->nullable()->comment('Prepayment Percentage')->default(0);`
- `$table->timestamps();`

### Foreign-key links

- `company_id` -> `companies` with `->nullOnDelete()`
- `creator_id` -> `users` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/sales/src/Models/OrderTemplate.php`
- `plugins/webkul/sales/src/SaleServiceProvider.php`

## `sales_orders`

- Defined/altered by: `database/migrations/tenant/2025_02_05_053212_create_sales_orders_table.php`, `database/migrations/tenant/2025_04_09_080746_add_delivery_status_column_in_sales_orders_table.php`, `database/migrations/tenant/2025_04_09_101755_add_inventories_columns_to_sales_orders_table_from_sales.php`, `database/migrations/tenant/2026_04_08_043411_add_procurement_group_id_column_in_sales_orders_table_from_sales.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->foreignId('utm_source_id')->nullable()->comment('UTM source')->constrained('utm_sources')->nullOnDelete();`
- `$table->foreignId('campaign_id')->nullable()->comment('Campaign')->constrained('utm_campaigns')->nullOnDelete();`
- `$table->foreignId('medium_id')->nullable()->comment('Recruitments utm sources')->constrained('utm_mediums')->nullOnDelete();`
- `$table->foreignId('company_id')->comment('Company')->constrained('companies')->restrictOnDelete();`
- `$table->foreignId('partner_id')->comment('Partner')->constrained('partners_partners')->restrictOnDelete();`
- `$table->foreignId('journal_id')->nullable()->comment('Invoicing Journal')->constrained('accounts_journals')->nullOnDelete();`
- `$table->foreignId('partner_invoice_id')->comment('Invoice Address')->constrained('partners_partners')->restrictOnDelete();`
- `$table->foreignId('partner_shipping_id')->comment('Shipping Address')->constrained('partners_partners')->restrictOnDelete();`
- `$table->foreignId('fiscal_position_id')->nullable()->comment('Fiscal Position')->constrained('accounts_fiscal_positions')->nullOnDelete();`
- `$table->foreignId('payment_term_id')->nullable()->comment('Payment Term')->constrained('accounts_payment_terms')->nullOnDelete();`
- `$table->foreignId('currency_id')->comment('Currency')->constrained('currencies')->restrictOnDelete();`
- `$table->foreignId('user_id')->nullable()->comment('Salesperson')->constrained('users')->nullOnDelete();`
- `$table->foreignId('team_id')->nullable()->comment('Sales Team')->constrained('sales_teams')->nullOnDelete();`
- `$table->foreignId('creator_id')->nullable()->comment('Created by')->constrained('users')->nullOnDelete();`
- `$table->foreignId('sale_order_template_id')->nullable()->comment('Order Template')->constrained('sales_order_templates')->nullOnDelete();`
- `$table->string('access_token')->nullable()->comment('Access Token');`
- `$table->string('name')->comment('Order Reference');`
- `$table->string('state')->nullable()->comment('Status');`
- `$table->string('client_order_ref')->nullable()->comment('Customer Reference');`
- `$table->string('origin')->nullable()->comment('Source Document');`
- `$table->string('reference')->nullable()->comment('Payment Reference');`
- `$table->string('signed_by')->nullable()->comment('Signed By');`
- `$table->string('invoice_status')->nullable()->comment('Invoice Status');`
- `$table->date('validity_date')->nullable()->comment('Expiration Date');`
- `$table->text('note')->nullable()->comment('Terms and conditions');`
- `$table->decimal('currency_rate', 15, 4)->nullable()->comment('Currency Rate')->default(0);`
- `$table->decimal('amount_untaxed', 15, 4)->nullable()->comment('Untaxed Amount')->default(0);`
- `$table->decimal('amount_tax', 15, 4)->nullable()->comment('Taxes')->default(0);`
- `$table->decimal('amount_total', 15, 4)->nullable()->comment('Total')->default(0);`
- `$table->boolean('locked')->default(false)->comment('Locked');`
- `$table->boolean('require_signature')->default(false)->comment('Require Signature');`
- `$table->boolean('require_payment')->default(false)->comment('Require Payment');`
- `$table->date('commitment_date')->nullable()->comment('Commitment Date');`
- `$table->date('date_order')->comment('Order Date');`
- `$table->date('signed_on')->nullable()->comment('Signed On');`
- `$table->decimal('prepayment_percent', 15, 4)->nullable()->comment('Prepayment Percentage')->default(0);`
- `$table->softDeletes();`
- `$table->timestamps();`
- `$table->string('delivery_status')->default(OrderDeliveryStatus::NO)->after('invoice_status')->nullable()->comment('Status of the delivery');`
- `$table->foreignId('warehouse_id') ->nullable() ->constrained('inventories_warehouses') ->nullOnDelete();`
- `$table->foreignId('procurement_group_id') ->nullable() ->constrained('inventories_procurement_groups') ->nullOnDelete();`

### Foreign-key links

- `utm_source_id` -> `utm_sources` with `->nullOnDelete()`
- `campaign_id` -> `utm_campaigns` with `->nullOnDelete()`
- `medium_id` -> `utm_mediums` with `->nullOnDelete()`
- `company_id` -> `companies` with `->restrictOnDelete()`
- `partner_id` -> `partners_partners` with `->restrictOnDelete()`
- `journal_id` -> `accounts_journals` with `->nullOnDelete()`
- `partner_invoice_id` -> `partners_partners` with `->restrictOnDelete()`
- `partner_shipping_id` -> `partners_partners` with `->restrictOnDelete()`
- `fiscal_position_id` -> `accounts_fiscal_positions` with `->nullOnDelete()`
- `payment_term_id` -> `accounts_payment_terms` with `->nullOnDelete()`
- `currency_id` -> `currencies` with `->restrictOnDelete()`
- `user_id` -> `users` with `->nullOnDelete()`
- `team_id` -> `sales_teams` with `->nullOnDelete()`
- `creator_id` -> `users` with `->nullOnDelete()`
- `sale_order_template_id` -> `sales_order_templates` with `->nullOnDelete()`
- `warehouse_id` -> `inventories_warehouses` with `->nullOnDelete()`
- `procurement_group_id` -> `inventories_procurement_groups` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/inventories/src/InventoryServiceProvider.php`
- `plugins/webkul/sales/src/Models/Order.php`
- `plugins/webkul/sales/src/SaleServiceProvider.php`

## `sales_tags`

- Defined/altered by: `database/migrations/tenant/2025_03_05_124300_create_sales_tag_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->foreignId('creator_id')->nullable()->constrained('users')->nullOnDelete();`
- `$table->string('name')->comment('Name');`
- `$table->string('color')->nullable()->comment('Color');`
- `$table->timestamps();`

### Foreign-key links

- `creator_id` -> `users` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/sales/src/Http/Requests/OrderRequest.php`
- `plugins/webkul/sales/src/Http/Requests/TagRequest.php`
- `plugins/webkul/sales/src/Models/Tag.php`

## `sales_team_members`

- Defined/altered by: `database/migrations/tenant/2025_01_28_074033_create_sales_team_members_table.php`

### Column, key, and index definitions

- `$table->foreignId('team_id')->constrained('sales_teams')->cascadeOnDelete();`
- `$table->foreignId('user_id')->constrained('users')->cascadeOnDelete();`

### Foreign-key links

- `team_id` -> `sales_teams` with `->cascadeOnDelete()`
- `user_id` -> `users` with `->cascadeOnDelete()`

### Code touching this table directly

- `plugins/webkul/sales/src/Filament/Clusters/Configuration/Resources/TeamResource/Schemas/TeamForm.php`
- `plugins/webkul/sales/src/Models/Team.php`
- `plugins/webkul/sales/src/Models/TeamMember.php`
- `plugins/webkul/sales/src/SaleServiceProvider.php`

## `sales_teams`

- Defined/altered by: `database/migrations/tenant/2025_01_28_061110_create_sales_teams_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->integer('sort')->default(0)->nullable();`
- `$table->foreignId('company_id')->nullable()->constrained('companies')->nullOnDelete()->comment('Company ID');`
- `$table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete()->comment('Team Leader');`
- `$table->string('color')->nullable()->comment('Color');`
- `$table->foreignId('creator_id')->nullable()->constrained('users')->nullOnDelete()->comment('Team Leader');`
- `$table->string('name')->comment('Name');`
- `$table->boolean('is_active')->nullable()->default(0)->comment('Is Active');`
- `$table->decimal('invoiced_target', 15, 4)->nullable()->comment('Invoiced Target')->default(0);`
- `$table->softDeletes();`
- `$table->timestamps();`

### Foreign-key links

- `company_id` -> `companies` with `->nullOnDelete()->comment('Company ID')`
- `user_id` -> `users` with `->nullOnDelete()->comment('Team Leader')`
- `creator_id` -> `users` with `->nullOnDelete()->comment('Team Leader')`

### Code touching this table directly

- `plugins/webkul/sales/src/Models/Team.php`
- `plugins/webkul/sales/src/SaleServiceProvider.php`

# Model map

## `ActivityPlan`

- File: `src/Models/ActivityPlan.php`
- Explicit table: Eloquent convention / inherited
- Relationships: none declared in this class.

## `ActivityType`

- File: `src/Models/ActivityType.php`
- Explicit table: Eloquent convention / inherited
- Relationships: none declared in this class.

## `AdvancedPaymentInvoice`

- File: `src/Models/AdvancedPaymentInvoice.php`
- Explicit table: `sales_advance_payment_invoices`
- Relationships:
  - `creator()` - BelongsTo -> User
  - `orders()` - BelongsToMany -> Order

## `AdvancedPaymentInvoiceOrderSale`

- File: `src/Models/AdvancedPaymentInvoiceOrderSale.php`
- Explicit table: `sales_advance_payment_invoice_order_sales`
- Relationships: none declared in this class.

## `Attribute`

- File: `src/Models/Attribute.php`
- Explicit table: Eloquent convention / inherited
- Relationships: none declared in this class.

## `Category`

- File: `src/Models/Category.php`
- Explicit table: Eloquent convention / inherited
- Relationships:
  - `products()` - HasMany -> Product

## `Currency`

- File: `src/Models/Currency.php`
- Explicit table: Eloquent convention / inherited
- Relationships: none declared in this class.

## `Invoice`

- File: `src/Models/Invoice.php`
- Explicit table: Eloquent convention / inherited
- Relationships:
  - `salesOrders()` - BelongsToMany -> Order

## `Order`

- File: `src/Models/Order.php`
- Explicit table: `sales_orders`
- Relationships:
  - `accountMoves()` - BelongsToMany -> Move
  - `invoices()` - BelongsToMany -> Invoice
  - `creator()` - BelongsTo -> User
  - `warehouse()` - BelongsTo -> Warehouse via `warehouse_id`
  - `procurementGroup()` - BelongsTo -> ProcurementGroup via `procurement_group_id`
  - `operations()` - HasMany -> Operation via `sale_order_id`

## `OrderLine`

- File: `src/Models/OrderLine.php`
- Explicit table: `sales_order_lines`
- Relationships:
  - `taxes()` - BelongsToMany -> Tax
  - `inventoryMoves()` - HasMany -> InventoryMove via `sale_order_line_id`
  - `creator()` - BelongsTo -> User via `creator_id`
  - `warehouse()` - BelongsTo -> Warehouse via `warehouse_id`
  - `route()` - BelongsTo -> Route via `route_id`

## `OrderOption`

- File: `src/Models/OrderOption.php`
- Explicit table: `sales_order_options`
- Relationships:
  - `creator()` - BelongsTo -> User via `creator_id`

## `OrderTemplate`

- File: `src/Models/OrderTemplate.php`
- Explicit table: `sales_order_templates`
- Relationships:
  - `creator()` - BelongsTo -> User via `creator_id`

## `OrderTemplateProduct`

- File: `src/Models/OrderTemplateProduct.php`
- Explicit table: `sales_order_template_products`
- Relationships:
  - `creator()` - BelongsTo -> User via `creator_id`

## `OrderToInvoice`

- File: `src/Models/OrderToInvoice.php`
- Explicit table: Eloquent convention / inherited
- Relationships: none declared in this class.

## `OrderToUpsell`

- File: `src/Models/OrderToUpsell.php`
- Explicit table: Eloquent convention / inherited
- Relationships: none declared in this class.

## `Packaging`

- File: `src/Models/Packaging.php`
- Explicit table: Eloquent convention / inherited
- Relationships: none declared in this class.

## `Partner`

- File: `src/Models/Partner.php`
- Explicit table: Eloquent convention / inherited
- Relationships: none declared in this class.

## `Product`

- File: `src/Models/Product.php`
- Explicit table: Eloquent convention / inherited
- Relationships: none declared in this class.

## `Quotation`

- File: `src/Models/Quotation.php`
- Explicit table: Eloquent convention / inherited
- Relationships: none declared in this class.

## `Tag`

- File: `src/Models/Tag.php`
- Explicit table: `sales_tags`
- Relationships:
  - `creator()` - BelongsTo -> User via `creator_id`

## `Team`

- File: `src/Models/Team.php`
- Explicit table: `sales_teams`
- Relationships:
  - `creator()` - BelongsTo -> User via `creator_id`

## `TeamMember`

- File: `src/Models/TeamMember.php`
- Explicit table: `sales_team_members`
- Relationships: none declared in this class.

## `UOMCategory`

- File: `src/Models/UOMCategory.php`
- Explicit table: Eloquent convention / inherited
- Relationships: none declared in this class.

