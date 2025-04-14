<?php

namespace App\Http\Controllers;

use App\Contracts\MessageServiceInterface;
use App\Http\Requests\SendMessageRequest;
use Illuminate\Http\Request;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    protected $messageService;

    public function __construct(MessageServiceInterface $messageService)
    {
        $this->messageService = $messageService;
    }

    public function index()
    {
        $messages = $this->messageService->getInboxMessages();
        return view('messages.index', compact('messages'));
    }

    public function store(SendMessageRequest $request)
    {
        try {
            $this->messageService->sendMessage(
                $request->receiver_id,
                $request->message_text
            );

            return response()->json(['status' => 'success', 'message' => 'Mesaj başarıyla gönderildi!']);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 404);
        }
    }

    public function searchUsers(Request $request)
    {
        $users = $this->messageService->searchUsers($request->query('query'));
        return response()->json($users);
    }

    public function markAsRead($id)
    {
        $this->messageService->markAsRead($id);
        return response()->json(['status' => 'success']);
    }
}
