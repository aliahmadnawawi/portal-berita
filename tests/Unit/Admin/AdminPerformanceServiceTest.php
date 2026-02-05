<?php

namespace Tests\Unit\Admin;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use App\Services\Admin\AdminPerformanceService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class AdminPerformanceServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_author_performance_orders_by_views_desc(): void
    {
        $service = app(AdminPerformanceService::class);

        $news = Category::query()->create([
            'name' => 'News',
            'slug' => 'news',
            'description' => 'News',
        ]);

        $authorLow = User::factory()->create([
            'role' => 'author',
            'author_status' => 'approved',
            'name' => 'Author Low',
            'username' => 'author-low',
        ]);
        $authorHigh = User::factory()->create([
            'role' => 'author',
            'author_status' => 'approved',
            'name' => 'Author High',
            'username' => 'author-high',
        ]);

        $this->createPostWithCounters($authorLow->id, $news->id, 120, 80);
        $this->createPostWithCounters($authorHigh->id, $news->id, 450, 300);

        $rows = $service->authorPerformance(null, null, 10);

        $this->assertCount(2, $rows);
        $this->assertSame('author-high', $rows[0]->username);
        $this->assertSame(450, (int) $rows[0]->views_total);
        $this->assertSame('author-low', $rows[1]->username);
    }

    public function test_author_performance_can_filter_by_author_and_category(): void
    {
        $service = app(AdminPerformanceService::class);

        $news = Category::query()->create([
            'name' => 'News',
            'slug' => 'news',
            'description' => 'News',
        ]);
        $biz = Category::query()->create([
            'name' => 'Biz',
            'slug' => 'biz',
            'description' => 'Biz',
        ]);

        $authorA = User::factory()->create([
            'role' => 'author',
            'author_status' => 'approved',
        ]);
        $authorB = User::factory()->create([
            'role' => 'author',
            'author_status' => 'approved',
        ]);

        $this->createPostWithCounters($authorA->id, $news->id, 100, 70);
        $this->createPostWithCounters($authorA->id, $biz->id, 300, 200);
        $this->createPostWithCounters($authorB->id, $news->id, 500, 450);

        $rows = $service->authorPerformance($authorA->id, $news->id, 10);

        $this->assertCount(1, $rows);
        $this->assertSame($authorA->id, (int) $rows[0]->id);
        $this->assertSame(100, (int) $rows[0]->views_total);
        $this->assertSame(70, (int) $rows[0]->unique_views_total);
    }

    public function test_category_performance_orders_and_filters_correctly(): void
    {
        $service = app(AdminPerformanceService::class);

        $news = Category::query()->create([
            'name' => 'News',
            'slug' => 'news',
            'description' => 'News',
        ]);
        $tech = Category::query()->create([
            'name' => 'Tech',
            'slug' => 'tech',
            'description' => 'Tech',
        ]);

        $authorA = User::factory()->create([
            'role' => 'author',
            'author_status' => 'approved',
        ]);
        $authorB = User::factory()->create([
            'role' => 'author',
            'author_status' => 'approved',
        ]);

        $this->createPostWithCounters($authorA->id, $news->id, 200, 150);
        $this->createPostWithCounters($authorA->id, $tech->id, 600, 500);
        $this->createPostWithCounters($authorB->id, $news->id, 900, 800);

        $allRows = $service->categoryPerformance(null, null, 10);
        $this->assertCount(2, $allRows);
        $this->assertSame('News', $allRows[0]->name);
        $this->assertSame(1100, (int) $allRows[0]->views_total);

        $filteredRows = $service->categoryPerformance($authorA->id, null, 10);
        $this->assertCount(2, $filteredRows);
        $this->assertSame('Tech', $filteredRows[0]->name);
        $this->assertSame(600, (int) $filteredRows[0]->views_total);
        $this->assertSame('News', $filteredRows[1]->name);
        $this->assertSame(200, (int) $filteredRows[1]->views_total);
    }

    private function createPostWithCounters(int $authorId, int $categoryId, int $views, int $uniqueViews): Post
    {
        return Post::query()->create([
            'author_id' => $authorId,
            'category_id' => $categoryId,
            'title' => 'Judul ' . Str::random(8),
            'slug' => 'slug-' . Str::lower(Str::random(10)),
            'excerpt' => 'Excerpt',
            'content' => 'Konten',
            'status' => 'published',
            'published_at' => now(),
            'views_count' => $views,
            'unique_views_count' => $uniqueViews,
        ]);
    }
}

