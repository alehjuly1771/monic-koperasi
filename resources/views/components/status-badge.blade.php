@props(['status', 'label' => null])

@php
    $tone = match ($status) {
        'aktif', 'lunas', 'disetujui', 'setor' => 'success',
        'pending', 'diajukan', 'belum_bayar' => 'warning',
        'ditolak', 'nonaktif', 'tarik', 'terlambat' => 'danger',
        'dicairkan' => 'primary',
        default => 'muted',
    };
@endphp

<span class="badge-status tone-{{ $tone }}">{{ $label ?? ucfirst(str_replace('_', ' ', $status)) }}</span>
