@php
    use Illuminate\Support\Str;
    $seoTitle = 'Pilih Media';
@endphp

@extends('layouts.app')

@section('content')
    <style>
        .media-picker { padding: 16px; }
        .media-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(180px,1fr)); gap:12px; }
        .media-card { border:1px solid var(--border); border-radius:12px; padding:10px; display:flex; flex-direction:column; gap:8px; background:var(--surface); }
        .media-thumb { width:100%; aspect-ratio:4/3; border-radius:10px; background:var(--surface-2); display:flex; align-items:center; justify-content:center; overflow:hidden; }
        .media-thumb img { width:100%; height:100%; object-fit:cover; }
        .media-name { font-size:12px; font-weight:600; word-break:break-all; }
        .media-meta { font-size:11px; color:var(--muted); }
    </style>
    <div class="media-picker">
        <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;margin-bottom:12px;">
            <h3 style="margin:0;">Pilih Media</h3>
            <span class="muted">{{ $files->total() }} file</span>
        </div>
        <form method="POST" action="{{ route('writer.media.store') }}" enctype="multipart/form-data" style="margin-bottom:12px;display:grid;gap:8px;">
            @csrf
            <div style="display:flex;gap:8px;flex-wrap:wrap;align-items:center;">
                <input type="file" name="file" required>
                <button class="btn" type="submit">Upload</button>
            </div>
            <div class="muted" style="font-size:12px;">Maks {{ $maxUploadMb }}MB. Gambar otomatis di-resize max 800px dan dikonversi WebP.</div>
            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:8px;">
                <input type="text" name="alt_text" placeholder="Alt text">
                <input type="text" name="caption" placeholder="Caption">
                <input type="text" name="source" placeholder="Sumber">
                <input type="url" name="source_url" placeholder="Link sumber">
            </div>
        </form>
        <form method="GET" action="{{ route('writer.media.picker') }}" style="margin-bottom:12px;display:flex;gap:8px;flex-wrap:wrap;align-items:center;">
            <input type="text" name="q" value="{{ request('q', '') }}" placeholder="Cari nama file..." style="min-width:220px;">
            <button class="btn btn-subtle" type="submit">Cari</button>
        </form>
        <div class="media-grid">
            @forelse($files as $file)
                @php $meta = $items[$file->path] ?? null; @endphp
                <div class="media-card">
                    <div class="media-thumb">
                        @if(Str::endsWith($file->path, ['.jpg','.jpeg','.png','.webp','.gif','.svg']))
                            <img src="{{ $file->url }}" alt="{{ $file->name }}">
                        @else
                            <span class="muted" style="font-size:12px;">{{ strtoupper(pathinfo($file->name, PATHINFO_EXTENSION)) }}</span>
                        @endif
                    </div>
                    <div>
                        <div class="media-name">{{ $file->name }}</div>
                        @if($file->size)
                            <div class="media-meta">{{ number_format($file->size / 1024, 1) }} KB</div>
                        @endif
                    </div>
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
                </div>
            @empty
                <p class="muted">Belum ada media yang diunggah.</p>
            @endforelse
        </div>
        @if($files->hasPages())
            <div style="margin-top:16px;">{{ $files->links('components.pagination') }}</div>
        @endif
    </div>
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
@endsection
