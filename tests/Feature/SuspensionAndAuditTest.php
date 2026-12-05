<?php

namespace Tests\Feature;

use App\Enums\AudienceRole;
use App\Enums\StaffRole;
use App\Models\AuditLog;
use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use LogicException;
use Tests\TestCase;

class SuspensionAndAuditTest extends TestCase
{
    use RefreshDatabase;

    public function test_suspended_account_is_logged_out_and_cannot_log_in(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create(['email' => 'askida@example.com']);

        $this->actingAs($admin)->put("/yonetim/kullanicilar/{$user->id}/askiya-al", ['suspension_reason' => 'Taciz'])->assertRedirect();
        $this->assertTrue($user->fresh()->isSuspended());
        $this->assertSame(1, AuditLog::where('action', 'user.suspended')->where('subject_id', $user->id)->count());

        // Açık oturum bir sonraki istekte kapanır.
        $this->actingAs($user->fresh())->get('/akis')->assertRedirect('/login');
        $this->assertGuest();

        // Doğru parola: askı mesajı. Yanlış parola: genel hata (hesabın durumu sızmaz).
        $this->post('/login', ['email' => 'askida@example.com', 'password' => 'password'])->assertSessionHasErrors(['email' => 'Hesabın askıya alındı. İtiraz için okul yönetimiyle iletişime geç.']);
        $this->assertGuest();
        $this->post('/login', ['email' => 'askida@example.com', 'password' => 'yanlis'])
            ->assertSessionHasErrors('email')
            ->assertSessionHas('errors', fn ($e) => ! str_contains($e->first('email'), 'askıya'));

        $this->actingAs($admin)->delete("/yonetim/kullanicilar/{$user->id}/askiya-al")->assertRedirect();
        auth()->logout();
        $this->post('/login', ['email' => 'askida@example.com', 'password' => 'password'])->assertRedirect('/akis');
    }

    public function test_staff_self_and_moderators_are_guarded(): void
    {
        $admin = User::factory()->admin()->create();
        $mod = User::factory()->staff(StaffRole::Moderator)->create();
        $member = User::factory()->create();

        $this->actingAs($admin)->put("/yonetim/kullanicilar/{$mod->id}/askiya-al", ['suspension_reason' => 'x'])->assertSessionHasErrors('suspension_reason');
        $this->actingAs($admin)->put("/yonetim/kullanicilar/{$admin->id}/askiya-al", ['suspension_reason' => 'x'])->assertSessionHasErrors('suspension_reason');
        $this->actingAs($mod)->put("/yonetim/kullanicilar/{$member->id}/askiya-al", ['suspension_reason' => 'x'])->assertForbidden();

        $this->assertSame(0, User::whereNotNull('suspended_at')->count());
    }

    public function test_role_changes_are_audited_with_before_and_after(): void
    {
        $admin = User::factory()->admin()->create();
        $teacher = User::factory()->role(AudienceRole::Educator, verified: false)->create();

        $this->actingAs($admin)->put("/yonetim/kullanicilar/{$teacher->id}", ['staff_role' => 'moderator', 'audience_roles' => ['educator'], 'verify_educator' => 1]);

        $log = AuditLog::where('action', 'user.roles_changed')->sole();
        $this->assertSame($admin->id, $log->actor_id);
        $this->assertSame(['staff_role' => 'none', 'audience_roles' => ['educator:unverified']], $log->metadata['before']);
        $this->assertSame(['staff_role' => 'moderator', 'audience_roles' => ['educator']], $log->metadata['after']);

        // Değişiklik yoksa kayıt düşmez.
        $this->actingAs($admin)->put("/yonetim/kullanicilar/{$teacher->id}", ['staff_role' => 'moderator', 'audience_roles' => ['educator']]);
        $this->assertSame(1, AuditLog::where('action', 'user.roles_changed')->count());
    }

    public function test_staff_removals_are_audited_but_owner_deletions_are_not(): void
    {
        $mod = User::factory()->staff(StaffRole::Moderator)->create();
        $own = Post::factory()->create();
        $other = Post::factory()->create(['content' => 'Moderatör kaldırdı']);
        $comment = Comment::factory()->create();

        $this->actingAs($own->user)->delete("/gonderiler/{$own->id}");
        $this->actingAs($mod)->delete("/yonetim/gonderiler/{$other->id}");
        $this->actingAs($mod)->delete("/yonetim/yorumlar/{$comment->id}");

        $this->assertSame(['comment.removed', 'post.removed'], AuditLog::orderBy('action')->pluck('action')->all());
        $this->assertSame('Moderatör kaldırdı', AuditLog::where('action', 'post.removed')->value('subject_label'));
    }

    public function test_audit_log_is_append_only_and_admin_only(): void
    {
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin);
        $log = AuditLog::record('user.suspended', User::factory()->create(), ['reason' => 'x']);

        try {
            $log->forceFill(['action' => 'degisti'])->save();
            $this->fail('Güncelleme reddedilmeliydi.');
        } catch (LogicException) {
        }
        try {
            $log->delete();
            $this->fail('Silme reddedilmeliydi.');
        } catch (LogicException) {
        }
        $this->assertSame('user.suspended', $log->fresh()->action);

        $this->get('/yonetim/kayitlar')->assertOk()->assertSee('Hesap askıya alındı');
        $this->actingAs(User::factory()->staff(StaffRole::Moderator)->create())->get('/yonetim/kayitlar')->assertForbidden();
    }
}
