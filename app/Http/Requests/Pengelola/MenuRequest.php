<?php

namespace App\Http\Requests\Pengelola;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MenuRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth('pengelola')->check();
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'kategori_menu_id' => ['required', 'integer', 'exists:kategori_menu,id'],
            'pemasok_id' => ['nullable', 'integer', Rule::exists('pemasok', 'id')],
            'nama_menu' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
            'harga' => ['required', 'numeric', 'min:500', 'max:10000000'],
            'stok' => ['required', 'integer', 'min:0', 'max:100000'],
            'tersedia' => ['nullable', 'boolean'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'kategori_menu_id.required' => 'Kategori menu wajib dipilih.',
            'nama_menu.required' => 'Nama menu wajib diisi.',
            'harga.required' => 'Harga menu wajib diisi.',
            'harga.min' => 'Harga menu minimal Rp 500.',
            'stok.required' => 'Stok awal wajib diisi.',
            'foto.image' => 'Berkas harus berupa gambar.',
            'foto.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
        ];
    }
}

