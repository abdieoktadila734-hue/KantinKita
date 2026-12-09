<?php

namespace App\Http\Controllers\Murid;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Murid;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

// Controller buat ngatur daftar menu favorit murid.
class FavoritController extends Controller
{
    // Tampilkan menu favorit milik murid yang lagi login.
    public function index(Request $request): View
    {
        /** @var Murid $murid */
        $murid = auth('murid')->user();
        $search = $request->string('q')->trim()->toString();

        $menus = $murid->menuFavorit()
            ->with(['kantin', 'kategoriMenu'])
            ->search($search)
            ->orderByPivot('created_at', 'desc')
            ->paginate(12)
            ->withQueryString();

        return view('murid.favorit', compact('murid', 'menus', 'search'));
    }

    // Tambah atau hapus menu dari daftar favorit (bisa AJAX atau redirect biasa).
    public function toggle(Menu $menu, Request $request): JsonResponse|RedirectResponse
    {
        /** @var Murid $murid */
        $murid = auth('murid')->user();

        $exists = $murid->menuFavorit()->where('menu_id', $menu->id)->exists();

        if ($exists) {
            $murid->menuFavorit()->detach($menu->id);
            $favorited = false;
            $message = "{$menu->nama_menu} dihapus dari daftar favorit.";
        } else {
            $murid->menuFavorit()->attach($menu->id);
            $favorited = true;
            $message = "{$menu->nama_menu} disimpan ke daftar favorit.";
        }

        if ($request->expectsJson()) {
            return response()->json([
                'favorited' => $favorited,
                'message' => $message,
            ]);
        }

        return back()->with('success', $message);
    }
}

