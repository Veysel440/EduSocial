<?php

namespace App\Enums;

enum GuardianRelation: string
{
    case Mother = 'mother';
    case Father = 'father';
    case LegalGuardian = 'legal_guardian';
    case Other = 'other';

    public function label(): string
    {
        return match ($this) {
            self::Mother => 'Anne',
            self::Father => 'Baba',
            self::LegalGuardian => 'Yasal vasi',
            self::Other => 'Diğer aile yakını',
        };
    }

    /** @return array<string, string> */
    public static function options(): array
    {
        return collect(self::cases())->mapWithKeys(fn (self $r) => [$r->value => $r->label()])->all();
    }
}
