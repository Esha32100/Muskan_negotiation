{{--
    StatCard — the KPI tile every dashboard opens with.

        <x-pc.stat-card label="Active negotiations" value="4" icon="arrow-left-right"
                        tone="brand" delta="+2" trend="up" hint="vs last month"
                        :spark="[3,5,4,7,6,9]" :href="route('buyer.negotiations')" />
--}}
@props([
    'label',
    'value',
    'icon' => null,
    'tone' => 'brand',
    'delta' => null,
    'trend' => null,      // up | down | flat
    'hint' => null,
    'spark' => [],
    'href' => null,
])

@php
    $stroke = [
        'brand' => '#4f46e5', 'green' => '#10b981', 'amber' => '#f59e0b',
        'red' => '#f43f5e', 'violet' => '#8b5cf6', 'sky' => '#0ea5e9', 'slate' => '#94a3b8',
    ][$tone] ?? '#4f46e5';

    // Normalise the series into a 100 x 26 viewBox polyline.
    $points = '';
    if (count($spark) > 1) {
        $min = min($spark);
        $range = max(max($spark) - $min, 0.001);
        $step = 100 / (count($spark) - 1);
        $points = collect($spark)
            ->map(fn ($v, $i) => round($i * $step, 2) . ',' . round(24 - (($v - $min) / $range) * 22, 2))
            ->implode(' ');
    }

    $tag = $href ? 'a' : 'div';
@endphp

<{{ $tag }} @if($href) href="{{ $href }}" @endif
    {{ $attributes->class(['pc-card pc-card--hover p-3 d-block text-decoration-none h-100']) }}>

    <div class="d-flex align-items-start justify-content-between gap-2">
        <div class="min-w-0">
            <p class="pc-stat__label mb-1">{{ $label }}</p>
            <p class="pc-stat__value mb-0">{{ $value }}</p>
        </div>

        @if($icon)
            <span class="pc-stat__icon pc-tone-{{ $tone }}"><i class="bi bi-{{ $icon }}"></i></span>
        @endif
    </div>

    @if($delta || $hint)
        <div class="d-flex flex-wrap align-items-center gap-2 mt-2">
            @if($delta)
                <span class="pc-stat__delta pc-stat__delta--{{ $trend ?? 'flat' }}">
                    @if($trend === 'up')<i class="bi bi-arrow-up-short"></i>@endif
                    @if($trend === 'down')<i class="bi bi-arrow-down-short"></i>@endif
                    {{ $delta }}
                </span>
            @endif
            @if($hint)<span class="pc-text-xs pc-text-muted">{{ $hint }}</span>@endif
        </div>
    @endif

    @if($points)
        <svg viewBox="0 0 100 26" preserveAspectRatio="none" class="w-100 mt-2" height="26" aria-hidden="true">
            <polyline points="{{ $points }}" fill="none" stroke="{{ $stroke }}" stroke-width="2"
                      stroke-linecap="round" stroke-linejoin="round" vector-effect="non-scaling-stroke" opacity=".9" />
        </svg>
    @endif
</{{ $tag }}>
