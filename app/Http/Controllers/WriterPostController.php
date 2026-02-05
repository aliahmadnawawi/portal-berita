<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use App\Models\PostView;
use App\Models\Tag;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class WriterPostController extends Controller
{
    public function dashboard(Request $request): View
    {
        $user = $request->user();
        [$trendFrom, $trendTo] = $this->resolveTrendRange($request);

        $latestPosts = Post::query()
            ->whereBelongsTo($user, 'author')
            ->latest('updated_at')
            ->take(6)
            ->get();

        $totalPosts = Post::query()->whereBelongsTo($user, 'author')->count();
        $publishedPosts = Post::query()
            ->whereBelongsTo($user, 'author')
            ->where('status', Post::STATUS_PUBLISHED)
            ->count();
        $totalViews = Post::query()->whereBelongsTo($user, 'author')->sum('views_count');
        $totalUniqueViews = PostView::query()
            ->join('posts', 'posts.id', '=', 'post_views.post_id')
            ->where('posts.author_id', $user->id)
            ->whereNotNull('post_views.visitor_hash')
            ->distinct('post_views.visitor_hash')
            ->count('post_views.visitor_hash');

        $categoryStats = Category::query()
            ->whereHas('posts', fn ($query) => $query->where('author_id', $user->id))
            ->withCount(['posts as posts_count' => fn ($query) => $query->where('author_id', $user->id)])
            ->withSum(['posts as views_total' => fn ($query) => $query->where('author_id', $user->id)], 'views_count')
            ->get()
            ->map(function ($category) use ($user) {
                $uniqueViews = PostView::query()
                    ->join('posts', 'posts.id', '=', 'post_views.post_id')
                    ->where('posts.author_id', $user->id)
                    ->where('posts.category_id', $category->id)
                    ->whereNotNull('post_views.visitor_hash')
                    ->distinct('post_views.visitor_hash')
                    ->count('post_views.visitor_hash');

                return (object) [
                    'category_name' => $category->name,
                    'posts_count' => (int) ($category->posts_count ?? 0),
                    'views_total' => (int) ($category->views_total ?? 0),
                    'unique_views_total' => $uniqueViews,
                ];
            })
            ->sortByDesc('posts_count')
            ->values();

        [$dailyViewLabels, $dailyViewSeries, $dailyUniqueSeries] = $this->buildDailyViewTrendForAuthor(
            $user->id,
            $trendFrom,
            $trendTo
        );
        [$weeklyViewLabels, $weeklyViewSeries, $weeklyUniqueSeries] = $this->buildWeeklyViewTrendForAuthor(
            $user->id,
            $trendFrom,
            $trendTo
        );

        return view('writer.dashboard', compact(
            'user',
            'latestPosts',
            'totalPosts',
            'publishedPosts',
            'totalViews',
            'totalUniqueViews',
            'categoryStats',
            'trendFrom',
            'trendTo',
            'dailyViewLabels',
            'dailyViewSeries',
            'dailyUniqueSeries',
            'weeklyViewLabels',
            'weeklyViewSeries',
            'weeklyUniqueSeries'
        ));
    }

    public function trendData(Request $request): JsonResponse
    {
        $user = $request->user();
        [$trendFrom, $trendTo] = $this->resolveTrendRange($request);
        [$dailyViewLabels, $dailyViewSeries, $dailyUniqueSeries] = $this->buildDailyViewTrendForAuthor(
            $user->id,
            $trendFrom,
            $trendTo
        );
        [$weeklyViewLabels, $weeklyViewSeries, $weeklyUniqueSeries] = $this->buildWeeklyViewTrendForAuthor(
            $user->id,
            $trendFrom,
            $trendTo
        );

        return response()->json([
            'daily' => [
                'labels' => $dailyViewLabels,
                'views' => $dailyViewSeries,
                'unique' => $dailyUniqueSeries,
            ],
            'weekly' => [
                'labels' => $weeklyViewLabels,
                'views' => $weeklyViewSeries,
                'unique' => $weeklyUniqueSeries,
            ],
        ]);
    }

    public function index(Request $request): View
    {
        $posts = Post::query()
            ->whereBelongsTo($request->user(), 'author')
            ->latest('created_at')
            ->paginate(10);

        return view('writer.posts.index', compact('posts'));
    }

    public function editProfile(Request $request): View
    {
        return view('writer.profile.edit', [
            'user' => $request->user(),
        ]);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'bio' => ['nullable', 'string', 'max:500'],
            'profile_photo' => [
                'nullable',
                'file',
                'image',
                'mimetypes:image/jpeg,image/png,image/webp',
                'mimes:jpg,jpeg,png,webp',
                'dimensions:min_width=150,min_height=150,max_width=5000,max_height=5000',
                'max:3072',
            ],
            'banner_photo' => [
                'nullable',
                'file',
                'image',
                'mimetypes:image/jpeg,image/png,image/webp',
                'mimes:jpg,jpeg,png,webp',
                'dimensions:min_width=600,min_height=180,max_width=8000,max_height=4000',
                'max:6144',
            ],
        ]);

        if ($request->hasFile('profile_photo')) {
            if ($user->profile_photo) {
                Storage::disk('public')->delete($user->profile_photo);
            }
            $data['profile_photo'] = $request->file('profile_photo')->store('profiles', 'public');
        }

        if ($request->hasFile('banner_photo')) {
            if ($user->banner_photo) {
                Storage::disk('public')->delete($user->banner_photo);
            }
            $data['banner_photo'] = $request->file('banner_photo')->store('banners', 'public');
        }

        $user->update($data);

        return redirect()->route('writer.profile.edit')->with('success', 'Profil penulis berhasil diperbarui.');
    }

    public function create(Request $request): View|RedirectResponse
    {
        return view('writer.posts.form', [
            'post' => new Post(),
            'categories' => Category::query()->orderBy('name')->get(),
            'allTags' => Tag::query()->orderBy('name')->get(),
            'selectedTags' => [],
            'action' => route('writer.posts.store'),
            'method' => 'POST',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $attributes = $this->validatePost($request);
        $attributes = $this->normalizePostMetadata($attributes);

        $attributes['author_id'] = $request->user()->id;
        $attributes['slug'] = $this->makeUniqueSlug($attributes['title']);
        $submitAction = (string) $request->input('submit_action', 'submit');
        $attributes['status'] = $submitAction === 'draft'
            ? Post::STATUS_DRAFT
            : Post::STATUS_PENDING_REVIEW;
        $attributes['published_at'] = null;
        $attributes['content'] = $this->sanitizeContent($attributes['content']);

        if ($request->hasFile('cover_image')) {
            $cover = $this->storeCoverImage(
                $request->file('cover_image'),
                $attributes['title']
            );
            $attributes['cover_image'] = $cover['cover_image'];
            $attributes['og_image'] = $cover['og_image'];
        }

        $post = Post::query()->create($attributes);
        $this->syncTopics($request, $post);

        return redirect()->route('writer.posts.index')
            ->with('success', $submitAction === 'draft'
                ? 'Draft artikel berhasil disimpan.'
                : 'Artikel tersimpan dan menunggu review admin.');
    }

    public function edit(Post $post, Request $request): View
    {
        abort_unless($post->author_id === $request->user()->id, 403);
        abort_if($post->status === Post::STATUS_PUBLISHED, 403, 'Artikel yang sudah dipublikasikan tidak bisa diedit.');

        return view('writer.posts.form', [
            'post' => $post,
            'categories' => Category::query()->orderBy('name')->get(),
            'allTags' => Tag::query()->orderBy('name')->get(),
            'selectedTags' => $post->tags()->pluck('id')->all(),
            'action' => route('writer.posts.update', $post),
            'method' => 'PUT',
        ]);
    }

    public function update(Post $post, Request $request): RedirectResponse
    {
        abort_unless($post->author_id === $request->user()->id, 403);
        if ($post->status === Post::STATUS_PUBLISHED) {
            return redirect()->route('writer.posts.index')
                ->with('error', 'Artikel yang sudah dipublikasikan tidak bisa diedit.');
        }

        $attributes = $this->validatePost($request);
        $attributes = $this->normalizePostMetadata($attributes);

        if ($post->title !== $attributes['title']) {
            $attributes['slug'] = $this->makeUniqueSlug($attributes['title'], $post->id);
        }

        $attributes['content'] = $this->sanitizeContent($attributes['content']);

        if ($request->hasFile('cover_image')) {
            if ($post->cover_image) {
                Storage::disk('public')->delete($post->cover_image);
            }
            if ($post->og_image && $post->og_image !== $post->cover_image) {
                Storage::disk('public')->delete($post->og_image);
            }

            $cover = $this->storeCoverImage(
                $request->file('cover_image'),
                $attributes['title']
            );
            $attributes['cover_image'] = $cover['cover_image'];
            $attributes['og_image'] = $cover['og_image'];
        }

        $submitAction = (string) $request->input('submit_action', 'submit');
        $attributes['status'] = $submitAction === 'draft'
            ? Post::STATUS_DRAFT
            : Post::STATUS_PENDING_REVIEW;
        $attributes['published_at'] = null;
        $post->update($attributes);
        $this->syncTopics($request, $post);

        return redirect()->route('writer.posts.index')
            ->with('success', $submitAction === 'draft'
                ? 'Draft artikel berhasil diperbarui.'
                : 'Perubahan artikel dikirim ulang untuk review admin.');
    }

    private function validatePost(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:170'],
            'excerpt' => ['required', 'string', 'max:300'],
            'content' => ['required', 'string'],
            'category_id' => ['required', Rule::exists('categories', 'id')],
            'seo_title' => ['nullable', 'string', 'max:170'],
            'seo_description' => ['nullable', 'string', 'max:170'],
            'cover_image' => ['nullable', 'file', 'image', 'mimetypes:image/jpeg,image/png,image/webp', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'image_caption' => ['nullable', 'string', 'max:170'],
            'image_source' => ['nullable', 'string', 'max:120'],
            'image_source_url' => ['nullable', 'url:http,https', 'max:255'],
            'tags' => ['array'],
            'tags.*' => [Rule::exists('tags', 'id')],
            'topic_names' => ['nullable', 'string', 'max:500'],
        ]);
    }

    private function normalizePostMetadata(array $attributes): array
    {
        foreach (['image_caption', 'image_source', 'image_source_url', 'seo_title', 'seo_description'] as $field) {
            if (!array_key_exists($field, $attributes)) {
                continue;
            }

            $value = trim((string) $attributes[$field]);
            $attributes[$field] = $value === '' ? null : $value;
        }

        return $attributes;
    }

    private function syncTopics(Request $request, Post $post): void
    {
        $topicIds = collect($request->input('tags', []))
            ->filter(fn ($value) => is_numeric($value))
            ->map(fn ($value) => (int) $value);

        $topicNames = collect(explode(',', (string) $request->input('topic_names')))
            ->map(fn ($name) => trim($name))
            ->filter()
            ->unique(fn ($name) => Str::lower($name))
            ->take(10);

        foreach ($topicNames as $topicName) {
            $slug = Str::slug($topicName);
            if ($slug === '') {
                continue;
            }

            $topic = Tag::query()->firstOrCreate(
                ['slug' => $slug],
                ['name' => $topicName]
            );
            $topicIds->push($topic->id);
        }

        $post->tags()->sync($topicIds->unique()->values()->all());
    }

    private function sanitizeContent(string $content): string
    {
        $sanitized = preg_replace('#<(script|style)[^>]*>.*?</\1>#is', '', $content) ?? '';
        $sanitized = preg_replace_callback(
            '#<iframe\b[^>]*\bsrc=(["\'])(.*?)\1[^>]*>(?:</iframe>)?#i',
            function (array $matches): string {
                $embed = $this->normalizeYoutubeEmbedUrl($matches[2]);

                if (!$embed) {
                    return '';
                }

                return '<iframe src="' . e($embed) . '" title="YouTube video player" loading="lazy" allowfullscreen></iframe>';
            },
            $sanitized
        ) ?? '';

        $sanitized = strip_tags($sanitized, '<p><h2><h3><h4><ul><ol><li><blockquote><strong><em><a><br><iframe>');
        $sanitized = preg_replace('/\s(?:on\w+|style)\s*=\s*(?:"[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $sanitized) ?? '';
        $sanitized = preg_replace_callback('#<a\b[^>]*>(.*?)</a>#is', function (array $matches): string {
            $href = $this->extractAttribute($matches[0], 'href');
            $safeHref = $this->sanitizeLinkHref($href);

            if ($safeHref === null) {
                return $matches[1];
            }

            return '<a href="' . e($safeHref) . '">' . $matches[1] . '</a>';
        }, $sanitized) ?? '';
        $sanitized = preg_replace('/<(\/?)(p|h2|h3|h4|ul|ol|li|blockquote|strong|em|br)\b[^>]*>/i', '<$1$2>', $sanitized) ?? '';
        $sanitized = preg_replace_callback('/<iframe\b[^>]*>/i', function (array $matches): string {
            $src = $this->extractAttribute($matches[0], 'src');
            $embed = $this->normalizeYoutubeEmbedUrl((string) $src);

            if (!$embed) {
                return '';
            }

            return '<iframe src="' . e($embed) . '" title="YouTube video player" loading="lazy" allowfullscreen>';
        }, $sanitized) ?? '';

        return $sanitized;
    }

    private function extractAttribute(string $tag, string $attribute): ?string
    {
        $pattern = '/\b' . preg_quote($attribute, '/') . '\s*=\s*(?:"([^"]*)"|\'([^\']*)\'|([^\s>]+))/i';
        if (!preg_match($pattern, $tag, $matches)) {
            return null;
        }

        return $matches[1] ?: ($matches[2] ?: $matches[3]);
    }

    private function sanitizeLinkHref(?string $href): ?string
    {
        if ($href === null) {
            return null;
        }

        $value = trim($href);
        if ($value === '') {
            return null;
        }

        if (Str::startsWith($value, ['/', '#'])) {
            return $value;
        }

        $lower = Str::lower($value);
        if (Str::startsWith($lower, ['http://', 'https://', 'mailto:', 'tel:'])) {
            return $value;
        }

        return null;
    }

    private function normalizeYoutubeEmbedUrl(string $input): ?string
    {
        $url = trim($input);
        $parts = parse_url($url);

        if (!$parts || !isset($parts['host'])) {
            return null;
        }

        $host = Str::lower($parts['host']);
        $path = $parts['path'] ?? '';
        $id = null;

        if (Str::contains($host, 'youtu.be')) {
            $id = trim($path, '/');
        } elseif (Str::contains($host, 'youtube.com')) {
            if (Str::startsWith($path, '/embed/')) {
                $id = Str::after($path, '/embed/');
            } elseif (Str::startsWith($path, '/watch')) {
                parse_str($parts['query'] ?? '', $query);
                $id = $query['v'] ?? null;
            }
        }

        if (!$id || !preg_match('/^[A-Za-z0-9_-]{11}$/', $id)) {
            return null;
        }

        return 'https://www.youtube.com/embed/' . $id;
    }

    private function storeCoverImage(UploadedFile $file, string $title): array
    {
        $directory = storage_path('app/public/covers');
        if (!is_dir($directory)) {
            mkdir($directory, 0775, true);
        }

        $extension = Str::lower($file->getClientOriginalExtension() ?: $file->extension() ?: 'jpg');
        $outputExtension = 'webp';
        $name = Str::slug($title) . '-' . now()->format('YmdHis') . '-' . Str::lower(Str::random(6)) . '.' . $outputExtension;
        $targetPath = $directory . DIRECTORY_SEPARATOR . $name;

        if ($extension === 'svg') {
            $svgName = Str::slug($title) . '-' . now()->format('YmdHis') . '-' . Str::lower(Str::random(6)) . '.svg';
            $file->move($directory, $svgName);
            return [
                'cover_image' => 'covers/' . $svgName,
                'og_image' => 'covers/' . $svgName,
            ];
        }

        $this->optimizeRasterImage($file->getRealPath(), $targetPath);

        if (!file_exists($targetPath)) {
            $file->move($directory, $name);
        }

        $coverPath = 'covers/' . $name;
        $ogPath = $this->createOgImageFromCover($targetPath, $title);

        return [
            'cover_image' => $coverPath,
            'og_image' => $ogPath ?? $coverPath,
        ];
    }

    private function optimizeRasterImage(string $sourcePath, string $targetPath): void
    {
        if (!extension_loaded('gd')) {
            @copy($sourcePath, $targetPath);
            return;
        }

        $binary = @file_get_contents($sourcePath);
        if ($binary === false) {
            return;
        }

        $image = @imagecreatefromstring($binary);
        if (!$image) {
            @copy($sourcePath, $targetPath);
            return;
        }

        $width = imagesx($image);
        $height = imagesy($image);
        $maxWidth = 800;

        if ($width > $maxWidth && $height > 0) {
            $newHeight = (int) round(($maxWidth / $width) * $height);
            $resized = imagecreatetruecolor($maxWidth, $newHeight);
            imagealphablending($resized, false);
            imagesavealpha($resized, true);
            imagecopyresampled($resized, $image, 0, 0, 0, 0, $maxWidth, $newHeight, $width, $height);
            imagedestroy($image);
            $image = $resized;
        }

        $saved = false;
        if (function_exists('imagewebp')) {
            $saved = imagewebp($image, $targetPath, 82);
        }

        if (!$saved) {
            @copy($sourcePath, $targetPath);
        }

        imagedestroy($image);
    }

    private function createOgImageFromCover(string $sourcePath, string $title): ?string
    {
        if (!extension_loaded('gd')) {
            return null;
        }

        $binary = @file_get_contents($sourcePath);
        if ($binary === false) {
            return null;
        }

        $source = @imagecreatefromstring($binary);
        if (!$source) {
            return null;
        }

        $sourceWidth = imagesx($source);
        $sourceHeight = imagesy($source);
        if ($sourceWidth <= 0 || $sourceHeight <= 0) {
            imagedestroy($source);
            return null;
        }

        $targetWidth = 1200;
        $targetHeight = 630;
        $targetRatio = $targetWidth / $targetHeight;
        $sourceRatio = $sourceWidth / $sourceHeight;

        if ($sourceRatio > $targetRatio) {
            $cropHeight = $sourceHeight;
            $cropWidth = (int) round($sourceHeight * $targetRatio);
            $srcX = (int) floor(($sourceWidth - $cropWidth) / 2);
            $srcY = 0;
        } else {
            $cropWidth = $sourceWidth;
            $cropHeight = (int) round($sourceWidth / $targetRatio);
            $srcX = 0;
            $srcY = (int) floor(($sourceHeight - $cropHeight) / 2);
        }

        $canvas = imagecreatetruecolor($targetWidth, $targetHeight);
        imagecopyresampled($canvas, $source, 0, 0, $srcX, $srcY, $targetWidth, $targetHeight, $cropWidth, $cropHeight);

        $ogName = Str::slug($title) . '-og-' . now()->format('YmdHis') . '-' . Str::lower(Str::random(6)) . '.jpg';
        $ogAbsolutePath = storage_path('app/public/covers/' . $ogName);
        $saved = imagejpeg($canvas, $ogAbsolutePath, 84);

        imagedestroy($canvas);
        imagedestroy($source);

        return $saved ? 'covers/' . $ogName : null;
    }

    private function buildDailyViewTrendForAuthor(int $authorId, Carbon $start, Carbon $end): array
    {
        $viewRows = PostView::query()
            ->join('posts', 'posts.id', '=', 'post_views.post_id')
            ->where('posts.author_id', $authorId)
            ->whereBetween('post_views.viewed_at', [$start, $end])
            ->get(['post_views.viewed_at', 'post_views.visitor_hash']);

        $viewCounts = $viewRows->groupBy(fn ($item) => Carbon::parse($item->viewed_at)->toDateString())
            ->map->count();
        $uniqueCounts = $viewRows->whereNotNull('visitor_hash')
            ->groupBy(fn ($item) => Carbon::parse($item->viewed_at)->toDateString())
            ->map(fn (Collection $rows) => $rows->pluck('visitor_hash')->unique()->count());

        $labels = [];
        $seriesViews = [];
        $seriesUnique = [];
        for ($cursor = $start->copy(); $cursor <= $end; $cursor->addDay()) {
            $key = $cursor->toDateString();
            $labels[] = $cursor->translatedFormat('d M');
            $seriesViews[] = (int) ($viewCounts[$key] ?? 0);
            $seriesUnique[] = (int) ($uniqueCounts[$key] ?? 0);
        }

        return [$labels, $seriesViews, $seriesUnique];
    }

    private function buildWeeklyViewTrendForAuthor(int $authorId, Carbon $start, Carbon $end): array
    {
        $weeklyStart = $start->copy()->startOfWeek();
        $weeklyEnd = $end->copy()->endOfWeek();
        $labels = [];
        $seriesViews = [];
        $seriesUnique = [];
        for ($cursor = $weeklyStart->copy(); $cursor <= $weeklyEnd; $cursor->addWeek()) {
            $weekStart = $cursor->copy()->startOfWeek();
            $weekEnd = $cursor->copy()->endOfWeek();
            $rows = PostView::query()
                ->join('posts', 'posts.id', '=', 'post_views.post_id')
                ->where('posts.author_id', $authorId)
                ->whereBetween('post_views.viewed_at', [$weekStart, $weekEnd])
                ->get(['post_views.visitor_hash']);

            $labels[] = $weekStart->translatedFormat('d M');
            $seriesViews[] = $rows->count();
            $seriesUnique[] = $rows->whereNotNull('visitor_hash')->pluck('visitor_hash')->unique()->count();
        }

        return [$labels, $seriesViews, $seriesUnique];
    }

    private function resolveTrendRange(Request $request): array
    {
        $validated = $request->validate([
            'trend_from' => ['nullable', 'date'],
            'trend_to' => ['nullable', 'date'],
        ]);

        $to = isset($validated['trend_to']) ? Carbon::parse($validated['trend_to'])->endOfDay() : now()->endOfDay();
        $from = isset($validated['trend_from']) ? Carbon::parse($validated['trend_from'])->startOfDay() : $to->copy()->subDays(29)->startOfDay();

        if ($from->gt($to)) {
            [$from, $to] = [$to->copy()->startOfDay(), $from->copy()->endOfDay()];
        }

        if ($from->diffInDays($to) > 180) {
            $from = $to->copy()->subDays(180)->startOfDay();
        }

        return [$from, $to];
    }

    private function makeUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title);
        $slug = $base;
        $counter = 1;

        while (
            Post::query()
                ->when($ignoreId, fn ($query) => $query->whereKeyNot($ignoreId))
                ->where('slug', $slug)
                ->exists()
        ) {
            $slug = $base . '-' . $counter++;
        }

        return $slug;
    }
}
