<?php

namespace App\Http\Requests\Admin;

use App\Models\Post;
use Illuminate\Validation\Rule;

class AdminUpdatePostRequest extends AdminOrEditorRequest
{
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:170'],
            'excerpt' => ['required', 'string', 'max:300'],
            'content' => ['required', 'string'],
            'category_id' => ['required', Rule::exists('categories', 'id')],
            'seo_title' => ['nullable', 'string', 'max:170'],
            'seo_description' => ['nullable', 'string', 'max:170'],
            'status' => ['required', Rule::in(Post::STATUSES)],
            'published_at' => ['nullable', 'date'],
            'cover_image' => ['nullable', 'file', 'image', 'mimetypes:image/jpeg,image/png,image/webp,image/svg+xml', 'mimes:jpg,jpeg,png,webp,svg', 'max:4096'],
            'image_caption' => ['nullable', 'string', 'max:170'],
            'image_source' => ['nullable', 'string', 'max:120'],
            'image_source_url' => ['nullable', 'url:http,https', 'max:255'],
            'tags' => ['nullable', 'array'],
            'tags.*' => [Rule::exists('tags', 'id')],
        ];
    }
}
