<?php

declare(strict_types=1);

namespace Webkul\RestaurantTables\Policies;

use Webkul\RestaurantTables\Models\TableSessionProjection;
use Webkul\Security\Models\User;

class TableSessionProjectionPolicy
{
    public function viewAny(User $user): bool
    {
        return $this->allowed($user, 'view_any');
    }

    public function view(User $user, TableSessionProjection $session): bool
    {
        return $this->allowed($user, 'view');
    }

    private function allowed(User $user, string $ability): bool
    {
        return $user->is_default || $user->can("{$ability}_restaurant_tables_table_session");
    }
}
