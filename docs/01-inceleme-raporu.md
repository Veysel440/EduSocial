# EduSocial — Kod İnceleme Raporu

Tarih: 2026-12-05 · Dal: `modernize/laravel-13` · İncelenen commit: `ad1fbdc`

## 1. Ürün özeti

EduSocial; öğrenci, mezun, veli ve eğitimcilerin gönderi paylaştığı, yorum yaptığı, beğendiği, kaydettiği ve
birbirine mesaj attığı bir eğitim sosyal ağı. Bir de içerik, kullanıcı, yorum ve bildirimler için yönetim paneli var.

| Alan | Durum |
|---|---|
| Backend | Laravel **11.31**, PHP **^8.2**, `laravel/ui` (Bootstrap auth iskeleti) |
| Frontend | Blade, satır içi `<style>` ve `<script>`. **Bootstrap 5 + Tailwind 3 + Sass** birlikte kurulu, Vite 5 |
| Veritabanı | `.env.example` → SQLite. Session ve kuyruk sürücüsü `database` |
| Boyut | 18 controller, 7 model, 16 servis + 16 arayüz, 11 migration, 33 Blade görünümü, yaklaşık 5.400 satır |
| Test | Yalnız 2 hazır örnek test; **1'i başarısız** |
| Araçlar | Pint kurulu, ama CI, PHPStan ve README yok |
| Git | Tek anlamlı commit ("S.O.L.I.D prensiblerine uygulandı") |

## 2. Kritik bulgular (güvenlik)

| # | Bulgu | Yer | Etki |
|---|---|---|---|
| K1 | **Yönetim paneli korumasız.** `/admin/users`, `/admin/posts` ve `/admin/comments` yalnız `auth` istiyor. `/admin` ve `/admin/notifications/*` hiç giriş istemiyor | `routes/web.php` | Herkes kullanıcı silebilir, bildirim düzenleyebilir. Giriş yapan herkes kullanıcı oluşturabilir ve rolleri değiştirebilir |
| K2 | **`role` middleware'i kayıtlı değil.** `RoleMiddleware` var, ama `bootstrap/app.php` içinde takma adı tanımlı değil | `bootstrap/app.php` | `role:` kullanan rotalar 500 hatası verir. Ayrıca bu rotaların görünümleri (`student.dashboard` vb.) yok |
| K3 | **Sahiplik denetimi yok (IDOR).** Gönderi güncelleme ve silme, mesajı okundu işaretleme ve bildirimi okundu işaretleme yalnız id'ye bakıyor | `PostController`, `MessageService`, `NotificationService` | Herkes başkasının gönderisini silip değiştirebilir |
| K4 | **Kimliksiz uçlar.** `POST /posts`, `/comments`, `/posts/like`, `/explore/*` ve `/messages/search-users` `auth` dışında | `routes/web.php` | Girişsiz istekte `null->id` hatası veya veri sızıntısı |
| K5 | **Kullanıcı arama tüm kolonları döndürüyor.** `User::...->get()` doğrudan JSON'a çevriliyor; modelde `$hidden` yok | `ExploreController::search`, `MessageService::searchUsers` | **Parola hash'leri, e-postalar** ve remember token dışarı sızar |
| K6 | **DOM XSS.** Kullanıcı adı, gönderi metni ve yorum metni `innerHTML` ile şablon dizgisine basılıyor | `explore`, `home`, `profile` ve `messages` görünümleri | Kayıtlı XSS ile oturum çalınabilir |
| K7 | **Kayıtta rol seçimi.** Kayıt formu `eğitimci` seçimine izin veriyor ve bu rol `/admin`'e yönlendiriliyor | `RegisterController` | Yetki yükseltme. Yetkilendirme bir role değil formdaki bir seçime dayanıyor |
| K8 | **Güvensiz dosya yükleme.** `ImageUploadService` dosyayı `time()` adıyla doğrudan `public/` altına taşıyor. MIME/boyut kuralı ve ad çakışması kontrolü belirsiz | `ImageUploadService` | Yükleme yolu tahmin edilebilir; aynı saniyede gelen iki yükleme birbirinin üzerine yazar |
| K9 | Rate limit yok: giriş, mesaj, yorum ve beğeni uçları sınırsız | rotalar | Spam ve kaba kuvvet saldırısı |

## 3. Doğruluk hataları (çalışmayan özellikler)

- **Yinelenen rotalar ve adlar:** `posts.store`, `comments.store`, `posts.like` (×3), `posts.bookmark` (×2), `logout` (×2), `profile.update` (×2), `/home` (×2).
  `php artisan route:cache` **hata veriyor**, yani production'da optimize edilemiyor.
