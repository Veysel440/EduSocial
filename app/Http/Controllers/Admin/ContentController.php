<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Models\Post;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ContentController extends Controller
{
    public function posts(): View
    {
        Gate::authorize('moderate-content');

        $posts = Post::query()->with('user:id,name')->withCount(['likers as likes_count', 'comments'])
            ->latest()->latest('id')->paginate(25);

        return view('admin.posts', compact('posts'));
    }

    public function comments(): View
    {
        Gate::authorize('moderate-content');

        $comments = Comment::query()->with(['user:id,name', 'post:id,content'])->latest()->latest('id')->paginate(25);

        return view('admin.comments', compact('comments'));
    }
}
