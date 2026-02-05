@include('admin.partials.styles')
<style>
    .admin-nav-card { padding: 10px 12px; }
    .admin-nav-links { display: flex; gap: 8px; flex-wrap: wrap; }
    .admin-nav-links .btn { white-space: nowrap; }
    .admin-nav-link.active { background: var(--accent); color: #fff; border-color: transparent; }
    .admin-save-toast {
        position: fixed;
        top: 82px;
        right: 18px;
        z-index: 1400;
        background: color-mix(in srgb, var(--teal) 88%, #fff 12%);
        color: #fff;
        border-radius: 12px;
        padding: 10px 12px;
        box-shadow: 0 10px 24px rgba(0, 0, 0, .18);
        font-size: 13px;
        font-weight: 700;
        max-width: min(88vw, 380px);
        transition: opacity .18s ease, transform .18s ease;
    }
    .admin-save-toast.is-hide { opacity: 0; transform: translateY(-6px); }
    :root[data-theme="dark"] .admin-save-toast {
        background: color-mix(in srgb, var(--teal) 80%, #000 20%);
        box-shadow: 0 10px 24px rgba(0, 0, 0, .36);
    }
    @media (max-width: 840px) {
        .admin-nav-links { flex-wrap: nowrap; overflow-x: auto; -webkit-overflow-scrolling: touch; scrollbar-width: none; }
        .admin-nav-links::-webkit-scrollbar { display: none; }
    }
    @media (max-width: 760px) {
        .admin-save-toast { top: auto; bottom: 14px; left: 14px; right: 14px; max-width: none; }
    }
</style>
@if(session('success'))
    <div class="admin-save-toast" data-admin-save-toast role="status" aria-live="polite">
        Perubahan tersimpan.
    </div>
    <script>
        (() => {
            const toast = document.querySelector('[data-admin-save-toast]');
            if (!toast) return;
            const legacyFlash = document.querySelector('.flash.flash-success');
            if (legacyFlash) legacyFlash.remove();
            setTimeout(() => {
                toast.classList.add('is-hide');
                setTimeout(() => toast.remove(), 180);
            }, 2200);
        })();
    </script>
@endif
<section class="card admin-nav-card">
    <nav class="admin-nav-links">
        <a @class(['btn','admin-nav-link','active' => request()->routeIs('admin.dashboard.index') || request()->routeIs('admin.dashboard.reports.*')]) href="{{ route('admin.dashboard.index') }}">Dashboard Admin</a>
        <a @class(['btn','admin-nav-link','active' => request()->routeIs('admin.content.*')]) href="{{ route('admin.content.index') }}">Konten</a>
        @if(auth()->user()?->isAdmin())
        <a @class(['btn','admin-nav-link','active' => request()->routeIs('admin.users.*')]) href="{{ route('admin.users.index') }}">Manajemen User</a>
        <a @class(['btn','admin-nav-link','active' => request()->routeIs('admin.settings.taxonomy.show') || request()->routeIs('admin.settings.taxonomy.*')]) href="{{ route('admin.settings.taxonomy.show') }}">Channel & Topik</a>
        <a @class(['btn','admin-nav-link','active' => request()->routeIs('admin.media.*')]) href="{{ route('admin.media.index') }}">Media Library</a>
        <a @class(['btn','admin-nav-link','active' => request()->routeIs('admin.settings.ads.show') || request()->routeIs('admin.settings.ads.update')]) href="{{ route('admin.settings.ads.show') }}">Pengaturan Ads</a>
        <a @class(['btn','admin-nav-link','active' => request()->routeIs('admin.settings.seo.*')]) href="{{ route('admin.settings.seo.show') }}">SEO & Sosial</a>
        <a @class(['btn','admin-nav-link','active' => request()->routeIs('admin.redirects.*')]) href="{{ route('admin.redirects.index') }}">Redirect URL</a>
        @endif
    </nav>
</section>


