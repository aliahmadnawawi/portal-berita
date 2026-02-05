@php
    $seoTitle = "Artikel {$author->name} - Sebelas";
    $seoDescription = $author->bio ?: "Profil dan artikel {$author->name}.";
@endphp

@extends('layouts.app')

@section('content')
    <style>
        .author-shell { background: var(--surface); border: 1px solid var(--border); border-radius: 14px; overflow: hidden; }
        .author-cover { width: 100%; height: 230px; object-fit: cover; display: block; background: linear-gradient(130deg, #dff7f4 0%, #f1fcfb 70%); }
        .author-head { padding: 0 20px 18px; }
        .author-avatar-wrap { margin-top: -42px; }
        .author-avatar { width: 96px; height: 96px; border-radius: 999px; object-fit: cover; border: 4px solid var(--surface); background: #e5f2f1; }
        .author-name { margin: 10px 0 6px; font-size: 27px; line-height: 1.2; display: flex; align-items: center; gap: 6px; }
        .author-meta { color: var(--muted); font-size: 13px; display: flex; align-items: center; gap: 8px; flex-wrap: wrap; margin-bottom: 12px; }
        .author-actions { display: flex; gap: 8px; flex-wrap: wrap; margin: 12px 0; }
        .author-tabbar { display: flex; border-top: 1px solid var(--border); border-bottom: 1px solid var(--border); background: color-mix(in srgb, var(--surface) 92%, var(--paper) 8%); }
        .author-tab { border: 0; background: transparent; color: var(--muted); padding: 12px 16px; font-size: 13px; font-weight: 700; cursor: pointer; }
        .author-tab.active { color: var(--teal-dark); border-bottom: 2px solid var(--teal); }
        .author-content { padding: 16px 20px 20px; }
        .author-content-pane { display: none; }
        .author-content-pane.active { display: block; }
        .author-empty { border: 1px dashed var(--border); border-radius: 12px; padding: 20px; text-align: center; color: var(--muted); }
        .author-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 14px; }
        .author-about-list { display: grid; gap: 10px; }
        .author-about-item { border: 1px solid var(--border); border-radius: 10px; padding: 12px 14px; }
        .author-about-label { font-size: 12px; color: var(--muted); margin-bottom: 4px; display: block; }
        .author-about-value { font-size: 14px; color: var(--text); font-weight: 600; }
        @media (max-width: 900px) {
            .author-cover { height: 180px; }
            .author-name { font-size: 23px; }
            .author-grid { grid-template-columns: 1fr; }
            .author-head { padding: 0 14px 14px; }
            .author-content { padding: 14px; }
        }
    </style>

    <section class="author-shell">
        @if($author->bannerPhotoUrl())
            <img class="author-cover" src="{{ $author->bannerPhotoUrl() }}" alt="Banner {{ $author->name }}">
        @else
            <div class="author-cover"></div>
        @endif

        <div class="author-head">
            <div class="author-avatar-wrap">
                @if($author->profilePhotoUrl())
                    <img class="author-avatar" src="{{ $author->profilePhotoUrl() }}" alt="{{ $author->name }}">
                @else
                    <div class="author-avatar" style="display:flex;align-items:center;justify-content:center;font-size:33px;font-weight:700;color:#2f6865;">
                        {{ strtoupper(substr($author->name, 0, 1)) }}
                    </div>
                @endif
            </div>

            <h1 class="author-name">
                {{ $author->name }}
                @if($author->is_verified)
                    <img alt="verified-round" width="14" height="14" src="{{ asset('assets/icons/verified-round.svg') }}">
                @endif
            </h1>

            <div class="author-meta">
                <span>{{ '@' . $author->username }}</span>
                <span>&middot;</span>
                <span>{{ $posts->total() }} Konten</span>
            </div>

            @if($author->bio)
                <p class="muted" style="margin:0;">{{ $author->bio }}</p>
            @endif

            @auth
                @if(auth()->id() === $author->id)
                    <div class="author-actions">
                        <a class="btn-ghost" href="{{ route('writer.dashboard') }}">Statistik Konten</a>
                        <a class="btn-ghost" href="{{ route('writer.profile.edit') }}">Ubah Profil</a>
                    </div>
                @endif
            @endauth
        </div>

        <div class="author-tabbar">
            <button class="author-tab active" type="button" data-tab-target="author-content-posts">Konten</button>
            <button class="author-tab" type="button" data-tab-target="author-content-about">Tentang</button>
        </div>

        <div class="author-content">
            <div id="author-content-posts" class="author-content-pane active">
                @if($posts->count() > 0)
                    <div class="author-grid">
                        @foreach($posts as $post)
                            @include('partials.post-card', ['post' => $post])
                        @endforeach
                    </div>
                    <div style="margin-top:16px;">{{ $posts->links('components.pagination') }}</div>
                @else
                    <div class="author-empty">
                        <strong>Belum ada konten</strong>
                        <p style="margin:8px 0 0;">Konten penulis akan muncul di sini setelah dipublikasikan.</p>
                    </div>
                @endif
            </div>

            <div id="author-content-about" class="author-content-pane">
                <div class="author-about-list">
                    <div class="author-about-item">
                        <span class="author-about-label">Bergabung</span>
                        <span class="author-about-value">{{ optional($author->created_at)->translatedFormat('d F Y') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        (function () {
            const tabs = document.querySelectorAll('.author-tab[data-tab-target]');
            const panes = document.querySelectorAll('.author-content-pane');
            if (!tabs.length || !panes.length) return;

            tabs.forEach((tab) => {
                tab.addEventListener('click', () => {
                    const targetId = tab.getAttribute('data-tab-target');
                    tabs.forEach((t) => t.classList.remove('active'));
                    panes.forEach((p) => p.classList.remove('active'));
                    tab.classList.add('active');
                    const targetPane = document.getElementById(targetId);
                    if (targetPane) targetPane.classList.add('active');
                });
            });
        })();
    </script>
@endsection
