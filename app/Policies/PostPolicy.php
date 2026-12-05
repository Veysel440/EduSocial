<?php

namespace App\Policies;

use App\Enums\PostType;
use App\Models\Post;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class PostPolicy
{
    public function create(User $user, PostType $type = PostType::Note): bool
    {
        // Duyuru yalnız doğrulanmış eğitimci veya yönetici tarafından açılır; kayıt formundaki rol yetmez.
        return $type !== PostType::Announcement || $user->isVerifiedEducator() || $user->can('manage-users');
    }

    public function update(User $user, Post $post): bool
    {
        return $post->user_id === $user->id;
    }

    /**
     * Yorum, beğeni ve deftere ekleme. Engelleme ilişkisi varsa veya gönderi şikâyet eşiğiyle gizlendiyse
     * gönderi görüntüleyen için yokmuş gibi davranılır (404): engellendiği kişiye bildirilmez.
     */
    public function interact(User $user, Post $post): Response
    {
        if ($post->user_id !== $user->id && $user->isBlockedWith($post->user)) {
            return Response::denyAsNotFound();
        }
        if ($post->isHidden() && $post->user_id !== $user->id && ! $user->can('moderate-content')) {
            return Response::denyAsNotFound();
        }

        return Response::allow();
    }

    /** Sahibi siler; moderatör ve yönetici (2FA açıkken, M47) moderasyon için kaldırabilir. */
    public function delete(User $user, Post $post): bool
    {
        return $post->user_id === $user->id || $user->can('moderate-content');
    }
}
