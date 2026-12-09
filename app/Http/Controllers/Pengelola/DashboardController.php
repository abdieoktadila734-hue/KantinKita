<?php

namespace App\Http\Controllers\Pengelola;

use App\Http\Controllers\Controller;
use App\Models\PengelolaKantin;
use App\Services\DashboardAnalyticsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

// Menampilkan ringkasan analitik dan kontrol status buka/tutup kantin pengelola.
class DashboardController extends Controller
{
    // Mengambil metrik ringkasan dashboard sesuai kantin pengelola.
    public function index(DashboardAnalyticsService $analytics): View
    {
        /** @var PengelolaKantin $pengelola */
        $pengelola = auth('pengelola')->user()->loadMissing('kantin');
        $summary = $analytics->getSummary($pengelola->kantin_id);

        return view('pengelola.dashboard', [
            'pengelola' => $pengelola,
            'kantin' => $pengelola->kantin,
            ...$summary,
        ]);
    }

    // Mengubah status operasional kantin antara buka dan tutup.
    public function toggleKantin(): RedirectResponse
    {
        /** @var PengelolaKantin $pengelola */
        $pengelola = auth('pengelola')->user()->loadMissing('kantin');
        $kantin = $pengelola->kantin;

        if (! $kantin) {
            return back()->with('error', 'Data kantin tidak ditemukan.');
        }

        // Cegah perubahan status oleh pengelola jika kantin sedang dikunci renovasi oleh admin.
        if ($kantin->status === 'renovasi') {
            return back()->with('warning', 'Kantin sedang dalam status renovasi oleh admin sekolah.');
        }

        $next = $kantin->status === 'buka' ? 'tutup' : 'buka';
        $kantin->update(['status' => $next]);

        return back()->with('success', "Status {$kantin->nama_kantin} berhasil diubah menjadi ".ucfirst($next).'.');
    }
}

