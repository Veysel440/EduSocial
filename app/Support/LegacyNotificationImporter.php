<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Ramsey\Uuid\Uuid;

/**
 * Eski bildirim satırlarını Laravel'in `notifications` şemasına taşır.
 *
 * - İdempotent: her eski satır için kimlik, eski id'den deterministik üretilir (UUID v5),
 *   ikinci çalıştırma mükerrer kayıt oluşturmaz.
 * - Okunma durumu korunur. Eski şemada gerçek okunma zamanı olmadığı için `read_at` sahte bir an
 *   yerine kaydın `updated_at` değerini alır ve `data.legacy_read_at_estimated = true` ile işaretlenir.
 * - Oluşturulma tarihi aynen korunur.
 */
class LegacyNotificationImporter
{
    private const NAMESPACE = '7a1c2d4e-5f60-4b7a-8c9d-0e1f2a3b4c5d';

    /** @return int Yeni eklenen kayıt sayısı */
    public function import(string $legacyTable): int
    {
        $inserted = 0;

        DB::table($legacyTable)->orderBy('id')->chunkById(500, function ($rows) use (&$inserted) {
            $payload = [];
            foreach ($rows as $row) {
                $payload[] = [
                    'id' => Uuid::uuid5(self::NAMESPACE, 'legacy-notification-'.$row->id)->toString(),
                    'type' => 'legacy',
                    'notifiable_type' => (new User)->getMorphClass(),
                    'notifiable_id' => $row->user_id,
                    'data' => json_encode([
                        'version' => 1,
                        'kind' => 'legacy',
                        'legacy_id' => $row->id,
                        'legacy_type' => $row->type ?? 'post',
                        'text' => $row->notification_text,
                        'legacy_read_at_estimated' => (bool) $row->read_status,
                    ], JSON_UNESCAPED_UNICODE),
                    'read_at' => $row->read_status ? ($row->updated_at ?? $row->created_at) : null,
                    'created_at' => $row->created_at,
                    'updated_at' => $row->updated_at,
                ];
            }
            $inserted += DB::table('notifications')->insertOrIgnore($payload);
        });

        return $inserted;
    }
}
