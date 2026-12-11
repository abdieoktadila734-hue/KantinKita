<x-layouts.dashboard title="Rekap Kantin Utama">
    <x-page-header
        title="Rekap Kantin Utama"
        subtitle="Pantau hitungan stok setelah dua waktu istirahat dan catat penerimaan uang tunai dari pengelola."
    />

    <div class="mb-6 rounded-2xl border border-info/30 bg-info-soft p-4 text-sm text-ink-body">
        <p class="font-semibold text-ink">Cara hitung</p>
        <p class="mt-1 text-ink-secondary">Pengelola menyerahkan total penjualan secara fisik kepada admin. Untuk menu titipan, bagian sekolah mengikuti persentase pada data pemasok; sisanya menjadi hak pemasok.</p>
    </div>

    @if (! $kantin)
        <x-empty-state title="Kantin Utama belum ditemukan" description="Pastikan data kantin utama sudah dibuat sebelum memakai rekap ini." />
    @else
        <x-data-table :paginator="$rekapHarian">
            <x-slot:head>
                <tr><th class="px-4 py-3.5">Tanggal</th><th class="px-4 py-3.5">Pengelola</th><th class="px-4 py-3.5">Rincian stok &amp; pemasok</th><th class="px-4 py-3.5 text-right">Uang penjualan</th><th class="px-4 py-3.5">Status</th><th class="px-4 py-3.5 text-right">Aksi</th></tr>
            </x-slot:head>

            @forelse ($rekapHarian as $rekap)
                <tr class="align-top hover:bg-surface-muted/40">
                    <td class="px-4 py-4 whitespace-nowrap font-semibold text-ink">{{ tanggal_id($rekap->tanggal, 'd M Y') }}</td>
                    <td class="px-4 py-4"><p class="font-semibold text-ink">{{ $rekap->pengelolaKantin?->nama ?? 'Pengelola' }}</p><p class="text-xs text-ink-muted">{{ $rekap->kantin?->nama_kantin }}</p></td>
                    <td class="px-4 py-4 min-w-72">
                        <details>
                            <summary class="cursor-pointer font-semibold text-brand">Lihat {{ $rekap->detail->count() }} menu</summary>
                            <div class="mt-3 space-y-2">
                                @foreach ($rekap->detail as $baris)
                                    <div class="flex items-start justify-between gap-3 text-xs">
                                        <span class="text-ink-secondary">{{ $baris->nama_menu }}<span class="block text-ink-muted">{{ $baris->jumlahTerjual() }} total terjual ({{ $baris->terjualSetelahIstirahatPertama() }} + {{ $baris->terjualSetelahIstirahatKedua() }}) · {{ $baris->nama_pemasok ?? 'Milik kantin' }}</span></span>
                                        <span class="font-mono font-semibold text-ink whitespace-nowrap">{{ rupiah($baris->totalRupiahTerjual() / 100) }}</span>
                                    </div>
                                @endforeach
                            </div>
                            @if ($rekap->status === 'selesai' && $rekap->pembayaranPemasok->isNotEmpty())
                                <div class="mt-4 pt-3 border-t border-line space-y-3">
                                    <p class="text-xs font-bold uppercase tracking-wider text-ink-muted">Bagian pemasok</p>
                                    @foreach ($rekap->pembayaranPemasok as $pembayaran)
                                        <div class="rounded-xl bg-surface-muted/60 p-3">
                                            <div class="flex items-start justify-between gap-3 text-xs">
                                                <span class="font-semibold text-ink">{{ $pembayaran->nama_pemasok }}<span class="block font-normal text-ink-muted">Bagian sekolah {{ rupiah($pembayaran->bagian_sekolah) }}</span></span>
                                                <span class="font-mono font-semibold text-ink whitespace-nowrap">{{ rupiah($pembayaran->bagian_pemasok) }}</span>
                                            </div>
                                            @if ($pembayaran->dibayar_pada)
                                                <p class="mt-2 text-xs font-semibold text-success">Sudah dibayar · {{ tanggal_id($pembayaran->dibayar_pada, 'd M, H:i') }}</p>
                                            @elseif ($rekap->diterima_admin_pada && (float) $pembayaran->bagian_pemasok > 0)
                                                <form action="{{ route('admin.rekap-stok.bayar-pemasok', [$rekap, $pembayaran]) }}" method="POST" class="mt-2">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="min-h-9 px-3 rounded-lg bg-brand text-on-brand text-xs font-semibold">Catat sudah dibayar ke pemasok</button>
                                                </form>
                                            @elseif ((float) $pembayaran->bagian_pemasok <= 0)
                                                <p class="mt-2 text-xs text-ink-muted">Tidak ada pembayaran pemasok untuk menu ini.</p>
                                            @else
                                                <p class="mt-2 text-xs text-ink-muted">Menunggu uang penjualan diterima admin</p>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </details>
                    </td>
                    <td class="px-4 py-4 text-right whitespace-nowrap">
                        <p class="font-mono font-bold text-ink tabular-nums">{{ $rekap->status === 'selesai' ? rupiah($rekap->total_penjualan) : 'Belum final' }}</p>
                        @if ($rekap->status === 'selesai')
                            <p class="mt-1 text-xs text-ink-muted">Sekolah {{ rupiah($rekap->total_bagian_sekolah) }}</p>
                            <p class="text-xs text-ink-muted">Pemasok {{ rupiah(max(0, (float) $rekap->total_penjualan - (float) $rekap->total_bagian_sekolah)) }}</p>
                        @endif
                    </td>
                    <td class="px-4 py-4">
                        @if ($rekap->status !== 'selesai')
                            <x-badge-status status="menunggu" label="Hitungan belum selesai" />
                            <span class="mt-1 block text-xs text-ink-muted">Hitungan belum selesai</span>
                        @elseif ($rekap->diterima_admin_pada)
                            <x-badge-status status="diterima" />
                            <span class="mt-1 block text-xs text-ink-muted">{{ tanggal_id($rekap->diterima_admin_pada, 'd M Y, H:i') }}</span>
                        @else
                            <x-badge-status status="belum_lunas" />
                            <span class="mt-1 block text-xs text-ink-muted">Menunggu uang fisik</span>
                        @endif
                    </td>
                    <td class="px-4 py-4 text-right whitespace-nowrap">
                        @if ($rekap->status === 'selesai' && ! $rekap->diterima_admin_pada)
                            <form action="{{ route('admin.rekap-stok.terima', $rekap) }}" method="POST" class="inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="min-h-10 px-3 rounded-xl bg-success text-white text-sm font-semibold hover:opacity-90 transition-opacity">Tandai uang diterima</button>
                            </form>
                        @elseif ($rekap->diterima_admin_pada)
                            <span class="text-xs text-ink-muted">Diterima oleh {{ $rekap->adminPenerima?->nama ?? 'admin' }}</span>
                        @else
                            <span class="text-xs text-ink-muted">Menunggu hitungan akhir</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="p-8"><x-empty-state title="Belum ada rekap stok" description="Rekap muncul setelah pengelola Kantin Utama mencatat stok awal." /></td></tr>
            @endforelse
        </x-data-table>
    @endif
</x-layouts.dashboard>
