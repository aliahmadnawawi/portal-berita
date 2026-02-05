@php
    $seoTitle = $post->seo_title ?: $post->title;
    $seoDescription = $post->seo_description ?: $post->excerpt;
    $canonicalUrl = route('posts.show', ['username' => $post->author->username, 'slug' => $post->slug]);
    $ogType = 'article';
    $ogImage = $post->ogImageUrl() ?: $post->coverImageUrl() ?: asset('assets/branding/logo-header-light.png');
    $imageSchema = $ogImage ? [
        '@type' => 'ImageObject',
        'url' => $ogImage,
        'caption' => $post->image_caption ?: $post->title,
        'creditText' => $post->image_source ?: null,
    ] : null;
    $jsonLd = json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'NewsArticle',
        'headline' => $post->title,
        'description' => $seoDescription,
        'datePublished' => optional($post->published_at)->toIso8601String(),
        'dateModified' => optional($post->updated_at)->toIso8601String(),
        'author' => [
            '@type' => 'Person',
            'name' => $post->author->name,
            'url' => route('authors.show', $post->author->username),
        ],
        'mainEntityOfPage' => $canonicalUrl,
        'interactionStatistic' => [
            '@type' => 'InteractionCounter',
            'interactionType' => 'https://schema.org/ReadAction',
            'userInteractionCount' => (int) $post->views_count,
        ],
        'image' => $imageSchema ?: $ogImage,
    ], JSON_UNESCAPED_SLASHES);
    $shareTitle = $post->title;
    $shareUrl = $canonicalUrl;
    $shareUrlEncoded = rawurlencode($shareUrl);
    $shareTitleEncoded = rawurlencode($shareTitle);
    $shareTextEncoded = rawurlencode($shareTitle . ' ' . $shareUrl);
@endphp

@extends('layouts.app')

