<?php

namespace App\Http\Controllers;

use App\Contracts\PostServiceInterface;
use App\Http\Requests\AdminStorePostRequest;
use App\Http\Requests\AdminUpdatePostRequest;
use Illuminate\Http\Request;
use App\Models\Post;

class AdminPostController extends Controller
{
    protected $postService;

    public function __construct(PostServiceInterface $postService)
    {
        $this->postService = $postService;
    }

    public function index()
    {
        $posts = $this->postService->getAll();
        return view('admin.posts.index', compact('posts'));
    }

    public function create()
    {
        return view('admin.posts.create');
    }

    public function store(AdminStorePostRequest $request)
    {
        $this->postService->store($request);
        return redirect()->route('admin.posts.index')->with('success', 'Gönderi başarıyla eklendi.');
    }

    public function edit($id)
    {
        $post = $this->postService->find($id);
        return view('admin.posts.edit', compact('post'));
    }

    public function update(AdminUpdatePostRequest $request, $id)
    {
        $this->postService->update($request, $id);
        return redirect()->route('admin.posts.index')->with('success', 'Gönderi başarıyla güncellendi.');
    }

    public function destroy($id)
    {
        $this->postService->delete($id);
        return redirect()->route('admin.posts.index')->with('success', 'Gönderi başarıyla silindi.');
    }
}
