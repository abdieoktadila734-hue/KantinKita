<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Kantin;
use App\Models\Menu;
use App\Models\Murid;
use App\Models\Pemasok;
use App\Models\PengelolaKantin;
use App\Models\SetoranPemasok;
use App\Models\TransaksiPenjualan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PageSmokeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_admin_pages_render(): void
    {
        $admin = Admin::query()->firstOrFail();
        $this->actingAs($admin, 'admin');

        $kantin = Kantin::query()->firstOrFail();
        $pemasok = Pemasok::query()->firstOrFail();
        $murid = Murid::query()->firstOrFail();
        $pengelola = PengelolaKantin::query()->firstOrFail();
        $kategori = \App\Models\KategoriMenu::query()->firstOrFail();
        $pengumuman = \App\Models\PengumumanKantin::query()->firstOrFail();
        $jadwal = \App\Models\JadwalPiketKantin::query()->firstOrFail();

        $routes = [
            route('admin.dashboard'),
            route('admin.laporan.transaksi'),
            route('admin.laporan.menu'),
            route('admin.laporan.bahan-baku'),
            route('admin.laporan.setoran-pemasok'),
            route('admin.admin.index'),
            route('admin.admin.create'),
            route('admin.admin.edit', $admin),
            route('admin.kantin.index'),
            route('admin.kantin.create'),
            route('admin.kantin.edit', $kantin),
            route('admin.pengelola-kantin.index'),
            route('admin.pengelola-kantin.create'),
            route('admin.pengelola-kantin.edit', $pengelola),
            route('admin.murid.index'),
            route('admin.murid.create'),
            route('admin.murid.edit', $murid),
            route('admin.pemasok.index'),
            route('admin.pemasok.create'),
            route('admin.pemasok.edit', $pemasok),
            route('admin.kategori-menu.index'),
            route('admin.kategori-menu.create'),
            route('admin.kategori-menu.edit', $kategori),
            route('admin.pengumuman.index'),
            route('admin.pengumuman.create'),
            route('admin.pengumuman.edit', $pengumuman),
            route('admin.jadwal-piket.index'),
            route('admin.jadwal-piket.create'),
            route('admin.jadwal-piket.edit', $jadwal),
        ];

        foreach ($routes as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_pengelola_pages_render(): void
    {
        $pengelola = PengelolaKantin::query()->firstOrFail();
        $this->actingAs($pengelola, 'pengelola');

        $menu = Menu::query()->where('kantin_id', $pengelola->kantin_id)->firstOrFail();
        $bahan = \App\Models\BahanBaku::query()->where('kantin_id', $pengelola->kantin_id)->firstOrFail();
        $jadwal = \App\Models\JadwalPiketKantin::query()->where('pengelola_kantin_id', $pengelola->id)->firstOrFail();
        $transaksi = TransaksiPenjualan::query()->where('kantin_id', $pengelola->kantin_id)->firstOrFail();
        $setoran = SetoranPemasok::query()->where('kantin_id', $pengelola->kantin_id)->firstOrFail();

        $routes = [
            route('pengelola.dashboard'),
            route('pengelola.kasir.index'),
            route('pengelola.menu.index'),
            route('pengelola.menu.create'),
            route('pengelola.menu.edit', $menu),
            route('pengelola.bahan-baku.index'),
            route('pengelola.bahan-baku.create'),
            route('pengelola.bahan-baku.edit', $bahan),
            route('pengelola.bahan-baku.log', $bahan),
            route('pengelola.jadwal-piket.index'),
            route('pengelola.jadwal-piket.create'),
            route('pengelola.jadwal-piket.edit', $jadwal),
            route('pengelola.transaksi.index'),
            route('pengelola.transaksi.show', $transaksi),
            route('pengelola.transaksi.struk', $transaksi),
            route('pengelola.verifikasi.index'),
            route('pengelola.verifikasi.show', $transaksi->kode_transaksi),
            route('pengelola.setoran-pemasok.index'),
            route('pengelola.setoran-pemasok.create'),
        ];

        foreach ($routes as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_murid_pages_render(): void
    {
        $murid = Murid::query()->firstOrFail();
        $this->actingAs($murid, 'murid');

        foreach ([
            route('murid.katalog'),
            route('murid.katalog.stok'),
            route('murid.favorit.index'),
            route('murid.pengumuman.index'),
        ] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_exports_render(): void
    {
        $admin = Admin::query()->firstOrFail();
        $this->actingAs($admin, 'admin');

        foreach ([
            'admin.laporan.transaksi.export' => 'transaksi',
            'admin.laporan.menu.export' => 'menu',
            'admin.laporan.bahan-baku.export' => 'bahan-baku',
            'admin.laporan.setoran-pemasok.export' => 'setoran-pemasok',
        ] as $route => $suffix) {
            $this->get(route($route, ['format' => 'excel']))->assertOk();
            $this->get(route($route, ['format' => 'pdf']))->assertOk();
        }
    }
}
