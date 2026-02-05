@php
    $seoTitle = 'Admin Konten';
    $postStatuses = \App\Models\Post::STATUSES;
@endphp

@extends('layouts.app')

@section('content')
    @include('admin.partials.nav')

    <x-admin.card-section
        badge="Konten"
        title="Manajemen Postingan"
        subtitle="Edit, arsipkan, dan pulihkan postingan."
    />

    <section class="section">
        <div class="card">
            @if(auth()->user()?->isAdmin() && $trashedCount > 0)
                <div class="admin-actions" style="justify-content:flex-end;margin-bottom:12px;">
                    <form method="POST" action="{{ route('admin.content.empty-trash') }}" onsubmit="return confirm('Kosongkan seluruh arsip (trash) secara permanen?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-subtle" type="submit">Kosongkan Arsip ({{ $trashedCount }})</button>
                    </form>
                </div>
            @endif
            <div class="admin-actions" style="justify-content:flex-end;margin-bottom:12px;">
                <a class="btn btn-subtle" href="{{ route('admin.media.index') }}" target="_blank" rel="noopener">Media Library</a>
            </div>
            <form method="GET" class="admin-filter-grid" style="grid-template-columns:2fr repeat(4,minmax(130px,1fr));">
                <label class="admin-form-field admin-label">
                    <span>Pencarian</span>
                    <input type="text" name="q" value="{{ $filters['q'] }}" placeholder="Judul, excerpt, atau penulis">
                </label>
                <label class="admin-form-field admin-label">
                    <span>Status</span>
                    <select name="status">
                        <option value="">Semua</option>
                        @foreach($postStatuses as $st)
                            <option value="{{ $st }}" @selected($filters['status'] === $st)>{{ strtoupper($st) }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="admin-form-field admin-label">
                    <span>Penulis</span>
                    <select name="author_id">
                        <option value="">Semua</option>
                        @foreach($authors as $author)
                            <option value="{{ $author->id }}" @selected((string) $author->id === $filters['author_id'])>{{ $author->name }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="admin-form-field admin-label">
                    <span>Channel</span>
                    <select name="category_id">
                        <option value="">Semua</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" @selected((string) $category->id === $filters['category_id'])>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="admin-form-field admin-label">
                    <span>Trash</span>
                    <select name="trashed">
                        <option value="">Normal</option>
                        <option value="with" @selected($filters['trashed'] === 'with')>Dengan trash</option>
                        <option value="only" @selected($filters['trashed'] === 'only')>Hanya trash</option>
                    </select>
                </label>
                <div class="admin-actions" style="grid-column:1/-1;">
                    <button class="btn" type="submit">Terapkan</button>
                    <a class="btn btn-subtle" href="{{ route('admin.content.index') }}">Reset</a>
                </div>
            </form>
        </div>
    </section>

    <section class="section">
        <div class="card admin-table-wrap">
            <x-admin.table :headers="['Judul', 'Penulis', 'Channel', 'Status', 'Update', 'Aksi']">
                @forelse($posts as $post)
                    <tr>
                        <td>
                            <strong>{{ $post->title }}</strong>
                            <div class="muted">{{ \Illuminate\Support\Str::limit($post->excerpt, 90) }}</div>
                        </td>
                        <td>{{ $post->author->name ?? '-' }}</td>
                        <td>{{ $post->category->name ?? '-' }}</td>
                        <td>
                            @if($post->trashed())
                                <span class="badge badge-user">TRASH</span>
                            @else
                                <span class="badge">{{ strtoupper($post->status) }}</span>
                            @endif
                        </td>
                        <td>{{ optional($post->updated_at)->diffForHumans() }}</td>
                        <td>
                            <div class="admin-actions-tight">
                                @if(!$post->trashed())
                                    <a class="btn btn-mini" href="{{ route('admin.content.edit', $post) }}">Edit</a>
                                    <form method="POST" action="{{ route('admin.content.destroy', $post) }}" onsubmit="return confirm('Arsipkan artikel ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-subtle btn-mini" type="submit">Arsipkan</button>
                                    </form>
                                @else
                                    <form method="POST" action="{{ route('admin.content.restore', $post->id) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button class="btn btn-mini" type="submit">Pulihkan</button>
                                    </form>
                                    @if(auth()->user()?->isAdmin())
                                        <form method="POST" action="{{ route('admin.content.force-destroy', $post->id) }}" onsubmit="return confirm('Hapus permanen artikel ini? Tindakan ini tidak bisa dibatalkan.')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-subtle btn-mini" type="submit">Hapus Permanen</button>
                                        </form>
                                    @endif
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="admin-empty">Belum ada data postingan.</td>
                    </tr>
                @endforelse
            </x-admin.table>
        </div>
        <div class="admin-mt-16">{{ $posts->links('components.pagination') }}</div>
    </section>
@endsection
