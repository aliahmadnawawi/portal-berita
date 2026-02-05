@php
    $seoTitle = 'Edit Postingan Admin';
    $postStatuses = \App\Models\Post::STATUSES;
@endphp

@extends('layouts.app')

@section('content')
    @include('admin.partials.nav')

    <x-admin.card-section
        badge="Konten"
        title="Edit Postingan"
        subtitle="Perbarui isi, SEO, dan metadata artikel."
    />

    <section class="section">
        <x-admin.form class="card admin-form" :action="route('admin.content.update', $post)" method="PUT" enctype="multipart/form-data">
            <x-admin.field label="Judul" for="title">
                <input id="title" type="text" name="title" value="{{ old('title', $post->title) }}" required>
            </x-admin.field>

            <x-admin.field label="Ringkasan" for="excerpt">
                <textarea id="excerpt" name="excerpt" rows="3" required>{{ old('excerpt', $post->excerpt) }}</textarea>
            </x-admin.field>

            <x-admin.field label="Konten" for="content">
                <textarea id="content" name="content" rows="12" data-rich-editor data-media-picker-url="{{ route('admin.media.index', ['picker' => 1]) }}" required>{{ old('content', $post->content) }}</textarea>
            </x-admin.field>

            <div class="admin-page-grid" style="--admin-grid-cols: 2;">
                <x-admin.field label="Channel" for="category_id">
                    <select id="category_id" name="category_id" required>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" @selected((int) old('category_id', $post->category_id) === $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </x-admin.field>
                <x-admin.field label="Status" for="status">
                    <select id="status" name="status" required>
                        @foreach($postStatuses as $st)
                            <option value="{{ $st }}" @selected(old('status', $post->status) === $st)>{{ strtoupper($st) }}</option>
                        @endforeach
                    </select>
                </x-admin.field>
            </div>

            <div class="admin-page-grid" style="--admin-grid-cols: 2;">
                <x-admin.field label="Tanggal Publish" for="published_at">
                    <input
                        id="published_at"
                        type="datetime-local"
                        name="published_at"
                        value="{{ old('published_at', optional($post->published_at)->format('Y-m-d\\TH:i')) }}"
                    >
                    <small class="admin-form-help">Isi untuk jadwal terbit (status Scheduled) atau ubah waktu terbit.</small>
                </x-admin.field>
                <x-admin.field label="Cover Gambar" for="cover_image">
                    <input id="cover_image" type="file" name="cover_image" accept=".jpg,.jpeg,.png,.webp,.svg">
                    <small class="admin-form-help">Gambar otomatis di-resize max 800px dan dikonversi WebP.</small>
                </x-admin.field>
            </div>

            @if($post->cover_image)
                <div class="admin-page-grid" style="--admin-grid-cols: 2;">
                    <x-admin.field label="Cover Saat Ini">
                        <img src="{{ $post->coverImageUrl() }}" alt="Cover artikel" style="width:100%;max-height:220px;object-fit:cover;border-radius:12px;border:1px solid var(--border);">
                    </x-admin.field>
                    <div></div>
                </div>
            @endif

            <div class="admin-page-grid" style="--admin-grid-cols: 2;">
                <x-admin.field label="Caption Gambar" for="image_caption">
                    <input id="image_caption" type="text" name="image_caption" value="{{ old('image_caption', $post->image_caption) }}">
                </x-admin.field>
                <x-admin.field label="Sumber Gambar" for="image_source">
                    <input id="image_source" type="text" name="image_source" value="{{ old('image_source', $post->image_source) }}">
                </x-admin.field>
            </div>

            <x-admin.field label="Link Sumber (opsional)" for="image_source_url">
                <input id="image_source_url" type="url" name="image_source_url" value="{{ old('image_source_url', $post->image_source_url) }}">
            </x-admin.field>

            <div class="admin-page-grid" style="--admin-grid-cols: 2;">
                <x-admin.field label="SEO Title" for="seo_title">
                    <input id="seo_title" type="text" name="seo_title" value="{{ old('seo_title', $post->seo_title) }}">
                </x-admin.field>
                <x-admin.field label="SEO Description" for="seo_description">
                    <textarea id="seo_description" name="seo_description" rows="2">{{ old('seo_description', $post->seo_description) }}</textarea>
                </x-admin.field>
            </div>

            <x-admin.field label="Tags" for="tags">
                <select id="tags" name="tags[]" multiple size="8">
                    @php
                        $selectedTags = collect(old('tags', $post->tags->pluck('id')->all()))->map(fn($id) => (int) $id)->all();
                    @endphp
                    @foreach($tags as $tag)
                        <option value="{{ $tag->id }}" @selected(in_array($tag->id, $selectedTags, true))>{{ $tag->name }}</option>
                    @endforeach
                </select>
                <small class="admin-form-help">Gunakan Ctrl/Cmd + klik untuk pilih lebih dari satu.</small>
            </x-admin.field>

            <x-admin.action-bar sticky class="admin-mobile-sticky-actions">
                <button class="btn" type="submit">Simpan Perubahan</button>
                <a class="btn btn-subtle" href="{{ route('admin.content.index') }}">Kembali</a>
            </x-admin.action-bar>
        </x-admin.form>
    </section>
    @include('partials.rich-editor')
@endsection
