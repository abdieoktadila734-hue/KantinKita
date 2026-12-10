<?php

namespace App\Models;

use App\Models\Traits\HasSortableAndSearchable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Murid extends Authenticatable
{
    use HasSortableAndSearchable, Notifiable;

    protected $table = 'murid';

    protected $fillable = [
        'nis',
        'nama',
        'kelas',
        'jenis_kelamin',
        'email',
        'password',
        'no_telepon',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function menuFavorit(): BelongsToMany
    {
        return $this->belongsToMany(Menu::class, 'menu_favorit')->withTimestamps();
    }

    public function transaksiPenjualan(): HasMany
    {
        return $this->hasMany(TransaksiPenjualan::class);
    }

    // Atur filter data sesuai pilihan yang dipilih.
    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (! $term) {
            return $query;
        }

        return $query->where(function (Builder $q) use ($term): void {
            $q->where('nis', 'like', "%{$term}%")
                ->orWhere('nama', 'like', "%{$term}%")
                ->orWhere('kelas', 'like', "%{$term}%")
                ->orWhere('email', 'like', "%{$term}%");
        });
    }
}