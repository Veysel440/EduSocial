<?php

namespace App\Policies;

use App\Enums\PostType;
use App\Models\Post;
use App\Models\User;

class PostPolicy
{
    public function create(User $user, PostType $type = PostType::Note): bool
    {
        // Duyuru yalnız doğrulanmış eğitimci veya yönetici tarafından açılır; kayıt formundaki rol yetmez.
        return $type !== PostType::Announcement || $user->isVerifiedEducator() || $user->isAdmin();
    }

    public function update(User $user, Post $post): bool
    {
        return $post->user_id === $user->id;
    }

    /** Sahibi siler; moderatör ve yönetici moderasyon için kaldırabilir. */
    public function delete(User $user, Post $post): bool
    {
        return $post->user_id === $user->id || $user->isStaff();
    }
}
