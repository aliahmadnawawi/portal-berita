@php
    $seoTitle = 'Admin Review Penulis';
@endphp

@extends('layouts.app')

@section('content')
    @include('admin.partials.nav')
    @php
        $quickBase = request()->except(['trend_from', 'trend_to', 'authors_page', 'posts_page']);
        $today = now()->toDateString();
        $last7 = now()->subDays(6)->toDateString();
        $last30 = now()->subDays(29)->toDateString();
        $pendingAuthorsCount = count($pendingAuthors);
        $pendingPostsTotal = method_exists($pendingPosts, 'total') ? $pendingPosts->total() : count($pendingPosts);
        $authorsVisibleTotal = method_exists($latestAuthors, 'total') ? $latestAuthors->total() : count($latestAuthors);
        $trackedChannels = count($categoryPerformance);
    @endphp
    <x-admin.card-section
        badge="Admin Panel"
        title="Review Penulis & Artikel"
        subtitle="Setujui penulis baru dan kurasi artikel yang menunggu publikasi."
    />

    <section class="section">
        <x-admin.page-grid :cols="4">
            <x-admin.stat-card label="Penulis Pending" :value="$pendingAuthorsCount" hint="Menunggu persetujuan admin" />
            <x-admin.stat-card label="Artikel Pending" :value="$pendingPostsTotal" hint="Belum dipublikasi" />
            <x-admin.stat-card label="Penulis Terekam" :value="$authorsVisibleTotal" hint="Dari daftar penulis terbaru" />
            <x-admin.stat-card label="Channel Terpantau" :value="$trackedChannels" hint="Dari statistik channel aktif" />
        </x-admin.page-grid>
    </section>

    <section class="section">
        @include('admin.partials.filters-main')
    </section>

    <section class="section">
        @include('admin.partials.filters-trend')
        <div id="adminTrendStatus" class="admin-trend-status" aria-live="polite"></div>
    </section>

    <section class="section">
        <h2>Penulis Menunggu Persetujuan</h2>
        <div class="grid">
            @forelse($pendingAuthors as $author)
                <article class="card">
                    <h3>{{ $author->name }} <small class="muted">({{ '@'.$author->username }})</small></h3>
                    <p class="muted">{{ $author->email }}</p>
                    <p>{{ $author->bio }}</p>
                    <div class="admin-actions">
                        <form method="POST" action="{{ route('admin.moderation.authors.approve', $author) }}">
                            @csrf
                            @method('PATCH')
                            <button class="btn" type="submit">Setujui</button>
                        </form>
                        <form method="POST" action="{{ route('admin.moderation.authors.reject', $author) }}">
                            @csrf
                            @method('PATCH')
                            <button class="btn btn-subtle" type="submit">Tolak</button>
                        </form>
                    </div>
                </article>
            @empty
                <article class="card admin-empty">
                    Tidak ada penulis pending untuk direview.
                </article>
            @endforelse
        </div>
    </section>

    <section class="section">
        <x-admin.header-actions title="Artikel Menunggu Review" subtitle="Daftar artikel yang siap dikurasi oleh admin." />
        <div class="card admin-table-wrap">
            <x-admin.table :headers="['Judul', 'Penulis', 'Channel', 'Status', 'Aksi']">
                @forelse($pendingPosts as $post)
                    <tr>
                        <td>
                            <strong>{{ $post->title }}</strong>
                            <div class="muted">{{ $post->excerpt }}</div>
                        </td>
                        <td>{{ $post->author->name }}</td>
                        <td>{{ $post->category->name }}</td>
                        <td><span class="badge">{{ strtoupper($post->status) }}</span></td>
                        <td>
                            <div class="admin-actions-tight">
                                <form method="POST" action="{{ route('admin.moderation.posts.publish', $post) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button class="btn" type="submit">Terbitkan</button>
                                </form>
                                <form method="POST" action="{{ route('admin.moderation.posts.reject', $post) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button class="btn btn-subtle" type="submit">Tolak</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="admin-empty">Tidak ada artikel sesuai filter.</td>
                    </tr>
                @endforelse
            </x-admin.table>
        </div>
        <div class="admin-mt-16">{{ $pendingPosts->appends(request()->query())->links('components.pagination') }}</div>
    </section>

    <section class="section">
        <h2>Riwayat Penulis</h2>
        <div class="card admin-table-wrap">
            <x-admin.table :headers="['Nama', 'Username', 'Email', 'Status', 'Verifikasi']">
                @forelse($latestAuthors as $author)
                    <tr>
                        <td>{{ $author->name }}</td>
                        <td>{{ '@'.$author->username }}</td>
                        <td>{{ $author->email }}</td>
                        <td><span class="badge">{{ strtoupper($author->author_status) }}</span></td>
                        <td>
                            @if($author->is_verified)
                                <img alt="verified-round" width="12" height="12" src="{{ asset('assets/icons/verified-round.svg') }}">
                            @else
                                <span class="badge badge-user">Pengguna</span>
                            @endif
                            <div class="admin-mt-6 admin-actions-tight">
                                @if($author->is_verified)
                                    <form method="POST" action="{{ route('admin.moderation.authors.unverify', $author) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-mini">Cabut</button>
                                    </form>
                                @else
                                    <form method="POST" action="{{ route('admin.moderation.authors.verify', $author) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-mini">Verifikasi</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="admin-empty">Data tidak ditemukan.</td>
                    </tr>
                @endforelse
            </x-admin.table>
        </div>
        <div class="admin-mt-16">{{ $latestAuthors->appends(request()->query())->links('components.pagination') }}</div>
    </section>

    <section class="section">
        <h2>Statistik Performa</h2>
        <div class="admin-dashboard-grid">
            <article class="card admin-span-2">
                <h3>Top Penulis (Views)</h3>
                <x-admin.table :headers="['Penulis', 'Artikel', 'Views', 'Unique']">
                    @forelse($authorPerformance as $author)
                        <tr>
                            <td>{{ $author->name }} <span class="muted">({{ '@'.$author->username }})</span></td>
                            <td>{{ number_format($author->posts_count) }}</td>
                            <td>{{ number_format($author->views_total) }}</td>
                            <td>{{ number_format($author->unique_views_total ?? 0) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="admin-empty">Belum ada data penulis.</td>
                        </tr>
                    @endforelse
                </x-admin.table>
            </article>
            <article class="card">
                <h3>Top Channel</h3>
                <x-admin.table :headers="['Channel', 'Artikel', 'Views', 'Unique']">
                    @forelse($categoryPerformance as $category)
                        <tr>
                            <td>{{ $category->name }}</td>
                            <td>{{ number_format($category->posts_count) }}</td>
                            <td>{{ number_format($category->views_total) }}</td>
                            <td>{{ number_format($category->unique_views_total ?? 0) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="admin-empty">Belum ada data channel.</td>
                        </tr>
                    @endforelse
                </x-admin.table>
            </article>
        </div>
    </section>

    <section class="section">
        <x-admin.header-actions title="Trend Harian & Mingguan" subtitle="Data view, unique visitor, dan published yang diperbarui otomatis.">
            <a class="btn" href="{{ route('admin.dashboard.reports.export', request()->query()) }}">Export CSV</a>
        </x-admin.header-actions>
        <div class="admin-dashboard-grid">
            <article class="card admin-span-2">
                <h3>Trend Harian</h3>
                <div class="admin-chart-wrap">
                    <div class="admin-chart-skeleton show" data-chart-skeleton></div>
                    <canvas id="adminDailyChart" height="170"></canvas>
                </div>
                <p class="help">Teal tua = Views, Teal = Unique visitors, Cokelat = Artikel Published.</p>
            </article>
            <article class="card">
                <h3>Trend Mingguan</h3>
                <div class="admin-chart-wrap">
                    <div class="admin-chart-skeleton show" data-chart-skeleton></div>
                    <canvas id="adminWeeklyChart" height="220"></canvas>
                </div>
                <p class="help">Teal tua = Views, Teal = Unique visitors, Cokelat = Artikel Published.</p>
            </article>
        </div>
    </section>

    <script>
        (() => {
            const trendEndpoint = @json(route('admin.dashboard.reports.trend-data'));
            const trendForm = document.getElementById('admin-trend-filter');
            const trendStatus = document.getElementById('adminTrendStatus');
            let chartData = {
                daily: {
                    labels: @json($dailyLabels),
                    views: @json($dailyViews),
                    unique: @json($dailyUnique),
                    published: @json($dailyPublished),
                },
                weekly: {
                    labels: @json($weeklyLabels),
                    views: @json($weeklyViews),
                    unique: @json($weeklyUnique),
                    published: @json($weeklyPublished),
                }
            };

            renderCharts(chartData);
            setChartsLoading(false);
            setInterval(refreshCharts, 30000);

            async function refreshCharts() {
                setChartsLoading(true);
                if (trendStatus) trendStatus.textContent = 'Memuat data tren terbaru...';
                const params = new URLSearchParams(new FormData(trendForm));
                try {
                    const response = await fetch(`${trendEndpoint}?${params.toString()}`, {
                        headers: { 'Accept': 'application/json' }
                    });
                    if (!response.ok) {
                        if (trendStatus) trendStatus.textContent = 'Gagal memuat tren.';
                        return;
                    }
                    chartData = await response.json();
                    renderCharts(chartData);
                    if (trendStatus) {
                        const stamp = new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
                        trendStatus.textContent = `Terakhir diperbarui ${stamp}`;
                    }
                } catch (error) {
                    if (trendStatus) trendStatus.textContent = 'Gagal memuat tren.';
                } finally {
                    setChartsLoading(false);
                }
            }

            function renderCharts(data) {
            drawMultiBars(
                'adminDailyChart',
                data.daily.labels,
                data.daily.views,
                data.daily.unique,
                data.daily.published,
                '#008d86',
                '#00B8AE',
                '#7b4f19'
            );

            drawMultiBars(
                'adminWeeklyChart',
                data.weekly.labels,
                data.weekly.views,
                data.weekly.unique,
                data.weekly.published,
                '#008d86',
                '#00B8AE',
                '#7b4f19'
            );
            }

            function drawMultiBars(canvasId, labels, views, uniques, published, colorA, colorB, colorC) {
                const canvas = document.getElementById(canvasId);
                if (!canvas || !canvas.getContext) return;
                const ctx = canvas.getContext('2d');
                const ratio = window.devicePixelRatio || 1;
                canvas.width = canvas.clientWidth * ratio;
                canvas.height = canvas.clientHeight * ratio;
                ctx.scale(ratio, ratio);

                const w = canvas.clientWidth;
                const h = canvas.clientHeight;
                const pad = { top: 12, right: 10, bottom: 30, left: 30 };
                const chartW = w - pad.left - pad.right;
                const chartH = h - pad.top - pad.bottom;
                const max = Math.max(1, ...views, ...uniques, ...published);
                const slot = chartW / Math.max(labels.length, 1);
                const barW = Math.max(6, slot * 0.24);
                const bars = [];

                ctx.clearRect(0, 0, w, h);
                ctx.font = '11px Segoe UI';
                ctx.textAlign = 'center';

                labels.forEach((label, i) => {
                    const a = Number(views[i] || 0);
                    const b = Number(uniques[i] || 0);
                    const c = Number(published[i] || 0);
                    const baseX = pad.left + (i * slot) + ((slot - (barW * 3 + 6)) / 2);

                    const aH = (a / max) * chartH;
                    const bH = (b / max) * chartH;
                    const cH = (c / max) * chartH;
                    const aY = pad.top + (chartH - aH);
                    const bY = pad.top + (chartH - bH);
                    const cY = pad.top + (chartH - cH);

                    ctx.fillStyle = colorA;
                    ctx.fillRect(baseX, aY, barW, aH);
                    bars.push({ x: baseX, y: aY, w: barW, h: aH, label, series: 'views', value: a });
                    ctx.fillStyle = colorB;
                    ctx.fillRect(baseX + barW + 4, bY, barW, bH);
                    bars.push({ x: baseX + barW + 4, y: bY, w: barW, h: bH, label, series: 'unique', value: b });
                    ctx.fillStyle = colorC;
                    ctx.fillRect(baseX + (barW * 2) + 6, cY, barW, cH);
                    bars.push({ x: baseX + (barW * 2) + 6, y: cY, w: barW, h: cH, label, series: 'published', value: c });

                    if (i % 2 === 0 || labels.length <= 8) {
                        ctx.fillStyle = '#6d6d6d';
                        ctx.fillText(label, baseX + (barW * 1.5), h - 10);
                    }
                });

                const tooltip = ensureTooltip();
                canvas.onmousemove = (event) => {
                    const rect = canvas.getBoundingClientRect();
                    const x = event.clientX - rect.left;
                    const y = event.clientY - rect.top;
                    const hit = bars.find((bar) => x >= bar.x && x <= bar.x + bar.w && y >= bar.y && y <= bar.y + bar.h);

                    if (!hit) {
                        tooltip.style.display = 'none';
                        return;
                    }

                    tooltip.style.display = 'block';
                    tooltip.style.left = `${event.pageX + 12}px`;
                    tooltip.style.top = `${event.pageY - 28}px`;
                    tooltip.textContent = `${hit.label} - ${hit.series}: ${hit.value}`;
                };
                canvas.onmouseleave = () => {
                    tooltip.style.display = 'none';
                };
            }

            function setChartsLoading(isLoading) {
                document.querySelectorAll('[data-chart-skeleton]').forEach((el) => {
                    el.classList.toggle('show', isLoading);
                });
            }

            function ensureTooltip() {
                let tip = document.getElementById('chart-tooltip');
                if (tip) return tip;
                tip = document.createElement('div');
                tip.id = 'chart-tooltip';
                tip.style.position = 'absolute';
                tip.style.display = 'none';
                tip.style.background = '#1f1f1f';
                tip.style.color = '#fff';
                tip.style.padding = '6px 8px';
                tip.style.borderRadius = '6px';
                tip.style.fontSize = '12px';
                tip.style.pointerEvents = 'none';
                tip.style.zIndex = '9999';
                document.body.appendChild(tip);
                return tip;
            }
        })();
    </script>
@endsection



