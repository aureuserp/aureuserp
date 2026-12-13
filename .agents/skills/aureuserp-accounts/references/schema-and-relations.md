# accounts schema and relationships

> Generated from the current migrations and models. Read the named migration/model before changing a column because later migrations may modify earlier definitions.

## `accounts_account_account_tags`

- Defined/altered by: `database/migrations/tenant/2025_02_03_055117_create_accounts_account_account_tags_table.php`

### Column, key, and index definitions

- `$table->foreignId('account_id')->constrained('accounts_accounts')->cascadeOnDelete();`
- `$table->foreignId('account_tag_id')->constrained('accounts_account_tags')->cascadeOnDelete();`

### Foreign-key links

- `account_id` -> `accounts_accounts` with `->cascadeOnDelete()`
- `account_tag_id` -> `accounts_account_tags` with `->cascadeOnDelete()`

### Code touching this table directly

- `plugins/webkul/accounts/src/AccountServiceProvider.php`
- `plugins/webkul/accounts/src/Models/Account.php`
- `plugins/webkul/accounts/src/Models/AccountAccountTag.php`

## `accounts_account_companies`

- Defined/altered by: `database/migrations/tenant/2025_01_30_054955_create_accounts_account_companies_table.php`, `database/migrations/tenant/2025_11_21_100010_create_accounts_account_companies_table.php`

### Column, key, and index definitions

- `$table->foreignId('account_id') ->constrained('accounts_accounts') ->cascadeOnDelete();`
- `$table->foreignId('company_id') ->nullable() ->constrained('companies') ->cascadeOnDelete();`
- `$table->id();`
- `$table->foreignId('account_id') ->constrained('accounts_accounts') ->cascadeOnDelete();`
- `$table->foreignId('company_id') ->constrained('companies') ->cascadeOnDelete();`
- `$table->timestamps();`
- `$table->unique(['account_id', 'company_id']);`

### Foreign-key links

- `account_id` -> `accounts_accounts` with `->cascadeOnDelete()`
- `company_id` -> `companies` with `->cascadeOnDelete()`

### Code touching this table directly

- `plugins/webkul/accounts/src/AccountServiceProvider.php`
- `plugins/webkul/accounts/src/Models/Account.php`
- `plugins/webkul/accounts/src/Services/AccountingSetupService.php`

## `accounts_account_journals`

- Defined/altered by: `database/migrations/tenant/2025_02_03_055709_create_accounts_account_journals_table.php`

### Column, key, and index definitions

- `$table->foreignId('account_id')->constrained('accounts_accounts')->cascadeOnDelete();`
- `$table->foreignId('journal_id')->constrained('accounts_journals')->cascadeOnDelete();`

### Foreign-key links

- `account_id` -> `accounts_accounts` with `->cascadeOnDelete()`
- `journal_id` -> `accounts_journals` with `->cascadeOnDelete()`

### Code touching this table directly

- `plugins/webkul/accounts/src/AccountServiceProvider.php`
- `plugins/webkul/accounts/src/Models/Account.php`
- `plugins/webkul/accounts/src/Models/AccountJournal.php`

## `accounts_account_move_lines`

- Defined/altered by: `database/migrations/tenant/2025_02_11_071210_create_accounts_account_move_lines_table.php`, `database/migrations/tenant/2025_02_11_121635_add_columns_to_accounts_account_payments_table.php`, `database/migrations/tenant/2025_04_10_053349_alter_accounts_account_move_lines_table.php`, `database/migrations/tenant/2025_08_11_044842_alter_accounts_account_move_lines_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->integer('sort')->nullable();`
- `$table->foreignId('move_id')->comment('Journal Entry')->constrained('accounts_account_moves')->cascadeOnDelete();`
- `$table->foreignId('journal_id')->nullable()->comment('Journal')->constrained('accounts_journals')->nullOnDelete();`
- `$table->foreignId('company_id')->nullable()->comment('Company')->constrained('companies')->nullOnDelete();`
- `$table->foreignId('company_currency_id')->nullable()->comment('Company Currency')->constrained('currencies')->nullOnDelete();`
- `$table->foreignId('reconcile_id')->nullable()->constrained('accounts_reconciles')->nullOnDelete();`
- `$table->foreignId('payment_id')->nullable()->comment('Payment')->constrained('accounts_account_payments')->nullOnDelete();`
- `$table->foreignId('tax_repartition_line_id')->nullable()->constrained('accounts_tax_partition_lines')->restrictOnDelete();`
- `$table->foreignId('account_id')->nullable()->comment('Account')->constrained('accounts_accounts')->cascadeOnDelete();`
- `$table->foreignId('currency_id')->comment('Currency')->constrained('currencies')->restrictOnDelete();`
- `$table->foreignId('partner_id')->comment('Partner')->nullable()->constrained('partners_partners')->restrictOnDelete();`
- `$table->foreignId('group_tax_id')->comment('Originator Group of Taxes')->nullable()->constrained('accounts_taxes')->nullOnDelete();`
- `$table->foreignId('tax_line_id')->comment('Originator Tax')->nullable()->constrained('accounts_taxes')->restrictOnDelete();`
- `$table->foreignId('tax_group_id')->comment('Originator tax group')->nullable()->constrained('accounts_tax_groups')->nullOnDelete();`
- `$table->foreignId('statement_id')->nullable()->constrained('accounts_bank_statements')->nullOnDelete();`
- `$table->foreignId('statement_line_id')->nullable()->constrained('accounts_bank_statement_lines')->nullOnDelete();`
- `$table->foreignId('product_id')->comment('Product')->nullable()->constrained('products_products')->restrictOnDelete();`
- `$table->foreignId('uom_id')->comment('Unit of Measure')->nullable()->constrained('unit_of_measures')->restrictOnDelete();`
- `$table->foreignId('created_by')->nullable()->comment('Created By')->constrained('users')->nullOnDelete();`
- `$table->string('move_name')->comment('Number')->nullable();`
- `$table->string('parent_state')->comment('Status')->nullable();`
- `$table->string('reference')->comment('Reference')->nullable();`
- `$table->string('name')->comment('Label')->nullable();`
- `$table->string('matching_number')->comment('Matching #')->nullable();`
- `$table->string('display_type')->comment('Display Type')->nullable();`
- `$table->date('date')->comment('Date')->nullable();`
- `$table->date('invoice_date')->comment('Invoice/Bill Date')->nullable();`
- `$table->date('date_maturity')->comment('Due Date')->nullable();`
- `$table->date('discount_date')->comment('Discount Date')->nullable();`
- `$table->jsonb('analytic_distribution')->comment('Analytic Distribution')->nullable();`
- `$table->decimal('debit', 15, 4)->comment('Debit')->nullable();`
- `$table->decimal('credit', 15, 4)->comment('Credit')->nullable();`
- `$table->decimal('balance', 15, 4)->comment('Balance')->nullable();`
- `$table->decimal('amount_currency', 15, 4)->comment('Amount in Currency')->nullable();`
- `$table->decimal('tax_base_amount', 15, 4)->comment('Base Amount')->nullable();`
- `$table->decimal('amount_residual', 15, 4)->comment('Residual Amount')->nullable();`
- `$table->decimal('amount_residual_currency', 15, 4)->comment('Residual Amount in Currency')->nullable();`
- `$table->decimal('quantity', 15, 4)->nullable()->comment('Quantity');`
- `$table->decimal('price_unit', 15, 4)->nullable()->comment('Price Unit');`
- `$table->decimal('price_subtotal', 15, 4)->nullable()->comment('Subtotal');`
- `$table->decimal('price_total', 15, 4)->nullable()->comment('Total');`
- `$table->decimal('discount', 5, 2)->nullable()->comment('Discount (%)');`
- `$table->decimal('discount_amount_currency', 15, 4)->nullable()->comment('Discount Amount in Currency');`
- `$table->decimal('discount_balance', 15, 4)->nullable()->comment('Discount Balance');`
- `$table->boolean('is_imported')->nullable()->comment('Imported');`
- `$table->boolean('tax_tag_invert')->nullable()->comment('Inverted Tax Tag');`
- `$table->boolean('reconciled')->nullable()->comment('Reconciled');`
- `$table->boolean('is_downpayment')->nullable()->comment('Down Payment');`
- `$table->timestamps();`
- `$table->foreignId('full_reconcile_id')->nullable()->after('reconcile_id')->constrained('accounts_full_reconciles')->nullOnDelete();`
- `$table->string('display_type')->default(DisplayType::PRODUCT)->comment('Display Type')->nullable()->change();`
- `$table->boolean('is_imported')->default(0)->nullable(false)->change();`
- `$table->boolean('tax_tag_invert')->default(0)->nullable(false)->change();`
- `$table->boolean('reconciled')->default(0)->nullable(false)->change();`
- `$table->boolean('is_downpayment')->default(0)->nullable(false)->change();`
- `$table->string('display_type')->default(null)->comment('Display Type')->nullable()->change();`
- `$table->boolean('is_imported')->nullable()->default(null)->change();`
- `$table->boolean('tax_tag_invert')->nullable()->default(null)->change();`
- `$table->boolean('reconciled')->nullable()->default(null)->change();`
- `$table->boolean('is_downpayment')->nullable()->default(null)->change();`
- `$table->renameColumn('created_by', 'creator_id');`
- `$table->foreign('creator_id') ->references('id') ->on('users') ->nullOnDelete();`
- `$table->renameColumn('creator_id', 'created_by');`
- `$table->foreign('created_by') ->references('id') ->on('users') ->nullOnDelete();`

### Foreign-key links

- `move_id` -> `accounts_account_moves` with `->cascadeOnDelete()`
- `journal_id` -> `accounts_journals` with `->nullOnDelete()`
- `company_id` -> `companies` with `->nullOnDelete()`
- `company_currency_id` -> `currencies` with `->nullOnDelete()`
- `reconcile_id` -> `accounts_reconciles` with `->nullOnDelete()`
- `payment_id` -> `accounts_account_payments` with `->nullOnDelete()`
- `tax_repartition_line_id` -> `accounts_tax_partition_lines` with `->restrictOnDelete()`
- `account_id` -> `accounts_accounts` with `->cascadeOnDelete()`
- `currency_id` -> `currencies` with `->restrictOnDelete()`
- `partner_id` -> `partners_partners` with `->restrictOnDelete()`
- `group_tax_id` -> `accounts_taxes` with `->nullOnDelete()`
- `tax_line_id` -> `accounts_taxes` with `->restrictOnDelete()`
- `tax_group_id` -> `accounts_tax_groups` with `->nullOnDelete()`
- `statement_id` -> `accounts_bank_statements` with `->nullOnDelete()`
- `statement_line_id` -> `accounts_bank_statement_lines` with `->nullOnDelete()`
- `product_id` -> `products_products` with `->restrictOnDelete()`
- `uom_id` -> `unit_of_measures` with `->restrictOnDelete()`
- `created_by` -> `users` with `->nullOnDelete()`
- `full_reconcile_id` -> `accounts_full_reconciles` with `->nullOnDelete()`
- `creator_id` -> `users.id` with `->nullOnDelete()`
- `created_by` -> `users.id` with `->nullOnDelete()`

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

## `accounts_account_moves`

