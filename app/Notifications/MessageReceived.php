<?php

namespace App\Notifications;

class MessageReceived extends SocialNotification
{
    public function kind(): string
    {
        return 'message_received';
    }
}
