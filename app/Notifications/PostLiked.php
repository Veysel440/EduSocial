<?php

namespace App\Notifications;

class PostLiked extends SocialNotification
{
    public function kind(): string
    {
        return 'post_liked';
    }
}
