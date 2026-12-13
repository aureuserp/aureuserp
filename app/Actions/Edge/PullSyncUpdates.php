<?php

declare(strict_types=1);

namespace App\Actions\Edge;

use App\Models\EdgeDevice;
use App\Models\SyncOutboxMessage;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Webkul\Delivery\Models\ExternalOrder;
use Webkul\Delivery\Models\Zone;
use Webkul\Inventory\Enums\MoveState;
use Webkul\Inventory\Models\Warehouse;
use Webkul\Manufacturing\Models\Move as ProductionMove;
use Webkul\PluginManager\Models\Plugin;
use Webkul\Purchase\Enums\OrderState;
use Webkul\Purchase\Models\PurchaseOrder;
use Webkul\QrOrdering\Actions\ResolveBranchPreOrderAvailability;
use Webkul\RestaurantReports\Services\RestaurantOperationalReport;
use Webkul\RestaurantTables\Models\Reservation;
use Webkul\Security\Models\User;
use Webkul\Support\Models\Company;
use Webkul\Support\Models\Currency;
use Webkul\TimeOff\Enums\State;
use Webkul\TimeOff\Models\Leave;
use Webkul\TimeOff\Services\LeaveSchedule;

class PullSyncUpdates
{
    public function canReceiveExternalOrder(EdgeDevice $device, string $type, array $productIds): bool
    {
        if (! in_array($type, array_column($this->resolveOrderTypes($device), 'code'), true)) {
            return false;
        }

        $catalog = $this->resolveCatalog($device, $this->resolveCatalogPublications($device)->first());
        $availableProducts = array_fill_keys(array_column($catalog['items'], 'id'), true);

        foreach ($productIds as $productId) {
            if ((! is_int($productId) && ! (is_string($productId) && ctype_digit($productId)))
                || ! isset($availableProducts[$productId])) {
                return false;
            }
        }

        return true;
    }

