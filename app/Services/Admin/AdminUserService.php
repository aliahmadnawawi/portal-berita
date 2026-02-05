<?php

namespace App\Services\Admin;

use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;

class AdminUserService
{
    public function paginatedUsers(Request $request): LengthAwarePaginator
    {
        $query = trim((string) $request->query('q', ''));
        $role = (string) $request->query('role', '');

        return User::query()
            ->when(in_array($role, User::ROLES, true), fn ($builder) => $builder->where('role', $role))
            ->when($query !== '', function ($builder) use ($query) {
                $builder->where(function ($nested) use ($query) {
                    $nested->where('name', 'like', "%{$query}%")
                        ->orWhere('username', 'like', "%{$query}%")
                        ->orWhere('email', 'like', "%{$query}%");
                });
            })
            ->latest('updated_at')
            ->paginate(20)
            ->withQueryString();
    }

    public function updateRole(User $user, array $payload): void
    {
        $role = $payload['role'];
        $attributes = [
            'role' => $role,
            'is_verified' => (bool) ($payload['is_verified'] ?? $user->is_verified),
        ];

        if (in_array($role, [User::ROLE_AUTHOR, User::ROLE_CONTRIBUTOR], true)) {
            $attributes['author_status'] = $payload['author_status'] ?? $user->author_status ?? 'pending';
        } else {
            $attributes['author_status'] = 'approved';
        }

        $user->update($attributes);
    }
}
