<?php

namespace App\Models;

use App\Enums\ReportReason;
use App\Enums\ReportStatus;
use App\Enums\ReportSubject;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int|null $reporter_id
 * @property ReportSubject $subject_type
 * @property int $subject_id
 * @property int|null $reported_user_id
 * @property ReportReason $reason
 * @property string|null $details
 * @property int $priority
 * @property ReportStatus $status
 * @property string|null $snapshot
 * @property int|null $resolved_by
 * @property Carbon|null $resolved_at
 * @property string|null $resolution_note
 * @property Carbon $created_at
 */
class Report extends Model
{
    /** Bütün alanlar FileReport eyleminde açıkça atanır; kullanıcı girdisi toplu atanmaz. */
    protected $guarded = ['*'];

    protected $attributes = [
        'status' => 'open',
        'priority' => 0,
        'details' => null,
        'snapshot' => null,
        'resolved_by' => null,
        'resolved_at' => null,
        'resolution_note' => null,
    ];

    protected function casts(): array
    {
        return [
            'subject_type' => ReportSubject::class,
            'reason' => ReportReason::class,
            'status' => ReportStatus::class,
            'resolved_at' => 'datetime',
            'priority' => 'integer',
        ];
    }

    /** @return BelongsTo<User, $this> */
    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reporter_id');
    }

    /** @return BelongsTo<User, $this> */
    public function reportedUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reported_user_id');
    }

    /** @return BelongsTo<User, $this> */
    public function resolver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'resolved_by');
    }

    /**
     * @param  Builder<Report>  $query
     * @return Builder<Report>
     */
    public function scopeOpen(Builder $query): Builder
    {
        return $query->where('status', ReportStatus::Open->value);
    }

    /**
     * @param  Builder<Report>  $query
     * @return Builder<Report>
     */
    public function scopeAbout(Builder $query, ReportSubject $type, int $id): Builder
    {
        return $query->where('subject_type', $type->value)->where('subject_id', $id);
    }
}
