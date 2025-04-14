<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\User;
use App\Services\ImageUploadService;
use App\Services\UserService;
use Illuminate\Http\Request;

class UserController extends Controller
{
    protected $userService;
    protected $imageUploadService;

    public function __construct(UserService $userService, ImageUploadService $imageUploadService)
    {
        $this->userService = $userService;
        $this->imageUploadService = $imageUploadService;
    }

    public function index()
    {
        $users = User::all();
        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(StoreUserRequest $request)
    {
        $data = $request->validated();
        $data['profile_picture'] = $this->imageUploadService->uploadProfilePicture($request->file('profile_picture'));
        $this->userService->create($data);

        return redirect()->route('admin.users.index')->with('success', 'Kullanıcı başarıyla eklendi');
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('admin.users.edit', compact('user'));
    }

    public function update(UpdateUserRequest $request, $id)
    {
        $user = User::findOrFail($id);
        $data = $request->validated();

        if ($request->hasFile('profile_picture')) {
            $data['profile_picture'] = $this->imageUploadService->uploadProfilePicture($request->file('profile_picture'));
        }

        $this->userService->update($user, $data);

        return redirect()->route('admin.users.index')->with('success', 'Kullanıcı başarıyla güncellendi');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $this->userService->delete($user);

        return redirect()->route('admin.users.index')->with('success', 'Kullanıcı başarıyla silindi');
    }
}
