<?php

declare(strict_types=1);

namespace Webkul\RestaurantPos\Policies;

use Webkul\RestaurantPos\Models\Profile;
use Webkul\Security\Models\User;

class ProfilePolicy
{
    public function viewAny(User $user): bool
    {
        return $this->allowed($user, 'view_any');
    }

    public function view(User $user, Profile $profile): bool
    {
        return $this->allowed($user, 'view');
    }

    public function create(User $user): bool
    {
        return $this->allowed($user, 'create');
    }

    public function update(User $user, Profile $profile): bool
    {
        return $this->allowed($user, 'update');
    }

    public function delete(User $user, Profile $profile): bool
    {
        return $this->allowed($user, 'delete')
            && ! $profile->menus()->exists()
            && ! $profile->publications()->exists();
    }

    public function deleteAny(User $user): bool
    {
        return false;
    }

    private function allowed(User $user, string $ability): bool
    {
        return $user->is_default || $user->can("{$ability}_restaurant_pos_profile");
    }
}
