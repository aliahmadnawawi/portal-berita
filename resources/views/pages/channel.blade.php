@php
    $seoTitle = "Channel {$channel->name} - Sebelas";
    $seoDescription = $channel->description ?: "Kumpulan berita pada channel {$channel->name}.";
    $channelSlug = strtolower((string) $channel->slug);
    $channelName = strtolower((string) $channel->name);
    $isNewsChannel = $channelSlug === 'news';
    $channelAccent = match (true) {
        $channelSlug === 'news' => null,
        $channelSlug === 'creator' => '#DD1641',
        $channelSlug === 'hikmah' => '#1C5E20',
        $channelSlug === 'indonesia' => '#0E47A1',
        $channelSlug === 'digital' => '#FF99C1',
        $channelSlug === 'bisnis' => '#795547',
        $channelSlug === 'media' => '#1D1D1D',
        $channelSlug === 'bot' => '#FF7346',
        $channelSlug === 'tekno-sains' => '#607D8B',
        $channelSlug === 'store' => '#880E4F',
        $channelSlug === 'tutorial', $channelSlug === 'tutotial' => '#4B1A26',
        $channelSlug === 'arsip', $channelSlug === 'archive', str_contains($channelName, 'arsip') => '#757575',
        default => '#00B8AE',
    };
@endphp

@extends('layouts.app')

