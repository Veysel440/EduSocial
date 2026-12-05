<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** "Defterim": kullanıcının kaydettiği gönderiler. */
class BookmarkController extends Controller
{
    public function __invoke(Request $request): View
    {
        $posts = Post::query()
            ->forFeed($request->user())
            ->whereHas('bookmarkers', fn ($q) => $q->whereKey($request->user()->id))
            ->cursorPaginate(20);

        return view('bookmarks.index', compact('posts'));
    }
}
