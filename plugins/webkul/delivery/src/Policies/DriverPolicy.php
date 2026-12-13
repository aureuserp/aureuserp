<?php

declare(strict_types=1);

namespace Webkul\Delivery\Policies;

use Webkul\Delivery\Models\Driver;
use Webkul\Security\Models\User;

class DriverPolicy
{
    public function viewAny(User $user): bool
    {
        return $this->allowed($user, 'view_any');
    }

    public function view(User $user, Driver $driver): bool
    {
        return $this->allowed($user, 'view');
    }

    public function create(User $user): bool
    {
        return $this->allowed($user, 'create');
    }

    public function update(User $user, Driver $driver): bool
    {
        return $this->allowed($user, 'update');
    }

    public function delete(User $user, Driver $driver): bool
    {
        return $this->allowed($user, 'delete');
    }

    public function deleteAny(User $user): bool
    {
        return $this->allowed($user, 'delete_any');
    }

    private function allowed(User $user, string $ability): bool
    {
        return $user->is_default || $user->can("{$ability}_delivery_driver");
    }
}
