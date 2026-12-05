<?php

namespace App\Policies;

use App\Models\GuardianLink;
use App\Models\User;

class GuardianLinkPolicy
{
    /**
     * Bağı iki taraf da her an sonlandırabilir; okul yönetimi de. Öğrencinin kendi velisini kaldırabilmesi
     * bilinçli bir güvenlik kararıdır (M45): istismar durumunda çocuğun elinde bir çıkış olmalı.
     */
    public function delete(User $user, GuardianLink $link): bool
    {
        return $link->involves($user) || $user->can('manage-users');
    }
}
