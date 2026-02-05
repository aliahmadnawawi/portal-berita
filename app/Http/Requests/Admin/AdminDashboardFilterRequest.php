<?php

namespace App\Http\Requests\Admin;

use App\Models\Post;
use Illuminate\Validation\Rule;

class AdminDashboardFilterRequest extends AdminRequest
{
    public function rules(): array
    {
        return [
            'q' => ['nullable', 'string', 'max:120'],
            'author_status' => ['nullable', Rule::in(['pending', 'approved', 'rejected'])],
            'post_status' => ['nullable', Rule::in(Post::STATUSES)],
            'filter_author_id' => ['nullable', 'integer', 'exists:users,id'],
            'filter_category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'trend_from' => ['nullable', 'date'],
            'trend_to' => ['nullable', 'date'],
        ];
    }
}
