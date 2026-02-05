<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AdminUpdatePostRequest;
use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use App\Models\User;
use App\Services\Admin\AdminContentService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminContentController extends Controller
{
    public function __construct(private readonly AdminContentService $contentService)
    {
    }

    public function index(Request $request): View
    {
        return view('admin.content.index', [
            'posts' => $this->contentService->paginatedPosts($request),
            'trashedCount' => Post::query()->onlyTrashed()->count(),
            'authors' => User::query()->whereIn('role', User::WRITER_ROLES)->orderBy('name')->get(['id', 'name']),
            'categories' => Category::query()->orderBy('name')->get(['id', 'name']),
            'filters' => [
                'q' => (string) $request->query('q', ''),
                'status' => (string) $request->query('status', ''),
                'author_id' => (string) $request->query('author_id', ''),
                'category_id' => (string) $request->query('category_id', ''),
                'trashed' => (string) $request->query('trashed', ''),
            ],
        ]);
    }

    public function edit(Post $post): View
    {
        return view('admin.content.edit', [
            'post' => $post->load(['author', 'category', 'tags']),
            'categories' => Category::query()->orderBy('name')->get(['id', 'name']),
            'tags' => Tag::query()->orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function update(AdminUpdatePostRequest $request, Post $post): RedirectResponse
    {
        $this->contentService->updatePost($post, $request->validated(), $request->file('cover_image'));

        return redirect()
            ->route('admin.content.index')
            ->with('success', 'Artikel berhasil diperbarui.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        $this->contentService->delete($post);

        return back()->with('success', 'Artikel dipindahkan ke arsip (trash).');
    }

    public function restore(int $postId): RedirectResponse
    {
        $restored = $this->contentService->restore($postId);

        return back()->with(
            $restored ? 'success' : 'error',
            $restored ? 'Artikel berhasil dipulihkan.' : 'Artikel tidak ditemukan di trash.'
        );
    }

    public function forceDestroy(int $postId): RedirectResponse
    {
        abort_unless(auth()->user()?->isAdmin(), Response::HTTP_FORBIDDEN);

        $deleted = $this->contentService->forceDelete($postId);

        return back()->with(
            $deleted ? 'success' : 'error',
            $deleted ? 'Artikel dihapus permanen.' : 'Artikel tidak ditemukan.'
        );
    }

    public function emptyTrash(): RedirectResponse
    {
        abort_unless(auth()->user()?->isAdmin(), Response::HTTP_FORBIDDEN);

        $deletedCount = $this->contentService->emptyTrash();

        return back()->with(
            'success',
            $deletedCount > 0
                ? "Trash berhasil dikosongkan ({$deletedCount} artikel)."
                : 'Trash sudah kosong.'
        );
    }
}
