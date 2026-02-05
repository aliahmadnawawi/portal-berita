@php
    $isArchive = request()->routeIs('archive.index');
    $seoTitle = $isArchive
        ? ($query ? "Arsip: {$query}" : 'Arsip Berita')
        : ($query ? "Hasil Pencarian: {$query}" : 'Pencarian Berita');
    $seoDescription = $isArchive
        ? ($query ? "Arsip berita untuk kata kunci {$query}." : 'Jelajahi arsip berita Sebelas.')
        : ($query ? "Hasil pencarian berita untuk kata kunci {$query}." : 'Cari berita, channel, topik, dan penulis.');
@endphp

@extends('layouts.app')

@section('content')
    <section class="card">
        <span class="badge">{{ $isArchive ? 'Arsip' : 'Pencarian' }}</span>
        <h1>{{ $query ? ($isArchive ? "Arsip untuk: {$query}" : "Hasil untuk: {$query}") : ($isArchive ? 'Arsip Berita' : 'Cari Berita') }}</h1>
        <form method="GET" action="{{ $isArchive ? route('archive.index') : route('search.index') }}" style="max-width:520px;">
            <input type="search" name="q" value="{{ $query }}" placeholder="Cari judul, penulis, channel, topik...">
        </form>
    </section>

    <section class="section">
        <div class="section-head"><h2>{{ $isArchive ? 'Hasil Arsip' : 'Hasil Pencarian' }}</h2></div>
        <div class="grid grid-3">
            @forelse($posts as $post)
                @include('partials.post-card', ['post' => $post])
            @empty
                <p>Tidak ada hasil untuk pencarian ini.</p>
            @endforelse
        </div>
        <div style="margin-top:16px;">{{ $posts->links('components.pagination') }}</div>
    </section>
@endsection
