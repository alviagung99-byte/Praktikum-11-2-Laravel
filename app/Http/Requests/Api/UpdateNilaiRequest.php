<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class UpdateNilaiRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'nilai'      => ['sometimes', 'required', 'numeric', 'min:0', 'max:100'],
            'keterangan' => ['sometimes', 'nullable', 'string', 'max:255'],
        ];
    }
}
