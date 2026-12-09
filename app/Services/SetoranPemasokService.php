<?php

namespace App\Services;

use App\Models\BahanBaku;
use App\Models\LogBahanBaku;
use App\Models\PengelolaKantin;
use App\Models\SetoranPemasok;
use DomainException;
use Illuminate\Support\Facades\DB;

// Ngurus pencatatan setoran bahan baku dari pemasok masuk ke stok kantin.
class SetoranPemasokService
{
    /**
     * Penerimaan setoran pemasok dalam SATU DB::transaction:
     * 1. Buat setoran_pemasok
     * 2. Tambah bahan_baku.stok
     * 3. Catat log_bahan_baku (stok_sebelum dan stok_sesudah)
     *
     * @param  array<string, mixed>  $data
     */
    public function terimaSetoran(PengelolaKantin $pengelola, array $data): SetoranPemasok
    {
        return DB::transaction(function () use ($pengelola, $data): SetoranPemasok {
            // Kunci baris bahannya biar update stok sama catat log-nya gak bentrok.
            /** @var BahanBaku $bahan */
            $bahan = BahanBaku::query()
                ->whereKey((int) $data['bahan_baku_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if ((int) $bahan->kantin_id !== (int) $pengelola->kantin_id) {
                throw new DomainException('Bahan baku tidak termasuk dalam inventaris kantin Anda.');
            }

            $jumlah = (float) $data['jumlah'];
            $hargaSatuan = (float) $data['harga_satuan'];
            $totalHarga = round($jumlah * $hargaSatuan, 2);

            $kodeSetoran = KodeGenerator::setoran();

            // Simpan data setoran, tambahin stok bahannya, terus catat ke log mutasi.
            $setoran = SetoranPemasok::create([
                'kode_setoran' => $kodeSetoran,
                'pemasok_id' => (int) $data['pemasok_id'],
                'kantin_id' => $pengelola->kantin_id,
                'bahan_baku_id' => $bahan->id,
                'tanggal_setor' => $data['tanggal_setor'],
                'jumlah' => $jumlah,
                'harga_satuan' => $hargaSatuan,
                'total_harga' => $totalHarga,
                'status_pembayaran' => $data['status_pembayaran'],
                'catatan' => $data['catatan'] ?? null,
            ]);

            $stokSebelum = (float) $bahan->stok;
            $stokSesudah = $stokSebelum + $jumlah;

            $bahan->update([
                'stok' => $stokSesudah,
                'harga_satuan' => $hargaSatuan,
            ]);

            LogBahanBaku::create([
                'bahan_baku_id' => $bahan->id,
                'pengelola_kantin_id' => $pengelola->id,
                'jenis' => 'masuk',
                'jumlah' => $jumlah,
                'stok_sebelum' => $stokSebelum,
                'stok_sesudah' => $stokSesudah,
                'keterangan' => "Penerimaan setoran pemasok {$kodeSetoran}",
                'tanggal' => now(),
            ]);

            return $setoran->load(['pemasok', 'bahanBaku', 'kantin']);
        });
    }
}

