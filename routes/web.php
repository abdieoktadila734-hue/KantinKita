<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\KantinController;
use App\Http\Controllers\Admin\KategoriMenuController;
use App\Http\Controllers\Admin\JadwalPiketController as AdminJadwalPiketController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\MuridController;
use App\Http\Controllers\Admin\PemasokController;
use App\Http\Controllers\Admin\PengelolaKantinController;
use App\Http\Controllers\Admin\PengumumanController;
use App\Http\Controllers\Admin\RekapStokController as AdminRekapStokController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\LaporanExportController;
use App\Http\Controllers\Murid\FavoritController;
use App\Http\Controllers\Murid\KatalogController;
use App\Http\Controllers\Murid\PengumumanController as MuridPengumumanController;
use App\Http\Controllers\Pengelola\BahanBakuController as PengelolaBahanBakuController;
use App\Http\Controllers\Pengelola\DashboardController as PengelolaDashboardController;
use App\Http\Controllers\Pengelola\JadwalPiketController as PengelolaJadwalPiketController;
use App\Http\Controllers\Pengelola\KasirController as PengelolaKasirController;
use App\Http\Controllers\Pengelola\MenuController as PengelolaMenuController;
use App\Http\Controllers\Pengelola\RekapStokController as PengelolaRekapStokController;
use App\Http\Controllers\Pengelola\SetoranPemasokController as PengelolaSetoranPemasokController;
use App\Http\Controllers\Pengelola\TransaksiController as PengelolaTransaksiController;
use App\Http\Controllers\Pengelola\VerifikasiQrController;
use Illuminate\Support\Facades\Route;

// Halaman login satu pintu buat semua peran + daftar akun baru khusus murid
Route::get('/', [AuthController::class, 'home'])->name('home');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Portal Murid: lihat katalog menu, cek stok live, favorit, sama pengumuman
Route::middleware('role:murid')->prefix('murid')->name('murid.')->group(function (): void {
    Route::get('/katalog', [KatalogController::class, 'index'])->name('katalog');
    Route::get('/katalog/stok', [KatalogController::class, 'stok'])->name('katalog.stok');
    Route::get('/favorit', [FavoritController::class, 'index'])->name('favorit.index');
    Route::post('/favorit/{menu}', [FavoritController::class, 'toggle'])->name('favorit.toggle');
    Route::get('/pengumuman', [MuridPengumumanController::class, 'index'])->name('pengumuman.index');
});

// Panel Pengelola: urus jualan harian (kasir, stok, rekap, setoran, jadwal piket)
Route::middleware('role:pengelola')->prefix('pengelola')->name('pengelola.')->group(function (): void {
    Route::get('/dashboard', [PengelolaDashboardController::class, 'index'])->name('dashboard');
    Route::get('/rekap-stok', [PengelolaRekapStokController::class, 'index'])->name('rekap-stok.index');
    Route::post('/rekap-stok/simpan', [PengelolaRekapStokController::class, 'simpan'])->name('rekap-stok.simpan');
    Route::post('/rekap-stok', [PengelolaRekapStokController::class, 'mulai'])->name('rekap-stok.mulai');
    Route::post('/rekap-stok/{rekap}/istirahat-pertama', [PengelolaRekapStokController::class, 'istirahatPertama'])->name('rekap-stok.istirahat-pertama');
    Route::post('/rekap-stok/{rekap}/istirahat-kedua', [PengelolaRekapStokController::class, 'istirahatKedua'])->name('rekap-stok.istirahat-kedua');
    Route::patch('/rekap-stok/{rekap}/ulangi', [PengelolaRekapStokController::class, 'ulangiHitungan'])->name('rekap-stok.ulangi');
    Route::patch('/kantin/toggle', [PengelolaDashboardController::class, 'toggleKantin'])->name('kantin.toggle');

    Route::get('/kasir', [PengelolaKasirController::class, 'index'])->name('kasir.index');
    Route::post('/kasir', [PengelolaKasirController::class, 'store'])->name('kasir.store');

    Route::resource('menu', PengelolaMenuController::class)->except(['show']);
    Route::get('/menu/export', [LaporanExportController::class, 'menu'])->name('menu.export');

    Route::resource('bahan-baku', PengelolaBahanBakuController::class)
        ->parameters(['bahan-baku' => 'bahanBaku'])
        ->except(['show']);
    Route::get('/bahan-baku/export', [LaporanExportController::class, 'bahanBaku'])->name('bahan-baku.export');
    Route::get('/bahan-baku/{bahanBaku}/log', [PengelolaBahanBakuController::class, 'logForm'])->name('bahan-baku.log');
    Route::post('/bahan-baku/{bahanBaku}/log', [PengelolaBahanBakuController::class, 'logStore'])->name('bahan-baku.log.store');

    Route::resource('jadwal-piket', PengelolaJadwalPiketController::class)
        ->parameters(['jadwal-piket' => 'jadwalPiket'])
        ->except(['show']);

    Route::get('/transaksi', [PengelolaTransaksiController::class, 'index'])->name('transaksi.index');
    Route::get('/transaksi/export', [LaporanExportController::class, 'transaksi'])->name('transaksi.export');
    Route::get('/transaksi/{transaksi}', [PengelolaTransaksiController::class, 'show'])->name('transaksi.show');
    Route::get('/transaksi/{transaksi}/struk', [PengelolaTransaksiController::class, 'struk'])->name('transaksi.struk');
    Route::post('/transaksi/{transaksi}/batal', [PengelolaTransaksiController::class, 'batal'])->name('transaksi.batal');

    Route::get('/verifikasi-qr', [VerifikasiQrController::class, 'index'])->name('verifikasi.index');
    Route::get('/verifikasi-qr/{kode}', [VerifikasiQrController::class, 'show'])->name('verifikasi.show');

    Route::get('/setoran-pemasok', [PengelolaSetoranPemasokController::class, 'index'])->name('setoran-pemasok.index');
    Route::get('/setoran-pemasok/create', [PengelolaSetoranPemasokController::class, 'create'])->name('setoran-pemasok.create');
    Route::post('/setoran-pemasok', [PengelolaSetoranPemasokController::class, 'store'])->name('setoran-pemasok.store');
    Route::get('/setoran-pemasok/export', [LaporanExportController::class, 'setoranPemasok'])->name('setoran-pemasok.export');
    Route::patch('/setoran-pemasok/{setoran}/lunas', [PengelolaSetoranPemasokController::class, 'lunas'])->name('setoran-pemasok.lunas');
});

