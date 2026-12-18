@props(['showErrors' => true])

@if (session('success'))
    <div class="alert alert-success d-flex gap-2 align-items-start" role="status">
        <i class="bi bi-check-circle-fill alert-icon" aria-hidden="true"></i>
        <div>{{ session('success') }}</div>
    </div>
@endif

@if (session('status'))
    <div class="alert alert-info d-flex gap-2 align-items-start" role="status">
        <i class="bi bi-info-circle-fill alert-icon" aria-hidden="true"></i>
        <div>{{ session('status') }}</div>
    </div>
@endif

{{-- Ringkasan error, termasuk pelanggaran aturan bisnis yang tidak terikat ke field form. --}}
@if ($showErrors && $errors->any())
    <div class="alert alert-danger d-flex gap-2 align-items-start" role="alert">
        <i class="bi bi-exclamation-circle-fill alert-icon" aria-hidden="true"></i>
        <div>
            @if ($errors->count() === 1)
                {{ $errors->first() }}
            @else
                <strong class="d-block mb-1">Ada {{ $errors->count() }} hal yang perlu diperbaiki:</strong>
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
@endif
