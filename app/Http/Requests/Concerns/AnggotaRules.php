<?php

namespace App\Http\Requests\Concerns;

use Illuminate\Validation\Rule;

trait AnggotaRules
{
    /**
     * @return array<string, mixed>
     */
    protected function anggotaRules(?int $ignoreId = null): array
    {
        return [
            'nik' => ['required', 'digits:16', Rule::unique('anggota', 'nik')->ignore($ignoreId)],
            'nama' => ['required', 'string', 'max:255'],
            'jenis_kelamin' => ['required', Rule::in(['L', 'P'])],
            'tempat_lahir' => ['required', 'string', 'max:100'],
            'tanggal_lahir' => ['required', 'date', 'before_or_equal:'.now()->subYears(17)->toDateString()],
            'alamat' => ['required', 'string', 'max:500'],
            'no_hp' => ['required', 'string', 'regex:/^(\+62|62|0)8[0-9]{7,12}$/'],
            'pekerjaan' => ['nullable', 'string', 'max:100'],
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function anggotaMessages(): array
    {
        return [
            'tanggal_lahir.before_or_equal' => 'Usia anggota minimal 17 tahun.',
            'no_hp.regex' => 'Format nomor HP tidak valid (contoh: 081234567890).',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    protected function anggotaData(): array
    {
        return $this->safe()->only(array_keys($this->anggotaRules()));
    }
}
