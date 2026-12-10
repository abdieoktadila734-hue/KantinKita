<?php

namespace App\Models;

use App\Models\Traits\HasSortableAndSearchable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pemasok extends Model
{
    use HasSortableAndSearchable;
    protected $table = 'pemasok';

    protected $fillable = [
        'nama_pemasok',
        'nama_kontak',
        'no_telepon',
        'email',
        'alamat',
        'jenis_pasokan',
        'persentase_sekolah',
        'status',
    ];

    protected function casts(): array
    {
        return ['persentase_sekolah' => 'decimal:2'];
    }

    public function bahanBaku(): HasMany
    {
        return $this->hasMany(BahanBaku::class);
    }

    public function menu(): HasMany
    {
        return $this->hasMany(Menu::class);
    }

    public function pembayaranPemasok(): HasMany
    {
        return $this->hasMany(PembayaranPemasokRekap::class);
    }

    public function setoranPemasok(): HasMany
    {
        return $this->hasMany(SetoranPemasok::class);
    }

    // Atur filter data sesuai pilihan yang dipilih.
    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (! $term) {
            return $query;
        }

        return $query->where(function (Builder $q) use ($term): void {
            $q->where('nama_pemasok', 'like', "%{$term}%")
                ->orWhere('nama_kontak', 'like', "%{$term}%")
                ->orWhere('jenis_pasokan', 'like', "%{$term}%")
                ->orWhere('no_telepon', 'like', "%{$term}%");
        });
    }

    // Atur filter data sesuai pilihan yang dipilih.
    public function scopeFilterStatus(Builder $query, ?string $status): Builder
    {
        return in_array($status, ['aktif', 'nonaktif'], true)
            ? $query->where('status', $status)
            : $query;
    }
}
