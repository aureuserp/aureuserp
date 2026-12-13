<?php

declare(strict_types=1);

namespace Webkul\Shifts\Policies;

use Webkul\Security\Models\User;
use Webkul\Shifts\Models\Shift;

class ShiftPolicy
{
    public function viewAny(User $user): bool
    {
        return $this->allowed($user, 'view_any');
    }

    public function view(User $user, Shift $shift): bool
    {
        return $this->allowed($user, 'view');
    }

    public function create(User $user): bool
    {
        return $this->allowed($user, 'create');
    }

    public function update(User $user, Shift $shift): bool
    {
        return $this->allowed($user, 'update');
    }

    private function allowed(User $user, string $ability): bool
    {
        return $user->is_default || $user->can("{$ability}_shifts_shift");
    }
}
