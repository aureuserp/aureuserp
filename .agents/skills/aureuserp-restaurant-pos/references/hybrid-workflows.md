# Restaurant POS hybrid workflows

Read this reference for changes spanning Cloud Control Plane, Branch Edge, POS terminals, captain, QR, KDS, printing, shifts, payments, inventory, or reports.

## Configuration ownership and synchronization

- Cloud configuration source: `app/Actions/Edge/PullSyncUpdates.php`.
- Edge consumer: `Edge/src/sync/syncEngine.ts`.
- Edge persistence and contracts: `Edge/src/db/localStore.ts`.
- Edge health model: `app/Models/EdgeDevice.php` and the tenant `edge_devices` table.
- Admin monitoring: `src/Filament/Resources/BranchSyncCenterResource*` in this plugin.
- Catalog publication: `src/Actions/PublishCatalog.php`, `CatalogPublication`, menus, modifier groups, combo groups, choices, prices, recipes, order types, KDS stations, and tables.

Cloud owns desired configuration. Edge applies a complete snapshot only after checksum validation, records `configVersion`, `configChecksum`, and `configAppliedAt`, and continues using the last valid snapshot while offline. Never clear working local configuration merely because a pull fails or returns an empty transport response.

## Order lifecycle

Use one stable order UUID/number and explicit state transitions across surfaces:

1. POS/captain/customer builds an intent using catalog IDs and choices.
2. Edge validates catalog availability, server-owned prices, modifier/combo constraints, order type, and table context.
3. Customer QR intent remains pending until authorized staff confirms it.
4. Confirmed order creates commercial lines plus preparation items and recipe consumption facts.
5. KDS/printing receives preparation items grouped by station; a combo parent is not itself a preparation component when choices are routed.
6. Add-ons create new preparation identities and only new items are emitted/printed.
7. Payment, completion, void, refund, shift cash, inventory, and Cloud outbox events remain separate but linked transitions.

Primary Edge entry points: `Edge/src/pos/posEngine.ts`, `Edge/src/server.ts`, `Edge/src/kds/routingEngine.ts`, `Edge/src/kds/kitchenEngine.ts`, and `Edge/src/kds/broadcaster.ts`.

## Pricing and product choices

- Client payloads may select IDs and quantities but never establish authoritative unit prices, taxes, or price deltas.
- Modifier and combo constraints are read from the locally applied Cloud catalog snapshot.
- Store selection snapshots on order lines so historical receipts and reports survive later catalog edits.
- Route selected combo products to preparation stations individually.
- Consume recipe inventory from the configured sold/component product contract exactly once per stable order event.

## Offline and replay invariants

- Every outbound business event has a stable event ID, aggregate ID/version, schema version, and original `occurred_at`.
- Cloud ingestion is idempotent; duplicates are acknowledged without reapplying accounting, inventory, shifts, or reports.
- Edge keeps failed/unacknowledged events in its outbox and does not mark orders synchronized until every submitted event is acknowledged.
- Cloud updates cannot silently overwrite newer local operational state created during an outage.
- Device credentials, tenant, company, and branch scopes must match every pull/push.

## Reporting facts

- Commercial sales: accepted order-line snapshots, excluding voided lines/orders according to report definition.
- Collected money: payment/tender events, separated by method and refund/settlement state.
- Shift cash: opening float plus cash tenders and authorized cash movements minus cash refunds.
- Food cost: recipe consumption facts and waste facts, not current recipe estimates for historical orders.
- Kitchen timing: preparation item timestamps/status per station; Expo is an aggregate view, not a second production fact.
- Delivery: delivery task state timestamps and fees, linked to the commercial order.
- Always filter by tenant/company/branch, Africa/Cairo reporting boundary, currency, stable order/event key, and explicit state set.

## Required scenario coverage

- Online and fully offline sale followed by reconnect/replay.
- Duplicate push and repeated pull with the same configuration checksum.
- Dine-in table open, customer QR request, captain confirm, add-on, transfer, payment, and close.
- Combo with components routed to different stations plus modifiers/preparation choices.
- KDS-only, print-only, and both; add-on and reprint must not duplicate original preparation items.
- Cash/card/split payment, void before payment, refund after payment, and shift reconciliation.
- Inventory recipe consumption and reversal remain idempotent.
