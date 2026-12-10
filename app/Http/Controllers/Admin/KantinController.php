<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\KantinRequest;
use App\Models\Kantin;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

// Ngatur data unit kantin dan status bukanya.
class KantinController extends Controller
{
    // Nampilin daftar kantin lengkap sama filter status, pencarian, dan jumlah datanya.
    public function index(Request $request): View
    {
        $search = $request->string('q')->trim()->toString();
        $status = $request->string('status')->toString();
        $sort = $request->string('sort')->toString();
        $dir = $request->string('dir')->toString();

        $kantins = Kantin::query()
            ->withCount(['menu', 'pengelolaKantin'])
            ->search($search)
            ->when(in_array($status, ['buka', 'tutup', 'renovasi'], true), fn ($q) => $q->where('status', $status))
            ->sortWithWhitelist($sort, $dir, [
                'nama_kantin' => 'nama_kantin',
                'status' => 'status',
                'created_at' => 'created_at',
            ], 'nama_kantin', 'asc')
            ->paginate(10)
            ->withQueryString();

        return view('admin.kantin.index', compact('kantins', 'search', 'status'));
    }

    // Siapkan form untuk menambah data.
    public function create(): View
    {
        return view('admin.kantin.form', [
            'kantin' => new Kantin(['status' => 'buka', 'jam_buka' => '06:30', 'jam_tutup' => '16:00']),
            'isEdit' => false,
        ]);
    }

    // Simpan data kantin baru.
    public function store(KantinRequest $request): RedirectResponse
    {
        $kantin = Kantin::create($request->validated());

        return redirect()->route('admin.kantin.index')
            ->with('success', "Kantin \"{$kantin->nama_kantin}\" berhasil ditambahkan.");
    }

    // Ambil data yang dipilih untuk form ubah.
    public function edit(Kantin $kantin): View
    {
        return view('admin.kantin.form', ['kantin' => $kantin, 'isEdit' => true]);
    }

    // Update data kantin.
    public function update(KantinRequest $request, Kantin $kantin): RedirectResponse
    {
        $kantin->update($request->validated());

        return redirect()->route('admin.kantin.index')
            ->with('success', "Data {$kantin->nama_kantin} berhasil diperbarui.");
    }

    // Hapus kantin kalau belum ada data transaksi atau menu di dalamnya.
    public function destroy(Kantin $kantin): RedirectResponse
    {
        // Jangan hapus kalau kantin masih punya transaksi, setoran, menu, atau bahan baku.
        if (
            $kantin->transaksiPenjualan()->exists()
            || $kantin->setoranPemasok()->exists()
            || $kantin->menu()->exists()
            || $kantin->bahanBaku()->exists()
        ) {
            return back()->with('error', "Kantin \"{$kantin->nama_kantin}\" tidak dapat dihapus karena masih memiliki data menu, bahan baku, atau transaksi.");
        }

        $nama = $kantin->nama_kantin;
        $kantin->delete();

        return redirect()->route('admin.kantin.index')
            ->with('success', "Kantin {$nama} berhasil dihapus.");
    }
}

