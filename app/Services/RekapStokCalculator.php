<?php

namespace App\Services;

use InvalidArgumentException;

/**
 * Pure calculation helper for daily stock recap (per-product and summary).
 */
class RekapStokCalculator
{
    /**
     * Calculate quantity sold and expected revenue for a single product.
     *
     * @return array{terjual: int, harga_satuan: float, pendapatan_seharusnya: float}
     */
    public function calculateProduct(int $stokAwal, int $stokAkhir, float|int|string $harga): array
    {
        if ($stokAwal < 0 || $stokAkhir < 0) {
            throw new InvalidArgumentException('Stok awal dan stok akhir tidak boleh bernilai negatif.');
        }

        if ($stokAkhir > $stokAwal) {
            throw new InvalidArgumentException('Stok akhir tidak boleh lebih besar dari stok awal.');
        }

        $unitPriceCents = max(0, (int) round(((float) $harga) * 100));
        $terjual = $stokAwal - $stokAkhir;
        $expectedRevenueCents = $terjual * $unitPriceCents;

        return [
            'terjual' => $terjual,
            'harga_satuan' => (float) ($unitPriceCents / 100),
            'pendapatan_seharusnya' => (float) ($expectedRevenueCents / 100),
        ];
    }

    /**
     * Calculate overall recap totals, variance (selisih), and result label (UNTUNG/RUGI/SESUAI).
     *
     * @param  array<int, array{stok_awal: int, stok_akhir: int, harga: float|int|string}>  $items
     * @return array{
     *     total_terjual: int,
     *     total_pendapatan_seharusnya: float,
     *     uang_diterima: float,
     *     selisih: float,
     *     status_hasil: 'UNTUNG'|'RUGI'|'SESUAI'
     * }
     */
    public function calculateSummary(array $items, float|int|string $uangDiterima): array
    {
        $totalTerjual = 0;
        $totalExpectedCents = 0;

        foreach ($items as $item) {
            $productResult = $this->calculateProduct(
                (int) $item['stok_awal'],
                (int) $item['stok_akhir'],
                $item['harga']
            );

            $totalTerjual += $productResult['terjual'];
            $totalExpectedCents += (int) round($productResult['pendapatan_seharusnya'] * 100);
        }

        $actualMoneyCents = max(0, (int) round(((float) $uangDiterima) * 100));
        $varianceCents = $actualMoneyCents - $totalExpectedCents;

        $statusHasil = match (true) {
            $varianceCents > 0 => 'UNTUNG',
            $varianceCents < 0 => 'RUGI',
            default => 'SESUAI',
        };

        return [
            'total_terjual' => $totalTerjual,
            'total_pendapatan_seharusnya' => (float) ($totalExpectedCents / 100),
            'uang_diterima' => (float) ($actualMoneyCents / 100),
            'selisih' => (float) ($varianceCents / 100),
            'status_hasil' => $statusHasil,
        ];
    }
}
