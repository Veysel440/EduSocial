# EduSocial — Mimari Kararlar (Claude × ChatGPT tasarım incelemesi)

Tarih: 2026-12-05. Kaynak: [01-inceleme-raporu.md](01-inceleme-raporu.md).

Rapor ChatGPT'ye ikinci kıdemli mühendis rolüyle sunuldu ve iki turda tartışıldı. Aşağıdaki tablo ortak kararları gösteriyor.

## Bağlamın değiştirdiği kararlar

Proje **canlıda değil**: tek commit var, SQLite kullanılıyor, gerçek kullanıcı verisi yok. Bu yüzden ChatGPT'nin ilk turda önerdiği şu adımlar gereksiz mühendislik olarak geri çekildi:
- Kademeli yükseltme (11 → 12 → 13)
- Expand–Migrate–Contract ve migration map tablosu
- Spatie paketini şimdiden kurmak

Uygulama gerçek öğrencilere açılmadan önce bu konular yeniden değerlendirilmeli.

## Karar tablosu

| ID | Karar | Durum | Kimin itirazıyla |
|---|---|---|---|
| M01 | Güvenlik yamaları yükseltmeden önce yapılır | Uzlaşıldı | |
| M02 | Test ve CI her fazda yer alır, sona bırakılmaz | Uzlaşıldı | ChatGPT (ilk planda Faz 6'daydı) |
| M03 | Laravel 13 + PHP 8.4 | Uzlaşıldı | |
| M04 | Laravel doğrudan 11 → 13 yükseltilir; 12 ve 13 yükseltme notları okunur | Uzlaşıldı | Claude (kademeli yükseltmeye karşı) |
| M05–M06 | Tek değerli `user_type` enum'u yerine **kitle rolleri pivot tablosu** kullanılır (bir kişi hem mezun hem eğitimci olabilir) | Uzlaşıldı | ChatGPT |
| M07–M08 | Personel yetkisi `users.staff_role` backed enum'unda tutulur (`none`, `moderator`, `admin`). Adlandırılmış Gate'ler ve Policy kullanılır, **`Gate::before` yok**. Spatie okul kapsamlı yetki gerektiğinde gelir | Uzlaşıldı | Claude (Spatie'ye karşı), ChatGPT (`is_admin`'e karşı) |
| M09 | Eğitimci rolü kayıtta seçilse bile **doğrulanmadan** ayrıcalık vermez | Uzlaşıldı | |
| M10 | Rotalar alanlara göre ayrılır (`web.php`, `admin.php`). Ad çakışması olmaz, `route:cache` çalışır | Uzlaşıldı | ChatGPT (tek dosyaya karşı) |
| M11–M12 | Beğeni ve yer imi tek kaynaktır, **idempotent PUT/DELETE** ile yönetilir (toggle yok) | Uzlaşıldı | ChatGPT |
| M13 | Kararlı sıralı cursor pagination (`created_at` + `id`), `withCount`, eager load | Uzlaşıldı | |
| M14 | Bootstrap, Sass ve Tailwind 3 kalkar; **Tailwind 4 + Vite 7** gelir | Uzlaşıldı | |
| M15 / M32 | `laravel/ui` → **Fortify** bu sprintte yapılır, geçici bir auth katmanı yazılmaz | Uzlaşıldı | ChatGPT (`laravel/ui` L13 desteklemiyor, doğrulandı) |
| M16–M17 | Blade + Alpine temel alınır; Livewire 4 sonraki sprintte, gerekli ekranlara seçici olarak eklenir | Uzlaşıldı | Claude (ertelemeyi önerdi) |
| M18 | Tek gerçekleştirimi olan 16 arayüz kaldırılır; yan etkili işler Action sınıflarına taşınır | Uzlaşıldı | |
| M19–M20 | Laravel Notifications (database kanalı). Eski tablodan veri taşıyan idempotent ve basit bir migration yazılır | Uzlaşıldı | Claude |
| M21–M22 | **Çocuk güvenliği ve moderasyon lansman engelleyicidir** | Uzlaşıldı | ChatGPT (en güçlü itirazı) |
| M23 | Reverb ertelendi; mesajlaşma önce HTTP üzerinden doğru çalışmalı | Ertelendi | |
| M24–M25 | **Defter 2.0** tasarım dili, merkezi token'lar ve Blade bileşen kataloğu | Uzlaşıldı | |
| M26 | Her faz ölçülebilir kapanış kriterleriyle kapanır | Uzlaşıldı | ChatGPT |
| M27 | MVP'de yetişkin–reşit olmayan arası genel DM tamamen kapalıdır (merkezi `MessagePolicy::send`) | Uzlaşıldı | |
| M28 | Beğeni ve yer imi Alpine ile iyimser UI kullanır: hata olursa geri alınır, sunucunun döndürdüğü sayı esas alınır | Uzlaşıldı | |
| M29 | Kartın solundaki **kenar boşluğu çizgisi** (margin line) marka imzası olur; gönderi türünü renk + ikon + etiketle kodlar | Uzlaşıldı | Claude önerdi |
| M30 | Fraunces (başlık) + Instrument Sans (gövde) | Uzlaşıldı | |
| M31 | CI başlangıçta SQLite ile çalışır | Uzlaşıldı | |

## Bu sprintin kapsamı

- Test iskeleti ve güvenlik regresyon testleri, GitHub Actions
- K1–K9 güvenlik bulguları + mass assignment, unique kısıtlar, CSRF
- StaffRole enum, Gate ve Policy; kitle rolleri pivot tablosu
- Doğruluk hataları ve sayfalama
- Laravel 13, PHP 8.4, Fortify (temel), Tailwind 4, Vite 7
- Tasarım token'ları, Blade bileşen kataloğu ve `/tasarim` katalog sayfası

## Sonraki sprint (lansman engelleyiciler dahil)

- Veli–öğrenci bağı (`guardian_links`), yaş kategorisi ve doğrulama
- ~~Şikâyet, engelleme, moderasyon vakaları, audit log~~ — tamamlandı (`feature/moderasyon`, aşağıya bakın)
- ~~Fortify 2FA (personel için zorunlu), e-posta doğrulama~~ — tamamlandı (M47–M50)
- Livewire 4 (akış, gönderi oluşturma, yorum, yönetim tabloları)
- Bütün ekranların Defter 2.0 ile yeniden tasarımı, Kara Tahta modunun ekran ekran doğrulanması
- KVKK: aydınlatma metni, veri dışa aktarma, hesap silme

## Moderasyon katmanı (tamamlandı)

| No | Karar |
| --- | --- |
| M33 | Engelleme iki yönlüdür ve karşı tarafa açıklanmaz: gönderi, yorum ve profil 404 döner; yorum, beğeni, defter ve mesaj kapanır; kişi aramasında görünmez |
| M34 | Şikâyet konuları: gönderi, yorum, kişi, mesaj. Mesajı yalnız alıcısı bildirir ve moderatör yalnız o mesajın metnini görür. Kendi içeriği bildirilemez, aynı şey iki kez bildirilemez |
| M35 | Öncelik gerekçeden gelir: çocuk güvenliği ve kendine zarar = acil (2), taciz/nefret/cinsel/mahremiyet = yüksek (1). Acil bildirimde kullanıcıya 112 yönlendirmesi gösterilir |
| M36 | 3 farklı kişiden açık şikâyet alan gönderi veya yorum moderatör kararına kadar otomatik gizlenir (`MODERATION_AUTO_HIDE_THRESHOLD`); sahibi ve personel görmeye devam eder |
| M37 | Şikâyetler içerik başına vakada toplanır; tek karar bütün açık şikâyetleri kapatır: içeriği kaldır, ihlal yok (gizliyse geri aç) veya hesabı askıya al (yalnız yönetici, yalnız kişi vakasında) |
| M38 | Bildirene sonuç bildirilir; kararı veren moderatör ve bildiren kişi karşı tarafa açıklanmaz. Şikâyet anındaki metin (snapshot) kanıt olarak saklanır |
| M39 | Askıya alınan hesap giriş yapamaz, açık oturumu bir sonraki istekte kapanır; personel ve kişinin kendisi askıya alınamaz. Askı mesajı yalnız parola doğruysa gösterilir |
| M40 | Denetim kaydı (`audit_logs`) yalnız eklenir; model güncelleme ve silmeyi reddeder. Rol değişikliği (önce/sonra), personelin içerik kaldırması, vaka kararları, askı ve hesap silme kaydedilir; sahibin kendi silmesi kaydedilmez |
| M41 | Veli–öğrenci bağı öğrencinin verdiği tek kullanımlık kodla başlar; veli öğrenciyi arayıp kendiliğinden istek gönderemez. Kod 72 saat geçerli, yeni kod eskisini geçersiz kılar |
| M42 | Kod düz metin saklanmaz: uygulama anahtarıyla HMAC-SHA256. Karışan karakterler (0/O, 1/I/L) alfabede yok; kod biçimden bağımsız karşılaştırılır. Deneme kullanıcı başına dakikada 5, IP başına saatte 20 |
| M43 | Kodla oluşan bağ hiçbir yetki açmaz; okul yönetimi (yalnız `manage-users`) kayıtlardan doğrulayıp onaylar. Moderatör kimlik bağı kuramaz |
| M44 | Onaylı bağın tek etkisi o veli ile o öğrenci arasında bire bir mesajdır; veli çocuğun başka yazışmalarını, beğenilerini veya defterini görmez. Engelleme bağdan önce gelir |
| M45 | Öğrenci velisini dahil iki taraf da bağı her an kaldırabilir: istismar durumunda çocuğun elinde bir çıkış olmalı. Öğrenciye her yeni bağ isteği bildirilir |
| M46 | Bir öğrenciye en çok 4 veli bağlanır. İstek, onay, ret ve kaldırma denetim kaydına yazılır |
| M47 | Personel yetkileri (`moderate-content`, `manage-users`) yalnız onaylanmış iki adımlı doğrulamayla işler. 2FA'sız personel yönetim ekranında kurulum sayfasına yönlenir; politikalar personeli `isStaff()` ile değil bu yeteneklerle tanır. Kural yalnız yerelde `STAFF_TWO_FACTOR_REQUIRED=false` ile kapanır, production'da kapanmaz |
| M48 | E-postası doğrulanmamış hesap yalnız doğrulama ekranını ve çıkışı kullanır. E-posta değişince doğrulama düşer ve yeni adrese bağlantı gider. Eski veritabanından gelen hesaplar da ilk girişte doğrular |
| M49 | 2FA kurulumu uygulamadan alınan ilk kodla onaylanmadan etkinleşmez. Güvenlik sayfası ve 2FA aç/kapat parola onayı ister; kurtarma kodları yalnız üretildikleri anda gösterilir ve her biri bir kez çalışır |
| M50 | 2FA kod denemesi bekleyen giriş başına dakikada 5. Askıdaki hesap kod ekranına hiç ulaşmaz. Personelin 2FA açma, kapatma ve kod yenileme işlemleri denetim kaydına yazılır |

## Ölçülebilir kabul kriterleri (bu sprint)

| Kontrol | Hedef |
|---|---|
| Misafirin admin uçlarına erişimi | Giriş sayfasına yönlenir |
| Personel olmayan kullanıcının admin uçlarına erişimi | 403 |
| Başkasının gönderisini, mesajını veya bildirimini değiştirme | 403, veritabanı değişmez |
| Kullanıcı arama JSON'u | Yalnız `id`, `name`, `avatar_url` |
| Kayıt veya profil isteğinden `staff_role` atama | Mümkün değil |
| XSS girdisi | Metin olarak görünür, çalışmaz |
| Aynı beğeninin iki kez PUT edilmesi | Tek kayıt oluşur |
| Akış sorgu sayısı (20 gönderi) | ≤ 8 |
| `php artisan route:cache` | Başarılı |
| Görsel yükleme | Yalnız jpg/png/webp, en çok 4 MB, UUID adıyla `storage` altına |
| Kontrast (metin) | ≥ 4.5:1 (ChatGPT ölçümü: ikincil metin 5.13, vurgu 9.95) |
