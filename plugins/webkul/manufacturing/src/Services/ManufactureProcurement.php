<?php

namespace Webkul\Manufacturing\Services;

use DomainException;
use Webkul\Inventory\Enums\MoveState;
use Webkul\Inventory\Enums\OperationType;
use Webkul\Inventory\Models\Move as InventoryMove;
use Webkul\Inventory\Models\Rule;
use Webkul\Inventory\Support\ProcurementRequest;
use Webkul\Manufacturing\Enums\BillOfMaterialType;
use Webkul\Manufacturing\Enums\ManufacturingOrderState;
use Webkul\Manufacturing\Models\BillOfMaterial;
use Webkul\Manufacturing\Models\Order;
use Webkul\PluginManager\Models\Plugin;

class ManufactureProcurement
{
    public function __construct(private OrderWorkflow $workflow) {}

    public function execute(ProcurementRequest $request, Rule $rule): void
    {
        if (! in_array('manufacturing', Plugin::enabledNames(), true)) {
            throw new DomainException(__('manufacturing::production-results.procurement-unavailable'));
        }

        $rule->getConnection()->transaction(function () use ($request, $rule): void {
            $companyId = $request->effectiveCompany()?->getKey();
            $operationType = $rule->operationType;
            if ($companyId === null || (int) $rule->company_id !== (int) $companyId
                || (int) $request->location->company_id !== (int) $companyId
                || (int) $operationType?->company_id !== (int) $companyId
                || $operationType?->type !== OperationType::MANUFACTURE || ! $operationType->source_location_id
                || ! $operationType->destination_location_id || $request->quantity <= 0) {
                throw new DomainException(__('manufacturing::production-results.invalid-procurement-route'));
            }

            $destination = $operationType->destinationLocation;
            if ($destination === null || (int) $destination->company_id !== (int) $companyId
                || (int) $operationType->sourceLocation?->company_id !== (int) $companyId) {
                throw new DomainException(__('manufacturing::production-results.invalid-procurement-route'));
            }

            $destinations = $request->options->destinationMoves();
            $destinationIds = $destinations->pluck('id')->filter()->unique()->sort()->values()->all();
            if ($destinationIds !== []) {
                $locked = InventoryMove::query()->where('company_id', $companyId)
                    ->whereKey($destinationIds)->orderBy('id')->lockForUpdate()->get();
                if ($locked->count() !== count($destinationIds)) {
                    throw new DomainException(__('manufacturing::production-results.invalid-procurement-route'));
                }

                $existing = $locked->flatMap->moveOrigins->contains(fn (InventoryMove $move): bool => $move->order_id !== null && (int) $move->company_id === (int) $companyId
                    && (int) $move->product_id === (int) $request->product->getKey()
                    && $move->state !== MoveState::CANCELED);
                if ($existing) {
                    return;
                }
            }

            $bill = BillOfMaterial::query()->where('type', BillOfMaterialType::NORMAL)
                ->where('product_id', $request->product->getKey())
                ->where(fn ($query) => $query->where('company_id', $companyId)->orWhereNull('company_id'))
                ->where(fn ($query) => $query->where('operation_type_id', $operationType->getKey())->orWhereNull('operation_type_id'))
                ->orderByRaw('CASE WHEN company_id IS NULL THEN 1 ELSE 0 END')
                ->orderByRaw('CASE WHEN operation_type_id IS NULL THEN 1 ELSE 0 END')
                ->orderBy('id')->first();
            if ($bill === null || (float) $bill->quantity <= 0 || $bill->uom === null || $bill->uom->category_id !== $request->uom->category_id) {
                throw new DomainException(__('manufacturing::production-results.missing-production-bom', ['product' => $request->product->name]));
            }

            $order = Order::query()->create([
                'state'                   => ManufacturingOrderState::DRAFT,
                'origin'                  => $request->origin ?: $request->name,
                'company_id'              => $companyId,
                'bill_of_material_id'     => $bill->getKey(),
                'product_id'              => $request->product->getKey(),
                'quantity'                => $request->quantity,
                'quantity_producing'      => 0,
                'uom_id'                  => $request->uom->getKey(),
                'consumption'             => $bill->consumption,
                'operation_type_id'       => $operationType->getKey(),
                'source_location_id'      => $operationType->source_location_id,
                'destination_location_id' => $destination->getKey(),
                'final_location_id'       => $request->location->getKey(),
                'order_point_id'          => $request->options->reorderRule()?->getKey(),
                'started_at'              => $request->options->plannedDate()?->copy()->subDays($bill->produce_delay ?? 0),
                'deadline_at'             => $request->options->deadlineDate(),
            ]);
            $order->computeFinishedMoves();
            $order->rawMaterialMoves()->createMany($order->getMovesRawValues());
            foreach ($bill->operations()->with('workCenter')->orderBy('sort')->get() as $operation) {
                $order->workOrders()->create([
                    'name'              => $operation->name,
                    'operation_id'      => $operation->getKey(),
                    'work_center_id'    => $operation->work_center_id,
                    'product_id'        => $order->product_id,
                    'uom_id'            => $order->uom_id,
                    'expected_duration' => $operation->getExpectedDuration($order->product, (float) $order->quantity),
                ]);
            }

            if ($destinationIds !== []) {
                InventoryMove::query()->whereKey($destinationIds)->update(['created_order_id' => $order->getKey()]);
                $order->finishedMoves()->where('product_id', $order->product_id)->whereNull('byproduct_id')
                    ->get()->each(fn ($move) => $move->moveDestinations()->syncWithoutDetaching($destinationIds));
            }

            $this->workflow->confirm($order->refresh());
        }, 3);
    }
}
