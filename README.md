# EduSocial

Öğrenci, mezun, veli ve eğitimcileri aynı kampüs akışında buluşturan sosyal öğrenme platformu.
Arayüz **Defter 2.0** tasarım sistemiyle yazıldı; katalog uygulama içinde `/tasarim` adresindedir.

| Katman | Teknoloji |
| --- | --- |
| Sunucu | PHP 8.4, Laravel 13, Fortify (kimlik doğrulama) |
| Ön yüz | Blade bileşenleri, Tailwind CSS 4, Alpine.js 3, Vite 7 |
| Yazı tipleri | Fraunces (başlık), Instrument Sans (gövde) — yerel paket, CDN yok |
| Kalite | PHPUnit 12, Larastan (seviye 5), Pint, GitHub Actions |

## Belgeler

- [docs/01-inceleme-raporu.md](docs/01-inceleme-raporu.md) — eski kod tabanının incelemesi, bulunan güvenlik açıkları ve hatalar
- [docs/02-kararlar.md](docs/02-kararlar.md) — ChatGPT ile yapılan mimari tartışmanın karar kaydı (M01–M32), sprint kapsamı ve sonraki adımlar

## Kurulum

```powershell
composer install
npm install
copy .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
npm run build
```

`.env.example` varsayılan olarak SQLite kullanır (`APP_LOCALE=tr`, `APP_TIMEZONE=Europe/Istanbul`).
MySQL kullanacaksanız `DB_CONNECTION=mysql` ve bağlantı bilgilerini girin.

### PHP eklentileri

SQLite ve görsel doğrulama için `pdo_sqlite`, `sqlite3` ve `gd` eklentileri gerekir. `php.ini`'de kapalıysa
`php.ps1` sarmalayıcısı bunları geçici olarak açar:

```powershell
.\php.ps1 artisan migrate --seed
.\php.ps1 vendor/bin/phpunit
.\php.ps1 serve 8000
```

`php artisan serve` alt sürece eklenti bayraklarını aktarmadığı için `php.ps1 serve` PHP'nin yerleşik sunucusunu doğrudan çalıştırır.
Herd kullanıyorsanız site `http://edusocial.test` adresinden de açılır.

## Demo hesapları

`DatabaseSeeder` yalnız production dışında çalışır. Tüm parolalar `password`.

| E-posta | Rol |
| --- | --- |
| admin@edusocial.test | Yönetici + doğrulanmış eğitimci |
| ogretmen@edusocial.test | Eğitimci (doğrulanmamış: duyuru paylaşamaz) |
| ogrenci@edusocial.test | Öğrenci (yalnız öğrencilerle mesajlaşabilir) |
| mezun@edusocial.test | Mezun |
| veli@edusocial.test | Veli |

## Yetki modeli

- **Kitle rolü** (`audience_role_user`): öğrenci, mezun, veli, eğitimci. Bir kullanıcının birden çok rolü olabilir; eğitimci rolü yönetici doğrulaması ister.
- **Personel rolü** (`users.staff_role`): yok, moderatör, yönetici. Kayıt formundan atanamaz.
- Yetenekler adlandırılmış Gate'lerdir: `access-admin`, `moderate-content`, `manage-users`. Gönderi, yorum ve mesaj kuralları Policy sınıflarındadır.

## Güvenlik ve moderasyon

- **Engelleme** (`/profil/{kişi}` → Engelle): iki yönlü; taraflar birbirinin içeriğini görmez, yorum, beğeni ve mesaj kapanır. Liste: `/profil/engellenenler`.
- **Şikâyet**: gönderi, yorum, kişi ve gelen mesaj bildirilebilir. Çocuk güvenliği ve kendine zarar bildirimleri kuyrukta en üste çıkar.
- **Otomatik gizleme**: 3 farklı kişiden şikâyet alan içerik moderatör kararına kadar gizlenir (`MODERATION_AUTO_HIDE_THRESHOLD`).
- **Moderasyon kuyruğu** (`/yonetim/sikayetler`): şikâyetler içerik başına vakada toplanır; karar bildirenlere iletilir.
- **Askıya alma** (yönetici): kullanıcı düzenleme ekranından veya kişi vakasından.
- **Denetim kaydı** (`/yonetim/kayitlar`, yalnız yönetici): değiştirilemez; rol, kaldırma, karar ve askı eylemlerini tutar.

## Kontroller

```powershell
vendor/bin/pint --test
vendor/bin/phpstan analyse --memory-limit=1G
.\php.ps1 vendor/bin/phpunit
npm run build
```

Aynı adımlar `.github/workflows/ci.yml` içinde her push ve PR'da çalışır (ek olarak `route:cache`, `composer audit`, `npm audit`).
