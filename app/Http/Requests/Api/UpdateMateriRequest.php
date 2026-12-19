<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMateriRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'judul'       => ['sometimes', 'required', 'string', 'max:200'],
            'mapel'       => ['sometimes', 'required', 'string', 'max:100'],
            'deskripsi'   => ['sometimes', 'required', 'string'],
            'kelas'       => ['sometimes', 'required', 'string', 'max:20'],
            'cover'       => ['nullable', 'file', 'max:2048',
                              'mimes:jpg,jpeg,png,webp'],
            'remove_cover'=> ['sometimes', 'boolean'],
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
