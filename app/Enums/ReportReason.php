<?php

namespace App\Enums;

/** Şikâyet gerekçesi. Öncelik, moderasyon kuyruğunun sırasını belirler (çocuk güvenliği en üstte). */
enum ReportReason: string
{
    case ChildSafety = 'child_safety';
    case SelfHarm = 'self_harm';
    case Harassment = 'harassment';
    case Hate = 'hate';
    case Sexual = 'sexual';
    case Privacy = 'privacy';
    case Misinformation = 'misinformation';
    case Spam = 'spam';
    case Other = 'other';

    public function label(): string
    {
        return match ($this) {
            self::ChildSafety => 'Bir çocuğun güvenliği risk altında',
            self::SelfHarm => 'Kendine zarar verme veya intihar',
            self::Harassment => 'Zorbalık veya taciz',
            self::Hate => 'Nefret söylemi veya ayrımcılık',
            self::Sexual => 'Cinsel veya müstehcen içerik',
            self::Privacy => 'Kişisel bilgilerin izinsiz paylaşılması',
            self::Misinformation => 'Yanıltıcı bilgi',
            self::Spam => 'Spam veya reklam',
            self::Other => 'Başka bir sorun',
        };
    }

    /** 2: acil, 1: yüksek, 0: normal. */
    public function priority(): int
    {
        return match ($this) {
            self::ChildSafety, self::SelfHarm => 2,
            self::Harassment, self::Hate, self::Sexual, self::Privacy => 1,
            default => 0,
        };
    }
}
