@props([
    'href' => '#',
    'icon' => 'arrow-right',
    'label' => null,
])

@php
    $iconComponent = str_starts_with($icon, 'lucide-')
        ? $icon
        : 'lucide-' . ltrim($icon, '-');
@endphp

<a href="{{ $href }}" {{ $attributes->merge(['class' => 'btn-primary-orange']) }}>
    <span>{{ $label ?? $slot }}</span>
    <span class="icon" aria-hidden="true">
        <x-dynamic-component :component="$iconComponent" />
    </span>
</a>
