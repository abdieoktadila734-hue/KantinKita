<x-layouts.dashboard title="Dashboard Pengelola">
    <x-page-header
        :title="'Dashboard ' . ($kantin?->nama_kantin ?? 'Kantin')"
        :subtitle="'Ringkasan operasional, penjualan, stok bahan baku, dan jadwal piket hari ini.'"
    >
        <x-slot:actions>
            <x-button :href="route('pengelola.kasir.index')">
                + Buka Kasir Langsung
            </x-button>
            <x-button :href="route('pengelola.verifikasi.index')" variant="secondary">
                Verifikasi QR
            </x-button>
        </x-slot:actions>
    </x-page-header>

    <!-- 4 Metric Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-8">
        <x-stat-card
            title="Penjualan Hari Ini"
            :value="rupiah($penjualanHariIni)"
            :trend="($trenPenjualan >= 0 ? '+' : '') . $trenPenjualan . '%'"
            :trendUp="$trenPenjualan >= 0"
            subtitle="kasir + rekap stok dibanding kemarin"
            :featured="true"
        >
            <x-slot:icon>
                <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
            </x-slot:icon>
        </x-stat-card>

        <x-stat-card
            title="Transaksi Tunai"
            :value="number_format($jumlahTransaksiHariIni)"
            :trend="'Kasir langsung'"
            :trendUp="true"
            subtitle="hari ini"
        >
            <x-slot:icon>
                <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 2v20l2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1V2l-2 1-2-1-2 1-2-1-2 1-2-1-2 1Z"/><path d="M8 7h8M8 11h8"/></svg>
            </x-slot:icon>
        </x-stat-card>

        <x-stat-card
            title="Menu Terlaris (30 Hr)"
            :value="$menuTerlaris?->menu?->nama_menu ?? 'Belum ada'"
            :trend="$menuTerlaris ? $menuTerlaris->total_terjual . ' terjual' : '0 terjual'"
            subtitle="performa terbaik"
        >
            <x-slot:icon>
                <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="m12 3-1.912 5.813a2 2 0 0 1-1.275 1.275L3 12l5.813 1.912a2 2 0 0 1 1.275 1.275L12 21l1.912-5.813a2 2 0 0 1 1.275-1.275L21 12l-5.813-1.912a2 2 0 0 1-1.275-1.275L12 3Z"/></svg>
            </x-slot:icon>
        </x-stat-card>

        <x-stat-card
            title="Bahan Hampir Habis"
            :value="$bahanHampirHabisCount . ' item'"
            :trend="$bahanHampirHabisCount > 0 ? 'Perlu restok' : 'Stok aman'"
            :trendUp="$bahanHampirHabisCount === 0"
            subtitle="stok ≤ minimum"
        >
            <x-slot:icon>
                <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><path d="M12 9v4M12 17h.01"/></svg>
            </x-slot:icon>
        </x-stat-card>
    </div>

    <!-- Charts -->
    <div class="mb-8">
        @include('partials.dashboard-charts', ['chartData' => $chartData])
    </div>

    <!-- Bottom Grid: Recent Transactions + Stock Alerts + Today Duty -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-7 rounded-3xl dashboard-panel border border-line p-6 shadow-card">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-display font-bold text-ink">Transaksi Terbaru</h2>
                <a href="{{ route('pengelola.transaksi.index') }}" class="text-sm font-semibold text-brand hover:underline">Lihat semua →</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="text-xs uppercase text-ink-muted border-b border-line">
                        <tr>
                            <th class="py-2.5 pr-3">Kode</th>
                            <th class="py-2.5 pr-3">Pemesan</th>
                            <th class="py-2.5 pr-3">Total</th>
                            <th class="py-2.5">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line/70">
                        @forelse ($transaksiTerbaru as $trx)
                            <tr>
                                <td class="py-3 pr-3 font-mono font-semibold text-ink">
                                    <a href="{{ route('pengelola.transaksi.show', $trx) }}" class="hover:text-brand">{{ $trx->kode_transaksi }}</a>
                                </td>
                                <td class="py-3 pr-3 text-ink-secondary">{{ $trx->murid?->nama ?? 'Pelanggan Kasir' }}</td>
                                <td class="py-3 pr-3 font-mono font-semibold text-ink tabular-nums">{{ rupiah($trx->total_harga) }}</td>
                                <td class="py-3"><x-badge-status :status="$trx->status" /></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="py-6 text-center text-ink-muted">Belum ada transaksi.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="lg:col-span-5 space-y-6">
            <!-- Stock Alerts -->
            <div class="rounded-3xl dashboard-panel border border-line p-6 shadow-card">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-lg font-display font-bold text-ink">Peringatan Stok Bahan</h2>
                    <a href="{{ route('pengelola.bahan-baku.index', ['hampir_habis' => 1]) }}" class="text-sm font-semibold text-brand hover:underline">Kelola →</a>
                </div>
                <div class="space-y-3">
                    @forelse ($peringatanStok as $bahan)
                        <div class="p-3.5 rounded-2xl bg-warning-soft border border-warning/20 flex items-center justify-between gap-3">
                            <div>
                                <p class="font-semibold text-sm text-ink">{{ $bahan->nama_bahan }}</p>
                                <p class="text-xs text-ink-secondary">Min: {{ angka_id($bahan->stok_minimum) }} {{ $bahan->satuan }}</p>
                            </div>
                            <span class="font-mono text-sm font-bold text-warning">
                                {{ angka_id($bahan->stok) }} {{ $bahan->satuan }}
                            </span>
                        </div>
                    @empty
                        <p class="text-sm text-ink-muted">Semua stok bahan baku masih di atas batas minimum.</p>
                    @endforelse
                </div>
            </div>

            <!-- Today's Duty Schedule -->
            <div class="rounded-3xl dashboard-panel border border-line p-6 shadow-card">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-lg font-display font-bold text-ink">Jadwal Piket Hari Ini</h2>
                    <a href="{{ route('pengelola.jadwal-piket.index') }}" class="text-sm font-semibold text-brand hover:underline">Semua →</a>
                </div>
                <div class="space-y-3">
                    @forelse ($jadwalPiketHariIni as $jadwal)
                        <div class="p-3.5 rounded-2xl bg-surface-muted/60 border border-line flex items-center justify-between gap-3">
                            <div>
                                <p class="font-semibold text-sm text-ink">{{ $jadwal->pengelolaKantin?->nama }}</p>
                                <p class="text-xs text-ink-secondary font-mono">{{ substr($jadwal->jam_mulai, 0, 5) }} – {{ substr($jadwal->jam_selesai, 0, 5) }} WIB</p>
                            </div>
                            <x-badge-status :status="$jadwal->status" />
                        </div>
                    @empty
                        <p class="text-sm text-ink-muted">Tidak ada jadwal piket tercatat untuk hari ini.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-layouts.dashboard>

