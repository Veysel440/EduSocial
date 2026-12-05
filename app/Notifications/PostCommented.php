<?php

namespace App\Notifications;

class PostCommented extends SocialNotification
{
    public function kind(): string
    {
        return 'post_commented';
    }
}
