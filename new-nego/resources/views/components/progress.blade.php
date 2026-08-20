{{--
    Progress — labelled meter used across the AI recommendation card.

    Both `value` and `label` may be Alpine expressions so the bars react to state:
      <x-progress label="Acceptance probability" value-expr="ai.acceptance"
                  display-expr="ai.acceptance + '%'" tone="green" />
--}}
@props([
    'label' => null,
    'value' => 0,           // static percentage 0-100
    'valueExpr' => null,    // Alpine expression returning 0-100
    'display' => null,
    'displayExpr' => null,
    'tone' => 'brand',
    'toneExpr' => null,
    'inverse' => false,     // dim label styling on coloured (brand) cards
])

@php
    $tones = [
        'brand'  => 'bg-brand-500',
        'green'  => 'bg-emerald-500',
        'amber'  => 'bg-amber-500',
        'red'    => 'bg-rose-500',
        'white'  => 'bg-white',
        'violet' => 'bg-violet-500',
    ];

    $track = $inverse ? 'bg-white/20' : 'bg-slate-100';
    $labelClass = $inverse ? 'text-white/75' : 'text-slate-500';
    $valueClass = $inverse ? 'text-white' : 'text-slate-900';
@endphp

<div {{ $attributes->merge(['class' => 'space-y-1.5']) }}>
    @if($label || $display || $displayExpr)
        <div class="flex items-baseline justify-between gap-2">
            <span class="text-[11px] font-medium {{ $labelClass }}">{{ $label }}</span>
            @if($displayExpr)
                <span class="text-[11px] font-bold tabular-nums {{ $valueClass }}" x-text="{{ $displayExpr }}"></span>
            @elseif($display)
                <span class="text-[11px] font-bold tabular-nums {{ $valueClass }}">{{ $display }}</span>
            @endif
        </div>
    @endif

    <div class="h-1.5 rounded-full overflow-hidden {{ $track }}">
        <div class="h-full rounded-full transition-[width] duration-700 ease-out {{ $toneExpr ? '' : ($tones[$tone] ?? $tones['brand']) }}"
             @if($toneExpr) :class="{{ $toneExpr }}" @endif
             @if($valueExpr)
                 :style="`width:${Math.max(0, Math.min(100, {{ $valueExpr }}))}%`"
             @else
                 style="width: {{ max(0, min(100, (float) $value)) }}%"
             @endif></div>
    </div>
</div>
