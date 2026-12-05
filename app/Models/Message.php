<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $sender_id
 * @property int $receiver_id
 * @property string $message_text
 * @property bool $read_status
 */
class Message extends Model
{
    protected $fillable = ['message_text'];

    protected function casts(): array
    {
        return ['read_status' => 'boolean'];
    }

    /** @return BelongsTo<User, $this> */
    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    /** @return BelongsTo<User, $this> */
    public function receiver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'receiver_id');
    }

    /**
     * İki kişi arasındaki konuşma.
     *
     * @param  Builder<Message>  $query
     * @return Builder<Message>
     */
    public function scopeBetween(Builder $query, User $a, User $b): Builder
    {
        return $query->where(fn ($q) => $q
            ->where(fn ($q) => $q->where('sender_id', $a->id)->where('receiver_id', $b->id))
            ->orWhere(fn ($q) => $q->where('sender_id', $b->id)->where('receiver_id', $a->id)));
    }
}
