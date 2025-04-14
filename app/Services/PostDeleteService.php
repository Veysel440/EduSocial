<?php

namespace App\Services;

use App\Contracts\PostDeleteServiceInterface;
use App\Models\Post;
use Illuminate\Support\Facades\Storage;

class PostDeleteService implements PostDeleteServiceInterface
{
    public function delete(Post $post): void
    {
        if ($post->media_path) {
            Storage::delete('public/' . $post->media_path);
        }
        $post->delete();
    }
}
