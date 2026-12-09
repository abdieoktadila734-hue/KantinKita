<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PengumumanRequest;
use App\Models\Kantin;
use App\Models\PengumumanKantin;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

// Mengelola pengumuman resmi kantin yang dibuat oleh admin.
class PengumumanController extends Controller
{
    // Menampilkan daftar pengumuman dengan filter kantin, status, dan pencarian.
    public function index(Request $request): View
    {
        $search = $request->string('q')->trim()->toString();
        $status = $request->string('status')->toString();
        $kantinId = $request->integer('kantin_id') ?: null;
        $sort = $request->string('sort')->toString();
        $dir = $request->string('dir')->toString();

        $pengumuman = PengumumanKantin::query()
            ->with(['kantin', 'admin'])
            ->search($search)
            ->filterStatus($status)
            ->when($kantinId, fn ($q) => $q->where('kantin_id', $kantinId))
            ->sortWithWhitelist($sort, $dir, [
                'judul' => 'judul',
                'tanggal_mulai' => 'tanggal_mulai',
                'status' => 'status',
                'created_at' => 'created_at',
            ], 'created_at', 'desc')
            ->paginate(10)
            ->withQueryString();

        $kantins = Kantin::query()->orderBy('nama_kantin')->get();

        return view('admin.pengumuman.index', compact('pengumuman', 'kantins', 'search', 'status', 'kantinId'));
    }

    public function create(): View
    {
        $kantins = Kantin::query()->orderBy('nama_kantin')->get();

        return view('admin.pengumuman.form', [
            'pengumuman' => new PengumumanKantin(['status' => 'terbit', 'tanggal_mulai' => now()->toDateString()]),
            'kantins' => $kantins,
            'isEdit' => false,
        ]);
    }

    // Menyimpan pengumuman baru sekaligus mencatat admin pembuatnya.
    public function store(PengumumanRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['admin_id'] = auth('admin')->id();

        PengumumanKantin::create($data);

        return redirect()->route('admin.pengumuman.index')
            ->with('success', 'Pengumuman kantin berhasil disimpan.');
    }

    public function edit(PengumumanKantin $pengumuman): View
    {
        $kantins = Kantin::query()->orderBy('nama_kantin')->get();

        return view('admin.pengumuman.form', [
            'pengumuman' => $pengumuman,
            'kantins' => $kantins,
            'isEdit' => true,
        ]);
    }

    // Memperbarui isi atau status pengumuman.
    public function update(PengumumanRequest $request, PengumumanKantin $pengumuman): RedirectResponse
    {
        $pengumuman->update($request->validated());

        return redirect()->route('admin.pengumuman.index')
            ->with('success', 'Pengumuman kantin berhasil diperbarui.');
    }

    // Menghapus pengumuman kantin.
    public function destroy(PengumumanKantin $pengumuman): RedirectResponse
    {
        $pengumuman->delete();

        return redirect()->route('admin.pengumuman.index')
            ->with('success', 'Pengumuman berhasil dihapus.');
    }
}

