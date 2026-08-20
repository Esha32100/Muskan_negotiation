{{--
    BarChart — dependency-free monthly chart (pure divs, no charting library).

      <x-bar-chart title="Negotiation volume" :series="[['Jan', 4], ['Feb', 7]]"
                   unit="deals" tone="brand" />

    Bars grow on first paint and reveal a value tooltip on hover.
--}}
@props([
    'title' => null,
    'subtitle' => null,
    'series' => [],       // [label, value]
    'unit' => '',
    'tone' => 'brand',
    'height' => 'h-40',
])

@php
    $values = array_map(fn ($s) => $s[1], $series);
    $max = count($values) ? max(max($values), 1) : 1;

    $bar = [
        'brand'  => 'bg-brand-500',
        'green'  => 'bg-emerald-500',
        'violet' => 'bg-violet-500',
        'amber'  => 'bg-amber-500',
    ][$tone] ?? 'bg-brand-500';
@endphp

{{-- flex column so the bars fill the card when a taller neighbour stretches the grid row --}}
<section {{ $attributes->merge(['class' => 'flex flex-col rounded-2xl bg-white ring-1 ring-slate-900/5 shadow-sm p-4 sm:p-5']) }}>
    @if($title)
        <header class="flex items-start justify-between gap-3 mb-5">
            <div class="min-w-0">
                <h2 class="text-[13.5px] font-bold text-slate-900">{{ $title }}</h2>
                @if($subtitle)<p class="text-[11.5px] text-slate-400 mt-0.5">{{ $subtitle }}</p>@endif
            </div>
            @isset($legend)<div class="shrink-0">{{ $legend }}</div>@endisset
        </header>
    @endif

    <div class="flex items-end gap-1.5 sm:gap-2.5 flex-1 {{ $height }}">
        @foreach($series as $i => [$label, $value])
            @php $pct = max(round(($value / $max) * 100), 3); @endphp
            <div class="group relative flex-1 flex flex-col items-center justify-end h-full min-w-0">

                {{-- Tooltip --}}
                <span class="absolute -top-1 z-10 px-2 py-1 rounded-lg bg-slate-900 text-white text-[10px] font-bold whitespace-nowrap
                             opacity-0 -translate-y-1 pointer-events-none transition-all duration-150
                             group-hover:opacity-100 group-hover:translate-y-0">
                    {{ $value }} {{ $unit }}
                </span>

                <div class="w-full rounded-t-lg rounded-b-sm {{ $bar }} opacity-80 transition-all duration-500 ease-out group-hover:opacity-100"
                     style="height: {{ $pct }}%; transition-delay: {{ min($i * 45, 400) }}ms"></div>

                <span class="mt-2 text-[10px] font-medium text-slate-400 truncate w-full text-center">{{ $label }}</span>
            </div>
        @endforeach
    </div>
</section>
