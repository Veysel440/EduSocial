<?php

namespace App\Contracts;

use App\Models\Post;

interface PostDeleteServiceInterface
{
    public function delete(Post $post): void;
}
