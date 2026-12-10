<?php

namespace App\Models;

use App\Models\Traits\HasSortableAndSearchable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Menu extends Model
{
    use HasSortableAndSearchable;

    protected $table = 'menu';

    protected $fillable = [
        'kantin_id',
        'kategori_menu_id',
        'pemasok_id',
        'nama_menu',
        'deskripsi',
        'harga',
        'stok',
        'foto',
        'tersedia',
    ];

    protected function casts(): array
    {
        return [
            'harga' => 'decimal:2',
            'stok' => 'integer',
            'tersedia' => 'boolean',
        ];
    }

    public function kantin(): BelongsTo
    {
        return $this->belongsTo(Kantin::class);
    }

    public function kategoriMenu(): BelongsTo
    {
        return $this->belongsTo(KategoriMenu::class);
    }

    public function pemasok(): BelongsTo
    {
        return $this->belongsTo(Pemasok::class);
    }

    public function difavoritkanOleh(): BelongsToMany
    {
        return $this->belongsToMany(Murid::class, 'menu_favorit')->withTimestamps();
    }

    public function detailPenjualan(): HasMany
    {
        return $this->hasMany(DetailPenjualan::class);
    }

    // Tentukan alamat foto menu yang bisa dibuka.
    public function getFotoUrlAttribute(): ?string
    {
        if (! $this->foto) {
            return null;
        }

        if (str_starts_with($this->foto, 'http://') || str_starts_with($this->foto, 'https://')) {
            return $this->foto;
        }

        return Storage::disk('public')->url($this->foto);
    }

    // Ubah harga menu ke format rupiah.
    public function getHargaRupiahAttribute(): string
    {
        return rupiah($this->harga);
    }

    // Cek apakah menu bisa dipesan sekarang.
    public function isAvailableToOrder(): bool
    {
        return $this->tersedia
            && $this->stok > 0
            && ($this->relationLoaded('kantin') ? $this->kantin?->isCurrentlyOpen() : true);
    }

    // Atur filter data sesuai pilihan yang dipilih.
    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (! $term) {
            return $query;
        }

        return $query->where(function (Builder $q) use ($term): void {
            $q->where('nama_menu', 'like', "%{$term}%")
                ->orWhere('deskripsi', 'like', "%{$term}%");
        });
    }

    // Atur filter data sesuai pilihan yang dipilih.
    public function scopeFilterKategori(Builder $query, ?int $kategoriId): Builder
    {
        return $kategoriId ? $query->where('kategori_menu_id', $kategoriId) : $query;
    }

    // Atur filter data sesuai pilihan yang dipilih.
    public function scopeFilterTersedia(Builder $query, ?string $status): Builder
    {
        return match ($status) {
            'tersedia' => $query->where('tersedia', true)->where('stok', '>', 0),
            'habis' => $query->where(fn (Builder $q) => $q->where('tersedia', false)->orWhere('stok', '<=', 0)),
            default => $query,
        };
    }
}
