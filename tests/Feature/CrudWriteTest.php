<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\BahanBaku;
use App\Models\JadwalPiketKantin;
use App\Models\Kantin;
use App\Models\KategoriMenu;
use App\Models\LogBahanBaku;
use App\Models\Menu;
use App\Models\Murid;
use App\Models\Pemasok;
use App\Models\PengelolaKantin;
use App\Models\PengumumanKantin;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CrudWriteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_admin_creates_updates_and_deletes_accounts(): void
    {
        $admin = Admin::query()->firstOrFail();
        $this->actingAs($admin, 'admin');

        // Admin
        $this->post(route('admin.admin.store'), [
            'nama' => 'Admin Uji',
            'email' => 'admin.uji@kantinkita.sch.id',
            'no_telepon' => '081200000001',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])->assertRedirect(route('admin.admin.index'));

        $baru = Admin::query()->where('email', 'admin.uji@kantinkita.sch.id')->firstOrFail();
        $hashAwal = $baru->password;
        $this->assertTrue(Hash::check('rahasia123', $hashAwal));

        $this->put(route('admin.admin.update', $baru), [
            'nama' => 'Admin Uji Diperbarui',
            'email' => 'admin.uji@kantinkita.sch.id',
            'no_telepon' => '081200000002',
            'password' => '',
            'password_confirmation' => '',
        ])->assertRedirect(route('admin.admin.index'));

        $baru->refresh();
        $this->assertSame('Admin Uji Diperbarui', $baru->nama);
        $this->assertSame($hashAwal, $baru->password, 'Kata sandi tidak boleh berubah saat field kosong.');

        $this->delete(route('admin.admin.destroy', $baru))->assertRedirect(route('admin.admin.index'));
        $this->assertDatabaseMissing('admin', ['id' => $baru->id]);
    }

    public function test_admin_manages_suppliers_students_and_canteens(): void
    {
        $admin = Admin::query()->firstOrFail();
        $this->actingAs($admin, 'admin');

        // Pemasok
        $this->post(route('admin.pemasok.store'), [
            'nama_pemasok' => 'Pemasok Uji',
            'nama_kontak' => 'Pak Uji',
            'no_telepon' => '082200000001',
            'email' => 'pemasok.uji@example.com',
            'alamat' => 'Jl. Uji No. 1',
            'jenis_pasokan' => 'Sayur',
            'status' => 'aktif',
        ])->assertRedirect(route('admin.pemasok.index'));

        $pemasok = Pemasok::query()->where('nama_pemasok', 'Pemasok Uji')->firstOrFail();

        $this->put(route('admin.pemasok.update', $pemasok), [
            'nama_pemasok' => 'Pemasok Uji Diperbarui',
            'nama_kontak' => 'Pak Uji',
            'no_telepon' => '082200000001',
            'email' => 'pemasok.uji@example.com',
            'alamat' => 'Jl. Uji No. 1',
            'jenis_pasokan' => 'Sayur',
            'status' => 'nonaktif',
        ])->assertRedirect(route('admin.pemasok.index'));

        $this->assertDatabaseHas('pemasok', ['id' => $pemasok->id, 'status' => 'nonaktif']);

        // Murid
        $this->post(route('admin.murid.store'), [
            'nis' => '2099001',
            'nama' => 'Murid Uji',
            'kelas' => 'X-1',
            'jenis_kelamin' => 'P',
            'email' => 'murid.uji@example.com',
            'no_telepon' => '083300000001',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])->assertRedirect(route('admin.murid.index'));

        $murid = Murid::query()->where('nis', '2099001')->firstOrFail();
        $this->assertTrue(Hash::check('rahasia123', $murid->password));
        $this->assertNotContains('saldo', $murid->getFillable());

        $this->put(route('admin.murid.update', $murid), [
            'nis' => '2099001',
            'nama' => 'Murid Uji Diperbarui',
            'kelas' => 'X-2',
            'jenis_kelamin' => 'P',
            'email' => 'murid.uji@example.com',
            'no_telepon' => '083300000001',
            'password' => '',
            'password_confirmation' => '',
        ])->assertRedirect(route('admin.murid.index'));

        $this->assertDatabaseHas('murid', ['id' => $murid->id, 'kelas' => 'X-2']);

        // Kantin
        $this->post(route('admin.kantin.store'), [
            'nama_kantin' => 'Kantin Uji',
            'lokasi' => 'Gedung Uji',
            'deskripsi' => 'Kantin untuk pengujian.',
            'jam_buka' => '07:00',
            'jam_tutup' => '15:00',
            'status' => 'buka',
        ])->assertRedirect(route('admin.kantin.index'));

        $kantin = Kantin::query()->where('nama_kantin', 'Kantin Uji')->firstOrFail();

        $this->put(route('admin.kantin.update', $kantin), [
            'nama_kantin' => 'Kantin Uji',
            'lokasi' => 'Gedung Uji Lantai 2',
            'deskripsi' => 'Kantin untuk pengujian.',
            'jam_buka' => '07:00',
            'jam_tutup' => '15:00',
            'status' => 'tutup',
        ])->assertRedirect(route('admin.kantin.index'));

        $this->assertDatabaseHas('kantin', ['id' => $kantin->id, 'status' => 'tutup']);

        // Hapus yang belum direferensikan.
        $this->delete(route('admin.murid.destroy', $murid))->assertRedirect(route('admin.murid.index'));
        $this->delete(route('admin.pemasok.destroy', $pemasok))->assertRedirect(route('admin.pemasok.index'));
        $this->delete(route('admin.kantin.destroy', $kantin))->assertRedirect(route('admin.kantin.index'));

        $this->assertDatabaseMissing('murid', ['id' => $murid->id]);
        $this->assertDatabaseMissing('pemasok', ['id' => $pemasok->id]);
        $this->assertDatabaseMissing('kantin', ['id' => $kantin->id]);
    }

    public function test_admin_manages_managers_categories_announcements_and_schedules(): void
    {
        $admin = Admin::query()->firstOrFail();
        $this->actingAs($admin, 'admin');

        $kantin = Kantin::query()->firstOrFail();

        // Pengelola
        $this->post(route('admin.pengelola-kantin.store'), [
            'kantin_id' => $kantin->id,
            'nama' => 'Pengelola Uji',
            'email' => 'pengelola.uji@kantinkita.sch.id',
            'no_telepon' => '084400000001',
            'jabatan' => 'Kasir',
            'status' => 'aktif',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])->assertRedirect(route('admin.pengelola-kantin.index'));

        $pengelola = PengelolaKantin::query()->where('email', 'pengelola.uji@kantinkita.sch.id')->firstOrFail();

        $this->put(route('admin.pengelola-kantin.update', $pengelola), [
            'kantin_id' => $kantin->id,
            'nama' => 'Pengelola Uji',
            'email' => 'pengelola.uji@kantinkita.sch.id',
            'no_telepon' => '084400000001',
            'jabatan' => 'Kepala Stan',
            'status' => 'aktif',
            'password' => '',
            'password_confirmation' => '',
        ])->assertRedirect(route('admin.pengelola-kantin.index'));

        $this->assertDatabaseHas('pengelola_kantin', ['id' => $pengelola->id, 'jabatan' => 'Kepala Stan']);

        // Kategori
        $this->post(route('admin.kategori-menu.store'), [
            'nama_kategori' => 'Kategori Uji',
            'deskripsi' => 'Kategori untuk pengujian.',
        ])->assertRedirect(route('admin.kategori-menu.index'));

        $kategori = KategoriMenu::query()->where('nama_kategori', 'Kategori Uji')->firstOrFail();

        $this->put(route('admin.kategori-menu.update', $kategori), [
            'nama_kategori' => 'Kategori Uji Diperbarui',
            'deskripsi' => 'Kategori untuk pengujian.',
        ])->assertRedirect(route('admin.kategori-menu.index'));

        $this->assertDatabaseHas('kategori_menu', ['id' => $kategori->id, 'nama_kategori' => 'Kategori Uji Diperbarui']);

        // Pengumuman
        $this->post(route('admin.pengumuman.store'), [
            'kantin_id' => $kantin->id,
            'judul' => 'Pengumuman Uji',
            'isi' => 'Isi pengumuman untuk pengujian.',
            'tanggal_mulai' => now()->toDateString(),
            'tanggal_berakhir' => now()->addWeek()->toDateString(),
            'status' => 'terbit',
        ])->assertRedirect(route('admin.pengumuman.index'));

        $pengumuman = PengumumanKantin::query()->where('judul', 'Pengumuman Uji')->firstOrFail();
        $this->assertSame($admin->id, $pengumuman->admin_id);

        $this->put(route('admin.pengumuman.update', $pengumuman), [
            'kantin_id' => $kantin->id,
            'judul' => 'Pengumuman Uji Diperbarui',
            'isi' => 'Isi pengumuman untuk pengujian.',
            'tanggal_mulai' => now()->toDateString(),
            'tanggal_berakhir' => now()->addWeek()->toDateString(),
            'status' => 'draft',
        ])->assertRedirect(route('admin.pengumuman.index'));

        // Jadwal piket
        $this->post(route('admin.jadwal-piket.store'), [
            'kantin_id' => $kantin->id,
            'pengelola_kantin_id' => $pengelola->id,
            'tanggal' => now()->addDays(60)->toDateString(),
            'jam_mulai' => '10:17',
            'jam_selesai' => '11:43',
            'status' => 'terjadwal',
            'catatan' => 'Jadwal uji.',
        ])->assertRedirect(route('admin.jadwal-piket.index'));

        $jadwal = JadwalPiketKantin::query()
            ->where('pengelola_kantin_id', $pengelola->id)
            ->whereDate('tanggal', now()->addDays(60)->toDateString())
            ->firstOrFail();

        $this->put(route('admin.jadwal-piket.update', $jadwal), [
            'kantin_id' => $kantin->id,
            'pengelola_kantin_id' => $pengelola->id,
            'tanggal' => now()->addDays(60)->toDateString(),
            'jam_mulai' => '10:17',
            'jam_selesai' => '11:43',
            'status' => 'hadir',
            'catatan' => 'Jadwal uji diperbarui.',
        ])->assertRedirect(route('admin.jadwal-piket.index'));

        $this->assertDatabaseHas('jadwal_piket_kantin', ['id' => $jadwal->id, 'status' => 'hadir']);

        // Bersihkan data uji yang tidak direferensikan.
        $this->delete(route('admin.jadwal-piket.destroy', $jadwal))->assertRedirect(route('admin.jadwal-piket.index'));
        $this->delete(route('admin.pengumuman.destroy', $pengumuman))->assertRedirect(route('admin.pengumuman.index'));
        $this->delete(route('admin.kategori-menu.destroy', $kategori))->assertRedirect(route('admin.kategori-menu.index'));
        $this->delete(route('admin.pengelola-kantin.destroy', $pengelola))->assertRedirect(route('admin.pengelola-kantin.index'));

        $this->assertDatabaseMissing('jadwal_piket_kantin', ['id' => $jadwal->id]);
        $this->assertDatabaseMissing('pengumuman_kantin', ['id' => $pengumuman->id]);
        $this->assertDatabaseMissing('kategori_menu', ['id' => $kategori->id]);
        $this->assertDatabaseMissing('pengelola_kantin', ['id' => $pengelola->id]);
    }

    public function test_manager_manages_own_menu_raw_material_and_schedule(): void
    {
        $pengelola = PengelolaKantin::query()->orderBy('id')->firstOrFail();
        $this->actingAs($pengelola, 'pengelola');

        $kategori = KategoriMenu::query()->firstOrFail();
        $pemasok = Pemasok::query()->where('status', 'aktif')->firstOrFail();

        // Menu: buat, ubah, hapus.
        $this->post(route('pengelola.menu.store'), [
            'kategori_menu_id' => $kategori->id,
            'nama_menu' => 'Menu Uji CRUD',
            'deskripsi' => 'Menu untuk pengujian.',
            'harga' => 7000,
            'stok' => 11,
            'tersedia' => 1,
        ])->assertRedirect(route('pengelola.menu.index'));

        $menu = Menu::query()->where('nama_menu', 'Menu Uji CRUD')->firstOrFail();
        $this->assertSame($pengelola->kantin_id, $menu->kantin_id);

        $this->put(route('pengelola.menu.update', $menu), [
            'kategori_menu_id' => $kategori->id,
            'nama_menu' => 'Menu Uji CRUD Diperbarui',
            'deskripsi' => 'Menu untuk pengujian.',
            'harga' => 8000,
            'stok' => 9,
            'tersedia' => 0,
        ])->assertRedirect(route('pengelola.menu.index'));

        $menu->refresh();
        $this->assertSame('Menu Uji CRUD Diperbarui', $menu->nama_menu);
        $this->assertSame(8000, (int) $menu->harga);
        $this->assertFalse((bool) $menu->tersedia);

        $this->delete(route('pengelola.menu.destroy', $menu))->assertRedirect(route('pengelola.menu.index'));
        $this->assertDatabaseMissing('menu', ['id' => $menu->id]);

        // Bahan baku: buat, ubah, catat log masuk, hapus.
        $this->post(route('pengelola.bahan-baku.store'), [
            'pemasok_id' => $pemasok->id,
            'nama_bahan' => 'Bahan Uji CRUD',
            'satuan' => 'kg',
            'stok' => 5,
            'stok_minimum' => 2,
            'harga_satuan' => 15000,
        ])->assertRedirect(route('pengelola.bahan-baku.index'));

        $bahan = BahanBaku::query()->where('nama_bahan', 'Bahan Uji CRUD')->firstOrFail();
        $this->assertSame($pengelola->kantin_id, $bahan->kantin_id);

        $this->put(route('pengelola.bahan-baku.update', $bahan), [
            'pemasok_id' => $pemasok->id,
            'nama_bahan' => 'Bahan Uji CRUD Diperbarui',
            'satuan' => 'kg',
            'stok' => 5,
            'stok_minimum' => 3,
            'harga_satuan' => 16000,
        ])->assertRedirect(route('pengelola.bahan-baku.index'));

        $logAwal = LogBahanBaku::count();

        $this->post(route('pengelola.bahan-baku.log.store', $bahan), [
            'jenis' => 'masuk',
            'jumlah' => 2.5,
            'keterangan' => 'Tambahan stok uji.',
        ])->assertRedirect();

        $this->assertSame($logAwal + 1, LogBahanBaku::count());
        $this->assertEqualsWithDelta(7.5, (float) $bahan->fresh()->stok, 0.01);

        $this->delete(route('pengelola.bahan-baku.destroy', $bahan))
            ->assertRedirect(route('pengelola.bahan-baku.index'));
        $this->assertDatabaseMissing('bahan_baku', ['id' => $bahan->id]);

        // Jadwal piket: buat, ubah, hapus.
        $this->post(route('pengelola.jadwal-piket.store'), [
            'pengelola_kantin_id' => $pengelola->id,
            'tanggal' => now()->addDays(61)->toDateString(),
            'jam_mulai' => '12:05',
            'jam_selesai' => '13:35',
            'status' => 'terjadwal',
            'catatan' => 'Jadwal uji pengelola.',
        ])->assertRedirect(route('pengelola.jadwal-piket.index'));

        $jadwal = JadwalPiketKantin::query()
            ->where('pengelola_kantin_id', $pengelola->id)
            ->whereDate('tanggal', now()->addDays(61)->toDateString())
            ->firstOrFail();
        $this->assertSame($pengelola->kantin_id, $jadwal->kantin_id);

        $this->put(route('pengelola.jadwal-piket.update', $jadwal), [
            'pengelola_kantin_id' => $pengelola->id,
            'tanggal' => now()->addDays(61)->toDateString(),
            'jam_mulai' => '12:05',
            'jam_selesai' => '13:35',
            'status' => 'hadir',
            'catatan' => 'Jadwal uji pengelola.',
        ])->assertRedirect(route('pengelola.jadwal-piket.index'));

        $this->assertDatabaseHas('jadwal_piket_kantin', ['id' => $jadwal->id, 'status' => 'hadir']);

        $this->delete(route('pengelola.jadwal-piket.destroy', $jadwal))
            ->assertRedirect(route('pengelola.jadwal-piket.index'));
        $this->assertDatabaseMissing('jadwal_piket_kantin', ['id' => $jadwal->id]);
    }

    public function test_student_can_register_and_toggle_favorites(): void
    {
        $this->post(route('register.submit'), [
            'nis' => '2099002',
            'nama' => 'Murid Baru Uji',
            'kelas' => 'XI-3',
            'jenis_kelamin' => 'L',
            'email' => 'murid.baru@example.com',
            'no_telepon' => '085500000001',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])->assertRedirect(route('murid.katalog'));

        $this->assertAuthenticated('murid');

        $murid = Murid::query()->where('nis', '2099002')->firstOrFail();
        $this->assertSame('Murid Baru Uji', $murid->nama);
        $this->assertTrue(Hash::check('rahasia123', $murid->password));

        // Favorit: aktif, lalu nonaktif. Murid baru belum punya favorit.
        $menu = Menu::query()->firstOrFail();

        $this->postJson(route('murid.favorit.toggle', $menu))
            ->assertOk()
            ->assertJsonPath('favorited', true);

        $this->assertDatabaseHas('menu_favorit', ['murid_id' => $murid->id, 'menu_id' => $menu->id]);

        $this->postJson(route('murid.favorit.toggle', $menu))
            ->assertOk()
            ->assertJsonPath('favorited', false);

        $this->assertDatabaseMissing('menu_favorit', ['murid_id' => $murid->id, 'menu_id' => $menu->id]);
    }
}
