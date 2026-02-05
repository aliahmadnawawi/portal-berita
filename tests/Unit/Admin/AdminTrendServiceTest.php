<?php

namespace Tests\Unit\Admin;

use App\Models\Category;
use App\Models\Post;
use App\Models\PostView;
use App\Models\User;
use App\Services\Admin\AdminTrendService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Tests\TestCase;

class AdminTrendServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_resolve_trend_range_swaps_dates_when_from_is_after_to(): void
    {
        $service = app(AdminTrendService::class);
        $request = Request::create('/admin/reports/trend-data', 'GET', [
            'trend_from' => '2026-02-10',
            'trend_to' => '2026-02-01',
        ]);

        [$from, $to] = $service->resolveTrendRange($request);

        $this->assertSame('2026-02-01', $from->toDateString());
        $this->assertSame('2026-02-10', $to->toDateString());
        $this->assertTrue($from->lessThanOrEqualTo($to));
    }

    public function test_build_daily_portal_trend_counts_views_unique_and_published(): void
    {
        $service = app(AdminTrendService::class);
        $author = User::factory()->create(['role' => 'author', 'author_status' => 'approved']);
        $category = Category::query()->create([
            'name' => 'News',
            'slug' => 'news',
            'description' => 'News',
        ]);

        $postDay1 = $this->createPublishedPost($author->id, $category->id, '2026-01-01 09:00:00');
        $postDay2 = $this->createPublishedPost($author->id, $category->id, '2026-01-02 09:00:00');

        $this->createView($postDay1->id, '2026-01-01 10:00:00', 'visitor-a');
        $this->createView($postDay1->id, '2026-01-01 10:10:00', 'visitor-b');
        $this->createView($postDay1->id, '2026-01-01 10:20:00', null);

        $this->createView($postDay1->id, '2026-01-02 11:00:00', 'visitor-a');
        $this->createView($postDay2->id, '2026-01-02 11:30:00', 'visitor-a');

        $start = Carbon::parse('2026-01-01')->startOfDay();
        $end = Carbon::parse('2026-01-03')->endOfDay();

        [$labels, $views, $unique, $published] = $service->buildDailyPortalTrend($start, $end);

        $this->assertCount(3, $labels);
        $this->assertSame([3, 2, 0], $views);
        $this->assertSame([2, 1, 0], $unique);
        $this->assertSame([1, 1, 0], $published);
    }

    public function test_build_weekly_portal_trend_aggregates_by_week(): void
    {
        $service = app(AdminTrendService::class);
        $author = User::factory()->create(['role' => 'author', 'author_status' => 'approved']);
        $category = Category::query()->create([
            'name' => 'Sport',
            'slug' => 'sport',
            'description' => 'Sport',
        ]);

        $postWeek1 = $this->createPublishedPost($author->id, $category->id, '2026-01-01 09:00:00');
        $postWeek2 = $this->createPublishedPost($author->id, $category->id, '2026-01-07 09:00:00');
        $postWeek3 = $this->createPublishedPost($author->id, $category->id, '2026-01-13 09:00:00');

        $this->createView($postWeek1->id, '2026-01-02 10:00:00', 'w1-a');
        $this->createView($postWeek2->id, '2026-01-08 10:00:00', 'w2-a');
        $this->createView($postWeek3->id, '2026-01-14 10:00:00', 'w3-a');

        $start = Carbon::parse('2026-01-01')->startOfDay();
        $end = Carbon::parse('2026-01-15')->endOfDay();

        [$labels, $views, $unique, $published] = $service->buildWeeklyPortalTrend($start, $end);

        $this->assertCount(3, $labels);
        $this->assertSame([1, 1, 1], $views);
        $this->assertSame([1, 1, 1], $unique);
        $this->assertSame([1, 1, 1], $published);
    }

    private function createPublishedPost(int $authorId, int $categoryId, string $publishedAt): Post
    {
        return Post::query()->create([
            'author_id' => $authorId,
            'category_id' => $categoryId,
            'title' => 'Judul ' . Str::random(8),
            'slug' => 'slug-' . Str::lower(Str::random(10)),
            'excerpt' => 'Excerpt',
            'content' => 'Konten',
            'status' => 'published',
            'published_at' => $publishedAt,
        ]);
    }

    private function createView(int $postId, string $viewedAt, ?string $visitorHash): void
    {
        PostView::query()->create([
            'post_id' => $postId,
            'visitor_hash' => $visitorHash,
            'viewed_at' => $viewedAt,
            'viewed_date' => Carbon::parse($viewedAt)->toDateString(),
        ]);
    }
}

