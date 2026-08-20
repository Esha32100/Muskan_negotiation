{{--
    Button — the single source of truth for every clickable in the room.

    Props:
      variant  primary | success | danger | warning | dark | ghost | soft | outline
      size     xs | sm | md | lg
      icon     leading Heroicon name  (see <x-icon>)
      trailing trailing Heroicon name
      block    full width
      loading  swaps the leading icon for a spinner and blocks input
      as       button | a   (renders an anchor when you pass href)

    Alpine bindings pass straight through, e.g.
      <x-button variant="success" x-show="canAccept" @click="openAccept()">Accept</x-button>
--}}
@props([
    'variant' => 'primary',
    'size' => 'md',
    'icon' => null,
    'trailing' => null,
    'block' => false,
    'loading' => false,
    'as' => 'button',
])

@php
    $variants = [
        'primary' => 'bg-brand-500 text-white shadow-sm shadow-brand-500/25 hover:bg-brand-600 focus-visible:outline-brand-500',
        'success' => 'bg-emerald-600 text-white shadow-sm shadow-emerald-600/25 hover:bg-emerald-700 focus-visible:outline-emerald-600',
        'danger'  => 'bg-rose-600 text-white shadow-sm shadow-rose-600/25 hover:bg-rose-700 focus-visible:outline-rose-600',
        'warning' => 'bg-amber-500 text-white shadow-sm shadow-amber-500/25 hover:bg-amber-600 focus-visible:outline-amber-500',
        'dark'    => 'bg-slate-900 text-white shadow-sm hover:bg-slate-800 focus-visible:outline-slate-900',
        'ghost'   => 'text-slate-500 hover:text-slate-900 hover:bg-slate-100 focus-visible:outline-slate-400',
        'soft'    => 'bg-brand-50 text-brand-600 hover:bg-brand-100 focus-visible:outline-brand-500',
        'outline' => 'border border-slate-200 bg-white text-slate-700 shadow-sm hover:bg-slate-50 hover:border-slate-300 focus-visible:outline-slate-400',
    ];

    $sizes = [
        'xs' => 'h-7 px-2.5 text-[11px] gap-1 rounded-lg',
        'sm' => 'h-9 px-3.5 text-xs gap-1.5 rounded-xl',
        'md' => 'h-10 px-4 text-sm gap-2 rounded-xl',
        'lg' => 'h-12 px-5 text-sm gap-2 rounded-2xl',
    ];

    $iconSize = in_array($size, ['xs', 'sm']) ? 'w-3.5 h-3.5' : 'w-4 h-4';

    $classes = implode(' ', [
        'inline-flex items-center justify-center font-semibold whitespace-nowrap select-none',
        'transition-all duration-150 ease-out active:scale-[.97]',
        'focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2',
        'disabled:opacity-40 disabled:pointer-events-none',
        $variants[$variant] ?? $variants['primary'],
        $sizes[$size] ?? $sizes['md'],
        $block ? 'w-full' : '',
    ]);
@endphp

<{{ $as }}
    {{-- `type` only belongs on a real button; anchors must not receive it. --}}
    {{ $attributes->merge($as === 'button' ? ['class' => $classes, 'type' => 'button'] : ['class' => $classes]) }}
    @if($loading) disabled @endif
>
    @if($loading)
        <svg class="{{ $iconSize }} animate-spin" viewBox="0 0 24 24" fill="none">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
            <path class="opacity-90" fill="currentColor" d="M4 12a8 8 0 0 1 8-8V0C5.4 0 0 5.4 0 12h4Z"></path>
        </svg>
    @elseif($icon)
        <x-icon :name="$icon" class="{{ $iconSize }}" />
    @endif

    {{ $slot }}

    @if($trailing)
        <x-icon :name="$trailing" class="{{ $iconSize }}" />
    @endif
</{{ $as }}>
