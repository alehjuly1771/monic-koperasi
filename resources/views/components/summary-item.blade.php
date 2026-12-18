@props(['label', 'value', 'hint' => null, 'tone' => null, 'href' => null])

@php($tag = $href ? 'a' : 'div')

<{{ $tag }} @if ($href) href="{{ $href }}" @endif class="summary-item">
    <div class="summary-label">{{ $label }}</div>
    <div @class(['summary-value', "tone-{$tone}" => $tone])>{{ $value }}</div>
    @if ($hint)
        <div class="summary-hint">{{ $hint }}</div>
    @endif
</{{ $tag }}>
