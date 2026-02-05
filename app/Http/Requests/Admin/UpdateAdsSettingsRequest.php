<?php

namespace App\Http\Requests\Admin;

class UpdateAdsSettingsRequest extends AdminRequest
{
    public function rules(): array
    {
        return [
            'adsense_publisher_id' => ['nullable', 'string', 'max:100'],
            'adsense_script' => ['nullable', 'string'],
            'banner_top_html' => ['nullable', 'string'],
            'banner_inline_html' => ['nullable', 'string'],
            'banner_footer_html' => ['nullable', 'string'],
        ];
    }
}
