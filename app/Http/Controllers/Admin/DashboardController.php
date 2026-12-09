<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kantin;
use App\Models\Menu;
use App\Models\PengumumanKantin;
use App\Models\SetoranPemasok;
use App\Services\DashboardAnalyticsService;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

// Menampilkan ringkasan analitik dan metrik utama seluruh kantin untuk dashboard admin.
class DashboardController extends Controller
{
    // Mengumpulkan data ringkasan, grafik omzet, stok rendah, dan pengumuman terbaru.
    public function index(DashboardAnalyticsService $analytics): View
    {
        $summary = $analytics->getSummary(null);

        // Perbandingan omzet per kantin.
        $perbandinganKantin = Kantin::query()
            ->withSum([
                'transaksiPenjualan as omzet_total' => fn ($q) => $q->where('status', 'selesai'),
            ], 'total_harga')
            ->withSum([
                'rekapStokHarian as omzet_rekap' => fn ($q) => $q->where('status', 'selesai'),
            ], 'total_penjualan')
            ->withCount([
                'transaksiPenjualan as transaksi_selesai_count' => fn ($q) => $q->where('status', 'selesai'),
                'menu as menu_count',
            ])
            ->get()
            ->sortByDesc(fn (Kantin $kantin): float => (float) ($kantin->omzet_total ?? 0) + (float) ($kantin->omzet_rekap ?? 0))
            ->values();

        // Kepatuhan pembayaran setoran pemasok.
        $kepatuhanSetoran = SetoranPemasok::query()
            ->select(
                'status_pembayaran',
                DB::raw('COUNT(*) as jumlah'),
                DB::raw('SUM(total_harga) as nominal')
            )
            ->groupBy('status_pembayaran')
            ->get()
            ->keyBy('status_pembayaran');

        // Ringkasan stok menu yang perlu perhatian.
        $menuStokRendah = Menu::query()
            ->with(['kantin', 'kategoriMenu'])
            ->where(fn ($query) => $query->where('stok', '<=', 5)->orWhere('tersedia', false))
            ->orderBy('stok')
            ->orderBy('nama_menu')
            ->limit(8)
            ->get();

        $pengumumanTerbaru = PengumumanKantin::query()
            ->with(['kantin', 'admin'])
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();

        $chartPerbandingan = [
            'labels' => $perbandinganKantin->pluck('nama_kantin')->values()->all(),
            'values' => $perbandinganKantin->map(fn (Kantin $k) => (float) ($k->omzet_total ?? 0) + (float) ($k->omzet_rekap ?? 0))->values()->all(),
        ];

        return view('admin.dashboard', [
            ...$summary,
            'perbandinganKantin' => $perbandinganKantin,
            'kepatuhanSetoran' => $kepatuhanSetoran,
            'menuStokRendah' => $menuStokRendah,
            'pengumumanTerbaru' => $pengumumanTerbaru,
            'chartPerbandingan' => $chartPerbandingan,
        ]);
    }
}
