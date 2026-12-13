<?php

namespace Webkul\RestaurantReports\Services;

use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class RestaurantOperationalReport
{
    /**
     * @param  array{company_id?: int, terminal_id?: int, user_id?: int, source_channel?: string, order_type_id?: int}  $filters
     */
    public function terminalPerformance(CarbonInterface $from, CarbonInterface $to, array $filters = []): array
    {
        if (! Schema::hasTable('restaurant_pos_order_type_assignments')
            || ! Schema::hasColumn('restaurant_pos_order_type_assignments', 'terminal_id')) {
            return ['available' => false, 'summary' => [], 'by_terminal' => [], 'by_user' => [], 'by_channel' => []];
        }

        $baseQuery = DB::table('restaurant_pos_order_type_assignments as orders')
            ->leftJoin('restaurant_pos_terminals as terminals', 'terminals.id', '=', 'orders.terminal_id')
            ->leftJoin('users', 'users.id', '=', 'orders.created_by_user_id')
            ->leftJoin('restaurant_pos_order_types as order_types', 'order_types.id', '=', 'orders.order_type_id')
            ->whereBetween(DB::raw('COALESCE(orders.source_created_at, orders.created_at)'), [$from, $to])
            ->when(isset($filters['company_id']), fn ($query) => $query->where('orders.company_id', $filters['company_id']))
            ->when(isset($filters['terminal_id']), fn ($query) => $query->where('orders.terminal_id', $filters['terminal_id']))
            ->when(isset($filters['user_id']), fn ($query) => $query->where('orders.created_by_user_id', $filters['user_id']))
            ->when(isset($filters['source_channel']), fn ($query) => $query->where('orders.source_channel', $filters['source_channel']))
            ->when(isset($filters['order_type_id']), fn ($query) => $query->where('orders.order_type_id', $filters['order_type_id']));

        $rows = $baseQuery->get([
            'orders.company_id',
            'orders.terminal_id',
            'orders.terminal_code as terminal_code_snapshot',
            'orders.terminal_name as terminal_name_snapshot',
            'orders.created_by_user_id',
            'orders.created_by_user_name',
            'orders.source_channel',
            'orders.metadata',
            'terminals.code as current_terminal_code',
            'terminals.name as current_terminal_name',
            'users.name as current_user_name',
            'order_types.code as order_type_code',
        ])->map(function ($row): object {
            $metadata = is_string($row->metadata) ? json_decode($row->metadata, true) : (array) $row->metadata;
            $row->total_sales = (float) ($metadata['total'] ?? 0);

            return $row;
        });

        $summarize = static fn ($group): array => [
            'orders_count' => $group->count(),
            'total_sales'  => round((float) $group->sum('total_sales'), 4),
        ];

        $byTerminal = $rows
            ->groupBy(fn ($row): string => $row->company_id.'|'.($row->terminal_id ?? 'unassigned'))
            ->map(function ($group) use ($summarize): array {
                $first = $group->first();

                return [
                    'company_id'   => $first->company_id,
                    'terminal_id'  => $first->terminal_id,
                    'terminal_code'=> $first->current_terminal_code ?? $first->terminal_code_snapshot ?? 'unassigned',
                    'terminal_name'=> $first->current_terminal_name ?? $first->terminal_name_snapshot ?? 'Unassigned',
                    ...$summarize($group),
                ];
            })->sortByDesc('orders_count')->values();

        $byUser = $rows
            ->groupBy(fn ($row): string => (string) ($row->created_by_user_id ?? 'unassigned'))
            ->map(function ($group) use ($summarize): array {
                $first = $group->first();

                return [
                    'user_id'   => $first->created_by_user_id,
                    'user_name' => $first->current_user_name ?? $first->created_by_user_name ?? 'Unassigned',
                    ...$summarize($group),
                ];
            })->sortByDesc('orders_count')->values();

        $byChannel = $rows
            ->groupBy(fn ($row): string => $row->source_channel.'|'.$row->order_type_code)
            ->map(function ($group) use ($summarize): array {
                $first = $group->first();

                return [
                    'source_channel' => $first->source_channel,
                    'order_type'     => $first->order_type_code,
                    ...$summarize($group),
                ];
            })->sortByDesc('orders_count')->values();

        return [
            'available'   => true,
            'period'      => ['from' => $from->toIso8601String(), 'to' => $to->toIso8601String()],
            'filters'     => $filters,
            'summary'     => $summarize($rows),
            'by_terminal' => $byTerminal,
            'by_user'     => $byUser,
            'by_channel'  => $byChannel,
        ];
    }

    public function overview(CarbonInterface $from, CarbonInterface $to, array $filters = []): array
    {
        return [
            'period'                   => ['from' => $from->toIso8601String(), 'to' => $to->toIso8601String()],
            'filters'                  => $filters,
            'qr_orders'                => $this->statusSummary('qr_ordering_order_intents', 'submitted_at', $from, $to, true, 'total', $filters),
            'kds_tickets'              => $this->statusSummary('restaurant_kds_ticket_projections', 'source_created_at', $from, $to, false, 'total', $filters),
            'table_sessions'           => $this->statusSummary('restaurant_table_session_projections', 'source_updated_at', $from, $to, false, 'total', $filters),
            'delivery_tasks'           => $this->statusSummary('delivery_task_projections', 'source_updated_at', $from, $to, false, 'total', $filters),
            'reservations'             => $this->statusSummary('restaurant_reservations', 'starts_at', $from, $to, true, 'deposit_amount', $filters),
            'external_delivery_orders' => $this->statusSummary('delivery_external_orders', 'received_at', $from, $to, false, 'total', $filters),
        ];
    }

    public function operationalPerformance(CarbonInterface $from, CarbonInterface $to, array $filters = []): array
    {
        return [
            'period'        => ['from' => $from->toIso8601String(), 'to' => $to->toIso8601String()],
            'filters'       => $filters,
            'pos'           => $this->terminalPerformance($from, $to, $filters),
            'shifts'        => $this->shiftPerformance($from, $to, $filters),
            'kds'           => $this->kdsPerformance($from, $to, $filters),
            'delivery'      => $this->deliveryPerformance($from, $to, $filters),
            'tables'        => $this->tablePerformance($from, $to, $filters),
            'qr_ordering'   => $this->qrPerformance($from, $to, $filters),
            'edge_sync'     => $this->edgeSyncHealth($filters),
        ];
    }

    public function comprehensiveReports(CarbonInterface $from, CarbonInterface $to, array $filters = []): array
    {
        return [
            'period'      => ['from' => $from->toIso8601String(), 'to' => $to->toIso8601String(), 'business_timezone' => 'Africa/Cairo'],
            'filters'     => $filters,
            'sales'       => $this->salesDetails($from, $to, $filters),
            'daily_sales' => $this->dailyPostedSales($from, $to, $filters),
            'inventory'   => $this->inventoryDetails($from, $to, $filters),
            'kds'         => $this->kdsPerformance($from, $to, $filters),
            'delivery'    => $this->deliveryPerformance($from, $to, $filters),
            'tables'      => $this->tablePerformance($from, $to, $filters),
            'qr_ordering' => $this->qrPerformance($from, $to, $filters),
            'shifts'      => $this->shiftPerformance($from, $to, $filters),
            'edge_sync'   => $this->edgeSyncDetails($from, $to, $filters),
        ];
    }

    public function dailyPostedSales(CarbonInterface $from, CarbonInterface $to, array $filters = [], bool $includeProducts = true, bool $includeChannelMargin = false): array
    {
        if (! Schema::hasTable('accounts_account_moves') || ! Schema::hasTable('accounts_account_move_lines')
            || ! Schema::hasColumn('restaurant_pos_order_type_assignments', 'company_id')) {
            return ['available' => false, 'days' => [], 'products' => [], 'cost_centers' => [], 'channel_margin' => []];
        }

        $source = DB::table('accounts_account_moves as documents')
            ->leftJoin('accounts_account_moves as originals', function ($join): void {
                $join->on('originals.id', '=', 'documents.reversed_entry_id')
                    ->on('originals.company_id', '=', 'documents.company_id');
            })
            ->join('restaurant_pos_order_type_assignments as orders', function ($join): void {
                $join->on('orders.company_id', '=', 'documents.company_id')
                    ->whereRaw("CONCAT('POS-', orders.order_number) = COALESCE(originals.reference, documents.reference)");
            })
            ->where('documents.state', 'posted')
            ->whereIn('documents.move_type', ['out_invoice', 'out_refund'])
            ->where(function ($query): void {
                $query->where('documents.move_type', 'out_invoice')
                    ->orWhereNotNull('originals.id');
            })
            ->whereBetween('documents.date', [
                $from->copy()->setTimezone('Africa/Cairo')->toDateString(),
                $to->copy()->setTimezone('Africa/Cairo')->toDateString(),
            ])
            ->when(isset($filters['company_id']), fn ($query) => $query->where('documents.company_id', $filters['company_id']))
            ->when(isset($filters['currency_id']), fn ($query) => $query->where('documents.currency_id', $filters['currency_id']))
            ->when(isset($filters['source_channel']), fn ($query) => $query->where('orders.source_channel', $filters['source_channel']))
            ->when(isset($filters['terminal_id']), fn ($query) => $query->where('orders.terminal_id', $filters['terminal_id']))
            ->when(isset($filters['user_id']), fn ($query) => $query->where('orders.created_by_user_id', $filters['user_id']))
            ->when(isset($filters['order_type_id']), fn ($query) => $query->where('orders.order_type_id', $filters['order_type_id']));

        $dimensions = ['documents.date', 'documents.company_id', 'documents.currency_id', 'orders.source_channel'];
        $days = (clone $source)->select($dimensions)
            ->selectRaw("SUM(CASE WHEN documents.move_type = 'out_invoice' THEN 1 ELSE 0 END) AS sales_count")
            ->selectRaw("SUM(CASE WHEN documents.move_type = 'out_refund' THEN 1 ELSE 0 END) AS refund_count")
            ->selectRaw("SUM(CASE WHEN documents.move_type = 'out_invoice' THEN ABS(documents.amount_untaxed) ELSE 0 END) AS sales_before_tax")
            ->selectRaw("SUM(CASE WHEN documents.move_type = 'out_refund' THEN ABS(documents.amount_untaxed) ELSE 0 END) AS refunds_before_tax")
            ->selectRaw("SUM(CASE WHEN documents.move_type = 'out_refund' THEN -ABS(documents.amount_untaxed) ELSE ABS(documents.amount_untaxed) END) AS net_before_tax")
            ->groupBy($dimensions)->orderBy('documents.date')->orderBy('documents.company_id')->orderBy('orders.source_channel')->orderBy('documents.currency_id')
            ->get();

        $channelMargin = $includeProducts || $includeChannelMargin ? $this->postedSalesChannelMargin(clone $source) : [];
        $lines = $source->join('accounts_account_move_lines as lines', 'lines.move_id', '=', 'documents.id')
            ->where('lines.display_type', 'product');
        $products = $includeProducts ? (clone $lines)->whereNotNull('lines.product_id')
            ->select([...$dimensions, 'lines.product_id', 'lines.uom_id'])
            ->selectRaw("SUM(CASE WHEN documents.move_type = 'out_refund' THEN -lines.quantity ELSE lines.quantity END) AS net_quantity")
            ->selectRaw("SUM(CASE WHEN documents.move_type = 'out_refund' THEN -ABS(lines.price_subtotal) ELSE lines.price_subtotal END) AS net_before_tax")
            ->groupBy([...$dimensions, 'lines.product_id', 'lines.uom_id'])
            ->orderBy('documents.date')->orderBy('documents.company_id')->orderBy('orders.source_channel')->orderBy('documents.currency_id')
            ->orderBy('lines.product_id')->orderBy('lines.uom_id')
            ->get()->all() : [];

        return [
            'available'      => true,
            'days'           => $days->all(),
            'products'       => $products,
            'cost_centers'   => $includeProducts ? $this->postedSaleCostCenters($lines, $dimensions) : [],
            'channel_margin' => $channelMargin,
        ];
    }

    private function postedSalesChannelMargin(Builder $source): array
    {
        $groups = [];
        $rows = $source->select([
            'documents.id as document_id', 'documents.date', 'documents.company_id', 'documents.currency_id',
            'documents.amount_untaxed', 'documents.move_type', 'orders.source_channel', 'orders.metadata',
        ])->lazyById(1000, 'documents.id', 'document_id');

        foreach ($rows as $row) {
            $dimensions = [
                'date'           => $row->date,
                'company_id'     => $row->company_id,
                'currency_id'    => $row->currency_id,
                'source_channel' => $row->source_channel,
            ];
            $key = json_encode(array_values($dimensions), JSON_THROW_ON_ERROR);
            $groups[$key] ??= $dimensions + ['net_before_tax' => 0, 'commission' => 0, 'delivery_cost' => 0, 'sales_missing_costs' => 0];
            $sale = $row->move_type === 'out_invoice';
            $amount = (int) round(abs((float) $row->amount_untaxed) * 10000);
            $groups[$key]['net_before_tax'] += $sale ? $amount : -$amount;
            if (! $sale) {
                continue;
            }

            $costs = json_decode((string) $row->metadata, true)['channel_costs'] ?? [];
            if ((int) ($costs['invoice_id'] ?? 0) !== (int) $row->document_id
                || (int) ($costs['currency_id'] ?? 0) !== (int) $row->currency_id
                || ! is_numeric($costs['commission'] ?? null) || ! is_numeric($costs['delivery_cost'] ?? null)) {
                $groups[$key]['sales_missing_costs']++;

                continue;
            }

            $groups[$key]['commission'] += (int) round((float) $costs['commission'] * 10000);
            $groups[$key]['delivery_cost'] += (int) round((float) $costs['delivery_cost'] * 10000);
        }

        ksort($groups);

        return array_values(array_map(static function (array $group): array {
            $group['net_after_channel_costs'] = $group['sales_missing_costs'] === 0
                ? ($group['net_before_tax'] - $group['commission'] - $group['delivery_cost']) / 10000 : null;

            foreach (['net_before_tax', 'commission', 'delivery_cost'] as $field) {
                $group[$field] /= 10000;
            }

            return $group;
        }, $groups));
    }

    private function postedSaleCostCenters(Builder $lines, array $dimensions): array
    {
        if (! Schema::hasColumn('accounts_account_move_lines', 'analytic_distribution')) {
            return [];
        }

        $groups = [];
        $rows = $lines->select([...$dimensions, 'lines.id as line_id', 'lines.product_id', 'lines.analytic_distribution'])
            ->selectRaw("CASE WHEN documents.move_type = 'out_refund' THEN -lines.price_subtotal ELSE lines.price_subtotal END AS net_before_tax")
            ->lazyById(1000, 'lines.id', 'line_id');

        foreach ($rows as $row) {
            $weights = $this->costCenterWeights($row->analytic_distribution);
            $rowDimensions = [
                'date'           => $row->date,
                'company_id'     => $row->company_id,
                'currency_id'    => $row->currency_id,
                'source_channel' => $row->source_channel,
                'product_id'     => $row->product_id,
            ];
            $lineAmount = (int) round((float) $row->net_before_tax * 10000);
            $remainingAmount = $lineAmount;
            $remainingWeight = array_sum($weights);
            $lastCenter = array_key_last($weights);
            foreach ($weights as $center => $weight) {
                $amount = $center === $lastCenter ? $remainingAmount : (int) round($remainingAmount * $weight / $remainingWeight);
                $remainingAmount -= $amount;
                $remainingWeight -= $weight;
                $group = $rowDimensions + ['cost_center_key' => $center === '' ? null : (string) $center];
                $key = json_encode(array_values($group), JSON_THROW_ON_ERROR);
                $groups[$key] ??= $group + ['units' => 0];
                $groups[$key]['units'] += $amount;
            }
        }

        ksort($groups);

        return array_values(array_map(static function (array $group): array {
            $group['net_before_tax'] = $group['units'] / 10000;
            unset($group['units']);

            return $group;
        }, $groups));
    }

    private function costCenterWeights(?string $distribution): array
    {
        $decoded = json_decode($distribution ?? '{}');
        $weights = [];
        foreach ($decoded instanceof \stdClass ? (array) $decoded : [] as $center => $weight) {
            if (preg_match('/^\d+(,\d+)*$/', (string) $center) && is_numeric($weight) && (float) $weight >= 0.000001 && (float) $weight <= 100) {
                $weights[$center] = (float) $weight;
            }
        }

        $total = array_sum($weights);
        if ($total > 100.000001 || $weights === []) {
            return ['' => 100.0];
        }

        ksort($weights, SORT_NATURAL);
        if (100 - $total >= 0.000001) {
            $weights[''] = 100 - $total;
        }

        return $weights;
    }

    private function salesDetails(CarbonInterface $from, CarbonInterface $to, array $filters): array
    {
        if (! Schema::hasTable('restaurant_pos_order_type_assignments')) {
            return ['available' => false];
        }

        $rows = DB::table('restaurant_pos_order_type_assignments')
            ->whereBetween(DB::raw('COALESCE(source_created_at, created_at)'), [$from, $to])
            ->when(isset($filters['company_id']), fn ($query) => $query->where('company_id', $filters['company_id']))
            ->get(['order_uuid', 'order_number', 'source_channel', 'metadata', 'source_created_at', 'created_at'])
            ->unique(fn ($row): string => (string) ($row->order_uuid ?? $row->order_number))
            ->map(function ($row): object {
                $row->metadata = is_string($row->metadata) ? (json_decode($row->metadata, true) ?: []) : (array) $row->metadata;
                $row->business_at = Carbon::parse($row->source_created_at ?? $row->created_at)->setTimezone('Africa/Cairo');

                return $row;
            });

        $items = $rows->flatMap(function ($row): array {
            return collect($row->metadata['items'] ?? [])->map(function (array $item) use ($row): array {
                $quantity = (float) ($item['quantity'] ?? 1);
                $unitPrice = (float) ($item['unit_price'] ?? $item['price'] ?? 0);

                return [
                    'id'            => $item['item_id'] ?? $item['product_id'] ?? $item['menu_item_id'] ?? null,
                    'name'          => $item['name'] ?? $item['product_name'] ?? 'Unknown',
                    'quantity'      => $quantity,
                    'revenue'       => $quantity * $unitPrice,
                    'modifiers'     => $item['modifiers'] ?? $item['modifier_options'] ?? [],
                    'combo_choices' => $item['combo_choices'] ?? $item['combo_components'] ?? [],
                    'order_number'  => $row->order_number,
                ];
            })->all();
        });

        $summarizeItems = static fn ($group): array => [
            'item_id'  => $group->first()['id'],
            'name'     => $group->first()['name'],
            'quantity' => round((float) $group->sum('quantity'), 4),
            'revenue'  => round((float) $group->sum('revenue'), 4),
        ];

        return [
            'available'     => true,
            'orders_count'  => $rows->count(),
            'gross_sales'   => round((float) $rows->sum(fn ($row): float => (float) ($row->metadata['total'] ?? 0)), 4),
            'discounts'     => round((float) $rows->sum(fn ($row): float => (float) ($row->metadata['discount_total'] ?? $row->metadata['discount'] ?? 0)), 4),
            'voided_orders' => $rows->filter(fn ($row): bool => in_array(strtolower((string) ($row->metadata['status'] ?? $row->metadata['order_status'] ?? '')), ['voided', 'cancelled'], true))->count(),
            'by_hour'       => $rows->groupBy(fn ($row): string => $row->business_at->format('Y-m-d H:00'))->map(fn ($group, string $hour): array => [
                'hour'         => $hour,
                'orders_count' => $group->count(),
                'sales'        => round((float) $group->sum(fn ($row): float => (float) ($row->metadata['total'] ?? 0)), 4),
            ])->values()->all(),
            'by_channel' => $rows->groupBy('source_channel')->map(fn ($group, string $channel): array => [
                'channel'      => $channel,
                'orders_count' => $group->count(),
                'sales'        => round((float) $group->sum(fn ($row): float => (float) ($row->metadata['total'] ?? 0)), 4),
            ])->values()->all(),
            'by_payment_method' => $rows->groupBy(fn ($row): string => (string) ($row->metadata['payment_method'] ?? 'unknown'))->map(fn ($group, string $method): array => [
                'payment_method' => $method,
                'orders_count'   => $group->count(),
                'sales'          => round((float) $group->sum(fn ($row): float => (float) ($row->metadata['total'] ?? 0)), 4),
            ])->values()->all(),
            'top_items'     => $items->groupBy(fn (array $item): string => (string) ($item['id'] ?? $item['name']))->map($summarizeItems)->sortByDesc('revenue')->values()->take(100)->all(),
            'modifiers'     => $items->flatMap(fn (array $item): array => (array) $item['modifiers'])->countBy(fn ($modifier): string => is_array($modifier) ? (string) ($modifier['name'] ?? $modifier['id'] ?? 'unknown') : (string) $modifier)->sortDesc()->all(),
            'combo_choices' => $items->flatMap(fn (array $item): array => (array) $item['combo_choices'])->countBy(fn ($choice): string => is_array($choice) ? (string) ($choice['name'] ?? $choice['id'] ?? 'unknown') : (string) $choice)->sortDesc()->all(),
        ];
    }

    private function inventoryDetails(CarbonInterface $from, CarbonInterface $to, array $filters): array
    {
        if (! Schema::hasTable('restaurant_pos_inventory_consumptions')) {
            return ['available' => false];
        }

        $consumption = DB::table('restaurant_pos_inventory_consumptions')
            ->whereBetween('created_at', [$from, $to])
            ->when(isset($filters['company_id']), fn ($query) => $query->where('company_id', $filters['company_id']))
            ->get();
        $waste = Schema::hasTable('restaurant_pos_inventory_wastes')
            ? DB::table('restaurant_pos_inventory_wastes')->whereBetween('created_at', [$from, $to])->when(isset($filters['company_id']), fn ($query) => $query->where('company_id', $filters['company_id']))->get()
            : collect();
        $consumedCost = (float) $consumption->where('state', 'consumed')->sum('total_cost');
        $reversedCost = (float) $consumption->where('state', 'reversed')->sum('total_cost');
        $wasteCost = (float) $waste->sum('cost_amount');

        return [
            'available'                    => true,
            'theoretical_consumption_cost' => round($consumedCost - $reversedCost, 4),
            'waste_cost'                   => round($wasteCost, 4),
            'actual_cost_including_waste'  => round($consumedCost - $reversedCost + $wasteCost, 4),
            'cost_variance'                => round($wasteCost, 4),
            'reversed_cost'                => round($reversedCost, 4),
            'by_ingredient'                => $consumption->groupBy('raw_product_id')->map(fn ($group, int|string $productId): array => [
                'product_id'        => (int) $productId,
                'quantity_consumed' => round((float) $group->where('state', 'consumed')->sum('quantity_consumed'), 4),
                'quantity_reversed' => round((float) $group->where('state', 'reversed')->sum('quantity_consumed'), 4),
                'net_cost'          => round((float) $group->where('state', 'consumed')->sum('total_cost') - (float) $group->where('state', 'reversed')->sum('total_cost'), 4),
            ])->values()->all(),
            'waste_by_reason' => $waste->groupBy('reason')->map(fn ($group, string $reason): array => [
                'reason'      => $reason,
                'occurrences' => $group->count(),
                'quantity'    => round((float) $group->sum('quantity'), 4),
                'cost'        => round((float) $group->sum('cost_amount'), 4),
            ])->values()->all(),
        ];
    }

    private function edgeSyncDetails(CarbonInterface $from, CarbonInterface $to, array $filters): array
    {
        $health = $this->edgeSyncHealth($filters);

        if (! ($health['available'] ?? false)) {
            return $health + [
                'received_events'                => 0,
                'failed_events'                  => 0,
                'average_ingestion_delay_seconds'=> 0.0,
                'outbox_pending'                 => 0,
                'outbox_failed'                  => 0,
                'offline_duration_seconds'       => [],
            ];
        }

        $inbox = Schema::hasTable('sync_inbox_events')
            ? DB::table('sync_inbox_events as events')->join('edge_devices as devices', 'devices.id', '=', 'events.source_edge_device_id')->whereBetween('events.occurred_at', [$from, $to])->when(isset($filters['company_id']), fn ($query) => $query->where('devices.company_id', $filters['company_id']))
            : null;
        $outbox = Schema::hasTable('sync_outbox_messages')
            ? DB::table('sync_outbox_messages as messages')->join('edge_devices as devices', 'devices.id', '=', 'messages.target_edge_device_id')->whereBetween('messages.created_at', [$from, $to])->when(isset($filters['company_id']), fn ($query) => $query->where('devices.company_id', $filters['company_id']))
            : null;
        $heartbeatRows = Schema::hasTable('edge_device_heartbeats')
            ? DB::table('edge_device_heartbeats')->whereBetween('observed_at', [$from, $to])->when(isset($filters['company_id']), fn ($query) => $query->where('company_id', $filters['company_id']))->get()
            : collect();
        $periodMinutes = max(1, (int) ceil($from->diffInSeconds($to) / 60));
        $uptimeByDevice = $heartbeatRows->groupBy('edge_device_id')->map(fn ($rows, int|string $deviceId): array => [
            'edge_device_id'        => (int) $deviceId,
            'observed_minutes'      => $rows->unique('minute_bucket')->count(),
            'uptime_percent'        => round(min(100, $rows->unique('minute_bucket')->count() * 100 / $periodMinutes), 2),
            'average_latency_ms'    => round((float) $rows->whereNotNull('latency_ms')->average('latency_ms'), 2),
            'peak_pending_sync'     => (int) $rows->max('pending_sync_count'),
            'heartbeat_error_count' => $rows->where('has_sync_error', true)->count(),
        ])->values()->all();

        return $health + [
            'received_events'                  => $inbox ? (clone $inbox)->count() : 0,
            'failed_events'                    => $inbox ? (clone $inbox)->where('events.status', 'failed')->count() : 0,
            'average_ingestion_delay_seconds'  => $inbox ? round((float) (clone $inbox)->whereNotNull('events.applied_at')->get(['events.occurred_at', 'events.applied_at'])->average(fn ($event): int => max(0, Carbon::parse($event->occurred_at)->diffInSeconds(Carbon::parse($event->applied_at)))), 2) : 0.0,
            'outbox_pending'                   => $outbox ? (clone $outbox)->whereNotIn('messages.status', ['acked', 'completed'])->count() : 0,
            'outbox_failed'                    => $outbox ? (clone $outbox)->whereNotNull('messages.last_error')->count() : 0,
            'offline_duration_seconds'         => collect($health['devices'])->mapWithKeys(fn (array $device): array => [(string) $device['id'] => $device['status'] === 'offline' && $device['last_seen_at'] !== null ? Carbon::parse($device['last_seen_at'])->diffInSeconds(now()) : 0])->all(),
            'heartbeat_samples'                => $heartbeatRows->count(),
            'uptime_by_device'                 => $uptimeByDevice,
        ];
    }

    private function shiftPerformance(CarbonInterface $from, CarbonInterface $to, array $filters): array
    {
        if (! Schema::hasTable('shifts') || ! Schema::hasTable('shift_reconciliations')) {
            return ['available' => false];
        }

        $query = DB::table('shift_reconciliations as reconciliations')
            ->join('shifts', 'shifts.id', '=', 'reconciliations.shift_id')
            ->whereBetween('shifts.closed_at', [$from, $to])
            ->when(isset($filters['company_id']), fn ($query) => $query->where('shifts.company_id', $filters['company_id']));

        $rows = $query->get();
        $movements = collect();

        if (Schema::hasTable('cash_movements')) {
            $movements = DB::table('cash_movements')
                ->whereBetween('created_at', [$from, $to])
                ->when(isset($filters['company_id']), fn ($query) => $query->where('company_id', $filters['company_id']))
                ->select('type', DB::raw('COUNT(*) as movements_count'), DB::raw('SUM(amount) as total_amount'))
                ->groupBy('type')
                ->get();
        }

        return [
            'available'       => true,
            'closed_shifts'   => $rows->count(),
            'gross_sales'     => round((float) $rows->sum('gross_sales_total'), 4),
            'net_sales'       => round((float) $rows->sum('net_sales_total'), 4),
            'discounts'       => round((float) $rows->sum('total_discounts_given'), 4),
            'cash_sales'      => round((float) $rows->sum('cash_sales_total'), 4),
            'cash_returns'    => round((float) $rows->sum('cash_returns_total'), 4),
            'card_sales'      => round((float) $rows->sum('card_sales_total'), 4),
            'other_sales'     => round((float) $rows->sum('other_sales_total'), 4),
            'cash_variance'   => round((float) $rows->sum('cash_variance'), 4),
            'shortages_count' => $rows->where('cash_variance', '<', 0)->count(),
            'overages_count'  => $rows->where('cash_variance', '>', 0)->count(),
            'cash_movements'  => $movements->map(fn ($row): array => [
                'type'   => $row->type,
                'count'  => (int) $row->movements_count,
                'amount' => round((float) $row->total_amount, 4),
            ])->values()->all(),
        ];
    }

    private function kdsPerformance(CarbonInterface $from, CarbonInterface $to, array $filters): array
    {
        if (! Schema::hasTable('restaurant_kds_ticket_projections')) {
            return ['available' => false];
        }

        $query = DB::table('restaurant_kds_ticket_projections as tickets')
            ->join('restaurant_kds_stations as stations', 'stations.id', '=', 'tickets.station_id')
            ->join('restaurant_pos_profiles as profiles', 'profiles.id', '=', 'stations.profile_id')
            ->whereBetween('tickets.source_created_at', [$from, $to])
            ->when(isset($filters['company_id']), fn ($query) => $query->where('profiles.company_id', $filters['company_id']));

        $rows = $query->get(['tickets.edge_ticket_id', 'tickets.status', 'tickets.payload', 'tickets.source_created_at', 'tickets.source_updated_at', 'stations.id as station_id', 'stations.name as station_name', 'stations.target_seconds']);
        $withDuration = $rows->map(function ($row): object {
            $row->duration_seconds = max(0, Carbon::parse($row->source_created_at)->diffInSeconds(Carbon::parse($row->source_updated_at)));
            $row->is_late = $row->duration_seconds > (int) $row->target_seconds;

            return $row;
        });

        return [
            'available'                    => true,
            'tickets_count'                => $rows->unique('edge_ticket_id')->count(),
            'average_preparation_seconds'  => $withDuration->isEmpty() ? 0 : (int) round($withDuration->average('duration_seconds')),
            'late_tickets_count'           => $withDuration->where('is_late', true)->count(),
            'sla_compliance_rate'          => $withDuration->isEmpty() ? 0.0 : round($withDuration->where('is_late', false)->count() * 100 / $withDuration->count(), 2),
            'by_status'                    => $rows->countBy('status')->all(),
            'by_station'                   => $withDuration->groupBy('station_id')->map(function ($stationRows): array {
                $first = $stationRows->first();

                return [
                    'station_id'                  => $first->station_id,
                    'station_name'                => $first->station_name,
                    'tickets_count'               => $stationRows->unique('edge_ticket_id')->count(),
                    'average_preparation_seconds' => (int) round($stationRows->average('duration_seconds')),
                    'late_tickets_count'          => $stationRows->where('is_late', true)->count(),
                    'sla_compliance_rate'         => round($stationRows->where('is_late', false)->count() * 100 / $stationRows->count(), 2),
                ];
            })->values()->all(),
            'by_item'                      => $withDuration->flatMap(function ($row): array {
                $payload = is_string($row->payload) ? (json_decode($row->payload, true) ?: []) : (array) $row->payload;

                return collect($payload['items'] ?? [])->map(fn (array $item): array => [
                    'item'             => $item['name'] ?? $item['product_name'] ?? $item['product_id'] ?? 'unknown',
                    'duration_seconds' => $row->duration_seconds,
                    'is_late'          => $row->is_late,
                ])->all();
            })->groupBy('item')->map(fn ($itemRows, string $item): array => [
                'item'                        => $item,
                'tickets_count'               => $itemRows->count(),
                'average_preparation_seconds' => (int) round($itemRows->average('duration_seconds')),
                'late_count'                  => $itemRows->where('is_late', true)->count(),
            ])->values()->all(),
        ];
    }

    private function deliveryPerformance(CarbonInterface $from, CarbonInterface $to, array $filters): array
    {
        if (! Schema::hasTable('delivery_task_projections')) {
            return ['available' => false];
        }

        $query = DB::table('delivery_task_projections as tasks')
            ->leftJoin('delivery_drivers as drivers', 'drivers.id', '=', 'tasks.driver_id')
            ->leftJoin('delivery_zones as zones', 'zones.id', '=', 'tasks.zone_id')
            ->whereBetween('tasks.source_updated_at', [$from, $to])
            ->when(isset($filters['company_id']), fn ($query) => $query->where('tasks.company_id', $filters['company_id']));

        $rows = $query->get(['tasks.edge_task_id', 'tasks.status', 'tasks.driver_id', 'tasks.zone_id', 'tasks.delivery_fee', 'tasks.cod_amount', 'tasks.dispatched_at', 'tasks.delivered_at', 'tasks.cod_settled_at', 'drivers.name as driver_name', 'zones.name as zone_name']);
        $delivered = $rows->filter(fn ($row): bool => $row->dispatched_at !== null && $row->delivered_at !== null);

        return [
            'available'                 => true,
            'tasks_count'               => $rows->unique('edge_task_id')->count(),
            'by_status'                 => $rows->countBy('status')->all(),
            'delivery_fees'             => round((float) $rows->sum('delivery_fee'), 4),
            'cod_total'                 => round((float) $rows->sum('cod_amount'), 4),
            'cod_unsettled'             => round((float) $rows->whereNull('cod_settled_at')->sum('cod_amount'), 4),
            'failed_or_cancelled'       => $rows->whereIn('status', ['failed', 'cancelled', 'returned'])->count(),
            'average_delivery_seconds'  => $delivered->isEmpty() ? 0 : (int) round($delivered->average(fn ($row): int => Carbon::parse($row->dispatched_at)->diffInSeconds(Carbon::parse($row->delivered_at)))),
            'by_driver'                 => $rows->whereNotNull('driver_id')->groupBy('driver_id')->map(function ($driverRows): array {
                $first = $driverRows->first();

                return [
                    'driver_id'       => $first->driver_id,
                    'driver_name'     => $first->driver_name,
                    'tasks_count'     => $driverRows->count(),
                    'delivered_count' => $driverRows->where('status', 'delivered')->count(),
                    'cod_unsettled'   => round((float) $driverRows->whereNull('cod_settled_at')->sum('cod_amount'), 4),
                ];
            })->values()->all(),
            'by_zone'                   => $rows->groupBy(fn ($row): string => (string) ($row->zone_id ?? 'unassigned'))->map(function ($zoneRows): array {
                $first = $zoneRows->first();

                return [
                    'zone_id'         => $first->zone_id,
                    'zone_name'       => $first->zone_name ?? 'Unassigned',
                    'tasks_count'     => $zoneRows->count(),
                    'delivered_count' => $zoneRows->where('status', 'delivered')->count(),
                    'failed_count'    => $zoneRows->whereIn('status', ['failed', 'cancelled', 'returned'])->count(),
                    'delivery_fees'   => round((float) $zoneRows->sum('delivery_fee'), 4),
                ];
            })->values()->all(),
        ];
    }

    private function tablePerformance(CarbonInterface $from, CarbonInterface $to, array $filters): array
    {
        if (! Schema::hasTable('restaurant_table_session_projections')) {
            return ['available' => false];
        }

        $query = DB::table('restaurant_table_session_projections as sessions')
            ->join('restaurant_tables as tables', 'tables.id', '=', 'sessions.table_id')
            ->join('restaurant_floors as floors', 'floors.id', '=', 'tables.floor_id')
            ->when(isset($filters['company_id']), fn ($query) => $query->where('floors.company_id', $filters['company_id']));

        $rows = (clone $query)->whereBetween('sessions.source_updated_at', [$from, $to])
            ->get(['sessions.edge_session_id', 'sessions.status', 'sessions.guest_count', 'sessions.source_updated_at', 'sessions.created_at']);
        $closed = $rows->whereIn('status', ['closed', 'completed']);
        $activeTables = DB::table('restaurant_tables as tables')
            ->join('restaurant_floors as floors', 'floors.id', '=', 'tables.floor_id')
            ->where('tables.is_active', true)
            ->where('floors.is_active', true)
            ->when(isset($filters['company_id']), fn ($query) => $query->where('floors.company_id', $filters['company_id']))
            ->pluck('floors.company_id', 'tables.id');
        $totalTables = $activeTables->count();
        $occupiedTables = [];
        foreach ((clone $query)
            ->whereIn('sessions.status', ['seated', 'ordering', 'served'])
            ->select('sessions.table_id', 'sessions.payload', 'floors.company_id')
            ->cursor() as $session) {
            $payload = json_decode($session->payload ?? '{}', true);
            $tableIds = $payload['table_ids'] ?? [];
            foreach ([$session->table_id, ...(is_array($tableIds) ? $tableIds : [])] as $tableId) {
                if ((is_int($tableId) || (is_string($tableId) && ctype_digit($tableId)))
                    && (int) $activeTables->get((int) $tableId) === (int) $session->company_id) {
                    $occupiedTables[(int) $tableId] = true;
                }
            }
        }
        $reservations = $this->statusSummary('restaurant_reservations', 'starts_at', $from, $to, true, 'deposit_amount', $filters);

        return [
            'available'                => true,
            'sessions_count'           => $rows->unique('edge_session_id')->count(),
            'by_status'                => $rows->countBy('status')->all(),
            'guest_covers'             => (int) $rows->sum('guest_count'),
            'average_guests'           => $rows->isEmpty() ? 0.0 : round((float) $rows->average('guest_count'), 2),
            'average_session_seconds'  => $closed->isEmpty() ? 0 : (int) round($closed->average(fn ($row): int => Carbon::parse($row->created_at)->diffInSeconds(Carbon::parse($row->source_updated_at)))),
            'tables_count'             => $totalTables,
            'current_occupancy_rate'   => $totalTables === 0 ? 0.0 : round(count($occupiedTables) * 100 / $totalTables, 2),
            'table_turnover'           => $totalTables === 0 ? 0.0 : round($closed->count() / $totalTables, 2),
            'reservations'             => $reservations,
            'reservation_no_show_count'=> (int) ($reservations['by_status']['no_show'] ?? 0),
            'waitlist'                 => $this->waitlistPerformance($from, $to, $filters),
        ];
    }

    private function waitlistPerformance(CarbonInterface $from, CarbonInterface $to, array $filters): array
    {
        if (! Schema::hasTable('restaurant_waitlist_entries')) {
            return ['available' => false];
        }

        $entries = DB::table('restaurant_waitlist_entries')
            ->whereBetween('requested_at', [$from, $to])
            ->when(isset($filters['company_id']), fn ($query) => $query->where('company_id', $filters['company_id']));
        $counts = (clone $entries)->selectRaw('status, COUNT(*) as entry_count')->groupBy('status')->pluck('entry_count', 'status');
        $timedEntries = 0;
        $totalWaitSeconds = 0;
        foreach ($entries->where('status', 'seated')->whereColumn('seated_at', '>=', 'requested_at')
            ->select('requested_at', 'seated_at')->cursor() as $entry) {
            $totalWaitSeconds += (int) Carbon::parse($entry->requested_at)->diffInSeconds(Carbon::parse($entry->seated_at));
            $timedEntries++;
        }

        return [
            'available'            => true,
            'entries_count'        => (int) $counts->sum(),
            'by_status'            => $counts->map(fn ($count): int => (int) $count)->all(),
            'timed_seated_count'   => $timedEntries,
            'average_wait_seconds' => $timedEntries === 0 ? null : (int) round($totalWaitSeconds / $timedEntries),
        ];
    }

    private function qrPerformance(CarbonInterface $from, CarbonInterface $to, array $filters): array
    {
        if (! Schema::hasTable('qr_ordering_order_intents')) {
            return ['available' => false];
        }

        $query = DB::table('qr_ordering_order_intents')
            ->whereBetween('submitted_at', [$from, $to]);

        if (isset($filters['company_id'])) {
            $this->applyCompanyFilter($query, 'qr_ordering_order_intents', (int) $filters['company_id']);
        }

        $columns = ['status', 'total'];
        if (Schema::hasColumn('qr_ordering_order_intents', 'channel_id')) {
            $columns[] = 'channel_id';
        }
        if (Schema::hasColumn('qr_ordering_order_intents', 'payload')) {
            $columns[] = 'payload';
        }
        if (Schema::hasColumn('qr_ordering_order_intents', 'payment_status')) {
            $columns[] = 'payment_status';
            $columns[] = 'payment_method';
        }

        $rows = $query->get($columns);
        $submitted = $rows->count();
        $accepted = $rows->where('status', 'accepted');

        return [
            'available'         => true,
            'submitted'         => $submitted,
            'accepted'          => $accepted->count(),
            'rejected'          => $rows->where('status', 'rejected')->count(),
            'pending'           => $rows->whereNotIn('status', ['accepted', 'rejected', 'cancelled'])->count(),
            'conversion_rate'   => $submitted === 0 ? 0.0 : round($accepted->count() * 100 / $submitted, 2),
            'accepted_total'    => round((float) $accepted->sum('total'), 4),
            'by_status'         => $rows->countBy('status')->all(),
            'by_payment_status' => in_array('payment_status', $columns, true) ? $rows->countBy('payment_status')->all() : [],
            'by_payment_method' => in_array('payment_method', $columns, true) ? $rows->countBy('payment_method')->all() : [],
            'by_channel'        => in_array('channel_id', $columns, true) ? $rows->groupBy('channel_id')->map(fn ($channelRows, int|string $channelId): array => [
                'channel_id' => (int) $channelId,
                'submitted'  => $channelRows->count(),
                'accepted'   => $channelRows->where('status', 'accepted')->count(),
                'total'      => round((float) $channelRows->where('status', 'accepted')->sum('total'), 4),
            ])->values()->all() : [],
            'items'             => in_array('payload', $columns, true) ? $rows->flatMap(function ($row): array {
                $payload = is_string($row->payload ?? null) ? (json_decode($row->payload, true) ?: []) : (array) ($row->payload ?? []);

                return collect($payload['items'] ?? [])->map(fn (array $item): string => (string) ($item['name'] ?? $item['menu_item_id'] ?? $item['product_id'] ?? 'unknown'))->all();
            })->countBy()->sortDesc()->all() : [],
        ];
    }

    private function edgeSyncHealth(array $filters): array
    {
        if (! Schema::hasTable('edge_devices')) {
            return ['available' => false];
        }

        $offlineAfterSeconds = (int) config('edge.offline_after_seconds', 120);
        $query = DB::table('edge_devices')
            ->when(isset($filters['company_id']), fn ($query) => $query->where('company_id', $filters['company_id']));
        $rows = $query->get(['id', 'name', 'status', 'last_seen_at', 'pending_sync_count', 'last_sync_error', 'desired_config_version', 'reported_config_version']);
        $cutoff = now()->subSeconds($offlineAfterSeconds);

        return [
            'available'             => true,
            'devices_count'         => $rows->count(),
            'online_count'          => $rows->filter(fn ($row): bool => $row->last_seen_at !== null && Carbon::parse($row->last_seen_at)->greaterThanOrEqualTo($cutoff))->count(),
            'offline_count'         => $rows->filter(fn ($row): bool => $row->last_seen_at === null || Carbon::parse($row->last_seen_at)->lessThan($cutoff))->count(),
            'pending_sync_count'    => (int) $rows->sum('pending_sync_count'),
            'error_count'           => $rows->whereNotNull('last_sync_error')->count(),
            'config_drift_count'    => $rows->filter(fn ($row): bool => $row->desired_config_version !== null && $row->desired_config_version !== $row->reported_config_version)->count(),
            'offline_after_seconds' => $offlineAfterSeconds,
            'devices'               => $rows->map(fn ($row): array => [
                'id'                 => $row->id,
                'name'               => $row->name,
                'status'             => $row->last_seen_at !== null && Carbon::parse($row->last_seen_at)->greaterThanOrEqualTo($cutoff) ? 'online' : 'offline',
                'last_seen_at'       => $row->last_seen_at,
                'pending_sync_count' => (int) $row->pending_sync_count,
                'last_sync_error'    => $row->last_sync_error,
                'config_in_sync'     => $row->desired_config_version === null || $row->desired_config_version === $row->reported_config_version,
            ])->values()->all(),
        ];
    }

    public function daily(CarbonInterface $from, CarbonInterface $to, array $filters = []): array
    {
        if (! Schema::hasTable('qr_ordering_order_intents')) {
            return ['available' => false, 'rows' => []];
        }

        $rows = DB::table('qr_ordering_order_intents')
            ->whereBetween('submitted_at', [$from, $to])
            ->when(isset($filters['company_id']), fn ($query) => $this->applyCompanyFilter($query, 'qr_ordering_order_intents', (int) $filters['company_id']))
            ->get(['status', 'total', 'submitted_at'])
            ->groupBy(fn ($row): string => substr((string) $row->submitted_at, 0, 10))
            ->map(fn ($orders, string $date): array => [
                'date'           => $date,
                'submitted'      => $orders->count(),
                'accepted'       => $orders->where('status', 'accepted')->count(),
                'rejected'       => $orders->where('status', 'rejected')->count(),
                'accepted_total' => round((float) $orders->where('status', 'accepted')->sum('total'), 4),
            ])->sortKeys()->values()->all();

        return ['available' => true, 'filters' => $filters, 'rows' => $rows];
    }

    public function managementSummary(CarbonInterface $from, CarbonInterface $to, array $filters = []): array
    {
        $sales = [
            'total_orders'   => 0,
            'gross_revenue'  => 0.0,
            'net_revenue'    => 0.0,
            'tax_collected'  => 0.0,
            'refunds_count'  => 0,
            'refunds_amount' => 0.0,
            'average_ticket' => 0.0,
        ];

        if (Schema::hasTable('accounts_account_moves')) {
            $invoices = DB::table('accounts_account_moves')
                ->where('move_type', 'out_invoice')
                ->where('state', 'posted')
                ->where('reference', 'like', 'POS-%')
                ->whereBetween('date', [$from->toDateString(), $to->toDateString()])
                ->when(isset($filters['company_id']), fn ($query) => $query->where('company_id', $filters['company_id']))
                ->get();

            $refunds = DB::table('accounts_account_moves')
                ->where('move_type', 'out_refund')
                ->where('state', 'posted')
                ->where('reference', 'like', 'REFUND-POS-%')
                ->whereBetween('date', [$from->toDateString(), $to->toDateString()])
                ->when(isset($filters['company_id']), fn ($query) => $query->where('company_id', $filters['company_id']))
                ->get();

            $grossRevenue = (float) $invoices->sum('amount_total');
            $refundAmount = (float) $refunds->sum('amount_total');
            $salesCount = $invoices->count();

            $sales['total_orders'] = $salesCount;
            $sales['gross_revenue'] = round($grossRevenue, 2);
            $sales['net_revenue'] = round($grossRevenue - $refundAmount, 2);
            $sales['tax_collected'] = round((float) $invoices->sum('amount_tax') - (float) $refunds->sum('amount_tax'), 2);
            $sales['refunds_count'] = $refunds->count();
            $sales['refunds_amount'] = round($refundAmount, 2);
            $sales['average_ticket'] = $salesCount > 0 ? round($grossRevenue / $salesCount, 2) : 0.0;
        }

        // Order Types Breakdown
        $orderTypes = [];
        if (Schema::hasTable('restaurant_pos_order_type_assignments') && Schema::hasTable('restaurant_pos_order_types')) {
            $rows = DB::table('restaurant_pos_order_type_assignments as a')
                ->join('restaurant_pos_order_types as t', 'a.order_type_id', '=', 't.id')
                ->whereBetween(DB::raw('COALESCE(a.source_created_at, a.created_at)'), [$from, $to])
                ->when(isset($filters['company_id']), fn ($query) => $query->where('a.company_id', $filters['company_id']))
                ->select(
                    't.code',
                    't.name',
                    't.name_ar',
                    DB::raw('COUNT(*) as orders_count')
                )
                ->groupBy('t.code', 't.name', 't.name_ar')
                ->get();

            foreach ($rows as $row) {
                $orderTypes[] = [
                    'code'         => $row->code,
                    'name'         => $row->name,
                    'name_ar'      => $row->name_ar ?: $row->name,
                    'orders_count' => (int) $row->orders_count,
                ];
            }
        }

        // Cash Control & Shift Variances (Audit & Anti-Theft)
        $cashControl = [
            'total_shifts'      => 0,
            'opening_float'     => 0.0,
            'expected_cash'     => 0.0,
            'actual_cash'       => 0.0,
            'net_variance'      => 0.0,
            'shifts_with_short' => 0,
            'shifts_with_over'  => 0,
        ];

        if (Schema::hasTable('shifts') && Schema::hasTable('shift_reconciliations')) {
            $reconciled = DB::table('shift_reconciliations as r')
                ->join('shifts as s', 'r.shift_id', '=', 's.id')
                ->whereBetween('r.created_at', [$from, $to])
                ->when(isset($filters['company_id']), fn ($query) => $query->where('s.company_id', $filters['company_id']))
                ->get();

            $cashControl['total_shifts'] = $reconciled->count();
            $cashControl['opening_float'] = round((float) $reconciled->sum('opening_float'), 2);
            $cashControl['expected_cash'] = round((float) $reconciled->sum('expected_cash_in_drawer'), 2);
            $cashControl['actual_cash'] = round((float) $reconciled->sum('actual_counted_cash'), 2);
            $cashControl['net_variance'] = round((float) $reconciled->sum('cash_variance'), 2);
            $cashControl['shifts_with_short'] = $reconciled->where('cash_variance', '<', 0)->count();
            $cashControl['shifts_with_over'] = $reconciled->where('cash_variance', '>', 0)->count();
        }

        // Food Cost & Waste Loss (Epic E15)
        $foodCost = [
            'consumed_cogs' => 0.0,
            'total_waste'   => 0.0,
            'waste_reasons' => [],
        ];

        if (Schema::hasTable('restaurant_pos_inventory_consumptions')) {
            $cogs = DB::table('restaurant_pos_inventory_consumptions')
                ->where('state', 'consumed')
                ->whereBetween('created_at', [$from, $to])
                ->when(isset($filters['company_id']), fn ($query) => $query->where('company_id', $filters['company_id']))
                ->sum('total_cost');

            $foodCost['consumed_cogs'] = round((float) $cogs, 2);
        }

        if (Schema::hasTable('restaurant_pos_inventory_wastes')) {
            $wasteQuery = DB::table('restaurant_pos_inventory_wastes')
                ->whereBetween('created_at', [$from, $to])
                ->when(isset($filters['company_id']), fn ($query) => $query->where('company_id', $filters['company_id']));
            $foodCost['total_waste'] = round((float) (clone $wasteQuery)->sum('cost_amount'), 2);
            $foodCost['waste_reasons'] = (clone $wasteQuery)
                ->select('reason', DB::raw('SUM(cost_amount) as total_cost'), DB::raw('COUNT(*) as count'))
                ->groupBy('reason')
                ->get()
                ->map(fn ($r): array => [
                    'reason'     => $r->reason,
                    'cost'       => round((float) $r->total_cost, 2),
                    'occurrences'=> (int) $r->count,
                ])
                ->values()
                ->all();
        }

        return [
            'period'           => ['from' => $from->toIso8601String(), 'to' => $to->toIso8601String()],
            'filters'          => $filters,
            'sales_kpi'        => $sales,
            'order_types'      => $orderTypes,
            'cash_control'     => $cashControl,
            'food_cost_waste'  => $foodCost,
        ];
    }

    private function statusSummary(string $table, string $dateColumn, CarbonInterface $from, CarbonInterface $to, bool $includeTotal = false, string $totalColumn = 'total', array $filters = []): array
    {
        if (! Schema::hasTable($table)) {
            return ['available' => false, 'count' => 0, 'by_status' => []];
        }

        $query = DB::table($table)
            ->whereBetween($dateColumn, [$from, $to]);

        if (isset($filters['company_id'])) {
            $this->applyCompanyFilter($query, $table, (int) $filters['company_id']);
        }
        $byStatus = (clone $query)->select('status', DB::raw('COUNT(*) as aggregate'))->groupBy('status')->pluck('aggregate', 'status')->map(fn ($count): int => (int) $count)->all();
        $result = ['available' => true, 'count' => array_sum($byStatus), 'by_status' => $byStatus];

        if ($includeTotal) {
            $result['total'] = round((float) (clone $query)->sum($totalColumn), 4);
        }

        return $result;
    }

    private function applyCompanyFilter(mixed $query, string $table, int $companyId): mixed
    {
        if (Schema::hasColumn($table, 'company_id')) {
            return $query->where($table.'.company_id', $companyId);
        }

        return match ($table) {
            'qr_ordering_order_intents' => $query->whereExists(fn ($subquery) => $subquery
                ->selectRaw('1')
                ->from('qr_ordering_channels')
                ->join('restaurant_pos_profiles', 'restaurant_pos_profiles.id', '=', 'qr_ordering_channels.profile_id')
                ->whereColumn('qr_ordering_channels.id', 'qr_ordering_order_intents.channel_id')
                ->where('restaurant_pos_profiles.company_id', $companyId)),
            'restaurant_kds_ticket_projections' => $query->whereExists(fn ($subquery) => $subquery
                ->selectRaw('1')
                ->from('restaurant_kds_stations')
                ->join('restaurant_pos_profiles', 'restaurant_pos_profiles.id', '=', 'restaurant_kds_stations.profile_id')
                ->whereColumn('restaurant_kds_stations.id', 'restaurant_kds_ticket_projections.station_id')
                ->where('restaurant_pos_profiles.company_id', $companyId)),
            'restaurant_table_session_projections' => $query->whereExists(fn ($subquery) => $subquery
                ->selectRaw('1')
                ->from('restaurant_tables')
                ->join('restaurant_floors', 'restaurant_floors.id', '=', 'restaurant_tables.floor_id')
                ->whereColumn('restaurant_tables.id', 'restaurant_table_session_projections.table_id')
                ->where('restaurant_floors.company_id', $companyId)),
            'delivery_external_orders' => $query->whereExists(fn ($subquery) => $subquery
                ->selectRaw('1')
                ->from('delivery_channels')
                ->whereColumn('delivery_channels.id', 'delivery_external_orders.channel_id')
                ->where('delivery_channels.company_id', $companyId)),
            default => $query,
        };
    }
}
