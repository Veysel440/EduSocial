<?php

namespace App\Http\Controllers;

use App\Http\Requests\SendMessageRequest;
use App\Models\Message;
use App\Models\User;
use App\Notifications\MessageReceived;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class MessageController extends Controller
{
    public function index(Request $request): View
    {
        $me = $request->user();

        // Konuşma listesi: her karşı taraf için en son mesaj.
        $latestIds = Message::query()
            ->selectRaw('MAX(id) as id')
            ->where(fn ($q) => $q->where('sender_id', $me->id)->orWhere('receiver_id', $me->id))
            ->groupByRaw('CASE WHEN sender_id = ? THEN receiver_id ELSE sender_id END', [$me->id])
            ->pluck('id');

        $conversations = Message::query()
            ->with(['sender:id,name,profile_picture', 'receiver:id,name,profile_picture'])
            ->whereKey($latestIds)
            ->latest('id')
            ->get();

        $unreadBySender = Message::query()
            ->where('receiver_id', $me->id)->where('read_status', false)
            ->selectRaw('sender_id, COUNT(*) as total')->groupBy('sender_id')
            ->pluck('total', 'sender_id');

        $partner = null;
        $thread = collect();
        $sendCheck = null;

        if ($request->filled('kisi')) {
            $partner = User::query()->with('audienceRoles')->findOrFail((int) $request->query('kisi'));
            $thread = Message::query()->between($me, $partner)->oldest('id')->limit(200)->get();
            $sendCheck = Gate::inspect('send', [Message::class, $partner]);

            Message::query()->where('sender_id', $partner->id)->where('receiver_id', $me->id)
                ->where('read_status', false)->update(['read_status' => true]);
        }

        return view('messages.index', compact('conversations', 'unreadBySender', 'partner', 'thread', 'sendCheck'));
    }

    public function store(SendMessageRequest $request, User $user): RedirectResponse
    {
        $message = new Message($request->validated());
        $message->sender()->associate($request->user());
        $message->receiver()->associate($user);
        $message->save();

        $user->notify(new MessageReceived($request->user(), 'conversation', $request->user()->id));

        return redirect()->route('messages.index', ['kisi' => $user->id]);
    }
}
