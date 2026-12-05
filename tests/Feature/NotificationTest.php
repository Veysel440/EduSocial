<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use App\Notifications\PostCommented;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_comment_notifies_post_owner_and_shows_in_inbox(): void
    {
        $post = Post::factory()->create();
        $commenter = User::factory()->create(['name' => 'Yorumcu Ali']);

        $this->actingAs($commenter)->post("/gonderiler/{$post->id}/yorumlar", ['comment_text' => 'Harika anlatım'])->assertRedirect();

        $owner = $post->user;
        $this->assertSame(1, $owner->unreadNotifications()->count());
        $this->actingAs($owner)->get('/bildirimler')->assertOk()->assertSee('Yorumcu Ali')->assertSee('gönderine yorum yaptı');
    }

    public function test_user_cannot_mark_someone_elses_notification_as_read(): void
    {
        $owner = User::factory()->create();
        $owner->notify(new PostCommented(User::factory()->create(), 'post', Post::factory()->create()->id));
        $id = $owner->notifications()->value('id');

        $this->actingAs(User::factory()->create())->post("/bildirimler/{$id}/okundu")->assertNotFound();
        $this->assertNull($owner->notifications()->first()->read_at);

        $this->actingAs($owner)->post("/bildirimler/{$id}/okundu")->assertRedirect();
        $this->assertNotNull($owner->notifications()->first()->read_at);
    }
}
