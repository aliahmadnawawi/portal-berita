@php
    $seoTitle = 'Pengaturan Channel & Topik';
@endphp

@extends('layouts.app')

@section('content')
    @include('admin.partials.nav')
    <x-admin.card-section
        badge="Admin"
        title="Kelola Channel & Topik"
    />

    <section class="section">
        <x-admin.page-grid :cols="3">
        <article class="card">
            <h3>Tambah Channel</h3>
            <x-admin.form class="taxonomy-form" :action="route('admin.settings.taxonomy.channels.store')">
                <x-admin.field label="Nama Channel">
                    <input type="text" name="name" required>
                </x-admin.field>
                <x-admin.field label="Slug (opsional)">
                    <input type="text" name="slug">
                </x-admin.field>
                <x-admin.field label="Deskripsi">
                    <textarea name="description" rows="3"></textarea>
                </x-admin.field>
                <x-admin.action-bar sticky class="taxonomy-sticky-actions">
                    <button class="btn" type="submit">Tambah Channel</button>
                </x-admin.action-bar>
            </x-admin.form>
        </article>

        <article class="card">
            <h3>Tambah Topik</h3>
            <x-admin.form class="taxonomy-form" :action="route('admin.settings.taxonomy.topics.store')">
                <x-admin.field label="Nama Topik">
                    <input type="text" name="name" required>
                </x-admin.field>
                <x-admin.field label="Slug (opsional)">
                    <input type="text" name="slug">
                </x-admin.field>
                <x-admin.action-bar sticky class="taxonomy-sticky-actions">
                    <button class="btn" type="submit">Tambah Topik</button>
                </x-admin.action-bar>
            </x-admin.form>
        </article>

        <article class="card">
            <h3>Daftar Channel</h3>
            <div class="meta taxonomy-list">
                @foreach($channels as $channel)
                    <div class="taxonomy-item">
                        <strong>{{ $channel->name }}</strong> <span class="muted">/{{ $channel->slug }}</span>
                    </div>
                @endforeach
            </div>
        </article>
        </x-admin.page-grid>
    </section>

    <section class="section">
        <article class="card">
            <h3>Daftar Topik</h3>
            <div class="topic-list">
                @foreach($topics as $topic)
                    <span class="badge">{{ $topic->name }}</span>
                @endforeach
            </div>
        </article>
    </section>
@endsection


