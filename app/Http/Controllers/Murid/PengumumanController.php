<?php

namespace App\Http\Controllers\Murid;

use App\Http\Controllers\Controller;
use App\Models\Kantin;
use App\Models\PengumumanKantin;
use Illuminate\Http\Request;
use Illuminate\View\View;

// Menampilkan pengumuman kantin yang sedang aktif untuk murid.
class PengumumanController extends Controller
{
    // Mengambil pengumuman aktif berdasarkan pencarian dan filter kantin (termasuk pengumuman umum).
    public function index(Request $request): View
    {
        $search = $request->string('q')->trim()->toString();
        $kantinId = $request->integer('kantin_id') ?: null;

        $pengumuman = PengumumanKantin::query()
            ->aktif()
            ->with(['kantin', 'admin'])
            ->search($search)
            ->when($kantinId, fn ($q) => $q->where(fn ($sq) => $sq->where('kantin_id', $kantinId)->orWhereNull('kantin_id')))
            ->orderByDesc('tanggal_mulai')
            ->orderByDesc('created_at')
            ->paginate(9)
            ->withQueryString();

        $kantins = Kantin::query()->orderBy('nama_kantin')->get();

        return view('murid.pengumuman', compact('pengumuman', 'kantins', 'search', 'kantinId'));
    }
}

