@php
    $seoTitle = 'Pengaturan Redirect';
@endphp

@extends('layouts.app')

@section('content')
    @include('admin.partials.nav')

    <x-admin.card-section
        badge="Redirect"
        title="Kelola Redirect URL"
        subtitle="Gunakan untuk migrasi URL lama ke URL baru tanpa kehilangan SEO."
    />

    <section class="section">
        <div class="card">
            <x-admin.form class="admin-form" :action="route('admin.redirects.store')">
                <div class="admin-page-grid" style="--admin-grid-cols:4;align-items:end;">
                    <x-admin.field label="Source Path (/lama)">
                        <input type="text" name="source_path" placeholder="/arsip-lama" required>
                    </x-admin.field>
                    <x-admin.field label="Target URL">
                        <input type="url" name="target_url" placeholder="https://domain.com/channel/arsip" required>
                    </x-admin.field>
                    <x-admin.field label="HTTP Code">
                        <select name="http_code">
                            @foreach([301,302,307,308] as $code)
                                <option value="{{ $code }}">{{ $code }}</option>
                            @endforeach
                        </select>
                    </x-admin.field>
                    <x-admin.field label="Aktif">
                        <label style="display:inline-flex;align-items:center;gap:8px;">
                            <input type="checkbox" name="is_active" value="1" checked>
                            <span>Ya</span>
                        </label>
                    </x-admin.field>
                </div>
                <x-admin.action-bar sticky class="admin-mobile-sticky-actions">
                    <button class="btn" type="submit">Tambah Redirect</button>
                </x-admin.action-bar>
            </x-admin.form>
        </div>
    </section>

    <section class="section">
        <div class="card admin-table-wrap">
            <x-admin.table :headers="['Source', 'Target', 'Code', 'Aktif', 'Aksi']">
                @forelse($rules as $rule)
                    <tr>
                        <td>{{ $rule->source_path }}</td>
                        <td style="max-width:280px;word-break:break-word;">{{ $rule->target_url }}</td>
                        <td>{{ $rule->http_code }}</td>
                        <td>{{ $rule->is_active ? 'Ya' : 'Tidak' }}</td>
                        <td>
                            <div class="admin-actions-tight">
                                <form method="POST" action="{{ route('admin.redirects.update', $rule) }}">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="source_path" value="{{ $rule->source_path }}">
                                    <input type="hidden" name="target_url" value="{{ $rule->target_url }}">
                                    <input type="hidden" name="http_code" value="{{ $rule->http_code }}">
                                    <input type="hidden" name="is_active" value="{{ $rule->is_active ? 0 : 1 }}">
                                    <button class="btn btn-mini" type="submit">{{ $rule->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                                </form>
                                <form method="POST" action="{{ route('admin.redirects.destroy', $rule) }}" onsubmit="return confirm('Hapus redirect ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-subtle btn-mini" type="submit">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="admin-empty">Belum ada aturan redirect.</td>
                    </tr>
                @endforelse
            </x-admin.table>
        </div>
        <div class="admin-mt-16">{{ $rules->links('components.pagination') }}</div>
    </section>
@endsection
