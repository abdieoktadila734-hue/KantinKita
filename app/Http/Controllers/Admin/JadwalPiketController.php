<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\JadwalPiketAdminRequest;
use App\Models\JadwalPiketKantin;
use App\Models\Kantin;
use App\Models\PengelolaKantin;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

// Ngatur jadwal piket pengelola kantin dari halaman admin.
class JadwalPiketController extends Controller
{
    // Nampilin daftar jadwal piket, bisa filter kantin, status, dan tanggal.
    public function index(Request $request): View
    {
        $search = $request->string('q')->trim()->toString();
        $kantinId = $request->integer('kantin_id') ?: null;
        $status = $request->string('status')->toString();
        $dari = $request->string('dari')->toString();
        $sampai = $request->string('sampai')->toString();
        $sort = $request->string('sort')->toString();
        $dir = $request->string('dir')->toString();

        $jadwalPiket = JadwalPiketKantin::query()
            ->with(['kantin', 'pengelolaKantin'])
            ->milikKantin($kantinId)
            ->search($search)
            ->filterStatus($status)
            ->filterTanggal($dari ?: null, $sampai ?: null)
            ->sortWithWhitelist($sort, $dir, [
                'tanggal' => 'tanggal',
                'jam_mulai' => 'jam_mulai',
                'status' => 'status',
            ], 'tanggal', 'desc')
            ->paginate(10)
            ->withQueryString();

        $kantins = Kantin::query()->orderBy('nama_kantin')->get();

        return view('admin.jadwal-piket.index', compact('jadwalPiket', 'kantins', 'search', 'kantinId', 'status', 'dari', 'sampai'));
    }

    // Siapkan form untuk menambah data.
    public function create(): View
    {
        $kantins = Kantin::query()->orderBy('nama_kantin')->get();
        $pengelolas = PengelolaKantin::query()->with('kantin')->where('status', 'aktif')->orderBy('nama')->get();

        return view('admin.jadwal-piket.form', [
            'jadwalPiket' => new JadwalPiketKantin([
                'tanggal' => now()->toDateString(),
                'jam_mulai' => '06:30',
                'jam_selesai' => '14:30',
                'status' => 'terjadwal',
            ]),
            'kantins' => $kantins,
            'pengelolas' => $pengelolas,
            'isEdit' => false,
        ]);
    }

    // Simpan jadwal piket baru.
    public function store(JadwalPiketAdminRequest $request): RedirectResponse
    {
        JadwalPiketKantin::create($request->validated());

        return redirect()->route('admin.jadwal-piket.index')
            ->with('success', 'Jadwal piket berhasil ditambahkan.');
    }

    // Ambil data yang dipilih untuk form ubah.
    public function edit(JadwalPiketKantin $jadwalPiket): View
    {
        $kantins = Kantin::query()->orderBy('nama_kantin')->get();
        $pengelolas = PengelolaKantin::query()->with('kantin')->orderBy('nama')->get();

        return view('admin.jadwal-piket.form', [
            'jadwalPiket' => $jadwalPiket,
            'kantins' => $kantins,
            'pengelolas' => $pengelolas,
            'isEdit' => true,
        ]);
    }

    // Update data jadwal piket.
    public function update(JadwalPiketAdminRequest $request, JadwalPiketKantin $jadwalPiket): RedirectResponse
    {
        $jadwalPiket->update($request->validated());

        return redirect()->route('admin.jadwal-piket.index')
            ->with('success', 'Jadwal piket berhasil diperbarui.');
    }

    // Hapus jadwal piket.
    public function destroy(JadwalPiketKantin $jadwalPiket): RedirectResponse
    {
        $jadwalPiket->delete();

        return redirect()->route('admin.jadwal-piket.index')
            ->with('success', 'Jadwal piket berhasil dihapus.');
    }
}

