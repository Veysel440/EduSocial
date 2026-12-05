<?php

namespace App\Notifications;

class GuardianLinkApproved extends SocialNotification
{
    public function kind(): string
    {
        return 'guardian_approved';
    }
}
