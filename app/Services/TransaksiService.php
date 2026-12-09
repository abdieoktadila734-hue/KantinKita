<?php

namespace App\Services;

use App\Models\DetailPenjualan;
use App\Models\Kantin;
use App\Models\Menu;
use App\Models\PengelolaKantin;
use App\Models\RekapStokHarian;
use App\Models\TransaksiPenjualan;
use DomainException;
use Illuminate\Support\Facades\DB;

// Ngurus transaksi kasir langsung sekaligus kunci stoknya biar gak bentrok.
class TransaksiService
{
    /**
     * Catat penjualan tunai langsung oleh pengelola kantin.
     *
     * Stok dikunci dan dikurangi dalam satu transaksi database agar dua kasir
     * tidak dapat menjual unit terakhir secara bersamaan.
     *
     * @param  array<int, array{menu_id: int|string, jumlah: int|string, catatan?: string|null}>  $items
     */
    public function kasirLangsung(
        PengelolaKantin $pengelola,
        array $items,
        ?string $catatan = null
    ): TransaksiPenjualan {
        $normalizedItems = $this->normalizeItems($items);

        return DB::transaction(function () use ($pengelola, $normalizedItems, $catatan): TransaksiPenjualan {
            // Serialize sales against stock-count start/reopen operations.
            Kantin::query()->whereKey($pengelola->kantin_id)->lockForUpdate()->firstOrFail();

            // Tolak transaksi kasir kalau rekap stok harian lagi jalan, biar omzet gak dobel.
            $rekapBerjalan = RekapStokHarian::query()
                ->where('kantin_id', $pengelola->kantin_id)
                ->whereDate('tanggal', now('Asia/Jakarta')->toDateString())
                ->where('status', '!=', 'selesai')
                ->exists();

            if ($rekapBerjalan) {
                throw new DomainException('Kantin Utama sedang memakai hitungan stok setelah jam istirahat. Simpan transaksi setelah hitungan akhir agar uang tidak terhitung dua kali.');
            }

            $menuIds = array_keys($normalizedItems);
            sort($menuIds);

            // Kunci baris menu urut berdasarkan ID biar gak deadlock dan stok gak sampai minus.
            $menus = Menu::query()
                ->whereIn('id', $menuIds)
                ->where('kantin_id', $pengelola->kantin_id)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            if ($menus->count() !== count($menuIds)) {
                throw new DomainException('Menu tidak ditemukan atau bukan milik kantin Anda.');
            }

            // Use integer cents for arithmetic so summing several menu prices
            // cannot introduce floating point rounding errors.
            $totalHargaSen = 0;
            $detailRows = [];

            foreach ($normalizedItems as $menuId => $payload) {
                /** @var Menu $menu */
                $menu = $menus->get($menuId);
                $jumlah = $payload['jumlah'];

                if (! $menu->tersedia) {
                    throw new DomainException("Menu \"{$menu->nama_menu}\" sedang tidak tersedia.");
                }

                if ($menu->stok < $jumlah) {
                    throw new DomainException("Stok menu \"{$menu->nama_menu}\" tidak mencukupi (tersisa {$menu->stok}).");
                }

                $hargaSatuanSen = (int) round(((float) $menu->harga) * 100);
                $subtotalSen = $hargaSatuanSen * $jumlah;
                $totalHargaSen += $subtotalSen;

                $detailRows[] = [
                    'menu' => $menu,
                    'jumlah' => $jumlah,
                    'harga_satuan' => $hargaSatuanSen / 100,
                    'subtotal' => $subtotalSen / 100,
                    'catatan' => $payload['catatan'],
                ];
            }

            // Simpan transaksi, detail itemnya, terus potong stok menu dalam satu proses.
            $transaksi = TransaksiPenjualan::create([
                'kode_transaksi' => KodeGenerator::transaksi(),
                'kantin_id' => $pengelola->kantin_id,
                'murid_id' => null,
                'pengelola_kantin_id' => $pengelola->id,
                'tanggal_transaksi' => now(),
                'total_harga' => $totalHargaSen / 100,
                'metode_pembayaran' => 'tunai',
                'status' => 'selesai',
                'catatan' => $catatan,
            ]);

            foreach ($detailRows as $row) {
                DetailPenjualan::create([
                    'transaksi_penjualan_id' => $transaksi->id,
                    'menu_id' => $row['menu']->id,
                    'jumlah' => $row['jumlah'],
                    'harga_satuan' => $row['harga_satuan'],
                    'subtotal' => $row['subtotal'],
                    'catatan' => $row['catatan'],
                ]);

                $row['menu']->decrement('stok', $row['jumlah']);
            }

            return $transaksi->load(['kantin', 'pengelolaKantin', 'detailPenjualan.menu']);
        });
    }

