<?php

namespace App\Http\Controllers;

use App\Enums\AudienceRole;
use App\Enums\PostType;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FeedController extends Controller
{
    public function __invoke(Request $request): View
    {
        $audience = AudienceRole::tryFrom((string) $request->query('kitle'));
        $type = PostType::tryFrom((string) $request->query('tur'));

        $posts = Post::query()
            ->forFeed($request->user())
            ->when($audience, fn ($q) => $q->whereHas('user.audienceRoles', fn ($q) => $q->where('role', $audience->value)))
            ->when($type, fn ($q) => $q->where('type', $type->value))
            ->cursorPaginate(20)
            ->withQueryString();

        return view('feed.index', compact('posts', 'audience', 'type'));
    }
}
