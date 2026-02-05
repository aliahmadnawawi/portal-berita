@php
    $seoTitle = 'Artikel Penulis';
@endphp

@extends('layouts.app')

@section('content')
    <section class="card" style="display: flex; justify-content: space-between; align-items: center; gap: 12px;">
        <div>
            <span class="badge">Penulis</span>
            <h1>Artikel Saya</h1>
        </div>
        <a class="btn" href="{{ route('writer.posts.create') }}">Tulis Artikel</a>
    </section>

    <section class="section">
        <div class="grid">
            @forelse($posts as $post)
                <article class="card">
                    <div class="meta">
                        <span class="badge">{{ strtoupper($post->status) }}</span>
                        <span>{{ $post->updated_at->translatedFormat('d M Y H:i') }}</span>
                    </div>
                    <h3>{{ $post->title }}</h3>
                    <p class="muted">{{ $post->excerpt }}</p>
                    @if($post->status === 'published')
                        <span class="help">Artikel sudah dipublikasikan, tidak bisa diedit.</span>
                    @else
                        <a href="{{ route('writer.posts.edit', $post) }}">Edit Artikel</a>
                    @endif
                </article>
            @empty
                <p>Belum ada artikel.</p>
            @endforelse
        </div>
        <div style="margin-top: 16px;">{{ $posts->links('components.pagination') }}</div>
    </section>
@endsection
