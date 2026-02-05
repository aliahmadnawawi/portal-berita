<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

abstract class AdminOrEditorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdminOrEditor();
    }
}
