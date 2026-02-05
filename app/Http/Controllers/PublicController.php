<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use App\Models\PostView;
use App\Models\SiteSetting;
use App\Models\Tag;
use App\Models\User;
use App\Models\VisitorSession;
use App\Support\ContentCache;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Throwable;

class PublicController extends Controller
{
    public function home(): View
    {
        $data = ContentCache::remember('home', 180, function () {
            $headline = Post::query()
                ->publicVisible()
                ->with(['category', 'author', 'tags'])
                ->latest('published_at')
                ->first();

            $latestPosts = Post::query()
                ->publicVisible()
                ->with(['category', 'author'])
                ->when($headline, fn ($query) => $query->whereKeyNot($headline->id))
                ->latest('published_at')
                ->take(3)
                ->get();

            $popularChannels = Category::query()
                ->withCount(['posts' => fn ($query) => $query->published()])
                ->orderByDesc('posts_count')
                ->take(10)
                ->get();

            $trendingPosts = Post::query()
                ->publicVisible()
                ->with(['author', 'category'])
                ->orderByDesc('views_count')
                ->take(6)
                ->get();

            $breakingNews = Post::query()
                ->publicVisible()
                ->with(['author', 'category'])
                ->whereHas('category', function ($query) {
                    $query->where('slug', 'news')
                        ->orWhere('name', 'like', '%news%');
                })
                ->orderByDesc('views_count')
                ->take(3)
                ->get();

            if ($breakingNews->count() < 3) {
                $breakingNews = Post::query()
                    ->publicVisible()
                    ->with(['author', 'category'])
                    ->orderByDesc('views_count')
                    ->take(3)
                    ->get();
            }

            $channelBlocks = $popularChannels
                ->take(8)
                ->map(function (Category $channel) {
                    $baseQuery = Post::query()
                        ->publicVisible()
                        ->with(['author', 'category'])
                        ->whereBelongsTo($channel, 'category');

                    $headlinePost = (clone $baseQuery)
                        ->latest('published_at')
                        ->first();

                    if (!$headlinePost) {
                        return null;
                    }

                    $trending = (clone $baseQuery)
                        ->orderByDesc('views_count')
                        ->take(5)
                        ->get();

                    $latest = (clone $baseQuery)
                        ->whereKeyNot($headlinePost->id)
                        ->latest('published_at')
                        ->take(6)
                        ->get();

                    return [
                        'channel' => $channel,
                        'headline' => $headlinePost,
                        'trending' => $trending,
                        'latest' => $latest,
                    ];
                })
                ->filter()
                ->values();

            return compact('headline', 'latestPosts', 'popularChannels', 'trendingPosts', 'breakingNews', 'channelBlocks');
        });

        return view('pages.home', $data);
    }

    public function search(Request $request): View
    {
        $query = trim((string) $request->query('q', ''));
        $posts = $this->searchPosts($query);

        return view('pages.search', [
            'query' => $query,
            'posts' => $posts,
        ]);
    }

    public function notifications(Request $request): View
    {
        $items = collect();
        $user = $request->user();

        if ($user && in_array($user->role, [User::ROLE_AUTHOR, User::ROLE_CONTRIBUTOR], true)) {
            $items = Post::query()
                ->where('author_id', $user->id)
                ->whereIn('status', [Post::STATUS_PENDING_REVIEW, Post::STATUS_PUBLISHED, Post::STATUS_REJECTED])
                ->latest('updated_at')
                ->take(20)
                ->get()
                ->map(function (Post $post) {
                    $label = match ($post->status) {
                        Post::STATUS_PUBLISHED => 'Artikel dipublikasikan',
                        Post::STATUS_REJECTED => 'Artikel ditolak',
                        default => 'Artikel menunggu review',
                    };

                    return (object) [
                        'title' => $label . ': ' . Str::limit($post->title, 80),
                        'time' => $post->updated_at,
                        'url' => $post->status === Post::STATUS_PUBLISHED
                            ? route('posts.show', ['username' => $post->author->username, 'slug' => $post->slug])
                            : route('writer.posts.index'),
                    ];
                });
        } else {
            $items = Post::query()
                ->publicVisible()
                ->with('author:id,username')
                ->latest('published_at')
                ->take(20)
                ->get()
                ->map(fn (Post $post) => (object) [
                    'title' => 'Berita terbaru: ' . Str::limit($post->title, 90),
                    'time' => $post->published_at ?: $post->updated_at,
                    'url' => route('posts.show', ['username' => $post->author->username, 'slug' => $post->slug]),
                ]);
        }

        return view('pages.notifications', ['items' => $items]);
    }

