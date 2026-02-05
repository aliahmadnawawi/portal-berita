<?php

namespace Tests\Feature\Admin;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class AdminModerationRoutesTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_approve_and_reject_author(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $author = User::factory()->create([
            'role' => 'author',
            'author_status' => 'pending',
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.moderation.authors.approve', $author))
            ->assertRedirect();

        $this->assertDatabaseHas('users', [
            'id' => $author->id,
            'author_status' => 'approved',
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.moderation.authors.reject', $author))
            ->assertRedirect();

        $this->assertDatabaseHas('users', [
            'id' => $author->id,
            'author_status' => 'rejected',
        ]);
    }

    public function test_admin_can_publish_and_reject_post(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $author = User::factory()->create(['role' => 'author', 'author_status' => 'approved']);
        $category = Category::query()->create([
            'name' => 'News',
            'slug' => 'news',
            'description' => 'News channel',
        ]);
        $post = Post::query()->create([
            'author_id' => $author->id,
            'category_id' => $category->id,
            'title' => 'Judul Uji',
            'slug' => 'judul-uji-' . Str::lower(Str::random(6)),
            'excerpt' => 'Excerpt uji',
            'content' => 'Konten uji',
            'status' => 'pending_review',
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.moderation.posts.publish', $post))
            ->assertRedirect();

        $post->refresh();
        $this->assertSame('published', $post->status);
        $this->assertNotNull($post->published_at);

        $this->actingAs($admin)
            ->patch(route('admin.moderation.posts.reject', $post), [
                'reason' => 'Tidak sesuai kebijakan',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('posts', [
            'id' => $post->id,
            'status' => 'rejected',
        ]);
    }
}


