<x-layouts.dashboard title="Hitung Stok Kantin Utama">
    <x-page-header
        title="Hitung Stok Kantin Utama"
        subtitle="Catat jumlah makanan sebelum dan sesudah dua waktu istirahat. Siswa melihat stok terbaru, dan sistem menghitung uang hasil penjualan."
    />

    <div class="mb-6 rounded-2xl border border-info/30 bg-info-soft p-4 sm:p-5 text-sm text-ink-body">
        <p class="font-semibold text-ink">Alur singkat</p>
        <p class="mt-1 text-ink-secondary">Hitung sebelum istirahat pertama, layani siswa tanpa membuka web, lalu masukkan stok tersisa setelah istirahat pertama. Ulangi hitungan setelah istirahat kedua. Jumlah terjual dihitung dari selisih stok dan harga yang tersimpan.</p>
        <p class="mt-2 font-semibold text-info">Kasir web dikunci selama rekap berjalan agar transaksi tidak terhitung dua kali.</p>
    </div>

    @if (! $rekap)
        <section class="rounded-3xl bg-surface border border-line shadow-card overflow-hidden">
            <div class="p-5 sm:p-6 border-b border-line bg-surface-muted/40">
                <p class="text-xs font-bold uppercase tracking-wider text-brand">Langkah 1 dari 3</p>
                <h2 class="mt-1 text-xl font-display font-bold text-ink">Hitung stok sebelum istirahat pertama</h2>
                <p class="mt-1 text-sm text-ink-secondary">Sisa stok kemarin tetap tersedia untuk dijual. Masukkan jumlah stok baru yang datang hari ini; sistem akan menambahkannya ke sisa stok. Isi 0 jika tidak ada stok baru.</p>
                <p class="mt-1 text-sm text-ink-secondary">Tanggal {{ tanggal_id($tanggal, 'd F Y') }} · {{ $menus->count() }} menu · Pastikan semua jumlah sesuai stok fisik.</p>
            </div>

            @if ($menus->isEmpty())
                <div class="p-6">
                    <x-empty-state title="Belum ada menu Kantin Utama" description="Tambahkan menu terlebih dahulu agar hitungan stok dapat dimulai." />
                </div>
            @else
                <form action="{{ route('pengelola.rekap-stok.mulai') }}" method="POST">
                    @csrf
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-surface-muted/60 text-xs uppercase tracking-wider text-ink-secondary">
                                <tr><th class="px-5 py-3">Menu</th><th class="px-5 py-3">Harga</th><th class="px-5 py-3">Stok baru masuk hari ini</th></tr>
                            </thead>
                            <tbody class="divide-y divide-line">
                                @foreach ($menus as $menu)
                                    <tr>
                                        <td class="px-5 py-4 font-semibold text-ink">{{ $menu->nama_menu }} <span class="block text-xs font-normal text-ink-muted">{{ $menu->tersedia ? 'Ditampilkan ke siswa' : 'Tidak ditampilkan ke siswa' }}{{ $menu->pemasok ? ' · Titipan: '.$menu->pemasok->nama_pemasok : ' · Milik kantin' }}</span></td>
                                        <td class="px-5 py-4 whitespace-nowrap text-ink-secondary">{{ rupiah($menu->harga) }}</td>
                                        <td class="px-5 py-3 w-44">
                                            <label class="sr-only" for="stok-{{ $menu->id }}">Stok baru yang masuk untuk {{ $menu->nama_menu }}</label>
                                            <span class="mb-1 block text-xs text-ink-secondary">Sisa yang dibawa: {{ $menu->stok }}</span>
                                            <input id="stok-{{ $menu->id }}" name="stok[{{ $menu->id }}]" type="number" min="0" step="1" value="{{ old('stok.'.$menu->id) }}" placeholder="Jumlah stok baru" required inputmode="numeric" class="w-full min-h-11 px-3.5 rounded-xl bg-surface border border-line text-ink tabular-nums focus:border-brand" />
                                            @error('stok.'.$menu->id)<span class="mt-1 block text-xs text-danger">{{ $message }}</span>@enderror
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="p-5 border-t border-line flex justify-end">
                        <x-button type="submit">Simpan stok awal</x-button>
                    </div>
                </form>
            @endif
        </section>
    @elseif ($rekap->status === 'menunggu_istirahat_pertama')
        <section class="rounded-3xl bg-surface border border-line shadow-card overflow-hidden">
            <div class="p-5 sm:p-6 border-b border-line bg-surface-muted/40">
                <p class="text-xs font-bold uppercase tracking-wider text-brand">Langkah 2 dari 3</p>
                <h2 class="mt-1 text-xl font-display font-bold text-ink">Masukkan stok setelah istirahat pertama</h2>
                <p class="mt-1 text-sm text-ink-secondary">Siswa melihat stok awal yang baru dicatat. Masukkan jumlah fisik yang tersisa sekarang.</p>
            </div>
            @include('pengelola.rekap-stok._form-hitungan', ['tahap' => 'pertama'])
        </section>
    @elseif ($rekap->status === 'menunggu_istirahat_kedua')
        <section class="rounded-3xl bg-surface border border-line shadow-card overflow-hidden">
            <div class="p-5 sm:p-6 border-b border-line bg-surface-muted/40">
                <p class="text-xs font-bold uppercase tracking-wider text-brand">Langkah 3 dari 3</p>
                <h2 class="mt-1 text-xl font-display font-bold text-ink">Masukkan stok setelah istirahat kedua</h2>
                <p class="mt-1 text-sm text-ink-secondary">Hitungan ini menutup rekap hari ini. Sistem lalu menghitung jumlah terjual dan uang tunai yang perlu diserahkan kepada admin.</p>
            </div>
            @include('pengelola.rekap-stok._form-hitungan', ['tahap' => 'kedua'])
        </section>
        <form action="{{ route('pengelola.rekap-stok.ulangi', $rekap) }}" method="POST" class="mt-4">
            @csrf
            @method('PATCH')
            <input type="hidden" name="tahap" value="pertama">
            <x-button type="submit" variant="secondary">Ulangi hitungan istirahat pertama</x-button>
        </form>
    @else
        <section class="rounded-3xl border border-success/30 bg-success-soft p-5 sm:p-7 shadow-card">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-success">Hitungan selesai</p>
                    <h2 class="mt-1 text-xl font-display font-bold text-ink">Rekap {{ tanggal_id($rekap->tanggal, 'd F Y') }}</h2>
                    <p class="mt-1 text-sm text-ink-secondary">Admin dapat melihat rincian dan mencatat penerimaan uang fisik.</p>
                </div>
                <div class="rounded-2xl bg-surface border border-line px-5 py-4">
                    <p class="text-xs font-semibold uppercase tracking-wider text-ink-muted">Total uang untuk admin</p>
                    <p class="mt-1 text-2xl font-display font-bold text-brand tabular-nums">{{ rupiah($rekap->total_penjualan) }}</p>
                    <p class="mt-1 text-xs text-ink-muted">Sekolah {{ rupiah($rekap->total_bagian_sekolah) }} · Pemasok {{ rupiah(max(0, (float) $rekap->total_penjualan - (float) $rekap->total_bagian_sekolah)) }}</p>
                </div>
            </div>
        </section>

        <div class="mt-6">
            <x-data-table>
                <x-slot:head><tr><th class="px-4 py-3.5">Menu</th><th class="px-4 py-3.5 text-right">Terjual istirahat 1</th><th class="px-4 py-3.5 text-right">Terjual istirahat 2</th><th class="px-4 py-3.5 text-right">Subtotal</th></tr></x-slot:head>
                @foreach ($rekap->detail as $baris)
                    <tr><td class="px-4 py-3.5 font-semibold text-ink">{{ $baris->nama_menu }}</td><td class="px-4 py-3.5 text-right tabular-nums">{{ number_format($baris->terjualSetelahIstirahatPertama(), 0, ',', '.') }}</td><td class="px-4 py-3.5 text-right tabular-nums">{{ number_format($baris->terjualSetelahIstirahatKedua(), 0, ',', '.') }}</td><td class="px-4 py-3.5 text-right font-semibold text-ink tabular-nums">{{ rupiah($baris->totalRupiahTerjual() / 100) }}</td></tr>
                @endforeach
            </x-data-table>
        </div>
        @if ($bisaUlangiKedua)
            <form action="{{ route('pengelola.rekap-stok.ulangi', $rekap) }}" method="POST" class="mt-4">
                @csrf
                @method('PATCH')
                <input type="hidden" name="tahap" value="kedua">
                <x-button type="submit" variant="secondary">Ulangi hitungan istirahat kedua</x-button>
            </form>
        @endif
    @endif
</x-layouts.dashboard>
