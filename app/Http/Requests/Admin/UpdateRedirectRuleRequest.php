<?php

namespace App\Http\Requests\Admin;

use Illuminate\Validation\Rule;

class UpdateRedirectRuleRequest extends AdminRequest
{
    public function rules(): array
    {
        $ruleId = $this->route('rule')?->id;

        return [
            'source_path' => ['required', 'string', 'max:255', 'regex:/^\/.+$/', Rule::unique('redirect_rules', 'source_path')->ignore($ruleId)],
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
