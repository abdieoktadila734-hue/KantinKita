<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\MuridRequest;
use App\Models\Murid;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

// Ngatur data akun murid di sistem kantin.
class MuridController extends Controller
{
    // Nampilin daftar murid, bisa filter kelas, cari, dan urutin data.
    public function index(Request $request): View
    {
        $search = $request->string('q')->trim()->toString();
        $kelas = $request->string('kelas')->trim()->toString();
        $sort = $request->string('sort')->toString();
        $dir = $request->string('dir')->toString();

        $murids = Murid::query()
            ->withCount('menuFavorit')
            ->search($search)
            ->when($kelas, fn ($q) => $q->where('kelas', $kelas))
            ->sortWithWhitelist($sort, $dir, [
                'nis' => 'nis',
                'nama' => 'nama',
                'kelas' => 'kelas',
            ], 'nama', 'asc')
            ->paginate(10)
            ->withQueryString();

        $daftarKelas = Murid::query()->select('kelas')->distinct()->orderBy('kelas')->pluck('kelas');

        return view('admin.murid.index', compact('murids', 'daftarKelas', 'search', 'kelas'));
    }

    // Siapkan form untuk menambah data.
    public function create(): View
    {
        return view('admin.murid.form', ['murid' => new Murid(['jenis_kelamin' => 'L']), 'isEdit' => false]);
    }

    // Simpan data murid baru.
    public function store(MuridRequest $request): RedirectResponse
    {
        $murid = Murid::create($request->validated());

        return redirect()->route('admin.murid.index')
            ->with('success', "Data murid {$murid->nama} berhasil ditambahkan.");
    }

    // Ambil data yang dipilih untuk form ubah.
    public function edit(Murid $murid): View
    {
        return view('admin.murid.form', ['murid' => $murid, 'isEdit' => true]);
    }

    // Update data murid; kalau password nggak diisi, tetap pakai password lama.
    public function update(MuridRequest $request, Murid $murid): RedirectResponse
    {
        $data = $request->validated();
        if (empty($data['password'])) {
            unset($data['password']);
        }

        $murid->update($data);

        return redirect()->route('admin.murid.index')
            ->with('success', "Data murid {$murid->nama} berhasil diperbarui.");
    }

    // Hapus data murid kalau belum pernah ada riwayat transaksi.
    public function destroy(Murid $murid): RedirectResponse
    {
        // Jangan hapus kalau murid udah punya riwayat transaksi biar datanya tetap aman.
        if ($murid->transaksiPenjualan()->exists()) {
            return back()->with('error', "Data murid \"{$murid->nama}\" tidak dapat dihapus karena memiliki riwayat transaksi.");
        }

        $nama = $murid->nama;
        $murid->delete();

        return redirect()->route('admin.murid.index')
            ->with('success', "Data murid {$nama} berhasil dihapus.");
    }
}

