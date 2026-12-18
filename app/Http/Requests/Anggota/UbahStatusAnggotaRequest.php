<?php

namespace App\Http\Requests\Anggota;

use App\Models\Anggota;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UbahStatusAnggotaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('changeStatus', $this->route('anggota'));
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'status' => ['required', Rule::in([Anggota::STATUS_AKTIF, Anggota::STATUS_NONAKTIF])],
        ];
    }
}
