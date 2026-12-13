# qr-ordering code map

> Generated from the current repository by `aureuserp-plugin-builder/scripts/refresh_plugin_maps.php`. Regenerate after structural changes; add business invariants to `SKILL.md`, not here.

## Package wiring

- Root: `plugins/webkul/qr-ordering`
- Namespace mappings: `Webkul\QrOrdering\ => src/`
- Laravel providers: none declared in composer
- Declared plugin dependencies: `restaurant-pos`
- Route files: `routes/api.php`

## Persistence

### Tables created

- `qr_ordering_channels`
- `qr_ordering_guest_sessions`
- `qr_ordering_order_intents`

### Existing tables altered

- `qr_ordering_order_intents`

### Models

- `src/Models/Channel.php`
- `src/Models/GuestSession.php`
- `src/Models/OrderIntent.php`

### Model relationship methods

- `Channel::guestSessions() -> HasMany`
- `Channel::orderIntents() -> HasMany`
- `Channel::profile() -> BelongsTo`
- `GuestSession::channel() -> BelongsTo`
- `GuestSession::orderIntents() -> HasMany`
- `OrderIntent::channel() -> BelongsTo`
- `OrderIntent::guestSession() -> BelongsTo`

## Application entry points

### Actions

- `src/Actions/AcknowledgeOrderIntent.php`
- `src/Actions/QuoteOrderIntent.php`
- `src/Actions/RecordOrderIntentPayment.php`
- `src/Actions/ResolveBranchPreOrderAvailability.php`
- `src/Actions/ResolveGuestSession.php`
- `src/Actions/SubmitOrderIntent.php`

### Services

- None found

### Enums

- None found

### Jobs

- None found

### Events and listeners

- None found

### Controllers

- `src/Http/Controllers/ChannelController.php`
- `src/Http/Controllers/EdgeOrderIntentController.php`
- `src/Http/Controllers/GuestSessionController.php`
- `src/Http/Controllers/PublicMenuController.php`
- `src/Http/Controllers/PublicOrderIntentController.php`

### Form requests

- `src/Http/Requests/AcknowledgeOrderIntentRequest.php`
- `src/Http/Requests/CreateGuestSessionRequest.php`
- `src/Http/Requests/CreateOrderIntentRequest.php`
- `src/Http/Requests/SaveChannelRequest.php`

### API resources

- `src/Http/Resources/ChannelResource.php`
- `src/Http/Resources/OrderIntentResource.php`

### Policies

- `src/Policies/ChannelPolicy.php`
- `src/Policies/OrderIntentPolicy.php`

## Filament surface

- `src/Filament/Resources/OrderIntentResource.php`
- `src/Filament/Resources/OrderIntentResource/Pages/ManageOrderIntents.php`
- `src/Filament/Resources/OrderIntentResource/Tables/OrderIntentsTable.php`
- `src/Filament/Resources/QrChannelResource.php`
- `src/Filament/Resources/QrChannelResource/Pages/ManageQrChannels.php`
- `src/Filament/Resources/QrChannelResource/Schemas/QrChannelForm.php`
- `src/Filament/Resources/QrChannelResource/Tables/QrChannelsTable.php`

## Cross-plugin namespaces imported

- `Delivery`
- `PluginManager`
- `RestaurantPos`
- `Security`
- `Support`

## Existing tests

- None found
