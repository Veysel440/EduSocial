<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCommentRequest;
use App\Models\AuditLog;
use App\Models\Comment;
use App\Models\Post;
use App\Notifications\PostCommented;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(StoreCommentRequest $request, Post $post): RedirectResponse
    {
        $comment = new Comment($request->validated());
        $comment->user()->associate($request->user());
        $post->comments()->save($comment);

        if ($post->user_id !== $request->user()->id) {
            $post->user->notify(new PostCommented($request->user(), 'post', $post->id));
        }

        return redirect()->to(route('posts.show', $post).'#yorum-'.$comment->id)->with('status', 'Yorumun eklendi.');
    }

    public function destroy(Request $request, Comment $comment): RedirectResponse
    {
        $this->authorize('delete', $comment);

        if ($comment->user_id !== $request->user()->id) {
            AuditLog::record('comment.removed', $comment, ['author_id' => $comment->user_id, 'post_id' => $comment->post_id]);
        }
        $comment->delete();

        return back()->with('status', 'Yorum kaldırıldı.');
    }
}
