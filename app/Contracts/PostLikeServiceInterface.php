<?php

namespace App\Contracts;


interface PostLikeServiceInterface
{
    public function toggleLike(int $postId): array;
}
