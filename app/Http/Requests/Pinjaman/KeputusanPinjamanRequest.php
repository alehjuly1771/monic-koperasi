<?php

namespace App\Http\Requests\Pinjaman;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class KeputusanPinjamanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('decide', $this->route('pinjaman'));
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'keputusan' => ['required', Rule::in(['setujui', 'tolak'])],
            'catatan' => ['nullable', 'required_if:keputusan,tolak', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'catatan.required_if' => 'Alasan penolakan wajib diisi.',
        ];
    }
}
