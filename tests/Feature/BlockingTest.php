<?php

namespace Tests\Feature;

use App\Models\Comment;
use App\Models\Message;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Engelleme iki yönlüdür ve karşı tarafa açıklanmaz (404). */
class BlockingTest extends TestCase
{
    use RefreshDatabase;

    private function block(User $blocker, User $blocked): void
    {
        $this->actingAs($blocker)->put("/profil/{$blocked->id}/engel")->assertRedirect('/akis');
    }

    public function test_blocking_hides_posts_and_profiles_in_both_directions(): void
    {
        [$a, $b] = User::factory()->count(2)->create();
        $postA = Post::factory()->for($a)->create(['content' => 'A yazdı']);
        $postB = Post::factory()->for($b)->create(['content' => 'B yazdı']);

        $this->block($a, $b);

        $this->actingAs($a)->get('/akis')->assertOk()->assertDontSee('B yazdı')->assertSee('A yazdı');
        $this->actingAs($b)->get('/akis')->assertOk()->assertDontSee('A yazdı')->assertSee('B yazdı');
        $this->actingAs($a)->get("/gonderiler/{$postB->id}")->assertNotFound();
        $this->actingAs($b)->get("/gonderiler/{$postA->id}")->assertNotFound();

        // Engellenen, engelleyenin profilini göremez; engelleyen kendi kararını görür.
        $this->actingAs($b)->get("/profil/{$a->id}")->assertNotFound();
        $this->actingAs($a)->get("/profil/{$b->id}")->assertOk()->assertSee('Bu kişiyi engelledin')->assertDontSee('B yazdı');
    }

    public function test_blocked_users_cannot_comment_react_or_message(): void
    {
        [$a, $b] = User::factory()->count(2)->create();
        $postA = Post::factory()->for($a)->create();
        $this->block($a, $b);

        $this->actingAs($b)->post("/gonderiler/{$postA->id}/yorumlar", ['comment_text' => 'merhaba'])->assertNotFound();
        $this->actingAs($b)->putJson("/gonderiler/{$postA->id}/begeni")->assertNotFound();
        $this->actingAs($b)->putJson("/gonderiler/{$postA->id}/defter")->assertNotFound();
        $this->actingAs($b)->post("/mesajlar/{$a->id}", ['message_text' => 'selam'])->assertForbidden();
        $this->actingAs($a)->post("/mesajlar/{$b->id}", ['message_text' => 'selam'])->assertForbidden();

        $this->assertSame(0, Comment::count() + Message::count());
        $this->assertSame(0, $a->notifications()->count());
    }

    public function test_comments_of_blocked_users_are_hidden_on_third_party_posts(): void
    {
        [$a, $b, $c] = User::factory()->count(3)->create();
        $post = Post::factory()->for($c)->create();
        Comment::factory()->for($post)->for($b)->create(['comment_text' => 'B yorumu']);
        Comment::factory()->for($post)->for($c)->create(['comment_text' => 'C yorumu']);

        $this->block($a, $b);

        $this->actingAs($a)->get("/gonderiler/{$post->id}")->assertOk()->assertSee('C yorumu')->assertDontSee('B yorumu');
        $this->actingAs($c)->get("/gonderiler/{$post->id}")->assertOk()->assertSee('B yorumu');
    }

    public function test_people_search_excludes_blocked_accounts_both_ways(): void
    {
        $a = User::factory()->create(['name' => 'Ayşe Arama']);
        $b = User::factory()->create(['name' => 'Ayşe Engelli']);
        $this->block($b, $a);

        $this->actingAs($a)->getJson('/kesfet/kisiler?q=Ayşe')->assertExactJson([]);
        $this->actingAs($b)->getJson('/kesfet/kisiler?q=Ayşe')->assertExactJson([]);
    }

    public function test_unblocking_restores_visibility_and_is_listed_until_then(): void
    {
        [$a, $b] = User::factory()->count(2)->create();
        Post::factory()->for($b)->create(['content' => 'B yazdı']);
        $this->block($a, $b);

        $this->actingAs($a)->get('/profil/engellenenler')->assertOk()->assertSee($b->name);
        $this->actingAs($a)->delete("/profil/{$b->id}/engel")->assertRedirect();

        $this->actingAs($a)->get('/akis')->assertSee('B yazdı');
        $this->actingAs($a)->get('/profil/engellenenler')->assertSee('Kimseyi engellemedin');
    }

    public function test_cannot_block_yourself(): void
    {
        $a = User::factory()->create();
        $this->actingAs($a)->put("/profil/{$a->id}/engel")->assertStatus(422);
    }
}
