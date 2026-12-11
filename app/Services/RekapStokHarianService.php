<?php

namespace App\Services;

use App\Models\DetailRekapStokHarian;
use App\Models\Kantin;
use App\Models\Menu;
use App\Models\PengelolaKantin;
use App\Models\RekapStokHarian;
use App\Models\TransaksiPenjualan;
use DomainException;
use Illuminate\Support\Facades\DB;

// Ngurus hitungan stok harian Kantin Utama (awal, istirahat 1 & 2, sampai bagi hasil).
class RekapStokHarianService
{
    // Mulai rekap harian: bawa sisa stok kemarin ditambah stok masuk hari ini.
    /** @param array<string|int, int|string> $stok */
    public function mulai(PengelolaKantin $pengelola, array $stok): RekapStokHarian
    {
        $this->pastikanKantinUtama($pengelola->kantin_id);

        return DB::transaction(function () use ($pengelola, $stok): RekapStokHarian {
            // Kunci kantin supaya hitungan stok tidak mulai barengan dengan transaksi kasir.
            Kantin::query()->whereKey($pengelola->kantin_id)->lockForUpdate()->firstOrFail();
            $tanggal = now('Asia/Jakarta')->toDateString();
            if (RekapStokHarian::query()->where('kantin_id', $pengelola->kantin_id)->whereDate('tanggal', $tanggal)->exists()) {
                throw new DomainException('Hitungan stok Kantin Utama untuk hari ini sudah dimulai.');
            }

            $menus = Menu::query()
                ->with('pemasok')
                ->where('kantin_id', $pengelola->kantin_id)
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            if ($menus->isEmpty()) {
                throw new DomainException('Belum ada menu Kantin Utama yang dapat dihitung. Tambahkan menu terlebih dahulu.');
            }

            $stok = $this->pastikanSemuaMenuDihitung($stok, $menus->modelKeys());
            $rekap = RekapStokHarian::create([
                'kantin_id' => $pengelola->kantin_id,
                'pengelola_kantin_id' => $pengelola->id,
                'tanggal' => $tanggal,
                'status' => 'menunggu_istirahat_pertama',
                'stok_awal_dicatat_pada' => now(),
            ]);

            foreach ($menus as $menu) {
                if ($menu->pemasok_id && $menu->pemasok?->persentase_sekolah === null) {
                    throw new DomainException("Atur bagian sekolah untuk pemasok {$menu->pemasok?->nama_pemasok} sebelum memulai hitungan stok.");
                }

                // Sisa stok kemarin tetap dihitung, lalu stok baru hari ini ditambahkan.
                $jumlah = (int) $menu->stok + $stok[$menu->id];
                $menu->update(['stok' => $jumlah]);
                $rekap->detail()->create([
                    'menu_id' => $menu->id,
                    'pemasok_id' => $menu->pemasok_id,
                    'nama_menu' => $menu->nama_menu,
                    'nama_pemasok' => $menu->pemasok?->nama_pemasok,
                    'harga_satuan' => $menu->harga,
                    'persentase_sekolah' => $menu->pemasok?->persentase_sekolah,
                    'stok_awal' => $jumlah,
                ]);
            }

            return $rekap->load('detail');
        });
    }

    // Simpan stok tersisa dan stok tambahan setelah istirahat pertama.
    /**
     * @param array<string|int, int|string> $stok
     * @param array<string|int, int|string> $tambahan
     */
    public function catatIstirahatPertama(
        PengelolaKantin $pengelola,
        RekapStokHarian $rekap,
        array $stok,
        array $tambahan
    ): RekapStokHarian {
        return $this->catatHitungan($pengelola, $rekap, $stok, $tambahan, 'menunggu_istirahat_pertama');
    }

    // Simpan hitungan akhir lalu hitung penjualan dan bagi hasil pemasok.
    /**
     * @param array<string|int, int|string> $stok
     * @param array<string|int, int|string> $tambahan
     */
    public function catatIstirahatKedua(
        PengelolaKantin $pengelola,
        RekapStokHarian $rekap,
        array $stok,
        array $tambahan
    ): RekapStokHarian {
        return $this->catatHitungan($pengelola, $rekap, $stok, $tambahan, 'menunggu_istirahat_kedua');
    }

