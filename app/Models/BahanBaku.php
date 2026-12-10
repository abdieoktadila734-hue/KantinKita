<?php

namespace App\Models;

use App\Models\Traits\HasSortableAndSearchable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BahanBaku extends Model
{
    use HasSortableAndSearchable;

    protected $table = 'bahan_baku';

    protected $fillable = [
        'kantin_id',
        'pemasok_id',
        'nama_bahan',
        'satuan',
        'stok',
        'stok_minimum',
        'harga_satuan',
    ];

    protected function casts(): array
    {
        return [
            'stok' => 'decimal:2',
            'stok_minimum' => 'decimal:2',
            'harga_satuan' => 'decimal:2',
        ];
    }

    public function kantin(): BelongsTo
    {
        return $this->belongsTo(Kantin::class);
    }

    public function pemasok(): BelongsTo
    {
        return $this->belongsTo(Pemasok::class);
    }

    public function logBahanBaku(): HasMany
    {
        return $this->hasMany(LogBahanBaku::class);
    }

    public function setoranPemasok(): HasMany
    {
        return $this->hasMany(SetoranPemasok::class);
    }

    // Cek apakah stok bahan sudah menyentuh batas minimum.
    public function isLowStock(): bool
    {
        return (float) $this->stok <= (float) $this->stok_minimum;
    }

    // Tampilkan bahan yang stoknya sudah di bawah batas minimum.
    public function scopeHampirHabis(Builder $query): Builder
    {
        return $query->whereColumn('stok', '<=', 'stok_minimum');
    }

    // Atur filter data sesuai pilihan yang dipilih.
    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (! $term) {
            return $query;
        }

        return $query->where(function (Builder $q) use ($term): void {
            $q->where('nama_bahan', 'like', "%{$term}%")
                ->orWhere('satuan', 'like', "%{$term}%");
        });
    }

    // Atur filter data sesuai pilihan yang dipilih.
    public function scopeFilterPemasok(Builder $query, ?int $pemasokId): Builder
    {
        return $pemasokId ? $query->where('pemasok_id', $pemasokId) : $query;
    }
}
