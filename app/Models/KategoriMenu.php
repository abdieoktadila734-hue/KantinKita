<?php

namespace App\Models;

use App\Models\Traits\HasSortableAndSearchable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KategoriMenu extends Model
{
    use HasSortableAndSearchable;
    protected $table = 'kategori_menu';

    protected $fillable = [
        'nama_kategori',
        'deskripsi',
    ];

    public function menu(): HasMany
    {
        return $this->hasMany(Menu::class);
    }

    // Atur filter data sesuai pilihan yang dipilih.
    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (! $term) {
            return $query;
        }

        return $query->where(function (Builder $q) use ($term): void {
            $q->where('nama_kategori', 'like', "%{$term}%")
                ->orWhere('deskripsi', 'like', "%{$term}%");
        });
    }
}