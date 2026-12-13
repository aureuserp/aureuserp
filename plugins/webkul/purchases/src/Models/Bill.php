<?php

namespace Webkul\Purchase\Models;

use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;
use Webkul\Account\Enums\DisplayType;
use Webkul\Account\Enums\MoveState;
use Webkul\Account\Enums\MoveType;
use Webkul\Invoice\Models\Bill as BaseBill;
use Webkul\Purchase\Services\OrderCalculator;
use Webkul\Security\Models\User;

class Bill extends BaseBill
{
    public function purchaseOrders(): BelongsToMany
    {
        return $this->belongsToMany(Order::class, 'purchases_order_account_moves', 'move_id', 'order_id');
    }

    /** @return list<array{line_id: int, product: string, expected: float, billed: float, difference: float, currency: string}> */
    public function purchasePriceDifferences(): array
    {
        return $this->priceDifferencesFor($this->matchedLines());
    }

    private function priceDifferencesFor(Collection $lines): array
    {
        $differences = [];
        foreach ($lines as $line) {
            $orderLine = $line->purchaseOrderLine;
            if (! $this->canMatchPurchaseLine($line)) {
                continue;
            }

            $billedQuantity = (float) $line->quantity;
            $orderedUnits = $line->uom->computeQuantity($billedQuantity, $orderLine->uom, false);
            $expected = $orderLine->order->currency->convert(
                $orderedUnits * (float) $orderLine->price_unit * (1 - (float) $orderLine->discount / 100),
                $this->currency,
                $orderLine->order->company,
                $this->invoice_date ?? $this->date,
            );
            $billed = $this->currency->round($billedQuantity * (float) $line->price_unit * (1 - (float) $line->discount / 100));
            $difference = $this->currency->round($billed - $expected);
            if ($difference != 0.0) {
                $differences[] = [
                    'line_id'    => $line->getKey(),
                    'product'    => $line->name,
                    'expected'   => $expected,
                    'billed'     => $billed,
                    'difference' => $difference,
                    'currency'   => $this->currency->code,
                ];
            }
        }

        return $differences;
    }

    private function matchedLines(): Collection
    {
        return AccountMoveLine::query()->where('move_id', $this->getKey())
            ->where('display_type', DisplayType::PRODUCT)->whereNotNull('purchase_order_line_id')
            ->with(['uom', 'purchaseOrderLine.uom', 'purchaseOrderLine.order.currency', 'purchaseOrderLine.order.company'])
            ->orderBy('id')->get();
    }

    private function canMatchPurchaseLine(AccountMoveLine $line): bool
    {
        $orderLine = $line->purchaseOrderLine;

        return $orderLine?->uom && $line->uom && $this->currency && $orderLine->order?->currency
            && (int) $line->product_id === (int) $orderLine->product_id
            && $line->uom->category_id === $orderLine->uom->category_id
            && (int) $orderLine->order->company_id === (int) $this->company_id
            && (int) $orderLine->order->partner_id === (int) $this->partner_id;
    }

    public function purchaseVarianceSnapshot(): array
    {
        $matchedLines = $this->matchedLines();
        $priceDifferences = $this->priceDifferencesFor($matchedLines);
        $quantityDifferences = [];
        $calculator = app(OrderCalculator::class);
        $orderLines = $matchedLines->filter(fn (AccountMoveLine $line): bool => $this->canMatchPurchaseLine($line))
            ->pluck('purchaseOrderLine')->unique('id');
        if ($orderLines->isNotEmpty()) {
            $orderLines = OrderLine::query()->whereKey($orderLines->pluck('id')->all())
                ->with(['uom', 'product', 'order', 'accountMoveLines.uom', 'accountMoveLines.move', 'inventoryMoves.uom', 'inventoryMoves.originReturnedMove'])
                ->orderBy('id')->get();
        }

        foreach ($orderLines as $line) {
            $invoiced = round((float) $calculator->refreshQtyBilled($line)->qty_invoiced, 4);
            $received = round((float) $calculator->refreshQtyReceived($line)->qty_received, 4);
            if ($invoiced > $received) {
                $quantityDifferences[] = ['line_id' => $line->id, 'product' => $line->name, 'received' => $received, 'billed' => $invoiced];
            }
        }

        $unmatched = $matchedLines->reject(fn (AccountMoveLine $line): bool => $this->canMatchPurchaseLine($line))
            ->map(fn (AccountMoveLine $line): array => ['line_id' => $line->id, 'product' => $line->name])->values()->all();

        return array_filter(['price' => $priceDifferences, 'quantity' => $quantityDifferences, 'unmatched' => $unmatched]);
    }

    public function purchaseVarianceNeedsApproval(): bool
    {
        $snapshot = $this->purchaseVarianceSnapshot();

        return $snapshot !== [] && (! $this->getConnection()->getSchemaBuilder()->hasTable('purchases_bill_variance_approvals')
            || ! $this->varianceApprovals()->where('fingerprint', $this->varianceFingerprint($snapshot))->exists());
    }

    public function currentPurchaseVarianceApproval(): ?object
    {
        if (! $this->getConnection()->getSchemaBuilder()->hasTable('purchases_bill_variance_approvals')) {
            return null;
        }

        $snapshot = $this->purchaseVarianceSnapshot();

        return $this->varianceApprovals()->where('fingerprint', $this->varianceFingerprint($snapshot))
            ->latest('id')->first(['reviewer_name', 'reason', 'approved_at']);
    }

    public function canApprovePurchaseVariance(User $user): bool
    {
        return $user->is_default || ($user->can('update_invoice_bill')
            && $user->can('update_account_bill') && $user->allowedCompanies()->whereKey($this->company_id)->exists());
    }

    public function approvePurchaseVariance(User $user, string $reason, string $reviewedFingerprint): void
    {
        $this->getConnection()->transaction(function () use ($user, $reason, $reviewedFingerprint): void {
            $bill = static::query()->lockForUpdate()->findOrFail($this->getKey());
            abort_unless($bill->canApprovePurchaseVariance($user), 403);
            $snapshot = $bill->purchaseVarianceSnapshot();
            $fingerprint = $bill->varianceFingerprint($snapshot);
            if ($bill->state !== MoveState::POSTED || $bill->move_type !== MoveType::IN_INVOICE
                || $snapshot === [] || isset($snapshot['unmatched']) || ! hash_equals($fingerprint, $reviewedFingerprint)
                || trim($reason) === '' || mb_strlen(trim($reason)) > 2000) {
                throw ValidationException::withMessages(['reason' => __('purchases::models/order.matching.review-changed')]);
            }

            if (! $bill->varianceApprovals()->where('fingerprint', $fingerprint)->exists()) {
                $bill->varianceApprovals()->insert([
                    'move_id'       => $bill->getKey(),
                    'approved_by'   => $user->getKey(),
                    'reviewer_name' => $user->name,
                    'fingerprint'   => $fingerprint,
                    'reason'        => trim($reason),
                    'snapshot'      => json_encode($snapshot, JSON_THROW_ON_ERROR),
                    'approved_at'   => now(),
                ]);
            }
        }, 3);
    }

    public function varianceFingerprint(array $snapshot): string
    {
        return hash('sha256', json_encode($snapshot, JSON_THROW_ON_ERROR));
    }

    private function varianceApprovals(): Builder
    {
        return $this->getConnection()->table('purchases_bill_variance_approvals')->where('move_id', $this->getKey());
    }
}
