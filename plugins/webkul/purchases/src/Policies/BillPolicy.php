<?php

namespace Webkul\Purchase\Policies;

use Illuminate\Auth\Access\HandlesAuthorization;
use Webkul\Purchase\Models\Bill;
use Webkul\Security\Models\User;

class BillPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return $this->check($user, 'view_any');
    }

    public function view(User $user, Bill $bill): bool
    {
        return $this->check($user, 'view');
    }

    public function create(User $user): bool
    {
        return $this->check($user, 'create');
    }

    public function update(User $user, Bill $bill): bool
    {
        return $this->check($user, 'update');
    }

    public function delete(User $user, Bill $bill): bool
    {
        return $this->check($user, 'delete');
    }

    public function deleteAny(User $user): bool
    {
        return $this->check($user, 'delete_any');
    }

    protected function check(User $user, string $ability): bool
    {
        return $user->can("{$ability}_purchase_vendor::bill")
            || $user->can("{$ability}_purchase_quotation::bill")
            || $user->can("{$ability}_purchase_purchase::order::bill");
    }
}
