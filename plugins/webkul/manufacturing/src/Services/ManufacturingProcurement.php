<?php

namespace Webkul\Manufacturing\Services;

use Illuminate\Support\Collection;
use Webkul\Inventory\Enums\GroupPropagation;
use Webkul\Inventory\Enums\ProcureMethod;
use Webkul\Inventory\Models\Rule;
use Webkul\Inventory\Support\ProcurementRequest;
use Webkul\Manufacturing\Enums\BillOfMaterialType;
use Webkul\Manufacturing\Models\BillOfMaterial;
use Webkul\Manufacturing\Models\Move;
use Webkul\Manufacturing\Models\Order;

class ManufacturingProcurement
{
    public function run(Collection $pairs): void
    {
        foreach ($pairs as [$request, $rule]) {
            $this->createManufacturingOrder($request, $rule);
        }
    }

    protected function createManufacturingOrder(ProcurementRequest $request, Rule $rule): void
    {
        if (
            ! $rule->operation_type_id
            || float_compare($request->quantity, 0, precisionRounding: $request->uom->rounding) <= 0
        ) {
            return;
        }

        $options = $request->options;

        $company = $request->effectiveCompany();

        $billOfMaterial = BillOfMaterial::bomFind(
            collect([$request->product]),
            $rule->operationType,
            $company?->id,
            BillOfMaterialType::NORMAL,
        )[$request->product->id] ?? null;

        $uom = $billOfMaterial?->uom ?? $request->uom;

        $quantity = $request->uom->computeQuantity(
            $request->quantity,
            $uom,
            roundingMethod: 'HALF-UP',
        );

        $order = Order::create([
            'product_id'            => $request->product->id,
            'quantity'              => $quantity,
            'uom_id'                => $uom->id,
            'origin'                => $request->origin,
            'priority'              => $options->priorityLevel(),
            'operation_type_id'     => $rule->operation_type_id,
            'bill_of_material_id'   => $billOfMaterial?->id,
            'final_location_id'     => $request->location->id,
            'procurement_group_id'  => $this->propagatedGroupId($rule, $options->procurementGroup()?->id),
            'order_point_id'        => $options->reorderRule()?->id,
            'company_id'            => $company?->id ?? $rule->company_id,
            'started_at'            => ($options->plannedDate() ?? now())->copy()->subDays($rule->delay ?? 0),
            'deadline_at'           => $options->deadlineDate()?->copy()->subDays($rule->delay ?? 0),
        ]);

        $destinationMoves = $options->destinationMoves()->filter();

        if ($destinationMoves->isNotEmpty()) {
            Move::query()
                ->whereIn('id', $destinationMoves->pluck('id'))
                ->update(['created_order_id' => $order->id]);
        }

        $order = $order->refresh();

        $order->computeFinishedMoves();

        foreach ($order->getMovesRawValues() as $values) {
            Move::create($values);
        }

        $order = $order->refresh();

        if ($this->shouldAutoConfirm($order)) {
            app(OrderWorkflow::class)->confirm($order);
        }
    }

    protected function shouldAutoConfirm(Order $order): bool
    {
        if (! $order->order_point_id && $order->rawMaterialMoves->isNotEmpty()) {
            return true;
        }

        return $order->moveDestinations->every(
            fn (Move $move): bool => $move->procure_method !== ProcureMethod::MAKE_TO_ORDER,
        )
            && $order->rawMaterialMoves->isEmpty()
            && $order->workOrders->isEmpty();
    }

    protected function propagatedGroupId(Rule $rule, ?int $requestedGroupId): ?int
    {
        return match ($rule->group_propagation_option) {
            GroupPropagation::PROPAGATE => $requestedGroupId,
            GroupPropagation::FIXED     => $rule->procurement_group_id,
            default                     => null,
        };
    }
}
