<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use App\Notifications\PostLiked;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

/** M11–M12: idempotent PUT/DELETE; yanıt sunucudaki gerçek durumu döner. */
class ReactionTest extends TestCase
{
    use RefreshDatabase;

    public function test_like_is_idempotent_and_returns_server_state(): void
    {
        Notification::fake();
        $post = Post::factory()->create();
        $user = User::factory()->create();
        $this->actingAs($user);

        $this->putJson("/gonderiler/{$post->id}/begeni")->assertExactJson(['liked' => true, 'likes_count' => 1]);
        $this->putJson("/gonderiler/{$post->id}/begeni")->assertExactJson(['liked' => true, 'likes_count' => 1]);
        $this->assertDatabaseCount('likes', 1);
        Notification::assertSentToTimes($post->user, PostLiked::class, 1);

        $this->deleteJson("/gonderiler/{$post->id}/begeni")->assertExactJson(['liked' => false, 'likes_count' => 0]);
        $this->deleteJson("/gonderiler/{$post->id}/begeni")->assertExactJson(['liked' => false, 'likes_count' => 0]);
    }

    public function test_liking_own_post_sends_no_notification(): void
    {
        Notification::fake();
        $post = Post::factory()->create();

        $this->actingAs($post->user)->putJson("/gonderiler/{$post->id}/begeni")->assertOk();
        Notification::assertNothingSent();
    }

    public function test_bookmark_is_idempotent_and_shows_in_notebook(): void
    {
        $post = Post::factory()->create(['content' => 'Defterlik bir not']);
        $user = User::factory()->create();
        $this->actingAs($user);

        $this->putJson("/gonderiler/{$post->id}/defter")->assertExactJson(['bookmarked' => true]);
        $this->putJson("/gonderiler/{$post->id}/defter")->assertExactJson(['bookmarked' => true]);
        $this->assertDatabaseCount('bookmarks', 1);
        $this->get('/defterim')->assertOk()->assertSee('Defterlik bir not');

        $this->deleteJson("/gonderiler/{$post->id}/defter")->assertExactJson(['bookmarked' => false]);
        $this->get('/defterim')->assertDontSee('Defterlik bir not');
    }

    public function test_database_rejects_duplicate_like(): void
    {
        $post = Post::factory()->create();
        $user = User::factory()->create();
        $user->likedPosts()->attach($post->id);

        $this->expectException(UniqueConstraintViolationException::class);
        $user->likedPosts()->attach($post->id);
    }
}
