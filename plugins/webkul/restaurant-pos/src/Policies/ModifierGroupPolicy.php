<?php

declare(strict_types=1);

namespace Webkul\RestaurantPos\Policies;

use Webkul\RestaurantPos\Models\ModifierGroup;
use Webkul\Security\Models\User;

class ModifierGroupPolicy
{
    public function viewAny(User $user): bool
    {
        return $this->allowed($user, 'view_any');
    }

    public function view(User $user, ModifierGroup $group): bool
    {
        return $this->allowed($user, 'view');
    }

    public function create(User $user): bool
    {
        return $this->allowed($user, 'create');
    }

    public function update(User $user, ModifierGroup $group): bool
    {
        return $this->allowed($user, 'update');
    }

    public function delete(User $user, ModifierGroup $group): bool
    {
        return $this->allowed($user, 'delete') && ! $group->menuItems()->exists();
    }

    public function deleteAny(User $user): bool
    {
        return false;
    }

    private function allowed(User $user, string $ability): bool
    {
        return $user->is_default || $user->can("{$ability}_restaurant_pos_modifier_group");
    }
}
