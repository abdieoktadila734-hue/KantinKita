<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PemasokRequest;
use App\Models\Pemasok;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PemasokController extends Controller
{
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

    public function create(): View
    {
        return view('admin.pemasok.form', ['pemasok' => new Pemasok(['status' => 'aktif']), 'isEdit' => false]);
    }

    public function store(PemasokRequest $request): RedirectResponse
    {
        $pemasok = Pemasok::create($request->validated());

        return redirect()->route('admin.pemasok.index')
            ->with('success', "Pemasok {$pemasok->nama_pemasok} berhasil ditambahkan.");
    }

    public function edit(Pemasok $pemasok): View
    {
        return view('admin.pemasok.form', ['pemasok' => $pemasok, 'isEdit' => true]);
    }

    public function update(PemasokRequest $request, Pemasok $pemasok): RedirectResponse
    {
        $pemasok->update($request->validated());

        return redirect()->route('admin.pemasok.index')
            ->with('success', "Pemasok {$pemasok->nama_pemasok} berhasil diperbarui.");
    }

    public function destroy(Pemasok $pemasok): RedirectResponse
    {
        if ($pemasok->setoranPemasok()->exists() || $pemasok->bahanBaku()->exists() || $pemasok->menu()->exists() || $pemasok->pembayaranPemasok()->exists()) {
            return back()->with('error', "Pemasok \"{$pemasok->nama_pemasok}\" tidak dapat dihapus karena masih terhubung dengan bahan baku, menu titipan, atau setoran.");
        }

        $nama = $pemasok->nama_pemasok;
        $pemasok->delete();

        return redirect()->route('admin.pemasok.index')
            ->with('success', "Pemasok {$nama} berhasil dihapus.");
    }
}

