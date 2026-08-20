{{--
    Avatar — initials bubble with optional presence dot.

    Static use:   <x-avatar initials="RM" color="brand" status="online" />
    Alpine use:   <x-avatar :initials-expr="'p.initials'" :status-expr="'p.online'" :color-expr="'toneClass(p.tone)'" />

    The *-expr props take Alpine expressions so the same markup works inside x-for.
--}}
@props([
    'initials' => '',
    'initialsExpr' => null,
    'src' => null,           // photo URL; initials stay behind it as the fallback
    'srcExpr' => null,       // Alpine expression resolving to a photo URL
    'color' => 'brand',
    'colorExpr' => null,
    'size' => 'md',
    'status' => null,        // online | away | offline | null
    'statusExpr' => null,    // Alpine expression resolving to a truthy "is online"
    'ring' => false,
])

@php
    $colors = [
        'brand'  => 'bg-brand-50 text-brand-600',
        'slate'  => 'bg-slate-100 text-slate-600',
        'violet' => 'bg-violet-50 text-violet-600',
        'green'  => 'bg-emerald-50 text-emerald-600',
        'amber'  => 'bg-amber-50 text-amber-600',
        'dark'   => 'bg-slate-800 text-white',
        'glass'  => 'bg-white/15 text-white backdrop-blur',
    ];

    $sizes = [
        'xs' => 'w-6 h-6 text-[9px]',
        'sm' => 'w-8 h-8 text-[10px]',
        'md' => 'w-10 h-10 text-xs',
        'lg' => 'w-12 h-12 text-sm',
        'xl' => 'w-16 h-16 text-lg',
    ];

    $dotSize = in_array($size, ['xs', 'sm']) ? 'w-2 h-2' : 'w-2.5 h-2.5';

    $statusColors = ['online' => 'bg-emerald-500', 'away' => 'bg-amber-500', 'offline' => 'bg-slate-300'];
@endphp

<span {{ $attributes->merge(['class' => 'relative inline-flex shrink-0']) }}>
    <span class="{{ $sizes[$size] ?? $sizes['md'] }} rounded-full font-bold flex items-center justify-center
                 {{ $colorExpr ? '' : ($colors[$color] ?? $colors['brand']) }}
                 {{ $ring ? 'ring-2 ring-white' : '' }}"
          @if($colorExpr) :class="{{ $colorExpr }}" @endif>
        @if($initialsExpr)
            <span x-text="{{ $initialsExpr }}"></span>
        @else
            {{ $initials ?: $slot }}
        @endif

        {{-- Photo sits on top of the initials and removes itself if it fails to load. --}}
        @if($srcExpr || $src)
            <img @if($srcExpr) :src="{{ $srcExpr }}" @else src="{{ $src }}" @endif
                 alt="" loading="lazy" onerror="this.remove()"
                 class="absolute inset-0 w-full h-full object-cover rounded-full">
        @endif
    </span>

    @if($statusExpr)
        <span class="absolute -bottom-0.5 -right-0.5 {{ $dotSize }} rounded-full ring-2 ring-white"
              :class="{{ $statusExpr }} ? 'bg-emerald-500' : 'bg-slate-300'"></span>
    @elseif($status)
        <span class="absolute -bottom-0.5 -right-0.5 {{ $dotSize }} rounded-full ring-2 ring-white {{ $statusColors[$status] ?? $statusColors['offline'] }}">
            @if($status === 'online')
                <span class="absolute inset-0 rounded-full bg-emerald-500 animate-ping opacity-60"></span>
            @endif
        </span>
    @endif
</span>