// Panel Admin: pantau semua kantin, cek rekap Kantin Utama, laporan, dan master data
Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/rekap-stok-kantin-utama', [AdminRekapStokController::class, 'index'])->name('rekap-stok.index');
    Route::patch('/rekap-stok-kantin-utama/{rekap}/terima', [AdminRekapStokController::class, 'terima'])->name('rekap-stok.terima');
    Route::patch('/rekap-stok-kantin-utama/{rekap}/pemasok/{pembayaran}/bayar', [AdminRekapStokController::class, 'bayarPemasok'])->name('rekap-stok.bayar-pemasok');
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::get('/laporan/transaksi', [LaporanController::class, 'transaksi'])->name('laporan.transaksi');
    Route::get('/laporan/transaksi/export', [LaporanExportController::class, 'transaksi'])->name('laporan.transaksi.export');
    Route::get('/laporan/menu', [LaporanController::class, 'menu'])->name('laporan.menu');
    Route::get('/laporan/menu/export', [LaporanExportController::class, 'menu'])->name('laporan.menu.export');
    Route::get('/laporan/bahan-baku', [LaporanController::class, 'bahanBaku'])->name('laporan.bahan-baku');
    Route::get('/laporan/bahan-baku/export', [LaporanExportController::class, 'bahanBaku'])->name('laporan.bahan-baku.export');
    Route::get('/laporan/setoran-pemasok', [LaporanController::class, 'setoranPemasok'])->name('laporan.setoran-pemasok');
    Route::get('/laporan/setoran-pemasok/export', [LaporanExportController::class, 'setoranPemasok'])->name('laporan.setoran-pemasok.export');

    Route::resource('admin', AdminController::class)->except(['show'])->parameters(['admin' => 'admin']);
    Route::resource('kantin', KantinController::class)->except(['show']);
    Route::resource('pengelola-kantin', PengelolaKantinController::class)
        ->except(['show'])
        ->parameters(['pengelola-kantin' => 'pengelolaKantin']);
    Route::resource('pemasok', PemasokController::class)->except(['show']);
    Route::resource('murid', MuridController::class)->except(['show']);
    Route::resource('kategori-menu', KategoriMenuController::class)
        ->except(['show'])
        ->parameters(['kategori-menu' => 'kategoriMenu']);
    Route::resource('pengumuman', PengumumanController::class)->except(['show']);
    Route::resource('jadwal-piket', AdminJadwalPiketController::class)
        ->parameters(['jadwal-piket' => 'jadwalPiket'])
        ->except(['show']);
});
