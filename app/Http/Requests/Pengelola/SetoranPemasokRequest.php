<?php

namespace App\Http\Requests\Pengelola;

use App\Models\PengelolaKantin;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SetoranPemasokRequest extends FormRequest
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

        return [
            'pemasok_id' => ['required', 'integer', 'exists:pemasok,id'],
            'bahan_baku_id' => [
                'required',
                'integer',
                Rule::exists('bahan_baku', 'id')->where('kantin_id', $user->kantin_id),
            ],
            'tanggal_setor' => ['required', 'date'],
            'jumlah' => ['required', 'numeric', 'min:0.01', 'max:1000000'],
            'harga_satuan' => ['required', 'numeric', 'min:1', 'max:100000000'],
            'status_pembayaran' => ['required', Rule::in(['belum_lunas', 'lunas'])],
            'catatan' => ['nullable', 'string', 'max:500'],
        ];
    }
}

