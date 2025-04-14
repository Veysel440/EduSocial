<?php

namespace App\Contracts;

interface MessageServiceInterface
{
    public function getInboxMessages();
    public function sendMessage(string $receiverName, string $text);
    public function searchUsers(string $query);
    public function markAsRead(int $messageId);
}
