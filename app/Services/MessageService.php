<?php

namespace App\Services;


use App\Contracts\MessageServiceInterface;
use App\Models\User;
use App\Models\Message;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;


class MessageService implements MessageServiceInterface
{
    public function getInboxMessages()
    {
        return Auth::user()->receivedMessages()->orderBy('created_at', 'desc')->get();
    }

    public function sendMessage(string $receiverName, string $text)
    {
        $receiver = User::where('name', $receiverName)->first();

        if (!$receiver) {
            throw new \Exception('Kullanıcı bulunamadı!');
        }

        $message = Message::create([
            'sender_id' => Auth::id(),
            'receiver_id' => $receiver->id,
            'message_text' => $text,
            'read_status' => false,
        ]);

        Notification::create([
            'user_id' => $receiver->id,
            'notification_text' => Auth::user()->name . ' size bir mesaj gönderdi.',
        ]);

        return $message;
    }

    public function searchUsers(string $query)
    {
        return User::where('name', 'like', "%{$query}%")->get();
    }

    public function markAsRead(int $messageId)
    {
        $message = Message::findOrFail($messageId);
        return $message->update(['read_status' => true]);
    }
}
