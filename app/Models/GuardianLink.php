<?php

namespace App\Models;

use App\Enums\GuardianRelation;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * Veli ile öğrenci arasındaki bağ. `verified_at` boşsa okul onayı bekliyor demektir ve hiçbir yetki açmaz.
 *
 * @property int $id
 * @property int $guardian_id
 * @property int $student_id
 * @property GuardianRelation $relation
 * @property Carbon|null $verified_at
 * @property int|null $verified_by
 * @property Carbon $created_at
 */
class GuardianLink extends Model
{
    public const MAX_GUARDIANS_PER_STUDENT = 4;

    protected $guarded = ['*'];

    protected $attributes = ['verified_at' => null, 'verified_by' => null];

    protected function casts(): array
    {
        return ['relation' => GuardianRelation::class, 'verified_at' => 'datetime'];
    }

    /** @return BelongsTo<User, $this> */
    public function guardian(): BelongsTo
    {
        return $this->belongsTo(User::class, 'guardian_id');
    }

    /** @return BelongsTo<User, $this> */
    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    /** @return BelongsTo<User, $this> */
    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function isActive(): bool
    {
        return $this->verified_at !== null;
    }

    public function involves(User $user): bool
    {
        return $this->guardian_id === $user->id || $this->student_id === $user->id;
    }

    /**
     * @param  Builder<GuardianLink>  $query
     * @return Builder<GuardianLink>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->whereNotNull('verified_at');
    }

    /**
     * @param  Builder<GuardianLink>  $query
     * @return Builder<GuardianLink>
     */
    public function scopePending(Builder $query): Builder
    {
        return $query->whereNull('verified_at');
    }
}