- Defined/altered by: `database/migrations/tenant/2025_02_11_055303_create_accounts_account_moves_table.php`, `database/migrations/tenant/2025_02_11_121630_add_columns_to_accounts_moves_table.php`, `database/migrations/tenant/2025_04_10_053345_alter_accounts_account_moves_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->integer('sort')->nullable()->comment('Sort order');`
- `$table->foreignId('journal_id')->nullable()->comment('Journal')->constrained('accounts_journals')->restrictOnDelete();`
- `$table->foreignId('company_id')->nullable()->comment('Company')->constrained('companies')->nullOnDelete();`
- `$table->foreignId('tax_cash_basis_origin_move_id')->nullable()->comment('Cash Basis Origin')->constrained('accounts_account_moves')->nullOnDelete();`
- `$table->foreignId('auto_post_origin_id')->nullable()->comment('Auto Post Origin')->constrained('accounts_account_moves')->nullOnDelete();`
- `$table->foreignId('origin_payment_id')->nullable()->comment('Payment')->constrained('accounts_account_payments')->nullOnDelete();`
- `$table->integer('secure_sequence_number')->nullable()->comment('Secure Sequence Number');`
- `$table->foreignId('invoice_payment_term_id')->nullable()->comment('Payment Term')->constrained('accounts_payment_terms')->nullOnDelete();`
- `$table->foreignId('partner_id')->nullable()->comment('Partner')->constrained('partners_partners')->nullOnDelete();`
- `$table->foreignId('commercial_partner_id')->nullable()->comment('Commercial Partner')->constrained('partners_partners')->nullOnDelete();`
- `$table->foreignId('partner_shipping_id')->nullable()->comment('Shipping Address')->constrained('partners_partners')->nullOnDelete();`
- `$table->foreignId('partner_bank_id')->nullable()->comment('Bank Account')->constrained('partners_bank_accounts')->nullOnDelete();`
- `$table->foreignId('fiscal_position_id')->nullable()->comment('Fiscal Position')->constrained('accounts_fiscal_positions')->nullOnDelete();`
- `$table->foreignId('currency_id')->nullable()->comment('Currency')->constrained('currencies')->restrictOnDelete();`
- `$table->foreignId('reversed_entry_id')->nullable()->comment('Reversed Entry')->constrained('accounts_account_moves')->nullOnDelete();`
- `$table->foreignId('campaign_id')->nullable()->comment('Campaign')->constrained('utm_campaigns')->nullOnDelete();`
- `$table->foreignId('invoice_user_id')->nullable()->comment('Invoice User')->constrained('users')->nullOnDelete();`
- `$table->foreignId('statement_line_id')->nullable()->constrained('accounts_bank_statement_lines')->nullOnDelete();`
- `$table->foreignId('invoice_incoterm_id')->nullable()->comment('Incoterm')->constrained('accounts_incoterms')->nullOnDelete();`
- `$table->foreignId('preferred_payment_method_line_id')->nullable()->comment('Payment Method Line')->constrained('accounts_payment_method_lines')->nullOnDelete();`
- `$table->foreignId('invoice_cash_rounding_id')->nullable()->comment('Cash Rounding')->constrained('accounts_cash_roundings')->nullOnDelete();`
- `$table->foreignId('creator_id')->nullable()->comment('Created By')->constrained('users')->nullOnDelete();`
- `$table->string('sequence_prefix')->nullable()->comment('Sequence Prefix');`
- `$table->string('access_token')->nullable()->comment('Access Token');`
- `$table->string('name')->nullable()->comment('Name');`
- `$table->string('reference')->nullable()->comment('Reference');`
- `$table->string('state')->comment('State');`
- `$table->string('move_type')->comment('Move Type');`
- `$table->boolean('auto_post')->comment('Auto Post')->default(0);`
- `$table->string('inalterable_hash')->nullable()->comment('Inalterable Hash');`
- `$table->string('payment_reference')->nullable()->comment('Payment Reference');`
- `$table->string('qr_code_method')->nullable()->comment('QR Code Method');`
- `$table->string('payment_state')->nullable()->comment('Payment State');`
- `$table->string('invoice_source_email')->nullable()->comment('Source Email');`
- `$table->string('invoice_partner_display_name')->nullable()->comment('Partner Display Name');`
- `$table->string('invoice_origin')->nullable()->comment('Origin');`
- `$table->string('incoterm_location')->nullable()->comment('Incoterm Location');`
- `$table->date('date')->comment('Date');`
- `$table->date('auto_post_until')->nullable()->comment('Auto Post Until');`
- `$table->date('invoice_date')->nullable()->comment('Invoice Date');`
- `$table->date('invoice_date_due')->nullable()->comment('Due Date');`
- `$table->date('delivery_date')->nullable()->comment('Delivery Date');`
- `$table->json('sending_data')->nullable()->comment('Sending Data');`
- `$table->text('narration')->nullable()->comment('Narration');`
- `$table->decimal('invoice_currency_rate', 15, 4)->nullable()->comment('Currency Rate');`
- `$table->decimal('amount_untaxed', 15, 4)->nullable()->comment('Untaxed Amount');`
- `$table->decimal('amount_tax', 15, 4)->nullable()->comment('Tax Amount');`
- `$table->decimal('amount_total', 15, 4)->nullable()->comment('Total Amount');`
- `$table->decimal('amount_residual', 15, 4)->nullable()->comment('Residual Amount');`
- `$table->decimal('amount_untaxed_signed', 15, 4)->nullable()->comment('Untaxed Amount Signed');`
- `$table->decimal('amount_untaxed_in_currency_signed', 15, 4)->nullable()->comment('Untaxed Amount in Currency Signed');`
- `$table->decimal('amount_tax_signed', 15, 4)->nullable()->comment('Tax Amount Signed');`
- `$table->decimal('amount_total_signed', 15, 4)->nullable()->comment('Total Amount Signed');`
- `$table->decimal('amount_total_in_currency_signed', 15, 4)->nullable()->comment('Total Amount in Currency Signed');`
- `$table->decimal('amount_residual_signed', 15, 4)->nullable()->comment('Residual Amount Signed');`
- `$table->decimal('quick_edit_total_amount', 15, 4)->nullable()->comment('Quick Edit Total Amount');`
- `$table->boolean('is_storno')->nullable()->comment('Is Storno');`
- `$table->boolean('always_tax_exigible')->nullable()->comment('Always Tax Exigible');`
- `$table->boolean('checked')->nullable()->comment('Checked');`
- `$table->boolean('posted_before')->nullable()->comment('Posted Before');`
- `$table->boolean('made_sequence_gap')->nullable()->comment('Made Sequence Gap');`
- `$table->boolean('is_manually_modified')->nullable()->comment('Is Manually Modified');`
- `$table->boolean('is_move_sent')->nullable()->comment('Is Move Sent');`
- `$table->foreignId('source_id')->nullable()->comment('Source')->constrained('utm_sources')->nullOnDelete();`
- `$table->foreignId('medium_id')->nullable()->comment('Medium')->constrained('utm_mediums')->nullOnDelete();`
- `$table->timestamps();`
- `$table->foreignId('tax_cash_basis_reconcile_id') ->nullable() ->after('tax_cash_basis_origin_move_id') ->comment('Tax Cash Basis Entry of') ->constrained('accounts_partial_reconciles') ->nullOnDelete();`
- `$table->string('state')->default(MoveState::DRAFT)->comment('State')->change();`
- `$table->string('payment_state')->default(PaymentState::NOT_PAID)->nullable()->comment('Payment State')->change();`
- `$table->boolean('is_storno')->default(0)->nullable(false)->change();`
- `$table->boolean('always_tax_exigible')->default(0)->nullable(false)->change();`
- `$table->boolean('checked')->default(0)->nullable(false)->change();`
- `$table->boolean('posted_before')->default(0)->nullable(false)->change();`
- `$table->boolean('made_sequence_gap')->default(0)->nullable(false)->change();`
- `$table->boolean('is_manually_modified')->default(0)->nullable(false)->change();`
- `$table->boolean('is_move_sent')->default(0)->nullable(false)->change();`
- `$table->string('state')->default(null)->comment('State')->change();`
- `$table->string('payment_state')->default(null)->nullable()->comment('Payment State')->change();`
- `$table->boolean('is_storno')->nullable()->default(null)->change();`
- `$table->boolean('always_tax_exigible')->nullable()->default(null)->change();`
- `$table->boolean('checked')->nullable()->default(null)->change();`
- `$table->boolean('posted_before')->nullable()->default(null)->change();`
- `$table->boolean('made_sequence_gap')->nullable()->default(null)->change();`
- `$table->boolean('is_manually_modified')->nullable()->default(null)->change();`
- `$table->boolean('is_move_sent')->nullable()->default(null)->change();`

### Foreign-key links

- `journal_id` -> `accounts_journals` with `->restrictOnDelete()`
- `company_id` -> `companies` with `->nullOnDelete()`
- `tax_cash_basis_origin_move_id` -> `accounts_account_moves` with `->nullOnDelete()`
- `auto_post_origin_id` -> `accounts_account_moves` with `->nullOnDelete()`
- `origin_payment_id` -> `accounts_account_payments` with `->nullOnDelete()`
- `invoice_payment_term_id` -> `accounts_payment_terms` with `->nullOnDelete()`
- `partner_id` -> `partners_partners` with `->nullOnDelete()`
- `commercial_partner_id` -> `partners_partners` with `->nullOnDelete()`
- `partner_shipping_id` -> `partners_partners` with `->nullOnDelete()`
- `partner_bank_id` -> `partners_bank_accounts` with `->nullOnDelete()`
- `fiscal_position_id` -> `accounts_fiscal_positions` with `->nullOnDelete()`
- `currency_id` -> `currencies` with `->restrictOnDelete()`
- `reversed_entry_id` -> `accounts_account_moves` with `->nullOnDelete()`
- `campaign_id` -> `utm_campaigns` with `->nullOnDelete()`
- `invoice_user_id` -> `users` with `->nullOnDelete()`
- `statement_line_id` -> `accounts_bank_statement_lines` with `->nullOnDelete()`
- `invoice_incoterm_id` -> `accounts_incoterms` with `->nullOnDelete()`
- `preferred_payment_method_line_id` -> `accounts_payment_method_lines` with `->nullOnDelete()`
- `invoice_cash_rounding_id` -> `accounts_cash_roundings` with `->nullOnDelete()`
- `creator_id` -> `users` with `->nullOnDelete()`
- `source_id` -> `utm_sources` with `->nullOnDelete()`
- `medium_id` -> `utm_mediums` with `->nullOnDelete()`
- `tax_cash_basis_reconcile_id` -> `accounts_partial_reconciles` with `->nullOnDelete()`

### Code touching this table directly

- `app/Actions/Edge/ProcessSyncInboxEvents.php`
- `plugins/webkul/accounting/src/Filament/Clusters/Reporting/Pages/AgedPayable.php`
- `plugins/webkul/accounting/src/Filament/Clusters/Reporting/Pages/AgedReceivable.php`
- `plugins/webkul/accounting/src/Filament/Clusters/Reporting/Pages/BalanceSheet.php`
- `plugins/webkul/accounting/src/Filament/Clusters/Reporting/Pages/GeneralLedger.php`
- `plugins/webkul/accounting/src/Filament/Clusters/Reporting/Pages/PartnerLedger.php`
- `plugins/webkul/accounting/src/Filament/Clusters/Reporting/Pages/ProfitLoss.php`
- `plugins/webkul/accounting/src/Filament/Clusters/Reporting/Pages/TrialBalance.php`
- `plugins/webkul/accounting/src/Support/CompanyRateMap.php`
- `plugins/webkul/accounts/src/AccountServiceProvider.php`
- `plugins/webkul/accounts/src/Models/Move.php`
- `plugins/webkul/restaurant-reports/src/Filament/Widgets/DailyRevenueChartWidget.php`
- `plugins/webkul/restaurant-reports/src/Filament/Widgets/TopSellingDishesWidget.php`
- `plugins/webkul/restaurant-reports/src/Services/RestaurantOperationalReport.php`
- `plugins/webkul/sales/src/Listeners/SendSMSNotificationListener.php`

## `accounts_account_payment_register_move_lines`

- Defined/altered by: `database/migrations/tenant/2025_02_17_070121_create_accounts_account_payment_register_move_lines_table.php`

### Column, key, and index definitions

- `$table->foreignId('payment_register_id')->comment('Account Payment Register Id');`
- `$table->foreignId('move_line_id')->comment('Account move line');`
- `$table->foreign('payment_register_id', 'fk_payment_register') ->references('id') ->on('accounts_payment_registers') ->cascadeOnDelete();`
- `$table->foreign('move_line_id', 'fk_move_line') ->references('id') ->on('accounts_account_move_lines') ->cascadeOnDelete();`

### Foreign-key links

- No explicit foreign key was found in this plugin's migrations. Check later migrations and inherited tables.

### Code touching this table directly

- `plugins/webkul/accounts/src/AccountServiceProvider.php`
- `plugins/webkul/accounts/src/Models/AccountPaymentRegisterMoveLine.php`
- `plugins/webkul/accounts/src/Models/PaymentRegister.php`

## `accounts_account_payments`

- Defined/altered by: `database/migrations/tenant/2025_02_11_055302_create_accounts_account_payments_table.php`, `database/migrations/tenant/2025_02_11_121635_add_columns_to_accounts_moves_lines_table.php`, `database/migrations/tenant/2025_08_11_044445_alter_accounts_account_payments_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->foreignId('journal_id')->nullable()->comment('Journal')->constrained('accounts_journals')->restrictOnDelete();`
- `$table->foreignId('company_id')->nullable()->comment('Company')->constrained('companies')->restrictOnDelete();`
- `$table->foreignId('partner_bank_id')->nullable()->comment('Partner Bank')->constrained('partners_bank_accounts')->nullOnDelete();`
- `$table->foreignId('paired_internal_transfer_payment_id')->nullable()->comment('Paired Internal Transfer Payment');`
- `$table->foreign('paired_internal_transfer_payment_id', 'fk_paired_transfer') ->references('id')->on('accounts_account_payments') ->nullOnDelete();`
- `$table->foreignId('payment_method_line_id')->nullable()->comment('Payment Method Line')->constrained('accounts_payment_method_lines')->nullOnDelete();`
- `$table->foreignId('payment_method_id')->nullable()->comment('Payment Method')->constrained('accounts_payment_methods')->nullOnDelete();`
- `$table->foreignId('currency_id')->nullable()->comment('Currency')->constrained('currencies')->nullOnDelete();`
- `$table->foreignId('partner_id')->nullable()->comment('Partner')->constrained('partners_partners')->nullOnDelete();`
- `$table->foreignId('outstanding_account_id')->nullable()->comment('Outstanding Account')->constrained('accounts_accounts')->nullOnDelete();`
- `$table->foreignId('destination_account_id')->nullable()->comment('Destination Account')->constrained('accounts_accounts')->nullOnDelete();`
- `$table->foreignId('created_by')->nullable()->comment('Created By')->constrained('users')->nullOnDelete();`
- `$table->string('name')->nullable()->comment('Name');`
- `$table->string('state')->comment('State');`
- `$table->string('payment_type')->nullable()->comment('Payment Type');`
- `$table->string('partner_type')->nullable()->comment('Partner Type');`
- `$table->string('memo')->nullable()->comment('Memo');`
- `$table->string('payment_reference')->nullable()->comment('Payment Reference');`
- `$table->date('date')->nullable()->comment('Date');`
- `$table->decimal('amount', 15, 4)->nullable()->comment('Amount');`
- `$table->decimal('amount_company_currency_signed', 15, 4)->nullable()->comment('Amount in Company Currency Signed');`
- `$table->boolean('is_reconciled')->nullable()->comment('Is Reconciled');`
- `$table->boolean('is_matched')->nullable()->comment('Is Matched');`
- `$table->boolean('is_sent')->nullable()->comment('Is Sent');`
- `$table->foreignId('source_payment_id')->nullable()->comment('Source Payment');`
- `$table->foreign('source_payment_id', 'fk_source_payment') ->references('id')->on('accounts_account_payments') ->nullOnDelete();`
- `$table->timestamps();`
- `$table->foreignId('move_id')->nullable()->comment('Journal Entry')->constrained('accounts_account_moves')->nullOnDelete();`
- `$table->renameColumn('created_by', 'creator_id');`
- `$table->foreign('creator_id') ->references('id') ->on('users') ->nullOnDelete();`
- `$table->renameColumn('creator_id', 'created_by');`
- `$table->foreign('created_by') ->references('id') ->on('users') ->nullOnDelete();`

