<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BahanBaku;
use App\Models\Kantin;
use App\Models\KategoriMenu;
use App\Models\Menu;
use App\Models\Pemasok;
use App\Models\SetoranPemasok;
use App\Models\TransaksiPenjualan;
use Illuminate\Http\Request;
use Illuminate\View\View;

// Nampilin laporan transaksi, menu, bahan baku, dan setoran pemasok pakai filter.
class LaporanController extends Controller
{
    // Nampilin laporan transaksi penjualan plus total omzet yang udah selesai.
    public function transaksi(Request $request): View
    {
        $search = $request->string('q')->trim()->toString();
        $kantinId = $request->integer('kantin_id') ?: null;
        $status = $request->string('status')->toString();
        $metode = $request->string('metode')->toString();
        $dari = $request->string('dari')->toString();
        $sampai = $request->string('sampai')->toString();
        $sort = $request->string('sort')->toString();
        $dir = $request->string('dir')->toString();

        $base = TransaksiPenjualan::query()
            ->milikKantin($kantinId)
            ->search($search)
            ->filterStatus($status)
            ->filterMetode($metode)
            ->filterTanggal($dari ?: null, $sampai ?: null);

        $totalOmzet = (float) (clone $base)->where('status', 'selesai')->sum('total_harga');

        $transaksi = $base
            ->with(['kantin', 'murid', 'pengelolaKantin', 'detailPenjualan.menu'])
            ->sortWithWhitelist($sort, $dir, [
                'kode_transaksi' => 'kode_transaksi',
                'tanggal_transaksi' => 'tanggal_transaksi',
                'total_harga' => 'total_harga',
                'status' => 'status',
            ], 'tanggal_transaksi', 'desc')
            ->paginate(12)
            ->withQueryString();

        $kantins = Kantin::query()->orderBy('nama_kantin')->get();

        return view('admin.laporan.transaksi', compact(
            'transaksi',
            'kantins',
            'totalOmzet',
            'search',
            'kantinId',
            'status',
            'metode',
            'dari',
            'sampai'
        ));
    }

    // Nampilin laporan daftar menu, bisa filter kantin, kategori, dan status stoknya.
    public function menu(Request $request): View
    {
        $search = $request->string('q')->trim()->toString();
        $kantinId = $request->integer('kantin_id') ?: null;
        $kategoriId = $request->integer('kategori_id') ?: null;
        $status = $request->string('status')->toString();
        $sort = $request->string('sort')->toString();
        $dir = $request->string('dir')->toString();

        $menus = Menu::query()
            ->with(['kantin', 'kategoriMenu'])
            ->milikKantin($kantinId)
            ->filterKategori($kategoriId)
            ->filterTersedia($status)
            ->search($search)
            ->sortWithWhitelist($sort, $dir, [
                'nama_menu' => 'nama_menu',
                'harga' => 'harga',
                'stok' => 'stok',
            ], 'nama_menu', 'asc')
            ->paginate(12)
            ->withQueryString();

        $kantins = Kantin::query()->orderBy('nama_kantin')->get();
        $kategoris = KategoriMenu::query()->orderBy('nama_kategori')->get();

        return view('admin.laporan.menu', compact('menus', 'kantins', 'kategoris', 'search', 'kantinId', 'kategoriId', 'status'));
    }

    // Nampilin laporan stok bahan baku, termasuk filter buat stok yang hampir habis.
    public function bahanBaku(Request $request): View
    {
        $search = $request->string('q')->trim()->toString();
        $kantinId = $request->integer('kantin_id') ?: null;
        $pemasokId = $request->integer('pemasok_id') ?: null;
        $hampirHabis = $request->boolean('hampir_habis');
        $sort = $request->string('sort')->toString();
        $dir = $request->string('dir')->toString();

        $bahanBaku = BahanBaku::query()
            ->with(['kantin', 'pemasok'])
            ->milikKantin($kantinId)
            ->filterPemasok($pemasokId)
            ->when($hampirHabis, fn ($q) => $q->hampirHabis())
            ->search($search)
            ->sortWithWhitelist($sort, $dir, [
                'nama_bahan' => 'nama_bahan',
                'stok' => 'stok',
                'stok_minimum' => 'stok_minimum',
                'harga_satuan' => 'harga_satuan',
            ], 'nama_bahan', 'asc')
            ->paginate(12)
            ->withQueryString();

        $kantins = Kantin::query()->orderBy('nama_kantin')->get();
        $pemasoks = Pemasok::query()->orderBy('nama_pemasok')->get();

        return view('admin.laporan.bahan-baku', compact('bahanBaku', 'kantins', 'pemasoks', 'search', 'kantinId', 'pemasokId', 'hampirHabis'));
    }

    // Nampilin laporan setoran pemasok sama total nominalnya.
    public function setoranPemasok(Request $request): View
    {
        $search = $request->string('q')->trim()->toString();
        $kantinId = $request->integer('kantin_id') ?: null;
        $pemasokId = $request->integer('pemasok_id') ?: null;
        $status = $request->string('status')->toString();
        $dari = $request->string('dari')->toString();
        $sampai = $request->string('sampai')->toString();
        $sort = $request->string('sort')->toString();
        $dir = $request->string('dir')->toString();

        $base = SetoranPemasok::query()
            ->milikKantin($kantinId)
            ->filterPemasok($pemasokId)
            ->filterStatus($status)
            ->filterTanggal($dari ?: null, $sampai ?: null)
            ->search($search);

        $totalNominal = (float) (clone $base)->sum('total_harga');

        $setoran = $base
            ->with(['kantin', 'pemasok', 'bahanBaku'])
            ->sortWithWhitelist($sort, $dir, [
                'kode_setoran' => 'kode_setoran',
                'tanggal_setor' => 'tanggal_setor',
                'total_harga' => 'total_harga',
                'status_pembayaran' => 'status_pembayaran',
            ], 'tanggal_setor', 'desc')
            ->paginate(12)
            ->withQueryString();

        $kantins = Kantin::query()->orderBy('nama_kantin')->get();
        $pemasoks = Pemasok::query()->orderBy('nama_pemasok')->get();

        return view('admin.laporan.setoran-pemasok', compact(
            'setoran',
            'kantins',
            'pemasoks',
            'totalNominal',
            'search',
            'kantinId',
            'pemasokId',
            'status',
            'dari',
            'sampai'
        ));
    }
}

