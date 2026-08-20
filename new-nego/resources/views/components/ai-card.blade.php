{{--
    AICard — the surface used by every panel in the right sidebar.

    <x-ai-card title="AI Recommendation" icon="sparkles" tone="brand" badge="Live">
        ...
    </x-ai-card>

    tone="brand" gives the flagship gradient treatment; the rest are plain white cards.
--}}
@props([
    'title' => null,
    'subtitle' => null,
    'icon' => null,
    'tone' => 'white',
    'badge' => null,
    'collapsible' => false,
    'open' => true,
])

@php
    $tones = [
        'brand' => [
            'shell' => 'bg-gradient-to-br from-brand-500 via-brand-500 to-violet-600 text-white shadow-lg shadow-brand-500/20',
            'chip'  => 'bg-white/15 text-white backdrop-blur',
            'title' => 'text-white',
            'sub'   => 'text-white/70',
        ],
        'white' => [
            'shell' => 'bg-white ring-1 ring-slate-900/5 shadow-sm',
            'chip'  => 'bg-slate-100 text-slate-500',
            'title' => 'text-slate-900',
            'sub'   => 'text-slate-400',
        ],
        'glass' => [
            'shell' => 'bg-white/70 backdrop-blur-xl ring-1 ring-white/60 shadow-sm',
            'chip'  => 'bg-brand-50 text-brand-600',
            'title' => 'text-slate-900',
            'sub'   => 'text-slate-400',
        ],
    ];

    $t = $tones[$tone] ?? $tones['white'];
@endphp

<section
    @if($collapsible) x-data="{ open: {{ $open ? 'true' : 'false' }} }" @endif
    {{ $attributes->merge(['class' => 'rounded-2xl overflow-hidden ' . $t['shell']]) }}>

    @if($title)
        <header class="flex items-center gap-2.5 px-4 pt-4 pb-3"
                @if($collapsible) @click="open = !open" role="button" tabindex="0" @endif>
            @if($icon)
                <span class="w-7 h-7 rounded-lg flex items-center justify-center shrink-0 {{ $t['chip'] }}">
                    <x-icon :name="$icon" class="w-4 h-4" stroke="1.9" />
                </span>
            @endif

            <div class="flex-1 min-w-0">
                <h3 class="text-[13px] font-bold leading-tight {{ $t['title'] }}">{{ $title }}</h3>
                @if($subtitle)
                    <p class="text-[11px] mt-0.5 {{ $t['sub'] }}">{{ $subtitle }}</p>
                @endif
            </div>

            @if($badge)
                <span class="text-[10px] font-bold uppercase tracking-wider px-2 py-1 rounded-md {{ $t['chip'] }}">{{ $badge }}</span>
            @endif

            @if($collapsible)
                <x-icon name="chevron-down" class="w-4 h-4 transition-transform duration-200 {{ $t['sub'] }}"
                        ::class="open ? 'rotate-180' : ''" />
            @endif
        </header>
    @endif

    <div class="px-4 pb-4" @if($collapsible) x-show="open" x-transition.opacity.duration.200ms @endif>
        {{ $slot }}
    </div>
</section>