### Foreign-key links

- `journal_id` -> `accounts_journals` with `->restrictOnDelete()`
- `company_id` -> `companies` with `->restrictOnDelete()`
- `partner_bank_id` -> `partners_bank_accounts` with `->nullOnDelete()`
- `payment_method_line_id` -> `accounts_payment_method_lines` with `->nullOnDelete()`
- `payment_method_id` -> `accounts_payment_methods` with `->nullOnDelete()`
- `currency_id` -> `currencies` with `->nullOnDelete()`
- `partner_id` -> `partners_partners` with `->nullOnDelete()`
- `outstanding_account_id` -> `accounts_accounts` with `->nullOnDelete()`
- `destination_account_id` -> `accounts_accounts` with `->nullOnDelete()`
- `created_by` -> `users` with `->nullOnDelete()`
- `move_id` -> `accounts_account_moves` with `->nullOnDelete()`
- `creator_id` -> `users.id` with `->nullOnDelete()`
- `created_by` -> `users.id` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/accounts/src/AccountServiceProvider.php`
- `plugins/webkul/accounts/src/Models/Move.php`
- `plugins/webkul/accounts/src/Models/Payment.php`

## `accounts_account_tags`

- Defined/altered by: `database/migrations/tenant/2025_01_30_061945_create_accounts_account_tags_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->string('color')->nullable()->comment('Color');`
- `$table->foreignId('country_id')->nullable()->comment('Country ID')->constrained('countries')->nullOnDelete();`
- `$table->foreignId('creator_id')->nullable()->comment('Creator ID')->constrained('users')->nullOnDelete();`
- `$table->string('applicability')->comment('Applicability');`
- `$table->string('name')->comment('Name');`
- `$table->boolean('tax_negate')->default(false)->comment('Tax Negate');`
- `$table->timestamps();`

### Foreign-key links

- `country_id` -> `countries` with `->nullOnDelete()`
- `creator_id` -> `users` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/accounts/src/AccountServiceProvider.php`
- `plugins/webkul/accounts/src/Models/Tag.php`

## `accounts_account_taxes`

- Defined/altered by: `database/migrations/tenant/2025_02_03_054613_create_accounts_account_taxes_table.php`

### Column, key, and index definitions

- `$table->foreignId('account_id')->constrained('accounts_accounts')->cascadeOnDelete();`
- `$table->foreignId('tax_id')->constrained('accounts_taxes')->cascadeOnDelete();`

### Foreign-key links

- `account_id` -> `accounts_accounts` with `->cascadeOnDelete()`
- `tax_id` -> `accounts_taxes` with `->cascadeOnDelete()`

### Code touching this table directly

- `plugins/webkul/accounts/src/AccountServiceProvider.php`
- `plugins/webkul/accounts/src/Models/Account.php`
- `plugins/webkul/accounts/src/Models/AccountTax.php`

## `accounts_accounts`

- Defined/altered by: `database/migrations/tenant/2025_01_30_054952_create_accounts_accounts_table.php`, `database/migrations/tenant/2026_04_17_000001_add_parent_id_to_accounts_accounts_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->foreignId('currency_id')->nullable()->comment('Currency')->constrained('currencies')->nullOnDelete();`
- `$table->foreignId('creator_id')->nullable()->comment('Creator')->constrained('users')->nullOnDelete();`
- `$table->string('account_type')->comment('Account Type');`
- `$table->string('name')->comment('Name');`
- `$table->string('code')->nullable()->comment('Code');`
- `$table->string('note')->nullable()->comment('Note');`
- `$table->boolean('deprecated')->nullable()->comment('Deprecated');`
- `$table->boolean('reconcile')->nullable()->comment('Reconcile');`
- `$table->boolean('non_trade')->nullable()->comment('Non Trade');`
- `$table->timestamps();`
- `$table->foreignId('parent_id') ->nullable() ->after('creator_id') ->comment('Parent Account') ->constrained('accounts_accounts') ->nullOnDelete();`

### Foreign-key links

- `currency_id` -> `currencies` with `->nullOnDelete()`
- `creator_id` -> `users` with `->nullOnDelete()`
- `parent_id` -> `accounts_accounts` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/accounting/src/Filament/Clusters/Reporting/Pages/AgedPayable.php`
- `plugins/webkul/accounting/src/Filament/Clusters/Reporting/Pages/AgedReceivable.php`
- `plugins/webkul/accounting/src/Filament/Clusters/Reporting/Pages/BalanceSheet.php`
- `plugins/webkul/accounting/src/Filament/Clusters/Reporting/Pages/GeneralLedger.php`
- `plugins/webkul/accounting/src/Filament/Clusters/Reporting/Pages/PartnerLedger.php`
- `plugins/webkul/accounting/src/Filament/Clusters/Reporting/Pages/TrialBalance.php`
- `plugins/webkul/accounts/src/AccountServiceProvider.php`
- `plugins/webkul/accounts/src/Http/Requests/CashRoundingRequest.php`
- `plugins/webkul/accounts/src/Http/Requests/CategoryRequest.php`
- `plugins/webkul/accounts/src/Http/Requests/CustomerRequest.php`
- `plugins/webkul/accounts/src/Http/Requests/FiscalPositionRequest.php`
- `plugins/webkul/accounts/src/Http/Requests/JournalRequest.php`
- `plugins/webkul/accounts/src/Http/Requests/ProductRequest.php`
- `plugins/webkul/accounts/src/Http/Requests/TaxRequest.php`
- `plugins/webkul/accounts/src/Models/Account.php`
- `plugins/webkul/accounts/src/Models/Move.php`
- `plugins/webkul/accounts/src/Models/MoveLine.php`
- `plugins/webkul/accounts/src/Models/MoveReversal.php`
- `plugins/webkul/accounts/src/Models/Payment.php`
- `plugins/webkul/accounts/src/Services/AccountingSetupService.php`
- `plugins/webkul/accounts/src/Settings/DefaultAccountSettings.php`
- `plugins/webkul/support/src/Settings/CompanyAwareSettingsRepository.php`

## `accounts_accounts_move_line_taxes`

- Defined/altered by: `database/migrations/tenant/2025_02_24_124300_create_accounts_accounts_move_line_taxes_table.php`

### Column, key, and index definitions

- `$table->foreignId('move_line_id') ->constrained('accounts_account_move_lines') ->cascadeOnDelete();`
- `$table->foreignId('tax_id') ->constrained('accounts_taxes') ->cascadeOnDelete();`

### Foreign-key links

- `move_line_id` -> `accounts_account_move_lines` with `->cascadeOnDelete()`
- `tax_id` -> `accounts_taxes` with `->cascadeOnDelete()`

### Code touching this table directly

- `plugins/webkul/accounts/src/AccountServiceProvider.php`
- `plugins/webkul/accounts/src/Models/MoveLine.php`

## `accounts_accounts_move_payment`

- Defined/altered by: `database/migrations/tenant/2025_02_28_142520_create_accounts_accounts_move_payment_table.php`

### Column, key, and index definitions

- `$table->foreignId('invoice_id')->comment('Invoice')->constrained('accounts_account_moves')->cascadeOnDelete();`
- `$table->foreignId('payment_id')->comment('Payment')->constrained('accounts_account_payments')->cascadeOnDelete();`

### Foreign-key links

- `invoice_id` -> `accounts_account_moves` with `->cascadeOnDelete()`
- `payment_id` -> `accounts_account_payments` with `->cascadeOnDelete()`

### Code touching this table directly

- `plugins/webkul/accounts/src/AccountServiceProvider.php`
- `plugins/webkul/accounts/src/Models/Move.php`
- `plugins/webkul/accounts/src/Models/Payment.php`

## `accounts_accounts_move_reversal_move`

- Defined/altered by: `database/migrations/tenant/2025_02_27_132520_create_accounts_accounts_move_reversal_move_table.php`

### Column, key, and index definitions

- `$table->foreignId('move_id')->comment('Move')->constrained('accounts_account_moves')->cascadeOnDelete();`
- `$table->foreignId('reversal_id')->comment('Reversal')->constrained('accounts_accounts_move_reversals')->cascadeOnDelete();`

### Foreign-key links

- `move_id` -> `accounts_account_moves` with `->cascadeOnDelete()`
- `reversal_id` -> `accounts_accounts_move_reversals` with `->cascadeOnDelete()`

### Code touching this table directly

- `plugins/webkul/accounts/src/AccountServiceProvider.php`
- `plugins/webkul/accounts/src/Models/MoveReversal.php`

## `accounts_accounts_move_reversal_new_move`

- Defined/altered by: `database/migrations/tenant/2025_02_27_142520_create_accounts_accounts_move_reversal_new_move_table.php`

### Column, key, and index definitions

- `$table->foreignId('new_move_id')->comment('Move')->constrained('accounts_account_moves')->cascadeOnDelete();`
- `$table->foreignId('reversal_id')->comment('Reversal')->constrained('accounts_accounts_move_reversals')->cascadeOnDelete();`

### Foreign-key links

- `new_move_id` -> `accounts_account_moves` with `->cascadeOnDelete()`
- `reversal_id` -> `accounts_accounts_move_reversals` with `->cascadeOnDelete()`

### Code touching this table directly

- `plugins/webkul/accounts/src/AccountServiceProvider.php`
- `plugins/webkul/accounts/src/Models/MoveReversal.php`

## `accounts_accounts_move_reversals`

- Defined/altered by: `database/migrations/tenant/2025_02_27_112520_create_accounts_accounts_move_reversals_table.php`, `database/migrations/tenant/2025_12_16_074557_add_journal_id_in_accounts_accounts_move_reversals_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->foreignId('company_id')->comment('Company')->constrained('companies')->cascadeOnDelete();`
- `$table->foreignId('creator_id')->nullable()->comment('Creator')->constrained('users')->nullOnDelete();`
- `$table->text('reason')->nullable()->comment('Reason displayed on Credit Note');`
- `$table->date('date')->comment('Date of Reversal');`
- `$table->timestamps();`
- `$table->foreignId('journal_id') ->nullable() ->constrained('accounts_journals') ->cascadeOnDelete();`

### Foreign-key links

- `company_id` -> `companies` with `->cascadeOnDelete()`
- `creator_id` -> `users` with `->nullOnDelete()`
- `journal_id` -> `accounts_journals` with `->cascadeOnDelete()`

### Code touching this table directly

- `plugins/webkul/accounts/src/AccountServiceProvider.php`
- `plugins/webkul/accounts/src/Models/MoveReversal.php`

## `accounts_bank_statement_lines`

- Defined/altered by: `database/migrations/tenant/2025_02_11_055302_create_accounts_bank_statement_lines_table.php`, `database/migrations/tenant/2025_02_11_100912_add_move_id_column_to_accounts_bank_statement_lines_table.php`, `database/migrations/tenant/2025_08_11_044603_alter_accounts_bank_statement_lines_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->integer('sort')->nullable()->comment('Sort Order');`
- `$table->foreignId('journal_id')->nullable()->comment('Journal')->constrained('accounts_journals')->nullOnDelete();`
- `$table->foreignId('company_id')->nullable()->comment('Company')->constrained('companies')->nullOnDelete();`
- `$table->foreignId('statement_id')->nullable()->comment('Bank Statement')->constrained('accounts_bank_statements')->cascadeOnDelete();`
- `$table->foreignId('partner_id')->nullable()->comment('Partner')->constrained('partners_partners')->nullOnDelete();`
- `$table->foreignId('currency_id')->nullable()->comment('Currency')->constrained('currencies')->nullOnDelete();`
- `$table->foreignId('foreign_currency_id')->nullable()->comment('Foreign Currency')->constrained('currencies')->nullOnDelete();`
- `$table->foreignId('created_by')->nullable()->comment('Created By')->constrained('users')->nullOnDelete();`
- `$table->string('account_number')->nullable()->comment('Account Number');`
- `$table->string('partner_name')->nullable()->comment('Partner Name');`
- `$table->string('transaction_type')->nullable()->comment('Transaction Type');`
- `$table->string('payment_reference')->nullable()->comment('Payment Reference');`
- `$table->string('internal_index')->nullable()->comment('Internal Index');`
- `$table->json('transaction_details')->nullable()->comment('Transaction Details');`
- `$table->decimal('amount', 15, 4)->nullable()->comment('Amount');`
- `$table->decimal('amount_currency', 15, 4)->nullable()->comment('Amount Currency');`
- `$table->boolean('is_reconciled')->default(0)->comment('Is Reconciled');`
- `$table->decimal('amount_residual', 15, 4)->nullable()->comment('Amount Residual');`
- `$table->timestamps();`
- `$table->foreignId('move_id')->after('partner_id')->nullable()->comment('Journal Entry')->constrained('accounts_account_moves')->cascadeOnDelete();`
- `$table->renameColumn('created_by', 'creator_id');`
- `$table->foreign('creator_id') ->references('id') ->on('users') ->nullOnDelete();`
- `$table->renameColumn('creator_id', 'created_by');`
- `$table->foreign('created_by') ->references('id') ->on('users') ->nullOnDelete();`

### Foreign-key links

- `journal_id` -> `accounts_journals` with `->nullOnDelete()`
- `company_id` -> `companies` with `->nullOnDelete()`
- `statement_id` -> `accounts_bank_statements` with `->cascadeOnDelete()`
- `partner_id` -> `partners_partners` with `->nullOnDelete()`
- `currency_id` -> `currencies` with `->nullOnDelete()`
- `foreign_currency_id` -> `currencies` with `->nullOnDelete()`
- `created_by` -> `users` with `->nullOnDelete()`
- `move_id` -> `accounts_account_moves` with `->cascadeOnDelete()`
- `creator_id` -> `users.id` with `->nullOnDelete()`
- `created_by` -> `users.id` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/accounts/src/AccountServiceProvider.php`

