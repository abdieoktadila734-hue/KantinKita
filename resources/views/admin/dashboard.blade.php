<x-layouts.dashboard title="Dashboard Admin">
    <x-page-header
        title="Ringkasan Seluruh Kantin"
        subtitle="Pantau performa penjualan, stok, dan pengumuman dari empat kantin sekolah dalam satu tampilan."
    >
        <x-slot:actions>
            <x-button :href="route('admin.laporan.transaksi')" variant="secondary" size="sm">Laporan Transaksi</x-button>
            <x-button :href="route('admin.pengumuman.create')" size="sm">+ Pengumuman</x-button>
        </x-slot:actions>
    </x-page-header>

    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-8">
        <x-stat-card
            title="Omzet Hari Ini"
            :value="rupiah($penjualanHariIni)"
            :trend="($trenPenjualan >= 0 ? '+' : '') . $trenPenjualan . '%'"
            :trendUp="$trenPenjualan >= 0"
            subtitle="kasir + rekap stok dibanding kemarin"
            :featured="true"
        >
            <x-slot:icon>
                <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
            </x-slot:icon>
        </x-stat-card>

        <x-stat-card
            title="Transaksi Tunai Hari Ini"
            :value="number_format($jumlahTransaksiHariIni)"
            trend="Kasir langsung"
            :trendUp="true"
            subtitle="seluruh kantin"
        >
            <x-slot:icon>
                <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 2v20l2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1V2l-2 1-2-1-2 1-2-1-2 1-2-1-2 1Z"/><path d="M8 7h8M8 11h8"/></svg>
            </x-slot:icon>
        </x-stat-card>

        <x-stat-card
            title="Menu Terlaris (30 Hari)"
            :value="$menuTerlaris?->menu?->nama_menu ?? 'Belum ada'"
            :trend="$menuTerlaris ? $menuTerlaris->total_terjual . ' porsi' : '0 porsi'"
            subtitle="lintas kantin"
        >
            <x-slot:icon>
                <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="m12 3-1.912 5.813a2 2 0 0 1-1.275 1.275L3 12l5.813 1.912a2 2 0 0 1 1.275 1.275L12 21l1.912-5.813a2 2 0 0 1 1.275-1.275L21 12l-5.813-1.912a2 2 0 0 1-1.275-1.275L12 3Z"/></svg>
            </x-slot:icon>
        </x-stat-card>

        <x-stat-card
            title="Perlu Perhatian"
            :value="$menuStokRendah->count() . ' menu'"
            :trend="$bahanHampirHabisCount . ' bahan menipis'"
            :trendUp="$bahanHampirHabisCount === 0 && $menuStokRendah->isEmpty()"
            subtitle="stok rendah / habis"
        >
            <x-slot:icon>
                <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><path d="M12 9v4M12 17h.01"/></svg>
            </x-slot:icon>
        </x-stat-card>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 mb-8">
        <div class="lg:col-span-7 rounded-3xl bg-surface border border-line p-6 shadow-card">
            <div class="flex items-start justify-between gap-3 mb-4">
                <div>
                    <h2 class="text-lg font-display font-bold text-ink">Perbandingan Omzet Kantin</h2>
                    <p class="text-xs text-ink-muted">Transaksi kasir dan rekap stok selesai, seluruh periode</p>
                </div>
                <span class="px-2.5 py-1 rounded-full bg-brand-soft text-brand-soft-text text-xs font-semibold">4 Kantin</span>
            </div>
            <div class="h-64">
                <canvas id="chartPerbandinganKantin" aria-label="Grafik perbandingan omzet per kantin"></canvas>
            </div>
            <div class="mt-4 flex flex-wrap gap-x-5 gap-y-2" aria-label="Keterangan warna kantin">
                @foreach ($chartPerbandingan['labels'] as $index => $namaKantin)
                    <span class="inline-flex items-center gap-2 text-xs font-semibold text-ink-secondary">
                        <span class="h-3 w-3 rounded-sm shrink-0" style="background-color: var(--chart-{{ ($index % 5) + 1 }})"></span>
                        {{ $namaKantin }}
                    </span>
                @endforeach
            </div>
        </div>

        <div class="lg:col-span-5 rounded-3xl bg-surface border border-line p-6 shadow-card">
            <h2 class="text-lg font-display font-bold text-ink mb-1">Kepatuhan Setoran Pemasok</h2>
            <p class="text-xs text-ink-muted mb-4">Status pembayaran setoran bahan baku</p>

            @php
                $lunas = $kepatuhanSetoran->get('lunas');
                $belum = $kepatuhanSetoran->get('belum_lunas');
                $totalSetoran = ($lunas?->jumlah ?? 0) + ($belum?->jumlah ?? 0);
                $persenLunas = $totalSetoran > 0 ? round((($lunas?->jumlah ?? 0) / $totalSetoran) * 100) : 0;
            @endphp

            <div class="flex items-end justify-between gap-4">
                <div>
                    <p class="text-3xl font-display font-bold text-ink tabular-nums">{{ $persenLunas }}%</p>
                    <p class="text-xs text-ink-muted">setoran sudah lunas</p>
                </div>
                <a href="{{ route('admin.laporan.setoran-pemasok') }}" class="text-sm font-semibold text-brand hover:underline">Rincian →</a>
            </div>

            <div class="mt-4 h-2.5 rounded-full bg-surface-muted overflow-hidden" role="img" aria-label="{{ $persenLunas }} persen setoran lunas">
                <div class="h-full rounded-full bg-gradient-to-r from-brand to-accent" style="width: {{ $persenLunas }}%"></div>
            </div>

            <div class="mt-5 space-y-3">
                <div class="flex items-center justify-between p-3 rounded-2xl bg-brand-soft/60 border border-brand/15">
                    <div class="flex items-center gap-2.5">
                        <span class="h-2.5 w-2.5 rounded-full bg-brand"></span>
                        <span class="text-sm font-medium text-ink">Lunas</span>
                    </div>
                    <div class="text-right">
                        <p class="font-mono text-sm font-bold text-ink">{{ rupiah($lunas?->nominal ?? 0) }}</p>
                        <p class="text-[11px] text-ink-muted">{{ $lunas?->jumlah ?? 0 }} setoran</p>
                    </div>
                </div>
                <div class="flex items-center justify-between p-3 rounded-2xl bg-warning-soft/60 border border-warning/15">
                    <div class="flex items-center gap-2.5">
                        <span class="h-2.5 w-2.5 rounded-full bg-warning"></span>
                        <span class="text-sm font-medium text-ink">Belum Lunas</span>
                    </div>
                    <div class="text-right">
                        <p class="font-mono text-sm font-bold text-ink">{{ rupiah($belum?->nominal ?? 0) }}</p>
                        <p class="text-[11px] text-ink-muted">{{ $belum?->jumlah ?? 0 }} setoran</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('partials.dashboard-charts', ['chartData' => $chartData])

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 mt-8">
        <div class="lg:col-span-7 space-y-6">
            <div class="rounded-3xl dashboard-panel border border-line p-6 shadow-card">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h2 class="text-lg font-display font-bold text-ink">Stok Menu Perlu Perhatian</h2>
                        <p class="text-xs text-ink-muted">Menu habis atau tersisa 5 porsi ke bawah</p>
                    </div>
                    <a href="{{ route('admin.laporan.menu', ['status' => 'habis']) }}" class="text-sm font-semibold text-brand hover:underline">Semua →</a>
                </div>
                <div class="grid sm:grid-cols-2 gap-3">
                    @forelse ($menuStokRendah as $menu)
                        <div class="p-3.5 rounded-2xl border border-line bg-surface-muted/45">
                            <div class="flex items-start justify-between gap-2">
                                <div class="min-w-0">
                                    <p class="font-semibold text-sm text-ink truncate">{{ $menu->nama_menu }}</p>
                                    <p class="text-xs text-ink-muted">{{ $menu->kantin?->nama_kantin }}</p>
                                </div>
                                <span class="shrink-0 inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[11px] font-semibold {{ $menu->stok <= 0 ? 'bg-ink-muted/10 text-ink-muted' : 'bg-warning-soft text-warning' }}">
                                    {{ $menu->stok <= 0 ? 'Habis' : 'Sisa '.$menu->stok }}
                                </span>
                            </div>
                            <div class="mt-2 h-1.5 rounded-full bg-surface overflow-hidden">
                                <div class="h-full rounded-full {{ $menu->stok <= 0 ? 'bg-ink-muted' : 'bg-warning' }}" style="width: {{ min(100, max(4, ($menu->stok / 10) * 100)) }}%"></div>
                            </div>
                        </div>
                    @empty
                        <p class="sm:col-span-2 text-sm text-ink-muted">Semua stok menu dalam kondisi aman.</p>
                    @endforelse
                </div>
            </div>

            <div class="rounded-3xl dashboard-panel border border-line p-6 shadow-card">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h2 class="text-lg font-display font-bold text-ink">Pengumuman Terbaru</h2>
                        <p class="text-xs text-ink-muted">Informasi yang tampil untuk murid</p>
                    </div>
                    <a href="{{ route('admin.pengumuman.index') }}" class="text-sm font-semibold text-brand hover:underline">Kelola →</a>
                </div>
                <div class="space-y-3">
                    @forelse ($pengumumanTerbaru as $info)
                        <div class="p-3.5 rounded-2xl border border-line bg-surface-muted/40 flex items-start gap-3">
                            <div class="h-9 w-9 rounded-xl bg-brand-soft text-brand-soft-text flex items-center justify-center shrink-0">
                                <svg class="w-4.5 h-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m3 11 18-5v12L3 14v-3Z"/><path d="M11.6 16.8a3 3 0 1 1-5.8-1.6"/></svg>
                            </div>
                            <div class="min-w-0 flex-1">
                                <div class="flex items-start justify-between gap-2">
                                    <p class="font-semibold text-sm text-ink truncate">{{ $info->judul }}</p>
                                    <x-badge-status :status="$info->status" />
                                </div>
                                <p class="text-xs text-ink-muted mt-0.5">
                                    {{ $info->kantin?->nama_kantin ?? 'Semua Kantin' }} ·
                                    {{ tanggal_id($info->created_at, 'd M Y') }}
                                </p>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-ink-muted">Belum ada pengumuman.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="lg:col-span-5 space-y-6">
            <div class="rounded-3xl dashboard-panel border border-line p-6 shadow-card">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-lg font-display font-bold text-ink">Transaksi Terbaru</h2>
                    <a href="{{ route('admin.laporan.transaksi') }}" class="text-sm font-semibold text-brand hover:underline">Semua →</a>
                </div>
                <div class="space-y-2.5">
                    @forelse ($transaksiTerbaru as $trx)
                        <div class="p-3 rounded-2xl border border-line bg-surface-muted/35 flex items-center justify-between gap-3">
                            <div class="min-w-0">
                                <p class="font-mono text-xs font-bold text-ink truncate">{{ $trx->kode_transaksi }}</p>
                                <p class="text-[11px] text-ink-muted">{{ $trx->kantin?->nama_kantin }} · {{ tanggal_id($trx->tanggal_transaksi, 'd M, H:i') }}</p>
                            </div>
                            <div class="text-right shrink-0">
                                <p class="font-mono text-sm font-semibold text-ink">{{ rupiah($trx->total_harga) }}</p>
                                <x-badge-status :status="$trx->status" />
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-ink-muted">Belum ada transaksi.</p>
                    @endforelse
                </div>
            </div>

            <div class="rounded-3xl dashboard-panel border border-line p-6 shadow-card">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-lg font-display font-bold text-ink">Peringatan Bahan</h2>
                    <a href="{{ route('admin.laporan.bahan-baku', ['hampir_habis' => 1]) }}" class="text-sm font-semibold text-brand hover:underline">Semua →</a>
                </div>
                <div class="space-y-3">
                    @forelse ($peringatanStok as $bahan)
                        <div class="p-3.5 rounded-2xl bg-warning-soft/55 border border-warning/20 flex items-center justify-between gap-3">
                            <div class="min-w-0">
                                <p class="font-semibold text-sm text-ink truncate">{{ $bahan->nama_bahan }}</p>
                                <p class="text-xs text-ink-secondary">{{ $bahan->kantin?->nama_kantin }} · min {{ angka_id($bahan->stok_minimum) }} {{ $bahan->satuan }}</p>
                            </div>
                            <span class="font-mono text-sm font-bold text-warning shrink-0">{{ angka_id($bahan->stok) }} {{ $bahan->satuan }}</span>
                        </div>
                    @empty
                        <p class="text-sm text-ink-muted">Semua stok bahan baku aman.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const canvas = document.getElementById('chartPerbandinganKantin');
            if (!canvas) return;

            const data = @json($chartPerbandingan);
            let chart = null;

            const render = () => {
                const dark = document.documentElement.classList.contains('dark');
                const colors = {
                    text: dark ? '#F5F4F0' : '#171512',
                    muted: dark ? '#A09C93' : '#6B675F',
                    grid: dark ? 'rgba(160, 156, 147, 0.14)' : 'rgba(23, 21, 18, 0.12)',
                    tooltipBg: dark ? '#1F1E1B' : '#171512',
                    tooltipText: dark ? '#F5F4F0' : '#FFFFFF',
                };
                const palette = [1, 2, 3, 4, 5].map((number) =>
                    getComputedStyle(document.documentElement).getPropertyValue(`--chart-${number}`).trim()
                );

                if (chart) chart.destroy();

                chart = new window.Chart(canvas.getContext('2d'), {
                    type: 'bar',
                    data: {
                        labels: data.labels,
                        datasets: [{
                            label: 'Omzet',
                            data: data.values,
                            backgroundColor: data.labels.map((_, index) => palette[index % palette.length]),
                            hoverBackgroundColor: data.labels.map((_, index) => palette[index % palette.length]),
                            borderColor: data.labels.map((_, index) => palette[index % palette.length]),
                            borderWidth: 1,
                            borderRadius: 12,
                            maxBarThickness: 46,
                        }],
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                backgroundColor: colors.tooltipBg,
                                titleColor: colors.tooltipText,
                                bodyColor: colors.tooltipText,
                                borderColor: dark ? '#45413A' : '#302D28',
                                borderWidth: 1,
                                callbacks: { label: (ctx) => ' ' + window.formatRupiah(ctx.parsed.y) },
                            },
                        },
                        scales: {
                            x: { grid: { display: false }, ticks: { color: colors.text, font: { size: 11 } } },
                            y: {
                                beginAtZero: true,
                                grid: { color: colors.grid },
                                ticks: { color: colors.muted, callback: (value) => window.formatRupiah(value) },
                            },
                        },
                    },
                });
            };

            render();
            window.addEventListener('kantinkita:theme-changed', render);
        });
    </script>
    @endpush
</x-layouts.dashboard>
