<?php

declare(strict_types=1);

namespace Webkul\RestaurantPos\Policies;

use Webkul\RestaurantPos\Models\OrderTypeAssignment;
use Webkul\Security\Models\User;

class OrderTypeAssignmentPolicy
{
    public function viewAny(User $user): bool
    {
        return $this->allowed($user, 'view_any');
    }

    public function view(User $user, OrderTypeAssignment $assignment): bool
    {
        return $this->allowed($user, 'view');
    }

    private function allowed(User $user, string $ability): bool
    {
        return $user->is_default || $user->can("{$ability}_restaurant_pos_order_type_assignment");
    }
}
