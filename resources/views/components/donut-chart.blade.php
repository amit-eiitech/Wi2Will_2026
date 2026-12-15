@props(['heading' => '', 'items', 'centerLabel' => null, 'centerValue' => null])

@php
    if (!is_array($items) || count($items) === 0) {
        throw new \InvalidArgumentException('A donut chart requires at least one item.');
    }

    $total = 0;
    foreach ($items as $item) {
        if (!is_array($item) || !isset($item['label'], $item['value'], $item['color']) || !is_string($item['label']) || !is_string($item['color']) || !is_numeric($item['value']) || !is_finite((float) $item['value']) || $item['value'] < 0 || $item['value'] > 100) {
            throw new \InvalidArgumentException('Each donut chart item must have a label, color, and percentage between 0 and 100.');
        }

        $total += (float) $item['value'];
    }

    if ($total > 100.00000001) {
        throw new \InvalidArgumentException('Donut chart percentages cannot total more than 100.');
    }

    $offset = 0;
    $ariaLabel = collect($items)->map(fn(array $item): string => $item['label'] . ': ' . $item['value'] . '%')->implode(', ');
    if ($centerLabel !== null && $centerLabel !== '') {
        $ariaLabel = $centerLabel . ': ' . $ariaLabel;
    }
@endphp

<div {{ $attributes->merge(['class' => 'flex w-full flex-col items-center gap-3']) }}>
    <h3 class="text-2xl lg:text-3xl text-center font-bold rounded-full px-4 py-2.5 tracking-widest">{{ $heading }}</h3>
    <svg class="h-auto w-full max-w-64" viewBox="0 0 140 140" role="img" aria-label="{{ $ariaLabel }}">
        <circle cx="70" cy="70" r="53" fill="none" stroke="#E5E7EB" stroke-width="27" />

        @foreach ($items as $item)
            <circle cx="70" cy="70" r="53" fill="none" stroke="{{ $item['color'] }}" stroke-width="27" pathLength="100" stroke-dasharray="{{ $item['value'] }} {{ 100 - $item['value'] }}" stroke-dashoffset="{{ -$offset }}" transform="rotate(-90 70 70)" />
            @php($offset += (float) $item['value'])
        @endforeach

        @if ($centerLabel !== null && $centerLabel !== '')
            <text x="70" y="{{ $centerValue !== null && $centerValue !== '' ? 60 : 85 }}" text-anchor="middle" fill="#2E2C93" font-size="10" font-weight="600">
                {{ $centerLabel }}
            </text>
        @endif

        @if ($centerValue !== null && $centerValue !== '')
            <text x="70" y="{{ $centerLabel !== null && $centerLabel !== '' ? 80 : 85 }}" text-anchor="middle" fill="#FF751F" font-size="18" font-weight="700">
                {{ $centerValue }}
            </text>
        @endif
    </svg>

    <div class="flex w-full flex-wrap justify-center gap-x-4 gap-y-2">
        @foreach ($items as $item)
            <div class="inline-flex max-w-full items-center gap-2.5">
                <span class="size-3 shrink-0 rounded-full" style="background-color: {{ $item['color'] }}"></span>
                <div class="flex min-w-0 flex-wrap items-baseline gap-x-2">
                    <span class="min-w-0 wrap-break-word text-base font-semibold text-brand-indigo">{{ $item['label'] }}</span>
                    <span class="text-base font-english font-bold text-brand-indigo">{{ $item['value'] }}%</span>
                </div>
            </div>
        @endforeach
    </div>
</div>
