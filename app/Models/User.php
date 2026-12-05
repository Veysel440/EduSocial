<?php

namespace App\Models;

use App\Enums\AudienceRole;
use App\Enums\StaffRole;
use Database\Factories\UserFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Laravel\Fortify\TwoFactorAuthenticatable;

/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property StaffRole $staff_role
 * @property string|null $profile_picture
 * @property string|null $about
 * @property string|null $class_or_department
 * @property Carbon|null $suspended_at
 * @property string|null $suspension_reason
 * @property Carbon|null $email_verified_at
 * @property Carbon|null $two_factor_confirmed_at
 */
class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, TwoFactorAuthenticatable;

    /**
     * `staff_role` bilerek yok: personel yetkisi yalnız yönetim ekranında, açık atamayla verilir (K7).
     */
    protected $fillable = [
        'name', 'email', 'password', 'about', 'class_or_department',
    ];

    /** İkinci savunma hattı; JSON çıktıları ayrıca açık alan listesiyle üretilir (K5). */
    protected $hidden = [
        'password', 'remember_token', 'email', 'email_verified_at',
        'two_factor_secret', 'two_factor_recovery_codes', 'two_factor_confirmed_at',
    ];

    protected $attributes = [
        'staff_role' => 'none',
        'profile_picture' => null,
        'about' => null,
        'class_or_department' => null,
        'suspended_at' => null,
        'suspension_reason' => null,
        // Kayıttan hemen sonra çıkış yapan yeni örnekte de okunabilsin (strict mode).
        'remember_token' => null,
        'email_verified_at' => null,
        'two_factor_secret' => null,
        'two_factor_recovery_codes' => null,
        'two_factor_confirmed_at' => null,
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'staff_role' => StaffRole::class,
            'suspended_at' => 'datetime',
            'two_factor_confirmed_at' => 'datetime',
        ];
    }

    /** @return HasMany<Post, $this> */
    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }

    /** @return HasMany<AudienceMembership, $this> */
    public function audienceRoles(): HasMany
    {
        return $this->hasMany(AudienceMembership::class);
    }

    /** @return BelongsToMany<Post, $this> */
    public function likedPosts(): BelongsToMany
    {
        return $this->belongsToMany(Post::class, 'likes')->withTimestamps();
    }

    /** @return BelongsToMany<Post, $this> */
    public function bookmarkedPosts(): BelongsToMany
    {
        return $this->belongsToMany(Post::class, 'bookmarks')->withTimestamps();
    }

    /** @return HasMany<Message, $this> */
    public function receivedMessages(): HasMany
    {
        return $this->hasMany(Message::class, 'receiver_id');
    }

    /** @return HasMany<Message, $this> */
    public function sentMessages(): HasMany
    {
        return $this->hasMany(Message::class, 'sender_id');
    }

    /**
     * Bu kullanıcının engellediği hesaplar.
     *
     * @return BelongsToMany<User, $this>
     */
    public function blockedUsers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'user_blocks', 'blocker_id', 'blocked_id')->withTimestamps();
    }

    /**
     * Engelleme iki yönlüdür: engellediklerim ve beni engelleyenler birbirini görmez.
     * Sorguya alt sorgu olarak eklenir; ek bir veritabanı turu gerektirmez.
     */
    public function blockRelationIds(): QueryBuilder
    {
        return DB::table('user_blocks')->select('blocked_id')->where('blocker_id', $this->id)
            ->union(DB::table('user_blocks')->select('blocker_id')->where('blocked_id', $this->id));
    }

    public function isBlockedWith(User $other): bool
    {
        return DB::table('user_blocks')
            ->where(fn ($q) => $q->where('blocker_id', $this->id)->where('blocked_id', $other->id))
            ->orWhere(fn ($q) => $q->where('blocker_id', $other->id)->where('blocked_id', $this->id))
            ->exists();
    }

    public function hasBlocked(User $other): bool
    {
        return DB::table('user_blocks')->where('blocker_id', $this->id)->where('blocked_id', $other->id)->exists();
    }

    /**
     * Veli olarak kurduğu bağlar (çocukları).
     *
     * @return HasMany<GuardianLink, $this>
     */
    public function childLinks(): HasMany
    {
        return $this->hasMany(GuardianLink::class, 'guardian_id');
    }

    /**
     * Öğrenci olarak velileriyle bağları.
     *
     * @return HasMany<GuardianLink, $this>
     */
    public function guardianLinks(): HasMany
    {
        return $this->hasMany(GuardianLink::class, 'student_id');
    }

    /** İki kişi arasında okulca onaylanmış veli–çocuk bağı var mı (yön fark etmez)? */
    public function hasVerifiedFamilyLinkWith(User $other): bool
    {
        return GuardianLink::query()->active()
            ->where(fn ($q) => $q
                ->where(fn ($q) => $q->where('guardian_id', $this->id)->where('student_id', $other->id))
                ->orWhere(fn ($q) => $q->where('guardian_id', $other->id)->where('student_id', $this->id)))
            ->exists();
    }

    public function isSuspended(): bool
    {
        return $this->suspended_at !== null;
    }

    public function hasAudienceRole(AudienceRole $role, bool $verifiedOnly = false): bool
    {
        return $this->audienceRoles->contains(
            fn (AudienceMembership $m) => $m->role === $role && (! $verifiedOnly || $m->verified_at !== null)
        );
    }

    public function isVerifiedEducator(): bool
    {
        return $this->hasAudienceRole(AudienceRole::Educator, verifiedOnly: true);
    }

    public function isStaff(): bool
    {
        return $this->staff_role->isStaff();
    }

    /**
     * Personelin yetkileri ancak bu koşul sağlanınca işler (M47): onaylanmış iki adımlı doğrulama.
     * Personel olmayan herkes için anlamsızdır ve true döner.
     */
    public function meetsStaffSecurity(): bool
    {
        if (! $this->isStaff()) {
            return true;
        }
        if (! config('security.staff_two_factor') && ! app()->isProduction()) {
            return true;
        }

        return $this->two_factor_confirmed_at !== null;
    }

    public function isAdmin(): bool
    {
        return $this->staff_role === StaffRole::Admin;
    }

    /** Profilde gösterilecek birincil kitle etiketi ("Öğrenci", "Eğitimci · doğrulandı"...). */
    public function primaryAudienceLabel(): ?string
    {
        $m = $this->audienceRoles->sortBy(fn (AudienceMembership $m) => $m->verified_at === null)->first();

        return $m?->role->label();
    }

    /** @return Attribute<string, never> */
    protected function avatarUrl(): Attribute
    {
        return Attribute::get(fn () => $this->profile_picture
            ? Storage::disk('public')->url($this->profile_picture)
            : null);
    }

    /** @return Attribute<uppercase-string, never> */
    protected function initials(): Attribute
    {
        return Attribute::get(function (): string {
            $parts = preg_split('/\s+/u', trim($this->name)) ?: [];

            return mb_strtoupper(collect($parts)->take(2)->map(fn ($p) => mb_substr($p, 0, 1))->implode(''));
        });
    }
}
