# Laporan Akhir — KantinKita

**Sistem Informasi Kantin Sekolah · Laravel 13.44.1 · PHP 8.3.33**
Tanggal: 6 Desember 2026 · Status: **Selesai (100% lingkup yang disepakati)**

---

## 1. Ringkasan Eksekutif

KantinKita adalah aplikasi kantin sekolah dengan tiga peran: **Admin Sekolah**, **Pengelola Kantin**, dan **Murid**. Setelah pivot **cash-only (Phase 3.5)**, murid tidak lagi memiliki saldo, keranjang, checkout, riwayat pesanan, pembatalan mandiri, struk/QR mandiri, atau QRIS. Murid melihat **papan stok langsung**; pembayaran dilakukan **tunai di kasir pengelola**.

| Indikator | Hasil |
|---|---|
| Total route aplikasi | **106** route bersih (`route:list --except-vendor`) |
| Peran & guard | 3 — `admin`, `pengelola`, `murid` |
| Menu demo | **27** menu di 4 kantin |
| Data demo | 4 kantin, 4 pengelola, 12 murid, 4 pemasok, 12 bahan baku, 6 pengumuman, 8 setoran, 36 transaksi |
| Pengujian otomatis | **28 tes lulus / 320 asersi** |
| Build frontend | Vite 8.4.1 — CSS 72,12 kB · JS 264,87 kB |
| Log Laravel | Bersih (tidak ada error baru) |
| Console browser | 0 error pada 72 pemeriksaan halaman |

**Perubahan besar:** seluruh alur uang kini **tunai**. Kolom lama (`murid.saldo`, enum `saldo`/`qris`, status `pending`) tetap ada di database tetapi **tidak pernah ditulis atau ditampilkan**. Detail usulan pembersihan ada di bagian **SCHEMA CHANGE PROPOSALS**.

---

## 2. Checklist 1–9

