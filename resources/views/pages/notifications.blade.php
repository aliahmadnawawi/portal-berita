@php
    $seoTitle = 'Notifikasi';
    $seoDescription = 'Notifikasi terbaru dari Sebelas.';
@endphp

@extends('layouts.app')

@section('content')
    <section class="card">
        <span class="badge">Notifikasi</span>
        <h1>Update Terbaru</h1>
        <p class="muted">Daftar update terbaru untuk akun dan berita.</p>
    </section>

    <section class="section">
        <div class="card">
            @forelse($items as $item)
                <a href="{{ $item->url }}" style="display:block;padding:12px 0;border-bottom:1px dashed #e6efee;">
                    <strong>{{ $item->title }}</strong>
                    <div class="meta" style="margin-top:4px;">{{ optional($item->time)->diffForHumans() ?? '-' }}</div>
                </a>
            @empty
                <p>Belum ada notifikasi.</p>
            @endforelse
        </div>
    </section>
@endsection

