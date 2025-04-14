<?php

namespace App\Services;


use App\Models\Bookmark;
use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;

class BookmarkService
{
    public function getUserBookmarks($userId)
    {
        return Bookmark::where('user_id', $userId)
            ->with('post.user')
            ->get();
    }

    public function getBookmarkedPosts($user)
    {
        return $user->bookmarks;
    }

    public function createBookmark(array $data, Request $request)
    {
        $mediaPath = null;

        if ($request->hasFile('media_path')) {
            $mediaPath = $request->file('media_path')->store('media', 'public');
        }

        return Bookmark::create([
            'user_id' => auth()->id(),
            'post_id' => $data['post_id'],
            'content' => $data['content'] ?? null,
            'media_path' => $mediaPath,
        ]);
    }

    public function deleteBookmark($bookmarkId, $userId)
    {
        $bookmark = Bookmark::where('user_id', $userId)->findOrFail($bookmarkId);
        $bookmark->delete();
    }

    public function toggleBookmark($user, $postId)
    {
        if ($user->bookmarks->contains($postId)) {
            $user->bookmarks()->detach($postId);
            return false;
        } else {
            $user->bookmarks()->attach($postId);
            return true;
        }
    }
}
