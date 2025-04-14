<?php

namespace App\Services;


use App\Contracts\CommentServiceInterface;
use App\Contracts\NotificationServiceInterface;
use App\Models\Comment;
use App\Models\Post;
use Illuminate\Support\Facades\Auth;


class CommentService implements CommentServiceInterface
{
    protected $notificationService;

    public function __construct(NotificationServiceInterface $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    public function addComment(int $postId, string $commentText): void
    {
        $user = Auth::user();
        $post = Post::findOrFail($postId);

        Comment::create([
            'post_id' => $postId,
            'user_id' => $user->id,
            'content' => $commentText,
        ]);

        $this->notificationService->store(
            $post->user_id,
            "{$user->name}, gönderinize yorum yaptı.",
            'post'
        );
    }
}
