<?php

namespace Webkul\Purchase\Services;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;
use Webkul\Account\Enums as AccountEnums;
use Webkul\Account\Facades\Account as AccountFacade;
use Webkul\Purchase\Enums\OrderState;
use Webkul\Purchase\Models\AccountMove;
use Webkul\Purchase\Models\Order;
use Webkul\Purchase\Models\OrderLine;

class Biller
{
    public function __construct(protected OrderCalculator $calculator) {}

    public function createBill(Order $record): void
    {
        $record->getConnection()->transaction(function () use ($record): void {
            $order = $record->newQuery()->lockForUpdate()->findOrFail($record->getKey());
            if (! in_array($order->state, [OrderState::PURCHASE, OrderState::DONE], true)) {
                return;
            }

            $order->setRelation('lines', $order->lines()->lockForUpdate()
                ->with(['product', 'uom', 'taxes', 'accountMoveLines.move', 'accountMoveLines.uom', 'inventoryMoves.uom', 'inventoryMoves.originReturnedMove'])
                ->get());
            $this->calculator->recompute($order);

            $billLines = $order->lines->filter(fn (OrderLine $line): bool => (float) $line->qty_to_invoice > 0);
            $refundLines = $order->lines->filter(fn (OrderLine $line): bool => (float) $line->qty_to_invoice < 0);
            if ($billLines->isNotEmpty()) {
                $this->createDocument($order, AccountEnums\MoveType::IN_INVOICE, $billLines);
            }
            if ($refundLines->isNotEmpty()) {
                $this->createDocument($order, AccountEnums\MoveType::IN_REFUND, $refundLines);
            }
            if ($billLines->isNotEmpty() || $refundLines->isNotEmpty()) {
                $this->calculator->recompute($order->refresh());
            }
        }, 3);

        $record->refresh();
    }

    /** @param Collection<int, OrderLine> $lines */
    private function createDocument(Order $record, AccountEnums\MoveType $type, Collection $lines): void
    {
        $connection = $record->getConnection();
        $costCenter = Schema::hasTable('projects_opening_purchase_orders')
            ? $connection->table('projects_opening_purchase_orders as links')
                ->join('projects_projects as projects', 'projects.id', '=', 'links.project_id')
                ->where('links.purchase_order_id', $record->getKey())->where('projects.company_id', $record->company_id)
                ->whereNull('projects.deleted_at')->value('projects.cost_center_key')
            : null;
        $accountMove = AccountMove::create([
            'move_type'               => $type,
            'invoice_origin'          => $record->name,
            'date'                    => now(),
            'company_id'              => $record->company_id,
            'currency_id'             => $record->currency_id,
            'invoice_payment_term_id' => $record->payment_term_id,
            'partner_id'              => $record->partner_id,
            'fiscal_position_id'      => $record->fiscal_position_id,
        ]);

        $record->accountMoves()->attach($accountMove->id);

        foreach ($lines as $line) {
            $this->createBillLine($accountMove, $line, $costCenter);
        }

        AccountFacade::computeAccountMove($accountMove);
    }

    public function createBillLine(AccountMove $accountMove, OrderLine $orderLine, ?string $costCenter = null): void
    {
        $accountMoveLine = $accountMove->lines()->create([
            'state'                  => $accountMove->state,
            'name'                   => $orderLine->name,
            'date'                   => $accountMove->date,
            'parent_state'           => $accountMove->state,
            'quantity'               => abs($orderLine->qty_to_invoice),
            'price_unit'             => $orderLine->price_unit,
            'discount'               => $orderLine->discount,
            'company_id'             => $accountMove->company_id,
            'currency_id'            => $accountMove->currency_id,
            'company_currency_id'    => $accountMove->currency_id,
            'partner_id'             => $accountMove->partner_id,
            'product_id'             => $orderLine->product_id,
            'uom_id'                 => $orderLine->uom_id,
            'purchase_order_line_id' => $orderLine->id,
            'analytic_distribution'  => $costCenter === null ? null : [$costCenter => 100],
        ]);

        $accountMoveLine->taxes()->sync($orderLine->taxes->pluck('id'));
    }
}
