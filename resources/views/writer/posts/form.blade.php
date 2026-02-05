@php
    $seoTitle = $post->exists ? 'Edit Artikel' : 'Tulis Artikel Baru';
@endphp

@extends('layouts.app')

@section('content')
    <style>
        .writer-editor { display:grid; gap:14px; }
        .writer-editor-grid { display:grid; grid-template-columns: minmax(0, 2fr) minmax(280px, 1fr); gap:14px; align-items:start; }
        .panel { background:var(--surface); border:1px solid var(--border); border-radius:14px; padding:14px; }
        .panel h3 { margin:0 0 10px; font-size:16px; }
        #content-input { min-height: 60vh; padding: 12px; line-height: 1.7; color: var(--ink); font-size:16px; background: var(--input-bg); border: 1px solid var(--input-border); border-radius: 12px; }
        .field-error { color:#c62828; font-size:12px; margin-top:6px; display:block; }
        @media (max-width: 960px) {
            .writer-editor-grid { grid-template-columns: 1fr; }
            #content-input { min-height: 46vh; }
        }
    </style>
    <div class="writer-editor">
        <section class="card">
            <span class="badge">Writer Studio</span>
            <h1>{{ $post->exists ? 'Edit Artikel' : 'Tulis Artikel Baru' }}</h1>
            <p class="muted">Tampilan editor sudah diperbarui agar lebih modern dan fokus menulis.</p>
        </section>

        <form id="writer-post-form" method="POST" action="{{ $action }}" enctype="multipart/form-data">
            @csrf
            @if($method === 'PUT')
                @method('PUT')
            @endif

            <div class="writer-editor-grid">
                <section class="panel">
                    <label>Judul
                        <input id="field-title" type="text" name="title" value="{{ old('title', $post->title) }}" required>
                        @error('title')<span class="field-error">{{ $message }}</span>@enderror
                    </label>
                    <label>Ringkasan
                        <textarea id="field-excerpt" name="excerpt" rows="3" required>{{ old('excerpt', $post->excerpt) }}</textarea>
                        @error('excerpt')<span class="field-error">{{ $message }}</span>@enderror
                    </label>
                    <label>Konten
                        <textarea id="content-input" name="content" rows="16" data-rich-editor data-media-picker-url="{{ route('writer.media.picker') }}" required>{{ old('content', $post->content) }}</textarea>
                        <span class="help">Editor mendukung format teks, daftar, dan tautan. Autosave aktif setiap 5 detik.</span>
                        @error('content')<span class="field-error">{{ $message }}</span>@enderror
                    </label>
                </section>

                <aside class="panel">
                    <h3>Pengaturan Artikel</h3>
                    <label>Cover Gambar
                        <input type="file" name="cover_image" accept=".jpg,.jpeg,.png,.webp">
                        <span class="help">Maksimal 3MB. Format: JPG, PNG, WEBP.</span>
                        @error('cover_image')<span class="field-error">{{ $message }}</span>@enderror
                    </label>
                    <label>Caption Gambar
                        <input type="text" name="image_caption" placeholder="Contoh: Suasana rapat di Jakarta" value="{{ old('image_caption', $post->image_caption) }}">
                        @error('image_caption')<span class="field-error">{{ $message }}</span>@enderror
                    </label>
                    <label>Sumber Gambar
                        <input type="text" name="image_source" placeholder="Contoh: Reuters / Dokumentasi Pribadi" value="{{ old('image_source', $post->image_source) }}">
                        @error('image_source')<span class="field-error">{{ $message }}</span>@enderror
                    </label>
                    <label>Link Sumber (opsional)
                        <input type="url" name="image_source_url" placeholder="https://..." value="{{ old('image_source_url', $post->image_source_url) }}">
                        @error('image_source_url')<span class="field-error">{{ $message }}</span>@enderror
                    </label>
                    @if($post->cover_image)
                        <div style="margin-top:-4px;margin-bottom:12px;">
                            <img src="{{ $post->coverImageUrl() }}" alt="Cover lama" style="width:100%;max-height:220px;object-fit:cover;border-radius:10px;">
                        </div>
                    @endif
                    <label>Channel
                        <select id="field-category" name="category_id" required>
                            <option value="">Pilih channel</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" @selected(old('category_id', $post->category_id) == $category->id)>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')<span class="field-error">{{ $message }}</span>@enderror
                    </label>
                    <label>Topik (pilih yang sudah ada)
                        <select id="field-tags" name="tags[]" multiple size="7">
                            @foreach($allTags as $tag)
                                <option value="{{ $tag->id }}" @selected(in_array($tag->id, old('tags', $selectedTags), true))>
                                    {{ $tag->name }}
                                </option>
                            @endforeach
                        </select>
                        <span class="help">Tekan Ctrl / Cmd untuk memilih lebih dari satu.</span>
                        @error('tags')<span class="field-error">{{ $message }}</span>@enderror
                    </label>
                    <label>Topik Baru
                        <input type="text" name="topic_names" placeholder="Contoh: AI, Dakwah Digital, Startup" value="{{ old('topic_names') }}">
                        <span class="help">Pisahkan dengan koma jika lebih dari satu.</span>
                        @error('topic_names')<span class="field-error">{{ $message }}</span>@enderror
                    </label>
                    <label>SEO Title
                        <input id="field-seo-title" type="text" name="seo_title" value="{{ old('seo_title', $post->seo_title) }}">
                        @error('seo_title')<span class="field-error">{{ $message }}</span>@enderror
                    </label>
                    <label>SEO Description
                        <input id="field-seo-description" type="text" name="seo_description" value="{{ old('seo_description', $post->seo_description) }}">
                        @error('seo_description')<span class="field-error">{{ $message }}</span>@enderror
                    </label>
                    <div style="display:grid;gap:8px;">
                        <button class="btn" type="submit" name="submit_action" value="submit" style="width:100%;justify-content:center;">Kirim untuk Review</button>
                        <button class="btn btn-subtle" type="submit" name="submit_action" value="draft" style="width:100%;justify-content:center;">Simpan Draft</button>
                    </div>
                </aside>
            </div>
        </form>
    </div>

    <script>
        (() => {
            const form = document.getElementById('writer-post-form');
            const contentInput = document.getElementById('content-input');
            const autosaveKey = `writer-post-autosave-{{ $post->id ?: 'new' }}`;
            const fields = {
                title: document.getElementById('field-title'),
                excerpt: document.getElementById('field-excerpt'),
                category: document.getElementById('field-category'),
                tags: document.getElementById('field-tags'),
                seoTitle: document.getElementById('field-seo-title'),
                seoDescription: document.getElementById('field-seo-description')
            };

            restoreDraft();
            startAutoSave();

            form.addEventListener('submit', () => {
                localStorage.removeItem(autosaveKey);
            });

            window.addEventListener('beforeunload', saveDraft);

            function startAutoSave() {
                form.addEventListener('input', saveDraft);
                form.addEventListener('change', saveDraft);
                setInterval(saveDraft, 5000);
            }

            function getSelectedTags() {
                return Array.from(fields.tags.selectedOptions).map((opt) => opt.value);
            }

            function setSelectedTags(values) {
                const wanted = new Set(values || []);
                Array.from(fields.tags.options).forEach((opt) => {
                    opt.selected = wanted.has(opt.value);
                });
            }

            function saveDraft() {
                const payload = {
                    title: fields.title.value,
                    excerpt: fields.excerpt.value,
                    content: contentInput.value,
                    category: fields.category.value,
                    tags: getSelectedTags(),
                    seoTitle: fields.seoTitle.value,
                    seoDescription: fields.seoDescription.value
                };
                localStorage.setItem(autosaveKey, JSON.stringify(payload));
            }

            function restoreDraft() {
                const raw = localStorage.getItem(autosaveKey);
                if (!raw) return;

                let saved;
                try {
                    saved = JSON.parse(raw);
                } catch (error) {
                    localStorage.removeItem(autosaveKey);
                    return;
                }

                if (!saved || typeof saved !== 'object') return;
                const shouldRestore = window.confirm('Ditemukan draft tersimpan otomatis. Mau dipulihkan?');
                if (!shouldRestore) return;

                fields.title.value = saved.title || '';
                fields.excerpt.value = saved.excerpt || '';
                contentInput.value = saved.content || '';
                fields.category.value = saved.category || '';
                setSelectedTags(saved.tags || []);
                fields.seoTitle.value = saved.seoTitle || '';
                fields.seoDescription.value = saved.seoDescription || '';
            }
        })();
    </script>
    @include('partials.rich-editor')
@endsection
