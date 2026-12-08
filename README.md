# KantinKita

Sistem informasi kantin sekolah untuk **Admin Sekolah**, **Pengelola Kantin**, dan **Murid**. Aplikasi berjalan dengan alur **tunai di kasir**: murid melihat ketersediaan stok secara langsung, tanpa saldo, keranjang, checkout, atau QRIS.

Dibangun dengan **Laravel 13.44.1**, **PHP 8.3**, **Tailwind CSS 4**, **Alpine.js 3**, **Chart.js 4**, dan **Vite 8**.

## Fitur utama

- **Murid** — papan stok langsung (auto-refresh 30 detik), pencarian & filter, favorit dengan animasi, pengumuman, status buka/tutup kantin, mode terang/gelap.
- **Pengelola** — kasir tunai, struk ber-QR, verifikasi struk, pembatalan dengan pengembalian stok, CRUD menu + foto, bahan baku & log, setoran pemasok, jadwal piket, ekspor laporan kantin sendiri.
- **Admin** — dashboard agregat semua kantin, 8 CRUD master, laporan global dengan filter, ekspor PDF/Excel, proteksi data yang sudah direferensikan.
- **Kualitas** — 3 guard peran, FormRequest, policy scoping kantin, transaksi database dengan `lockForUpdate`, 404/403/419/500 yang konsisten, 28 tes otomatis.

## Kebutuhan

- PHP ≥ 8.3 dengan ekstensi `pdo_mysql`/`pdo_sqlite`, `gd`, `zip`, `mbstring`, `fileinfo`, `openssl`
- Composer
- Node.js & npm

## Instalasi

```powershell
composer install
npm install
Copy-Item .env.example .env
php artisan key:generate
```

Atur database di `.env`:

**MySQL**
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=KantinKita
DB_USERNAME=root
DB_PASSWORD=
```

**SQLite**
```env
DB_CONNECTION=sqlite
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

Buka `http://127.0.0.1:8000`.

## Akun demo

| Peran | Kredensial |
|---|---|
| Admin | `admin@kantinkita.sch.id` / `password123` |
| Pengelola Kantin Utama | `pengelola1@kantinkita.sch.id` / `password123` |
| Pengelola Kantin Ayam | `pengelola2@kantinkita.sch.id` / `password123` |
| Pengelola Kantin Makanan Berat | `pengelola3@kantinkita.sch.id` / `password123` |
| Pengelola Kantin Baso | `pengelola4@kantinkita.sch.id` / `password123` |
| Murid | NIS `2026001` / `password123` |

## Pengujian

```powershell
php artisan test
php artisan route:list --except-vendor
```

## Dokumentasi

Laporan akhir lengkap — checklist, kepatuhan PRD, skenario demo, usulan skema, dan asumsi — ada di [LAPORAN-AKHIR.md](LAPORAN-AKHIR.md).
