<?php

namespace App\Services;



use App\Contracts\NotificationServiceInterface;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;

class NotificationService implements NotificationServiceInterface
{
    public function store(int $userId, string $text, string $type = null)
    {
        return Notification::create([
            'user_id' => $userId,
            'notification_text' => $text,
            'read_status' => false,
            'type' => $type,
        ]);
    }

    public function getUserNotifications(int $userId)
    {
        return Notification::where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->get()
            ->groupBy('type');
    }

    public function markAsRead(int $id): bool
    {
        $notification = Notification::findOrFail($id);
        return $notification->update(['read_status' => true]);
    }

    public function getAllNotificationsByType()
    {
        return [
            'post' => Notification::where('type', 'post')->get(),
            'message' => Notification::where('type', 'message')->get(),
        ];
    }
}
