<?php

namespace App\Http\Controllers;

use App\Exports\LaporanExport;
use App\Models\BahanBaku;
use App\Models\Kantin;
use App\Models\KategoriMenu;
use App\Models\Menu;
use App\Models\Pemasok;
use App\Models\PengelolaKantin;
use App\Models\SetoranPemasok;
use App\Models\TransaksiPenjualan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\Response;

// Controller buat export laporan transaksi, menu, bahan baku, sama setoran ke PDF/Excel.
class LaporanExportController extends Controller
{
    // Export laporan transaksi penjualan sesuai filter yang lagi dipilih.
    public function transaksi(Request $request): Response
    {
        [$kantinId, $pengelola] = $this->scope($request);

        $search = $request->string('q')->trim()->toString();
        $status = $request->string('status')->toString();
        $metode = $request->string('metode')->toString();
        $tanggal = $request->string('tanggal')->toString();
        $dari = $tanggal ?: $request->string('dari')->toString();
        $sampai = $tanggal ?: $request->string('sampai')->toString();

        $base = TransaksiPenjualan::query()
            ->milikKantin($kantinId)
            ->search($search)
            ->filterStatus($status)
            ->filterMetode($metode)
            ->filterTanggal($dari ?: null, $sampai ?: null);

        $totalOmzet = (float) (clone $base)->where('status', 'selesai')->sum('total_harga');
        $totalTransaksi = (clone $base)->count();

        $transaksi = $base
            ->with(['kantin', 'pengelolaKantin', 'detailPenjualan'])
            ->orderByDesc('tanggal_transaksi')
            ->get();

        $rows = $transaksi->map(fn (TransaksiPenjualan $trx): array => [
            $trx->kode_transaksi,
            tanggal_id($trx->tanggal_transaksi, 'd/m/Y H:i'),
            $trx->kantin?->nama_kantin ?? '-',
            $trx->pengelolaKantin?->nama ?? 'Kasir Kantin',
            (string) $trx->detailPenjualan->sum('jumlah'),
            'Tunai',
            Str::headline($trx->status),
            rupiah($trx->total_harga),
        ])->all();

        return $this->respond(
            request: $request,
            title: 'Laporan Transaksi Penjualan',
            slug: 'laporan-transaksi',
            headings: ['Kode Transaksi', 'Tanggal', 'Kantin', 'Kasir', 'Jumlah Item', 'Metode', 'Status', 'Total'],
            rows: $rows,
            meta: $this->meta($request, [
                'Kantin' => $this->kantinLabel($kantinId),
                'Periode' => $this->periodeLabel($dari, $sampai),
                'Status' => $status ? Str::headline($status) : 'Semua status',
                'Metode' => $metode ? Str::headline($metode) : 'Semua metode',
                'Pencarian' => $search ?: '-',
            ], $pengelola),
            totals: [
                ['label' => 'Jumlah Transaksi', 'value' => number_format($totalTransaksi, 0, ',', '.').' transaksi'],
                ['label' => 'Total Omzet (Selesai)', 'value' => rupiah($totalOmzet)],
            ],
            landscape: true,
        );
    }

    // Export laporan daftar menu lengkap sama nilai stoknya.
    public function menu(Request $request): Response
    {
        [$kantinId, $pengelola] = $this->scope($request);

        $search = $request->string('q')->trim()->toString();
        $kategoriId = $request->integer('kategori_id') ?: null;
        $status = $request->string('status')->toString();

        $menus = Menu::query()
            ->with(['kantin', 'kategoriMenu'])
            ->milikKantin($kantinId)
            ->filterKategori($kategoriId)
            ->filterTersedia($status)
            ->search($search)
            ->orderBy('kantin_id')
            ->orderBy('nama_menu')
            ->get();

        $rows = $menus->map(fn (Menu $menu): array => [
            $menu->kantin?->nama_kantin ?? '-',
            $menu->kategoriMenu?->nama_kategori ?? '-',
            $menu->nama_menu,
            rupiah($menu->harga),
            (string) $menu->stok,
            $menu->tersedia && $menu->stok > 0 ? 'Tersedia' : 'Habis',
        ])->all();

        $kategoriNama = $kategoriId
            ? KategoriMenu::query()->whereKey($kategoriId)->value('nama_kategori')
            : null;

        return $this->respond(
            request: $request,
            title: 'Laporan Daftar Menu',
            slug: 'laporan-menu',
            headings: ['Kantin', 'Kategori', 'Nama Menu', 'Harga', 'Stok', 'Ketersediaan'],
            rows: $rows,
            meta: $this->meta($request, [
                'Kantin' => $this->kantinLabel($kantinId),
                'Kategori' => $kategoriNama ?: 'Semua kategori',
                'Ketersediaan' => $status ? Str::headline($status) : 'Semua status',
                'Pencarian' => $search ?: '-',
            ], $pengelola),
            totals: [
                ['label' => 'Jumlah Menu', 'value' => number_format($menus->count(), 0, ',', '.').' menu'],
                ['label' => 'Nilai Stok Menu', 'value' => rupiah($menus->sum(fn (Menu $menu) => (float) $menu->harga * (int) $menu->stok))],
            ],
        );
    }

