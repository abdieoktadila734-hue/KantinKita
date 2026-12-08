<?php

namespace App\Http\Controllers\Pengelola;

use App\Http\Controllers\Controller;
use App\Models\PengelolaKantin;
use App\Models\TransaksiPenjualan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VerifikasiQrController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        if ($kode = trim($request->string('kode')->toString())) {
            return redirect()->route('pengelola.verifikasi.show', ['kode' => $kode]);
        }

        /** @var PengelolaKantin $pengelola */
        $pengelola = auth('pengelola')->user();

        $transaksiTerbaru = TransaksiPenjualan::query()
            ->with(['pengelolaKantin', 'detailPenjualan.menu'])
            ->milikKantin($pengelola->kantin_id)
            ->orderByDesc('tanggal_transaksi')
            ->limit(8)
            ->get();

        return view('pengelola.verifikasi-qr', [
            'transaksi' => null,
            'transaksiTerbaru' => $transaksiTerbaru,
            'kodeDicari' => null,
        ]);
    }

    public function show(string $kode): View
    {
        /** @var PengelolaKantin $pengelola */
        $pengelola = auth('pengelola')->user();

        $transaksi = TransaksiPenjualan::query()
            ->with(['kantin', 'pengelolaKantin', 'detailPenjualan.menu'])
            ->where('kode_transaksi', trim($kode))
            ->milikKantin($pengelola->kantin_id)
            ->firstOrFail();

        $transaksiTerbaru = TransaksiPenjualan::query()
            ->with(['pengelolaKantin', 'detailPenjualan.menu'])
            ->milikKantin($pengelola->kantin_id)
            ->orderByDesc('tanggal_transaksi')
            ->limit(8)
            ->get();

        return view('pengelola.verifikasi-qr', [
            'transaksi' => $transaksi,
            'transaksiTerbaru' => $transaksiTerbaru,
            'kodeDicari' => $kode,
        ]);
    }
}