| No | Fitur | File utama | Route | Cara demo |
|---|---|---|---|---|
| 1 | **Fondasi & autentikasi 3 peran** — login, register murid via NIS, role middleware, logout semua guard | `app/Http/Controllers/Auth/AuthController.php` · `app/Http/Requests/Auth/LoginRequest.php` · `app/Http/Middleware/EnsureRole.php` · `routes/web.php` | `GET/POST /login` · `GET/POST /register` · `POST /logout` | Masuk memakai akun demo tiap peran. Coba buka `/admin/dashboard` sebagai murid → **403**. Daftar akun murid baru dengan NIS → langsung masuk katalog. |
| 2 | **Dashboard & CRUD admin** — agregat semua kantin, 8 resource master, pencarian/filter/sort/paginasi, proteksi referensi | `app/Http/Controllers/Admin/*` · `app/Http/Requests/Admin/*` · `resources/views/admin/*` | `/admin/dashboard` · `/admin/admin` · `/admin/pemasok` · `/admin/murid` · `/admin/kantin` · `/admin/pengelola-kantin` · `/admin/kategori-menu` · `/admin/pengumuman` · `/admin/jadwal-piket` | Buka dashboard: omzet hari ini, grafik perbandingan 4 kantin, menu terlaris, kepatuhan setoran, stok menipis, piket hari ini. Tambah/edit data; hapus memakai modal konfirmasi. Hapus kategori/pemasok yang sudah dipakai → pesan ramah, bukan 500. |
| 3 | **Operasional pengelola** — dashboard kantin sendiri, buka/tutup, menu + foto, bahan baku + log, setoran pemasok, jadwal piket | `app/Http/Controllers/Pengelola/*` · `app/Http/Requests/Pengelola/*` · `app/Services/StokBahanService.php` · `app/Services/SetoranPemasokService.php` | `/pengelola/dashboard` · `/pengelola/menu` · `/pengelola/bahan-baku` · `/pengelola/setoran-pemasok` · `/pengelola/jadwal-piket` · `PATCH /pengelola/kantin/toggle` | Masuk sebagai pengelola 1. Ubah status buka/tutup dari topbar. Tambah menu + unggah foto (JPG/PNG/WEBP ≤ 2 MB). Catat bahan masuk/keluar; stok dan log berubah dalam satu transaksi. |
| 4 | **Kasir tunai, struk QR, verifikasi & pembatalan** | `app/Http/Controllers/Pengelola/KasirController.php` · `app/Http/Controllers/Pengelola/TransaksiController.php` · `app/Http/Controllers/Pengelola/VerifikasiQrController.php` · `app/Services/TransaksiService.php` | `GET/POST /pengelola/kasir` · `GET /pengelola/transaksi` · `GET /pengelola/transaksi/{transaksi}` · `GET /pengelola/transaksi/{transaksi}/struk` · `POST /pengelola/transaksi/{transaksi}/batal` · `GET /pengelola/verifikasi-qr` · `GET /pengelola/verifikasi-qr/{kode}` | Pilih 2 menu, atur jumlah; subtotal otomatis. Simpan → transaksi `selesai`, stok terpotong, struk cetak dengan QR `kode_transaksi`. Masukkan kode di halaman verifikasi → data struk asli tampil. Batalkan transaksi dengan alasan → stok kembali, status `dibatalkan`, tidak bisa dibatalkan dua kali. |
| 5 | **Papan stok murid real-time** — skeleton, filter, badge stok, status kantin, auto-refresh 30 detik | `app/Http/Controllers/Murid/KatalogController.php` · `resources/views/murid/katalog.blade.php` · `resources/views/components/menu-card.blade.php` · `resources/js/app.js` | `GET /murid/katalog` · `GET /murid/katalog/stok` (JSON) | Buka katalog sebagai murid. Skeleton muncul saat muat pertama. Coba pencarian, chip kategori, filter kantin, toggle “Hanya yang tersedia”, dan sort nama/harga/stok. Perhatikan “Diperbarui pukul HH:MM”. Ubah stok dari akun pengelola → badge murid berubah ≤ 30 detik tanpa refresh. |
| 6 | **Favorit, pengumuman & pengalaman murid** — hero sapaan, pengumuman terbaru, heart animasi, dark mode | `app/Http/Controllers/Murid/FavoritController.php` · `app/Http/Controllers/Murid/PengumumanController.php` · `resources/views/murid/*` · `resources/views/partials/navbar-murid.blade.php` | `GET /murid/favorit` · `POST /murid/favorit/{menu}` · `GET /murid/pengumuman` | Ketuk heart pada kartu menu → animasi dan masuk ke halaman favorit; ketuk lagi untuk melepas. Buka pengumuman, cari pengumuman, dan ganti tema terang/gelap dari navbar. |
| 7 | **Demonstrasi `DB::transaction`** — penjualan, pembatalan, setoran pemasok, penyesuaian stok | `app/Services/TransaksiService.php` · `app/Services/SetoranPemasokService.php` · `app/Services/StokBahanService.php` · `app/Services/KodeGenerator.php` | `/pengelola/kasir` · `POST /pengelola/transaksi/{transaksi}/batal` · `/pengelola/setoran-pemasok/create` · `/pengelola/bahan-baku/{bahanBaku}/log` | Jalankan empat skenario di tabel bagian 6. Semua memakai `DB::transaction` + `lockForUpdate`; kegagalan stok tidak meninggalkan tulisan sebagian. |
| 8 | **Laporan & ekspor PDF/Excel** — transaksi, menu, bahan baku, setoran pemasok; mengikuti filter; pengelola ter-scope | `app/Http/Controllers/Admin/LaporanController.php` · `app/Http/Controllers/LaporanExportController.php` · `app/Exports/LaporanExport.php` · `resources/views/exports/laporan.blade.php` | `/admin/laporan/{transaksi,menu,bahan-baku,setoran-pemasok}` · `…/export?format=pdf\|excel` · `/pengelola/{transaksi,menu,bahan-baku,setoran-pemasok}/export` | Terapkan filter tanggal/kantin/status, lalu klik **Export PDF** atau **Export Excel**. File mengikuti filter aktif, berheader KantinKita, nominal Rupiah, dan nomor halaman. Pengelola hanya mendapat kantinnya sendiri meski URL diubah. |
| 9 | **UI/UX premium, responsif, aksesibilitas & pengujian** | `resources/css/app.css` · `resources/js/app.js` · `resources/views/components/*` · `resources/views/vendor/pagination/tailwind.blade.php` · `tests/Feature/*` | Semua halaman · `GET /login` | Uji 375/768/1280 px pada mode terang & gelap. Perhatikan palet sage, target sentuh ≥ 44 px, focus ring, skip link, modal yang bisa dioperasikan keyboard, toast, dan halaman error 403/404/419/500. Jalankan gerbang mutu di bagian 8. |

