<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\View\View;

class NotificationController extends Controller
{
    public function index(Request $request): View
    {
        $notifications = $request->user()->notifications()->latest()->paginate(30);

        // Bildirimler yalnız kimlik taşır; aktörleri tek sorguda yükle.
        $actorIds = $notifications->getCollection()->pluck('data.actor_id')->filter()->unique();
        $actors = User::query()->whereKey($actorIds)->get(['id', 'name', 'profile_picture'])->keyBy('id');

        return view('notifications.index', compact('notifications', 'actors'));
    }

    /** Sorgu en baştan oturumdaki kullanıcıyla sınırlı: başkasının bildirimi bulunamaz (K3). */
    public function read(Request $request, string $notification): RedirectResponse
    {
        /** @var DatabaseNotification $item */
        $item = $request->user()->notifications()->findOrFail($notification);
        $item->markAsRead();

        $data = $item->data;
        if (($data['subject_type'] ?? null) === 'post') {
            return redirect()->route('posts.show', $data['subject_id']);
        }
        if (($data['subject_type'] ?? null) === 'conversation') {
            return redirect()->route('messages.index', ['kisi' => $data['actor_id']]);
        }

        if (($data['subject_type'] ?? null) === 'family') {
            return redirect()->route('family.index');
        }

        return back();
    }

    public function readAll(Request $request): RedirectResponse
    {
        $request->user()->unreadNotifications->markAsRead();

        return back()->with('status', 'Tüm bildirimler okundu olarak işaretlendi.');
    }
}
