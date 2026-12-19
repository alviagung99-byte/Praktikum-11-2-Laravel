<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class StoreMateriRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'judul'     => ['required', 'string', 'max:200'],
            'mapel'     => ['required', 'string', 'max:100'],
            'deskripsi' => ['required', 'string'],
            'kelas'     => ['required', 'string', 'max:20'],
            // Cover opsional, maks 2 MB, hanya gambar
            'cover'     => ['nullable', 'file', 'max:2048',
                            'mimes:jpg,jpeg,png,webp'],
        ];
    }

    public function messages(): array
    {
        return [
            'cover.max'   => 'Ukuran cover maksimal 2 MB.',
            'cover.mimes' => 'Format cover harus jpg, jpeg, png, atau webp.',
        ];
    }
}
