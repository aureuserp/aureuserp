# Multi-Terminal Shift, Cash Custody, and Delivery Settlement TODO

## Objective

Build a local-first Branch Edge cash-control model that works correctly for one terminal, many terminals, central cashiers, call-center orders, own drivers, third-party delivery, multiple shifts, and multi-branch chains while offline.

The Edge database is the operational authority for branch orders, payments, custody transfers, shifts, and closures. Cloud receives immutable, idempotent events for consolidation and audit; it does not recalculate or overwrite a locally closed shift.

## Non-negotiable accounting rule

Order attribution and money custody are separate facts:

- The order belongs operationally to the branch, source channel, source terminal, and creator/acceptor that handled it.
- Revenue is recognized from accepted commercial order/payment facts according to accounting policy.
- A cash drawer changes only when cash physically enters or leaves that drawer.
- COD collected by a driver is driver custody until an explicit settlement transfers it to a cashier drawer or branch safe.
- Card, wallet, aggregator-prepaid, and online payments never increase expected drawer cash.
- Replayed sync events must never duplicate revenue, tender, custody, or accounting effects.

## Concepts that must not be merged

| Concept | Purpose | Example |
|---|---|---|
| Staff session | Authentication and permissions | Ahmed logged into POS-02 |
| Terminal session | Device/work queue attribution | POS-02 handles takeaway and online |
| Work shift | Employee attendance/operational period | Ahmed 16:00-00:00 |
| Till session | Responsibility for one physical cash drawer | Drawer-02 opened with EGP 500 |
| Vault/safe | Non-drawer cash custody | Branch safe |
| Driver run | Orders and custody assigned to one delivery trip | Driver trip RUN-104 |
| Business day | Branch trading boundary | 2026-10-21 ending at 04:00 |
| Order | Commercial demand and preparation | Call-center delivery order |
| Payment/tender | How and when value was collected | EGP 350 cash collected at door |
| Custody transfer | Physical movement of cash | Driver -> Drawer-02 |
| Settlement | Reconciliation of an external/custody balance | Driver settles EGP 1,250 |

## Required attribution on every order and payment

### Order provenance

- `tenant_id`
- `company_id` / branch
- `business_day_id`
- `order_uuid` and branch order number
- `source_channel`: `pos`, `captain`, `lan_qr`, `online_qr`, `call_center`, `aggregator`, `kiosk`, `drive_thru`
- `source_terminal_id`
- `created_by_user_id`
- `accepted_by_user_id` and terminal
- order type, table/delivery zone, customer, timestamps

### Payment provenance

- stable `payment_id` and idempotency key
- `order_uuid`
- tender: cash, card, wallet, online, gift card, credit, aggregator prepaid
- amount, currency, captured/refunded state
- `collected_at`, `collected_by_type`, `collected_by_id`
- `till_session_id` when cash enters/leaves a drawer
- `driver_run_id` when cash is held by a driver
- provider/batch/reference for non-cash settlement
- reversal/refund reference to the original payment

## Closing hierarchy

### 1. Staff session logout

- Ends authentication only.
- Does not close a drawer, shift, terminal, or business day.
- Must be allowed while orders remain assigned, subject to handover policy.

### 2. Terminal session close

- Stops new work from being assigned to that terminal.
- Lists incomplete/open orders and requires handover or completion.
- Has no counted cash unless the terminal owns a till session.

### 3. Till session / cashier shift close

- Performs blind denomination count.
- Calculates expected cash only from local payment and custody events linked to that till.
- Produces immutable Z snapshot with an event-sequence watermark and hash.
- Driver money not yet settled into this till is excluded.
- Requires reason/approval when variance exceeds configured tolerance.

### 4. Driver run settlement

- Reconciles delivered, failed, returned, prepaid, and COD orders assigned to the run.
- Calculates cash expected in driver custody.
- Allows partial settlement only when policy permits, leaving an explicit driver receivable.
- Transfers settled cash to a selected open till or the branch safe.
- Never silently adds cash to a global `activeShift`.

### 5. Branch business-day close

- Aggregates closed till sessions, non-cash tenders, driver custody, safe movements, refunds, and open liabilities.
- Requires all open drawers to close.
- Requires driver runs to settle, or an authorized carry-forward exception.
- Records outstanding driver/aggregator/provider balances without treating them as drawer variance.
- Produces a branch-day immutable snapshot.
- Triggers the full Edge backup asynchronously after snapshot commit.

### 6. Cloud consolidation

