<?php

namespace App\Http\Requests\Admin;

class RejectPostRequest extends AdminRequest
{
    public function rules(): array
    {
        return [
            'reason' => ['nullable', 'string', 'max:170'],
        ];
    }
}
