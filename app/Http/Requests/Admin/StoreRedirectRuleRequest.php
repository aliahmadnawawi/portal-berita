<?php

namespace App\Http\Requests\Admin;

use Illuminate\Validation\Rule;

class StoreRedirectRuleRequest extends AdminRequest
{
    public function rules(): array
    {
        return [
            'source_path' => ['required', 'string', 'max:255', 'regex:/^\/.+$/', 'unique:redirect_rules,source_path'],
            'target_url' => ['required', 'url', 'max:500'],
            'http_code' => ['required', Rule::in([301, 302, 307, 308])],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_active' => $this->boolean('is_active'),
        ]);
    }
}
