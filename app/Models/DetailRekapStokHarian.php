<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailRekapStokHarian extends Model
{
    protected $table = 'detail_rekap_stok_harian';

    protected $fillable = [
        'rekap_stok_harian_id',
        'menu_id',
        'pemasok_id',
        'nama_menu',
        'nama_pemasok',
        'harga_satuan',
        'persentase_sekolah',
        'stok_awal',
        'tambahan_stok_pertama',
        'stok_setelah_istirahat_pertama',
        'tambahan_stok_kedua',
        'stok_setelah_istirahat_kedua',
    ];

    protected function casts(): array
    {
        return [
            'harga_satuan' => 'decimal:2',
            'persentase_sekolah' => 'decimal:2',
            'stok_awal' => 'integer',
            'tambahan_stok_pertama' => 'integer',
            'stok_setelah_istirahat_pertama' => 'integer',
            'tambahan_stok_kedua' => 'integer',
            'stok_setelah_istirahat_kedua' => 'integer',
        ];
    }

    public function rekap(): BelongsTo
    {
        return $this->belongsTo(RekapStokHarian::class, 'rekap_stok_harian_id');
    }

    public function menu(): BelongsTo
    {
        return $this->belongsTo(Menu::class);
    }

    public function pemasok(): BelongsTo
    {
        return $this->belongsTo(Pemasok::class);
    }

    // Hitung menu yang terjual sebelum istirahat pertama.
    public function terjualSetelahIstirahatPertama(): int
    {
        if ($this->stok_setelah_istirahat_pertama === null) {
            return 0;
        }

        return $this->stok_awal + $this->tambahan_stok_pertama - $this->stok_setelah_istirahat_pertama;
    }

    // Hitung menu yang terjual setelah istirahat kedua.
    public function terjualSetelahIstirahatKedua(): int
    {
        if ($this->stok_setelah_istirahat_kedua === null || $this->stok_setelah_istirahat_pertama === null) {
            return 0;
        }

        return $this->stok_setelah_istirahat_pertama + $this->tambahan_stok_kedua - $this->stok_setelah_istirahat_kedua;
    }

    // Jumlahkan penjualan dari dua waktu istirahat.
    public function jumlahTerjual(): int
    {
        return $this->terjualSetelahIstirahatPertama() + $this->terjualSetelahIstirahatKedua();
    }

    // Hitung omzet dari menu yang terjual.
    public function totalRupiahTerjual(): int
    {
        $hargaDalamSen = (int) round(((float) $this->harga_satuan) * 100);
        return $hargaDalamSen * $this->jumlahTerjual();
    }

    // Hitung bagian sekolah dalam satuan sen.
    public function bagianSekolahSen(): int
    {
        $totalSen = $this->totalRupiahTerjual();
        if (! $this->pemasok_id || $this->persentase_sekolah === null) {
            return $totalSen;
        }

        $basisPoin = (int) round(((float) $this->persentase_sekolah) * 100);
        $totalRupiah = (int) round($totalSen / 100);
        $bagianSekolahRupiah = intdiv(($totalRupiah * $basisPoin) + 5000, 10000);

        return $bagianSekolahRupiah * 100;
    }

    // Hitung bagian pemasok dalam satuan sen.
    public function bagianPemasokSen(): int
    {
        return $this->totalRupiahTerjual() - $this->bagianSekolahSen();
    }
}
