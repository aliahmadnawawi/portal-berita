<?php

namespace App\Services\Admin;

use App\Models\Post;
use App\Models\PostView;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class AdminTrendService
{
    public function resolveTrendRange(Request $request): array
    {
        $trendTo = $request->query('trend_to');
        $trendFrom = $request->query('trend_from');

        $to = $trendTo ? Carbon::parse($trendTo)->endOfDay() : now()->endOfDay();
        $from = $trendFrom ? Carbon::parse($trendFrom)->startOfDay() : $to->copy()->subDays(29)->startOfDay();

        if ($from->gt($to)) {
            [$from, $to] = [$to->copy()->startOfDay(), $from->copy()->endOfDay()];
        }

        if ($from->diffInDays($to) > 365) {
            $from = $to->copy()->subDays(365)->startOfDay();
        }

        return [$from, $to];
    }

    public function buildDailyPortalTrend(Carbon $start, Carbon $end, ?int $authorId = null, ?int $categoryId = null): array
    {
        $cacheKey = sprintf(
            'admin:trend:daily:%s:%s:%s:%s',
            $start->toDateString(),
            $end->toDateString(),
            $authorId ?? 'all',
            $categoryId ?? 'all'
        );

        return $this->remember($cacheKey, function () use ($start, $end, $authorId, $categoryId) {
            $viewRows = PostView::query()
                ->join('posts', 'posts.id', '=', 'post_views.post_id')
                ->when($authorId, fn ($query) => $query->where('posts.author_id', $authorId))
                ->when($categoryId, fn ($query) => $query->where('posts.category_id', $categoryId))
                ->whereBetween('viewed_at', [$start, $end])
                ->get(['viewed_at', 'visitor_hash']);

            $viewCounts = $viewRows->groupBy(fn ($item) => Carbon::parse($item->viewed_at)->toDateString())
                ->map->count();
            $uniqueCounts = $viewRows->whereNotNull('visitor_hash')
                ->groupBy(fn ($item) => Carbon::parse($item->viewed_at)->toDateString())
                ->map(fn ($rows) => $rows->pluck('visitor_hash')->unique()->count());

            $publishedCounts = Post::query()
                ->where('status', Post::STATUS_PUBLISHED)
                ->when($authorId, fn ($query) => $query->where('author_id', $authorId))
                ->when($categoryId, fn ($query) => $query->where('category_id', $categoryId))
                ->whereBetween('published_at', [$start, $end])
                ->get(['published_at'])
                ->groupBy(fn ($item) => Carbon::parse($item->published_at)->toDateString())
                ->map->count();

            $labels = [];
            $views = [];
            $unique = [];
            $published = [];
            for ($cursor = $start->copy(); $cursor <= $end; $cursor->addDay()) {
                $key = $cursor->toDateString();
                $labels[] = $cursor->translatedFormat('d M');
                $views[] = (int) ($viewCounts[$key] ?? 0);
                $unique[] = (int) ($uniqueCounts[$key] ?? 0);
                $published[] = (int) ($publishedCounts[$key] ?? 0);
            }

            return [$labels, $views, $unique, $published];
        });
    }

    public function buildWeeklyPortalTrend(Carbon $start, Carbon $end, ?int $authorId = null, ?int $categoryId = null): array
    {
        $cacheKey = sprintf(
            'admin:trend:weekly:%s:%s:%s:%s',
            $start->toDateString(),
            $end->toDateString(),
            $authorId ?? 'all',
            $categoryId ?? 'all'
        );

        return $this->remember($cacheKey, function () use ($start, $end, $authorId, $categoryId) {
            $weeklyStart = $start->copy()->startOfWeek();
            $weeklyEnd = $end->copy()->endOfWeek();
            $labels = [];
            $views = [];
            $unique = [];
            $published = [];

            for ($cursor = $weeklyStart->copy(); $cursor <= $weeklyEnd; $cursor->addWeek()) {
                $weekStart = $cursor->copy()->startOfWeek();
                $weekEnd = $cursor->copy()->endOfWeek();

                $labels[] = $weekStart->translatedFormat('d M');
                $rows = PostView::query()
                    ->join('posts', 'posts.id', '=', 'post_views.post_id')
                    ->when($authorId, fn ($query) => $query->where('posts.author_id', $authorId))
                    ->when($categoryId, fn ($query) => $query->where('posts.category_id', $categoryId))
                    ->whereBetween('viewed_at', [$weekStart, $weekEnd])
                    ->get(['visitor_hash']);
                $views[] = $rows->count();
                $unique[] = $rows->whereNotNull('visitor_hash')->pluck('visitor_hash')->unique()->count();
                $published[] = Post::query()
                    ->where('status', Post::STATUS_PUBLISHED)
                    ->when($authorId, fn ($query) => $query->where('author_id', $authorId))
                    ->when($categoryId, fn ($query) => $query->where('category_id', $categoryId))
                    ->whereBetween('published_at', [$weekStart, $weekEnd])
                    ->count();
            }

            return [$labels, $views, $unique, $published];
        });
    }

    private function remember(string $key, callable $callback): mixed
    {
        if (app()->environment('testing')) {
            return $callback();
        }

        return Cache::remember($key, now()->addMinutes(5), $callback);
    }
}
