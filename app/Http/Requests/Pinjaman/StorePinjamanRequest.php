<?php

namespace App\Http\Requests\Pinjaman;

use App\Models\Pinjaman;
use Illuminate\Validation\Rule;

class StorePinjamanRequest extends SimulasiPinjamanRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', Pinjaman::class);
    }

    /**
     * Anggota tidak mengirim anggota_id; pengajuan selalu atas nama dirinya.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $rules = [
            ...parent::rules(),
            'tujuan' => ['required', 'string', 'min:10', 'max:1000'],
        ];

        if ($this->user()->isStaff()) {
            $rules['anggota_id'] = ['required', 'integer', Rule::exists('anggota', 'id')->whereNull('deleted_at')];
        }

        return $rules;
    }

    public function attributes(): array
    {
        return [...parent::attributes(), 'anggota_id' => 'anggota', 'tujuan' => 'tujuan pinjaman'];
    }
}
