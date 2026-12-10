<?php

namespace App\Models;

use App\Models\Traits\HasSortableAndSearchable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

class Kantin extends Model
{
    use HasSortableAndSearchable;

    protected $table = 'kantin';

    protected $fillable = [
        'nama_kantin',
        'lokasi',
        'deskripsi',
        'jam_buka',
        'jam_tutup',
        'status',
    ];

    public function pengelolaKantin(): HasMany
    {
        return $this->hasMany(PengelolaKantin::class);
    }

    public function menu(): HasMany
    {
        return $this->hasMany(Menu::class);
    }

    public function bahanBaku(): HasMany
    {
        return $this->hasMany(BahanBaku::class);
    }

    public function transaksiPenjualan(): HasMany
    {
        return $this->hasMany(TransaksiPenjualan::class);
    }

    public function rekapStokHarian(): HasMany
    {
        return $this->hasMany(RekapStokHarian::class);
    }

    public function jadwalPiketKantin(): HasMany
    {
        return $this->hasMany(JadwalPiketKantin::class);
    }

    public function pengumumanKantin(): HasMany
    {
        return $this->hasMany(PengumumanKantin::class);
    }

    public function setoranPemasok(): HasMany
    {
        return $this->hasMany(SetoranPemasok::class);
    }

    /**
     * Hitung apakah kantin sedang buka berdasarkan status manual & jam operasional WIB.
     */
    public function isCurrentlyOpen(?Carbon $sekarang = null): bool
    {
        if ($this->status !== 'buka') {
            return false;
        }

        if (! $this->jam_buka || ! $this->jam_tutup) {
            return true;
        }

        $now = ($sekarang ?? now())->format('H:i:s');
        $buka = strlen($this->jam_buka) === 5 ? $this->jam_buka.':00' : $this->jam_buka;
        $tutup = strlen($this->jam_tutup) === 5 ? $this->jam_tutup.':00' : $this->jam_tutup;

        if ($buka <= $tutup) {
            return $now >= $buka && $now <= $tutup;
        }

        return $now >= $buka || $now <= $tutup;
    }

    /**
     * Ringkasan status operasional untuk tampilan UI.
     *
     * @return array{open: bool, label: string, key: string}
     */
    public function getStatusOperasionalAttribute(): array
    {
        if ($this->status === 'renovasi') {
            return ['open' => false, 'label' => 'Renovasi', 'key' => 'renovasi'];
        }

        if ($this->status === 'tutup') {
            return ['open' => false, 'label' => 'Tutup', 'key' => 'tutup'];
        }

        $bukaSekarang = $this->isCurrentlyOpen();

        return [
            'open' => $bukaSekarang,
            'label' => $bukaSekarang ? 'Buka' : 'Tutup (Jam Operasional)',
            'key' => $bukaSekarang ? 'buka' : 'tutup',
        ];
    }

    // Atur filter data sesuai pilihan yang dipilih.
    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (! $term) {
            return $query;
        }

        return $query->where(function (Builder $q) use ($term): void {
            $q->where('nama_kantin', 'like', "%{$term}%")
                ->orWhere('lokasi', 'like', "%{$term}%");
        });
    }
}
