<?php

namespace App\Notifications;

use App\Enums\ReportSubject;
use Illuminate\Notifications\Notification;

/** Bildirene sonucu söyler; kararı veren moderatör ve bildirilen kişi açıklanmaz. */
class ReportReviewed extends Notification
{
    public function __construct(private readonly ReportSubject $subject, private readonly string $outcome) {}

    /** @return list<string> */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function databaseType(object $notifiable): string
    {
        return 'report_reviewed';
    }

    /** @return array<string, mixed> */
    public function toArray(object $notifiable): array
    {
        return [
            'version' => 1,
            'kind' => 'report_reviewed',
            'subject_type' => 'report',
            'reported' => $this->subject->value,
            'outcome' => $this->outcome,
        ];
    }
}
