<?php

declare(strict_types=1);

namespace Webkul\RestaurantPos\Policies;

use Webkul\RestaurantPos\Models\ScheduledOrder;
use Webkul\Security\Models\User;

class ScheduledOrderPolicy
{
    public function viewAny(User $user): bool
    {
        return $this->allowed($user, 'view_any');
    }

    public function view(User $user, ScheduledOrder $order): bool
    {
        return $this->allowed($user, 'view');
    }

    public function create(User $user): bool
    {
        return $this->allowed($user, 'create');
    }

    public function update(User $user, ScheduledOrder $order): bool
    {
        return $this->allowed($user, 'update') && $order->status === 'scheduled';
    }

    public function delete(User $user, ScheduledOrder $order): bool
    {
        return false;
    }

    public function deleteAny(User $user): bool
    {
        return false;
    }

    private function allowed(User $user, string $ability): bool
    {
        return $user->is_default || $user->can("{$ability}_restaurant_pos_scheduled_order");
    }
}
