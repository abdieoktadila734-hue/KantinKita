<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RekapStokHarian extends Model
{
    protected $table = 'rekap_stok_harian';

    protected $fillable = [
        'kantin_id',
        'pengelola_kantin_id',
        'tanggal',
        'status',
        'total_penjualan',
        'total_bagian_sekolah',
        'uang_diterima',
        'selisih',
        'catatan',
        'stok_awal_dicatat_pada',
        'istirahat_pertama_dicatat_pada',
        'istirahat_kedua_dicatat_pada',
        'diterima_admin_id',
        'diterima_admin_pada',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'total_penjualan' => 'decimal:2',
            'total_bagian_sekolah' => 'decimal:2',
            'uang_diterima' => 'decimal:2',
            'selisih' => 'decimal:2',
            'stok_awal_dicatat_pada' => 'datetime',
            'istirahat_pertama_dicatat_pada' => 'datetime',
            'istirahat_kedua_dicatat_pada' => 'datetime',
            'diterima_admin_pada' => 'datetime',
        ];
    }

    public function kantin(): BelongsTo
    {
        return $this->belongsTo(Kantin::class);
    }

    public function pengelolaKantin(): BelongsTo
    {
        return $this->belongsTo(PengelolaKantin::class);
    }

    public function adminPenerima(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'diterima_admin_id');
    }

    public function detail(): HasMany
    {
        return $this->hasMany(DetailRekapStokHarian::class, 'rekap_stok_harian_id');
    }

    public function pembayaranPemasok(): HasMany
    {
        return $this->hasMany(PembayaranPemasokRekap::class, 'rekap_stok_harian_id');
    }
}
