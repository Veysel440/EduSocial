<?php

namespace App\Http\Controllers;

use App\Contracts\LikeServiceInterface;
use Illuminate\Http\Request;
use App\Models\Post;
use Illuminate\Support\Facades\Auth;

class LikeController extends Controller
{
    protected $likeService;

    public function __construct(LikeServiceInterface $likeService)
    {
        $this->likeService = $likeService;
    }

    public function like(Post $post)
    {
        $user = Auth::user();

        if (!$user) {
            return response()->json(['status' => 'error', 'message' => 'Unauthorized'], 401);
        }

        $result = $this->likeService->toggleLike($user, $post);

        return response()->json([
            'status' => 'success',
            'like_count' => $result['like_count'],
            'liked' => $result['liked']
        ]);
    }
}
