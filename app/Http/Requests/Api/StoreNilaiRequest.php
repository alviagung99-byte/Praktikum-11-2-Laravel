<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class StoreNilaiRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'materi_id'  => ['required', 'integer', 'exists:materies,id'],
            'user_id'    => ['required', 'integer', 'exists:users,id'],
            'nilai'      => ['required', 'numeric', 'min:0', 'max:100'],
            'keterangan' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'nilai.min' => 'Nilai minimal adalah 0.',
            'nilai.max' => 'Nilai maksimal adalah 100.',
            'materi_id.exists' => 'Materi tidak ditemukan.',
            'user_id.exists'   => 'Siswa tidak ditemukan.',
        ];
    }
}
