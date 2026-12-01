<?php

namespace Webkul\Security\Filament\Auth\PasswordReset;

use Filament\Auth\Pages\PasswordReset\ResetPassword as BaseResetPassword;
use Webkul\Security\Settings\UserSettings;

class ResetPassword extends BaseResetPassword
{
    public function boot(): void
    {
        abort_unless(settings(UserSettings::class)->enable_reset_password, 404);
    }
}
