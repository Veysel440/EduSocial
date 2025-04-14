<?php

namespace App\Contracts;


use App\Models\Post;

interface PostStoreServiceInterface
{
    public function store(array $data): Post;
}
