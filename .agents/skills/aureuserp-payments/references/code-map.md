# payments code map

> Generated from the current repository by `aureuserp-plugin-builder/scripts/refresh_plugin_maps.php`. Regenerate after structural changes; add business invariants to `SKILL.md`, not here.

## Package wiring

- Root: `plugins/webkul/payments`
- Namespace mappings: `Webkul\Payment\ => src/`, `Webkul\Payment\Database\Factories\ => database/factories/`, `Webkul\Payment\Database\Seeders\ => database/seeders/`
- Laravel providers: `Webkul\Payment\PaymentServiceProvider`
- Declared plugin dependencies: `accounts`
- Route files: none

## Persistence

### Tables created

- `payments_payment_methods`
- `payments_payment_tokens`
- `payments_payment_transactions`

### Existing tables altered

- `accounts_account_payments`
- `payments_payment_methods`
- `payments_payment_transactions`

### Models

- `src/Models/Payment.php`
- `src/Models/PaymentToken.php`
- `src/Models/PaymentTransaction.php`

### Model relationship methods

- None found

## Application entry points

### Actions

- None found

### Services

- None found

### Enums

- None found

### Jobs

- None found

### Events and listeners

- None found

### Controllers

- None found

### Form requests

- None found

### API resources

- None found

### Policies

- None found

## Filament surface

- None found

## Cross-plugin namespaces imported

- `PluginManager`

## Existing tests

- None found