@section('content')
    <style>
        .channel-page-wrap { border:1px solid var(--border); border-radius:14px; background:var(--surface); padding:16px; box-shadow:0 6px 18px rgba(0, 72, 66, 0.05); }
        .channel-grid { display:grid; grid-template-columns: minmax(0, 1.2fr) minmax(0, 1fr) minmax(0, 1fr); gap:16px; }
        .channel-hero { padding:0; overflow:hidden; }
        .channel-hero-image { width:100%; aspect-ratio:5/7; object-fit:cover; display:block; }
        .channel-hero-body { padding:14px; }
        .channel-hero-title { margin:0 0 8px; font-size:24px; line-height:1.22; }
        .channel-panel { border:1px solid color-mix(in srgb, var(--accent) 24%, var(--border)); border-radius:12px; overflow:hidden; }
        .channel-panel-head { padding:10px 12px; border-bottom:1px solid var(--border); background:color-mix(in srgb, var(--surface) 82%, var(--paper) 18%); }
        .channel-panel-head h3 { margin:0; font-size:17px; line-height:1.2; padding-left:10px; border-left:4px solid var(--accent); color: var(--accent); }
        :root[data-theme="dark"] .channel-panel-head {
            background: color-mix(in srgb, var(--surface) 76%, #000 24%);
            border-bottom-color: color-mix(in srgb, var(--accent) 28%, var(--border));
        }
        :root[data-theme="dark"] .channel-panel-head h3 {
            color: #fff;
        }
        .channel-list { list-style:none; margin:0; padding:12px; display:grid; gap:12px; }
        .channel-list-item { padding:12px; border:1px solid color-mix(in srgb, var(--accent) 16%, var(--line-soft)); border-radius:10px; background:color-mix(in srgb, var(--surface) 90%, var(--paper) 10%); }
        .channel-list-item a { display:block; font-weight:600; line-height:1.35; margin-bottom:6px; }
        .channel-meta { display:flex; align-items:center; gap:6px; flex-wrap:wrap; font-size:12px; color:var(--muted); }
        .latest-item { display:grid; grid-template-columns: minmax(0, 1fr) 86px; gap:10px; align-items:start; }
        .latest-item .thumb { width:86px; aspect-ratio:1/1; object-fit:cover; border-radius:8px; background:#edf6f5; }
        .latest-item .latest-title { font-weight:600; line-height:1.35; }
        :root:not([data-theme="dark"]) .channel-main-head h2,
        :root:not([data-theme="dark"]) .channel-all-head h2 { color: var(--accent); }
        @media (max-width: 1024px) { .channel-grid { grid-template-columns:1fr; } }
        @media (max-width: 900px) {
            .channel-hero-title { font-size:20px; }
            .channel-page-wrap { padding:12px; }
            .channel-grid { gap:14px; }
            .section-head { padding-inline: 4px; }
            .channel-panel-head { padding:10px 14px; }
            .channel-list { padding:10px; gap:10px; }
        }
        @if($isNewsChannel)
        :root:not([data-theme="dark"]) .channel-main-head h2,
        :root:not([data-theme="dark"]) .channel-all-head h2,
        :root:not([data-theme="dark"]) .channel-panel-head h3 { color: var(--ink) !important; }
        @endif
    </style>

    <section class="section channel-page-wrap">
        <div class="section-head channel-main-head">
            <h2>{{ $channel->name }}</h2>
            <a class="more-link" href="{{ route('channels.index') }}">
                <span>Lihat channel lain</span>
                <span>&rarr;</span>
            </a>
        </div>

        @if($headline)
            <div class="channel-grid">
                <article class="card channel-hero">
                    <a href="{{ route('posts.show', ['username' => $headline->author->username, 'slug' => $headline->slug]) }}">
                        @if($headline->coverImageUrl())
                            <img class="channel-hero-image" src="{{ $headline->coverImageUrl() }}" alt="{{ $headline->title }}">
                        @else
                            <img class="channel-hero-image" src="{{ asset('assets/images/news-dummy.svg') }}" alt="{{ $headline->title }}">
                        @endif
                    </a>
                    <div class="channel-hero-body">
                        <h1 class="channel-hero-title">
                            <a href="{{ route('posts.show', ['username' => $headline->author->username, 'slug' => $headline->slug]) }}">{{ $headline->title }}</a>
                        </h1>
                        <div class="channel-meta">
                            <span>{{ $headline->author->name }}</span>
                            <span class="dot">&middot;</span>
                            <span>{{ optional($headline->published_at)->diffForHumans() }}</span>
                        </div>
                    </div>
                </article>

                <aside class="channel-panel">
                    <div class="channel-panel-head">
                        <h3>Trending di {{ $channel->name }}</h3>
                    </div>
                    <ul class="channel-list">
                        @forelse($trendingPosts as $post)
                            <li class="channel-list-item">
                                <a href="{{ route('posts.show', ['username' => $post->author->username, 'slug' => $post->slug]) }}">{{ $post->title }}</a>
                                <div class="channel-meta">
                                    <span>{{ $post->author->name }}</span>
                                    <span class="dot">&middot;</span>
                                    <span>{{ optional($post->published_at)->diffForHumans() }}</span>
                                </div>
                            </li>
                        @empty
                            <li class="channel-list-item">Belum ada artikel trending.</li>
                        @endforelse
                    </ul>
                </aside>

                <aside class="channel-panel">
                    <div class="channel-panel-head">
                        <h3>Terbaru di {{ $channel->name }}</h3>
                    </div>
                    <ul class="channel-list">
                        @forelse($latestPosts as $post)
                            <li class="channel-list-item latest-item">
                                <div>
                                    <a class="latest-title" href="{{ route('posts.show', ['username' => $post->author->username, 'slug' => $post->slug]) }}">{{ $post->title }}</a>
                                    <div class="channel-meta">
                                        <span>{{ $post->author->name }}</span>
                                        <span class="dot">&middot;</span>
                                        <span>{{ optional($post->published_at)->diffForHumans() }}</span>
                                    </div>
                                </div>
                                <a href="{{ route('posts.show', ['username' => $post->author->username, 'slug' => $post->slug]) }}">
                                    @if($post->coverImageUrl())
                                        <img class="thumb" src="{{ $post->coverImageUrl() }}" alt="{{ $post->title }}">
                                    @else
                                        <img class="thumb" src="{{ asset('assets/images/news-dummy.svg') }}" alt="{{ $post->title }}">
                                    @endif
                                </a>
                            </li>
                        @empty
                            <li class="channel-list-item">Belum ada artikel terbaru.</li>
                        @endforelse
                    </ul>
                </aside>
            </div>
        @else
            <p>Belum ada artikel pada channel ini.</p>
        @endif
    </section>

    <section class="section">
        <div class="section-head channel-all-head"><h2>Semua Artikel {{ $channel->name }}</h2></div>
        <div class="grid grid-3">
            @forelse($posts as $post)
                @include('partials.post-card', ['post' => $post])
            @empty
                <p>Belum ada artikel pada channel ini.</p>
            @endforelse
        </div>
        <div style="margin-top: 16px;">{{ $posts->links('components.pagination') }}</div>
    </section>
@endsection
