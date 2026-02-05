<?php

namespace App\Http\Requests\Admin;

class UpdateSeoSettingsRequest extends AdminRequest
{
    public function rules(): array
    {
        return [
            'seo_site_name' => ['nullable', 'string', 'max:120'],
            'seo_default_title' => ['nullable', 'string', 'max:160'],
            'seo_default_description' => ['nullable', 'string', 'max:300'],
            'seo_default_og_image' => ['nullable', 'url', 'max:500'],
            'seo_google_site_verification' => ['nullable', 'string', 'max:255'],
            'seo_bing_site_verification' => ['nullable', 'string', 'max:255'],
            'seo_yandex_site_verification' => ['nullable', 'string', 'max:255'],
            'seo_robots_txt' => ['nullable', 'string'],
            'org_name' => ['nullable', 'string', 'max:120'],
            'org_logo' => ['nullable', 'url', 'max:500'],
            'social_instagram_url' => ['nullable', 'url', 'max:500'],
            'social_facebook_url' => ['nullable', 'url', 'max:500'],
            'social_tiktok_url' => ['nullable', 'url', 'max:500'],
            'social_youtube_url' => ['nullable', 'url', 'max:500'],
            'social_whatsapp_url' => ['nullable', 'url', 'max:500'],
            'social_x_url' => ['nullable', 'url', 'max:500'],
            'rss_title' => ['nullable', 'string', 'max:160'],
            'rss_description' => ['nullable', 'string', 'max:300'],
            'rss_language' => ['nullable', 'string', 'max:12'],
            'rss_copyright' => ['nullable', 'string', 'max:255'],
            'rss_managing_editor' => ['nullable', 'string', 'max:255'],
            'rss_web_master' => ['nullable', 'string', 'max:255'],
        ];
    }
}
