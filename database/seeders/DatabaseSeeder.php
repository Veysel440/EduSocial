<?php

namespace Database\Seeders;

use App\Enums\AudienceRole;
use App\Enums\GuardianRelation;
use App\Enums\PostType;
use App\Models\Comment;
use App\Models\GuardianLink;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Yalnız yerel geliştirme için kurgusal örnek veri. Bütün hesapların parolası: password
 *   admin@edusocial.test (yönetici + doğrulanmış eğitimci), ogretmen@edusocial.test (doğrulama bekleyen eğitimci),
 *   ogrenci@edusocial.test, mezun@edusocial.test, veli@edusocial.test
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->isProduction()) {
            $this->command?->error('Örnek veri production ortamında yüklenmez.');

            return;
        }

        $elif = User::factory()->admin()->withoutTwoFactor()->role(AudienceRole::Educator)->create(['name' => 'Elif Yıldız', 'email' => 'admin@edusocial.test', 'class_or_department' => 'Fizik öğretmeni']);
        $can = User::factory()->role(AudienceRole::Educator, verified: false)->create(['name' => 'Can Demir', 'email' => 'ogretmen@edusocial.test', 'class_or_department' => 'Matematik']);
        $ece = User::factory()->student()->create(['name' => 'Ece Kaya', 'email' => 'ogrenci@edusocial.test', 'class_or_department' => '11-B']);
        $mert = User::factory()->role(AudienceRole::Graduate)->create(['name' => 'Mert Aydın', 'email' => 'mezun@edusocial.test', 'class_or_department' => 'Bilgisayar Mühendisliği']);
        $ayse = User::factory()->role(AudienceRole::Parent)->create(['name' => 'Ayşe Kaya', 'email' => 'veli@edusocial.test']);
        $deniz = User::factory()->student()->create(['name' => 'Deniz Arslan', 'class_or_department' => '11-B']);

        // Ayşe Kaya, Ece'nin okulca onaylanmış velisi: aralarında mesajlaşma açık.
        (new GuardianLink)->forceFill([
            'guardian_id' => $ayse->id, 'student_id' => $ece->id, 'relation' => GuardianRelation::Mother,
            'verified_at' => now()->subDays(20), 'verified_by' => $elif->id,
        ])->save();

        $items = [
            [$elif, PostType::Announcement, "Perşembe 15.00'te fizik çalışma grubumuz B-204'te. Geçen haftanın sorularını birlikte çözeceğiz; defterlerinizi getirin.", 3],
            [$ece, PostType::Question, 'Türev neden “anlık değişim hızı” olarak anlatılıyor? Limit kısmını bir türlü sezgisel olarak oturtamadım.', 1],
            [$mert, PostType::Note, "Bugün öğrendiğim: Pomodoro'da mola, çalışmanın parçası. 25 dakika odak, 5 dakika gerçekten uzaklaşmak; telefona bakmak mola sayılmıyor.", 26],
            [$deniz, PostType::Note, 'Osmanlı tarihini zaman çizelgesiyle çalışınca padişahlar birbirine karışmıyor. Şablonu paylaşmamı isteyen olursa yazsın.', 30],
            [$ayse, PostType::Question, 'Lise hazırlık döneminde ders dışı kitap okumayı nasıl destekleyebiliriz? Önerisi olan veli ve öğretmenleri bekliyorum.', 50],
            [$mert, PostType::Note, 'Üniversitede ilk dönem en çok işime yarayan şey: her dersin sonunda üç cümlelik özet yazmak. Lisede başlasaydım keşke.', 72],
        ];

        foreach ($items as [$author, $type, $text, $hoursAgo]) {
            $post = Post::factory()->for($author)->create(['type' => $type, 'content' => $text, 'created_at' => now()->subHours($hoursAgo)]);
            $post->likers()->attach(collect([$elif, $ece, $mert, $deniz, $can])->reject->is($author)->random(3)->pluck('id'));
        }

        $question = Post::query()->where('type', PostType::Question)->oldest()->first();
        Comment::factory()->for($question)->for($mert)->create(['comment_text' => 'Arabanın hız göstergesini düşün: ortalama hız yolun tamamına bakar, gösterge ise tam o anki hızı. Türev o gösterge.']);
        Comment::factory()->for($question)->for($elif)->create(['comment_text' => 'Güzel benzetme. Perşembe grupta bunu grafik üzerinde, kesen doğrunun teğete dönüşmesiyle göstereceğim.']);

        $ece->bookmarkedPosts()->attach(Post::query()->where('user_id', $mert->id)->pluck('id'));
    }
}
