<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTenantReservationRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Ramsey\Uuid\Uuid;
use Webkul\RestaurantTables\Actions\SaveReservation;
use Webkul\RestaurantTables\Models\Reservation;
use Webkul\RestaurantTables\Models\RestaurantTable;
use Webkul\Support\Models\Company;

class TenantReservationController extends Controller
{
    public function __invoke(StoreTenantReservationRequest $request, SaveReservation $saveReservation): RedirectResponse
    {
        $input = $request->validated();
        $reference = Uuid::uuid5(Uuid::NAMESPACE_OID, implode('|', [
            tenant()->getTenantKey(), $request->session()->getId(), $input['company_id'], $input['request_id'],
        ]))->toString();
        try {
            $reservation = DB::transaction(function () use ($input, $reference, $saveReservation): Reservation {
                $company = Company::query()->withoutGlobalScopes()->where('is_active', true)
                    ->whereNull('deleted_at')->lockForUpdate()->find($input['company_id']);
                if (! $company) {
                    throw ValidationException::withMessages(['company_id' => __('tenant-site.reservation.unavailable')]);
                }

                $startsAt = Carbon::createFromFormat('!Y-m-d\TH:i', $input['starts_at'], config('app.timezone'));
                if ($startsAt?->format('Y-m-d\TH:i') !== $input['starts_at']) {
                    throw ValidationException::withMessages(['starts_at' => __('tenant-site.reservation.future')]);
                }
                $existing = Reservation::query()->where('uuid', $reference)->first();
                if ($existing) {
                    abort_unless((int) $existing->company_id === (int) $company->getKey()
                        && $existing->guest_phone === $input['guest_phone']
                        && $existing->guest_name === $input['guest_name']
                        && (int) $existing->party_size === (int) $input['party_size']
                        && $existing->starts_at->equalTo($startsAt)
                        && $existing->notes === ($input['notes'] ?? null), 409);

                    return $existing;
                }

                if ($startsAt->lte(now()) || $startsAt->gt(now()->addDays(90))) {
                    throw ValidationException::withMessages(['starts_at' => __('tenant-site.reservation.future')]);
                }

                $canSeat = RestaurantTable::query()->where('is_active', true)->where('capacity', '>=', $input['party_size'])
                    ->whereHas('floor', fn ($query) => $query->where('company_id', $company->getKey())->where('is_active', true))
                    ->exists();
                if (! $canSeat) {
                    throw ValidationException::withMessages(['party_size' => __('tenant-site.reservation.unavailable')]);
                }

                return $saveReservation->execute([
                    'uuid'        => $reference,
                    'company_id'  => $company->getKey(),
                    'guest_name'  => $input['guest_name'],
                    'guest_phone' => $input['guest_phone'],
                    'party_size'  => $input['party_size'],
                    'starts_at'   => $startsAt,
                    'ends_at'     => $startsAt->copy()->addRealMinutes(90),
                    'notes'       => $input['notes'] ?? null,
                    'status'      => 'pending',
                ]);
            }, 3);
        } catch (ValidationException $exception) {
            throw $exception->errorBag('reservation');
        }

        return redirect()->to(route('tenant.home').'#reservation')->with('reservation_reference', $reservation->uuid);
    }
}
