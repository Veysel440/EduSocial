<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * Öğrencinin velisine kendi eliyle verdiği tek kullanımlık davet kodu.
 *
 * Kod yalnız üretildiği anda bir kez gösterilir; veritabanında uygulama anahtarıyla alınmış HMAC'i durur.
 * Veritabanı sızsa bile kod tersine çevrilemez ve anahtarsız kaba kuvvetle denenemez.
 *
 * @property int $id
 * @property int $student_id
 * @property string $code_hash
 * @property Carbon $expires_at
 * @property Carbon|null $used_at
 * @property int|null $used_by
 */
class GuardianInvite extends Model
{
    public const TTL_HOURS = 72;

    /** Karıştırılabilecek karakterler (0/O, 1/I/L) yok. */
    private const ALPHABET = 'ABCDEFGHJKMNPQRSTUVWXYZ23456789';

    protected $guarded = ['*'];

    protected $attributes = ['used_at' => null, 'used_by' => null];

    protected function casts(): array
    {
        return ['expires_at' => 'datetime', 'used_at' => 'datetime'];
    }

    /** @return BelongsTo<User, $this> */
    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    /**
     * @param  Builder<GuardianInvite>  $query
     * @return Builder<GuardianInvite>
     */
    public function scopeUsable(Builder $query): Builder
    {
        return $query->whereNull('used_at')->where('expires_at', '>', now());
    }

    /** 8 karakter, 31 harfli alfabe (~8.5 × 10^11 olasılık); gösterimde XXXX-XXXX. */
    public static function generateCode(): string
    {
        $code = '';
        for ($i = 0; $i < 8; $i++) {
            $code .= self::ALPHABET[random_int(0, strlen(self::ALPHABET) - 1)];
        }

        return substr($code, 0, 4).'-'.substr($code, 4);
    }

    /** Kullanıcının yazdığı kodu biçimden bağımsız hale getirir: küçük harf, boşluk ve tire fark etmez. */
    public static function normalize(string $input): string
    {
        return preg_replace('/[^A-Z0-9]/', '', mb_strtoupper($input)) ?? '';
    }

    public static function hash(string $code): string
    {
        return hash_hmac('sha256', self::normalize($code), (string) config('app.key'));
    }
}