## `accounts_bank_statements`

- Defined/altered by: `database/migrations/tenant/2025_02_11_041318_create_accounts_bank_statements_table.php`, `database/migrations/tenant/2025_08_11_044258_alter_accounts_bank_statements_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->foreignId('company_id')->nullable()->constrained('companies')->nullOnDelete();`
- `$table->foreignId('journal_id')->nullable()->constrained('accounts_journals')->nullOnDelete();`
- `$table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();`
- `$table->string('name')->nullable()->comment('Reference');`
- `$table->string('reference')->nullable()->comment('External Reference');`
- `$table->string('first_line_index')->nullable()->comment('First Line Index');`
- `$table->date('date')->nullable()->comment('Date');`
- `$table->decimal('balance_start', 15, 4)->default(0)->comment('Starting Balance');`
- `$table->decimal('balance_end', 15, 4)->default(0)->comment('Ending Balance');`
- `$table->decimal('balance_end_real', 15, 4)->default(0)->comment('Real Ending Balance');`
- `$table->boolean('is_completed')->default(0)->comment('Is Completed');`
- `$table->timestamps();`
- `$table->renameColumn('created_by', 'creator_id');`
- `$table->foreign('creator_id') ->references('id') ->on('users') ->nullOnDelete();`
- `$table->renameColumn('creator_id', 'created_by');`
- `$table->foreign('created_by') ->references('id') ->on('users') ->nullOnDelete();`

### Foreign-key links

- `company_id` -> `companies` with `->nullOnDelete()`
- `journal_id` -> `accounts_journals` with `->nullOnDelete()`
- `created_by` -> `users` with `->nullOnDelete()`
- `creator_id` -> `users.id` with `->nullOnDelete()`
- `created_by` -> `users.id` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/accounts/src/AccountServiceProvider.php`
- `plugins/webkul/accounts/src/Models/BankStatement.php`

## `accounts_cash_roundings`

- Defined/altered by: `database/migrations/tenant/2025_02_03_144139_create_accounts_cash_roundings_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->foreignId('creator_id')->nullable()->comment('Created By')->constrained('users')->nullOnDelete();`
- `$table->string('strategy')->comment('Rounding Strategy');`
- `$table->string('rounding_method')->comment('Rounding Method');`
- `$table->string('name')->comment('Name');`
- `$table->decimal('rounding', 15, 4)->comment('Rounding')->default(0);`
- `$table->foreignId('profit_account_id')->nullable()->comment('Profit Account')->constrained('accounts_accounts')->nullOnDelete();`
- `$table->foreignId('loss_account_id')->nullable()->comment('Loss Account')->constrained('accounts_accounts')->nullOnDelete();`
- `$table->timestamps();`

### Foreign-key links

- `creator_id` -> `users` with `->nullOnDelete()`
- `profit_account_id` -> `accounts_accounts` with `->nullOnDelete()`
- `loss_account_id` -> `accounts_accounts` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/accounts/src/AccountServiceProvider.php`
- `plugins/webkul/accounts/src/Http/Requests/InvoiceRequest.php`
- `plugins/webkul/accounts/src/Models/CashRounding.php`

## `accounts_fiscal_position_accounts`

- Defined/altered by: `database/migrations/tenant/2025_02_03_131860_create_accounts_fiscal_position_accounts_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->foreignId('fiscal_position_id') ->comment('Fiscal Position') ->constrained('accounts_fiscal_positions') ->cascadeOnDelete();`
- `$table->foreignId('company_id') ->nullable() ->comment('Company') ->constrained('companies') ->nullOnDelete();`
- `$table->foreignId('account_source_id') ->comment('Account Source') ->constrained('accounts_accounts') ->restrictOnDelete();`
- `$table->foreignId('account_destination_id') ->nullable() ->comment('Account Destination') ->constrained('accounts_accounts') ->nullOnDelete();`
- `$table->foreignId('creator_id') ->nullable() ->comment('Creator') ->constrained('users') ->nullOnDelete();`
- `$table->timestamps();`

### Foreign-key links

- `fiscal_position_id` -> `accounts_fiscal_positions` with `->cascadeOnDelete()`
- `company_id` -> `companies` with `->nullOnDelete()`
- `account_source_id` -> `accounts_accounts` with `->restrictOnDelete()`
- `account_destination_id` -> `accounts_accounts` with `->nullOnDelete()`
- `creator_id` -> `users` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/accounts/src/AccountServiceProvider.php`
- `plugins/webkul/accounts/src/Http/Requests/FiscalPositionRequest.php`
- `plugins/webkul/accounts/src/Models/FiscalPositionAccount.php`

## `accounts_fiscal_position_taxes`

- Defined/altered by: `database/migrations/tenant/2025_02_03_131858_create_accounts_fiscal_position_taxes_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->foreignId('fiscal_position_id')->comment('Fiscal Position')->constrained('accounts_fiscal_positions')->cascadeOnDelete();`
- `$table->foreignId('company_id')->nullable()->comment('Company')->constrained('companies')->nullOnDelete();`
- `$table->foreignId('tax_source_id')->comment('Tax Source')->constrained('accounts_taxes')->restrictOnDelete();`
- `$table->foreignId('tax_destination_id')->nullable()->comment('Tax Destination')->constrained('accounts_taxes')->nullOnDelete();`
- `$table->foreignId('creator_id')->nullable()->comment('Creator')->constrained('users')->nullOnDelete();`
- `$table->timestamps();`

### Foreign-key links

- `fiscal_position_id` -> `accounts_fiscal_positions` with `->cascadeOnDelete()`
- `company_id` -> `companies` with `->nullOnDelete()`
- `tax_source_id` -> `accounts_taxes` with `->restrictOnDelete()`
- `tax_destination_id` -> `accounts_taxes` with `->nullOnDelete()`
- `creator_id` -> `users` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/accounts/src/AccountServiceProvider.php`
- `plugins/webkul/accounts/src/Http/Requests/FiscalPositionRequest.php`
- `plugins/webkul/accounts/src/Models/FiscalPositionTax.php`

## `accounts_fiscal_positions`

- Defined/altered by: `database/migrations/tenant/2025_02_03_121847_create_accounts_fiscal_positions_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->integer('sort')->nullable()->comment('Sort Order');`
- `$table->foreignId('company_id')->comment('Company')->constrained('companies')->restrictOnDelete();`
- `$table->foreignId('country_id')->nullable()->comment('Country')->constrained('countries')->nullOnDelete();`
- `$table->foreignId('country_group_id')->nullable()->comment('Country Group')->constrained('countries')->nullOnDelete();`
- `$table->foreignId('creator_id')->nullable()->comment('Creator')->constrained('users')->nullOnDelete();`
- `$table->string('zip_from')->nullable()->comment('Zip From');`
- `$table->string('zip_to')->nullable()->comment('Zip To');`
- `$table->string('foreign_vat')->nullable()->comment('Foreign VAT');`
- `$table->string('name')->comment('Name');`
- `$table->text('notes')->nullable()->comment('Notes');`
- `$table->boolean('auto_reply')->default(false)->comment('Auto Reply');`
- `$table->boolean('vat_required')->default(false)->comment('VAT Required');`
- `$table->timestamps();`

### Foreign-key links

- `company_id` -> `companies` with `->restrictOnDelete()`
- `country_id` -> `countries` with `->nullOnDelete()`
- `country_group_id` -> `countries` with `->nullOnDelete()`
- `creator_id` -> `users` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/accounts/src/AccountServiceProvider.php`
- `plugins/webkul/accounts/src/Http/Requests/CustomerRequest.php`
- `plugins/webkul/accounts/src/Http/Requests/InvoiceRequest.php`
- `plugins/webkul/accounts/src/Models/FiscalPosition.php`

## `accounts_full_reconciles`

- Defined/altered by: `database/migrations/tenant/2025_02_11_115401_create_accounts_full_reconciles_table.php`, `database/migrations/tenant/2026_02_25_044931_alter_accounts_full_reconciles_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->foreignId('exchange_move_id')->nullable()->constrained('accounts_account_moves')->nullOnDelete();`
- `$table->foreignId('created_id')->nullable()->constrained('users')->nullOnDelete();`
- `$table->timestamps();`
- `$table->renameColumn('created_id', 'creator_id');`
- `$table->foreign('creator_id') ->references('id') ->on('users') ->nullOnDelete();`
- `$table->renameColumn('creator_id', 'created_id');`
- `$table->foreign('created_id') ->references('id') ->on('users') ->nullOnDelete();`

### Foreign-key links

- `exchange_move_id` -> `accounts_account_moves` with `->nullOnDelete()`
- `created_id` -> `users` with `->nullOnDelete()`
- `creator_id` -> `users.id` with `->nullOnDelete()`
- `created_id` -> `users.id` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/accounts/src/AccountServiceProvider.php`
- `plugins/webkul/accounts/src/Models/FullReconcile.php`

## `accounts_incoterms`

- Defined/altered by: `database/migrations/tenant/2025_01_29_134156_create_accounts_incoterms_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->foreignId('creator_id')->nullable()->comment('Creator')->constrained('users')->nullOnDelete();`
- `$table->string('code', 3)->comment('Code');`
- `$table->string('name')->comment('Name');`
- `$table->softDeletes();`
- `$table->timestamps();`

### Foreign-key links

- `creator_id` -> `users` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/accounts/src/AccountServiceProvider.php`
- `plugins/webkul/accounts/src/Http/Requests/InvoiceRequest.php`
- `plugins/webkul/accounts/src/Models/Incoterm.php`
- `plugins/webkul/purchases/src/Http/Requests/PurchaseOrderRequest.php`

## `accounts_journal_accounts`

- Defined/altered by: `database/migrations/tenant/2025_01_31_095921_create_accounts_journal_accounts_table.php`

### Column, key, and index definitions

- `$table->foreignId('journal_id')->constrained('accounts_journals')->onDelete('cascade');`
- `$table->foreignId('account_id')->constrained('accounts_accounts')->onDelete('cascade');`

### Foreign-key links

- `journal_id` -> `accounts_journals` with `->onDelete('cascade')`
- `account_id` -> `accounts_accounts` with `->onDelete('cascade')`

### Code touching this table directly

- `plugins/webkul/accounts/src/AccountServiceProvider.php`
- `plugins/webkul/accounts/src/Models/Journal.php`
- `plugins/webkul/accounts/src/Models/JournalAccount.php`

## `accounts_journals`

- Defined/altered by: `database/migrations/tenant/2025_01_31_073645_create_accounts_journals_table.php`, `database/migrations/tenant/2026_03_03_120000_alter_accounts_journals_bank_account_foreign_key.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->foreignId('default_account_id') ->nullable() ->comment('Default Account') ->constrained('accounts_accounts') ->restrictOnDelete();`
- `$table->foreignId('suspense_account_id') ->nullable() ->comment('Suspense Account') ->constrained('accounts_accounts') ->restrictOnDelete();`
- `$table->integer('sort')->nullable()->comment('Sort Order');`
- `$table->foreignId('currency_id') ->nullable() ->comment('Currency') ->constrained('currencies') ->nullOnDelete();`
- `$table->foreignId('company_id') ->nullable() ->comment('Company') ->constrained('companies') ->restrictOnDelete();`
- `$table->foreignId('profit_account_id') ->nullable() ->comment('Profit Account') ->constrained('accounts_accounts') ->nullOnDelete();`
- `$table->foreignId('loss_account_id') ->nullable() ->comment('Loss Account') ->constrained('accounts_accounts') ->nullOnDelete();`
- `$table->foreignId('bank_account_id') ->nullable() ->comment('Bank Account') ->constrained('banks') ->restrictOnDelete();`
- `$table->foreignId('creator_id') ->nullable() ->comment('Creator') ->constrained('users') ->nullOnDelete();`
- `$table->string('color')->nullable()->comment('Color');`
- `$table->string('access_token')->nullable()->comment('Access Token');`
- `$table->string('code')->nullable()->comment('Code');`
- `$table->string('type')->comment('Type');`
- `$table->string('invoice_reference_type')->default('invoice')->comment('Communication Type');`
- `$table->string('invoice_reference_model')->default('aureus')->comment('Communication Standard');`
- `$table->string('bank_statements_source')->nullable()->comment('Bank Statements Source');`
- `$table->string('name')->comment('Name');`
- `$table->text('order_override_regex')->nullable()->comment('Sequence Override Regex');`
- `$table->boolean('auto_check_on_post')->nullable()->default(false)->comment('Auto Check on Post');`
- `$table->boolean('restrict_mode_hash_table')->nullable()->default(false)->comment('Restrict Mode Hash Table');`
- `$table->boolean('refund_order')->nullable()->default(false)->comment('Refund Order');`
- `$table->boolean('payment_order')->nullable()->default(false)->comment('Payment Order');`
- `$table->boolean('show_on_dashboard')->nullable()->default(false)->comment('Show on Dashboard');`
- `$table->timestamps();`
- `$table->foreign('bank_account_id') ->references('id') ->on($referencedTable) ->restrictOnDelete();`

### Foreign-key links

- `default_account_id` -> `accounts_accounts` with `->restrictOnDelete()`
- `suspense_account_id` -> `accounts_accounts` with `->restrictOnDelete()`
- `currency_id` -> `currencies` with `->nullOnDelete()`
- `company_id` -> `companies` with `->restrictOnDelete()`
- `profit_account_id` -> `accounts_accounts` with `->nullOnDelete()`
- `loss_account_id` -> `accounts_accounts` with `->nullOnDelete()`
- `bank_account_id` -> `banks` with `->restrictOnDelete()`
- `creator_id` -> `users` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/accounting/src/Filament/Clusters/Reporting/Pages/AgedPayable.php`
- `plugins/webkul/accounting/src/Filament/Clusters/Reporting/Pages/AgedReceivable.php`
- `plugins/webkul/accounting/src/Filament/Clusters/Reporting/Pages/GeneralLedger.php`
- `plugins/webkul/accounting/src/Filament/Clusters/Reporting/Pages/PartnerLedger.php`
- `plugins/webkul/accounts/src/AccountServiceProvider.php`
- `plugins/webkul/accounts/src/Http/Controllers/API/V1/BillController.php`
- `plugins/webkul/accounts/src/Http/Controllers/API/V1/InvoiceController.php`
- `plugins/webkul/accounts/src/Http/Requests/InvoiceRequest.php`
- `plugins/webkul/accounts/src/Http/Requests/MovePaymentRequest.php`
- `plugins/webkul/accounts/src/Models/Journal.php`
- `plugins/webkul/accounts/src/Services/AccountingSetupService.php`

