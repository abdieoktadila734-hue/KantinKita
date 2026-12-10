<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
    // Cek apakah pengguna boleh mengirim data ini.
    public function authorize(): bool
    {
        return true;
    }

    // Tentukan isian dan format data yang harus dipenuhi.
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'identifier' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string'],
            'remember' => ['nullable', 'boolean'],
        ];
    }

    // Siapkan pesan kalau isian belum sesuai.
    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'identifier.required' => 'Email atau NIS wajib diisi.',
            'password.required' => 'Kata sandi wajib diisi.',
        ];
    }
}

