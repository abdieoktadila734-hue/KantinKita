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

    // Pengelola aktif hanya boleh melihat/mengubah/menghapus data milik kantinnya sendiri
    public function view(mixed $user, Model $resource): bool
    {
        if ($user instanceof PengelolaKantin) {
            return $user->status === 'aktif'
                && (int) $user->kantin_id === (int) $resource->getAttribute('kantin_id');
        }

        return false;
    }

    // Pastikan mutasi data (update) hanya untuk pengelola aktif dari kantin pemilik resource
    public function update(mixed $user, Model $resource): bool
    {
        if ($user instanceof PengelolaKantin) {
            return $user->status === 'aktif'
                && (int) $user->kantin_id === (int) $resource->getAttribute('kantin_id');
        }

        return false;
    }

    // Pastikan penghapusan data hanya untuk pengelola aktif dari kantin pemilik resource
    public function delete(mixed $user, Model $resource): bool
    {
        if ($user instanceof PengelolaKantin) {
            return $user->status === 'aktif'
                && (int) $user->kantin_id === (int) $resource->getAttribute('kantin_id');
        }

        return false;
    }
}
