<?php

namespace App\Contracts;


interface NotificationServiceInterface
{
    public function store(int $userId, string $text, string $type = null);
    public function getUserNotifications(int $userId);
    public function markAsRead(int $id): bool;
    public function getAllNotificationsByType();
}
