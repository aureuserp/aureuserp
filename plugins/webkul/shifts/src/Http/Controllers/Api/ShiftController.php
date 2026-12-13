<?php

declare(strict_types=1);

namespace Webkul\Shifts\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Webkul\Shifts\Actions\CloseShiftAction;
use Webkul\Shifts\Actions\GenerateZReportAction;
use Webkul\Shifts\Actions\OpenShiftAction;
use Webkul\Shifts\Actions\RecordCashMovementAction;
use Webkul\Shifts\Http\Requests\CashMovementRequest;
use Webkul\Shifts\Http\Requests\CloseShiftRequest;
use Webkul\Shifts\Http\Requests\OpenShiftRequest;
use Webkul\Shifts\Models\Shift;

class ShiftController extends Controller
{
    public function open(OpenShiftRequest $request, OpenShiftAction $action): JsonResponse
    {
        $userId = (int) $request->user()->id;
        $vaultId = (int) $request->validated('vault_id');
        $openingFloat = (float) $request->validated('opening_float');
        $companyId = $request->validated('company_id') ? (int) $request->validated('company_id') : null;
        $notes = $request->validated('notes');

        $shift = $action->execute($userId, $vaultId, $openingFloat, $companyId, $notes);

        return response()->json([
            'success' => true,
            'message' => 'Shift opened successfully.',
            'data'    => [
                'id'            => $shift->id,
                'public_id'     => $shift->public_id,
                'shift_number'  => $shift->shift_number,
                'vault_id'      => $shift->vault_id,
                'user_id'       => $shift->user_id,
                'opening_float' => (float) $shift->opening_float,
                'status'        => $shift->status,
                'opened_at'     => $shift->opened_at?->toIso8601String(),
            ],
        ], 201);
    }

    public function current(Request $request): JsonResponse
    {
        $userId = (int) $request->user()->id;

        $shift = Shift::query()
            ->with(['vault', 'movements'])
            ->where('user_id', $userId)
            ->where('status', 'OPEN')
            ->first();

        if (! $shift) {
            return response()->json([
                'success' => false,
                'message' => 'No active shift found for current user.',
            ], 404);
        }

        // Return shift info without leaking expected cash (Blind count safety)
        return response()->json([
            'success' => true,
            'data'    => [
                'id'            => $shift->id,
                'public_id'     => $shift->public_id,
                'shift_number'  => $shift->shift_number,
                'vault'         => [
                    'id'   => $shift->vault->id,
                    'name' => $shift->vault->name,
                    'code' => $shift->vault->code,
                ],
                'opening_float' => (float) $shift->opening_float,
                'status'        => $shift->status,
                'opened_at'     => $shift->opened_at?->toIso8601String(),
                'movements'     => $shift->movements->map(fn ($m): array => [
                    'id'              => $m->id,
                    'type'            => $m->type,
                    'amount'          => (float) $m->amount,
                    'reason_category' => $m->reason_category,
                    'created_at'      => $m->created_at?->toIso8601String(),
                ]),
            ],
        ]);
    }

    public function recordMovement(
        CashMovementRequest $request,
        Shift|string|int $shift,
        RecordCashMovementAction $action
    ): JsonResponse {
        $resolvedShift = $this->resolveShift($shift);
        $userId = (int) $request->user()->id;
        $type = (string) $request->validated('type');
        $amount = (float) $request->validated('amount');
        $reasonCategory = $request->validated('reason_category');
        $description = $request->validated('description');
        $authorizedById = $request->validated('authorized_by_id') ? (int) $request->validated('authorized_by_id') : null;

        $movement = $action->execute(
            $resolvedShift,
            $type,
            $amount,
            $userId,
            $reasonCategory,
            $description,
            $authorizedById
        );

        return response()->json([
            'success' => true,
            'message' => 'Cash movement recorded successfully.',
            'data'    => [
                'id'               => $movement->id,
                'public_id'        => $movement->public_id,
                'type'             => $movement->type,
                'amount'           => (float) $movement->amount,
                'reason_category'  => $movement->reason_category,
                'description'      => $movement->description,
                'authorized_by_id' => $movement->authorized_by_id,
                'created_at'       => $movement->created_at?->toIso8601String(),
            ],
        ], 201);
    }

    public function close(
        CloseShiftRequest $request,
        Shift|string|int $shift,
        CloseShiftAction $action
    ): JsonResponse {
        $resolvedShift = $this->resolveShift($shift);
        $userId = (int) $request->user()->id;
        $actualCountedCash = (float) $request->validated('actual_counted_cash');

        $reconciliation = $action->execute($resolvedShift, $actualCountedCash, $userId, $request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Shift closed and reconciled successfully.',
            'data'    => [
                'shift_id'                => $resolvedShift->id,
                'shift_number'            => $resolvedShift->shift_number,
                'status'                  => $resolvedShift->status,
                'opening_float'           => (float) $reconciliation->opening_float,
                'expected_cash_in_drawer' => (float) $reconciliation->expected_cash_in_drawer,
                'actual_counted_cash'     => (float) $reconciliation->actual_counted_cash,
                'cash_variance'           => (float) $reconciliation->cash_variance,
                'closed_at'               => $resolvedShift->closed_at?->toIso8601String(),
            ],
        ]);
    }

    public function zReport(Shift|string|int $shift, GenerateZReportAction $action): JsonResponse
    {
        $resolvedShift = $this->resolveShift($shift);
        $report = $action->execute($resolvedShift);

        return response()->json([
            'success' => true,
            'data'    => $report,
        ]);
    }

    protected function resolveShift(Shift|string|int $shift): Shift
    {
        if ($shift instanceof Shift && $shift->exists) {
            return $shift;
        }

        return is_numeric($shift)
            ? Shift::query()->findOrFail((int) $shift)
            : Shift::query()->where('public_id', (string) $shift)->firstOrFail();
    }
}
