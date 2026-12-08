<?php

namespace App\Models;

use App\Models\Traits\HasSortableAndSearchable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LogBahanBaku extends Model
{
    use HasSortableAndSearchable;
    protected $table = 'log_bahan_baku';

    protected $fillable = [
        'bahan_baku_id',
        'pengelola_kantin_id',
        'jenis',
        'jumlah',
        'stok_sebelum',
        'stok_sesudah',
        'keterangan',
        'tanggal',
    ];

    protected function casts(): array
    {
        return [
            'jumlah' => 'decimal:2',
            'stok_sebelum' => 'decimal:2',
            'stok_sesudah' => 'decimal:2',
            'tanggal' => 'datetime',
        ];
    }

    public function bahanBaku(): BelongsTo
    {
        return $this->belongsTo(BahanBaku::class);
    }

    public function pengelolaKantin(): BelongsTo
    {
        return $this->belongsTo(PengelolaKantin::class);
    }
}