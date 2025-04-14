<?php

namespace App\Http\Controllers;

use App\Contracts\NotificationInterface;
use App\Http\Requests\UpdateNotificationRequest;
use Illuminate\Http\Request;
use App\Models\Notification;

class AdminNotificationController extends Controller
{
    protected $noticeService;

    public function __construct(NotificationInterface $noticeService)
    {
        $this->noticeService = $noticeService;
    }

    public function index()
    {
        $notifications = $this->noticeService->getAllNotifications();
        return view('admin.notification.index', compact('notifications'));
    }

    public function edit($id)
    {
        $notification = $this->noticeService->getNotificationById($id);
        return view('admin.notification.edit', compact('notification'));
    }

    public function update(UpdateNotificationRequest $request, $id)
    {
        $this->noticeService->updateNotification($id, $request->validated());
        return redirect()->route('admin.notifications.index')->with('success', 'Bildirim başarıyla güncellendi.');
    }

    public function destroy($id)
    {
        $this->noticeService->deleteNotification($id);
        return redirect()->route('admin.notifications.index')->with('success', 'Bildirim başarıyla silindi.');
    }
}
