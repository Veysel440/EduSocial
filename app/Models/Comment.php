<?php

namespace App\Models;

use Database\Factories\CommentFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $post_id
 * @property int $user_id
 * @property string $comment_text
 * @property Carbon|null $hidden_at
 */
class Comment extends Model
{
    /** @use HasFactory<CommentFactory> */
    use HasFactory;

    protected $fillable = ['comment_text'];

    protected $attributes = ['hidden_at' => null];

    protected function casts(): array
    {
        return ['hidden_at' => 'datetime'];
    }

    /**
     * Gönderideki yorumlardan görüntüleyenin görebilecekleri (engelleme ve gizleme kuralları gönderiyle aynı).
     *
     * @param  Builder<Comment>  $query
     * @return Builder<Comment>
     */
    public function scopeVisibleTo(Builder $query, User $viewer): Builder
    {
        $query->whereNotIn('comments.user_id', $viewer->blockRelationIds());

        if (! $viewer->can('moderate-content')) {
            $query->where(fn ($q) => $q->whereNull('comments.hidden_at')->orWhere('comments.user_id', $viewer->id));
        }

        return $query;
    }

    /** @return BelongsTo<Post, $this> */
    public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class);
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
