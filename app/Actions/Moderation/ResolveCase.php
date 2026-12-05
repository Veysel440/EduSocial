<?php

namespace App\Actions\Moderation;

use App\Enums\ReportStatus;
use App\Enums\ReportSubject;
use App\Models\AuditLog;
use App\Models\Post;
use App\Models\Report;
use App\Models\User;
use App\Notifications\ReportReviewed;
use App\Services\MediaStore;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Notification;
use Illuminate\Validation\ValidationException;

/**
 * Bir içerik veya kişi hakkındaki bütün açık şikâyetleri tek kararla kapatır (vaka).
 *
 * Kararlar: remove (içeriği kaldır), dismiss (ihlal yok; gizlenmişse geri aç), suspend (hesabı askıya al).
 * Her karar denetim kaydına düşer; bildirenlere moderatörün kim olduğu söylenmeden sonuç bildirilir.
 */
class ResolveCase
{
    public const DECISIONS = ['remove', 'dismiss', 'suspend'];

    public function __construct(private readonly MediaStore $media, private readonly SuspendUser $suspend) {}

    public function handle(User $moderator, ReportSubject $type, int $id, string $decision, ?string $note): void
    {
        $reports = Report::query()->open()->about($type, $id)->get();
        if ($reports->isEmpty()) {
            $this->fail('Bu vaka zaten kapatılmış.');
        }

        $subject = $type->modelClass()::query()->find($id);
        $this->guard($moderator, $type, $subject, $decision);

        DB::transaction(function () use ($moderator, $subject, $decision, $note, $reports) {
            $metadata = [
                'decision' => $decision,
                'report_ids' => $reports->pluck('id')->all(),
                'reasons' => $reports->pluck('reason')->map->value->unique()->values()->all(),
            ];

            // Konu silinmeden önce kaydedilir ki etiket (içerik özeti) okunabilsin.
            AuditLog::record('report.'.($decision === 'dismiss' ? 'dismissed' : 'resolved'), $subject, $metadata + array_filter(['note' => $note]));

            if ($decision === 'remove') {
                $this->remove($subject);
            } elseif ($decision === 'suspend' && $subject instanceof User) {
                $this->suspend->handle($moderator, $subject, $note ?: 'Topluluk kurallarının ihlali');
            } else {
                $this->restore($subject);
            }

            Report::query()->whereKey($reports->pluck('id'))->update([
                'status' => ($decision === 'dismiss' ? ReportStatus::Dismissed : ReportStatus::Resolved)->value,
                'resolved_by' => $moderator->id,
                'resolved_at' => now(),
                'resolution_note' => $note,
                'updated_at' => now(),
            ]);
        });

        $reporters = User::query()->whereKey($reports->pluck('reporter_id')->filter()->unique())->get();
        Notification::send($reporters, new ReportReviewed($type, $decision === 'dismiss' ? 'no_violation' : 'action_taken'));
    }

    private function guard(User $moderator, ReportSubject $type, ?Model $subject, string $decision): void
    {
        if (! in_array($decision, self::DECISIONS, true)) {
            $this->fail('Geçersiz karar.');
        }
        if ($decision === 'suspend') {
            if ($type !== ReportSubject::User) {
                $this->fail('Askıya alma yalnız kişi şikâyetlerinde kullanılır.');
            }
            if (! Gate::forUser($moderator)->allows('manage-users')) {
                $this->fail('Hesap askıya almak için yönetici yetkisi gerekir.');
            }
        }
        if ($decision === 'remove' && ($type === ReportSubject::User)) {
            $this->fail('Kişi şikâyetinde içerik kaldırılamaz; askıya alma veya reddetme seç.');
        }
        if ($decision !== 'dismiss' && $subject === null) {
            $this->fail('İçerik zaten silinmiş; vakayı “ihlal yok” ile kapat.');
        }
    }

    private function remove(?Model $subject): void
    {
        if ($subject instanceof Post) {
            $this->media->delete($subject->media_path);
        }
        $subject?->delete();
    }

    private function restore(?Model $subject): void
    {
        if ($subject !== null && $subject->getAttribute('hidden_at') !== null) {
            $subject->timestamps = false;
            $subject->forceFill(['hidden_at' => null])->save();
        }
    }

    private function fail(string $message): never
    {
        throw ValidationException::withMessages(['decision' => $message]);
    }
}
