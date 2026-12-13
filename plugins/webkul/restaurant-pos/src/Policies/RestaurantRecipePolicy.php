<?php

declare(strict_types=1);

namespace Webkul\RestaurantPos\Policies;

use Webkul\RestaurantPos\Models\RestaurantRecipe;
use Webkul\Security\Models\User;

class RestaurantRecipePolicy
{
    public function viewAny(User $user): bool
    {
        return $this->allowed($user, 'view_any');
    }

    public function view(User $user, RestaurantRecipe $recipe): bool
    {
        return $this->allowed($user, 'view');
    }

    public function create(User $user): bool
    {
        return $this->allowed($user, 'create');
    }

    public function update(User $user, RestaurantRecipe $recipe): bool
    {
        return $this->allowed($user, 'update');
    }

    public function delete(User $user, RestaurantRecipe $recipe): bool
    {
        return $this->allowed($user, 'delete');
    }

    public function deleteAny(User $user): bool
    {
        return $this->allowed($user, 'delete_any');
    }

    private function allowed(User $user, string $ability): bool
    {
        return $user->is_default || $user->can("{$ability}_restaurant_pos_recipe");
    }
}
