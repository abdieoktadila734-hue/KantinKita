<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class KantinRequest extends FormRequest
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
            'nama_kantin' => ['required', 'string', 'max:255'],
            'lokasi' => ['nullable', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
            'jam_buka' => ['nullable', 'date_format:H:i'],
            'jam_tutup' => ['nullable', 'date_format:H:i', 'after:jam_buka'],
            'status' => ['required', Rule::in(['buka', 'tutup', 'renovasi'])],
        ];
    }

    // Siapkan pesan kalau isian belum sesuai.
    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'jam_tutup.after' => 'Jam tutup harus lebih akhir daripada jam buka.',
        ];
    }
}

