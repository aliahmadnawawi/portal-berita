<?php

namespace App\Services\Admin;

use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminDashboardService
{
    public function __construct(
        private readonly AdminTrendService $trendService,
        private readonly AdminPerformanceService $performanceService
    ) {
    }

    public function buildIndexData(Request $request): array
    {
        $search = trim((string) $request->query('q', ''));
        $authorStatus = $request->query('author_status');
        $postStatus = $request->query('post_status', 'pending_review');
        $filterAuthorId = $request->query('filter_author_id');
        $filterCategoryId = $request->query('filter_category_id');
        [$trendFrom, $trendTo] = $this->trendService->resolveTrendRange($request);

        $pendingAuthors = User::query()
            ->whereIn('role', [User::ROLE_AUTHOR, User::ROLE_CONTRIBUTOR])
            ->where('author_status', 'pending')
            ->latest('created_at')
            ->get();

        $latestAuthors = User::query()
            ->whereIn('role', [User::ROLE_AUTHOR, User::ROLE_CONTRIBUTOR])
            ->when(
                in_array($authorStatus, ['pending', 'approved', 'rejected'], true),
                fn ($query) => $query->where('author_status', $authorStatus)
            )
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($nested) use ($search) {
                    $nested->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('username', 'like', "%{$search}%");
                });
            })
            ->latest('updated_at')
            ->paginate(12, ['*'], 'authors_page');

        $pendingPosts = Post::query()
            ->when(
                in_array($postStatus, Post::STATUSES, true),
                fn ($query) => $query->where('status', $postStatus)
            )
            ->when(is_numeric($filterAuthorId), fn ($query) => $query->where('author_id', (int) $filterAuthorId))
            ->when(is_numeric($filterCategoryId), fn ($query) => $query->where('category_id', (int) $filterCategoryId))
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($nested) use ($search) {
                    $nested->where('title', 'like', "%{$search}%")
                        ->orWhere('excerpt', 'like', "%{$search}%");
                });
            })
            ->with(['author', 'category'])
            ->latest('updated_at')
            ->paginate(12, ['*'], 'posts_page');

        $authorId = is_numeric($filterAuthorId) ? (int) $filterAuthorId : null;
        $categoryId = is_numeric($filterCategoryId) ? (int) $filterCategoryId : null;

        $authorPerformance = $this->performanceService->authorPerformance($authorId, $categoryId, 10);
        $categoryPerformance = $this->performanceService->categoryPerformance($authorId, $categoryId, 10);

        [$dailyLabels, $dailyViews, $dailyUnique, $dailyPublished] = $this->trendService->buildDailyPortalTrend(
            $trendFrom,
            $trendTo,
            $authorId,
            $categoryId
        );
        [$weeklyLabels, $weeklyViews, $weeklyUnique, $weeklyPublished] = $this->trendService->buildWeeklyPortalTrend(
            $trendFrom,
            $trendTo,
            $authorId,
            $categoryId
        );

        $authorOptions = User::query()
            ->whereIn('role', User::WRITER_ROLES)
            ->orderBy('name')
            ->get(['id', 'name', 'username']);
        $categoryOptions = DB::table('categories')->orderBy('name')->get(['id', 'name']);

        return compact(
            'pendingAuthors',
            'latestAuthors',
            'pendingPosts',
            'search',
            'authorStatus',
            'postStatus',
            'filterAuthorId',
            'filterCategoryId',
            'trendFrom',
            'trendTo',
            'authorOptions',
            'categoryOptions',
            'authorPerformance',
            'categoryPerformance',
            'dailyLabels',
            'dailyViews',
            'dailyUnique',
            'dailyPublished',
            'weeklyLabels',
            'weeklyViews',
            'weeklyUnique',
            'weeklyPublished'
        );
    }

    public function buildExportData(Request $request): array
    {
        $filterAuthorId = $request->query('filter_author_id');
        $filterCategoryId = $request->query('filter_category_id');
        [$trendFrom, $trendTo] = $this->trendService->resolveTrendRange($request);

        $authorId = is_numeric($filterAuthorId) ? (int) $filterAuthorId : null;
        $categoryId = is_numeric($filterCategoryId) ? (int) $filterCategoryId : null;

        [$dailyLabels, $dailyViews, $dailyUnique, $dailyPublished] = $this->trendService->buildDailyPortalTrend(
            $trendFrom,
            $trendTo,
            $authorId,
            $categoryId
        );

        $authorPerformance = $this->performanceService->authorPerformance($authorId, $categoryId, 20);
        $categoryPerformance = $this->performanceService->categoryPerformance($authorId, $categoryId, 20);

        return [
            'trendFrom' => $trendFrom,
            'trendTo' => $trendTo,
            'dailyLabels' => $dailyLabels,
            'dailyViews' => $dailyViews,
            'dailyUnique' => $dailyUnique,
            'dailyPublished' => $dailyPublished,
            'authorPerformance' => $authorPerformance,
            'categoryPerformance' => $categoryPerformance,
        ];
    }

    public function buildTrendData(Request $request): array
    {
        $filterAuthorId = $request->query('filter_author_id');
        $filterCategoryId = $request->query('filter_category_id');
        [$trendFrom, $trendTo] = $this->trendService->resolveTrendRange($request);

        $authorId = is_numeric($filterAuthorId) ? (int) $filterAuthorId : null;
        $categoryId = is_numeric($filterCategoryId) ? (int) $filterCategoryId : null;

        [$dailyLabels, $dailyViews, $dailyUnique, $dailyPublished] = $this->trendService->buildDailyPortalTrend(
            $trendFrom,
            $trendTo,
            $authorId,
            $categoryId
        );
        [$weeklyLabels, $weeklyViews, $weeklyUnique, $weeklyPublished] = $this->trendService->buildWeeklyPortalTrend(
            $trendFrom,
            $trendTo,
            $authorId,
            $categoryId
        );

        return [
            'daily' => [
                'labels' => $dailyLabels,
                'views' => $dailyViews,
                'unique' => $dailyUnique,
                'published' => $dailyPublished,
            ],
            'weekly' => [
                'labels' => $weeklyLabels,
                'views' => $weeklyViews,
                'unique' => $weeklyUnique,
                'published' => $weeklyPublished,
            ],
        ];
    }
}
