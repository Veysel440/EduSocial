<?php

namespace App\Actions\Family;

use App\Enums\AudienceRole;
use App\Enums\GuardianRelation;
use App\Models\AuditLog;
use App\Models\GuardianInvite;
use App\Models\GuardianLink;
use App\Models\User;
use App\Notifications\GuardianLinkRequested;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Veli, öğrencinin verdiği kodu girer; okul onayı bekleyen bir bağ oluşur.
 * Hatalı, süresi dolmuş ve kullanılmış kodlar aynı mesajı alır: hangisi olduğu sızdırılmaz.
 */
class RedeemGuardianInvite
{
    public function handle(User $guardian, string $code, GuardianRelation $relation): GuardianLink
    {
        if (! $guardian->hasAudienceRole(AudienceRole::Parent)) {
            $this->fail('Kodu yalnız veli hesapları kullanabilir.');
        }

        return DB::transaction(function () use ($guardian, $code, $relation) {
            $invite = GuardianInvite::query()->usable()->where('code_hash', GuardianInvite::hash($code))->lockForUpdate()->first()
                ?? $this->fail('Kod geçersiz veya süresi dolmuş. Öğrenciden yeni bir kod iste.');

            $student = User::query()->find($invite->student_id) ?? $this->fail('Kod geçersiz veya süresi dolmuş. Öğrenciden yeni bir kod iste.');

            if ($student->is($guardian)) {
                $this->fail('Kendi kodunu kullanamazsın.');
            }
            if (GuardianLink::query()->where('guardian_id', $guardian->id)->where('student_id', $student->id)->exists()) {
                $this->fail('Bu öğrenciyle zaten bir bağın var.');
            }
            if (GuardianLink::query()->where('student_id', $student->id)->count() >= GuardianLink::MAX_GUARDIANS_PER_STUDENT) {
                $this->fail('Bu öğrencinin veli sayısı sınıra ulaştı.');
            }

            $invite->forceFill(['used_at' => now(), 'used_by' => $guardian->id])->save();

            $link = new GuardianLink;
            $link->forceFill(['guardian_id' => $guardian->id, 'student_id' => $student->id, 'relation' => $relation])->save();

            AuditLog::record('guardian_link.requested', $student, ['link_id' => $link->id, 'guardian_id' => $guardian->id, 'relation' => $relation->value]);

            // Öğrenci haberdar olur: kodu başkası ele geçirdiyse fark edip bağı kaldırabilir.
            $student->notify(new GuardianLinkRequested($guardian, 'family', $link->id));

            return $link;
        });
    }

    private function fail(string $message): never
    {
        throw ValidationException::withMessages(['code' => $message]);
    }
}
