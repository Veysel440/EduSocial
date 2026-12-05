<?php

namespace App\Actions\Moderation;

use App\Enums\ReportReason;
use App\Enums\ReportSubject;
use App\Models\AuditLog;
use App\Models\Comment;
use App\Models\Message;
use App\Models\Post;
use App\Models\Report;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

/**
 * Şikâyet kaydı açar. Kişi yalnız görebildiği içeriği ve yalnız kendisine gelen mesajı bildirebilir;
 * kendi içeriğini bildiremez; aynı şeyi iki kez bildiremez. Eşik aşılırsa içerik moderatör kararına kadar gizlenir.
 */
class FileReport
{
    public function handle(User $reporter, ReportSubject $type, int $id, ReportReason $reason, ?string $details): Report
    {
        $subject = $type->modelClass()::query()->find($id) ?? $this->fail('Bildirmek istediğin içerik artık yok.');

        $ownerId = $this->ownerOf($subject);
        if ($ownerId === $reporter->id) {
            $this->fail('Kendi içeriğini bildiremezsin.');
        }
        if (! $this->canSee($reporter, $subject)) {
            $this->fail('Bildirmek istediğin içerik bulunamadı.');
        }
        if (Report::query()->where('reporter_id', $reporter->id)->about($type, $id)->exists()) {
            $this->fail('Bunu zaten bildirdin; moderatörler inceliyor.');
        }

        return DB::transaction(function () use ($reporter, $type, $id, $reason, $details, $subject, $ownerId) {
            $report = new Report;
            $report->forceFill([
                'reporter_id' => $reporter->id,
                'subject_type' => $type,
                'subject_id' => $id,
                'reported_user_id' => $ownerId,
                'reason' => $reason,
                'details' => $details !== null && trim($details) !== '' ? trim($details) : null,
                'priority' => $reason->priority(),
                'snapshot' => $this->snapshotOf($subject),
            ])->save();

            $this->hideIfThresholdReached($type, $subject);

            return $report;
        });
    }

    private function ownerOf(Model $subject): int
    {
        return match (true) {
            $subject instanceof Post, $subject instanceof Comment => (int) $subject->user_id,
            $subject instanceof Message => (int) $subject->sender_id,
            $subject instanceof User => (int) $subject->id,
            default => 0,
        };
    }

    private function canSee(User $reporter, Model $subject): bool
    {
        return match (true) {
            $subject instanceof Post => Gate::forUser($reporter)->allows('interact', $subject),
            $subject instanceof Comment => Gate::forUser($reporter)->allows('interact', $subject->post)
                && Comment::query()->whereKey($subject->id)->visibleTo($reporter)->exists(),
            // Mesajı yalnız alıcısı bildirebilir: moderatörler yalnız bildirilen tek mesajı görür.
            $subject instanceof Message => (int) $subject->receiver_id === $reporter->id,
            $subject instanceof User => ! $subject->hasBlocked($reporter),
            default => false,
        };
    }

    private function snapshotOf(Model $subject): string
    {
        $text = match (true) {
            $subject instanceof Post => $subject->content.($subject->media_path ? "\n[görsel ekli]" : ''),
            $subject instanceof Comment => $subject->comment_text,
            $subject instanceof Message => $subject->message_text,
            $subject instanceof User => trim($subject->name."\n".($subject->about ?? '')),
            default => '',
        };

        return mb_substr((string) $text, 0, 5000);
    }

    private function hideIfThresholdReached(ReportSubject $type, Model $subject): void
    {
        if (! $type->canBeHidden() || $subject->getAttribute('hidden_at') !== null) {
            return;
        }

        $reporters = Report::query()->open()->about($type, (int) $subject->getKey())->distinct()->count('reporter_id');
        if ($reporters < config('moderation.auto_hide_threshold')) {
            return;
        }

        $subject->timestamps = false;
        $subject->forceFill(['hidden_at' => now()])->save();
        AuditLog::record('content.auto_hidden', $subject, ['open_reports' => $reporters], system: true);
    }

    private function fail(string $message): never
    {
        throw ValidationException::withMessages(['subject_id' => $message])->errorBag('report');
    }
}
