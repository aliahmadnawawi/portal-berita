@php
    $seoTitle = 'Trending - Sebelas';
    $seoDescription = 'Berita paling trending berdasarkan pembacaan tertinggi.';
@endphp

@extends('layouts.app')

@section('content')
    <section class="card">
        <span class="badge">Trending</span>
        <h1>Trending</h1>
        <p class="muted">Berita terpopuler hari ini.</p>
    </section>

    <section class="section">
        <div class="section-head"><h2>Daftar Trending</h2></div>
        <div class="grid grid-3">
            @forelse($posts as $post)
                @include('partials.post-card', ['post' => $post])
            @empty
                <p>Belum ada artikel trending.</p>
            @endforelse
        </div>
        <div style="margin-top: 16px;">{{ $posts->links('components.pagination') }}</div>
    </section>
@endsection

