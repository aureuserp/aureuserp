<?php

namespace Webkul\Purchase\Services;

use Webkul\Account\Enums as AccountEnums;
use Webkul\Account\Facades\Account as AccountFacade;
use Webkul\Purchase\Models\AccountMove;
use Webkul\Purchase\Models\Order;
use Webkul\Purchase\Models\OrderLine;

class Biller
{
    public function createBill(Order $record): void
    {
        $accountMove = AccountMove::create([
            'move_type'               => $this->isRefund($record)
                ? AccountEnums\MoveType::IN_REFUND
                : AccountEnums\MoveType::IN_INVOICE,
            'invoice_origin'          => $record->name,
            'date'                    => now(),
            'company_id'              => $record->company_id,
            'currency_id'             => $record->currency_id,
            'invoice_payment_term_id' => $record->payment_term_id,
            'partner_id'              => $record->partner_id,
            'fiscal_position_id'      => $record->fiscal_position_id,
        ]);

        $record->accountMoves()->attach($accountMove->id);

        foreach ($record->lines as $line) {
            $this->createBillLine($accountMove, $line);
        }

        AccountFacade::computeAccountMove($accountMove);
    }

    public function createBillLine($accountMove, $orderLine): void
    {
        $isRefund = $accountMove->move_type === AccountEnums\MoveType::IN_REFUND;

        $accountMoveLine = $accountMove->lines()->create([
            'name'                   => $orderLine->name,
            'date'                   => $accountMove->date,
            'parent_state'           => $accountMove->state,
            'quantity'               => $isRefund ? -$orderLine->qty_to_invoice : $orderLine->qty_to_invoice,
            'price_unit'             => $orderLine->price_unit,
            'discount'               => $orderLine->discount,
            'company_id'             => $accountMove->company_id,
            'currency_id'            => $accountMove->currency_id,
            'company_currency_id'    => $accountMove->currency_id,
            'partner_id'             => $accountMove->partner_id,
            'product_id'             => $orderLine->product_id,
            'uom_id'                 => $orderLine->uom_id,
            'purchase_order_line_id' => $orderLine->id,
        ]);

        $accountMoveLine->taxes()->sync($orderLine->taxes->pluck('id'));
    }

    /**
     * A bill can't be posted with a negative total, so the amount decides, not the net quantity:
     * returning two expensive units outweighs billing five cheap ones.
     */
    protected function isRefund(Order $record): bool
    {
        $amount = $record->lines->sum(fn (OrderLine $line): float => $this->amountToInvoice($line));

        if (float_is_zero($amount, precisionRounding: $record->currency->rounding)) {
            return $record->qty_to_invoice < 0;
        }

        return $amount < 0;
    }

    protected function amountToInvoice(OrderLine $line): float
    {
        $unitAmount = (float) $line->product_qty
            ? $line->price_total / $line->product_qty
            : $line->price_unit * (1 - $line->discount / 100);

        return $line->qty_to_invoice * $unitAmount;
    }
}
