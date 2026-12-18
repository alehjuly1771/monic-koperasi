@props(['cols' => 4])

{{-- Kumpulan angka ringkasan dalam satu permukaan, dipisah garis tipis. Isi dengan <x-summary-item>. --}}
<div {{ $attributes->merge(['class' => 'summary-strip']) }} style="--summary-cols: {{ $cols }}">
    {{ $slot }}
</div>
