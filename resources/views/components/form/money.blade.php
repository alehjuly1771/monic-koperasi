@props([
    'name',
    'label',
    'value' => null,
    'help' => null,
    'id' => null,
])

@php
    $id ??= $name;
    $error = $errors->first($name);
    // Nilai bisa berasal dari database ("50000.00") atau old input yang masih
    // berformat ribuan ("1.500.000"); keduanya dijadikan angka bulat polos.
    $current = (string) old($name, $value);
    if ($current !== '') {
        $current = preg_match('/^\d{1,3}(\.\d{3})+$/', $current)
            ? str_replace('.', '', $current)
            : (is_numeric($current) ? (string) (int) round((float) $current) : preg_replace('/\D/', '', $current));
    }
@endphp

{{-- Nominal rupiah: diformat dengan pemisah ribuan oleh JS (data-money),
     dinormalkan kembali di Form Request sebelum validasi. --}}
<div {{ $attributes->only('class')->merge(['class' => str_contains((string) $attributes->get('class'), 'mb-') ? '' : 'mb-3']) }}>
    <label for="{{ $id }}" class="form-label">
        {{ $label }}
        @if ($attributes->get('required'))<span class="text-danger" aria-hidden="true">*</span>@endif
    </label>
    <div class="input-group has-validation">
        <span class="input-group-text">Rp</span>
        <input
            type="text"
            inputmode="numeric"
            autocomplete="off"
            data-money
            id="{{ $id }}"
            name="{{ $name }}"
            value="{{ $current }}"
            pattern="[0-9.]+"
            {{ $attributes->except('class')->class(['form-control', 'is-invalid' => $error]) }}
            @if ($help || $error) aria-describedby="{{ $help ? $id.'-help' : '' }} {{ $error ? $id.'-error' : '' }}" @endif
            @if ($error) aria-invalid="true" @endif
        >
        <div id="{{ $id }}-error" class="invalid-feedback">{{ $error ?: 'Masukkan nominal yang valid.' }}</div>
    </div>
    @if ($help)
        <div id="{{ $id }}-help" class="form-text">{{ $help }}</div>
    @endif
</div>
