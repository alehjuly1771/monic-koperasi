@props(['icon' => 'bi-inbox', 'message' => 'Belum ada data.'])

<div class="empty-state">
    <i class="bi {{ $icon }}" aria-hidden="true"></i>
    <p class="mb-0">{{ $message }}</p>
    {{ $slot }}
</div>
