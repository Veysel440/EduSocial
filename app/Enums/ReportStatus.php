<?php

namespace App\Enums;

enum ReportStatus: string
{
    case Open = 'open';
    case Resolved = 'resolved';
    case Dismissed = 'dismissed';

    public function label(): string
    {
        return match ($this) {
            self::Open => 'Açık',
            self::Resolved => 'İşlem yapıldı',
            self::Dismissed => 'İhlal bulunmadı',
        };
    }
}
