<?php

namespace Tests\Feature;

use App\Enums\AudienceRole;
use App\Models\Message;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** M27: öğrenci ↔ öğrenci olmayan arası DM kapalı; K3: okundu işareti yalnız alıcıya; K5: kişi araması. */
class MessagingTest extends TestCase
{
    use RefreshDatabase;

    public function test_students_and_non_students_cannot_message_each_other_in_either_direction(): void
    {
        $student = User::factory()->student()->create();
        $educator = User::factory()->role(AudienceRole::Educator)->create();
        $graduate = User::factory()->role(AudienceRole::Graduate)->create();

        $this->actingAs($educator)->post("/mesajlar/{$student->id}", ['message_text' => 'merhaba'])->assertForbidden();
        $this->actingAs($graduate)->post("/mesajlar/{$student->id}", ['message_text' => 'merhaba'])->assertForbidden();
        $this->actingAs($student)->post("/mesajlar/{$educator->id}", ['message_text' => 'hocam'])->assertForbidden();

        $this->assertDatabaseCount('messages', 0);
        $this->actingAs($educator)->get("/mesajlar?kisi={$student->id}")->assertOk()->assertSee('yalnızca diğer öğrencilerle');
    }

    public function test_students_can_message_each_other_and_adults_can_message_adults(): void
    {
        [$a, $b] = User::factory()->student()->count(2)->create();
        [$c, $d] = User::factory()->role(AudienceRole::Parent)->count(2)->create();

        $this->actingAs($a)->post("/mesajlar/{$b->id}", ['message_text' => 'ödev?'])->assertRedirect("/mesajlar?kisi={$b->id}");
        $this->actingAs($c)->post("/mesajlar/{$d->id}", ['message_text' => 'veli toplantısı'])->assertRedirect();

        $this->assertDatabaseCount('messages', 2);
        $this->assertSame(1, $b->notifications()->count());
    }

    public function test_cannot_message_yourself(): void
    {
        $u = User::factory()->create();
        $this->actingAs($u)->post("/mesajlar/{$u->id}", ['message_text' => 'ben'])->assertForbidden();
    }

    public function test_opening_a_thread_marks_only_messages_sent_to_me_as_read(): void
    {
        [$a, $b] = User::factory()->count(2)->create();
        $toB = (new Message(['message_text' => 'b için']))->sender()->associate($a)->receiver()->associate($b);
        $toB->save();
        $toA = (new Message(['message_text' => 'a için']))->sender()->associate($b)->receiver()->associate($a);
        $toA->save();

        $this->actingAs($b)->get("/mesajlar?kisi={$a->id}")->assertOk()->assertSee('b için');

        $this->assertTrue($toB->fresh()->read_status);
        $this->assertFalse($toA->fresh()->read_status);
    }

    public function test_people_search_returns_only_safe_fields(): void
    {
        $me = User::factory()->create();
        User::factory()->create(['name' => 'Zeynep Arama', 'email' => 'gizli@example.com', 'about' => 'özel']);

        $json = $this->actingAs($me)->getJson('/kesfet/kisiler?q=Zeynep')->assertOk()->json();

        $this->assertCount(1, $json);
        $this->assertEqualsCanonicalizing(['id', 'name', 'role', 'avatar_url', 'initials'], array_keys($json[0]));
        $raw = json_encode($json);
        $this->assertStringNotContainsString('gizli@example.com', $raw);
        $this->assertStringNotContainsString('$2y$', $raw);
    }

    public function test_people_search_escapes_like_wildcards(): void
    {
        $me = User::factory()->create();
        User::factory()->count(3)->create();

        $this->actingAs($me)->getJson('/kesfet/kisiler?q=%25%25')->assertExactJson([]);
    }
}
