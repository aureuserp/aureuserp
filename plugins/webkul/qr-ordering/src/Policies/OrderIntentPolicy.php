<?php

declare(strict_types=1);

namespace Webkul\QrOrdering\Policies;

use Webkul\QrOrdering\Models\OrderIntent;
use Webkul\Security\Models\User;

class OrderIntentPolicy
{
    public function viewAny(User $user): bool
    {
        return $this->allowed($user, 'view_any');
    }

    public function view(User $user, OrderIntent $intent): bool
    {
        return $this->allowed($user, 'view');
    }

    public function update(User $user, OrderIntent $intent): bool
    {
        return $this->allowed($user, 'update');
    }

    private function allowed(User $user, string $ability): bool
    {
        return $user->is_default || $user->can("{$ability}_qr_ordering_order_intent");
    }
}
