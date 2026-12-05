<?php

namespace App\Notifications;

use App\Models\User;
use Illuminate\Notifications\Notification;

/**
 * Ortak bildirim zarfı. `data` yalnız kimlik taşır (kim, ne, hangi kayıt); ad ve metin gösterim anında
 * güncel kayıttan okunur. Böylece silinen kayıt veya değişen ad bildirimde eski haliyle kalmaz.
 */
abstract class SocialNotification extends Notification
{
    public function __construct(
        public readonly User $actor,
        public readonly string $subjectType,
        public readonly int $subjectId,
    ) {}

    abstract public function kind(): string;

    /** @return list<string> */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /** @return array<string, mixed> */
    public function toArray(object $notifiable): array
    {
        return [
            'version' => 1,
            'kind' => $this->kind(),
            'actor_id' => $this->actor->id,
            'subject_type' => $this->subjectType,
            'subject_id' => $this->subjectId,
        ];
    }

    public function databaseType(object $notifiable): string
    {
        return $this->kind();
    }
}
