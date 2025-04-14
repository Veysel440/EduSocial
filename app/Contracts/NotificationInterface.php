<?php

namespace App\Contracts;


interface NotificationInterface
{
    public function getAllNotifications();
    public function getNotificationById($id);
    public function updateNotification($id, $data);
    public function deleteNotification($id);
}
