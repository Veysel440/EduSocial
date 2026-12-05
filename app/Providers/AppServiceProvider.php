<?php

namespace App\Providers;

use App\Enums\StaffRole;
use App\Models\User;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        // Geliştirmede N+1 ve tanımsız kolon hatalarını hemen yakala.
        Model::shouldBeStrict(! $this->app->isProduction());

        $this->defineGates();
        $this->defineRateLimits();
    }

    /**
     * Adlandırılmış yetenekler. `Gate::before` bilerek yok: yönetici olmak Policy'leri ve çocuk güvenliği
     * kurallarını otomatik aşmaz (M08). Spatie'ye geçildiğinde bu adlar aynen korunur.
     */
    private function defineGates(): void
    {
        Gate::define('access-admin', fn (User $user) => $user->isStaff());
        // Yönetim girişi 2FA'sız personele de açık: ara katman onu kurulum sayfasına yönlendirir.
        // Asıl yetkiler ise onaylanmış 2FA olmadan işlemez (M47).
        Gate::define('moderate-content', fn (User $user) => $user->isStaff() && $user->meetsStaffSecurity());
        Gate::define('manage-users', fn (User $user) => $user->staff_role === StaffRole::Admin && $user->meetsStaffSecurity());
    }

    private function defineRateLimits(): void
    {
        $key = fn (Request $request) => $request->user()?->id ?: $request->ip();

        // Gönderi, yorum ve mesaj yazımı
        RateLimiter::for('writes', fn (Request $request) => Limit::perMinute(20)->by($key($request)));
        // Beğeni ve yer imi (iyimser arayüz hızlı tıklamaları da kaldırır)
        RateLimiter::for('reactions', fn (Request $request) => Limit::perMinute(120)->by($key($request)));
        // Veli davet kodu: kaba kuvvete karşı dar sınır; kullanıcı ve IP ayrı ayrı sayılır.
        RateLimiter::for('guardian-code', fn (Request $request) => [
            Limit::perMinute(5)->by('u'.$key($request)),
            Limit::perHour(20)->by('ip'.$request->ip()),
        ]);
        // Kişi arama
        RateLimiter::for('search', fn (Request $request) => Limit::perMinute(60)->by($key($request)));
    }
}
