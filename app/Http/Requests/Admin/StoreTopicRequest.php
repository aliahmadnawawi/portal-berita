<?php

namespace App\Http\Requests\Admin;

class StoreTopicRequest extends AdminRequest
{
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100', 'unique:tags,name'],
            'slug' => ['nullable', 'string', 'max:120', 'unique:tags,slug'],
        ];
    }
}
