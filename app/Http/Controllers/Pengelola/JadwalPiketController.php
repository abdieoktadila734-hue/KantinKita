<?php

namespace App\Http\Controllers\Pengelola;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pengelola\JadwalPiketRequest;
use App\Models\JadwalPiketKantin;
use App\Models\PengelolaKantin;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

// Mengelola jadwal piket staf pengelola di masing-masing kantin.
class JadwalPiketController extends Controller
{
    // Menampilkan daftar jadwal piket kantin pengelola dengan filter status dan rentang tanggal.
    public function index(Request $request): View
    {
        /** @var PengelolaKantin $pengelola */
        $pengelola = auth('pengelola')->user();

        $search = $request->string('q')->trim()->toString();
        $status = $request->string('status')->toString();
        $dari = $request->string('dari')->toString();
        $sampai = $request->string('sampai')->toString();
        $sort = $request->string('sort')->toString();
        $dir = $request->string('dir')->toString();

        $jadwalPiket = JadwalPiketKantin::query()
            ->with(['pengelolaKantin'])
            ->milikKantin($pengelola->kantin_id)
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

        return view('pengelola.jadwal-piket.index', compact(
            'jadwalPiket',
            'search',
            'status',
            'dari',
            'sampai'
        ));
    }

    // Menampilkan form tambah jadwal piket dengan daftar staf aktif di kantin pengelola.
    public function create(): View
    {
        /** @var PengelolaKantin $pengelola */
        $pengelola = auth('pengelola')->user();
        $staf = PengelolaKantin::query()
            ->where('kantin_id', $pengelola->kantin_id)
            ->where('status', 'aktif')
            ->orderBy('nama')
            ->get();

        return view('pengelola.jadwal-piket.form', [
            'jadwalPiket' => new JadwalPiketKantin([
                'tanggal' => now()->toDateString(),
                'jam_mulai' => '06:30',
                'jam_selesai' => '14:30',
                'status' => 'terjadwal',
            ]),
            'staf' => $staf,
            'isEdit' => false,
        ]);
    }

    // Menyimpan jadwal piket baru yang otomatis terikat ke kantin pengelola.
    public function store(JadwalPiketRequest $request): RedirectResponse
    {
        /** @var PengelolaKantin $pengelola */
        $pengelola = auth('pengelola')->user();
        $data = $request->validated();
        $data['kantin_id'] = $pengelola->kantin_id;

        JadwalPiketKantin::create($data);

        return redirect()->route('pengelola.jadwal-piket.index')
            ->with('success', 'Jadwal piket kantin berhasil ditambahkan.');
    }

    // Menampilkan form edit jadwal piket setelah otorisasi kepemilikan kantin.
    public function edit(JadwalPiketKantin $jadwalPiket): View
    {
        Gate::authorize('update', $jadwalPiket);

        /** @var PengelolaKantin $pengelola */
        $pengelola = auth('pengelola')->user();
        $staf = PengelolaKantin::query()
            ->where('kantin_id', $pengelola->kantin_id)
            ->orderBy('nama')
            ->get();

        return view('pengelola.jadwal-piket.form', [
            'jadwalPiket' => $jadwalPiket,
            'staf' => $staf,
            'isEdit' => true,
        ]);
    }

    // Memperbarui data jadwal piket yang sudah terotorisasi.
    public function update(JadwalPiketRequest $request, JadwalPiketKantin $jadwalPiket): RedirectResponse
    {
        Gate::authorize('update', $jadwalPiket);
        $jadwalPiket->update($request->validated());

        return redirect()->route('pengelola.jadwal-piket.index')
            ->with('success', 'Jadwal piket kantin berhasil diperbarui.');
    }

    // Menghapus jadwal piket setelah memastikan otorisasi kantin.
    public function destroy(JadwalPiketKantin $jadwalPiket): RedirectResponse
    {
        Gate::authorize('delete', $jadwalPiket);
        $jadwalPiket->delete();

        return redirect()->route('pengelola.jadwal-piket.index')
            ->with('success', 'Jadwal piket berhasil dihapus.');
    }
}

