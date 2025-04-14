<?php

namespace App\Contracts;

use App\Models\User;
use App\Models\Post;

interface PostBookmarkServiceInterface
{
    public function toggleBookmark(User $user, Post $post): bool;
}
