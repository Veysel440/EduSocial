<?php

namespace App\Contracts;


interface CommentServiceInterface
{
    public function addComment(int $postId, string $commentText): void;
}
