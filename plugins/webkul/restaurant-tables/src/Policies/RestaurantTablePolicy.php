<?php

declare(strict_types=1);

namespace Webkul\RestaurantTables\Policies;

use Webkul\RestaurantTables\Models\RestaurantTable;
use Webkul\Security\Models\User;

class RestaurantTablePolicy
{
    public function viewAny(User $user): bool
    {
        return $this->allowed($user, 'view_any');
    }

    public function view(User $user, RestaurantTable $table): bool
    {
        return $this->allowed($user, 'view');
    }

    public function create(User $user): bool
    {
        return $this->allowed($user, 'create');
    }

    public function update(User $user, RestaurantTable $table): bool
    {
        return $this->allowed($user, 'update');
    }

    public function delete(User $user, RestaurantTable $table): bool
    {
        return $this->allowed($user, 'delete') && ! $table->reservations()->exists();
    }

    public function deleteAny(User $user): bool
    {
        return false;
    }

    private function allowed(User $user, string $ability): bool
    {
        return $user->is_default || $user->can("{$ability}_restaurant_tables_restaurant_table");
    }
}
