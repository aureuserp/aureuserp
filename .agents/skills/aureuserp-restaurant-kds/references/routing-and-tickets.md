# KDS routing and ticket contract

## Source paths

- Cloud stations/rules: `plugins/webkul/restaurant-kds/src/Models/Station.php` and `RoutingRule.php`.
- Cloud validation/write: `src/Actions/SaveStation.php` and station Form Request/controller.
- Cloud administration: `src/Filament/Resources/StationResource*`.
- Cloud-to-Edge projection: `app/Actions/Edge/PullSyncUpdates.php`.
- Edge routing: `Edge/src/kds/routingEngine.ts`.
- KDS state/broadcast: `Edge/src/kds/kitchenEngine.ts` and `broadcaster.ts`.
- Station printing: `Edge/src/pos/posEngine.ts`.
- HTTP/socket surfaces: `Edge/src/server.ts` and `Edge/public/kitchen.js`.

## Routing resolution

1. Limit candidates to active stations/rules in the POS profile and matching order type.
2. A direct product rule wins over a category rule.
3. Within the same specificity, use explicit priority and deterministic station ordering.
4. A product/category cannot target more than one preparation station in the profile.
5. Expo may observe all preparation items and does not own exclusive routing.
6. If station configuration exists but an item is unassigned, fail visibly; do not silently send it to an arbitrary printer.
7. For combos, route each chosen component by its own product/category; retain the sold parent line as `source_item_id`.

## Preparation identity and state

Each preparation item needs a stable ID, source commercial line, product/category, quantity, station ID/code/name, target seconds, modifiers/preparation choices, notes, timestamps, and status. Item progression is `PENDING -> PREPARING -> READY -> COMPLETED`; aggregate parent/order readiness from preparation items without losing station-level history.

## Printing

- Build one KOT per destination station using the same routed preparation items shown on KDS.
- `ADD-ON` contains only newly added preparation IDs.
- `REPRINT` is explicitly labelled and does not create new preparation/business events.
- Printer IP/name comes from station settings; printing failure must not lose the order.
- `KDS`, `PRINT`, and `BOTH` change delivery channels, not routing logic.

## Tests

Cover direct/category conflict, cross-conflict, Expo exception, order-type filtering, product precedence, priority tie, unassigned item, component routing, add-on isolation, reprint labelling, station readiness, and printer failure fallback.
