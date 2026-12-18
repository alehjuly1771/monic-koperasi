<?php

namespace App\Http\Requests\Auth;

use App\Http\Requests\Concerns\AnggotaRules;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
{
    use AnggotaRules;

    public function authorize(): bool
    {
        return true;
    }

    /**
     * Field role sengaja tidak diterima: registrasi publik selalu
     * menghasilkan akun anggota.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            ...$this->anggotaRules(),
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::defaults()],
            'persetujuan' => ['accepted'],
        ];
    }

    public function messages(): array
    {
        return [
            ...$this->anggotaMessages(),
            'persetujuan.accepted' => 'Anda harus menyetujui ketentuan keanggotaan koperasi.',
        ];
    }

    public function akunData(): array
    {
        return $this->safe()->only(['email', 'password']);
    }

    public function dataAnggota(): array
    {
        return $this->anggotaData();
    }
}
