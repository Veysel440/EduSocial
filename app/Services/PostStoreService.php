<?php

namespace App\Services;

use App\Contracts\PostStoreServiceInterface;
use Illuminate\Http\UploadedFile;
use App\Models\Post;
use Illuminate\Support\Facades\Auth;

class PostStoreService implements PostStoreServiceInterface
{
    public function store(array $data): Post
    {
        $post = new Post();
        $post->user_id = Auth::id();
        $post->content = $data['content'];

        if (isset($data['media']) && $data['media'] instanceof UploadedFile) {
            $post->media_path = $data['media']->store('posts', 'public');
        }

        $post->save();
        return $post;
    }
}
