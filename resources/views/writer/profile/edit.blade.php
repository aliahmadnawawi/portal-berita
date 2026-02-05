@php
    $seoTitle = 'Edit Profil Penulis';
@endphp

@extends('layouts.app')

@section('content')
    <style>
        .profile-grid { display:grid; grid-template-columns: minmax(0, 1.3fr) minmax(280px, 1fr); gap:16px; }
        .field-error { color:#c62828; font-size:12px; margin-top:6px; display:block; }
        @media (max-width: 900px) {
            .profile-grid { grid-template-columns:1fr; }
        }
    </style>
    <section class="card">
        <span class="badge">Profil Penulis</span>
        <h1>Edit Profil</h1>
        <p class="muted">Perbarui data profil yang tampil di halaman penulis.</p>
    </section>

    <section class="section">
        <div class="profile-grid">
            <form class="card" method="POST" action="{{ route('writer.profile.update') }}" enctype="multipart/form-data">
                @csrf
                @method('PATCH')

                <label>Nama
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required>
                    @error('name')<span class="field-error">{{ $message }}</span>@enderror
                </label>

                <label>Bio
                    <textarea name="bio" rows="5" placeholder="Ceritakan profil singkat Anda...">{{ old('bio', $user->bio) }}</textarea>
                    @error('bio')<span class="field-error">{{ $message }}</span>@enderror
                </label>

                <label>Foto Profil
                    <input type="file" name="profile_photo" accept=".jpg,.jpeg,.png,.webp">
                    <span class="help">Rekomendasi 1:1, minimal 150x150 px, maksimal 3MB.</span>
                    @error('profile_photo')<span class="field-error">{{ $message }}</span>@enderror
                </label>

                <label>Banner Profil
                    <input type="file" name="banner_photo" accept=".jpg,.jpeg,.png,.webp">
                    <span class="help">Rekomendasi 16:9, minimal 600x180 px, maksimal 6MB.</span>
                    @error('banner_photo')<span class="field-error">{{ $message }}</span>@enderror
                </label>

                <button class="btn" type="submit">Simpan Perubahan</button>
            </form>

            <aside class="card">
                <h3>Preview</h3>
                <div style="border:1px solid #e5efee;border-radius:10px;overflow:hidden;">
                    @if($user->bannerPhotoUrl())
                        <img src="{{ $user->bannerPhotoUrl() }}" alt="Banner profil" style="width:100%;height:140px;object-fit:cover;">
                    @else
                        <div style="height:140px;background:linear-gradient(120deg,#e9f8f6,#f4fbfb);"></div>
                    @endif
                    <div style="padding:12px;">
                        <div style="display:flex;align-items:center;gap:10px;">
                            @if($user->profilePhotoUrl())
                                <img src="{{ $user->profilePhotoUrl() }}" alt="Foto profil" style="width:52px;height:52px;border-radius:50%;object-fit:cover;">
                            @else
                                <div style="width:52px;height:52px;border-radius:50%;background:#eaf4f3;"></div>
                            @endif
                            <div>
                                <strong>{{ $user->name }}</strong>
                                <div class="meta">{{ '@'.$user->username }}</div>
                            </div>
                        </div>
                        @if($user->bio)
                            <p class="muted" style="margin:10px 0 0;">{{ $user->bio }}</p>
                        @endif
                    </div>
                </div>
            </aside>
        </div>
    </section>
@endsection
