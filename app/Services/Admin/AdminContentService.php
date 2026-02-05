<?php

namespace App\Services\Admin;

use App\Models\Post;
use App\Models\Tag;
use App\Support\ContentCache;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminContentService
{
    public function paginatedPosts(Request $request): LengthAwarePaginator
    {
        $search = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', '');
        $authorId = $request->query('author_id');
        $categoryId = $request->query('category_id');
        $trashed = (string) $request->query('trashed', '');

        return Post::query()
            ->with(['author', 'category', 'tags'])
            ->when($trashed === 'only', fn ($query) => $query->onlyTrashed())
            ->when($trashed === 'with', fn ($query) => $query->withTrashed())
            ->when(in_array($status, Post::STATUSES, true), fn ($query) => $query->where('status', $status))
            ->when(is_numeric($authorId), fn ($query) => $query->where('author_id', (int) $authorId))
            ->when(is_numeric($categoryId), fn ($query) => $query->where('category_id', (int) $categoryId))
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($nested) use ($search) {
                    $nested->where('title', 'like', "%{$search}%")
                        ->orWhere('excerpt', 'like', "%{$search}%")
                        ->orWhereHas('author', fn ($authorQuery) => $authorQuery->where('name', 'like', "%{$search}%"));
                });
            })
            ->latest('updated_at')
            ->paginate(20)
            ->withQueryString();
    }

    public function updatePost(Post $post, array $data, ?UploadedFile $coverImage = null): void
    {
        $data['slug'] = $this->makeUniqueSlug((string) $data['title'], $post->id);

        if ($data['status'] === Post::STATUS_PUBLISHED) {
            $data['published_at'] = $data['published_at'] ?? ($post->published_at ?: now());
        } elseif ($data['status'] === Post::STATUS_SCHEDULED) {
            $data['published_at'] = $data['published_at'] ?? now()->addHour();
        } elseif ($data['status'] === Post::STATUS_ARCHIVED) {
            $data['published_at'] = $post->published_at;
        } else {
            $data['published_at'] = null;
        }

        if ($coverImage) {
            if ($post->cover_image) {
                Storage::disk('public')->delete($post->cover_image);
            }
            if ($post->og_image && $post->og_image !== $post->cover_image) {
                Storage::disk('public')->delete($post->og_image);
            }

            $cover = $this->storeCoverImage($coverImage, (string) $data['title']);
            $data['cover_image'] = $cover['cover_image'];
            $data['og_image'] = $cover['og_image'];
        }

        $post->update([
            'title' => $data['title'],
            'slug' => $data['slug'],
            'excerpt' => $data['excerpt'],
            'content' => $data['content'],
            'category_id' => $data['category_id'],
            'seo_title' => $data['seo_title'] ?? null,
            'seo_description' => $data['seo_description'] ?? null,
            'status' => $data['status'],
            'published_at' => $data['published_at'],
            'image_caption' => $data['image_caption'] ?? null,
            'image_source' => $data['image_source'] ?? null,
            'image_source_url' => $data['image_source_url'] ?? null,
            'cover_image' => $data['cover_image'] ?? $post->cover_image,
            'og_image' => $data['og_image'] ?? $post->og_image,
        ]);

        $tagIds = collect($data['tags'] ?? [])->filter(fn ($id) => is_numeric($id))->map(fn ($id) => (int) $id)->unique();
        $knownTagIds = Tag::query()->whereIn('id', $tagIds)->pluck('id');
        $post->tags()->sync($knownTagIds->all());

        ContentCache::bust();
    }

    public function delete(Post $post): void
    {
        $post->delete();
        ContentCache::bust();
    }

    public function restore(int $postId): bool
    {
        $post = Post::query()->onlyTrashed()->find($postId);
        if (!$post) {
            return false;
        }

        $post->restore();
        ContentCache::bust();

        return true;
    }

    public function forceDelete(int $postId): bool
    {
        $post = Post::query()->withTrashed()->find($postId);
        if (!$post) {
            return false;
        }

        $post->forceDelete();
        ContentCache::bust();

        return true;
    }

    public function emptyTrash(): int
    {
        $trashedPosts = Post::query()->onlyTrashed()->get();
        $count = $trashedPosts->count();

        if ($count === 0) {
            return 0;
        }

        $trashedPosts->each->forceDelete();
        ContentCache::bust();

        return $count;
    }

    private function makeUniqueSlug(string $title, int $ignoreId): string
    {
        $base = Str::slug($title);
        if ($base === '') {
            $base = 'post';
        }

        $slug = $base;
        $counter = 1;
        while (
            Post::query()
                ->withTrashed()
                ->where('slug', $slug)
                ->whereKeyNot($ignoreId)
                ->exists()
        ) {
            $slug = $base . '-' . $counter++;
        }

        return $slug;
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
}