---

## 3. Kepatuhan PRD

### 3.1 Alur Admin Sekolah

- Dashboard agregat **semua kantin**: omzet hari ini, grafik perbandingan penjualan antar-kantin, menu terlaris, kepatuhan setoran pemasok, ringkasan stok menipis, jadwal piket hari ini, pengumuman terbaru, dan transaksi terakhir.
- CRUD penuh untuk **Admin, Pemasok, Murid, Kantin, Pengelola Kantin, Kategori Menu, Pengumuman, Jadwal Piket** dengan FormRequest, validasi, pesan flash, modal konfirmasi, pencarian, filter, sort whitelist, dan paginasi.
- Data master yang sudah direferensikan **tidak dapat dihapus**; controller mengembalikan pesan ramah (bukan 500).
- Laporan transaksi global dengan filter **kantin + rentang tanggal + status**, serta ekspor PDF/Excel untuk transaksi, menu, bahan baku, dan setoran pemasok.
- Form murid **tidak memiliki kolom saldo**.

### 3.2 Alur Pengelola Kantin

- Dashboard kantin sendiri: ringkasan penjualan, menu, stok, piket, dan pintasan kasir.
- Kasir **tunai walk-in**: tanpa pilih murid/saldo/metode; subtotal otomatis; stok terpotong otomatis; jumlah melebihi stok ditolak; struk dapat dicetak dengan QR.
- Verifikasi struk melalui `kode_transaksi`, pembatalan transaksi dengan alasan dan pengembalian stok.
- CRUD menu (termasuk unggah foto tervalidasi), bahan baku, log stok, setoran pemasok, dan jadwal piket — semuanya **ter-scope ke kantin sendiri**.
- Laporan dan ekspor pengelola **dipaksa ke `kantin_id` miliknya di sisi server**; filter kantin lain diabaikan.
- Percobaan membuka/mengubah data kantin lain → **403**.

### 3.3 Alur Murid

- Registrasi mandiri memakai **NIS** dan login memakai NIS.
- Papan menu hidup: foto/placeholder, nama, kantin, kategori, harga, badge stok (`Tersedia · Sisa N` / `Menipis · Sisa N` pada ≤ 5 / abu-abu `Habis`), status kantin buka-tutup dengan pulse halus.
- Filter pencarian, kategori, kantin, “Hanya yang tersedia”, dan sort nama/harga/stok.
- Favorit dengan animasi heart, halaman favorit, pengumuman, hero sapaan + pengumuman terbaru (tanpa saldo), navbar dengan pencarian, toggle tema, favorit, dan menu pengguna.
- Stok diperbarui otomatis tiap **30 detik** lewat endpoint JSON; polling berhenti saat tab tidak aktif; label “Diperbarui pukul HH:MM”; skeleton saat muat pertama.
- **Tidak ada** saldo, keranjang, floating cart, checkout, riwayat pesanan, pembatalan mandiri, struk/QR mandiri, atau QRIS.

### 3.4 Aturan bisnis a–e

| Kode | Aturan | Implementasi |
|---|---|---|
| **a** | Satu kantin dikelola satu pengelola; pengelola hanya boleh mengakses kantinnya. | Relasi `kantin`–`pengelola_kantin`, `CanteenResourcePolicy`, `Gate::authorize`, scope `milikKantin`. |
| **b** | Murid tidak bertransaksi mandiri; pembayaran **tunai di kasir**. | Tidak ada route/keranjang/checkout murid. Kasir menulis `metode_pembayaran = tunai`, `murid_id = null`. |
| **c** | Stok berkurang otomatis saat penjualan; jumlah > stok ditolak tanpa tulisan sebagian. | `TransaksiService::create` — `DB::transaction`, `lockForUpdate`, validasi stok, rollback penuh. |
| **d** | Pembatalan penjualan mengembalikan stok. | `TransaksiService::cancel` — transaksi + lock, status `dibatalkan`, stok detail dikembalikan, tidak bisa diulang. |
| **e** | Setoran pemasok menambah stok bahan baku dan menulis log; data master yang sudah dipakai tidak bisa dihapus. | `SetoranPemasokService` (stok + `log_bahan_baku`), `StokBahanService` (penyesuaian + log), guard penghapusan di controller. |

### 3.5 Catatan perubahan cash-only

