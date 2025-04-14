<?php

namespace App\Contracts;

interface LikeInterface
{
    public function toggleLike($postId, $userId);
}
