<?php

namespace Tests\Feature;

use App\Enums\AudienceRole;
use App\Enums\PostType;
use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/** K3 (IDOR), K6 (XSS), K8 (yükleme), M09 (duyuru yetkisi). */
class PostSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_cannot_edit_or_delete_someone_elses_post(): void
    {
        $owner = User::factory()->create();
        $post = Post::factory()->for($owner)->create(['content' => 'özgün metin']);
        $intruder = User::factory()->create();

        $this->actingAs($intruder);
        $this->get("/gonderiler/{$post->id}/duzenle")->assertForbidden();
        $this->put("/gonderiler/{$post->id}", ['content' => 'ele geçirildi'])->assertForbidden();
        $this->delete("/gonderiler/{$post->id}")->assertForbidden();

        $this->assertSame('özgün metin', $post->fresh()->content);
    }

    public function test_owner_can_edit_and_delete(): void
    {
        $post = Post::factory()->create();

        $this->actingAs($post->user)->put("/gonderiler/{$post->id}", ['content' => 'düzeltildi'])->assertRedirect("/gonderiler/{$post->id}");
        $this->assertSame('düzeltildi', $post->fresh()->content);

        $this->delete("/gonderiler/{$post->id}")->assertRedirect('/akis');
        $this->assertModelMissing($post);
    }

    public function test_comment_can_be_removed_by_author_or_post_owner_only(): void
    {
        $comment = Comment::factory()->create();
        $stranger = User::factory()->create();

        $this->actingAs($stranger)->delete("/yorumlar/{$comment->id}")->assertForbidden();
        $this->actingAs($comment->post->user)->delete("/yorumlar/{$comment->id}")->assertRedirect();
        $this->assertModelMissing($comment);
    }

    public function test_announcement_requires_verified_educator(): void
    {
        $unverified = User::factory()->role(AudienceRole::Educator, verified: false)->create();
        $verified = User::factory()->role(AudienceRole::Educator)->create();

        $this->actingAs($unverified)->post('/gonderiler', ['content' => 'Duyuru', 'type' => 'announcement'])->assertForbidden();
        $this->actingAs($verified)->post('/gonderiler', ['content' => 'Duyuru', 'type' => 'announcement'])->assertRedirect();

        $this->assertSame(1, Post::where('type', PostType::Announcement)->count());
    }

    public function test_script_content_is_rendered_as_text(): void
    {
        $payload = '<script>alert("xss")</script><img src=x onerror=alert(1)>';
        $user = User::factory()->create(['name' => '<b onmouseover=alert(2)>Kötü</b>']);
        $post = Post::factory()->for($user)->create(['content' => $payload]);
        Comment::factory()->for($post)->create(['comment_text' => $payload]);

        foreach (['/akis', "/gonderiler/{$post->id}", "/profil/{$user->id}", '/kesfet?q=script'] as $url) {
            $html = $this->actingAs($user)->get($url)->assertOk()->getContent();
            $this->assertStringNotContainsString('<script>alert("xss")</script>', $html, $url);
            $this->assertStringNotContainsString('<img src=x onerror', $html, $url);
            $this->assertStringNotContainsString('<b onmouseover', $html, $url);
        }
    }

    public function test_image_upload_is_validated_and_stored_with_random_name(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();
        $this->actingAs($user);

        $this->post('/gonderiler', ['content' => 'svg', 'media' => UploadedFile::fake()->createWithContent('logo.svg', '<svg onload="alert(1)"/>')])
            ->assertSessionHasErrors('media');
        $this->post('/gonderiler', ['content' => 'php', 'media' => UploadedFile::fake()->create('shell.php.jpg', 10, 'application/x-php')])
            ->assertSessionHasErrors('media');
        $this->post('/gonderiler', ['content' => 'büyük', 'media' => UploadedFile::fake()->image('big.jpg')->size(5000)])
            ->assertSessionHasErrors('media');

        $this->post('/gonderiler', ['content' => 'fotoğraf', 'media' => UploadedFile::fake()->image('ders notu.png', 800, 600)])
            ->assertSessionHasNoErrors();

        $path = Post::where('content', 'fotoğraf')->value('media_path');
        $this->assertMatchesRegularExpression('#^posts/[0-9a-f-]{36}\.png$#', $path);
        Storage::disk('public')->assertExists($path);
    }

    public function test_feed_query_count_is_constant(): void
    {
        $viewer = User::factory()->create();
        Post::factory()->count(5)->create();

        $count = function () use ($viewer) {
            \DB::enableQueryLog();
            \DB::flushQueryLog();
            // Her istekte taze örnek: aynı modelde önbelleğe alınmış ilişkiler sayımı bozmasın.
            $this->actingAs($viewer->fresh())->get('/akis')->assertOk();

            return count(\DB::getQueryLog());
        };

        $few = $count();
        Post::factory()->count(15)->create();
        $many = $count();

        $this->assertSame($few, $many, 'Akış sorgu sayısı gönderi sayısıyla artmamalı (N+1).');
        $this->assertLessThanOrEqual(10, $many);
    }
}
