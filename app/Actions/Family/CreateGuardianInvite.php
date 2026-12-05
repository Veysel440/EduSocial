<?php

namespace App\Actions\Family;

use App\Enums\AudienceRole;
use App\Models\GuardianInvite;
use App\Models\GuardianLink;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Öğrenci için yeni davet kodu üretir. Kullanılmamış eski kodlar geçersizleşir: aynı anda tek geçerli kod olur.
 * Dönen düz metin kod yalnız bu yanıtta gösterilir.
 */
class CreateGuardianInvite
{
    public function handle(User $student): string
    {
        if (! $student->hasAudienceRole(AudienceRole::Student)) {
            throw ValidationException::withMessages(['invite' => 'Davet kodunu yalnız öğrenci hesapları oluşturabilir.']);
        }
        if (GuardianLink::query()->where('student_id', $student->id)->count() >= GuardianLink::MAX_GUARDIANS_PER_STUDENT) {
            throw ValidationException::withMessages(['invite' => 'En çok '.GuardianLink::MAX_GUARDIANS_PER_STUDENT.' veli bağlanabilir. Yeni kod için önce bir bağı kaldır.']);
        }

        return DB::transaction(function () use ($student) {
            GuardianInvite::query()->where('student_id', $student->id)->whereNull('used_at')->delete();

            do {
                $code = GuardianInvite::generateCode();
            } while (GuardianInvite::query()->where('code_hash', GuardianInvite::hash($code))->exists());

            $invite = new GuardianInvite;
            $invite->forceFill([
                'student_id' => $student->id,
                'code_hash' => GuardianInvite::hash($code),
                'expires_at' => now()->addHours(GuardianInvite::TTL_HOURS),
            ])->save();

            return $code;
        });
    }
}
