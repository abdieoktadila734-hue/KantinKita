<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MuridRequest extends FormRequest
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
        $muridId = $this->route('murid')?->id;
        $passwordRule = $muridId ? ['nullable', 'string', 'min:6', 'confirmed'] : ['required', 'string', 'min:6', 'confirmed'];

        return [
            'nis' => ['required', 'string', 'max:20', Rule::unique('murid', 'nis')->ignore($muridId)],
            'nama' => ['required', 'string', 'max:255'],
            'kelas' => ['required', 'string', 'max:20'],
            'jenis_kelamin' => ['required', Rule::in(['L', 'P'])],
            'email' => ['nullable', 'email', 'max:255', Rule::unique('murid', 'email')->ignore($muridId)],
            'no_telepon' => ['nullable', 'string', 'max:20'],
            'password' => $passwordRule,
        ];
    }
}

