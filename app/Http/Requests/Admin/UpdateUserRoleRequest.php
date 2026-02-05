<?php

namespace App\Http\Requests\Admin;

use App\Models\User;
use Illuminate\Validation\Rule;

class UpdateUserRoleRequest extends AdminRequest
{
    public function rules(): array
    {
        return [
            'role' => ['required', Rule::in(User::ROLES)],
            'author_status' => ['nullable', Rule::in(['pending', 'approved', 'rejected'])],
            'is_verified' => ['nullable', 'boolean'],
        ];
    }
}
