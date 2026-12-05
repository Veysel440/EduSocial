<?php

namespace App\Listeners;

use App\Models\AuditLog;
use Laravel\Fortify\Events\RecoveryCodesGenerated;
use Laravel\Fortify\Events\TwoFactorAuthenticationConfirmed;
use Laravel\Fortify\Events\TwoFactorAuthenticationDisabled;

/** Personelin 2FA durumundaki her değişiklik denetim kaydına geçer: yetkiye erişimi doğrudan etkiler. */
class RecordTwoFactorChange
{
    public function handle(TwoFactorAuthenticationConfirmed|TwoFactorAuthenticationDisabled|RecoveryCodesGenerated $event): void
    {
        $user = $event->user;
        if (! $user->isStaff()) {
            return;
        }

        $action = match (true) {
            $event instanceof TwoFactorAuthenticationConfirmed => 'user.two_factor_enabled',
            $event instanceof TwoFactorAuthenticationDisabled => 'user.two_factor_disabled',
            default => 'user.recovery_codes_regenerated',
        };

        AuditLog::record($action, $user);
    }
}