    // Export laporan stok bahan baku beserta nilai persediaannya.
    public function bahanBaku(Request $request): Response
    {
        [$kantinId, $pengelola] = $this->scope($request);

        $search = $request->string('q')->trim()->toString();
        $pemasokId = $request->integer('pemasok_id') ?: null;
        $hampirHabis = $request->boolean('hampir_habis');

        $bahanBaku = BahanBaku::query()
            ->with(['kantin', 'pemasok'])
            ->milikKantin($kantinId)
            ->filterPemasok($pemasokId)
            ->when($hampirHabis, fn (Builder $q) => $q->hampirHabis())
            ->search($search)
            ->orderBy('kantin_id')
            ->orderBy('nama_bahan')
            ->get();

        $rows = $bahanBaku->map(fn (BahanBaku $bahan): array => [
            $bahan->kantin?->nama_kantin ?? '-',
            $bahan->nama_bahan,
            $bahan->pemasok?->nama_pemasok ?? '-',
            angka_id($bahan->stok),
            angka_id($bahan->stok_minimum),
            $bahan->satuan,
            rupiah($bahan->harga_satuan),
            rupiah((float) $bahan->stok * (float) $bahan->harga_satuan),
        ])->all();

        $pemasokNama = $pemasokId
            ? Pemasok::query()->whereKey($pemasokId)->value('nama_pemasok')
            : null;

        return $this->respond(
            request: $request,
            title: 'Laporan Stok Bahan Baku',
            slug: 'laporan-bahan-baku',
            headings: ['Kantin', 'Bahan Baku', 'Pemasok', 'Stok', 'Minimum', 'Satuan', 'Harga Satuan', 'Nilai Stok'],
            rows: $rows,
            meta: $this->meta($request, [
                'Kantin' => $this->kantinLabel($kantinId),
                'Pemasok' => $pemasokNama ?: 'Semua pemasok',
                'Kondisi' => $hampirHabis ? 'Hanya stok hampir habis' : 'Semua stok',
                'Pencarian' => $search ?: '-',
            ], $pengelola),
            totals: [
                ['label' => 'Jumlah Bahan', 'value' => number_format($bahanBaku->count(), 0, ',', '.').' item'],
                ['label' => 'Nilai Persediaan', 'value' => rupiah($bahanBaku->sum(fn (BahanBaku $b) => (float) $b->stok * (float) $b->harga_satuan))],
            ],
            landscape: true,
        );
    }

    // Export laporan riwayat setoran pemasok sesuai filter.
    public function setoranPemasok(Request $request): Response
    {
        [$kantinId, $pengelola] = $this->scope($request);

        $search = $request->string('q')->trim()->toString();
        $pemasokId = $request->integer('pemasok_id') ?: null;
        $status = $request->string('status')->toString();
        $tanggal = $request->string('tanggal')->toString();
        $dari = $tanggal ?: $request->string('dari')->toString();
        $sampai = $tanggal ?: $request->string('sampai')->toString();

        $setoran = SetoranPemasok::query()
            ->with(['kantin', 'pemasok', 'bahanBaku'])
            ->milikKantin($kantinId)
            ->filterPemasok($pemasokId)
            ->filterStatus($status)
            ->filterTanggal($dari ?: null, $sampai ?: null)
            ->search($search)
            ->orderByDesc('tanggal_setor')
            ->get();

        $rows = $setoran->map(fn (SetoranPemasok $s): array => [
            $s->kode_setoran,
            tanggal_id($s->tanggal_setor, 'd/m/Y'),
            $s->kantin?->nama_kantin ?? '-',
            $s->pemasok?->nama_pemasok ?? '-',
            $s->bahanBaku?->nama_bahan ?? '-',
            angka_id($s->jumlah),
            rupiah($s->harga_satuan),
            rupiah($s->total_harga),
            Str::headline($s->status_pembayaran),
        ])->all();

        $pemasokNama = $pemasokId
            ? Pemasok::query()->whereKey($pemasokId)->value('nama_pemasok')
            : null;

        return $this->respond(
            request: $request,
            title: 'Laporan Setoran Pemasok',
            slug: 'laporan-setoran-pemasok',
            headings: ['Kode Setoran', 'Tanggal', 'Kantin', 'Pemasok', 'Bahan Baku', 'Jumlah', 'Harga Satuan', 'Total', 'Status'],
            rows: $rows,
            meta: $this->meta($request, [
                'Kantin' => $this->kantinLabel($kantinId),
                'Pemasok' => $pemasokNama ?: 'Semua pemasok',
                'Periode' => $this->periodeLabel($dari, $sampai),
                'Status' => $status ? Str::headline($status) : 'Semua status',
            ], $pengelola),
            totals: [
                ['label' => 'Jumlah Setoran', 'value' => number_format($setoran->count(), 0, ',', '.').' transaksi'],
                ['label' => 'Total Nilai Setoran', 'value' => rupiah($setoran->sum('total_harga'))],
            ],
            landscape: true,
        );
    }