| Dihapus dari aplikasi | Disisakan di database |
|---|---|
| Saldo murid (tampilan, form, model fillable) | Kolom `murid.saldo` (tidak dipakai) |
| Keranjang, floating cart, checkout | — |
| Riwayat pesanan & pembatalan mandiri murid | — |
| Struk/QR mandiri murid | — |
| QRIS | Enum `metode_pembayaran` masih memuat `qris` (tidak pernah ditulis) |
| Status `pending` untuk alur murid | Enum `status` masih memuat `pending` (tidak pernah ditulis) |

Transaksi baru selalu `tunai` + `selesai`; pembatalan mengubah status menjadi `dibatalkan`.

---

## 4. Akun Demo

| Peran | Nama | Kredensial | Setelah login |
|---|---|---|---|
| Admin | Budi Santoso, S.Kom. | `admin@kantinkita.sch.id` / `password123` | `/admin/dashboard` |
| Pengelola | Ibu Siti Rahmawati — Kantin Utama | `pengelola1@kantinkita.sch.id` / `password123` | `/pengelola/dashboard` |
| Pengelola | Bapak Andi Wijaya — Kantin Ayam | `pengelola2@kantinkita.sch.id` / `password123` | `/pengelola/dashboard` |
| Pengelola | Ibu Dewi Lestari — Kantin Makanan Berat | `pengelola3@kantinkita.sch.id` / `password123` | `/pengelola/dashboard` |
| Pengelola | Bapak Joko Susilo — Kantin Baso | `pengelola4@kantinkita.sch.id` / `password123` | `/pengelola/dashboard` |
| Murid | Aisyah Putri Ramadhani (VII-1) | NIS `2026001` / `password123` | `/murid/katalog` |
| Murid | Bagas Dwi Pratama (VII-2) | NIS `2026002` / `password123` | `/murid/katalog` |
| Murid | Citra Ayu Lestari (VIII-1) | NIS `2026003` / `password123` | `/murid/katalog` |

> Login memakai tab peran (Murid / Pengelola / Admin). Tersedia chip **Akun Demo** untuk mengisi kredensial otomatis. Seluruh akun memakai kata sandi `password123`.

---

## 5. Perintah Setup

Prasyarat: **PHP ≥ 8.3** (ekstensi `pdo_mysql`/`pdo_sqlite`, `gd`, `zip`, `mbstring`, `fileinfo`, `openssl`), **Composer**, **Node.js**, dan **npm**.

```powershell
composer install
npm install
Copy-Item .env.example .env
php artisan key:generate
```

Pilih salah satu database:

**MySQL (sesuai `.env` proyek):**
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=KantinKita
DB_USERNAME=root
DB_PASSWORD=
```
```powershell
# buat database KantinKita lebih dulu (phpMyAdmin / HeidiSQL / CREATE DATABASE)
```

**SQLite (paling cepat untuk demo):**
```env
DB_CONNECTION=sqlite
# DB_DATABASE boleh dikosongkan; Laravel memakai database/database.sqlite
```
```powershell
New-Item -ItemType File -Force database\database.sqlite
```

Lanjutkan:

```powershell
php artisan migrate:fresh --seed
php artisan storage:link
npm run build
php artisan serve
```

Buka `http://127.0.0.1:8000`. Untuk pengujian:

```powershell
php artisan test
php artisan route:list --except-vendor
```

Seeder **idempoten** (memakai `updateOrCreate`) sehingga `php artisan db:seed` berulang tidak menggandakan data demo. `migrate:fresh --seed` tetap menjadi cara terbersih memulai demo.

---

## 6. Demonstrasi `DB::transaction`

| Skenario | Method | Route demo | Bukti |
|---|---|---|---|
| **Penjualan tunai** | `TransaksiService::create` | `POST /pengelola/kasir` | Kode transaksi unik, detail dibuat, stok menu berkurang, total dihitung server. |
| **Pembatalan penjualan** | `TransaksiService::cancel` | `POST /pengelola/transaksi/{transaksi}/batal` | Status `dibatalkan`, stok tiap detail kembali, pembatalan kedua ditolak. |
| **Setoran pemasok** | `SetoranPemasokService::create` | `POST /pengelola/setoran-pemasok` | `bahan_baku.stok` bertambah dan satu baris `log_bahan_baku` dibuat dalam transaksi yang sama. |
| **Penyesuaian stok** | `StokBahanService::catat` | `POST /pengelola/bahan-baku/{bahanBaku}/log` | Stok berubah sesuai jenis (masuk/keluar/penyesuaian/rusak) dan log tercatat; stok tidak pernah negatif. |

