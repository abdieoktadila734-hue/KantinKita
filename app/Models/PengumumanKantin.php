<?php

namespace App\Models;

use App\Models\Traits\HasSortableAndSearchable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PengumumanKantin extends Model
{
    use HasSortableAndSearchable;
    protected $table = 'pengumuman_kantin';

    protected $fillable = [
        'admin_id',
        'kantin_id',
        'judul',
        'isi',
        'tanggal_mulai',
        'tanggal_berakhir',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_mulai' => 'date',
            'tanggal_berakhir' => 'date',
        ];
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(Admin::class);
    }

    public function kantin(): BelongsTo
    {
        return $this->belongsTo(Kantin::class);
    }

    // Atur filter data sesuai pilihan yang dipilih.
    public function scopeAktif(Builder $query): Builder
    {
        $hariIni = now()->toDateString();

        return $query->where('status', 'terbit')
            ->where(function (Builder $q) use ($hariIni): void {
                $q->whereNull('tanggal_mulai')->orWhereDate('tanggal_mulai', '<=', $hariIni);
            })
            ->where(function (Builder $q) use ($hariIni): void {
                $q->whereNull('tanggal_berakhir')->orWhereDate('tanggal_berakhir', '>=', $hariIni);
            });
    }

    // Atur filter data sesuai pilihan yang dipilih.
    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (! $term) {
            return $query;
        }

        return $query->where(function (Builder $q) use ($term): void {
            $q->where('judul', 'like', "%{$term}%")
                ->orWhere('isi', 'like', "%{$term}%");
        });
    }

    // Atur filter data sesuai pilihan yang dipilih.
    public function scopeFilterStatus(Builder $query, ?string $status): Builder
    {
        return in_array($status, ['draft', 'terbit', 'arsip'], true)
            ? $query->where('status', $status)
            : $query;
    }
}