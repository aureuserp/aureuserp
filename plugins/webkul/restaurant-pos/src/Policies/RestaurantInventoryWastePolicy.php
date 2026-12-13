<?php

declare(strict_types=1);

namespace Webkul\RestaurantPos\Policies;

use Webkul\RestaurantPos\Models\RestaurantInventoryWaste;
use Webkul\Security\Models\User;

class RestaurantInventoryWastePolicy
{
    public function viewAny(User $user): bool
    {
        return $this->allowed($user, 'view_any');
    }

    public function view(User $user, RestaurantInventoryWaste $waste): bool
    {
        return $this->allowed($user, 'view');
    }

    public function create(User $user): bool
    {
        return $this->allowed($user, 'create');
    }

    private function allowed(User $user, string $ability): bool
    {
        return $user->is_default || $user->can("{$ability}_restaurant_pos_inventory_waste");
    }
}