- Receives immutable local facts and closure snapshots.
- Verifies that all event sequence numbers through the closure watermark arrived.
- Marks the closure reconciled or raises a discrepancy.
- Must not reopen or recalculate a closed local shift automatically.

## Core cash formulas

### Till expected cash

```text
opening float
+ direct cash payments collected into this till
+ driver settlements received by this till
+ authorized pay-ins / float transfers received
- cash refunds paid from this till
- payouts
- safe drops / transfers out
= expected cash in drawer
```

### Driver expected custody

```text
cash COD collected on delivered orders
+ cash advances/change float issued to driver
- authorized customer cash refunds paid by driver
- cash already settled to till/safe
= expected driver custody
```

### Branch cash position

```text
cash in open/closed tills
+ cash in branch safe
+ unsettled driver custody
- recorded cash liabilities/advances
= branch physical cash position
```

Do not add card, wallet, online, or aggregator-prepaid amounts to any physical-cash formula.

## Operational scenarios

### Scale A: one small shop, one terminal, one cashier

1. Cashier opens one till with opening float.
2. Same device handles dine-in, takeaway, QR, and delivery.
3. Direct cash payments enter the till immediately.
4. COD enters driver custody at delivery and enters the till only at settlement.
5. Cashier closes till, then branch business day closes and starts backup.

Acceptance: simple UX may present this as one “shift”, while persistence still creates distinct staff, terminal, till, and business-day records.

### Scale B: several POS terminals, one central cashier

1. Captains/terminals create and prepare orders without owning cash drawers.
2. Customer pays at central cashier.
3. Sale remains attributed to source terminal/user; payment and cash custody are attributed to central cashier/till.
4. Source terminal can close without counting cash.
5. Central cashier Z report contains all cash actually collected by that till across source terminals.

Acceptance: sales-by-terminal and cash-by-till totals intentionally differ but reconcile through payment links.

### Scale C: several cashiers, each with a drawer

1. Every till session is exclusive to one physical drawer unless shared-drawer policy is explicitly enabled.
2. Payments identify the collecting till.
3. Refund paid from another till reduces the refunding till and references the original payment.
4. Each drawer closes independently.
5. Business-day close aggregates all drawer snapshots.

Acceptance: no global `activeShift`; concurrent till sessions are supported.

### Scale D: branch call center plus own drivers

1. Call-center terminal creates order; the order is attributed to call center user/terminal.
2. Branch accepts and kitchen prepares it.
3. Dispatcher assigns a driver run.
4. On COD delivery, payment becomes `COLLECTED` with custody owner `DRIVER_RUN`; no till changes.
5. Driver returns and selects settlement cashier or safe.
6. Cash is counted by denomination and transferred to that custody destination.
7. The receiving till expected cash increases by the settled amount.

Acceptance: call-center shift has operational KPIs but no COD drawer cash merely because it created the order.

### Scale E: cashier closes while drivers are still outside

1. Cashier till closes without including unsettled driver money.
2. Driver run remains open with a custody balance.
3. Driver later settles to the next open cashier till or the safe.
4. Settlement belongs to the receiving till's period, while sale remains attributed to the original order time/business day according to policy.
5. If crossing a business-day boundary, branch close either blocks or records an authorized carry-forward receivable.

Acceptance: never reopen the old cashier shift and never report unsettled driver cash as cashier shortage.

### Scale F: online-paid or aggregator-prepaid delivery

1. Order enters branch queue already paid/authorized.
2. Driver has zero collection responsibility unless tips/extra charges are explicitly permitted.
3. Provider/aggregator balance is recorded as a settlement receivable, not physical cash.
4. Provider payout reconciliation occurs against provider batch and fees.

Acceptance: aggregator commission and payout variance are visible without contaminating drawer reports.

### Scale G: failed delivery, return, partial collection, or change issue

- Failed/returned order must reverse or preserve revenue/payment according to explicit state transition.
- Partial collection requires authorization and records customer receivable/discount/bad debt explicitly.
- Driver cash refund requires a linked custody event.
- Driver change float is an advance and must be returned or included in driver settlement.
- Redelivery creates a new delivery attempt/run link, not a duplicate commercial order.

### Scale H: centralized call center for many branches

1. Cloud call center selects/routs branch by zone, availability, capacity, and operating hours.
2. Branch Edge acknowledges the order and owns fulfillment.
3. Sales belong to fulfillment branch; call-center user/channel remains attribution metadata.
4. COD is settled at fulfillment branch.
5. Central call-center performance reports use order handling metrics, not cash custody.

