@php
    $seoTitle = 'Dashboard Penulis';
@endphp

@extends('layouts.app')

@section('content')
    <section class="card">
        <span class="badge">Akun Penulis</span>
        <h1>Halo, {{ $user->name }}</h1>
        @if($user->isAdminOrEditor())
            <p class="muted">
                Role akun:
                <strong>{{ strtoupper($user->role) }}</strong>
            </p>
        @else
            <p class="muted">
                Status verifikasi:
                <strong>{{ strtoupper($user->author_status) }}</strong>
            </p>
        @endif

        @if($user->isApprovedAuthor() || $user->isAdminOrEditor())
            <a class="btn" href="{{ route('writer.posts.create') }}">Tulis Artikel Baru</a>
            <a class="btn" href="{{ route('writer.profile.edit') }}" style="margin-left:8px;">Edit Profil</a>
            @if($user->isAdminOrEditor())
                <p class="help" style="margin-top:10px;">Anda dapat menulis, mengedit, dan mengelola konten sesuai hak akses akun.</p>
            @endif
        @else
            <p class="help">Tunggu admin menyetujui akun Anda sebelum menulis.</p>
        @endif
    </section>

    <section class="section">
        <form id="writer-trend-filter" class="card" method="GET" action="{{ route('writer.dashboard') }}" style="display:grid;gap:10px;grid-template-columns:1fr 1fr auto;">
            <label style="margin-bottom:0;">Dari Tanggal
                <input type="date" name="trend_from" value="{{ $trendFrom->toDateString() }}">
            </label>
            <label style="margin-bottom:0;">Sampai Tanggal
                <input type="date" name="trend_to" value="{{ $trendTo->toDateString() }}">
            </label>
            <button class="btn" type="submit">Filter Trend</button>
        </form>
    </section>

    <section class="section">
        <div class="grid grid-3">
            <article class="card">
                <h3>Total Artikel</h3>
                <p style="font-size:30px;margin:0;">{{ number_format($totalPosts) }}</p>
            </article>
            <article class="card">
                <h3>Artikel Published</h3>
                <p style="font-size:30px;margin:0;">{{ number_format($publishedPosts) }}</p>
            </article>
            <article class="card">
                <h3>Total Views</h3>
                <p style="font-size:30px;margin:0;">{{ number_format($totalViews) }}</p>
            </article>
            <article class="card">
                <h3>Unique Visitors</h3>
                <p style="font-size:30px;margin:0;">{{ number_format($totalUniqueViews) }}</p>
            </article>
        </div>
    </section>

    <section class="section">
        <h2>Trend Views</h2>
        <div class="grid grid-3">
            <article class="card" style="grid-column: span 2;">
                <h3>Trend Harian</h3>
                <canvas id="writerDailyChart" height="150"></canvas>
            </article>
            <article class="card">
                <h3>Trend Mingguan</h3>
                <canvas id="writerWeeklyChart" height="220"></canvas>
            </article>
        </div>
        <p class="help">Teal tua = Views, Teal = Unique visitors. Arahkan kursor ke bar untuk detail.</p>
    </section>

    <section class="section">
        <h2>Performa per Channel</h2>
        <div class="card" style="overflow:auto;">
            <table style="width:100%;border-collapse:collapse;font-size:14px;">
                <thead>
                    <tr>
                        <th style="text-align:left;padding:10px;border-bottom:1px solid #ececec;">Channel</th>
                        <th style="text-align:left;padding:10px;border-bottom:1px solid #ececec;">Jumlah Artikel</th>
                        <th style="text-align:left;padding:10px;border-bottom:1px solid #ececec;">Total Views</th>
                        <th style="text-align:left;padding:10px;border-bottom:1px solid #ececec;">Unique Visitors</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categoryStats as $stat)
                        <tr>
                            <td style="padding:10px;border-bottom:1px solid #f4f4f4;">{{ $stat->category_name }}</td>
                            <td style="padding:10px;border-bottom:1px solid #f4f4f4;">{{ number_format($stat->posts_count) }}</td>
                            <td style="padding:10px;border-bottom:1px solid #f4f4f4;">{{ number_format($stat->views_total) }}</td>
                            <td style="padding:10px;border-bottom:1px solid #f4f4f4;">{{ number_format($stat->unique_views_total) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" style="padding:12px;">Belum ada data statistik channel.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="section">
        <h2>Artikel Terbaru Anda</h2>
        <div class="grid grid-3">
            @forelse($latestPosts as $post)
                <article class="card">
                    <span class="badge">{{ strtoupper($post->status) }}</span>
                    <h3>{{ $post->title }}</h3>
                    <p class="muted">{{ $post->excerpt }}</p>
                    <p class="meta">{{ number_format($post->views_count) }} views - {{ number_format($post->unique_views_count) }} unique</p>
                    @if($post->status === 'published')
                        <span class="help">Sudah dipublikasikan, tidak bisa diedit.</span>
                    @else
                        <a href="{{ route('writer.posts.edit', $post) }}">Edit</a>
                    @endif
                </article>
            @empty
                <p>Belum ada artikel.</p>
            @endforelse
        </div>
    </section>

    <script>
        (() => {
            const trendEndpoint = @json(route('writer.dashboard.trend-data'));
            const filterForm = document.getElementById('writer-trend-filter');
            let chartData = {
                daily: {
                    labels: @json($dailyViewLabels),
                    views: @json($dailyViewSeries),
                    unique: @json($dailyUniqueSeries),
                },
                weekly: {
                    labels: @json($weeklyViewLabels),
                    views: @json($weeklyViewSeries),
                    unique: @json($weeklyUniqueSeries),
                }
            };

            renderCharts(chartData);

            async function refreshCharts() {
                try {
                    const params = new URLSearchParams(new FormData(filterForm));
                    const response = await fetch(`${trendEndpoint}?${params.toString()}`, {
                        headers: { 'Accept': 'application/json' }
                    });
                    if (!response.ok) return;
                    const nextData = await response.json();
                    if (!nextData?.daily || !nextData?.weekly) return;
                    chartData = nextData;
                    renderCharts(chartData);
                } catch (_) {
                    // Silent fail to keep current chart state stable.
                }
            }

            function renderCharts(data) {
                drawBarsWithTooltip(
                    'writerDailyChart',
                    data.daily.labels,
                    data.daily.views,
                    data.daily.unique,
                    '#00948d',
                    '#00B8AE'
                );
                drawBarsWithTooltip(
                    'writerWeeklyChart',
                    data.weekly.labels,
                    data.weekly.views,
                    data.weekly.unique,
                    '#00948d',
                    '#00B8AE'
                );
            }

            function drawBarsWithTooltip(canvasId, labels, primary, secondary, colorA, colorB) {
                const canvas = document.getElementById(canvasId);
                if (!canvas || !canvas.getContext) return;
                const ctx = canvas.getContext('2d');
                const ratio = window.devicePixelRatio || 1;
                canvas.width = canvas.clientWidth * ratio;
                canvas.height = canvas.clientHeight * ratio;
                ctx.setTransform(1, 0, 0, 1, 0, 0);
                ctx.scale(ratio, ratio);
                const w = canvas.clientWidth;
                const h = canvas.clientHeight;
                const pad = { top: 12, right: 10, bottom: 30, left: 30 };
                const chartW = w - pad.left - pad.right;
                const chartH = h - pad.top - pad.bottom;
                const size = Math.max(labels.length, primary.length, secondary.length, 1);
                const max = Math.max(1, ...primary.map(Number), ...secondary.map(Number));
                const slot = chartW / size;
                const barW = Math.max(8, slot * 0.32);
                const bars = [];

                ctx.clearRect(0, 0, w, h);
                ctx.fillStyle = '#6d6d6d';
                ctx.font = '11px Segoe UI';
                ctx.textAlign = 'center';

                labels.forEach((label, index) => {
                    const valueA = Number(primary[index] || 0);
                    const valueB = Number(secondary[index] || 0);
                    const baseX = pad.left + (index * slot) + ((slot - (barW * 2 + 4)) / 2);
                    const barAH = (valueA / max) * chartH;
                    const barBH = (valueB / max) * chartH;
                    const yA = pad.top + (chartH - barAH);
                    const yB = pad.top + (chartH - barBH);

                    ctx.fillStyle = colorA;
                    ctx.fillRect(baseX, yA, barW, barAH);
                    bars.push({ x: baseX, y: yA, w: barW, h: barAH, label, series: 'views', value: valueA });

                    ctx.fillStyle = colorB;
                    ctx.fillRect(baseX + barW + 4, yB, barW, barBH);
                    bars.push({ x: baseX + barW + 4, y: yB, w: barW, h: barBH, label, series: 'unique', value: valueB });

                    const tickStep = labels.length <= 8 ? 1 : Math.ceil(labels.length / 6);
                    const isLast = index === labels.length - 1;
                    if (index % tickStep === 0 || isLast) {
                        ctx.fillStyle = '#6d6d6d';
                        ctx.fillText(label, baseX + barW, h - 10);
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
