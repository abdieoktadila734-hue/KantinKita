<?php

namespace App\Http\Controllers\Murid;

use App\Http\Controllers\Controller;
use App\Models\Kantin;
use App\Models\KategoriMenu;
use App\Models\Menu;
use App\Models\Murid;
use App\Models\PengumumanKantin;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

// Menangani tampilan katalog menu dan pembaruan stok real-time untuk murid.
class KatalogController extends Controller
{
    // Menampilkan daftar menu dengan filter kantin, kategori, ketersediaan, dan pengumuman aktif.
    public function index(Request $request): View
    {
        /** @var Murid $murid */
        $murid = auth('murid')->user();

        $search = $request->string('q')->trim()->toString();
        $kantinId = $request->integer('kantin_id') ?: null;
        $kategoriId = $request->integer('kategori_id') ?: null;
        $ketersediaan = $request->string('ketersediaan')->toString();
        $sort = $request->string('sort')->toString();

        $menusQuery = Menu::query()
            ->with(['kantin', 'kategoriMenu'])
            ->search($search)
            ->milikKantin($kantinId)
            ->filterKategori($kategoriId)
            ->when($ketersediaan === 'tersedia', fn ($q) => $q->filterTersedia('tersedia'));

        // Prioritaskan menu yang masih tersedia dan memiliki stok di urutan atas.
        match ($sort) {
            'nama' => $menusQuery->orderBy('nama_menu'),
            'harga_asc', 'termurah' => $menusQuery->orderBy('harga'),
            'harga_desc', 'termahal' => $menusQuery->orderByDesc('harga'),
            'stok_desc', 'stok_terbanyak' => $menusQuery->orderByDesc('stok')->orderBy('nama_menu'),
            'stok_asc', 'stok_tersedikit' => $menusQuery->orderBy('stok')->orderBy('nama_menu'),
            default => $menusQuery
                ->orderByRaw('CASE WHEN tersedia = 1 AND stok > 0 THEN 0 ELSE 1 END')
                ->orderBy('nama_menu'),
        };

        $menus = $menusQuery->paginate(12)->withQueryString();
        $kantins = Kantin::query()->orderBy('nama_kantin')->get();
        $kategoris = KategoriMenu::query()->orderBy('nama_kategori')->get();
        $pengumuman = PengumumanKantin::query()
            ->aktif()
            ->with('kantin')
            ->orderByDesc('tanggal_mulai')
            ->orderByDesc('created_at')
            ->take(3)
            ->get();

        $favoritIds = $murid->menuFavorit()->pluck('menu.id')->all();

        return view('murid.katalog', compact(
            'murid',
            'menus',
            'kantins',
            'kategoris',
            'pengumuman',
            'favoritIds',
            'search',
            'kantinId',
            'kategoriId',
            'ketersediaan',
            'sort'
        ));
    }

    /**
     * Data stok ringan untuk polling papan menu murid.
     */
    public function stok(): JsonResponse
    {
        $menus = Menu::query()
            ->get(['id', 'stok', 'tersedia'])
            ->mapWithKeys(fn (Menu $menu): array => [
                $menu->id => [
                    'stok' => (int) $menu->stok,
                    'tersedia' => (bool) $menu->tersedia,
                ],
            ]);

        $kantins = Kantin::query()
            ->get(['id', 'status', 'jam_buka', 'jam_tutup'])
            ->mapWithKeys(function (Kantin $kantin): array {
                $status = $kantin->status_operasional;

                return [
                    $kantin->id => [
                        'open' => (bool) $status['open'],
                        'label' => $status['label'],
                        'key' => $status['key'],
                    ],
                ];
            });

        // Matikan cache browser agar polling stok selalu menerima data terbaru.
        return response()
            ->json([
                'updated_at' => now()->toIso8601String(),
                'menus' => $menus,
                'kantins' => $kantins,
            ])
            ->header('Cache-Control', 'no-store, max-age=0');
    }
}
