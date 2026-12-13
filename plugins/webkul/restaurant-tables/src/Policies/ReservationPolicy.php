<?php

declare(strict_types=1);

namespace Webkul\RestaurantTables\Policies;

use Webkul\RestaurantTables\Models\Reservation;
use Webkul\Security\Models\User;

class ReservationPolicy
{
    public function viewAny(User $user): bool
    {
        return $this->allowed($user, 'view_any');
    }

    public function view(User $user, Reservation $reservation): bool
    {
        return $this->allowed($user, 'view');
    }

    public function create(User $user): bool
    {
        return $this->allowed($user, 'create');
    }

    public function update(User $user, Reservation $reservation): bool
    {
        return $this->allowed($user, 'update');
    }

    public function delete(User $user, Reservation $reservation): bool
    {
        return $this->allowed($user, 'delete') && ! in_array($reservation->status, ['seated', 'completed'], true);
    }

    public function deleteAny(User $user): bool
    {
        return false;
    }

    private function allowed(User $user, string $ability): bool
    {
        return $user->is_default || $user->can("{$ability}_restaurant_tables_reservation");
    }
}