## `accounts_partial_reconciles`

- Defined/altered by: `database/migrations/tenant/2025_02_11_120712_create_accounts_partial_reconciles_table.php`, `database/migrations/tenant/2025_08_11_044931_alter_accounts_partial_reconciles_table.php`, `database/migrations/tenant/2025_11_19_081920_alter_accounts_account_move_lines_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->foreignId('debit_move_id')->nullable()->comment('Debit move')->constrained('accounts_account_moves')->restrictOnDelete();`
- `$table->foreignId('credit_move_id')->nullable()->comment('Credit move')->constrained('accounts_account_moves')->restrictOnDelete();`
- `$table->foreignId('full_reconcile_id')->nullable()->comment('Full Reconcile')->constrained('accounts_full_reconciles')->nullOnDelete();`
- `$table->foreignId('exchange_move_id')->nullable()->comment('Exchange Move')->constrained('accounts_account_moves')->nullOnDelete();`
- `$table->foreignId('debit_currency_id')->nullable()->comment('Debit Currency')->constrained('currencies')->nullOnDelete();`
- `$table->foreignId('credit_currency_id')->nullable()->comment('Credit Currency')->constrained('currencies')->nullOnDelete();`
- `$table->foreignId('company_id')->nullable()->comment('Company')->constrained('companies')->nullOnDelete();`
- `$table->foreignId('created_by')->nullable()->comment('Created By')->constrained('users')->nullOnDelete();`
- `$table->date('max_date')->nullable()->comment('Max Date');`
- `$table->decimal('amount', 15, 4)->nullable()->comment('Amount');`
- `$table->decimal('debit_amount_currency', 15, 4)->nullable()->comment('Debit Amount Currency');`
- `$table->decimal('credit_amount_currency', 15, 4)->nullable()->comment('Credit Amount Currency');`
- `$table->timestamps();`
- `$table->renameColumn('created_by', 'creator_id');`
- `$table->foreign('creator_id') ->references('id') ->on('users') ->nullOnDelete();`
- `$table->renameColumn('creator_id', 'created_by');`
- `$table->foreign('created_by') ->references('id') ->on('users') ->nullOnDelete();`
- `$table->foreign('debit_move_id') ->references('id') ->on('accounts_account_move_lines') ->restrictOnDelete() ->restrictOnUpdate();`
- `$table->foreign('credit_move_id') ->references('id') ->on('accounts_account_move_lines') ->restrictOnDelete() ->restrictOnUpdate();`

### Foreign-key links

- `debit_move_id` -> `accounts_account_moves` with `->restrictOnDelete()`
- `credit_move_id` -> `accounts_account_moves` with `->restrictOnDelete()`
- `full_reconcile_id` -> `accounts_full_reconciles` with `->nullOnDelete()`
- `exchange_move_id` -> `accounts_account_moves` with `->nullOnDelete()`
- `debit_currency_id` -> `currencies` with `->nullOnDelete()`
- `credit_currency_id` -> `currencies` with `->nullOnDelete()`
- `company_id` -> `companies` with `->nullOnDelete()`
- `created_by` -> `users` with `->nullOnDelete()`
- `creator_id` -> `users.id` with `->nullOnDelete()`
- `created_by` -> `users.id` with `->nullOnDelete()`
- `debit_move_id` -> `accounts_account_move_lines.id` with `->restrictOnDelete() ->restrictOnUpdate()`
- `credit_move_id` -> `accounts_account_move_lines.id` with `->restrictOnDelete() ->restrictOnUpdate()`

### Code touching this table directly

- `plugins/webkul/accounts/src/AccountServiceProvider.php`
- `plugins/webkul/accounts/src/Models/Move.php`
- `plugins/webkul/accounts/src/Models/MoveLine.php`
- `plugins/webkul/accounts/src/Models/PartialReconcile.php`

## `accounts_payment_due_terms`

- Defined/altered by: `database/migrations/tenant/2025_01_29_064646_create_accounts_payment_due_terms_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->integer('nb_days')->nullable()->comment('Number of Days');`
- `$table->foreignId('payment_id')->nullable()->comment('Payment Terms')->constrained('accounts_payment_terms')->cascadeOnDelete();`
- `$table->foreignId('creator_id')->nullable()->comment('Creator')->constrained('users')->nullOnDelete();`
- `$table->string('value')->comment('Value');`
- `$table->string('delay_type')->comment('Delay Type');`
- `$table->string('days_next_month')->nullable()->comment('Days Next Month');`
- `$table->decimal('value_amount', 15, 4)->nullable()->comment('Value Amount')->default(0);`
- `$table->timestamps();`

### Foreign-key links

- `payment_id` -> `accounts_payment_terms` with `->cascadeOnDelete()`
- `creator_id` -> `users` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/accounts/src/AccountServiceProvider.php`
- `plugins/webkul/accounts/src/Models/PaymentDueTerm.php`

## `accounts_payment_method_lines`

- Defined/altered by: `database/migrations/tenant/2025_02_10_075607_create_accounts_payment_method_lines_table.php`, `database/migrations/tenant/2025_12_09_103848_alter_accounts_payment_method_lines_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->integer('sort')->nullable()->comment('Sort order');`
- `$table->foreignId('payment_method_id')->nullable()->comment('Payment Method')->constrained('accounts_payment_methods')->restrictOnDelete();`
- `$table->foreignId('payment_account_id')->nullable()->comment('Payment Account')->constrained('accounts_accounts')->restrictOnDelete();`
- `$table->foreignId('journal_id')->nullable()->comment('Journal')->constrained('accounts_journals')->restrictOnDelete();`
- `$table->foreignId('creator_id')->nullable()->comment('Users')->constrained('users')->nullOnDelete();`
- `$table->string('name')->nullable()->comment('Name');`
- `$table->timestamps();`
- `$table->foreign('journal_id') ->references('id') ->on('accounts_journals') ->nullOnDelete();`
- `$table->foreign('journal_id') ->references('id') ->on('accounts_journals') ->restrictOnDelete();`

### Foreign-key links

- `payment_method_id` -> `accounts_payment_methods` with `->restrictOnDelete()`
- `payment_account_id` -> `accounts_accounts` with `->restrictOnDelete()`
- `journal_id` -> `accounts_journals` with `->restrictOnDelete()`
- `creator_id` -> `users` with `->nullOnDelete()`
- `journal_id` -> `accounts_journals.id` with `->nullOnDelete()`
- `journal_id` -> `accounts_journals.id` with `->restrictOnDelete()`

### Code touching this table directly

- `plugins/webkul/accounts/src/AccountServiceProvider.php`
- `plugins/webkul/accounts/src/Http/Requests/CustomerRequest.php`
- `plugins/webkul/accounts/src/Http/Requests/InvoiceRequest.php`
- `plugins/webkul/accounts/src/Http/Requests/JournalRequest.php`
- `plugins/webkul/accounts/src/Http/Requests/MovePaymentRequest.php`
- `plugins/webkul/accounts/src/Models/PaymentMethodLine.php`

## `accounts_payment_methods`

- Defined/altered by: `database/migrations/tenant/2025_02_10_075022_create_accounts_payment_methods_table.php`, `database/migrations/tenant/2025_08_11_044151_alter_accounts_payments_methods_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->string('code')->comment('Code');`
- `$table->string('payment_type')->comment('Payment Type');`
- `$table->string('name')->comment('Name');`
- `$table->foreignId('created_by')->nullable()->comment('Created By')->constrained('users');`
- `$table->timestamps();`
- `$table->renameColumn('created_by', 'creator_id');`
- `$table->foreign('creator_id') ->references('id') ->on('users') ->nullOnDelete();`
- `$table->renameColumn('creator_id', 'created_by');`
- `$table->foreign('created_by') ->references('id') ->on('users') ->nullOnDelete();`

### Foreign-key links

- `created_by` -> `users`
- `creator_id` -> `users.id` with `->nullOnDelete()`
- `created_by` -> `users.id` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/accounts/src/AccountServiceProvider.php`
- `plugins/webkul/accounts/src/Http/Requests/JournalRequest.php`
- `plugins/webkul/accounts/src/Models/PaymentMethod.php`

## `accounts_payment_registers`

- Defined/altered by: `database/migrations/tenant/2025_02_17_064828_create_accounts_payment_registers_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->foreignId('currency_id')->nullable()->comment('Currency')->constrained('currencies')->nullOnDelete();`
- `$table->foreignId('journal_id')->nullable()->comment('Journal')->constrained('accounts_journals')->nullOnDelete();`
- `$table->foreignId('partner_bank_id')->nullable()->comment('Bank Account')->constrained('partners_bank_accounts')->nullOnDelete();`
- `$table->foreignId('custom_user_currency_id')->nullable()->comment('Custom User Currency')->constrained('currencies')->nullOnDelete();`
- `$table->foreignId('source_currency_id')->nullable()->comment('Source Currency')->constrained('currencies')->nullOnDelete();`
- `$table->foreignId('company_id')->nullable()->comment('Company')->constrained('companies')->nullOnDelete();`
- `$table->foreignId('partner_id')->nullable()->comment('Partner')->constrained('partners_partners')->nullOnDelete();`
- `$table->foreignId('payment_method_line_id')->nullable()->comment('Payment Method Line')->constrained('accounts_payment_method_lines')->nullOnDelete();`
- `$table->foreignId('writeoff_account_id')->nullable()->comment('Writeoff Account')->constrained('accounts_accounts')->nullOnDelete();`
- `$table->foreignId('creator_id')->nullable()->comment('Users')->constrained('users')->nullOnDelete();`
- `$table->string('communication')->nullable()->comment('Communication');`
- `$table->string('installments_mode')->nullable()->comment('Installments Mode');`
- `$table->string('payment_type')->nullable()->comment('Payment Type');`
- `$table->string('partner_type')->nullable()->comment('Partner Type');`
- `$table->string('payment_difference_handling')->nullable()->comment('Payment Difference Handling');`
- `$table->string('writeoff_label')->nullable()->comment('Writeoff Label');`
- `$table->date('payment_date')->nullable()->comment('Payment Date');`
- `$table->decimal('amount', 15, 4)->nullable()->comment('Amount');`
- `$table->decimal('custom_user_amount', 15, 4)->nullable()->comment('Custom User Amount');`
- `$table->decimal('source_amount', 15, 4)->nullable()->comment('Source Amount');`
- `$table->decimal('source_amount_currency', 15, 4)->nullable()->comment('Source Amount Currency');`
- `$table->boolean('group_payment')->nullable()->comment('Group Payment')->default(false);`
- `$table->boolean('can_group_payments')->nullable()->comment('Can Group Payments')->default(false);`
- `$table->integer('payment_token_id')->nullable()->comment('Payment Token');`
- `$table->timestamps();`

### Foreign-key links

