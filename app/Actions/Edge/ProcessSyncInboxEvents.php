<?php

declare(strict_types=1);

namespace App\Actions\Edge;

use App\Events\EdgeCommandAvailable;
use App\Models\EdgeDevice;
use App\Models\SyncInboxEvent;
use App\Models\SyncOutboxMessage;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Webkul\RestaurantPos\Actions\AssignOrderType;
use Webkul\RestaurantPos\Actions\ProcessInventoryConsumption;
use Webkul\RestaurantPos\Actions\ProjectOrderTracking;
use Webkul\RestaurantTables\Actions\SyncTableSessionProjections;
use Webkul\Security\Models\User;
use Webkul\Shifts\Actions\CalculateExpectedCashAction;
use Webkul\Shifts\Models\Shift;
use Webkul\Shifts\Models\Vault;
use Webkul\Timesheet\Services\RecordAttendance;

class ProcessSyncInboxEvents
{
    /**
     * Process an incoming sync event and apply its business effects idempotently
     */
    public function process(array $event, ?EdgeDevice $device = null): void
    {
        DB::transaction(fn () => $this->apply($event, $device), 3);
    }

    private function apply(array $event, ?EdgeDevice $device): void
    {
        if (isset($event['event_id']) && SyncInboxEvent::query()
            ->where('event_id', $event['event_id'])->lockForUpdate()->first()?->status === 'applied') {
            return;
        }

        $eventType = $event['event_type'] ?? '';
        $payload = $event['payload'] ?? [];
        $payload['occurred_at'] ??= $event['occurred_at'] ?? null;
        $eventId = $event['event_id'] ?? null;

        if (in_array($eventType, ['attendance.entered', 'attendance.exited'], true)) {
            app(RecordAttendance::class)->apply($device, $event);
        }

        // 1. Process Order Type Assignment for Restaurant POS
        if (! empty($payload['order_number'])
            && ($eventType === 'sale_order.created' || isset($payload['order_type']) || isset($payload['order_type_id']))) {
            if ($eventType === 'sale_order.created') {
                $payload['source_created_at'] ??= $event['occurred_at'] ?? null;
            }
            $this->processOrderTypeAssignment($payload, $device);
        }

        // 2. Process ERP Accounting Posting (E10)
        if (in_array($eventType, ['sale_order.created', 'sale_order.paid', 'sale_order.partial_payment_recorded', 'sale_order.refunded'], true)) {
            $this->processAccountingPosting($eventType, $payload, $device);
        }
        if ($eventType === 'sale_order.paid' && strtoupper((string) ($payload['order_type'] ?? '')) === 'DELIVERY'
            && ($payload['payment_custody'] ?? null) === 'DRIVER') {
            $this->markQrDeliveryCollected($payload, $device);
        }

        // 3. Process Shift & Cash Control Events (Epic E11)
        if (str_starts_with($eventType, 'shift.')) {
            $this->processShiftEvent($eventType, $payload, $device);
        }

        // 4. Process Inventory & Recipe Auto-Consumption (Epic E15)
        if (in_array($eventType, ['sale_order.created', 'sale_order.paid', 'sale_order.refunded'], true)) {
            $this->processInventoryConsumption($eventType, $payload, $device);
        }

        // 5. Process Waste Logging (Epic E15.6)
        if ($eventType === 'inventory.waste_logged') {
            $this->processWasteEvent($payload, $device);
        }

        if (str_starts_with($eventType, 'table_session.')) {
            $this->processTableSession($event, $payload, $device);
        }

        if ($eventType === 'waitlist.entry_upserted') {
            $this->processWaitlistEntry($event, $payload, $device);
        }

        if (in_array($eventType, ['qr_order.accepted', 'qr_order.rejected'], true)) {
            $this->processQrOrderIntent($eventType, $event, $payload, $device);
        }

        if (in_array($eventType, ['scheduled_order.accepted', 'scheduled_order.rejected'], true)) {
            $this->processScheduledOrder($eventType, $event, $payload, $device);
        }

        if ($eventType === 'cloud_command.acknowledged') {
            $this->processCloudCommandAcknowledgement($event, $payload, $device);
        }

        if ($eventType === 'device.printer_failed' && $device !== null) {
            app(RecordPrinterFailure::class)->execute($device, $payload);
        }

        if (in_array($eventType, ['delivery_order.accepted', 'delivery_order.rejected'], true)) {
            $this->processDeliveryOrder($eventType, $event, $payload, $device);
        }

        if ($device !== null && in_array($eventType, ['delivery_run.dispatched', 'delivery_run.order_delivered'], true)) {
            app(ProjectEdgeDeliveryRun::class)->execute($device, $event);
        }

        if ($device !== null && in_array($eventType, ['sale_order.created', 'sale_order.status_changed'], true)) {
            app(ProjectOrderTracking::class)->execute($event, $device);
        }

        // Mark the inbox event as applied
        if ($eventId) {
            SyncInboxEvent::query()
                ->where('event_id', $eventId)
                ->update([
                    'status'     => 'applied',
                    'applied_at' => now(),
                    'error'      => null,
                ]);
        }
    }

