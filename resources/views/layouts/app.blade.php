<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @php
        $siteName = trim((string) ($siteSettings['seo_site_name'] ?? config('app.name', 'Sebelas')));
        $siteName = $siteName !== '' ? $siteName : 'Sebelas';
        $defaultSeoTitle = trim((string) ($siteSettings['seo_default_title'] ?? $siteName));
        $defaultSeoTitle = $defaultSeoTitle !== '' ? $defaultSeoTitle : $siteName;
        $defaultSeoDescription = trim((string) ($siteSettings['seo_default_description'] ?? 'Sebelas: berita cepat, ringan, dan informatif.'));
        $defaultSeoDescription = $defaultSeoDescription !== '' ? $defaultSeoDescription : 'Sebelas: berita cepat, ringan, dan informatif.';
        $metaTitle = $seoTitle ?? $defaultSeoTitle;
        $metaDescription = $seoDescription ?? $defaultSeoDescription;
        $metaCanonical = $canonicalUrl ?? url()->current();
        $defaultOgImage = $siteSettings['seo_default_og_image'] ?? asset('assets/branding/logo-sebelas.png');
        $metaOgImage = $ogImage ?? $defaultOgImage;
        $googleVerification = $siteSettings['seo_google_site_verification'] ?? env('GOOGLE_SITE_VERIFICATION');
        $bingVerification = $siteSettings['seo_bing_site_verification'] ?? env('BING_SITE_VERIFICATION');
        $yandexVerification = $siteSettings['seo_yandex_site_verification'] ?? env('YANDEX_SITE_VERIFICATION');
        $socialLinks = [
            'instagram' => $siteSettings['social_instagram_url'] ?? 'https://www.instagram.com/',
            'facebook' => $siteSettings['social_facebook_url'] ?? 'https://www.facebook.com/',
            'tiktok' => $siteSettings['social_tiktok_url'] ?? 'https://www.tiktok.com/',
            'youtube' => $siteSettings['social_youtube_url'] ?? 'https://www.youtube.com/',
            'whatsapp' => $siteSettings['social_whatsapp_url'] ?? 'https://www.whatsapp.com/',
            'x' => $siteSettings['social_x_url'] ?? 'https://x.com/',
        ];
        $orgSameAs = collect($socialLinks)->filter()->values()->all();
        $organizationJsonLd = [
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            'name' => $siteSettings['org_name'] ?? $siteName,
            'url' => url('/'),
            'logo' => $siteSettings['org_logo'] ?? $defaultOgImage,
            'sameAs' => $orgSameAs,
        ];
    @endphp
    <title>{{ $metaTitle }}</title>
    <meta name="description" content="{{ $metaDescription }}">
    <meta name="robots" content="index,follow,max-image-preview:large,max-snippet:-1,max-video-preview:-1">
    <link rel="canonical" href="{{ $metaCanonical }}">

    @if(config('app.env') !== 'local')
        @if(!empty($googleVerification))<meta name="google-site-verification" content="{{ $googleVerification }}">@endif
        @if(!empty($bingVerification))<meta name="msvalidate.01" content="{{ $bingVerification }}">@endif
        @if(!empty($yandexVerification))<meta name="yandex-verification" content="{{ $yandexVerification }}">@endif
    @endif

    <meta property="og:type" content="{{ $ogType ?? 'website' }}">
    <meta property="og:title" content="{{ $metaTitle }}">
    <meta property="og:description" content="{{ $metaDescription }}">
    <meta property="og:url" content="{{ $metaCanonical }}">
    <meta property="og:site_name" content="{{ $siteName }}">
    <meta property="og:image" content="{{ $metaOgImage }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $metaTitle }}">
    <meta name="twitter:description" content="{{ $metaDescription }}">
    <meta name="twitter:image" content="{{ $metaOgImage }}">
    <link rel="icon" type="image/png" href="{{ asset('assets/branding/favicon-sebelas.png') }}">
    @isset($jsonLd)<script type="application/ld+json">{!! $jsonLd !!}</script>@endisset
    <script type="application/ld+json">{!! json_encode($organizationJsonLd, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE) !!}</script>

    @if(!empty($siteSettings['adsense_script']))
        {!! $siteSettings['adsense_script'] !!}
    @elseif(!empty($siteSettings['adsense_publisher_id']))
        <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client={{ $siteSettings['adsense_publisher_id'] }}" crossorigin="anonymous"></script>
    @endif

    <style>
        :root {
            --teal: #00B8AE;
            --teal-dark: #008d86;
            --accent: #DC1641;
            --paper: #f3f7f7;
            --ink: #1b2b2a;
            --muted: #5f7574;
            --border: #d7efec;
            --surface: #ffffff;
            --bg-start: #ffffff;
            --bg-end: #f4f8f8;
            --nav-link: #2f4b49;
            --btn-ghost-border: #cde6e3;
            --btn-ghost-text: #28524f;
            --line-soft: #edf3f2;
            --input-bg: #ffffff;
            --input-border: #d8d8d8;
        }
        :root[data-theme="dark"] {
            --paper: #0f1717;
            --ink: #e8f5f4;
            --muted: #9bb6b4;
            --border: #23413f;
            --surface: #111d1c;
            --bg-start: #0d1414;
            --bg-end: #101b1a;
            --nav-link: #d1e8e6;
            --btn-ghost-border: #315856;
            --btn-ghost-text: #d8ecea;
            --line-soft: #1f3634;
            --input-bg: #132121;
            --input-border: #345a58;
        }
        * { box-sizing: border-box; }
        html, body { margin: 0; padding: 0; }
        body { margin: 0; font-family: "Heebo", "Segoe UI", Tahoma, sans-serif; color: var(--ink); background: linear-gradient(180deg, var(--bg-start) 0%, var(--bg-end) 100%); line-height: 1.45; }
        a { color: inherit; text-decoration: none; }
        .container { max-width: 1040px; margin: 0 auto; padding: 0 20px; }
        .topbar { background: var(--surface); color: var(--ink); border-bottom: 1px solid var(--border); position: sticky; top: 0; z-index: 1100; box-shadow: 0 1px 0 rgba(0,0,0,0.03); margin-top: 0; overflow: visible; }
        .topbar-inner { min-height: auto; padding: 10px 0; display: flex; justify-content: space-between; align-items: center; gap: 14px; position: relative; }
        .brand { font-weight: 800; display: inline-flex; gap: 8px; align-items: center; color: var(--teal-dark); }
        .brand-mark { width: 140px; height: 30px; object-fit: contain; display: block; }
        .brand-mark-dark { display: none; }
        :root[data-theme="dark"] .brand-mark-light { display: none; }
        :root[data-theme="dark"] .brand-mark-dark { display: block; }
        .desktop-search { display: flex; flex: 1; max-width: 460px; }
        .desktop-search input { margin: 0; border-color: var(--input-border); background: var(--input-bg); color: var(--ink); height: 38px; }
        .desktop-actions { display: flex; gap: 12px; align-items: center; }
        .btn-ghost { border: 1px solid var(--btn-ghost-border); background: transparent; color: var(--btn-ghost-text); padding: 8px 12px; border-radius: 9px; font-size: 13px; font-weight: 600; display: inline-flex; align-items: center; }
        .btn-primary-lite { border: 1px solid var(--teal); background: var(--teal); color: #fff; padding: 8px 12px; border-radius: 9px; font-size: 13px; font-weight: 600; display: inline-flex; align-items: center; }
        .desktop-menu-row { border-top: 1px solid var(--line-soft); }
        .channel-theme .desktop-menu-row {
            background: var(--accent);
            border-top-color: transparent;
        }
        .channel-theme .desktop-menu-inner a {
            color: #fff;
        }
        .channel-theme .desktop-menu-inner a:hover {
            color: #fff;
            opacity: .92;
        }
        .channel-theme .desktop-menu-inner a.active {
            color: #fff;
            text-decoration: none;
        }
        .channel-theme .menu-more-link {
            color: #fff;
        }
        .channel-theme .menu-more-link img {
            opacity: 1;
            filter: brightness(0) invert(1);
        }
        .desktop-menu-inner { min-height: auto; padding: 5px 0; display: flex; align-items: center; gap: 13px; font-size: 15px; white-space: nowrap; overflow-x: auto; scrollbar-width: none; }
        .desktop-menu-inner::-webkit-scrollbar { display: none; }
        .desktop-menu-inner a { color: var(--nav-link); font-weight: 600; }
        .desktop-menu-inner a:hover { color: var(--teal-dark); }
        .desktop-menu-inner a.active { color: var(--accent); }
        .menu-more-link { display: inline-flex; align-items: center; gap: 6px; color: color-mix(in srgb, var(--nav-link) 78%, transparent); font-weight: 700; border: 0; background: transparent; font-size: 15px; cursor: pointer; padding: 0; }
        .menu-more-link img { width: 16px; height: 16px; opacity: .75; }
        .more-popover { display: none; position: absolute; left: 0; right: 0; top: 100%; z-index: 1200; border-top: 1px solid var(--line-soft); background: var(--surface); box-shadow: 0 12px 30px rgba(0,0,0,.12); }
        .more-popover.open { display: block; }
        .more-popover-inner { padding: 22px 20px 24px; display: grid; gap: 14px; }
        .more-links-list { font-size: 12px; color: var(--nav-link); }
        .more-links-list a { color: var(--nav-link); }
        .more-links-list.info-links {
            display: grid;
            grid-template-columns: repeat(3, minmax(160px, 1fr));
            gap: 8px 16px;
        }
        .more-links-list.social-links {
            display: flex;
            flex-wrap: wrap;
            gap: 8px 14px;
            padding-top: 4px;
        }
        .more-footer { display: flex; justify-content: space-between; align-items: center; font-size: 12px; color: var(--muted); border-top: 1px solid var(--line-soft); padding-top: 10px; }
        .mobile-left, .mobile-right { display: none; align-items: center; gap: 10px; }
        .mobile-toggle { display: none; border: 0; background: transparent; color: inherit; padding: 6px; cursor: pointer; }
        .icon-btn { border: 0; background: transparent; color: inherit; padding: 6px; cursor: pointer; display: inline-flex; border-radius: 8px; }
        .icon-btn:active { background: rgba(0, 184, 174, 0.12); }
        .mobile-menu { display: none; }
        .mobile-menu.open { display: block; }
        .mobile-menu a { display: block; padding: 10px 0; color: var(--ink); font-weight: 600; }
        .mobile-overlay { display: none; position: fixed; inset: 0; background: rgba(0, 0, 0, 0.38); z-index: 1198; }
        .mobile-overlay.open { display: block; }
        .mobile-drawer { position: fixed; top: 0; left: 0; bottom: 0; width: 286px; background: var(--surface); z-index: 1199; padding: 14px 20px 22px; transform: translateX(-100%); transition: transform .18s ease; overflow-y: auto; border-right: 1px solid var(--line-soft); box-shadow: 0 10px 30px rgba(0,0,0,0.14); }
        .mobile-menu.open .mobile-drawer { transform: translateX(0); }
        .mobile-drawer-head { display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px; padding-bottom: 10px; border-bottom: 1px solid var(--line-soft); }
        .mobile-drawer-head strong { font-size: 17px; }
        .mobile-theme-row { display: flex; justify-content: space-between; align-items: center; padding: 6px 0 12px; border-bottom: 1px dashed var(--line-soft); margin-bottom: 2px; }
        .mobile-theme-row span { font-size: 13px; font-weight: 600; color: var(--nav-link); }
        .mobile-theme-switch { position: relative; width: 46px; height: 26px; display: inline-block; }
        .mobile-theme-switch input { opacity: 0; width: 0; height: 0; position: absolute; }
        .mobile-theme-switch-ui { position: absolute; inset: 0; border-radius: 999px; background: #dbe8e7; border: 1px solid #c7d8d6; transition: .2s; }
        .mobile-theme-switch-ui::after { content: ""; width: 20px; height: 20px; border-radius: 999px; background: #fff; position: absolute; top: 2px; left: 2px; transition: .2s; box-shadow: 0 1px 4px rgba(0,0,0,.18); }
        .mobile-theme-switch input:checked + .mobile-theme-switch-ui { background: var(--teal); border-color: var(--teal); }
        .mobile-theme-switch input:checked + .mobile-theme-switch-ui::after { transform: translateX(20px); }
        .mobile-profile-panel { margin: 8px 0 10px; }
        .mobile-profile-panel .profile-head { padding: 10px 0; }
        .mobile-profile-panel .profile-head-img { width: 46px; height: 46px; }
        .mobile-profile-panel .profile-progress-wrap { padding: 8px 0 10px; }
        .mobile-profile-panel .profile-section-title { padding: 8px 0 6px; background: transparent; color: var(--muted); font-size: 11px; }
        .mobile-profile-panel .profile-menu-list a,
        .mobile-profile-panel .profile-menu-list button { padding: 10px 0; font-size: 13px; border-bottom: 1px dashed var(--line-soft); }
        .mobile-profile-panel .profile-menu-list a:last-child { border-bottom: 0; }
        .mobile-menu-link { display: flex !important; align-items: center; gap: 9px; padding: 11px 0 !important; border-bottom: 1px dashed var(--line-soft); color: var(--ink); font-size: 14px; font-weight: 600; }
        .mobile-menu-link svg { width: 16px; height: 16px; color: color-mix(in srgb, var(--nav-link) 84%, transparent); }
        .mobile-menu-link.active { color: var(--accent); }
        .mobile-menu-link.active svg { color: var(--accent); }
        .mobile-submenu-trigger { width: 100%; display: flex; align-items: center; justify-content: space-between; border: 0; background: transparent; padding: 12px 0; font-size: 14px; font-weight: 600; color: var(--ink); border-bottom: 1px dashed var(--line-soft); cursor: pointer; }
        .mobile-submenu-trigger svg { transition: transform .2s ease; }
        .mobile-submenu.open .mobile-submenu-trigger svg { transform: rotate(180deg); }
        .mobile-submenu-panel { display: none; padding: 6px 0 10px 10px; border-bottom: 1px dashed var(--line-soft); }
        .mobile-submenu.open .mobile-submenu-panel { display: block; }
        .mobile-submenu-panel a { display: block; padding: 8px 0; font-size: 13px; color: var(--nav-link); border-bottom: 0; }
        .mobile-submenu-group-title { display: block; font-size: 11px; font-weight: 700; color: var(--muted); text-transform: uppercase; letter-spacing: .03em; margin: 8px 0 4px; }
        .mobile-submenu-divider { height: 1px; background: var(--line-soft); margin: 10px 0 8px; }
        .mobile-drawer-footer { margin-top: 12px; padding-top: 10px; border-top: 1px solid var(--line-soft); color: var(--muted); font-size: 11px; display: grid; gap: 3px; }
        .mobile-tabs { display: none; border-top: 1px solid var(--line-soft); border-bottom: 1px solid var(--line-soft); background: var(--surface); }
        .mobile-tabs-inner { min-height: 30px; display: flex; align-items: center; gap: 10px; overflow-x: auto; white-space: nowrap; font-size: 13px; scrollbar-width: none; }
        .mobile-tabs-inner::-webkit-scrollbar { display: none; }
        .mobile-tabs-inner a { color: var(--nav-link); font-weight: 700; }
        .mobile-tabs-inner a.active { color: var(--accent); }
        .mobile-tabs-inner .menu-more-link { font-weight: 700; }
        .mobile-panel { display: none; border-top: 1px solid var(--line-soft); padding: 10px 0 14px; background: var(--surface); }
        .mobile-panel.open { display: block; }
        .mobile-panel-card { background: color-mix(in srgb, var(--surface) 90%, var(--paper) 10%); border: 1px solid var(--border); border-radius: 12px; padding: 10px; }
        .mobile-search-input { width: 100%; border: 1px solid var(--input-border); background: var(--input-bg); color: var(--ink); border-radius: 10px; padding: 10px 12px; font-size: 14px; }
        .mobile-notif-item { padding: 8px 2px; border-bottom: 1px dashed var(--border); font-size: 13px; color: var(--nav-link); }
        .mobile-notif-item:last-child { border-bottom: 0; }
        .profile-menu { position: relative; }
        .profile-btn { border: 0; background: transparent; color: inherit; padding: 0; cursor: pointer; display: inline-flex; border-radius: 999px; }
        .profile-btn img { width: 34px; height: 34px; border-radius: 999px; object-fit: cover; border: 1px solid var(--btn-ghost-border); }
        .profile-btn-fallback { width: 34px; height: 34px; border-radius: 999px; display: inline-flex; align-items: center; justify-content: center; font-size: 13px; font-weight: 700; color: var(--btn-ghost-text); border: 1px solid var(--btn-ghost-border); background: color-mix(in srgb, var(--surface) 88%, var(--paper) 12%); }
        .profile-pop { display: none; position: absolute; right: 0; top: 42px; width: 336px; background: var(--surface); color: var(--ink); border: 1px solid var(--border); border-radius: 14px; padding: 0; z-index: 40; box-shadow: 0 14px 36px rgba(0, 0, 0, 0.14); overflow: hidden; }
        .profile-menu.open .profile-pop { display: block; }
        .profile-head { display: flex; gap: 12px; padding: 14px 14px 12px; }
        .profile-head-img { width: 52px; height: 52px; border-radius: 999px; object-fit: cover; border: 1px solid var(--btn-ghost-border); background: color-mix(in srgb, var(--surface) 88%, var(--paper) 12%); }
        .profile-head-name { margin: 0; font-size: 14px; font-weight: 700; color: var(--ink); }
        .profile-head-mail { margin: 2px 0 8px; font-size: 12px; color: var(--muted); word-break: break-all; }
        .profile-edit-link { font-size: 12px; color: var(--teal-dark); font-weight: 700; }
        .profile-divider { height: 1px; background: var(--border); }
        .profile-progress-wrap { padding: 12px 14px; }
        .profile-progress-top { display: flex; justify-content: space-between; gap: 8px; font-size: 12px; margin-bottom: 8px; color: var(--ink); }
        .profile-progress-bar { height: 6px; border-radius: 999px; background: color-mix(in srgb, var(--surface) 74%, var(--border) 26%); overflow: hidden; }
        .profile-progress-fill { height: 100%; background: var(--teal); }
        .profile-section-title { padding: 10px 14px; font-size: 11px; font-weight: 700; color: var(--muted); text-transform: uppercase; letter-spacing: .04em; background: color-mix(in srgb, var(--surface) 90%, var(--paper) 10%); }
        .profile-menu-list a, .profile-menu-list button { width: 100%; display: flex; align-items: center; gap: 10px; text-align: left; border: 0; background: transparent; padding: 10px 14px; cursor: pointer; font-size: 13px; color: var(--ink); }
        .profile-menu-list a:hover, .profile-menu-list button:hover { background: color-mix(in srgb, var(--surface) 80%, var(--teal) 20%); }
        .profile-menu-list svg { flex: 0 0 16px; color: var(--btn-ghost-text); }
        .notif-menu { position: relative; }
        .notif-badge { position: absolute; top: 1px; right: 1px; width: 16px; height: 16px; border-radius: 999px; background: #dc1641; color: #fff; font-size: 10px; font-weight: 700; display: inline-flex; align-items: center; justify-content: center; border: 2px solid var(--surface); }
        .notif-pop { display: none; position: absolute; right: 0; top: 36px; width: 260px; background: var(--surface); border: 1px solid var(--border); border-radius: 12px; padding: 10px; z-index: 40; color: var(--ink); box-shadow: 0 14px 36px rgba(0, 0, 0, 0.14); }
        .notif-menu.open .notif-pop { display: block; }
        .notif-item { font-size: 13px; padding: 8px 0; border-bottom: 1px dashed var(--border); }
        .notif-item:last-child { border-bottom: 0; }
        .strip { border-bottom: 1px solid var(--border); background: var(--surface); }
        .strip-inner { min-height: auto; padding: 6px 0; display: flex; gap: 12px; align-items: center; overflow-x: auto; white-space: nowrap; font-size: 13px; }
        .strip-label { background: var(--accent); color: #fff; border-radius: 999px; padding: 3px 10px; font-weight: 700; }
        .section { padding: 24px 0; }
        .grid { display: grid; gap: 20px; }
        .grid-3 { grid-template-columns: repeat(3, minmax(0, 1fr)); }
        .card { background: var(--surface); border: 1px solid var(--border); border-radius: 14px; padding: 18px; box-shadow: 0 6px 16px rgba(0, 72, 66, 0.05); }
        .card:hover { box-shadow: 0 8px 22px rgba(0, 72, 66, 0.08); }
        .section-head { display: flex; justify-content: space-between; align-items: center; gap: 10px; margin-bottom: 10px; }
        .section-head h2 { margin: 0; font-size: 21px; padding-left: 10px; border-left: 4px solid var(--accent); line-height: 1.1; }
        .title-clamp-2 { display: -webkit-box; -webkit-box-orient: vertical; -webkit-line-clamp: 2; overflow: hidden; }
        .text-clamp-2 { display: -webkit-box; -webkit-box-orient: vertical; -webkit-line-clamp: 2; overflow: hidden; }
        .dot { opacity: .65; }
        .news-card { padding: 12px; }
        .news-card .cover { width: 100%; height: 186px; object-fit: cover; border-radius: 10px; margin-bottom: 10px; background: #edf6f5; display: block; }
        .news-card h3 { font-size: 18px; margin: 10px 0 6px; }
        .news-card .meta { gap: 6px; }
        .card h3, .card h2 { margin: 10px 0; line-height: 1.3; }
        .meta { font-size: 12px; color: var(--muted); display: flex; gap: 8px; align-items: center; flex-wrap: wrap; }
        .badge { display: inline-flex; align-items: center; gap: 6px; padding: 4px 9px; border-radius: 99px; font-size: 12px; background: #dcfbf8; color: #0b6f69; }
        .badge-user { background: #f2f2f2; color: #555; }
        .headline { border: 1px solid #c6f0ec; background: linear-gradient(135deg, #f5fffe 0%, #fff 70%); }
        :root[data-theme="dark"] .headline {
            border-color: #2c4c4a;
            background: linear-gradient(135deg, #152524 0%, #12201f 72%);
        }
        .headline h1 { margin: 8px 0 10px; font-size: 34px; line-height: 1.2; }
        .muted { color: var(--muted); }
        .breadcrumb { font-size: 13px; color: var(--muted); display: flex; gap: 6px; align-items: center; margin-bottom: 10px; }
        .article-body { line-height: 1.8; font-size: 17px; }
        .article-body p { margin: 0 0 14px; }
        .article-body iframe { width: 100%; aspect-ratio: 16 / 9; border: 0; border-radius: 12px; margin: 16px 0; }
        .form-wrap { max-width: 560px; margin: 24px auto; }
        input, textarea, select { width: 100%; margin-top: 6px; border: 1px solid var(--input-border); border-radius: 10px; padding: 10px 12px; font-size: 14px; background: var(--input-bg); color: var(--ink); }
        input:focus, textarea:focus, select:focus { outline: 2px solid #00b8ae2e; border-color: #7cd9d2; }
        label { display: block; margin-bottom: 12px; font-size: 14px; font-weight: 600; }
        .help { font-size: 12px; color: var(--muted); }
        .btn { display: inline-flex; gap: 8px; align-items: center; padding: 9px 14px; border-radius: 10px; border: 1px solid transparent; font-size: 14px; cursor: pointer; background: var(--teal); color: #fff; }
        .flash { padding: 10px 12px; border-radius: 10px; font-size: 14px; margin-bottom: 14px; transition: opacity .25s ease, transform .25s ease; }
        .flash.is-hide { opacity: 0; transform: translateY(-4px); pointer-events: none; }
        .flash-success { background: #e6f9ef; color: #1f6f4b; border: 1px solid #bcf0d3; }
        .flash-error { background: #e7fbf9; color: #0f6e68; border: 1px solid #b8ece8; }
        .footer { margin-top: 32px; border-top: 1px solid var(--border); color: var(--muted); padding: 24px 0 35px; font-size: 13px; }
        @media (min-width: 901px) {
            .brand { margin-left: -2px; }
            .brand-mark { object-position: left center; }
            .desktop-menu-inner {
                justify-content: space-between;
                overflow-x: visible;
            }
        }
        @media (max-width: 900px) {
            .container { padding: 0 20px; }
            .headline h1 { font-size: 28px; }
            .grid-3 { grid-template-columns: 1fr; }
            .desktop-search, .desktop-actions, .desktop-menu-row { display: none; }
            .more-popover { display: none !important; }
            .topbar { background: var(--surface); color: var(--ink); border-bottom: 1px solid var(--line-soft); }
            .mobile-left, .mobile-right, .mobile-toggle { display: inline-flex; }
            .mobile-left, .mobile-right { min-width: 56px; }
            .mobile-right { justify-content: flex-end; gap: 8px; }
            .mobile-tabs { display: block; }
            .channel-theme .mobile-tabs { background: color-mix(in srgb, var(--accent) 92%, #000 8%); border-top-color: transparent; border-bottom-color: transparent; }
            .channel-theme .mobile-tabs-inner a { color: #fff; opacity: .9; }
            .channel-theme .mobile-tabs-inner a.active { color: #fff; opacity: 1; text-decoration: none; }
            .topbar-inner { min-height: 56px; justify-content: space-between; }
            .mobile-left .mobile-toggle,
            .mobile-right .icon-btn { padding: 4px; }
            .brand { position: absolute; left: 50%; transform: translateX(-50%); color: var(--teal-dark); }
            .brand-mark { width: 112px; height: 26px; }
            .section { padding: 16px 0; }
            .grid { gap: 14px; }
            .card { border-radius: 12px; padding: 14px; box-shadow: 0 3px 10px rgba(0, 72, 66, 0.04); }
            .card:hover { box-shadow: 0 3px 10px rgba(0, 72, 66, 0.04); }
            .meta { font-size: 11px; }
            .headline h1 { font-size: 24px; margin-top: 6px; }
            .section-head h2 { font-size: 18px; }
            .news-card { padding: 11px; }
            .news-card .cover { height: 168px; }
            .news-card h3 { font-size: 16px; margin-top: 8px; }
            .mobile-menu a { padding: 12px 0; font-size: 14px; border-bottom: 1px dashed var(--line-soft); color: var(--ink); }
            .mobile-menu form { margin-top: 12px; }
            .footer { font-size: 12px; padding-bottom: 24px; }
            .strip { display: none; }
            .profile-pop { width: 300px; right: -16px; }
            .mobile-tabs-inner { min-height: 30px; gap: 10px; font-size: 13px; }
            .mobile-panel { padding: 12px 0 16px; }
            .mobile-drawer { width: 300px; padding: 16px 22px 24px; }
            .more-links-list.info-links { grid-template-columns: repeat(2, minmax(130px, 1fr)); }
        }
    </style>
</head>
    @php
        $isArsipChannel = request()->routeIs('channels.show') && request()->route('slug') === 'arsip';
        $pageAccent = $channelAccent ?? ($isArsipChannel ? '#757575' : null);
        $preferredChannelOrder = ['arsip','news','media','store','tekno-sains','tutorial','bisnis','digital','creator','hikmah','indonesia','bot'];
        $sortedChannels = $globalChannels
            ->sortBy(fn ($ch) => array_search($ch->slug, $preferredChannelOrder, true) !== false ? array_search($ch->slug, $preferredChannelOrder, true) : 999)
            ->values();
        $arsipChannel = $sortedChannels->firstWhere('slug', 'arsip');
        $headerChannels = $sortedChannels->where('slug', '!=', 'arsip')->values();
    @endphp
    <body class="{{ $pageAccent ? 'channel-theme' : '' }}" @if($pageAccent) style="--accent: {{ $pageAccent }};" @endif>
    <header class="topbar">
        <div class="container topbar-inner">
            <div class="mobile-left">
                <button class="mobile-toggle" type="button" data-mobile-toggle aria-label="Menu">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="M4 7h16M4 12h16M4 17h16" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                </button>
            </div>

            <a class="brand" href="{{ route('home') }}">
                <img class="brand-mark brand-mark-light" src="{{ asset('assets/branding/logo-header-light.png') }}" alt="Sebelas">
                <img class="brand-mark brand-mark-dark" src="{{ asset('assets/branding/logo-header-dark.png') }}" alt="Sebelas">
            </a>

            <form class="desktop-search" method="GET" action="{{ route('search.index') }}" role="search">
                <input type="search" name="q" placeholder="Cari di sini...">
            </form>

            <div class="desktop-actions">
                <a class="icon-btn" href="{{ route('home') }}" aria-label="Home">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none"><path d="M4 10.5L12 4l8 6.5V20H4v-9.5Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/></svg>
                </a>
                <button class="icon-btn" type="button" aria-label="Toggle theme" data-theme-toggle>
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" data-theme-icon="moon"><path d="M20 15.3a8 8 0 1 1-11.3-11 7 7 0 1 0 11.3 11Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/></svg>
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" data-theme-icon="sun" style="display:none;"><circle cx="12" cy="12" r="4" stroke="currentColor" stroke-width="2"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                </button>
                @auth
                    <div class="notif-menu" data-notif-menu>
                        <button class="icon-btn" type="button" aria-label="Notifikasi" data-notif-btn>
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none"><path d="M6 9a6 6 0 1 1 12 0v5l2 2H4l2-2V9Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/><path d="M10 19a2 2 0 0 0 4 0" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                        </button>
                        @if($headerNotifications->count() > 0)
                            <span class="notif-badge">{{ min($headerNotifications->count(), 9) }}</span>
                        @endif
                        <div class="notif-pop">
                            @forelse($headerNotifications as $notifItem)
                                <a class="notif-item" href="{{ $notifItem->url }}" style="display:block;">
                                    {{ $notifItem->text }}
                                    <div class="help">{{ $notifItem->time }}</div>
                                </a>
                            @empty
                                <div class="notif-item">Belum ada notifikasi.</div>
                            @endforelse
                            <a href="{{ route('notifications.index') }}" class="btn" style="margin-top:8px;width:100%;justify-content:center;">Lihat Semua</a>
                        </div>
                    </div>
                @else
                    <a class="icon-btn" href="{{ route('notifications.index') }}" aria-label="Notifikasi">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none"><path d="M6 9a6 6 0 1 1 12 0v5l2 2H4l2-2V9Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/><path d="M10 19a2 2 0 0 0 4 0" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                    </a>
                @endauth
                @auth
                    @php
                        $profileFillCount = collect([
                            auth()->user()->name,
                            auth()->user()->username,
                            auth()->user()->bio,
                            auth()->user()->profile_photo,
                            auth()->user()->banner_photo,
                        ])->filter(fn ($value) => filled($value))->count();
                        $profilePercent = (int) round(($profileFillCount / 5) * 100);
                        $profilePercent = max(20, min(100, $profilePercent));
                        $profileUrl = route('authors.show', auth()->user()->username);
                        $isWriterAndApproved = in_array(auth()->user()->role, [\App\Models\User::ROLE_AUTHOR, \App\Models\User::ROLE_CONTRIBUTOR, \App\Models\User::ROLE_PREMIUM_AUTHOR], true)
                            && auth()->user()->author_status === 'approved';
                        $canWritePosts = auth()->user()->isAdminOrEditor() || $isWriterAndApproved;
                    @endphp
                    <div class="profile-menu" data-profile-menu>
                        <button class="profile-btn" type="button" data-profile-btn aria-label="Profile menu">
                            @if(auth()->user()->profilePhotoUrl())
                                <img src="{{ auth()->user()->profilePhotoUrl() }}" alt="{{ auth()->user()->name }}">
                            @else
                                <span class="profile-btn-fallback">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                            @endif
                        </button>
                        <div class="profile-pop">
                            <div class="profile-head">
                                @if(auth()->user()->profilePhotoUrl())
                                    <img class="profile-head-img" src="{{ auth()->user()->profilePhotoUrl() }}" alt="{{ auth()->user()->name }}">
                                @else
                                    <div class="profile-head-img" style="display:flex;align-items:center;justify-content:center;font-weight:700;color:#2e6562;">
                                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                    </div>
                                @endif
                                <div>
                                    <p class="profile-head-name">{{ auth()->user()->name }}</p>
                                    <p class="profile-head-mail">{{ auth()->user()->email }}</p>
                                    <a class="profile-edit-link" href="{{ route('writer.profile.edit') }}">Ubah Profil</a>
                                </div>
                            </div>
                            <div class="profile-divider"></div>
                            <div class="profile-progress-wrap">
                                <div class="profile-progress-top">
                                    <span>Kelengkapan profil</span>
                                    <strong>{{ $profilePercent }}%</strong>
                                </div>
                                <div class="profile-progress-bar">
                                    <div class="profile-progress-fill" style="width: {{ $profilePercent }}%;"></div>
                                </div>
                            </div>
                            <div class="profile-divider"></div>
                            <div class="profile-section-title">Menu Profil</div>
                            <div class="profile-menu-list">
                                <a href="{{ $profileUrl }}">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="8" r="4" stroke="currentColor" stroke-width="2"/><path d="M4 20c1.4-3.5 4.1-5 8-5s6.6 1.5 8 5" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                                    <span>Halaman Profil</span>
                                </a>
                                <a href="{{ route('writer.profile.edit') }}">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M4 20h4l10-10-4-4L4 16v4Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/><path d="m12 6 4 4" stroke="currentColor" stroke-width="2"/></svg>
                                    <span>Pengaturan dan Privasi</span>
                                </a>
                                <a href="{{ route('notifications.index') }}">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M12 8v4l2.5 1.5" stroke="currentColor" stroke-width="2" stroke-linecap="round"/><circle cx="12" cy="12" r="8" stroke="currentColor" stroke-width="2"/></svg>
                                    <span>Riwayat Baca</span>
                                </a>
                                <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard.index') : route('writer.dashboard') }}">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M4 18h16M7 14v-3m5 3V6m5 8v-5" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                                    <span>Statistik</span>
                                </a>
                                <a href="{{ $canWritePosts ? route('writer.posts.index') : route('writer.dashboard') }}">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M6 4h12a2 2 0 0 1 2 2v12l-4-2-4 2-4-2-4 2V6a2 2 0 0 1 2-2Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/></svg>
                                    <span>Konten Saya</span>
                                </a>
                            </div>
                            <div class="profile-divider"></div>
                            <div class="profile-section-title">Setelan Profil</div>
                            <div class="profile-menu-list">
                                <form method="POST" action="{{ route('logout') }}">@csrf
                                    <button type="submit">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" stroke="currentColor" stroke-width="2" stroke-linecap="round"/><path d="M16 17l5-5-5-5M21 12H9" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                        <span>Keluar</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    <a class="btn-primary-lite" href="{{ $canWritePosts ? route('writer.posts.create') : route('writer.dashboard') }}">Buat Tulisan</a>
                @else
                    <a class="btn-ghost" href="{{ route('login') }}">Masuk</a>
                    <a class="btn-primary-lite" href="{{ route('authors.register.form') }}">Buat Tulisan</a>
                @endauth
            </div>

            <div class="mobile-right">
                <button class="icon-btn" type="button" aria-label="Search" data-mobile-search-toggle>
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none"><circle cx="11" cy="11" r="6.5" stroke="currentColor" stroke-width="2"/><path d="M16 16L21 21" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                </button>
                <button class="icon-btn" type="button" aria-label="Notifikasi" data-mobile-notif-toggle>
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none"><path d="M6 9a6 6 0 1 1 12 0v5l2 2H4l2-2V9Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/><path d="M10 19a2 2 0 0 0 4 0" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                </button>
            </div>
        </div>
        <div class="mobile-tabs">
            <nav class="container mobile-tabs-inner">
                <a href="{{ route('breaking.index') }}">Breaking News</a>
                <a href="{{ route('trending.index') }}">Trending</a>
                @if($arsipChannel)
                    <a href="{{ route('channels.show', 'arsip') }}" @class(['active' => request()->routeIs('channels.show') && request()->route('slug') === 'arsip'])>Arsip</a>
                @endif
                @foreach($headerChannels as $channelItem)
                    <a href="{{ route('channels.show', $channelItem->slug) }}" @class(['active' => request()->routeIs('channels.show') && request()->route('slug') === $channelItem->slug])>{{ $channelItem->name }}</a>
                @endforeach
            </nav>
        </div>
        <div class="desktop-menu-row">
            <nav class="container desktop-menu-inner">
                @if($arsipChannel)
                    <a href="{{ route('channels.show', 'arsip') }}" @class(['active' => request()->routeIs('channels.show') && request()->route('slug') === 'arsip'])>Arsip</a>
                @endif
                @foreach($headerChannels as $channelItem)
                    <a href="{{ route('channels.show', $channelItem->slug) }}" @class(['active' => request()->routeIs('channels.show') && request()->route('slug') === $channelItem->slug])>{{ $channelItem->name }}</a>
                @endforeach
                <button class="menu-more-link" type="button" data-more-trigger aria-expanded="false" aria-controls="more-popover-menu">
                    <span>Lainnya</span>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <circle cx="12" cy="5" r="1.8" fill="currentColor"/>
                        <circle cx="12" cy="12" r="1.8" fill="currentColor"/>
                        <circle cx="12" cy="19" r="1.8" fill="currentColor"/>
                    </svg>
                </button>
            </nav>
        </div>
        <div id="more-popover-menu" class="more-popover" data-more-popover>
            <div class="container more-popover-inner" aria-label="popover menu">
                <nav class="more-links-list info-links">
                    <a href="{{ route('info.about') }}">Tentang Kami</a>
                    <a href="{{ route('info.media-guideline') }}">Pedoman Media Siber</a>
                    <a href="{{ route('info.privacy') }}">Ketentuan &amp; Kebijakan Privasi</a>
                    <a href="{{ route('info.community') }}">Panduan Komunitas</a>
                    <a href="{{ route('info.write-guide') }}">Cara Menulis di Sebelas</a>
                    <a href="{{ route('info.help') }}">Bantuan</a>
                    <a href="{{ route('info.ads') }}">Iklan</a>
                </nav>

                <nav class="more-links-list social-links">
                    <a href="{{ $socialLinks['instagram'] }}" target="_blank" rel="nofollow noopener noreferrer">Instagram</a>
                    <a href="{{ $socialLinks['facebook'] }}" target="_blank" rel="nofollow noopener noreferrer">Facebook</a>
                    <a href="{{ $socialLinks['tiktok'] }}" target="_blank" rel="nofollow noopener noreferrer">Tiktok</a>
                    <a href="{{ $socialLinks['youtube'] }}" target="_blank" rel="nofollow noopener noreferrer">Youtube</a>
                    <a href="{{ $socialLinks['whatsapp'] }}" target="_blank" rel="nofollow noopener noreferrer">Whatsapp</a>
                    <a href="{{ $socialLinks['x'] }}" target="_blank" rel="nofollow noopener noreferrer">X</a>
                </nav>

                <footer class="more-footer" aria-label="footer">
                    <small>2026 &copy; PT Sebelas Indonesia</small>
                    <small>Version 1.11</small>
                </footer>
            </div>
        </div>
        <div class="container mobile-panel" data-mobile-search-panel>
            <div class="mobile-panel-card">
                <form method="GET" action="{{ route('search.index') }}">
                    <input class="mobile-search-input" type="search" name="q" placeholder="Cari berita, topik, penulis...">
                </form>
            </div>
        </div>
        <div class="container mobile-panel" data-mobile-notif-panel>
            <div class="mobile-panel-card">
                @forelse($headerNotifications as $notifItem)
                    <a class="mobile-notif-item" href="{{ $notifItem->url }}" style="display:block;">
                        {{ $notifItem->text }}
                        <div class="help">{{ $notifItem->time }}</div>
                    </a>
                @empty
                    <div class="mobile-notif-item">Belum ada notifikasi.</div>
                @endforelse
                <a href="{{ route('notifications.index') }}" class="btn" style="margin-top:8px;width:100%;justify-content:center;">Lihat Semua</a>
            </div>
        </div>
        <div class="mobile-overlay" data-mobile-overlay></div>
        <div class="mobile-menu" data-mobile-menu>
            <div class="mobile-drawer">
                <div class="mobile-drawer-head">
                    <strong>Menu</strong>
                    <button class="icon-btn" type="button" data-mobile-close aria-label="Tutup menu">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M6 6l12 12M18 6L6 18" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                    </button>
                </div>
                <div class="mobile-theme-row">
                    <span>Mode gelap</span>
                    <label class="mobile-theme-switch">
                        <input type="checkbox" data-theme-toggle-switch aria-label="Toggle dark mode">
                        <span class="mobile-theme-switch-ui"></span>
                    </label>
                </div>
                @auth
                    <div class="mobile-profile-panel">
                        <div class="profile-head">
                            @if(auth()->user()->profilePhotoUrl())
                                <img class="profile-head-img" src="{{ auth()->user()->profilePhotoUrl() }}" alt="{{ auth()->user()->name }}">
                            @else
                                <div class="profile-head-img" style="display:flex;align-items:center;justify-content:center;font-weight:700;color:#2e6562;">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                </div>
                            @endif
                            <div>
                                <p class="profile-head-name">{{ auth()->user()->name }}</p>
                                <p class="profile-head-mail">{{ auth()->user()->email }}</p>
                                <a class="profile-edit-link" href="{{ route('writer.profile.edit') }}">Ubah Profil</a>
                            </div>
                        </div>
                        <div class="profile-divider"></div>
                        <div class="profile-progress-wrap">
                            <div class="profile-progress-top">
                                <span>Kelengkapan profil</span>
                                <strong>{{ $profilePercent }}%</strong>
                            </div>
                            <div class="profile-progress-bar">
                                <div class="profile-progress-fill" style="width: {{ $profilePercent }}%;"></div>
                            </div>
                        </div>
                        <div class="profile-divider"></div>
                        <div class="profile-section-title">Menu Profil</div>
                        <div class="profile-menu-list">
                            <a href="{{ $profileUrl }}">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="8" r="4" stroke="currentColor" stroke-width="2"/><path d="M4 20c1.4-3.5 4.1-5 8-5s6.6 1.5 8 5" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                                <span>Halaman Profil</span>
                            </a>
                            <a href="{{ route('writer.profile.edit') }}">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M4 20h4l10-10-4-4L4 16v4Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/><path d="m12 6 4 4" stroke="currentColor" stroke-width="2"/></svg>
                                <span>Pengaturan dan Privasi</span>
                            </a>
                            <a href="{{ route('notifications.index') }}">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M12 8v4l2.5 1.5" stroke="currentColor" stroke-width="2" stroke-linecap="round"/><circle cx="12" cy="12" r="8" stroke="currentColor" stroke-width="2"/></svg>
                                <span>Riwayat Baca</span>
                            </a>
                            <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard.index') : route('writer.dashboard') }}">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M4 18h16M7 14v-3m5 3V6m5 8v-5" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                                <span>Statistik</span>
                            </a>
                            <a href="{{ $canWritePosts ? route('writer.posts.index') : route('writer.dashboard') }}">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M6 4h12a2 2 0 0 1 2 2v12l-4-2-4 2-4-2-4 2V6a2 2 0 0 1 2-2Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/></svg>
                                <span>Konten Saya</span>
                            </a>
                        </div>
                    </div>
                @endauth
                <a class="mobile-menu-link" href="{{ route('home') }}">
                    <svg viewBox="0 0 24 24" fill="none"><path d="M4 10.5L12 4l8 6.5V20H4v-9.5Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/></svg>
                    <span>Beranda</span>
                </a>
                <a class="mobile-menu-link" href="{{ route('breaking.index') }}">
                    <svg viewBox="0 0 24 24" fill="none"><path d="M13 3 5 14h5l-1 7 8-11h-5l1-7Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/></svg>
                    <span>Breaking News</span>
                </a>
                <a class="mobile-menu-link" href="{{ route('trending.index') }}">
                    <svg viewBox="0 0 24 24" fill="none"><path d="M4 16l5-5 4 4 7-7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><path d="M14 8h6v6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    <span>Trending</span>
                </a>
                <a class="mobile-menu-link {{ request()->routeIs('channels.show') && request()->route('slug') === 'arsip' ? 'active' : '' }}" href="{{ route('channels.show', 'arsip') }}">
                    <svg viewBox="0 0 24 24" fill="none"><path d="M4 7h16v13H4zM8 3h8M9 11h6M9 15h6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    <span>Arsip</span>
                </a>
                @foreach($headerChannels as $channelItem)
                    <a class="mobile-menu-link {{ request()->routeIs('channels.show') && request()->route('slug') === $channelItem->slug ? 'active' : '' }}" href="{{ route('channels.show', $channelItem->slug) }}">
                        <svg viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="2.4" fill="currentColor"/></svg>
                        <span>{{ $channelItem->name }}</span>
                    </a>
                @endforeach
                <div class="mobile-submenu" data-mobile-more-menu>
                    <button type="button" class="mobile-submenu-trigger" data-mobile-more-trigger aria-expanded="false">
                        <span>Lainnya</span>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M6 9l6 6 6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </button>
                    <div class="mobile-submenu-panel">
                        <span class="mobile-submenu-group-title">Informasi</span>
                        <a href="{{ route('info.about') }}">Tentang Kami</a>
                        <a href="{{ route('info.media-guideline') }}">Pedoman Media Siber</a>
                        <a href="{{ route('info.privacy') }}">Ketentuan &amp; Kebijakan Privasi</a>
                        <a href="{{ route('info.community') }}">Panduan Komunitas</a>
                        <a href="{{ route('info.write-guide') }}">Cara Menulis di Sebelas</a>
                        <a href="{{ route('info.help') }}">Bantuan</a>
                        <a href="{{ route('info.ads') }}">Iklan</a>
                        <div class="mobile-submenu-divider"></div>
                        <span class="mobile-submenu-group-title">Sosial Media</span>
                        <a href="{{ $socialLinks['instagram'] }}" target="_blank" rel="nofollow noopener noreferrer">Instagram</a>
                        <a href="{{ $socialLinks['facebook'] }}" target="_blank" rel="nofollow noopener noreferrer">Facebook</a>
                        <a href="{{ $socialLinks['tiktok'] }}" target="_blank" rel="nofollow noopener noreferrer">Tiktok</a>
                        <a href="{{ $socialLinks['youtube'] }}" target="_blank" rel="nofollow noopener noreferrer">Youtube</a>
                        <a href="{{ $socialLinks['whatsapp'] }}" target="_blank" rel="nofollow noopener noreferrer">Whatsapp</a>
                        <a href="{{ $socialLinks['x'] }}" target="_blank" rel="nofollow noopener noreferrer">X</a>
                    </div>
                </div>
                @auth
                    <form method="POST" action="{{ route('logout') }}" style="margin-top:10px;">
                        @csrf
                        <button class="btn" type="submit" style="width:100%;justify-content:center;">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" stroke="currentColor" stroke-width="2" stroke-linecap="round"/><path d="M16 17l5-5-5-5M21 12H9" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            <span>Keluar</span>
                        </button>
                    </form>
                @else
                    <a class="mobile-menu-link" href="{{ route('login') }}">
                        <svg viewBox="0 0 24 24" fill="none"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" stroke="currentColor" stroke-width="2" stroke-linecap="round"/><path d="M16 17l5-5-5-5M21 12H9" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        <span>Masuk</span>
                    </a>
                @endauth
                <footer class="mobile-drawer-footer" aria-label="footer">
                    <small>2026 &copy; PT Sebelas Indonesia</small>
                    <small>Version 1.11</small>
                </footer>
            </div>
        </div>
    </header>

    <div class="strip">
        <div class="container strip-inner">
            @if($stripTopics->isNotEmpty())
                <span class="strip-label">Topik</span>
                @foreach($stripTopics as $topicItem)
                    <a href="{{ route('topics.show', $topicItem->slug) }}">{{ $topicItem->name }}</a>
                @endforeach
            @else
                <span class="strip-label">Breaking News</span>
                <a href="{{ route('breaking.index') }}">Lihat Breaking News</a>
                <span class="strip-label">Trending</span>
                <a href="{{ route('trending.index') }}">Topik Terpopuler</a>
            @endif
        </div>
    </div>

    @if(!empty($siteSettings['banner_top_html']))
        <div class="container section" style="padding-bottom:0;">{!! $siteSettings['banner_top_html'] !!}</div>
    @endif

    <main class="container section">
        @if(session('success'))<div class="flash flash-success">{{ session('success') }}</div>@endif
        @if(session('error'))<div class="flash flash-error">{{ session('error') }}</div>@endif
        @if($errors->any())<div class="flash flash-error">{{ $errors->first() }}</div>@endif

        @yield('content')

        @if(!empty($siteSettings['banner_inline_html']))
            <section class="section">{!! $siteSettings['banner_inline_html'] !!}</section>
        @endif
    </main>

    <footer class="container footer">
        @if(!empty($siteSettings['banner_footer_html']))<div style="margin-bottom:14px;">{!! $siteSettings['banner_footer_html'] !!}</div>@endif
    </footer>

    <script>
        (() => {
            const root = document.documentElement;
            document.querySelectorAll('.flash').forEach((el) => {
                setTimeout(() => {
                    el.classList.add('is-hide');
                    setTimeout(() => el.remove(), 260);
                }, 2600);
            });

            const storedTheme = localStorage.getItem('sebelas-theme');
            if (storedTheme === 'dark' || storedTheme === 'light') {
                root.setAttribute('data-theme', storedTheme);
            }

            const themeToggles = document.querySelectorAll('[data-theme-toggle]');
            const themeSwitches = document.querySelectorAll('[data-theme-toggle-switch]');
            const applyTheme = (next) => {
                root.setAttribute('data-theme', next);
                localStorage.setItem('sebelas-theme', next);
            };
            const syncThemeIcons = () => {
                const dark = root.getAttribute('data-theme') === 'dark';
                document.querySelectorAll('[data-theme-icon="moon"]').forEach((el) => {
                    el.style.display = dark ? 'none' : '';
                });
                document.querySelectorAll('[data-theme-icon="sun"]').forEach((el) => {
                    el.style.display = dark ? '' : 'none';
                });
                themeSwitches.forEach((el) => { el.checked = dark; });
            };
            syncThemeIcons();
            themeToggles.forEach((btn) => {
                btn.addEventListener('click', () => {
                    const dark = root.getAttribute('data-theme') === 'dark';
                    const next = dark ? 'light' : 'dark';
                    applyTheme(next);
                    syncThemeIcons();
                });
            });
            themeSwitches.forEach((toggleSwitch) => {
                toggleSwitch.addEventListener('change', () => {
                    applyTheme(toggleSwitch.checked ? 'dark' : 'light');
                    syncThemeIcons();
                });
            });

            const header = document.querySelector('.topbar');
            const toggle = document.querySelector('[data-mobile-toggle]');
            const menu = document.querySelector('[data-mobile-menu]');
            const overlay = document.querySelector('[data-mobile-overlay]');
            const closeBtn = document.querySelector('[data-mobile-close]');
            const searchToggle = document.querySelector('[data-mobile-search-toggle]');
            const notifToggle = document.querySelector('[data-mobile-notif-toggle]');
            const searchPanel = document.querySelector('[data-mobile-search-panel]');
            const notifPanel = document.querySelector('[data-mobile-notif-panel]');
            const mobileMoreMenu = document.querySelector('[data-mobile-more-menu]');
            const mobileMoreTrigger = document.querySelector('[data-mobile-more-trigger]');
            const setDrawer = (open) => {
                if (!menu) return;
                menu.classList.toggle('open', open);
                overlay?.classList.toggle('open', open);
                document.body.style.overflow = open ? 'hidden' : '';
            };
            if (toggle && menu) {
                toggle.addEventListener('click', () => {
                    const next = !menu.classList.contains('open');
                    setDrawer(next);
                    searchPanel?.classList.remove('open');
                    notifPanel?.classList.remove('open');
                    if (!next) mobileMoreMenu?.classList.remove('open');
                });
            }
            const closeDrawer = () => {
                setDrawer(false);
            };
            closeBtn?.addEventListener('click', closeDrawer);
            overlay?.addEventListener('click', closeDrawer);
            if (searchToggle && searchPanel) {
                searchToggle.addEventListener('click', () => {
                    searchPanel.classList.toggle('open');
                    closeDrawer();
                    notifPanel?.classList.remove('open');
                    mobileMoreMenu?.classList.remove('open');
                });
            }
            if (notifToggle && notifPanel) {
                notifToggle.addEventListener('click', () => {
                    notifPanel.classList.toggle('open');
                    closeDrawer();
                    searchPanel?.classList.remove('open');
                    mobileMoreMenu?.classList.remove('open');
                });
            }
            if (mobileMoreTrigger && mobileMoreMenu) {
                mobileMoreTrigger.addEventListener('click', () => {
                    const next = !mobileMoreMenu.classList.contains('open');
                    mobileMoreMenu.classList.toggle('open', next);
                    mobileMoreTrigger.setAttribute('aria-expanded', String(next));
                });
            }
            document.addEventListener('click', (event) => {
                if (!header || header.contains(event.target)) return;
                closeDrawer();
                searchPanel?.classList.remove('open');
                notifPanel?.classList.remove('open');
                mobileMoreMenu?.classList.remove('open');
            });

            const profile = document.querySelector('[data-profile-menu]');
            const btn = document.querySelector('[data-profile-btn]');
            const notif = document.querySelector('[data-notif-menu]');
            const notifBtn = document.querySelector('[data-notif-btn]');
            const moreTrigger = document.querySelector('[data-more-trigger]');
            const morePopover = document.querySelector('[data-more-popover]');
            let moreTimer;
            const openMore = () => {
                if (!morePopover || !moreTrigger) return;
                morePopover.classList.add('open');
                moreTrigger.setAttribute('aria-expanded', 'true');
            };
            const closeMore = () => {
                if (!morePopover || !moreTrigger) return;
                morePopover.classList.remove('open');
                moreTrigger.setAttribute('aria-expanded', 'false');
            };
            if (moreTrigger && morePopover) {
                moreTrigger.addEventListener('mouseenter', () => {
                    clearTimeout(moreTimer);
                    openMore();
                });
                moreTrigger.addEventListener('mouseleave', () => {
                    clearTimeout(moreTimer);
                    moreTimer = setTimeout(closeMore, 120);
                });
                morePopover.addEventListener('mouseenter', () => {
                    clearTimeout(moreTimer);
                    openMore();
                });
                morePopover.addEventListener('mouseleave', () => {
                    clearTimeout(moreTimer);
                    moreTimer = setTimeout(closeMore, 120);
                });
                moreTrigger.addEventListener('click', (event) => {
                    event.stopPropagation();
                    if (morePopover.classList.contains('open')) closeMore();
                    else openMore();
                });
                document.addEventListener('click', (event) => {
                    if (!morePopover.contains(event.target) && !moreTrigger.contains(event.target)) {
                        closeMore();
                    }
                });
            }
            if (notif && notifBtn) {
                notifBtn.addEventListener('click', () => {
                    profile?.classList.remove('open');
                    notif.classList.toggle('open');
                    closeMore();
                });
                document.addEventListener('click', (event) => {
                    if (!notif.contains(event.target)) {
                        notif.classList.remove('open');
                    }
                });
            }
            if (profile && btn) {
                btn.addEventListener('click', () => {
                    notif?.classList.remove('open');
                    closeMore();
                    profile.classList.toggle('open');
                });
                document.addEventListener('click', (event) => {
                    if (!profile.contains(event.target)) {
                        profile.classList.remove('open');
                    }
                });
            }
            document.addEventListener('keydown', (event) => {
                if (event.key !== 'Escape') return;
                closeDrawer();
                searchPanel?.classList.remove('open');
                notifPanel?.classList.remove('open');
                notif?.classList.remove('open');
                profile?.classList.remove('open');
                closeMore();
                mobileMoreMenu?.classList.remove('open');
            });
        })();
    </script>
</body>
</html>

