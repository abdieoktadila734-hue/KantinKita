<?php

namespace App\Http\Controllers\Pengelola;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pengelola\SetoranPemasokRequest;
use App\Models\BahanBaku;
use App\Models\Pemasok;
use App\Models\PengelolaKantin;
use App\Models\SetoranPemasok;
use App\Services\SetoranPemasokService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;
use Throwable;

// Mengelola penerimaan setoran bahan baku dari pemasok dan status pelunasannya.
class SetoranPemasokController extends Controller
{
    // Menampilkan riwayat setoran pemasok milik kantin pengelola dengan filter status dan tanggal.
    public function index(Request $request): View
    {
        /** @var PengelolaKantin $pengelola */
        $pengelola = auth('pengelola')->user();

        $search = $request->string('q')->trim()->toString();
        $status = $request->string('status')->toString();
        $pemasokId = $request->integer('pemasok_id') ?: null;
        $dari = $request->string('dari')->toString();
        $sampai = $request->string('sampai')->toString();
        $sort = $request->string('sort')->toString();
        $dir = $request->string('dir')->toString();

        $setoran = SetoranPemasok::query()
            ->with(['pemasok', 'bahanBaku'])
            ->milikKantin($pengelola->kantin_id)
            ->search($search)
            ->filterStatus($status)
            ->filterPemasok($pemasokId)
            ->filterTanggal($dari ?: null, $sampai ?: null)
            ->sortWithWhitelist($sort, $dir, [
                'kode_setoran' => 'kode_setoran',
                'tanggal_setor' => 'tanggal_setor',
                'total_harga' => 'total_harga',
                'status_pembayaran' => 'status_pembayaran',
            ], 'tanggal_setor', 'desc')
            ->paginate(10)
            ->withQueryString();

        $pemasoks = Pemasok::query()->orderBy('nama_pemasok')->get();

        return view('pengelola.setoran-pemasok.index', compact(
            'setoran',
            'pemasoks',
            'search',
            'status',
            'pemasokId',
            'dari',
            'sampai'
        ));
    }

    // Menampilkan form penerimaan setoran menggunakan pemasok aktif dan bahan baku milik kantin.
    public function create(): View
    {
        /** @var PengelolaKantin $pengelola */
        $pengelola = auth('pengelola')->user();

        $pemasoks = Pemasok::query()->where('status', 'aktif')->orderBy('nama_pemasok')->get();
        $bahanBakus = BahanBaku::query()
            ->milikKantin($pengelola->kantin_id)
            ->orderBy('nama_bahan')
            ->get();

        return view('pengelola.setoran-pemasok.create', compact('pemasoks', 'bahanBakus'));
    }

    // Mencatat setoran baru sekaligus menambah stok dan log bahan baku melalui service.
    public function store(SetoranPemasokRequest $request, SetoranPemasokService $service): RedirectResponse
    {
        /** @var PengelolaKantin $pengelola */
        $pengelola = auth('pengelola')->user();

        try {
            $setoran = $service->terimaSetoran($pengelola, $request->validated());
        } catch (DomainException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        } catch (Throwable $e) {
            report($e);

            return back()->withInput()->with('error', 'Setoran pemasok gagal dicatat.');
        }

        return redirect()->route('pengelola.setoran-pemasok.index')
            ->with('success', "Setoran {$setoran->kode_setoran} berhasil diterima. Stok bahan baku & log telah diperbarui.");
    }

    // Menandai pembayaran setoran pemasok sebagai lunas setelah otorisasi kantin.
    public function lunas(SetoranPemasok $setoran): RedirectResponse
    {
        Gate::authorize('update', $setoran);

        $setoran->update(['status_pembayaran' => 'lunas']);

        return back()->with('success', "Pembayaran setoran {$setoran->kode_setoran} ditandai lunas.");
    }
}