    public function showPost(Request $request, string $username, string $slug): View
    {
        $post = Post::query()
            ->publicVisible()
            ->with(['category', 'tags', 'author'])
            ->where('slug', $slug)
            ->whereHas('author', fn ($query) => $query->where('username', $username))
            ->firstOrFail();

        $visitorHash = hash('sha256', implode('|', [
            $request->ip() ?? 'unknown',
            substr((string) $request->userAgent(), 0, 255),
            $request->session()->getId() ?: 'guest',
        ]));
        $today = now()->toDateString();

        $uniqueViewCreated = false;
        try {
            $uniqueView = PostView::query()->firstOrCreate(
                [
                    'post_id' => $post->id,
                    'visitor_hash' => $visitorHash,
                    'viewed_date' => $today,
                ],
                [
                    'viewed_at' => now(),
                ]
            );
            $uniqueViewCreated = $uniqueView->wasRecentlyCreated;
        } catch (UniqueConstraintViolationException) {
            // Race condition: another request inserted same unique row first.
            $uniqueView = PostView::query()
                ->where('post_id', $post->id)
                ->where('visitor_hash', $visitorHash)
                ->where('viewed_date', $today)
                ->first();
        }

        try {
            VisitorSession::query()->updateOrCreate(
                [
                    'visitor_hash' => $visitorHash,
                    'visited_date' => $today,
                ],
                [
                    'last_seen_at' => now(),
                ]
            );
        } catch (UniqueConstraintViolationException) {
            // Race condition on unique (visitor_hash, visited_date).
            VisitorSession::query()
                ->where('visitor_hash', $visitorHash)
                ->where('visited_date', $today)
                ->update(['last_seen_at' => now()]);
        }

        $post->increment('views_count');
        PostView::query()->create([
            'post_id' => $post->id,
            'visitor_hash' => null,
            'viewed_date' => $today,
            'viewed_at' => now(),
        ]);
        if ($uniqueViewCreated) {
            $post->increment('unique_views_count');
        }
        $post->refresh();

        $relatedPosts = Post::query()
            ->publicVisible()
            ->where('category_id', $post->category_id)
            ->whereKeyNot($post->id)
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('pages.post-show', compact('post', 'relatedPosts'));
    }

    public function channel(string $slug): View
    {
        $channel = Category::query()->where('slug', $slug)->firstOrFail();

        $baseQuery = Post::query()
            ->publicVisible()
            ->with(['author', 'tags'])
            ->whereBelongsTo($channel, 'category');

        $headline = (clone $baseQuery)
            ->latest('published_at')
            ->first();

        $trendingPosts = (clone $baseQuery)
            ->orderByDesc('views_count')
            ->take(5)
            ->get();

        $latestPosts = (clone $baseQuery)
            ->when($headline, fn ($query) => $query->whereKeyNot($headline->id))
            ->latest('published_at')
            ->take(6)
            ->get();

        $posts = (clone $baseQuery)
            ->latest('published_at')
            ->paginate(9);

        return view('pages.channel', compact('channel', 'headline', 'trendingPosts', 'latestPosts', 'posts'));
    }

    public function channels(): View
    {
        $channels = Category::query()
            ->withCount(['posts' => fn ($query) => $query->published()])
            ->orderByDesc('posts_count')
            ->paginate(12);

        return view('pages.channels', compact('channels'));
    }

    public function breakingNews(): View
    {
        $posts = Post::query()
            ->publicVisible()
            ->with(['author', 'category'])
            ->where('published_at', '>=', now()->subHours(24))
            ->latest('published_at')
            ->paginate(12);

        return view('pages.breaking', compact('posts'));
    }

    public function trending(): View
    {
        $posts = Post::query()
            ->publicVisible()
            ->with(['author', 'category'])
            ->orderByDesc('views_count')
            ->paginate(12);

        return view('pages.trending', compact('posts'));
    }

    public function tag(string $slug): View
    {
        $tag = Tag::query()->where('slug', $slug)->firstOrFail();

        $posts = Post::query()
            ->publicVisible()
            ->with(['author', 'category'])
            ->whereHas('tags', fn ($query) => $query->whereKey($tag->id))
            ->latest('published_at')
            ->paginate(9);

        return view('pages.tag', compact('tag', 'posts'));
    }

    public function author(string $username): View
    {
        $author = User::query()
            ->where('username', $username)
            ->where(function ($query): void {
                $query
                    ->whereIn('role', [User::ROLE_SUPER_ADMIN, User::ROLE_ADMIN, User::ROLE_MANAGING_EDITOR, User::ROLE_EDITOR])
                    ->orWhere(fn ($q) => $q->whereIn('role', [User::ROLE_AUTHOR, User::ROLE_CONTRIBUTOR])->where('author_status', 'approved'));
            })
            ->firstOrFail();

        $posts = Post::query()
            ->publicVisible()
            ->whereBelongsTo($author, 'author')
            ->latest('published_at')
            ->paginate(8);

        return view('pages.author', compact('author', 'posts'));
    }

    public function sitemap(): Response
    {
        $posts = ContentCache::remember('sitemap:posts', 300, fn () => Post::query()
            ->publicVisible()
            ->with('author:id,username')
            ->latest('updated_at')
            ->get(['id', 'author_id', 'slug', 'updated_at']));
        $channels = ContentCache::remember('sitemap:channels', 600, fn () => Category::query()->get(['slug', 'updated_at']));
        $tags = ContentCache::remember('sitemap:tags', 600, fn () => Tag::query()->get(['slug', 'updated_at']));

        $xml = view('seo.sitemap', compact('posts', 'channels', 'tags'))->render();

        return response($xml, 200)->header('Content-Type', 'application/xml');
    }

