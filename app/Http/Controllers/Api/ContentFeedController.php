<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;
use App\Support\ContentCache;
use Illuminate\Http\JsonResponse;
use Throwable;

class ContentFeedController extends Controller
{
    public function home(): JsonResponse
    {
        $payload = ContentCache::remember('api:home', 120, function (): array {
            $headline = Post::query()
                ->publicVisible()
                ->with(['author:id,name,username', 'category:id,name,slug'])
                ->latest('published_at')
                ->first();

            $latest = Post::query()
                ->publicVisible()
                ->with(['author:id,name,username', 'category:id,name,slug'])
                ->when($headline, fn ($query) => $query->whereKeyNot($headline->id))
                ->latest('published_at')
                ->take(6)
                ->get();

            $trending = Post::query()
                ->publicVisible()
                ->with(['author:id,name,username', 'category:id,name,slug'])
                ->orderByDesc('views_count')
                ->take(6)
                ->get();

            return [
                'headline' => $headline ? $this->postData($headline) : null,
                'latest' => $latest->map(fn (Post $post) => $this->postData($post))->values(),
                'trending' => $trending->map(fn (Post $post) => $this->postData($post))->values(),
            ];
        });

        return response()->json($payload);
    }

    public function channels(): JsonResponse
    {
        $channels = Category::query()
            ->withCount(['posts' => fn ($query) => $query->publicVisible()])
            ->orderBy('name')
            ->get(['id', 'name', 'slug']);

        return response()->json([
            'data' => $channels->map(fn (Category $channel) => [
                'id' => $channel->id,
                'name' => $channel->name,
                'slug' => $channel->slug,
                'posts_count' => (int) $channel->posts_count,
            ])->values(),
        ]);
    }

    public function channel(string $slug): JsonResponse
    {
        $channel = Category::query()->where('slug', $slug)->firstOrFail();

        $headline = Post::query()
            ->publicVisible()
            ->with(['author:id,name,username', 'category:id,name,slug'])
            ->whereBelongsTo($channel, 'category')
            ->latest('published_at')
            ->first();

        $trending = Post::query()
            ->publicVisible()
            ->with(['author:id,name,username', 'category:id,name,slug'])
            ->whereBelongsTo($channel, 'category')
            ->orderByDesc('views_count')
            ->take(3)
            ->get();

        $latest = Post::query()
            ->publicVisible()
            ->with(['author:id,name,username', 'category:id,name,slug'])
            ->whereBelongsTo($channel, 'category')
            ->when($headline, fn ($query) => $query->whereKeyNot($headline->id))
            ->latest('published_at')
            ->paginate(12);

        return response()->json([
            'channel' => [
                'id' => $channel->id,
                'name' => $channel->name,
                'slug' => $channel->slug,
            ],
            'headline' => $headline ? $this->postData($headline) : null,
            'trending' => $trending->map(fn (Post $post) => $this->postData($post))->values(),
            'latest' => [
                'data' => $latest->getCollection()->map(fn (Post $post) => $this->postData($post))->values(),
                'current_page' => $latest->currentPage(),
                'last_page' => $latest->lastPage(),
                'per_page' => $latest->perPage(),
                'total' => $latest->total(),
            ],
        ]);
    }

    public function show(string $username, string $slug): JsonResponse
    {
        $post = Post::query()
            ->publicVisible()
            ->with(['author:id,name,username', 'category:id,name,slug', 'tags:id,name,slug'])
            ->where('slug', $slug)
            ->whereHas('author', fn ($query) => $query->where('username', $username))
            ->firstOrFail();

        return response()->json([
            'data' => $this->postData($post, true),
        ]);
    }

    public function search(): JsonResponse
    {
        $query = trim((string) request()->query('q', ''));
        $page = max((int) request()->query('page', 1), 1);
        $perPage = min(max((int) request()->query('per_page', 12), 1), 30);

        if ($query === '') {
            return response()->json([
                'data' => [],
                'meta' => ['current_page' => $page, 'per_page' => $perPage, 'total' => 0, 'last_page' => 0],
            ]);
        }

        $posts = $this->searchPosts($query, $perPage, $page);

        return response()->json([
            'data' => $posts->getCollection()->map(fn (Post $post) => $this->postData($post))->values(),
            'meta' => [
                'current_page' => $posts->currentPage(),
                'per_page' => $posts->perPage(),
                'total' => $posts->total(),
                'last_page' => $posts->lastPage(),
            ],
        ]);
    }

    private function searchPosts(string $query, int $perPage, int $page)
    {
        $driver = config('scout.driver', 'database');

        if (!in_array($driver, ['null', 'collection', 'database'], true)) {
            try {
                return Post::search($query)
                    ->query(fn ($builder) => $builder->publicVisible()->with(['author:id,name,username', 'category:id,name,slug']))
                    ->paginate($perPage, 'page', $page);
            } catch (Throwable) {
                // fallback ke DB search jika mesin eksternal down
            }
        }

        return Post::query()
            ->publicVisible()
            ->with(['author:id,name,username', 'category:id,name,slug'])
            ->where(function ($nested) use ($query): void {
                $nested->where('title', 'like', "%{$query}%")
                    ->orWhere('excerpt', 'like', "%{$query}%")
                    ->orWhere('content', 'like', "%{$query}%")
                    ->orWhereHas('tags', fn ($tagQuery) => $tagQuery->where('name', 'like', "%{$query}%"));
            })
            ->latest('published_at')
            ->paginate($perPage, ['*'], 'page', $page);
    }

    private function postData(Post $post, bool $includeContent = false): array
    {
        $payload = [
            'id' => $post->id,
            'title' => $post->title,
            'slug' => $post->slug,
            'excerpt' => $post->excerpt,
            'cover_image' => $post->coverImageUrl(),
            'og_image' => $post->ogImageUrl(),
            'published_at' => optional($post->published_at)?->toIso8601String(),
            'views_count' => (int) $post->views_count,
            'author' => [
                'name' => optional($post->author)->name,
                'username' => optional($post->author)->username,
            ],
            'category' => [
                'name' => optional($post->category)->name,
                'slug' => optional($post->category)->slug,
            ],
            'url' => route('posts.show', ['username' => optional($post->author)->username, 'slug' => $post->slug]),
        ];

        if ($includeContent) {
            $payload['content'] = $post->content;
            $payload['tags'] = $post->tags->map(fn ($tag) => ['name' => $tag->name, 'slug' => $tag->slug])->values();
        }

        return $payload;
    }
}
