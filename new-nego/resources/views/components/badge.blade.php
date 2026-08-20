{{--
    Badge — status pills for offers, roles and connection state.

    Pass color="none" when the colour has to be decided at runtime by Alpine; the
    component then emits layout classes only and your :class supplies the palette:

      <x-badge color="none" :class="statusBadge(o.status)" x-text="statusLabel(o.status)" />
--}}
@props([
    'color' => 'slate',
    'size' => 'md',
    'icon' => null,
    'dot' => false,
    'pulse' => false,
    'classExpr' => null,   // Alpine expression bound to :class at runtime
])

@php
    $colors = [
        'slate'   => 'bg-slate-100 text-slate-600 ring-slate-200',
        'brand'   => 'bg-brand-50 text-brand-600 ring-brand-200',
        'green'   => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
        'red'     => 'bg-rose-50 text-rose-700 ring-rose-200',
        'amber'   => 'bg-amber-50 text-amber-700 ring-amber-200',
        'violet'  => 'bg-violet-50 text-violet-700 ring-violet-200',
        'sky'     => 'bg-sky-50 text-sky-700 ring-sky-200',
        'dark'    => 'bg-slate-900 text-white ring-slate-900',
        'glass'   => 'bg-white/15 text-white ring-white/25 backdrop-blur',
        'none'    => '', // runtime-coloured via :class
    ];

    $dots = [
        'slate' => 'bg-slate-400', 'brand' => 'bg-brand-500', 'green' => 'bg-emerald-500',
        'red' => 'bg-rose-500', 'amber' => 'bg-amber-500', 'violet' => 'bg-violet-500',
        'sky' => 'bg-sky-500', 'dark' => 'bg-white', 'glass' => 'bg-white', 'none' => 'bg-current',
    ];

    $sizes = [
        'sm' => 'h-5 px-2 text-[10px] gap-1',
        'md' => 'h-6 px-2.5 text-[11px] gap-1.5',
        'lg' => 'h-7 px-3 text-xs gap-1.5',
    ];

    $classes = implode(' ', [
        'inline-flex items-center font-semibold rounded-full ring-1 ring-inset whitespace-nowrap',
        $colors[$color] ?? $colors['slate'],
        $sizes[$size] ?? $sizes['md'],
    ]);
@endphp

<span {{ $attributes->merge(['class' => $classes]) }} @if($classExpr) :class="{{ $classExpr }}" @endif>
    @if($dot)
        <span class="relative flex w-1.5 h-1.5">
            @if($pulse)
                <span class="absolute inline-flex w-full h-full rounded-full opacity-75 animate-ping {{ $dots[$color] ?? $dots['slate'] }}"></span>
            @endif
            <span class="relative inline-flex w-1.5 h-1.5 rounded-full {{ $dots[$color] ?? $dots['slate'] }}"></span>
        </span>
    @endif

    @if($icon)
        <x-icon :name="$icon" class="w-3 h-3" stroke="2" />
    @endif

    {{ $slot }}
</span>
