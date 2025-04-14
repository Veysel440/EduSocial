<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Comment;
use App\Models\Post;
use Illuminate\Support\Facades\Auth;
use App\Models\Notification;
class CommentController extends Controller
{
    public function show($id)
    {
        $post = Post::with('comments.users')->findOrFail($id);
        return view('posts.show', compact('post'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'post_id' => 'required|exists:posts,id',
            'comment_text' => 'required|string|max:500',
        ]);

        $comment = Comment::create([
            'post_id' => $request->post_id,
            'user_id' => auth()->id(),
            'comment_text' => $request->comment_text,
        ]);

        Notification::create([
            'user_id' => $comment->post->user_id,
            'notification_text' => Auth::user()->name . ' gönderinize yorum yaptı: "' . $comment->content . '"',
        ]);


        return response()->json([
            'status' => 'success',
            'message' => 'Yorumunuz başarıyla eklendi.',
            'comments' => $comment
        ]);
    }
}
