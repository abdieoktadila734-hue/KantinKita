<?php

namespace App\Services;

use App\Models\BahanBaku;
use App\Models\LogBahanBaku;
use App\Models\PengelolaKantin;
use DomainException;
use Illuminate\Support\Facades\DB;

// Layanan pencatatan mutasi stok bahan baku (masuk, keluar, rusak, penyesuaian).
class StokBahanService
{
    /**
     * Catat pergerakan stok bahan baku dan perbarui stok master secara atomik.
     */
    public function catatPergerakan(
        BahanBaku $bahanBaku,
        PengelolaKantin $pengelola,
        string $jenis,
        float $jumlah,
        ?string $keterangan = null
    ): LogBahanBaku {
        if ($jumlah < 0 || ($jenis !== 'penyesuaian' && $jumlah <= 0)) {
            throw new DomainException('Jumlah perubahan stok harus lebih besar dari nol.');
        }

        return DB::transaction(function () use ($bahanBaku, $pengelola, $jenis, $jumlah, $keterangan): LogBahanBaku {
            // Kunci baris bahan baku agar perhitungan stok sebelum/sesudah bebas race condition.
            /** @var BahanBaku $locked */
            $locked = BahanBaku::query()->whereKey($bahanBaku->id)->lockForUpdate()->firstOrFail();

            $stokSebelum = (float) $locked->stok;

            // Hitung stok akhir sesuai jenis mutasi dan tolak jika hasilnya negatif.
            $stokSesudah = match ($jenis) {
                'masuk' => $stokSebelum + $jumlah,
                'keluar', 'rusak' => $stokSebelum - $jumlah,
                'penyesuaian' => $jumlah,
                default => throw new DomainException('Jenis log bahan baku tidak valid.'),
            };

            if ($stokSesudah < 0) {
                throw new DomainException(
                    "Stok {$locked->nama_bahan} tidak mencukupi (tersedia ".angka_id($stokSebelum)." {$locked->satuan})."
                );
            }

            $locked->update(['stok' => $stokSesudah]);

            return LogBahanBaku::create([
                'bahan_baku_id' => $locked->id,
                'pengelola_kantin_id' => $pengelola->id,
                'jenis' => $jenis,
                'jumlah' => $jenis === 'penyesuaian' ? abs($stokSesudah - $stokSebelum) : $jumlah,
                'stok_sebelum' => $stokSebelum,
                'stok_sesudah' => $stokSesudah,
                'keterangan' => $keterangan,
                'tanggal' => now(),
            ]);
        });
    }
}

