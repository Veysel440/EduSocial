<?php

namespace App\Services;


use App\Contracts\LikeServiceInterface;
use App\Models\Post;
use App\Models\User;

class LikeService implements LikeServiceInterface
{
    public function toggleLike(User $user, Post $post): array
    {
        $liked = $user->likes()->where('post_id', $post->id)->exists();

        if ($liked) {
            $user->likes()->detach($post->id);
        } else {
            $user->likes()->attach($post->id);
        }

        return [
            'liked' => !$liked,
            'like_count' => $post->likes()->count(),
        ];
    }
}
