<?php

use App\Helpers\FormatHelper;
use Carbon\CarbonInterface;

if (! function_exists('rupiah')) {
    function rupiah(float|int|string|null $angka, bool $denganDesimal = false): string
    {
        return FormatHelper::rupiah($angka, $denganDesimal);
    }
}

if (! function_exists('tanggal_id')) {
    function tanggal_id(CarbonInterface|string|null $tanggal, string $format = 'd M Y'): string
    {
        return FormatHelper::tanggal($tanggal, $format);
    }
}

if (! function_exists('angka_id')) {
    function angka_id(float|int|string|null $angka): string
    {
        return FormatHelper::angka($angka);
    }
}

