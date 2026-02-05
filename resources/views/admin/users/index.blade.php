@php
    $seoTitle = 'Manajemen User';
    $roles = \App\Models\User::ROLES;
@endphp

@extends('layouts.app')

@section('content')
    @include('admin.partials.nav')

    <x-admin.card-section
        badge="User"
        title="Role & Akses Pengguna"
        subtitle="Kelola role admin/editor/author dan verifikasi akun."
    />

    <section class="section">
        <div class="card">
            <form method="GET" class="admin-filter-grid" style="grid-template-columns:2fr 1fr;">
                <label class="admin-form-field admin-label">
                    <span>Pencarian</span>
                    <input type="text" name="q" value="{{ $filters['q'] }}" placeholder="Nama, username, email">
                </label>
                <label class="admin-form-field admin-label">
                    <span>Role</span>
                    <select name="role">
                        <option value="">Semua</option>
                        @foreach($roles as $role)
                            <option value="{{ $role }}" @selected($filters['role'] === $role)>{{ strtoupper($role) }}</option>
                        @endforeach
                    </select>
                </label>
                <div class="admin-actions" style="grid-column:1/-1;">
                    <button class="btn" type="submit">Terapkan</button>
                    <a class="btn btn-subtle" href="{{ route('admin.users.index') }}">Reset</a>
                </div>
            </form>
        </div>
    </section>

    <section class="section">
        <div class="card admin-table-wrap">
            <x-admin.table :headers="['Nama', 'Email', 'Role', 'Status Author', 'Verifikasi', 'Aksi']">
                @forelse($users as $user)
                    <tr>
                        <td>
                            <strong>{{ $user->name }}</strong>
                            <div class="muted">{{ '@'.$user->username }}</div>
                        </td>
                        <td>{{ $user->email }}</td>
                        <td>{{ strtoupper($user->role) }}</td>
                        <td>{{ strtoupper($user->author_status ?? '-') }}</td>
                        <td>{{ $user->is_verified ? 'Ya' : 'Tidak' }}</td>
                        <td>
                            <form method="POST" action="{{ route('admin.users.update-role', $user) }}" class="admin-actions-tight">
                                @csrf
                                @method('PATCH')
                                <select name="role">
                                    @foreach($roles as $role)
                                        <option value="{{ $role }}" @selected($user->role === $role)>{{ strtoupper($role) }}</option>
                                    @endforeach
                                </select>
                                <select name="author_status">
                                    @foreach(['pending','approved','rejected'] as $st)
                                        <option value="{{ $st }}" @selected(($user->author_status ?? 'pending') === $st)>{{ strtoupper($st) }}</option>
                                    @endforeach
                                </select>
                                <label style="display:inline-flex;align-items:center;gap:6px;font-size:12px;">
                                    <input type="checkbox" name="is_verified" value="1" @checked($user->is_verified)>
                                    <span>Verified</span>
                                </label>
                                <button class="btn btn-mini" type="submit">Simpan</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="admin-empty">Belum ada data pengguna.</td>
                    </tr>
                @endforelse
            </x-admin.table>
        </div>
        <div class="admin-mt-16">{{ $users->links('components.pagination') }}</div>
    </section>
@endsection
