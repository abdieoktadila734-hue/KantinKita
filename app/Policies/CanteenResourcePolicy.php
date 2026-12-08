<?php

namespace App\Policies;

use App\Models\Admin;
use App\Models\PengelolaKantin;
use Illuminate\Database\Eloquent\Model;

class CanteenResourcePolicy
{
    /**
     * Admin memiliki akses penuh pada seluruh sumber daya kantin.
     */
    public function before(mixed $user, string $ability): ?bool
    {
        if ($user instanceof Admin) {
            return true;
        }

        return null;
    }

    public function view(mixed $user, Model $resource): bool
    {
        if ($user instanceof PengelolaKantin) {
            return $user->status === 'aktif'
                && (int) $user->kantin_id === (int) $resource->getAttribute('kantin_id');
        }

        return false;
    }

    public function update(mixed $user, Model $resource): bool
    {
        if ($user instanceof PengelolaKantin) {
            return $user->status === 'aktif'
                && (int) $user->kantin_id === (int) $resource->getAttribute('kantin_id');
        }

        return false;
    }

    public function delete(mixed $user, Model $resource): bool
    {
        if ($user instanceof PengelolaKantin) {
            return $user->status === 'aktif'
                && (int) $user->kantin_id === (int) $resource->getAttribute('kantin_id');
        }

        return false;
    }
}