    // Balikin status rekap & stok ke tahap sebelumnya kalau belum dikunci admin atau dibayar.
    public function bukaUlangHitungan(PengelolaKantin $pengelola, RekapStokHarian $rekap, string $tahap): void
    {
        $this->pastikanKantinUtama($pengelola->kantin_id);

        DB::transaction(function () use ($pengelola, $rekap, $tahap): void {
            // Kunci kantin supaya pengembalian stok tidak bentrok dengan transaksi kasir.
            Kantin::query()->whereKey($pengelola->kantin_id)->lockForUpdate()->firstOrFail();
            $terkunci = RekapStokHarian::query()->whereKey($rekap->id)->lockForUpdate()->firstOrFail();
            if ((int) $terkunci->kantin_id !== (int) $pengelola->kantin_id) {
                throw new DomainException('Rekap ini bukan milik Kantin Utama Anda.');
            }

            $pertama = $tahap === 'pertama';
            $bolehUlangi = ($pertama && $terkunci->status === 'menunggu_istirahat_kedua')
                || (! $pertama && $terkunci->status === 'selesai' && ! $terkunci->diterima_admin_pada);
            if (! $bolehUlangi) {
                throw new DomainException('Hitungan ini tidak dapat diulangi pada tahap sekarang.');
            }
            if (! $pertama && $terkunci->pembayaranPemasok()->whereNotNull('dibayar_pada')->exists()) {
                throw new DomainException('Hitungan tidak dapat diulangi karena pembayaran pemasok sudah dicatat.');
            }
            if (! $pertama && $terkunci->istirahat_kedua_dicatat_pada && TransaksiPenjualan::query()
                ->where('kantin_id', $terkunci->kantin_id)
                ->where('status', 'selesai')
                ->where('tanggal_transaksi', '>=', $terkunci->istirahat_kedua_dicatat_pada)
                ->exists()) {
                throw new DomainException('Hitungan tidak dapat diulangi karena sudah ada transaksi kasir setelah hitungan akhir.');
            }

            $detail = DetailRekapStokHarian::query()->where('rekap_stok_harian_id', $terkunci->id)->orderBy('id')->lockForUpdate()->get();
            $ids = $detail->pluck('menu_id')->filter()->map(fn ($id) => (int) $id)->all();
            $menus = Menu::query()->whereIn('id', $ids)->lockForUpdate()->get()->keyBy('id');
            foreach ($detail as $baris) {
                if (! $baris->menu_id) {
                    continue;
                }
                $stokKembali = $pertama ? (int) $baris->stok_awal : (int) $baris->stok_setelah_istirahat_pertama;
                $menus->get((int) $baris->menu_id)?->update(['stok' => $stokKembali]);
            }

            if ($pertama) {
                $terkunci->update([
                    'status' => 'menunggu_istirahat_pertama',
                    'istirahat_pertama_dicatat_pada' => null,
                ]);
            } else {
                $terkunci->pembayaranPemasok()->delete();
                $terkunci->update([
                    'status' => 'menunggu_istirahat_kedua',
                    'istirahat_kedua_dicatat_pada' => null,
                    'total_penjualan' => 0,
                    'total_bagian_sekolah' => 0,
                ]);
            }
        });
    }

