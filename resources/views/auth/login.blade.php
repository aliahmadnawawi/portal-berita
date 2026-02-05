@php
    $seoTitle = 'Masuk Penulis - Sebelas';
    $seoDescription = 'Halaman login untuk admin dan penulis.';
@endphp

@extends('layouts.app')

@section('content')
    <div class="form-wrap card">
        <h1>Masuk</h1>
        <p class="muted">Untuk admin dan penulis.</p>

        <form method="POST" action="{{ route('login.attempt') }}">
            @csrf
            <label>Email
                <input type="email" name="email" value="{{ old('email') }}" required>
            </label>
            <label>Password
                <input type="password" name="password" required>
            </label>
            <label style="display: flex; gap: 8px; align-items: center;">
                <input type="checkbox" name="remember" style="width: auto;">
                Ingat saya
            </label>
            <button class="btn" type="submit">Masuk Sekarang</button>
        </form>
    </div>
@endsection

