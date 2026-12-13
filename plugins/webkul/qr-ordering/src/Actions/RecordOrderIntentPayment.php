<?php

namespace Webkul\QrOrdering\Actions;

use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Webkul\QrOrdering\Models\OrderIntent;

class RecordOrderIntentPayment
{
    /**
     * @param  array{provider:string, reference:string, amount:float|int|string, currency:string, captured_at?:string|null}  $payment
     */
    public function execute(OrderIntent $orderIntent, array $payment): OrderIntent
    {
        return DB::transaction(function () use ($orderIntent, $payment): OrderIntent {
            $lockedIntent = OrderIntent::query()->lockForUpdate()->findOrFail($orderIntent->getKey());

            if ($lockedIntent->payment_status === 'paid') {
                if ($lockedIntent->payment_reference !== $payment['reference']) {
                    throw ValidationException::withMessages(['reference' => 'This order is already linked to another successful payment.']);
                }

                return $lockedIntent;
            }

            if ($lockedIntent->status !== 'awaiting_payment') {
                throw ValidationException::withMessages(['status' => 'This order is not awaiting payment.']);
            }

            if (round((float) $payment['amount'], 4) !== round((float) $lockedIntent->total, 4)) {
                throw ValidationException::withMessages(['amount' => 'The captured amount does not match the authoritative order total.']);
            }

            $payload = $lockedIntent->payload;
            $payload['payment'] = [
                'provider'    => $payment['provider'],
                'reference'   => $payment['reference'],
                'amount'      => round((float) $payment['amount'], 4),
                'currency'    => $payment['currency'],
                'captured_at' => $payment['captured_at'] ?? now()->toIso8601String(),
            ];

            $lockedIntent->update([
                'status'            => 'pending_edge',
                'payment_status'    => 'paid',
                'payment_method'    => 'online',
                'payment_reference' => $payment['reference'],
                'paid_at'           => $payment['captured_at'] ?? now(),
                'payload'           => $payload,
                'version'           => $lockedIntent->version + 1,
            ]);

            return $lockedIntent->refresh();
        });
    }
}
