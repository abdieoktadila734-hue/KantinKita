<?php

namespace App\Helpers;

use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;

class FormatHelper
{
    /**
     * Format nominal angka menjadi format mata uang Rupiah ("Rp 12.500").
     */
    public static function rupiah(float|int|string|null $angka, bool $denganDesimal = false): string
    {
        $nilai = (float) ($angka ?? 0);
        $negatif = $nilai < 0;
        $absolut = abs($nilai);
        $desimal = $denganDesimal ? 2 : 0;

        $formatted = number_format($absolut, $desimal, ',', '.');

        return ($negatif ? '-Rp ' : 'Rp ').$formatted;
    }

    /**
     * Format tanggal ke format Indonesia yang nyaman dibaca.
     */
    public static function tanggal(CarbonInterface|string|null $tanggal, string $format = 'd M Y'): string
    {
        if (! $tanggal) {
            return '-';
        }

        $carbon = $tanggal instanceof CarbonInterface ? $tanggal : Carbon::parse($tanggal);

        return $carbon->locale('id')->translatedFormat($format);
    }

    /**
     * Format angka jumlah/stok agar tidak menampilkan .00 jika bilangan bulat.
     */
    public static function angka(float|int|string|null $angka): string
    {
        $nilai = (float) ($angka ?? 0);

        if (abs($nilai - round($nilai)) < 0.001) {
            return number_format($nilai, 0, ',', '.');
        }

        return number_format($nilai, 2, ',', '.');
    }
}

