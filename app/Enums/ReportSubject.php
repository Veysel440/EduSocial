<?php

namespace App\Enums;

use App\Models\Comment;
use App\Models\Message;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

/**
 * Bildirilebilen şeyler. Laravel'in morph map'i bilerek kullanılmadı: global morph map, mevcut bildirimlerin
 * `notifiable_type` değerini de değiştirirdi. Kısa ad, şikâyet ve denetim kaydı tablolarında saklanır.
 */
enum ReportSubject: string
{
    case Post = 'post';
    case Comment = 'comment';
    case User = 'user';
    case Message = 'message';

    /** @return class-string<Model> */
    public function modelClass(): string
    {
        return match ($this) {
            self::Post => Post::class,
            self::Comment => Comment::class,
            self::User => User::class,
            self::Message => Message::class,
        };
    }

    public function label(): string
    {
        return match ($this) {
            self::Post => 'gönderi',
            self::Comment => 'yorum',
            self::User => 'kişi',
            self::Message => 'mesaj',
        };
    }

    /** Otomatik gizleme yalnız herkese açık içerikte uygulanır. */
    public function canBeHidden(): bool
    {
        return $this === self::Post || $this === self::Comment;
    }

    public static function fromModel(Model $model): ?self
    {
        foreach (self::cases() as $case) {
            if ($model instanceof ($case->modelClass())) {
                return $case;
            }
        }

        return null;
    }
}