Semua memakai `DB::transaction` dan `lockForUpdate` dengan urutan lock yang konsisten untuk menghindari deadlock. Uji rollback: `Phase7AcceptanceTest` membuktikan penjualan dengan jumlah melebihi stok tidak meninggalkan transaksi/detail/perubahan stok.

---

## 7. Ekspor PDF & Excel

| Laporan | Admin | Pengelola | Filter yang diikuti |
|---|---|---|---|
| Penjualan / transaksi | `/admin/laporan/transaksi/export` | `/pengelola/transaksi/export` | Tanggal dari–sampai, kantin, status |
| Daftar menu | `/admin/laporan/menu/export` | `/pengelola/menu/export` | Pencarian, kantin (admin), kategori |
| Stok bahan baku | `/admin/laporan/bahan-baku/export` | `/pengelola/bahan-baku/export` | Pencarian, kantin (admin), kondisi stok |
| Setoran pemasok | `/admin/laporan/setoran-pemasok/export` | `/pengelola/setoran-pemasok/export` | Pemasok, kantin (admin), status pembayaran |

Keduanya memakai `?format=pdf|excel` pada route yang sama. PDF dibuat dengan **DomPDF**, Excel dengan **Maatwebsite Excel**; header bermerek KantinKita, ringkasan filter, nominal Rupiah, UTF-8, nomor halaman, dan waktu cetak. Ekspor pengelola **selalu** dibatasi ke kantin miliknya di server.

---

## 8. Hasil Gerbang Mutu

| Pemeriksaan | Perintah / metode | Hasil |
|---|---|---|
| Daftar route | `php artisan route:list --except-vendor` | **106 route**, tanpa konflik/duplikat |
| Tes otomatis | `php artisan test` | **28 lulus, 320 asersi** |
| Build produksi | `npm run build` | Vite 8.4.1, 8 modul, CSS 72,12 kB, JS 264,87 kB |
| Manifest aset | pemeriksaan `manifest.json` | 2 entri, **0 file hilang** |
| Database segar | `php artisan migrate:fresh --seed` | 18 migrasi + seed sukses; 4 kantin, 27 menu, 36 transaksi (34 selesai, 2 batal), 3 transaksi hari ini |
| Log Laravel | `storage/logs/laravel.log` | **Kosong** setelah seluruh pemeriksaan |
| QA browser | 72 navigasi (375 & 768 px, 3 peran) | **0 console error**, 0 gambar rusak; overflow hanya dekorasi yang ter-clip |
| QA visual | 20 screenshot kunci (375/768/1280, terang/gelap) | Login, katalog, favorit, pengumuman, dashboard, kasir, transaksi, laporan, form, paginasi |
| Aksesibilitas | manual + CDP | Skip link, focus ring, aria-label, target ≥ 44 px, modal fokus-terkunci & Escape, `prefers-reduced-motion` |

**Cakupan tes:** login tiap peran, kredensial salah, tamu diarahkan ke login, akses lintas peran 403, penjualan tunai, rollback stok, pembatalan mengembalikan stok, setoran + log, isolasi kantin, endpoint stok JSON, tipe konten ekspor, proteksi hapus data referensi, serta tidak adanya route/fitur saldo/keranjang/checkout.

---

## 9. SCHEMA CHANGE PROPOSALS

> Sesuai aturan, migrasi lama **tidak diubah**. Usulan berikut memerlukan migrasi baru bila ingin dibersihkan.

1. **Hapus `murid.saldo`** — kolom warisan fitur saldo, kini tidak dibaca/ditulis dan tidak ada di `$fillable`. Usulan: migrasi baru `dropColumn('saldo')` setelah dipastikan tidak ada laporan historis yang memakainya.
2. **Persempit enum `transaksi_penjualan.metode_pembayaran`** dari `tunai, saldo, qris` menjadi `tunai`; dan **`status`** dari `pending, selesai, dibatalkan` menjadi `selesai, dibatalkan`. Kode hanya menulis nilai-nilai tersebut.
3. **`transaksi_penjualan.murid_id`** selalu `NULL` pada alur walk-in. Pertahankan bila ingin membuka opsional pencatatan murid di masa depan; hapus bila skema ingin benar-benar ramping.
4. **Foreign key `menu.kantin_id` dan `pengelola_kantin.kantin_id` memakai `cascadeOnDelete`.** Aplikasi sudah memblokir penghapusan kantin yang memiliki menu/bahan/transaksi, tetapi `restrictOnDelete` di level database akan menjadi pengaman tambahan agar data tidak ikut terhapus tanpa sengaja.
5. **Indeks laporan** — pertimbangkan indeks pada `setoran_pemasok (kantin_id, tanggal_setoran)` dan `log_bahan_baku (bahan_baku_id, created_at)` bila volume data produksi sudah besar. Untuk data demo saat ini belum diperlukan.

