<?php

namespace App\Http\Requests\Pengelola;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class LogBahanBakuRequest extends FormRequest
{
    // Cek apakah pengguna boleh mengirim data ini.
    public function authorize(): bool
    {
        return auth('pengelola')->check();
    }

    // Tentukan isian dan format data yang harus dipenuhi.
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'jenis' => ['required', Rule::in(['masuk', 'keluar', 'penyesuaian', 'rusak'])],
            'jumlah' => ['required', 'numeric', 'min:0.01', 'max:1000000'],
            'keterangan' => ['nullable', 'string', 'max:500'],
        ];
    }
}

