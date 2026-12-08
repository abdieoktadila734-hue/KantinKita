@php
    $pertama = $tahap === 'pertama';
    $action = $pertama
        ? route('pengelola.rekap-stok.istirahat-pertama', $rekap)
        : route('pengelola.rekap-stok.istirahat-kedua', $rekap);
@endphp

<form action="{{ $action }}" method="POST">
    @csrf
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-surface-muted/60 text-xs uppercase tracking-wider text-ink-secondary">
                <tr><th class="px-5 py-3">Menu</th><th class="px-5 py-3 text-right">Stok terakhir</th><th class="px-5 py-3">Stok tambahan <span class="font-normal normal-case">(jika ada)</span></th><th class="px-5 py-3">Stok fisik sekarang</th></tr>
            </thead>
            <tbody class="divide-y divide-line">
                @foreach ($rekap->detail as $baris)
                    @php
                        $stokTerakhir = $pertama ? $baris->stok_awal : $baris->stok_setelah_istirahat_pertama;
                        $stokTercatat = $pertama ? $baris->stok_setelah_istirahat_pertama : $baris->stok_setelah_istirahat_kedua;
                        $waktuTahap = $pertama ? $rekap->istirahat_pertama_dicatat_pada : $rekap->istirahat_kedua_dicatat_pada;
                        $ulang = $waktuTahap === null && $stokTercatat !== null;
                        $idMenu = $baris->menu_id;
                    @endphp
                    <tr>
                        <td class="px-5 py-4 font-semibold text-ink">{{ $baris->nama_menu }}<span class="block text-xs font-normal text-ink-muted">{{ rupiah($baris->harga_satuan) }} / item</span></td>
                        <td class="px-5 py-4 text-right tabular-nums text-ink-secondary">{{ number_format($stokTerakhir, 0, ',', '.') }}</td>
                        <td class="px-5 py-3 w-44">
                            <label class="sr-only" for="tambahan-{{ $baris->id }}">Stok tambahan {{ $baris->nama_menu }}</label>
                            <input id="tambahan-{{ $baris->id }}" name="tambahan[{{ $idMenu }}]" type="number" min="0" step="1" value="{{ old('tambahan.'.$idMenu, $ulang ? ($pertama ? $baris->tambahan_stok_pertama : $baris->tambahan_stok_kedua) : 0) }}" required inputmode="numeric" class="w-full min-h-11 px-3.5 rounded-xl bg-surface border border-line text-ink tabular-nums" />
                        </td>
                        <td class="px-5 py-3 w-44">
                            <label class="sr-only" for="stok-{{ $baris->id }}">Stok fisik {{ $baris->nama_menu }}</label>
                            <input id="stok-{{ $baris->id }}" name="stok[{{ $idMenu }}]" type="number" min="0" step="1" value="{{ old('stok.'.$idMenu, $ulang ? $stokTercatat : $stokTerakhir) }}" required inputmode="numeric" class="w-full min-h-11 px-3.5 rounded-xl bg-surface border border-line text-ink tabular-nums focus:border-brand" />
                            @error('stok.'.$idMenu)<span class="mt-1 block text-xs text-danger">{{ $message }}</span>@enderror
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="p-5 border-t border-line bg-surface-muted/30 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <p class="text-xs text-ink-secondary">Isi stok tambahan hanya jika ada barang masuk setelah hitungan sebelumnya. Kalau tidak ada, biarkan 0.</p>
        <x-button type="submit">{{ $pertama ? 'Simpan stok setelah istirahat 1' : 'Selesaikan & hitung uang' }}</x-button>
    </div>
</form>
