<?php

namespace App\Contracts;


use App\Models\Post;

interface PostUpdateServiceInterface
{
    public function update(Post $post, array $data): Post;
}
