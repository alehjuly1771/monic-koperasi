<?php

namespace App\Http\Requests\Anggota;

use App\Http\Requests\Concerns\AnggotaRules;
use Illuminate\Foundation\Http\FormRequest;

class UpdateAnggotaRequest extends FormRequest
{
    use AnggotaRules;

    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('anggota'));
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return $this->anggotaRules($this->route('anggota')->id);
    }

    public function messages(): array
    {
        return $this->anggotaMessages();
    }

    public function dataAnggota(): array
    {
        return $this->anggotaData();
    }
}
