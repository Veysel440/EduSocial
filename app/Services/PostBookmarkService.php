<?php

namespace App\Services;


use App\Contracts\PostBookmarkServiceInterface;
use App\Models\User;
use App\Models\Post;

class PostBookmarkService implements PostBookmarkServiceInterface
{
    public function toggleBookmark(User $user, Post $post): bool
    {
        if ($user->bookmarks->contains($post->id)) {
            $user->bookmarks()->detach($post->id);
        } else {
            $user->bookmarks()->attach($post->id);
        }

        return $user->bookmarks->contains($post->id);
    }
}
