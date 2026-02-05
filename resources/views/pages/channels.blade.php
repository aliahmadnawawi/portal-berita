@php
    $seoTitle = 'Semua Channel - Sebelas';
    $seoDescription = 'Daftar semua channel berita di Sebelas.';
@endphp

@extends('layouts.app')

@section('content')
    <section class="section">
        <div class="section-head">
            <h2>Semua Channel</h2>
        </div>
        <div class="grid grid-3">
            @forelse($channels as $channel)
                <a class="card" href="{{ route('channels.show', $channel->slug) }}">
                    <h3 class="title-clamp-2">{{ $channel->name }}</h3>
                    <p class="muted text-clamp-2">{{ $channel->description }}</p>
                    <p class="meta">{{ $channel->posts_count }} artikel</p>
                </a>
            @empty
                <p>Belum ada channel.</p>
            @endforelse
        </div>
        <div style="margin-top: 16px;">{{ $channels->links('components.pagination') }}</div>
    </section>
@endsection
