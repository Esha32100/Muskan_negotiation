{{--
    NotificationCard — one row in a notification or activity feed.

    Deliberately the same component for both: an activity log entry and a
    notification are the same shape, and splitting them would drift.

      <x-notification-card title="Counter offer received" body="Anita countered at ₹53.8L."
                           at="2 min ago" tone="amber" icon="arrow-path" :unread="true"
                           actor="Anita Sharma" :href="route('negotiation.room')" />

    Pass `dense` for the dropdown variant, which drops the actions row.
--}}
@props([
    'title',
    'body' => null,
    'at' => null,
    'tone' => 'brand',      // brand | green | amber | red | violet | slate
    'icon' => 'bell',
    'unread' => false,
    'actor' => null,
    'meta' => null,         // e.g. "PRC-2291 · Bandra West"
    'href' => null,
    'dense' => false,
])

@php
    $tones = [
        'brand'  => 'bg-brand-50 text-brand-600',
        'green'  => 'bg-emerald-50 text-emerald-600',
        'amber'  => 'bg-amber-50 text-amber-600',
        'red'    => 'bg-rose-50 text-rose-600',
        'violet' => 'bg-violet-50 text-violet-600',
        'slate'  => 'bg-slate-100 text-slate-500',
    ];
    $chip = $tones[$tone] ?? $tones['brand'];

    $wrapper = $dense
        ? 'flex gap-3 px-4 py-3 transition-colors hover:bg-slate-50/70'
        : 'flex gap-3 p-4 rounded-2xl bg-white ring-1 ring-slate-900/5 shadow-sm transition-all duration-200 hover:shadow-md';
@endphp

<article {{ $attributes->merge(['class' => $wrapper . ($unread && ! $dense ? ' ring-brand-200 bg-brand-50/30' : '')]) }}>

    <span class="w-9 h-9 rounded-xl flex items-center justify-center shrink-0 {{ $chip }}">
        <x-icon :name="$icon" class="w-4 h-4" />
    </span>

    <div class="min-w-0 flex-1">
        <div class="flex items-start justify-between gap-2">
            <p class="text-[13px] font-semibold text-slate-900 leading-snug">{{ $title }}</p>
            @if($at)
                <span class="text-[10.5px] text-slate-400 shrink-0 tabular-nums whitespace-nowrap">{{ $at }}</span>
            @endif
        </div>

        @if($body)
            <p class="text-[12px] text-slate-500 leading-relaxed mt-0.5">{{ $body }}</p>
        @endif

        @if($actor || $meta)
            <p class="text-[11px] text-slate-400 mt-1 truncate">
                @if($actor)<span class="font-semibold text-slate-500">{{ $actor }}</span>@endif
                @if($actor && $meta)<span class="mx-1 text-slate-300">·</span>@endif
                @if($meta){{ $meta }}@endif
            </p>
        @endif

        @if($href && ! $dense)
            <a href="{{ $href }}"
               class="inline-flex items-center gap-1 mt-2 text-[11.5px] font-bold text-brand-600 hover:text-brand-700 transition-colors">
                Open
                <x-icon name="chevron-right" class="w-3 h-3" stroke="2.5" />
            </a>
        @endif
    </div>

    @if($unread)
        <span class="w-1.5 h-1.5 rounded-full bg-brand-500 mt-1.5 shrink-0" title="Unread"></span>
    @endif
</article>
