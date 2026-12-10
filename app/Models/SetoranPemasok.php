<?php

namespace App\Models;

use App\Models\Traits\HasSortableAndSearchable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SetoranPemasok extends Model
{
    use HasSortableAndSearchable;

    protected $table = 'setoran_pemasok';

    protected $fillable = [
        'kode_setoran',
        'pemasok_id',
        'kantin_id',
        'bahan_baku_id',
        'tanggal_setor',
        'jumlah',
        'harga_satuan',
        'total_harga',
        'status_pembayaran',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_setor' => 'date',
            'jumlah' => 'decimal:2',
            'harga_satuan' => 'decimal:2',
            'total_harga' => 'decimal:2',
        ];
    }

    public function pemasok(): BelongsTo
    {
        return $this->belongsTo(Pemasok::class);
    }

    public function kantin(): BelongsTo
    {
        return $this->belongsTo(Kantin::class);
    }

    public function bahanBaku(): BelongsTo
    {
        return $this->belongsTo(BahanBaku::class);
    }

    // Ubah total transaksi ke format rupiah.
    public function getTotalRupiahAttribute(): string
    {
        return rupiah($this->total_harga);
    }

    // Atur filter data sesuai pilihan yang dipilih.
    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (! $term) {
            return $query;
        }

        return $query->where(function (Builder $q) use ($term): void {
            $q->where('kode_setoran', 'like', "%{$term}%")
                ->orWhereHas('pemasok', fn (Builder $pq) => $pq->where('nama_pemasok', 'like', "%{$term}%"))
                ->orWhereHas('bahanBaku', fn (Builder $bq) => $bq->where('nama_bahan', 'like', "%{$term}%"));
        });
    }

    // Atur filter data sesuai pilihan yang dipilih.
    public function scopeFilterStatus(Builder $query, ?string $status): Builder
    {
        return in_array($status, ['belum_lunas', 'lunas'], true)
            ? $query->where('status_pembayaran', $status)
            : $query;
    }

    // Atur filter data sesuai pilihan yang dipilih.
    public function scopeFilterPemasok(Builder $query, ?int $pemasokId): Builder
    {
        return $pemasokId ? $query->where('pemasok_id', $pemasokId) : $query;
    }

    // Atur filter data sesuai pilihan yang dipilih.
    public function scopeFilterTanggal(Builder $query, ?string $dari, ?string $sampai): Builder
    {
        if ($dari) {
            $query->whereDate('tanggal_setor', '>=', $dari);
        }
        if ($sampai) {
            $query->whereDate('tanggal_setor', '<=', $sampai);
        }

        return $query;
    }
}