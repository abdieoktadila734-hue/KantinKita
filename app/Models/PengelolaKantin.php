<?php

namespace App\Models;

use App\Models\Traits\HasSortableAndSearchable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class PengelolaKantin extends Authenticatable
{
    use HasSortableAndSearchable, Notifiable;

    protected $table = 'pengelola_kantin';

    protected $fillable = [
        'kantin_id',
        'nama',
        'email',
        'password',
        'no_telepon',
        'jabatan',
        'status',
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

    public function kantin(): BelongsTo
    {
        return $this->belongsTo(Kantin::class);
    }

    public function logBahanBaku(): HasMany
    {
        return $this->hasMany(LogBahanBaku::class);
    }

    public function transaksiPenjualan(): HasMany
    {
        return $this->hasMany(TransaksiPenjualan::class);
    }

    public function jadwalPiketKantin(): HasMany
    {
        return $this->hasMany(JadwalPiketKantin::class);
    }

    // Atur filter data sesuai pilihan yang dipilih.
    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (! $term) {
            return $query;
        }

        return $query->where(function (Builder $q) use ($term): void {
            $q->where('nama', 'like', "%{$term}%")
                ->orWhere('email', 'like', "%{$term}%")
                ->orWhere('jabatan', 'like', "%{$term}%");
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