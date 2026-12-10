<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PemasokRequest extends FormRequest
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
        return [
            'nama_pemasok' => ['required', 'string', 'max:255'],
            'nama_kontak' => ['nullable', 'string', 'max:255'],
            'no_telepon' => ['required', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:255'],
            'alamat' => ['nullable', 'string', 'max:1000'],
            'jenis_pasokan' => ['nullable', 'string', 'max:255'],
            'persentase_sekolah' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'status' => ['required', Rule::in(['aktif', 'nonaktif'])],
        ];
    }
}

