<?php

namespace Tests\Feature;

use App\Enums\StaffRole;
use App\Models\AuditLog;
use App\Models\Post;
use App\Models\User;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\URL;
use PragmaRX\Google2FA\Google2FA;
use Tests\TestCase;

/** M47–M50: e-posta doğrulama ve personel için zorunlu iki adımlı doğrulama. */
class AccountSecurityTest extends TestCase
{
    use RefreshDatabase;

    private function otp(User $user): string
    {
        return (new Google2FA)->getCurrentOtp(decrypt($user->fresh()->two_factor_secret));
    }

    private function confirmed(): array
    {
        return ['auth.password_confirmed_at' => time()];
    }

    public function test_unverified_user_is_held_at_the_verification_notice_until_link_is_used(): void
    {
        Notification::fake();
        $user = User::factory()->unverified()->create(['email' => 'ece@example.com']);

        $this->actingAs($user)->get('/akis')->assertRedirect('/email/verify');
        $this->actingAs($user)->post('/gonderiler', ['content' => 'merhaba'])->assertRedirect('/email/verify');
        $this->actingAs($user)->get('/email/verify')->assertOk()->assertSee('ece@example.com');

        $this->actingAs($user)->post('/email/verification-notification')->assertSessionHas('status', 'verification-link-sent');
        Notification::assertSentTo($user, VerifyEmail::class);

        $url = URL::temporarySignedRoute('verification.verify', now()->addHour(), ['id' => $user->id, 'hash' => sha1($user->email)]);
        $this->actingAs($user)->get($url)->assertRedirect('/akis');
        $this->assertNotNull($user->fresh()->email_verified_at);
        $this->actingAs($user->fresh())->get('/akis')->assertOk();
    }

    public function test_tampered_verification_link_is_rejected(): void
    {
        $user = User::factory()->unverified()->create();
        $url = URL::temporarySignedRoute('verification.verify', now()->addHour(), ['id' => $user->id, 'hash' => sha1($user->email)]);

        $this->actingAs($user)->get($url.'x')->assertForbidden();
        $this->actingAs($user)->get(URL::temporarySignedRoute('verification.verify', now()->addHour(), ['id' => $user->id, 'hash' => sha1('baska@example.com')]))->assertForbidden();
        $this->assertNull($user->fresh()->email_verified_at);
    }

    public function test_registration_sends_verification_email(): void
    {
        Notification::fake();

        $this->post('/register', [
            'name' => 'Deniz', 'email' => 'deniz@example.com', 'audience_role' => 'student',
            'password' => 'gizli-parola-123', 'password_confirmation' => 'gizli-parola-123',
        ]);

        Notification::assertSentTo(User::where('email', 'deniz@example.com')->sole(), VerifyEmail::class);
    }

    public function test_changing_email_requires_verifying_the_new_address(): void
    {
        Notification::fake();
        $user = User::factory()->create();

        $this->actingAs($user)->put('/profil', ['name' => $user->name, 'email' => 'yeni@example.com'])->assertRedirect('/email/verify');

        $user->refresh();
        $this->assertSame('yeni@example.com', $user->email);
        $this->assertNull($user->email_verified_at);
        Notification::assertSentTo($user, VerifyEmail::class);

        // Ad değişikliği tek başına doğrulamayı düşürmez.
        $other = User::factory()->create();
        $this->actingAs($other)->put('/profil', ['name' => 'Yeni Ad', 'email' => $other->email])->assertRedirect("/profil/{$other->id}");
        $this->assertNotNull($other->fresh()->email_verified_at);
    }

    public function test_staff_without_two_factor_cannot_use_admin_or_moderation_powers(): void
    {
        $moderator = User::factory()->staff(StaffRole::Moderator)->withoutTwoFactor()->create();
        $post = Post::factory()->create();

        $this->actingAs($moderator)->get('/yonetim')->assertRedirect('/profil/guvenlik');
        $this->actingAs($moderator)->get('/yonetim/sikayetler')->assertRedirect('/profil/guvenlik');
        $this->actingAs($moderator)->delete("/gonderiler/{$post->id}")->assertForbidden();
        $this->assertModelExists($post);

        $secured = User::factory()->staff(StaffRole::Moderator)->create();
        $this->actingAs($secured)->get('/yonetim')->assertOk();
        $this->actingAs($secured)->delete("/gonderiler/{$post->id}")->assertRedirect();
        $this->assertModelMissing($post);
    }

    public function test_requirement_can_be_switched_off_for_local_development_only(): void
    {
        $admin = User::factory()->admin()->withoutTwoFactor()->create();
        config(['security.staff_two_factor' => false]);

        $this->actingAs($admin)->get('/yonetim')->assertOk();

        $this->app['env'] = 'production';
        $this->assertFalse($admin->meetsStaffSecurity());
    }

