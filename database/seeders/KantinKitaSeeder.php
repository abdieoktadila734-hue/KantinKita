<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\BahanBaku;
use App\Models\DetailPenjualan;
use App\Models\JadwalPiketKantin;
use App\Models\Kantin;
use App\Models\KategoriMenu;
use App\Models\LogBahanBaku;
use App\Models\Menu;
use App\Models\Murid;
use App\Models\Pemasok;
use App\Models\PengelolaKantin;
use App\Models\PengumumanKantin;
use App\Models\SetoranPemasok;
use App\Models\TransaksiPenjualan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class KantinKitaSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            $admin = $this->seedAdmins();
            $kategoris = $this->seedKategori();
            $kantins = $this->seedKantin();
            $pengelolas = $this->seedPengelola($kantins);
            $murids = $this->seedMurid();
            $pemasoks = $this->seedPemasok();
            $bahanBaku = $this->seedBahanBaku($kantins, $pemasoks);
            $menus = $this->seedMenu($kantins, $kategoris);

            $this->seedFavorit($murids, $menus);
            $this->seedPengumuman($admin, $kantins);
            $this->seedJadwalPiket($kantins, $pengelolas);
            $this->seedLogBahanBaku($bahanBaku, $pengelolas);
            $this->seedSetoran($kantins, $pemasoks, $bahanBaku);
            $this->seedTransaksi($kantins, $pengelolas, $menus);
        });
    }

    /**
     * @return array{utama: Admin, wakil: Admin}
     */
    protected function seedAdmins(): array
    {
        return [
            'utama' => Admin::updateOrCreate(
                ['email' => 'admin@kantinkita.sch.id'],
                [
                    'nama' => 'Budi Santoso, S.Kom.',
                    'password' => 'password123',
                    'no_telepon' => '081234567890',
                ]
            ),
            'wakil' => Admin::updateOrCreate(
                ['email' => 'wakasek@kantinkita.sch.id'],
                [
                    'nama' => 'Dewi Anggraeni, S.Pd.',
                    'password' => 'password123',
                    'no_telepon' => '081234567891',
                ]
            ),
        ];
    }

    /**
     * @return array<string, KategoriMenu>
     */
    protected function seedKategori(): array
    {
        $data = [
            'Makanan Berat' => 'Hidangan utama porsi kenyang untuk jam istirahat.',
            'Camilan' => 'Gorengan dan kudapan gurih yang cocok untuk ngemil.',
            'Dessert' => 'Kue, pie, dan pisang olahan dengan rasa manis lembut.',
            'Minuman' => 'Minuman dingin dan hangat untuk melengkapi santapan.',
            'Buah Segar' => 'Potongan buah segar harian tanpa pemanis tambahan.',
        ];

        $kategoris = [];
        foreach ($data as $nama => $deskripsi) {
            $kategoris[$nama] = KategoriMenu::updateOrCreate(
                ['nama_kategori' => $nama],
                ['deskripsi' => $deskripsi]
            );
        }

        return $kategoris;
    }

    /**
     * @return array<string, Kantin>
     */
    protected function seedKantin(): array
    {
        $data = [
            'Kantin Utama' => [
                'lokasi' => 'Gedung Utama Lt. 1 — Sayap Timur',
                'deskripsi' => 'Kantin utama sekolah dengan aneka camilan, dessert, minuman, dan buah segar pilihan.',
                'jam_buka' => '06:30:00',
                'jam_tutup' => '16:00:00',
            ],
            'Kantin Ayam' => [
                'lokasi' => 'Selasar Lapangan Basket',
                'deskripsi' => 'Spesialis ayam goreng gurih dan paketan nasi hangat untuk makan siang.',
                'jam_buka' => '07:00:00',
                'jam_tutup' => '15:30:00',
            ],
            'Kantin Makanan Berat' => [
                'lokasi' => 'Gedung Serbaguna Lt. 1',
                'deskripsi' => 'Seblak, mie tek tek, kwetiaw, dan batagor dengan bumbu rumahan.',
                'jam_buka' => '07:00:00',
                'jam_tutup' => '15:00:00',
            ],
            'Kantin Baso' => [
                'lokasi' => 'Koridor Kelas XII — Sayap Barat',
                'deskripsi' => 'Baso sapi segar, mie ayam, dan pangsit chili oil favorit murid.',
                'jam_buka' => '06:30:00',
                'jam_tutup' => '15:00:00',
            ],
        ];

        $kantins = [];
        foreach ($data as $nama => $payload) {
            $kantins[$nama] = Kantin::updateOrCreate(
                ['nama_kantin' => $nama],
                [...$payload, 'status' => 'buka']
            );
        }

        return $kantins;
    }

    /**
     * @param  array<string, Kantin>  $kantins
     * @return array<string, PengelolaKantin>
     */
    protected function seedPengelola(array $kantins): array
    {
        $data = [
            'Kantin Utama' => [
                'email' => 'pengelola1@kantinkita.sch.id',
                'nama' => 'Ibu Siti Rahmawati',
                'no_telepon' => '081322223331',
                'jabatan' => 'Kepala Stan',
            ],
            'Kantin Ayam' => [
                'email' => 'pengelola2@kantinkita.sch.id',
                'nama' => 'Bapak Andi Wijaya',
                'no_telepon' => '081322223332',
                'jabatan' => 'Kepala Stan',
            ],
            'Kantin Makanan Berat' => [
                'email' => 'pengelola3@kantinkita.sch.id',
                'nama' => 'Ibu Dewi Lestari',
                'no_telepon' => '081322223333',
                'jabatan' => 'Kepala Stan',
            ],
            'Kantin Baso' => [
                'email' => 'pengelola4@kantinkita.sch.id',
                'nama' => 'Bapak Joko Susilo',
                'no_telepon' => '081322223334',
                'jabatan' => 'Kepala Stan',
            ],
        ];

        $pengelolas = [];
        foreach ($data as $namaKantin => $payload) {
            $pengelolas[$namaKantin] = PengelolaKantin::updateOrCreate(
                ['email' => $payload['email']],
                [
                    ...$payload,
                    'kantin_id' => $kantins[$namaKantin]->id,
                    'password' => 'password123',
                    'status' => 'aktif',
                ]
            );
        }

        return $pengelolas;
    }

    /**
     * @return array<int, Murid>
     */
    protected function seedMurid(): array
    {
        $data = [
            ['nis' => '2026001', 'nama' => 'Aisyah Putri Ramadhani', 'kelas' => 'VII-1', 'jenis_kelamin' => 'P'],
            ['nis' => '2026002', 'nama' => 'Bagas Dwi Pratama', 'kelas' => 'VII-2', 'jenis_kelamin' => 'L'],
            ['nis' => '2026003', 'nama' => 'Citra Ayu Lestari', 'kelas' => 'VIII-1', 'jenis_kelamin' => 'P'],
            ['nis' => '2026004', 'nama' => 'Dimas Arya Saputra', 'kelas' => 'VIII-2', 'jenis_kelamin' => 'L'],
            ['nis' => '2026005', 'nama' => 'Eka Nur Fadillah', 'kelas' => 'IX-1', 'jenis_kelamin' => 'P'],
            ['nis' => '2026006', 'nama' => 'Fajar Ramadhan', 'kelas' => 'IX-2', 'jenis_kelamin' => 'L'],
            ['nis' => '2026007', 'nama' => 'Gita Permata Sari', 'kelas' => 'X-1', 'jenis_kelamin' => 'P'],
            ['nis' => '2026008', 'nama' => 'Hafiz Abdurrahman', 'kelas' => 'X-2', 'jenis_kelamin' => 'L'],
            ['nis' => '2026009', 'nama' => 'Intan Maharani', 'kelas' => 'XI-1', 'jenis_kelamin' => 'P'],
            ['nis' => '2026010', 'nama' => 'Kevin Aditya Nugraha', 'kelas' => 'XI-2', 'jenis_kelamin' => 'L'],
            ['nis' => '2026011', 'nama' => 'Laras Sekar Arum', 'kelas' => 'XII-1', 'jenis_kelamin' => 'P'],
            ['nis' => '2026012', 'nama' => 'Muhammad Rizky Hakim', 'kelas' => 'XII-2', 'jenis_kelamin' => 'L'],
        ];

        $murids = [];
        foreach ($data as $payload) {
            $murids[] = Murid::updateOrCreate(
                ['nis' => $payload['nis']],
                [...$payload, 'password' => 'password123']
            );
        }

        return $murids;
    }

    /**
     * @return array<string, Pemasok>
     */
    protected function seedPemasok(): array
    {
        $data = [
            'Pemasok Sayur Segar' => [
                'nama_kontak' => 'Bu Rina',
                'no_telepon' => '082112223331',
                'email' => 'rina@sayursegar.id',
                'alamat' => 'Jl. Pasar Kebayoran No. 12, Jakarta Selatan',
                'jenis_pasokan' => 'Sayur, buah, dan bumbu segar',
            ],
            'Pemasok Sumber Protein' => [
                'nama_kontak' => 'Pak Hadi',
                'no_telepon' => '082112223332',
                'email' => 'hadi@protein.id',
                'alamat' => 'Jl. Raya Bogor KM 18, Jakarta Timur',
                'jenis_pasokan' => 'Daging, ayam, telur, dan bakso',
            ],
            'Pemasok Bahan Kering' => [
                'nama_kontak' => 'Bu Yanti',
                'no_telepon' => '082112223333',
                'email' => 'yanti@bahankering.id',
                'alamat' => 'Blok Grosir Cipinang, Jakarta Timur',
                'jenis_pasokan' => 'Tepung, beras, minyak, dan gula',
            ],
            'Pemasok Minuman & Kemasan' => [
                'nama_kontak' => 'Pak Dedi',
                'no_telepon' => '082112223334',
                'email' => 'dedi@kemasan.id',
                'alamat' => 'Jl. Industri Kecil No. 8, Tangerang',
                'jenis_pasokan' => 'Minuman, sirup, dan kemasan',
            ],
        ];

        $pemasoks = [];
        foreach ($data as $nama => $payload) {
            $pemasoks[$nama] = Pemasok::updateOrCreate(
                ['nama_pemasok' => $nama],
                [...$payload, 'status' => 'aktif']
            );
        }

        return $pemasoks;
    }

    /**
     * @param  array<string, Kantin>  $kantins
     * @param  array<string, Pemasok>  $pemasoks
     * @return array<int, BahanBaku>
     */
    protected function seedBahanBaku(array $kantins, array $pemasoks): array
    {
        $data = [
            'Kantin Utama' => [
                ['nama' => 'Minyak Goreng', 'pemasok' => 'Pemasok Bahan Kering', 'satuan' => 'liter', 'stok' => 4, 'minimum' => 6, 'harga' => 17000],
                ['nama' => 'Tepung Terigu', 'pemasok' => 'Pemasok Bahan Kering', 'satuan' => 'kg', 'stok' => 32, 'minimum' => 8, 'harga' => 12000],
                ['nama' => 'Gula Pasir', 'pemasok' => 'Pemasok Bahan Kering', 'satuan' => 'kg', 'stok' => 18, 'minimum' => 5, 'harga' => 15000],
            ],
            'Kantin Ayam' => [
                ['nama' => 'Ayam Potong', 'pemasok' => 'Pemasok Sumber Protein', 'satuan' => 'kg', 'stok' => 3, 'minimum' => 6, 'harga' => 38000],
                ['nama' => 'Beras', 'pemasok' => 'Pemasok Bahan Kering', 'satuan' => 'kg', 'stok' => 45, 'minimum' => 10, 'harga' => 14000],
                ['nama' => 'Bumbu Marinasi', 'pemasok' => 'Pemasok Sayur Segar', 'satuan' => 'pak', 'stok' => 14, 'minimum' => 4, 'harga' => 9000],
            ],
            'Kantin Makanan Berat' => [
                ['nama' => 'Mie Kering', 'pemasok' => 'Pemasok Bahan Kering', 'satuan' => 'kg', 'stok' => 3, 'minimum' => 5, 'harga' => 18000],
                ['nama' => 'Bakso Sapi', 'pemasok' => 'Pemasok Sumber Protein', 'satuan' => 'kg', 'stok' => 11, 'minimum' => 3, 'harga' => 55000],
                ['nama' => 'Sayuran Segar', 'pemasok' => 'Pemasok Sayur Segar', 'satuan' => 'kg', 'stok' => 9, 'minimum' => 4, 'harga' => 9000],
            ],
            'Kantin Baso' => [
                ['nama' => 'Daging Sapi Giling', 'pemasok' => 'Pemasok Sumber Protein', 'satuan' => 'kg', 'stok' => 16, 'minimum' => 5, 'harga' => 65000],
                ['nama' => 'Tepung Tapioka', 'pemasok' => 'Pemasok Bahan Kering', 'satuan' => 'kg', 'stok' => 26, 'minimum' => 6, 'harga' => 11000],
                ['nama' => 'Mie Baso', 'pemasok' => 'Pemasok Bahan Kering', 'satuan' => 'kg', 'stok' => 19, 'minimum' => 5, 'harga' => 16000],
            ],
        ];

        $bahanBaku = [];
        foreach ($data as $namaKantin => $items) {
            foreach ($items as $item) {
                $bahanBaku[] = BahanBaku::updateOrCreate(
                    [
                        'kantin_id' => $kantins[$namaKantin]->id,
                        'nama_bahan' => $item['nama'],
                    ],
                    [
                        'pemasok_id' => $pemasoks[$item['pemasok']]->id,
                        'satuan' => $item['satuan'],
                        'stok' => $item['stok'],
                        'stok_minimum' => $item['minimum'],
                        'harga_satuan' => $item['harga'],
                    ]
                );
            }
        }

        return $bahanBaku;
    }

    /**
     * @param  array<string, Kantin>  $kantins
     * @param  array<string, KategoriMenu>  $kategoris
     * @return array<int, Menu>
     */
    protected function seedMenu(array $kantins, array $kategoris): array
    {
        $data = [
            'Kantin Utama' => [
                ['nama' => 'Sosis', 'kategori' => 'Camilan', 'harga' => 5000, 'stok' => 24, 'deskripsi' => 'Sosis goreng gurih dengan saus sambal manis.'],
                ['nama' => 'Kebab', 'kategori' => 'Camilan', 'harga' => 5000, 'stok' => 18, 'deskripsi' => 'Kebab mini isi ayam, sayur, dan saus spesial.'],
                ['nama' => 'Udang Keju', 'kategori' => 'Camilan', 'harga' => 3000, 'stok' => 20, 'deskripsi' => 'Olahan udang renyah dengan isian keju lumer.'],
                ['nama' => 'Donat Gula', 'kategori' => 'Dessert', 'harga' => 2000, 'stok' => 30, 'deskripsi' => 'Donat empuk dengan taburan gula halus.'],
                ['nama' => 'Dadar Gulung', 'kategori' => 'Dessert', 'harga' => 3000, 'stok' => 16, 'deskripsi' => 'Dadar gulung pandan dengan isian kelapa gula merah.'],
                ['nama' => 'Risol Mayo', 'kategori' => 'Camilan', 'harga' => 3000, 'stok' => 22, 'deskripsi' => 'Risol renyah berisi mayones, sosis, dan telur.'],
                ['nama' => 'Martabak Kotak', 'kategori' => 'Camilan', 'harga' => 2000, 'stok' => 12, 'deskripsi' => 'Martabak manis potongan kotak dengan meses.'],
                ['nama' => 'Pie Buah', 'kategori' => 'Dessert', 'harga' => 3000, 'stok' => 14, 'deskripsi' => 'Pie mini dengan selai buah dan kulit renyah.'],
                ['nama' => 'Pie Brownies', 'kategori' => 'Dessert', 'harga' => 3000, 'stok' => 10, 'deskripsi' => 'Pie brownies cokelat pekat untuk pecinta manis.'],
                ['nama' => 'Pangsit Goreng', 'kategori' => 'Camilan', 'harga' => 1000, 'stok' => 4, 'deskripsi' => 'Pangsit goreng renyah, camilan hemat favorit.'],
                ['nama' => 'Agar Agar', 'kategori' => 'Minuman', 'harga' => 1000, 'stok' => 40, 'deskripsi' => 'Agar-agar manis dingin dengan sirup gula.'],
                ['nama' => 'Bola Bola Susu', 'kategori' => 'Minuman', 'harga' => 1000, 'stok' => 5, 'deskripsi' => 'Minuman bola-bola susu yang menyegarkan.'],
                ['nama' => 'Risol Coklat', 'kategori' => 'Camilan', 'harga' => 3000, 'stok' => 26, 'deskripsi' => 'Risol manis dengan isian cokelat lumer.'],
                ['nama' => 'Dimsum', 'kategori' => 'Camilan', 'harga' => 3000, 'stok' => 0, 'deskripsi' => 'Dimsum ayam kukus dengan saus kecap.'],
                ['nama' => 'Nanas', 'kategori' => 'Buah Segar', 'harga' => 3000, 'stok' => 15, 'deskripsi' => 'Potongan nanas madu segar dan manis.'],
                ['nama' => 'Semangka', 'kategori' => 'Buah Segar', 'harga' => 3000, 'stok' => 12, 'deskripsi' => 'Semangka merah potong dingin tanpa biji.'],
                ['nama' => 'Pisang Tepung Panir Coklat', 'kategori' => 'Dessert', 'harga' => 3000, 'stok' => 18, 'deskripsi' => 'Pisang balut tepung panir dengan siraman cokelat.'],
                ['nama' => 'Pisang Tepung Panir Matcha', 'kategori' => 'Dessert', 'harga' => 3000, 'stok' => 3, 'deskripsi' => 'Pisang panir dengan saus matcha lembut.'],
            ],
            'Kantin Ayam' => [
                ['nama' => 'Paketan Ayam + Nasi', 'kategori' => 'Makanan Berat', 'harga' => 12000, 'stok' => 20, 'deskripsi' => 'Ayam goreng, nasi hangat, sambal, dan lalapan.'],
                ['nama' => 'Ayam Goreng', 'kategori' => 'Makanan Berat', 'harga' => 7000, 'stok' => 25, 'deskripsi' => 'Potongan ayam goreng gurih dengan bumbu meresap.'],
            ],
            'Kantin Makanan Berat' => [
                ['nama' => 'Seblak', 'kategori' => 'Makanan Berat', 'harga' => 7000, 'stok' => 0, 'deskripsi' => 'Seblak kuah pedas dengan kerupuk, telur, dan sayur.'],
                ['nama' => 'Mie Tek Tek', 'kategori' => 'Makanan Berat', 'harga' => 7000, 'stok' => 14, 'deskripsi' => 'Mie goreng tek tek dengan telur dan sayuran.'],
                ['nama' => 'Kwetiaw Tek Tek', 'kategori' => 'Makanan Berat', 'harga' => 7000, 'stok' => 10, 'deskripsi' => 'Kwetiaw kenyal tumis kecap dengan telur.'],
                ['nama' => 'Batagor', 'kategori' => 'Makanan Berat', 'harga' => 7000, 'stok' => 21, 'deskripsi' => 'Batagor goreng dengan bumbu kacang dan kecap.'],
            ],
            'Kantin Baso' => [
                ['nama' => 'Baso', 'kategori' => 'Makanan Berat', 'harga' => 10000, 'stok' => 30, 'deskripsi' => 'Baso sapi kuah kaldu hangat dengan mie dan sayur.'],
                ['nama' => 'Mie Ayam', 'kategori' => 'Makanan Berat', 'harga' => 10000, 'stok' => 22, 'deskripsi' => 'Mie ayam dengan topping ayam kecap dan pangsit.'],
                ['nama' => 'Pangsit Chili Oil', 'kategori' => 'Makanan Berat', 'harga' => 8000, 'stok' => 16, 'deskripsi' => 'Pangsit rebus dengan saus chili oil gurih pedas.'],
            ],
        ];

        $menus = [];
        foreach ($data as $namaKantin => $items) {
            foreach ($items as $item) {
                if ($item['nama'] === 'Agar Agar') {
                    Menu::where('kantin_id', $kantins[$namaKantin]->id)
                        ->where('nama_menu', 'Ager')
                        ->update(['nama_menu' => 'Agar Agar']);
                }

                $menus[] = Menu::updateOrCreate(
                    [
                        'kantin_id' => $kantins[$namaKantin]->id,
                        'nama_menu' => $item['nama'],
                    ],
                    [
                        'kategori_menu_id' => $kategoris[$item['kategori']]->id,
                        'deskripsi' => $item['deskripsi'],
                        'harga' => $item['harga'],
                        'stok' => $item['stok'],
                        'foto' => null,
                        'tersedia' => true,
                    ]
                );
            }
        }

        return $menus;
    }

    /**
     * @param  array<int, Murid>  $murids
     * @param  array<int, Menu>  $menus
     */
    protected function seedFavorit(array $murids, array $menus): void
    {
        $favorit = collect($menus)
            ->filter(fn (Menu $menu): bool => in_array($menu->nama_menu, [
                'Kebab',
                'Pisang Tepung Panir Coklat',
                'Paketan Ayam + Nasi',
                'Baso',
            ], true))
            ->pluck('id')
            ->all();

        $murids[0]->menuFavorit()->sync($favorit);
    }

    /**
     * @param  array{utama: Admin, wakil: Admin}  $admins
     * @param  array<string, Kantin>  $kantins
     */
    protected function seedPengumuman(array $admins, array $kantins): void
    {
        $hariIni = Carbon::today();

        $data = [
            [
                'judul' => 'Jam Operasional Kantin Selama Pekan Ujian',
                'kantin_id' => null,
                'isi' => 'Selama pekan ujian, seluruh kantin membuka layanan mulai pukul 06.30 hingga 15.00 WIB. Mohon menjaga ketertiban dan kebersihan area makan bersama.',
                'tanggal_mulai' => $hariIni->copy()->subDays(2),
                'tanggal_berakhir' => $hariIni->copy()->addDays(5),
                'status' => 'terbit',
            ],
            [
                'judul' => 'Menu Baru: Pisang Tepung Panir Matcha',
                'kantin_id' => $kantins['Kantin Utama']->id,
                'isi' => 'Mulai hari ini, Kantin Utama menghadirkan Pisang Tepung Panir Matcha. Rasa manis lembut dengan aroma matcha, tersedia terbatas setiap hari.',
                'tanggal_mulai' => $hariIni->copy()->subDay(),
                'tanggal_berakhir' => $hariIni->copy()->addDays(7),
                'status' => 'terbit',
            ],
            [
                'judul' => 'Promo Paketan Ayam + Nasi',
                'kantin_id' => $kantins['Kantin Ayam']->id,
                'isi' => 'Paketan ayam plus nasi tetap Rp12.000 dengan porsi ayam lebih besar selama bulan ini. Cocok untuk makan siang setelah olahraga.',
                'tanggal_mulai' => $hariIni->copy()->subDays(3),
                'tanggal_berakhir' => $hariIni->copy()->addDays(10),
                'status' => 'terbit',
            ],
            [
                'judul' => 'Seblak Sedang Kosong',
                'kantin_id' => $kantins['Kantin Makanan Berat']->id,
                'isi' => 'Stok seblak hari ini sudah habis. Silakan pilih mie tek tek, kwetiaw, atau batagor. Seblak akan tersedia kembali besok pagi.',
                'tanggal_mulai' => $hariIni->copy(),
                'tanggal_berakhir' => $hariIni->copy()->addDay(),
                'status' => 'terbit',
            ],
            [
                'judul' => 'Baso Sapi Segar Setiap Pagi',
                'kantin_id' => $kantins['Kantin Baso']->id,
                'isi' => 'Baso sapi dibuat segar setiap pagi dengan daging pilihan. Kuah kaldu dimasak perlahan tanpa penyedap berlebih.',
                'tanggal_mulai' => $hariIni->copy()->subDays(4),
                'tanggal_berakhir' => $hariIni->copy()->addDays(14),
                'status' => 'terbit',
            ],
            [
                'judul' => 'Pemeliharaan Stan Bulan Lalu',
                'kantin_id' => $kantins['Kantin Utama']->id,
                'isi' => 'Pemeliharaan rutin stan telah selesai dilakukan. Terima kasih atas kesabaran seluruh warga sekolah.',
                'tanggal_mulai' => $hariIni->copy()->subDays(30),
                'tanggal_berakhir' => $hariIni->copy()->subDays(24),
                'status' => 'arsip',
            ],
        ];

        foreach ($data as $index => $payload) {
            PengumumanKantin::updateOrCreate(
                ['judul' => $payload['judul']],
                [
                    ...$payload,
                    'admin_id' => $index === 0 ? $admins['utama']->id : $admins['wakil']->id,
                ]
            );
        }
    }

    /**
     * @param  array<string, Kantin>  $kantins
     * @param  array<string, PengelolaKantin>  $pengelolas
     */
    protected function seedJadwalPiket(array $kantins, array $pengelolas): void
    {
        $hariIni = Carbon::today();
        $statusHariIni = ['hadir', 'hadir', 'terjadwal', 'hadir'];

        $index = 0;
        foreach ($pengelolas as $namaKantin => $pengelola) {
            $jadwal = [
                [$hariIni->copy()->subDay(), 'hadir'],
                [$hariIni->copy(), $statusHariIni[$index]],
                [$hariIni->copy()->addDay(), 'terjadwal'],
                [$hariIni->copy()->addDays(2), 'terjadwal'],
            ];

            foreach ($jadwal as [$tanggal, $status]) {
                JadwalPiketKantin::updateOrCreate(
                    [
                        'pengelola_kantin_id' => $pengelola->id,
                        'tanggal' => $tanggal->toDateString(),
                        'jam_mulai' => '06:30:00',
                    ],
                    [
                        'kantin_id' => $kantins[$namaKantin]->id,
                        'jam_selesai' => '14:30:00',
                        'status' => $status,
                        'catatan' => $status === 'hadir' ? 'Menjaga stan dan melayani pembayaran tunai.' : 'Dijadwalkan oleh admin sekolah.',
                    ]
                );
            }

            $index++;
        }
    }

    /**
     * @param  array<int, BahanBaku>  $bahanBaku
     * @param  array<string, PengelolaKantin>  $pengelolas
     */
    protected function seedLogBahanBaku(array $bahanBaku, array $pengelolas): void
    {
        $bahanIds = collect($bahanBaku)->pluck('id')->all();
        LogBahanBaku::query()->whereIn('bahan_baku_id', $bahanIds)->delete();

        $pengelolaByKantin = collect($pengelolas)->keyBy('kantin_id');

        foreach ($bahanBaku as $bahan) {
            $pengelola = $pengelolaByKantin->get($bahan->kantin_id);

            $stokSekarang = (float) $bahan->stok;
            $masuk = 12.0;
            $stokAwal = max(0.0, $stokSekarang - 5.0);
            $keluar = $masuk - ($stokSekarang - $stokAwal);

            LogBahanBaku::create([
                'bahan_baku_id' => $bahan->id,
                'pengelola_kantin_id' => $pengelola?->id,
                'jenis' => 'masuk',
                'jumlah' => $masuk,
                'stok_sebelum' => $stokAwal,
                'stok_sesudah' => $stokAwal + $masuk,
                'keterangan' => 'Penerimaan pasokan rutin dari pemasok.',
                'tanggal' => now()->subDays(10)->setTime(8, 15),
            ]);

            LogBahanBaku::create([
                'bahan_baku_id' => $bahan->id,
                'pengelola_kantin_id' => $pengelola?->id,
                'jenis' => 'keluar',
                'jumlah' => $keluar,
                'stok_sebelum' => $stokAwal + $masuk,
                'stok_sesudah' => $stokAwal + $masuk - $keluar,
                'keterangan' => 'Pemakaian produksi harian kantin.',
                'tanggal' => now()->subDays(3)->setTime(13, 40),
            ]);
        }
    }

    /**
     * @param  array<string, Kantin>  $kantins
     * @param  array<string, Pemasok>  $pemasoks
     * @param  array<int, BahanBaku>  $bahanBaku
     */
    protected function seedSetoran(array $kantins, array $pemasoks, array $bahanBaku): void
    {
        $bahanByKantin = collect($bahanBaku)->groupBy('kantin_id');
        $nomor = 1;

        foreach ($kantins as $kantin) {
            $items = $bahanByKantin->get($kantin->id, collect())->take(2)->values();

            foreach ($items as $index => $bahan) {
                $jumlah = 8 + ($nomor % 5);
                $harga = (float) $bahan->harga_satuan;
                $status = $index === 0 ? 'lunas' : 'belum_lunas';

                SetoranPemasok::updateOrCreate(
                    ['kode_setoran' => sprintf('SET-DEMO-%02d', $nomor)],
                    [
                        'pemasok_id' => $bahan->pemasok_id ?? $pemasoks['Pemasok Bahan Kering']->id,
                        'kantin_id' => $kantin->id,
                        'bahan_baku_id' => $bahan->id,
                        'tanggal_setor' => now()->subDays(12 - $nomor)->toDateString(),
                        'jumlah' => $jumlah,
                        'harga_satuan' => $harga,
                        'total_harga' => $jumlah * $harga,
                        'status_pembayaran' => $status,
                        'catatan' => $status === 'lunas'
                            ? 'Pembayaran tunai diterima saat serah terima barang.'
                            : 'Menunggu pembayaran pada akhir pekan.',
                    ]
                );

                $nomor++;
            }
        }
    }

    /**
     * @param  array<string, Kantin>  $kantins
     * @param  array<string, PengelolaKantin>  $pengelolas
     * @param  array<int, Menu>  $menus
     */
    protected function seedTransaksi(array $kantins, array $pengelolas, array $menus): void
    {
        $menusByKantin = collect($menus)->groupBy('kantin_id');
        $urutanKantin = [
            'Kantin Utama' => 15,
            'Kantin Ayam' => 6,
            'Kantin Makanan Berat' => 8,
            'Kantin Baso' => 7,
        ];

        $kodes = [];
        $nomor = 0;
        $now = Carbon::now();

        foreach ($urutanKantin as $namaKantin => $jumlahTransaksi) {
            $kantin = $kantins[$namaKantin];
            $pengelola = $pengelolas[$namaKantin];
            $daftarMenu = $menusByKantin->get($kantin->id)->values();

            for ($i = 0; $i < $jumlahTransaksi; $i++) {
                $nomor++;
                $kode = sprintf('TRX-DEMO-%03d', $nomor);
                $kodes[] = $kode;

                $hariLalu = match (true) {
                    $nomor >= 34 => 0, // tiga transaksi hari ini agar dashboard langsung hidup
                    $nomor >= 31 => 1, // tiga transaksi kemarin untuk pembanding omzet
                    default => 13 - intdiv($nomor - 1, 3),
                };

                $tanggal = $now->copy()
                    ->subDays($hariLalu)
                    ->setTime(
                        $hariLalu === 0 ? 6 + ($nomor % 3) : 7 + (($nomor * 3) % 8),
                        $hariLalu === 0 ? 10 + ($nomor % 3) * 5 : ($nomor * 7) % 60
                    );

                $status = in_array($nomor, [11, 29], true) ? 'dibatalkan' : 'selesai';

                $detailCount = 1 + ($nomor % 3);
                $detailRows = [];
                $total = 0.0;

                for ($j = 0; $j < $detailCount; $j++) {
                    /** @var Menu $menu */
                    $menu = $daftarMenu[($nomor * 2 + $j) % $daftarMenu->count()];
                    $jumlah = 1 + (($nomor + $j) % 2);
                    $subtotal = (float) $menu->harga * $jumlah;
                    $total += $subtotal;

                    $detailRows[] = [
                        'menu_id' => $menu->id,
                        'jumlah' => $jumlah,
                        'harga_satuan' => (float) $menu->harga,
                        'subtotal' => $subtotal,
                        'catatan' => null,
                    ];
                }

                $transaksi = TransaksiPenjualan::updateOrCreate(
                    ['kode_transaksi' => $kode],
                    [
                        'kantin_id' => $kantin->id,
                        'murid_id' => null,
                        'pengelola_kantin_id' => $pengelola->id,
                        'tanggal_transaksi' => $tanggal,
                        'total_harga' => $total,
                        'metode_pembayaran' => 'tunai',
                        'status' => $status,
                        'catatan' => $status === 'dibatalkan'
                            ? 'Dibatalkan karena pelanggan membatalkan pesanan sebelum menyantap.'
                            : 'Pembayaran tunai di kasir kantin.',
                    ]
                );

                DetailPenjualan::query()->where('transaksi_penjualan_id', $transaksi->id)->delete();

                foreach ($detailRows as $row) {
                    DetailPenjualan::create([
                        'transaksi_penjualan_id' => $transaksi->id,
                        ...$row,
                    ]);
                }
            }
        }

        // Bersihkan sisa transaksi demo lama yang tidak lagi termasuk rangkaian.
        TransaksiPenjualan::query()
            ->where('kode_transaksi', 'like', 'TRX-DEMO-%')
            ->whereNotIn('kode_transaksi', $kodes)
            ->delete();
    }
}
