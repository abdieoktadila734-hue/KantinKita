<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PemasokRequest;
use App\Models\Pemasok;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

// Ngatur data pemasok bahan baku dan menu titipan.
class PemasokController extends Controller
{
    // Nampilin daftar pemasok lengkap sama jumlah setoran dan menunya.
    public function index(Request $request): View
    {
        $search = $request->string('q')->trim()->toString();
        $status = $request->string('status')->toString();
        $sort = $request->string('sort')->toString();
        $dir = $request->string('dir')->toString();

        $pemasoks = Pemasok::query()
            ->withCount(['setoranPemasok', 'menu'])
            ->search($search)
            ->filterStatus($status)
            ->sortWithWhitelist($sort, $dir, [
                'nama_pemasok' => 'nama_pemasok',
                'status' => 'status',
                'created_at' => 'created_at',
            ], 'nama_pemasok', 'asc')
            ->paginate(10)
            ->withQueryString();

        return view('admin.pemasok.index', compact('pemasoks', 'search', 'status'));
    }

    // Siapkan form untuk menambah data.
    public function create(): View
    {
        return view('admin.pemasok.form', ['pemasok' => new Pemasok(['status' => 'aktif']), 'isEdit' => false]);
    }

    // Simpan data pemasok baru.
    public function store(PemasokRequest $request): RedirectResponse
    {
        $pemasok = Pemasok::create($request->validated());

        return redirect()->route('admin.pemasok.index')
            ->with('success', "Pemasok {$pemasok->nama_pemasok} berhasil ditambahkan.");
    }

    // Ambil data yang dipilih untuk form ubah.
    public function edit(Pemasok $pemasok): View
    {
        return view('admin.pemasok.form', ['pemasok' => $pemasok, 'isEdit' => true]);
    }

    // Update data pemasok.
    public function update(PemasokRequest $request, Pemasok $pemasok): RedirectResponse
    {
        $pemasok->update($request->validated());

        return redirect()->route('admin.pemasok.index')
            ->with('success', "Pemasok {$pemasok->nama_pemasok} berhasil diperbarui.");
    }

    // Hapus pemasok kalau belum terhubung ke data transaksi atau stok.
    public function destroy(Pemasok $pemasok): RedirectResponse
    {
        // Jangan hapus kalau pemasok masih nyambung ke setoran, bahan baku, menu, atau pembayaran.
        if ($pemasok->setoranPemasok()->exists() || $pemasok->bahanBaku()->exists() || $pemasok->menu()->exists() || $pemasok->pembayaranPemasok()->exists()) {
            return back()->with('error', "Pemasok \"{$pemasok->nama_pemasok}\" tidak dapat dihapus karena masih terhubung dengan bahan baku, menu titipan, atau setoran.");
        }

        $nama = $pemasok->nama_pemasok;
        $pemasok->delete();

        return redirect()->route('admin.pemasok.index')
            ->with('success', "Pemasok {$nama} berhasil dihapus.");
    }
}

