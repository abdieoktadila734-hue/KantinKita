<?php

namespace App\Models\Traits;

use Illuminate\Database\Eloquent\Builder;

trait HasSortableAndSearchable
{
    /**
     * Terapkan sorting dengan validasi whitelist kolom agar aman dari SQL injection.
     *
     * @param  array<string, string>  $allowedColumns  Map ['param_key' => 'column_name']
     */
    public function scopeSortWithWhitelist(
        Builder $query,
        ?string $sortBy,
        ?string $sortDir,
        array $allowedColumns,
        string $defaultColumn = 'created_at',
        string $defaultDir = 'desc'
    ): Builder {
        $column = $allowedColumns[$sortBy] ?? $defaultColumn;
        $direction = strtolower((string) $sortDir) === 'asc' ? 'asc' : (strtolower((string) $sortDir) === 'desc' ? 'desc' : $defaultDir);

        return $query->orderBy($column, $direction);
    }

    /**
     * Batasi query pada kantin tertentu (untuk pengelola atau filter admin).
     */
    public function scopeMilikKantin(Builder $query, ?int $kantinId): Builder
    {
        if ($kantinId === null) {
            return $query;
        }

        return $query->where($this->getTable().'.kantin_id', $kantinId);
    }
}

