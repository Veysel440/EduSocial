<?php

namespace App\Http\Controllers;

use App\Contracts\LikeInterface;
use App\Models\Like;
use Illuminate\Http\Request;

class TweetController extends Controller
{
    protected $likService;

    public function __construct(LikeInterface $likService)
    {
        $this->likService = $likService;
    }

    public function toggleLike(Request $request)
    {
        $user = auth()->user();

        $result = $this->likService->toggleLike($request->post_id, $user->id);

        return response()->json($result);
    }
}