    // Cek input, update stok menu, terus simpan ringkasan penjualan pas tahap akhir beres.
    protected function catatHitungan(
        PengelolaKantin $pengelola,
        RekapStokHarian $rekap,
        array $stok,
        array $tambahan,
        string $statusYangDiharapkan
    ): RekapStokHarian {
        $this->pastikanKantinUtama($pengelola->kantin_id);

        return DB::transaction(function () use ($pengelola, $rekap, $stok, $tambahan, $statusYangDiharapkan): RekapStokHarian {
            /** @var RekapStokHarian $terkunci */
            $terkunci = RekapStokHarian::query()->whereKey($rekap->id)->lockForUpdate()->firstOrFail();
            if ((int) $terkunci->kantin_id !== (int) $pengelola->kantin_id) {
                throw new DomainException('Rekap ini bukan milik Kantin Utama Anda.');
            }
            if ($terkunci->status !== $statusYangDiharapkan) {
                throw new DomainException('Tahap hitung stok ini sudah selesai atau belum dapat dilakukan. Muat ulang halaman.');
            }

            $detail = DetailRekapStokHarian::query()
                ->where('rekap_stok_harian_id', $terkunci->id)
                ->orderBy('id')
                ->lockForUpdate()
                ->get();
            $menuIds = $detail->pluck('menu_id')->filter()->map(fn ($id) => (int) $id)->all();
            $stok = $this->pastikanSemuaMenuDihitung($stok, $menuIds);
            $tambahan = $this->pastikanSemuaMenuDihitung($tambahan, $menuIds, 0);
            $menus = Menu::query()->whereIn('id', $menuIds)->orderBy('id')->lockForUpdate()->get()->keyBy('id');

            if ($menus->count() !== count($menuIds)) {
                throw new DomainException('Ada menu yang sudah dihapus. Pulihkan menu tersebut agar hitungan bisa dilanjutkan.');
            }

            $kolomStok = $statusYangDiharapkan === 'menunggu_istirahat_pertama'
                ? 'stok_setelah_istirahat_pertama'
                : 'stok_setelah_istirahat_kedua';
            $kolomTambahan = $statusYangDiharapkan === 'menunggu_istirahat_pertama'
                ? 'tambahan_stok_pertama'
                : 'tambahan_stok_kedua';

            foreach ($detail as $baris) {
                $id = (int) $baris->menu_id;
                $stokSebelumnya = $statusYangDiharapkan === 'menunggu_istirahat_pertama'
                    ? (int) $baris->stok_awal
                    : (int) $baris->stok_setelah_istirahat_pertama;
                $tersedia = $stokSebelumnya + $tambahan[$id];

                if ($stok[$id] > $tersedia) {
                    throw new DomainException("Stok {$baris->nama_menu} lebih banyak dari hitungan sebelumnya. Masukkan tambahan stok atau periksa kembali jumlahnya.");
                }

                $baris->update([
                    $kolomStok => $stok[$id],
                    $kolomTambahan => $tambahan[$id],
                ]);
                $menus->get($id)->update(['stok' => $stok[$id]]);
            }

            $selesaiPertama = $statusYangDiharapkan === 'menunggu_istirahat_pertama';
            $pembagian = $selesaiPertama ? null : $this->hitungPembagian($detail);
            $terkunci->update([
                'status' => $selesaiPertama ? 'menunggu_istirahat_kedua' : 'selesai',
                'istirahat_pertama_dicatat_pada' => $selesaiPertama ? now() : $terkunci->istirahat_pertama_dicatat_pada,
                'istirahat_kedua_dicatat_pada' => $selesaiPertama ? null : now(),
                'total_penjualan' => $selesaiPertama ? 0 : $pembagian['total_penjualan_sen'] / 100,
                'total_bagian_sekolah' => $selesaiPertama ? 0 : $pembagian['bagian_sekolah_sen'] / 100,
            ]);

            if ($pembagian) {
                foreach ($pembagian['pemasok'] as $pemasokId => $nominal) {
                    $terkunci->pembayaranPemasok()->create([
                        'pemasok_id' => $pemasokId,
                        'nama_pemasok' => $nominal['nama_pemasok'],
                        'total_penjualan' => $nominal['total_penjualan_sen'] / 100,
                        'bagian_sekolah' => $nominal['bagian_sekolah_sen'] / 100,
                        'bagian_pemasok' => $nominal['bagian_pemasok_sen'] / 100,
                    ]);
                }
            }

            return $terkunci->load(['detail', 'pembayaranPemasok']);
        });
    }

