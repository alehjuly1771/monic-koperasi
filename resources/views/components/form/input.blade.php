@props([
    'name',
    'label',
    'type' => 'text',
    'value' => null,
    'help' => null,
    'id' => null,
    'bag' => 'default',
])

@php
    $id ??= $name;
    $error = $errors->getBag($bag)->first($name);
    $describedBy = trim(($help ? "{$id}-help " : '').($error ? "{$id}-error" : ''));
@endphp

<div {{ $attributes->only('class')->merge(['class' => str_contains((string) $attributes->get('class'), 'mb-') ? '' : 'mb-3']) }}>
    <label for="{{ $id }}" class="form-label">
        {{ $label }}
        @if ($attributes->get('required'))<span class="text-danger" aria-hidden="true">*</span>@endif
    </label>
    <input
        type="{{ $type }}"
        id="{{ $id }}"
        name="{{ $name }}"
        @if ($type !== 'password') value="{{ old($name, $value) }}" @endif
        {{ $attributes->except('class')->class(['form-control', 'is-invalid' => $error]) }}
        @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif
        @if ($error) aria-invalid="true" @endif
    >
    @if ($help)
        <div id="{{ $id }}-help" class="form-text">{{ $help }}</div>
    @endif
    <div id="{{ $id }}-error" class="invalid-feedback">{{ $error ?: 'Isian ini belum valid.' }}</div>
</div>
