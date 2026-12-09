<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\KategoriMenuRequest;
use App\Models\KategoriMenu;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

// Mengelola master data kategori menu kantin.
class KategoriMenuController extends Controller
{
    // Menampilkan daftar kategori menu beserta jumlah menu di tiap kategori.
    public function index(Request $request): View
    {
        $search = $request->string('q')->trim()->toString();
        $sort = $request->string('sort')->toString();
        $dir = $request->string('dir')->toString();

        $kategoris = KategoriMenu::query()
            ->withCount('menu')
            ->search($search)
            ->sortWithWhitelist($sort, $dir, [
                'nama_kategori' => 'nama_kategori',
                'created_at' => 'created_at',
            ], 'nama_kategori', 'asc')
            ->paginate(10)
            ->withQueryString();

        return view('admin.kategori-menu.index', compact('kategoris', 'search'));
    }

    public function create(): View
    {
        return view('admin.kategori-menu.form', ['kategori' => new KategoriMenu(), 'isEdit' => false]);
    }

    // Menyimpan kategori menu baru.
    public function store(KategoriMenuRequest $request): RedirectResponse
    {
        $kategori = KategoriMenu::create($request->validated());

        return redirect()->route('admin.kategori-menu.index')
            ->with('success', "Kategori \"{$kategori->nama_kategori}\" berhasil ditambahkan.");
    }

    public function edit(KategoriMenu $kategoriMenu): View
    {
        return view('admin.kategori-menu.form', ['kategori' => $kategoriMenu, 'isEdit' => true]);
    }

    // Memperbarui data kategori menu.
    public function update(KategoriMenuRequest $request, KategoriMenu $kategoriMenu): RedirectResponse
    {
        $kategoriMenu->update($request->validated());

        return redirect()->route('admin.kategori-menu.index')
            ->with('success', "Kategori \"{$kategoriMenu->nama_kategori}\" berhasil diperbarui.");
    }

    // Menghapus kategori menu jika tidak lagi dipakai oleh menu mana pun.
    public function destroy(KategoriMenu $kategoriMenu): RedirectResponse
    {
        // Cegah penghapusan jika kategori masih digunakan oleh daftar menu.
        if ($kategoriMenu->menu()->exists()) {
            return back()->with('error', "Kategori \"{$kategoriMenu->nama_kategori}\" tidak dapat dihapus karena masih digunakan oleh daftar menu.");
        }

        $nama = $kategoriMenu->nama_kategori;
        $kategoriMenu->delete();

        return redirect()->route('admin.kategori-menu.index')
            ->with('success', "Kategori \"{$nama}\" berhasil dihapus.");
    }
}

