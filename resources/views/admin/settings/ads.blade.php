@php
    $seoTitle = 'Pengaturan Iklan';
@endphp

@extends('layouts.app')

@section('content')
    @include('admin.partials.nav')

    <x-admin.card-section
        badge="Admin"
        title="Pengaturan Ads / Adsense"
        subtitle="Masukkan script Adsense dan banner HTML yang ingin tampil di frontend."
    />

    <section class="section">
        <div class="ads-admin-grid">
            <x-admin.form class="card ads-form-grid" :action="route('admin.settings.ads.update')" method="PATCH">
                <x-admin.field class="ads-field" label="Publisher ID" for="adsense_publisher_id">
                    <input id="adsense_publisher_id" type="text" name="adsense_publisher_id" value="{{ $settings['adsense_publisher_id'] ?? '' }}" placeholder="ca-pub-xxxxxxxx">
                </x-admin.field>
                <x-admin.field class="ads-field" label="Script Adsense (global)" for="adsense_script">
                    <textarea id="adsense_script" name="adsense_script" rows="5">{{ $settings['adsense_script'] ?? '' }}</textarea>
                </x-admin.field>
                <x-admin.field class="ads-field" label="Banner Top HTML" for="banner_top_html">
                    <textarea id="banner_top_html" name="banner_top_html" rows="4">{{ $settings['banner_top_html'] ?? '' }}</textarea>
                </x-admin.field>
                <x-admin.field class="ads-field" label="Banner Inline HTML" for="banner_inline_html">
                    <textarea id="banner_inline_html" name="banner_inline_html" rows="4">{{ $settings['banner_inline_html'] ?? '' }}</textarea>
                </x-admin.field>
                <x-admin.field class="ads-field" label="Banner Footer HTML" for="banner_footer_html">
                    <textarea id="banner_footer_html" name="banner_footer_html" rows="4">{{ $settings['banner_footer_html'] ?? '' }}</textarea>
                </x-admin.field>

                <x-admin.action-bar sticky class="ads-sticky-actions">
                    <button class="btn" type="submit">Simpan Pengaturan</button>
                </x-admin.action-bar>
                <p class="ads-help">Tips: simpan skrip global di atas, lalu atur slot top/inline/footer agar iklan tetap rapi di semua halaman.</p>
            </x-admin.form>

            <aside class="card">
                <h3>Status Konfigurasi</h3>
                <div class="ads-status">
                    <div class="ads-status-item">
                        <span>Publisher ID</span>
                        <strong>{{ !empty($settings['adsense_publisher_id']) ? 'Terisi' : 'Kosong' }}</strong>
                    </div>
                    <div class="ads-status-item">
                        <span>Script Global</span>
                        <strong>{{ !empty($settings['adsense_script']) ? 'Aktif' : 'Kosong' }}</strong>
                    </div>
                    <div class="ads-status-item">
                        <span>Banner Top</span>
                        <strong>{{ !empty($settings['banner_top_html']) ? 'Aktif' : 'Kosong' }}</strong>
                    </div>
                    <div class="ads-status-item">
                        <span>Banner Inline</span>
                        <strong>{{ !empty($settings['banner_inline_html']) ? 'Aktif' : 'Kosong' }}</strong>
                    </div>
                    <div class="ads-status-item">
                        <span>Banner Footer</span>
                        <strong>{{ !empty($settings['banner_footer_html']) ? 'Aktif' : 'Kosong' }}</strong>
                    </div>
                </div>

                @php
                    $allAdsEmpty = empty($settings['adsense_publisher_id'])
                        && empty($settings['adsense_script'])
                        && empty($settings['banner_top_html'])
                        && empty($settings['banner_inline_html'])
                        && empty($settings['banner_footer_html']);
                @endphp

                @if($allAdsEmpty)
                    <div class="admin-empty ads-empty">Belum ada konfigurasi iklan. Isi form di kiri untuk mulai menayangkan iklan.</div>
                @endif

                <h3 style="margin-top:16px;">Panduan Singkat</h3>
                <ul class="ads-side-list">
                    <li>Global script dipakai untuk load library Adsense satu kali di layout utama.</li>
                    <li>Banner top tampil di atas konten, inline di tengah artikel/listing, footer di bawah halaman.</li>
                    <li>Gunakan kode iklan responsif untuk desktop dan mobile.</li>
                    <li>Pastikan kode HTML aman dan tidak menutup tag utama halaman.</li>
                </ul>

                <div class="ads-code-preview">
                    <pre>{{ $settings['banner_inline_html'] ?? 'Preview kode banner inline akan muncul di sini.' }}</pre>
                </div>
            </aside>
        </div>
    </section>
@endsection


