<?php

namespace App\Contracts;


use App\Models\Post;
use App\Models\User;

interface LikeServiceInterface
{
    public function toggleLike(User $user, Post $post): array;
}
