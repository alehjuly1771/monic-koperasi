@props(['title', 'subtitle' => null, 'back' => null, 'backLabel' => 'Kembali'])

<div class="page-header">
    <div class="min-w-0">
        @if ($back)
            <a href="{{ $back }}" class="page-back d-print-none"><i class="bi bi-arrow-left" aria-hidden="true"></i>{{ $backLabel }}</a>
        @endif
        <h1>{{ $title }}</h1>
        @if ($subtitle)
            <p>{{ $subtitle }}</p>
        @endif
    </div>
    @if ($slot->isNotEmpty())
        <div class="d-flex flex-wrap gap-2 d-print-none">{{ $slot }}</div>
    @endif
</div>