- `currency_id` -> `currencies` with `->nullOnDelete()`
- `journal_id` -> `accounts_journals` with `->nullOnDelete()`
- `partner_bank_id` -> `partners_bank_accounts` with `->nullOnDelete()`
- `custom_user_currency_id` -> `currencies` with `->nullOnDelete()`
- `source_currency_id` -> `currencies` with `->nullOnDelete()`
- `company_id` -> `companies` with `->nullOnDelete()`
- `partner_id` -> `partners_partners` with `->nullOnDelete()`
- `payment_method_line_id` -> `accounts_payment_method_lines` with `->nullOnDelete()`
- `writeoff_account_id` -> `accounts_accounts` with `->nullOnDelete()`
- `creator_id` -> `users` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/accounts/src/AccountServiceProvider.php`
- `plugins/webkul/accounts/src/Models/PaymentRegister.php`

## `accounts_payment_terms`

- Defined/altered by: `database/migrations/tenant/2025_01_29_044430_create_accounts_payment_terms_table.php`, `database/migrations/tenant/2025_08_01_091957_alter_accounts_payment_terms_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->foreignId('company_id')->nullable()->comment('Company')->constrained('companies')->nullOnDelete();`
- `$table->integer('sort')->nullable()->comment('Sort');`
- `$table->integer('discount_days')->nullable()->comment('Discount Days');`
- `$table->foreignId('creator_id')->nullable()->comment('Creator')->constrained('users')->nullOnDelete();`
- `$table->string('early_pay_discount')->nullable()->comment('Cash Discount Tax Reduction');`
- `$table->string('name')->comment('Name');`
- `$table->string('note')->nullable()->comment('Note');`
- `$table->boolean('display_on_invoice')->default(false)->nullable()->comment('Display on Invoice');`
- `$table->boolean('early_discount')->default(false)->nullable()->comment('Early Discount');`
- `$table->decimal('discount_percentage', 15, 4)->nullable()->comment('Discount Percentage')->default(0);`
- `$table->softDeletes();`
- `$table->timestamps();`
- `$table->text('note')->nullable()->comment('Note')->change();`
- `$table->string('note')->nullable()->comment('Note')->change();`

### Foreign-key links

- `company_id` -> `companies` with `->nullOnDelete()`
- `creator_id` -> `users` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/accounts/src/AccountServiceProvider.php`
- `plugins/webkul/accounts/src/Http/Requests/CustomerRequest.php`
- `plugins/webkul/accounts/src/Http/Requests/InvoiceRequest.php`
- `plugins/webkul/accounts/src/Models/PaymentTerm.php`
- `plugins/webkul/purchases/src/Http/Requests/PurchaseOrderRequest.php`
- `plugins/webkul/sales/src/Http/Requests/OrderRequest.php`

## `accounts_product_supplier_taxes`

- Defined/altered by: `database/migrations/tenant/2025_02_04_111337_create_accounts_product_supplier_taxes_table.php`

### Column, key, and index definitions

- `$table->foreignId('product_id')->constrained('products_products')->onDelete('cascade');`
- `$table->foreignId('tax_id')->constrained('accounts_taxes')->onDelete('cascade');`

### Foreign-key links

- `product_id` -> `products_products` with `->onDelete('cascade')`
- `tax_id` -> `accounts_taxes` with `->onDelete('cascade')`

### Code touching this table directly

- `plugins/webkul/accounts/src/AccountServiceProvider.php`
- `plugins/webkul/accounts/src/Filament/Resources/ProductResource/Schemas/AccountProductSchema.php`
- `plugins/webkul/accounts/src/Models/Product.php`
- `plugins/webkul/accounts/src/Models/ProductSupplierTaxes.php`

## `accounts_product_taxes`

- Defined/altered by: `database/migrations/tenant/2025_02_04_104958_create_accounts_product_taxes_table.php`

### Column, key, and index definitions

- `$table->foreignId('product_id')->constrained('products_products')->onDelete('cascade');`
- `$table->foreignId('tax_id')->constrained('accounts_taxes')->onDelete('cascade');`

### Foreign-key links

- `product_id` -> `products_products` with `->onDelete('cascade')`
- `tax_id` -> `accounts_taxes` with `->onDelete('cascade')`

### Code touching this table directly

- `app/Actions/Edge/PullSyncUpdates.php`
- `plugins/webkul/accounts/src/AccountServiceProvider.php`
- `plugins/webkul/accounts/src/Filament/Resources/ProductResource/Schemas/AccountProductSchema.php`
- `plugins/webkul/accounts/src/Models/Product.php`
- `plugins/webkul/accounts/src/Models/ProductTaxes.php`

## `accounts_reconciles`

- Defined/altered by: `database/migrations/tenant/2025_02_10_073440_create_accounts_reconciles_table.php`, `database/migrations/tenant/2025_08_11_043945_alter_accounts_reconciles_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->integer('sort')->comment('Sort Order')->nullable();`
- `$table->foreignId('company_id')->comment('Company')->constrained('companies')->restrictOnDelete();`
- `$table->integer('past_months_limit')->comment('Search Month Limit')->nullable();`
- `$table->foreignId('created_by')->nullable()->comment('Created By')->constrained('users')->nullOnDelete();`
- `$table->string('rule_type')->comment('Type');`
- `$table->string('matching_order')->comment('Matching Order');`
- `$table->string('counter_part_type')->comment('Counter Part Type')->nullable();`
- `$table->string('match_nature')->comment('Amount Type')->nullable();`
- `$table->string('match_amount')->nullable()->comment('Amount Condition')->nullable();`
- `$table->string('match_label')->comment('Label')->nullable();`
- `$table->string('match_level_parameters')->comment('Level Parameters')->nullable();`
- `$table->string('match_note')->comment('Note')->nullable();`
- `$table->string('match_note_parameters')->comment('Note Parameters')->nullable();`
- `$table->string('match_transaction_type')->comment('Transaction Type')->nullable();`
- `$table->string('match_transaction_type_parameters')->comment('Transaction Type Parameters')->nullable();`
- `$table->string('payment_tolerance_type')->comment('Payment Tolerance Type')->nullable();`
- `$table->string('decimal_separator')->comment('Decimal Separator')->nullable();`
- `$table->string('name')->comment('Name');`
- `$table->boolean('auto_reconcile')->comment('Auto Validate');`
- `$table->boolean('to_check')->comment('To Check')->default(false);`
- `$table->boolean('match_text_location_label')->comment('Match Text Location Label')->default(false);`
- `$table->boolean('match_text_location_note')->comment('Match Text Location Note')->default(false);`
- `$table->boolean('match_text_location_reference')->comment('Match Text Location Reference')->default(false);`
- `$table->boolean('match_same_currency')->comment('Match Same Currency')->default(false);`
- `$table->boolean('allow_payment_tolerance')->comment('Allow Payment Tolerance')->default(false);`
- `$table->boolean('match_partner')->comment('Match Partner')->default(false);`
- `$table->decimal('match_amount_min', 15, 4)->comment('Amount Min')->nullable();`
- `$table->decimal('match_amount_max', 15, 4)->comment('Amount Max')->nullable();`
- `$table->decimal('payment_tolerance_parameters', 15, 4)->comment('Payment Tolerance Parameters')->nullable();`
- `$table->timestamps();`
- `$table->renameColumn('created_by', 'creator_id');`
- `$table->foreign('creator_id') ->references('id') ->on('users') ->nullOnDelete();`
- `$table->renameColumn('creator_id', 'created_by');`
- `$table->foreign('created_by') ->references('id') ->on('users') ->nullOnDelete();`

### Foreign-key links

- `company_id` -> `companies` with `->restrictOnDelete()`
- `created_by` -> `users` with `->nullOnDelete()`
- `creator_id` -> `users.id` with `->nullOnDelete()`
- `created_by` -> `users.id` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/accounts/src/AccountServiceProvider.php`
- `plugins/webkul/accounts/src/Models/Reconcile.php`

## `accounts_tax_groups`

- Defined/altered by: `database/migrations/tenant/2025_01_29_134157_create_accounts_tax_groups_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->integer('sort')->nullable()->comment('Sort Order');`
- `$table->foreignId('company_id')->nullable()->comment('Company')->constrained('companies')->restrictOnDelete();`
- `$table->foreignId('country_id')->nullable()->comment('Country')->constrained('countries')->nullOnDelete();`
- `$table->foreignId('creator_id')->nullable()->comment('Creator')->constrained('users')->nullOnDelete();`
- `$table->string('name')->comment('Name');`
- `$table->string('preceding_subtotal')->nullable()->comment('Preceding Subtotal');`
- `$table->timestamps();`

### Foreign-key links

- `company_id` -> `companies` with `->restrictOnDelete()`
- `country_id` -> `countries` with `->nullOnDelete()`
- `creator_id` -> `users` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/accounts/src/AccountServiceProvider.php`
- `plugins/webkul/accounts/src/Http/Requests/TaxRequest.php`
- `plugins/webkul/accounts/src/Models/TaxGroup.php`
- `plugins/webkul/accounts/src/Services/AccountingSetupService.php`

## `accounts_tax_partition_lines`

- Defined/altered by: `database/migrations/tenant/2025_01_30_123324_create_accounts_tax_partition_lines_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->foreignId('account_id')->nullable()->comment('Account')->constrained('accounts_accounts')->nullOnDelete();`
- `$table->foreignId('tax_id')->nullable()->comment('Tax')->constrained('accounts_taxes')->cascadeOnDelete();`
- `$table->foreignId('company_id')->nullable()->comment('Company')->constrained('companies')->nullOnDelete();`
- `$table->foreignId('creator_id')->nullable()->comment('Creator')->constrained('users')->nullOnDelete();`
- `$table->integer('sort')->nullable()->comment('Sort Order');`
- `$table->string('repartition_type')->comment('Repartition Type');`
- `$table->string('document_type')->comment('Document Type');`
- `$table->string('use_in_tax_closing')->nullable()->comment('Use in Tax Closing');`
- `$table->decimal('factor', 15, 4)->nullable()->comment('Factor')->default(0);`
- `$table->decimal('factor_percent')->nullable()->comment('Factor Percent')->default(0);`
- `$table->timestamps();`

### Foreign-key links

