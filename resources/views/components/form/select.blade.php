@props([
    'name',
    'label',
    'options' => [],
    'value' => null,
    'placeholder' => null,
    'help' => null,
    'id' => null,
])

@php
    $id ??= $name;
    $error = $errors->first($name);
    $selected = (string) old($name, $value);
@endphp

<div {{ $attributes->only('class')->merge(['class' => str_contains((string) $attributes->get('class'), 'mb-') ? '' : 'mb-3']) }}>
    <label for="{{ $id }}" class="form-label">
        {{ $label }}
        @if ($attributes->get('required'))<span class="text-danger" aria-hidden="true">*</span>@endif
    </label>
    <select
        id="{{ $id }}"
        name="{{ $name }}"
        {{ $attributes->except('class')->class(['form-select', 'is-invalid' => $error]) }}
        @if ($help || $error) aria-describedby="{{ $help ? $id.'-help' : '' }} {{ $error ? $id.'-error' : '' }}" @endif
        @if ($error) aria-invalid="true" @endif
    >
        @if ($placeholder)
            <option value="">{{ $placeholder }}</option>
        @endif
        @foreach ($options as $optionValue => $optionLabel)
            <option value="{{ $optionValue }}" @selected($selected === (string) $optionValue)>{{ $optionLabel }}</option>
        @endforeach
    </select>
    @if ($help)
        <div id="{{ $id }}-help" class="form-text">{{ $help }}</div>
    @endif
    <div id="{{ $id }}-error" class="invalid-feedback">{{ $error ?: 'Pilih salah satu opsi.' }}</div>
</div>
