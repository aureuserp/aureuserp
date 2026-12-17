<?php

namespace Webkul\Sale\Policies;

use Illuminate\Auth\Access\HandlesAuthorization;
use Webkul\Sale\Models\Invoice;
use Webkul\Security\Models\User;

class InvoicePolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return $this->check($user, 'view_any');
    }

    public function view(User $user, Invoice $invoice): bool
    {
        return $this->check($user, 'view');
    }

    public function create(User $user): bool
    {
        return $this->check($user, 'create');
    }

    public function update(User $user, Invoice $invoice): bool
    {
        return $this->check($user, 'update');
    }

    public function delete(User $user, Invoice $invoice): bool
    {
        return $this->check($user, 'delete');
    }

    public function deleteAny(User $user): bool
    {
        return $this->check($user, 'delete_any');
    }

    protected function check(User $user, string $ability): bool
    {
        return $user->can("{$ability}_sale_order::invoice")
            || $user->can("{$ability}_sale_quotation::invoice")
            || $user->can("{$ability}_sale_sale::customer::invoice");
    }
}
