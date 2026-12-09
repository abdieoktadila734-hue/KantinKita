<?php

namespace App\Services;

use App\Models\SetoranPemasok;
use App\Models\TransaksiPenjualan;
use Illuminate\Support\Carbon;

// Bikin kode unik harian yang urut otomatis buat transaksi sama setoran.
class KodeGenerator
{
    /**
     * Hasilkan kode transaksi unik berformat TRX-YYYYMMDD-XXX secara aman dari race condition.
     * Harus dipanggil di dalam DB::transaction().
     */
    public static function transaksi(?Carbon $tanggal = null): string
    {
        $tgl = ($tanggal ?? now())->format('Ymd');
        $prefix = "TRX-{$tgl}-";

        // Kunci baris terakhir biar nomor urutnya gak bentrok pas ada transaksi barengan.
        $last = TransaksiPenjualan::query()
            ->where('kode_transaksi', 'like', $prefix.'%')
            ->orderByDesc('kode_transaksi')
            ->lockForUpdate()
            ->value('kode_transaksi');

        $nextNumber = 1;
        if ($last) {
            $suffix = (int) substr($last, strlen($prefix));
            $nextNumber = $suffix + 1;
        }

        return $prefix.str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);
    }

    /**
     * Hasilkan kode setoran pemasok unik berformat STR-YYYYMMDD-XXX secara aman.
     * Harus dipanggil di dalam DB::transaction().
     */
    public static function setoran(?Carbon $tanggal = null): string
    {
        $tgl = ($tanggal ?? now())->format('Ymd');
        $prefix = "STR-{$tgl}-";

        // Kunci baris terakhir biar nomor urut setoran gak kembar.
        $last = SetoranPemasok::query()
            ->where('kode_setoran', 'like', $prefix.'%')
            ->orderByDesc('kode_setoran')
            ->lockForUpdate()
            ->value('kode_setoran');

        $nextNumber = 1;
        if ($last) {
            $suffix = (int) substr($last, strlen($prefix));
            $nextNumber = $suffix + 1;
        }

        return $prefix.str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);
    }
}

