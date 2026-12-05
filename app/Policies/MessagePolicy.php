<?php

namespace App\Policies;

use App\Enums\AudienceRole;
use App\Models\User;
use Illuminate\Auth\Access\Response;

/**
 * Mesajlaşmanın tek kural noktası (M27). HTTP ucu, kişi arama ve gelecekte WebSocket kanalı bu kuralı kullanır.
 *
 * Yaş verisi henüz yok: öğrenci hesabı reşit olmayan kabul edilir ve öğrenci olmayan hesaplarla
 * (veli, mezun, eğitimci) bire bir mesajlaşamaz. Tek istisna okulca onaylanmış veli–kendi çocuğu bağıdır (M44).
 * Engelleme bu istisnadan önce gelir: çocuk velisini engellerse mesaj kapanır.
 */
class MessagePolicy
{
    public function send(User $sender, User $recipient): Response
    {
        if ($sender->is($recipient)) {
            return Response::deny('Kendinize mesaj gönderemezsiniz.');
        }

        // Kimin kimi engellediği açıklanmaz.
        if ($sender->isBlockedWith($recipient)) {
            return Response::deny('Bu kişiyle mesajlaşamazsın.');
        }

        $senderIsStudent = $sender->hasAudienceRole(AudienceRole::Student);
        $recipientIsStudent = $recipient->hasAudienceRole(AudienceRole::Student);

        if ($senderIsStudent !== $recipientIsStudent && ! $sender->hasVerifiedFamilyLinkWith($recipient)) {
            return Response::deny('Öğrenci hesapları yalnızca diğer öğrencilerle mesajlaşabilir. Eğitim iletişimi topluluk kanallarından yürür.');
        }

        return Response::allow();
    }
}