- `Post::likes()` → `belongsToMany(Post::class, 'likes')`. Model kendine bağlanıyor; beğeni sayısı yanlış hesaplanıyor.
- Aynı iş için üç ayrı beğeni yolu var: `LikeController`, `TweetController` ve `PostController::like`. Bunlara bağlı üç servis (`LikeService`, `LikService`, `PostLikeService`) birbirinden farklı yanıt anahtarları döndürüyor (`like_count` / `likes_count`).
- `CommentController::store` bildirim metninde `$comment->content` kullanıyor, ama bu kolon yok (`comment_text` olmalı). Yanıtta `comment.user` yüklü olmadığı için ön yüzde `data.comment.user.name` hata veriyor.
- `CommentService::addComment` var olmayan bir `content` kolonuna yazıyor.
- `PostController::update/destroy` route parametresi `{postId}` iken metot `Post $post` bekliyor. Model bağlama çalışmıyor, boş model siliniyor.
- `PostController::toggleBookmark(User $user, Post $post)` rota parametresi olmadan çağrılıyor.
- `ProfileController` rotası `editProfile` ve `update` metotlarına gidiyor; bu metotlar yok.
- `MessageService::sendMessage` alıcıyı **ada** göre buluyor. Adlar tekil değil, mesaj yanlış kişiye gidebilir.
- `User::notifications()` Laravel'in `Notifiable` trait'indeki ilişkiyi eziyor. Özel `notifications` tablosu, Laravel'in bildirim tablosu şemasıyla çakışıyor.
- `PostStoreService` `media` alanını, `StorePostRequest` ve formlar ise `media_path` alanını bekliyor. Görseller kaydedilmiyor.
- Görsel yolları tutarsız: `public/profiles`, `storage/profile_pictures` ve `default-profile.jpg` / `.png` karışık.
- `bookmarks` tablosunda yabancı anahtarlar iki kez tanımlanmış. `content` ve `media_path` kolonları bir yer imi için anlamsız.
- `/user/{id}/tweets` uç noktası JS'ten çağrılıyor, ama böyle bir rota yok.
- Ana akış ve profil sayfası tüm gönderileri `->get()` ile çekiyor: sayfalama yok, ayrıca N+1 sorgu var (beğeni ve yorum sayıları).

## 4. Mimari değerlendirme

- **"SOLID" yüzeysel uygulanmış.** 16 arayüzün her birinin tek bir gerçekleştirimi var. Bazı controller'lar arayüz yerine somut sınıf
  (`BookmarkService`, `UserService`) enjekte ediyor, bazıları da servisi hiç kullanmadan doğrudan modele yazıyor (`CommentController`).
  Bunun sonucu dolaylılık artmış, tutarlılık azalmış.
- Tek bir alan için çok sayıda servis var (Post için Store, Update, Delete, Like, Bookmark ve Service), ama Policy yok. Asıl gerekli katman, yani **yetkilendirme**, eksik.
- Bildirimler elle yazılmış bir tabloda tutuluyor. Laravel Notifications (database kanalı, kuyruk, gerçek zamanlı yayın) kullanılmıyor.
- Görünümler büyük (250–324 satır), CSS ve JS satır içinde. Bileşen yok, tasarım dili yok. İki CSS çatısı aynı anda yükleniyor.
- Rol modeli bir `enum` string. Yetki ve rol ayrımı yok, "yönetici" kavramı yok.

## 5. Eksik özellikler (eğitim sosyal ağı için)

- Takip etme (takipçi ve takip edilen) ile kişisel akış
- Sınıf ve okul toplulukları (grup), duyuru kanalı (eğitimci → sınıf)
- Gerçek zamanlı mesajlaşma ve bildirim (Reverb / WebSocket), konuşma bazlı mesaj kutusu
- Hashtag/konu, gönderi türleri (soru, kaynak, etkinlik), soru-cevap ile "en iyi cevap"
- Moderasyon: şikâyet etme, engelleme, içerik gizleme. Veli ve öğrenci (reşit olmayan) güvenliği
- KVKK: açık rıza, veri dışa aktarma, hesap silme
- Arama: gönderi ve etiket araması (şu an yalnız kullanıcı adı aranıyor)
- Erişilebilirlik ve mobil uyum, karanlık mod

## 6. Hedef teknoloji

| Katman | Şu an | Hedef |
|---|---|---|
| PHP | ^8.2 | **^8.4** |
| Laravel | 11.31 | **13.x** |
| Auth | laravel/ui | **Fortify** (headless) + Blade bileşenleri |
| Yetki | enum + bozuk middleware | **Policy + Gate**, `UserRole` enum'u ve `admin` rolü |
| CSS | Bootstrap 5 + Tailwind 3 + Sass | **Tailwind 4** (tek başına) + tasarım token'ları |
| Etkileşim | satır içi fetch + innerHTML | **Alpine.js** (Livewire'a geçiş yolu açık) |
| Build | Vite 5 | **Vite 7** + laravel-vite-plugin 2 |
| Test | 2 örnek | PHPUnit 12 feature testleri (yetki, IDOR, XSS, akış) |
| Kalite | — | Pint, Larastan, GitHub Actions CI |

## 7. Önerilen sıralama

1. **Güvenlik yaması:** K1–K9 (Policy, `admin` middleware, `auth` grupları, `$hidden`, XSS'siz DOM, rate limit).
2. **Doğruluk:** tek rota dosyası, tek beğeni/yer imi uç noktası, ilişki düzeltmeleri, sayfalama ve eager loading.
3. **Yükseltme:** Laravel 13, PHP 8.4, Tailwind 4, Vite 7. Bootstrap, Sass ve `laravel/ui` kaldırılır.
4. **Tasarım sistemi:** token'lar, Blade bileşen kataloğu, yeni ana akış.
5. **Özellikler:** takip, topluluklar, gerçek zamanlı yapı, moderasyon.
