<?php

declare(strict_types=1);

namespace Webkul\RestaurantKds\Policies;

use Webkul\RestaurantKds\Models\Station;
use Webkul\Security\Models\User;

class StationPolicy
{
    public function viewAny(User $user): bool
    {
        return $this->allowed($user, 'view_any');
    }

    public function view(User $user, Station $station): bool
    {
        return $this->allowed($user, 'view');
    }

    public function create(User $user): bool
    {
        return $this->allowed($user, 'create');
    }

    public function update(User $user, Station $station): bool
    {
        return $this->allowed($user, 'update');
    }

    public function delete(User $user, Station $station): bool
    {
        return $this->allowed($user, 'delete') && ! $station->tickets()->exists();
    }

    public function deleteAny(User $user): bool
    {
        return false;
    }

    private function allowed(User $user, string $ability): bool
    {
        return $user->is_default || $user->can("{$ability}_restaurant_kds_station");
    }
}
