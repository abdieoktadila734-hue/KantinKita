<?php

namespace App\Http\Controllers\Pengelola;

use App\Http\Controllers\Controller;
use App\Models\Kantin;
use App\Models\Menu;
use App\Models\PengelolaKantin;
use App\Models\RekapStokHarian;
use App\Models\TransaksiPenjualan;
use App\Services\RekapStokHarianService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Throwable;

// Mengelola alur hitung stok harian khusus Kantin Utama (stok awal, istirahat 1, dan istirahat 2).
class RekapStokController extends Controller
{
    // Menampilkan status rekap stok hari ini serta mengecek apakah hitungan tahap kedua masih boleh diulang.
    public function index(): View
    {
        /** @var PengelolaKantin $pengelola */
        $pengelola = auth('pengelola')->user()->loadMissing('kantin');
        // Batasi fitur rekap stok harian hanya untuk pengelola Kantin Utama.
        abort_unless($pengelola->kantin?->nama_kantin === 'Kantin Utama', 403, 'Fitur ini khusus untuk pengelola Kantin Utama.');

        $tanggal = now('Asia/Jakarta')->toDateString();
        $rekap = RekapStokHarian::query()
            ->with(['detail' => fn ($query) => $query->orderBy('nama_menu'), 'pembayaranPemasok'])
            ->where('kantin_id', $pengelola->kantin_id)
            ->whereDate('tanggal', $tanggal)
            ->first();

        $menus = $rekap
            ? collect()
            : Menu::query()->with('pemasok')->where('kantin_id', $pengelola->kantin_id)->orderBy('nama_menu')->get();
        $bisaUlangiKedua = $rekap?->status === 'selesai'
            && ! $rekap->diterima_admin_pada
            && $rekap->pembayaranPemasok->every(fn ($pembayaran) => ! $pembayaran->dibayar_pada)
            && ! TransaksiPenjualan::query()
                ->where('kantin_id', $pengelola->kantin_id)
                ->where('status', 'selesai')
                ->where('tanggal_transaksi', '>=', $rekap->istirahat_kedua_dicatat_pada)
                ->exists();

        return view('pengelola.rekap-stok.index', compact('pengelola', 'rekap', 'menus', 'tanggal', 'bisaUlangiKedua'));
    }

    // Memulai rekap harian dengan mencatat stok awal seluruh menu Kantin Utama.
    public function mulai(Request $request, RekapStokHarianService $service): RedirectResponse
    {
        $data = $request->validate([
            'stok' => ['required', 'array', 'min:1'],
            'stok.*' => ['required', 'integer', 'min:0'],
        ]);

        try {
            $rekap = $service->mulai(auth('pengelola')->user(), $data['stok']);
        } catch (DomainException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        } catch (Throwable $e) {
            report($e);

            return back()->withInput()->with('error', 'Hitungan stok awal gagal disimpan. Silakan muat ulang lalu coba kembali.');
        }

        return redirect()->route('pengelola.rekap-stok.index')
            ->with('success', "Stok awal {$rekap->tanggal->format('d/m/Y')} berhasil disimpan. Siswa sekarang dapat melihat stok Kantin Utama.");
    }

    // Mencatat sisa dan tambahan stok setelah istirahat pertama.
    public function istirahatPertama(Request $request, RekapStokHarian $rekap, RekapStokHarianService $service): RedirectResponse
    {
        return $this->simpanHitungan($request, $rekap, $service, true);
    }

    // Mencatat sisa dan tambahan stok setelah istirahat kedua untuk menyelesaikan rekap harian.
    public function istirahatKedua(Request $request, RekapStokHarian $rekap, RekapStokHarianService $service): RedirectResponse
    {
        return $this->simpanHitungan($request, $rekap, $service, false);
    }

    // Membuka kembali tahap hitungan tertentu jika memenuhi syarat koreksi.
    public function ulangiHitungan(Request $request, RekapStokHarian $rekap, RekapStokHarianService $service): RedirectResponse
    {
        /** @var PengelolaKantin $pengelola */
        $pengelola = auth('pengelola')->user();
        abort_unless((int) $rekap->kantin_id === (int) $pengelola->kantin_id, 403);

        $data = $request->validate([
            'tahap' => ['required', 'in:pertama,kedua'],
        ]);

        try {
            $service->bukaUlangHitungan($pengelola, $rekap, $data['tahap']);
        } catch (DomainException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        } catch (Throwable $e) {
            report($e);

            return back()->with('error', 'Hitungan stok tidak dapat diulangi. Silakan muat ulang lalu coba kembali.');
        }

        return redirect()->route('pengelola.rekap-stok.index')->with('success', 'Silakan periksa dan ulangi hitungan stok yang dipilih.');
    }

    // Memvalidasi kepemilikan kantin dan meneruskan penyimpanan hitungan istirahat pertama/kedua ke service.
    protected function simpanHitungan(
        Request $request,
        RekapStokHarian $rekap,
        RekapStokHarianService $service,
        bool $pertama
    ): RedirectResponse {
        /** @var PengelolaKantin $pengelola */
        $pengelola = auth('pengelola')->user();
        abort_unless((int) $rekap->kantin_id === (int) $pengelola->kantin_id, 403);

        $data = $request->validate([
            'stok' => ['required', 'array', 'min:1'],
            'stok.*' => ['required', 'integer', 'min:0'],
            'tambahan' => ['required', 'array'],
            'tambahan.*' => ['required', 'integer', 'min:0'],
        ]);

        try {
            $rekap = $pertama
                ? $service->catatIstirahatPertama($pengelola, $rekap, $data['stok'], $data['tambahan'])
                : $service->catatIstirahatKedua($pengelola, $rekap, $data['stok'], $data['tambahan']);
        } catch (DomainException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        } catch (Throwable $e) {
            report($e);

            return back()->withInput()->with('error', 'Hitungan stok gagal disimpan. Silakan muat ulang lalu coba kembali.');
        }

        $message = $pertama
            ? 'Stok setelah istirahat pertama berhasil disimpan dan katalog murid diperbarui.'
            : 'Hitungan selesai. Total penjualan hari ini sudah dihitung dan dapat dilihat admin.';

        return redirect()->route('pengelola.rekap-stok.index')->with('success', $message);
    }
}