### Scale I: franchise/multi-company

- No cross-company till, vault, driver, or settlement transfer.
- Shared call center may view authorized companies but every order resolves one legal company before acceptance/payment.
- Currency is immutable per payment/custody ledger; FX requires a separate explicit process.

## TODO — Phase 0: decisions and invariants

- [ ] Approve terminology: work shift, terminal session, till session, driver run, business day, vault.
- [ ] Define business-day cutoff per branch, including after-midnight trading.
- [ ] Define whether a till is exclusive per user, shareable, or configurable per branch.
- [ ] Define whether unsettled drivers block business-day close or can carry forward with approval.
- [ ] Define blind-count and variance approval thresholds per branch/currency.
- [ ] Define sales date versus settlement date policy for late COD settlement.
- [ ] Define refunds after original till/shift closure.
- [ ] Define driver advance/change-float policy.

## TODO — Phase 1: replace prototype Edge persistence

- [ ] Replace `local_edge_db.json` with a production local relational database on Ubuntu.
- [ ] Add atomic transactions, row locking, unique event constraints, and schema migrations.
- [ ] Preserve stable UUIDs and original timestamps during migration.
- [ ] Add migration/import utility for existing Edge JSON data.
- [ ] Add encrypted database credentials and least-privilege service account.
- [ ] Add concurrent-write and crash-recovery tests.

## TODO — Phase 2: local cash and shift domain

- [ ] Replace singleton `activeShift` with collections of concurrent work/till sessions.
- [ ] Add `edge_business_days`.
- [ ] Add `edge_staff_sessions` / work shifts.
- [ ] Add `edge_terminal_sessions`.
- [ ] Add `edge_tills` and `edge_till_sessions`.
- [ ] Add `edge_vaults` and immutable `edge_cash_movements`.
- [ ] Add `edge_payment_tenders` separated from orders.
- [ ] Add payment allocations for split/multi-order payments.
- [ ] Add immutable custody-ledger entries with debit/credit owners.
- [ ] Add event-sequence watermark per branch database.
- [ ] Enforce one open session per physical till unless shared mode is configured.
- [ ] Require active authorized till for direct cash collection/refund.

## TODO — Phase 3: delivery custody and settlement

- [ ] Add `edge_driver_runs` and driver-run order assignments.
- [ ] Add delivery attempts instead of overwriting one delivery status.
- [ ] Record COD collection as a payment with driver-run custody.
- [ ] Add driver advance/change-float issuance and return.
- [ ] Add full and partial driver settlement.
- [ ] Select settlement destination: open till or branch safe.
- [ ] Count settlement denominations and record discrepancies.
- [ ] Require approval/reason for partial settlement, shortage, write-off, or refund.
- [ ] Prevent settling the same delivery payment twice.
- [ ] Support handover of open driver runs between dispatchers without changing custody.

## TODO — Phase 4: closure snapshots

- [ ] Generate local X report without changing state.
- [ ] Generate immutable till Z snapshot from local facts only.
- [ ] Store totals by tender, channel, source terminal, order type, tax, discount, refund, void, and cash movement.
- [ ] Store counted denominations, variance reason, approver, cutoff sequence, and content hash.
- [ ] Add driver-run settlement report.
- [ ] Add terminal operational-close report for open/handover orders.
- [ ] Add immutable branch business-day close snapshot.
- [ ] Block/exception-handle open drawers, orders, driver custody, and failed sync according to policy.
- [ ] Never recalculate a stored Z report from mutable current data.

## TODO — Phase 5: backup after branch close

- [ ] Trigger backup only after business-day snapshot transaction commits.
- [ ] Run backup asynchronously; never hold the UI request open.
- [ ] Use a database-native consistent snapshot without broad table locks.
- [ ] Throttle CPU/disk I/O and skip duplicate backups for repeated close requests.
- [ ] Encrypt backup and manifest; include schema version, closure ID, hash, and creation time.
- [ ] Keep configurable local retention and copy to a second branch device/NAS when available.
- [ ] Upload encrypted backup after internet returns.
- [ ] Add restore verification and periodic recovery drill status.
- [ ] For 24/7 branches, support a configured safe window and online snapshot strategy.

## TODO — Phase 6: Cloud sync and reconciliation

