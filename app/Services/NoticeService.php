<?php

namespace App\Services;



use App\Contracts\NotificationInterface;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;

class NoticeService implements NotificationInterface
{
    public function getAllNotifications()
    {
        return Notification::all();
    }

    public function getNotificationById($id)
    {
        return Notification::findOrFail($id);
    }

    public function updateNotification($id, $data)
    {
        $notification = Notification::findOrFail($id);

        $notification->update([
            'notification_text' => $data['notification_text'],
            'read_status' => $data['read_status'],
        ]);

        return $notification;
    }

    public function deleteNotification($id)
    {
        $notification = Notification::findOrFail($id);
        $notification->delete();
    }
}
