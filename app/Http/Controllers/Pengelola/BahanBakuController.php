<?php

namespace App\Http\Controllers\Pengelola;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pengelola\BahanBakuRequest;
use App\Http\Requests\Pengelola\LogBahanBakuRequest;
use App\Models\BahanBaku;
use App\Models\LogBahanBaku;
use App\Models\Pemasok;
use App\Models\PengelolaKantin;
use App\Services\StokBahanService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

// Mengelola master bahan baku kantin serta pencatatan log pergerakan stoknya.
class BahanBakuController extends Controller
{
    // Menampilkan daftar bahan baku kantin, filter stok hampir habis, dan log pergerakan terbaru.
    public function index(Request $request): View
    {
        /** @var PengelolaKantin $pengelola */
        $pengelola = auth('pengelola')->user();

        $search = $request->string('q')->trim()->toString();
        $pemasokId = $request->integer('pemasok_id') ?: null;
        $hampirHabis = $request->boolean('hampir_habis');
        $sort = $request->string('sort')->toString();
        $dir = $request->string('dir')->toString();

        $bahanBaku = BahanBaku::query()
            ->with(['pemasok'])
            ->milikKantin($pengelola->kantin_id)
            ->search($search)
            ->filterPemasok($pemasokId)
            ->when($hampirHabis, fn ($q) => $q->hampirHabis())
            ->sortWithWhitelist($sort, $dir, [
                'nama_bahan' => 'nama_bahan',
                'stok' => 'stok',
                'stok_minimum' => 'stok_minimum',
                'harga_satuan' => 'harga_satuan',
                'created_at' => 'created_at',
            ], 'nama_bahan', 'asc')
            ->paginate(10)
            ->withQueryString();

        $pemasoks = Pemasok::query()->orderBy('nama_pemasok')->get();

        $recentLogs = LogBahanBaku::query()
            ->with(['bahanBaku', 'pengelolaKantin'])
            ->whereHas('bahanBaku', fn ($q) => $q->where('kantin_id', $pengelola->kantin_id))
            ->orderByDesc('tanggal')
            ->limit(8)
            ->get();

        return view('pengelola.bahan-baku.index', compact(
            'bahanBaku',
            'pemasoks',
            'recentLogs',
            'search',
            'pemasokId',
            'hampirHabis'
        ));
    }

    // Menampilkan form tambah bahan baku dengan daftar pemasok aktif.
    public function create(): View
    {
        $pemasoks = Pemasok::query()->where('status', 'aktif')->orderBy('nama_pemasok')->get();

        return view('pengelola.bahan-baku.form', [
            'bahanBaku' => new BahanBaku(['stok' => 0, 'stok_minimum' => 5]),
            'pemasoks' => $pemasoks,
            'isEdit' => false,
        ]);
    }

    // Menyimpan bahan baku baru yang otomatis terikat pada kantin pengelola.
    public function store(BahanBakuRequest $request): RedirectResponse
    {
        /** @var PengelolaKantin $pengelola */
        $pengelola = auth('pengelola')->user();
        $data = $request->validated();
        $data['kantin_id'] = $pengelola->kantin_id;

        BahanBaku::create($data);

        return redirect()->route('pengelola.bahan-baku.index')
            ->with('success', "Bahan baku \"{$data['nama_bahan']}\" berhasil ditambahkan.");
    }

    // Menampilkan form edit bahan baku setelah otorisasi kepemilikan kantin.
    public function edit(BahanBaku $bahanBaku): View
    {
        Gate::authorize('update', $bahanBaku);
        $pemasoks = Pemasok::query()->orderBy('nama_pemasok')->get();

        return view('pengelola.bahan-baku.form', [
            'bahanBaku' => $bahanBaku,
            'pemasoks' => $pemasoks,
            'isEdit' => true,
        ]);
    }

    // Memperbarui data bahan baku yang sudah terotorisasi.
    public function update(BahanBakuRequest $request, BahanBaku $bahanBaku): RedirectResponse
    {
        Gate::authorize('update', $bahanBaku);
        $bahanBaku->update($request->validated());

        return redirect()->route('pengelola.bahan-baku.index')
            ->with('success', "Bahan baku \"{$bahanBaku->nama_bahan}\" berhasil diperbarui.");
    }

    // Menghapus bahan baku hanya jika belum memiliki riwayat setoran pemasok.
    public function destroy(BahanBaku $bahanBaku): RedirectResponse
    {
        Gate::authorize('delete', $bahanBaku);

        if ($bahanBaku->setoranPemasok()->exists()) {
            return back()->with('error', "Bahan baku \"{$bahanBaku->nama_bahan}\" tidak dapat dihapus karena sudah tercatat pada setoran pemasok.");
        }

        $nama = $bahanBaku->nama_bahan;
        $bahanBaku->delete();

        return redirect()->route('pengelola.bahan-baku.index')
            ->with('success', "Bahan baku \"{$nama}\" berhasil dihapus.");
    }

    // Menampilkan riwayat pergerakan stok untuk satu bahan baku.
    public function logForm(BahanBaku $bahanBaku): View
    {
        Gate::authorize('view', $bahanBaku);

        $logs = $bahanBaku->logBahanBaku()
            ->with('pengelolaKantin')
            ->orderByDesc('tanggal')
            ->paginate(12);

        return view('pengelola.bahan-baku.log', compact('bahanBaku', 'logs'));
    }

    // Mencatat penambahan atau pengurangan stok bahan baku secara atomik melalui service.
    public function logStore(
        LogBahanBakuRequest $request,
        BahanBaku $bahanBaku,
        StokBahanService $stokService
    ): RedirectResponse {
        Gate::authorize('update', $bahanBaku);

        /** @var PengelolaKantin $pengelola */
        $pengelola = auth('pengelola')->user();

        try {
            $stokService->catatPergerakan(
                bahanBaku: $bahanBaku,
                pengelola: $pengelola,
                jenis: $request->validated('jenis'),
                jumlah: (float) $request->validated('jumlah'),
                keterangan: $request->validated('keterangan')
            );
        } catch (DomainException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return back()->with('success', "Pergerakan stok {$bahanBaku->nama_bahan} berhasil dicatat.");
    }
}