    private function processCloudCommandAcknowledgement(array $event, array $payload, ?EdgeDevice $device): void
    {
        if ($device === null || ! Schema::hasTable('sync_outbox_messages')) {
            return;
        }

        $messageId = $payload['message_id'] ?? $event['aggregate_id'] ?? null;
        if (! is_string($messageId) || ! Str::isUuid($messageId)) {
            return;
        }

        $message = SyncOutboxMessage::query()
            ->where('message_id', $messageId)
            ->where(function ($query) use ($device): void {
                $query->whereNull('target_edge_device_id')
                    ->orWhere('target_edge_device_id', $device->getKey());
            })
            ->lockForUpdate()->first();

        if ($message === null || ! in_array($message->status, ['pending', 'dispatched'], true)) {
            return;
        }
        if ($message->command_type === 'delivery.external_order.withdraw') {
            $this->finishDeliveryWithdrawal($message, $payload, $device);

            return;
        }
        if ($message->command_type === 'delivery.external_order.created'
            && ((int) $message->target_edge_device_id !== (int) $device->getKey()
                || (isset($message->payload['company_id']) && (int) $message->payload['company_id'] !== (int) $device->company_id))) {
            return;
        }

        $message->forceFill(['status' => 'acked', 'acked_at' => now(), 'last_error' => null])->save();

        $externalOrderId = $message->payload['external_order_id'] ?? null;
        if ($message->command_type === 'delivery.external_order.created'
            && is_numeric($externalOrderId)
            && Schema::hasTable('delivery_external_orders')) {
            DB::table('delivery_external_orders')
                ->where('id', (int) $externalOrderId)
                ->whereIn('status', ['pending_edge', 'queued_offline', 'dispatched'])
                ->update(['status' => 'delivered_to_edge', 'acknowledged_at' => now(), 'updated_at' => now()]);
        }
    }

    private function finishDeliveryWithdrawal(SyncOutboxMessage $withdrawal, array $payload, EdgeDevice $device): void
    {
        if ($device->company_id === null || (int) $withdrawal->target_edge_device_id !== (int) $device->getKey()) {
            return;
        }
        $original = SyncOutboxMessage::query()->where('message_id', $withdrawal->payload['original_command_id'])
            ->where('target_edge_device_id', $device->getKey())->where('command_type', 'delivery.external_order.created')
            ->lockForUpdate()->first();
        $order = $original ? DB::table('delivery_external_orders as orders')
            ->join('delivery_channels as channels', 'channels.id', '=', 'orders.channel_id')
            ->where('orders.id', $original->payload['external_order_id'])
            ->lockForUpdate()->first(['orders.id', 'orders.status', 'channels.company_id']) : null;
        $nextCompanyId = (int) ($withdrawal->payload['next_company_id'] ?? $device->company_id);
        $replacement = EdgeDevice::query()->where('company_id', $nextCompanyId)->where('type', 'server')
            ->find($withdrawal->payload['next_device_id']);
        if (($payload['withdrawn'] ?? false) !== true || ! $original || ! $order || ! $replacement?->isUsable()
            || (int) ($original->payload['company_id'] ?? $order->company_id) !== (int) $device->company_id
            || ! in_array($order->status, ['pending_edge', 'queued_offline', 'delivered_to_edge'], true)) {
            $withdrawal->update(['status' => 'acked', 'acked_at' => now(), 'last_error' => 'Delivery withdrawal could not be applied']);

            return;
        }

        $original->update(['status' => 'cancelled']);
        $next = SyncOutboxMessage::query()->create([
            'target_edge_device_id' => $replacement->getKey(),
            'command_type'          => $original->command_type,
            'schema_version'        => $original->schema_version,
            'payload'               => array_replace($original->payload, [
                'company_id' => $nextCompanyId,
                'order'      => $withdrawal->payload['next_order'] ?? $original->payload['order'],
            ]),
            'status'                => 'pending',
        ]);
        DB::table('delivery_external_orders')->where('id', $order->id)->update([
            'status'          => $replacement->isOnline() ? 'pending_edge' : 'queued_offline',
            'acknowledged_at' => null,
            'updated_at'      => now(),
        ]);
        $withdrawal->update(['status' => 'acked', 'acked_at' => now(), 'last_error' => null]);
        DB::afterCommit(fn () => EdgeCommandAvailable::dispatch($replacement->public_id, $next->message_id));
    }

