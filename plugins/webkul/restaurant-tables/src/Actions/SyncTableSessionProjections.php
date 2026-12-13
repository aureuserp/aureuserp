<?php

namespace Webkul\RestaurantTables\Actions;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Webkul\RestaurantTables\Models\Reservation;
use Webkul\RestaurantTables\Models\RestaurantTable;
use Webkul\RestaurantTables\Models\TableSessionProjection;

class SyncTableSessionProjections
{
    public function execute(array $sessions, ?int $companyId = null, ?string $eventType = null): array
    {
        return DB::transaction(function () use ($sessions, $companyId, $eventType): array {
            $applied = 0;
            $stale = 0;
            foreach ($sessions as $session) {
                if ($companyId !== null && ! RestaurantTable::query()
                    ->whereKey($session['table_id'])
                    ->whereHas('floor', fn ($query) => $query->where('company_id', $companyId))
                    ->exists()) {
                    throw ValidationException::withMessages([
                        'sessions' => __('restaurant-tables::filament.resources.session.validation.company_scope'),
                    ]);
                }

                $projection = TableSessionProjection::query()->where('edge_session_id', $session['edge_session_id'])->lockForUpdate()->first();
                if ($projection && $projection->version >= $session['version']) {
                    $stale++;

                    continue;
                }
                unset($session['payload']['reservation_conflict'], $session['payload']['reservation_seated_at']);
                if ($projection?->payload['reservation_conflict'] ?? false) {
                    $session['payload']['reservation_conflict'] = true;
                }
                if ($projection?->payload['reservation_seated_at'] ?? false) {
                    $session['payload']['reservation_seated_at'] = $projection->payload['reservation_seated_at'];
                }
                if ($eventType !== null && $companyId !== null) {
                    $this->applyReservationTransition($session, $projection, $companyId, $eventType);
                }
                ($projection ?? new TableSessionProjection)->fill($session + ['last_synced_at' => now()])->save();
                $applied++;
            }

            return compact('applied', 'stale');
        }, 3);
    }

    private function applyReservationTransition(array &$session, ?TableSessionProjection $projection, int $companyId, string $eventType): void
    {
        $reservationId = $session['payload']['reservation_id'] ?? null;
        $opening = $eventType === 'table_session.opened' && $session['status'] === 'seated';
        $closing = $eventType === 'table_session.closed' && $session['status'] === 'closed';
        if ((! $opening && ! $closing) || ! is_string($reservationId) || ! Str::isUuid($reservationId)
            || ! Schema::hasTable('restaurant_reservations')) {
            return;
        }

        $reservation = Reservation::query()->where('uuid', $reservationId)
            ->where('company_id', $companyId)->lockForUpdate()->first();
        if ($opening && $reservation?->status === 'confirmed' && (int) $reservation->table_id === (int) $session['table_id']) {
            $seatedAt = Carbon::parse($session['source_updated_at']);
            $expectedUpdate = $session['payload']['reservation_updated_at'] ?? null;
            if ($seatedAt->gte($reservation->starts_at) && $seatedAt->lt($reservation->ends_at)
                && is_string($expectedUpdate) && $reservation->updated_at?->toIso8601String() === $expectedUpdate) {
                $reservation->update(['status' => 'seated']);
                $session['payload']['reservation_seated_at'] = $reservation->updated_at->toIso8601String();

                return;
            }
        }

        if ($closing && $reservation?->status === 'seated'
            && ($projection?->payload['reservation_id'] ?? null) === $reservationId
            && ! ($projection->payload['reservation_conflict'] ?? false)) {
            $seatedVersion = $projection->payload['reservation_seated_at'] ?? null;
            if (is_string($seatedVersion) && $seatedVersion === $reservation->updated_at?->toIso8601String()) {
                $reservation->update(['status' => 'completed']);

                return;
            }
        }

        $session['payload']['reservation_conflict'] = true;
    }
}
