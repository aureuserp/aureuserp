<?php

namespace Webkul\RestaurantTables\Actions;

use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Webkul\RestaurantTables\Models\Reservation;
use Webkul\RestaurantTables\Models\RestaurantTable;
use Webkul\Support\Services\CompanyContext;

class SaveReservation
{
    public function execute(array $attributes, ?Reservation $reservation = null): Reservation
    {
        return DB::transaction(function () use ($attributes, $reservation): Reservation {
            $record = $reservation === null
                ? new Reservation
                : Reservation::query()->lockForUpdate()->findOrFail($reservation->getKey());
            $record->fill($attributes);
            $context = app(CompanyContext::class);
            if ($context->internalUser() && ! $context->bypassed()) {
                abort_unless(in_array((int) $record->company_id, $context->activeIds(), true), 403);
            }

            $partySize = filter_var($record->party_size, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 1000]]);
            if ($partySize === false) {
                throw ValidationException::withMessages(['party_size' => __('restaurant-tables::filament.resources.reservation.errors.invalid_party_size')]);
            }

            if ($record->starts_at === null || $record->ends_at === null || $record->ends_at->lessThanOrEqualTo($record->starts_at)) {
                throw ValidationException::withMessages(['ends_at' => __('restaurant-tables::filament.resources.reservation.errors.invalid_period')]);
            }

            $activeStatuses = ['pending', 'confirmed', 'seated'];
            if ($record->table_id !== null && in_array($record->status, $activeStatuses, true)) {
                $table = RestaurantTable::query()->with('floor')->lockForUpdate()->find($record->table_id);
                if (! $table?->is_active || ! $table->floor?->is_active || (int) $table->floor->company_id !== (int) $record->company_id) {
                    throw ValidationException::withMessages(['table_id' => __('restaurant-tables::filament.resources.reservation.errors.unavailable_table')]);
                }

                if ($partySize > (int) $table->capacity) {
                    throw ValidationException::withMessages(['table_id' => __('restaurant-tables::filament.resources.reservation.errors.insufficient_capacity')]);
                }

                $conflict = $table->reservations()
                    ->whereIn('status', $activeStatuses)
                    ->where('starts_at', '<', $record->ends_at)
                    ->where('ends_at', '>', $record->starts_at)
                    ->when($record->exists, fn ($query) => $query->whereKeyNot($record->getKey()))
                    ->lockForUpdate()
                    ->first(['id']);
                if ($conflict) {
                    throw ValidationException::withMessages(['table_id' => __('restaurant-tables::filament.resources.reservation.errors.overlapping_reservation')]);
                }
            }

            $record->save();

            return $record->refresh();
        }, 3);
    }
}
