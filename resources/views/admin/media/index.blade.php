@php
    use Illuminate\Support\Str;
    $seoTitle = 'Media Library';
@endphp

@extends('layouts.app')

@section('content')
    @include('admin.partials.nav')

    <x-admin.card-section
        badge="Media"
        title="Media Library"
        subtitle="Upload dan kelola gambar, video, atau dokumen dalam satu tempat."
    />

    @unless(request()->boolean('picker'))
        <section class="section">
            <x-admin.form class="card admin-form" :action="route('admin.media.store')" method="POST" enctype="multipart/form-data">
                <x-admin.field label="Upload Media" for="file">
                    <input id="file" type="file" name="file" required>
                    <small class="admin-form-help">Maks {{ $maxUploadMb }}MB. Gambar otomatis di-resize max 800px dan dikonversi WebP.</small>
                </x-admin.field>
                <div class="admin-page-grid" style="--admin-grid-cols:2;">
                    <x-admin.field label="Alt Text"><input type="text" name="alt_text"></x-admin.field>
                    <x-admin.field label="Caption"><input type="text" name="caption"></x-admin.field>
                </div>
                <div class="admin-page-grid" style="--admin-grid-cols:2;">
                    <x-admin.field label="Sumber"><input type="text" name="source"></x-admin.field>
                    <x-admin.field label="Link Sumber"><input type="url" name="source_url"></x-admin.field>
                </div>
                <x-admin.action-bar>
                    <button class="btn" type="submit">Upload</button>
                </x-admin.action-bar>
            </x-admin.form>
        </section>
    @endunless

    <section class="section">
        <div class="card" style="padding:14px;">
            <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;margin-bottom:10px;flex-wrap:wrap;">
                <h3 style="margin:0;">File Tersimpan</h3>
                <span class="muted">{{ $files->total() }} file</span>
            </div>
            <form method="GET" action="{{ route('admin.media.index') }}" style="margin-bottom:12px;display:flex;gap:8px;flex-wrap:wrap;align-items:center;">
                <input type="hidden" name="picker" value="{{ request()->boolean('picker') ? 1 : 0 }}">
                <input type="text" name="q" value="{{ request('q', '') }}" placeholder="Cari nama file..." style="min-width:220px;">
                <button class="btn btn-subtle" type="submit">Cari</button>
            </form>
            <form id="media-bulk-delete" method="POST" action="{{ route('admin.media.bulk-destroy') }}" onsubmit="return confirm('Hapus semua media yang dipilih?')">
                @csrf
                @method('DELETE')
            </form>
            <div style="display:flex;justify-content:flex-end;margin-bottom:10px;">
                <button class="btn btn-subtle" type="submit" form="media-bulk-delete">Hapus Dipilih</button>
            </div>
            <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(180px,1fr));gap:12px;">
                    @forelse($files as $file)
                        @php
                            $meta = $items[$file->path] ?? null;
                        @endphp
                        <div style="border:1px solid var(--border);border-radius:12px;padding:10px;display:flex;flex-direction:column;gap:8px;position:relative;">
                            @unless(request()->boolean('picker'))
                                <label style="position:absolute;top:8px;left:8px;background:rgba(0,0,0,0.6);color:#fff;border-radius:8px;padding:4px 6px;font-size:11px;display:flex;gap:6px;align-items:center;">
                                    <input type="checkbox" name="paths[]" value="{{ $file->path }}" form="media-bulk-delete" style="margin:0;">
                                    <span>Pilih</span>
                                </label>
                            @endunless
                        <div style="width:100%;aspect-ratio:4/3;border-radius:10px;background:var(--surface-2);display:flex;align-items:center;justify-content:center;overflow:hidden;">
                            @if(Str::endsWith($file->path, ['.jpg','.jpeg','.png','.webp','.gif','.svg']))
                                <img src="{{ $file->url }}" alt="{{ $file->name }}" style="width:100%;height:100%;object-fit:cover;">
                            @else
                                <span class="muted" style="font-size:12px;">{{ strtoupper(pathinfo($file->name, PATHINFO_EXTENSION)) }}</span>
                            @endif
                        </div>
                        <div>
                            <div style="font-size:12px;font-weight:600;word-break:break-all;">{{ $file->name }}</div>
                            @if($file->size)
                                <div class="muted" style="font-size:11px;">{{ number_format($file->size / 1024, 1) }} KB</div>
                            @endif
                        </div>
                        @if(request()->boolean('picker'))
                            <button
                                class="btn"
                                type="button"
                                data-media-pick="{{ $file->url }}"
                                data-media-alt="{{ $meta?->alt_text ?? '' }}"
                                data-media-caption="{{ $meta?->caption ?? '' }}"
                                data-media-source="{{ $meta?->source ?? '' }}"
                                data-media-source-url="{{ $meta?->source_url ?? '' }}"
                                style="width:100%;justify-content:center;"
                            >Pilih</button>
                        @else
                            @if($meta)
                                <x-admin.form :action="route('admin.media.update')" method="PATCH">
                                    <input type="hidden" name="id" value="{{ $meta->id }}">
                                    <div style="display:grid;gap:6px;">
                                        <input type="text" name="alt_text" placeholder="Alt text" value="{{ $meta->alt_text }}">
                                        <input type="text" name="caption" placeholder="Caption" value="{{ $meta->caption }}">
                                        <input type="text" name="source" placeholder="Sumber" value="{{ $meta->source }}">
                                        <input type="url" name="source_url" placeholder="Link sumber" value="{{ $meta->source_url }}">
                                        <button class="btn btn-subtle" type="submit" style="width:100%;justify-content:center;">Simpan Metadata</button>
                                    </div>
                                </x-admin.form>
                            @endif
                            <x-admin.form :action="route('admin.media.destroy')" method="DELETE">
                                <input type="hidden" name="path" value="{{ $file->path }}">
                                <button class="btn btn-subtle" type="submit" style="width:100%;justify-content:center;">Hapus</button>
                            </x-admin.form>
                        @endif
                        </div>
                    @empty
                        <p class="muted">Belum ada media yang diunggah.</p>
                    @endforelse
            </div>
            @if($files->hasPages())
                <div style="margin-top:16px;">{{ $files->links('components.pagination') }}</div>
            @endif
        </div>
    </section>
    @if(request()->boolean('picker'))
        <script>
            (() => {
                const origin = window.location.origin;
                document.querySelectorAll('[data-media-pick]').forEach((btn) => {
                    btn.addEventListener('click', () => {
                        const url = btn.getAttribute('data-media-pick');
                        const alt = btn.getAttribute('data-media-alt') || '';
                        const caption = btn.getAttribute('data-media-caption') || '';
                        const source = btn.getAttribute('data-media-source') || '';
                        const sourceUrl = btn.getAttribute('data-media-source-url') || '';
                        if (window.opener && url) {
                            window.opener.postMessage({ type: 'media-selected', url, alt, caption, source, sourceUrl }, origin);
                            window.close();
                        }
                    });
                });
            })();
        </script>
    @endif
@endsection
