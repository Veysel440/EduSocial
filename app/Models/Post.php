<?php

namespace App\Models;

use App\Enums\PostType;
use Database\Factories\PostFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;

/**
 * @property int $id
 * @property int $user_id
 * @property PostType $type
 * @property string $content
 * @property string|null $media_path
 * @property Carbon|null $hidden_at
 */
class Post extends Model
{
    /** @use HasFactory<PostFactory> */
    use HasFactory;

    protected $fillable = ['content', 'type'];

    protected $attributes = ['type' => 'note', 'media_path' => null, 'hidden_at' => null];

    protected function casts(): array
    {
        return ['type' => PostType::class, 'hidden_at' => 'datetime'];
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** @return HasMany<Comment, $this> */
    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    /** @return BelongsToMany<User, $this> */
    public function likers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'likes')->withTimestamps();
    }

    /** @return BelongsToMany<User, $this> */
    public function bookmarkers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'bookmarks')->withTimestamps();
    }

    /**
     * Akış kartının ihtiyaç duyduğu her şeyi sabit sayıda sorguyla yükler:
     * yazar + kitle rolleri, beğeni/yorum sayıları, görüntüleyenin beğenip kaydetmediği.
     *
     * @param  Builder<Post>  $query
     * @return Builder<Post>
     */
    public function scopeForFeed(Builder $query, ?User $viewer): Builder
    {
        $query->with(['user.audienceRoles'])->withCount([
            'likers as likes_count',
            'comments' => fn ($q) => $q->whereNull('hidden_at'),
        ]);

        if ($viewer) {
            $query->visibleTo($viewer);
            $query->withExists([
                'likers as liked_by_viewer' => fn ($q) => $q->whereKey($viewer->id),
                'bookmarkers as bookmarked_by_viewer' => fn ($q) => $q->whereKey($viewer->id),
            ]);
        }

        return $query->orderByDesc('created_at')->orderByDesc('id');
    }

    /**
     * Görüntüleyenin görebileceği gönderiler: engelleme ilişkisi olan yazarlar düşer (iki yönlü);
     * şikâyet eşiğiyle gizlenen gönderiyi yalnız sahibi ve personel görür.
     *
     * @param  Builder<Post>  $query
     * @return Builder<Post>
     */
    public function scopeVisibleTo(Builder $query, User $viewer): Builder
    {
        $query->whereNotIn('posts.user_id', $viewer->blockRelationIds());

        if (! $viewer->can('moderate-content')) {
            $query->where(fn ($q) => $q->whereNull('posts.hidden_at')->orWhere('posts.user_id', $viewer->id));
        }

        return $query;
    }

    public function isHidden(): bool
    {
        return $this->hidden_at !== null;
    }

    public function mediaUrl(): ?string
    {
        return $this->media_path ? Storage::disk('public')->url($this->media_path) : null;
    }
}