- `account_id` -> `accounts_accounts` with `->nullOnDelete()`
- `tax_id` -> `accounts_taxes` with `->cascadeOnDelete()`
- `company_id` -> `companies` with `->nullOnDelete()`
- `creator_id` -> `users` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/accounts/src/AccountServiceProvider.php`
- `plugins/webkul/accounts/src/Http/Requests/TaxRequest.php`
- `plugins/webkul/accounts/src/Models/TaxPartition.php`

## `accounts_tax_taxes`

- Defined/altered by: `database/migrations/tenant/2025_01_31_125419_create_accounts_tax_tax_relations_table.php`

### Column, key, and index definitions

- `$table->foreignId('parent_tax_id')->constrained('accounts_taxes')->onDelete('cascade');`
- `$table->foreignId('child_tax_id')->constrained('accounts_taxes')->onDelete('cascade');`

### Foreign-key links

- `parent_tax_id` -> `accounts_taxes` with `->onDelete('cascade')`
- `child_tax_id` -> `accounts_taxes` with `->onDelete('cascade')`

### Code touching this table directly

- `plugins/webkul/accounts/src/Models/Tax.php`
- `plugins/webkul/accounts/src/Models/TaxTaxes.php`

## `accounts_taxes`

- Defined/altered by: `database/migrations/tenant/2025_01_30_083208_create_accounts_taxes_table.php`, `database/migrations/tenant/2025_08_04_062050_alter_accounts_taxes_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->integer('sort')->nullable()->comment('Sort Order');`
- `$table->foreignId('company_id')->comment('Company')->constrained('companies')->restrictOnDelete();`
- `$table->foreignId('tax_group_id')->comment('Tax Group')->constrained('accounts_tax_groups')->restrictOnDelete();`
- `$table->foreignId('cash_basis_transition_account_id')->nullable()->comment('Cash Basis Transition Account')->constrained('accounts_accounts')->nullOnDelete();`
- `$table->foreignId('country_id')->nullable()->comment('Country')->constrained('countries')->nullOnDelete();`
- `$table->foreignId('creator_id')->nullable()->comment('Creator')->constrained('users')->nullOnDelete();`
- `$table->string('type_tax_use')->comment('Tax Use');`
- `$table->string('tax_scope')->comment('Tax Scope')->nullable();`
- `$table->string('formula')->comment('Formula')->nullable();`
- `$table->string('amount_type')->comment('Amount Type');`
- `$table->string('price_include_override')->comment('Price Include Override')->nullable();`
- `$table->string('tax_exigibility')->comment('Tax Exigibility')->nullable();`
- `$table->string('name')->comment('Name')->nullable();`
- `$table->string('description')->comment('Description')->nullable();`
- `$table->string('invoice_label')->comment('Invoice Label')->nullable();`
- `$table->text('invoice_legal_notes')->comment('Invoice Legal Notes')->nullable();`
- `$table->decimal('amount', 15, 4)->comment('Amount')->nullable()->default(0);`
- `$table->boolean('is_active')->default(0)->comment('Active')->nullable();`
- `$table->boolean('include_base_amount')->default(0)->comment('Include Base Amount')->nullable();`
- `$table->boolean('is_base_affected')->default(0)->comment('Base Affected')->nullable();`
- `$table->boolean('analytic')->default(0)->comment('Analytic')->nullable();`
- `$table->timestamps();`
- `$table->text('description')->nullable()->change();`
- `$table->string('description')->nullable()->change();`

### Foreign-key links

- `company_id` -> `companies` with `->restrictOnDelete()`
- `tax_group_id` -> `accounts_tax_groups` with `->restrictOnDelete()`
- `cash_basis_transition_account_id` -> `accounts_accounts` with `->nullOnDelete()`
- `country_id` -> `countries` with `->nullOnDelete()`
- `creator_id` -> `users` with `->nullOnDelete()`

### Code touching this table directly

- `app/Actions/Edge/PullSyncUpdates.php`
- `plugins/webkul/accounts/src/AccountServiceProvider.php`
- `plugins/webkul/accounts/src/Http/Requests/FiscalPositionRequest.php`
- `plugins/webkul/accounts/src/Http/Requests/InvoiceRequest.php`
- `plugins/webkul/accounts/src/Models/Tax.php`
- `plugins/webkul/accounts/src/Services/AccountingSetupService.php`
- `plugins/webkul/accounts/src/Settings/TaxesSettings.php`
- `plugins/webkul/purchases/src/Http/Requests/PurchaseOrderRequest.php`
- `plugins/webkul/sales/src/Http/Requests/OrderRequest.php`
- `plugins/webkul/support/src/Settings/CompanyAwareSettingsRepository.php`

## `partners_partner_company_properties`

- Defined/altered by: `database/migrations/tenant/2026_07_30_120001_create_partners_partner_company_properties_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->foreignId('partner_id') ->comment('Partner') ->constrained('partners_partners') ->cascadeOnDelete();`
- `$table->foreignId('company_id') ->comment('Company') ->constrained('companies') ->cascadeOnDelete();`
- `$table->foreignId('property_account_payable_id') ->nullable() ->comment('Payable Account') ->constrained(table: 'accounts_accounts', indexName: 'partner_company_props_payable_foreign') ->nullOnDelete();`
- `$table->foreignId('property_account_receivable_id') ->nullable() ->comment('Receivable Account') ->constrained(table: 'accounts_accounts', indexName: 'partner_company_props_receivable_foreign') ->nullOnDelete();`
- `$table->foreignId('property_account_position_id') ->nullable() ->comment('Fiscal Position') ->constrained(table: 'accounts_fiscal_positions', indexName: 'partner_company_props_position_foreign') ->nullOnDelete();`
- `$table->foreignId('property_payment_term_id') ->nullable() ->comment('Customer Payment Term') ->constrained(table: 'accounts_payment_terms', indexName: 'partner_company_props_payment_term_foreign') ->nullOnDelete();`
- `$table->foreignId('property_supplier_payment_term_id') ->nullable() ->comment('Vendor Payment Term') ->constrained(table: 'accounts_payment_terms', indexName: 'partner_company_props_supplier_term_foreign') ->nullOnDelete();`
- `$table->foreignId('property_inbound_payment_method_line_id') ->nullable() ->comment('Inbound Payment Method Line') ->constrained(table: 'accounts_payment_method_lines', indexName: 'partner_company_props_inbound_line_foreign') ->nullOnDelete();`
- `$table->foreignId('property_outbound_payment_method_line_id') ->nullable() ->comment('Outbound Payment Method Line') ->constrained(table: 'accounts_payment_method_lines', indexName: 'partner_company_props_outbound_line_foreign') ->nullOnDelete();`
- `$table->timestamps();`
- `$table->unique(['partner_id', 'company_id'], 'partner_company_props_unique');`

### Foreign-key links

- `partner_id` -> `partners_partners` with `->cascadeOnDelete()`
- `company_id` -> `companies` with `->cascadeOnDelete()`

### Code touching this table directly

- `plugins/webkul/accounts/src/AccountServiceProvider.php`
- `plugins/webkul/accounts/src/Models/PartnerCompanyProperty.php`

## `partners_partners`

- Defined/altered by: `database/migrations/tenant/2025_02_24_123300_add_additional_columns_to_partners_partners_table.php`, `database/migrations/tenant/2026_02_16_063000_alter_partners_partners_table.php`

### Column, key, and index definitions

- `$table->integer('message_bounce')->nullable()->comment('Message Bounce');`
- `$table->integer('supplier_rank')->nullable()->comment('Supplier Rank');`
- `$table->integer('customer_rank')->nullable()->comment('Customer Rank');`
- `$table->string('invoice_warning')->nullable()->comment('Invoice');`
- `$table->string('autopost_bills')->nullable()->comment('Auto post bills');`
- `$table->string('credit_limit')->nullable()->comment('Credit Limits');`
- `$table->string('ignore_abnormal_invoice_date')->nullable()->comment('Ignore Abnormal Invoice Date');`
- `$table->string('ignore_abnormal_invoice_amount')->nullable()->comment('Ignore abnormal Invoice amount');`
- `$table->string('invoice_sending_method')->nullable()->comment('Invoice Sending');`
- `$table->string('invoice_edi_format_store')->nullable()->comment('Invoice Edi Format Store');`
- `$table->integer('trust')->nullable()->comment('Degree of trust you have in this debtor');`
- `$table->integer('invoice_warn_msg')->nullable()->comment('Message for Invoice');`
- `$table->decimal('debit_limit', 16, 2)->nullable()->comment('Debit Limit');`
- `$table->string('peppol_endpoint')->nullable()->comment('Peppol Endpoint');`
- `$table->string('peppol_eas')->nullable()->comment('Peppol EAS');`
- `$table->string('sale_warn')->nullable()->comment('Sale Warning');`
- `$table->string('sale_warn_msg')->nullable()->comment('Sale Warning Message');`
- `$table->text('comment')->nullable()->comment('Comment');`
- `$table->foreignId('property_account_payable_id')->nullable()->comment('Account Payable');`
- `$table->foreignId('property_account_receivable_id')->nullable()->comment('Account Receivable');`
- `$table->foreignId('property_account_position_id')->nullable()->comment('Account Position');`
- `$table->foreignId('property_payment_term_id')->nullable()->comment('Payment Term');`
- `$table->foreignId('property_supplier_payment_term_id')->nullable()->comment('Supplier payment term');`
- `$table->foreignId('property_inbound_payment_method_line_id')->nullable()->comment('Property Inbound Payment Method Line');`
- `$table->foreignId('property_outbound_payment_method_line_id')->nullable()->comment('Property Outbound Payment Method Line');`
- `$table->foreign('property_account_payable_id', 'fk_partners_account_payable') ->references('id') ->on('accounts_accounts') ->nullOnDelete();`
- `$table->foreign('property_account_receivable_id', 'fk_partners_account_receivable') ->references('id') ->on('accounts_accounts') ->nullOnDelete();`
- `$table->foreign('property_account_position_id', 'fk_partners_account_position') ->references('id') ->on('accounts_accounts') ->nullOnDelete();`
- `$table->foreign('property_payment_term_id', 'fk_partners_payment_term') ->references('id') ->on('accounts_payment_terms') ->nullOnDelete();`
- `$table->foreign('property_supplier_payment_term_id', 'fk_partners_supplier_payment_term') ->references('id') ->on('accounts_payment_terms') ->nullOnDelete();`
- `$table->foreign('property_inbound_payment_method_line_id', 'fk_partners_inbound_payment_method') ->references('id') ->on('accounts_payment_method_lines') ->nullOnDelete();`
- `$table->foreign('property_outbound_payment_method_line_id', 'fk_partners_outbound_payment_method') ->references('id') ->on('accounts_payment_method_lines') ->nullOnDelete();`
- `$table->foreign('property_account_position_id', 'fk_partners_fiscal_position') ->references('id') ->on('accounts_fiscal_positions') ->nullOnDelete();`
- `$table->foreign('property_account_position_id', 'fk_partners_account_position') ->references('id') ->on('accounts_accounts') ->nullOnDelete();`

### Foreign-key links

- No explicit foreign key was found in this plugin's migrations. Check later migrations and inherited tables.

### Code touching this table directly

- `plugins/webkul/accounting/src/Filament/Clusters/Reporting/Pages/AgedPayable.php`
- `plugins/webkul/accounting/src/Filament/Clusters/Reporting/Pages/AgedReceivable.php`
- `plugins/webkul/accounting/src/Filament/Clusters/Reporting/Pages/GeneralLedger.php`
- `plugins/webkul/accounting/src/Filament/Clusters/Reporting/Pages/PartnerLedger.php`
- `plugins/webkul/accounts/src/AccountServiceProvider.php`
- `plugins/webkul/accounts/src/Http/Requests/InvoiceRequest.php`
- `plugins/webkul/inventories/src/Http/Requests/OperationRequest.php`
- `plugins/webkul/inventories/src/Http/Requests/ProductQuantityRequest.php`
- `plugins/webkul/inventories/src/Http/Requests/RuleRequest.php`
- `plugins/webkul/inventories/src/Http/Requests/ScrapRequest.php`
- `plugins/webkul/inventories/src/Http/Requests/WarehouseRequest.php`
- `plugins/webkul/partners/src/Http/Requests/PartnerRequest.php`
- `plugins/webkul/partners/src/Models/Partner.php`
- `plugins/webkul/partners/src/PartnerServiceProvider.php`
- `plugins/webkul/plugin-manager/src/Console/Commands/InstallERP.php`
- `plugins/webkul/projects/src/Http/Requests/ProjectRequest.php`
- `plugins/webkul/projects/src/Http/Requests/TaskRequest.php`
- `plugins/webkul/purchases/src/Http/Requests/PurchaseAgreementRequest.php`
- `plugins/webkul/purchases/src/Http/Requests/PurchaseOrderRequest.php`
- `plugins/webkul/purchases/src/Http/Requests/VendorPriceListRequest.php`
- `plugins/webkul/sales/src/Http/Controllers/API/V1/OrderController.php`
- `plugins/webkul/sales/src/Http/Requests/OrderRequest.php`
- `plugins/webkul/website/src/WebsiteServiceProvider.php`

## `products_categories`

- Defined/altered by: `database/migrations/tenant/2025_10_23_082243_alter_products_categories_table.php`

### Column, key, and index definitions

- `$table->foreignId('property_account_income_id') ->nullable() ->comment('Income Account') ->constrained('accounts_accounts') ->nullOnDelete();`
- `$table->foreignId('property_account_expense_id') ->nullable() ->comment('Expense Account') ->constrained('accounts_accounts') ->nullOnDelete();`
- `$table->foreignId('property_account_down_payment_id') ->nullable() ->comment('Down Payment Account') ->constrained('accounts_accounts') ->nullOnDelete();`

### Foreign-key links

- `property_account_income_id` -> `accounts_accounts` with `->nullOnDelete()`
- `property_account_expense_id` -> `accounts_accounts` with `->nullOnDelete()`
- `property_account_down_payment_id` -> `accounts_accounts` with `->nullOnDelete()`

### Code touching this table directly

- `app/Actions/Edge/PullSyncUpdates.php`
- `plugins/webkul/accounts/src/AccountServiceProvider.php`
- `plugins/webkul/products/src/Http/Requests/CategoryRequest.php`
- `plugins/webkul/products/src/Http/Requests/ProductRequest.php`
- `plugins/webkul/products/src/Models/Category.php`
- `plugins/webkul/products/src/ProductServiceProvider.php`
- `plugins/webkul/restaurant-kds/src/Http/Requests/SaveStationRequest.php`
- `plugins/webkul/restaurant-pos/src/Http/Requests/SaveMenuRequest.php`

## `products_category_company_accounts`

- Defined/altered by: `database/migrations/tenant/2026_07_30_120000_create_products_category_company_accounts_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->foreignId('category_id') ->comment('Category') ->constrained('products_categories') ->cascadeOnDelete();`
- `$table->foreignId('company_id') ->comment('Company') ->constrained('companies') ->cascadeOnDelete();`
- `$table->foreignId('property_account_income_id') ->nullable() ->comment('Income Account') ->constrained(table: 'accounts_accounts', indexName: 'category_company_accounts_income_foreign') ->nullOnDelete();`
- `$table->foreignId('property_account_expense_id') ->nullable() ->comment('Expense Account') ->constrained(table: 'accounts_accounts', indexName: 'category_company_accounts_expense_foreign') ->nullOnDelete();`
- `$table->foreignId('property_account_down_payment_id') ->nullable() ->comment('Down Payment Account') ->constrained(table: 'accounts_accounts', indexName: 'category_company_accounts_down_payment_foreign') ->nullOnDelete();`
- `$table->timestamps();`
- `$table->unique(['category_id', 'company_id'], 'category_company_accounts_unique');`

### Foreign-key links

- `category_id` -> `products_categories` with `->cascadeOnDelete()`
- `company_id` -> `companies` with `->cascadeOnDelete()`

### Code touching this table directly

- `plugins/webkul/accounts/src/AccountServiceProvider.php`
- `plugins/webkul/accounts/src/Models/CategoryCompanyAccount.php`

## `products_product_company_accounts`

- Defined/altered by: `database/migrations/tenant/2026_07_30_090000_create_products_product_company_accounts_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->foreignId('product_id') ->comment('Product') ->constrained('products_products') ->cascadeOnDelete();`
- `$table->foreignId('company_id') ->comment('Company') ->constrained('companies') ->cascadeOnDelete();`
- `$table->foreignId('property_account_income_id') ->nullable() ->comment('Income Account') ->constrained(table: 'accounts_accounts', indexName: 'product_company_accounts_income_foreign') ->nullOnDelete();`
- `$table->foreignId('property_account_expense_id') ->nullable() ->comment('Expense Account') ->constrained(table: 'accounts_accounts', indexName: 'product_company_accounts_expense_foreign') ->nullOnDelete();`
- `$table->timestamps();`
- `$table->unique(['product_id', 'company_id'], 'product_company_accounts_unique');`

### Foreign-key links

- `product_id` -> `products_products` with `->cascadeOnDelete()`
- `company_id` -> `companies` with `->cascadeOnDelete()`

### Code touching this table directly

- `plugins/webkul/accounts/src/AccountServiceProvider.php`
- `plugins/webkul/accounts/src/Models/ProductCompanyAccount.php`

## `products_products`

- Defined/altered by: `database/migrations/tenant/2025_02_04_082243_alter_products_products_table.php`

### Column, key, and index definitions

- `$table->foreignId('property_account_income_id') ->nullable() ->comment('Income Account') ->constrained('accounts_accounts') ->nullOnDelete();`
- `$table->foreignId('property_account_expense_id') ->nullable() ->comment('Expense Account') ->constrained('accounts_accounts') ->nullOnDelete();`
- `$table->string('image')->nullable()->comment('Image');`
- `$table->string('service_type')->nullable()->comment('Service Type');`
- `$table->string('sale_line_warn')->nullable()->comment('Sale Line Warning');`
- `$table->text('expense_policy')->nullable()->comment('Expense Policy');`
- `$table->text('invoice_policy')->nullable()->comment('Invoicing Policy');`
- `$table->boolean('sales_ok')->default(true)->comment('Can be Sold');`
- `$table->boolean('purchase_ok')->default(true)->comment('Can be Purchased');`
- `$table->string('sale_line_warn_msg')->nullable()->comment('Sale Line Warning Message');`

### Foreign-key links

- `property_account_income_id` -> `accounts_accounts` with `->nullOnDelete()`
- `property_account_expense_id` -> `accounts_accounts` with `->nullOnDelete()`

### Code touching this table directly

- `app/Actions/Edge/PullSyncUpdates.php`
- `plugins/webkul/accounts/src/AccountServiceProvider.php`
- `plugins/webkul/accounts/src/Http/Requests/InvoiceRequest.php`
- `plugins/webkul/inventories/src/Http/Requests/LotRequest.php`
- `plugins/webkul/inventories/src/Http/Requests/OperationRequest.php`
- `plugins/webkul/inventories/src/Http/Requests/ProductQuantityRequest.php`
- `plugins/webkul/inventories/src/Http/Requests/ScrapRequest.php`
- `plugins/webkul/inventories/src/InventoryServiceProvider.php`
- `plugins/webkul/products/src/Http/Requests/PackagingRequest.php`
- `plugins/webkul/products/src/Models/Product.php`
- `plugins/webkul/products/src/ProductServiceProvider.php`
- `plugins/webkul/purchases/src/Http/Requests/PurchaseAgreementRequest.php`
- `plugins/webkul/purchases/src/Http/Requests/PurchaseOrderRequest.php`
- `plugins/webkul/purchases/src/Http/Requests/VendorPriceListRequest.php`
- `plugins/webkul/restaurant-kds/src/Actions/SaveStation.php`
- `plugins/webkul/restaurant-kds/src/Http/Requests/SaveStationRequest.php`
- `plugins/webkul/restaurant-pos/src/Http/Requests/SaveMenuRequest.php`
- `plugins/webkul/restaurant-pos/src/Http/Requests/SaveModifierGroupRequest.php`
- `plugins/webkul/sales/src/Http/Requests/OrderRequest.php`

# Model map

## `Account`

- File: `src/Models/Account.php`
- Explicit table: `accounts_accounts`
- Relationships:
  - `currency()` - BelongsTo -> Currency
  - `creator()` - BelongsTo -> User
  - `parent()` - BelongsTo -> self via `parent_id`
  - `children()` - HasMany -> self via `parent_id`
  - `descendants()` - HasMany
  - `taxes()` - BelongsToMany -> Tax
  - `tags()` - BelongsToMany -> Tag
  - `journals()` - BelongsToMany -> Journal
  - `moveLines()` - HasMany -> MoveLine via `account_id`
  - `companies()` - BelongsToMany -> Company

## `AccountAccountTag`

- File: `src/Models/AccountAccountTag.php`
- Explicit table: `accounts_account_account_tags`
- Relationships: none declared in this class.

## `AccountJournal`

- File: `src/Models/AccountJournal.php`
- Explicit table: `accounts_account_journals`
- Relationships: none declared in this class.

## `AccountPaymentRegisterMoveLine`

- File: `src/Models/AccountPaymentRegisterMoveLine.php`
- Explicit table: `accounts_account_payment_register_move_lines`
- Relationships: none declared in this class.

## `AccountTax`

- File: `src/Models/AccountTax.php`
- Explicit table: `accounts_account_taxes`
- Relationships: none declared in this class.

## `BankStatement`

- File: `src/Models/BankStatement.php`
- Explicit table: `accounts_bank_statements`
- Relationships:
  - `creator()` - BelongsTo -> User via `creator_id`

## `BankStatementLine`

- File: `src/Models/BankStatementLine.php`
- Explicit table: Eloquent convention / inherited
- Relationships: none declared in this class.

## `Bill`

- File: `src/Models/Bill.php`
- Explicit table: Eloquent convention / inherited
- Relationships: none declared in this class.

## `CashRounding`

- File: `src/Models/CashRounding.php`
- Explicit table: `accounts_cash_roundings`
- Relationships:
  - `creator()` - BelongsTo -> User via `creator_id`

## `Category`

- File: `src/Models/Category.php`
- Explicit table: Eloquent convention / inherited
- Relationships:
  - `propertyAccountIncome()` - BelongsTo -> Account via `property_account_income_id`
  - `propertyAccountExpense()` - BelongsTo -> Account via `property_account_expense_id`
  - `propertyAccountDownPayment()` - BelongsTo -> Account via `property_account_down_payment_id`
  - `parent()` - BelongsTo -> self
  - `products()` - HasMany -> Product

## `CategoryCompanyAccount`

- File: `src/Models/CategoryCompanyAccount.php`
- Explicit table: `products_category_company_accounts`
- Relationships:
  - `category()` - BelongsTo -> Category via `category_id`
  - `company()` - BelongsTo -> Company
  - `propertyAccountIncome()` - BelongsTo -> Account via `property_account_income_id`
  - `propertyAccountExpense()` - BelongsTo -> Account via `property_account_expense_id`
  - `propertyAccountDownPayment()` - BelongsTo -> Account via `property_account_down_payment_id`

## `CreditNote`

- File: `src/Models/CreditNote.php`
- Explicit table: Eloquent convention / inherited
- Relationships: none declared in this class.

## `Customer`

- File: `src/Models/Customer.php`
- Explicit table: Eloquent convention / inherited
- Relationships: none declared in this class.

## `FiscalPosition`

- File: `src/Models/FiscalPosition.php`
- Explicit table: `accounts_fiscal_positions`
- Relationships:
  - `creator()` - BelongsTo -> User via `creator_id`

## `FiscalPositionAccount`

- File: `src/Models/FiscalPositionAccount.php`
- Explicit table: `accounts_fiscal_position_accounts`
- Relationships:
  - `creator()` - BelongsTo -> User via `creator_id`

## `FiscalPositionTax`

- File: `src/Models/FiscalPositionTax.php`
- Explicit table: `accounts_fiscal_position_taxes`
- Relationships:
  - `creator()` - BelongsTo -> User via `creator_id`

## `FullReconcile`

- File: `src/Models/FullReconcile.php`
- Explicit table: `accounts_full_reconciles`
- Relationships:
  - `creator()` - BelongsTo -> User via `creator_id`

## `Incoterm`

- File: `src/Models/Incoterm.php`
- Explicit table: `accounts_incoterms`
- Relationships:
  - `creator()` - BelongsTo -> User via `creator_id`

## `Invoice`

- File: `src/Models/Invoice.php`
- Explicit table: Eloquent convention / inherited
- Relationships: none declared in this class.

## `Journal`

- File: `src/Models/Journal.php`
- Explicit table: `accounts_journals`
- Relationships:
  - `creator()` - BelongsTo -> User via `creator_id`
  - `inboundPaymentMethodLines()` - HasMany -> PaymentMethodLine
  - `outboundPaymentMethodLines()` - HasMany -> PaymentMethodLine

## `JournalAccount`

- File: `src/Models/JournalAccount.php`
- Explicit table: `accounts_journal_accounts`
- Relationships: none declared in this class.

## `Move`

- File: `src/Models/Move.php`
- Explicit table: `accounts_account_moves`
- Relationships:
  - `creator()` - BelongsTo -> User via `creator_id`

## `MoveLine`

- File: `src/Models/MoveLine.php`
- Explicit table: `accounts_account_move_lines`
- Relationships:
  - `creator()` - BelongsTo -> User

## `MoveReversal`

- File: `src/Models/MoveReversal.php`
- Explicit table: `accounts_accounts_move_reversals`
- Relationships:
  - `creator()` - BelongsTo -> User via `creator_id`

## `PartialReconcile`

- File: `src/Models/PartialReconcile.php`
- Explicit table: `accounts_partial_reconciles`
- Relationships:
  - `creator()` - BelongsTo -> User via `creator_id`

## `Partner`

- File: `src/Models/Partner.php`
- Explicit table: Eloquent convention / inherited
- Relationships: none declared in this class.

## `PartnerCompanyProperty`

- File: `src/Models/PartnerCompanyProperty.php`
- Explicit table: `partners_partner_company_properties`
- Relationships:
  - `partner()` - BelongsTo -> Partner via `partner_id`
  - `company()` - BelongsTo -> Company
  - `propertyAccountPayable()` - BelongsTo -> Account via `property_account_payable_id`
  - `propertyAccountReceivable()` - BelongsTo -> Account via `property_account_receivable_id`
  - `propertyAccountPosition()` - BelongsTo -> FiscalPosition via `property_account_position_id`
  - `propertyPaymentTerm()` - BelongsTo -> PaymentTerm via `property_payment_term_id`
  - `propertySupplierPaymentTerm()` - BelongsTo -> PaymentTerm via `property_supplier_payment_term_id`
  - `propertyInboundPaymentMethodLine()` - BelongsTo -> PaymentMethodLine via `property_inbound_payment_method_line_id`
  - `propertyOutboundPaymentMethodLine()` - BelongsTo -> PaymentMethodLine via `property_outbound_payment_method_line_id`

## `Payment`

- File: `src/Models/Payment.php`
- Explicit table: `accounts_account_payments`
- Relationships:
  - `creator()` - BelongsTo -> User via `creator_id`

## `PaymentDueTerm`

- File: `src/Models/PaymentDueTerm.php`
- Explicit table: `accounts_payment_due_terms`
- Relationships:
  - `creator()` - BelongsTo -> User via `creator_id`

## `PaymentMethod`

- File: `src/Models/PaymentMethod.php`
- Explicit table: `accounts_payment_methods`
- Relationships:
  - `creator()` - BelongsTo -> User via `creator_id`

## `PaymentMethodLine`

- File: `src/Models/PaymentMethodLine.php`
- Explicit table: `accounts_payment_method_lines`
- Relationships:
  - `creator()` - BelongsTo -> User via `creator_id`

## `PaymentRegister`

- File: `src/Models/PaymentRegister.php`
- Explicit table: `accounts_payment_registers`
- Relationships:
  - `creator()` - BelongsTo -> User

## `PaymentTerm`

- File: `src/Models/PaymentTerm.php`
- Explicit table: `accounts_payment_terms`
- Relationships:
  - `creator()` - BelongsTo -> User via `creator_id`

## `Product`

- File: `src/Models/Product.php`
- Explicit table: Eloquent convention / inherited
- Relationships:
  - `propertyAccountIncome()` - BelongsTo -> Account via `property_account_income_id`
  - `propertyAccountExpense()` - BelongsTo -> Account via `property_account_expense_id`
  - `parent()` - BelongsTo -> self
  - `category()` - BelongsTo -> Category

## `ProductCompanyAccount`

- File: `src/Models/ProductCompanyAccount.php`
- Explicit table: `products_product_company_accounts`
- Relationships:
  - `product()` - BelongsTo -> Product via `product_id`
  - `company()` - BelongsTo -> Company
  - `propertyAccountIncome()` - BelongsTo -> Account via `property_account_income_id`
  - `propertyAccountExpense()` - BelongsTo -> Account via `property_account_expense_id`

## `ProductSupplierTaxes`

- File: `src/Models/ProductSupplierTaxes.php`
- Explicit table: `accounts_product_supplier_taxes`
- Relationships: none declared in this class.

## `ProductTaxes`

- File: `src/Models/ProductTaxes.php`
- Explicit table: `accounts_product_taxes`
- Relationships: none declared in this class.

## `Reconcile`

- File: `src/Models/Reconcile.php`
- Explicit table: `accounts_reconciles`
- Relationships:
  - `creator()` - BelongsTo -> User via `creator_id`

## `Refund`

- File: `src/Models/Refund.php`
- Explicit table: Eloquent convention / inherited
- Relationships: none declared in this class.

## `Tag`

- File: `src/Models/Tag.php`
- Explicit table: `accounts_account_tags`
- Relationships:
  - `creator()` - BelongsTo -> User via `creator_id`

## `Tax`

- File: `src/Models/Tax.php`
- Explicit table: `accounts_taxes`
- Relationships:
  - `creator()` - BelongsTo -> User via `creator_id`

## `TaxGroup`

- File: `src/Models/TaxGroup.php`
- Explicit table: `accounts_tax_groups`
- Relationships:
  - `creator()` - BelongsTo -> User via `creator_id`

## `TaxPartition`

- File: `src/Models/TaxPartition.php`
- Explicit table: `accounts_tax_partition_lines`
- Relationships:
  - `creator()` - BelongsTo -> User via `creator_id`

## `TaxTaxes`

- File: `src/Models/TaxTaxes.php`
- Explicit table: `accounts_tax_taxes`
- Relationships: none declared in this class.

## `Vendor`

- File: `src/Models/Vendor.php`
- Explicit table: Eloquent convention / inherited
- Relationships: none declared in this class.

