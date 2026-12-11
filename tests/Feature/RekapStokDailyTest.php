<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Kantin;
use App\Models\KategoriMenu;
use App\Models\Menu;
use App\Models\PengelolaKantin;
use App\Models\RekapStokHarian;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RekapStokDailyTest extends TestCase
{
    use RefreshDatabase;

    private function seedKantinUtama(): array
    {
        $kantin = Kantin::create([
            'nama_kantin' => 'Kantin Utama',
            'status' => 'buka',
        ]);

        $pengelola = PengelolaKantin::create([
            'kantin_id' => $kantin->id,
            'nama' => 'Pengelola Utama',
            'email' => 'utama@kantinkita.test',
            'password' => 'password123',
            'status' => 'aktif',
        ]);

        $kategori = KategoriMenu::create([
            'nama_kategori' => 'Camilan',
        ]);

        $risol = Menu::create([
            'kantin_id' => $kantin->id,
            'kategori_menu_id' => $kategori->id,
            'nama_menu' => 'Risol',
            'deskripsi' => 'Risol mayo hangat',
            'harga' => 3000,
            'stok' => 10,
            'tersedia' => true,
        ]);

        $esTeh = Menu::create([
            'kantin_id' => $kantin->id,
            'kategori_menu_id' => $kategori->id,
            'nama_menu' => 'Es Teh',
            'deskripsi' => 'Es teh manis segar',
            'harga' => 4000,
            'stok' => 20,
            'tersedia' => true,
        ]);

        return [$kantin, $pengelola, $risol, $esTeh];
    }

    public function test_pengelola_kantin_utama_can_view_daily_recap_page(): void
    {
        [, $pengelola] = $this->seedKantinUtama();

        $response = $this->actingAs($pengelola, 'pengelola')
            ->get(route('pengelola.rekap-stok.index'));

        $response->assertOk()
            ->assertSee('Hitung Rekap Stok Harian')
            ->assertSee('Risol')
            ->assertSee('Es Teh');
    }

    public function test_other_canteen_manager_is_forbidden(): void
    {
        $otherKantin = Kantin::create(['nama_kantin' => 'Kantin Barat', 'status' => 'buka']);
        $otherPengelola = PengelolaKantin::create([
            'kantin_id' => $otherKantin->id,
            'nama' => 'Pengelola Barat',
            'email' => 'barat@kantinkita.test',
            'password' => 'password123',
            'status' => 'aktif',
        ]);

        $this->actingAs($otherPengelola, 'pengelola')
            ->get(route('pengelola.rekap-stok.index'))
            ->assertForbidden();
    }

    public function test_saving_today_recap_persists_summary_and_updates_menu_stock(): void
    {
        [$kantin, $pengelola, $risol, $esTeh] = $this->seedKantinUtama();
        $today = now('Asia/Jakarta')->toDateString();

        $response = $this->actingAs($pengelola, 'pengelola')
            ->post(route('pengelola.rekap-stok.simpan'), [
                'tanggal' => $today,
                'items' => [
                    $risol->id => ['stok_awal' => 20, 'stok_akhir' => 5],   // 15 * 3000 = 45000
                    $esTeh->id => ['stok_awal' => 30, 'stok_akhir' => 10],  // 20 * 4000 = 80000
                ],
                'uang_diterima' => 130000,
                'catatan' => 'Ada tambahan tips.',
            ]);

        $response->assertRedirect(route('pengelola.rekap-stok.index', ['tanggal' => $today]));

        $rekap = RekapStokHarian::where('kantin_id', $kantin->id)->whereDate('tanggal', $today)->firstOrFail();
        $this->assertSame('selesai', $rekap->status);
        $this->assertSame('125000.00', $rekap->total_penjualan);
        $this->assertSame('130000.00', $rekap->uang_diterima);
        $this->assertSame('5000.00', $rekap->selisih);
        $this->assertSame('Ada tambahan tips.', $rekap->catatan);

        $this->assertSame(5, $risol->fresh()->stok);
        $this->assertSame(10, $esTeh->fresh()->stok);

        // Visiting the same date shows the read-only saved notice and Edit Rekap button
        $this->actingAs($pengelola, 'pengelola')
            ->get(route('pengelola.rekap-stok.index', ['tanggal' => $today]))
            ->assertOk()
            ->assertSee('Rekap untuk tanggal ini sudah disimpan')
            ->assertSee('Edit Rekap');
    }

    public function test_past_date_recap_does_not_overwrite_today_menu_stock_and_prefills_next_day(): void
    {
        [$kantin, $pengelola, $risol, $esTeh] = $this->seedKantinUtama();
        $yesterday = now('Asia/Jakarta')->subDay()->toDateString();
        $today = now('Asia/Jakarta')->toDateString();

        $this->actingAs($pengelola, 'pengelola')
            ->post(route('pengelola.rekap-stok.simpan'), [
                'tanggal' => $yesterday,
                'items' => [
                    $risol->id => ['stok_awal' => 25, 'stok_akhir' => 7],
                    $esTeh->id => ['stok_awal' => 25, 'stok_akhir' => 9],
                ],
                'uang_diterima' => 118000,
            ])
            ->assertRedirect();

        // Today's live menu stock must remain untouched
        $this->assertSame(10, $risol->fresh()->stok);
        $this->assertSame(20, $esTeh->fresh()->stok);

        // Today's page receives suggested_stok_awal from yesterday's closing stock
        $todayResponse = $this->actingAs($pengelola, 'pengelola')
            ->get(route('pengelola.rekap-stok.index', ['tanggal' => $today]))
            ->assertOk();

        $payload = collect($todayResponse->viewData('productsPayload'))->keyBy('id');
        $this->assertSame(7, $payload[$risol->id]['suggested_stok_awal']);
        $this->assertSame(9, $payload[$esTeh->id]['suggested_stok_awal']);
    }

    public function test_admin_locked_recap_cannot_be_edited_by_pengelola(): void
    {
        [$kantin, $pengelola, $risol, $esTeh] = $this->seedKantinUtama();
        $today = now('Asia/Jakarta')->toDateString();

        $this->actingAs($pengelola, 'pengelola')
            ->post(route('pengelola.rekap-stok.simpan'), [
                'tanggal' => $today,
                'items' => [
                    $risol->id => ['stok_awal' => 10, 'stok_akhir' => 2],
                    $esTeh->id => ['stok_awal' => 10, 'stok_akhir' => 2],
                ],
                'uang_diterima' => 56000,
            ]);

        $admin = Admin::create([
            'nama' => 'Admin Sekolah',
            'email' => 'admin@kantinkita.test',
            'password' => 'password123',
        ]);

        $rekap = RekapStokHarian::where('kantin_id', $kantin->id)->firstOrFail();
        $rekap->update([
            'diterima_admin_id' => $admin->id,
            'diterima_admin_pada' => now(),
        ]);

        $this->actingAs($pengelola, 'pengelola')
            ->get(route('pengelola.rekap-stok.index', ['tanggal' => $today]))
            ->assertOk()
            ->assertSee('Rekap untuk tanggal ini sudah disimpan')
            ->assertDontSee('Edit Rekap');

        $this->actingAs($pengelola, 'pengelola')
            ->post(route('pengelola.rekap-stok.simpan'), [
                'tanggal' => $today,
                'rekap_id' => $rekap->id,
                'items' => [
                    $risol->id => ['stok_awal' => 10, 'stok_akhir' => 1],
                    $esTeh->id => ['stok_awal' => 10, 'stok_akhir' => 1],
                ],
                'uang_diterima' => 63000,
            ])
            ->assertSessionHas('error');
    }

    public function test_validation_rejects_closing_stock_greater_than_opening_stock(): void
    {
        [, $pengelola, $risol, $esTeh] = $this->seedKantinUtama();
        $today = now('Asia/Jakarta')->toDateString();

        $this->actingAs($pengelola, 'pengelola')
            ->post(route('pengelola.rekap-stok.simpan'), [
                'tanggal' => $today,
                'items' => [
                    $risol->id => ['stok_awal' => 10, 'stok_akhir' => 15],
                    $esTeh->id => ['stok_awal' => 10, 'stok_akhir' => 5],
                ],
                'uang_diterima' => 20000,
            ])
            ->assertSessionHasErrors(["items.{$risol->id}.stok_akhir"]);
    }
}