    // Hitung total penjualan plus jatah sekolah dan tiap pemasok (pakai satuan sen biar presisi).
    /** @return array{total_penjualan_sen: int, bagian_sekolah_sen: int, pemasok: array<int, array{nama_pemasok: string, total_penjualan_sen: int, bagian_sekolah_sen: int, bagian_pemasok_sen: int}>} */
    protected function hitungPembagian($detail): array
    {
        $totalPenjualanSen = 0;
        $bagianSekolahSen = 0;
        $pemasokTotals = [];

        foreach ($detail as $baris) {
            $totalBarisSen = $baris->totalRupiahTerjual();
            $bagianSekolahBarisSen = $baris->bagianSekolahSen();
            $totalPenjualanSen += $totalBarisSen;
            $bagianSekolahSen += $bagianSekolahBarisSen;

            if (! $baris->pemasok_id) {
                continue;
            }

            $pemasokId = (int) $baris->pemasok_id;
            $pemasokTotals[$pemasokId] ??= [
                'nama_pemasok' => (string) $baris->nama_pemasok,
                'total_penjualan_sen' => 0,
                'bagian_sekolah_sen' => 0,
                'bagian_pemasok_sen' => 0,
            ];
            $pemasokTotals[$pemasokId]['total_penjualan_sen'] += $totalBarisSen;
            $pemasokTotals[$pemasokId]['bagian_sekolah_sen'] += $bagianSekolahBarisSen;
            $pemasokTotals[$pemasokId]['bagian_pemasok_sen'] += $baris->bagianPemasokSen();
        }

        return [
            'total_penjualan_sen' => $totalPenjualanSen,
            'bagian_sekolah_sen' => $bagianSekolahSen,
            'pemasok' => $pemasokTotals,
        ];
    }

    // Pastiin semua menu yang aktif udah diisi angkanya, jangan ada yang kelewat.
    /** @param array<string|int, int|string> $input @param array<int, int|string> $ids @return array<int, int> */
    protected function pastikanSemuaMenuDihitung(array $input, array $ids, int $default = -1): array
    {
        $normalized = [];
        foreach ($ids as $id) {
            $key = (string) $id;
            if (array_key_exists($key, $input)) {
                $normalized[(int) $id] = (int) $input[$key];
            } elseif ($default >= 0) {
                $normalized[(int) $id] = $default;
            }
        }

        if (count($normalized) !== count($ids) || count($input) !== count($ids)) {
            throw new DomainException('Isi hitungan untuk setiap menu yang tampil, lalu kirim kembali.');
        }

        return $normalized;
    }

