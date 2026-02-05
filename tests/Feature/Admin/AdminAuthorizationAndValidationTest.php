<?php

namespace Tests\Feature\Admin;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class AdminAuthorizationAndValidationTest extends TestCase
{
    use RefreshDatabase;

    public function test_non_admin_user_gets_forbidden_on_admin_route(): void
    {
        $author = User::factory()->create([
            'role' => 'author',
            'author_status' => 'approved',
        ]);

        $this->actingAs($author)
            ->get(route('admin.dashboard.index'))
            ->assertForbidden();
    }

    public function test_guest_user_is_redirected_to_login_on_admin_route(): void
    {
        $this->get(route('admin.dashboard.index'))
            ->assertRedirect(route('login'));
    }

    public function test_ads_settings_request_validates_payload(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->from(route('admin.settings.ads.show'))
            ->patch(route('admin.settings.ads.update'), [
                'adsense_publisher_id' => str_repeat('x', 101),
            ])
            ->assertRedirect(route('admin.settings.ads.show'))
            ->assertSessionHasErrors(['adsense_publisher_id']);
    }

    public function test_store_channel_request_validates_duplicate_slug(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        Category::query()->create([
            'name' => 'News',
            'slug' => 'news',
            'description' => 'News',
        ]);

        $this->actingAs($admin)
            ->from(route('admin.settings.taxonomy.show'))
            ->post(route('admin.settings.taxonomy.channels.store'), [
                'name' => 'News 2',
                'slug' => 'news',
                'description' => 'Dup',
            ])
            ->assertRedirect(route('admin.settings.taxonomy.show'))
            ->assertSessionHasErrors(['slug']);
    }

    public function test_reject_post_request_validates_reason_max_length(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $author = User::factory()->create([
            'role' => 'author',
            'author_status' => 'approved',
        ]);
        $category = Category::query()->create([
            'name' => 'News',
            'slug' => 'news',
            'description' => 'News',
        ]);

        $post = Post::query()->create([
            'author_id' => $author->id,
            'category_id' => $category->id,
            'title' => 'Judul Uji',
            'slug' => 'judul-uji-' . Str::lower(Str::random(6)),
            'excerpt' => 'Excerpt',
            'content' => 'Konten',
            'status' => 'pending_review',
        ]);

        $this->actingAs($admin)
            ->from(route('admin.dashboard.index'))
            ->patch(route('admin.moderation.posts.reject', $post), [
                'reason' => str_repeat('a', 171),
            ])
            ->assertRedirect(route('admin.dashboard.index'))
            ->assertSessionHasErrors(['reason']);

        $this->assertDatabaseHas('posts', [
            'id' => $post->id,
            'status' => 'pending_review',
        ]);
    }
}



