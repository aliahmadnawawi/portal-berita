<?php

namespace App\Services\Admin;

use App\Models\Post;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class AdminPerformanceService
{
    public function authorPerformance(?int $authorId, ?int $categoryId, int $limit)
    {
        $cacheKey = sprintf('admin:perf:authors:%s:%s:%d', $authorId ?? 'all', $categoryId ?? 'all', $limit);

        return $this->remember($cacheKey, function () use ($authorId, $categoryId, $limit) {
            return User::query()
            ->select([
                'users.id',
                'users.name',
                'users.username',
                DB::raw('COUNT(posts.id) as posts_count'),
                DB::raw('COALESCE(SUM(posts.views_count), 0) as views_total'),
                DB::raw('COALESCE(SUM(posts.unique_views_count), 0) as unique_views_total'),
            ])
            ->leftJoin('posts', 'posts.author_id', '=', 'users.id')
            ->whereIn('users.role', User::WRITER_ROLES)
            ->when($authorId, fn ($query) => $query->where('users.id', $authorId))
            ->when($categoryId, fn ($query) => $query->where('posts.category_id', $categoryId))
            ->groupBy('users.id', 'users.name', 'users.username')
            ->orderByDesc('views_total')
            ->take($limit)
            ->get();
        });
    }

    public function categoryPerformance(?int $authorId, ?int $categoryId, int $limit)
    {
        $cacheKey = sprintf('admin:perf:categories:%s:%s:%d', $authorId ?? 'all', $categoryId ?? 'all', $limit);

        return $this->remember($cacheKey, function () use ($authorId, $categoryId, $limit) {
            return Post::query()
            ->select([
                'categories.name',
                DB::raw('COUNT(posts.id) as posts_count'),
                DB::raw('COALESCE(SUM(posts.views_count), 0) as views_total'),
                DB::raw('COALESCE(SUM(posts.unique_views_count), 0) as unique_views_total'),
            ])
            ->join('categories', 'categories.id', '=', 'posts.category_id')
            ->when($authorId, fn ($query) => $query->where('posts.author_id', $authorId))
            ->when($categoryId, fn ($query) => $query->where('posts.category_id', $categoryId))
            ->groupBy('categories.id', 'categories.name')
            ->orderByDesc('views_total')
            ->take($limit)
            ->get();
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
