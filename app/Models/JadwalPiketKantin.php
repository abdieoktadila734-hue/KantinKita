<?php

namespace App\Models;

use App\Models\Traits\HasSortableAndSearchable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JadwalPiketKantin extends Model
{
    use HasSortableAndSearchable;
    protected $table = 'jadwal_piket_kantin';

    protected $fillable = [
        'kantin_id',
        'pengelola_kantin_id',
        'tanggal',
        'jam_mulai',
        'jam_selesai',
        'status',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
        ];
    }

    public function kantin(): BelongsTo
    {
        return $this->belongsTo(Kantin::class);
    }

    public function pengelolaKantin(): BelongsTo
    {
        return $this->belongsTo(PengelolaKantin::class);
    }

    // Atur filter data sesuai pilihan yang dipilih.
    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (! $term) {
            return $query;
        }

        return $query->where(function (Builder $q) use ($term): void {
            $q->where('catatan', 'like', "%{$term}%")
                ->orWhereHas('pengelolaKantin', fn (Builder $pq) => $pq->where('nama', 'like', "%{$term}%"));
        });
    }

    // Atur filter data sesuai pilihan yang dipilih.
    public function scopeFilterStatus(Builder $query, ?string $status): Builder
    {
        return in_array($status, ['terjadwal', 'hadir', 'tidak_hadir'], true)
            ? $query->where('status', $status)
            : $query;
    }

    // Atur filter data sesuai pilihan yang dipilih.
    public function scopeFilterTanggal(Builder $query, ?string $dari, ?string $sampai): Builder
    {
        if ($dari) {
            $query->whereDate('tanggal', '>=', $dari);
        }
        if ($sampai) {
            $query->whereDate('tanggal', '<=', $sampai);
        }

        return $query;
    }
}