<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class KategoriMenuRequest extends FormRequest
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
        $kategoriId = $this->route('kategoriMenu')?->id;

        return [
            'nama_kategori' => ['required', 'string', 'max:255', Rule::unique('kategori_menu', 'nama_kategori')->ignore($kategoriId)],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
        ];
    }
}

