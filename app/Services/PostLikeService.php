<?php

namespace App\Services;


use App\Contracts\PostLikeServiceInterface;
use App\Models\Like;
use App\Models\Notification;
use App\Models\Post;
use Illuminate\Support\Facades\Auth;

class PostLikeService implements PostLikeServiceInterface
{
    public function toggleLike(int $postId): array
    {
        $user = Auth::user();

        $post = Post::findOrFail($postId);

        $like = Like::where('user_id', $user->id)->where('post_id', $postId)->first();

        if ($like) {
            $like->delete();
            $liked = false;
        } else {
            Like::create([
                'user_id' => $user->id,
                'post_id' => $postId
            ]);
            $liked = true;

            Notification::create([
                'user_id' => $post->user_id,
                'notification_text' => $user->name . ' gönderinizi beğendi.',
            ]);
        }

        $likeCount = Like::where('post_id', $postId)->count();

        return [
            'status' => 'success',
            'like_count' => $likeCount,
            'liked' => $liked,
        ];
    }
}
