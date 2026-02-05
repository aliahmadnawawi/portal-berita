<?php

namespace App\Services\Admin;

use App\Models\SiteSetting;
use App\Models\Tag;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AdminSettingsService
{
    public function seoSettings(): array
    {
        $settings = SiteSetting::allAsMap();

        return [
            'seo_site_name' => $settings['seo_site_name'] ?? config('app.name', 'Sebelas'),
            'seo_default_title' => $settings['seo_default_title'] ?? 'Sebelas',
            'seo_default_description' => $settings['seo_default_description'] ?? 'Sebelas: berita cepat, ringan, dan informatif.',
            'seo_default_og_image' => $settings['seo_default_og_image'] ?? null,
            'seo_google_site_verification' => $settings['seo_google_site_verification'] ?? null,
            'seo_bing_site_verification' => $settings['seo_bing_site_verification'] ?? null,
            'seo_yandex_site_verification' => $settings['seo_yandex_site_verification'] ?? null,
            'seo_robots_txt' => $settings['seo_robots_txt'] ?? null,
            'org_name' => $settings['org_name'] ?? ($settings['seo_site_name'] ?? config('app.name', 'Sebelas')),
            'org_logo' => $settings['org_logo'] ?? null,
            'social_instagram_url' => $settings['social_instagram_url'] ?? 'https://www.instagram.com/',
            'social_facebook_url' => $settings['social_facebook_url'] ?? 'https://www.facebook.com/',
            'social_tiktok_url' => $settings['social_tiktok_url'] ?? 'https://www.tiktok.com/',
            'social_youtube_url' => $settings['social_youtube_url'] ?? 'https://www.youtube.com/',
            'social_whatsapp_url' => $settings['social_whatsapp_url'] ?? 'https://www.whatsapp.com/',
            'social_x_url' => $settings['social_x_url'] ?? 'https://x.com/',
            'rss_title' => $settings['rss_title'] ?? (($settings['seo_site_name'] ?? config('app.name', 'Sebelas')) . ' - News'),
            'rss_description' => $settings['rss_description'] ?? ($settings['seo_default_description'] ?? 'Feed berita terbaru'),
            'rss_language' => $settings['rss_language'] ?? 'id',
            'rss_copyright' => $settings['rss_copyright'] ?? null,
            'rss_managing_editor' => $settings['rss_managing_editor'] ?? null,
            'rss_web_master' => $settings['rss_web_master'] ?? null,
        ];
    }

    public function updateSeoSettings(array $data): void
    {
        SiteSetting::updateMany($data);
    }

    public function adsSettings(): array
    {
        return SiteSetting::allAsMap();
    }

    public function updateAdsSettings(array $data): void
    {
        SiteSetting::updateMany($data);
    }

    public function taxonomySettings(): array
    {
        return [
            'channels' => DB::table('categories')->orderBy('name')->get(),
            'topics' => Tag::query()->orderBy('name')->get(),
        ];
    }

    public function storeChannel(array $data): void
    {
        DB::table('categories')->insert([
            'name' => $data['name'],
            'slug' => $data['slug'] ?: Str::slug($data['name']),
            'description' => $data['description'] ?? null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function storeTopic(array $data): void
    {
        Tag::query()->create([
            'name' => $data['name'],
            'slug' => $data['slug'] ?: Str::slug($data['name']),
        ]);
    }
}
