<?php

namespace App\Models;

use App\Enums\AudienceRole;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property AudienceRole $role
 * @property Carbon|null $verified_at
 */
class AudienceMembership extends Model
{
    protected $table = 'audience_role_user';

    protected $fillable = ['role'];

    protected function casts(): array
    {
        return [
            'role' => AudienceRole::class,
            'verified_at' => 'datetime',
        ];
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
