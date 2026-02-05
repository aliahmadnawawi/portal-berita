@php
    $seoTitle = 'Daftar Penulis - Sebelas';
    $seoDescription = 'Registrasi penulis baru, akun akan ditinjau admin.';
@endphp

@extends('layouts.app')

@section('content')
    <div class="form-wrap card">
        <h1>Daftar Penulis</h1>
        <p class="muted">Akun penulis harus disetujui admin sebelum bisa mengirim artikel.</p>

        <form method="POST" action="{{ route('authors.register') }}" enctype="multipart/form-data">
            @csrf
            <label>Nama Lengkap
                <input type="text" name="name" value="{{ old('name') }}" required>
            </label>
            <label>Username
                <input type="text" name="username" value="{{ old('username') }}" required>
                <span class="help">Dipakai untuk URL profil, contoh: /penulis/username.</span>
            </label>
            <label>Email
                <input type="email" name="email" value="{{ old('email') }}" required>
            </label>
            <label>Bio Singkat
                <textarea name="bio" rows="4">{{ old('bio') }}</textarea>
            </label>
            <label>Foto Profil
                <input type="file" name="profile_photo" accept=".jpg,.jpeg,.png,.webp" required>
            </label>
            <label>Password
                <input type="password" name="password" required>
            </label>
            <label>Konfirmasi Password
                <input type="password" name="password_confirmation" required>
            </label>

            <button class="btn" type="submit">Kirim Pendaftaran</button>
        </form>
    </div>
@endsection

