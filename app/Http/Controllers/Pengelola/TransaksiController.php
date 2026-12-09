<?php

namespace App\Http\Controllers\Pengelola;

use App\Http\Controllers\Controller;
use App\Models\PengelolaKantin;
use App\Models\TransaksiPenjualan;
use App\Services\TransaksiService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

// Mengelola riwayat, detail, cetak struk, dan pembatalan transaksi penjualan kantin.
class TransaksiController extends Controller
{
    // Menampilkan daftar transaksi milik kantin pengelola dengan filter dan pengurutan.
    public function index(Request $request): View
    {
        /** @var PengelolaKantin $pengelola */
        $pengelola = auth('pengelola')->user();

        $search = $request->string('q')->trim()->toString();
        $status = $request->string('status')->toString();
        $dari = $request->string('dari')->toString();
        $sampai = $request->string('sampai')->toString();
        $sort = $request->string('sort')->toString();
        $dir = $request->string('dir')->toString();

        $transaksi = TransaksiPenjualan::query()
            ->with(['pengelolaKantin', 'detailPenjualan.menu'])
            ->milikKantin($pengelola->kantin_id)
            ->search($search)
            ->filterStatus($status)
            ->filterTanggal($dari ?: null, $sampai ?: null)
            ->sortWithWhitelist($sort, $dir, [
                'kode_transaksi' => 'kode_transaksi',
                'tanggal_transaksi' => 'tanggal_transaksi',
                'total_harga' => 'total_harga',
                'status' => 'status',
            ], 'tanggal_transaksi', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('pengelola.transaksi.index', compact(
            'transaksi',
            'search',
            'status',
            'dari',
            'sampai'
        ));
    }

    // Menampilkan detail transaksi setelah memastikan otorisasi kepemilikan kantin.
    public function show(TransaksiPenjualan $transaksi): View
    {
        Gate::authorize('view', $transaksi);
        $transaksi->load(['kantin', 'pengelolaKantin', 'detailPenjualan.menu']);

        return view('pengelola.transaksi.show', compact('transaksi'));
    }

    // Menampilkan halaman cetak struk untuk transaksi yang terotorisasi.
    public function struk(TransaksiPenjualan $transaksi): View
    {
        Gate::authorize('view', $transaksi);
        $transaksi->load(['kantin', 'pengelolaKantin', 'detailPenjualan.menu']);

        return view('pengelola.transaksi.struk', compact('transaksi'));
    }

    // Membatalkan transaksi yang sah dan mengembalikan stok menu via service.
    public function batal(TransaksiPenjualan $transaksi, TransaksiService $transaksiService): RedirectResponse
    {
        Gate::authorize('update', $transaksi);

        /** @var PengelolaKantin $pengelola */
        $pengelola = auth('pengelola')->user();

        try {
            $transaksiService->batalkanTransaksi($transaksi, "Dibatalkan oleh pengelola ({$pengelola->nama})");
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', "Transaksi {$transaksi->kode_transaksi} dibatalkan. Stok menu telah dikembalikan.");
    }
}
