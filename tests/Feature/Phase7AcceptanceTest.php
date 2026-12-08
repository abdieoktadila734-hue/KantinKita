<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\BahanBaku;
use App\Models\DetailPenjualan;
use App\Models\Kantin;
use App\Models\KategoriMenu;
use App\Models\LogBahanBaku;
use App\Models\Menu;
use App\Models\Murid;
use App\Models\Pemasok;
use App\Models\PengelolaKantin;
use App\Models\SetoranPemasok;
use App\Models\TransaksiPenjualan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Tests\TestCase;

class Phase7AcceptanceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    /* ---------------------------------------------------------------------
     | Autentikasi & otorisasi lintas peran
     * -------------------------------------------------------------------- */

    public function test_each_role_can_login_and_is_redirected_to_its_dashboard(): void
    {
        $this->post(route('login.submit'), [
            'role' => 'admin',
            'identifier' => 'admin@kantinkita.sch.id',
            'password' => 'password123',
        ])->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticated('admin');

        $this->post(route('logout'));

        $this->post(route('login.submit'), [
            'role' => 'pengelola',
            'identifier' => 'pengelola1@kantinkita.sch.id',
            'password' => 'password123',
        ])->assertRedirect(route('pengelola.dashboard'));
        $this->assertAuthenticated('pengelola');

        $this->post(route('logout'));

        $this->post(route('login.submit'), [
            'role' => 'murid',
            'identifier' => '2026001',
            'password' => 'password123',
        ])->assertRedirect(route('murid.katalog'));
        $this->assertAuthenticated('murid');

        $this->assertGuest('admin');
        $this->assertGuest('pengelola');
    }

    public function test_invalid_credentials_are_rejected(): void
    {
        $this->from(route('login'))->post(route('login.submit'), [
            'role' => 'murid',
            'identifier' => '2026001',
            'password' => 'kata-sandi-salah',
        ])->assertRedirect(route('login'))
            ->assertSessionHasErrors('identifier');

        $this->assertGuest('murid');
    }

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $this->get(route('pengelola.dashboard'))->assertRedirect(route('login'));
        $this->get(route('murid.katalog'))->assertRedirect(route('login'));
    }

    public function test_cross_role_access_is_forbidden(): void
    {
        $admin = Admin::query()->firstOrFail();
        $pengelola = PengelolaKantin::query()->firstOrFail();
        $murid = Murid::query()->firstOrFail();

        $this->actingAs($admin, 'admin');
        $this->get(route('pengelola.dashboard'))->assertForbidden();
        $this->get(route('murid.katalog'))->assertForbidden();
        $this->get(route('pengelola.kasir.index'))->assertForbidden();

        Auth::guard('admin')->logout();

        $this->actingAs($pengelola, 'pengelola');
        $this->get(route('admin.dashboard'))->assertForbidden();
        $this->get(route('murid.katalog'))->assertForbidden();

        Auth::guard('pengelola')->logout();

        $this->actingAs($murid, 'murid');
        $this->get(route('admin.dashboard'))->assertForbidden();
        $this->get(route('pengelola.dashboard'))->assertForbidden();
    }

    /* ---------------------------------------------------------------------
     | Kasir tunai: penjualan, rollback, pembatalan
     * -------------------------------------------------------------------- */

    public function test_cashier_sale_creates_cash_transaction_and_deducts_stock(): void
    {
        $pengelola = PengelolaKantin::query()->orderBy('id')->firstOrFail();
        $menu = Menu::query()
            ->where('kantin_id', $pengelola->kantin_id)
            ->where('stok', '>=', 5)
            ->firstOrFail();

        $stokAwal = (int) $menu->stok;
        $jumlah = 2;
        $transaksiAwal = TransaksiPenjualan::count();
        $detailAwal = DetailPenjualan::count();

        $this->actingAs($pengelola, 'pengelola')
            ->post(route('pengelola.kasir.store'), [
                'catatan' => 'Uji kasir tunai',
                'items' => [
                    ['menu_id' => $menu->id, 'jumlah' => $jumlah],
                ],
            ])
            ->assertRedirect();

        $this->assertSame($transaksiAwal + 1, TransaksiPenjualan::count());
        $this->assertSame($detailAwal + 1, DetailPenjualan::count());

        $transaksi = TransaksiPenjualan::query()->latest('id')->firstOrFail();
        $this->assertSame('tunai', $transaksi->metode_pembayaran);
        $this->assertSame('selesai', $transaksi->status);
        $this->assertEquals($pengelola->kantin_id, $transaksi->kantin_id);
        $this->assertNull($transaksi->murid_id);
        $this->assertEqualsWithDelta((float) $menu->harga * $jumlah, (float) $transaksi->total_harga, 0.01);

        $this->assertDatabaseHas('detail_penjualan', [
            'transaksi_penjualan_id' => $transaksi->id,
            'menu_id' => $menu->id,
            'jumlah' => $jumlah,
        ]);

        $this->assertSame($stokAwal - $jumlah, (int) $menu->fresh()->stok);

        // Stok baru langsung terbaca oleh papan menu murid.
        $murid = Murid::query()->firstOrFail();
        $this->actingAs($murid, 'murid')
            ->getJson(route('murid.katalog.stok'))
            ->assertOk()
            ->assertJsonPath("menus.{$menu->id}.stok", $stokAwal - $jumlah);
    }

    public function test_cashier_sale_is_rejected_when_quantity_exceeds_stock_without_partial_writes(): void
    {
        $pengelola = PengelolaKantin::query()->orderBy('id')->firstOrFail();

        $menuValid = Menu::query()
            ->where('kantin_id', $pengelola->kantin_id)
            ->where('stok', '>=', 5)
            ->orderBy('id')
            ->firstOrFail();

        $menuKurang = Menu::query()
            ->where('kantin_id', $pengelola->kantin_id)
            ->whereKeyNot($menuValid->id)
            ->orderBy('id')
            ->firstOrFail();

        $menuKurang->update(['stok' => 1, 'tersedia' => true]);
        $menuValid->update(['stok' => 5]);

        $transaksiAwal = TransaksiPenjualan::count();
        $detailAwal = DetailPenjualan::count();

        $response = $this->actingAs($pengelola, 'pengelola')
            ->from(route('pengelola.kasir.index'))
            ->post(route('pengelola.kasir.store'), [
                'items' => [
                    ['menu_id' => $menuValid->id, 'jumlah' => 2],
                    ['menu_id' => $menuKurang->id, 'jumlah' => 2],
                ],
            ]);

        $response->assertRedirect(route('pengelola.kasir.index'))
            ->assertSessionHas('error');

        // Tidak ada transaksi, detail, atau perubahan stok yang tersisa.
        $this->assertSame($transaksiAwal, TransaksiPenjualan::count());
        $this->assertSame($detailAwal, DetailPenjualan::count());
        $this->assertSame(5, (int) $menuValid->fresh()->stok);
        $this->assertSame(1, (int) $menuKurang->fresh()->stok);
    }

    public function test_cashier_cannot_sell_menu_from_another_canteen(): void
    {
        $pengelola = PengelolaKantin::query()->orderBy('id')->firstOrFail();
        $menuLain = Menu::query()
            ->where('kantin_id', '!=', $pengelola->kantin_id)
            ->where('stok', '>', 0)
            ->firstOrFail();

        $transaksiAwal = TransaksiPenjualan::count();

        $this->actingAs($pengelola, 'pengelola')
            ->from(route('pengelola.kasir.index'))
            ->post(route('pengelola.kasir.store'), [
                'items' => [['menu_id' => $menuLain->id, 'jumlah' => 1]],
            ])
            ->assertRedirect(route('pengelola.kasir.index'))
            ->assertSessionHas('error');

        $this->assertSame($transaksiAwal, TransaksiPenjualan::count());
        $this->assertSame((int) $menuLain->stok, (int) $menuLain->fresh()->stok);
    }

    public function test_cashier_cancel_restores_stock_and_cannot_be_repeated(): void
    {
        $pengelola = PengelolaKantin::query()->orderBy('id')->firstOrFail();
        $menu = Menu::query()
            ->where('kantin_id', $pengelola->kantin_id)
            ->where('stok', '>=', 5)
            ->firstOrFail();

        $stokAwal = (int) $menu->stok;

        $this->actingAs($pengelola, 'pengelola')->post(route('pengelola.kasir.store'), [
            'items' => [['menu_id' => $menu->id, 'jumlah' => 2]],
        ]);

        $transaksi = TransaksiPenjualan::query()->latest('id')->firstOrFail();
        $this->assertSame($stokAwal - 2, (int) $menu->fresh()->stok);

        $this->actingAs($pengelola, 'pengelola')
            ->post(route('pengelola.transaksi.batal', $transaksi))
            ->assertRedirect();

        $transaksi->refresh();
        $this->assertSame('dibatalkan', $transaksi->status);
        $this->assertSame($stokAwal, (int) $menu->fresh()->stok);

        // Pembatalan kedua tidak boleh menambah stok lagi.
        $this->actingAs($pengelola, 'pengelola')
            ->from(route('pengelola.transaksi.show', $transaksi))
            ->post(route('pengelola.transaksi.batal', $transaksi))
            ->assertRedirect(route('pengelola.transaksi.show', $transaksi))
            ->assertSessionHas('error');

        $this->assertSame($stokAwal, (int) $menu->fresh()->stok);
        $this->assertSame('dibatalkan', $transaksi->fresh()->status);
    }

    /* ---------------------------------------------------------------------
     | Setoran pemasok: stok + log bahan baku
     * -------------------------------------------------------------------- */

    public function test_supplier_deposit_updates_raw_material_stock_and_writes_log(): void
    {
        $pengelola = PengelolaKantin::query()->orderBy('id')->firstOrFail();
        $bahan = BahanBaku::query()
            ->where('kantin_id', $pengelola->kantin_id)
            ->firstOrFail();
        $pemasok = Pemasok::query()->where('status', 'aktif')->firstOrFail();

        $stokAwal = (float) $bahan->stok;
        $jumlah = 7.5;
        $harga = 12000;
        $setoranAwal = SetoranPemasok::count();
        $logAwal = LogBahanBaku::count();

        $this->actingAs($pengelola, 'pengelola')
            ->post(route('pengelola.setoran-pemasok.store'), [
                'pemasok_id' => $pemasok->id,
                'bahan_baku_id' => $bahan->id,
                'tanggal_setor' => now()->toDateString(),
                'jumlah' => $jumlah,
                'harga_satuan' => $harga,
                'status_pembayaran' => 'belum_lunas',
                'catatan' => 'Uji terima setoran',
            ])
            ->assertRedirect(route('pengelola.setoran-pemasok.index'));

        $this->assertSame($setoranAwal + 1, SetoranPemasok::count());
        $this->assertSame($logAwal + 1, LogBahanBaku::count());

        $setoran = SetoranPemasok::query()->latest('id')->firstOrFail();
        $this->assertSame($pengelola->kantin_id, $setoran->kantin_id);
        $this->assertSame($bahan->id, $setoran->bahan_baku_id);
        $this->assertEqualsWithDelta($jumlah, (float) $setoran->jumlah, 0.01);
        $this->assertEqualsWithDelta($jumlah * $harga, (float) $setoran->total_harga, 0.01);

        $bahan->refresh();
        $this->assertEqualsWithDelta($stokAwal + $jumlah, (float) $bahan->stok, 0.01);

        $log = LogBahanBaku::query()->latest('id')->firstOrFail();
        $this->assertSame('masuk', $log->jenis);
        $this->assertSame($bahan->id, $log->bahan_baku_id);
        $this->assertSame($pengelola->id, $log->pengelola_kantin_id);
        $this->assertEqualsWithDelta($stokAwal, (float) $log->stok_sebelum, 0.01);
        $this->assertEqualsWithDelta($stokAwal + $jumlah, (float) $log->stok_sesudah, 0.01);
        $this->assertStringContainsString($setoran->kode_setoran, (string) $log->keterangan);
    }

    public function test_supplier_deposit_rejects_raw_material_from_another_canteen(): void
    {
        $pengelola = PengelolaKantin::query()->orderBy('id')->firstOrFail();
        $bahanLain = BahanBaku::query()
            ->where('kantin_id', '!=', $pengelola->kantin_id)
            ->firstOrFail();
        $pemasok = Pemasok::query()->where('status', 'aktif')->firstOrFail();

        $setoranAwal = SetoranPemasok::count();
        $stokLain = (float) $bahanLain->stok;

        $this->actingAs($pengelola, 'pengelola')
            ->from(route('pengelola.setoran-pemasok.create'))
            ->post(route('pengelola.setoran-pemasok.store'), [
                'pemasok_id' => $pemasok->id,
                'bahan_baku_id' => $bahanLain->id,
                'tanggal_setor' => now()->toDateString(),
                'jumlah' => 2,
                'harga_satuan' => 5000,
                'status_pembayaran' => 'lunas',
            ])
            ->assertRedirect(route('pengelola.setoran-pemasok.create'))
            ->assertSessionHasErrors('bahan_baku_id');

        $this->assertSame($setoranAwal, SetoranPemasok::count());
        $this->assertEqualsWithDelta($stokLain, (float) $bahanLain->fresh()->stok, 0.01);
    }

    /* ---------------------------------------------------------------------
     | Isolasi data per kantin
     * -------------------------------------------------------------------- */

    public function test_manager_cannot_open_or_cancel_another_canteen_transaction(): void
    {
        $pengelola = PengelolaKantin::query()->orderBy('id')->firstOrFail();
        $transaksiLain = TransaksiPenjualan::query()
            ->where('kantin_id', '!=', $pengelola->kantin_id)
            ->where('status', 'selesai')
            ->firstOrFail();

        $this->actingAs($pengelola, 'pengelola')
            ->get(route('pengelola.transaksi.show', $transaksiLain))
            ->assertForbidden();

        $this->actingAs($pengelola, 'pengelola')
            ->get(route('pengelola.transaksi.struk', $transaksiLain))
            ->assertForbidden();

        $this->actingAs($pengelola, 'pengelola')
            ->post(route('pengelola.transaksi.batal', $transaksiLain))
            ->assertForbidden();

        $this->assertSame('selesai', $transaksiLain->fresh()->status);
    }

    public function test_manager_cannot_edit_or_delete_another_canteen_menu(): void
    {
        $pengelola = PengelolaKantin::query()->orderBy('id')->firstOrFail();
        $menuLain = Menu::query()
            ->where('kantin_id', '!=', $pengelola->kantin_id)
            ->firstOrFail();

        $this->actingAs($pengelola, 'pengelola')
            ->get(route('pengelola.menu.edit', $menuLain))
            ->assertForbidden();

        $namaAwal = $menuLain->nama_menu;

        $this->actingAs($pengelola, 'pengelola')
            ->put(route('pengelola.menu.update', $menuLain), [
                'kategori_menu_id' => $menuLain->kategori_menu_id,
                'nama_menu' => 'Diubah Pemilik Lain',
                'harga' => 1000,
                'stok' => 1,
                'tersedia' => 1,
            ])
            ->assertForbidden();

        $this->actingAs($pengelola, 'pengelola')
            ->delete(route('pengelola.menu.destroy', $menuLain))
            ->assertForbidden();

        $this->assertDatabaseHas('menu', ['id' => $menuLain->id, 'nama_menu' => $namaAwal]);
    }

    public function test_manager_export_is_restricted_to_own_canteen_even_with_other_kantin_filter(): void
    {
        $pengelola = PengelolaKantin::query()->orderBy('id')->firstOrFail();
        $kantinSendiri = Kantin::query()->findOrFail($pengelola->kantin_id);
        $kantinLain = Kantin::query()->whereKeyNot($kantinSendiri->id)->firstOrFail();

        $response = $this->actingAs($pengelola, 'pengelola')->get(route('pengelola.transaksi.export', [
            'format' => 'excel',
            'kantin_id' => $kantinLain->id,
        ]));

        $response->assertOk();
        $this->assertStringStartsWith(
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            (string) $response->headers->get('content-type'),
        );

        $file = $response->getFile()->getPathname();
        $sheet = IOFactory::load($file)->getActiveSheet();
        $content = '';

        foreach ($sheet->toArray() as $row) {
            $content .= implode(' ', array_map(fn ($cell) => (string) $cell, $row));
        }

        $this->assertStringContainsString($kantinSendiri->nama_kantin, $content);
        $this->assertStringNotContainsString($kantinLain->nama_kantin, $content);
    }

    /* ---------------------------------------------------------------------
     | Endpoint stok & ekspor
     * -------------------------------------------------------------------- */

    public function test_student_stock_endpoint_returns_live_stock_and_canteen_state(): void
    {
        $murid = Murid::query()->firstOrFail();
        $menu = Menu::query()->firstOrFail();
        $kantin = Kantin::query()->findOrFail($menu->kantin_id);

        $response = $this->actingAs($murid, 'murid')
            ->getJson(route('murid.katalog.stok'))
            ->assertOk()
            ->assertJsonStructure([
                'updated_at',
                'menus' => [$menu->id => ['stok', 'tersedia']],
                'kantins' => [$kantin->id => ['open', 'label', 'key']],
            ]);

        $this->assertStringContainsString('no-store', (string) $response->headers->get('cache-control'));
    }

    public function test_all_report_exports_return_expected_content_types(): void
    {
        $admin = Admin::query()->firstOrFail();

        foreach ([
            'admin.laporan.transaksi.export',
            'admin.laporan.menu.export',
            'admin.laporan.bahan-baku.export',
            'admin.laporan.setoran-pemasok.export',
        ] as $route) {
            $excel = $this->actingAs($admin, 'admin')->get(route($route, ['format' => 'excel']));
            $excel->assertOk();
            $this->assertStringStartsWith(
                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                (string) $excel->headers->get('content-type'),
            );

            $pdf = $this->actingAs($admin, 'admin')->get(route($route, ['format' => 'pdf']));
            $pdf->assertOk();
            $this->assertStringContainsString('application/pdf', (string) $pdf->headers->get('content-type'));
        }
    }

    /* ---------------------------------------------------------------------
     | Penghapusan data yang masih dirujuk
     * -------------------------------------------------------------------- */

    public function test_referenced_master_data_cannot_be_deleted_and_returns_friendly_error(): void
    {
        $admin = Admin::query()->firstOrFail();
        $this->actingAs($admin, 'admin');

        $kategori = KategoriMenu::query()
            ->whereHas('menu')
            ->firstOrFail();

        $this->from(route('admin.kategori-menu.index'))
            ->delete(route('admin.kategori-menu.destroy', $kategori))
            ->assertRedirect(route('admin.kategori-menu.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('kategori_menu', ['id' => $kategori->id]);

        $kantin = Kantin::query()->whereHas('menu')->firstOrFail();

        $this->from(route('admin.kantin.index'))
            ->delete(route('admin.kantin.destroy', $kantin))
            ->assertRedirect(route('admin.kantin.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('kantin', ['id' => $kantin->id]);

        $pemasok = Pemasok::query()->whereHas('bahanBaku')->firstOrFail();

        $this->from(route('admin.pemasok.index'))
            ->delete(route('admin.pemasok.destroy', $pemasok))
            ->assertRedirect(route('admin.pemasok.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('pemasok', ['id' => $pemasok->id]);
    }

    /* ---------------------------------------------------------------------
     | Fitur yang sudah dihapus (pivot tunai)
     * -------------------------------------------------------------------- */

    public function test_removed_saldo_cart_and_checkout_features_do_not_exist(): void
    {
        foreach ([
            'murid.checkout',
            'murid.pesanan.index',
            'murid.pesanan.show',
            'murid.pesanan.batal',
            'pengelola.transaksi.selesaikan',
        ] as $routeName) {
            $this->assertFalse(Route::has($routeName), "Route {$routeName} seharusnya sudah dihapus.");
        }

        $this->assertFileDoesNotExist(resource_path('views/murid/checkout.blade.php'));
        $this->assertFileDoesNotExist(resource_path('views/murid/pesanan.blade.php'));
        $this->assertFileDoesNotExist(resource_path('views/components/floating-cart.blade.php'));

        // Transaksi baru selalu tunai & selesai; tidak ada alur pending/QRIS.
        $transaksi = TransaksiPenjualan::query()->latest('id')->firstOrFail();
        $this->assertSame('tunai', $transaksi->metode_pembayaran);
        $this->assertNotSame('pending', $transaksi->status);
        $this->assertSame(0, TransaksiPenjualan::query()->where('metode_pembayaran', 'qris')->count());
        $this->assertSame(0, TransaksiPenjualan::query()->where('status', 'pending')->count());
    }
}
