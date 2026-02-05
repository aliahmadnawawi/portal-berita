<?php

namespace App\Services\Admin;

use App\Models\Post;
use App\Models\User;
use App\Support\ContentCache;

class AdminModerationService
{
    public function approveAuthor(User $user): void
    {
        abort_unless(in_array($user->role, [User::ROLE_AUTHOR, User::ROLE_CONTRIBUTOR], true), 404);
        $user->update(['author_status' => 'approved']);
    }

    public function rejectAuthor(User $user): void
    {
        abort_unless(in_array($user->role, [User::ROLE_AUTHOR, User::ROLE_CONTRIBUTOR], true), 404);
        $user->update(['author_status' => 'rejected']);
    }

    public function verifyAuthor(User $user): void
    {
        abort_unless(in_array($user->role, [User::ROLE_AUTHOR, User::ROLE_CONTRIBUTOR], true), 404);
        $user->update(['is_verified' => true]);
    }

    public function unverifyAuthor(User $user): void
    {
        abort_unless(in_array($user->role, [User::ROLE_AUTHOR, User::ROLE_CONTRIBUTOR], true), 404);
        $user->update(['is_verified' => false]);
    }

    public function publishPost(Post $post): void
    {
        $post->update([
            'status' => Post::STATUS_PUBLISHED,
            'published_at' => now(),
        ]);
        ContentCache::bust();
    }

    public function rejectPost(Post $post, ?string $reason = null): void
    {
        unset($reason);

        $post->update([
            'status' => Post::STATUS_REJECTED,
        ]);
        ContentCache::bust();
    }
}
