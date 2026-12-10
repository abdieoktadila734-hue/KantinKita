<?php

namespace App\Http\Requests\Pengelola;

use App\Models\PengelolaKantin;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class JadwalPiketRequest extends FormRequest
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
        /** @var PengelolaKantin $user */
        $user = auth('pengelola')->user();
        $jadwalId = $this->route('jadwalPiket')?->id;

        return [
            'pengelola_kantin_id' => [
                'required',
                'integer',
                Rule::exists('pengelola_kantin', 'id')->where('kantin_id', $user->kantin_id),
            ],
            'tanggal' => [
                'required',
                'date',
                Rule::unique('jadwal_piket_kantin', 'tanggal')
                    ->where(fn ($q) => $q
                        ->where('pengelola_kantin_id', $this->input('pengelola_kantin_id'))
                        ->where('jam_mulai', $this->normalizeTime($this->input('jam_mulai')))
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
            'tanggal.unique' => 'Pengelola tersebut sudah memiliki jadwal piket pada tanggal dan jam mulai yang sama.',
            'jam_selesai.after' => 'Jam selesai harus lebih akhir dari jam mulai.',
        ];
    }

    // Rapikan format jam supaya seragam sebelum disimpan.
    protected function normalizeTime(?string $time): string
    {
        if (! $time) {
            return '';
        }

        return strlen($time) === 5 ? $time.':00' : $time;
    }
}

