<?php

namespace App\Actions\Edge;

use App\Models\EdgeDevice;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use UnexpectedValueException;
use Webkul\Account\Enums\AccountType;
use Webkul\Account\Enums\DisplayType;
use Webkul\Account\Enums\MoveState;
use Webkul\Account\Enums\MoveType;
use Webkul\Account\Facades\Account as AccountFacade;
use Webkul\Account\Models\Move;
use Webkul\Account\Models\PaymentMethodLine;
use Webkul\Accounting\Models\Journal;

class PostDeliveryRemittanceToAccounts
{
    public function execute(EdgeDevice $device, int $movementId, array $payload, string $date): void
    {
        $settings = $device->metadata['erp_accounting'] ?? [];

        if (($settings['enabled'] ?? false) !== true || empty($settings['delivery_remittance_journal_id'])) {
            return;
        }

        if ($device->company_id === null || ! Str::isUuid((string) ($payload['movement_id'] ?? ''))) {
            throw new UnexpectedValueException('ERP remittance requires a branch and a stable movement identifier.');
        }

        $company = DB::table('companies')->where('id', $device->company_id)->lockForUpdate()->first();
        $reference = 'EDGE-DELIVERY-REMIT-'.$payload['movement_id'];
        $existing = Move::query()->where('company_id', $company->id)->where('reference', $reference)->first();
        if ($existing !== null) {
            if ($existing->state !== MoveState::POSTED || $existing->invoice_origin !== 'Edge delivery remittance') {
                throw new UnexpectedValueException('The ERP remittance reference is occupied by a different document.');
            }

            return;
        }

        $amount = round((float) $payload['amount'], 4);
        $allocated = DB::table('delivery_run_remittances')->where('cash_movement_id', $movementId)->sum('amount');
        if ($amount <= 0 || $amount !== round((float) $allocated, 4)) {
            throw new UnexpectedValueException('ERP remittance requires a full allocation to delivery runs.');
        }

        $journal = Journal::query()->where('company_id', $company->id)->where('type', 'general')
            ->findOrFail($settings['delivery_remittance_journal_id']);
        $cash = PaymentMethodLine::query()->with(['paymentAccount', 'journal'])
            ->findOrFail($settings['payment_method_line_ids']['CASH'] ?? null);
        $cod = PaymentMethodLine::query()->with(['paymentAccount', 'journal'])
            ->findOrFail($settings['payment_method_line_ids']['COD'] ?? null);

        if ((int) $cash->journal?->company_id !== (int) $company->id || (int) $cod->journal?->company_id !== (int) $company->id
            || $cash->paymentAccount?->account_type !== AccountType::ASSET_CASH
            || $cod->paymentAccount?->account_type !== AccountType::ASSET_CURRENT
            || (int) $cash->payment_account_id === (int) $cod->payment_account_id) {
            throw new UnexpectedValueException('The delivery cash and clearing accounts are invalid.');
        }

        $move = Move::query()->create([
            'company_id'     => $company->id,
            'currency_id'    => $company->currency_id,
            'journal_id'     => $journal->id,
            'date'           => $date,
            'reference'      => $reference,
            'invoice_origin' => 'Edge delivery remittance',
            'move_type'      => MoveType::ENTRY,
            'state'          => MoveState::DRAFT,
        ]);

        foreach ([[$cash->payment_account_id, $amount], [$cod->payment_account_id, -$amount]] as [$accountId, $balance]) {
            $move->lines()->create([
                'name'                => $reference,
                'account_id'          => $accountId,
                'company_id'          => $company->id,
                'currency_id'         => $company->currency_id,
                'company_currency_id' => $company->currency_id,
                'journal_id'          => $journal->id,
                'date'                => $date,
                'display_type'        => DisplayType::PRODUCT,
                'debit'               => max($balance, 0),
                'credit'              => max(-$balance, 0),
                'balance'             => $balance,
                'amount_currency'     => $balance,
            ]);
        }

        AccountFacade::confirmMove($move);
    }
}
