<?php

namespace App\Models;

use App\Models\Traits\HasSortableAndSearchable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TransaksiPenjualan extends Model
{
    use HasSortableAndSearchable;

    protected $table = 'transaksi_penjualan';

    protected $fillable = [
        'kode_transaksi',
        'kantin_id',
        'murid_id',
        'pengelola_kantin_id',
        'tanggal_transaksi',
        'total_harga',
        'metode_pembayaran',
        'status',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_transaksi' => 'datetime',
            'total_harga' => 'decimal:2',
        ];
    }

    public function kantin(): BelongsTo
    {
        return $this->belongsTo(Kantin::class);
    }

    public function murid(): BelongsTo
    {
        return $this->belongsTo(Murid::class);
    }

    public function pengelolaKantin(): BelongsTo
    {
        return $this->belongsTo(PengelolaKantin::class);
    }

    public function detailPenjualan(): HasMany
    {
        return $this->hasMany(DetailPenjualan::class);
    }

    // Ubah total transaksi ke format rupiah.
    public function getTotalRupiahAttribute(): string
    {
        return rupiah($this->total_harga);
    }

    // Atur filter data sesuai pilihan yang dipilih.
    public function scopeMilikMurid(Builder $query, int $muridId): Builder
    {
        return $query->where('murid_id', $muridId);
    }

    // Atur filter data sesuai pilihan yang dipilih.
    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (! $term) {
            return $query;
        }

        return $query->where(function (Builder $q) use ($term): void {
            $q->where('kode_transaksi', 'like', "%{$term}%")
                ->orWhere('catatan', 'like', "%{$term}%")
                ->orWhereHas('murid', function (Builder $mq) use ($term): void {
                    $mq->where('nama', 'like', "%{$term}%")
                        ->orWhere('nis', 'like', "%{$term}%");
                });
        });
    }

    // Atur filter data sesuai pilihan yang dipilih.
    public function scopeFilterStatus(Builder $query, ?string $status): Builder
    {
        return in_array($status, ['pending', 'selesai', 'dibatalkan'], true)
            ? $query->where('status', $status)
            : $query;
    }

    // Atur filter data sesuai pilihan yang dipilih.
    public function scopeFilterMetode(Builder $query, ?string $metode): Builder
    {
        return in_array($metode, ['tunai', 'saldo', 'qris'], true)
            ? $query->where('metode_pembayaran', $metode)
            : $query;
    }

    // Atur filter data sesuai pilihan yang dipilih.
    public function scopeFilterTanggal(Builder $query, ?string $dari, ?string $sampai): Builder
    {
        if ($dari) {
            $query->whereDate('tanggal_transaksi', '>=', $dari);
        }
        if ($sampai) {
            $query->whereDate('tanggal_transaksi', '<=', $sampai);
        }

        return $query;
    }
}