    public function test_security_page_asks_for_password_first(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/profil/guvenlik')->assertRedirect('/user/confirm-password');
        $this->actingAs($user)->post('/user/confirm-password', ['password' => 'yanlis'])->assertSessionHasErrors('password');
        $this->actingAs($user)->post('/user/confirm-password', ['password' => 'password'])->assertRedirect('/profil/guvenlik');
        $this->actingAs($user)->get('/profil/guvenlik')->assertOk()->assertSee('Kurulumu başlat');
    }

    public function test_two_factor_turns_on_only_after_a_valid_code_and_is_audited_for_staff(): void
    {
        $admin = User::factory()->admin()->withoutTwoFactor()->create();
        $this->actingAs($admin)->withSession($this->confirmed());

        $this->post('/user/two-factor-authentication')->assertRedirect();
        $admin->refresh();
        $this->assertNotNull($admin->two_factor_secret);
        $this->assertNull($admin->two_factor_confirmed_at);
        $this->get('/profil/guvenlik')->assertOk()->assertSee('Onayla ve aç')->assertSee('<svg', false);
        $this->get('/yonetim')->assertRedirect('/profil/guvenlik');

        $this->post('/user/confirmed-two-factor-authentication', ['code' => '000000'])->assertSessionHasErrors('code', null, 'confirmTwoFactorAuthentication');
        $this->assertNull($admin->fresh()->two_factor_confirmed_at);

        $this->post('/user/confirmed-two-factor-authentication', ['code' => $this->otp($admin)])->assertSessionHas('status', 'two-factor-authentication-confirmed');
        $this->assertNotNull($admin->fresh()->two_factor_confirmed_at);
        $this->assertTrue(AuditLog::where('action', 'user.two_factor_enabled')->where('actor_id', $admin->id)->exists());

        // Kurtarma kodları yalnız onay anındaki yönlendirmede görünür.
        $codes = $admin->fresh()->recoveryCodes();
        $this->get('/profil/guvenlik')->assertSee($codes[0]);
        $this->get('/profil/guvenlik')->assertDontSee($codes[0]);
        $this->get('/yonetim')->assertOk();
    }

    public function test_disabling_two_factor_as_staff_is_audited_and_removes_powers(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->withSession($this->confirmed())->delete('/user/two-factor-authentication')->assertRedirect();

        $this->assertNull($admin->fresh()->two_factor_confirmed_at);
        $this->assertTrue(AuditLog::where('action', 'user.two_factor_disabled')->exists());
        $this->actingAs($admin->fresh())->get('/yonetim')->assertRedirect('/profil/guvenlik');
    }

    public function test_login_asks_for_code_and_recovery_codes_work_once(): void
    {
        $user = User::factory()->withTwoFactor()->create(['email' => 'iki@example.com']);
        $login = fn () => $this->post('/login', ['email' => 'iki@example.com', 'password' => 'password']);

        $login()->assertRedirect('/two-factor-challenge');
        $this->assertGuest();
        $this->post('/two-factor-challenge', ['code' => '000000'])->assertSessionHasErrors('code');
        $this->assertGuest();

        $this->post('/two-factor-challenge', ['recovery_code' => 'KURTARMA-KODU-1'])->assertRedirect('/akis');
        $this->assertAuthenticatedAs($user);
        $this->assertNotContains('KURTARMA-KODU-1', $user->fresh()->recoveryCodes());

        $this->post('/logout');
        $login()->assertRedirect('/two-factor-challenge');
        $this->post('/two-factor-challenge', ['recovery_code' => 'KURTARMA-KODU-1'])->assertSessionHasErrors('recovery_code');
        $this->post('/two-factor-challenge', ['code' => $this->otp($user)])->assertRedirect('/akis');
        $this->assertAuthenticatedAs($user);
    }

    public function test_two_factor_challenge_is_rate_limited(): void
    {
        User::factory()->withTwoFactor()->create(['email' => 'iki@example.com']);
        $this->post('/login', ['email' => 'iki@example.com', 'password' => 'password']);

        for ($i = 0; $i < 5; $i++) {
            $this->post('/two-factor-challenge', ['code' => '00000'.$i])->assertSessionHasErrors('code');
        }
        $this->post('/two-factor-challenge', ['code' => '111111'])->assertTooManyRequests();
    }

    public function test_suspended_account_with_two_factor_is_stopped_before_the_challenge(): void
    {
        User::factory()->withTwoFactor()->create(['email' => 'aski@example.com', 'suspended_at' => now()]);

        $this->post('/login', ['email' => 'aski@example.com', 'password' => 'password'])->assertSessionHasErrors('email');
        $this->assertGuest();
        $this->assertNull(session('login.id'));
    }
}
