@props(['selected' => null, 'name' => 'anggota_id', 'label' => 'Anggota'])

@php
    $error = $errors->first($name);
    // Setelah validasi gagal, tampilkan kembali anggota yang sudah dipilih.
    $selected = old($name)
        ? \App\Models\Anggota::find(old($name))
        : $selected;
@endphp

<div class="mb-3 member-picker"
     id="memberPicker"
     data-member-picker
     data-url="{{ route('anggota.cari') }}"
     data-summary-url="{{ route('anggota.ringkasan', '__ID__') }}">
    <label for="memberPickerSearch" class="form-label">{{ $label }} <span class="text-danger" aria-hidden="true">*</span></label>

    <input type="hidden" name="{{ $name }}" value="{{ $selected?->id }}" data-picker-value>

    <div data-picker-searchbox @if ($selected) hidden @endif>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-search" aria-hidden="true"></i></span>
            <input type="search" id="memberPickerSearch" @class(['form-control', 'is-invalid' => $error])
                   placeholder="Ketik nama, no. anggota, atau NIK (min. 2 huruf)"
                   autocomplete="off" role="combobox" aria-autocomplete="list" aria-expanded="false"
                   aria-controls="memberPickerResults" data-picker-search>
        </div>
        <div class="member-picker-results" id="memberPickerResults" role="listbox" aria-label="Hasil pencarian anggota" hidden data-picker-results></div>
    </div>

    <div class="member-selected" data-picker-selected @if (! $selected) hidden @endif>
        <div>
            <i class="bi bi-person-check me-2 text-success" aria-hidden="true"></i>
            <span class="fw-semibold" data-picker-selected-label>{{ $selected ? "{$selected->nama} ({$selected->no_anggota})" : '' }}</span>
        </div>
        <button type="button" class="btn btn-nm btn-sm" data-picker-clear>Ganti</button>
    </div>

    @if ($error)
        <div class="invalid-feedback d-block">{{ $error }}</div>
    @endif
    <noscript><div class="form-text text-danger">Pencarian anggota memerlukan JavaScript.</div></noscript>
</div>
