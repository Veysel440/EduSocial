<?php

namespace App\Enums;

/**
 * Personel yetkisi. Kitle rolünden (öğrenci, veli...) ayrıdır ve hiçbir kullanıcı isteğinden atanamaz.
 * Yetenekler AppServiceProvider'daki adlandırılmış Gate'lerdedir; okul kapsamlı yetki gerektiğinde
 * Spatie teams'e geçilir (docs/02-kararlar.md, M07–M08).
 */
enum StaffRole: string
{
    case None = 'none';
    case Moderator = 'moderator';
    case Admin = 'admin';

    public function label(): string
    {
        return match ($this) {
            self::None => 'Üye',
            self::Moderator => 'Moderatör',
            self::Admin => 'Yönetici',
        };
    }

    public function isStaff(): bool
    {
        return $this !== self::None;
    }
}
