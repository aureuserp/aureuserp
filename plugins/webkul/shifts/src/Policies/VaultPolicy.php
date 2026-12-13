<?php

declare(strict_types=1);

namespace Webkul\Shifts\Policies;

use Webkul\Security\Models\User;
use Webkul\Shifts\Models\Vault;

class VaultPolicy
{
    public function viewAny(User $user): bool
    {
        return $this->allowed($user, 'view_any');
    }

    public function view(User $user, Vault $vault): bool
    {
        return $this->allowed($user, 'view');
    }

    public function create(User $user): bool
    {
        return $this->allowed($user, 'create');
    }

    public function update(User $user, Vault $vault): bool
    {
        return $this->allowed($user, 'update');
    }

    public function delete(User $user, Vault $vault): bool
    {
        return $this->allowed($user, 'delete') && ! $vault->shifts()->exists();
    }

    public function deleteAny(User $user): bool
    {
        return false;
    }

    private function allowed(User $user, string $ability): bool
    {
        return $user->is_default || $user->can("{$ability}_shifts_vault");
    }
}
