<?php

declare(strict_types=1);

namespace Webkul\RestaurantPos\Policies;

use Webkul\RestaurantPos\Models\Terminal;
use Webkul\Security\Models\User;

class TerminalPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->is_default || $user->can('view_any_restaurant_pos_terminal');
    }

    public function view(User $user, Terminal $terminal): bool
    {
        return $user->is_default || $user->can('view_restaurant_pos_terminal');
    }

    public function create(User $user): bool
    {
        return $user->is_default || $user->can('create_restaurant_pos_terminal');
    }

    public function update(User $user, Terminal $terminal): bool
    {
        return $user->is_default || $user->can('update_restaurant_pos_terminal');
    }

    public function delete(User $user, Terminal $terminal): bool
    {
        return ($user->is_default || $user->can('delete_restaurant_pos_terminal'))
            && ! $terminal->orders()->exists();
    }

    public function deleteAny(User $user): bool
    {
        return false;
    }
}
