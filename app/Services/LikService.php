<?php

namespace App\Services;


use App\Contracts\LikeInterface;
use App\Models\Post;
use App\Models\Like;

class LikService implements LikeInterface
{
    public function toggleLike($postId, $userId)
    {
        $post = Post::find($postId);

        $like = Like::where('post_id', $post->id)->where('user_id', $userId)->first();

        if ($like) {
            $like->delete();
            $liked = false;
        } else {
            Like::create([
                'post_id' => $post->id,
                'user_id' => $userId,
            ]);
            $liked = true;
        }

        $likes_count = $post->likes()->count();

        return [
            'likes_count' => $likes_count,
            'liked' => $liked,
        ];
    }
}
