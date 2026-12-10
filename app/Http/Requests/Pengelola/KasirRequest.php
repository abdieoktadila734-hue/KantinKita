<?php

namespace App\Http\Requests\Pengelola;

use Illuminate\Foundation\Http\FormRequest;

class KasirRequest extends FormRequest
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
            'catatan' => ['nullable', 'string', 'max:500'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.menu_id' => ['required', 'integer', 'exists:menu,id'],
            'items.*.jumlah' => ['required', 'integer', 'min:1', 'max:99'],
            'items.*.catatan' => ['nullable', 'string', 'max:200'],
        ];
    }

    // Siapkan pesan kalau isian belum sesuai.
    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'items.required' => 'Pilih minimal satu menu untuk transaksi kasir.',
            'items.min' => 'Pilih minimal satu menu untuk transaksi kasir.',
            'items.*.jumlah.required' => 'Jumlah item wajib diisi.',
            'items.*.jumlah.min' => 'Jumlah item minimal 1.',
            'items.*.jumlah.max' => 'Jumlah item maksimal 99.',
        ];
    }
}
