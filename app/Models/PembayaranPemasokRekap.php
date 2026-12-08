<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PembayaranPemasokRekap extends Model
{
    protected $table = 'pembayaran_pemasok_rekap';

    protected $fillable = [
        'rekap_stok_harian_id',
        'pemasok_id',
        'nama_pemasok',
        'total_penjualan',
        'bagian_sekolah',
        'bagian_pemasok',
        'dibayar_admin_id',
        'dibayar_pada',
    ];

    protected function casts(): array
    {
        return [
            'total_penjualan' => 'decimal:2',
            'bagian_sekolah' => 'decimal:2',
            'bagian_pemasok' => 'decimal:2',
            'dibayar_pada' => 'datetime',
        ];
    }

    public function rekap(): BelongsTo
    {
        return $this->belongsTo(RekapStokHarian::class, 'rekap_stok_harian_id');
    }

    public function pemasok(): BelongsTo
    {
        return $this->belongsTo(Pemasok::class);
    }

    public function adminPembayar(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'dibayar_admin_id');
    }
}
