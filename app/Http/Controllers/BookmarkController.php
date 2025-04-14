<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookmarkRequest;
use App\Services\BookmarkService;
use Illuminate\Http\Request;
use App\Models\Bookmark;
use Illuminate\Support\Facades\Auth;
class BookmarkController extends Controller
{
    protected $bookmarkService;

    public function __construct(BookmarkService $bookmarkService)
    {
        $this->bookmarkService = $bookmarkService;
    }

    public function index()
    {
        $bookmarks = $this->bookmarkService->getUserBookmarks(auth()->id());
        $user = auth()->user();

        return view('bookmarks.index', compact('bookmarks', 'user'));
    }

    public function showBookmarks()
    {
        $bookmarkedPosts = $this->bookmarkService->getBookmarkedPosts(auth()->user());
        return view('bookmarks.index', compact('bookmarkedPosts'));
    }

    public function store(StoreBookmarkRequest $request)
    {
        $this->bookmarkService->store($request->validated(), $request->file('media_path'));
        return back()->with('success', 'Bookmark added!');
    }

    public function destroy($id)
    {
        $this->bookmarkService->delete($id, auth()->id());
        return back()->with('success', 'Bookmark removed!');
    }

    public function toggleBookmark(Request $request)
    {
        $bookmarked = $this->bookmarkService->toggleBookmark(auth()->user(), $request->post_id);

        return response()->json(['bookmarked' => $bookmarked]);
    }
}
