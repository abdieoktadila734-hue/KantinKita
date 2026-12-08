@props([
    'chartData',
])

<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <!-- 7-Day Sales Line/Area Chart -->
    <div class="lg:col-span-7 rounded-3xl bg-surface border border-line p-6 shadow-card">
        <div class="flex items-center justify-between gap-2 mb-4">
            <div>
                <h2 class="text-lg font-display font-bold text-ink">Tren Penjualan 7 Hari Terakhir</h2>
                <p class="text-xs text-ink-muted">Omzet kasir dan rekap stok selesai per hari</p>
            </div>
            <span class="px-2.5 py-1 rounded-full bg-brand-soft text-brand-soft-text text-xs font-semibold">7 Hari</span>
        </div>
        <div class="h-72">
            <canvas id="chartPenjualan7Hari" aria-label="Grafik penjualan 7 hari terakhir"></canvas>
        </div>
    </div>

    <!-- Category Composition Doughnut -->
    <div class="lg:col-span-5 rounded-3xl bg-surface border border-line p-6 shadow-card">
        <div class="flex items-center justify-between gap-2 mb-4">
            <div>
                <h2 class="text-lg font-display font-bold text-ink">Komposisi per Kategori</h2>
                <p class="text-xs text-ink-muted">Kontribusi omzet berdasarkan kategori menu</p>
            </div>
        </div>
        <div class="h-72 flex items-center justify-center">
            <canvas id="chartKategoriMenu" aria-label="Grafik komposisi penjualan per kategori"></canvas>
        </div>
    </div>

    <!-- Top 5 Menu Horizontal Bar -->
    <div class="lg:col-span-12 rounded-3xl bg-surface border border-line p-6 shadow-card">
        <div class="flex items-center justify-between gap-2 mb-4">
            <div>
                <h2 class="text-lg font-display font-bold text-ink">Top 5 Menu Terlaris</h2>
                <p class="text-xs text-ink-muted">Porsi dari kasir dan rekap stok selesai</p>
            </div>
        </div>
        <div class="h-64">
            <canvas id="chartTop5Menu" aria-label="Grafik top 5 menu terlaris"></canvas>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const data = @json($chartData);
        const charts = {};

        function readToken(name, fallback) {
            const value = getComputedStyle(document.documentElement).getPropertyValue(name).trim();
            return value || fallback;
        }

        function getPalette() {
            const dark = document.documentElement.classList.contains('dark');
            return {
                dark,
                text: readToken('--text-body', dark ? '#E2E0DA' : '#302D28'),
                muted: readToken('--text-muted', dark ? '#A09C93' : '#6B675F'),
                grid: dark ? 'rgba(160, 156, 147, 0.2)' : 'rgba(23, 21, 18, 0.12)',
                tooltipBg: dark ? '#F5F4F0' : '#171512',
                tooltipText: dark ? '#171512' : '#FFFFFF',
                line: readToken('--chart-1', dark ? '#FB923C' : '#9A3412'),
                fillTop: dark ? 'rgba(255, 122, 69, 0.20)' : 'rgba(255, 91, 31, 0.18)',
                fillBottom: dark ? 'rgba(255, 122, 69, 0.01)' : 'rgba(255, 91, 31, 0.01)',
                doughnut: [1, 2, 3, 4, 5].map((number) =>
                    readToken(`--chart-${number}`, dark ? '#FB923C' : '#9A3412')
                ),
            };
        }

        function renderCharts() {
            const p = getPalette();

            Object.values(charts).forEach((c) => c && c.destroy());

            const ctxLine = document.getElementById('chartPenjualan7Hari')?.getContext('2d');
            if (ctxLine) {
                const grad = ctxLine.createLinearGradient(0, 0, 0, 260);
                grad.addColorStop(0, p.fillTop);
                grad.addColorStop(1, p.fillBottom);

                charts.line = new window.Chart(ctxLine, {
                    type: 'line',
                    data: {
                        labels: data.harian.labels,
                        datasets: [{
                            label: 'Penjualan',
                            data: data.harian.values,
                            borderColor: p.line,
                            backgroundColor: grad,
                            fill: true,
                            tension: 0.35,
                            borderWidth: 2.5,
                            pointRadius: 4,
                            pointBackgroundColor: p.line,
                        }],
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                backgroundColor: p.tooltipBg,
                                titleColor: p.tooltipText,
                                bodyColor: p.tooltipText,
                                borderColor: p.line,
                                borderWidth: 1,
                                callbacks: {
                                    label: (ctx) => ' ' + window.formatRupiah(ctx.parsed.y),
                                },
                            },
                        },
                        scales: {
                            x: { grid: { display: false }, ticks: { color: p.muted } },
                            y: {
                                beginAtZero: true,
                                grid: { color: p.grid },
                                ticks: {
                                    color: p.muted,
                                    callback: (val) => window.formatRupiah(val),
                                },
                            },
                        },
                    },
                });
            }

            const ctxKat = document.getElementById('chartKategoriMenu')?.getContext('2d');
            if (ctxKat) {
                charts.doughnut = new window.Chart(ctxKat, {
                    type: 'doughnut',
                    data: {
                        labels: data.kategori.labels.length ? data.kategori.labels : ['Belum ada data'],
                        datasets: [{
                            data: data.kategori.values.length ? data.kategori.values : [1],
                    backgroundColor: data.kategori.values.length ? p.doughnut : [p.grid],
                            borderWidth: 2,
                    borderColor: p.dark ? '#151513' : '#FFFFFF',
                            hoverOffset: 6,
                        }],
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '66%',
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: { color: p.text, padding: 14, usePointStyle: true },
                            },
                            tooltip: {
                                backgroundColor: p.tooltipBg,
                                titleColor: p.tooltipText,
                                bodyColor: p.tooltipText,
                                borderColor: p.line,
                                borderWidth: 1,
                                callbacks: {
                                    label: (ctx) => data.kategori.values.length
                                        ? ` ${ctx.label}: ${window.formatRupiah(ctx.parsed)}`
                                        : ' Belum ada transaksi',
                                },
                            },
                        },
                    },
                });
            }

            const ctxTop = document.getElementById('chartTop5Menu')?.getContext('2d');
            if (ctxTop) {
                charts.bar = new window.Chart(ctxTop, {
                    type: 'bar',
                    data: {
                        labels: data.topMenu.labels.length ? data.topMenu.labels : ['Belum ada data'],
                        datasets: [{
                            label: 'Porsi Terjual',
                            data: data.topMenu.values.length ? data.topMenu.values : [0],
                            backgroundColor: p.line,
                            borderRadius: 10,
                            barThickness: 22,
                        }],
                    },
                    options: {
                        indexAxis: 'y',
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false },
                            tooltip: { backgroundColor: p.tooltipBg, titleColor: p.tooltipText, bodyColor: p.tooltipText, borderColor: p.line, borderWidth: 1 },
                        },
                        scales: {
                            x: { beginAtZero: true, grid: { color: p.grid }, ticks: { color: p.muted, precision: 0 } },
                            y: { grid: { display: false }, ticks: { color: p.text } },
                        },
                    },
                });
            }
        }

        renderCharts();
        window.addEventListener('kantinkita:theme-changed', renderCharts);
    });
</script>
@endpush

