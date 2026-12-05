<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateProfileRequest;
use App\Models\Post;
use App\Models\User;
use App\Services\MediaStore;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function show(Request $request, User $user): View
    {
        $user->load('audienceRoles')->loadCount('posts');

        $posts = Post::query()->forFeed($request->user())->whereBelongsTo($user)->cursorPaginate(20);

        return view('profile.show', compact('user', 'posts'));
    }

    public function edit(Request $request): View
    {
        return view('profile.edit', ['user' => $request->user()]);
    }

    public function update(UpdateProfileRequest $request, MediaStore $media): RedirectResponse
    {
        $user = $request->user();
        $user->fill($request->safe()->except('profile_picture'));

        if ($request->hasFile('profile_picture')) {
            $user->profile_picture = $media->replace($user->profile_picture, $request->file('profile_picture'), 'avatars');
        }

        $user->save();

        return redirect()->route('profile.show', $user)->with('status', 'Profilin güncellendi.');
    }
}
