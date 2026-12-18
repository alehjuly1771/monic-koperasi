@props([
    'name',
    'label',
    'value' => null,
    'help' => null,
    'id' => null,
    'rows' => 3,
])

@php
    $id ??= $name;
    $error = $errors->first($name);
@endphp

<div {{ $attributes->only('class')->merge(['class' => str_contains((string) $attributes->get('class'), 'mb-') ? '' : 'mb-3']) }}>
    <label for="{{ $id }}" class="form-label">
        {{ $label }}
        @if ($attributes->get('required'))<span class="text-danger" aria-hidden="true">*</span>@endif
    </label>
    <textarea
        id="{{ $id }}"
        name="{{ $name }}"
        rows="{{ $rows }}"
        {{ $attributes->except('class')->class(['form-control', 'is-invalid' => $error]) }}
        @if ($help || $error) aria-describedby="{{ $help ? $id.'-help' : '' }} {{ $error ? $id.'-error' : '' }}" @endif
        @if ($error) aria-invalid="true" @endif
    >{{ old($name, $value) }}</textarea>
    @if ($help)
        <div id="{{ $id }}-help" class="form-text">{{ $help }}</div>
    @endif
    <div id="{{ $id }}-error" class="invalid-feedback">{{ $error ?: 'Isian ini belum valid.' }}</div>
</div>
