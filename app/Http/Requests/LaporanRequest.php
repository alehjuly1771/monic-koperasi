<?php

namespace App\Http\Requests;

use App\Services\LaporanService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;

class LaporanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('lihat-laporan');
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'jenis' => ['nullable', Rule::in(array_keys(LaporanService::JENIS))],
            'dari' => ['nullable', 'date'],
            'sampai' => ['nullable', 'date', 'after_or_equal:dari'],
        ];
    }

    public function jenis(): string
    {
        return $this->validated('jenis') ?? 'simpanan';
    }

    public function dari(): Carbon
    {
        return Carbon::parse($this->validated('dari') ?? today()->startOfMonth())->startOfDay();
    }

    public function sampai(): Carbon
    {
        return Carbon::parse($this->validated('sampai') ?? today())->endOfDay();
    }
}
