<?php

namespace App\Http\Requests\Concerns;

/**
 * Input nominal di form ditampilkan dengan pemisah ribuan ("1.500.000").
 * Sebelum divalidasi, nilai dikembalikan ke angka murni ("1500000").
 */
trait NormalizesMoney
{
    protected function normalizeMoney(string ...$fields): void
    {
        $normalized = [];

        foreach ($fields as $field) {
            $value = $this->input($field);

            if (is_string($value) && $value !== '') {
                $value = str_replace(['Rp', ' ', '.'], '', $value);
                $normalized[$field] = str_replace(',', '.', $value);
            }
        }

        $this->merge($normalized);
    }
}
