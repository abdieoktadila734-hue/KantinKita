<?php

namespace App\Http\Requests\Pengelola;

use Illuminate\Foundation\Http\FormRequest;

class BahanBakuRequest extends FormRequest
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
            'pemasok_id' => ['nullable', 'integer', 'exists:pemasok,id'],
            'nama_bahan' => ['required', 'string', 'max:255'],
            'satuan' => ['required', 'string', 'max:20'],
            'stok' => ['required', 'numeric', 'min:0', 'max:1000000'],
            'stok_minimum' => ['required', 'numeric', 'min:0', 'max:1000000'],
            'harga_satuan' => ['required', 'numeric', 'min:0', 'max:100000000'],
        ];
    }
}