    private function processWaitlistEntry(array $event, array $payload, ?EdgeDevice $device): void
    {
        if ($device?->company_id === null || ! Schema::hasTable('restaurant_waitlist_entries')) {
            return;
        }

        $publicId = $payload['id'] ?? $event['aggregate_id'] ?? null;
        if (! is_string($publicId) || ! Str::isUuid($publicId)) {
            return;
        }

        $incomingVersion = max(1, (int) ($payload['version'] ?? $event['aggregate_version'] ?? 1));
        $existing = DB::table('restaurant_waitlist_entries')
            ->where('public_id', $publicId)
            ->lockForUpdate()
            ->first(['company_id', 'version']);

        if ($existing && ((int) $existing->company_id !== (int) $device->company_id || (int) $existing->version >= $incomingVersion)) {
            return;
        }

        $status = strtolower((string) ($payload['status'] ?? 'waiting'));
        if (! in_array($status, ['waiting', 'notified', 'seated', 'cancelled', 'no_show'], true)) {
            return;
        }

        $tableId = filter_var($payload['table_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: null;
        if ($tableId !== null && ! DB::table('restaurant_tables as tables')
            ->join('restaurant_floors as floors', 'floors.id', '=', 'tables.floor_id')
            ->where('tables.id', $tableId)
            ->where('floors.company_id', $device->company_id)
            ->exists()) {
            $tableId = null;
        }

        $requestedAt = Carbon::parse($payload['requested_at'] ?? $event['occurred_at'] ?? now())->utc()->toDateTimeString();
        $updatedAt = Carbon::parse($payload['updated_at'] ?? $event['occurred_at'] ?? now())->utc()->toDateTimeString();
        DB::table('restaurant_waitlist_entries')->updateOrInsert(
            ['public_id' => $publicId],
            [
                'company_id'                => $device->company_id,
                'table_id'                  => $tableId,
                'guest_name'                => mb_substr((string) ($payload['guest_name'] ?? ''), 0, 255),
                'guest_phone'               => filled($payload['guest_phone'] ?? null) ? mb_substr((string) $payload['guest_phone'], 0, 50) : null,
                'party_size'                => max(1, (int) ($payload['party_size'] ?? 1)),
                'requested_at'              => $requestedAt,
                'estimated_wait_minutes'    => isset($payload['estimated_wait_minutes']) ? max(0, (int) $payload['estimated_wait_minutes']) : null,
                'status'                    => $status,
                'notes'                     => filled($payload['notes'] ?? null) ? (string) $payload['notes'] : null,
                'version'                   => $incomingVersion,
                'notified_at'               => $status === 'notified' ? $updatedAt : null,
                'seated_at'                 => $status === 'seated' ? $updatedAt : null,
                'cancelled_at'              => in_array($status, ['cancelled', 'no_show'], true) ? $updatedAt : null,
                'created_at'                => $requestedAt,
                'updated_at'                => $updatedAt,
            ],
        );
    }

    private function processDeliveryOrder(string $eventType, array $event, array $payload, ?EdgeDevice $device): void
    {
        if ($device?->company_id === null || ! Schema::hasTable('sync_outbox_messages')
            || ! Schema::hasTable('delivery_external_orders') || ! Schema::hasTable('delivery_channels')) {
            return;
        }

        $externalOrderId = $payload['external_order_id'] ?? $event['aggregate_id'] ?? null;
        if ((! is_int($externalOrderId) && ! (is_string($externalOrderId) && ctype_digit($externalOrderId))) || (int) $externalOrderId < 1) {
            return;
        }

        $command = SyncOutboxMessage::query()->where('command_type', 'delivery.external_order.created')
            ->where('payload->external_order_id', (int) $externalOrderId)
            ->where('target_edge_device_id', $device->getKey())
            ->whereIn('status', ['dispatched', 'acked'])
            ->where('attempts', '>', 0)
            ->lockForUpdate()->first();
        if (! $command || (isset($payload['command_id']) && $payload['command_id'] !== $command->message_id)) {
            return;
        }

        $accepted = $eventType === 'delivery_order.accepted';
        $edgeOrderId = $payload['edge_order_id'] ?? null;
        if ($accepted && (! is_string($edgeOrderId) || ! Str::isUuid($edgeOrderId))) {
            return;
        }

        $order = DB::table('delivery_external_orders as orders')
            ->join('delivery_channels as channels', 'channels.id', '=', 'orders.channel_id')
            ->where('orders.id', (int) $externalOrderId)
            ->lockForUpdate()
            ->first(['orders.id', 'orders.status', 'channels.company_id']);

        if ($order === null || (int) ($command->payload['company_id'] ?? $order->company_id) !== (int) $device->company_id
            || in_array($order->status, ['accepted', 'rejected'], true)) {
            return;
        }

        DB::table('delivery_external_orders')->where('id', $order->id)->update([
            'status'          => $accepted ? 'accepted' : 'rejected',
            'edge_order_id'   => $accepted ? $edgeOrderId : null,
            'mapping_errors'  => $eventType === 'delivery_order.rejected'
                ? json_encode(['rejection_reason' => $payload['rejection_reason'] ?? null], JSON_THROW_ON_ERROR)
                : null,
            'acknowledged_at' => now(),
            'updated_at'      => now(),
        ]);
        if ($command->status !== 'acked') {
            $command->update(['status' => 'acked', 'acked_at' => now(), 'last_error' => null]);
        }
    }

    private function markQrDeliveryCollected(array $payload, ?EdgeDevice $device): void
    {
        $orderId = $payload['order_uuid'] ?? null;
        $checkout = $payload['checkout_request_id'] ?? null;
        if ($device?->company_id === null || ! is_string($orderId) || ! Str::isUuid($orderId)
            || ! is_string($checkout) || ! str_starts_with($checkout, 'cloud:')
            || ! Str::isUuid(substr($checkout, 6)) || ! Schema::hasTable('qr_ordering_order_intents')) {
            return;
        }

        $intentId = DB::table('qr_ordering_order_intents as intents')
            ->join('qr_ordering_channels as channels', 'channels.id', '=', 'intents.channel_id')
            ->join('restaurant_pos_profiles as profiles', 'profiles.id', '=', 'channels.profile_id')
            ->where('profiles.company_id', $device->company_id)
            ->where('intents.public_id', substr($checkout, 6))
            ->where('intents.edge_order_id', $orderId)
            ->where('intents.status', 'accepted')->where('intents.payment_method', 'cod')
            ->where('intents.payment_status', 'unpaid')
            ->lockForUpdate()->value('intents.id');
        if ($intentId !== null) {
            DB::table('qr_ordering_order_intents')->where('id', $intentId)->update([
                'payment_status' => 'paid',
                'paid_at'        => now(),
                'updated_at'     => now(),
            ]);
        }
    }

    private function processScheduledOrder(string $eventType, array $event, array $payload, ?EdgeDevice $device): void
    {
        if (! Schema::hasTable('restaurant_pos_scheduled_orders')) {
            return;
        }

        $publicId = $payload['scheduled_order_id'] ?? $event['aggregate_id'] ?? null;
        if (! is_string($publicId) || ! Str::isUuid($publicId)) {
            return;
        }

        $order = DB::table('restaurant_pos_scheduled_orders')
            ->where('public_id', $publicId)
            ->when($device?->company_id !== null, fn ($query) => $query->where('company_id', $device->company_id))
            ->lockForUpdate()
            ->first(['id', 'version', 'status', 'source_channel', 'payload']);

        $incomingVersion = (int) ($event['aggregate_version'] ?? 1);
        if (! $order || ! in_array($order->status, ['scheduled', 'released'], true) || (int) $order->version >= $incomingVersion) {
            return;
        }

        $accepted = $eventType === 'scheduled_order.accepted';
        $quote = json_decode($order->payload, true, flags: JSON_THROW_ON_ERROR);
        $qrIntentId = $order->source_channel === 'online_qr' ? ($quote['qr_intent_public_id'] ?? null) : null;
        if ($qrIntentId && $accepted && ($payload['payment_status'] ?? null) !== 'paid') {
            throw new \InvalidArgumentException('A scheduled QR takeaway requires confirmed payment.');
        }
        DB::table('restaurant_pos_scheduled_orders')->where('id', $order->id)->update([
            'status'           => $accepted ? 'accepted' : 'rejected',
            'edge_order_id'    => $eventType === 'scheduled_order.accepted' ? ($payload['edge_order_id'] ?? null) : null,
            'rejection_reason' => $payload['rejection_reason'] ?? null,
            'version'          => $incomingVersion,
            'acknowledged_at'  => now(),
            'updated_at'       => now(),
        ]);

        if ($qrIntentId) {
            $this->processQrOrderIntent($accepted ? 'qr_order.accepted' : 'qr_order.rejected', $event, [
                ...$payload,
                'intent_id' => $qrIntentId,
            ], $device);
        }
    }

    private function processQrOrderIntent(string $eventType, array $event, array $payload, ?EdgeDevice $device): void
    {
        if (! Schema::hasTable('qr_ordering_order_intents') || ! Schema::hasTable('qr_ordering_channels')) {
            return;
        }

        $intentId = $payload['intent_id'] ?? $event['aggregate_id'] ?? null;
        if (! is_string($intentId) || $intentId === '') {
            return;
        }

        $intent = DB::table('qr_ordering_order_intents as intents')
            ->join('qr_ordering_channels as channels', 'channels.id', '=', 'intents.channel_id')
            ->join('restaurant_pos_profiles as profiles', 'profiles.id', '=', 'channels.profile_id')
            ->where('intents.public_id', $intentId)
            ->when($device?->company_id !== null, fn ($query) => $query->where('profiles.company_id', $device->company_id))
            ->select('intents.id', 'intents.version', 'intents.status', 'intents.payment_status', 'intents.payment_method', 'intents.paid_at')
            ->lockForUpdate()
            ->first();

        $acceptableStatuses = ($event['aggregate_type'] ?? null) === 'scheduled_order' ? ['scheduled'] : ['awaiting_payment', 'pending_edge'];
        if (! $intent || ! in_array($intent->status, $acceptableStatuses, true)) {
            return;
        }

        $incomingVersion = (int) ($event['aggregate_version'] ?? 1);
        if ((int) $intent->version >= $incomingVersion) {
            return;
        }

        $paymentConfirmed = $intent->payment_status === 'paid'
            || ($eventType === 'qr_order.accepted' && ($payload['payment_status'] ?? null) === 'paid');

        DB::table('qr_ordering_order_intents')->where('id', $intent->id)->update([
            'status'            => $eventType === 'qr_order.accepted' ? 'accepted' : 'rejected',
            'payment_status'    => $paymentConfirmed ? 'paid' : $intent->payment_status,
            'payment_method'    => $intent->payment_method ?? ($paymentConfirmed ? ($payload['payment_method'] ?? null) : null),
            'edge_order_id'     => $payload['edge_order_id'] ?? null,
            'rejection_reason'  => $payload['rejection_reason'] ?? null,
            'version'           => $incomingVersion,
            'paid_at'           => $intent->paid_at ?? ($paymentConfirmed ? now() : null),
            'acknowledged_at'   => now(),
            'updated_at'        => now(),
        ]);
    }

    /**
     * Assign order type in restaurant_pos_order_type_assignments
     */
    private function processOrderTypeAssignment(array $payload, ?EdgeDevice $device): void
    {
        if (! Schema::hasTable('restaurant_pos_order_types') || ! Schema::hasTable('restaurant_pos_order_type_assignments')) {
            return;
        }

        $orderNumber = $payload['order_number'] ?? null;
        if (! $orderNumber) {
            return;
        }

        $orderTypeCode = $payload['order_type'] ?? 'takeaway';
        $orderTypeId = $payload['order_type_id'] ?? null;

        $assignmentData = [
            'order_number'       => $orderNumber,
            'display_number'     => $payload['display_number'] ?? null,
            'shift_public_id'    => $payload['shift_id'] ?? null,
            'shift_number'       => $payload['shift_number'] ?? null,
            'source_code'        => $payload['source_code'] ?? null,
            'shift_sequence'     => $payload['shift_sequence'] ?? null,
            'order_uuid'         => $payload['order_uuid'] ?? null,
            'order_type_code'    => is_string($orderTypeCode) ? $orderTypeCode : null,
            'order_type_id'      => is_numeric($orderTypeId) ? (int) $orderTypeId : null,
            'company_id'         => $device?->company_id,
            'edge_device_id'     => $device?->getKey(),
            'terminal_public_id' => $payload['terminal_id'] ?? $payload['terminal_public_id'] ?? null,
            'terminal_code'      => $payload['terminal_code'] ?? null,
            'terminal_name'      => $payload['terminal_name'] ?? null,
            'user_id'            => $payload['user_id'] ?? $payload['created_by_user_id'] ?? null,
            'user_name'          => $payload['user_name'] ?? $payload['created_by_user_name'] ?? null,
            'source_created_at'  => $payload['source_created_at'] ?? $payload['created_at'] ?? null,
            'table_id'           => $payload['table_id'] ?? null,
            'table_name'         => $payload['table_name'] ?? null,
            'covers_count'       => $payload['covers_count'] ?? null,
            'guest_name'         => $payload['customer_name'] ?? $payload['guest_name'] ?? null,
            'notes'              => $payload['notes'] ?? null,
            'metadata'           => array_filter([
                'subtotal'       => $payload['subtotal'] ?? null,
                'tax_amount'     => $payload['tax_amount'] ?? null,
                'discount_total' => $payload['discount_total'] ?? $payload['discount'] ?? null,
                'total'          => $payload['total'] ?? $payload['grand_total'] ?? null,
                'delivery_fee'   => $payload['delivery_fee'] ?? null,
                'order_status'   => $payload['order_status'] ?? $payload['status'] ?? null,
                'payment_status' => $payload['payment_status'] ?? null,
                'payment_method' => $payload['payment_method'] ?? null,
                'items_count'    => isset($payload['items']) ? count($payload['items']) : null,
                'items'          => $payload['items'] ?? null,
            ], static fn (mixed $value): bool => $value !== null),
            'merge_metadata'     => true,
        ];

        if (isset($payload['source_channel']) || isset($payload['channel'])) {
            $assignmentData['source_channel'] = $payload['source_channel'] ?? $payload['channel'];
        }

        app(AssignOrderType::class)->execute($assignmentData);
    }

    /**
     * Post order financial transaction to ERP General Ledger (Epic E10)
     * Guaranteeing full idempotency (replaying 10 times results in 1 entry)
     */
    private function processAccountingPosting(string $eventType, array $payload, ?EdgeDevice $device): void
    {
        if (! Schema::hasTable('accounts_account_moves')) {
            return;
        }

        $orderNumber = $payload['order_number'] ?? null;
        if (! $orderNumber) {
            return;
        }

        $reference = 'POS-'.$orderNumber;
        $totalAmount = round((float) ($payload['total'] ?? $payload['grand_total'] ?? 0), 4);
        $taxAmount = round((float) ($payload['tax_amount'] ?? 0), 4);
        $untaxedAmount = round($totalAmount - $taxAmount, 4);
        $paymentStatus = strtoupper((string) ($payload['payment_status'] ?? match ($eventType) {
            'sale_order.paid' => 'PAID',
            default           => 'UNPAID',
        }));
        $companyId = $device?->company_id ?? DB::table('companies')->orderBy('id')->value('id');
        $company = DB::table('companies')->where('id', $companyId)->lockForUpdate()->first();

        if (! $company || $company->currency_id === null) {
            throw new \UnexpectedValueException('The Edge sale requires a company with a base currency.');
        }

        $currencyId = $company->currency_id;
        $companyMoves = DB::table('accounts_account_moves')->where('company_id', $companyId);
        $existingMove = (clone $companyMoves)->where('reference', $reference)->lockForUpdate()->first();
        $accountingSettings = $device?->metadata['erp_accounting'] ?? [];
        $usesErp = $existingMove?->invoice_origin === 'Edge ERP'
            || ($existingMove === null && is_array($accountingSettings) && ($accountingSettings['enabled'] ?? false) === true);

        if ($usesErp) {
            app(PostEdgeSaleToAccounts::class)->execute(
                $eventType, $payload, $reference, $this->businessDate($payload),
                (int) $companyId, (int) $currencyId, is_array($accountingSettings) ? $accountingSettings : [],
            );

            return;
        }

        if ($eventType === 'sale_order.partial_payment_recorded') {
            return;
        }

        if ($eventType === 'sale_order.refunded') {
            $refundRef = 'REFUND-'.$reference;
            $existingRefund = (clone $companyMoves)
                ->where('reference', $refundRef)
                ->first();

            if (! $existingRefund && $existingMove) {
                $refundData = [
                    'name'              => $refundRef,
                    'reference'         => $refundRef,
                    'move_type'         => 'out_refund',
                    'reversed_entry_id' => $existingMove->id,
                    'state'             => 'posted',
                    'payment_state'     => 'paid',
                    'amount_untaxed'    => abs((float) ($existingMove->amount_untaxed ?? $untaxedAmount)),
                    'amount_tax'        => abs((float) ($existingMove->amount_tax ?? $taxAmount)),
                    'amount_total'      => abs((float) ($existingMove->amount_total ?? $totalAmount)),
                    'date'              => $this->businessDate($payload),
                    'created_at'        => now(),
                    'updated_at'        => now(),
                ];

                if (Schema::hasColumn('accounts_account_moves', 'company_id')) {
                    $refundData['company_id'] = $companyId;
                }

                if (Schema::hasColumn('accounts_account_moves', 'currency_id')) {
                    $refundData['currency_id'] = $currencyId;
                }

                DB::table('accounts_account_moves')->insert($refundData);
                DB::table('accounts_account_moves')
                    ->where('id', $existingMove->id)
                    ->update(['payment_state' => 'reversed', 'updated_at' => now()]);
            }

            return;
        }

        if ($existingMove && $eventType === 'sale_order.paid') {
            if ($existingMove->payment_state === 'reversed') {
                throw new \UnexpectedValueException('The source invoice was already reversed.');
            }

            if ($totalAmount > 0 && abs((float) $existingMove->amount_total - $totalAmount) >= 0.01) {
                throw new \UnexpectedValueException('The Edge payment total differs from its posted invoice.');
            }

            DB::table('accounts_account_moves')
                ->where('id', $existingMove->id)
                ->update([
                    'payment_state' => 'paid',
                    'updated_at'    => now(),
                ]);

            return;
        }

        // For sale_order.created or sale_order.paid
        if (! $existingMove && $totalAmount > 0) {
            if ($taxAmount < 0 || $untaxedAmount < 0) {
                throw new \UnexpectedValueException('The Edge sale has invalid tax totals.');
            }

            $moveData = [
                'name'           => $reference,
                'reference'      => $reference,
                'move_type'      => 'out_invoice',
                'state'          => 'posted',
                'payment_state'  => $paymentStatus === 'PAID' ? 'paid' : 'not_paid',
                'amount_untaxed' => $untaxedAmount,
                'amount_tax'     => $taxAmount,
                'amount_total'   => $totalAmount,
                'date'           => $this->businessDate($payload),
                'created_at'     => now(),
                'updated_at'     => now(),
            ];

            if (Schema::hasColumn('accounts_account_moves', 'company_id')) {
                $moveData['company_id'] = $companyId;
            }

            if (Schema::hasColumn('accounts_account_moves', 'currency_id')) {
                $moveData['currency_id'] = $currencyId;
            }

            $moveId = DB::table('accounts_account_moves')->insertGetId($moveData);

            // If move lines table exists, post debit/credit lines
            if (Schema::hasTable('accounts_account_move_lines')) {
                // Debit: Cash / Bank (Asset)
                DB::table('accounts_account_move_lines')->insert([
                    'move_id'    => $moveId,
                    'company_id' => $companyId,
                    'currency_id'=> $currencyId,
                    'name'       => 'تحصيل مبيعات نقطة البيع '.$orderNumber,
                    'debit'      => $totalAmount,
                    'credit'     => 0,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                // Credit: Sales Revenue
                DB::table('accounts_account_move_lines')->insert([
                    'move_id'    => $moveId,
                    'company_id' => $companyId,
                    'currency_id'=> $currencyId,
                    'name'       => 'إيراد مبيعات '.$orderNumber,
                    'debit'      => 0,
                    'credit'     => $untaxedAmount,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                // Credit: Sales Tax Payable (if tax > 0)
                if ($taxAmount > 0) {
                    DB::table('accounts_account_move_lines')->insert([
                        'move_id'    => $moveId,
                        'company_id' => $companyId,
                        'currency_id'=> $currencyId,
                        'name'       => 'ضريبة قيمة مضافة '.$orderNumber,
                        'debit'      => 0,
                        'credit'     => $taxAmount,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }
    }

    private function businessDate(array $payload): string
    {
        return Carbon::parse(
            $payload['paid_at']
                ?? $payload['refunded_at']
                ?? $payload['source_created_at']
                ?? $payload['occurred_at']
                ?? now(),
        )->setTimezone(config('app.timezone', 'Africa/Cairo'))->toDateString();
    }

    /**
     * Process Shift and Cash Control events from Edge into tenant ERP (Epic E11)
     */
    private function processShiftEvent(string $eventType, array $payload, ?EdgeDevice $device = null): void
    {
        if (! Schema::hasTable('shifts')) {
            return;
        }

        $shiftNumber = $payload['shift_number'] ?? null;
        if (! $shiftNumber) {
            return;
        }

        $shiftQuery = DB::table('shifts')->where('shift_number', $shiftNumber)
            ->when($device?->company_id !== null, fn ($query) => $query->where('company_id', $device->company_id));
        $shift = $shiftQuery->lockForUpdate()->first();
        $userId = $this->resolveShiftOperator($payload, $device, isset($shift->user_id) ? (int) $shift->user_id : null);

        if ($eventType === 'shift.opened') {
            if (! $shift) {
                $vaultId = $this->resolveShiftVault($payload, $device);
                DB::table('shifts')->insert([
                    'public_id'     => $payload['shift_id'] ?? (string) Str::uuid(),
                    'company_id'    => $device?->company_id,
                    'shift_number'  => $shiftNumber,
                    'user_id'       => $userId,
                    'vault_id'      => $vaultId,
                    'opening_float' => $payload['opening_float'] ?? 0,
                    'status'        => 'OPEN',
                    'opened_at'     => $payload['opened_at'] ?? now(),
                    'notes'         => 'وردية مسجلة من Edge بواسطة '.($payload['cashier_name'] ?? 'الكاشير'),
                    'created_at'    => now(),
                    'updated_at'    => now(),
                ]);
            }
        } elseif ($eventType === 'shift.cash_movement') {
            if (($payload['type'] ?? null) === 'DELIVERY_CASH_IN' && $shift === null) {
                throw new \UnexpectedValueException('The remittance drawer shift has not been opened.');
            }
            if ($shift && Schema::hasTable('cash_movements')) {
                $publicId = Str::isUuid((string) ($payload['movement_id'] ?? '')) ? $payload['movement_id'] : (string) Str::uuid();
                $existing = DB::table('cash_movements')->where('public_id', $publicId)->first();
                if ($existing !== null && ((int) $existing->shift_id !== (int) $shift->id
                    || $existing->type !== ($payload['type'] ?? 'SAFE_DROP')
                    || round((float) $existing->amount, 4) !== round((float) ($payload['amount'] ?? 0), 4))) {
                    throw new \UnexpectedValueException('The movement identifier already belongs to a different operation.');
                }
                $movementId = $existing?->id ?? DB::table('cash_movements')->insertGetId([
                    'public_id'   => $publicId,
                    'company_id'  => $device?->company_id,
                    'shift_id'    => $shift->id,
                    'vault_id'    => $shift->vault_id,
                    'user_id'     => $userId,
                    'type'        => $payload['type'] ?? 'SAFE_DROP',
                    'amount'      => $payload['amount'] ?? 0,
                    'description' => (string) ($payload['reason'] ?? '')
                        .(isset($payload['driver_id']) ? ' [driver:'.$payload['driver_id'].']' : ''),
                    'created_at'  => $payload['created_at'] ?? now(),
                    'updated_at'  => now(),
                ]);
                if ($device !== null && ($payload['type'] ?? null) === 'DELIVERY_CASH_IN'
                    && ! empty($payload['delivery_run_allocations'])) {
                    app(ProjectEdgeDeliveryRun::class)->remit($device, (int) $movementId, $payload);
                    app(PostDeliveryRemittanceToAccounts::class)->execute(
                        $device, (int) $movementId, $payload, $this->businessDate($payload),
                    );
                }
            }
        } elseif ($eventType === 'shift.closed') {
            if ($shift && $shift->status !== 'CLOSED') {
                DB::table('shifts')->where('id', $shift->id)->update([
                    'status'            => 'CLOSED',
                    'closed_at'         => $payload['closed_at'] ?? now(),
                    'closed_by_user_id' => $userId,
                    'updated_at'        => now(),
                ]);

                if (Schema::hasTable('shift_reconciliations')) {
                    $sales = SyncInboxEvent::query()
                        ->where('source_edge_device_id', $device?->id)
                        ->whereIn('event_type', ['sale_order.created', 'sale_order.paid', 'sale_order.partial_payment_recorded'])
                        ->where('status', 'applied')
                        ->where('payload->shift_number', $shiftNumber)
                        ->orderByDesc('aggregate_version')
                        ->get()
                        ->unique('aggregate_id');
                    $paidSales = $sales->filter(
                        fn (SyncInboxEvent $event): bool => strtoupper((string) ($event->payload['payment_status'] ?? '')) === 'PAID',
                    );
                    $tenders = $sales->flatMap(function (SyncInboxEvent $event): array {
                        $sale = $event->payload;

                        return ($sale['payments'] ?? []) ?: [[
                            'method' => $sale['payment_method'] ?? '',
                            'amount' => $sale['paid_amount'] ?? 0,
                        ]];
                    })->groupBy(fn (array $payment): string => strtoupper((string) ($payment['method'] ?? '')));
                    $cashSales = (float) $tenders->get('CASH', collect())
                        ->reject(fn (array $payment): bool => ($payment['custody'] ?? null) === 'DRIVER')->sum('amount');
                    $cardSales = (float) $tenders->get('CARD', collect())->sum('amount');
                    $otherSales = (float) $tenders->except(['CASH', 'CARD'])->sum(fn ($payments): float => (float) $payments->sum('amount'));
                    $refunds = SyncInboxEvent::query()
                        ->where('source_edge_device_id', $device?->id)
                        ->where('event_type', 'sale_order.refunded')
                        ->where('status', 'applied')
                        ->where('payload->shift_number', $shiftNumber)
                        ->orderByDesc('aggregate_version')->get()->unique('aggregate_id');
                    $cashRefunds = $refunds->sum(fn (SyncInboxEvent $refund): float => collect($refund->payload['refunded_payments'] ?? [])
                        ->filter(fn (array $payment): bool => strtoupper((string) ($payment['method'] ?? '')) === 'CASH')
                        ->sum('amount'));
                    $cashSummary = app(CalculateExpectedCashAction::class)->execute(
                        Shift::query()->findOrFail($shift->id), $cashSales, $cashRefunds,
                    );
                    $actualCash = (float) ($payload['actual_cash'] ?? 0);
                    $reportedExpectedCash = isset($payload['expected_cash']) ? (float) $payload['expected_cash'] : null;
                    $hasDiscrepancy = $reportedExpectedCash !== null
                        && abs($reportedExpectedCash - $cashSummary['expected_cash']) >= 0.01;

                    DB::table('shift_reconciliations')->updateOrInsert(
                        ['shift_id' => $shift->id],
                        [
                            'opening_float'           => $shift->opening_float,
                            'cash_sales_total'        => $cashSales,
                            'cash_returns_total'      => $cashRefunds,
                            'cash_in_total'           => $cashSummary['cash_in'],
                            'cash_out_total'          => $cashSummary['cash_out'],
                            'card_sales_total'        => $cardSales,
                            'other_sales_total'       => $otherSales,
                            'gross_sales_total'       => $paidSales->sum('payload.total'),
                            'net_sales_total'         => $paidSales->sum('payload.total') - $paidSales->sum('payload.tax_amount'),
                            'total_tax_collected'     => $paidSales->sum('payload.tax_amount'),
                            'total_discounts_given'   => $paidSales->sum('payload.discount_amount'),
                            'total_orders_count'      => $paidSales->count(),
                            'expected_cash_in_drawer' => $cashSummary['expected_cash'],
                            'actual_counted_cash'     => $actualCash,
                            'cash_variance'           => round($actualCash - $cashSummary['expected_cash'], 4),
                            'variance_reason'         => $hasDiscrepancy
                                ? json_encode([
                                    'reason'              => 'edge_cloud_expected_cash_mismatch',
                                    'edge_expected_cash'  => $reportedExpectedCash,
                                    'cloud_expected_cash' => $cashSummary['expected_cash'],
                                ], JSON_THROW_ON_ERROR)
                                : null,
                            'created_at'              => now(),
                            'updated_at'              => now(),
                        ]
                    );
                }
            }
        }
    }

    /**
     * Process recipe deductions and inventory movements for order events (Epic E15)
     */
    private function resolveShiftVault(array $payload, ?EdgeDevice $device): int
    {
        $companyId = $device?->company_id;
        $terminalId = $payload['terminal_id'] ?? null;
        $terminal = null;
        if ($terminalId !== null) {
            $terminal = DB::table('restaurant_pos_terminals')
                ->where('public_id', $terminalId)
                ->where('company_id', $companyId)
                ->where(fn ($query) => $query->whereNull('edge_device_id')->orWhere('edge_device_id', $device?->id))
                ->first();
            if ($terminal === null) {
                throw new \UnexpectedValueException('The shift terminal does not belong to the device company.');
            }
        }

        if ($companyId !== null) {
            DB::table('companies')->where('id', $companyId)->lockForUpdate()->first();
        }
        $code = $terminal === null ? 'CDR-MAIN' : 'CDR-'.$terminal->public_id;

        return (int) Vault::query()->firstOrCreate([
            'company_id' => $companyId,
            'code'       => $code,
            'type'       => 'CASH_DRAWER',
        ], [
            'name'      => $terminal?->name ?? 'خزينة الفرع الرئيسية',
            'is_active' => true,
        ])->getKey();
    }

    private function resolveShiftOperator(array $payload, ?EdgeDevice $device, ?int $shiftOwnerId): int
    {
        $userId = $payload['user_id'] ?? null;

        if ($userId !== null) {
            $user = User::query()
                ->when($device?->company_id !== null, fn ($query) => $query->where(fn ($scope) => $scope
                    ->where('default_company_id', $device->company_id)
                    ->orWhereHas('allowedCompanies', fn ($companies) => $companies->whereKey($device->company_id))))
                ->find($userId);

            if ($user === null) {
                throw new \UnexpectedValueException('The shift operator does not belong to the device company.');
            }

            return (int) $user->getKey();
        }

        return $shiftOwnerId ?? (int) (DB::table('users')->value('id') ?? 1);
    }

    private function processInventoryConsumption(string $eventType, array $payload, ?EdgeDevice $device = null): void
    {
        if (class_exists(ProcessInventoryConsumption::class)) {
            app(ProcessInventoryConsumption::class)->execute(
                $eventType,
                $payload,
                $device?->company_id
            );
        }
    }

    /**
     * Process inventory waste and scrap events (Epic E15.6)
     */
    private function processWasteEvent(array $payload, ?EdgeDevice $device = null): void
    {
        if (class_exists(ProcessInventoryConsumption::class)) {
            app(ProcessInventoryConsumption::class)->logWaste(
                $payload,
                $device?->company_id
            );
        }
    }

    private function processTableSession(array $event, array $payload, ?EdgeDevice $device): void
    {
        if (! Schema::hasTable('restaurant_table_session_projections') || ! Schema::hasTable('restaurant_tables')) {
            return;
        }

        $sessionId = $payload['edge_session_id'] ?? $event['aggregate_id'] ?? null;
        $tableId = $payload['table_id'] ?? null;
        if (! is_string($sessionId) || ! Str::isUuid($sessionId)
            || (! is_int($tableId) && ! (is_string($tableId) && (ctype_digit($tableId) || Str::isUuid($tableId))))) {
            return;
        }

        $incomingTableIds = array_values(array_filter(array_merge([$tableId], (array) ($payload['table_ids'] ?? [])),
            fn ($id): bool => is_int($id) || (is_string($id) && (ctype_digit($id) || Str::isUuid($id)))));
        $numericIds = array_values(array_filter($incomingTableIds, fn ($id): bool => ctype_digit((string) $id)));
        $locators = array_values(array_filter($incomingTableIds, fn ($id): bool => is_string($id) && Str::isUuid($id)));
        $tables = DB::table('restaurant_tables as tables')
            ->join('restaurant_floors as floors', 'floors.id', '=', 'tables.floor_id')
            ->where(fn ($query) => $query->whereIn('tables.id', $numericIds)->orWhereIn('tables.locator', $locators))
            ->when($device?->company_id !== null, fn ($query) => $query->where('floors.company_id', $device->company_id))
            ->get(['tables.id', 'tables.locator']);

        $primaryTable = $tables->first(fn ($table): bool => (string) $table->id === (string) $tableId || $table->locator === $tableId);
        if (! $primaryTable) {
            return;
        }
        $payload['table_id'] = (int) $primaryTable->id;
        $payload['table_ids'] = $tables->pluck('id')->map(fn ($id): int => (int) $id)->values()->all();

        $status = $payload['status'] ?? 'ordering';
        if (! in_array($status, ['seated', 'ordering', 'served', 'departed', 'cleaning', 'closed', 'merged'], true)) {
            return;
        }

        $edgeOrderId = $payload['edge_order_id'] ?? null;
        if ($edgeOrderId !== null && (! is_string($edgeOrderId) || ! Str::isUuid($edgeOrderId))) {
            $edgeOrderId = null;
        }

        app(SyncTableSessionProjections::class)->execute([[
            'edge_session_id'  => $sessionId,
            'table_id'         => (int) $primaryTable->id,
            'edge_order_id'    => $edgeOrderId,
            'waiter_reference' => $payload['waiter_reference'] ?? null,
            'guest_count'      => max(1, (int) ($payload['guest_count'] ?? 1)),
            'status'           => $status,
            'version'          => (int) ($event['aggregate_version'] ?? $payload['version'] ?? 1),
            'payload'          => $payload,
            'source_updated_at'=> $payload['source_updated_at'] ?? $event['occurred_at'] ?? now(),
        ]], $device?->company_id, $event['event_type'] ?? null);
    }
}
