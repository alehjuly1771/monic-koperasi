<?php

namespace App\Http\Requests\Anggota;

use App\Http\Requests\Concerns\AnggotaRules;
use App\Models\Anggota;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class StoreAnggotaRequest extends FormRequest
{
    use AnggotaRules;

    public function authorize(): bool
    {
        return $this->user()->can('create', Anggota::class);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            ...$this->anggotaRules(),
            'buat_akun' => ['boolean'],
            'email' => ['exclude_unless:buat_akun,true', 'required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'password' => ['exclude_unless:buat_akun,true', 'required', 'confirmed', Password::defaults()],
            'catat_simpanan_pokok' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return $this->anggotaMessages();
    }

    public function dataAnggota(): array
    {
        return $this->anggotaData();
    }

    public function dataAkun(): ?array
    {
        return $this->boolean('buat_akun') ? $this->safe()->only(['email', 'password']) : null;
    }
}
