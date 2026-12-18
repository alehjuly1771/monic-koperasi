<?php

namespace App\Http\Requests\Profil;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProfilRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Anggota mengubah nama lewat petugas agar konsisten dengan data
     * keanggotaan (NIK/KTP); di sini hanya email dan nomor HP.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $user = $this->user();

        $rules = [
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
        ];

        if ($user->isStaff()) {
            $rules['name'] = ['required', 'string', 'max:255'];
        }

        if ($user->anggota) {
            $rules['no_hp'] = ['required', 'string', 'regex:/^(\+62|62|0)8[0-9]{7,12}$/'];
            $rules['alamat'] = ['required', 'string', 'max:500'];
        }

        return $rules;
    }

    public function messages(): array
    {
        return ['no_hp.regex' => 'Format nomor HP tidak valid (contoh: 081234567890).'];
    }

    public function attributes(): array
    {
        return ['name' => 'nama'];
    }
}
