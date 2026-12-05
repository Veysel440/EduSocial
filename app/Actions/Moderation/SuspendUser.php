<?php

namespace App\Actions\Moderation;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * Hesabı askıya alır: giriş reddedilir, açık oturumlar bir sonraki istekte kapanır (EnsureAccountIsActive),
 * "beni hatırla" belirteci geçersizleşir. Personel hesapları ve kişinin kendisi askıya alınamaz.
 */
class SuspendUser
{
    public function handle(User $admin, ?User $target, string $reason): void
    {
        if ($target === null) {
            throw ValidationException::withMessages(['suspension_reason' => 'Hesap bulunamadı.']);
        }
        if ($target->is($admin) || $target->isStaff()) {
            throw ValidationException::withMessages(['suspension_reason' => 'Kendi hesabını veya bir personel hesabını askıya alamazsın.']);
        }

        $target->forceFill([
            'suspended_at' => now(),
            'suspension_reason' => mb_substr($reason, 0, 500),
            'remember_token' => Str::random(60),
        ])->save();

        if (config('session.driver') === 'database') {
            DB::table(config('session.table', 'sessions'))->where('user_id', $target->id)->delete();
        }

        AuditLog::record('user.suspended', $target, ['reason' => $reason]);
    }

    public function lift(User $target): void
    {
        $target->forceFill(['suspended_at' => null, 'suspension_reason' => null])->save();
        AuditLog::record('user.unsuspended', $target);
    }
}