    // Kalau bukan admin, batasin datanya cuma buat kantin milik si pengelola aja.
    // Tentukan kantin dan filter yang dipakai untuk laporan.
    /**
     * @return array{0: ?int, 1: ?PengelolaKantin}
     */
    protected function scope(Request $request): array
    {
        $pengelola = auth('pengelola')->user();

        if ($pengelola instanceof PengelolaKantin) {
            return [(int) $pengelola->kantin_id, $pengelola];
        }

        $kantinId = $request->integer('kantin_id') ?: null;

        return [$kantinId, null];
    }

    // Ambil nama kantin untuk ditulis di laporan.
    protected function kantinLabel(?int $kantinId): string
    {
        if (! $kantinId) {
            return 'Semua Kantin';
        }

        return Kantin::query()->whereKey($kantinId)->value('nama_kantin') ?? 'Semua Kantin';
    }

    // Buat tulisan periode tanggal untuk laporan.
    protected function periodeLabel(string $dari, string $sampai): string
    {
        if (! $dari && ! $sampai) {
            return 'Semua tanggal';
        }

        return ($dari ? tanggal_id($dari) : 'Awal').' — '.($sampai ? tanggal_id($sampai) : 'Sekarang');
    }

    // Siapkan keterangan filter yang ikut ditampilkan di laporan.
    /**
     * @param  array<string, string>  $filters
     * @return array<string, string>
     */
    protected function meta(Request $request, array $filters, ?PengelolaKantin $pengelola): array
    {
        $user = $pengelola ?? auth('admin')->user();

        return array_filter([
            ...$filters,
            'Dicetak oleh' => $user?->nama ?? 'Sistem',
        ], fn (?string $value): bool => $value !== null && $value !== '');
    }

    // Generate file download PDF (pakai nomor halaman) atau Excel sesuai format yang diminta.
    // Buat file laporan lalu kirim sebagai unduhan.
    /**
     * @param  array<int, string>  $headings
     * @param  array<int, array<int, string|int|float|null>>  $rows
     * @param  array<string, string>  $meta
     * @param  array<int, array{label: string, value: string}>  $totals
     */
    protected function respond(
        Request $request,
        string $title,
        string $slug,
        array $headings,
        array $rows,
        array $meta,
        array $totals,
        bool $landscape = false,
    ): Response {
        $format = $request->string('format')->lower()->toString();
        $filename = $slug.'-'.now()->format('Ymd-His');

        if ($format === 'pdf') {
            $pdf = Pdf::loadView('exports.laporan', [
                'title' => $title,
                'headings' => $headings,
                'rows' => $rows,
                'meta' => $meta,
                'totals' => $totals,
                'generatedAt' => now(),
            ])->setPaper('a4', $landscape ? 'landscape' : 'portrait');

            $pdf->render();

            $canvas = $pdf->getDomPDF()->getCanvas();
            $canvas->page_text(
                $landscape ? 700 : 430,
                $landscape ? 570 : 810,
                'Halaman {PAGE_NUM} dari {PAGE_COUNT}',
                'DejaVu Sans',
                8,
                [0.42, 0.51, 0.46],
            );

            return $pdf->download($filename.'.pdf');
        }

        return Excel::download(
            new LaporanExport($title, $headings, $rows, $meta),
            $filename.'.xlsx',
        );
    }
}
