<?php

namespace App\Http\Controllers\Pengelola;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pengelola\KasirRequest;
use App\Models\KategoriMenu;
use App\Models\Menu;
use App\Models\PengelolaKantin;
use App\Services\TransaksiService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Throwable;

// Menangani transaksi penjualan tunai langsung di kasir kantin.
class KasirController extends Controller
{
    // Menampilkan halaman kasir hanya dengan menu yang tersedia dan masih memiliki stok.
    public function index(): View
    {
        /** @var PengelolaKantin $pengelola */
        $pengelola = auth('pengelola')->user()->loadMissing('kantin');

        $menus = Menu::query()
            ->with(['kategoriMenu'])
            ->milikKantin($pengelola->kantin_id)
            ->where('tersedia', true)
            ->where('stok', '>', 0)
            ->orderBy('nama_menu')
            ->get();

        $kategoris = KategoriMenu::query()->orderBy('nama_kategori')->get();

        return view('pengelola.kasir', compact('pengelola', 'menus', 'kategoris'));
    }

    // Memproses penyimpanan transaksi kasir dan pengurangan stok melalui service.
    public function store(KasirRequest $request, TransaksiService $transaksiService): RedirectResponse
    {
        /** @var PengelolaKantin $pengelola */
        $pengelola = auth('pengelola')->user();

        try {
            $transaksi = $transaksiService->kasirLangsung(
                pengelola: $pengelola,
                items: $request->validated('items'),
                catatan: $request->validated('catatan')
            );
        } catch (DomainException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        } catch (Throwable $e) {
            report($e);

            return back()->withInput()->with('error', 'Transaksi kasir gagal disimpan. Silakan coba kembali.');
        }

        return redirect()
            ->route('pengelola.transaksi.show', $transaksi)
            ->with('success', "Transaksi tunai {$transaksi->kode_transaksi} berhasil dicatat dan stok telah dikurangi.");
    }
}
