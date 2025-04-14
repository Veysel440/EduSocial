<?php

namespace App\Services;

use App\Contracts\PostUpdateServiceInterface;
use Illuminate\Http\UploadedFile;
use App\Models\Post;
use Illuminate\Support\Facades\Storage;

class PostUpdateService implements PostUpdateServiceInterface
{
    public function update(Post $post, array $data): Post
    {
        $post->content = $data['content'];

        if (isset($data['media']) && $data['media'] instanceof UploadedFile) {
            if ($post->media_path) {
                Storage::delete('public/' . $post->media_path);
            }
            $post->media_path = $data['media']->store('posts', 'public');
        }

        $post->save();
        return $post;
    }
}
