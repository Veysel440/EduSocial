<?php

namespace Tests\Feature;

use App\Enums\AudienceRole;
use App\Enums\StaffRole;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** K1 + M07–M08: yönetim paneli yalnız personele; kullanıcı yönetimi yalnız yöneticiye. */
class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_regular_and_unverified_users_get_403_on_every_admin_endpoint(): void
    {
        $member = User::factory()->role(AudienceRole::Educator, verified: false)->create();
        $target = User::factory()->create();
        $post = Post::factory()->create();

        $this->actingAs($member);
        $this->get('/yonetim')->assertForbidden();
        $this->get('/yonetim/kullanicilar')->assertForbidden();
        $this->get("/yonetim/kullanicilar/{$target->id}")->assertForbidden();
        $this->put("/yonetim/kullanicilar/{$target->id}", ['staff_role' => 'admin'])->assertForbidden();
        $this->delete("/yonetim/kullanicilar/{$target->id}")->assertForbidden();
        $this->get('/yonetim/gonderiler')->assertForbidden();
        $this->delete("/yonetim/gonderiler/{$post->id}")->assertForbidden();

        $this->assertModelExists($target);
        $this->assertModelExists($post);
        $this->assertSame(StaffRole::None, $member->fresh()->staff_role);
    }

    public function test_moderator_can_moderate_but_not_manage_users(): void
    {
        $mod = User::factory()->staff(StaffRole::Moderator)->create();
        $target = User::factory()->create();
        $post = Post::factory()->create();

        $this->actingAs($mod);
        $this->get('/yonetim')->assertOk();
        $this->get('/yonetim/gonderiler')->assertOk();
        $this->delete("/yonetim/gonderiler/{$post->id}")->assertRedirect();
        $this->assertModelMissing($post);

        $this->get("/yonetim/kullanicilar/{$target->id}")->assertForbidden();
        $this->put("/yonetim/kullanicilar/{$target->id}", ['staff_role' => 'admin'])->assertForbidden();
    }

    public function test_admin_verifies_educator_and_assigns_roles(): void
    {
        $admin = User::factory()->admin()->create();
        $teacher = User::factory()->role(AudienceRole::Educator, verified: false)->create();

        $this->actingAs($admin)->put("/yonetim/kullanicilar/{$teacher->id}", [
            'staff_role' => 'moderator',
            'audience_roles' => ['educator', 'graduate'],
            'verify_educator' => 1,
        ])->assertRedirect('/yonetim/kullanicilar');

        $teacher->refresh();
        $this->assertSame(StaffRole::Moderator, $teacher->staff_role);
        $this->assertTrue($teacher->isVerifiedEducator());
        $this->assertTrue($teacher->hasAudienceRole(AudienceRole::Graduate));
    }

    public function test_last_admin_cannot_be_demoted_and_admin_cannot_change_own_role(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->put("/yonetim/kullanicilar/{$admin->id}", ['staff_role' => 'none'])
            ->assertSessionHasErrors('staff_role');
        $this->assertTrue($admin->fresh()->isAdmin());
    }
}
