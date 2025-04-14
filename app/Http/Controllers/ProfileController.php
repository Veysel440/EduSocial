<?php

namespace App\Http\Controllers;

use App\Contracts\ProfileServiceInterface;
use App\Http\Requests\UpdateProfileRequest;
use App\Models\Post;
use App\Services\ProfileService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    protected ProfileServiceInterface $profileService;

    public function __construct(ProfileServiceInterface $profileService)
    {
        $this->profileService = $profileService;
    }

    public function show()
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login')->with('error', 'Lütfen giriş yapın.');
        }

        $posts = Post::where('user_id', $user->id)->get();
        return view('profile.index', compact('user', 'posts'));
    }

    public function updateProfile(UpdateProfileRequest $request)
    {
        $this->profileService->update(auth()->user(), $request->validated());

        return redirect()->route('profile')->with('success', 'Profil başarıyla güncellendi!');
    }
}
