<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Session\TokenMismatchException;
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

class PlatformTest extends TestCase
{
    use RefreshDatabase;

    public function test_routes_can_be_cached(): void
    {
        $this->assertSame(0, Artisan::call('route:cache'));
        Artisan::call('route:clear');
    }

    public function test_security_headers_are_sent(): void
    {
        $this->get('/')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('X-Frame-Options', 'DENY')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
    }

    /**
     * Test ortamında CSRF kontrolü atlandığı için ara katmanı test dışı ortam gibi doğrudan çalıştırırız.
     * Laravel 13'teki PreventRequestForgery (Origin + token) yeniden tanımlanmış olsa da POST'u reddetmeli.
     */
    public function test_csrf_protection_rejects_cross_site_post(): void
    {
        $this->app['env'] = 'production';
        $request = Request::create('/gonderiler', 'POST', ['content' => 'x'], server: ['HTTP_ORIGIN' => 'https://evil.example', 'HTTP_SEC_FETCH_SITE' => 'cross-site']);
        $request->setLaravelSession($this->app['session']->driver());

        $this->expectException(TokenMismatchException::class);
        $this->app->make(PreventRequestForgery::class)->handle($request, fn () => response('geçti'));
    }

    public function test_design_catalog_renders_without_database_writes(): void
    {
        $this->get('/tasarim')->assertOk()->assertSee('Defter')->assertSee('Kenar çizgisi')->assertSee('Ad soyad alanı zorunludur.');
        $this->assertDatabaseCount('posts', 0);
        $this->assertDatabaseCount('users', 0);
    }

    public function test_every_app_page_renders_for_a_member(): void
    {
        $this->seed();
        $admin = User::where('email', 'admin@edusocial.test')->firstOrFail();
        $student = User::where('email', 'ogrenci@edusocial.test')->firstOrFail();

        foreach (['/akis', '/akis?kitle=student&tur=question', '/kesfet', '/kesfet?q=türev', '/defterim', '/bildirimler', '/mesajlar', "/mesajlar?kisi={$admin->id}", "/profil/{$student->id}", '/profil/duzenle', '/gonderiler/1', '/gonderiler/1/duzenle'] as $url) {
            $res = $this->actingAs($admin)->get($url);
            $this->assertContains($res->getStatusCode(), [200, 403], $url);
        }
        // Demo yöneticisinde 2FA kapalı gelir: yönetim önce kuruluma yönlendirir (M47).
        $this->actingAs($admin)->get('/yonetim')->assertRedirect('/profil/guvenlik');
        $this->actingAs($admin)->withSession(['auth.password_confirmed_at' => time()])->get('/profil/guvenlik')->assertOk()->assertSee('Kurulumu başlat');

        $admin->forceFill(['two_factor_secret' => encrypt('JBSWY3DPEHPK3PXP'), 'two_factor_confirmed_at' => now()])->save();
        foreach (['/yonetim', '/yonetim/kullanicilar', "/yonetim/kullanicilar/{$student->id}", '/yonetim/gonderiler', '/yonetim/yorumlar', '/yonetim/sikayetler', '/yonetim/aile-baglari', '/yonetim/kayitlar'] as $url) {
            $this->actingAs($admin)->get($url)->assertOk();
        }
        $this->actingAs($student)->get('/aile')->assertOk()->assertSee('Ayşe Kaya');
        $this->actingAs($student)->get('/akis')->assertOk()->assertSee('Türev');
    }
}
