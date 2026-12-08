<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PengelolaKantinRequest;
use App\Models\Kantin;
use App\Models\PengelolaKantin;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PengelolaKantinController extends Controller
{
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

    public function create(): View
    {
        $kantins = Kantin::query()->orderBy('nama_kantin')->get();

        return view('admin.pengelola-kantin.form', [
            'pengelola' => new PengelolaKantin(['status' => 'aktif', 'jabatan' => 'Kepala Stan']),
            'kantins' => $kantins,
            'isEdit' => false,
        ]);
    }

    public function store(PengelolaKantinRequest $request): RedirectResponse
    {
        $pengelola = PengelolaKantin::create($request->validated());

        return redirect()->route('admin.pengelola-kantin.index')
            ->with('success', "Pengelola {$pengelola->nama} berhasil ditambahkan.");
    }

    public function edit(PengelolaKantin $pengelolaKantin): View
    {
        $kantins = Kantin::query()->orderBy('nama_kantin')->get();

        return view('admin.pengelola-kantin.form', [
            'pengelola' => $pengelolaKantin,
            'kantins' => $kantins,
            'isEdit' => true,
        ]);
    }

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

    public function destroy(PengelolaKantin $pengelolaKantin): RedirectResponse
    {
        if ($pengelolaKantin->transaksiPenjualan()->exists() || $pengelolaKantin->logBahanBaku()->exists()) {
            return back()->with('error', "Pengelola \"{$pengelolaKantin->nama}\" tidak dapat dihapus karena sudah tercatat pada transaksi atau log stok. Ubah status ke Nonaktif saja.");
        }

        $nama = $pengelolaKantin->nama;
        $pengelolaKantin->delete();

        return redirect()->route('admin.pengelola-kantin.index')
            ->with('success', "Pengelola {$nama} berhasil dihapus.");
    }
}

