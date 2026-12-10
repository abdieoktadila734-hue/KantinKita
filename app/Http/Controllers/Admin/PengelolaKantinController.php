<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PengelolaKantinRequest;
use App\Models\Kantin;
use App\Models\PengelolaKantin;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

// Ngatur akun pengelola kantin dan penempatan kantinnya.
class PengelolaKantinController extends Controller
{
    // Nampilin daftar pengelola kantin, bisa filter kantin, status, dan cari nama.
    public function index(Request $request): View
    {
        $search = $request->string('q')->trim()->toString();
        $kantinId = $request->integer('kantin_id') ?: null;
        $status = $request->string('status')->toString();
        $sort = $request->string('sort')->toString();
        $dir = $request->string('dir')->toString();

        $pengelolas = PengelolaKantin::query()
            ->with('kantin')
            ->milikKantin($kantinId)
            ->search($search)
            ->filterStatus($status)
            ->sortWithWhitelist($sort, $dir, [
                'nama' => 'nama',
                'email' => 'email',
                'status' => 'status',
            ], 'nama', 'asc')
            ->paginate(10)
            ->withQueryString();

        $kantins = Kantin::query()->orderBy('nama_kantin')->get();

        return view('admin.pengelola-kantin.index', compact('pengelolas', 'kantins', 'search', 'kantinId', 'status'));
    }

    // Siapkan form untuk menambah data.
    public function create(): View
    {
        $kantins = Kantin::query()->orderBy('nama_kantin')->get();

        return view('admin.pengelola-kantin.form', [
            'pengelola' => new PengelolaKantin(['status' => 'aktif', 'jabatan' => 'Kepala Stan']),
            'kantins' => $kantins,
            'isEdit' => false,
        ]);
    }

    // Simpan data pengelola kantin baru.
    public function store(PengelolaKantinRequest $request): RedirectResponse
    {
        $pengelola = PengelolaKantin::create($request->validated());

        return redirect()->route('admin.pengelola-kantin.index')
            ->with('success', "Pengelola {$pengelola->nama} berhasil ditambahkan.");
    }

    // Ambil data yang dipilih untuk form ubah.
    public function edit(PengelolaKantin $pengelolaKantin): View
    {
        $kantins = Kantin::query()->orderBy('nama_kantin')->get();

        return view('admin.pengelola-kantin.form', [
            'pengelola' => $pengelolaKantin,
            'kantins' => $kantins,
            'isEdit' => true,
        ]);
    }

    // Update data pengelola; kalau password kosong, nggak usah diubah.
    public function update(PengelolaKantinRequest $request, PengelolaKantin $pengelolaKantin): RedirectResponse
    {
        $data = $request->validated();
        if (empty($data['password'])) {
            unset($data['password']);
        }

        $pengelolaKantin->update($data);

        return redirect()->route('admin.pengelola-kantin.index')
            ->with('success', "Data pengelola {$pengelolaKantin->nama} berhasil diperbarui.");
    }

    // Hapus pengelola kantin kalau belum punya riwayat transaksi atau log stok.
    public function destroy(PengelolaKantin $pengelolaKantin): RedirectResponse
    {
        // Jangan hapus kalau udah tercatat di transaksi atau log stok biar historinya nggak rusak.
        if ($pengelolaKantin->transaksiPenjualan()->exists() || $pengelolaKantin->logBahanBaku()->exists()) {
            return back()->with('error', "Pengelola \"{$pengelolaKantin->nama}\" tidak dapat dihapus karena sudah tercatat pada transaksi atau log stok. Ubah status ke Nonaktif saja.");
        }

        $nama = $pengelolaKantin->nama;
        $pengelolaKantin->delete();

        return redirect()->route('admin.pengelola-kantin.index')
            ->with('success', "Pengelola {$nama} berhasil dihapus.");
    }
}

