<?php

namespace Tests\Feature;

use App\Enums\ReportStatus;
use App\Enums\StaffRole;
use App\Models\AuditLog;
use App\Models\Message;
use App\Models\Post;
use App\Models\Report;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ModerationTest extends TestCase
{
    use RefreshDatabase;

    private function report(User $reporter, string $type, int $id, string $reason = 'spam', ?string $details = null)
    {
        return $this->actingAs($reporter)->from('/akis')->post('/bildir', array_filter([
            'subject_type' => $type, 'subject_id' => $id, 'reason' => $reason, 'details' => $details,
        ]));
    }

    public function test_member_can_report_a_post_once(): void
    {
        $post = Post::factory()->create(['content' => 'Kanıt metni']);
        $reporter = User::factory()->create();

        $this->report($reporter, 'post', $post->id, 'harassment', 'Sınıf arkadaşıma hakaret')
            ->assertRedirect('/akis')->assertSessionHas('status');

        $report = Report::sole();
        $this->assertSame(ReportStatus::Open, $report->status);
        $this->assertSame(1, $report->priority);
        $this->assertSame($post->user_id, $report->reported_user_id);
        $this->assertSame('Kanıt metni', $report->snapshot);

        $this->report($reporter, 'post', $post->id)->assertSessionHasErrorsIn('report', ['subject_id']);
        $this->assertSame(1, Report::count());
    }

    public function test_cannot_report_own_content_or_invalid_input(): void
    {
        $post = Post::factory()->create();

        $this->report($post->user, 'post', $post->id)->assertSessionHasErrorsIn('report', ['subject_id']);
        $this->report(User::factory()->create(), 'post', $post->id, 'gecersiz')->assertSessionHasErrorsIn('report', ['reason']);
        $this->report(User::factory()->create(), 'tweet', $post->id)->assertSessionHasErrorsIn('report', ['subject_type']);
        $this->report(User::factory()->create(), 'post', 99999)->assertSessionHasErrorsIn('report', ['subject_id']);
        $this->assertSame(0, Report::count());
    }

    public function test_only_the_receiver_can_report_a_message(): void
    {
        [$sender, $receiver, $stranger] = User::factory()->count(3)->create();
        $message = (new Message(['message_text' => 'tehdit']))->sender()->associate($sender)->receiver()->associate($receiver);
        $message->save();

        $this->report($stranger, 'message', $message->id)->assertSessionHasErrorsIn('report', ['subject_id']);
        $this->report($sender, 'message', $message->id)->assertSessionHasErrorsIn('report', ['subject_id']);
        $this->report($receiver, 'message', $message->id, 'harassment')->assertSessionHasNoErrors();

        $this->assertSame($sender->id, Report::sole()->reported_user_id);
    }

    public function test_child_safety_reports_are_urgent_and_point_to_emergency_help(): void
    {
        $user = User::factory()->create();

        $this->report(User::factory()->create(), 'user', $user->id, 'child_safety')->assertSessionHas('status', fn ($s) => str_contains($s, '112'));
        $this->assertSame(2, Report::sole()->priority);
    }

    public function test_reports_from_three_people_hide_a_post_until_review(): void
    {
        $post = Post::factory()->create(['content' => 'Sorunlu gönderi']);
        $reporters = User::factory()->count(3)->create();

        $this->report($reporters[0], 'post', $post->id);
        $this->report($reporters[1], 'post', $post->id);
        $this->assertNull($post->fresh()->hidden_at);

        $this->report($reporters[2], 'post', $post->id);
        $this->assertNotNull($post->fresh()->hidden_at);

        $this->actingAs(User::factory()->create())->get('/akis')->assertDontSee('Sorunlu gönderi');
        $this->actingAs(User::factory()->create())->get("/gonderiler/{$post->id}")->assertNotFound();
        $this->actingAs($post->user)->get('/akis')->assertSee('Sorunlu gönderi')->assertSee('yalnız sen görüyorsun');
        $this->actingAs(User::factory()->staff(StaffRole::Moderator)->create())->get("/gonderiler/{$post->id}")->assertOk();

        $log = AuditLog::where('action', 'content.auto_hidden')->sole();
        $this->assertNull($log->actor_id);
        $this->assertSame(3, $log->metadata['open_reports']);
    }

    public function test_moderator_removes_reported_post_and_reporters_are_told_the_outcome(): void
    {
        $post = Post::factory()->create(['content' => 'Kaldırılacak']);
        [$r1, $r2] = User::factory()->count(2)->create();
        $this->report($r1, 'post', $post->id, 'hate');
        $this->report($r2, 'post', $post->id, 'harassment');
        $mod = User::factory()->staff(StaffRole::Moderator)->create();

        $this->actingAs($mod)->get('/yonetim/sikayetler')->assertOk()->assertSee('Kaldırılacak')->assertSee('2 şikâyet');

        $this->actingAs($mod)->post("/yonetim/sikayetler/post/{$post->id}/karar", ['decision' => 'remove', 'note' => 'Nefret söylemi'])
            ->assertRedirect()->assertSessionHasNoErrors();

        $this->assertModelMissing($post);
        $this->assertSame(2, Report::where('status', 'resolved')->where('resolved_by', $mod->id)->count());
        $this->assertSame('action_taken', $r1->notifications()->sole()->data['outcome']);
        $this->actingAs($r1)->get('/bildirimler')->assertSee('gerekli işlem yapıldı')->assertDontSee($mod->name);

        $log = AuditLog::where('action', 'report.resolved')->sole();
        $this->assertSame($mod->id, $log->actor_id);
        $this->assertSame('Kaldırılacak', $log->subject_label);
        $this->assertSame(['hate', 'harassment'], $log->metadata['reasons']);

        $this->actingAs($mod)->get('/yonetim/sikayetler?durum=resolved')->assertOk()->assertSee('Nefret söylemi');
    }

    public function test_dismissing_a_case_restores_an_auto_hidden_post(): void
    {
        $post = Post::factory()->create();
        foreach (User::factory()->count(3)->create() as $r) {
            $this->report($r, 'post', $post->id);
        }
        $mod = User::factory()->staff(StaffRole::Moderator)->create();

        $this->actingAs($mod)->post("/yonetim/sikayetler/post/{$post->id}/karar", ['decision' => 'dismiss'])->assertSessionHasNoErrors();

        $this->assertNull($post->fresh()->hidden_at);
        $this->assertSame(3, Report::where('status', 'dismissed')->count());
        $this->assertSame(1, AuditLog::where('action', 'report.dismissed')->count());

        // Kapalı vakaya ikinci karar verilemez.
        $this->actingAs($mod)->post("/yonetim/sikayetler/post/{$post->id}/karar", ['decision' => 'remove'])->assertSessionHasErrors('decision');
        $this->assertModelExists($post);
    }

    public function test_members_cannot_see_or_decide_cases(): void
    {
        $post = Post::factory()->create();
        $member = User::factory()->create();
        $this->report($member, 'post', $post->id);

        $this->actingAs($member)->get('/yonetim/sikayetler')->assertForbidden();
        $this->actingAs($member)->post("/yonetim/sikayetler/post/{$post->id}/karar", ['decision' => 'remove'])->assertForbidden();
        $this->assertModelExists($post);
    }

    public function test_only_admins_can_suspend_from_a_case(): void
    {
        $target = User::factory()->create();
        $this->report(User::factory()->create(), 'user', $target->id, 'harassment');

        $mod = User::factory()->staff(StaffRole::Moderator)->create();
        $this->actingAs($mod)->post("/yonetim/sikayetler/user/{$target->id}/karar", ['decision' => 'suspend'])->assertSessionHasErrors('decision');
        $this->actingAs($mod)->post("/yonetim/sikayetler/user/{$target->id}/karar", ['decision' => 'remove'])->assertSessionHasErrors('decision');
        $this->assertFalse($target->fresh()->isSuspended());

        $admin = User::factory()->admin()->create();
        $this->actingAs($admin)->post("/yonetim/sikayetler/user/{$target->id}/karar", ['decision' => 'suspend', 'note' => 'Tekrarlayan taciz'])->assertSessionHasNoErrors();
        $this->assertTrue($target->fresh()->isSuspended());
        $this->assertSame('Tekrarlayan taciz', $target->fresh()->suspension_reason);
    }

    public function test_report_dialog_reopens_with_errors_after_failed_validation(): void
    {
        $post = Post::factory()->create();
        $reporter = User::factory()->create();

        $this->report($reporter, 'post', $post->id, 'gecersiz')->assertRedirect('/akis');
        $this->actingAs($reporter)->get('/akis')->assertOk()->assertSee('reportDialog(JSON.parse(', false);
        $this->actingAs($reporter)->get('/akis')->assertSee('reportDialog(null)', false);
    }
}
