<?php

namespace App\Http\Controllers;

use App\Contracts\CommentServiceInterface;
use App\Contracts\NotificationServiceInterface;
use App\Http\Requests\StoreCommentRequest;
use Illuminate\Http\Request;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    protected $notificationService;
    protected $commentService;

    public function __construct(
        NotificationServiceInterface $notificationService,
        CommentServiceInterface $commentService
    ) {
        $this->notificationService = $notificationService;
        $this->commentService = $commentService;
    }

    public function storeNotification($userId, $notificationText)
    {
        $this->notificationService->store($userId, $notificationText);
    }

    public function showNotifications()
    {
        $notifications = $this->notificationService->getAllNotificationsByType();
        return view('notification.index', [
            'postNotifications' => $notifications['post'],
            'messageNotifications' => $notifications['message'],
        ]);
    }

    public function index()
    {
        $grouped = $this->notificationService->getUserNotifications(Auth::id());
        return view('notification.index', [
            'postNotifications' => $grouped->get('post', collect()),
            'messageNotifications' => $grouped->get('message', collect()),
        ]);
    }

    public function markAsRead($id)
    {
        $this->notificationService->markAsRead($id);
        return response()->json(['status' => 'success', 'message' => 'Bildirim okundu olarak işaretlendi.']);
    }

    public function storeComment(StoreCommentRequest $request)
    {
        $this->commentService->addComment(
            $request->post_id,
            $request->comment_text
        );

        return response()->json(['status' => 'success']);
    }
}
