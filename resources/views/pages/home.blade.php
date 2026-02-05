@php
    $seoTitle = 'Sebelas - Update Terkini';
    $seoDescription = 'Sebelas dengan channel, trending, breaking news, dan profil penulis.';
@endphp

@extends('layouts.app')

@section('content')
    <style>
        .home-hero { display:grid; grid-template-columns: minmax(0, 2fr) minmax(0, 1fr); gap:20px; }
        .headline-main { padding:0; overflow:hidden; }
        .headline-cover { width:100%; aspect-ratio:16/9; object-fit:cover; display:block; }
        .headline-body { padding:16px; }
        .trending-panel .section-head { margin-bottom:6px; }
        .trending-list { margin:0; padding:0; list-style:none; }
        .trending-item { border-bottom:1px dashed var(--border); padding:11px 0; }
        .trending-item:last-child { border-bottom:0; }
        .trending-item a { font-weight:700; line-height:1.35; display:block; margin-bottom:5px; }
        .more-link { display:inline-flex; align-items:center; gap:8px; font-size:14px; font-weight:600; color:var(--teal-dark); }
        .more-link:hover { color: var(--teal); }

        .channel-section { border:1px solid var(--border); border-radius:14px; background:var(--surface); padding:16px; box-shadow:0 6px 18px rgba(0, 72, 66, 0.05); margin-bottom:22px; }
        .channel-section:last-of-type { margin-bottom:0; }
        .channel-grid { display:grid; grid-template-columns: minmax(0, 1.2fr) minmax(0, 1fr) minmax(0, 1fr); gap:16px; }

        .channel-hero { padding:0; overflow:hidden; }
        .channel-hero-image { width:100%; aspect-ratio:5/7; object-fit:cover; display:block; }
        .channel-hero-body { padding:14px; }
        .channel-hero-title { margin:0 0 8px; font-size:24px; line-height:1.22; }

        .channel-panel { border:1px solid var(--border); border-radius:12px; overflow:hidden; }
        .channel-panel-head { padding:10px 12px; border-bottom:1px solid var(--border); background:color-mix(in srgb, var(--surface) 82%, var(--paper) 18%); }
        .channel-panel-head h3 {
            margin:0;
            font-size:17px;
            line-height:1.2;
            padding-left:10px;
            border-left:4px solid #DC1641;
        }
        .channel-list { list-style:none; margin:0; padding:12px; display:grid; gap:12px; }
        .channel-list-item { padding:12px; border:1px solid var(--line-soft); border-radius:10px; background:color-mix(in srgb, var(--surface) 90%, var(--paper) 10%); }
        .channel-list-item a { display:block; font-weight:600; line-height:1.35; margin-bottom:6px; }
        .channel-meta { display:flex; align-items:center; gap:6px; flex-wrap:wrap; font-size:12px; color:var(--muted); }

        .latest-item { display:grid; grid-template-columns: minmax(0, 1fr) 86px; gap:10px; align-items:start; }
        .latest-item .thumb { width:86px; aspect-ratio:1/1; object-fit:cover; border-radius:8px; background:#edf6f5; }
        .latest-item .latest-title { font-weight:600; line-height:1.35; }

        @media (max-width: 1024px) {
            .channel-grid { grid-template-columns: 1fr; }
        }
        @media (max-width: 900px) {
            .home-hero { grid-template-columns:1fr; }
            .channel-hero-title { font-size:20px; }
            .channel-section { padding:12px; }
            .channel-grid { gap:14px; }
            .section-head { padding-inline: 4px; }
            .channel-panel-head { padding:10px 14px; }
            .channel-list { padding:10px; gap:10px; }
        }
    </style>

    <section class="home-hero">
        @if($headline)
            <article class="card headline-main">
                <a href="{{ route('posts.show', ['username' => $headline->author->username, 'slug' => $headline->slug]) }}">
                    @if($headline->coverImageUrl())
                        <img class="headline-cover" src="{{ $headline->coverImageUrl() }}" alt="{{ $headline->title }}">
                    @else
                        <img class="headline-cover" src="{{ asset('assets/images/news-dummy.svg') }}" alt="{{ $headline->title }}">
                    @endif
                </a>
                <div class="headline-body">
                    <h1 style="margin-top:0;">
                        <a href="{{ route('posts.show', ['username' => $headline->author->username, 'slug' => $headline->slug]) }}">{{ $headline->title }}</a>
                    </h1>
                    <p class="muted text-clamp-2">{{ $headline->excerpt }}</p>
                    <div class="meta">
                        <span><a href="{{ route('authors.show', $headline->author->username) }}">{{ $headline->author->name }}</a></span>
                        <span class="dot">&middot;</span>
                        <span>{{ optional($headline->published_at)->translatedFormat('d F Y H:i') }} WIB</span>
                        <span class="dot">&middot;</span>
                        <span><a href="{{ route('channels.show', $headline->category->slug) }}">{{ $headline->category->name }}</a></span>
                    </div>
                </div>
            </article>
        @endif

        <aside class="card trending-panel">
            <div class="section-head">
                <h2>Trending</h2>
                <a class="more-link" href="{{ route('trending.index') }}">
                    <span>Lihat lainnya</span>
                    <span>&rarr;</span>
                </a>
            </div>
            <ul class="trending-list">
                @forelse($trendingPosts as $post)
                    <li class="trending-item">
                        <a href="{{ route('posts.show', ['username' => $post->author->username, 'slug' => $post->slug]) }}">{{ $post->title }}</a>
                        <div class="meta">
                            <a href="{{ route('authors.show', $post->author->username) }}">{{ $post->author->name }}</a>
                            <span class="dot">&middot;</span>
                            <span>{{ optional($post->published_at)->diffForHumans() }}</span>
                        </div>
                    </li>
                @empty
                    <li class="trending-item">Belum ada berita trending.</li>
                @endforelse
            </ul>
        </aside>
    </section>

    <section class="section">
        <div class="section-head">
            <h2>Breaking News</h2>
            <a class="more-link" href="{{ route('breaking.index') }}">
                <span>Lihat lainnya</span>
                <span>&rarr;</span>
            </a>
        </div>
        <div class="grid grid-3">
            @forelse($breakingNews as $post)
                @include('partials.post-card', ['post' => $post, 'showBadge' => false])
            @empty
                <p>Belum ada breaking news.</p>
            @endforelse
        </div>
    </section>

    <section class="section">
        <div class="section-head">
            <h2>Channel Populer</h2>
            <a class="more-link" href="{{ route('channels.index') }}">
                <span>Lihat lainnya</span>
                <span>&rarr;</span>
            </a>
        </div>
        <div class="grid grid-3">
            @foreach($popularChannels->take(3) as $channel)
                <a class="card" href="{{ route('channels.show', $channel->slug) }}">
                    <h3 class="title-clamp-2">{{ $channel->name }}</h3>
                    <p class="muted text-clamp-2">{{ $channel->description }}</p>
                    <p class="meta">{{ $channel->posts_count }} artikel</p>
                </a>
            @endforeach
        </div>
    </section>

    <section class="section">
        <div class="section-head">
            <h2>Berita Terbaru</h2>
            <a class="more-link" href="{{ route('search.index') }}">
                <span>Lihat lainnya</span>
                <span>&rarr;</span>
            </a>
        </div>
        <div class="grid grid-3">
            @foreach($latestPosts as $post)
                @include('partials.post-card', ['post' => $post, 'showBadge' => false])
            @endforeach
        </div>
    </section>

    @foreach($channelBlocks as $block)
        @php
            $channel = $block['channel'];
            $headlinePost = $block['headline'];
            $trending = $block['trending'];
            $latest = $block['latest'];
        @endphp
        <section class="section channel-section">
            <div class="section-head">
                <h2>{{ $channel->name }}</h2>
                <a class="more-link" href="{{ route('channels.show', $channel->slug) }}">
                    <span>Lihat lainnya</span>
                    <span>&rarr;</span>
                </a>
            </div>

            <div class="channel-grid">
                <article class="card channel-hero">
                    <a href="{{ route('posts.show', ['username' => $headlinePost->author->username, 'slug' => $headlinePost->slug]) }}">
                        @if($headlinePost->coverImageUrl())
                            <img class="channel-hero-image" src="{{ $headlinePost->coverImageUrl() }}" alt="{{ $headlinePost->title }}">
                        @else
                            <img class="channel-hero-image" src="{{ asset('assets/images/news-dummy.svg') }}" alt="{{ $headlinePost->title }}">
                        @endif
                    </a>
                    <div class="channel-hero-body">
                        <h3 class="channel-hero-title">
                            <a href="{{ route('posts.show', ['username' => $headlinePost->author->username, 'slug' => $headlinePost->slug]) }}">{{ $headlinePost->title }}</a>
                        </h3>
                        <div class="channel-meta">
                            <span>{{ $headlinePost->author->name }}</span>
                            <span class="dot">&middot;</span>
                            <span>{{ optional($headlinePost->published_at)->diffForHumans() }}</span>
                        </div>
                    </div>
                </article>

                <aside class="channel-panel">
                    <div class="channel-panel-head">
                        <h3>Trending di {{ $channel->name }}</h3>
                    </div>
                    <ul class="channel-list">
                        @forelse($trending as $post)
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
                        @forelse($latest as $post)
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
        </section>
    @endforeach
@endsection