    // Save or update a finalized daily stock recap for a specific date.
    /**
     * @param  array<int|string, array{stok_awal: int|string, stok_akhir: int|string}>  $items
     */
    public function simpanRekapHarian(
        PengelolaKantin $pengelola,
        string $tanggal,
        array $items,
        float|int|string $uangDiterima,
        ?string $catatan = null,
        ?RekapStokHarian $rekapEdit = null
    ): RekapStokHarian {
        $this->pastikanKantinUtama($pengelola->kantin_id);

        return DB::transaction(function () use ($pengelola, $tanggal, $items, $uangDiterima, $catatan, $rekapEdit): RekapStokHarian {
            Kantin::query()->whereKey($pengelola->kantin_id)->lockForUpdate()->firstOrFail();

            $existing = RekapStokHarian::query()
                ->where('kantin_id', $pengelola->kantin_id)
                ->whereDate('tanggal', $tanggal)
                ->lockForUpdate()
                ->first();

            if ($existing && (! $rekapEdit || (int) $existing->id !== (int) $rekapEdit->id)) {
                throw new DomainException('Rekap untuk tanggal ini sudah disimpan.');
            }

            if ($existing) {
                if ($existing->diterima_admin_pada) {
                    throw new DomainException('Rekap tidak dapat diubah karena uang sudah diterima oleh admin.');
                }
                if ($existing->pembayaranPemasok()->whereNotNull('dibayar_pada')->exists()) {
                    throw new DomainException('Rekap tidak dapat diubah karena pembayaran pemasok sudah dicatat.');
                }
            }

            $menus = Menu::query()
                ->with('pemasok')
                ->where('kantin_id', $pengelola->kantin_id)
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            if ($menus->isEmpty()) {
                throw new DomainException('Belum ada produk di Kantin Utama untuk direkap.');
            }

            $calculator = new RekapStokCalculator();
            $normalizedItems = [];

            foreach ($menus as $menu) {
                $key = (string) $menu->id;
                if (! array_key_exists($key, $items)) {
                    throw new DomainException("Isi stok untuk semua produk terlebih dahulu ({$menu->nama_menu} belum diisi).");
                }

                $stokAwal = (int) ($items[$key]['stok_awal'] ?? -1);
                $stokAkhir = (int) ($items[$key]['stok_akhir'] ?? -1);
                if ($stokAwal < 0 || $stokAkhir < 0) {
                    throw new DomainException("Stok {$menu->nama_menu} tidak boleh bernilai negatif.");
                }
                if ($stokAkhir > $stokAwal) {
                    throw new DomainException("Stok akhir {$menu->nama_menu} tidak boleh lebih besar dari stok awal.");
                }
                if ($menu->pemasok_id && $menu->pemasok?->persentase_sekolah === null) {
                    throw new DomainException("Atur bagian sekolah untuk pemasok {$menu->pemasok?->nama_pemasok} terlebih dahulu.");
                }

                $normalizedItems[$menu->id] = [
                    'stok_awal' => $stokAwal,
                    'stok_akhir' => $stokAkhir,
                    'harga' => (float) $menu->harga,
                ];
            }

            $summary = $calculator->calculateSummary($normalizedItems, $uangDiterima);
            $isToday = $tanggal === now('Asia/Jakarta')->toDateString();
            $now = now();

            if ($existing) {
                $existing->detail()->delete();
                $existing->pembayaranPemasok()->delete();
                $rekap = $existing;
            } else {
                $rekap = RekapStokHarian::create([
                    'kantin_id' => $pengelola->kantin_id,
                    'pengelola_kantin_id' => $pengelola->id,
                    'tanggal' => $tanggal,
                    'status' => 'selesai',
                    'stok_awal_dicatat_pada' => $now,
                    'istirahat_pertama_dicatat_pada' => $now,
                    'istirahat_kedua_dicatat_pada' => $now,
                ]);
            }

            foreach ($menus as $menu) {
                $entry = $normalizedItems[$menu->id];
                $rekap->detail()->create([
                    'menu_id' => $menu->id,
                    'pemasok_id' => $menu->pemasok_id,
                    'nama_menu' => $menu->nama_menu,
                    'nama_pemasok' => $menu->pemasok?->nama_pemasok,
                    'harga_satuan' => $menu->harga,
                    'persentase_sekolah' => $menu->pemasok?->persentase_sekolah,
                    'stok_awal' => $entry['stok_awal'],
                    'tambahan_stok_pertama' => 0,
                    'stok_setelah_istirahat_pertama' => $entry['stok_akhir'],
                    'tambahan_stok_kedua' => 0,
                    'stok_setelah_istirahat_kedua' => $entry['stok_akhir'],
                ]);

                if ($isToday) {
                    $menu->update(['stok' => $entry['stok_akhir']]);
                }
            }

            $rekap->load('detail');
            $pembagian = $this->hitungPembagian($rekap->detail);

            $rekap->update([
                'pengelola_kantin_id' => $pengelola->id,
                'status' => 'selesai',
                'stok_awal_dicatat_pada' => $rekap->stok_awal_dicatat_pada ?? $now,
                'istirahat_pertama_dicatat_pada' => $rekap->istirahat_pertama_dicatat_pada ?? $now,
                'istirahat_kedua_dicatat_pada' => $now,
                'total_penjualan' => $summary['total_pendapatan_seharusnya'],
                'total_bagian_sekolah' => $pembagian['bagian_sekolah_sen'] / 100,
                'uang_diterima' => $summary['uang_diterima'],
                'selisih' => $summary['selisih'],
                'catatan' => $catatan !== null && trim($catatan) !== '' ? trim($catatan) : null,
            ]);

            foreach ($pembagian['pemasok'] as $pemasokId => $nominal) {
                $rekap->pembayaranPemasok()->create([
                    'pemasok_id' => $pemasokId,
                    'nama_pemasok' => $nominal['nama_pemasok'],
                    'total_penjualan' => $nominal['total_penjualan_sen'] / 100,
                    'bagian_sekolah' => $nominal['bagian_sekolah_sen'] / 100,
                    'bagian_pemasok' => $nominal['bagian_pemasok_sen'] / 100,
                ]);
            }

            return $rekap->load(['detail', 'pembayaranPemasok']);
        });
    }

    // Pastiin fitur rekap stok harian ini cuma bisa dipakai sama Kantin Utama.
    protected function pastikanKantinUtama(int $kantinId): void
    {
        $isUtama = Kantin::query()->whereKey($kantinId)->where('nama_kantin', 'Kantin Utama')->exists();
        if (! $isUtama) {
            throw new DomainException('Fitur hitung stok ini khusus untuk pengelola Kantin Utama.');
        }
    }
}
