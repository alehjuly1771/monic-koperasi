<?php

namespace App\Http\Requests\Pinjaman;

use Illuminate\Foundation\Http\FormRequest;

class PencairanPinjamanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('disburse', $this->route('pinjaman'));
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $pinjaman = $this->route('pinjaman');
        $palingAwal = ($pinjaman->diputuskan_pada ?? $pinjaman->tanggal_pengajuan)->toDateString();

        return [
            'tanggal_pencairan' => ['required', 'date', 'before_or_equal:today', 'after_or_equal:'.$palingAwal],
        ];
    }

    public function messages(): array
    {
        return [
            'tanggal_pencairan.after_or_equal' => 'Tanggal pencairan tidak boleh sebelum tanggal persetujuan pinjaman.',
        ];
    }
}
