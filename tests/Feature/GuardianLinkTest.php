<?php

namespace Tests\Feature;

use App\Enums\AudienceRole;
use App\Enums\StaffRole;
use App\Models\AuditLog;
use App\Models\GuardianInvite;
use App\Models\GuardianLink;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** M41–M46: veli–öğrenci bağı. */
class GuardianLinkTest extends TestCase
{
    use RefreshDatabase;

    private function invite(User $student): string
    {
        $this->actingAs($student)->post('/aile/davet')->assertRedirect('/aile');

        return session('invite_code');
    }

    private function redeem(User $parent, string $code, string $relation = 'mother')
    {
        return $this->actingAs($parent)->post('/aile/baglan', ['code' => $code, 'relation' => $relation]);
    }

    public function test_invite_code_is_shown_once_and_stored_only_as_hmac(): void
    {
        $student = User::factory()->student()->create();
        $code = $this->invite($student);

        $this->assertMatchesRegularExpression('/^[A-Z2-9]{4}-[A-Z2-9]{4}$/', $code);
        $invite = GuardianInvite::sole();
        $this->assertNotSame($code, $invite->code_hash);
        $this->assertSame(GuardianInvite::hash($code), $invite->code_hash);
        $this->assertSame(GuardianInvite::hash(strtolower(str_replace('-', ' ', $code))), $invite->code_hash, 'Biçim farkı önemsiz olmalı.');

        // Yönlendirmenin hedefinde bir kez görünür, sonraki ziyarette bir daha görünmez.
        $this->actingAs($student)->get('/aile')->assertOk()->assertSee($code);
        $this->actingAs($student)->get('/aile')->assertOk()->assertDontSee($code)->assertSee('Geçerli bir kodun var');
    }

    public function test_new_invite_invalidates_previous_unused_one(): void
    {
        $student = User::factory()->student()->create();
        $parent = User::factory()->role(AudienceRole::Parent)->create();
        $old = $this->invite($student);
        $new = $this->invite($student);

        $this->assertSame(1, GuardianInvite::count());
        $this->redeem($parent, $old)->assertSessionHasErrors('code');
        $this->redeem($parent, $new)->assertSessionHasNoErrors();
    }

    public function test_only_students_create_and_only_parents_redeem(): void
    {
        $graduate = User::factory()->role(AudienceRole::Graduate)->create();
        $student = User::factory()->student()->create();
        $other = User::factory()->student()->create();

        $this->actingAs($graduate)->get('/aile')->assertForbidden();
        $this->actingAs($graduate)->post('/aile/davet')->assertSessionHasErrors('invite');

        $code = $this->invite($student);
        $this->redeem($other, $code)->assertSessionHasErrors('code');
        $this->assertSame(0, GuardianLink::count());
    }

    public function test_redeem_creates_pending_link_that_does_not_open_messaging(): void
    {
        $student = User::factory()->student()->create(['name' => 'Ece Kaya']);
        $parent = User::factory()->role(AudienceRole::Parent)->create();

        $this->redeem($parent, $this->invite($student), 'father')->assertRedirect('/aile')->assertSessionHas('status');

        $link = GuardianLink::sole();
        $this->assertFalse($link->isActive());
        $this->assertSame('father', $link->relation->value);
        $this->assertNotNull(GuardianInvite::sole()->used_at);
        $this->assertSame('guardian_requested', $student->notifications()->sole()->data['kind']);
        $this->assertTrue(AuditLog::where('action', 'guardian_link.requested')->exists());

        $this->actingAs($parent)->post("/mesajlar/{$student->id}", ['message_text' => 'merhaba'])->assertForbidden();
    }

    public function test_code_is_single_use_and_expires(): void
    {
        $student = User::factory()->student()->create();
        [$p1, $p2] = User::factory()->role(AudienceRole::Parent)->count(2)->create();

        $code = $this->invite($student);
        $this->redeem($p1, $code)->assertSessionHasNoErrors();
        $this->redeem($p2, $code)->assertSessionHasErrors(['code' => 'Kod geçersiz veya süresi dolmuş. Öğrenciden yeni bir kod iste.']);

        $code = $this->invite($student);
        $this->travel(GuardianInvite::TTL_HOURS + 1)->hours();
        $this->redeem($p2, $code)->assertSessionHasErrors('code');
        $this->assertSame(1, GuardianLink::count());
    }

    public function test_redeem_is_rate_limited(): void
    {
        $parent = User::factory()->role(AudienceRole::Parent)->create();

        for ($i = 0; $i < 5; $i++) {
            $this->redeem($parent, 'AAAA-AAA'.$i)->assertSessionHasErrors('code');
        }
        $this->redeem($parent, 'AAAA-BBBB')->assertTooManyRequests();
    }

