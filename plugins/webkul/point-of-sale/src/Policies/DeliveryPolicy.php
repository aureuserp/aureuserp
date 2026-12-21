<?php

namespace Webkul\PointOfSale\Policies;

use Illuminate\Auth\Access\HandlesAuthorization;
use Webkul\PointOfSale\Models\Delivery;
use Webkul\Security\Models\User;
use Webkul\Security\Traits\HasScopedPermissions;

class DeliveryPolicy
{
    use HandlesAuthorization, HasScopedPermissions;

    public function viewAny(User $user): bool
    {
        return $this->check($user, 'view_any');
    }

    public function view(User $user, Delivery $delivery): bool
    {
        return $this->check($user, 'view');
    }

    public function create(User $user): bool
    {
        return $this->check($user, 'create');
    }

    public function update(User $user, Delivery $delivery): bool
    {
        return $this->check($user, 'update') && $this->hasAccess($user, $delivery);
    }

    public function delete(User $user, Delivery $delivery): bool
    {
        return $this->check($user, 'delete') && $this->hasAccess($user, $delivery);
    }

    public function deleteAny(User $user): bool
    {
        return $this->check($user, 'delete_any');
    }

    protected function check(User $user, string $ability): bool
    {
        return $user->can("{$ability}_point_of_sale_order::delivery");
    }
}
