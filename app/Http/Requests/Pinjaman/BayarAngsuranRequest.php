<?php

namespace App\Http\Requests\Pinjaman;

use Illuminate\Foundation\Http\FormRequest;

class BayarAngsuranRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('payInstallment', $this->route('pinjaman'));
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'tanggal_bayar' => ['required', 'date', 'before_or_equal:today'],
            'keterangan' => ['nullable', 'string', 'max:255'],
        ];
    }
}
