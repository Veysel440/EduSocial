<?php

namespace App\Notifications;

class GuardianLinkRequested extends SocialNotification
{
    public function kind(): string
    {
        return 'guardian_requested';
    }
}
