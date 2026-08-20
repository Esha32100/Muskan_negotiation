{{--
    Toggle — the switch pattern already used inline on the settings page, extracted
    so listing/pricing/notification forms all render an identical control.

      <x-toggle model="form.negotiable" label="Open to negotiation"
                hint="Buyers can send offers below your asking price." />

    `model` is an Alpine boolean path. Pass `reverse` to put the switch on the left
    (used inside dense option lists), or `size="sm"` for compact rows.
--}}
@props([
    'model',
    'label' => null,
    'hint' => null,
    'tone' => 'brand',
    'size' => 'md',
    'reverse' => false,
    'disabled' => false,
    'disabledExpr' => null,
])

@php
    $ons = [
        'brand'  => 'bg-brand-500',
        'green'  => 'bg-emerald-500',
        'amber'  => 'bg-amber-500',
        'red'    => 'bg-rose-500',
        'violet' => 'bg-violet-500',
    ];
    $on = $ons[$tone] ?? $ons['brand'];

    [$track, $knob, $shift] = $size === 'sm'
        ? ['w-9 h-5',  'w-4 h-4', 'translate-x-4']
        : ['w-11 h-6', 'w-5 h-5', 'translate-x-5'];

    $lock = $disabledExpr ? $disabledExpr : ($disabled ? 'true' : null);
@endphp

<div {{ $attributes->merge(['class' => 'flex items-start gap-4 ' . ($reverse ? 'flex-row-reverse justify-end' : 'justify-between')]) }}>

    @if($label || $hint)
        <div class="min-w-0 {{ $reverse ? '' : 'flex-1' }}">
            @if($label)<p class="text-[12.5px] font-semibold text-slate-800 leading-snug">{{ $label }}</p>@endif
            @if($hint)<p class="text-[11px] text-slate-400 mt-0.5 leading-relaxed">{{ $hint }}</p>@endif
        </div>
    @endif

    <button type="button" role="switch"
            :aria-checked="{{ $model }} ? 'true' : 'false'"
            @if($lock) :disabled="{{ $lock }}" @endif
            @click="{{ $lock ? "if (! ($lock)) $model = ! $model" : "$model = ! $model" }}"
            class="relative {{ $track }} rounded-full shrink-0 mt-0.5 transition-colors duration-200
                   focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-500
                   disabled:opacity-40 disabled:cursor-not-allowed"
            :class="{{ $model }} ? '{{ $on }}' : 'bg-slate-200'">
        <span class="absolute top-0.5 left-0.5 {{ $knob }} rounded-full bg-white shadow transition-transform duration-200"
              :class="{{ $model }} ? '{{ $shift }}' : ''"></span>
    </button>
</div>
