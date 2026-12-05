<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use App\Models\AuditLog;
use App\Models\Post;
use App\Services\MediaStore;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PostController extends Controller
{
    public function __construct(private readonly MediaStore $media) {}

    public function store(StorePostRequest $request): RedirectResponse
    {
        $post = new Post(['content' => $request->validated('content'), 'type' => $request->postType()]);
        $post->user()->associate($request->user());

        if ($request->hasFile('media')) {
            $post->media_path = $this->media->store($request->file('media'), 'posts');
        }

        $post->save();

        return back()->with('status', 'Gönderin paylaşıldı.');
    }

    public function show(Request $request, Post $post): View
    {
        $post = Post::query()->forFeed($request->user())->whereKey($post->id)->firstOrFail();
        $comments = $post->comments()->visibleTo($request->user())->with('user.audienceRoles')->oldest()->oldest('id')->get()
            ->each(fn ($comment) => $comment->setRelation('post', $post));

        return view('posts.show', compact('post', 'comments'));
    }

    public function edit(Post $post): View
    {
        $this->authorize('update', $post);

        return view('posts.edit', compact('post'));
    }

    public function update(UpdatePostRequest $request, Post $post): RedirectResponse
    {
        $post->content = $request->validated('content');

        if ($request->hasFile('media')) {
            $post->media_path = $this->media->replace($post->media_path, $request->file('media'), 'posts');
        } elseif ($request->boolean('remove_media')) {
            $this->media->delete($post->media_path);
            $post->media_path = null;
        }

        $post->save();

        return redirect()->route('posts.show', $post)->with('status', 'Gönderi güncellendi.');
    }

    public function destroy(Request $request, Post $post): RedirectResponse
    {
        $this->authorize('delete', $post);

        if ($post->user_id !== $request->user()->id) {
            AuditLog::record('post.removed', $post, ['author_id' => $post->user_id]);
        }

        $this->media->delete($post->media_path);
        $post->delete();

        return redirect()->route('feed')->with('status', 'Gönderi silindi.');
    }
}
