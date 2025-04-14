<?php

namespace App\Services;


use App\Contracts\AdminCommentServiceInterface;
use App\Models\Comment;
use Illuminate\Support\Facades\Auth;


class AdminCommentService implements AdminCommentServiceInterface
{
    public function getAllComments()
    {
        return Comment::all();
    }

    public function store(array $data)
    {
        return Comment::create([
            'post_id' => $data['post_id'],
            'user_id' => $data['user_id'],
            'comment_text' => $data['comment_text'],
        ]);
    }

    public function update(int $id, array $data)
    {
        $comment = Comment::findOrFail($id);
        $comment->update(['comment_text' => $data['comment_text']]);
        return $comment;
    }

    public function delete(int $id)
    {
        $comment = Comment::findOrFail($id);
        return $comment->delete();
    }

    public function findById(int $id)
    {
        return Comment::findOrFail($id);
    }
}
