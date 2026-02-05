<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MediaItem;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminMediaController extends Controller
{
    public function index(): View
    {
        $disk = Storage::disk('public');
        $query = trim((string) request()->query('q', ''));
        $paths = collect($disk->allFiles('media'))
            ->when($query !== '', function ($items) use ($query) {
                return $items->filter(fn ($path) => Str::contains(Str::lower($path), Str::lower($query)));
            })
            ->values();
        $items = MediaItem::query()
            ->whereIn('path', $paths->all())
            ->get()
            ->keyBy('path');

        $files = $paths
            ->map(function (string $path) use ($disk) {
                $absolute = $disk->path($path);
                return (object) [
                    'path' => $path,
                    'url' => $disk->url($path),
                    'name' => basename($path),
                    'size' => file_exists($absolute) ? filesize($absolute) : null,
                    'modified_at' => file_exists($absolute) ? filemtime($absolute) : null,
                ];
            })
            ->sortByDesc(fn ($item) => $item->modified_at ?? 0)
            ->values();

        $perPage = 30;
        $page = LengthAwarePaginator::resolveCurrentPage();
        $total = $files->count();
        $files = new LengthAwarePaginator(
            $files->slice(($page - 1) * $perPage, $perPage)->values(),
            $total,
            $perPage,
            $page,
            [
                'path' => request()->url(),
                'query' => request()->query(),
            ]
        );

        return view('admin.media.index', [
            'files' => $files,
            'items' => $items,
            'maxUploadMb' => (int) ceil((auth()->user()?->mediaUploadLimitKb() ?? 51200) / 1024),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $maxUploadKb = $request->user()?->mediaUploadLimitKb() ?? 51200;
        $validated = $request->validate([
            'file' => ['required', 'file', 'max:' . $maxUploadKb],
            'alt_text' => ['nullable', 'string', 'max:200'],
            'caption' => ['nullable', 'string', 'max:255'],
            'source' => ['nullable', 'string', 'max:160'],
            'source_url' => ['nullable', 'url:http,https', 'max:255'],
        ]);

        /** @var UploadedFile $file */
        $file = $validated['file'];
        $directory = 'media/' . now()->format('Y/m');
        $disk = Storage::disk('public');
        $mime = $file->getMimeType() ?? '';

        if (Str::startsWith($mime, 'image/') && !Str::endsWith($mime, 'svg+xml')) {
            $storedPath = $this->storeOptimizedImage($file, $directory);
        } else {
            $storedPath = $file->store($directory, 'public');
        }

        if ($storedPath) {
            $absolute = $disk->path($storedPath);
            $size = file_exists($absolute) ? filesize($absolute) : null;
            $mimeType = $mime ?: (file_exists($absolute) ? mime_content_type($absolute) : null);
            $width = null;
            $height = null;
            if ($mimeType && Str::startsWith($mimeType, 'image/')) {
                $info = @getimagesize($absolute);
                if ($info) {
                    $width = $info[0] ?? null;
                    $height = $info[1] ?? null;
                }
            }

            MediaItem::query()->updateOrCreate(
                ['path' => $storedPath],
                [
                    'mime_type' => $mimeType,
                    'size' => $size,
                    'width' => $width,
                    'height' => $height,
                    'alt_text' => $validated['alt_text'] ?? $this->generateAltFromPath($storedPath),
                    'caption' => $validated['caption'] ?? null,
                    'source' => $validated['source'] ?? null,
                    'source_url' => $validated['source_url'] ?? null,
                ]
            );
        }

        return back()->with('success', $storedPath ? 'Media berhasil diunggah.' : 'Upload gagal.');
    }

    public function bulkDestroy(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'paths' => ['required', 'array'],
            'paths.*' => ['string'],
        ]);

        $paths = collect($validated['paths'])
            ->map(fn ($path) => str_replace('\\', '/', $path))
            ->filter(fn ($path) => Str::startsWith($path, 'media/'))
            ->unique()
            ->values();

        if ($paths->isEmpty()) {
            return back()->with('error', 'Tidak ada media yang dipilih.');
        }

        Storage::disk('public')->delete($paths->all());
        MediaItem::query()->whereIn('path', $paths->all())->delete();

        return back()->with('success', 'Media terpilih berhasil dihapus.');
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'id' => ['required', 'integer'],
            'alt_text' => ['nullable', 'string', 'max:200'],
            'caption' => ['nullable', 'string', 'max:255'],
            'source' => ['nullable', 'string', 'max:160'],
            'source_url' => ['nullable', 'url:http,https', 'max:255'],
        ]);

        $item = MediaItem::query()->find($validated['id']);
        if (!$item) {
            return back()->with('error', 'Media tidak ditemukan.');
        }

        $item->update([
            'alt_text' => $validated['alt_text'] ?? null,
            'caption' => $validated['caption'] ?? null,
            'source' => $validated['source'] ?? null,
            'source_url' => $validated['source_url'] ?? null,
        ]);

        return back()->with('success', 'Metadata media diperbarui.');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'path' => ['required', 'string'],
        ]);

        $path = str_replace('\\', '/', $data['path']);
        if (!Str::startsWith($path, 'media/')) {
            return back()->with('error', 'Path tidak valid.');
        }

        Storage::disk('public')->delete($path);
        MediaItem::query()->where('path', $path)->delete();

        return back()->with('success', 'Media berhasil dihapus.');
    }

    private function storeOptimizedImage(UploadedFile $file, string $directory): ?string
    {
        $disk = Storage::disk('public');
        $absoluteDir = $disk->path($directory);
        if (!is_dir($absoluteDir)) {
            mkdir($absoluteDir, 0775, true);
        }

        $name = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME));
        if ($name === '') {
            $name = 'image';
        }
        $targetName = $name . '-' . now()->format('YmdHis') . '-' . Str::lower(Str::random(6)) . '.webp';
        $targetPath = $absoluteDir . DIRECTORY_SEPARATOR . $targetName;

        $this->optimizeRasterImage($file->getRealPath(), $targetPath);

        if (!file_exists($targetPath)) {
            $file->move($absoluteDir, $targetName);
        }

        return $directory . '/' . $targetName;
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

    private function generateAltFromPath(string $path): ?string
    {
        $name = pathinfo($path, PATHINFO_FILENAME);
        $name = str_replace(['-', '_'], ' ', $name);
        $name = trim(preg_replace('/\s+/', ' ', $name) ?? '');
        return $name !== '' ? Str::limit($name, 200, '') : null;
    }
}
