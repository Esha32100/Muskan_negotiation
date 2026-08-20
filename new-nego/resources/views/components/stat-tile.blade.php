{{--
    StatTile — compact metric block used inside the specialist cards.

      <x-stat-tile label="Success" value-expr="s.successRate + '%'" icon="chart-bar" tone="green" />
--}}
@props([
    'label' => '',
    'value' => null,
    'valueExpr' => null,
    'icon' => null,
    'tone' => 'slate',
])

@php
    $tones = [
        'slate' => 'text-slate-900',
        'green' => 'text-emerald-600',
        'brand' => 'text-brand-600',
        'amber' => 'text-amber-600',
    ];
@endphp

<div {{ $attributes->merge(['class' => 'rounded-xl bg-slate-50 ring-1 ring-slate-100 px-2 py-2 text-center transition-colors group-hover:bg-white group-hover:ring-slate-200']) }}>
    <p class="text-[13px] font-extrabold tabular-nums leading-tight {{ $tones[$tone] ?? $tones['slate'] }}"
       @if($valueExpr) x-text="{{ $valueExpr }}" @endif>@if(! $valueExpr){{ $value }}@endif</p>

    <p class="text-[9.5px] uppercase tracking-wide text-slate-400 font-bold mt-0.5 flex items-center justify-center gap-0.5">
        @if($icon)<x-icon :name="$icon" class="w-2.5 h-2.5" />@endif
        {{ $label }}
    </p>
</div>
