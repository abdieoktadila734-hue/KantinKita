<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\KategoriMenuRequest;
use App\Models\KategoriMenu;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

// Ngatur master data kategori menu kantin.
class KategoriMenuController extends Controller
{
    // Nampilin daftar kategori menu sama jumlah menu di masing-masing kategori.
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

    // Siapkan form untuk menambah data.
    public function create(): View
    {
        return view('admin.kategori-menu.form', ['kategori' => new KategoriMenu(), 'isEdit' => false]);
    }

    // Simpan kategori menu baru.
    public function store(KategoriMenuRequest $request): RedirectResponse
    {
        $kategori = KategoriMenu::create($request->validated());

        return redirect()->route('admin.kategori-menu.index')
            ->with('success', "Kategori \"{$kategori->nama_kategori}\" berhasil ditambahkan.");
    }

    // Ambil data yang dipilih untuk form ubah.
    public function edit(KategoriMenu $kategoriMenu): View
    {
        return view('admin.kategori-menu.form', ['kategori' => $kategoriMenu, 'isEdit' => true]);
    }

    // Update data kategori menu.
    public function update(KategoriMenuRequest $request, KategoriMenu $kategoriMenu): RedirectResponse
    {
        $kategoriMenu->update($request->validated());

        return redirect()->route('admin.kategori-menu.index')
            ->with('success', "Kategori \"{$kategoriMenu->nama_kategori}\" berhasil diperbarui.");
    }

    // Hapus kategori menu kalau udah nggak dipakai di menu mana pun.
    public function destroy(KategoriMenu $kategoriMenu): RedirectResponse
    {
        // Jangan hapus kalau kategorinya masih dipakai di daftar menu.
        if ($kategoriMenu->menu()->exists()) {
            return back()->with('error', "Kategori \"{$kategoriMenu->nama_kategori}\" tidak dapat dihapus karena masih digunakan oleh daftar menu.");
        }

        $nama = $kategoriMenu->nama_kategori;
        $kategoriMenu->delete();

        return redirect()->route('admin.kategori-menu.index')
            ->with('success', "Kategori \"{$nama}\" berhasil dihapus.");
    }
}

