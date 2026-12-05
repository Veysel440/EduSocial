<?php

namespace App\Policies;

use App\Models\Comment;
use App\Models\User;

class CommentPolicy
{
    /** Yorumu yazan, gönderinin sahibi veya personel kaldırabilir. */
    public function delete(User $user, Comment $comment): bool
    {
        return $comment->user_id === $user->id
            || $comment->post->user_id === $user->id
            || $user->can('moderate-content');
    }
}
