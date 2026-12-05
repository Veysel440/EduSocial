<?php

namespace Tests\Feature;

use App\Enums\AudienceRole;
use App\Enums\StaffRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_sees_landing_and_auth_pages(): void
    {
        $this->get('/')->assertOk()->assertSee('aynı defterde', false);
        $this->get('/login')->assertOk()->assertSee('Defterini aç');
        $this->get('/register')->assertOk()->assertSee('Platformda kimsin?');
    }

    public function test_registration_creates_audience_role_and_never_staff_role(): void
    {
        $this->post('/register', [
            'name' => 'Deniz Öğrenci',
            'email' => 'deniz@example.com',
            'password' => 'gizli-parola-123',
            'password_confirmation' => 'gizli-parola-123',
            'audience_role' => 'student',
            'staff_role' => 'admin',      // K7: yok sayılmalı
            'is_admin' => 1,
        ])->assertRedirect('/akis');

        $user = User::where('email', 'deniz@example.com')->firstOrFail();
        $this->assertSame(StaffRole::None, $user->staff_role);
        $this->assertTrue($user->hasAudienceRole(AudienceRole::Student, verifiedOnly: true));
    }

    public function test_educator_registration_is_unverified(): void
    {
        $this->post('/register', [
            'name' => 'Can Öğretmen', 'email' => 'can@example.com',
            'password' => 'gizli-parola-123', 'password_confirmation' => 'gizli-parola-123',
            'audience_role' => 'educator',
        ])->assertRedirect('/akis');

        $user = User::where('email', 'can@example.com')->firstOrFail();
        $this->assertTrue($user->hasAudienceRole(AudienceRole::Educator));
        $this->assertFalse($user->isVerifiedEducator());
        // Yeni hesap önce e-postasını doğrulamalı (M48); doğrulanınca da personel olmadığı için yönetim kapalı.
        $this->get('/yonetim')->assertRedirect('/email/verify');
        $user->markEmailAsVerified();
        $this->actingAs($user->fresh())->get('/yonetim')->assertForbidden();
    }

    public function test_login_logout_and_rate_limit(): void
    {
        $user = User::factory()->create(['email' => 'ece@example.com']);

        $this->post('/login', ['email' => 'ece@example.com', 'password' => 'password'])->assertRedirect('/akis');
        $this->assertAuthenticatedAs($user);
        $this->post('/logout')->assertRedirect('/');
        $this->assertGuest();

        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', ['email' => 'ece@example.com', 'password' => 'yanlis']);
        }
        $this->post('/login', ['email' => 'ece@example.com', 'password' => 'password'])->assertStatus(429);
    }

    public function test_password_reset_link_can_be_requested(): void
    {
        User::factory()->create(['email' => 'veli@example.com']);

        $this->post('/forgot-password', ['email' => 'veli@example.com'])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('password_reset_tokens', ['email' => 'veli@example.com']);
    }

    public function test_guest_is_redirected_from_app_pages(): void
    {
        foreach (['/akis', '/kesfet', '/mesajlar', '/bildirimler', '/defterim', '/yonetim'] as $url) {
            $this->get($url)->assertRedirect('/login');
        }
        $this->post('/gonderiler', ['content' => 'x'])->assertRedirect('/login');
    }
}