    /**
     * Batalkan transaksi tunai dan kembalikan seluruh stok menu secara atomik.
     */
    public function batalkanTransaksi(TransaksiPenjualan $transaksi, ?string $alasan = null): TransaksiPenjualan
    {
        return DB::transaction(function () use ($transaksi, $alasan): TransaksiPenjualan {
            // Serialize stock restoration against an active stock count.
            Kantin::query()->whereKey($transaksi->kantin_id)->lockForUpdate()->firstOrFail();
            // Gak boleh batalin transaksi kalau rekap stok harian lagi jalan.
            $rekapBerjalan = RekapStokHarian::query()
                ->where('kantin_id', $transaksi->kantin_id)
                ->whereDate('tanggal', now('Asia/Jakarta')->toDateString())
                ->where('status', '!=', 'selesai')
                ->exists();
            if ($rekapBerjalan) {
                throw new DomainException('Transaksi tidak dapat dibatalkan saat hitungan stok sedang berjalan. Selesaikan hitungan stok terlebih dahulu.');
            }

            /** @var TransaksiPenjualan $lockedTrx */
            $lockedTrx = TransaksiPenjualan::query()
                ->whereKey($transaksi->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedTrx->status === 'dibatalkan') {
                throw new DomainException('Transaksi ini sudah dibatalkan sebelumnya.');
            }

            // Balikin stok semua menu di transaksi ini, baru ubah statusnya jadi batal.
            $details = DetailPenjualan::query()
                ->where('transaksi_penjualan_id', $lockedTrx->id)
                ->orderBy('menu_id')
                ->get();

            $menuIds = $details->pluck('menu_id')->unique()->sort()->values();
            $menus = Menu::query()
                ->whereIn('id', $menuIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            foreach ($details as $detail) {
                if ($menu = $menus->get($detail->menu_id)) {
                    $menu->increment('stok', (int) $detail->jumlah);
                }
            }

            $catatanBaru = $lockedTrx->catatan;
            if ($alasan) {
                $catatanBaru = trim(($catatanBaru ? $catatanBaru.' | ' : '').'Batal: '.$alasan);
            }

            $lockedTrx->update([
                'status' => 'dibatalkan',
                'catatan' => $catatanBaru,
            ]);

            return $lockedTrx->load(['kantin', 'pengelolaKantin', 'detailPenjualan.menu']);
        });
    }

    /**
     * Normalisasi dan gabungkan item menu yang duplikat sebelum locking.
     *
     * @param  array<int, array{menu_id: int|string, jumlah: int|string, catatan?: string|null}>  $items
     * @return array<int, array{jumlah: int, catatan: ?string}>
     */
    protected function normalizeItems(array $items): array
    {
        // Gabungin menu yang sama kalau ada yang dobel sebelum stoknya dikunci.
        $grouped = [];

        foreach ($items as $item) {
            $menuId = (int) ($item['menu_id'] ?? 0);
            $jumlah = (int) ($item['jumlah'] ?? 0);
            $catatan = isset($item['catatan']) ? trim((string) $item['catatan']) : null;

            if ($menuId <= 0 || $jumlah <= 0) {
                continue;
            }

            if (! isset($grouped[$menuId])) {
                $grouped[$menuId] = [
                    'jumlah' => $jumlah,
                    'catatan' => $catatan ?: null,
                ];
            } else {
                $grouped[$menuId]['jumlah'] += $jumlah;
                if ($catatan) {
                    $grouped[$menuId]['catatan'] = trim(($grouped[$menuId]['catatan'] ?? '').' '.$catatan);
                }
            }
        }

        if ($grouped === []) {
            throw new DomainException('Pilih minimal satu item menu untuk melanjutkan.');
        }

        return $grouped;
    }
}
