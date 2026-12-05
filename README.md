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
| admin@edusocial.test | Yönetici + doğrulanmış eğitimci (2FA kapalı gelir; yönetim önce kurulum ister) |
| ogretmen@edusocial.test | Eğitimci (doğrulanmamış: duyuru paylaşamaz) |
| ogrenci@edusocial.test | Öğrenci Ece Kaya (öğrencilerle ve onaylı velisiyle mesajlaşabilir) |
| mezun@edusocial.test | Mezun |
| veli@edusocial.test | Veli Ayşe Kaya (Ece'nin onaylı velisi) |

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

## Aile bağı (veli–öğrenci)

1. Öğrenci `/aile` sayfasında tek kullanımlık davet kodu oluşturur (72 saat geçerli, yalnız bir kez gösterilir, veritabanında HMAC olarak durur).
2. Veli kendi veli hesabıyla `/aile` sayfasında kodu ve yakınlığını girer; bağ okul onayına düşer, öğrenciye bildirim gider. Kod denemesi dakikada 5 ile sınırlıdır.
3. Yönetici `/yonetim/aile-baglari` ekranında onaylar veya reddeder. Onaylı bağ yalnız bu veli ile bu öğrenci arasında bire bir mesajı açar; engelleme yine önce gelir.
4. Öğrenci, veli veya yönetici bağı her an kaldırabilir. Tüm adımlar denetim kaydına yazılır. Bir öğrenciye en çok 4 veli bağlanabilir.

## Hesap güvenliği

- **E-posta doğrulama**: doğrulanmamış hesap yalnız `/email/verify` ekranını görür. Yerelde e-postalar `storage/logs/laravel.log` dosyasına yazılır (`MAIL_MAILER=log`).
- **İki adımlı doğrulama** (`/profil/guvenlik`, parola onayı ister): QR veya kurulum anahtarı, onay kodu, tek kullanımlık kurtarma kodları.
- **Personel için zorunlu**: moderatör ve yönetici, 2FA açılana kadar yönetim ekranlarına ve moderasyon yetkilerine erişemez. Yerelde denemek için `.env` içinde `STAFF_TWO_FACTOR_REQUIRED=false` (production'da etkisizdir).

## Kontroller

```powershell
vendor/bin/pint --test
vendor/bin/phpstan analyse --memory-limit=1G
.\php.ps1 vendor/bin/phpunit
npm run build
```

Aynı adımlar `.github/workflows/ci.yml` içinde her push ve PR'da çalışır (ek olarak `route:cache`, `composer audit`, `npm audit`).