    /**
     * Pull downstream updates for the given edge device
     *
     * @return array<string, mixed>
     */
    public function execute(EdgeDevice $device, array $edgeState = []): array
    {
        DB::transaction(function () use ($device, $edgeState): void {
            $current = EdgeDevice::query()->lockForUpdate()->findOrFail($device->getKey());
            $metadata = $current->metadata ?? [];
            $reportedRevision = (int) ($edgeState['pre_order_revision'] ?? 0);
            $storedRevision = (int) ($metadata['pre_order_revision'] ?? 0);
            if (isset($edgeState['pre_order_enabled'])
                && ($reportedRevision > $storedRevision || ($reportedRevision === 0 && $storedRevision === 0))) {
                $metadata['pre_order_enabled'] = (bool) $edgeState['pre_order_enabled'];
                $metadata['pre_order_disabled_message'] = $edgeState['pre_order_disabled_message'] ?? null;
                $metadata['pre_order_revision'] = $reportedRevision;
            }

            $current->forceFill([
                'last_seen_at'             => now(),
                'reported_config_version'  => $edgeState['config_version'] ?? null,
                'reported_config_checksum' => $edgeState['config_checksum'] ?? null,
                'config_applied_at'        => $edgeState['config_applied_at'] ?? null,
                'pending_sync_count'       => $edgeState['pending_sync_count'] ?? 0,
                'last_sync_error'          => $edgeState['last_sync_error'] ?? null,
                'metadata'                 => $metadata,
            ])->save();
            if (! empty($metadata['maintenance_request_id']) && empty($metadata['maintenance_recovery_recorded_at'])
                && Schema::hasTable('maintenance_edge_outages')) {
                DB::table('maintenance_edge_outages')->where('edge_device_id', $current->getKey())
                    ->whereNull('recovered_at')->update(['recovered_at' => $current->last_seen_at]);
                $metadata['maintenance_recovery_recorded_at'] = $current->last_seen_at->toIso8601String();
                $current->update(['metadata' => $metadata]);
            }
            $device->setRawAttributes($current->getAttributes(), true);
        }, 3);

        if (Schema::hasTable('edge_device_heartbeats')) {
            DB::table('edge_device_heartbeats')->insertOrIgnore([
                'edge_device_id'    => $device->getKey(),
                'company_id'        => $device->company_id,
                'observed_at'       => now(),
                'minute_bucket'     => now()->format('YmdHi'),
                'pending_sync_count'=> (int) ($edgeState['pending_sync_count'] ?? 0),
                'has_sync_error'    => ! empty($edgeState['last_sync_error']),
                'latency_ms'        => isset($edgeState['latency_ms']) ? max(0, (int) $edgeState['latency_ms']) : null,
            ]);
        }

        $orderTypes = $this->resolveOrderTypes($device);
        $publications = $this->resolveCatalogPublications($device);
        $profileCatalogs = $publications->unique('profile_id')
            ->map(fn ($publication): array => [
                'profile_id'     => $publication->profile_id,
                'publication_id' => $publication->id,
                ...$this->resolveCatalog($device, $publication),
            ])->values()->all();
        $catalog = $profileCatalogs[0] ?? $this->resolveCatalog($device, null);
        $floors = $this->resolveFloors($device);
        $tables = $this->resolveTables($device);
        $kitchenStations = $this->resolveKitchenStations($device);
        $pendingCloudOrders = [
            ...$this->resolvePendingCloudOrders($device),
            ...$this->resolveDueScheduledOrders($device),
        ];
        $cloudCommands = $this->resolveCloudCommands($device);
        $terminals = $this->resolveTerminals($device);
        $waitlist = $this->resolveWaitlist($device);
        $allowedPlugins = Schema::hasTable('plugins') && Schema::hasTable('plugin_dependencies')
            ? Plugin::enabledNames()
            : [];

        $staffUsers = $this->resolveStaffUsers($device, in_array('time-off', $allowedPlugins, true));
        $sections = [
            'delivery_zones'   => $device->company_id !== null && Schema::hasTable('delivery_zones')
                ? Zone::query()->where('company_id', $device->company_id)->where('is_active', true)->orderBy('id')
                    ->get(['id', 'name', 'delivery_fee'])->map(fn (Zone $zone): array => [
                        'id'           => $zone->getKey(), 'name_ar' => $zone->name, 'name_en' => $zone->name,
                        'delivery_fee' => (float) $zone->delivery_fee, 'estimated_minutes' => null,
                    ])->all()
                : [],
            'currency'         => ($device->company_id === null ? null : Company::query()->find($device->company_id)?->currency?->code)
                ?? config('app.currency'),
            'allowed_plugins'  => $allowedPlugins,
            'order_types'      => $orderTypes,
            'catalog'          => [
                'items'      => $catalog['items'],
                'categories' => $catalog['categories'],
                'count'      => count($catalog['items']),
            ],
            'profile_catalogs' => $profileCatalogs,
            'floors'           => $floors,
            'tables'           => $tables,
            'kitchen_stations' => $kitchenStations,
            'terminals'        => $terminals,
            'staff_users'      => $staffUsers,
            'waitlist'         => $waitlist,
            'reservations'     => $this->resolveReservations($device),
            'purchase_receipts'=> $device->type === 'server' && $device->company_id !== null && in_array('purchases', $allowedPlugins, true)
                ? $this->resolvePurchaseReceipts((int) $device->company_id) : [],
            'production_receipts' => $device->type === 'server' && $device->company_id !== null && in_array('manufacturing', $allowedPlugins, true)
                ? $this->resolveProductionReceipts((int) $device->company_id) : [],
            'daily_posted_sales' => $device->type === 'server' && $device->company_id !== null && in_array('restaurant-reports', $allowedPlugins, true)
                ? $this->resolveDailyPostedSales((int) $device->company_id) : [],
        ];
        $checksum = hash('sha256', json_encode($sections, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
        $version = substr($checksum, 0, 20);
        $changed = ($edgeState['config_version'] ?? null) !== $version
            || ($edgeState['config_checksum'] ?? null) !== $checksum
            || ($device->config_refresh_requested_at !== null
                && ($device->config_applied_at === null || $device->config_refresh_requested_at->isAfter($device->config_applied_at)));

        $device->forceFill(['desired_config_version' => $version])->save();

        return [
            'success'              => true,
            'server_time'          => now()->toIso8601String(),
            'device_id'            => $device->public_id,
            'offline_license'      => $this->offlineLicense($device, $sections['allowed_plugins']),
            'configuration'        => [
                'contract_version' => 1,
                'version'          => $version,
                'checksum'         => $checksum,
                'changed'          => $changed,
                'generated_at'     => now()->toIso8601String(),
                'sections'         => $changed ? $sections : null,
            ],
            ...($changed ? $sections : []),
            'pending_cloud_orders' => $pendingCloudOrders,
            'cloud_commands'       => $cloudCommands,
            'branch_pre_order'     => $device->company_id === null ? null
                : app(ResolveBranchPreOrderAvailability::class)->forCompany((int) $device->company_id),
            'heartbeat'            => [
                'state'                  => 'online',
                'received_at'            => now()->toIso8601String(),
                'online_threshold_secs'  => 45,
                'offline_threshold_secs' => 120,
            ],
        ];
    }

    /** @return list<array<string, mixed>> */
    private function resolvePurchaseReceipts(int $companyId): array
    {
        if (! Schema::hasTable('purchases_orders') || ! Schema::hasTable('purchases_order_lines')) {
            return [];
        }

        return PurchaseOrder::query()->where('company_id', $companyId)
            ->whereIn('state', [OrderState::PURCHASE, OrderState::DONE])
            ->whereHas('lines', fn ($query) => $query->whereNotNull('product_id')->where('qty_received', '>', 0))
            ->with(['partner:id,name', 'lines' => fn ($query) => $query->whereNotNull('product_id')
                ->with('uom:id,name')->select(['id', 'order_id', 'name', 'product_id', 'uom_id', 'product_qty', 'qty_received'])])
            ->latest('approved_at')->orderByDesc('id')->limit(50)
            ->get(['id', 'name', 'partner_id', 'approved_at'])
            ->map(fn (PurchaseOrder $order): array => [
                'id'          => (int) $order->id,
                'reference'   => $order->name,
                'supplier'    => $order->partner?->name,
                'approved_at' => $order->approved_at?->toIso8601String(),
                'lines'       => $order->lines->map(fn ($line): array => [
                    'id'           => (int) $line->id,
                    'product_name' => $line->name,
                    'uom'          => $line->uom?->name,
                    'ordered'      => (float) $line->product_qty,
                    'received'     => (float) $line->qty_received,
                ])->all(),
            ])->all();
    }

    private function resolveDailyPostedSales(int $companyId): array
    {
        $today = now('Africa/Cairo');
        $rows = collect(app(RestaurantOperationalReport::class)->dailyPostedSales(
            $today->copy()->subDays(13),
            $today,
            ['company_id' => $companyId],
            includeProducts: false,
        )['days']);
        if ($rows->isEmpty()) {
            return [];
        }

        $currencyCodes = Currency::query()->whereKey($rows->pluck('currency_id')->filter()->unique()->values()->all())
            ->pluck('name', 'id');

        return $rows->map(fn (object $row): array => [
            ...(array) $row,
            'currency_code' => $currencyCodes->get($row->currency_id),
        ])->all();
    }

    /** @return list<array<string, mixed>> */
    private function resolveProductionReceipts(int $companyId): array
    {
        if (! Schema::hasColumn('inventories_moves', 'created_order_id')
            || ! Schema::hasColumn('inventories_warehouses', 'lot_stock_location_id')
            || ! Schema::hasTable('manufacturing_orders')) {
            return [];
        }

        $branchStock = Warehouse::query()->where('company_id', $companyId)->whereNotNull('lot_stock_location_id')
            ->select('lot_stock_location_id');
        $moves = ProductionMove::query()->where('company_id', $companyId)
            ->where('state', MoveState::DONE)->where('quantity', '>', 0)
            ->whereNull('origin_returned_move_id')
            ->whereIn('destination_location_id', $branchStock)
            ->where(function ($query) use ($companyId): void {
                $query->whereHas('order', fn ($order) => $order->where('company_id', $companyId))
                    ->orWhereHas('createdOrder', fn ($order) => $order->where('company_id', $companyId));
            })
            ->with(['order:id,name,finished_at', 'createdOrder:id,name,finished_at', 'product:id,name', 'uom:id,name', 'destinationLocation:id,name', 'lines.lot:id,name,expiration_date', 'operation:id,closed_at', 'orderFinishedLot:id,name,expiration_date'])
            ->with(['returnedMoves' => fn ($returns) => $returns->where('company_id', $companyId)
                ->where('state', MoveState::DONE)->with('uom')])
            ->orderByDesc('id')->limit(100)->get();

        return $moves->map(function (ProductionMove $move): array {
            $order = $move->order ?? $move->createdOrder;
            $lots = $move->lines->pluck('lot')->push($move->orderFinishedLot)->filter()->unique('id');
            $returned = (float) $move->returnedMoves
                ->filter(fn ($return): bool => (int) $return->source_location_id === (int) $move->destination_location_id
                    && (int) $return->product_id === (int) $move->product_id)
                ->sum(fn ($return): float => (float) $return->uom->computeQuantity($return->quantity, $move->uom, false));

            return [
                'id'                => (int) $move->id,
                'reference'         => $order?->name,
                'product'           => $move->product?->name,
                'location'          => $move->destinationLocation?->name,
                'quantity'          => (float) $move->quantity,
                'returned_quantity' => round($returned, 4),
                'net_quantity'      => round((float) $move->quantity - $returned, 4),
                'uom'               => $move->uom?->name,
                'received_at'       => ($move->operation?->closed_at ?? $move->order?->finished_at)?->toIso8601String(),
                'lots'              => $lots->map(fn ($lot): array => [
                    'name'       => $lot->name,
                    'expires_on' => $lot->expiration_date?->toDateString(),
                ])->values()->all(),
            ];
        })->all();
    }

    /**
     * @param  list<string>  $allowedPlugins
     * @return array{body: string, signature: string, algorithm: string}|null
     */
    private function offlineLicense(EdgeDevice $device, array $allowedPlugins): ?array
    {
        $keyPath = config('edge.license_private_key_path');

        if (! is_string($keyPath) || $keyPath === '') {
            return null;
        }

        $privateKey = is_readable($keyPath) ? openssl_pkey_get_private('file://'.$keyPath) : false;

        if ($privateKey === false || openssl_pkey_get_details($privateKey)['type'] !== OPENSSL_KEYTYPE_RSA) {
            throw new \RuntimeException('The Edge licensing private key is unavailable or invalid.');
        }

        $subscription = tenant()?->subscription ?? [];
        $issuedAt = now();
        $startsAt = isset($subscription['starts_at']) ? Carbon::parse($subscription['starts_at']) : null;
        $subscriptionEnd = isset($subscription['ends_at']) ? Carbon::parse($subscription['ends_at']) : null;
        $expiresAt = $subscriptionEnd ?? $issuedAt;
        $graceUntil = $subscriptionEnd?->copy()->addDays(3) ?? $issuedAt;
        $refreshBy = $issuedAt->copy()->addDays(3);

        if ($device->expires_at !== null && $device->expires_at->lt($refreshBy)) {
            $refreshBy = $device->expires_at;
        }

        $planPlugins = $subscription['allowed_plugins'] ?? [];
        $purchases = tenant()?->plugin_purchases ?? [];

        foreach ($purchases as $purchase) {
            $plugin = $purchase['plugin_name'] ?? null;

            if (! in_array($plugin, $allowedPlugins, true) || in_array($plugin, $planPlugins, true)) {
                continue;
            }

            $starts = Carbon::parse($purchase['entitlement']['starts_at']);
            $ends = Carbon::parse($purchase['entitlement']['ends_at']);

            if ($issuedAt->gte($starts) && $issuedAt->lt($ends) && $ends->lt($refreshBy)) {
                $refreshBy = $ends;
            }
        }

        $body = json_encode([
            'tenant_id'       => (string) tenant('id'),
            'device_id'       => $device->public_id,
            'plan'            => $subscription['plan_key'] ?? 'NONE',
            'issued_at'       => $issuedAt->toIso8601String(),
            'starts_at'       => $startsAt?->toIso8601String(),
            'expires_at'      => $expiresAt->toIso8601String(),
            'grace_until'     => $graceUntil->toIso8601String(),
            'refresh_by'      => $refreshBy->toIso8601String(),
            'allowed_plugins' => $allowedPlugins,
            'can_sell'        => $subscriptionEnd !== null,
        ], JSON_THROW_ON_ERROR);

        if (! openssl_sign($body, $signature, $privateKey, OPENSSL_ALGO_SHA256)) {
            throw new \RuntimeException('The Edge license could not be signed.');
        }

        return ['body' => $body, 'signature' => base64_encode($signature), 'algorithm' => 'RS256'];
    }

    /** @return array<int, array<string, mixed>> */
    private function resolveCloudCommands(EdgeDevice $device): array
    {
        if (! Schema::hasTable('sync_outbox_messages')) {
            return [];
        }
        $this->recoverUnroutedDeliveryOrders($device);

        $messages = DB::transaction(function () use ($device): Collection {
            $messages = SyncOutboxMessage::query()
                ->where(function ($query) use ($device): void {
                    $query->where('target_edge_device_id', $device->getKey())
                        ->orWhere(function ($unassigned) use ($device): void {
                            $unassigned->whereNull('target_edge_device_id')
                                ->where(function ($scope) use ($device): void {
                                    $scope->where('command_type', '!=', 'delivery.external_order.created');
                                    if ($device->company_id !== null && $device->type === 'server') {
                                        $scope->orWhere(fn ($delivery) => $delivery
                                            ->where('command_type', 'delivery.external_order.created')
                                            ->where('status', 'pending')
                                            ->where('payload->company_id', (int) $device->company_id));
                                    }
                                });
                        });
                })
                ->whereIn('status', ['pending', 'dispatched'])
                ->where('available_at', '<=', now())
                ->orderByRaw("CASE WHEN command_type = 'delivery.external_order.withdraw' THEN 0 ELSE 1 END")
                ->orderBy('available_at')->orderBy('id')
                ->limit(100)->lockForUpdate()->get();

            foreach ($messages as $message) {
                if ($message->command_type === 'delivery.external_order.created') {
                    $message->target_edge_device_id ??= $device->getKey();
                }
                $message->forceFill(['status' => 'dispatched', 'attempts' => $message->attempts + 1])->save();
            }

            return $messages;
        }, 3);

        return $messages->map(fn (SyncOutboxMessage $message): array => [
            'message_id'     => $message->message_id,
            'command_type'   => $message->command_type,
            'schema_version' => $message->schema_version,
            'payload'        => $message->payload,
            'created_at'     => $message->created_at?->toIso8601String(),
        ])->all();
    }

    private function recoverUnroutedDeliveryOrders(EdgeDevice $device): void
    {
        if ($device->company_id === null || $device->type !== 'server'
            || ! Schema::hasTable('delivery_external_orders') || ! Schema::hasTable('delivery_channels')) {
            return;
        }

        DB::transaction(function () use ($device): void {
            $orders = ExternalOrder::query()->where('status', 'queued_offline')
                ->whereHas('channel', fn ($query) => $query->where('company_id', $device->company_id))
                ->whereNotExists(fn ($query) => $query->selectRaw('1')->from('sync_outbox_messages')
                    ->where('command_type', 'delivery.external_order.created')
                    ->whereColumn('payload->external_order_id', 'delivery_external_orders.id'))
                ->with('channel:id,provider')->orderBy('id')->limit(25)->lockForUpdate()->get();

            foreach ($orders as $order) {
                SyncOutboxMessage::query()->create([
                    'target_edge_device_id' => $device->getKey(),
                    'command_type'          => 'delivery.external_order.created',
                    'schema_version'        => 1,
                    'payload'               => [
                        'external_order_id' => $order->getKey(),
                        'provider_order_id' => $order->external_order_id,
                        'source_channel'    => $order->channel->provider,
                        'company_id'        => (int) $device->company_id,
                        'order'             => $order->payload,
                    ],
                    'status'                => 'pending',
                ]);
            }
        }, 3);
    }

    /** @return array<int, array<string, mixed>> */
    private function resolveKitchenStations(EdgeDevice $device): array
    {
        if (! Schema::hasTable('restaurant_kds_stations') || ! Schema::hasTable('restaurant_kds_routing_rules')) {
            return [];
        }

        $stations = DB::table('restaurant_kds_stations')
            ->join('restaurant_pos_profiles', 'restaurant_pos_profiles.id', '=', 'restaurant_kds_stations.profile_id')
            ->when($device->company_id !== null, fn ($query) => $query->where('restaurant_pos_profiles.company_id', $device->company_id))
            ->where('restaurant_kds_stations.is_active', true)
            ->orderBy('restaurant_kds_stations.sort')
            ->get(['restaurant_kds_stations.*']);

        $rules = DB::table('restaurant_kds_routing_rules')
            ->whereIn('station_id', $stations->pluck('id'))
            ->where('is_active', true)
            ->orderByDesc('priority')
            ->get()
            ->groupBy('station_id');

        return $stations->map(fn ($station): array => [
            'id'             => $station->id,
            'code'           => $station->code,
            'name'           => $station->name,
            'display_mode'   => $station->display_mode,
            'target_seconds' => $station->target_seconds,
            'settings'       => json_decode($station->settings ?: '{}', true, flags: JSON_THROW_ON_ERROR),
            'routing_rules'  => $rules->get($station->id, collect())->map(fn ($rule): array => [
                'product_id'          => $rule->product_id,
                'product_category_id' => $rule->product_category_id,
                'order_type'          => $rule->order_type,
                'priority'            => $rule->priority,
            ])->values()->all(),
        ])->all();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function resolveOrderTypes(EdgeDevice $device): array
    {
        if (! Schema::hasTable('restaurant_pos_order_types')) {
            return [];
        }

        $allowedCodes = $this->resolveEnabledOrderTypeCodes($device);

        return DB::table('restaurant_pos_order_types')
            ->when(Schema::hasColumn('restaurant_pos_order_types', 'company_id'), function ($query) use ($device): void {
                $query->where(function ($query) use ($device): void {
                    $query->whereNull('company_id');

                    if ($device->company_id !== null) {
                        $query->orWhere('company_id', $device->company_id);
                    }
                });
            })
            ->where('is_active', true)
            ->when($allowedCodes !== null, fn ($query) => $query->whereIn('code', $allowedCodes))
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->map(fn ($type): array => [
                'id'                             => $type->id,
                'code'                           => $type->code,
                'name_ar'                        => $type->name_ar,
                'name_en'                        => $type->name_en,
                'requires_table'                 => (bool) $type->requires_table,
                'requires_delivery_address'      => (bool) $type->requires_delivery_address,
                'sort_order'                     => $type->sort_order,
                'customer_tracking_enabled'      => (bool) ($type->customer_tracking_enabled ?? false),
                'customer_whatsapp_enabled'      => (bool) ($type->customer_whatsapp_enabled ?? false),
                'customer_notification_statuses' => json_decode((string) ($type->customer_notification_statuses ?? '[]'), true) ?: [],
            ])
            ->all();
    }

    /** @return array<int, string>|null */
    private function resolveEnabledOrderTypeCodes(EdgeDevice $device): ?array
    {
        if ($device->company_id === null || ! Schema::hasTable('restaurant_pos_profiles')) {
            return null;
        }

        $terminals = $this->activeDeviceTerminals($device);
        $profileIds = $terminals->pluck('profile_id')->filter()->unique();

        $profiles = DB::table('restaurant_pos_profiles')
            ->where('company_id', $device->company_id)
            ->where('is_active', true)
            ->when($profileIds->isNotEmpty(), fn ($query) => $query->whereIn('id', $profileIds))
            ->get(['id', 'enabled_order_types'])
            ->mapWithKeys(fn ($profile): array => [
                $profile->id => $this->parseOrderTypeCodes($profile->enabled_order_types),
            ]);

        $branchCodes = $profiles->flatten()->unique()->values();

        if ($terminals->isEmpty()) {
            return $branchCodes->all();
        }

        return $terminals->flatMap(function ($terminal) use ($profiles, $branchCodes): array {
            $profileCodes = $terminal->profile_id === null
                ? $branchCodes
                : collect($profiles->get($terminal->profile_id, []));
            $terminalCodes = $this->parseOrderTypeCodes($terminal->order_type_codes);

            return ($terminalCodes === [] || in_array('*', $terminalCodes, true)
                ? $profileCodes
                : $profileCodes->intersect($terminalCodes))->all();
        })->unique()->values()->all();
    }

    /** @return list<string> */
    private function parseOrderTypeCodes(?string $json): array
    {
        return array_map(
            fn (mixed $code): string => strtolower((string) $code),
            json_decode($json ?? '[]', true) ?: [],
        );
    }

    private function activeDeviceTerminals(EdgeDevice $device): Collection
    {
        if (! Schema::hasTable('restaurant_pos_terminals')) {
            return collect();
        }

        return DB::table('restaurant_pos_terminals')
            ->where('company_id', $device->company_id)
            ->where('is_active', true)
            ->where(function ($query) use ($device): void {
                $query->whereNull('edge_device_id')->orWhere('edge_device_id', $device->getKey());
            })
            ->get(['profile_id', 'order_type_codes']);
    }

    private function resolveCatalogPublications(EdgeDevice $device): Collection
    {
        if ($device->company_id === null
            || ! Schema::hasTable('restaurant_pos_catalog_publications')
            || ! Schema::hasTable('restaurant_pos_profiles')) {
            return collect();
        }

        $profileIds = $this->activeDeviceTerminals($device)->pluck('profile_id')->filter()->unique()->values();
        $latestIds = DB::table('restaurant_pos_catalog_publications as publications')
            ->join('restaurant_pos_profiles as profiles', 'profiles.id', '=', 'publications.profile_id')
            ->where('profiles.company_id', $device->company_id)
            ->where('profiles.is_active', true)
            ->when($profileIds->isNotEmpty(), fn ($query) => $query->whereIn('publications.profile_id', $profileIds))
            ->groupBy('publications.profile_id')
            ->selectRaw('MAX(publications.id)');

        return DB::table('restaurant_pos_catalog_publications')
            ->whereIn('id', $latestIds)
            ->orderByDesc('id')
            ->get(['id', 'profile_id', 'payload']);
    }

    /**
     * @return array{items: array<int, array<string, mixed>>, categories: array<int, array<string, mixed>>}
     */
    private function resolveCatalog(EdgeDevice $device, ?object $latestPublication): array
    {
        if ($latestPublication && ! empty($latestPublication->payload)) {
            $payload = json_decode((string) $latestPublication->payload, true, flags: JSON_THROW_ON_ERROR);
            if (isset($payload['menus']) && is_array($payload['menus'])) {
                $publishedProducts = collect($payload['products'] ?? [])
                    ->filter(fn ($product): bool => is_array($product) && isset($product['id']))
                    ->keyBy(fn (array $product): string => (string) $product['id']);
                $publishedModifierGroups = collect($payload['modifier_groups'] ?? [])
                    ->filter(fn ($group): bool => is_array($group) && isset($group['id']))
                    ->keyBy(fn (array $group): string => (string) $group['id']);
                $items = [];
                foreach ($payload['menus'] as $menu) {
                    foreach ($menu['categories'] ?? [] as $category) {
                        foreach ($category['items'] ?? [] as $item) {
                            $productId = $item['product_id'] ?? null;
                            $price = $item['price'] ?? null;

                            if (! is_numeric($productId) || ! is_numeric($price)) {
                                throw new \UnexpectedValueException('Published catalog item is missing a product id or valid price.');
                            }

                            $product = $publishedProducts->get((string) $productId, []);
                            $items[] = [
                                'id'             => (int) $productId,
                                'category_id'    => $product['category_id'] ?? $category['product_category_id'] ?? null,
                                'category_name'  => $product['category'] ?? null,
                                'name_ar'        => $item['name'],
                                'name_en'        => $item['name_en'] ?? $item['name'],
                                'description'    => $item['description'] ?? $product['description'] ?? null,
                                'sku'            => $item['reference'] ?? ('SKU-'.$productId),
                                'barcode'        => $item['barcode'] ?? $product['barcode'] ?? null,
                                'price'          => (float) $price,
                                'tax_percentage' => 0,
                                'is_active'      => true,
                                'modifier_groups'=> collect($item['modifier_group_ids'] ?? [])
                                    ->map(fn ($id) => $publishedModifierGroups->get((string) $id))
                                    ->filter()
                                    ->values()
                                    ->all(),
                                'combo_groups' => $item['combo_groups'] ?? [],
                                'prices'       => $item['prices'] ?? [],
                            ];
                        }
                    }
                }
                if ($items !== []) {
                    $taxPercentages = $this->resolveTaxPercentages(
                        array_column($items, 'id'),
                        $device->company_id,
                    );

                    foreach ($items as &$item) {
                        $item['tax_percentage'] = $taxPercentages[$item['id']] ?? 0;
                    }
                    unset($item);
                }

                return [
                    'items'      => $items,
                    'categories' => $this->resolveCatalogCategories(
                        $items,
                        isset($payload['product_categories']) && is_array($payload['product_categories'])
                            ? $payload['product_categories']
                            : null,
                    ),
                ];
            }
        }

        if (Schema::hasTable('products_products')) {
            $hasProductCategories = Schema::hasTable('products_categories');
            $products = DB::table('products_products')
                ->when($hasProductCategories, fn ($query) => $query->leftJoin(
                    'products_categories',
                    'products_categories.id',
                    '=',
                    'products_products.category_id',
                ))
                ->select([
                    'products_products.id', 'products_products.category_id', 'products_products.name',
                    'products_products.description_sale', 'products_products.description',
                    'products_products.reference', 'products_products.barcode', 'products_products.price',
                ])
                ->when($hasProductCategories, fn ($query) => $query->addSelect('products_categories.name as category_name'))
                ->when(Schema::hasColumn('products_products', 'company_id'), function ($query) use ($device): void {
                    $query->where(function ($query) use ($device): void {
                        $query->whereNull('company_id');

                        if ($device->company_id !== null) {
                            $query->orWhere('company_id', $device->company_id);
                        }
                    });
                })
                ->where('enable_sales', true)
                ->whereNull('deleted_at')
                ->get();

            $taxPercentages = $this->resolveTaxPercentages(
                $products->pluck('id')->all(),
                $device->company_id,
            );

            $items = $products->map(fn ($p): array => [
                'id'             => $p->id,
                'category_id'    => $p->category_id,
                'category_name'  => $p->category_name ?? null,
                'name_ar'        => $p->name,
                'name_en'        => $p->name,
                'description'    => $p->description_sale ?: $p->description,
                'sku'            => $p->reference ?: ('SKU-'.$p->id),
                'barcode'        => $p->barcode ?? null,
                'price'          => (float) ($p->price ?? 0),
                'tax_percentage' => $taxPercentages[$p->id] ?? 0,
                'is_active'      => true,
            ])
                ->all();

            return [
                'items'      => $items,
                'categories' => $this->resolveCatalogCategories($items),
            ];
        }

        return ['items' => [], 'categories' => []];
    }

    /**
     * @param  array<int, array<string, mixed>>  $items
     * @return array<int, array<string, mixed>>
     */
    private function resolveCatalogCategories(array $items, ?array $publishedCategories = null): array
    {
        $categoryIds = collect($items)
            ->pluck('category_id')
            ->filter(fn ($id): bool => is_numeric($id))
            ->map(fn ($id): int => (int) $id)
            ->unique()
            ->values();

        if ($categoryIds->isEmpty()) {
            return [];
        }

        if ($publishedCategories !== null) {
            return collect($publishedCategories)
                ->filter(fn ($category): bool => is_array($category) && isset($category['id']))
                ->filter(fn (array $category): bool => $categoryIds->contains((int) $category['id']))
                ->map(fn (array $category): array => [
                    'id'        => (int) $category['id'],
                    'name_ar'   => $category['name'] ?? $category['name_ar'] ?? '',
                    'name_en'   => $category['name'] ?? $category['name_en'] ?? '',
                    'full_name' => $category['full_name'] ?? null,
                    'parent_id' => $category['parent_id'] ?? null,
                ])
                ->values()
                ->all();
        }

        if (! Schema::hasTable('products_categories')) {
            return [];
        }

        return DB::table('products_categories')
            ->whereIn('id', $categoryIds)
            ->orderBy('name')
            ->get(['id', 'name', 'full_name', 'parent_id'])
            ->map(fn ($category): array => [
                'id'        => $category->id,
                'name_ar'   => $category->name,
                'name_en'   => $category->name,
                'full_name' => $category->full_name,
                'parent_id' => $category->parent_id,
            ])
            ->all();
    }

    /**
     * @param  array<int, int|string>  $productIds
     * @return array<int, float>
     */
    public function resolveTaxPercentages(array $productIds, ?int $companyId): array
    {
        if ($companyId === null
            || $productIds === []
            || ! Schema::hasTable('accounts_product_taxes')
            || ! Schema::hasTable('accounts_taxes')) {
            return [];
        }

        return DB::table('accounts_product_taxes')
            ->join('accounts_taxes', 'accounts_taxes.id', '=', 'accounts_product_taxes.tax_id')
            ->whereIn('accounts_product_taxes.product_id', $productIds)
            ->where('accounts_taxes.is_active', true)
            ->where('accounts_taxes.type_tax_use', 'sale')
            ->where('accounts_taxes.amount_type', 'percent')
            ->when($companyId !== null, fn ($query) => $query->where('accounts_taxes.company_id', $companyId))
            ->selectRaw('accounts_product_taxes.product_id, SUM(accounts_taxes.amount) as tax_percentage')
            ->groupBy('accounts_product_taxes.product_id')
            ->pluck('tax_percentage', 'product_id')
            ->map(fn ($percentage): float => (float) $percentage)
            ->all();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function resolveTables(EdgeDevice $device): array
    {
        if (! Schema::hasTable('restaurant_tables') || ! Schema::hasTable('restaurant_floors')) {
            return [];
        }

        return DB::table('restaurant_tables as tables')
            ->join('restaurant_floors as floors', 'floors.id', '=', 'tables.floor_id')
            ->where('tables.is_active', true)
            ->where('floors.is_active', true)
            ->when($device->company_id !== null, fn ($query) => $query->where('floors.company_id', $device->company_id))
            ->orderBy('floors.sort')
            ->orderBy('tables.name')
            ->get([
                'tables.id',
                'tables.locator',
                'tables.code',
                'tables.name',
                'tables.capacity',
                'tables.shape',
                'tables.position',
                'floors.id as floor_id',
                'floors.code as floor_code',
                'floors.name as floor_name',
            ])
            ->map(fn ($table): array => [
                'id'           => $table->locator,
                'cloud_id'     => $table->id,
                'code'         => $table->code,
                'table_number' => $table->name,
                'capacity'     => (int) $table->capacity,
                'shape'        => $table->shape,
                'position'     => $table->position ? json_decode($table->position, true, flags: JSON_THROW_ON_ERROR) : null,
                'status'       => 'AVAILABLE',
                'floor_id'     => $table->floor_id,
                'floor_code'   => $table->floor_code,
                'floor_name'   => $table->floor_name,
            ])
            ->all();
    }

    /** @return array<int, array<string, mixed>> */
    private function resolveFloors(EdgeDevice $device): array
    {
        if (! Schema::hasTable('restaurant_floors')) {
            return [];
        }

        return DB::table('restaurant_floors')
            ->where('is_active', true)
            ->when($device->company_id !== null, fn ($query) => $query->where('company_id', $device->company_id))
            ->orderBy('sort')
            ->orderBy('name')
            ->get(['id', 'code', 'name', 'sort'])
            ->map(fn ($floor): array => [
                'id'   => $floor->id,
                'code' => $floor->code,
                'name' => $floor->name,
                'sort' => (int) $floor->sort,
            ])
            ->all();
    }

    /** @return array<int, array<string, mixed>> */
    private function resolveStaffUsers(EdgeDevice $device, bool $includeAvailability): array
    {
        if (! Schema::hasColumn('users', 'user_id') || ! Schema::hasColumn('users', 'edge_password_hash')) {
            return [];
        }

        $withEmployees = Schema::hasTable('employees_employees');

        $absences = collect();
        if ($includeAvailability && $device->company_id && $withEmployees && Schema::hasTable('time_off_leaves')) {
            $absences = Leave::query()->where('company_id', $device->company_id)
                ->where('state', State::VALIDATE_TWO->value)
                ->where('request_date_from', '<', today()->addDays(32))
                ->whereRaw('COALESCE(request_date_to,request_date_from) >= ?', [today()->subDay()])
                ->with('calendar')->get()->groupBy('employee_id')->map(fn ($rows) => $rows->map(function ($leave): array {
                    [$from,$to] = LeaveSchedule::interval($leave, $leave->calendar?->timezone ?: config('app.timezone'));

                    return ['from'=>$from->utc()->toIso8601String(), 'to'=>$to->utc()->toIso8601String()];
                })->values()->all());
        }

        return User::query()
            ->with(['roles.permissions', 'permissions'])
            ->when($withEmployees, fn ($query) => $query->with([
                'employee' => fn ($employeeQuery) => $employeeQuery
                    ->select(['id', 'user_id', 'company_id', 'department_id', 'is_active'])
                    ->when($device->company_id !== null, fn ($scoped) => $scoped->where('company_id', $device->company_id)),
            ]))
            ->where('is_active', true)
            ->when($device->company_id !== null, function ($query) use ($device): void {
                $query->where(function ($query) use ($device): void {
                    $query->where('default_company_id', $device->company_id)
                        ->orWhereHas('allowedCompanies', fn ($companyQuery) => $companyQuery->whereKey($device->company_id));
                });
            })
            ->orderBy('name')
            ->get()
            ->filter(fn (User $user): bool => ! $withEmployees || $user->employee === null || (bool) $user->employee->is_active)
            ->map(function (User $user) use ($withEmployees, $absences): array {
                $employee = $withEmployees ? $user->employee : null;
                $roles = $user->roles->pluck('name')->map(fn (string $role): string => strtolower($role))->values();
                $permissions = $user->getAllPermissions()->pluck('name')->map(fn (string $permission): string => strtolower($permission))->values();

                return [
                    'id'                  => (string) $user->id,
                    'cloud_user_id'       => $user->id,
                    'employee_id'         => $employee?->id,
                    'unavailable'         => $employee ? $absences->get($employee->id, []) : [],
                    'department_id'       => $employee?->department_id,
                    'user_id'             => $user->user_id,
                    'email'               => $user->email,
                    'name'                => $user->name,
                    'role'                => $this->resolveEdgeRole($roles->all()),
                    'roles'               => $roles->all(),
                    'permissions'         => $permissions->all(),
                    'capabilities'        => [
                        ...$this->resolveEdgeCapabilities($roles->all(), $permissions->all()),
                        ...($user->is_default || ($permissions->contains('view_any_purchase_purchase::order')
                            && $permissions->contains('view_purchase_purchase::order') && $user->can('bypass_ownership_scope'))
                            ? ['edge.purchases.view'] : []),
                        ...($user->is_default || $user->can('view_all_restaurant_reports') ? ['edge.analytics.view'] : []),
                        ...($user->is_default || ($user->can('bypass_ownership_scope')
                            && ($user->can('view_any_manufacturing_order') || $user->can('view_any_manufacturing_manufacturing::order'))
                            && ($user->can('view_manufacturing_order') || $user->can('view_manufacturing_manufacturing::order')))
                            ? ['edge.manufacturing.view'] : []),
                    ],
                    'password_hash'       => $user->edge_password_hash,
                    'can_login_offline'   => filled($user->user_id) && filled($user->edge_password_hash),
                    'credentials_version' => $user->edge_credentials_updated_at?->getTimestamp() ?? 0,
                    'is_active'           => (bool) $user->is_active,
                ];
            })
            ->values()
            ->all();
    }

    /** @return list<array<string, mixed>> */
    private function resolveReservations(EdgeDevice $device): array
    {
        if ($device->company_id === null || ! Schema::hasTable('restaurant_reservations') || ! Schema::hasTable('restaurant_tables')) {
            return [];
        }
        $now = now();

        return Reservation::query()->where('company_id', $device->company_id)
            ->where('status', 'confirmed')->where('ends_at', '>', $now)->where('starts_at', '<', $now->copy()->addDays(7))
            ->whereHas('table', fn ($query) => $query->where('is_active', true)
                ->whereHas('floor', fn ($floor) => $floor->where('company_id', $device->company_id)->where('is_active', true)))
            ->with('table:id,locator')->orderBy('starts_at')->orderBy('id')
            ->get(['id', 'uuid', 'table_id', 'guest_name', 'party_size', 'starts_at', 'ends_at', 'updated_at'])
            ->map(fn (Reservation $reservation): array => [
                'id'         => $reservation->uuid,
                'table_id'   => $reservation->table->locator,
                'guest_name' => $reservation->guest_name,
                'party_size' => (int) $reservation->party_size,
                'starts_at'  => $reservation->starts_at->toIso8601String(),
                'ends_at'    => $reservation->ends_at->toIso8601String(),
                'updated_at' => $reservation->updated_at?->toIso8601String(),
            ])->all();
    }

    /** @return array<int, array<string, mixed>> */
    private function resolveWaitlist(EdgeDevice $device): array
    {
        if (! Schema::hasTable('restaurant_waitlist_entries')) {
            return [];
        }

        return DB::table('restaurant_waitlist_entries')
            ->when($device->company_id !== null, fn ($query) => $query->where('company_id', $device->company_id))
            ->whereIn('status', ['waiting', 'notified'])
            ->orderBy('requested_at')
            ->get()
            ->map(fn ($entry): array => [
                'id'                     => $entry->public_id,
                'guest_name'             => $entry->guest_name,
                'guest_phone'            => $entry->guest_phone,
                'party_size'             => (int) $entry->party_size,
                'estimated_wait_minutes' => $entry->estimated_wait_minutes === null ? null : (int) $entry->estimated_wait_minutes,
                'status'                 => strtoupper($entry->status),
                'notes'                  => $entry->notes,
                'table_id'               => $entry->table_id,
                'version'                => (int) $entry->version,
                'requested_at'           => $entry->requested_at,
                'updated_at'             => $entry->updated_at,
            ])
            ->all();
    }

    /** @param array<int, string> $roles */
    private function resolveEdgeRole(array $roles): string
    {
        $joined = implode(' ', $roles);

        return match (true) {
            str_contains($joined, 'admin'), str_contains($joined, 'manager') => 'MANAGER',
            str_contains($joined, 'cashier')                                 => 'CASHIER',
            str_contains($joined, 'captain')                                 => 'CAPTAIN',
            default                                                          => 'WAITER',
        };
    }

    /**
     * @param  array<int, string>  $roles
     * @param  array<int, string>  $permissions
     * @return array<int, string>
     */
    private function resolveEdgeCapabilities(array $roles, array $permissions): array
    {
        $all = [
            'edge.pos.access', 'edge.tables.view', 'edge.tables.order', 'edge.tables.details',
            'edge.tables.deposit', 'edge.tables.close', 'edge.tables.transfer', 'edge.tables.merge',
            'edge.waitlist.manage', 'edge.requests.review',
        ];
        $joinedRoles = implode(' ', $roles);

        if (str_contains($joinedRoles, 'admin') || str_contains($joinedRoles, 'manager')) {
            return $all;
        }

        $capabilities = ['edge.pos.access'];
        if (str_contains($joinedRoles, 'cashier')) {
            $capabilities = [...$capabilities, 'edge.tables.view', 'edge.tables.details', 'edge.tables.deposit', 'edge.tables.close'];
        }
        if (str_contains($joinedRoles, 'captain')) {
            $capabilities = $all;
        }
        if (str_contains($joinedRoles, 'waiter') || str_contains($joinedRoles, 'server')) {
            $capabilities = [...$capabilities, 'edge.tables.view', 'edge.tables.order', 'edge.tables.details', 'edge.waitlist.manage'];
        }

        foreach ($permissions as $permission) {
            if (str_contains($permission, 'restaurant_tables')) {
                $capabilities = [...$capabilities, 'edge.tables.view', 'edge.tables.order', 'edge.tables.details'];
            }
            if (str_contains($permission, 'waitlist')) {
                $capabilities[] = 'edge.waitlist.manage';
            }
            if (str_contains($permission, 'payment') || str_contains($permission, 'shift')) {
                $capabilities = [...$capabilities, 'edge.tables.deposit', 'edge.tables.close'];
            }
        }

        return array_values(array_unique($capabilities));
    }

    /** @return array<int, array<string, mixed>> */
    private function resolveTerminals(EdgeDevice $device): array
    {
        if (! Schema::hasTable('restaurant_pos_terminals')) {
            return [];
        }

        $terminals = DB::table('restaurant_pos_terminals')
            ->where('company_id', $device->company_id)
            ->where('is_active', true)
            ->where(function ($query) use ($device): void {
                $query->whereNull('edge_device_id')->orWhere('edge_device_id', $device->getKey());
            })
            ->orderBy('name')
            ->get();

        $assignments = Schema::hasTable('restaurant_pos_terminal_user_assignments')
            ? DB::table('restaurant_pos_terminal_user_assignments as assignment')
                ->join('users', 'users.id', '=', 'assignment.user_id')
                ->whereIn('assignment.terminal_id', $terminals->pluck('id'))
                ->get([
                    'assignment.terminal_id',
                    'assignment.user_id',
                    'users.name as user_name',
                    'users.email as login_identifier',
                    'assignment.order_type_codes',
                    'assignment.source_channels',
                    'assignment.can_view_all',
                ])->groupBy('terminal_id')
            : collect();

        $profileIds = $terminals->pluck('profile_id')->filter()->unique();
        $profiles = $profileIds->isNotEmpty() && Schema::hasTable('restaurant_pos_profiles')
            ? DB::table('restaurant_pos_profiles')
                ->where('company_id', $device->company_id)
                ->where('is_active', true)
                ->whereIn('id', $profileIds)
                ->pluck('enabled_order_types', 'id')
            : collect();

        return $terminals->map(fn ($terminal): array => [
            'id'                         => $terminal->public_id,
            'code'                       => $terminal->code,
            'name'                       => $terminal->name,
            'branch_id'                  => $terminal->company_id,
            'profile_id'                 => $terminal->profile_id,
            'profile_order_type_codes'   => $terminal->profile_id === null
                ? null
                : $this->parseOrderTypeCodes($profiles->get($terminal->profile_id)),
            'order_type_codes'         => json_decode($terminal->order_type_codes, true, flags: JSON_THROW_ON_ERROR),
            'source_channels'          => json_decode($terminal->source_channels, true, flags: JSON_THROW_ON_ERROR),
            'requires_user_assignment' => (bool) $terminal->requires_user_assignment,
            'settings'                 => json_decode($terminal->settings ?: '{}', true, flags: JSON_THROW_ON_ERROR),
            'users'                    => $assignments->get($terminal->id, collect())->map(fn ($assignment): array => [
                'id'               => $assignment->user_id,
                'name'             => $assignment->user_name,
                'login_identifier' => $assignment->login_identifier,
                'order_type_codes' => $assignment->order_type_codes ? json_decode($assignment->order_type_codes, true, flags: JSON_THROW_ON_ERROR) : null,
                'source_channels'  => $assignment->source_channels ? json_decode($assignment->source_channels, true, flags: JSON_THROW_ON_ERROR) : null,
                'can_view_all'     => (bool) $assignment->can_view_all,
            ])->values()->all(),
        ])->all();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function resolvePendingCloudOrders(EdgeDevice $device): array
    {
        if (! Schema::hasTable('qr_ordering_order_intents') || ! Schema::hasTable('qr_ordering_channels')) {
            return [];
        }

        return DB::table('qr_ordering_order_intents as intents')
            ->join('qr_ordering_channels as channels', 'channels.id', '=', 'intents.channel_id')
            ->join('restaurant_pos_profiles as profiles', 'profiles.id', '=', 'channels.profile_id')
            ->when($device->company_id !== null, fn ($query) => $query->where('profiles.company_id', $device->company_id))
            ->where(function ($query): void {
                $query->where('intents.status', 'pending_edge')
                    ->orWhere(function ($paymentQuery): void {
                        $paymentQuery->where('intents.status', 'awaiting_payment')
                            ->where('intents.payment_method', 'pay_at_counter');
                    });
            })
            ->orderBy('intents.submitted_at')
            ->limit(250)
            ->get([
                'intents.public_id',
                'intents.status',
                'intents.source_channel',
                'intents.payment_status',
                'intents.payment_method',
                'intents.catalog_version',
                'intents.total',
                'intents.payload',
                'intents.version',
                'intents.submitted_at',
                'profiles.company_id',
                'profiles.id as profile_id',
            ])
            ->map(fn ($intent): array => [
                'id'              => $intent->public_id,
                'status'          => $intent->status,
                'source_channel'  => $intent->source_channel,
                'payment_status'  => $intent->payment_status,
                'payment_method'  => $intent->payment_method,
                'catalog_version' => $intent->catalog_version,
                'total'           => (float) $intent->total,
                'payload'         => json_decode($intent->payload, true, flags: JSON_THROW_ON_ERROR),
                'version'         => (int) $intent->version,
                'submitted_at'    => $intent->submitted_at,
                'company_id'      => $intent->company_id,
                'profile_id'      => $intent->profile_id,
            ])->all();
    }

    /** @return array<int, array<string, mixed>> */
    private function resolveDueScheduledOrders(EdgeDevice $device): array
    {
        if (! Schema::hasTable('restaurant_pos_scheduled_orders')) {
            return [];
        }

        $orders = DB::transaction(function () use ($device): Collection {
            $now = now();
            $orders = DB::table('restaurant_pos_scheduled_orders')
                ->where('company_id', $device->company_id)
                ->whereIn('status', ['scheduled', 'released'])
                ->where('release_at', '<=', $now)
                ->where('scheduled_at', '>=', $now->copy()->subHours(12))
                ->orderBy('scheduled_at')
                ->orderBy('id')
                ->limit(250)
                ->lockForUpdate()
                ->get();
            $scheduledIds = $orders->where('status', 'scheduled')->pluck('id');
            if ($scheduledIds->isNotEmpty()) {
                DB::table('restaurant_pos_scheduled_orders')->whereIn('id', $scheduledIds)
                    ->update(['status' => 'released', 'released_at' => $now, 'updated_at' => $now]);
            }

            return $orders;
        }, 3);

        return $orders->map(fn ($order): array => [
            'id'             => $order->public_id,
            'intent_type'    => 'scheduled_order',
            'status'         => 'pending_edge',
            'source_channel' => $order->source_channel,
            'payment_status' => 'unpaid',
            'payment_method' => 'pay_at_counter',
            'total'          => (float) $order->total,
            'payload'        => json_decode($order->payload, true, flags: JSON_THROW_ON_ERROR),
            'version'        => (int) $order->version,
            'submitted_at'   => $order->created_at,
            'scheduled_at'   => Carbon::parse($order->scheduled_at)->toIso8601String(),
            'company_id'     => $order->company_id,
            'profile_id'     => $order->profile_id,
        ])->all();
    }
}
