@php
    $seoTitle = "Topik {$tag->name} - Sebelas";
    $seoDescription = "Daftar artikel dengan topik {$tag->name}.";
@endphp

@extends('layouts.app')

@section('content')
    <section class="card">
        <span class="badge">Topik</span>
        <h1>{{ $tag->name }}</h1>
        <p class="muted">Semua artikel dengan topik ini.</p>
    </section>

    <section class="section">
        <div class="section-head"><h2>Artikel Topik</h2></div>
        <div class="grid grid-3">
            @forelse($posts as $post)
                @include('partials.post-card', ['post' => $post])
            @empty
                <p>Belum ada artikel untuk topik ini.</p>
            @endforelse
        </div>
        <div style="margin-top: 16px;">{{ $posts->links('components.pagination') }}</div>
    </section>
@endsection

