<?php

namespace App\Http\Controllers\Pengelola;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pengelola\MenuRequest;
use App\Models\KategoriMenu;
use App\Models\DetailRekapStokHarian;
use App\Models\Menu;
use App\Models\Pemasok;
use App\Models\PengelolaKantin;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

// Ngatur CRUD menu kantin sambil jaga supaya rekap stok dan riwayat transaksi tetap aman.
class MenuController extends Controller
{
    // Tampilkan daftar menu kantin ini lengkap dengan filter kategori dan status stok.
    public function index(Request $request): View
    {
        /** @var PengelolaKantin $pengelola */
        $pengelola = auth('pengelola')->user();

        $search = $request->string('q')->trim()->toString();
        $kategoriId = $request->integer('kategori_id') ?: null;
        $status = $request->string('status')->toString();
        $sort = $request->string('sort')->toString();
        $dir = $request->string('dir')->toString();

        $menus = Menu::query()
            ->with(['kategoriMenu', 'pemasok'])
            ->milikKantin($pengelola->kantin_id)
            ->search($search)
            ->filterKategori($kategoriId)
            ->filterTersedia($status)
            ->sortWithWhitelist($sort, $dir, [
                'nama_menu' => 'nama_menu',
                'harga' => 'harga',
                'stok' => 'stok',
                'tersedia' => 'tersedia',
                'created_at' => 'created_at',
            ], 'created_at', 'desc')
            ->paginate(10)
            ->withQueryString();

        $kategoris = KategoriMenu::query()->orderBy('nama_kategori')->get();

        return view('pengelola.menu.index', compact('menus', 'kategoris', 'search', 'kategoriId', 'status'));
    }

    // Buka form tambah menu dengan pilihan pemasok aktif yang sudah punya setelan bagi hasil sekolah.
    public function create(): View
    {
        $kategoris = KategoriMenu::query()->orderBy('nama_kategori')->get();
        $pemasoks = Pemasok::query()->where('status', 'aktif')->whereNotNull('persentase_sekolah')->orderBy('nama_pemasok')->get();

        return view('pengelola.menu.form', [
            'menu' => new Menu(['tersedia' => true, 'stok' => 10]),
            'kategoris' => $kategoris,
            'pemasoks' => $pemasoks,
            'isEdit' => false,
        ]);
    }

    // Simpan menu baru setelah dipastikan rekap stok hari ini lagi tidak terkunci.
    public function store(MenuRequest $request): RedirectResponse
    {
        /** @var PengelolaKantin $pengelola */
        $pengelola = auth('pengelola')->user();
        // Tahan dulu tambah menu kalau rekap stok Kantin Utama belum beres biar hitungannya nggak meleset.
        if ($this->rekapHariIniBelumSelesai($pengelola)) {
            return back()->withInput()->with('error', 'Selesaikan hitungan stok setelah istirahat kedua sebelum menambah menu, agar uang penjualan hari ini tetap akurat.');
        }

        $data = $request->validated();
        if (! empty($data['pemasok_id']) && ! Pemasok::query()
            ->whereKey($data['pemasok_id'])
            ->where('status', 'aktif')
            ->whereNotNull('persentase_sekolah')
            ->exists()) {
            return back()->withInput()->with('error', 'Pilih pemasok aktif yang persentase bagian sekolahnya sudah diatur oleh admin.');
        }

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('menu-fotos', 'public');
        }

        Menu::create([
            'kantin_id' => $pengelola->kantin_id,
            'kategori_menu_id' => $data['kategori_menu_id'],
            'pemasok_id' => $data['pemasok_id'] ?? null,
            'nama_menu' => $data['nama_menu'],
            'deskripsi' => $data['deskripsi'] ?? null,
            'harga' => $data['harga'],
            'stok' => $data['stok'],
            'tersedia' => $request->boolean('tersedia'),
            'foto' => $fotoPath,
        ]);

