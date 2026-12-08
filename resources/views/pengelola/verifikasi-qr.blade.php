<x-layouts.dashboard title="Verifikasi Struk">
    <x-page-header
        title="Cek Keaslian Struk"
        subtitle="Masukkan kode transaksi dari struk untuk memastikan transaksi tercatat di kantin Anda."
        :backUrl="route('pengelola.dashboard')"
    />

    <div class="grid lg:grid-cols-12 gap-6 items-start">
        <div class="lg:col-span-7 space-y-6">
            <div class="rounded-3xl bg-surface border border-line p-6 shadow-card">
                <form action="{{ route('pengelola.verifikasi.index') }}" method="GET" class="flex flex-col sm:flex-row gap-3">
                    <label for="kode" class="sr-only">Kode transaksi</label>
                    <input
                        id="kode"
                        type="text"
                        name="kode"
                        value="{{ $kodeDicari }}"
                        placeholder="Masukkan kode transaksi (mis. TRX-20261206-001)"
                        required
                        class="flex-1 min-h-[46px] px-4 rounded-xl bg-surface-muted/60 border border-line font-mono text-sm text-ink placeholder:text-ink-muted focus:bg-surface focus:border-brand transition-colors"
                    />
                    <x-button type="submit">Cek Struk</x-button>
                </form>
                <p class="mt-3 text-xs text-ink-muted">
                    QR pada struk berisi kode yang sama. Anda juga dapat mengetik kode secara manual.
                </p>
            </div>

            @if ($kodeDicari && ! $transaksi)
                <x-empty-state
                    title="Kode Transaksi Tidak Ditemukan"
                    description="Tidak ada transaksi dengan kode {{ $kodeDicari }} di kantin Anda. Pastikan kode yang dimasukkan sudah benar."
                />
            @elseif ($transaksi)
                <div class="rounded-3xl bg-surface border border-line shadow-elevated overflow-hidden">
                    <div class="p-6 bg-brand-accent text-white flex items-center justify-between gap-4">
                        <div>
                            <p class="text-xs uppercase tracking-wider text-white/75 font-semibold">Hasil Pengecekan</p>
                            <h2 class="text-2xl font-mono font-bold mt-1">{{ $transaksi->kode_transaksi }}</h2>
                        </div>
                        <x-badge-status :status="$transaksi->status" class="bg-surface/95! text-ink!" />
                    </div>

                    <div class="p-6 space-y-5">
                        <div class="grid sm:grid-cols-2 gap-4 text-sm">
                            <div>
                                <p class="text-xs text-ink-muted">Waktu Transaksi</p>
                                <p class="font-semibold text-ink">{{ tanggal_id($transaksi->tanggal_transaksi, 'd M Y, H:i') }} WIB</p>
                                <div class="mt-1 flex items-center gap-2">
                                    <x-badge-status status="tunai" />
                                    <x-badge-status :status="$transaksi->status" />
                                </div>
                            </div>
                            <div>
                                <p class="text-xs text-ink-muted">Kasir</p>
                                <p class="font-semibold text-ink">{{ $transaksi->pengelolaKantin?->nama ?? 'Kasir Kantin' }}</p>
                                <p class="text-xs text-ink-secondary">{{ $transaksi->kantin?->nama_kantin }}</p>
                            </div>
                        </div>

                        <div class="divide-y divide-line border border-line rounded-2xl overflow-hidden">
                            @foreach ($transaksi->detailPenjualan as $detail)
                                <div class="p-3.5 flex items-center justify-between gap-4 text-sm">
                                    <div>
                                        <p class="font-semibold text-ink">{{ $detail->menu?->nama_menu }}</p>
                                        <p class="text-xs text-ink-secondary font-mono">{{ $detail->jumlah }} × {{ rupiah($detail->harga_satuan) }}</p>
                                    </div>
                                    <p class="font-mono font-semibold text-ink tabular-nums">{{ rupiah($detail->subtotal) }}</p>
                                </div>
                            @endforeach
                        </div>

                        <div class="flex items-center justify-between p-4 rounded-2xl bg-surface-muted border border-line">
                            <span class="font-semibold text-ink">Total Pembayaran</span>
                            <span class="text-xl font-mono font-bold text-brand">{{ rupiah($transaksi->total_harga) }}</span>
                        </div>

                        <div class="flex flex-wrap gap-3">
                            <x-button :href="route('pengelola.transaksi.show', $transaksi)" variant="secondary">
                                Lihat Detail Transaksi
                            </x-button>
                            @if ($transaksi->status === 'selesai')
                                <x-button :href="route('pengelola.transaksi.show', ['transaksi' => $transaksi, 'print' => 1])" target="_blank" rel="noopener">
                                    Cetak Ulang Struk
                                </x-button>
                            @endif
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <div class="lg:col-span-5 rounded-3xl bg-surface border border-line p-6 shadow-card">
            <h2 class="text-lg font-display font-bold text-ink mb-1">Transaksi Terbaru</h2>
            <p class="text-xs text-ink-muted mb-4">8 transaksi terakhir di kantin Anda.</p>
            <div class="space-y-2.5">
                @forelse ($transaksiTerbaru as $terbaru)
                    <a
                        href="{{ route('pengelola.verifikasi.show', $terbaru->kode_transaksi) }}"
                        class="block p-3.5 rounded-2xl bg-surface-muted/50 hover:bg-brand-soft/40 border border-line transition-colors"
                    >
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-mono font-bold text-sm text-ink">{{ $terbaru->kode_transaksi }}</span>
                            <span class="font-mono font-semibold text-sm text-brand">{{ rupiah($terbaru->total_harga) }}</span>
                        </div>
                        <div class="mt-1 flex items-center justify-between gap-2">
                            <p class="text-xs text-ink-secondary">
                                {{ $terbaru->detailPenjualan->sum('jumlah') }} item · {{ tanggal_id($terbaru->tanggal_transaksi, 'd M, H:i') }}
                            </p>
                            <x-badge-status :status="$terbaru->status" />
                        </div>
                    </a>
                @empty
                    <p class="text-sm text-ink-muted py-4 text-center">Belum ada transaksi di kantin ini.</p>
                @endforelse
            </div>
        </div>
    </div>
</x-layouts.dashboard>
