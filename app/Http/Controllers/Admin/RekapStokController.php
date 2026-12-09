<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kantin;
use App\Models\RekapStokHarian;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

// Mengelola verifikasi penerimaan uang rekap harian dan pembayaran pemasok di Kantin Utama.
class RekapStokController extends Controller
{
    // Menampilkan daftar rekap stok harian khusus Kantin Utama.
    public function index(): View
    {
        $kantin = Kantin::query()->where('nama_kantin', 'Kantin Utama')->first();
        $rekapHarian = RekapStokHarian::query()
            ->with(['kantin', 'detail' => fn ($query) => $query->orderBy('nama_menu'), 'pengelolaKantin', 'adminPenerima', 'pembayaranPemasok.pemasok'])
            ->when($kantin, fn ($query) => $query->where('kantin_id', $kantin->id), fn ($query) => $query->whereRaw('1 = 0'))
            ->orderByDesc('tanggal')
            ->paginate(15);

        return view('admin.rekap-stok.index', compact('kantin', 'rekapHarian'));
    }

    // Mencatat konfirmasi penerimaan uang fisik oleh admin setelah rekap selesai.
    public function terima(RekapStokHarian $rekap): RedirectResponse
    {
        // Batasi hanya untuk rekap milik Kantin Utama.
        abort_unless($rekap->kantin()->where('nama_kantin', 'Kantin Utama')->exists(), 404);

        if ($rekap->status !== 'selesai') {
            return back()->with('error', 'Rekap belum lengkap. Admin hanya dapat menerima uang setelah hitungan istirahat kedua selesai.');
        }

        // Gunakan transaksi dan kunci baris agar konfirmasi tidak diproses ganda.
        $hasil = DB::transaction(function () use ($rekap): string {
            /** @var RekapStokHarian $terkunci */
            $terkunci = RekapStokHarian::query()->whereKey($rekap->id)->lockForUpdate()->firstOrFail();
            if ($terkunci->status !== 'selesai') {
                return 'belum_selesai';
            }
            if ($terkunci->diterima_admin_pada) {
                return 'sudah_diterima';
            }

            $terkunci->update([
                'diterima_admin_id' => auth('admin')->id(),
                'diterima_admin_pada' => now(),
            ]);

            return 'diterima';
        });

        return match ($hasil) {
            'diterima' => back()->with('success', 'Penerimaan uang fisik berhasil dicatat.'),
            'belum_selesai' => back()->with('error', 'Rekap belum lengkap. Admin hanya dapat menerima uang setelah hitungan istirahat kedua selesai.'),
            default => back()->with('warning', 'Uang untuk rekap ini sudah ditandai diterima.'),
        };
    }

    // Mencatat pembayaran bagian pemasok setelah uang rekap diterima admin.
    public function bayarPemasok(RekapStokHarian $rekap, \App\Models\PembayaranPemasokRekap $pembayaran): RedirectResponse
    {
        abort_unless((int) $pembayaran->rekap_stok_harian_id === (int) $rekap->id, 404);
        abort_unless($rekap->kantin()->where('nama_kantin', 'Kantin Utama')->exists(), 404);

        // Pastikan uang fisik sudah diterima admin sebelum membayar pemasok.
        if ($rekap->status !== 'selesai' || ! $rekap->diterima_admin_pada) {
            return back()->with('error', 'Tandai uang dari pengelola sudah diterima sebelum mencatat pembayaran bagian pemasok.');
        }

        if ((float) $pembayaran->bagian_pemasok <= 0) {
            return back()->with('error', 'Tidak ada pembayaran yang perlu diberikan kepada pemasok ini.');
        }

        // Kunci baris rekap dan pembayaran untuk mencegah pencatatan pembayaran ganda.
        $dibayar = DB::transaction(function () use ($rekap, $pembayaran): bool {
            /** @var RekapStokHarian $rekapTerkunci */
            $rekapTerkunci = RekapStokHarian::query()->whereKey($rekap->id)->lockForUpdate()->firstOrFail();
            /** @var \App\Models\PembayaranPemasokRekap $pembayaranTerkunci */
            $pembayaranTerkunci = \App\Models\PembayaranPemasokRekap::query()->whereKey($pembayaran->id)->lockForUpdate()->firstOrFail();

            if (! $rekapTerkunci->diterima_admin_pada) {
                return false;
            }
            if ($pembayaranTerkunci->dibayar_pada) {
                return false;
            }

            $pembayaranTerkunci->update([
                'dibayar_admin_id' => auth('admin')->id(),
                'dibayar_pada' => now(),
            ]);

            return true;
        });

        return back()->with(
            $dibayar ? 'success' : 'warning',
            $dibayar ? "Pembayaran untuk {$pembayaran->nama_pemasok} berhasil dicatat." : 'Pembayaran ini sudah dicatat atau uang dari pengelola belum diterima.'
        );
    }
}
