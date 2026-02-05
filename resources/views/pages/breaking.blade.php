@php
    $seoTitle = 'Breaking News - Sebelas';
    $seoDescription = 'Kumpulan breaking news terbaru.';
@endphp

@extends('layouts.app')

@section('content')
    <section class="card">
        <span class="badge">Breaking News</span>
        <h1>Breaking News</h1>
        <p class="muted">Berita penting terbaru dalam 24 jam terakhir.</p>
    </section>

    <section class="section">
        <div class="section-head"><h2>Update Breaking</h2></div>
        <div class="grid grid-3">
            @forelse($posts as $post)
                @include('partials.post-card', ['post' => $post])
            @empty
                <p>Belum ada breaking news.</p>
            @endforelse
        </div>
        <div style="margin-top: 16px;">{{ $posts->links('components.pagination') }}</div>
    </section>
@endsection

