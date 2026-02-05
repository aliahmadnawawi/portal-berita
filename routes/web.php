<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminContentController;
use App\Http\Controllers\Admin\AdminMediaController;
use App\Http\Controllers\Admin\AdminModerationController;
use App\Http\Controllers\Admin\AdminRedirectController;
use App\Http\Controllers\Admin\AdminSettingsController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\WriterPostController;
use App\Http\Controllers\WriterMediaController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/search', [PublicController::class, 'search'])->name('search.index');
Route::redirect('/arsip', '/channel/arsip', 301)->name('archive.index');
Route::get('/notifications', [PublicController::class, 'notifications'])->name('notifications.index');
Route::get('/breakingnews', [PublicController::class, 'breakingNews'])->name('breaking.index');
Route::get('/trending', [PublicController::class, 'trending'])->name('trending.index');
Route::get('/channels', [PublicController::class, 'channels'])->name('channels.index');
Route::get('/channel/{slug}', [PublicController::class, 'channel'])->name('channels.show');
Route::get('/tag/{slug}', [PublicController::class, 'tag'])->name('tags.show');
Route::get('/topic/{slug}', [PublicController::class, 'tag'])->name('topics.show');
Route::get('/media/{path}', [PublicController::class, 'media'])->where('path', '.*')->name('media.file');
Route::get('/sitemap.xml', [PublicController::class, 'sitemap'])->name('seo.sitemap');
Route::get('/sitemap-news.xml', [PublicController::class, 'sitemapNews'])->name('seo.sitemap-news');
Route::get('/rss/news.xml', [PublicController::class, 'rssNews'])->name('seo.rss-news');
Route::get('/robots.txt', [PublicController::class, 'robots'])->name('seo.robots');
Route::view('/tentang-kami', 'pages.static', [
    'seoTitle' => 'Tentang Kami - Sebelas',
    'seoDescription' => 'Mengenal Sebelas dan misi redaksi kami.',
    'heading' => 'Tentang Kami',
    'intro' => 'Sebelas adalah portal berita digital yang fokus pada informasi cepat, relevan, dan mudah dipahami.',
    'sections' => [
        [
            'title' => 'Misi',
            'text' => 'Menyajikan berita akurat, berimbang, dan kontekstual untuk membantu pembaca mengambil keputusan yang lebih baik.',
        ],
        [
            'title' => 'Fokus Liputan',
            'text' => 'Berita harian, tren digital, teknologi, bisnis, olahraga, gaya hidup, serta karya penulis komunitas.',
        ],
        [
            'title' => 'Nilai Redaksi',
            'text' => 'Akurasi, transparansi sumber, independensi editorial, dan kebermanfaatan publik.',
        ],
    ],
])->name('info.about');
Route::view('/pedoman-media-siber', 'pages.static', [
    'seoTitle' => 'Pedoman Media Siber - Sebelas',
    'seoDescription' => 'Pedoman kerja redaksi media siber Sebelas.',
    'heading' => 'Pedoman Media Siber',
    'intro' => 'Sebelas mengikuti standar etika jurnalistik dan praktik media siber yang bertanggung jawab.',
    'sections' => [
        [
            'title' => 'Verifikasi Informasi',
            'text' => 'Setiap informasi wajib melalui proses cek fakta, konfirmasi sumber, dan validasi konteks.',
        ],
        [
            'title' => 'Koreksi & Ralat',
            'text' => 'Jika ditemukan kekeliruan, perbaikan dilakukan secepatnya disertai pembaruan yang transparan.',
        ],
        [
            'title' => 'Hak Jawab',
            'text' => 'Pihak yang dirugikan berhak mengajukan klarifikasi sesuai prosedur redaksi.',
        ],
    ],
])->name('info.media-guideline');
Route::view('/ketentuan-dan-kebijakan-privasi', 'pages.static', [
    'seoTitle' => 'Ketentuan & Kebijakan Privasi - Sebelas',
    'seoDescription' => 'Ringkasan ketentuan penggunaan dan kebijakan privasi platform Sebelas.',
    'heading' => 'Ketentuan & Kebijakan Privasi',
    'intro' => 'Dengan menggunakan layanan Sebelas, pengguna menyetujui ketentuan penggunaan dan pengelolaan data berikut.',
    'sections' => [
        [
            'title' => 'Data Pengguna',
            'text' => 'Kami mengumpulkan data seperlunya untuk keamanan akun, personalisasi pengalaman, dan peningkatan layanan.',
        ],
        [
            'title' => 'Keamanan',
            'text' => 'Akses data dibatasi secara ketat, disertai kontrol internal untuk mencegah penyalahgunaan.',
        ],
        [
            'title' => 'Hak Pengguna',
            'text' => 'Pengguna dapat memperbarui profil, mengelola preferensi akun, dan meminta bantuan terkait privasi.',
        ],
    ],
])->name('info.privacy');
Route::view('/panduan-komunitas', 'pages.static', [
    'seoTitle' => 'Panduan Komunitas - Sebelas',
    'seoDescription' => 'Aturan komunitas untuk menjaga ruang diskusi yang sehat.',
    'heading' => 'Panduan Komunitas',
    'intro' => 'Sebelas mendorong diskusi yang sehat, aman, dan saling menghormati.',
    'sections' => [
        [
            'title' => 'Perilaku',
            'text' => 'Hindari ujaran kebencian, pelecehan, spam, provokasi, dan konten menyesatkan.',
        ],
        [
            'title' => 'Konten',
            'text' => 'Pastikan konten relevan, tidak melanggar hukum, serta menghormati hak cipta dan privasi pihak lain.',
        ],
        [
            'title' => 'Moderasi',
            'text' => 'Tim moderasi berhak meninjau, membatasi, atau menurunkan konten yang melanggar panduan.',
        ],
    ],
])->name('info.community');
Route::view('/cara-menulis-di-sebelas', 'pages.static', [
    'seoTitle' => 'Cara Menulis di Sebelas',
    'seoDescription' => 'Panduan singkat menulis artikel di Sebelas.',
    'heading' => 'Cara Menulis di Sebelas',
    'intro' => 'Ingin jadi kontributor? Berikut alur cepat agar tulisan kamu tayang dengan baik.',
    'sections' => [
        [
            'title' => '1. Lengkapi Profil',
            'text' => 'Isi nama, bio, foto profil, dan informasi dasar agar akun siap dipublikasikan.',
        ],
        [
            'title' => '2. Tulis dengan Struktur Jelas',
            'text' => 'Gunakan judul kuat, lead ringkas, isi berbasis data/sumber, dan penutup yang informatif.',
        ],
        [
            'title' => '3. Optimalkan Artikel',
            'text' => 'Tambahkan kanal, topik, gambar cover, caption, serta deskripsi SEO sebelum kirim review.',
        ],
    ],
])->name('info.write-guide');
Route::view('/bantuan', 'pages.static', [
    'seoTitle' => 'Bantuan - Sebelas',
    'seoDescription' => 'Pusat bantuan pengguna Sebelas.',
    'heading' => 'Bantuan',
    'intro' => 'Temukan jawaban cepat untuk kendala akun, penulisan, maupun publikasi konten.',
    'sections' => [
        [
            'title' => 'Akun & Login',
            'text' => 'Masalah masuk akun, lupa sandi, atau pembaruan data profil dapat diselesaikan dari menu profil.',
        ],
        [
            'title' => 'Publikasi',
            'text' => 'Artikel akan melalui proses review sebelum tayang. Status bisa dipantau di dashboard penulis.',
        ],
        [
            'title' => 'Kontak Tim',
            'text' => 'Untuk bantuan lanjutan, kirim email ke: support@sebelas.test',
        ],
    ],
])->name('info.help');
Route::view('/iklan', 'pages.static', [
    'seoTitle' => 'Iklan - Sebelas',
    'seoDescription' => 'Informasi kerja sama promosi dan iklan di Sebelas.',
    'heading' => 'Iklan',
    'intro' => 'Sebelas menyediakan berbagai format promosi untuk menjangkau audiens yang tepat.',
    'sections' => [
        [
            'title' => 'Format',
            'text' => 'Display banner, advertorial/native content, dan kolaborasi campaign tematik.',
        ],
        [
            'title' => 'Targeting',
            'text' => 'Segmentasi berdasarkan kanal, minat pembaca, serta pola konsumsi konten.',
        ],
        [
            'title' => 'Kontak',
            'text' => 'Untuk proposal media kit: ads@sebelas.test',
        ],
    ],
])->name('info.ads');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
    Route::get('/daftar-penulis', [AuthController::class, 'showAuthorRegister'])->name('authors.register.form');
    Route::post('/daftar-penulis', [AuthController::class, 'registerAuthor'])->name('authors.register');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::prefix('penulis')->name('writer.')->middleware(['auth'])->group(function () {
    Route::get('/dashboard', [WriterPostController::class, 'dashboard'])->name('dashboard');
    Route::get('/dashboard/trend-data', [WriterPostController::class, 'trendData'])->name('dashboard.trend-data');
    Route::get('/profil/edit', [WriterPostController::class, 'editProfile'])->name('profile.edit');
    Route::patch('/profil', [WriterPostController::class, 'updateProfile'])->name('profile.update');

    Route::middleware('approved.author')->group(function () {
        Route::get('/artikel', [WriterPostController::class, 'index'])->name('posts.index');
        Route::get('/artikel/tulis', [WriterPostController::class, 'create'])->name('posts.create');
        Route::post('/artikel', [WriterPostController::class, 'store'])->name('posts.store');
        Route::get('/artikel/{post}/edit', [WriterPostController::class, 'edit'])->name('posts.edit');
        Route::put('/artikel/{post}', [WriterPostController::class, 'update'])->name('posts.update');
    });

    Route::get('/media/picker', [WriterMediaController::class, 'picker'])->name('media.picker');
    Route::post('/media/picker', [WriterMediaController::class, 'store'])->name('media.store');
});

Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::name('dashboard.')->group(function () {
        Route::get('/authors', [AdminDashboardController::class, 'index'])->name('index');
        Route::get('/reports/export', [AdminDashboardController::class, 'exportCsv'])->name('reports.export');
        Route::get('/reports/trend-data', [AdminDashboardController::class, 'trendData'])->name('reports.trend-data');
    });

    Route::name('settings.')->group(function () {
        Route::get('/settings/ads', [AdminSettingsController::class, 'adsSettings'])->name('ads.show');
        Route::patch('/settings/ads', [AdminSettingsController::class, 'updateAdsSettings'])->name('ads.update');
        Route::get('/settings/seo', [AdminSettingsController::class, 'seoSettings'])->name('seo.show');
        Route::patch('/settings/seo', [AdminSettingsController::class, 'updateSeoSettings'])->name('seo.update');
        Route::get('/settings/taxonomy', [AdminSettingsController::class, 'taxonomySettings'])->name('taxonomy.show');
        Route::post('/settings/taxonomy/channel', [AdminSettingsController::class, 'storeChannel'])->name('taxonomy.channels.store');
        Route::post('/settings/taxonomy/topic', [AdminSettingsController::class, 'storeTopic'])->name('taxonomy.topics.store');
    });

    Route::name('moderation.')->group(function () {
        Route::patch('/authors/{user}/approve', [AdminModerationController::class, 'approveAuthor'])->name('authors.approve');
        Route::patch('/authors/{user}/reject', [AdminModerationController::class, 'rejectAuthor'])->name('authors.reject');
        Route::patch('/authors/{user}/verify', [AdminModerationController::class, 'verifyAuthor'])->name('authors.verify');
        Route::patch('/authors/{user}/unverify', [AdminModerationController::class, 'unverifyAuthor'])->name('authors.unverify');
        Route::patch('/posts/{post}/publish', [AdminModerationController::class, 'publishPost'])->name('posts.publish');
        Route::patch('/posts/{post}/reject', [AdminModerationController::class, 'rejectPost'])->name('posts.reject');
    });

    Route::name('users.')->group(function () {
        Route::get('/users', [AdminUserController::class, 'index'])->name('index');
        Route::patch('/users/{user}/role', [AdminUserController::class, 'updateRole'])->name('update-role');
    });

    Route::name('content.')->group(function () {
        Route::delete('/content/{postId}/force', [AdminContentController::class, 'forceDestroy'])->name('force-destroy');
        Route::delete('/content/trash/empty', [AdminContentController::class, 'emptyTrash'])->name('empty-trash');
    });

    Route::name('media.')->group(function () {
        Route::get('/media', [AdminMediaController::class, 'index'])->name('index');
        Route::post('/media', [AdminMediaController::class, 'store'])->name('store');
        Route::patch('/media', [AdminMediaController::class, 'update'])->name('update');
        Route::delete('/media/bulk', [AdminMediaController::class, 'bulkDestroy'])->name('bulk-destroy');
        Route::delete('/media', [AdminMediaController::class, 'destroy'])->name('destroy');
    });

    Route::name('redirects.')->group(function () {
        Route::get('/settings/redirects', [AdminRedirectController::class, 'index'])->name('index');
        Route::post('/settings/redirects', [AdminRedirectController::class, 'store'])->name('store');
        Route::patch('/settings/redirects/{rule}', [AdminRedirectController::class, 'update'])->name('update');
        Route::delete('/settings/redirects/{rule}', [AdminRedirectController::class, 'destroy'])->name('destroy');
    });
});

Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin.or.editor'])->group(function () {
    Route::name('content.')->group(function () {
        Route::get('/content', [AdminContentController::class, 'index'])->name('index');
        Route::get('/content/{post}/edit', [AdminContentController::class, 'edit'])->name('edit');
        Route::put('/content/{post}', [AdminContentController::class, 'update'])->name('update');
        Route::delete('/content/{post}', [AdminContentController::class, 'destroy'])->name('destroy');
        Route::patch('/content/{postId}/restore', [AdminContentController::class, 'restore'])->name('restore');
    });
});

Route::get('/penulis/{username}', [PublicController::class, 'author'])->name('authors.show');

Route::get('/{username}/{slug}', [PublicController::class, 'showPost'])
    ->where([
        'username' => '(?!penulis$|login$|logout$|breakingnews$|trending$|channel$|tag$|daftar-penulis$|sitemap\.xml$|robots\.txt$)[A-Za-z0-9_-]+',
        'slug' => '[A-Za-z0-9-]+',
    ])
    ->name('posts.show');
