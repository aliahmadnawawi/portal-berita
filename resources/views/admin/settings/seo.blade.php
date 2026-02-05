@php
    $seoTitle = 'Pengaturan SEO & Sosial';
@endphp

@extends('layouts.app')

@section('content')
    @include('admin.partials.nav')

    <x-admin.card-section
        badge="SEO"
        title="SEO, Schema, Robots, dan Social Link"
        subtitle="Atur metadata global agar share di sosial media rapi dan siap index."
    />

    <section class="section">
        <x-admin.form class="card admin-form" :action="route('admin.settings.seo.update')" method="PATCH">
            <div class="admin-page-grid" style="--admin-grid-cols:2;">
                <x-admin.field label="Site Name" for="seo_site_name">
                    <input id="seo_site_name" type="text" name="seo_site_name" value="{{ $settings['seo_site_name'] ?? '' }}">
                </x-admin.field>
                <x-admin.field label="Default Title" for="seo_default_title">
                    <input id="seo_default_title" type="text" name="seo_default_title" value="{{ $settings['seo_default_title'] ?? '' }}">
                </x-admin.field>
            </div>

            <x-admin.field label="Default Description" for="seo_default_description">
                <textarea id="seo_default_description" name="seo_default_description" rows="2">{{ $settings['seo_default_description'] ?? '' }}</textarea>
            </x-admin.field>

            <x-admin.field label="Default OG Image URL" for="seo_default_og_image">
                <input id="seo_default_og_image" type="url" name="seo_default_og_image" value="{{ $settings['seo_default_og_image'] ?? '' }}">
            </x-admin.field>

            <div class="admin-page-grid" style="--admin-grid-cols:3;">
                <x-admin.field label="Google Verification" for="seo_google_site_verification">
                    <input id="seo_google_site_verification" type="text" name="seo_google_site_verification" value="{{ $settings['seo_google_site_verification'] ?? '' }}">
                </x-admin.field>
                <x-admin.field label="Bing Verification" for="seo_bing_site_verification">
                    <input id="seo_bing_site_verification" type="text" name="seo_bing_site_verification" value="{{ $settings['seo_bing_site_verification'] ?? '' }}">
                </x-admin.field>
                <x-admin.field label="Yandex Verification" for="seo_yandex_site_verification">
                    <input id="seo_yandex_site_verification" type="text" name="seo_yandex_site_verification" value="{{ $settings['seo_yandex_site_verification'] ?? '' }}">
                </x-admin.field>
            </div>

            <div class="admin-page-grid" style="--admin-grid-cols:2;">
                <x-admin.field label="Organization Name" for="org_name">
                    <input id="org_name" type="text" name="org_name" value="{{ $settings['org_name'] ?? '' }}">
                </x-admin.field>
                <x-admin.field label="Organization Logo URL" for="org_logo">
                    <input id="org_logo" type="url" name="org_logo" value="{{ $settings['org_logo'] ?? '' }}">
                </x-admin.field>
            </div>

            <h3 style="margin:0;">Link Sosial Media</h3>
            <div class="admin-page-grid" style="--admin-grid-cols:3;">
                <x-admin.field label="Instagram"><input type="url" name="social_instagram_url" value="{{ $settings['social_instagram_url'] ?? '' }}"></x-admin.field>
                <x-admin.field label="Facebook"><input type="url" name="social_facebook_url" value="{{ $settings['social_facebook_url'] ?? '' }}"></x-admin.field>
                <x-admin.field label="Tiktok"><input type="url" name="social_tiktok_url" value="{{ $settings['social_tiktok_url'] ?? '' }}"></x-admin.field>
                <x-admin.field label="Youtube"><input type="url" name="social_youtube_url" value="{{ $settings['social_youtube_url'] ?? '' }}"></x-admin.field>
                <x-admin.field label="Whatsapp"><input type="url" name="social_whatsapp_url" value="{{ $settings['social_whatsapp_url'] ?? '' }}"></x-admin.field>
                <x-admin.field label="X"><input type="url" name="social_x_url" value="{{ $settings['social_x_url'] ?? '' }}"></x-admin.field>
            </div>

            <h3 style="margin:0;">RSS Feed (Publisher Center)</h3>
            <div class="admin-page-grid" style="--admin-grid-cols:2;">
                <x-admin.field label="RSS Title"><input type="text" name="rss_title" value="{{ $settings['rss_title'] ?? '' }}"></x-admin.field>
                <x-admin.field label="RSS Language"><input type="text" name="rss_language" value="{{ $settings['rss_language'] ?? 'id' }}"></x-admin.field>
                <x-admin.field label="Managing Editor"><input type="text" name="rss_managing_editor" value="{{ $settings['rss_managing_editor'] ?? '' }}"></x-admin.field>
                <x-admin.field label="Web Master"><input type="text" name="rss_web_master" value="{{ $settings['rss_web_master'] ?? '' }}"></x-admin.field>
            </div>
            <x-admin.field label="RSS Description">
                <textarea name="rss_description" rows="2">{{ $settings['rss_description'] ?? '' }}</textarea>
            </x-admin.field>
            <x-admin.field label="RSS Copyright">
                <input type="text" name="rss_copyright" value="{{ $settings['rss_copyright'] ?? '' }}">
            </x-admin.field>

            <x-admin.field label="robots.txt (opsional, override default)" for="seo_robots_txt">
                <textarea id="seo_robots_txt" name="seo_robots_txt" rows="6">{{ $settings['seo_robots_txt'] ?? '' }}</textarea>
                <small class="admin-form-help">Kosongkan untuk memakai robots default.</small>
            </x-admin.field>

            <x-admin.action-bar sticky class="admin-mobile-sticky-actions">
                <button class="btn" type="submit">Simpan Pengaturan SEO</button>
            </x-admin.action-bar>
        </x-admin.form>
    </section>
@endsection
