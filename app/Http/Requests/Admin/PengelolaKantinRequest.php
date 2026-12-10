<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PengelolaKantinRequest extends FormRequest
{
    // Cek apakah pengguna boleh mengirim data ini.
    public function authorize(): bool
    {
        return auth('admin')->check();
    }

    // Tentukan isian dan format data yang harus dipenuhi.
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $pengelolaId = $this->route('pengelolaKantin')?->id;
        $passwordRule = $pengelolaId ? ['nullable', 'string', 'min:6', 'confirmed'] : ['required', 'string', 'min:6', 'confirmed'];

        return [
            'kantin_id' => ['required', 'integer', 'exists:kantin,id'],
            'nama' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('pengelola_kantin', 'email')->ignore($pengelolaId)],
            'no_telepon' => ['nullable', 'string', 'max:20'],
            'jabatan' => ['required', 'string', 'max:100'],
            'status' => ['required', Rule::in(['aktif', 'nonaktif'])],
            'password' => $passwordRule,
        ];
    }
}

