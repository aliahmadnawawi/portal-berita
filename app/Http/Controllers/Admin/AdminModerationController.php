<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\RejectPostRequest;
use App\Models\Post;
use App\Models\User;
use App\Services\Admin\AdminModerationService;
use Illuminate\Http\RedirectResponse;

class AdminModerationController extends Controller
{
    public function __construct(private readonly AdminModerationService $moderationService)
    {
    }

    public function approveAuthor(User $user): RedirectResponse
    {
        $this->moderationService->approveAuthor($user);

        return back()->with('success', "Penulis {$user->name} disetujui.");
    }

    public function rejectAuthor(User $user): RedirectResponse
    {
        $this->moderationService->rejectAuthor($user);

        return back()->with('success', "Penulis {$user->name} ditolak.");
    }

    public function verifyAuthor(User $user): RedirectResponse
    {
        $this->moderationService->verifyAuthor($user);

        return back()->with('success', "Akun {$user->name} ditandai sebagai resmi.");
    }

    public function unverifyAuthor(User $user): RedirectResponse
    {
        $this->moderationService->unverifyAuthor($user);

        return back()->with('success', "Tanda resmi {$user->name} dicabut.");
    }

    public function publishPost(Post $post): RedirectResponse
    {
        $this->moderationService->publishPost($post);

        return back()->with('success', 'Artikel dipublikasikan.');
    }

    public function rejectPost(Post $post, RejectPostRequest $request): RedirectResponse
    {
        $this->moderationService->rejectPost($post, $request->validated('reason'));

        return back()->with('success', 'Artikel ditolak.');
    }
}

