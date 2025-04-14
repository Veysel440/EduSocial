<?php

namespace App\Http\Controllers;

use App\Contracts\PostBookmarkServiceInterface;
use App\Contracts\PostDeleteServiceInterface;
use App\Contracts\PostLikeServiceInterface;
use App\Contracts\PostStoreServiceInterface;
use App\Contracts\PostUpdateServiceInterface;
use App\Http\Requests\StorePostRequest;
use App\Models\Post;
use App\Models\User;
use App\Http\Requests\UpdatePostRequest;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;

class PostController extends Controller
{
    private PostStoreServiceInterface $storeService;
    private PostUpdateServiceInterface $updateService;
    private PostDeleteServiceInterface $deleteService;
    private PostLikeServiceInterface $likeService;
    private PostBookmarkServiceInterface $bookmarkService;

    public function __construct(
        PostStoreServiceInterface $storeService,
        PostUpdateServiceInterface $updateService,
        PostDeleteServiceInterface $deleteService,
        PostLikeServiceInterface $likeService,
        PostBookmarkServiceInterface $bookmarkService
    ) {
        $this->storeService = $storeService;
        $this->updateService = $updateService;
        $this->deleteService = $deleteService;
        $this->likeService = $likeService;
        $this->bookmarkService = $bookmarkService;
    }

    public function index(): View
    {
        $posts = Post::with('users', 'comments.users', 'likes')->latest()->get();
        return view('home', compact('posts'));
    }

    public function store(StorePostRequest $request): RedirectResponse
    {
        $this->storeService->store($request->validated());

        $route = $request->input('source_page') === 'profile' ? 'profile' : 'home';
        return redirect()->route($route)->with('success', 'Post shared successfully!');
    }

    public function edit(int $postId): View
    {
        $post = Post::findOrFail($postId);
        return view('profile.post_edit', compact('post'));
    }

    public function update(UpdatePostRequest $request, Post $post): RedirectResponse
    {
        $this->updateService->update($post, $request->validated());
        return redirect()->route('home')->with('success', 'Post başarıyla güncellendi.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        $this->deleteService->delete($post);
        return redirect()->route('home')->with('success', 'Post başarıyla silindi.');
    }

    public function toggleBookmark(User $user, Post $post): JsonResponse
    {
        $bookmarked = $this->bookmarkService->toggleBookmark($user, $post);
        return response()->json(['bookmarked' => $bookmarked]);
    }

    public function like(int $postId): JsonResponse
    {
        $result = $this->likeService->toggleLike($postId);
        return response()->json([
            'status' => 'success',
            'like_count' => $result['like_count'],
            'liked' => $result['liked'],
        ]);
    }
}
