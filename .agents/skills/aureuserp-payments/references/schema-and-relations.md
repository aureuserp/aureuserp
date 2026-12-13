# payments schema and relationships

> Generated from the current migrations and models. Read the named migration/model before changing a column because later migrations may modify earlier definitions.

## `accounts_account_payments`

- Defined/altered by: `database/migrations/tenant/2025_02_12_103602_add_columns_to_account_payments_table.php`

### Column, key, and index definitions

- `$table->foreignId('payment_token_id')->nullable()->comment('Payment Token')->constrained('payments_payment_tokens')->nullOnDelete();`
- `$table->foreignId('payment_transaction_id')->nullable()->comment('Payment Transaction')->constrained('payments_payment_transactions')->nullOnDelete();`

### Foreign-key links

- `payment_token_id` -> `payments_payment_tokens` with `->nullOnDelete()`
- `payment_transaction_id` -> `payments_payment_transactions` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/accounts/src/AccountServiceProvider.php`
- `plugins/webkul/accounts/src/Models/Move.php`
- `plugins/webkul/accounts/src/Models/Payment.php`

## `payments_payment_methods`

- Defined/altered by: `database/migrations/tenant/2025_02_10_131418_create_payments_payment_methods_table.php`, `database/migrations/tenant/2025_08_08_105243_alter_payments_payment_methods_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->integer('sort')->nullable()->comment('Sort Order');`
- `$table->foreignId('primary_payment_method_id')->nullable()->comment('Primary Payment Method')->constrained('payments_payment_methods')->nullOnDelete();`
- `$table->foreignId('created_by')->nullable()->comment('Created By')->constrained('users')->nullOnDelete();`
- `$table->string('code')->comment('Code');`
- `$table->string('support_refund')->nullable()->comment('Support Refund');`
- `$table->string('name')->comment('Name');`
- `$table->boolean('is_active')->default(1)->comment('Is Active');`
- `$table->boolean('support_tokenization')->nullable()->comment('Support Tokenization');`
- `$table->boolean('support_express_checkout')->nullable()->comment('Support Express Checkout');`
- `$table->timestamps();`
- `$table->renameColumn('created_by', 'creator_id');`
- `$table->foreign('creator_id') ->references('id') ->on('users') ->nullOnDelete();`
- `$table->renameColumn('creator_id', 'created_by');`
- `$table->foreign('created_by') ->references('id') ->on('users') ->nullOnDelete();`

### Foreign-key links

- `primary_payment_method_id` -> `payments_payment_methods` with `->nullOnDelete()`
- `created_by` -> `users` with `->nullOnDelete()`
- `creator_id` -> `users.id` with `->nullOnDelete()`
- `created_by` -> `users.id` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/payments/src/PaymentServiceProvider.php`

## `payments_payment_tokens`

- Defined/altered by: `database/migrations/tenant/2025_02_11_101123_create_payments_payment_tokens_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->foreignId('company_id')->nullable()->constrained('companies')->nullOnDelete();`
- `$table->foreignId('payment_method_id')->nullable()->constrained('payments_payment_methods')->restrictOnDelete();`
- `$table->foreignId('partner_id')->nullable()->constrained('partners_partners')->restrictOnDelete();`
- `$table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();`
- `$table->json('payment_details')->nullable();`
- `$table->string('provider_reference_id')->nullable();`
- `$table->boolean('is_active')->default(false);`
- `$table->timestamps();`

### Foreign-key links

- `company_id` -> `companies` with `->nullOnDelete()`
- `payment_method_id` -> `payments_payment_methods` with `->restrictOnDelete()`
- `partner_id` -> `partners_partners` with `->restrictOnDelete()`
- `created_by` -> `users` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/payments/src/PaymentServiceProvider.php`

## `payments_payment_transactions`

- Defined/altered by: `database/migrations/tenant/2025_02_11_103602_create_payments_payment_transactions_table.php`, `database/migrations/tenant/2026_02_25_105243_alter_payments_payment_transactions_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->foreignId('sort')->nullable()->comment('Sort Order');`
- `$table->foreignId('move_id')->comment('Journal Entry')->constrained('accounts_account_moves')->restrictOnDelete();`
- `$table->foreignId('journal_id')->nullable()->comment('Journal')->constrained('accounts_journals')->nullOnDelete();`
- `$table->foreignId('company_id')->nullable()->comment('Company')->constrained('companies')->nullOnDelete();`
- `$table->foreignId('statement_id')->nullable()->comment('Bank Statement')->constrained('accounts_bank_statements')->nullOnDelete();`
- `$table->foreignId('partner_id')->nullable()->comment('Partner')->constrained('partners_partners')->nullOnDelete();`
- `$table->foreignId('currency_id')->nullable()->comment('Currency')->constrained('currencies')->restrictOnDelete();`
- `$table->foreignId('foreign_currency_id')->nullable()->comment('Foreign Currency')->constrained('currencies')->restrictOnDelete();`
- `$table->foreignId('created_id')->nullable()->comment('Created By')->constrained('users')->nullOnDelete();`
- `$table->string('account_number')->nullable()->comment('Account Number');`
- `$table->string('partner_name')->nullable()->comment('Partner Name');`
- `$table->string('transaction_type')->nullable()->comment('Transaction Type');`
- `$table->string('payment_reference')->nullable()->comment('Payment Reference');`
- `$table->string('internal_index')->nullable()->comment('Internal Index');`
- `$table->json('transaction_details')->nullable()->comment('Transaction Details');`
- `$table->decimal('amount', 15, 4)->comment('Amount')->default(0);`
- `$table->decimal('amount_currency', 15, 4)->nullable()->comment('Amount Currency')->default(0);`
- `$table->decimal('amount_residual', 15, 4)->nullable()->comment('Amount Residual')->default(0);`
- `$table->boolean('is_reconciled')->default(false)->comment('Is Reconciled');`
- `$table->timestamps();`
- `$table->renameColumn('created_id', 'creator_id');`
- `$table->foreign('creator_id') ->references('id') ->on('users') ->nullOnDelete();`
- `$table->renameColumn('creator_id', 'created_id');`
- `$table->foreign('created_id') ->references('id') ->on('users') ->nullOnDelete();`

### Foreign-key links

- `move_id` -> `accounts_account_moves` with `->restrictOnDelete()`
- `journal_id` -> `accounts_journals` with `->nullOnDelete()`
- `company_id` -> `companies` with `->nullOnDelete()`
- `statement_id` -> `accounts_bank_statements` with `->nullOnDelete()`
- `partner_id` -> `partners_partners` with `->nullOnDelete()`
- `currency_id` -> `currencies` with `->restrictOnDelete()`
- `foreign_currency_id` -> `currencies` with `->restrictOnDelete()`
- `created_id` -> `users` with `->nullOnDelete()`
- `creator_id` -> `users.id` with `->nullOnDelete()`
- `created_id` -> `users.id` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/payments/src/PaymentServiceProvider.php`

# Model map

## `Payment`

- File: `src/Models/Payment.php`
- Explicit table: Eloquent convention / inherited
- Relationships: none declared in this class.

## `PaymentToken`

- File: `src/Models/PaymentToken.php`
- Explicit table: Eloquent convention / inherited
- Relationships: none declared in this class.

## `PaymentTransaction`

- File: `src/Models/PaymentTransaction.php`
- Explicit table: Eloquent convention / inherited
- Relationships: none declared in this class.

