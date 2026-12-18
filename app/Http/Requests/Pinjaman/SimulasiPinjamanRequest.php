<?php

namespace App\Http\Requests\Pinjaman;

use App\Http\Requests\Concerns\NormalizesMoney;
use Illuminate\Foundation\Http\FormRequest;

class SimulasiPinjamanRequest extends FormRequest
{
    use NormalizesMoney;

    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    protected function prepareForValidation(): void
    {
        $this->normalizeMoney('jumlah_pinjaman');
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'jumlah_pinjaman' => [
                'required', 'numeric', 'decimal:0,2',
                'min:'.config('koperasi.plafon_min'),
                'max:'.config('koperasi.plafon_maks'),
            ],
            'tenor_bulan' => [
                'required', 'integer',
                'min:'.config('koperasi.tenor_min'),
                'max:'.config('koperasi.tenor_maks'),
            ],
        ];
    }

    public function attributes(): array
    {
        return [
            'jumlah_pinjaman' => 'jumlah pinjaman',
            'tenor_bulan' => 'tenor',
        ];
    }
}
