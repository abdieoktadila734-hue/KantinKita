<?php

namespace App\Services;

use App\Models\BahanBaku;
use App\Models\DetailPenjualan;
use App\Models\JadwalPiketKantin;
use App\Models\DetailRekapStokHarian;
use App\Models\Menu;
use App\Models\RekapStokHarian;
use App\Models\TransaksiPenjualan;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

// Ngumpulin angka ringkasan, grafik, dan data operasional buat halaman dashboard.
class DashboardAnalyticsService
{
    /**
     * Kumpulkan metrik, grafik Chart.js, peringatan stok, dan jadwal piket.
     * Jika $kantinId = null, hitung agregat seluruh kantin (untuk Admin).
     *
     * @return array<string, mixed>
     */
    public function getSummary(?int $kantinId = null): array
    {
        $today = Carbon::today();
        $yesterday = Carbon::yesterday();

        // Gabungin omzet kasir langsung sama rekap stok harian (hari ini & kemarin).
        $penjualanTransaksiHariIni = (float) TransaksiPenjualan::query()
            ->milikKantin($kantinId)
            ->where('status', 'selesai')
            ->whereDate('tanggal_transaksi', $today)
            ->sum('total_harga');

        $penjualanRekapHariIni = (float) RekapStokHarian::query()
            ->where('status', 'selesai')
            ->when($kantinId, fn ($query) => $query->where('kantin_id', $kantinId))
            ->whereDate('tanggal', $today)
            ->sum('total_penjualan');

        $penjualanHariIni = $penjualanTransaksiHariIni + $penjualanRekapHariIni;

        $penjualanTransaksiKemarin = (float) TransaksiPenjualan::query()
            ->milikKantin($kantinId)
            ->where('status', 'selesai')
            ->whereDate('tanggal_transaksi', $yesterday)
            ->sum('total_harga');

        $penjualanRekapKemarin = (float) RekapStokHarian::query()
            ->where('status', 'selesai')
            ->when($kantinId, fn ($query) => $query->where('kantin_id', $kantinId))
            ->whereDate('tanggal', $yesterday)
            ->sum('total_penjualan');

        $penjualanKemarin = $penjualanTransaksiKemarin + $penjualanRekapKemarin;

        // Hitung naik-turunnya penjualan hari ini dibanding kemarin dalam persen.
        $trenPenjualan = $penjualanKemarin > 0
            ? round((($penjualanHariIni - $penjualanKemarin) / $penjualanKemarin) * 100, 1)
            : ($penjualanHariIni > 0 ? 100.0 : 0.0);

        $jumlahTransaksiHariIni = TransaksiPenjualan::query()
            ->milikKantin($kantinId)
            ->where('status', '!=', 'dibatalkan')
            ->whereDate('tanggal_transaksi', $today)
            ->count();

        // Gabungin data penjualan menu 30 hari terakhir (kasir + rekap) buat cari yang paling laris.
        $menuTerjual30Hari = DetailPenjualan::query()
            ->select('detail_penjualan.menu_id', DB::raw('SUM(detail_penjualan.jumlah) as total_terjual'))
            ->join('transaksi_penjualan', 'detail_penjualan.transaksi_penjualan_id', '=', 'transaksi_penjualan.id')
            ->where('transaksi_penjualan.status', 'selesai')
            ->when($kantinId, fn ($q) => $q->where('transaksi_penjualan.kantin_id', $kantinId))
            ->where('transaksi_penjualan.tanggal_transaksi', '>=', now()->subDays(30))
            ->groupBy('detail_penjualan.menu_id')
            ->get()
            ->keyBy('menu_id');

        $rekapMenuTerjual30Hari = DetailRekapStokHarian::query()
            ->select('detail_rekap_stok_harian.menu_id', DB::raw('SUM(detail_rekap_stok_harian.stok_awal + detail_rekap_stok_harian.tambahan_stok_pertama + detail_rekap_stok_harian.tambahan_stok_kedua - detail_rekap_stok_harian.stok_setelah_istirahat_kedua) as total_terjual'))
            ->join('rekap_stok_harian', 'detail_rekap_stok_harian.rekap_stok_harian_id', '=', 'rekap_stok_harian.id')
            ->where('rekap_stok_harian.status', 'selesai')
            ->when($kantinId, fn ($query) => $query->where('rekap_stok_harian.kantin_id', $kantinId))
            ->whereDate('rekap_stok_harian.tanggal', '>=', now()->subDays(30)->toDateString())
            ->groupBy('detail_rekap_stok_harian.menu_id')
            ->get()
            ->keyBy('menu_id');

        $menuTerjual30HariTotal = [];
        foreach ($menuTerjual30Hari as $baris) {
            $menuTerjual30HariTotal[(int) $baris->menu_id] = (int) $baris->total_terjual;
        }
        foreach ($rekapMenuTerjual30Hari as $baris) {
            $id = (int) $baris->menu_id;
            $menuTerjual30HariTotal[$id] = ($menuTerjual30HariTotal[$id] ?? 0) + (int) $baris->total_terjual;
        }
        arsort($menuTerjual30HariTotal);
        $menuTerlarisId = array_key_first($menuTerjual30HariTotal);
        $menuTerlarisModel = $menuTerlarisId ? Menu::query()->find($menuTerlarisId) : null;
        $menuTerlaris = $menuTerlarisModel ? (object) [
            'menu' => $menuTerlarisModel,
            'total_terjual' => $menuTerjual30HariTotal[$menuTerlarisId],
        ] : null;

        // Hitung ada berapa bahan baku yang stoknya udah mepet atau habis.
        $bahanHampirHabisCount = BahanBaku::query()
            ->milikKantin($kantinId)
            ->hampirHabis()
            ->count();

        // Grafik 1: Penjualan 7 hari terakhir (Line/Area)
        $start7Days = Carbon::today()->subDays(6);
        $rawDaily = TransaksiPenjualan::query()
            ->select(DB::raw('DATE(tanggal_transaksi) as tgl'), DB::raw('SUM(total_harga) as total'))
            ->milikKantin($kantinId)
            ->where('status', 'selesai')
            ->whereDate('tanggal_transaksi', '>=', $start7Days)
            ->groupBy(DB::raw('DATE(tanggal_transaksi)'))
            ->pluck('total', 'tgl');

        $rawRekapDaily = RekapStokHarian::query()
            ->select(DB::raw('DATE(tanggal) as tgl'), DB::raw('SUM(total_penjualan) as total'))
            ->where('status', 'selesai')
            ->when($kantinId, fn ($query) => $query->where('kantin_id', $kantinId))
            ->whereDate('tanggal', '>=', $start7Days)
            ->groupBy(DB::raw('DATE(tanggal)'))
            ->pluck('total', 'tgl');

        $dailyTotals = [];
        foreach ($rawDaily as $date => $total) {
            $dailyTotals[$date] = (float) $total;
        }
        foreach ($rawRekapDaily as $date => $total) {
            $dailyTotals[$date] = ($dailyTotals[$date] ?? 0) + (float) $total;
        }

        $chart7HariLabels = [];
        $chart7HariValues = [];
        for ($i = 0; $i < 7; $i++) {
            $d = $start7Days->copy()->addDays($i);
            $key = $d->toDateString();
            $chart7HariLabels[] = $d->locale('id')->translatedFormat('d M');
            $chart7HariValues[] = (float) ($dailyTotals[$key] ?? 0);
        }

        // Grafik 2: Komposisi Penjualan per Kategori (Doughnut)
        $rawKategori = DetailPenjualan::query()
            ->select('kategori_menu.nama_kategori', DB::raw('SUM(detail_penjualan.subtotal) as total_omzet'))
            ->join('transaksi_penjualan', 'detail_penjualan.transaksi_penjualan_id', '=', 'transaksi_penjualan.id')
            ->join('menu', 'detail_penjualan.menu_id', '=', 'menu.id')
            ->join('kategori_menu', 'menu.kategori_menu_id', '=', 'kategori_menu.id')
            ->where('transaksi_penjualan.status', 'selesai')
            ->when($kantinId, fn ($q) => $q->where('transaksi_penjualan.kantin_id', $kantinId))
            ->groupBy('kategori_menu.id', 'kategori_menu.nama_kategori')
            ->orderByDesc('total_omzet')
            ->get();

        $rawRekapKategori = DetailRekapStokHarian::query()
            ->select('kategori_menu.nama_kategori', DB::raw('SUM((detail_rekap_stok_harian.stok_awal + detail_rekap_stok_harian.tambahan_stok_pertama + detail_rekap_stok_harian.tambahan_stok_kedua - detail_rekap_stok_harian.stok_setelah_istirahat_kedua) * detail_rekap_stok_harian.harga_satuan) as total_omzet'))
            ->join('rekap_stok_harian', 'detail_rekap_stok_harian.rekap_stok_harian_id', '=', 'rekap_stok_harian.id')
            ->join('menu', 'detail_rekap_stok_harian.menu_id', '=', 'menu.id')
            ->join('kategori_menu', 'menu.kategori_menu_id', '=', 'kategori_menu.id')
            ->where('rekap_stok_harian.status', 'selesai')
            ->when($kantinId, fn ($query) => $query->where('rekap_stok_harian.kantin_id', $kantinId))
            ->groupBy('kategori_menu.id', 'kategori_menu.nama_kategori')
            ->get();

        $kategoriOmzet = [];
        foreach ($rawKategori as $kategori) {
            $kategoriOmzet[$kategori->nama_kategori] = ($kategoriOmzet[$kategori->nama_kategori] ?? 0) + (float) $kategori->total_omzet;
        }
        foreach ($rawRekapKategori as $kategori) {
            $kategoriOmzet[$kategori->nama_kategori] = ($kategoriOmzet[$kategori->nama_kategori] ?? 0) + (float) $kategori->total_omzet;
        }
        arsort($kategoriOmzet);

        // Grafik 3: Top 5 Menu Terlaris (Horizontal Bar)
        $topMenuTransaksi = DetailPenjualan::query()
            ->select('menu.id as menu_id', 'menu.nama_menu', DB::raw('SUM(detail_penjualan.jumlah) as total_qty'))
            ->join('transaksi_penjualan', 'detail_penjualan.transaksi_penjualan_id', '=', 'transaksi_penjualan.id')
            ->join('menu', 'detail_penjualan.menu_id', '=', 'menu.id')
            ->where('transaksi_penjualan.status', 'selesai')
            ->when($kantinId, fn ($q) => $q->where('transaksi_penjualan.kantin_id', $kantinId))
            ->groupBy('menu.id', 'menu.nama_menu')
            ->get();

        $topMenuRekap = DetailRekapStokHarian::query()
            ->select('menu.id as menu_id', 'menu.nama_menu', DB::raw('SUM(detail_rekap_stok_harian.stok_awal + detail_rekap_stok_harian.tambahan_stok_pertama + detail_rekap_stok_harian.tambahan_stok_kedua - detail_rekap_stok_harian.stok_setelah_istirahat_kedua) as total_qty'))
            ->join('rekap_stok_harian', 'detail_rekap_stok_harian.rekap_stok_harian_id', '=', 'rekap_stok_harian.id')
            ->join('menu', 'detail_rekap_stok_harian.menu_id', '=', 'menu.id')
            ->where('rekap_stok_harian.status', 'selesai')
            ->when($kantinId, fn ($query) => $query->where('rekap_stok_harian.kantin_id', $kantinId))
            ->groupBy('menu.id', 'menu.nama_menu')
            ->get();

        $topMenuTotals = [];
        foreach ($topMenuTransaksi as $baris) {
            $topMenuTotals[(int) $baris->menu_id] = [
                'nama_menu' => $baris->nama_menu,
                'total_qty' => (int) $baris->total_qty,
            ];
        }
        foreach ($topMenuRekap as $baris) {
            $id = (int) $baris->menu_id;
            $topMenuTotals[$id] ??= ['nama_menu' => $baris->nama_menu, 'total_qty' => 0];
            $topMenuTotals[$id]['total_qty'] += (int) $baris->total_qty;
        }
        $top5Menus = collect($topMenuTotals)->sortByDesc('total_qty')->take(5)->values();

        // Ambil daftar transaksi terbaru, stok bahan yang menipis, sama jadwal piket hari ini.
        $transaksiTerbaru = TransaksiPenjualan::query()
            ->with(['kantin', 'murid'])
            ->milikKantin($kantinId)
            ->orderByDesc('tanggal_transaksi')
            ->limit(6)
            ->get();

        $peringatanStok = BahanBaku::query()
            ->with(['kantin', 'pemasok'])
            ->milikKantin($kantinId)
            ->hampirHabis()
            ->orderByRaw('(stok - stok_minimum) ASC')
            ->limit(6)
            ->get();

        $jadwalPiketHariIni = JadwalPiketKantin::query()
            ->with(['kantin', 'pengelolaKantin'])
            ->milikKantin($kantinId)
            ->whereDate('tanggal', $today)
            ->orderBy('jam_mulai')
            ->get();

        return [
            'penjualanHariIni' => $penjualanHariIni,
            'trenPenjualan' => $trenPenjualan,
            'jumlahTransaksiHariIni' => $jumlahTransaksiHariIni,
            'menuTerlaris' => $menuTerlaris,
            'bahanHampirHabisCount' => $bahanHampirHabisCount,
            'chartData' => [
                'harian' => [
                    'labels' => $chart7HariLabels,
                    'values' => $chart7HariValues,
                ],
                'kategori' => [
                    'labels' => array_keys($kategoriOmzet),
                    'values' => array_values($kategoriOmzet),
                ],
                'topMenu' => [
                    'labels' => $top5Menus->pluck('nama_menu')->values()->all(),
                    'values' => $top5Menus->pluck('total_qty')->map(fn ($v) => (int) $v)->values()->all(),
                ],
            ],
            'transaksiTerbaru' => $transaksiTerbaru,
            'peringatanStok' => $peringatanStok,
            'jadwalPiketHariIni' => $jadwalPiketHariIni,
        ];
    }
}

