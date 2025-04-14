<?php

namespace App\Contracts;


use App\Models\User;

interface ProfileServiceInterface
{
    public function update(User $user, array $data): void;
}
