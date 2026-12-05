<?php

namespace App\Actions\Family;

use App\Models\AuditLog;
use App\Models\GuardianLink;
use App\Models\User;
use App\Notifications\GuardianLinkApproved;
use Illuminate\Validation\ValidationException;

/** Okul yönetiminin onayı veya reddi. Her karar denetim kaydına yazılır. */
class ReviewGuardianLink
{
    public function approve(User $admin, GuardianLink $link): void
    {
        if ($link->isActive()) {
            throw ValidationException::withMessages(['link' => 'Bu bağ zaten onaylı.']);
        }

        $link->forceFill(['verified_at' => now(), 'verified_by' => $admin->id])->save();
        $link->loadMissing(['guardian', 'student']);

        AuditLog::record('guardian_link.approved', $link->student, ['link_id' => $link->id, 'guardian_id' => $link->guardian_id]);

        $link->guardian->notify(new GuardianLinkApproved($link->student, 'family', $link->id));
        $link->student->notify(new GuardianLinkApproved($link->guardian, 'family', $link->id));
    }

    /** Bekleyen isteği reddetmek ile onaylı bağı kaldırmak aynı işlemdir: bağ silinir, kayıt kalır. */
    public function remove(User $actor, GuardianLink $link, string $reason): void
    {
        $link->loadMissing('student');

        AuditLog::record($link->isActive() ? 'guardian_link.removed' : 'guardian_link.rejected', $link->student, [
            'link_id' => $link->id,
            'guardian_id' => $link->guardian_id,
            'by' => $reason,
        ]);

        $link->delete();
    }
}