    public function test_admin_approval_opens_messaging_both_ways_only_for_that_pair(): void
    {
        $admin = User::factory()->admin()->create();
        $moderator = User::factory()->staff(StaffRole::Moderator)->create();
        $student = User::factory()->student()->create();
        $classmate = User::factory()->student()->create();
        $parent = User::factory()->role(AudienceRole::Parent)->create();

        $this->redeem($parent, $this->invite($student));
        $link = GuardianLink::sole();

        $this->actingAs($moderator)->get('/yonetim/aile-baglari')->assertForbidden();
        $this->actingAs($moderator)->put("/yonetim/aile-baglari/{$link->id}/onayla")->assertForbidden();

        $this->actingAs($admin)->get('/yonetim/aile-baglari')->assertOk()->assertSee($parent->name);
        $this->actingAs($admin)->put("/yonetim/aile-baglari/{$link->id}/onayla")->assertRedirect();

        $link->refresh();
        $this->assertTrue($link->isActive());
        $this->assertSame($admin->id, $link->verified_by);
        $this->assertTrue(AuditLog::where('action', 'guardian_link.approved')->where('actor_id', $admin->id)->exists());
        $this->assertSame('guardian_approved', $parent->notifications()->sole()->data['kind']);

        $this->actingAs($parent)->post("/mesajlar/{$student->id}", ['message_text' => 'Akşam yemeğe gel'])->assertRedirect();
        $this->actingAs($student)->post("/mesajlar/{$parent->id}", ['message_text' => 'Tamam anne'])->assertRedirect();
        $this->actingAs($parent)->post("/mesajlar/{$classmate->id}", ['message_text' => 'merhaba'])->assertForbidden();
        $this->assertDatabaseCount('messages', 2);
    }

    public function test_either_side_can_revoke_and_strangers_cannot(): void
    {
        $student = User::factory()->student()->create();
        $parent = User::factory()->role(AudienceRole::Parent)->create();
        $stranger = User::factory()->role(AudienceRole::Parent)->create();
        $link = $this->activeLink($parent, $student);

        $this->actingAs($stranger)->delete("/aile/{$link->id}")->assertForbidden();
        $this->actingAs($student)->delete("/aile/{$link->id}")->assertRedirect('/aile');

        $this->assertModelMissing($link);
        $this->assertTrue(AuditLog::where('action', 'guardian_link.removed')->exists());
        $this->actingAs($parent)->post("/mesajlar/{$student->id}", ['message_text' => 'hey'])->assertForbidden();
    }

    public function test_block_overrides_active_link(): void
    {
        $student = User::factory()->student()->create();
        $parent = User::factory()->role(AudienceRole::Parent)->create();
        $this->activeLink($parent, $student);

        $student->blockedUsers()->attach($parent->id);

        $this->actingAs($parent)->post("/mesajlar/{$student->id}", ['message_text' => 'hey'])->assertForbidden();
    }

    public function test_guardian_limit_and_duplicate_links_are_rejected(): void
    {
        $student = User::factory()->student()->create();
        $parents = User::factory()->role(AudienceRole::Parent)->count(GuardianLink::MAX_GUARDIANS_PER_STUDENT)->create();

        $this->redeem($parents[0], $this->invite($student))->assertSessionHasNoErrors();
        $this->redeem($parents[0], $this->invite($student))->assertSessionHasErrors(['code' => 'Bu öğrenciyle zaten bir bağın var.']);

        foreach ($parents->slice(1) as $parent) {
            $this->redeem($parent, $this->invite($student))->assertSessionHasNoErrors();
        }
        $this->actingAs($student)->post('/aile/davet')->assertSessionHasErrors('invite');
        $this->assertSame(GuardianLink::MAX_GUARDIANS_PER_STUDENT, GuardianLink::count());
    }

    public function test_admin_can_reject_pending_request(): void
    {
        $admin = User::factory()->admin()->create();
        $student = User::factory()->student()->create();
        $parent = User::factory()->role(AudienceRole::Parent)->create();
        $this->redeem($parent, $this->invite($student));
        $link = GuardianLink::sole();

        $this->actingAs($admin)->delete("/yonetim/aile-baglari/{$link->id}")->assertRedirect();

        $this->assertModelMissing($link);
        $this->assertTrue(AuditLog::where('action', 'guardian_link.rejected')->exists());
    }

    private function activeLink(User $parent, User $student): GuardianLink
    {
        $link = new GuardianLink;
        $link->forceFill(['guardian_id' => $parent->id, 'student_id' => $student->id, 'relation' => 'mother', 'verified_at' => now()])->save();

        return $link;
    }
}