- [ ] Define versioned events for business day, till, payment, custody transfer, driver run, and closure snapshot.
- [ ] Make every event idempotent by stable event ID and aggregate version.
- [ ] Upload local occurred-at, branch timezone, terminal, user, till, driver, and sequence number.
- [ ] Verify all events through closure watermark before marking Cloud reconciliation complete.
- [ ] Add discrepancy states: missing event, duplicate conflict, total mismatch, late event, unknown custody owner.
- [ ] Do not let Cloud mutate local closed totals; use adjustment events with approval.
- [ ] Add branch sync health and unreconciled-closure dashboard.

## TODO — Phase 7: permissions and controls

- [ ] Separate permissions for open till, close till, blind count, view expected cash, approve variance, safe drop, payout, driver settlement, reopen/adjust, and business-day close.
- [ ] Hide expected cash during blind count until submission.
- [ ] Require two-person approval above configured thresholds.
- [ ] Audit every override, reprint, refund, void, discount, drawer open, and closure action.
- [ ] Prevent a call-center-only user from collecting/settling branch cash.
- [ ] Prevent terminal scope from granting access to another branch's drawer or driver.

## TODO — Phase 8: local reports

- [ ] Cash by till session and cashier.
- [ ] Sales by source terminal/user/channel independent of collection point.
- [ ] Tender collection by collecting terminal/user/till.
- [ ] Driver custody aging and unsettled balances.
- [ ] Driver run profitability, delivery fees, COD, returns, shortages, and settlement duration.
- [ ] Safe/vault movement journal.
- [ ] Branch physical-cash position.
- [ ] Provider/aggregator receivables and payout reconciliation.
- [ ] Cross-shift settlement report showing sale shift versus cash-receipt shift.
- [ ] Exceptions: late settlements, reopened/adjusted closures, unexplained variance, and duplicate attempts.
- [ ] All reports must run from Edge local data while offline and obey local permissions.

## TODO — Phase 9: UX

- [ ] Small-shop simplified “open/close shift” flow backed by separate domain records.
- [ ] Multi-terminal till selector/login flow.
- [ ] Central cashier payment queue showing order source and fulfillment status.
- [ ] Dispatcher screen with driver-run manifest and expected COD.
- [ ] Driver settlement wizard with denomination count and order-by-order exceptions.
- [ ] Manager branch-close checklist and blockers.
- [ ] Clear custody labels: “with driver”, “received by Drawer-02”, “moved to safe”, “provider receivable”.
- [ ] Never show order creator as cash collector unless they actually collected the tender.

## Required automated scenarios

- [ ] Two cashiers sell and close concurrently with isolated drawers.
- [ ] Captain creates order; central cashier collects cash.
- [ ] Call center creates COD; driver collects; same-shift cashier settlement.
- [ ] Driver settles after original cashier closes into next cashier till.
- [ ] Driver settles directly into safe.
- [ ] Driver partial settlement with approved outstanding balance.
- [ ] Driver advance/change float issued and returned.
- [ ] Online-paid delivery with zero driver cash.
- [ ] Aggregator prepaid order and later net payout/commission reconciliation.
- [ ] Split cash/card payment and partial refund from a different till.
- [ ] Offline multi-terminal operations followed by duplicate sync replay.
- [ ] Business-day close with open drawer is blocked.
- [ ] Business-day close with unsettled driver follows configured block/carry-forward policy.
- [ ] Late event after closure creates discrepancy/adjustment, never silent total mutation.
- [ ] Backup starts after close, does not block selling in the next business day, and restores successfully.

## Current implementation gaps confirmed from code

- Edge uses one global `activeShift`; it cannot model multiple concurrent cashiers/drawers.
- Driver settlement adds a generic `FLOAT_ADJUSTMENT` to that global active shift, losing destination till and custody-transfer identity.
- COD delivery directly changes the order to paid and increments one driver balance, but does not create an immutable payment/custody ledger.
- Edge persistence is currently `local_edge_db.json`, not a production relational database.
- Cloud shift schema supports shifts, vaults, movements, and reconciliation, but does not yet carry terminal/till session, driver-run custody, business-day watermark, or closure hash required by this design.

## Definition of done

- Every unit of cash has exactly one custody owner at any time.
- Every order and payment retain independent source and collector attribution.
- Multiple terminals, cashiers, drawers, and drivers operate concurrently without shared mutable shift state.
- Any shift, drawer, driver run, or branch day can close fully offline from local facts.
- Cloud replay cannot duplicate or rewrite closed financial facts.
- Local totals reconcile order -> payment -> custody -> till/safe/provider -> closure snapshot.
- The same core model serves a single-device shop and a multi-branch chain; only policy and UI complexity change.