        return redirect()->route('pengelola.menu.index')
            ->with('success', "Menu \"{$data['nama_menu']}\" berhasil ditambahkan.");
    }

    // Buka form edit menu (yang sudah dicek izinnya), pemasok lama tetap dibawa kalau masih kepasang.
    public function edit(Menu $menu): View
    {
        Gate::authorize('update', $menu);
        $kategoris = KategoriMenu::query()->orderBy('nama_kategori')->get();
        $pemasoks = Pemasok::query()
            ->where(function ($query) use ($menu): void {
                $query->where('status', 'aktif')->whereNotNull('persentase_sekolah')
                    ->when($menu->pemasok_id, fn ($nested) => $nested->orWhereKey($menu->pemasok_id));
            })
            ->orderBy('nama_pemasok')
            ->get();

        return view('pengelola.menu.form', [
            'menu' => $menu,
            'kategoris' => $kategoris,
            'pemasoks' => $pemasoks,
            'isEdit' => true,
        ]);
    }

    // Update data menu, tapi kunci harga, stok, dan pemasok kalau rekap harian lagi jalan.
    public function update(MenuRequest $request, Menu $menu): RedirectResponse
    {
        Gate::authorize('update', $menu);
        $data = $request->validated();

        if (! empty($data['pemasok_id'])
            && (int) $data['pemasok_id'] !== (int) ($menu->pemasok_id ?? 0)
            && ! Pemasok::query()->whereKey($data['pemasok_id'])->where('status', 'aktif')->whereNotNull('persentase_sekolah')->exists()) {
            return back()->withInput()->with('error', 'Pilih pemasok aktif yang persentase bagian sekolahnya sudah diatur oleh admin.');
        }

        /** @var PengelolaKantin $pengelola */
        $pengelola = auth('pengelola')->user();
        if ($this->rekapHariIniBelumSelesai($pengelola)
            && ((float) $data['harga'] !== (float) $menu->harga
                || (int) $data['stok'] !== (int) $menu->stok
                || (int) ($data['pemasok_id'] ?? 0) !== (int) ($menu->pemasok_id ?? 0))) {
            return back()->withInput()->with('error', 'Harga, stok, dan pemasok dikunci selama rekap harian berjalan. Selesaikan hitungan setelah istirahat kedua terlebih dahulu.');
        }

        $fotoPath = $menu->foto;
        if ($request->hasFile('foto')) {
            if ($menu->foto && Storage::disk('public')->exists($menu->foto)) {
                Storage::disk('public')->delete($menu->foto);
            }
            $fotoPath = $request->file('foto')->store('menu-fotos', 'public');
        }

        $menu->update([
            'kategori_menu_id' => $data['kategori_menu_id'],
            'pemasok_id' => $data['pemasok_id'] ?? null,
            'nama_menu' => $data['nama_menu'],
            'deskripsi' => $data['deskripsi'] ?? null,
            'harga' => $data['harga'],
            'stok' => $data['stok'],
            'tersedia' => $request->boolean('tersedia'),
            'foto' => $fotoPath,
        ]);

        return redirect()->route('pengelola.menu.index')
            ->with('success', "Menu \"{$menu->nama_menu}\" berhasil diperbarui.");
    }

    // Hapus menu cuma boleh kalau belum pernah masuk transaksi atau rekap stok biar riwayatnya aman.
    public function destroy(Menu $menu): RedirectResponse
    {
        Gate::authorize('delete', $menu);

        if ($menu->detailPenjualan()->exists()) {
            return back()->with('error', "Menu \"{$menu->nama_menu}\" tidak dapat dihapus karena sudah tercatat pada riwayat transaksi. Nonaktifkan status tersedia sebagai gantinya.");
        }

        if (DetailRekapStokHarian::query()->where('menu_id', $menu->id)->exists()) {
            return back()->with('error', "Menu \"{$menu->nama_menu}\" sudah tercatat pada rekap stok. Nonaktifkan status tersedia sebagai gantinya agar riwayat tetap utuh.");
        }

        if ($menu->foto && Storage::disk('public')->exists($menu->foto)) {
            Storage::disk('public')->delete($menu->foto);
        }

        $nama = $menu->nama_menu;
        $menu->delete();

        return redirect()->route('pengelola.menu.index')
            ->with('success', "Menu \"{$nama}\" berhasil dihapus.");
    }

    // Cek apakah Kantin Utama punya rekap stok hari ini yang belum beres.
    protected function rekapHariIniBelumSelesai(PengelolaKantin $pengelola): bool
    {
        return $pengelola->kantin?->nama_kantin === 'Kantin Utama'
            && \App\Models\RekapStokHarian::query()
                ->where('kantin_id', $pengelola->kantin_id)
                ->whereDate('tanggal', now('Asia/Jakarta')->toDateString())
                ->where('status', '!=', 'selesai')
                ->exists();
    }
}

