{{--
    StatCard — the KPI tile used across all three dashboards.

      <x-stat-card label="Active negotiations" value="4" delta="+2" trend="up"
                   icon="scale" tone="brand" hint="vs last month" :spark="[3,5,4,7,6,9]" />
--}}
@props([
    'label',
    'value',
    'valueExpr' => null,
    'delta' => null,
    'trend' => null,        // up | down | flat
    'icon' => null,
    'tone' => 'brand',
    'hint' => null,
    'spark' => [],          // tiny inline sparkline series
])

@php
    $tones = [
        'brand'   => 'bg-brand-50 text-brand-600',
        'green'   => 'bg-emerald-50 text-emerald-600',
        'amber'   => 'bg-amber-50 text-amber-600',
        'red'     => 'bg-rose-50 text-rose-600',
        'violet'  => 'bg-violet-50 text-violet-600',
        'slate'   => 'bg-slate-100 text-slate-500',
    ];

    $trendClass = ['up' => 'text-emerald-600 bg-emerald-50', 'down' => 'text-rose-600 bg-rose-50'][$trend] ?? 'text-slate-500 bg-slate-100';
    $strokeColor = ['brand' => '#4f46e5', 'green' => '#059669', 'amber' => '#d97706', 'red' => '#e11d48', 'violet' => '#7c3aed', 'slate' => '#64748b'][$tone] ?? '#4f46e5';

    // Normalise the sparkline into a 100x28 viewBox polyline.
    $points = '';
    if (count($spark) > 1) {
        $min = min($spark); $max = max($spark); $range = max($max - $min, 0.001);
        $step = 100 / (count($spark) - 1);
        $points = collect($spark)
            ->map(fn ($v, $i) => round($i * $step, 2) . ',' . round(26 - (($v - $min) / $range) * 24, 2))
            ->implode(' ');
    }
@endphp

<div {{ $attributes->merge(['class' => 'group relative rounded-2xl bg-white ring-1 ring-slate-900/5 shadow-sm p-4 transition-all duration-200 hover:shadow-md hover:-translate-y-0.5']) }}>
    <div class="flex items-start justify-between gap-3">
        <div class="min-w-0">
            {{-- Wraps rather than truncates: these cards sit two-across on phones. --}}
            <p class="text-[11px] font-semibold text-slate-500 leading-snug">{{ $label }}</p>

            <p class="text-[26px] font-extrabold text-slate-900 tracking-tight leading-none mt-2 tabular-nums"
               @if($valueExpr) x-text="{{ $valueExpr }}" @endif>@if(! $valueExpr){{ $value }}@endif</p>

            <div class="flex flex-wrap items-center gap-x-1.5 gap-y-1 mt-2">
                @if($delta)
                    <span class="inline-flex items-center gap-0.5 px-1.5 py-0.5 rounded-md text-[10.5px] font-bold {{ $trendClass }}">
                        @if($trend === 'up')<x-icon name="arrow-trending-up" class="w-3 h-3" />@endif
                        @if($trend === 'down')<x-icon name="arrow-trending-down" class="w-3 h-3" />@endif
                        {{ $delta }}
                    </span>
                @endif
                @if($hint)
                    <span class="text-[10.5px] text-slate-400 leading-snug">{{ $hint }}</span>
                @endif
            </div>
        </div>

        @if($icon)
            <span class="w-9 h-9 rounded-xl flex items-center justify-center shrink-0 transition-transform duration-200 group-hover:scale-110 {{ $tones[$tone] ?? $tones['brand'] }}">
                <x-icon :name="$icon" class="w-4 h-4" />
            </span>
        @endif
    </div>

    @if($points)
        <svg viewBox="0 0 100 28" preserveAspectRatio="none" class="w-full h-7 mt-3 overflow-visible" aria-hidden="true">
            <polyline points="{{ $points }}" fill="none" stroke="{{ $strokeColor }}" stroke-width="2"
                      stroke-linecap="round" stroke-linejoin="round" vector-effect="non-scaling-stroke" opacity=".85" />
        </svg>
    @endif
</div>
