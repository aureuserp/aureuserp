<?php

declare(strict_types=1);

namespace Webkul\QrOrdering\Policies;

use Webkul\QrOrdering\Models\Channel;
use Webkul\Security\Models\User;

class ChannelPolicy
{
    public function viewAny(User $user): bool
    {
        return $this->allowed($user, 'view_any');
    }

    public function view(User $user, Channel $channel): bool
    {
        return $this->allowed($user, 'view');
    }

    public function create(User $user): bool
    {
        return $this->allowed($user, 'create');
    }

    public function update(User $user, Channel $channel): bool
    {
        return $this->allowed($user, 'update');
    }

    public function delete(User $user, Channel $channel): bool
    {
        return $this->allowed($user, 'delete') && ! $channel->orderIntents()->exists();
    }

    public function deleteAny(User $user): bool
    {
        return false;
    }

    private function allowed(User $user, string $ability): bool
    {
        return $user->is_default || $user->can("{$ability}_qr_ordering_qr_channel");
    }
}
