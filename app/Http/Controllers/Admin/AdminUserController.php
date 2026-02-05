<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateUserRoleRequest;
use App\Models\User;
use App\Services\Admin\AdminUserService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AdminUserController extends Controller
{
    public function __construct(private readonly AdminUserService $userService)
    {
    }

    public function index(Request $request): View
    {
        return view('admin.users.index', [
            'users' => $this->userService->paginatedUsers($request),
            'filters' => [
                'q' => (string) $request->query('q', ''),
                'role' => (string) $request->query('role', ''),
            ],
        ]);
    }

    public function updateRole(UpdateUserRoleRequest $request, User $user): RedirectResponse
    {
        $this->userService->updateRole($user, $request->validated());

        return back()->with('success', 'Role pengguna berhasil diperbarui.');
    }
}
