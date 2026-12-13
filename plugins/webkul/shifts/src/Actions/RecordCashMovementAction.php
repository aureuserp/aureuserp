<?php

declare(strict_types=1);

namespace Webkul\Shifts\Actions;

use Illuminate\Validation\ValidationException;
use Webkul\Shifts\Models\CashMovement;
use Webkul\Shifts\Models\Shift;

class RecordCashMovementAction
{
    /**
     * Record a manual cash movement during an active shift (Safe Drop, Pay In, Pay Out).
     */
    public function execute(
        Shift $shift,
        string $type,
        float $amount,
        int $userId,
        ?string $reasonCategory = null,
        ?string $description = null,
        ?int $authorizedById = null
    ): CashMovement {
        if (! $shift->isOpen()) {
            throw ValidationException::withMessages([
                'shift_id' => ['Cannot record cash movement on a closed or suspended shift.'],
            ]);
        }

        if ($amount <= 0) {
            throw ValidationException::withMessages([
                'amount' => ['Cash movement amount must be greater than zero.'],
            ]);
        }

        $validTypes = ['PAY_IN', 'PAY_OUT', 'SAFE_DROP', 'DRIVER_SETTLE'];
        if (! in_array($type, $validTypes, true)) {
            throw ValidationException::withMessages([
                'type' => ['Invalid cash movement type.'],
            ]);
        }

        return CashMovement::query()->create([
            'shift_id'         => $shift->id,
            'vault_id'         => $shift->vault_id,
            'company_id'       => $shift->company_id,
            'type'             => $type,
            'amount'           => $amount,
            'reason_category'  => $reasonCategory,
            'description'      => $description,
            'user_id'          => $userId,
            'authorized_by_id' => $authorizedById,
        ]);
    }
}