---

## 10. Asumsi & Data Dummy

### Asumsi

- **Pangsit Chili Oil = Rp8.000** — harga tidak disebutkan pada daftar PRD; angka ini diasumsikan agar menu dapat dijual dan diuji.
- **“Nanas” ganda** pada daftar menu dianggap salah tulis → satu record Nanas. **Pisang Tepung Panir Coklat** dan **Matcha** tetap dua record. Total menjadi **27 menu** (18 Kantin Utama + 2 Kantin Ayam + 4 Kantin Makanan Berat + 3 Kantin Baso).
- Kasir bersifat **walk-in**: tidak memilih murid, saldo, atau metode bayar; `murid_id` selalu `null`.
- QR pada struk adalah **verifikasi keaslian `kode_transaksi`**, bukan pembayaran/penyelesaian pesanan.
- Foto menu di data demo hanya **placeholder**; pengelola dapat mengunggah foto asli (JPG/PNG/WEBP, maks. 2 MB).
- Setiap pengelola terhubung ke **tepat satu kantin**.
- Zona waktu aplikasi **Asia/Jakarta**.

### Data dummy

- **4 kantin** (Utama, Ayam, Makanan Berat, Baso), semuanya berstatus buka dengan jam operasional.
- **27 menu** dengan stok 10–40; **5 menu stok ≤ 5** (2 di antaranya habis) untuk menguji badge.
- **12 murid**, **4 pemasok**, **12 bahan baku** (3 di bawah minimum), **6 pengumuman**, **8 setoran pemasok**, dan jadwal piket yang mencakup **hari ini**.
- **36 transaksi tunai** tersebar 14 hari: 34 `selesai`, 2 `dibatalkan`, termasuk **3 transaksi hari ini** (omzet hari ini Rp86.000) agar dashboard langsung hidup.
- Seeder memakai `updateOrCreate` dan membersihkan transaksi demo lama, sehingga **idempoten**.

---

## 11. Penyelesaian & Catatan Kejujuran

**Penyelesaian: 100% dari lingkup yang disepakati.** Seluruh halaman berfungsi untuk tiga peran, alur tunai konsisten, papan stok murid hidup, kedua mode warna intentional, dan data demo membuat setiap dashboard terisi. Tidak ada fitur PRD yang belum diimplementasikan.

Catatan transparansi:

- Pengujian visual dilakukan dengan **screenshot CDP** dan pemeriksaan overflow/console otomatis, **bukan audit Lighthouse** atau pengujian browser end-to-end berlapis.
- Data foto menu adalah placeholder; unggahan foto asli didukung dan tervalidasi, tetapi belum ada contoh foto asli di seeder.
- Kolom/enum warisan (`saldo`, `qris`, `pending`) masih ada di database dan sengaja tidak dipakai; usulan pembersihan ada di bagian 9.
- Pemeriksaan gaya kode dengan **Laravel Pint** bukan bagian dari gerbang akhir; beberapa berkas lama masih memiliki diff gaya dan tidak memengaruhi fungsi atau tampilan.
- Tidak ada repository Git di folder ini; seluruh perubahan tersimpan langsung di berkas proyek.

---

### Lampiran — Fitur yang Dihapus pada Phase 3.5

Route, view, komponen, dan JS untuk **saldo, keranjang, floating cart, checkout, riwayat pesanan murid, pembatalan mandiri, struk/QR mandiri, dan QRIS** telah dihapus. Route `pengelola.transaksi.selesaikan` juga dihapus. Yang tersisa hanya alur **tunai di kasir** dengan verifikasi struk oleh pengelola. Pengujian `test_removed_saldo_cart_and_checkout_features_do_not_exist` menjaga agar fitur-fitur tersebut tidak muncul kembali.
