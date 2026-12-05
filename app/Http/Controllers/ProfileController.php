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
        $viewer = $request->user();

        // Beni engelleyen kişinin profili bana yokmuş gibi görünür; personel moderasyon için görebilir.
        abort_if(! $viewer->is($user) && ! $viewer->can('moderate-content') && $user->hasBlocked($viewer), 404);

        $user->load('audienceRoles')->loadCount('posts');
        $iBlocked = ! $viewer->is($user) && $viewer->hasBlocked($user);

        $posts = Post::query()->forFeed($viewer)->whereBelongsTo($user)->cursorPaginate(20);

        return view('profile.show', compact('user', 'posts', 'iBlocked'));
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

        // Yeni adres kanıtlanana kadar hesap doğrulanmamış sayılır (M48).
        $emailChanged = $user->isDirty('email');
        if ($emailChanged) {
            $user->email_verified_at = null;
        }

        $user->save();

        if ($emailChanged) {
            $user->sendEmailVerificationNotification();

            return redirect()->route('verification.notice')->with('status', 'verification-link-sent');
        }

        return redirect()->route('profile.show', $user)->with('status', 'Profilin güncellendi.');
    }
}
