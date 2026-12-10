<?php

use App\Helpers\FormatHelper;
use Carbon\CarbonInterface;

if (! function_exists('rupiah')) {
    // Ubah angka menjadi tulisan rupiah.
    function rupiah(float|int|string|null $angka, bool $denganDesimal = false): string
    {
        return FormatHelper::rupiah($angka, $denganDesimal);
    }
}

if (! function_exists('tanggal_id')) {
    // Tampilkan tanggal dengan format bahasa Indonesia.
    function tanggal_id(CarbonInterface|string|null $tanggal, string $format = 'd M Y'): string
    {
        return FormatHelper::tanggal($tanggal, $format);
    }
}

if (! function_exists('angka_id')) {
    // Tampilkan angka tanpa desimal tambahan kalau nilainya bulat.
    function angka_id(float|int|string|null $angka): string
    {
        return FormatHelper::angka($angka);
    }
}

