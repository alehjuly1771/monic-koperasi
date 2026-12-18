<?php

namespace App\Http\Requests\Simpanan;

use App\Http\Requests\Concerns\NormalizesMoney;
use App\Models\Simpanan;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreSimpananRequest extends FormRequest
{
    use NormalizesMoney;

    public function authorize(): bool
    {
        return $this->user()->can('create', Simpanan::class);
    }

    protected function prepareForValidation(): void
    {
        $this->normalizeMoney('jumlah');
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'anggota_id' => ['required', 'integer', Rule::exists('anggota', 'id')->whereNull('deleted_at')],
            'jenis' => ['required', Rule::in(array_keys(Simpanan::JENIS))],
            'tipe' => ['required', Rule::in(array_keys(Simpanan::TIPE))],
            'jumlah' => ['required', 'numeric', 'decimal:0,2', 'min:1000', 'max:1000000000'],
            'tanggal' => ['required', 'date', 'before_or_equal:today'],
            'keterangan' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function attributes(): array
    {
        return ['anggota_id' => 'anggota'];
    }
}
