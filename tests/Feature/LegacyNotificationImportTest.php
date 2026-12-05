<?php

namespace Tests\Feature;

use App\Models\User;
use App\Support\LegacyNotificationImporter;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

/** M20 kabul kriterleri: kayıp yok, çift kayıt yok, okunma durumu ve tarih korunur, tekrar çalıştırma güvenli. */
class LegacyNotificationImportTest extends TestCase
{
    use RefreshDatabase;

    public function test_import_is_lossless_and_idempotent(): void
    {
        Schema::create('legacy_notifications', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id');
            $t->text('notification_text');
            $t->string('type')->default('post');
            $t->boolean('read_status')->default(false);
            $t->timestamps();
        });

        [$a, $b] = User::factory()->count(2)->create();
        DB::table('legacy_notifications')->insert([
            ['user_id' => $a->id, 'notification_text' => 'Ali gönderinizi beğendi.', 'type' => 'post', 'read_status' => true, 'created_at' => '2025-01-10 10:00:00', 'updated_at' => '2025-01-11 09:00:00'],
            ['user_id' => $b->id, 'notification_text' => 'Ece size bir mesaj gönderdi.', 'type' => 'message', 'read_status' => false, 'created_at' => '2025-02-01 08:30:00', 'updated_at' => '2025-02-01 08:30:00'],
        ]);

        $importer = new LegacyNotificationImporter;
        $this->assertSame(2, $importer->import('legacy_notifications'));
        $this->assertSame(0, $importer->import('legacy_notifications'), 'İkinci çalıştırma yeni kayıt eklememeli.');

        $na = $a->notifications()->sole();
        $this->assertSame('Ali gönderinizi beğendi.', $na->data['text']);
        $this->assertSame('2025-01-10 10:00:00', $na->created_at->format('Y-m-d H:i:s'));
        $this->assertSame('2025-01-11 09:00:00', $na->read_at->format('Y-m-d H:i:s'));
        $this->assertTrue($na->data['legacy_read_at_estimated']);

        $nb = $b->notifications()->sole();
        $this->assertNull($nb->read_at);
        $this->assertSame('message', $nb->data['legacy_type']);

        $this->actingAs($b)->get('/bildirimler')->assertOk()->assertSee('Ece size bir mesaj gönderdi.');
    }
}
