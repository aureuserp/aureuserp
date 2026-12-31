<?php

namespace Webkul\Inventory\Policies;

use Illuminate\Auth\Access\HandlesAuthorization;
use Webkul\Inventory\Enums\OperationType;
use Webkul\Inventory\Models\Operation;
use Webkul\Security\Models\User;
use Webkul\Security\Traits\HasScopedPermissions;

class OperationPolicy
{
    use HandlesAuthorization, HasScopedPermissions;

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Operation $operation): bool
    {
        if (! $user->can('update_inventory_'.$this->permissionSuffix($operation))) {
            return false;
        }

        return $this->hasAccess($user, $operation);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Operation $operation): bool
    {
        if (! $user->can('delete_inventory_'.$this->permissionSuffix($operation))) {
            return false;
        }

        return $this->hasAccess($user, $operation);
    }

    protected function permissionSuffix(Operation $operation): string
    {
        return match ($operation->operationType->type) {
            OperationType::INCOMING => 'receipt',
            OperationType::OUTGOING => 'delivery',
            OperationType::DROPSHIP => 'dropship',
            default                 => 'internal',
        };
    }
}