    public function sitemapNews(): Response
    {
        $posts = ContentCache::remember('sitemap:news', 300, fn () => Post::query()
            ->publicVisible()
            ->with(['author:id,name,username', 'category:id,slug'])
            ->whereHas('category', fn ($query) => $query->where('slug', 'news'))
            ->where('published_at', '>=', now()->subDays(2))
            ->latest('published_at')
            ->take(1000)
            ->get(['id', 'author_id', 'category_id', 'slug', 'title', 'published_at', 'updated_at']));

        $publicationName = SiteSetting::valueOf('seo_site_name', config('app.name', 'Sebelas'));
        $language = SiteSetting::valueOf('rss_language', 'id');

        $xml = view('seo.sitemap-news', compact('posts', 'publicationName', 'language'))->render();

        return response($xml, 200)->header('Content-Type', 'application/xml');
    }

    public function rssNews(): Response
    {
        $posts = ContentCache::remember('rss:news', 300, fn () => Post::query()
            ->publicVisible()
            ->with(['author:id,name,username', 'category:id,name,slug'])
            ->whereHas('category', fn ($query) => $query->where('slug', 'news'))
            ->latest('published_at')
            ->take(50)
            ->get());

        $settings = SiteSetting::allAsMap();
        $rss = [
            'title' => $settings['rss_title'] ?? (($settings['seo_site_name'] ?? config('app.name', 'Sebelas')) . ' - News'),
            'description' => $settings['rss_description'] ?? ($settings['seo_default_description'] ?? 'Feed berita terbaru'),
            'language' => $settings['rss_language'] ?? 'id',
            'copyright' => $settings['rss_copyright'] ?? (now()->year . ' ' . ($settings['org_name'] ?? ($settings['seo_site_name'] ?? config('app.name', 'Sebelas')))),
            'managing_editor' => $settings['rss_managing_editor'] ?? null,
            'web_master' => $settings['rss_web_master'] ?? null,
        ];

        $xml = view('seo.rss-news', compact('posts', 'rss'))->render();

        return response($xml, 200)->header('Content-Type', 'application/rss+xml; charset=UTF-8');
    }

    public function robots(): Response
    {
        $custom = SiteSetting::valueOf('seo_robots_txt');
        if (!empty($custom)) {
            return response($custom, 200)->header('Content-Type', 'text/plain');
        }

        $robots = implode("\n", [
            'User-agent: *',
            'Allow: /',
            'Sitemap: ' . route('seo.sitemap'),
            'Sitemap: ' . route('seo.sitemap-news'),
            'Sitemap: ' . route('seo.rss-news'),
        ]);

        return response($robots, 200)->header('Content-Type', 'text/plain');
    }

    public function media(string $path)
    {
        $normalized = str_replace('\\', '/', $path);
        if (str_contains($normalized, '..')) {
            abort(404);
        }

        $allowedPrefixes = ['profiles/', 'banners/', 'covers/', 'media/'];
        $isAllowed = collect($allowedPrefixes)->contains(fn ($prefix) => str_starts_with($normalized, $prefix));
        if (!$isAllowed) {
            abort(404);
        }

        $absolute = storage_path('app/public/' . $normalized);
        if (!File::exists($absolute) || !File::isFile($absolute)) {
            abort(404);
        }

        return response()->file($absolute, [
            'Cache-Control' => 'public, max-age=86400',
        ]);
    }

    private function searchPosts(string $query)
    {
        $perPage = 12;
        $page = max((int) request()->query('page', 1), 1);
        $driver = config('scout.driver', 'database');

        if ($query !== '' && !in_array($driver, ['null', 'collection', 'database'], true)) {
            try {
                return Post::search($query)
                    ->query(fn ($builder) => $builder->publicVisible()->with(['author', 'category']))
                    ->paginate($perPage, 'page', $page)
                    ->withQueryString();
            } catch (Throwable) {
                // fallback when search engine is unavailable
            }
        }

        return Post::query()
            ->publicVisible()
            ->with(['author', 'category'])
            ->when($query !== '', function ($builder) use ($query) {
                $builder->where(function ($nested) use ($query) {
                    $nested->where('title', 'like', "%{$query}%")
                        ->orWhere('excerpt', 'like', "%{$query}%")
                        ->orWhere('content', 'like', "%{$query}%")
                        ->orWhereHas('category', fn ($q) => $q->where('name', 'like', "%{$query}%"))
                        ->orWhereHas('author', fn ($q) => $q->where('name', 'like', "%{$query}%"))
                        ->orWhereHas('tags', fn ($q) => $q->where('name', 'like', "%{$query}%"));
                });
            })
            ->latest('published_at')
            ->paginate($perPage)
            ->withQueryString();
    }
}
