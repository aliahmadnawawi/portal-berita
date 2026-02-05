@php
    $seoTitle = $seoTitle ?? ($heading . ' - Sebelas');
    $seoDescription = $seoDescription ?? ($intro ?? 'Informasi Sebelas.');
@endphp

@extends('layouts.app')

@section('content')
    <section class="section">
        <article class="card" style="max-width: 900px; margin: 0 auto;">
            <div class="section-head" style="margin-bottom: 12px;">
                <h2>{{ $heading }}</h2>
            </div>
            @if(!empty($intro))
                <p class="muted" style="margin-top: 0; margin-bottom: 16px; font-size: 15px;">{{ $intro }}</p>
            @endif

            <div style="display: grid; gap: 14px;">
                @foreach(($sections ?? []) as $section)
                    <div style="border: 1px solid var(--border); border-radius: 12px; padding: 14px;">
                        <h3 style="margin: 0 0 8px; font-size: 18px;">{{ $section['title'] }}</h3>
                        <p style="margin: 0; color: var(--muted); line-height: 1.7;">{{ $section['text'] }}</p>
                    </div>
                @endforeach
            </div>
        </article>
    </section>
@endsection

