<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Notifications\PostLiked;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Beğeni ve defter (yer imi) için idempotent uçlar (M11–M12): PUT ekler, DELETE kaldırır, tekrar eden
 * istek durumu değiştirmez. Yanıt her zaman sunucudaki gerçek durumu ve sayıyı döner; arayüz buna uyar.
 */
class ReactionController extends Controller
{
    public function like(Request $request, Post $post): JsonResponse
    {
        $this->authorize('interact', $post);
        $changes = $request->user()->likedPosts()->syncWithoutDetaching([$post->id]);

        if ($changes['attached'] !== [] && $post->user_id !== $request->user()->id) {
            $post->user->notify(new PostLiked($request->user(), 'post', $post->id));
        }

        return $this->likeState($request, $post);
    }

    public function unlike(Request $request, Post $post): JsonResponse
    {
        $request->user()->likedPosts()->detach($post->id);

        return $this->likeState($request, $post);
    }

    public function bookmark(Request $request, Post $post): JsonResponse
    {
        $this->authorize('interact', $post);
        $request->user()->bookmarkedPosts()->syncWithoutDetaching([$post->id]);

        return response()->json(['bookmarked' => true]);
    }

    public function unbookmark(Request $request, Post $post): JsonResponse
    {
        $request->user()->bookmarkedPosts()->detach($post->id);

        return response()->json(['bookmarked' => false]);
    }

    private function likeState(Request $request, Post $post): JsonResponse
    {
        return response()->json([
            'liked' => $post->likers()->whereKey($request->user()->id)->exists(),
            'likes_count' => $post->likers()->count(),
        ]);
    }
}
