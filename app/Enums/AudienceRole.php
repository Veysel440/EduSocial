<?php

namespace App\Enums;

/**
 * Kullanıcının platformdaki kitlesi. Bir kişinin birden fazla kitle rolü olabilir (mezun + eğitimci).
 * Veritabanında sabit İngilizce kodlar tutulur, Türkçe adlar burada üretilir.
 */
enum AudienceRole: string
{
    case Student = 'student';
    case Graduate = 'graduate';
    case Parent = 'parent';
    case Educator = 'educator';

    public function label(): string
    {
        return match ($this) {
            self::Student => 'Öğrenci',
            self::Graduate => 'Mezun',
            self::Parent => 'Veli',
            self::Educator => 'Eğitimci',
        };
    }

    /** Eğitimci rolü, bir yönetici doğrulayana kadar ayrıcalık vermez (M09). */
    public function requiresVerification(): bool
    {
        return $this === self::Educator;
    }

    /** Eski `users.user_type` enum'undaki Türkçe değerin karşılığı. */
    public static function fromLegacy(string $value): ?self
    {
        return match ($value) {
            'öğrenci' => self::Student,
            'mezun' => self::Graduate,
            'veli' => self::Parent,
            'eğitimci' => self::Educator,
            default => null,
        };
    }

    /** @return array<string, string> */
    public static function options(): array
    {
        return collect(self::cases())->mapWithKeys(fn (self $r) => [$r->value => $r->label()])->all();
    }
}
