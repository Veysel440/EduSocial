<?php

namespace App\Http\Controllers;

use App\Contracts\AdminCommentServiceInterface;
use App\Http\Requests\AdminStoreCommentRequest;
use App\Http\Requests\AdminUpdateCommentRequest;
use App\Models\Comment;
use Illuminate\Http\Request;

class AdminCommentController extends Controller
{
    protected $admincommentService;

    public function __construct(AdminCommentServiceInterface $admincommentService)
    {
        $this->admincommentService = $admincommentService;
    }

    public function index()
    {
        $comments = $this->admincommentService->getAllComments();
        return view('admin.comments.index', compact('comments'));
    }

    public function store(AdminStoreCommentRequest $request)
    {
        $this->admincommentService->store($request->validated());
        return redirect()->route('admin.comments.index')->with('success', 'Yorum başarıyla eklendi.');
    }

    public function edit($id)
    {
        $comment = $this->admincommentService->findById($id);
        return view('admin.comments.edit', compact('comment'));
    }

    public function update(AdminUpdateCommentRequest $request, $id)
    {
        $this->admincommentService->update($id, $request->validated());
        return redirect()->route('admin.comments.index')->with('success', 'Yorum başarıyla güncellendi.');
    }

    public function destroy($id)
    {
        $this->admincommentService->delete($id);
        return redirect()->route('admin.comments.index')->with('success', 'Yorum başarıyla silindi.');
    }
}
