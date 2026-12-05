<?php

namespace App\Enums;

/**
 * Gönderi türü. Kartın solundaki defter kenar çizgisi (margin line) türü renk + ikon + etiketle kodlar;
 * anlam yalnız renge dayanmaz (docs/02-kararlar.md, M29).
 */
enum PostType: string
{
    case Note = 'note';
    case Question = 'question';
    case Announcement = 'announcement';

    public function label(): string
    {
        return match ($this) {
            self::Note => 'Not',
            self::Question => 'Soru',
            self::Announcement => 'Duyuru',
        };
    }

    /** resources/views/components/ui/icon.blade.php içindeki ikon adı. */
    public function icon(): string
    {
        return match ($this) {
            self::Note => 'pencil',
            self::Question => 'question',
            self::Announcement => 'pin',
        };
    }

    /** CSS'teki `--margin-*` token'ını seçen ad. */
    public function tone(): string
    {
        return match ($this) {
            self::Note => 'note',
            self::Question => 'question',
            self::Announcement => 'announcement',
        };
    }
}
