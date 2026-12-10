<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class JadwalPiketAdminRequest extends FormRequest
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
        $jadwalId = $this->route('jadwalPiket')?->id;
        $kantinId = (int) $this->input('kantin_id');

        return [
            'kantin_id' => ['required', 'integer', 'exists:kantin,id'],
            'pengelola_kantin_id' => [
                'required',
                'integer',
                Rule::exists('pengelola_kantin', 'id')->where('kantin_id', $kantinId),
            ],
            'tanggal' => [
                'required',
                'date',
                Rule::unique('jadwal_piket_kantin', 'tanggal')
                    ->where(fn ($q) => $q
                        ->where('pengelola_kantin_id', $this->input('pengelola_kantin_id'))
                        ->where('jam_mulai', strlen((string) $this->input('jam_mulai')) === 5 ? $this->input('jam_mulai').':00' : $this->input('jam_mulai'))
                    )
                    ->ignore($jadwalId),
            ],
            'jam_mulai' => ['required', 'date_format:H:i'],
            'jam_selesai' => ['required', 'date_format:H:i', 'after:jam_mulai'],
            'status' => ['required', Rule::in(['terjadwal', 'hadir', 'tidak_hadir'])],
            'catatan' => ['nullable', 'string', 'max:500'],
        ];
    }

    // Siapkan pesan kalau isian belum sesuai.
    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'pengelola_kantin_id.exists' => 'Pengelola yang dipilih tidak terdaftar di kantin tersebut.',
            'tanggal.unique' => 'Pengelola tersebut sudah memiliki jadwal piket pada tanggal dan jam mulai yang sama.',
        ];
    }
}

