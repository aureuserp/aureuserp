<?php

namespace Webkul\Security\Filament\Auth\PasswordReset;

use Filament\Auth\Pages\PasswordReset\RequestPasswordReset as BaseRequestPasswordReset;
use Webkul\Security\Settings\UserSettings;

class RequestPasswordReset extends BaseRequestPasswordReset
{
    public function boot(): void
    {
        abort_unless(settings(UserSettings::class)->enable_reset_password, 404);
    }
}
