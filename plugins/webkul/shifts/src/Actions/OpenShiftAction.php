<?php

declare(strict_types=1);

namespace Webkul\Shifts\Actions;

use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Webkul\Shifts\Models\CashMovement;
use Webkul\Shifts\Models\Shift;
use Webkul\Shifts\Models\Vault;

class OpenShiftAction
{
    /**
     * Open a new shift for a cashier on a specific vault.
     */
    public function execute(
        int $userId,
        int $vaultId,
        float $openingFloat = 0.0,
        ?int $companyId = null,
        ?string $notes = null
    ): Shift {
        $vault = Vault::query()->findOrFail($vaultId);

        if (! $vault->is_active) {
            throw ValidationException::withMessages([
                'vault_id' => ['Cannot open a shift on an inactive cash drawer/vault.'],
            ]);
        }

        // Check if cashier already has an OPEN shift
        $existingUserShift = Shift::query()
            ->where('user_id', $userId)
            ->where('status', 'OPEN')
            ->first();

        if ($existingUserShift) {
            throw ValidationException::withMessages([
                'user_id' => ["Cashier already has an active open shift (#{$existingUserShift->shift_number})."],
            ]);
        }

        // Check if vault is already assigned to an open shift
        $existingVaultShift = Shift::query()
            ->where('vault_id', $vaultId)
            ->where('status', 'OPEN')
            ->first();

        if ($existingVaultShift) {
            throw ValidationException::withMessages([
                'vault_id' => ["Vault is currently in use by an active open shift (#{$existingVaultShift->shift_number})."],
            ]);
        }

        return DB::transaction(function () use ($userId, $vault, $openingFloat, $companyId, $notes): Shift {
            $shift = Shift::query()->create([
                'user_id'       => $userId,
                'vault_id'      => $vault->id,
                'company_id'    => $companyId ?? $vault->company_id,
                'opening_float' => $openingFloat,
                'status'        => 'OPEN',
                'opened_at'     => now(),
                'notes'         => $notes,
            ]);

            if ($openingFloat > 0) {
                CashMovement::query()->create([
                    'shift_id'        => $shift->id,
                    'vault_id'        => $vault->id,
                    'company_id'      => $shift->company_id,
                    'type'            => 'FLOAT_IN',
                    'amount'          => $openingFloat,
                    'reason_category' => 'OPENING_FLOAT',
                    'description'     => 'Initial opening float for shift #'.$shift->shift_number,
                    'user_id'         => $userId,
                ]);
            }

            return $shift;
        });
    }
}
