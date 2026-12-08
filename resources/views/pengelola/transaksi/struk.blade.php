<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Struk {{ $transaksi->kode_transaksi }} — KantinKita</title>
    @include('partials.theme-script')
    @vite(['resources/css/app.css'])
    <style>
        @page { size: 80mm auto; margin: 4mm; }
        @media print {
            .no-print { display: none !important; }
            body { background: #fff !important; }
            .receipt { box-shadow: none !important; border: 0 !important; border-radius: 0 !important; }
        }
    </style>
</head>
<body class="min-h-full bg-canvas text-ink-body py-8 px-4">
    <main class="max-w-sm mx-auto">
        <div class="receipt rounded-3xl bg-surface border border-line shadow-card p-6">
            <div class="text-center pb-5 border-b border-dashed border-line">
                <div class="flex items-center justify-center">
                    <x-brand-logo size="sm" />
                </div>
                <p class="mt-2 text-xs text-ink-muted">Struk Pembayaran Tunai</p>
                <p class="mt-1 font-mono text-sm font-bold text-ink">{{ $transaksi->kode_transaksi }}</p>
            </div>

            <div class="py-4 space-y-1.5 text-xs">
                <div class="flex justify-between gap-3">
                    <span class="text-ink-muted">Kantin</span>
                    <span class="font-semibold text-ink text-right">{{ $transaksi->kantin?->nama_kantin }}</span>
                </div>
                <div class="flex justify-between gap-3">
                    <span class="text-ink-muted">Waktu</span>
                    <span class="font-semibold text-ink text-right">{{ tanggal_id($transaksi->tanggal_transaksi, 'd/m/Y H:i') }} WIB</span>
                </div>
                <div class="flex justify-between gap-3">
                    <span class="text-ink-muted">Kasir</span>
                    <span class="font-semibold text-ink text-right">{{ $transaksi->pengelolaKantin?->nama ?? 'Kasir Kantin' }}</span>
                </div>
                <div class="flex justify-between gap-3">
                    <span class="text-ink-muted">Pembayaran</span>
                    <span class="font-semibold text-ink text-right">Tunai</span>
                </div>
            </div>

            <div class="py-4 border-t border-dashed border-line space-y-2">
                @foreach ($transaksi->detailPenjualan as $detail)
                    <div class="flex items-start justify-between gap-3 text-xs">
                        <div class="min-w-0">
                            <p class="font-semibold text-ink">{{ $detail->menu?->nama_menu }}</p>
                            <p class="text-ink-muted">{{ $detail->jumlah }} × {{ rupiah($detail->harga_satuan) }}</p>
                            @if ($detail->catatan)
                                <p class="text-ink-muted italic">{{ $detail->catatan }}</p>
                            @endif
                        </div>
                        <span class="font-mono font-semibold text-ink shrink-0">{{ rupiah($detail->subtotal) }}</span>
                    </div>
                @endforeach
            </div>

            <div class="pt-4 border-t border-dashed border-line flex items-center justify-between gap-3">
                <span class="text-sm font-bold text-ink">TOTAL</span>
                <span class="font-mono text-lg font-bold text-brand">{{ rupiah($transaksi->total_harga) }}</span>
            </div>

            @if ($transaksi->status === 'dibatalkan')
                <p class="mt-4 p-2.5 rounded-lg bg-danger-soft text-danger text-center text-xs font-bold uppercase tracking-wider">
                    Transaksi Dibatalkan
                </p>
            @endif

            <div class="mt-5 pt-4 border-t border-dashed border-line flex flex-col items-center gap-2">
                <div class="p-2 rounded-xl bg-surface-muted">
                    {!! \SimpleSoftwareIO\QrCode\Facades\QrCode::format('svg')->size(112)->margin(0)->generate($transaksi->kode_transaksi) !!}
                </div>
                <p class="text-[10px] text-ink-muted text-center">Pindai untuk mengecek keaslian struk<br>di halaman pengelola.</p>
            </div>

            <p class="mt-5 text-center text-[10px] text-ink-muted">
                Terima kasih sudah berbelanja di kantin sekolah.<br>
                © {{ date('Y') }} KantinKita
            </p>
        </div>

        <div class="no-print mt-4 flex items-center justify-center gap-3">
            <button type="button" onclick="window.print()" class="min-h-[44px] px-5 py-2.5 rounded-xl bg-brand hover:bg-brand-hover text-on-brand text-sm font-semibold cursor-pointer">
                Cetak Struk
            </button>
            <a href="{{ route('pengelola.transaksi.show', $transaksi) }}" class="min-h-[44px] px-4 py-2.5 rounded-xl border border-line bg-surface text-ink text-sm font-semibold">
                Kembali
            </a>
        </div>
    </main>
</body>
</html>
