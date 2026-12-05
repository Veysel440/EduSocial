<?php

namespace App\Models;

use App\Enums\ReportSubject;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use LogicException;

/**
 * Yönetim ve moderasyon eylemlerinin değiştirilemez kaydı. Yalnız eklenir; güncelleme ve silme reddedilir.
 *
 * @property int $id
 * @property int|null $actor_id
 * @property string $action
 * @property string|null $subject_type
 * @property int|null $subject_id
 * @property string|null $subject_label
 * @property array<string, mixed>|null $metadata
 * @property string|null $ip_address
 * @property Carbon $created_at
 */
class AuditLog extends Model
{
    public const UPDATED_AT = null;

    protected $guarded = ['*'];

    protected function casts(): array
    {
        return ['metadata' => 'array', 'created_at' => 'datetime'];
    }

    protected static function booted(): void
    {
        static::updating(fn () => throw new LogicException('Denetim kaydı değiştirilemez.'));
        static::deleting(fn () => throw new LogicException('Denetim kaydı silinemez.'));
    }

    /**
     * Oturumdaki kullanıcı adına kayıt düşer. Otomatik eylemlerde (ör. eşik aşımıyla gizleme) aktör boş kalır.
     *
     * @param  array<string, mixed>  $metadata
     */
    public static function record(string $action, ?Model $subject = null, array $metadata = [], bool $system = false): self
    {
        $log = new self;
        $log->forceFill([
            'actor_id' => $system ? null : auth()->id(),
            'action' => $action,
            'subject_type' => $subject ? ReportSubject::fromModel($subject)?->value : null,
            'subject_id' => $subject?->getKey(),
            'subject_label' => $subject ? self::labelFor($subject) : null,
            'metadata' => $metadata ?: null,
            'ip_address' => $system ? null : request()->ip(),
        ])->save();

        return $log;
    }

    /** @return BelongsTo<User, $this> */
    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_id');
    }

    private static function labelFor(Model $subject): string
    {
        return match (true) {
            $subject instanceof User => $subject->name,
            $subject instanceof Post => mb_strimwidth((string) $subject->content, 0, 120, '…'),
            $subject instanceof Comment => mb_strimwidth((string) $subject->comment_text, 0, 120, '…'),
            $subject instanceof Message => 'Mesaj #'.$subject->getKey(),
            default => class_basename($subject).' #'.$subject->getKey(),
        };
    }
}