@section('content')
    <article class="card">
        <div class="breadcrumb">
            <a href="{{ route('home') }}">Beranda</a>
            <span>&rsaquo;</span>
            <a href="{{ route('channels.show', $post->category->slug) }}">{{ $post->category->name }}</a>
        </div>

        <h1 style="margin-bottom:8px;">{{ $post->title }}</h1>
        <p class="muted text-clamp-2" style="font-size:15px;">{{ $post->excerpt }}</p>

        <div style="margin:14px 0;display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
            @if($post->author->profilePhotoUrl())
                <img src="{{ $post->author->profilePhotoUrl() }}" alt="{{ $post->author->name }}" style="width:34px;height:34px;border-radius:50%;object-fit:cover;">
            @endif
            <div>
                <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;">
                    <a href="{{ route('authors.show', $post->author->username) }}" style="font-weight:700;color:inherit;text-decoration:none;">{{ $post->author->name }}</a>
                    @if($post->author->is_verified)
                        <img alt="verified-round" width="12" height="12" src="{{ asset('assets/icons/verified-round.svg') }}">
                    @else
                        <span class="badge badge-user">Tulisan Pengguna</span>
                    @endif
                </div>
                <div class="meta">{{ optional($post->published_at)->translatedFormat('d F Y H:i') }} WIB</div>
            </div>
        </div>

        <div style="margin: 2px 0 14px; display:flex; justify-content:space-between; align-items:center; gap:12px; flex-wrap:wrap; border-top:1px solid var(--line-soft); border-bottom:1px solid var(--line-soft); padding:10px 0;">
            <div style="display:flex; align-items:center; gap:8px; flex-wrap:wrap;">
                <span class="muted" style="font-size:13px; font-weight:600;">Bagikan:</span>
                <a href="https://www.facebook.com/sharer/sharer.php?u={{ $shareUrlEncoded }}" target="_blank" rel="noopener noreferrer" title="Bagikan ke Facebook" style="width:34px;height:34px;border-radius:999px;display:inline-flex;align-items:center;justify-content:center;background:#1877f2;color:#fff;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M24 12.073C24 5.405 18.627 0 12 0S0 5.405 0 12.073c0 6.024 4.388 11.013 10.125 11.927v-8.437H7.078v-3.49h3.047V9.412c0-3.018 1.792-4.687 4.533-4.687 1.312 0 2.686.235 2.686.235V7.92h-1.514c-1.49 0-1.956.93-1.956 1.885v2.267h3.328l-.532 3.49h-2.796V24C19.612 23.086 24 18.097 24 12.073z"/></svg>
                </a>
                <a href="https://twitter.com/intent/tweet?url={{ $shareUrlEncoded }}&text={{ $shareTitleEncoded }}" target="_blank" rel="noopener noreferrer" title="Bagikan ke X" style="width:34px;height:34px;border-radius:999px;display:inline-flex;align-items:center;justify-content:center;background:#000;color:#fff;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M18.244 2H21.5l-7.1 8.11L22.7 22h-6.5l-5.09-6.65L5.3 22H2l7.6-8.68L1.7 2h6.56l4.6 6.06L18.24 2Zm-1.14 18h1.8L7.28 3.9H5.35L17.1 20Z"/></svg>
                </a>
                <a href="https://wa.me/?text={{ $shareTextEncoded }}" target="_blank" rel="noopener noreferrer" title="Bagikan ke WhatsApp" style="width:34px;height:34px;border-radius:999px;display:inline-flex;align-items:center;justify-content:center;background:#25d366;color:#fff;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M20.52 3.48A11.92 11.92 0 0 0 12.04 0C5.48 0 .14 5.34.14 11.9c0 2.1.55 4.16 1.6 5.97L0 24l6.3-1.65a11.9 11.9 0 0 0 5.74 1.46h.01c6.56 0 11.9-5.34 11.9-11.9 0-3.18-1.24-6.17-3.43-8.43ZM12.05 21.8h-.01a9.9 9.9 0 0 1-5.04-1.38l-.36-.22-3.74.98 1-3.65-.24-.37A9.9 9.9 0 0 1 2.15 11.9c0-5.46 4.44-9.9 9.9-9.9a9.84 9.84 0 0 1 7.01 2.91 9.84 9.84 0 0 1 2.9 7c0 5.45-4.44 9.89-9.9 9.89Zm5.44-7.42c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.16-.17.2-.35.22-.64.08-.3-.15-1.26-.47-2.4-1.48-.88-.78-1.48-1.76-1.65-2.06-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.03-.52-.07-.15-.67-1.61-.91-2.21-.24-.58-.49-.5-.67-.51l-.57-.01c-.2 0-.52.08-.79.38-.27.3-1.04 1.02-1.04 2.48 0 1.46 1.07 2.88 1.22 3.08.15.2 2.1 3.2 5.08 4.49.71.31 1.26.49 1.69.62.71.23 1.36.2 1.87.12.57-.08 1.76-.72 2.01-1.42.25-.69.25-1.28.17-1.42-.07-.12-.27-.2-.57-.35Z"/></svg>
                </a>
                <a href="https://t.me/share/url?url={{ $shareUrlEncoded }}&text={{ $shareTitleEncoded }}" target="_blank" rel="noopener noreferrer" title="Bagikan ke Telegram" style="width:34px;height:34px;border-radius:999px;display:inline-flex;align-items:center;justify-content:center;background:#2aabee;color:#fff;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 0C5.37 0 0 5.37 0 12s5.37 12 12 12 12-5.37 12-12S18.63 0 12 0Zm5.62 8.2-1.97 9.29c-.15.66-.54.82-1.1.51l-3.04-2.24-1.47 1.41c-.16.16-.3.3-.6.3l.22-3.13 5.7-5.15c.25-.22-.05-.34-.38-.12l-7.05 4.44-3.04-.95c-.66-.2-.67-.66.14-.98l11.9-4.59c.56-.2 1.04.13.86.97Z"/></svg>
                </a>
                <button type="button" data-copy-link="{{ $shareUrl }}" title="Salin link" style="width:34px;height:34px;border-radius:999px;display:inline-flex;align-items:center;justify-content:center;border:1px solid var(--btn-ghost-border);background:transparent;color:var(--btn-ghost-text);cursor:pointer;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M13.19 8.69a4.5 4.5 0 0 1 1.24 7.24l-4.5 4.5a4.5 4.5 0 0 1-6.36-6.36l1.76-1.76"/><path d="m10.81 15.31-1.76 1.76a4.5 4.5 0 1 1-6.36-6.36l4.5-4.5a4.5 4.5 0 0 1 6.36 6.36l-1.75 1.75"/></svg>
                </button>
            </div>
        </div>

        @if($post->coverImageUrl())
            <figure style="margin:10px 0 0;">
                <img src="{{ $post->coverImageUrl() }}" alt="{{ $post->image_caption ?: $post->title }}" style="width:100%;max-height:430px;object-fit:cover;border-radius:12px;">
                @if($post->image_caption || $post->image_source)
                    <figcaption class="meta" style="margin-top:8px;">
                        @if($post->image_caption)
                            <span>{{ $post->image_caption }}</span>
                        @endif
                        @if($post->image_source)
                            <span class="dot">&middot;</span>
                            @if($post->image_source_url)
                                <a href="{{ $post->image_source_url }}" target="_blank" rel="noopener nofollow">Sumber: {{ $post->image_source }}</a>
                            @else
                                <span>Sumber: {{ $post->image_source }}</span>
                            @endif
                        @endif
                    </figcaption>
                @endif
            </figure>
        @endif

        <div class="article-body" style="margin-top: 22px;">
            {!! $post->content !!}
        </div>

        @if($post->tags->isNotEmpty())
            <div style="margin-top: 16px; display: flex; gap: 8px; flex-wrap: wrap;">
                @foreach($post->tags as $topic)
                    <a class="badge" href="{{ route('topics.show', $topic->slug) }}">{{ $topic->name }}</a>
                @endforeach
            </div>
        @endif
    </article>

    <section class="section">
        <div class="section-head"><h2>Berita Terkait</h2></div>
        <div class="grid grid-3">
            @forelse($relatedPosts as $related)
                @include('partials.post-card', ['post' => $related])
            @empty
                <p>Belum ada berita terkait.</p>
            @endforelse
        </div>
    </section>

    <script>
        document.addEventListener('click', async (event) => {
            const btn = event.target.closest('[data-copy-link]');
            if (!btn) return;
            const link = btn.getAttribute('data-copy-link');
            if (!link) return;
            try {
                await navigator.clipboard.writeText(link);
                const original = btn.title;
                btn.title = 'Link disalin';
                setTimeout(() => { btn.title = original; }, 1200);
            } catch (_) {
                window.prompt('Salin link berikut:', link);
            }
        });
    </script>
@endsection
